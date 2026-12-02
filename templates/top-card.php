<?php
/**
 * Top Rank Movie Card (Netflix Top 10 style)
 * Variables expected:
 *   $rank (int 1..10)
 *   $m (array with movie row: id, title, type, image_url, genre_name, release_year, description)
 *   $cardRedirect (string for redirect on fav toggle)
 */
$cardId = (int)$m['id'];
$cardFavUser = current_user();
$cardFavActive = $cardFavUser ? is_favorite($cardId) : false;
$cardRedirect = $cardRedirect ?? 'movies.php?hot=1';
$meta = ($m['genre_name'] ?? '') . ' · ' . ($m['release_year'] ?? '');
?>
<div class="top10-item">
    <div class="top10-rank-glyph" aria-hidden="true"><?= $rank ?></div>
    <div class="top10-poster-wrap">
        <a class="top10-link" href="<?= url('movie.php?id=' . $cardId) ?>" aria-label="#<?= $rank ?> <?= e($m['title']) ?>">
            <img src="<?= e($m['image_url']) ?>" alt="Poster for <?= e($m['title']) ?>" loading="lazy">
            <span class="top10-tu-badge">TU</span>
            <?php if ($rank === 1): ?>
                <span class="top10-tag tag-top1">TOP 1</span>
            <?php elseif (($m['type'] ?? '') === 'Music Video'): ?>
                <span class="top10-tag tag-mv">MUSIC VIDEO</span>
            <?php elseif (($m['type'] ?? '') === 'Series'): ?>
                <span class="top10-tag tag-series">SERIES</span>
            <?php else: ?>
                <span class="top10-tag tag-movie">TOP 10</span>
            <?php endif; ?>
            <span class="poster-hover-info">
                <strong>#<?= $rank ?> <?= e($m['title']) ?></strong>
                <span><?= e($meta) ?></span>
                <small><?= e($m['description']) ?></small>
                <em>Watch details →</em>
            </span>
        </a>
        <?php if ($cardFavUser): ?>
            <form class="fav-form" method="post" action="<?= url('favorite-toggle.php') ?>">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="movie_id" value="<?= $cardId ?>">
                <input type="hidden" name="redirect" value="<?= e($cardRedirect) ?>">
                <button type="submit" class="fav-heart<?= $cardFavActive ? ' active' : '' ?>" aria-pressed="<?= $cardFavActive ? 'true' : 'false' ?>" aria-label="<?= $cardFavActive ? 'Remove from favorites' : 'Add to favorites' ?>" title="<?= $cardFavActive ? 'Remove from favorites' : 'Save to favorites' ?>"><?= heart_icon() ?></button>
            </form>
        <?php else: ?>
            <a class="fav-heart fav-login" href="<?= url('login.php') ?>" aria-label="Log in to save to favorites" title="Log in to save to favorites"><?= heart_icon() ?></a>
        <?php endif; ?>
    </div>
</div>
