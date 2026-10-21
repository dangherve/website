<?php
/**
 * Project visuals: all covers are conceptual illustrations, NOT project photos.
 * Replace any cover/items with your own image, video, or diagram files.
 *
 * Supported item types:
 * image, diagram: ['type'=>'image', 'src'=>'assets/projects/photo.webp']
 * video:          ['type'=>'video', 'src'=>'assets/projects/demo.mp4', 'poster'=>'assets/projects/demo.webp']
 * youtube:        ['type'=>'youtube', 'youtube_id'=>'11_character_id']
 *
 * A project may have no items at all; the detail view still works.
 */
return [
    'chipiecam' => [
        'cover' => 'assets/projects/chipiecam-concept.svg',
        'items' => [
            ['type' => 'diagram', 'src' => 'assets/projects/chipiecam-diagram.svg', 'is_concept' => true],
        ],
    ],
    'boardgamearena' => [
        'cover' => 'assets/projects/boardgames-concept.svg',
        'items' => [],
    ],
    'bike-lighting' => [
        'cover' => 'assets/projects/bike-concept.svg',
        'items' => [],
    ],
    'pilot-assistance' => [
        'cover' => 'assets/projects/avionics-concept.svg',
        'items' => [],
    ],
    'linux-infrastructure' => [
        'cover' => 'assets/projects/infrastructure-concept.svg',
        'items' => [
            ['type' => 'diagram', 'src' => 'assets/projects/infrastructure-diagram.svg', 'is_concept' => true],
        ],
    ],
    'weather-station' => [
        'cover' => 'assets/projects/weather-concept.svg',
        'items' => [],
    ],
];
