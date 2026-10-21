<?php
declare(strict_types=1);

$supportedLanguages = ['en', 'fr'];
$lang = $_GET['lang'] ?? 'en';
if (!in_array($lang, $supportedLanguages, true)) {
    $lang = 'en';
}

$role = $_GET['role'] ?? 'embedded';
$supportedRoles = ['embedded', 'avionics', 'uav', 'devops'];
if (!in_array($role, $supportedRoles, true)) {
    $role = 'embedded';
}

$content = require __DIR__ . "/data/{$lang}.php";

$cvFiles = [
    'en' => [
        'embedded' => 'cv/en/embedded.pdf',
        'avionics' => 'cv/en/avionics.pdf',
        'uav' => 'cv/en/uav.pdf',
        'devops' => 'cv/en/devops.pdf',
    ],
    'fr' => [
        'embedded' => 'cv/fr/embedded.pdf',
        'avionics' => 'cv/fr/avionics.pdf',
        'uav' => 'cv/fr/uav.pdf',
        'devops' => 'cv/fr/devops.pdf',
    ],
];

function urlWith(array $changes = []): string {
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
    <title><?= htmlspecialchars($content['name']) ?> · <?= htmlspecialchars($content['title']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a class="brand" href="#top">HERVÉ DANG<span>.</span></a>
        <nav>
            <a href="#about"><?= htmlspecialchars($content['nav']['about']) ?></a>
            <a href="#skills"><?= htmlspecialchars($content['nav']['skills']) ?></a>
            <a href="#experience"><?= htmlspecialchars($content['nav']['experience']) ?></a>
            <a href="#projects"><?= htmlspecialchars($content['nav']['projects']) ?></a>
            <a href="#cv"><?= htmlspecialchars($content['nav']['cv']) ?></a>
        </nav>
        <div class="language">
            <a class="<?= $lang === 'en' ? 'active' : '' ?>" href="<?= urlWith(['lang' => 'en']) ?>">EN</a>
            <span>/</span>
            <a class="<?= $lang === 'fr' ? 'active' : '' ?>" href="<?= urlWith(['lang' => 'fr']) ?>">FR</a>
        </div>
    </div>
</header>

<main id="top">
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">EMBEDDED · FIRMWARE · AVIONICS · UAV</p>
                <h1><?= htmlspecialchars($content['hero']['headline']) ?></h1>
                <p class="lead"><?= htmlspecialchars($content['hero']['lead']) ?></p>
                <div class="actions">
                    <a class="button primary" href="#cv"><?= htmlspecialchars($content['hero']['cv']) ?></a>
                    <a class="button secondary" href="#contact"><?= htmlspecialchars($content['hero']['contact']) ?></a>
                </div>
            </div>
            <aside class="hero-card">
                <div class="status"><span></span> <?= htmlspecialchars($content['hero']['status']) ?></div>
                <div class="terminal">
                    <div>&gt; ./profile --focus</div>
                    <strong>embedded-systems</strong>
                    <strong>avionics</strong>
                    <strong>uav / robotics</strong>
                    <strong>linux / devops</strong>
                    <div>&gt; ./mission --mode=build</div>
                </div>
            </aside>
        </div>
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
            <div class="skill-grid">
                <?php foreach ($content['skills']['items'] as $skill): ?>
                    <article class="skill-card">
                        <div class="skill-index"><?= htmlspecialchars($skill['index']) ?></div>
                        <h3><?= htmlspecialchars($skill['title']) ?></h3>
                        <p><?= htmlspecialchars($skill['text']) ?></p>
                        <div class="tags">
                            <?php foreach ($skill['tags'] as $tag): ?>
                                <span><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="experience" class="section">
        <div class="container">
            <p class="section-label">03 / <?= htmlspecialchars($content['nav']['experience']) ?></p>
            <h2><?= htmlspecialchars($content['experience']['title']) ?></h2>
            <div class="timeline">
                <?php foreach ($content['experience']['items'] as $item): ?>
                    <article class="timeline-item">
                        <div class="date"><?= htmlspecialchars($item['date']) ?></div>
                        <div>
                            <h3><?= htmlspecialchars($item['title']) ?></h3>
                            <p class="company"><?= htmlspecialchars($item['company']) ?></p>
                            <p><?= htmlspecialchars($item['text']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="projects" class="section section-tint">
        <div class="container">
            <p class="section-label">04 / <?= htmlspecialchars($content['nav']['projects']) ?></p>
            <h2><?= htmlspecialchars($content['projects']['title']) ?></h2>
            <div class="project-grid">
                <?php foreach ($content['projects']['items'] as $project): ?>
                    <article class="project-card">
                        <div class="project-top">
                            <span><?= htmlspecialchars($project['type']) ?></span>
                            <span><?= htmlspecialchars($project['year']) ?></span>
                        </div>
                        <h3><?= htmlspecialchars($project['title']) ?></h3>
                        <p><?= htmlspecialchars($project['text']) ?></p>
                        <div class="tags">
                            <?php foreach ($project['tags'] as $tag): ?>
                                <span><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="cv" class="section cv-section">
        <div class="container cv-layout">
            <div>
                <p class="section-label">05 / CV</p>
                <h2><?= htmlspecialchars($content['cv']['title']) ?></h2>
                <p><?= htmlspecialchars($content['cv']['text']) ?></p>
            </div>
            <div class="cv-selector">
                <div class="selector-label"><?= htmlspecialchars($content['cv']['language']) ?></div>
                <div class="segmented">
                    <a class="<?= $lang === 'en' ? 'active' : '' ?>" href="<?= urlWith(['lang' => 'en']) ?>">English</a>
                    <a class="<?= $lang === 'fr' ? 'active' : '' ?>" href="<?= urlWith(['lang' => 'fr']) ?>">Français</a>
                </div>

                <div class="selector-label"><?= htmlspecialchars($content['cv']['role']) ?></div>
                <div class="role-grid">
                    <?php foreach ($content['cv']['roles'] as $key => $label): ?>
                        <a class="<?= $role === $key ? 'active' : '' ?>" href="<?= urlWith(['role' => $key]) ?>">
                            <?= htmlspecialchars($label) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <a class="button primary download" href="<?= htmlspecialchars($cvFiles[$lang][$role]) ?>" target="_blank" rel="noopener">
                    <?= htmlspecialchars($content['cv']['download']) ?>
                </a>
                <p class="small"><?= htmlspecialchars($content['cv']['note']) ?></p>
            </div>
        </div>
    </section>

    <section id="contact" class="section contact">
        <div class="container">
            <p class="section-label">06 / <?= htmlspecialchars($content['contact']['label']) ?></p>
            <h2><?= htmlspecialchars($content['contact']['title']) ?></h2>
            <p><?= htmlspecialchars($content['contact']['text']) ?></p>
            <div class="contact-links">
                <a href="mailto:contact@dang.ovh">contact@dang.ovh</a>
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
        <span>Built with PHP · HTML · CSS · JavaScript</span>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
