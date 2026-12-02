<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/cookies.php';

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
function url(string $path = ''): string {
    return '/COMP1841/cw/' . ltrim($path, '/');
}
function redirect(string $path): never {
    header('Location: ' . url($path));
    exit;
}
function csrf_token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid form token. Please go back and try again.');
    }
}
function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}
function movie_query(string $where = '', array $params = []): array {
    $limit = '';
    if (preg_match('/(LIMIT\\s+\\d+)\\s*$/i', $where, $matches, PREG_OFFSET_CAPTURE)) {
        $limit = ' ' . $matches[1][0];
        $where = rtrim(substr($where, 0, $matches[0][1]));
    }
    $sql = "SELECT m.*, g.name AS genre_name, c.name AS country_name
            FROM movies m JOIN genres g ON g.id=m.genre_id JOIN countries c ON c.id=m.country_id $where
            ORDER BY m.is_hot DESC, m.created_at DESC$limit";
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
function all_options(string $table): array {
    return db()->query("SELECT id, name FROM $table ORDER BY name")->fetchAll();
}

function trending_rank_order(array $movie): int {
    $title = mb_strtolower(trim($movie['title'] ?? ''));
    $id = (int)($movie['id'] ?? 0);
    if (str_contains($title, 'money money money')) return 1;
    if ($id === 1 || str_contains($title, 'doctor-x: the movie')) return 2;
    if ($id === 25 || $title === 'obsession') return 3;
    if ($id === 28 || str_contains($title, 'django unchained')) return 4;
    if ($id === 29 || str_contains($title, 'cuckoo')) return 5;
    if ($id === 30 || str_contains($title, 'the godfather') || str_contains($title, 'godfather')) return 6;
    if ($id === 31 || str_contains($title, 'life is beautiful')) return 7;
    if ($id === 32 || $title === 'joker' || str_contains($title, 'joker')) return 8;
    if ($id === 33 || str_contains($title, '1 milimet') || str_contains($title, 'milimet')) return 9;
    if ($id === 34 || str_contains($title, 'wednesday')) return 10;
    if ($id === 2 || str_contains($title, 'sister sister 2')) return 11;
    if ($id === 3 || str_contains($title, 'chị chị em em 3')) return 12;
    return 100 + $id;
}

function sort_trending_movies(array &$movies): void {
    usort($movies, function($a, $b) {
        $rankA = trending_rank_order($a);
        $rankB = trending_rank_order($b);
        if ($rankA !== $rankB) {
            return $rankA <=> $rankB;
        }
        return ($a['id'] ?? 0) <=> ($b['id'] ?? 0);
    });
}

/** IDs of movies the current user saved to favorites (cached per request). */
function favorite_ids(): array {
    static $ids = null;
    if ($ids !== null) {
        return $ids;
    }
    $user = current_user();
    if (!$user) {
        return $ids = [];
    }
    $stmt = db()->prepare('SELECT movie_id FROM favorites WHERE user_id = ?');
    $stmt->execute([(int)$user['id']]);
    return $ids = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}
function is_favorite(int $movieId): bool {
    return in_array($movieId, favorite_ids(), true);
}
/** Toggle a favorite; returns true if the movie is now saved, false if removed. */
function toggle_favorite(int $userId, int $movieId): bool {
    $stmt = db()->prepare('SELECT 1 FROM favorites WHERE user_id = ? AND movie_id = ?');
    $stmt->execute([$userId, $movieId]);
    if ($stmt->fetch()) {
        db()->prepare('DELETE FROM favorites WHERE user_id = ? AND movie_id = ?')->execute([$userId, $movieId]);
        return false;
    }
    db()->prepare('INSERT INTO favorites (user_id, movie_id) VALUES (?, ?)')->execute([$userId, $movieId]);
    return true;
}
/** All movies the given user saved, newest first, joined like movie_query(). */
function favorite_movies(int $userId): array {
    $stmt = db()->prepare('SELECT m.*, g.name AS genre_name, c.name AS country_name
            FROM favorites f
            JOIN movies m ON m.id = f.movie_id
            JOIN genres g ON g.id = m.genre_id
            JOIN countries c ON c.id = m.country_id
            WHERE f.user_id = ?
            ORDER BY f.created_at DESC');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}
/** Only allow simple local redirect targets like "movie.php?id=3". */
function local_redirect_path(?string $path, string $fallback = 'movies.php'): string {
    $path = trim((string)$path);
    return preg_match('#^[A-Za-z0-9_-]+\.php(\?[A-Za-z0-9=&_%+.-]*)?$#', $path) ? $path : $fallback;
}
function heart_icon(): string {
    return '<svg class="heart-icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>';
}
function star_icon(bool $filled = false): string {
    return '<svg class="star-svg' . ($filled ? ' filled' : '') . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke-linejoin="round"/></svg>';
}
/** Row of $max stars, the first $rating of them filled. */
function star_icons(int $rating, int $max = 5): string {
    $html = '';
    for ($i = 1; $i <= $max; $i++) {
        $html .= star_icon($i <= $rating);
    }
    return $html;
}

const ROLE_MEMBER = 'member';
const ROLE_ADMIT = 'admit';
const REVIEW_PENDING = 'pending';
const REVIEW_APPROVED = 'approved';
const REVIEW_REJECTED = 'rejected';

function current_user(): ?array {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        return null;
    }
    $stmt = db()->prepare('SELECT id, username, email, role, status FROM users WHERE id = ?');
    $stmt->execute([(int)$userId]);
    $user = $stmt->fetch();
    if ($user === false || ($user['status'] ?? 'active') !== 'active') {
        unset($_SESSION['user_id']);
        return null;
    }
    return $user;
}
function is_admit(): bool {
    $user = current_user();
    return $user !== null && ($user['role'] ?? '') === ROLE_ADMIT;
}
function is_member(): bool {
    $user = current_user();
    return $user !== null && ($user['role'] ?? '') === ROLE_MEMBER;
}
function require_admit(): array {
    $user = current_user();
    if ($user === null || $user['role'] !== ROLE_ADMIT) {
        flash('notice', 'Access denied. This area is for admit accounts only.');
        redirect('login.php');
    }
    return $user;
}
function require_member(): array {
    $user = current_user();
    if ($user === null || $user['role'] !== ROLE_MEMBER) {
        flash('notice', 'Please log in with a member account to post a review.');
        redirect('login.php');
    }
    return $user;
}
function login_user(string $username, string $password): ?array {
    $stmt = db()->prepare('SELECT id, username, email, role, status, password_hash FROM users WHERE username = ? OR email = ? LIMIT 1');
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    if ($user !== false && $user !== null && password_verify($password, $user['password_hash'])) {
        if (($user['status'] ?? 'active') !== 'active') {
            return ['disabled' => true];
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['user_id'] = (int)$user['id'];
        return [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
    }
    return null;
}
function logout_user(): void {
    $_SESSION = [];
    session_destroy();
    redirect('index.php');
}

function current_lang(): string {
    $lang = $_COOKIE['tu_lang'] ?? $_SESSION['tu_lang'] ?? 'en';
    return in_array($lang, ['en', 'vi', 'de'], true) ? $lang : 'en';
}

function __t(string $key): string {
    static $translations = [
        'en' => [
            'home' => 'Home',
            'trending' => 'Trending',
            'genres' => 'Genres',
            'countries' => 'Countries',
            'series' => 'Series',
            'login' => 'Login',
            'logout' => 'Logout',
            'contact' => 'Contact',
            'moderation' => 'Moderation',
        ],
        'vi' => [
            'home' => 'Trang chủ',
            'trending' => 'Thịnh hành',
            'genres' => 'Thể loại',
            'countries' => 'Quốc gia',
            'series' => 'Phim bộ',
            'login' => 'Đăng nhập',
            'logout' => 'Đăng xuất',
            'contact' => 'Liên hệ',
            'moderation' => 'Kiểm duyệt',
        ],
        'de' => [
            'home' => 'Startseite',
            'trending' => 'Angesagt',
            'genres' => 'Genres',
            'countries' => 'Länder',
            'series' => 'Serien',
            'login' => 'Anmelden',
            'logout' => 'Abmelden',
            'contact' => 'Kontakt',
            'moderation' => 'Moderation',
        ],
    ];
    $lang = current_lang();
    return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}

/**
 * Fetch cached catalog data for interactive navigation dropdown menus (Genres, Countries, Series).
 */
function nav_dropdown_data(): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $flags = [
        'United States'  => '🇺🇸',
        'Vietnam'        => '🇻🇳',
        'Japan'          => '🇯🇵',
        'South Korea'    => '🇰🇷',
        'United Kingdom' => '🇬🇧',
        'France'         => '🇫🇷',
        'China'          => '🇨🇳',
        'Italy'          => '🇮🇹',
    ];

    try {
        $genres = db()->query(
            "SELECT g.id, g.name, COUNT(m.id) AS movie_count
             FROM genres g
             JOIN movies m ON m.genre_id = g.id
             GROUP BY g.id, g.name
             ORDER BY movie_count DESC, g.name ASC"
        )->fetchAll();

        $countries = db()->query(
            "SELECT c.id, c.name, COUNT(m.id) AS movie_count
             FROM countries c
             JOIN movies m ON m.country_id = c.id
             GROUP BY c.id, c.name
             ORDER BY movie_count DESC, c.name ASC"
        )->fetchAll();

        foreach ($countries as &$c) {
            $c['flag'] = $flags[$c['name']] ?? '🌍';
        }
        unset($c);

        $allMovies = db()->query(
            "SELECT m.id, m.title, m.type, m.genre_id, g.name AS genre_name,
                    m.country_id, c.name AS country_name, m.release_year,
                    m.duration, m.score_10, m.image_url, m.is_hot
             FROM movies m
             JOIN genres g ON g.id = m.genre_id
             JOIN countries c ON c.id = m.country_id"
        )->fetchAll();

        sort_trending_movies($allMovies);

        $series = array_values(array_filter($allMovies, fn($m) => ($m['type'] ?? '') === 'Series'));

        return $cache = [
            'genres'    => $genres,
            'countries' => $countries,
            'movies'    => $allMovies,
            'series'    => $series,
        ];
    } catch (Throwable $e) {
        return $cache = [
            'genres'    => [],
            'countries' => [],
            'movies'    => [],
            'series'    => [],
        ];
    }
}
