<?php
declare(strict_types=1);

session_start();

$lang = ($_GET['lang'] ?? 'en') === 'fr' ? 'fr' : 'en';
$id = (string) ($_GET['id'] ?? '');
$content = require __DIR__ . '/data/' . $lang . '.php';
$mediaConfig = require __DIR__ . '/data/project_media.php';
$analyticsConfig = require __DIR__ . '/config/analytics.php';
require __DIR__ . '/includes/visit_logger.php';

$project = null;
foreach ($content['projects']['items'] as $entry) {
    if (($entry['id'] ?? '') === $id) {
        $project = $entry;
        break;
    }
}

if ($project === null) {
    http_response_code(404);
    $notFound = $lang === 'fr' ? 'Projet introuvable' : 'Project not found';
} else {
    $media = $mediaConfig[$id] ?? [];
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$cssVersion = (string) (filemtime(__DIR__ . '/assets/css/style.css') ?: '9');
header('Cache-Control: private, no-cache, must-revalidate');
?>
<!doctype html>
<html lang="<?= h($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h(($project['title'] ?? $notFound) . ' · Hervé Dang') ?></title>
    <meta name="description" content="<?= h((string) ($project['text'] ?? '')) ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= h($cssVersion) ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a class="brand" href="index.php?lang=<?= h($lang) ?>#projects">HERVÉ DANG<span>.</span></a>
        <div class="language" style="margin-left:auto">
            <a class="<?= $lang === 'en' ? 'active' : '' ?>" href="?lang=en&amp;id=<?= rawurlencode($id) ?>">EN</a>
            <span>/</span>
            <a class="<?= $lang === 'fr' ? 'active' : '' ?>" href="?lang=fr&amp;id=<?= rawurlencode($id) ?>">FR</a>
        </div>
    </div>
</header>
<main class="section project-page">
    <div class="container project-page-inner">
        <a href="index.php?lang=<?= h($lang) ?>#projects" class="project-link">← <?= h($lang === 'fr' ? 'Retour aux projets' : 'Back to projects') ?></a>
        <?php if ($project === null): ?>
            <h1><?= h($notFound) ?></h1>
        <?php else: ?>
            <p class="section-label" style="margin-top:32px"><?= h($project['type']) ?></p>
            <h1><?= h($project['title']) ?></h1>
            <p class="prose"><?= h($project['text']) ?></p>
            <?php if (!empty($media['cover'])): ?>
                <div class="project-page-cover"><img src="<?= h($media['cover']) ?>" alt="" loading="eager"></div>
                <?php if (($media['cover_is_concept'] ?? true) === true): ?>
                    <p class="small"><?= h($content['projects']['illustration_note']) ?></p>
                <?php endif; ?>
            <?php endif; ?>
            <div class="project-page-body">
                <h2><?= h($content['projects']['overview_heading']) ?></h2>
                <p><?= h($project['overview'] ?? $project['text']) ?></p>
                <?php if (!empty($project['details'])): ?>
                    <ul>
                        <?php foreach ($project['details'] as $detail): ?>
                            <li><?= h($detail) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <div class="tags">
                    <?php foreach ($project['tags'] as $tag): ?>
                        <span><?= h($tag) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php if (!empty($project['url'])): ?>
                    <p><a class="button primary" href="<?= h($project['url']) ?>" target="_blank" rel="noopener noreferrer"><?= h($content['projects']['web']) ?> ↗</a></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($media['items'])): ?>
                <h2><?= h($content['projects']['media_heading']) ?></h2>
                <div class="project-page-gallery">
                    <?php foreach ($media['items'] as $item): ?>
                        <figure>
                            <?php if (in_array($item['type'] ?? '', ['image', 'diagram'], true)): ?>
                                <img src="<?= h((string) ($item['src'] ?? '')) ?>" alt="" loading="lazy">
                            <?php elseif (($item['type'] ?? '') === 'video'): ?>
                                <video controls preload="metadata" playsinline <?= !empty($item['poster']) ? 'poster="' . h($item['poster']) . '"' : '' ?> src="<?= h((string) ($item['src'] ?? '')) ?>"></video>
                            <?php elseif (($item['type'] ?? '') === 'youtube' && preg_match('/^[A-Za-z0-9_-]{11}$/', (string) ($item['youtube_id'] ?? ''))): ?>
                                <p style="padding:18px"><a class="button primary" href="https://www.youtube.com/watch?v=<?= h($item['youtube_id']) ?>" target="_blank" rel="noopener noreferrer"><?= h($lang === 'fr' ? 'Regarder la vidéo' : 'Watch video') ?> ↗</a></p>
                            <?php endif; ?>
                            <figcaption><?= h((string) ($item['caption_' . $lang] ?? $item['caption'] ?? $content['projects']['illustration_note'])) ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
