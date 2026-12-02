<?php
require_once __DIR__ . '/includes/functions.php';

$selectedCountryId = (!empty($_GET['country']) && ctype_digit((string)$_GET['country'])) ? (int)$_GET['country'] : 0;

// Fetch all countries and their movie counts
$stmt = db()->query("SELECT c.id, c.name, COUNT(m.id) AS movie_count FROM countries c LEFT JOIN movies m ON m.country_id = c.id GROUP BY c.id ORDER BY c.name");
$countries = $stmt->fetchAll(PDO::FETCH_ASSOC);

$countryFlags = [
    'Vietnam'        => '🇻🇳',
    'South Korea'    => '🇰🇷',
    'United States'  => '🇺🇸',
    'Japan'          => '🇯🇵',
    'China'          => '🇨🇳',
    'France'         => '🇫🇷',
    'United Kingdom' => '🇬🇧',
];

$selectedCountry = null;
if ($selectedCountryId > 0) {
    foreach ($countries as $c) {
        if ((int)$c['id'] === $selectedCountryId) {
            $selectedCountry = $c;
            break;
        }
    }
}

// Only query movies if a country has been clicked/selected
$movies = [];
if ($selectedCountry) {
    $movies = movie_query('WHERE m.country_id = ?', [$selectedCountryId]);
}

$pageTitle = $selectedCountry ? e($selectedCountry['name']) . ' Films | TU Movie' : 'Explore by Country | TU Movie';
$active    = 'countries';
require __DIR__ . '/templates/header.php';
?>

<style>
/* Country Explorer Styling */
.country-section {
  max-width: 1240px;
  margin: auto;
  padding: 48px 28px 72px;
}

.country-selector-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
  margin-top: 24px;
  margin-bottom: 36px;
}

.country-pill-item {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 12px 22px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid var(--line);
  color: var(--ink);
  font-weight: 600;
  font-size: 15px;
  text-decoration: none;
  transition: all 0.22s cubic-bezier(0.2, 0, 0, 1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  cursor: pointer;
}

[data-theme="light"] .country-pill-item {
  background: rgba(0, 0, 0, 0.04);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.country-pill-item:hover {
  transform: translateY(-2px);
  background: rgba(231, 185, 103, 0.14);
  border-color: var(--gold);
  color: var(--gold);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

.country-pill-item.selected {
  background: var(--gold);
  border-color: var(--gold);
  color: #181717;
  font-weight: 800;
  box-shadow: 0 8px 24px rgba(231, 185, 103, 0.4);
}

.country-pill-flag {
  font-size: 20px;
  line-height: 1;
}

.country-pill-count {
  font-size: 11px;
  font-weight: 700;
  padding: 2px 8px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.12);
  color: var(--muted);
}

[data-theme="light"] .country-pill-count {
  background: rgba(0, 0, 0, 0.08);
}

.country-pill-item.selected .country-pill-count {
  background: rgba(0, 0, 0, 0.2);
  color: #181717;
}

.country-empty-hint {
  text-align: center;
  padding: 72px 24px;
  border-radius: 24px;
  background: rgba(255, 255, 255, 0.02);
  border: 1px dashed var(--line);
  margin-top: 16px;
}

[data-theme="light"] .country-empty-hint {
  background: rgba(0, 0, 0, 0.02);
}

.country-empty-icon {
  font-size: 52px;
  margin-bottom: 14px;
  filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.25));
}

.country-empty-hint h3 {
  font-size: 22px;
  font-weight: 700;
  margin: 0 0 8px;
  color: var(--ink);
}

.country-empty-hint p {
  color: var(--muted);
  font-size: 15px;
  max-width: 480px;
  margin: 0 auto;
  line-height: 1.5;
}

.country-active-banner {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 16px;
  margin-top: 40px;
  margin-bottom: 20px;
  padding-bottom: 14px;
  border-bottom: 1px solid var(--line);
}

.country-clear-link {
  font-size: 13.5px;
  font-weight: 600;
  color: var(--gold);
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: opacity 0.2s;
}

.country-clear-link:hover {
  opacity: 0.8;
  text-decoration: underline;
}
</style>

<section class="country-section">
    <div>
        <span class="eyebrow">🌍 TU Movie Worldwide</span>
        <h1 class="page-title">Explore by Country</h1>
        <p class="meta" style="margin-top: 6px;">Select a country below to discover films and series from that region.</p>
    </div>

    <!-- CHỈ HIỂN THỊ TÊN CÁC NƯỚC (BẤM DÔ MỚI RA PHIM) -->
    <div class="country-selector-grid" role="navigation" aria-label="Country selection">
        <?php foreach ($countries as $c):
            $cid = (int)$c['id'];
            $isSelected = ($cid === $selectedCountryId);
            $flag = $countryFlags[$c['name']] ?? '🌐';
            $count = (int)$c['movie_count'];
        ?>
            <a class="country-pill-item<?= $isSelected ? ' selected' : '' ?>"
               href="<?= url('countries.php?country=' . $cid) ?>"
               aria-current="<?= $isSelected ? 'true' : 'false' ?>">
                <span class="country-pill-flag"><?= $flag ?></span>
                <span class="country-pill-name"><?= e($c['name']) ?></span>
                <span class="country-pill-count"><?= $count ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($selectedCountry): ?>
        <!-- KHI BẤM DÔ NƯỚC MỚI RA DANH SÁCH PHIM -->
        <div class="country-active-banner">
            <div>
                <span class="eyebrow">Region Selection</span>
                <h2 style="margin: 4px 0 0; font-size: clamp(22px, 3vw, 28px);">
                    <?= $countryFlags[$selectedCountry['name']] ?? '🌐' ?> <?= e($selectedCountry['name']) ?>
                </h2>
                <span class="meta" style="margin-top: 4px; display: inline-block;">
                    <?= count($movies) ?> <?= count($movies) === 1 ? 'title' : 'titles' ?> found
                </span>
            </div>
            <a class="country-clear-link" href="<?= url('countries.php') ?>">
                ✕ Deselect country
            </a>
        </div>

        <div class="movie-grid" style="margin-top: 24px;">
            <?php
            $cardRedirect = 'countries.php?country=' . $selectedCountryId;
            foreach ($movies as $m):
                $meta = ($m['genre_name'] ?? '') . ' · ' . ($m['release_year'] ?? '');
                require __DIR__ . '/templates/movie-card.php';
            endforeach;
            ?>
        </div>

        <?php if (!$movies): ?>
            <p style="margin-top: 24px; color: var(--muted);">No titles currently available for this country.</p>
        <?php endif; ?>

    <?php else: ?>
        <!-- TRẠNG THÁI BAN ĐẦU: CHỈ CÓ TÊN CÁC NƯỚC, CHƯA BẤM THÌ CHƯA RA PHIM -->
        <div class="country-empty-hint">
            <div class="country-empty-icon">🌍</div>
            <h3>Please select a country</h3>
            <p>Click on any country name above to see the films produced in that country.</p>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/templates/footer.php'; ?>
