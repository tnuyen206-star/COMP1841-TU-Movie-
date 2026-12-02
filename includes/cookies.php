<?php
/**
 * Cookie Management & Features Module for TU Movie (COMP1841)
 *
 * Implements security-compliant cookies:
 * - Proper SameSite (Lax), secure flags, path, and expiry.
 * - Cookie consent verification (GDPR / ePrivacy compliant).
 * - Recently Viewed Movies tracking.
 * - Remember Contact details.
 * - Server-side theme preference synchronization.
 */

const COOKIE_CONSENT = 'tu_cookie_consent';
const COOKIE_RECENT_MOVIES = 'tu_recent_movies';
const COOKIE_REMEMBER_CONTACT = 'tu_remember_contact';
const COOKIE_THEME = 'tu_theme';

/**
 * Set an application cookie with standard security parameters.
 */
function app_set_cookie(string $name, string $value, int $days = 30, bool $httpOnly = false): bool {
    $expires = time() + ($days * 86400);
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? 80) == 443;
    $options = [
        'expires'  => $expires,
        'path'     => '/COMP1841/cw/',
        'secure'   => $secure,
        'httponly' => $httpOnly,
        'samesite' => 'Lax'
    ];
    $_COOKIE[$name] = $value;
    return setcookie($name, $value, $options);
}

/**
 * Get an application cookie value safely.
 */
function app_get_cookie(string $name, ?string $default = null): ?string {
    if (!isset($_COOKIE[$name])) {
        return $default;
    }
    return is_string($_COOKIE[$name]) ? trim($_COOKIE[$name]) : $default;
}

/**
 * Delete an application cookie.
 */
function app_delete_cookie(string $name): bool {
    unset($_COOKIE[$name]);
    $options = [
        'expires'  => time() - 3600,
        'path'     => '/COMP1841/cw/',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? 80) == 443,
        'httponly' => false,
        'samesite' => 'Lax'
    ];
    return setcookie($name, '', $options);
}

/**
 * Check cookie consent status based on slide 5 & 7.
 * Returns 'accepted', 'rejected', or null if not yet chosen.
 */
function get_cookie_consent(): ?string {
    $c = $_COOKIE['user_cookie_consent'] ?? $_COOKIE['tu_cookie_consent'] ?? null;
    if ($c === 'accepted' || $c === 'all') {
        return 'accepted';
    }
    if ($c === 'rejected' || $c === 'essential') {
        return 'rejected';
    }
    return null;
}

/**
 * Check if non-essential (functional/personalization) cookies are permitted.
 */
function can_use_functional_cookies(): bool {
    $consent = get_cookie_consent();
    return $consent !== 'rejected';
}

/**
 * Record a movie as recently viewed into the user's cookie.
 */
function record_recently_viewed_movie(int $movieId): void {
    if ($movieId <= 0 || !can_use_functional_cookies()) {
        return;
    }

    $raw = app_get_cookie(COOKIE_RECENT_MOVIES, '[]');
    $list = json_decode($raw, true);
    if (!is_array($list)) {
        $list = [];
    }

    // Filter out existing occurrence of this movie id
    $list = array_values(array_filter($list, fn($id) => (int)$id !== $movieId && (int)$id > 0));

    // Prepend as the newest viewed
    array_unshift($list, $movieId);

    // Keep at most 6 recent movies
    $list = array_slice($list, 0, 6);

    app_set_cookie(COOKIE_RECENT_MOVIES, json_encode($list), 30, false);
}

/**
 * Retrieve the list of recently viewed movie records from DB based on cookie.
 */
function get_recently_viewed_movies(int $limit = 6): array {
    if (!can_use_functional_cookies()) {
        return [];
    }

    $raw = app_get_cookie(COOKIE_RECENT_MOVIES, '[]');
    $ids = json_decode($raw, true);
    if (!is_array($ids) || empty($ids)) {
        return [];
    }

    $ids = array_slice(array_map('intval', array_filter($ids, fn($id) => (int)$id > 0)), 0, $limit);
    if (empty($ids)) {
        return [];
    }

    // Fetch movie records from database
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $sql = "WHERE m.id IN ($placeholders)";
    $movies = movie_query($sql, $ids);

    // Re-index by ID to preserve the exact recent order
    $indexed = [];
    foreach ($movies as $m) {
        $indexed[(int)$m['id']] = $m;
    }

    $ordered = [];
    foreach ($ids as $id) {
        if (isset($indexed[$id])) {
            $ordered[] = $indexed[$id];
        }
    }

    return $ordered;
}

/**
 * Save or clear remembered contact details (name & email).
 */
function set_remembered_contact(string $name, string $email, bool $remember = true): void {
    if (!$remember || !can_use_functional_cookies()) {
        app_delete_cookie(COOKIE_REMEMBER_CONTACT);
        return;
    }
    set_contact_cookie($name, $email);
}

/**
 * Automatically save contact sender details, timestamp & count into cookie upon clicking Send.
 */
function set_contact_cookie(string $name, string $email, string $messageSnippet = ''): void {
    $existing = get_contact_cookie() ?? [];
    $count = (int)($existing['sent_count'] ?? 0) + 1;
    $payload = json_encode([
        'name'            => trim($name),
        'email'           => trim($email),
        'sent_at'         => date('M d, Y H:i'),
        'sent_timestamp'  => time(),
        'sent_count'      => $count,
        'message_snippet' => mb_substr(trim($messageSnippet), 0, 40)
    ], JSON_UNESCAPED_UNICODE);

    app_set_cookie(COOKIE_REMEMBER_CONTACT, $payload, 60, false);
}

/**
 * Get full contact sender details from cookie.
 */
function get_contact_cookie(): ?array {
    $raw = app_get_cookie(COOKIE_REMEMBER_CONTACT);
    if (!$raw) {
        return null;
    }
    $data = json_decode($raw, true);
    if (!is_array($data) || empty($data['name'])) {
        return null;
    }
    return $data;
}

/**
 * Clear contact cookie.
 */
function clear_contact_cookie(): void {
    app_delete_cookie(COOKIE_REMEMBER_CONTACT);
}

/**
 * Get remembered contact details (name & email) from cookie.
 */
function get_remembered_contact(): array {
    $data = get_contact_cookie();
    if (!$data) {
        return ['name' => '', 'email' => ''];
    }
    return [
        'name'  => trim($data['name'] ?? ''),
        'email' => trim($data['email'] ?? '')
    ];
}

/**
 * Get preferred theme from cookie with fallback to dark.
 */
function get_preferred_theme(): string {
    $t = app_get_cookie(COOKIE_THEME);
    return ($t === 'light' || $t === 'dark') ? $t : 'dark';
}
