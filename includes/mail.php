<?php
/**
 * TU Movie - Email Delivery System
 * Supports Admin Real Email Linking, Native PHP mail(), Direct SMTP (Gmail/Outlook/Custom),
 * and Delivery Audit Logging.
 */

require_once __DIR__ . '/functions.php';

/**
 * Get the real email currently linked to the admin account.
 */
function get_admin_email(): string {
    try {
        $stmt = db()->prepare('SELECT email FROM users WHERE role = ? ORDER BY id ASC LIMIT 1');
        $stmt->execute([ROLE_ADMIT]);
        $email = $stmt->fetchColumn();
        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return trim($email);
        }
    } catch (Throwable $e) {}
    return defined('ADMIN_EMAIL') ? ADMIN_EMAIL : 'admin@tumovie.local';
}

/**
 * Link a new real email address to the admin account.
 */
function set_admin_email(string $email): bool {
    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $stmt = db()->prepare('UPDATE users SET email = ? WHERE role = ?');
    return $stmt->execute([$email, ROLE_ADMIT]);
}

/**
 * System setting getter.
 */
function get_system_setting(string $key, ?string $default = null): ?string {
    try {
        $stmt = db()->prepare('SELECT setting_value FROM system_settings WHERE setting_key = ?');
        $stmt->execute([$key]);
        $val = $stmt->fetchColumn();
        return $val !== false ? (string)$val : $default;
    } catch (Throwable $e) {
        return $default;
    }
}

/**
 * System setting setter.
 */
function set_system_setting(string $key, ?string $value): bool {
    try {
        $stmt = db()->prepare('INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?');
        return $stmt->execute([$key, $value, $value]);
    } catch (Throwable $e) {
        return false;
    }
}

/**
 * Send an email via Socket SMTP (RFC 5321 compliant, no external dependencies needed).
 */
function smtp_send_socket(string $to, string $subject, string $body, string $replyTo = '', string $fromName = 'TU Movie'): array {
    $host = get_system_setting('smtp_host', '');
    $port = (int)(get_system_setting('smtp_port', '587') ?: 587);
    $user = get_system_setting('smtp_user', '');
    $pass = get_system_setting('smtp_pass', '');
    $encryption = strtolower(get_system_setting('smtp_encryption', 'tls') ?: 'tls'); // tls, ssl, or none
    $fromEmail = get_system_setting('smtp_from_email', '') ?: $user;

    if (empty($host)) {
        return ['success' => false, 'error' => 'SMTP Host is not configured.'];
    }

    $timeout = 15;
    $transport = ($encryption === 'ssl') ? 'ssl://' : '';
    $socket = @fsockopen($transport . $host, $port, $errno, $errstr, $timeout);

    if (!$socket) {
        return ['success' => false, 'error' => "Cannot connect to SMTP server $host:$port ($errno: $errstr)"];
    }

    stream_set_timeout($socket, $timeout);

    $getResponse = function() use ($socket) {
        $data = '';
        while (!feof($socket)) {
            $line = fgets($socket, 512);
            $data .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        return $data;
    };

    $sendCommand = function(string $cmd, array $expectedCodes) use ($socket, $getResponse) {
        fputs($socket, $cmd . "\r\n");
        $resp = $getResponse();
        $code = (int)substr($resp, 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            return [false, $resp];
        }
        return [true, $resp];
    };

    // Greeting
    $resp = $getResponse();
    $code = (int)substr($resp, 0, 3);
    if ($code !== 220) {
        fclose($socket);
        return ['success' => false, 'error' => 'Invalid server greeting: ' . $resp];
    }

    // EHLO
    [$ok, $resp] = $sendCommand('EHLO ' . gethostname(), [250]);
    if (!$ok) {
        fclose($socket);
        return ['success' => false, 'error' => 'EHLO failed: ' . $resp];
    }

    // STARTTLS if port 587 or tls
    if ($encryption === 'tls' && $port !== 465) {
        [$ok, $resp] = $sendCommand('STARTTLS', [220]);
        if (!$ok) {
            fclose($socket);
            return ['success' => false, 'error' => 'STARTTLS failed: ' . $resp];
        }

        $cryptoMethod = STREAM_CRYPTO_METHOD_TLS_CLIENT;
        if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
            $cryptoMethod |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
        }
        if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
            $cryptoMethod |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
        }

        if (!stream_socket_enable_crypto($socket, true, $cryptoMethod)) {
            fclose($socket);
            return ['success' => false, 'error' => 'Crypto negotiation failed over TLS.'];
        }

        // Re-EHLO after TLS
        [$ok, $resp] = $sendCommand('EHLO ' . gethostname(), [250]);
        if (!$ok) {
            fclose($socket);
            return ['success' => false, 'error' => 'EHLO after TLS failed: ' . $resp];
        }
    }

    // AUTH LOGIN if credentials given
    if (!empty($user) && !empty($pass)) {
        [$ok, $resp] = $sendCommand('AUTH LOGIN', [334]);
        if (!$ok) {
            fclose($socket);
            return ['success' => false, 'error' => 'AUTH LOGIN failed: ' . $resp];
        }

        [$ok, $resp] = $sendCommand(base64_encode($user), [334]);
        if (!$ok) {
            fclose($socket);
            return ['success' => false, 'error' => 'Username rejected: ' . $resp];
        }

        [$ok, $resp] = $sendCommand(base64_encode($pass), [235]);
        if (!$ok) {
            fclose($socket);
            return ['success' => false, 'error' => 'Authentication failed (check email / app password): ' . $resp];
        }
    }

    // MAIL FROM
    [$ok, $resp] = $sendCommand('MAIL FROM:<' . ($fromEmail ?: $user) . '>', [250]);
    if (!$ok) {
        fclose($socket);
        return ['success' => false, 'error' => 'MAIL FROM rejected: ' . $resp];
    }

    // RCPT TO
    [$ok, $resp] = $sendCommand('RCPT TO:<' . $to . '>', [250, 251]);
    if (!$ok) {
        fclose($socket);
        return ['success' => false, 'error' => 'RCPT TO rejected: ' . $resp];
    }

    // DATA
    [$ok, $resp] = $sendCommand('DATA', [354]);
    if (!$ok) {
        fclose($socket);
        return ['success' => false, 'error' => 'DATA initiation rejected: ' . $resp];
    }

    // Headers & Message content
    $headers  = "From: " . '=?UTF-8?B?' . base64_encode($fromName) . '?=' . " <" . ($fromEmail ?: $user) . ">\r\n";
    $headers .= "To: <$to>\r\n";
    if (!empty($replyTo)) {
        $headers .= "Reply-To: <$replyTo>\r\n";
    }
    $headers .= "Subject: " . '=?UTF-8?B?' . base64_encode($subject) . '?=' . "\r\n";
    $headers .= "Date: " . date('r') . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: 8bit\r\n";
    $headers .= "X-Mailer: TU Movie Mail Engine\r\n";

    // Normalize newlines and escape leading dots
    $cleanBody = str_replace(["\r\n", "\r"], "\n", $body);
    $cleanBody = str_replace("\n.", "\n..", $cleanBody);
    $cleanBody = str_replace("\n", "\r\n", $cleanBody);

    $payload = $headers . "\r\n" . $cleanBody . "\r\n.\r\n";
    fputs($socket, $payload);

    $resp = $getResponse();
    $code = (int)substr($resp, 0, 3);

    $sendCommand('QUIT', [221]);
    fclose($socket);

    if ($code === 250) {
        return ['success' => true, 'message' => 'Delivered via SMTP successfully.'];
    }

    return ['success' => false, 'error' => 'Message delivery rejected: ' . $resp];
}

/**
 * Universal mail delivery dispatcher.
 */
function send_system_email(string $to, string $subject, string $body, string $replyTo = '', string $senderName = 'TU Movie'): array {
    $to = trim($to);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'method' => 'none', 'message' => 'Invalid recipient email address.'];
    }

    $smtpEnabled = get_system_setting('smtp_enabled', '0') === '1';
    $method = 'mail';
    $success = false;
    $errorMessage = null;

    if ($smtpEnabled) {
        $smtpResult = smtp_send_socket($to, $subject, $body, $replyTo, $senderName);
        if ($smtpResult['success']) {
            $method = 'smtp';
            $success = true;
        } else {
            $errorMessage = $smtpResult['error'] ?? 'SMTP send failed.';
        }
    }

    // If SMTP not enabled or failed, try standard PHP mail()
    if (!$success) {
        $fromEmail = get_system_setting('smtp_from_email', '') ?: 'noreply@' . ($_SERVER['SERVER_NAME'] ?? 'localhost');
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $headers = [
            "From: =?UTF-8?B?" . base64_encode($senderName) . "?= <$fromEmail>",
            "MIME-Version: 1.0",
            "Content-Type: text/plain; charset=UTF-8",
            "Content-Transfer-Encoding: 8bit",
            "X-Mailer: PHP/" . phpversion(),
        ];
        if (!empty($replyTo)) {
            $headers[] = "Reply-To: <$replyTo>";
        }

        $mailSent = @mail($to, $encodedSubject, $body, implode("\r\n", $headers));
        if ($mailSent) {
            $method = 'mail';
            $success = true;
        } else if (!$errorMessage) {
            $errorMessage = 'Native PHP mail() could not dispatch (MTA not running locally). Logged to system.';
        }
    }

    // Always log to email_logs table for audit & coursework evidence
    try {
        $logStmt = db()->prepare('INSERT INTO email_logs (recipient, subject, body, sender, method, status, error_message) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $logStmt->execute([
            $to,
            $subject,
            $body,
            $replyTo ?: 'TU System',
            $method,
            $success ? 'sent' : 'logged',
            $errorMessage,
        ]);
    } catch (Throwable $e) {}

    return [
        'success' => $success,
        'method'  => $method,
        'message' => $success ? "Dispatched successfully via $method." : ($errorMessage ?: 'Sent and recorded in log.'),
    ];
}

/**
 * Forward a member contact submission directly to the Admin's linked real email.
 */
function send_contact_notification(string $name, string $email, string $message): array {
    $adminEmail = get_admin_email();

    $subject = "[TU Movie] New Contact Message from $name";

    $now = date('Y-m-d H:i:s T');
    $body  = "Hello Admin,\n\n";
    $body .= "You have received a new contact message on TU Movie from a member/visitor:\n\n";
    $body .= "==================================================\n";
    $body .= "Sender Name : $name\n";
    $body .= "Sender Email: $email\n";
    $body .= "Received At : $now\n";
    $body .= "Destination : Admin Linked Real Email ($adminEmail)\n";
    $body .= "==================================================\n\n";
    $body .= "Message:\n";
    $body .= "$message\n\n";
    $body .= "--------------------------------------------------\n";
    $body .= "Tip: You can reply directly to this email to respond to $name ($email).\n";

    return send_system_email($adminEmail, $subject, $body, $email, 'TU Movie Contact');
}
