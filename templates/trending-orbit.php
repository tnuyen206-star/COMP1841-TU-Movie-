<?php


$trendingSectionId = $trendingSectionId ?? 'trending-top';
$trendingRedirect  = $trendingRedirect ?? 'movies.php?hot=1';
$currentUser       = current_user();
$userFavIds        = favorite_ids();

// Pre-fetch ratings for these movies
$mIds = array_filter(array_column($trendingMovies, 'id'), 'is_numeric');
$ratingsMap = [];
if (!empty($mIds)) {
    $in = implode(',', array_map('intval', $mIds));
    $rStmt = db()->query("SELECT movie_id, ROUND(AVG(rating), 1) AS avg_rating, COUNT(*) AS rev_count FROM reviews WHERE movie_id IN ($in) AND status = 'approved' GROUP BY movie_id");
    while ($row = $rStmt->fetch()) {
        $ratingsMap[(int)$row['movie_id']] = (float)$row['avg_rating'];
    }
}

$firstMovie = $trendingMovies[0] ?? null;
$firstId = $firstMovie ? (int)$firstMovie['id'] : 0;
$firstRating = $firstId && isset($ratingsMap[$firstId]) ? number_format($ratingsMap[$firstId], 1) : '5.0';
$firstFav = $firstId && in_array($firstId, $userFavIds, true);
$totalCount = count($trendingMovies);
$trendingDataJs = array_map(function($m, $idx) use ($ratingsMap, $userFavIds) {
    $mid = (int)$m['id'];
    $dur = (int)($m['duration'] ?? 0);
    $h = floor($dur / 60);
    $min = $dur % 60;
    $durStr = ($h > 0 ? $h . 'h ' : '') . ($min > 0 ? $min . 'm' : ($h === 0 ? '0m' : ''));
    $score10 = (float)($m['score_10'] ?: (isset($ratingsMap[$mid]) ? $ratingsMap[$mid] * 2 : 9.5));
    $dashArray = 263.89;
    $strokeOffset = round($dashArray * (1 - (min(10, max(0, $score10)) / 10)), 2);

    $genreList = array_filter(array_map('trim', explode(',', $m['genre_name'] ?? '')));
    if (empty($genreList)) $genreList = [$m['type'] ?? 'Movie'];

    return [
        'index' => $idx,
        'id' => $mid,
        'rank' => $idx + 1,
        'title' => $m['title'],
        'year' => $m['release_year'] ?? '',
        'age_rating' => $m['age_rating'] ?: 'PG-13',
        'type' => $m['type'] ?? 'Movie',
        'duration' => $durStr,
        'genre' => $m['genre_name'] ?? '',
        'country' => $m['country_name'] ?? '',
        'genre_list' => array_values($genreList),
        'image_url' => $m['image_url'],
        'video_url' => $m['video_url'] ?? '',
        'description' => $m['description'] ?? '',
        'casts' => $m['casts'] ?: 'Leading ensemble cast & acclaimed performers',
        'creator' => $m['creator'] ?: 'Acclaimed director & visionary team',
        'score_10' => number_format($score10, 1),
        'stroke_offset' => $strokeOffset,
        'soundtrack' => $m['soundtrack'] ?: 'Original Motion Picture Soundtrack',
        'url' => url('movie.php?id=' . $mid),
        'fav' => in_array($mid, $userFavIds, true) ? 1 : 0,
    ];
}, $trendingMovies, array_keys($trendingMovies));


/** Helper for server-side pre-rendered 3D transform */
if (!function_exists('orbit_card_initial_style')) {
    function orbit_card_initial_style(int $diff): string {
        if ($diff === 0) {
            return 'transform: translate3d(0px, 0px, 70px) rotateX(4deg) rotateY(-8deg) rotateZ(-2deg) scale(1.06); opacity: 1; z-index: 25; pointer-events: auto;';
        }
        if ($diff === 1) {
            return 'transform: translate3d(175px, -48px, -30px) rotateX(6deg) rotateY(-22deg) rotateZ(6deg) scale(0.90); opacity: 0.92; z-index: 20; pointer-events: auto;';
        }
        if ($diff === 2) {
            return 'transform: translate3d(325px, -92px, -130px) rotateX(8deg) rotateY(-30deg) rotateZ(11deg) scale(0.78); opacity: 0.72; z-index: 15; pointer-events: auto;';
        }
        if ($diff === 3) {
            return 'transform: translate3d(450px, -128px, -230px) rotateX(10deg) rotateY(-36deg) rotateZ(15deg) scale(0.66); opacity: 0.46; z-index: 10; pointer-events: auto;';
        }
        if ($diff === 4) {
            return 'transform: translate3d(560px, -152px, -330px) rotateX(12deg) rotateY(-40deg) rotateZ(18deg) scale(0.54); opacity: 0.25; z-index: 5; pointer-events: auto;';
        }
        if ($diff === -1) {
            return 'transform: translate3d(-165px, 52px, -30px) rotateX(2deg) rotateY(16deg) rotateZ(-7deg) scale(0.90); opacity: 0.82; z-index: 18; pointer-events: auto;';
        }
        if ($diff === -2) {
            return 'transform: translate3d(-290px, 105px, -130px) rotateX(0deg) rotateY(26deg) rotateZ(-12deg) scale(0.76); opacity: 0.38; z-index: 8; pointer-events: auto;';
        }
        $side = $diff > 0 ? 1 : -1;
        $x = $side > 0 ? 680 : -380;
        $y = $side > 0 ? -175 : 150;
        $rotY = $side > 0 ? -45 : 35;
        return sprintf('transform: translate3d(%dpx, %dpx, -450px) rotateY(%ddeg) scale(0.35); opacity: 0; z-index: 1; pointer-events: none;', $x, $y, $rotY);
    }
}
?>

<style>
/* ==========================================================================
   Trending 3D Orbit Showcase (Seamless Full-Width Section — No Bo Khung)
   ========================================================================== */
.trending-orbit-section {
  position: relative;
  width: 100%;
  margin: 0;
  padding: 64px max(28px, calc((100vw - 1184px) / 2)) 72px;
  background: #171719;
  border-radius: 0 !important;
  border: none !important;
  box-shadow: none !important;
  overflow: hidden;
}

[data-theme="light"] .trending-orbit-section {
  background: #eee8e0;
  border-radius: 0 !important;
  border: none !important;
  box-shadow: none !important;
}

.trending-orbit-shell {
  display: grid;
  grid-template-columns: minmax(320px, 420px) 1fr;
  gap: clamp(28px, 5vw, 64px);
  align-items: center;
  min-height: 500px;
  max-width: 1184px;
  margin: 0 auto;
  position: relative;
  z-index: 2;
}

.trending-brand-column {
  display: flex;
  flex-direction: column;
  justify-content: center;
  z-index: 5;
}

.trending-brand-head {
  margin-bottom: 22px;
}

.trending-brand-logo-link {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 12px;
  text-decoration: none;
}

.trending-brand-logo-img {
  width: 52px;
  height: 52px;
  object-fit: contain;
  filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.45));
  transition: transform 0.25s ease;
}

.trending-brand-logo-link:hover .trending-brand-logo-img {
  transform: scale(1.08) rotate(-4deg);
}

.trending-brand-badge {
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--gold);
  background: rgba(231, 185, 103, 0.12);
  border: 1px solid rgba(231, 185, 103, 0.35);
  padding: 4px 10px;
  border-radius: 999px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.trending-brand-title {
  font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  font-size: clamp(34px, 4.4vw, 50px);
  font-weight: 900;
  line-height: 1.0;
  letter-spacing: -1.5px;
  margin: 0;
  text-transform: uppercase;
  background: linear-gradient(135deg, #ffffff 20%, var(--gold) 90%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  filter: drop-shadow(0 2px 14px rgba(231, 185, 103, 0.25));
}

[data-theme="light"] .trending-brand-title {
  background: linear-gradient(135deg, #181717 25%, #a67c1e 95%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  filter: drop-shadow(0 2px 8px rgba(166, 124, 30, 0.18));
}

/* ACTIVE INFO PANEL: Seamless, no bo khung, sits directly on background */
.trending-active-card {
  position: relative;
  background: transparent !important;
  border: none !important;
  border-radius: 0 !important;
  padding: 0 !important;
  box-shadow: none !important;
  backdrop-filter: none !important;
}

[data-theme="light"] .trending-active-card {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
}

.trending-active-tags {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 12px;
}

.orbit-rank-pill {
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 4px 12px;
  border-radius: 999px;
  background: linear-gradient(135deg, #d4af37, #aa7c11);
  color: #111;
  box-shadow: 0 3px 10px rgba(212, 175, 55, 0.35);
}

.orbit-type-pill {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 4px 10px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.08);
  color: var(--muted);
  border: 1px solid var(--line);
}

[data-theme="light"] .orbit-type-pill {
  background: rgba(0, 0, 0, 0.06);
  border-color: rgba(50, 34, 24, 0.12);
  color: #555;
}

.orbit-active-heading {
  font-family: var(--serif);
  font-size: clamp(26px, 3.2vw, 40px);
  font-weight: 700;
  line-height: 1.2;
  margin: 0 0 10px;
  color: var(--ink);
  letter-spacing: -0.5px;
}

.orbit-active-meta {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
  font-size: 13.5px;
  color: var(--muted);
  margin-bottom: 14px;
}

.orbit-active-meta .meta-sep {
  opacity: 0.5;
}

.orbit-active-meta .meta-rating {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: var(--gold);
  font-weight: 700;
}

.orbit-active-desc {
  font-size: 14.5px;
  line-height: 1.68;
  color: var(--muted);
  margin: 0 0 24px;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.orbit-active-actions {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.orbit-watch-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
  border-radius: 12px;
  background: var(--gold);
  color: #181717;
  font-weight: 700;
  font-size: 14px;
  text-decoration: none;
  box-shadow: 0 6px 18px rgba(231, 185, 103, 0.35);
  transition: transform 0.2s cubic-bezier(0.2, 0, 0, 1), background 0.2s, box-shadow 0.2s;
}

.orbit-watch-btn:hover {
  transform: translateY(-2px);
  background: #f7cc7c;
  box-shadow: 0 10px 24px rgba(231, 185, 103, 0.45);
}

.orbit-fav-btn {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  border: 1px solid var(--line);
  background: rgba(255, 255, 255, 0.06);
  color: var(--muted);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
}

[data-theme="light"] .orbit-fav-btn {
  background: rgba(0, 0, 0, 0.05);
  border-color: rgba(50, 34, 24, 0.12);
}

.orbit-fav-btn:hover {
  border-color: #e50914;
  color: #e50914;
  transform: scale(1.08);
}

.orbit-fav-btn.active {
  background: rgba(229, 9, 20, 0.15);
  border-color: #e50914;
  color: #e50914;
}

.orbit-fav-form {
  margin: 0;
}

.orbit-nav-arrows {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-left: auto;
}

.orbit-arrow-btn {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  border: 1px solid var(--line);
  background: rgba(255, 255, 255, 0.06);
  color: var(--ink);
  font-size: 20px;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
  user-select: none;
}

[data-theme="light"] .orbit-arrow-btn {
  background: rgba(0, 0, 0, 0.05);
  border-color: rgba(50, 34, 24, 0.12);
}

.orbit-arrow-btn:hover {
  background: var(--gold);
  color: #181717;
  border-color: var(--gold);
  transform: scale(1.08);
}

.trending-stage-column {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  width: 100%;
  min-height: 480px;
  user-select: none;
}

.trending-orbit-scene {
  position: relative;
  width: 100%;
  height: 420px;
  perspective: 1200px;
  perspective-origin: 50% 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  touch-action: pan-y;
  cursor: grab;
}

.trending-orbit-scene:active {
  cursor: grabbing;
}

.trending-orbit-track {
  position: relative;
  width: 100%;
  height: 100%;
  transform-style: preserve-3d;
  display: flex;
  align-items: center;
  justify-content: center;
  pointer-events: none;
}

.orbit-movie-card {
  position: absolute;
  width: 185px;
  height: 270px;
  transform-style: preserve-3d;
  cursor: pointer;
  pointer-events: auto;
  border-radius: 16px;
  will-change: transform, opacity;
  transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.65s ease, filter 0.65s ease;
}

.orbit-card-viewport {
  position: relative;
  width: 100%;
  height: 100%;
  border-radius: 16px;
  overflow: hidden;
  background: #181717;
  box-shadow: 0 14px 34px rgba(0, 0, 0, 0.55);
  border: 1px solid rgba(255, 255, 255, 0.12);
  transition: box-shadow 0.35s ease, border-color 0.35s ease, transform 0.35s ease;
}

.orbit-card-media {
  position: relative;
  width: 100%;
  height: 100%;
}

.orbit-card-media img {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  display: block !important;
  max-width: 100% !important;
}

.orbit-card-glare {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.3) 0%, rgba(255, 255, 255, 0.05) 40%, transparent 60%);
  pointer-events: none;
  opacity: 0.6;
  mix-blend-mode: overlay;
}

.orbit-tu-stamp {
  position: absolute;
  top: 10px;
  left: 10px;
  font-size: 13px;
  font-weight: 900;
  color: #fff;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.85);
  letter-spacing: -0.5px;
}

.orbit-rank-num-badge {
  position: absolute;
  top: 10px;
  right: 10px;
  font-size: 11px;
  font-weight: 800;
  padding: 3px 8px;
  border-radius: 6px;
  background: rgba(0, 0, 0, 0.75);
  backdrop-filter: blur(6px);
  color: #fff;
  border: 1px solid rgba(255, 255, 255, 0.15);
}

.orbit-rank-num-badge.rank-1 {
  background: linear-gradient(135deg, #d4af37, #aa7c11);
  color: #111;
  font-weight: 900;
  border-color: rgba(255, 255, 255, 0.4);
}

.orbit-card-label {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 26px 12px 10px;
  background: linear-gradient(to top, rgba(0, 0, 0, 0.92) 0%, rgba(0, 0, 0, 0.5) 65%, transparent 100%);
  color: #fff;
  pointer-events: none;
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.orbit-card-rank-small {
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 1px;
  color: var(--gold);
}

.orbit-card-name {
  font-size: 12.5px;
  line-height: 1.25;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.orbit-card-sub {
  font-size: 10.5px;
  color: #bbb;
}

.orbit-movie-card.is-active .orbit-card-viewport {
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.75), 0 0 35px rgba(231, 185, 103, 0.45);
  border-color: var(--gold);
}

.orbit-movie-card:hover .orbit-card-viewport {
  box-shadow: 0 22px 50px rgba(0, 0, 0, 0.65), 0 0 25px rgba(231, 185, 103, 0.35);
  border-color: rgba(231, 185, 103, 0.6);
}

.trending-orbit-scrub-bar {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  margin-top: 20px;
  z-index: 5;
}

.orbit-scrub-track {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 5px 8px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid var(--line);
  backdrop-filter: blur(12px);
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
}

[data-theme="light"] .orbit-scrub-track {
  background: rgba(0, 0, 0, 0.05);
  border-color: rgba(50, 34, 24, 0.1);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.orbit-scrub-thumb {
  position: absolute;
  top: 4px;
  left: 0;
  height: calc(100% - 8px);
  width: 28px;
  border-radius: 999px;
  background: var(--gold);
  pointer-events: none;
  z-index: 1;
  box-shadow: 0 2px 10px rgba(231, 185, 103, 0.45);
  transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), width 0.35s ease;
}

.orbit-scrub-dot {
  position: relative;
  z-index: 2;
  width: 28px;
  height: 26px;
  border-radius: 999px;
  border: none;
  background: transparent;
  color: var(--muted);
  font-size: 11px;
  font-weight: 700;
  cursor: pointer;
  transition: color 0.2s ease, transform 0.2s ease;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0;
}

.orbit-scrub-dot:hover {
  color: var(--ink);
  transform: scale(1.15);
}

.orbit-scrub-dot.active {
  color: #181717;
  font-weight: 900;
}

@media (max-width: 980px) {
  .trending-orbit-section {
    padding: 50px 24px;
  }
  .trending-orbit-shell {
    grid-template-columns: 1fr;
    min-height: auto;
    gap: 36px;
  }
  .trending-orbit-scene {
    height: 380px;
  }
  .orbit-movie-card {
    width: 160px;
    height: 235px;
  }
}

@media (max-width: 600px) {
  .trending-orbit-section {
    padding: 36px 16px;
  }
  .trending-brand-title {
    font-size: 32px;
  }
  .trending-orbit-scene {
    height: 320px;
  }
  .orbit-movie-card {
    width: 140px;
    height: 205px;
  }
  .orbit-active-actions {
    gap: 8px;
  }
  .orbit-watch-btn {
    padding: 9px 16px;
    font-size: 13px;
  }
  .orbit-scrub-dot {
    width: 24px;
    height: 22px;
    font-size: 10px;
  }
}
</style>

<section class="trending-orbit-section" id="<?= e($trendingSectionId) ?>" aria-label="Top Trending Titles">

    <!-- TRENDING VIEW MODE SWITCHER (3D Orbit, 3D Cylinder Wall, Arch Dial) -->
    <div class="trending-view-switch-bar">
        <button type="button" class="trending-view-switch-btn is-active" data-switch-mode="orbit" aria-pressed="true">
            <span> 1 </span>
        </button>
        <button type="button" class="trending-view-switch-btn" data-switch-mode="cylinder" aria-pressed="false">
            <span> 2 </span>
        </button>
        <button type="button" class="trending-view-switch-btn" data-switch-mode="arch" aria-pressed="false">
            <span> 3 </span>
        </button>
    </div>
    <div class="trending-orbit-shell">
        <!-- LEFT COLUMN: Brand header & Dynamic active movie information -->
        <div class="trending-brand-column">
            <div class="trending-brand-head">
                <a class="trending-brand-logo-link" href="<?= url() ?>" aria-label="TU Movie home">
                    <img src="<?= url('assets/tu-logo.png') ?>" alt="TU Movie Logo" class="trending-brand-logo-img">
                    <span class="trending-brand-badge">OFFICIAL SELECTION</span>
                </a>
                <h2 class="trending-brand-title">TOP TRENDING</h2>
            </div>

            <?php if ($firstMovie): ?>
            <!-- Dynamic Active Info Panel (Seamless, sits directly on background like .feature) -->
            <div class="trending-active-card" id="orbitActiveCard-<?= e($trendingSectionId) ?>">
                <div class="trending-active-tags">
                    <span class="orbit-rank-pill" data-bind="rank">#1 TRENDING</span>
                    <span class="orbit-type-pill" data-bind="type"><?= e($firstMovie['type'] ?? 'Movie') ?></span>
                </div>

                <h2 class="orbit-active-heading" data-bind="title"><?= e($firstMovie['title']) ?></h2>

                <div class="orbit-active-meta">
                    <span class="meta-tag meta-year" data-bind="year"><?= e($firstMovie['release_year'] ?? '') ?></span>
                    <span class="meta-sep">·</span>
                    <span class="meta-tag meta-genre" data-bind="genre"><?= e($firstMovie['genre_name'] ?? '') ?></span>
                    <span class="meta-sep">·</span>
                    <span class="meta-tag meta-country" data-bind="country"><?= e($firstMovie['country_name'] ?? '') ?></span>
                    <span class="meta-sep">·</span>
                    <span class="meta-rating" data-bind="rating">
                        <?= star_icon(true) ?>
                        <strong data-bind="ratingVal"><?= e($firstRating) ?></strong>
                    </span>
                </div>

                <p class="orbit-active-desc" data-bind="desc"><?= e($firstMovie['description'] ?? '') ?></p>

                <div class="orbit-active-actions">
                    <a class="orbit-watch-btn" data-bind="link" href="<?= url('movie.php?id=' . $firstId) ?>">
                        <svg viewBox="0 0 24 24" aria-hidden="true" width="18" height="18" fill="currentColor">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                        <span>Watch Details</span>
                    </a>
                    <button type="button" class="orbit-preview-btn" data-action="quick-preview" aria-label="Xem trước">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                        <span>Xem trước</span>
                    </button>


                    <?php if ($currentUser): ?>
                        <form class="orbit-fav-form" method="post" action="<?= url('favorite-toggle.php') ?>">
                            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="movie_id" data-bind="favInput" value="<?= $firstId ?>">
                            <input type="hidden" name="redirect" value="<?= e($trendingRedirect) ?>">
                            <button type="submit"
                                    class="orbit-fav-btn<?= $firstFav ? ' active' : '' ?>"
                                    data-bind="favBtn"
                                    aria-pressed="<?= $firstFav ? 'true' : 'false' ?>"
                                    aria-label="Add to favorites"
                                    title="Add to favorites">
                                <?= heart_icon() ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a class="orbit-fav-btn fav-login"
                           href="<?= url('login.php') ?>"
                           aria-label="Log in to save to favorites"
                           title="Log in to save to favorites">
                            <?= heart_icon() ?>
                        </a>
                    <?php endif; ?>

                    <div class="orbit-nav-arrows">
                        <button type="button" class="orbit-arrow-btn prev" data-orbit-dir="prev" aria-label="Previous movie">‹</button>
                        <button type="button" class="orbit-arrow-btn next" data-orbit-dir="next" aria-label="Next movie">›</button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT COLUMN: 3D Curved Orbit Stage & Bottom Mini Scrub Bar -->
        <div class="trending-stage-column">
            <div class="trending-orbit-scene" id="orbitScene-<?= e($trendingSectionId) ?>" aria-live="polite">
                <div class="trending-orbit-track" id="orbitTrack-<?= e($trendingSectionId) ?>">
                    <?php foreach ($trendingMovies as $idx => $m):
                        $mid = (int)$m['id'];
                        $rank = $idx + 1;
                        $ratingStr = isset($ratingsMap[$mid]) ? number_format($ratingsMap[$mid], 1) : '5.0';
                        $isFav = in_array($mid, $userFavIds, true);

                        // Server-side pre-render 3D transform so cards are already positioned before JS runs
                        $diff = $idx;
                        if ($diff > $totalCount / 2) $diff -= $totalCount;
                        $initialStyle = orbit_card_initial_style($diff);
                    ?>
                        <article class="orbit-movie-card<?= $idx === 0 ? ' is-active' : '' ?>"
                                 style="<?= $initialStyle ?>"
                                 data-index="<?= $idx ?>"
                                 data-id="<?= $mid ?>"
                                 data-rank="#<?= $rank ?> TRENDING"
                                 data-title="<?= e($m['title']) ?>"
                                 data-year="<?= e($m['release_year'] ?? '') ?>"
                                 data-genre="<?= e($m['genre_name'] ?? '') ?>"
                                 data-country="<?= e($m['country_name'] ?? '') ?>"
                                 data-type="<?= e($m['type'] ?? 'Movie') ?>"
                                 data-desc="<?= e($m['description'] ?? '') ?>"
                                 data-rating="<?= e($ratingStr) ?>"
                                 data-url="<?= url('movie.php?id=' . $mid) ?>"
                                 data-fav="<?= $isFav ? '1' : '0' ?>"
                                 tabindex="0"
                                 role="button"
                                 aria-label="#<?= $rank ?> <?= e($m['title']) ?>">
                            <div class="orbit-card-viewport">
                                <div class="orbit-card-media">
                                    <img src="<?= e($m['image_url']) ?>" alt="Poster for <?= e($m['title']) ?>" loading="lazy">
                                    <div class="orbit-card-glare"></div>
                                    <span class="orbit-tu-stamp">TU</span>
                                    <span class="orbit-rank-num-badge rank-<?= $rank ?>">#<?= $rank ?></span>
                                </div>
                                <div class="orbit-card-label">
                                    <span class="orbit-card-rank-small">TOP <?= $rank ?></span>
                                    <strong class="orbit-card-name"><?= e($m['title']) ?></strong>
                                    <span class="orbit-card-sub"><?= e($m['genre_name'] ?? '') ?> · <?= e($m['release_year'] ?? '') ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- BOTTOM MINI SCRUB BAR (as seen in video) -->
            <div class="trending-orbit-scrub-bar">
                <div class="orbit-scrub-track" id="orbitScrubTrack-<?= e($trendingSectionId) ?>">
                    <div class="orbit-scrub-thumb" id="orbitScrubThumb-<?= e($trendingSectionId) ?>"></div>
                    <?php foreach ($trendingMovies as $idx => $m): ?>
                        <button type="button"
                                class="orbit-scrub-dot<?= $idx === 0 ? ' active' : '' ?>"
                                data-index="<?= $idx ?>"
                                aria-label="Go to #<?= $idx + 1 ?> <?= e($m['title']) ?>"
                                title="#<?= $idx + 1 ?> <?= e($m['title']) ?>">
                            <span class="dot-num"><?= $idx + 1 ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

        <!--  (Top of Image 2) -->
        <div class="trending-cylinder-view" id="cylinderView-<?= e($trendingSectionId) ?>">
            <div class="trending-cylinder-scene" id="cylinderScene-<?= e($trendingSectionId) ?>">
                <div class="trending-cylinder-track" id="cylinderTrack-<?= e($trendingSectionId) ?>">
                    <?php foreach ($trendingMovies as $idx => $m):
                        $mid = (int)$m['id'];
                        $rank = $idx + 1;
                        $ratingStr = isset($ratingsMap[$mid]) ? number_format($ratingsMap[$mid], 1) : '5.0';
                    ?>
                        <article class="cylinder-movie-card<?= $idx === 0 ? ' is-active' : '' ?>"
                                 data-index="<?= $idx ?>"
                                 data-id="<?= $mid ?>"
                                 role="button"
                                 tabindex="0"
                                 aria-label="#<?= $rank ?> <?= e($m['title']) ?>">
                            <img class="cylinder-card-img" src="<?= e($m['image_url']) ?>" alt="<?= e($m['title']) ?>" loading="lazy">
                            <span class="cylinder-rank-badge">#<?= $rank ?></span>
                            <div class="cylinder-card-overlay">
                                <strong class="cylinder-card-title"><?= e($m['title']) ?></strong>
                                <div class="cylinder-card-meta">
                                    <span>★ <?= e($ratingStr) ?></span>
                                    <span>·</span>
                                    <span><?= e($m['genre_name'] ?? '') ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="cylinder-nav-controls">
                <button type="button" class="cylinder-nav-btn prev" id="cylinderPrev-<?= e($trendingSectionId) ?>" aria-label="Previous">‹</button>
                <button type="button" class="orbit-preview-btn" id="cylinderPreviewBtn-<?= e($trendingSectionId) ?>" aria-label="Preview trending title">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Preview</span>
                </button>
                <a class="orbit-watch-btn" id="cylinderWatchBtn-<?= e($trendingSectionId) ?>" href="<?= url('movie.php?id=' . $firstId) ?>" style="padding:9px 20px;">
                    <span>Watch Details</span>
                </a>
                <button type="button" class="cylinder-nav-btn next" id="cylinderNext-<?= e($trendingSectionId) ?>" aria-label="Next">›</button>
            </div>
        </div>

        <!-- MODE 3: SEMI-CIRCLE ARCH DIAL (Bottom of Image 2, Gather Here style) -->
        <div class="trending-arch-view" id="archView-<?= e($trendingSectionId) ?>">
            <div class="trending-arch-stage" id="archStage-<?= e($trendingSectionId) ?>">
                <!-- Center Spotlight Card -->
                <div class="arch-center-card" id="archCenterCard-<?= e($trendingSectionId) ?>">
                    <span class="arch-center-rank" id="archRank-<?= e($trendingSectionId) ?>">#1 TRENDING</span>
                    <h3 class="arch-center-title" id="archTitle-<?= e($trendingSectionId) ?>"><?= e($firstMovie['title']) ?></h3>
                    <p class="arch-center-desc" id="archDesc-<?= e($trendingSectionId) ?>"><?= e($firstMovie['description']) ?></p>
                    <div class="arch-center-actions">
                        <button type="button" class="arch-btn-preview" id="archPreviewBtn-<?= e($trendingSectionId) ?>" aria-label="Preview trending title">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <span>Preview</span>
                        </button>
                        <a class="arch-btn-primary" id="archWatchBtn-<?= e($trendingSectionId) ?>" href="<?= url('movie.php?id=' . $firstId) ?>">
                            <span>Explore title →</span>
                        </a>
                    </div>
                </div>

                <!-- Arch Tiles -->
                <?php foreach ($trendingMovies as $idx => $m):
                    $mid = (int)$m['id'];
                    $rank = $idx + 1;
                ?>
                    <div class="arch-tile-item<?= $idx === 0 ? ' is-active' : '' ?>"
                         data-index="<?= $idx ?>"
                         data-id="<?= $mid ?>"
                         title="#<?= $rank ?> <?= e($m['title']) ?>">
                        <img class="arch-tile-img" src="<?= e($m['image_url']) ?>" alt="<?= e($m['title']) ?>">
                        <span class="arch-tile-rank">#<?= $rank ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- UNIVERSAL QUICK PREVIEW MODAL (HARRY POTTER UI) -->
        <div class="hp-modal-backdrop" id="hpQuickModal-<?= e($trendingSectionId) ?>" aria-hidden="true" role="dialog" aria-modal="true">
            <div class="hp-modal-dialog">
                <button type="button" class="hp-modal-close-btn" id="hpCloseBtn-<?= e($trendingSectionId) ?>" aria-label="Close">✕</button>
                <div class="hp-modal-body" id="hpModalBody-<?= e($trendingSectionId) ?>"></div>
            </div>
        </div>
</section>

<script>
(function() {
  const sectionId = <?= json_encode($trendingSectionId) ?>;
  const section = document.getElementById(sectionId);
  if (!section) return;

  const track = section.querySelector('.trending-orbit-track');
  const scene = section.querySelector('.trending-orbit-scene');
  const cards = Array.from(track ? track.querySelectorAll('.orbit-movie-card') : []);
  if (!cards.length) return;

  const N = cards.length;
  let activeIndex = 0;
  let isInteracting = false;
  let autoTimer = null;
  let interactionResumeTimer = null;

  const activePanel = section.querySelector('.trending-active-card');
  const rankTag = activePanel ? activePanel.querySelector('[data-bind="rank"]') : null;
  const typeTag = activePanel ? activePanel.querySelector('[data-bind="type"]') : null;
  const heading = activePanel ? activePanel.querySelector('[data-bind="title"]') : null;
  const yearEl = activePanel ? activePanel.querySelector('[data-bind="year"]') : null;
  const genreEl = activePanel ? activePanel.querySelector('[data-bind="genre"]') : null;
  const countryEl = activePanel ? activePanel.querySelector('[data-bind="country"]') : null;
  const ratingEl = activePanel ? activePanel.querySelector('[data-bind="ratingVal"]') : null;
  const descEl = activePanel ? activePanel.querySelector('[data-bind="desc"]') : null;
  const linkEl = activePanel ? activePanel.querySelector('[data-bind="link"]') : null;
  const favBtn = activePanel ? activePanel.querySelector('[data-bind="favBtn"]') : null;
  const favInput = activePanel ? activePanel.querySelector('[data-bind="favInput"]') : null;
  const favForm = activePanel ? activePanel.querySelector('.orbit-fav-form') : null;

  const scrubTrack = section.querySelector('.orbit-scrub-track');
  const scrubThumb = section.querySelector('.orbit-scrub-thumb');
  const scrubDots = Array.from(section.querySelectorAll('.orbit-scrub-dot'));

  const prevBtn = section.querySelector('.orbit-arrow-btn.prev');
  const nextBtn = section.querySelector('.orbit-arrow-btn.next');

  function getCardTransform(diff, viewportWidth) {
    const isMobile = viewportWidth < 600;
    const isTablet = viewportWidth >= 600 && viewportWidth < 980;
    const xMult = isMobile ? 0.48 : (isTablet ? 0.72 : 1.0);
    const yMult = isMobile ? 0.58 : 1.0;

    if (diff === 0) {
      return {
        x: 0, y: 0, z: 70,
        rotX: 4, rotY: -8, rotZ: -2,
        scale: isMobile ? 0.95 : 1.06,
        opacity: 1, zIndex: 25,
        pointerEvents: 'auto', blur: 0
      };
    }
    if (diff === 1) {
      return {
        x: 175 * xMult, y: -48 * yMult, z: -30,
        rotX: 6, rotY: -22, rotZ: 6,
        scale: isMobile ? 0.78 : 0.90,
        opacity: 0.92, zIndex: 20,
        pointerEvents: 'auto', blur: 0
      };
    }
    if (diff === 2) {
      return {
        x: 325 * xMult, y: -92 * yMult, z: -130,
        rotX: 8, rotY: -30, rotZ: 11,
        scale: isMobile ? 0.65 : 0.78,
        opacity: 0.72, zIndex: 15,
        pointerEvents: 'auto', blur: 0
      };
    }
    if (diff === 3) {
      return {
        x: 450 * xMult, y: -128 * yMult, z: -230,
        rotX: 10, rotY: -36, rotZ: 15,
        scale: isMobile ? 0.52 : 0.66,
        opacity: 0.46, zIndex: 10,
        pointerEvents: 'auto', blur: 1
      };
    }
    if (diff === 4) {
      return {
        x: 560 * xMult, y: -152 * yMult, z: -330,
        rotX: 12, rotY: -40, rotZ: 18,
        scale: isMobile ? 0.42 : 0.54,
        opacity: 0.25, zIndex: 5,
        pointerEvents: 'auto', blur: 1.5
      };
    }
    if (diff === -1) {
      return {
        x: -165 * xMult, y: 52 * yMult, z: -30,
        rotX: 2, rotY: 16, rotZ: -7,
        scale: isMobile ? 0.78 : 0.90,
        opacity: 0.82, zIndex: 18,
        pointerEvents: 'auto', blur: 0
      };
    }
    if (diff === -2) {
      return {
        x: -290 * xMult, y: 105 * yMult, z: -130,
        rotX: 0, rotY: 26, rotZ: -12,
        scale: isMobile ? 0.62 : 0.76,
        opacity: 0.38, zIndex: 8,
        pointerEvents: 'auto', blur: 0.5
      };
    }

    const side = diff > 0 ? 1 : -1;
    return {
      x: side > 0 ? (680 * xMult) : (-380 * xMult),
      y: side > 0 ? (-175 * yMult) : (150 * yMult),
      z: -450, rotX: 0,
      rotY: side > 0 ? -45 : 35, rotZ: 0,
      scale: 0.35, opacity: 0, zIndex: 1,
      pointerEvents: 'none', blur: 2
    };
  }

  function render(index, animate = true) {
    activeIndex = (index % N + N) % N;
    const vpWidth = scene ? scene.clientWidth : 800;

    cards.forEach((card, i) => {
      let diff = ((i - activeIndex) % N + N) % N;
      if (diff > N / 2) diff -= N;

      const t = getCardTransform(diff, vpWidth);
      if (!animate) {
        card.style.transition = 'none';
      } else {
        card.style.transition = '';
      }

      card.style.transform = `translate3d(${t.x}px, ${t.y}px, ${t.z}px) rotateX(${t.rotX}deg) rotateY(${t.rotY}deg) rotateZ(${t.rotZ}deg) scale(${t.scale})`;
      card.style.opacity = String(t.opacity);
      card.style.zIndex = String(t.zIndex);
      card.style.pointerEvents = t.pointerEvents;
      card.style.filter = t.blur > 0 ? `blur(${t.blur}px)` : 'none';
      card.classList.toggle('is-active', diff === 0);
    });

    const activeCard = cards[activeIndex];
    if (activeCard && activePanel) {
      if (rankTag) rankTag.textContent = activeCard.dataset.rank || `#${activeIndex + 1} TRENDING`;
      if (typeTag) typeTag.textContent = activeCard.dataset.type || 'Movie';
      if (heading) heading.textContent = activeCard.dataset.title || '';
      if (yearEl) yearEl.textContent = activeCard.dataset.year || '';
      if (genreEl) genreEl.textContent = activeCard.dataset.genre || '';
      if (countryEl) countryEl.textContent = activeCard.dataset.country || '';
      if (ratingEl) ratingEl.textContent = activeCard.dataset.rating || '5.0';
      if (descEl) descEl.textContent = activeCard.dataset.desc || '';
      if (linkEl) linkEl.href = activeCard.dataset.url || '#';
      if (favInput) favInput.value = activeCard.dataset.id || '';
      if (favBtn) {
        const isFav = activeCard.dataset.fav === '1';
        favBtn.classList.toggle('active', isFav);
        favBtn.setAttribute('aria-pressed', isFav ? 'true' : 'false');
        favBtn.setAttribute('title', isFav ? 'Remove from favorites' : 'Add to favorites');
      }
    }

    scrubDots.forEach((dot, idx) => {
      dot.classList.toggle('active', idx === activeIndex);
    });
    const activeDot = scrubDots[activeIndex];
    if (activeDot && scrubThumb && scrubTrack) {
      const left = activeDot.offsetLeft;
      const width = activeDot.offsetWidth;
      scrubThumb.style.transform = `translateX(${left}px)`;
      scrubThumb.style.width = `${width}px`;
    }
  }

  function goTo(index) {
    render(index, true);
    resetAuto();
  }

  function startAuto() {
    stopAuto();
    autoTimer = setInterval(() => {
      if (!isInteracting) {
        goTo(activeIndex + 1);
      }
    }, 4500);
  }

  function stopAuto() {
    if (autoTimer) {
      clearInterval(autoTimer);
      autoTimer = null;
    }
  }

  function resetAuto() {
    stopAuto();
    if (interactionResumeTimer) clearTimeout(interactionResumeTimer);
    interactionResumeTimer = setTimeout(startAuto, 7000);
  }

  cards.forEach((card, i) => {
    card.addEventListener('click', e => {
      if (i === activeIndex) {
        const url = card.dataset.url;
        if (url) window.location.href = url;
      } else {
        e.preventDefault();
        goTo(i);
      }
    });
  });

  prevBtn?.addEventListener('click', () => goTo(activeIndex - 1));
  nextBtn?.addEventListener('click', () => goTo(activeIndex + 1));

  scrubDots.forEach((dot, idx) => {
    dot.addEventListener('click', () => goTo(idx));
  });

  section.addEventListener('mouseenter', () => { isInteracting = true; });
  section.addEventListener('mouseleave', () => { isInteracting = false; });

  if (scene) {
    let startX = 0;
    let isDragging = false;
    scene.addEventListener('pointerdown', e => {
      startX = e.clientX;
      isDragging = true;
    });
    window.addEventListener('pointerup', e => {
      if (!isDragging) return;
      isDragging = false;
      const deltaX = e.clientX - startX;
      if (Math.abs(deltaX) > 40) {
        if (deltaX < 0) {
          goTo(activeIndex + 1);
        } else {
          goTo(activeIndex - 1);
        }
      }
    });
  }

  section.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft') {
      e.preventDefault();
      goTo(activeIndex - 1);
    } else if (e.key === 'ArrowRight') {
      e.preventDefault();
      goTo(activeIndex + 1);
    }
  });

  favForm?.addEventListener('submit', async e => {
    e.preventDefault();
    const formData = new FormData(favForm);
    try {
      const resp = await fetch(favForm.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      if (resp.ok) {
        const activeCard = cards[activeIndex];
        const nowFav = activeCard.dataset.fav !== '1';
        activeCard.dataset.fav = nowFav ? '1' : '0';
        favBtn?.classList.toggle('active', nowFav);
        favBtn?.setAttribute('aria-pressed', nowFav ? 'true' : 'false');
      } else {
        favForm.submit();
      }
    } catch (err) {
      favForm.submit();
    }
  });

  window.addEventListener('resize', () => render(activeIndex, false));

  // Initial setup of scrub thumb width/position
  setTimeout(() => {
    const activeDot = scrubDots[activeIndex];
    if (activeDot && scrubThumb) {
      scrubThumb.style.transform = `translateX(${activeDot.offsetLeft}px)`;
      scrubThumb.style.width = `${activeDot.offsetWidth}px`;
    }
  }, 20);


  // Extended Movie Data for Quick Preview & Dynamic Modes
  const trendingData = <?= json_encode($trendingDataJs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

  // QUICK PREVIEW MODAL LOGIC (Harry Potter UI)
  const quickModal = section.querySelector('#hpQuickModal-' + sectionId);
  const quickModalBody = section.querySelector('#hpModalBody-' + sectionId);
  const quickModalClose = section.querySelector('#hpCloseBtn-' + sectionId);

  function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function renderStarIcons(count) {
    let out = '';
    for (let i = 1; i <= 5; i++) {
      out += `<svg class="star-svg${i <= count ? ' filled' : ''}" viewBox="0 0 24 24" width="18" height="18"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>`;
    }
    return out;
  }

  function openQuickPreview(idx) {
    const data = trendingData[idx];
    if (!data || !quickModalBody) return;

    const genresHtml = (data.genre_list || [data.genre || 'Movie']).map(g => `<span class="hp-genre-pill">${escapeHtml(g)}</span>`).join('');
    const starsHtml = renderStarIcons(Math.round(parseFloat(data.score_10) / 2));

    const hasVideo = !!data.video_url;
    const videoBgHtml = hasVideo ? `<video class="hp-hero-video-bg" autoplay muted loop playsinline preload="auto" src="${escapeHtml(data.video_url)}"></video>` : '';

    quickModalBody.innerHTML = `
      <div class="hp-movie-container" style="padding:0; max-width:100%;">
        <section class="hp-hero-banner${hasVideo ? ' has-video-bg' : ''}" style="background-image: url('${escapeHtml(data.image_url)}'); min-height: 380px; margin-top:0;">
          ${videoBgHtml}
          <div class="hp-hero-overlay"></div>
          <div class="hp-hero-content">
            <h1 class="hp-hero-title">${escapeHtml(data.title)}</h1>
            <div class="hp-hero-meta">
              <span>${escapeHtml(data.year)}</span>
              <span class="sep">•</span>
              <span class="hp-hero-badge">${escapeHtml(data.age_rating || 'PG-13')}</span>
              <span class="sep">•</span>
              <span>${escapeHtml(data.type)}</span>
              <span class="sep">•</span>
              <span>${escapeHtml(data.duration)}</span>
              <span class="sep">•</span>
              <span class="hp-hero-badge" style="background:rgba(212,175,55,0.25); border-color:var(--gold); color:var(--gold)">TOP #${data.rank} TRENDING</span>
            </div>
            <div class="hp-hero-actions">
              <a class="hp-btn-play" href="${escapeHtml(data.url)}">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                <span>Watch Movie</span>
              </a>
              <a class="hp-btn-trailer" href="${escapeHtml(data.url)}#reviews">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <span>Read Reviews</span>
              </a>
            </div>
          </div>
        </section>

        <div class="hp-info-header">
          <span class="hp-info-pill">ⓘ info</span>
        </div>

        <div class="hp-info-grid">
          <div class="hp-poster-card">
            <img class="hp-poster-img" src="${escapeHtml(data.image_url)}" alt="${escapeHtml(data.title)}">
            <div class="hp-poster-actions">
              <a class="hp-fav-toggle-btn${data.fav ? ' is-active' : ''}" href="${escapeHtml(data.url)}">
                ${data.fav ? '✓ Saved' : '+ Add to favorites'}
              </a>
              <a class="hp-heart-round-btn${data.fav ? ' is-active' : ''}" href="${escapeHtml(data.url)}" title="Favorite">
                <svg viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
              </a>
            </div>
            <div class="hp-poster-stars">${starsHtml}</div>
          </div>

          <div class="hp-meta-col">
            <div class="hp-field-group">
              <span class="hp-field-label">title:</span>
              <h2 class="hp-field-title">${escapeHtml(data.title)}</h2>
            </div>
            <div class="hp-field-group">
              <span class="hp-field-label">casts:</span>
              <p class="hp-field-text">${escapeHtml(data.casts)}</p>
            </div>
            <div class="hp-field-group">
              <span class="hp-field-label">creator:</span>
              <p class="hp-field-text">${escapeHtml(data.creator)}</p>
            </div>
            <div class="hp-field-group">
              <span class="hp-field-label">genre:</span>
              <div class="hp-genre-tags">
                ${genresHtml}
                <span class="hp-genre-pill">${escapeHtml(data.country || '')}</span>
              </div>
            </div>
            <div class="hp-field-group">
              <p class="hp-field-desc">${escapeHtml(data.description)}</p>
            </div>
          </div>

          <div class="hp-score-col">
            <div class="hp-circular-gauge">
              <div class="hp-dial-svg-wrap">
                <svg class="hp-dial-svg" viewBox="0 0 100 100">
                  <circle class="hp-dial-track" cx="50" cy="50" r="42" />
                  <circle class="hp-dial-progress" cx="50" cy="50" r="42" style="stroke-dashoffset: ${data.stroke_offset};" />
                </svg>
                <div class="hp-dial-center">
                  <span class="hp-dial-star">★</span>
                  <span class="hp-dial-number">${escapeHtml(data.score_10)}</span>
                  <span class="hp-dial-sub">out of 10</span>
                </div>
              </div>
              <p class="hp-dial-note">note: personal rating only</p>
            </div>

            <div class="hp-vinyl-container" title="${escapeHtml(data.soundtrack)}">
              <div class="hp-vinyl-sleeve">
                <img src="${escapeHtml(data.image_url)}" alt="Album Cover">
              </div>
              <div class="hp-vinyl-record">
                <div class="hp-vinyl-label">
                  <div class="hp-vinyl-hole"></div>
                </div>
              </div>
              <div class="hp-vinyl-label-text">Original Soundtrack</div>
            </div>
          </div>
        </div>

        <div style="margin-top:28px; text-align:center;">
          <a class="button" href="${escapeHtml(data.url)}" style="padding:11px 28px;">Go to full film page & reviews →</a>
        </div>
      </div>
    `;

    quickModal.classList.add('is-open');
    quickModal.setAttribute('aria-hidden', 'false');
  }

  function closeQuickPreview() {
    if (!quickModal) return;
    quickModal.classList.remove('is-open');
    quickModal.setAttribute('aria-hidden', 'true');
    const vid = quickModal.querySelector('video');
    if (vid) vid.pause();
  }

  quickModalClose?.addEventListener('click', closeQuickPreview);
  quickModal?.addEventListener('click', e => {
    if (e.target === quickModal) closeQuickPreview();
  });
  window.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeQuickPreview();
  });

  // Attach preview button in Orbit view
  const orbitPreviewBtn = section.querySelector('[data-action="quick-preview"]');
  orbitPreviewBtn?.addEventListener('click', () => {
    openQuickPreview(activeIndex);
  });

  // MODE SWITCHER LOGIC (Orbit, Cylinder Wall, Arch Dial)
  const modeSwitchBtns = Array.from(section.querySelectorAll('.trending-view-switch-btn'));
  const orbitShell = section.querySelector('.trending-orbit-shell');
  const cylinderView = section.querySelector('#cylinderView-' + sectionId);
  const archView = section.querySelector('#archView-' + sectionId);

  let currentMode = localStorage.getItem('tu_trending_view_mode') || 'orbit';

  function setTrendingMode(mode) {
    currentMode = mode;
    localStorage.setItem('tu_trending_view_mode', mode);

    modeSwitchBtns.forEach(btn => {
      const match = btn.dataset.switchMode === mode;
      btn.classList.toggle('is-active', match);
      btn.setAttribute('aria-pressed', match ? 'true' : 'false');
    });

    if (orbitShell) orbitShell.style.display = mode === 'orbit' ? '' : 'none';
    if (cylinderView) cylinderView.classList.toggle('is-active', mode === 'cylinder');
    if (archView) archView.classList.toggle('is-active', mode === 'arch');

    if (mode === 'cylinder') {
      updateCylinder(currentCylIndex);
    } else if (mode === 'arch') {
      layoutArch();
      updateArch(currentArchIndex);
    }
  }

  modeSwitchBtns.forEach(btn => {
    btn.addEventListener('click', () => setTrendingMode(btn.dataset.switchMode));
  });

  // MODE 2: 3D CYLINDER WALL LOGIC
  const cylTrack = section.querySelector('#cylinderTrack-' + sectionId);
  const cylCards = Array.from(cylTrack ? cylTrack.querySelectorAll('.cylinder-movie-card') : []);
  const cylPrev = section.querySelector('#cylinderPrev-' + sectionId);
  const cylNext = section.querySelector('#cylinderNext-' + sectionId);
  const cylPreviewBtn = section.querySelector('#cylinderPreviewBtn-' + sectionId);
  const cylWatchBtn = section.querySelector('#cylinderWatchBtn-' + sectionId);
  let currentCylIndex = 0;

  function updateCylinder(index) {
    currentCylIndex = (index % N + N) % N;
    const radius = 480;
    const angleStep = 26;

    cylCards.forEach((c, i) => {
      let diff = i - currentCylIndex;
      if (diff > N / 2) diff -= N;
      if (diff < -N / 2) diff += N;

      const angle = diff * angleStep;
      const isCenter = diff === 0;
      const scale = isCenter ? 1.08 : (Math.abs(diff) === 1 ? 0.92 : 0.78);
      const opacity = Math.abs(diff) > 3 ? 0 : (1 - Math.abs(diff) * 0.22);
      const zIndex = 30 - Math.abs(diff);

      c.style.transform = `rotateY(${angle}deg) translateZ(${radius}px) scale(${scale})`;
      c.style.opacity = String(opacity);
      c.style.zIndex = String(zIndex);
      c.style.pointerEvents = Math.abs(diff) <= 2 ? 'auto' : 'none';
      c.classList.toggle('is-active', isCenter);
    });

    const activeData = trendingData[currentCylIndex];
    if (activeData && cylWatchBtn) {
      cylWatchBtn.href = activeData.url;
    }
  }

  cylCards.forEach((card, idx) => {
    card.addEventListener('click', () => {
      if (idx === currentCylIndex) {
        openQuickPreview(idx);
      } else {
        updateCylinder(idx);
      }
    });
  });

  cylPrev?.addEventListener('click', () => updateCylinder(currentCylIndex - 1));
  cylNext?.addEventListener('click', () => updateCylinder(currentCylIndex + 1));
  cylPreviewBtn?.addEventListener('click', () => openQuickPreview(currentCylIndex));

  // MODE 3: SEMI-CIRCLE ARCH DIAL LOGIC
  const archStage = section.querySelector('#archStage-' + sectionId);
  const archTiles = Array.from(archStage ? archStage.querySelectorAll('.arch-tile-item') : []);
  const archRank = section.querySelector('#archRank-' + sectionId);
  const archTitle = section.querySelector('#archTitle-' + sectionId);
  const archDesc = section.querySelector('#archDesc-' + sectionId);
  const archPreviewBtn = section.querySelector('#archPreviewBtn-' + sectionId);
  const archWatchBtn = section.querySelector('#archWatchBtn-' + sectionId);
  let currentArchIndex = 0;

  function layoutArch() {
    if (!archStage || !archTiles.length) return;
    const stageW = archStage.clientWidth || 880;
    const centerX = stageW / 2;
    const centerY = 450;
    const radiusX = Math.min(380, stageW * 0.44);
    const radiusY = 240;

    const startDeg = 160;
    const endDeg = 20;
    const step = (startDeg - endDeg) / (N - 1);

    archTiles.forEach((tile, i) => {
      const deg = startDeg - (i * step);
      const rad = deg * Math.PI / 180;
      const x = centerX - radiusX * Math.cos(rad);
      const y = centerY - radiusY * Math.sin(rad);
      const rot = (90 - deg) * 0.7;

      tile.style.left = `${x}px`;
      tile.style.top = `${y}px`;
      tile.style.transform = `translate(-50%, -50%) rotate(${rot}deg)`;
    });
  }

  function updateArch(index) {
    currentArchIndex = (index % N + N) % N;
    archTiles.forEach((tile, i) => {
      tile.classList.toggle('is-active', i === currentArchIndex);
    });

    const activeData = trendingData[currentArchIndex];
    if (activeData) {
      if (archRank) archRank.textContent = `#${activeData.rank} TRENDING`;
      if (archTitle) archTitle.textContent = activeData.title;
      if (archDesc) archDesc.textContent = activeData.description;
      if (archWatchBtn) archWatchBtn.href = activeData.url;
    }
  }

  archTiles.forEach((tile, idx) => {
    tile.addEventListener('click', () => updateArch(idx));
  });

  archPreviewBtn?.addEventListener('click', () => openQuickPreview(currentArchIndex));

  // Initialize selected mode
  setTrendingMode(currentMode);

  startAuto();
})();
</script>
