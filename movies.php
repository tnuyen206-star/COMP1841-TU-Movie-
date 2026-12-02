<?php
require_once __DIR__ . '/includes/functions.php';

$isHot = !empty($_GET['hot']);
$search = trim((string)($_GET['q'] ?? ''));
$active = $isHot ? 'hot' : (($_GET['type'] ?? '') === 'Series' ? 'series' : (($_GET['type'] ?? '') === 'Movie' ? 'single' : (!empty($_GET['country']) ? 'countries' : 'genres')));

$conditions = [];
$params = [];
if ($isHot) {
    $conditions[] = 'm.is_hot=1';
}
if (!empty($_GET['type']) && in_array($_GET['type'], ['Movie', 'Series', 'Music Video'], true)) {
    $conditions[] = 'm.type=?';
    $params[] = $_GET['type'];
}
if (!empty($_GET['genre']) && ctype_digit($_GET['genre'])) {
    $conditions[] = 'm.genre_id=?';
    $params[] = $_GET['genre'];
}
if ($search !== '') {
    $conditions[] = "(LOWER(m.title) LIKE LOWER(?) OR LOWER(COALESCE(m.casts,'')) LIKE LOWER(?) OR LOWER(COALESCE(m.creator,'')) LIKE LOWER(?))";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if (!empty($_GET['country']) && ctype_digit($_GET['country'])) {
    redirect('countries.php?country=' . (int)$_GET['country']);
}

$movies = movie_query($conditions ? 'WHERE ' . implode(' AND ', $conditions) : '', $params);

// When viewing Trending, place titles in defined top trending rank order
if ($isHot) {
    sort_trending_movies($movies);
}

$genres = all_options('genres');
$countries = all_options('countries');
$pageTitle = $isHot ? 'Top 10 in Vietnam Today | TU Movie' : 'Explore films | TU';
require __DIR__ . '/templates/header.php';
?>

<?php if ($isHot): ?>
    <?php
    $trendingMovies = array_slice($movies, 0, 10);
    $trendingSectionId = 'trending-top';
    $trendingRedirect = 'movies.php?hot=1';
    require __DIR__ . '/templates/trending-orbit.php';
    ?>
<?php endif; ?>

<section class="content">
    <span class="eyebrow"><?= $isHot ? 'All trending titles' : 'TU movie library' ?></span>
    <h1 class="page-title"><?= $isHot ? 'Explore all trending titles' : 'Explore films' ?></h1>

    <form method="get" action="movies.php" class="search-filter-bar" role="search">
        <?php if ($isHot): ?><input type="hidden" name="hot" value="1"><?php endif; ?>
        <?php if (!empty($_GET['type'])): ?><input type="hidden" name="type" value="<?= e($_GET['type']) ?>"><?php endif; ?>
        <?php if (!empty($_GET['genre']) && ctype_digit($_GET['genre'])): ?><input type="hidden" name="genre" value="<?= e($_GET['genre']) ?>"><?php endif; ?>
        <label for="movieSearch" class="sr-only">Search films, casts, or creators</label>
        <input id="movieSearch" name="q" type="search" value="<?= e($search) ?>" placeholder="Search by film title, actor, or director..." autocomplete="off">
        <button class="button" type="submit">Search →</button>
        <?php if ($search !== ''): ?>
            <a class="button secondary" href="movies.php<?= !empty($_GET['genre']) && ctype_digit($_GET['genre']) ? '?genre=' . (int)$_GET['genre'] : '' ?>">Clear</a>
        <?php endif; ?>
    </form>

    <div class="filters">
        <a class="<?= empty($_GET) ? 'selected' : '' ?>" href="movies.php">All titles</a>
        <a class="<?= ($isHot) ? 'selected' : '' ?>" href="movies.php?hot=1<?= $search !== '' ? '&q=' . urlencode($search) : '' ?>">Trending</a>
        <a class="<?= (($_GET['type'] ?? '') === 'Series') ? 'selected' : '' ?>" href="movies.php?type=Series<?= $search !== '' ? '&q=' . urlencode($search) : '' ?>">Series</a>
        <a class="<?= (($_GET['type'] ?? '') === 'Movie') ? 'selected' : '' ?>" href="movies.php?type=Movie<?= $search !== '' ? '&q=' . urlencode($search) : '' ?>">Movies</a>
        <a class="<?= (($_GET['type'] ?? '') === 'Music Video') ? 'selected' : '' ?>" href="movies.php?type=Music+Video<?= $search !== '' ? '&q=' . urlencode($search) : '' ?>">Music Videos</a>
        <?php foreach ($genres as $g): ?>
        <a class="<?= (($_GET['genre'] ?? '') == $g['id']) ? 'selected' : '' ?>" href="movies.php?genre=<?= $g['id'] ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>"><?= e($g['name']) ?></a>
        <?php endforeach; ?>
    </div>
    <p class="meta"><?= count($movies) ?> titles found<?= $search !== '' ? ' for "' . e($search) . '"' : '' ?></p>
    <h2 class="sr-only">Catalogue results</h2>
    <div class="movie-grid" style="margin-top:22px">
        <?php
        $cardRedirect = 'movies.php' . (!empty($_GET) ? '?' . http_build_query($_GET) : '');
        foreach ($movies as $m):
            $meta = $m['genre_name'] . ' · ' . $m['country_name'];
            require __DIR__ . '/templates/movie-card.php';
        endforeach;
        ?>
    </div>
    <?php if (!$movies): ?>
    <p>No titles match this filter.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
