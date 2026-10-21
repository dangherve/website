<?php
return [
    'name' => 'Hervé Dang',
    'title' => 'Embedded & Avionics Developer',
    'meta' => 'Hervé Dang — embedded, firmware, avionics, UAV and DevOps developer and pilot.',
    'nav' => [
        'about' => 'About',
        'skills' => 'Skills',
        'experience' => 'Experience',
        'projects' => 'Projects',
        'cv' => 'CV',
    ],
    'hero' => [
        'headline' => 'Engineering software that connects code, hardware and aviation.',
        'lead' => 'Software engineer, embedded and firmware developer, avionics developer, UAV developer and pilot. I work where software meets real systems.',
        'cv' => 'Choose a CV',
        'contact' => 'Get in touch',
        'status' => 'OPEN TO OPPORTUNITIES',
    ],
    'about' => [
        'title' => 'Not just a web developer.',
        'text' => 'My background sits at the intersection of software, embedded systems, aircraft and autonomous systems. I enjoy understanding the complete system, from requirements and architecture to firmware, integration, testing and deployment.',
        'text2' => 'I also maintain Linux infrastructure and development environments, which gives me a practical DevOps perspective when software has to run reliably outside the development machine.',
    ],
    'skills' => [
        'title' => 'A systems-oriented toolbox.',
        'items' => [
            ['index' => '01', 'title' => 'Embedded & Firmware', 'text' => 'Low-level software and hardware integration for microcontrollers, SBCs and embedded Linux systems.', 'tags' => ['C / C++', 'Python', 'RTOS', 'Bare metal', 'I2C / SPI / UART', 'Yocto / Buildroot']],
            ['index' => '02', 'title' => 'Avionics', 'text' => 'Aircraft systems, avionics software, simulation, requirements, integration and safety-oriented development.', 'tags' => ['DO-178B/C', 'SCADE', 'MATLAB / Simulink', 'FPGA / PLD', 'System integration']],
            ['index' => '03', 'title' => 'UAV & Robotics', 'text' => 'Flight systems, ground control, simulation and integration of onboard computing for drones and robotics.', 'tags' => ['Pixhawk', 'QGroundControl', 'SITL / HITL', 'Jetson', 'Raspberry Pi']],
            ['index' => '04', 'title' => 'Linux & DevOps', 'text' => 'Automation and infrastructure for development, CI/CD and production-like environments.', 'tags' => ['Linux', 'Docker', 'Ansible', 'Bash / Python', 'Git', 'Cloud']],
        ],
    ],
    'experience' => [
        'title' => 'Selected experience.',
        'items' => [
            ['date' => '2023 — 2024', 'title' => 'Software Developer', 'company' => 'OPAL-RT Technologies', 'text' => 'Software development in a real-time simulation environment, with a focus on drivers and system-level integration.'],
            ['date' => 'Independent · 2009 — present', 'title' => 'Independent Developer / Engineer', 'company' => 'Embedded · Software · Open Source', 'text' => 'Embedded projects, electronics, C/C++, Linux, Android, Raspberry Pi, microcontrollers, web tools and open-source development.'],
            ['date' => 'Independent · 2009 — present', 'title' => 'Independent Sysadmin / DevOps', 'company' => 'Linux · Automation · Infrastructure', 'text' => 'Linux systems, DNS, mail, VPN, web services, monitoring, Ansible, Bash, Python, cloud and CI/CD environments.'],
            ['date' => 'Earlier experience', 'title' => 'Avionics & Simulation Development', 'company' => 'Aircraft systems · Embedded software', 'text' => 'Avionics computers, SCADE and DO-178B development, synthetic vision, flight simulators and aircraft systems simulation.'],
        ],
    ],
    'projects' => [
        'title' => 'Things I build.',
        'items' => [
            ['type' => 'UAV / EMBEDDED', 'year' => 'Ongoing', 'title' => 'UAV & Flight Systems', 'text' => 'Experiments and development around UAV flight systems, onboard computers, simulation and ground control.', 'tags' => ['Pixhawk', 'QGroundControl', 'Linux', 'C++', 'Python']],
            ['type' => 'EMBEDDED', 'year' => 'Ongoing', 'title' => 'ChipieCam', 'text' => 'A Raspberry Pi camera system with streaming and GPIO/LED control, designed to run efficiently on small hardware.', 'tags' => ['Raspberry Pi', 'Linux', 'rpicam', 'PHP', 'GPIO']],
            ['type' => 'SOFTWARE', 'year' => 'Ongoing', 'title' => 'BoardGameArena Development', 'text' => 'Digital implementations of board games, combining application development, rules modelling and user-facing interfaces.', 'tags' => ['PHP', 'JavaScript', 'BGA', 'Game logic']],
            ['type' => 'OPEN SOURCE', 'year' => 'Ongoing', 'title' => 'Infrastructure & Automation', 'text' => 'Personal infrastructure, CI/CD, automation and open-source experiments used to explore practical engineering problems.', 'tags' => ['Linux', 'Ansible', 'Docker', 'Git', 'Python']],
        ],
    ],
    'cv' => [
        'title' => 'One CV is not enough.',
        'text' => 'Choose the language and the engineering profile that best matches the opportunity.',
        'language' => 'Language',
        'role' => 'Profile',
        'roles' => ['embedded' => 'Embedded / Firmware', 'avionics' => 'Avionics', 'uav' => 'UAV / Drone', 'devops' => 'Linux / DevOps'],
        'download' => 'Open CV',
        'note' => 'The selected PDF can be replaced independently without changing the website.',
    ],
    'contact' => [
        'label' => 'Contact',
        'title' => 'Have a system to build?',
        'text' => 'For engineering opportunities, projects or technical discussions, feel free to get in touch.',
    ],
];
