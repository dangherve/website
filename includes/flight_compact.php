<?php
/** One flight-card layout, with a global pill for collapsed/expanded presets. */
?>
<div class="flight-compact" aria-labelledby="flight-compact-title">
    <div class="flight-heading">
        <div>
            <p class="flight-kicker">04 / <?= dang_flight_hours_escape($flightText['nav']) ?></p>
            <h2 id="flight-compact-title"><?= dang_flight_hours_escape($flightText['title']) ?></h2>
            <p><?= dang_flight_hours_escape($flightText['intro']) ?></p>
        </div>
        <nav class="flight-layout-switch" aria-label="<?= dang_flight_hours_escape($flightText['choose']) ?>" data-flight-switch>
            <a data-flight-view="compact" class="<?= $flightDesign === 'compact' ? 'is-current' : '' ?>"
               <?= $flightDesign === 'compact' ? 'aria-current="page"' : '' ?>
               href="<?= dang_flight_hours_escape(urlWith(['flight_design' => 'compact']) . '#flight-hours') ?>"><?= dang_flight_hours_escape($flightText['compact']) ?></a>
            <a data-flight-view="logbook" class="<?= $flightDesign === 'logbook' ? 'is-current' : '' ?>"
               <?= $flightDesign === 'logbook' ? 'aria-current="page"' : '' ?>
               href="<?= dang_flight_hours_escape(urlWith(['flight_design' => 'logbook']) . '#flight-hours') ?>"><?= dang_flight_hours_escape($flightText['logbook']) ?></a>
        </nav>
    </div>
    <div class="flight-compact-grid">
        <?php foreach (['airplane' => '✈', 'helicopter' => '🚁', 'uav' => null] as $id => $icon): ?>
            <?php
                $group = $flightHours['groups'][$id];
                $metrics = $id === 'uav' ? ['pic'] : ['pic', 'night', 'cross_country'];
            ?>
            <article class="flight-compact-card" aria-label="<?= dang_flight_hours_escape($flightText[$id]) ?>">
                <div class="flight-card-heading">
                    <span class="flight-card-icon" aria-hidden="true">
                        <?php if ($id === 'uav'): ?>
                            <img src="<?= dang_flight_hours_escape($basePath . '/assets/icons/drone.svg') ?>" width="54" height="54" alt="">
                        <?php else: ?><?= $icon ?><?php endif; ?>
                    </span>
                    <h3 class="flight-card-title"><?= dang_flight_hours_escape($flightText[$id]) ?></h3>
                    <p class="flight-hours-value"><?= dang_flight_hours_display($group['metrics']['total']) ?><?php if ($group['metrics']['total'] !== null): ?><small> h</small><?php endif; ?></p>
                    <p class="flight-total-caption"><?= dang_flight_hours_escape($flightText['total']) ?></p>
                </div>
                <div class="flight-card-global" aria-label="<?= dang_flight_hours_escape($flightText['metrics']) ?>">
                    <?php foreach ($metrics as $metric): ?>
                        <div class="flight-global-metric">
                            <span><?= dang_flight_hours_escape($flightText[$metric]) ?></span>
                            <strong><?= dang_flight_hours_display($group['metrics'][$metric]) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                <details class="flight-aircraft-toggle" <?= $flightDesign === 'logbook' ? 'open' : '' ?>>
                    <summary>
                        <span class="flight-expand-open"><?= dang_flight_hours_escape($flightText['expand']) ?></span>
                        <span class="flight-expand-closed"><?= dang_flight_hours_escape($flightText['collapse']) ?></span>
                        <span class="flight-expand-arrow" aria-hidden="true">⌄</span>
                    </summary>
                    <div class="flight-compact-details">
                        <h4><?= dang_flight_hours_escape($flightText['aircraft']) ?></h4>
                        <ul class="flight-aircraft-tree">
                            <?php foreach ($group['aircraft'] as $name => $hours): ?>
                                <li class="flight-aircraft-entry">
                                    <span><?= dang_flight_hours_escape($name) ?></span>
                                    <strong><?= dang_flight_hours_display($hours) ?><?php if ($hours !== null): ?> h<?php endif; ?></strong>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </details>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="flight-footnote"><?= dang_flight_hours_escape($flightText['note']) ?>
        <?php if ($flightHours['updated_at'] !== null): ?>
            · <?= dang_flight_hours_escape($flightText['updated']) ?>: <?= dang_flight_hours_escape($flightHours['updated_at']) ?>
        <?php else: ?>
            · <?= dang_flight_hours_escape($flightText['pending']) ?>
        <?php endif; ?>
    </p>
</div>
