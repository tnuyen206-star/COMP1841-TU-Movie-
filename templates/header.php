<?php
$pageTitle = $pageTitle ?? 'TU REVIEWS | Stories worth watching';
$active = $active ?? '';
$initialTheme = $_GET['theme'] ?? get_preferred_theme();
$navData = nav_dropdown_data();
$navPreviewLimit = 4;
$navGenresPreview = array_slice($navData['movies'], 0, $navPreviewLimit);
$navCountriesPreview = array_slice($navData['movies'], 0, $navPreviewLimit);
?>
<!doctype html>
<html lang="<?= e(current_lang()) ?>"<?= $initialTheme ? ' data-theme="' . e($initialTheme) . '"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="TU REVIEWS — discover exceptional cinema.">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/png" sizes="32x32" href="<?= url('assets/favicon.png?v=' . filemtime(__DIR__ . '/../assets/favicon.png')) ?>">
    <link rel="icon" type="image/x-icon" href="<?= url('favicon.ico?v=' . filemtime(__DIR__ . '/../favicon.ico')) ?>">
    <link rel="shortcut icon" href="<?= url('favicon.ico?v=' . filemtime(__DIR__ . '/../favicon.ico')) ?>">
    <link rel="apple-touch-icon" href="<?= url('assets/favicon.png?v=' . filemtime(__DIR__ . '/../assets/favicon.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/app.css?v=' . filemtime(__DIR__ . '/../assets/app.css')) ?>">
    <link rel="stylesheet" href="<?= url('assets/harry-potter-ui.css?v=' . filemtime(__DIR__ . '/../assets/harry-potter-ui.css')) ?>">
    <script>
        (function() {
            var m = document.cookie.match(/tu_theme=([^;]+)/);
            var cookieTheme = m ? decodeURIComponent(m[1]) : null;
            var p = new URLSearchParams(window.location.search);
            var t = p.get('theme') || cookieTheme || localStorage.getItem('tu-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
</head>
<body>
<header class="site-header">
    <a class="brand brand-logo" href="<?= url() ?>" aria-label="TU Movie home">
        <img src="<?= url('assets/tu-logo.png') ?>" alt="TU Movie">
    </a>
    <button class="nav-toggle" aria-label="Open menu" aria-expanded="false">☰</button>
    <nav aria-label="Primary navigation">
        <a class="<?= $active==='home'?'current':'' ?>" href="<?= url() ?>" data-i18n="nav_home"><?= __t('home') ?></a>
        <a class="<?= $active==='hot'?'current':'' ?>" href="<?= url('movies.php?hot=1') ?>" data-i18n="nav_trending"><?= __t('trending') ?></a>

        <!-- GENRES DROPDOWN -->
        <div class="nav-drop-wrap">
            <a class="nav-drop-btn<?= $active==='genres'?' current':'' ?>" href="<?= url('movies.php') ?>" data-nav-drop="navDropGenres" aria-expanded="false" aria-haspopup="true">
                <span data-i18n="nav_genres"><?= __t('genres') ?></span>
                <svg class="nav-chevron" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </a>
            <div class="nav-drop-panel nav-drop-mega" id="navDropGenres" role="region" aria-label="Genres preview menu">
                <div class="nav-drop-header">
                    <span class="nav-drop-heading">Browse by Genre</span>
                    <a class="nav-drop-all" href="<?= url('movies.php') ?>">Explore all →</a>
                </div>
                <div class="nav-drop-cols">
                    <div class="nav-drop-list" data-preview-target="genresPreviewList" data-filter-type="genre">
                        <?php foreach ($navData['genres'] as $g): ?>
                            <a class="nav-drop-cat" href="<?= url('movies.php?genre=' . (int)$g['id']) ?>" data-filter-id="<?= (int)$g['id'] ?>">
                                <span><?= e($g['name']) ?></span>
                                <span class="nav-drop-count"><?= (int)$g['movie_count'] ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <div class="nav-drop-preview">
                        <div class="nav-drop-preview-label">Preview Titles</div>
                        <div class="nav-drop-cards" id="genresPreviewList">
                            <?php foreach ($navGenresPreview as $pm): ?>
                                <a class="nav-preview-card" href="<?= url('movie.php?id=' . (int)$pm['id']) ?>">
                                    <img src="<?= e($pm['image_url']) ?>" alt="<?= e($pm['title']) ?>" loading="lazy">
                                    <div class="nav-preview-info">
                                        <strong><?= e($pm['title']) ?></strong>
                                        <span><?= e($pm['genre_name']) ?> · <?= e($pm['release_year']) ?></span>
                                        <em>★ <?= number_format((float)($pm['score_10'] ?: 9.0), 1) ?></em>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- COUNTRIES DROPDOWN -->
        <div class="nav-drop-wrap">
            <a class="nav-drop-btn<?= $active==='countries'?' current':'' ?>" href="<?= url('countries.php') ?>" data-nav-drop="navDropCountries" aria-expanded="false" aria-haspopup="true">
                <span data-i18n="nav_countries"><?= __t('countries') ?></span>
                <svg class="nav-chevron" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </a>
            <div class="nav-drop-panel nav-drop-mega" id="navDropCountries" role="region" aria-label="Countries preview menu">
                <div class="nav-drop-header">
                    <span class="nav-drop-heading">Cinema by Country</span>
                    <a class="nav-drop-all" href="<?= url('countries.php') ?>">All countries →</a>
                </div>
                <div class="nav-drop-cols">
                    <div class="nav-drop-list" data-preview-target="countriesPreviewList" data-filter-type="country">
                        <?php foreach ($navData['countries'] as $c): ?>
                            <a class="nav-drop-cat" href="<?= url('countries.php?country=' . (int)$c['id']) ?>" data-filter-id="<?= (int)$c['id'] ?>">
                                <span><?= $c['flag'] ?> <?= e($c['name']) ?></span>
                                <span class="nav-drop-count"><?= (int)$c['movie_count'] ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <div class="nav-drop-preview">
                        <div class="nav-drop-preview-label">Preview Titles</div>
                        <div class="nav-drop-cards" id="countriesPreviewList">
                            <?php foreach ($navCountriesPreview as $pm): ?>
                                <a class="nav-preview-card" href="<?= url('movie.php?id=' . (int)$pm['id']) ?>">
                                    <img src="<?= e($pm['image_url']) ?>" alt="<?= e($pm['title']) ?>" loading="lazy">
                                    <div class="nav-preview-info">
                                        <strong><?= e($pm['title']) ?></strong>
                                        <span><?= e($pm['country_name']) ?> · <?= e($pm['release_year']) ?></span>
                                        <em>★ <?= number_format((float)($pm['score_10'] ?: 9.0), 1) ?></em>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SERIES DROPDOWN -->
        <div class="nav-drop-wrap">
            <a class="nav-drop-btn<?= $active==='series'?' current':'' ?>" href="<?= url('movies.php?type=Series') ?>" data-nav-drop="navDropSeries" aria-expanded="false" aria-haspopup="true">
                <span data-i18n="nav_series"><?= __t('series') ?></span>
                <svg class="nav-chevron" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </a>
            <div class="nav-drop-panel nav-drop-series" id="navDropSeries" role="region" aria-label="Series preview menu">
                <div class="nav-drop-header">
                    <span class="nav-drop-heading">Series Preview (<?= count($navData['series']) ?>)</span>
                    <a class="nav-drop-all" href="<?= url('movies.php?type=Series') ?>">All series →</a>
                </div>
                <div class="nav-drop-cards nav-drop-series-grid">
                    <?php foreach ($navData['series'] as $sm): ?>
                        <a class="nav-preview-card" href="<?= url('movie.php?id=' . (int)$sm['id']) ?>">
                            <img src="<?= e($sm['image_url']) ?>" alt="<?= e($sm['title']) ?>" loading="lazy">
                            <div class="nav-preview-info">
                                <strong><?= e($sm['title']) ?></strong>
                                <span><?= e($sm['country_name']) ?> · <?= e($sm['genre_name']) ?> · <?= e($sm['release_year']) ?></span>
                                <em>★ <?= number_format((float)($sm['score_10'] ?: 9.0), 1) ?></em>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <script id="tuNavPreviewData" type="application/json"><?= json_encode(array_map(fn($m) => [
            'id' => (int)$m['id'],
            'title' => $m['title'],
            'genre_id' => (int)$m['genre_id'],
            'genre_name' => $m['genre_name'],
            'country_id' => (int)$m['country_id'],
            'country_name' => $m['country_name'],
            'release_year' => (int)$m['release_year'],
            'score_10' => number_format((float)($m['score_10'] ?: 9.0), 1),
            'image_url' => $m['image_url'],
            'url' => url('movie.php?id=' . (int)$m['id']),
        ], $navData['movies']), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    </nav>
    <button class="theme-toggle" type="button" aria-label="Switch colour theme" title="Switch colour theme"><span class="theme-icon" aria-hidden="true"></span></button>
    <div class="lang-switcher">
        <button type="button" class="lang-btn" id="langMenuBtn" aria-label="Choose language" aria-expanded="false" title="Change language">
            <svg class="lang-globe-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="2" y1="12" x2="22" y2="12"></line>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
            </svg>
            <span class="lang-current-code" id="langCurrentCode"><?= strtoupper(current_lang()) ?></span>
        </button>
        <div class="lang-dropdown" id="langDropdown" role="menu">
            <button type="button" class="lang-option<?= current_lang()==='en'?' active':'' ?>" data-lang="en" role="menuitem">
                <span class="lang-flag">🇬🇧</span>
                <span class="lang-name">English</span>
                <span class="lang-check">✓</span>
            </button>
            <button type="button" class="lang-option<?= current_lang()==='vi'?' active':'' ?>" data-lang="vi" role="menuitem">
                <span class="lang-flag">🇻🇳</span>
                <span class="lang-name">Tiếng Việt</span>
                <span class="lang-check">✓</span>
            </button>
            <button type="button" class="lang-option<?= current_lang()==='de'?' active':'' ?>" data-lang="de" role="menuitem">
                <span class="lang-flag">🇩🇪</span>
                <span class="lang-name">Deutsch</span>
                <span class="lang-check">✓</span>
            </button>
        </div>
    </div>
    <?php $user = current_user(); ?>
    <?php if ($user): ?>
        <?php $favCount = count(favorite_ids()); ?>
        <a class="header-favs" href="<?= url('account.php') ?>" aria-label="My favorites (<?= $favCount ?>)" title="My favorites">
            <?= heart_icon() ?>
            <?php if ($favCount): ?><span class="fav-count"><?= $favCount ?></span><?php endif; ?>
        </a>
        <?php if ($user['role'] === 'admit'): ?>
            <a class="<?= $active==='admin'?'current':'' ?>" href="<?= url('admin/reviews.php') ?>" data-i18n="nav_moderation"><?= __t('moderation') ?></a>
        <?php endif; ?>
        <a class="user-chip" href="<?= url('account.php') ?>" title="My account & favorites"><span class="user-name"><?= e($user['username']) ?></span><span class="user-role"><?= e($user['role']) ?></span></a>
        <a href="<?= url('logout.php') ?>" data-i18n="nav_logout"><?= __t('logout') ?></a>
    <?php else: ?>
        <a class="<?= $active==='login'?'current':'' ?>" href="<?= url('login.php') ?>" data-i18n="nav_login"><?= __t('login') ?></a>
    <?php endif; ?>
    <a class="header-contact" href="<?= url('contact.php') ?>" data-i18n="nav_contact"><?= __t('contact') ?></a>
</header>
<main>
<?php if ($notice = flash('notice')): ?>
    <p class="notice" role="status"><?= e($notice) ?></p>
<?php endif; ?>
