<?php
$rootDir = dirname(__DIR__, 2);
$services = require $rootDir . '/data/portfolio-data.php';

function sanitizeYoutubeId(string $videoId): string
{
    return preg_replace('/[^a-zA-Z0-9_-]/', '', $videoId) ?? '';
}

function mergeQueryString(string $defaultQuery, string $customQuery): string
{
    $defaultParams = [];
    $customParams = [];

    parse_str(ltrim($defaultQuery, '?'), $defaultParams);
    parse_str(ltrim($customQuery, '?'), $customParams);

    return http_build_query(array_merge($defaultParams, $customParams), '', '&', PHP_QUERY_RFC3986);
}

function buildVideoEmbedSrc(array $video): ?string
{
    $defaultQuery = 'autoplay=1&mute=1&playsinline=1';
    $platform = strtolower((string) ($video['platform'] ?? 'youtube'));

    if ($platform !== 'youtube' && $platform !== 'shorts') {
        return null;
    }

    $videoId = sanitizeYoutubeId((string) ($video['id'] ?? ''));
    if ($videoId === '') {
        return null;
    }

    $src = 'https://www.youtube.com/embed/' . $videoId;
    $query = mergeQueryString($defaultQuery, trim((string) ($video['query'] ?? '')));
    if ($query !== '') {
        $src .= '?' . $query;
    }

    return $src;
}

$serviceKey = isset($_GET['service']) ? strtolower(trim((string) $_GET['service'])) : 'aftermovie';
$currentService = $services[$serviceKey] ?? $services['aftermovie'];
$currentVideos = is_array($currentService['videos'] ?? null) ? $currentService['videos'] : [];

$companyName = 'LENSAKU CREATIVE';
$priceListUrl = 'http://linktr.ee/lensakupricelist';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($currentService['title'], ENT_QUOTES, 'UTF-8'); ?> | <?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="Halaman portofolio layanan video LENSAKU CREATIVE.">
    <link rel="stylesheet" href="./assets/css/site.css?v=<?php echo filemtime($rootDir . '/assets/css/site.css'); ?>">
    <link rel="stylesheet" href="./assets/css/portfolio.css?v=<?php echo filemtime($rootDir . '/assets/css/portfolio.css'); ?>">
</head>
<body>
<?php include $rootDir . '/view/layout/navbar.php'; ?>

<main class="ls-portfolio-page">
    <section class="ls-portfolio-hero">
        <div class="ls-container">
            <h1><?php echo htmlspecialchars($currentService['label'], ENT_QUOTES, 'UTF-8'); ?></h1>
        </div>
    </section>

    <section class="ls-portfolio-videos" aria-label="Daftar video portofolio">
        <div class="ls-container">
            <div class="ls-portfolio-grid">
                <?php foreach ($currentVideos as $index => $video): ?>
                    <?php
                    $embedSrc = buildVideoEmbedSrc(is_array($video) ? $video : []);
                    $videoTitle = htmlspecialchars((string) ($video['title'] ?? ('Video ' . ($index + 1))), ENT_QUOTES, 'UTF-8');
                    ?>
                    <?php if ($embedSrc): ?>
                        <iframe
                            class="ls-portfolio-video"
                            src="<?php echo htmlspecialchars($embedSrc, ENT_QUOTES, 'UTF-8'); ?>"
                            title="<?php echo $videoTitle; ?>"
                            frameborder="0"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                        </iframe>
                    <?php else: ?>
                        <div class="ls-video-placeholder">Placeholder Video <?php echo (int) $index + 1; ?> (16:9)</div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include $rootDir . '/view/layout/footer.php'; ?>
</body>
</html>
