<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'TU REVIEWS | Stories worth watching';
$active    = 'home';

$hot = movie_query('WHERE m.is_hot=1');
sort_trending_movies($hot);
$top10Hot = array_slice($hot, 0, 10);
$latest = movie_query('LIMIT 4');

// Featured video hero (FPT Play style): newest featured title that has a video attached.
$featured      = movie_query('WHERE m.video_url IS NOT NULL LIMIT 1');
$featured      = $featured[0] ?? null;
$featuredAvg   = 0.0;
$featuredCount = 0;
$featuredFav   = false;
$thumbs        = [];

if ($featured) {
    $avgStmt = db()->prepare('SELECT AVG(rating) AS avg_rating, COUNT(*) AS review_count FROM reviews WHERE movie_id = ? AND status = ?');
    $avgStmt->execute([(int)$featured['id'], REVIEW_APPROVED]);

    $avgRow        = $avgStmt->fetch() ?: ['avg_rating' => null, 'review_count' => 0];
    $featuredAvg   = $avgRow['avg_rating'] ? (float)$avgRow['avg_rating'] : 0.0;
    $featuredCount = (int)$avgRow['review_count'];

    $heroUser    = current_user();
    $featuredFav = $heroUser ? is_favorite((int)$featured['id']) : false;
    $thumbs      = movie_query('WHERE m.is_hot=1 LIMIT 7');
}

require __DIR__ . '/templates/header.php';
?>

<!-- MÀN HÌNH CHỜ: nền collage poster (giống ảnh mẫu) + logo chữ TU -->
<div class="splash" aria-label="TU Movie loading">
    <div class="splash-collage" aria-hidden="true">
        <img src="<?= url('assets/doctorX.jpg') ?>" alt="">
        <img src="<?= url('assets/posters/doctor-x-mafia-in-white.png') ?>" alt="">
        <img src="<?= url('assets/posters/michael.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/minions-monsters.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/pegasus-3.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/project-hail-mary.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/sister-sister.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/spider-man-brand-new-day.png') ?>" alt="">
        <img src="<?= url('assets/posters/the-devil-wears-prada-2.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/the-odyssey.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/the-super-mario-galaxy-movie.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/toy-story-5.jpeg') ?>" alt="">
        <img src="<?= url('assets/images.jpeg') ?>" alt="">
        <img src="<?= url('assets/mario.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/michael.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/spider-man-brand-new-day.png') ?>" alt="">
        <img src="<?= url('assets/posters/the-odyssey.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/minions-monsters.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/project-hail-mary.jpeg') ?>" alt="">
        <img src="<?= url('assets/posters/toy-story-5.jpeg') ?>" alt="">
    </div>
    <div class="splash-brand-wrap">
        <div class="splash-logo">
            <img src="<?= url('assets/tu-logo-splash.png?v=' . filemtime(__DIR__ . '/assets/tu-logo-splash.png')) ?>" alt="TU Logo">
        </div>
        <p class="splash-tu-reviews" data-text="TU REVIEWS">TU REVIEWS</p>
    </div>
</div>

<?php if ($featured): ?>
    <?php $shareUrl = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url('movie.php?id=' . (int)$featured['id']); ?>

    <section class="video-hero" aria-label="Featured: <?= e($featured['title']) ?>">
        <video
            class="video-hero-media"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            poster="<?= e($featured['image_url']) ?>"
        >
            <source src="<?= e($featured['video_url']) ?>" type="video/mp4">
        </video>

        <div class="video-hero-shade" aria-hidden="true"></div>

        <div class="video-hero-content">
            <span class="eyebrow video-hero-eyebrow"> CORTIS · Official Music Video</span>

            <h1 class="video-hero-title">
                <span class="line-solid">Money</span>
                <span class="line-gold">Money</span>
                <span class="line-outline">Money</span>
            </h1>

            <div class="video-hero-badges">
                <?php if ($featuredAvg): ?>
                    <span class="score-badge">
                        <?= star_icon(true) ?>
                        <?= number_format($featuredAvg, 1) ?>
                        <span class="score-count">(<?= $featuredCount ?>)</span>
                    </span>
                <?php else: ?>
                    <span class="score-badge">New</span>
                <?php endif; ?>
                <span class="mv-badge">Music Video</span>
            </div>

            <p class="video-hero-meta">
                <?= e($featured['release_year']) ?> · Korean · 1 music video · Trending
            </p>
            <p class="video-hero-desc"><?= e($featured['description']) ?></p>

            <div class="video-hero-actions">
                <a class="watch-now" href="<?= url('movie.php?id=' . (int)$featured['id']) ?>#reviews">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                    </svg>
                    Write your comment
                </a>

                <?php if ($heroUser): ?>
                    <form method="post" action="<?= url('favorite-toggle.php') ?>">
                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="movie_id" value="<?= (int)$featured['id'] ?>">
                        <input type="hidden" name="redirect" value="index.php">
                        <button
                            type="submit"
                            class="hero-icon-btn<?= $featuredFav ? ' active' : '' ?>"
                            aria-pressed="<?= $featuredFav ? 'true' : 'false' ?>"
                            aria-label="<?= $featuredFav ? 'Remove from favorites' : 'Add to favorites' ?>"
                            title="<?= $featuredFav ? 'Remove from favorites' : 'Add to favorites' ?>"
                        >
                            <?= heart_icon() ?>
                        </button>
                    </form>
                <?php else: ?>
                    <a
                        class="hero-icon-btn"
                        href="<?= url('login.php') ?>"
                        aria-label="Log in to add to favorites"
                        title="Log in to add to favorites"
                    >
                        <?= heart_icon() ?>
                    </a>
                <?php endif; ?>

                <button
                    type="button"
                    class="hero-icon-btn share-btn"
                    data-share-url="<?= e($shareUrl) ?>"
                    aria-label="Share this video"
                    title="Copy link to this video"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11A2.99 2.99 0 1 0 15 5c0 .24.04.47.09.7L8.04 9.81a3 3 0 1 0 0 4.38l7.12 4.16c-.05.21-.08.43-.08.65a2.92 2.92 0 1 0 2.92-2.92z"/>
                    </svg>
                    <span class="share-label" aria-live="polite"></span>
                </button>

                <button
                    type="button"
                    class="hero-icon-btn mute-btn is-muted"
                    data-mute-toggle
                    aria-pressed="true"
                    aria-label="Toggle sound"
                    title="Toggle sound"
                >
                    <svg class="icon-muted" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51A8.8 8.8 0 0 0 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3 3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06a8.99 8.99 0 0 0 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4 9.91 6.09 12 8.18V4z"/>
                    </svg>
                    <svg class="icon-sound" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05A4.5 4.5 0 0 0 16.5 12zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77 0-4.28-2.99-7.86-7-8.77z"/>
                    </svg>
                </button>
            </div>
        </div>

        <?php if ($thumbs): ?>
            <div class="video-hero-thumbs">
                <p class="thumbs-title">Trending this week</p>
                <div class="thumbs-row">
                    <?php foreach ($thumbs as $t): ?>
                        <?php $tid = (int)$t['id']; ?>
                        <a
                            class="hero-thumb<?= $tid === (int)$featured['id'] ? ' active' : '' ?>"
                            href="<?= url('movie.php?id=' . $tid) ?>"
                            aria-label="<?= e($t['title']) ?>"
                        >
                            <img src="<?= e($t['image_url']) ?>" alt="Poster for <?= e($t['title']) ?>" loading="lazy">
                            <span><?= e($t['title']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>
<?php else: ?>
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">TU original selection</span>
            <h1>Stories worth<br>remembering.</h1>
            <p>From unmissable cinematic events to series you will want to finish in one sitting. TU brings together the titles that deserve your evening.</p>
            <a class="button" href="#hot">Explore now →</a>
        </div>
    </section>
<?php endif; ?>

<?php
$trendingMovies = $top10Hot;
$trendingSectionId = 'hot';
$trendingRedirect = 'index.php';
require __DIR__ . '/templates/trending-orbit.php';
?>

<section class="feature">
    <div class="feature-art" role="img" aria-label="Cinema auditorium"></div>
    <div>
        <span class="eyebrow">For people who love cinema</span>
        <h2>Every film is a new world.</h2>
        <p>Browse by genre, country or simply the mood you are in. The TU library is always ready for your next great watch.</p>
        <a class="button" href="<?= url('movies.php') ?>">Browse the library →</a>
    </div>
</section>

<?php $recentlyViewed = get_recently_viewed_movies(4); ?>
<?php if (!empty($recentlyViewed)): ?>
<section class="content recently-viewed-section" style="margin-top: 30px;">
    <div class="section-heading">
        <div>
            <span class="eyebrow" style="display:flex;align-items:center;gap:6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                Saved in your browser cookies
            </span>
            <h2>Recently Viewed</h2>
        </div>
        <span class="cookie-badge" style="font-size:12px;color:var(--text-sub,#a0a0a5);padding:4px 12px;border-radius:20px;border:1px solid var(--line);background:rgba(255,255,255,0.03);">🍪 Functional Cookie</span>
    </div>
    <div class="movie-grid">
        <?php foreach ($recentlyViewed as $m): ?>
            <?php
            $meta = $m['country_name'] . ' · ' . $m['type'];
            $cardRedirect = 'index.php';
            require __DIR__ . '/templates/movie-card.php';
            ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="content">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Recently added</span>
            <h2>Our pick today</h2>
        </div>
        <a href="<?= url('movies.php') ?>">Discover →</a>
    </div>
    <div class="movie-grid">
        <?php $cardRedirect = 'index.php'; ?>
        <?php foreach ($latest as $m): ?>
            <?php
            $meta = $m['country_name'] . ' · ' . $m['type'];
            require __DIR__ . '/templates/movie-card.php';
            ?>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/templates/footer.php'; ?>
