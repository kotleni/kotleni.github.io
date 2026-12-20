<?php

// Page content lives in content/site.json. Defaults below mirror the
// original hardcoded values in inc/data.php / inc/badges.php and are
// used when the JSON file is missing or invalid.

function content_defaults()
{
    return [
        'profile' => [
            'fullName' => 'Viktor Varenik',
            'description' => 'I like simple, efficient, open-source software, reverse engineering, and networking. Previously worked on native Android and iOS apps.',
            'location' => 'Ukraine',
            'devices' => 'PC with AMD Ryzen 7 5700X, MacBook Air M1',
            'os' => 'Arch Linux on PC, Fedora Laptop and Servers',
            'birthDate' => '2002-09-02',
        ],
        'links_intro' => 'interested in a conversation? ask me anything about my work and projects.',
        'links' => [
            ['name' => 'linkedin', 'url' => 'https://www.linkedin.com/in/kotleni/', 'display' => 'www.linkedin.com/in/kotleni', 'group' => 'messaging'],
            ['name' => 'telegram', 'url' => 'https://t.me/kotleni', 'display' => 't.me/kotleni', 'group' => 'messaging'],
            ['name' => 'email', 'url' => 'mailto:yavarenikya@gmail.com', 'display' => 'yavarenikya@gmail.com', 'group' => 'messaging'],
            ['name' => 'github', 'url' => 'https://github.com/kotleni', 'display' => 'github.com/kotleni', 'group' => 'content'],
            ['name' => 'forgejo', 'url' => 'https://git.kotle.uk', 'display' => 'git.kotle.uk', 'group' => 'content'],
            ['name' => 'x', 'url' => 'https://x.com/kotleni_', 'display' => 'x.com/kotleni_', 'group' => 'content'],
            ['name' => 'anilist', 'url' => 'https://anilist.co/user/kotleni/', 'display' => 'anilist.co/user/kotleni', 'group' => 'content'],
        ],
        'languages' => [
            ['name' => 'English', 'level' => 'Upper-Intermediate (B2)'],
            ['name' => 'Ukrainian', 'level' => 'Native'],
            ['name' => 'Russian', 'level' => 'Native'],
        ],
        'experience' => [
            ['title' => 'Android&iOS Developer', 'company' => 'AppLead Pro & VIPAPP & Gravity', 'url' => null, 'dates' => 'jan 2019 - dec 2024', 'text' => 'For more than four years, I was deeply immersed in native mobile development. This foundational chapter of my career was spent building, launching, and maintaining robust applications for both Android (Kotlin) and iOS (Swift).'],
            ['title' => 'Full-stack Developer', 'company' => 'Freelance', 'url' => null, 'dates' => 'nov 2024 - now', 'text' => 'As a freelance developer, I take full ownership of building modern web applications. I use a powerful stack including React, Node.js, and TypeScript to deliver production-ready code for my clients.'],
            ['title' => 'React Developer', 'company' => 'Intetics Team', 'url' => 'https://intetics.com/', 'dates' => 'nov 2024 - sep 2026', 'text' => 'Developing responsive web applications for various clients using React and Next.js. Focused mostly on front-end (mobile-first), integration with APIs, state management, and performance optimization.'],
        ],
        'badges' => [
            ['label' => 'HTML', 'image' => '/badges/html.png', 'url' => null],
            ['label' => 'CSS', 'image' => '/badges/made-with-css.gif', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTML'],
            ['label' => 'JavaScript', 'image' => '/badges/java_script.gif', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript'],
            ['label' => 'SVG', 'image' => '/badges/svg.svg', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/SVG'],
            ['label' => 'HereIsNoCookies', 'image' => '/badges/nocookie.gif', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Cookies'],
            ['label' => 'LinuxPowered', 'image' => '/badges/linux-powered.gif', 'url' => 'https://archlinux.org/'],
            ['label' => 'HateMicrosoft', 'image' => '/badges/hatems.gif', 'url' => 'https://archlinux.org/'],
            ['label' => 'ThisWebsiteIsSucks', 'image' => '/badges/sucks.gif', 'url' => '#'],
            ['label' => 'ThisWebsiteIsGay', 'image' => '/badges/this-website-is-gay.gif', 'url' => '#'],
            ['label' => 'YourAdHere', 'image' => '/badges/your-ad-here.png', 'url' => 'mailto:yavarenikya@gmail.com'],
        ],
    ];
}

function content_load()
{
    $defaults = content_defaults();
    $path = __DIR__ . '/../content/site.json';
    if (!is_file($path)) {
        return $defaults;
    }
    $decoded = json_decode((string) file_get_contents($path), true);
    if (!is_array($decoded)) {
        error_log('content: content/site.json is not valid JSON, using defaults');
        return $defaults;
    }
    $content = $defaults;
    foreach (['links', 'languages', 'experience', 'badges'] as $key) {
        if (isset($decoded[$key]) && is_array($decoded[$key])) {
            $content[$key] = array_values($decoded[$key]);
        }
    }
    if (isset($decoded['profile']) && is_array($decoded['profile'])) {
        $content['profile'] = array_merge($defaults['profile'], $decoded['profile']);
    }
    if (isset($decoded['links_intro']) && is_string($decoded['links_intro'])) {
        $content['links_intro'] = $decoded['links_intro'];
    }
    return $content;
}
