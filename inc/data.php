<?php

$bio = [
    'fullName' => 'Viktor Varenik',
    'description' => 'I like simple, efficient, open-source software, reverse engineering, and networking. Previously worked on native Android and iOS apps.',
    'location' => 'Ukraine',
    'devices' => 'PC with AMD Ryzen 7 5700X, MacBook Air M1',
    'os' => 'Arch Linux on PC, Fedora Laptop and Servers',
    'birthDate' => '2002-09-02',
];

$languages = [
    ['name' => 'English', 'level' => 'Upper-Intermediate (B2)'],
    ['name' => 'Ukrainian', 'level' => 'Native'],
    ['name' => 'Russian', 'level' => 'Native'],
];

$jobs = [
    [
        'title' => 'Android&iOS Developer',
        'company' => 'AppLead Pro & VIPAPP & Gravity',
        'url' => null,
        'dates' => 'jan 2019 - dec 2024',
        'text' => 'For more than four years, I was deeply immersed in native mobile development. This foundational chapter of my career was spent building, launching, and maintaining robust applications for both Android (Kotlin) and iOS (Swift).',
    ],
    [
        'title' => 'Full-stack Developer',
        'company' => 'Freelance',
        'url' => null,
        'dates' => 'nov 2024 - now',
        'text' => 'As a freelance developer, I take full ownership of building modern web applications. I use a powerful stack including React, Node.js, and TypeScript to deliver production-ready code for my clients.',
    ],
    [
        'title' => 'React Developer',
        'company' => 'Intetics Team',
        'url' => 'https://intetics.com/',
        'dates' => 'nov 2024 - sep 2026',
        'text' => 'Developing responsive web applications for various clients using React and Next.js. Focused mostly on front-end (mobile-first), integration with APIs, state management, and performance optimization.',
    ],
];

$links = [
    ['name' => 'github', 'url' => 'https://github.com/kotleni', 'display' => 'github.com/kotleni'],
    ['name' => 'forgejo', 'url' => 'https://git.kotle.uk', 'display' => 'git.kotle.uk'],
    ['name' => 'linkedin', 'url' => 'https://www.linkedin.com/in/kotleni/', 'display' => 'www.linkedin.com/in/kotleni'],
    ['name' => 'telegram', 'url' => 'https://t.me/kotleni', 'display' => 't.me/kotleni'],
    ['name' => 'x', 'url' => 'https://x.com/kotleni_', 'display' => 'x.com/kotleni_'],
    ['name' => 'email', 'url' => 'mailto:yavarenikya@gmail.com', 'display' => 'yavarenikya@gmail.com'],
];

$links_intro = 'interested in a conversation? ask me anything about my work and projects.';

function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function kyiv_offset() {
    $dt = new DateTime('now', new DateTimeZone('Europe/Kyiv'));
    $p = $dt->format('P');
    return 'GMT' . $p[0] . ((int) substr($p, 1, 2));
}

function age_years($birth) {
    return (int) floor((time() - strtotime($birth)) / 31556952);
}

function short_date($iso) {
    return date('m/d/y', strtotime($iso));
}

