<?php
declare(strict_types=1);

session_start();

$supportedLanguages = ['en', 'fr'];
$lang = $_GET['lang'] ?? 'en';
if (!in_array($lang, $supportedLanguages, true)) {
    $lang = 'en';
}

$content = require __DIR__ . "/data/{$lang}.php";
$analyticsConfig = require __DIR__ . '/config/analytics.php';
require __DIR__ . '/includes/visit_logger.php';

// Region is detected automatically: Americas (Letter) is the fallback.
// Only a positively identified European country switches to the Europe CV.
require_once __DIR__ . '/includes/cv_region.php';
$cvRegion = dangovh_selected_cv_region($analyticsConfig);
$technologyIcons = require __DIR__ . '/data/technology_icons.php';
$projectMedia = require __DIR__ . '/data/project_media.php';
$flightText = (require __DIR__ . '/data/flight_hours_text.php')[$lang];
require_once __DIR__ . '/includes/flight_hours.php';
$flightConfig = require __DIR__ . '/config/flight_hours.php';
$flightHours = dang_flight_hours_live($flightConfig);
$flightDesign = ($_GET['flight_design'] ?? '') === 'logbook' ? 'logbook' : 'compact';

// Bilingual text is stored in data/en.php and data/fr.php, while project media
// is intentionally language-independent (images should not contain text).
$projectDialogData = [];
foreach ($content['projects']['items'] as $project) {
    $id = $project['id'];
    $projectDialogData[$id] = array_merge($project, [
        'media' => $projectMedia[$id]['items'] ?? [],
        'cover' => $projectMedia[$id]['cover'] ?? '',
        'cover_is_concept' => $projectMedia[$id]['cover_is_concept'] ?? true,
    ]);
}


// Use the latest PDFs from the original site's PDF/working directory.
// Keeping these filenames means your existing LaTeX process can overwrite
// them without requiring any website code changes.
$cvSuffix = [
    'na' => ['en' => 'ca', 'fr' => 'qc'],
    'eu' => ['en' => 'en', 'fr' => 'fr'],
];
$cvProfiles = [
    'embedded' => 'emb',
    'avionics' => 'avio',
    'uav' => 'uav',
    'devops' => 'info',
    'pilot' => 'pilot',
];

function cvUrl(string $region, string $lang, string $role, array $cvSuffix, array $cvProfiles): string
{
    return 'PDF/working/cv_Herve_Dang_'
        . $cvProfiles[$role] . '_'
        . $cvSuffix[$region][$lang] . '.pdf';
}

// Compute URLs relative to the deployed folder, not hard-coded / paths.
$basePath = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')));
$basePath = $basePath === '/' ? '' : rtrim($basePath, '/');
$cssVersion = (string) (filemtime(__DIR__ . '/assets/css/style.css') ?: '8');
$jsVersion = (string) (filemtime(__DIR__ . '/assets/js/main.js') ?: '8');
$imageVersion = (string) (filemtime(__DIR__ . '/assets/images/hero-workspace.png') ?: '9');

// HTML should be revalidated; versioned static assets can be cached safely.
header('Cache-Control: private, no-cache, must-revalidate');

function urlWith(array $changes = []): string
{
    $params = $_GET;
    foreach ($changes as $key => $value) {
        $params[$key] = $value;
    }
    return '?' . http_build_query($params);
}
?>
<!doctype html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($content['meta']) ?>">
    <title><?= htmlspecialchars($content['firstname']) ?> <?= htmlspecialchars($content['hero']['lastname']) ?> · <?= htmlspecialchars($content['title']) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath . '/assets/css/style.css?v=' . $cssVersion) ?>">
    <?php if (($_GET['dev_colors'] ?? '') === '1'): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($basePath . '/assets/css/dev-color-lab.css?v=' . (filemtime(__DIR__ . '/assets/css/dev-color-lab.css') ?: '1')) ?>">
    <?php endif; ?>
    <!-- Minimal fallback prevents oversized icons if a static asset is unavailable. -->
    <style>
        .hero-social img { width: 24px; height: 24px; display: block; }
        .technology-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 14px; }
        .technology-item { min-width: 0; text-align: center; }
        .hero { background-size: cover; background-position: center; }
    </style>
</head>
<body
    data-dev-lab-css="<?= htmlspecialchars($basePath . '/assets/css/dev-color-lab.css?v=' . (filemtime(__DIR__ . '/assets/css/dev-color-lab.css') ?: '1')) ?>"
    data-dev-lab-js="<?= htmlspecialchars($basePath . '/assets/js/dev-color-lab.js?v=' . (filemtime(__DIR__ . '/assets/js/dev-color-lab.js') ?: '1')) ?>"
>
<header class="site-header">
    <div class="container nav">
        <a class="brand" href="#top">HERVÉ DANG<span>.</span></a>
        <button class="menu-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="<?= htmlspecialchars($content['nav']['menu']) ?>">
            <span></span><span></span><span></span>
        </button>
        <nav id="primary-nav" aria-label="<?= htmlspecialchars($content['nav']['navigation']) ?>">
            <a href="#about"><?= htmlspecialchars($content['nav']['about']) ?></a>
            <a href="#skills"><?= htmlspecialchars($content['nav']['skills']) ?></a>
            <a href="#experience"><?= htmlspecialchars($content['nav']['experience']) ?></a>
            <a href="#flight-hours"><?= htmlspecialchars($flightText['nav']) ?></a>
            <a href="#projects"><?= htmlspecialchars($content['nav']['projects']) ?></a>
            <a href="#cv"><?= htmlspecialchars($content['nav']['cv']) ?></a>
            <a href="#contact"><?= htmlspecialchars($content['nav']['contact']) ?></a>
        </nav>
        <div class="language" aria-label="Language selector">
            <a class="<?= $lang === 'en' ? 'active' : '' ?>" href="<?= urlWith(['lang' => 'en']) ?>">EN</a>
            <span>/</span>
            <a class="<?= $lang === 'fr' ? 'active' : '' ?>" href="<?= urlWith(['lang' => 'fr']) ?>">FR</a>
        </div>
    </div>
</header>

<main id="top">
    <section class="hero" aria-label="Introduction" style="background-image:url('<?= htmlspecialchars($basePath . '/assets/images/hero-workspace.png?v=' . $imageVersion) ?>')">
        <div class="hero-overlay"></div>
        <div class="hero-fade"></div>
        <div class="container hero-content">
            <div class="hero-copy">
                <p class="eyebrow"><?= htmlspecialchars($content['hero']['eyebrow']) ?></p>
                <h1 class="hero-name">
                    <span><?= htmlspecialchars($content['hero']['firstname']) ?></span>
                    <span><?= htmlspecialchars($content['hero']['lastname']) ?></span>
                </h1>
                <p class="hero-subtitle"><?= htmlspecialchars($content['hero']['lead_short']) ?></p>
                <div class="hero-social" aria-label="Social and contact links">
                    <a href="https://github.com/dangherve" aria-label="GitHub" title="GitHub" target="_blank" rel="noopener">
                        <img src="<?= htmlspecialchars($basePath . '/assets/icons/social/github.svg') ?>" alt="" width="24" height="24">
                    </a>
                    <a href="https://gitlab.com/dangherve" aria-label="GitLab" title="GitLab" target="_blank" rel="noopener">
                        <img src="<?= htmlspecialchars($basePath . '/assets/icons/social/gitlab.svg') ?>" alt="" width="24" height="24">
                    </a>
                    <a href="https://www.linkedin.com/in/herve-dang-64b8a61a" aria-label="LinkedIn" title="LinkedIn" target="_blank" rel="noopener">
                        <img src="<?= htmlspecialchars($basePath . '/assets/icons/social/linkedin.svg') ?>" alt="" width="24" height="24">
                    </a>
                    <a href="mailto:dang.herve@gmail.com" aria-label="<?= htmlspecialchars($content['email_label']) ?>" title="<?= htmlspecialchars($content['email_label']) ?>">
                        <img src="<?= htmlspecialchars($basePath . '/assets/icons/social/email.svg') ?>" alt="" width="24" height="24">
                    </a>
                </div>
                <div class="actions">
                    <a class="button primary" href="#about"><?= htmlspecialchars($content['hero']['explore']) ?></a>
                    <a class="button secondary" href="#cv"><?= htmlspecialchars($content['hero']['cv']) ?></a>
                </div>
            </div>
        </div>
        <a class="scroll-hint" href="#about" aria-label="Scroll to about">
            <span><?= htmlspecialchars($content['hero']['scroll']) ?></span>
            <strong>↓</strong>
        </a>
    </section>

    <section id="about" class="section">
        <div class="container two-col">
            <div>
                <p class="section-label">01 / <?= htmlspecialchars($content['nav']['about']) ?></p>
                <h2><?= htmlspecialchars($content['about']['title']) ?></h2>
            </div>
            <div class="prose">
                <p><?= htmlspecialchars($content['about']['text']) ?></p>
                <p><?= htmlspecialchars($content['about']['text2']) ?></p>
            </div>
        </div>
    </section>

    <section id="skills" class="section section-tint">
        <div class="container">
            <p class="section-label">02 / <?= htmlspecialchars($content['nav']['skills']) ?></p>
            <h2><?= htmlspecialchars($content['skills']['title']) ?></h2>
            <div class="technology-grid" aria-label="<?= htmlspecialchars($content['skills']['summary']) ?>">
                <?php foreach ($technologyIcons as $technology): ?>
                    <div class="technology-item" title="<?= htmlspecialchars($technology['name']) ?>">
                        <img class="technology-logo" src="<?= htmlspecialchars($basePath . '/assets/icons/' . $technology['icon']) ?>" alt="" width="44" height="44" loading="lazy" decoding="async">
                        <span class="technology-fallback" aria-hidden="true" hidden><?= htmlspecialchars($technology['mark']) ?></span>
                        <span class="technology-name"><?= htmlspecialchars($technology['name']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <h3 class="skills-detail-title"><?= htmlspecialchars($content['skills']['details_title']) ?></h3>
            <div class="skill-accordion">
                <?php foreach ($content['skills']['items'] as $skill): ?>
                    <details class="skill-detail">
                        <summary>
                            <span class="skill-index"><?= htmlspecialchars($skill['index']) ?></span>
                            <strong><?= htmlspecialchars($skill['title']) ?></strong>
                            <span class="summary-prompt"><?= htmlspecialchars($content['skills']['expand']) ?></span>
                            <span class="chevron" aria-hidden="true">⌄</span>
                        </summary>
                        <div class="skill-detail-content">
                            <p><?= htmlspecialchars($skill['text']) ?></p>
                            <div class="tags">
                                <?php foreach ($skill['tags'] as $tag): ?>
                                    <span><?= htmlspecialchars($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="experience" class="section experience-section">
        <div class="container">
            <p class="section-label">03 / <?= htmlspecialchars($content['nav']['experience']) ?></p>
            <h2><?= htmlspecialchars($content['experience']['title']) ?></h2>
            <?php foreach ($content['experience']['groups'] as $group): ?>
                <div class="experience-group">
                    <div class="group-heading">
                        <h3><?= htmlspecialchars($group['title']) ?></h3>
                        <p><?= htmlspecialchars($group['intro']) ?></p>
                    </div>
                    <div class="timeline">
                        <?php foreach ($group['items'] as $item): ?>
                            <article class="timeline-item">
                                <div class="date"><?= htmlspecialchars($item['date']) ?></div>
                                <div class="timeline-description">
                                    <h4><?= htmlspecialchars($item['title']) ?></h4>
                                    <p class="company"><?= htmlspecialchars($item['company']) ?></p>
                                    <p><?= htmlspecialchars($item['text']) ?></p>
                                    <?php if (!empty($item['details'])): ?>
                                        <details class="experience-more">
                                            <summary><?= htmlspecialchars($content['experience_expand']) ?> <span aria-hidden="true">+</span></summary>
                                            <ul class="experience-details">
                                                <?php foreach ($item['details'] as $detail): ?>
                                                    <li><?= htmlspecialchars($detail) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </details>
                                    <?php endif; ?>
                                    <?php if (!empty($item['tags'])): ?>
                                        <div class="tags" aria-label="Technologies">
                                            <?php foreach ($item['tags'] as $tag): ?>
                                                <span><?= htmlspecialchars($tag) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="flight-hours" class="section flight-section">
        <div class="container">
            <?php require __DIR__ . '/includes/flight_compact.php'; ?>
        </div>
    </section>

    <section id="projects" class="section project-section">
        <div class="container">
            <p class="section-label">05 / <?= htmlspecialchars($content['nav']['projects']) ?></p>
            <h2><?= htmlspecialchars($content['projects']['title']) ?></h2>
            <div class="project-grid">
                <?php foreach ($content['projects']['items'] as $project): ?>
                    <?php
                        $media = $projectMedia[$project['id']] ?? [];
                        $cover = $media['cover'] ?? '';
                        $detailUrl = 'project.php?lang=' . rawurlencode($lang) . '&id=' . rawurlencode($project['id']);
                    ?>
                    <article class="project-card">
                        <a class="project-cover" href="<?= htmlspecialchars($detailUrl) ?>" data-project-id="<?= htmlspecialchars($project['id']) ?>" aria-label="<?= htmlspecialchars($content['projects']['open'] . ': ' . $project['title']) ?>">
                            <?php if ($cover !== ''): ?>
                                <img src="<?= htmlspecialchars($basePath . '/' . $cover) ?>" alt="" loading="lazy" decoding="async">
                                <?php if (($media['cover_is_concept'] ?? true) === true): ?>
                                    <span class="project-image-note"><?= htmlspecialchars($content['projects']['not_photo']) ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="project-cover-fallback" aria-hidden="true">⌁</span>
                            <?php endif; ?>
                            <span class="project-zoom" aria-hidden="true">↗</span>
                        </a>
                        <div class="project-card-body">
                            <div class="project-top"><span><?= htmlspecialchars($project['type']) ?></span></div>
                            <h3><?= htmlspecialchars($project['title']) ?></h3>
                            <p><?= htmlspecialchars($project['text']) ?></p>
                            <div class="tags">
                                <?php foreach ($project['tags'] as $tag): ?>
                                    <span><?= htmlspecialchars($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="project-actions">
                                <a class="project-link" href="<?= htmlspecialchars($detailUrl) ?>" data-project-id="<?= htmlspecialchars($project['id']) ?>">
                                    <?= htmlspecialchars($content['projects']['open']) ?> <span aria-hidden="true">→</span>
                                </a>
                                <?php if (!empty($project['url'])): ?>
                                    <a class="project-external" href="<?= htmlspecialchars($project['url']) ?>" target="_blank" rel="noopener noreferrer">
                                        <?= htmlspecialchars($content['projects']['web']) ?> <span aria-hidden="true">↗</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <dialog id="project-dialog" class="project-dialog" aria-labelledby="project-dialog-title" aria-modal="true">
        <button class="project-dialog-close" type="button" aria-label="<?= htmlspecialchars($content['projects']['close']) ?>">×</button>
        <div class="project-dialog-media">
            <div class="project-dialog-slide" id="project-dialog-slide"></div>
            <div class="project-dialog-media-controls">
                <button id="project-previous" class="media-arrow" type="button" aria-label="<?= htmlspecialchars($content['projects']['prev']) ?>">←</button>
                <p class="project-dialog-caption" id="project-dialog-caption"></p>
                <button id="project-next" class="media-arrow" type="button" aria-label="<?= htmlspecialchars($content['projects']['next']) ?>">→</button>
            </div>
        </div>
        <div class="project-dialog-details">
            <p id="project-dialog-type" class="section-label"></p>
            <h2 id="project-dialog-title"></h2>
            <p id="project-dialog-description"></p>
            <h3><?= htmlspecialchars($content['projects']['overview_heading']) ?></h3>
            <p id="project-dialog-overview"></p>
            <ul id="project-dialog-bullets"></ul>
            <div class="tags" id="project-dialog-tags"></div>
            <a class="project-external" id="project-dialog-url" target="_blank" rel="noopener noreferrer" hidden><?= htmlspecialchars($content['projects']['web']) ?> ↗</a>
        </div>
    </dialog>
    <script id="project-data" type="application/json"><?= json_encode($projectDialogData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script id="project-strings" type="application/json"><?= json_encode([
        'illustration_note' => $content['projects']['illustration_note'],
        'media_empty' => $content['projects']['media_empty'],
        'lang' => $lang,
        'video_title' => $lang === 'fr' ? 'Vidéo du projet' : 'Project video',
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

    <section id="cv" class="section cv-section">
        <div class="container cv-layout">
            <div>
                <p class="section-label">06 / CV</p>
                <h2><?= htmlspecialchars($content['cv']['title']) ?></h2>
                <p><?= htmlspecialchars($content['cv']['text']) ?></p>
            </div>
            <div class="cv-selector">
                <div class="selector-label"><?= htmlspecialchars($content['cv']['role']) ?></div>
                <div class="role-grid cv-direct-links">
                    <?php foreach ($content['cv']['roles'] as $key => $label): ?>
                        <?php $pdfUrl = cvUrl($cvRegion, $lang, $key, $cvSuffix, $cvProfiles); ?>
                        <a href="<?= htmlspecialchars($basePath . '/' . $pdfUrl) ?>" target="_blank" rel="noopener" title="<?= htmlspecialchars($label) ?>">
                            <span><?= htmlspecialchars($label) ?></span>
                            <span class="cv-open-icon" aria-hidden="true">↗</span>
                        </a>
                    <?php endforeach; ?>
                </div>
                <p class="small"><?= htmlspecialchars($content['cv']['note']) ?></p>
            </div>
        </div>
    </section>

    <section id="contact" class="section contact">
        <div class="container">
            <p class="section-label">07 / <?= htmlspecialchars($content['contact']['label']) ?></p>
            <h2><?= htmlspecialchars($content['contact']['title']) ?></h2>
            <p><?= htmlspecialchars($content['contact']['text']) ?></p>
            <div class="contact-links">
                <a href="mailto:dang.herve@gmail.com"><?= htmlspecialchars($content['email_label']) ?></a>
                <a href="https://www.linkedin.com/in/herve-dang-64b8a61a" target="_blank" rel="noopener">LinkedIn</a>
                <a href="https://github.com/dangherve" target="_blank" rel="noopener">GitHub</a>
                <a href="https://gitlab.com/dangherve" target="_blank" rel="noopener">GitLab</a>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container footer-inner">
        <span>HERVÉ DANG · <?= date('Y') ?></span>
        <span>
            <?= htmlspecialchars($content['footer']) ?>
        </span>
    </div>
</footer>

<script src="<?= htmlspecialchars($basePath . '/assets/js/main.js?v=' . $jsVersion) ?>"></script>
<?php if (($_GET['dev_colors'] ?? '') === '1'): ?>
    <script src="<?= htmlspecialchars($basePath . '/assets/js/dev-color-lab.js?v=' . (filemtime(__DIR__ . '/assets/js/dev-color-lab.js') ?: '1')) ?>"></script>
<?php endif; ?>
</body>
</html>
