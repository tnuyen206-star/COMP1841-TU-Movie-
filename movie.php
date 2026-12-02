<?php
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$movie = $id ? movie_query('WHERE m.id=?', [$id]) : [];
$movie = $movie[0] ?? null;

if (!$movie) {
    http_response_code(404);
    exit('Film not found.');
}

// Track recently viewed film in cookie
record_recently_viewed_movie((int)$movie['id']);

$errors = [];
$reviewer = $comment = '';
$rating = 5;
$user = current_user();
$existingReview = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $user = require_member();
    $reviewer = trim($_POST['reviewer'] ?? '') ?: $user['username'];
    $comment = trim($_POST['comment'] ?? '');
    $rating = (int)($_POST['rating'] ?? 0);

    $reviewStmt = db()->prepare('SELECT * FROM reviews WHERE movie_id=? AND user_id=? AND status=?');
    $reviewStmt->execute([$id, (int)$user['id'], REVIEW_PENDING]);
    $existingReview = $reviewStmt->fetch();

    if (strlen($reviewer) < 2) $errors[] = 'Please enter your name.';
    if ($rating < 1 || $rating > 5) $errors[] = 'Choose a rating between 1 and 5.';
    if (strlen($comment) < 5) $errors[] = 'Your comment must be at least 5 characters.';

    if (!$errors) {
        if ($existingReview) {
            db()->prepare('UPDATE reviews SET reviewer=?, rating=?, comment=?, status=?, user_id=? WHERE id=?')
                ->execute([$reviewer, $rating, $comment, REVIEW_PENDING, (int)$user['id'], $existingReview['id']]);
        } else {
            db()->prepare('INSERT INTO reviews (movie_id, reviewer, rating, comment, status, user_id) VALUES (?,?,?,?,?,?)')
                ->execute([$id, $reviewer, $rating, $comment, REVIEW_PENDING, (int)$user['id']]);
        }
        flash('notice', 'Your review was sent to the admit for approval. It will be published once the admit accepts it.');
        redirect('movie.php?id=' . $id);
    }
}

$reviewsStmt = db()->prepare('SELECT id,reviewer,rating,comment,status,user_id,created_at FROM reviews WHERE movie_id=? ORDER BY created_at DESC, id DESC');
$reviewsStmt->execute([$id]);
$reviews = $reviewsStmt->fetchAll();

$approvedReviews = array_values(array_filter($reviews, fn($r) => ($r['status'] ?? REVIEW_APPROVED) === REVIEW_APPROVED));
$visibleReviews = array_values(array_filter($reviews, function ($r) use ($user) {
    $st = $r['status'] ?? REVIEW_APPROVED;
    if ($st === REVIEW_APPROVED || is_admit()) return true;
    return $user !== null && (int)($r['user_id'] ?? 0) === (int)$user['id'] && $st === REVIEW_PENDING;
}));

$sort = $_GET['sort'] ?? 'newest';
if ($sort === 'highest') {
    usort($visibleReviews, fn($a, $b) => ((int)$b['rating'] <=> (int)$a['rating']) ?: strcmp($b['created_at'], $a['created_at']));
} elseif ($sort === 'lowest') {
    usort($visibleReviews, fn($a, $b) => ((int)$a['rating'] <=> (int)$b['rating']) ?: strcmp($b['created_at'], $a['created_at']));
}

$ratingDist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
foreach ($approvedReviews as $ar) {
    $rv = max(1, min(5, (int)$ar['rating']));
    $ratingDist[$rv]++;
}

$avg = count($approvedReviews) ? array_sum(array_column($approvedReviews, 'rating')) / count($approvedReviews) : 0;
$avgPct = $avg ? round($avg / 5 * 100) : 0;
$favActive = $user ? is_favorite((int)$id) : false;

// Format duration
$dur = (int)($movie['duration'] ?? 0);
$hours = floor($dur / 60);
$mins = $dur % 60;
$durationStr = ($hours > 0 ? $hours . 'h ' : '') . ($mins > 0 ? $mins . 'm' : ($hours === 0 ? '0m' : ''));

// Score out of 10
$score10 = (float)($movie['score_10'] ?: ($avg ? round($avg * 2, 1) : 9.5));
$dashArray = 263.89;
$strokeOffset = round($dashArray * (1 - (min(10, max(0, $score10)) / 10)), 2);

// Genres list for tags
$genreList = array_filter(array_map('trim', explode(',', $movie['genre_name'] ?? '')));
if (empty($genreList)) {
    $genreList = [$movie['type'] ?? 'Movie'];
}

$hasVideo = !empty($movie['video_url']);
$heroBgUrl = !empty($movie['backdrop_url']) ? $movie['backdrop_url'] : $movie['image_url'];
$pageTitle = $movie['title'] . ' | TU REVIEWS';
require __DIR__ . '/templates/header.php';
?>

<!-- HERO CINEMATIC BANNER (Pinterest Harry Potter style: Full Bleed with Soft Ambient Bottom Fade) -->
<section class="hp-hero-banner<?= $hasVideo ? ' has-video-bg' : '' ?>" style="background-image: url('<?= e($heroBgUrl) ?>');" aria-label="<?= e($movie['title']) ?>">
    <?php if ($hasVideo): ?>
        <video class="hp-hero-video-bg" id="hpHeroVideo" autoplay muted loop playsinline preload="auto" poster="<?= e($heroBgUrl) ?>">
            <source src="<?= e($movie['video_url']) ?>" type="video/mp4">
        </video>
    <?php endif; ?>
    <div class="hp-hero-overlay" aria-hidden="true"></div>
    <div class="hp-hero-inner">
        <div class="hp-hero-content">
            <h1 class="hp-hero-title"><?= e($movie['title']) ?></h1>
            <div class="hp-hero-meta">
                <span><?= e($movie['release_year']) ?></span>
                <span class="sep">•</span>
                <span class="hp-hero-badge"><?= e($movie['age_rating'] ?: 'PG-13') ?></span>
                <span class="sep">•</span>
                <span><?= e($movie['type']) ?></span>
                <span class="sep">•</span>
                <span><?= e($durationStr) ?></span>
                <?php if ($movie['is_hot']): ?>
                    <span class="sep">•</span>
                    <span class="hp-hero-badge" style="background:rgba(212,175,55,0.25); border-color:var(--gold); color:var(--gold)">Trending</span>
                <?php endif; ?>
            </div>
            <div class="hp-hero-actions">
                <?php if ($hasVideo): ?>
                    <button type="button" class="hp-btn-play" id="hpTogglePlayBtn" aria-label="Play or pause video">
                        <svg id="hpPlayIcon" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" style="display:none;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        <svg id="hpPauseIcon" viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                        <span id="hpPlayPauseText">Pause</span>
                    </button>
                    <button type="button" class="hp-btn-control" id="hpToggleMuteBtn" aria-label="Mute or unmute sound">
                        <svg id="hpMutedIcon" viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
                        <svg id="hpSoundIcon" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" style="display:none;"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                        <span id="hpMuteText">Sound ON</span>
                    </button>
                <?php else: ?>
                    <a class="hp-btn-play" href="#reviews">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        <span>Play</span>
                    </a>
                <?php endif; ?>

                <button type="button" class="hp-btn-trailer" id="openTrailerBtn" aria-label="Watch full trailer/clip for <?= e($movie['title']) ?>">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2.18"/>
                        <line x1="7" y1="2" x2="7" y2="6"/>
                        <line x1="17" y1="2" x2="17" y2="6"/>
                        <line x1="2" y1="12" x2="22" y2="12"/>
                    </svg>
                    <span><?= $hasVideo ? 'Full Cinema' : 'Trailer' ?></span>
                </button>
            </div>
        </div>
    </div>
</section>

<div class="hp-movie-container">
    <!-- INFO HEADER BADGE -->
    <div class="hp-info-header">
        <span class="hp-info-pill">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
            info
        </span>
    </div>

    <!-- THREE-COLUMN INFO SECTION -->
    <div class="hp-info-grid">
        <!-- COLUMN 1: Poster & Favorites Action & Stars -->
        <div class="hp-poster-card">
            <img class="hp-poster-img" src="<?= e($movie['image_url']) ?>" alt="Poster for <?= e($movie['title']) ?>">
            <div class="hp-poster-actions">
                <?php if ($user): ?>
                    <form method="post" action="<?= url('favorite-toggle.php') ?>" style="display:flex; gap:8px; width:100%;">
                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="movie_id" value="<?= (int)$id ?>">
                        <input type="hidden" name="redirect" value="movie.php?id=<?= (int)$id ?>">
                        <button type="submit" class="hp-fav-toggle-btn<?= $favActive ? ' is-active' : '' ?>">
                            <?= $favActive ? '✓ Saved' : '+ Add to favorites' ?>
                        </button>
                        <button type="submit" class="hp-heart-round-btn<?= $favActive ? ' is-active' : '' ?>" title="<?= $favActive ? 'Remove from favorites' : 'Add to favorites' ?>">
                            <?= heart_icon() ?>
                        </button>
                    </form>
                <?php else: ?>
                    <a class="hp-fav-toggle-btn" href="<?= url('login.php') ?>">+ Add to favorites</a>
                    <a class="hp-heart-round-btn" href="<?= url('login.php') ?>" title="Log in to add to favorites"><?= heart_icon() ?></a>
                <?php endif; ?>
            </div>
            <div class="hp-poster-stars" aria-label="Rated <?= number_format($avg ?: 5, 1) ?> out of 5 stars">
                <?= star_icons((int)round($avg ?: 5)) ?>
            </div>
        </div>

        <!-- COLUMN 2: Key-Value Details (Title, Casts, Creator, Genres, Description) -->
        <div class="hp-meta-col">
            <div class="hp-field-group">
                <span class="hp-field-label">title:</span>
                <h2 class="hp-field-title"><?= e($movie['title']) ?></h2>
            </div>

            <div class="hp-field-group">
                <span class="hp-field-label">casts:</span>
                <p class="hp-field-text"><?= e($movie['casts'] ?: 'Leading ensemble cast & acclaimed performers') ?></p>
            </div>

            <div class="hp-field-group">
                <span class="hp-field-label">creator:</span>
                <p class="hp-field-text"><?= e($movie['creator'] ?: 'Acclaimed director & visionary team') ?></p>
            </div>

            <div class="hp-field-group">
                <span class="hp-field-label">genre:</span>
                <div class="hp-genre-tags">
                    <?php foreach ($genreList as $g): ?>
                        <span class="hp-genre-pill"><?= e($g) ?></span>
                    <?php endforeach; ?>
                    <span class="hp-genre-pill"><?= e($movie['country_name']) ?></span>
                </div>
            </div>

            <div class="hp-field-group" style="margin-top:6px;">
                <p class="hp-field-desc"><?= nl2br(e($movie['description'])) ?></p>
            </div>
        </div>

        <!-- COLUMN 3: Circular Score Gauge & Vinyl Soundtrack -->
        <div class="hp-score-col">
            <!-- Circular Rating Gauge (e.g. 8.4 / 10) -->
            <div class="hp-circular-gauge">
                <div class="hp-dial-svg-wrap">
                    <svg class="hp-dial-svg" viewBox="0 0 100 100" aria-hidden="true">
                        <circle class="hp-dial-track" cx="50" cy="50" r="42" />
                        <circle class="hp-dial-progress" cx="50" cy="50" r="42" style="stroke-dashoffset: <?= $strokeOffset ?>;" />
                    </svg>
                    <div class="hp-dial-center">
                        <span class="hp-dial-star">★</span>
                        <span class="hp-dial-number"><?= number_format($score10, 1) ?></span>
                        <span class="hp-dial-sub">out of 10</span>
                    </div>
                </div>
                <p class="hp-dial-note">note: personal rating only</p>
            </div>

            <!-- Soundtrack / Vinyl Record Card -->
            <div class="hp-vinyl-container" title="<?= e($movie['soundtrack'] ?: 'Original Motion Picture Soundtrack') ?>" aria-label="Original Soundtrack">
                <div class="hp-vinyl-sleeve">
                    <img src="<?= e($movie['image_url']) ?>" alt="Album Cover">
                </div>
                <div class="hp-vinyl-record" aria-hidden="true">
                    <div class="hp-vinyl-label">
                        <div class="hp-vinyl-hole"></div>
                    </div>
                </div>
                <div class="hp-vinyl-label-text">Original Soundtrack</div>
            </div>
        </div>
    </div>

    <!-- PHOTOS & STILLS GALLERY (Pinterest Style) -->
    <div class="hp-photos-section">
        <div class="hp-info-header" style="margin-top: 40px; margin-bottom: 16px;">
            <span class="hp-info-pill">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
                photos
            </span>
        </div>
        <div class="hp-photos-grid">
            <div class="hp-photo-card">
                <img src="<?= e($heroBgUrl) ?>" alt="<?= e($movie['title']) ?> backdrop">
            </div>
            <div class="hp-photo-card">
                <img src="<?= e($movie['image_url']) ?>" alt="<?= e($movie['title']) ?> poster">
            </div>
            <?php if ((int)$movie['id'] === 34): ?>
                <div class="hp-photo-card">
                    <img src="<?= url('assets/posters/wednesday-enid.jpg') ?>" alt="Wednesday and Enid at Nevermore">
                </div>
                <div class="hp-photo-card">
                    <img src="<?= url('assets/posters/wednesday-still.jpg') ?>" alt="Wednesday Addams close up">
                </div>
            <?php elseif ((int)$movie['id'] === 25): ?>
                <div class="hp-photo-card">
                    <img src="<?= url('assets/posters/obsession-willow.jpg') ?>" alt="One Wish Willow novelty charm">
                </div>
                <div class="hp-photo-card">
                    <img src="<?= url('assets/posters/obsession-candles.jpg') ?>" alt="Obsession candle ritual scene">
                </div>
                <div class="hp-photo-card">
                    <img src="<?= url('assets/posters/obsession-diner.jpg') ?>" alt="Bear and Nikki at the diner">
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- TRAILER MODAL -->
<div class="hp-trailer-backdrop" id="trailerModal" aria-hidden="true">
    <div class="hp-trailer-box">
        <button type="button" class="hp-modal-close-btn" id="closeTrailerBtn" aria-label="Close trailer">✕</button>
        <?php if (!empty($movie['video_url'])): ?>
            <video controls autoplay muted playsinline style="width:100%;height:100%;object-fit:cover;">
                <source src="<?= e($movie['video_url']) ?>" type="video/mp4">
            </video>
        <?php else: ?>
            <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:#fff;text-align:center;padding:20px;">
                <h3 style="font-family:var(--serif);font-size:28px;margin-bottom:10px;"><?= e($movie['title']) ?></h3>
                <p style="color:var(--muted);max-width:500px;margin-bottom:20px;">Official cinematic trailer preview. Experience the dramatic brilliance of <?= e($movie['title']) ?>.</p>
                <div style="display:flex;gap:12px;">
                    <a class="button" href="<?= url('movie.php?id=' . (int)$id . '#reviews') ?>">Join Discussion & Reviews</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ORIGINAL REVIEWS SECTION (Unchanged as requested: 'ở dưới vẫn giữ nguyên') -->
<section class="review-section" id="reviews">
    <div class="review-grid">
        <div>
            <span class="eyebrow">Reviews</span>
            <h2>What viewers think</h2>

            <?php if ($approvedReviews): ?>
            <div class="rating-summary-box" aria-label="Community rating distribution">
                <div class="rating-summary-avg">
                    <strong><?= number_format($avg, 1) ?></strong>
                    <span>out of 5 · <?= count($approvedReviews) ?> approved</span>
                </div>
                <div class="rating-bars">
                    <?php $totalApp = max(1, count($approvedReviews)); ?>
                    <?php for ($star = 5; $star >= 1; $star--): ?>
                        <?php $pct = round($ratingDist[$star] / $totalApp * 100); ?>
                        <div class="rating-bar-row">
                            <span class="rating-bar-lbl"><?= $star ?>★</span>
                            <div class="rating-bar-track"><div class="rating-bar-fill" style="width:<?= $pct ?>%"></div></div>
                            <span class="rating-bar-cnt"><?= $ratingDist[$star] ?></span>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="review-sort-bar" aria-label="Sort reviews">
                <span>Sort by:</span>
                <a class="<?= $sort === 'newest' ? 'selected' : '' ?>" href="<?= url('movie.php?id=' . (int)$id . '&sort=newest#reviews') ?>">Newest</a>
                <a class="<?= $sort === 'highest' ? 'selected' : '' ?>" href="<?= url('movie.php?id=' . (int)$id . '&sort=highest#reviews') ?>">Highest Rated</a>
                <a class="<?= $sort === 'lowest' ? 'selected' : '' ?>" href="<?= url('movie.php?id=' . (int)$id . '&sort=lowest#reviews') ?>">Lowest Rated</a>
            </div>

            <?php if ($visibleReviews): ?>
                <?php foreach ($visibleReviews as $review): ?>
                    <?php $isOwner = ($user !== null && (int)($review['user_id'] ?? 0) === (int)$user['id']); ?>
                    <article class="review-card">
                        <?php if (($review['status'] ?? REVIEW_APPROVED) === REVIEW_PENDING): ?>
                            <p class="review-status pending">Pending approval from the admit.</p>
                        <?php endif; ?>
                        <strong><?= e($review['reviewer']) ?></strong>
                        <div class="stars" aria-label="<?= (int)$review['rating'] ?> out of 5 stars">
                            <?= star_icons((int)$review['rating']) ?>
                        </div>
                        <p><?= nl2br(e($review['comment'])) ?></p>
                        <p class="meta"><?= e($review['created_at']) ?></p>
                        <?php if ($isOwner): ?>
                            <div class="review-owner-actions">
                                <details class="review-inline-edit">
                                    <summary>Edit</summary>
                                    <form method="post" action="<?= url('review-action.php') ?>" class="review-inline-form">
                                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="review_id" value="<?= (int)$review['id'] ?>">
                                        <input type="hidden" name="movie_id" value="<?= (int)$id ?>">
                                        <label for="edit-rating-<?= (int)$review['id'] ?>">Rating (1–5)</label>
                                        <select id="edit-rating-<?= (int)$review['id'] ?>" name="rating">
                                            <?php for ($sv = 5; $sv >= 1; $sv--): ?>
                                                <option value="<?= $sv ?>" <?= (int)$review['rating'] === $sv ? 'selected' : '' ?>><?= $sv ?> star<?= $sv > 1 ? 's' : '' ?></option>
                                            <?php endfor; ?>
                                        </select>
                                        <label for="edit-comment-<?= (int)$review['id'] ?>">Update review</label>
                                        <textarea id="edit-comment-<?= (int)$review['id'] ?>" name="comment" required minlength="5"><?= e($review['comment']) ?></textarea>
                                        <button class="button" type="submit">Save changes</button>
                                    </form>
                                </details>
                                <form method="post" action="<?= url('review-action.php') ?>" style="display:inline" onsubmit="return confirm('Delete your review?');">
                                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="review_id" value="<?= (int)$review['id'] ?>">
                                    <input type="hidden" name="movie_id" value="<?= (int)$id ?>">
                                    <button class="danger" type="submit">Delete</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="meta">Be the first person to review this title.</p>
            <?php endif; ?>
        </div>

        <div>
            <span class="eyebrow">Your review</span>
            <details class="review-toggle" open>
                <summary><span class="review-toggle-icon" aria-hidden="true">✎</span> Write a review</summary>
                <p class="meta">Tap the stars to rate, add your name and what you thought.</p>
                <?php if ($user !== null && $user['role'] === 'member'): ?>
                    <p class="meta">Your comment will be sent to the admit for approval before it is published.</p>
                <?php endif; ?>

                <?php foreach ($errors as $error): ?>
                    <p class="error"><?= e($error) ?></p>
                <?php endforeach; ?>

                <?php if ($user !== null && $user['role'] === 'member'): ?>
                    <form method="post" class="review-form">
                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                        <label for="reviewer">Name</label>
                        <input id="reviewer" name="reviewer" required minlength="2" value="<?= e($reviewer) ?>">
                        <fieldset class="star-rating-field">
                            <legend>Your rating</legend>
                            <div class="star-rating" role="radiogroup" aria-label="Your rating from 1 to 5 stars">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" id="star-<?= $i ?>" name="rating" value="<?= $i ?>" <?= $rating === $i ? 'checked' : '' ?>>
                                    <label for="star-<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>"><?= star_icon(true) ?></label>
                                <?php endfor; ?>
                            </div>
                        </fieldset>
                        <label for="comment">Your review</label>
                        <textarea id="comment" name="comment" required minlength="5" placeholder="What did you think of this film?"><?= e($comment) ?></textarea>
                        <button class="button" type="submit">Post review →</button>
                    </form>
                <?php elseif ($user !== null): ?>
                    <p class="meta">This area is for member accounts. Please log in with a member account to leave a review.</p>
                    <a class="button" href="<?= url('login.php') ?>">Log in →</a>
                <?php else: ?>
                    <p class="meta">Please <a href="<?= url('login.php') ?>">log in</a> or <a href="<?= url('register.php') ?>">create a member account</a> to leave a review.</p>
                <?php endif; ?>
            </details>
        </div>
    </div>
</section>

<script>
(function() {
    var heroVid = document.getElementById('hpHeroVideo');
    var playBtn = document.getElementById('hpTogglePlayBtn');
    var playIcon = document.getElementById('hpPlayIcon');
    var pauseIcon = document.getElementById('hpPauseIcon');
    var playText = document.getElementById('hpPlayPauseText');

    var muteBtn = document.getElementById('hpToggleMuteBtn');
    var mutedIcon = document.getElementById('hpMutedIcon');
    var soundIcon = document.getElementById('hpSoundIcon');
    var muteText = document.getElementById('hpMuteText');

    if (heroVid && playBtn) {
        playBtn.addEventListener('click', function() {
            if (heroVid.paused) {
                heroVid.play();
                if (playIcon) playIcon.style.display = 'none';
                if (pauseIcon) pauseIcon.style.display = 'block';
                if (playText) playText.textContent = 'Pause';
            } else {
                heroVid.pause();
                if (playIcon) playIcon.style.display = 'block';
                if (pauseIcon) pauseIcon.style.display = 'none';
                if (playText) playText.textContent = 'Play';
            }
        });
    }

    if (heroVid && muteBtn) {
        muteBtn.addEventListener('click', function() {
            if (heroVid.muted) {
                heroVid.muted = false;
                if (mutedIcon) mutedIcon.style.display = 'none';
                if (soundIcon) soundIcon.style.display = 'block';
                if (muteText) muteText.textContent = 'Mute';
            } else {
                heroVid.muted = true;
                if (mutedIcon) mutedIcon.style.display = 'block';
                if (soundIcon) soundIcon.style.display = 'none';
                if (muteText) muteText.textContent = 'Sound ON';
            }
        });
    }

    var openBtn = document.getElementById('openTrailerBtn');
    var modal = document.getElementById('trailerModal');
    var closeBtn = document.getElementById('closeTrailerBtn');

    if (openBtn && modal) {
        openBtn.addEventListener('click', function() {
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            var modalVid = modal.querySelector('video');
            if (modalVid) {
                modalVid.currentTime = 0;
                modalVid.muted = false;
                modalVid.play().catch(function(){});
            }
            if (heroVid) heroVid.pause();
        });
    }

    if (closeBtn && modal) {
        closeBtn.addEventListener('click', function() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            var vid = modal.querySelector('video');
            if (vid) vid.pause();
            if (heroVid) heroVid.play().catch(function(){});
        });
    }

    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                var vid = modal.querySelector('video');
                if (vid) vid.pause();
                if (heroVid) heroVid.play().catch(function(){});
            }
        });
    }
})();
</script>

<?php require __DIR__ . '/templates/footer.php'; ?>
