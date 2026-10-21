<?php
declare(strict_types=1);

session_start();
$config = require __DIR__ . '/../config/analytics.php';
require_once __DIR__ . '/../includes/analytics_storage.php';

if (isset($_GET['logout'])) {
    unset($_SESSION['analytics_authenticated']);
    header('Location: analytics.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');
    if ($config['dashboard_password'] !== 'change-this-password' && hash_equals((string) $config['dashboard_password'], $password)) {
        session_regenerate_id(true);
        $_SESSION['analytics_authenticated'] = true;
        header('Location: analytics.php');
        exit;
    }
    $error = 'Invalid password.';
}

$authenticated = !empty($_SESSION['analytics_authenticated']);
$records = [];
$totalVisits = 0;
$uniqueVisitors = 0;
$countries = [];
$days = [];

if ($authenticated) {
    if (($config['storage'] ?? 'jsonl') === 'mariadb') {
        $pdo = dangovh_analytics_db($config);
        if ($pdo !== null) {
            try {
                $totals = $pdo->query('SELECT COUNT(*) AS total, COUNT(DISTINCT visitor_hash) AS unique_visitors FROM site_visits')->fetch();
                $totalVisits = (int) $totals['total'];
                $uniqueVisitors = (int) $totals['unique_visitors'];
                $records = $pdo->query('SELECT visited_at AS timestamp, path, lang, visitor_hash, city, region, country, referer FROM site_visits ORDER BY visited_at DESC LIMIT 100')->fetchAll();
                foreach ($records as &$row) {
                    $row['timestamp'] = str_replace(' ', 'T', (string) $row['timestamp']) . 'Z';
                }
                unset($row);
                foreach ($pdo->query('SELECT country, COUNT(*) AS visits FROM site_visits WHERE LENGTH(country) > 0 GROUP BY country ORDER BY visits DESC LIMIT 8') as $row) {
                    $countries[(string) $row['country']] = (int) $row['visits'];
                }
                foreach ($pdo->query('SELECT DATE(visited_at) AS date, COUNT(*) AS visits FROM site_visits GROUP BY DATE(visited_at) ORDER BY date DESC LIMIT 10') as $row) {
                    $days[(string) $row['date']] = (int) $row['visits'];
                }
            } catch (PDOException $exception) {
                error_log('dang.ovh analytics report failed: ' . $exception->getMessage());
            }
        }
    } elseif (is_file($config['log_file'])) {
        $lines = file($config['log_file'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            $row = json_decode($line, true);
            if (is_array($row)) {
                $records[] = $row;
            }
        }
        $records = array_reverse($records);
        $totalVisits = count($records);
        $ids = array_filter(array_map(
            static fn(array $row): string => (string) ($row['visitor_hash'] ?? $row['ip'] ?? ''),
            $records
        ));
        $uniqueVisitors = count(array_unique($ids));
        foreach ($records as $row) {
            $country = trim((string) ($row['country'] ?? ''));
            if ($country !== '') {
                $countries[$country] = ($countries[$country] ?? 0) + 1;
            }
            $date = substr((string) ($row['timestamp'] ?? ''), 0, 10);
            if ($date !== '') {
                $days[$date] = ($days[$date] ?? 0) + 1;
            }
        }
        arsort($countries);
        krsort($days);
        $countries = array_slice($countries, 0, 8, true);
        $days = array_slice($days, 0, 10, true);
    }
}
$topCountries = $countries;
$recentDays = $days;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars((string) $config['dashboard_title']) ?></title>
    <style>
        :root { --bg:#f4f8fc; --panel:#ffffff; --line:#d8e3ef; --text:#17304a; --muted:#5b7088; --blue:#1690e9; --blue-dark:#0e5ea8; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter,Arial,sans-serif; background:var(--bg); color:var(--text); }
        .wrap { width:min(calc(100% - 32px), 1180px); margin:0 auto; padding:32px 0 60px; }
        .panel { background:var(--panel); border:1px solid var(--line); border-radius:16px; padding:24px; box-shadow:0 12px 40px rgba(18,54,91,.06); }
        h1,h2 { margin:0 0 16px; }
        p { color:var(--muted); }
        .stats { display:grid; grid-template-columns:repeat(3, 1fr); gap:16px; margin:24px 0; }
        .stat { padding:20px; border:1px solid var(--line); border-radius:14px; background:#fbfdff; }
        .stat strong { display:block; font-size:2rem; color:var(--blue-dark); }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin:20px 0; }
        ul { margin:0; padding-left:18px; }
        li { margin:7px 0; }
        table { width:100%; border-collapse:collapse; font-size:.92rem; }
        th,td { text-align:left; padding:10px 8px; border-bottom:1px solid var(--line); vertical-align:top; }
        th { color:var(--blue-dark); font-size:.82rem; text-transform:uppercase; letter-spacing:.06em; }
        .topbar { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:20px; }
        .button { display:inline-block; padding:10px 14px; border-radius:10px; background:var(--blue); color:#fff; text-decoration:none; border:none; cursor:pointer; }
        .button.secondary { background:#e7f4ff; color:var(--blue-dark); }
        input[type=password] { width:100%; padding:12px 14px; border:1px solid var(--line); border-radius:10px; font-size:1rem; }
        form { display:grid; gap:12px; max-width:380px; }
        .error { color:#c62828; font-weight:700; }
        .muted { color:var(--muted); }
        code { background:#edf5fc; padding:2px 6px; border-radius:6px; }
        @media (max-width: 900px) { .stats, .grid { grid-template-columns:1fr; } .topbar { flex-direction:column; align-items:flex-start; } }
    </style>
</head>
<body>
<div class="wrap">
    <?php if (!$authenticated): ?>
        <div class="panel">
            <h1><?= htmlspecialchars((string) $config['dashboard_title']) ?></h1>
            <p>Protected analytics dashboard. Configure <code>DANG_ANALYTICS_PASSWORD</code> or edit <code>config/analytics.php</code> before use. The default placeholder password is rejected.</p>
            <?php if ($error !== ''): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <form method="post">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
                <button class="button" type="submit">Open dashboard</button>
            </form>
        </div>
    <?php else: ?>
        <div class="topbar">
            <div>
                <h1><?= htmlspecialchars((string) $config['dashboard_title']) ?></h1>
                <p class="muted">Visit data is stored in the selected storage mode and enriched with approximate location from ipwho.is.</p>
            </div>
            <a class="button secondary" href="?logout=1">Log out</a>
        </div>

        <div class="stats">
            <div class="stat"><span>Total visits</span><strong><?= $totalVisits ?></strong></div>
            <div class="stat"><span>Approx. visitors</span><strong><?= $uniqueVisitors ?></strong></div>
            <div class="stat"><span>Countries</span><strong><?= count($countries) ?></strong></div>
        </div>

        <div class="grid">
            <div class="panel">
                <h2>Top countries</h2>
                <?php if ($topCountries === []): ?>
                    <p>No data yet.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($topCountries as $country => $count): ?>
                            <li><?= htmlspecialchars((string) $country) ?> — <?= (int) $count ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="panel">
                <h2>Recent days</h2>
                <?php if ($recentDays === []): ?>
                    <p>No data yet.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($recentDays as $day => $count): ?>
                            <li><?= htmlspecialchars((string) $day) ?> — <?= (int) $count ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="panel">
            <h2>Recent visits</h2>
            <?php if ($records === []): ?>
                <p>No visits recorded yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date / time</th>
                            <th>Location</th>
                            <th>Visitor ID</th>
                            <th>Path</th>
                            <th>Lang</th>
                            <th>Referrer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($records, 0, 100) as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) ($row['timestamp'] ?? '')) ?></td>
                                <td>
                                    <?= htmlspecialchars(trim(implode(', ', array_filter([
                                        (string) ($row['city'] ?? ''),
                                        (string) ($row['region'] ?? ''),
                                        (string) ($row['country'] ?? ''),
                                    ])))) ?>
                                </td>
                                <td><?= htmlspecialchars(substr((string) ($row['visitor_hash'] ?? $row['ip'] ?? ''), 0, 12)) ?></td>
                                <td><?= htmlspecialchars((string) ($row['path'] ?? '')) ?></td>
                                <td><?= htmlspecialchars((string) ($row['lang'] ?? '')) ?></td>
                                <td><?= htmlspecialchars((string) ($row['referer'] ?? '')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
