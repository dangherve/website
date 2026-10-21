<?php
return [
    'name' => 'Hervé Dang',
    'title' => 'Développeur embarqué & avionique',
    'meta' => 'Hervé Dang — développeur embarqué, firmware, avionique, UAV et DevOps, et pilote.',
    'nav' => [
        'about' => 'À propos',
        'skills' => 'Compétences',
        'experience' => 'Expérience',
        'projects' => 'Projets',
        'cv' => 'CV',
    ],
    'hero' => [
        'headline' => 'Des logiciels qui relient code, matériel et aviation.',
        'lead' => 'Ingénieur logiciel, développeur embarqué et firmware, développeur avionique, développeur UAV et pilote. Je travaille à l’interface entre le logiciel et les systèmes réels.',
        'cv' => 'Choisir un CV',
        'contact' => 'Me contacter',
        'status' => 'À L’ÉCOUTE D’OPPORTUNITÉS',
    ],
    'about' => [
        'title' => 'Pas uniquement développeur web.',
        'text' => 'Mon parcours se situe à l’intersection du logiciel, des systèmes embarqués, de l’aéronautique et des systèmes autonomes. J’aime comprendre le système dans son ensemble, des besoins et de l’architecture jusqu’au firmware, à l’intégration, aux essais et au déploiement.',
        'text2' => 'Je maintiens également des infrastructures Linux et des environnements de développement, ce qui m’apporte une vision DevOps pratique lorsque les logiciels doivent fonctionner de manière fiable en dehors de la machine de développement.',
    ],
    'skills' => [
        'title' => 'Une boîte à outils orientée systèmes.',
        'items' => [
            ['index' => '01', 'title' => 'Embarqué & Firmware', 'text' => 'Développement bas niveau et intégration matériel/logiciel pour microcontrôleurs, SBC et systèmes Linux embarqués.', 'tags' => ['C / C++', 'Python', 'RTOS', 'Bare metal', 'I2C / SPI / UART', 'Yocto / Buildroot']],
            ['index' => '02', 'title' => 'Avionique', 'text' => 'Systèmes aéronautiques, logiciels avioniques, simulation, exigences, intégration et développement orienté sécurité.', 'tags' => ['DO-178B/C', 'SCADE', 'MATLAB / Simulink', 'FPGA / PLD', 'Intégration système']],
            ['index' => '03', 'title' => 'UAV & Robotique', 'text' => 'Systèmes de vol, contrôle sol, simulation et intégration de calculateurs embarqués pour drones et robots.', 'tags' => ['Pixhawk', 'QGroundControl', 'SITL / HITL', 'Jetson', 'Raspberry Pi']],
            ['index' => '04', 'title' => 'Linux & DevOps', 'text' => 'Automatisation et infrastructure pour le développement, la CI/CD et les environnements proches de la production.', 'tags' => ['Linux', 'Docker', 'Ansible', 'Bash / Python', 'Git', 'Cloud']],
        ],
    ],
    'experience' => [
        'title' => 'Expérience sélectionnée.',
        'items' => [
            ['date' => '2023 — 2024', 'title' => 'Développeur logiciel', 'company' => 'OPAL-RT Technologies', 'text' => 'Développement logiciel dans un environnement de simulation temps réel, avec un focus sur les drivers et l’intégration système.'],
            ['date' => 'Indépendant · 2009 — aujourd’hui', 'title' => 'Développeur / Ingénieur indépendant', 'company' => 'Embarqué · Logiciel · Open Source', 'text' => 'Projets embarqués, électronique, C/C++, Linux, Android, Raspberry Pi, microcontrôleurs, outils web et développement open source.'],
            ['date' => 'Indépendant · 2009 — aujourd’hui', 'title' => 'Sysadmin / DevOps indépendant', 'company' => 'Linux · Automatisation · Infrastructure', 'text' => 'Systèmes Linux, DNS, messagerie, VPN, services web, supervision, Ansible, Bash, Python, cloud et environnements CI/CD.'],
            ['date' => 'Expériences précédentes', 'title' => 'Développement avionique & simulation', 'company' => 'Systèmes aéronautiques · Logiciel embarqué', 'text' => 'Calculateurs avioniques, développement SCADE et DO-178B, vision synthétique, simulateurs de vol et simulation de systèmes aéronautiques.'],
        ],
    ],
    'projects' => [
        'title' => 'Ce que je construis.',
        'items' => [
            ['type' => 'UAV / EMBARQUÉ', 'year' => 'En cours', 'title' => 'UAV & systèmes de vol', 'text' => 'Expérimentations et développement autour des systèmes de vol UAV, calculateurs embarqués, simulation et contrôle sol.', 'tags' => ['Pixhawk', 'QGroundControl', 'Linux', 'C++', 'Python']],
            ['type' => 'EMBARQUÉ', 'year' => 'En cours', 'title' => 'ChipieCam', 'text' => 'Système caméra Raspberry Pi avec streaming et contrôle GPIO/LED, conçu pour fonctionner efficacement sur du matériel compact.', 'tags' => ['Raspberry Pi', 'Linux', 'rpicam', 'PHP', 'GPIO']],
            ['type' => 'LOGICIEL', 'year' => 'En cours', 'title' => 'Développement BoardGameArena', 'text' => 'Adaptation numérique de jeux de société, combinant développement applicatif, modélisation des règles et interfaces utilisateur.', 'tags' => ['PHP', 'JavaScript', 'BGA', 'Logique de jeu']],
            ['type' => 'OPEN SOURCE', 'year' => 'En cours', 'title' => 'Infrastructure & automatisation', 'text' => 'Infrastructure personnelle, CI/CD, automatisation et expérimentations open source pour explorer des problématiques d’ingénierie concrètes.', 'tags' => ['Linux', 'Ansible', 'Docker', 'Git', 'Python']],
        ],
    ],
    'cv' => [
        'title' => 'Un seul CV ne suffit pas.',
        'text' => 'Choisissez la langue et le profil technique qui correspondent le mieux à l’opportunité.',
        'language' => 'Langue',
        'role' => 'Profil',
        'roles' => ['embedded' => 'Embarqué / Firmware', 'avionics' => 'Avionique', 'uav' => 'UAV / Drone', 'devops' => 'Linux / DevOps'],
        'download' => 'Ouvrir le CV',
        'note' => 'Les PDF peuvent être remplacés indépendamment sans modifier le site.',
    ],
    'contact' => [
        'label' => 'Contact',
        'title' => 'Un système à construire ?',
        'text' => 'Pour une opportunité, un projet ou une discussion technique, n’hésitez pas à me contacter.',
    ],
];
