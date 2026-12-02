<?php
/**
 * Reusable movie card with a favourite (heart) toggle.
 * Expects: $m (movie row from movie_query/favorite_movies), $meta (string),
 *          $cardRedirect (local path to return to after toggling, e.g. 'index.php').
 */
$cardId = (int)$m['id'];
$cardFavUser = current_user();
$cardFavActive = $cardFavUser ? is_favorite($cardId) : false;
$cardRedirect = $cardRedirect ?? 'movies.php';
?>
<div class="movie-card">
    <div class="poster">
        <a class="poster-link" href="<?= url('movie.php?id=' . $cardId) ?>" aria-label="View <?= e($m['title']) ?>">
            <img src="<?= e($m['image_url']) ?>" alt="Poster for <?= e($m['title']) ?>" loading="lazy">
            <span class="poster-hover-info"><strong><?= e($m['title']) ?></strong><span><?= e($meta) ?></span><small><?= e($m['description']) ?></small><em>View details →</em></span>
        </a>
        <?php if ($m['is_hot']): ?><span class="tag">Trending</span><?php endif; ?>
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
    <a class="movie-card-body" href="<?= url('movie.php?id=' . $cardId) ?>"><h3><?= e($m['title']) ?></h3><p class="meta"><?= e($meta) ?></p></a>
</div>
