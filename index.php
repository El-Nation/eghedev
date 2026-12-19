<?php
require_once 'config.php';

/**
 * Structured engineering breakdown for each portfolio project.
 * Kept in code so Hostinger auto-deploy updates live copy immediately
 * without requiring manual database migrations.
 */
$project_details = [
    'Nation Market Hub' => [
        'stack' => 'Full-stack service marketplace engineered with React, TypeScript, Node.js, Express, and index-tuned PostgreSQL.',
        'infra' => 'Multi-category provider discovery, verification workflows, normalized relational schemas, and scalable REST API endpoints.',
        'value' => 'Connects customers with vetted service providers effortlessly while maintaining sub-second search and booking reliability.'
    ],
    'NestNaija' => [
        'stack' => 'Custom Nigerian real estate marketplace built with lean server-side PHP, optimized MySQL, vanilla JavaScript, and semantic CSS.',
        'infra' => 'Multi-parameter property search engine, indexed listing filters, responsive media handling, and structured relational data architecture.',
        'value' => 'Accelerates property discovery for buyers and renters while lowering server overhead and bounce rates on mobile networks.'
    ],
    'MEDIFLOW' => [
        'stack' => 'Enterprise Hospital Management System powered by raw, optimized PHP, relational MySQL, JavaScript, and responsive CSS.',
        'infra' => 'Role-based access control for Admin, Doctor, and Nurse portals with centralized patient records and clinical workflow routing.',
        'value' => 'Replaces fragmented paperwork with real-time clinical coordination, improving staff turnaround time and patient data security.'
    ],
    'ManageX' => [
        'stack' => 'Administrative operations platform built with React, Node.js, Express, and MongoDB for flexible document-driven state management.',
        'infra' => 'Multi-tier role-based permissions, centralized task tracking pipelines, and immutable system audit logging.',
        'value' => 'Gives leadership full operational visibility and accountability across teams while streamlining internal approvals.'
    ],
    'Apex Markets' => [
        'stack' => 'Fintech trading account platform engineered with secure PHP, MySQL, JavaScript, and mobile-first responsive CSS.',
        'infra' => 'Hardened authentication flows, brokerage-style onboarding pipelines, session security, and structured user account storage.',
        'value' => 'Delivers a high-trust onboarding experience that streamlines client verification and reduces account signup drop-off.'
    ],
    'McClean Elite' => [
        'stack' => 'Custom service booking application engineered with lightweight PHP, MySQL, JavaScript, and clean modular CSS.',
        'infra' => 'Full pickup-scheduling engine, order status tracking, and direct WhatsApp workflow integration.',
        'value' => 'Eliminates manual phone scheduling friction and converts mobile visitors into recurring pickup bookings.'
    ],
    'Aureum Grand' => [
        'stack' => 'Luxury hotel booking and management system powered by PHP, MySQL, JavaScript, and refined editorial CSS.',
        'infra' => 'Real-time room availability search, structured reservation schemas, and a layered administrative management portal.',
        'value' => 'Enables frictionless direct room bookings while giving hospitality teams centralized control over inventory and occupancy.'
    ],
    'EMAX Cinema' => [
        'stack' => 'Interactive ticket booking platform engineered with React, Node.js, Express, and relational PostgreSQL.',
        'infra' => 'Real-time interactive seat-selection grid, transactional reservation state locking, and fast REST API integration.',
        'value' => 'Prevents double-booking conflicts and boosts checkout completion through an immersive, zero-lag mobile ticketing flow.'
    ],
    'TinyThread' => [
        'stack' => 'Mobile-centric apparel e-commerce storefront built with React, JavaScript, CSS3, and real-time Firebase services.',
        'infra' => 'Dynamic product catalog filtering, lightweight client state management, and instant cloud-backed data synchronization.',
        'value' => 'Delivers sub-second storefront browsing designed specifically to remove friction and maximize mobile purchase conversions.'
    ],
];

/**
 * Resolve structured 3-point breakdown for a database project row.
 */
function getProjectBreakdown(array $row, array $map): array {
    $title = trim($row['title'] ?? '');
    if (isset($map[$title])) {
        return $map[$title];
    }

    $stack = !empty($row['tech_stack'])
        ? 'Engineered with ' . trim($row['tech_stack']) . ' using clean, maintainable full-stack patterns.'
        : 'Built with lean, optimized server-side logic and responsive frontend architecture.';
    $infra = !empty($row['description'])
        ? trim($row['description'])
        : 'Custom relational data modeling, secure API routing, and mobile-first UI architecture.';

    return [
        'stack' => $stack,
        'infra' => $infra,
        'value' => 'Optimized for sub-second responsiveness, reliable uptime, and seamless cross-device conversion.'
    ];
}

/**
 * Resolve clean-named WebP assets safely while keeping original DB filenames intact.
 * Falls back to the original database image_url if the WebP copy is unavailable.
 */
$optimized_images = [
    'assets/apex-market-image.jpeg'           => ['src' => 'assets/apex-markets.webp', 'w' => 499, 'h' => 1080],
    'assets/aureum hotel image.jfif'          => ['src' => 'assets/aureum-grand.webp', 'w' => 676, 'h' => 1280],
    'assets/business.png'                     => ['src' => 'assets/managex.webp', 'w' => 1024, 'h' => 1024],
    'assets/cinema.png'                       => ['src' => 'assets/emax-cinema.webp', 'w' => 1024, 'h' => 1024],
    'assets/ecommerce.png'                    => ['src' => 'assets/tinythread.webp', 'w' => 1024, 'h' => 1024],
    'assets/hospital.png'                     => ['src' => 'assets/mediflow.webp', 'w' => 1024, 'h' => 1024],
    'assets/mcclean laundry image.jfif'       => ['src' => 'assets/mcclean-elite.webp', 'w' => 750, 'h' => 1280],
    'assets/nation-market.png.jpeg'           => ['src' => 'assets/nation-market-hub.webp', 'w' => 702, 'h' => 1280],
    'assets/nestnaija real estate image.jfif' => ['src' => 'assets/nestnaija.webp', 'w' => 762, 'h' => 1280],
    'assets/profile.jpg.jpeg'                 => ['src' => 'assets/eghe-destiny-profile.webp', 'w' => 898, 'h' => 1280],
];

function resolveImageAsset(string $originalPath, array $map): array {
    $key = trim($originalPath);
    if (isset($map[$key])) {
        $entry = $map[$key];
        if (file_exists(__DIR__ . '/' . $entry['src'])) {
            return $entry;
        }
        return ['src' => $key, 'w' => $entry['w'], 'h' => $entry['h']];
    }
    return ['src' => $key, 'w' => null, 'h' => null];
}

$hero_portrait = resolveImageAsset('assets/profile.jpg.jpeg', $optimized_images);

$css_version = file_exists(__DIR__ . '/style.css') ? filemtime(__DIR__ . '/style.css') : time();
$js_version = file_exists(__DIR__ . '/script.js') ? filemtime(__DIR__ . '/script.js') : time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eghe Destiny | Independent Full-Stack Engineer</title>
    <meta name="description" content="Hi, I'm Destiny. I engineer high-performance web applications, custom marketplaces, and optimized server-side architectures for ambitious businesses.">
    <link rel="canonical" href="https://eghedev.com/">

    <!-- Open Graph SEO -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="EGHEDEV.">
    <meta property="og:url" content="https://eghedev.com/">
    <meta property="og:title" content="Eghe Destiny | Independent Full-Stack Engineer">
    <meta property="og:description" content="Hi, I'm Destiny. I engineer high-performance web applications, custom marketplaces, and optimized server-side architectures for ambitious businesses.">
    <meta property="og:image" content="https://eghedev.com/assets/profile.jpg.jpeg">
    <meta property="og:image:alt" content="Eghe Destiny - Independent Full-Stack Engineer">

    <!-- Twitter Card SEO -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Eghe Destiny | Independent Full-Stack Engineer">
    <meta name="twitter:description" content="Hi, I'm Destiny. I engineer high-performance web applications, custom marketplaces, and optimized server-side architectures for ambitious businesses.">
    <meta name="twitter:image" content="https://eghedev.com/assets/profile.jpg.jpeg">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css?v=<?php echo $css_version; ?>">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>

    <!-- Sticky Glass Navigation Header -->
    <header class="site-header" id="siteHeader">
        <div class="container">
            <nav class="navbar" aria-label="Primary Navigation">
                <a href="#home" class="logo" aria-label="EgheDev Home">
                    EGHE<span class="logo-accent">DEV</span><span class="logo-dot">.</span>
                </a>

                <ul class="nav-links">
                    <li><a href="#value">Approach</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#projects">Work</a></li>
                    <li><a href="#tech">Stack</a></li>
                    <li><a href="#about">About</a></li>
                </ul>

                <div class="header-actions">
                    <div class="nav-socials" aria-label="Social Profiles">
                        <a href="https://www.upwork.com/freelancers/~0115b4811e32b7417f" target="_blank" rel="noopener noreferrer" class="icon-link" aria-label="Upwork Profile" title="Upwork">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M18.561 13.158c-1.102 0-2.135-.467-3.074-1.227l.228-1.076.008-.042c.207-1.143.849-3.06 2.839-3.06 1.492 0 2.703 1.212 2.703 2.703-.001 1.489-1.212 2.702-2.704 2.702zm0-8.14c-2.539 0-4.51 1.649-5.31 4.366-1.22-1.834-2.148-4.036-2.687-5.892H7.828v7.112c-.002 1.406-1.141 2.546-2.547 2.548-1.405-.002-2.543-1.143-2.545-2.548V3.492H0v7.112c0 2.914 2.37 5.303 5.281 5.303 2.913 0 5.283-2.389 5.283-5.303v-1.19c.529 1.107 1.182 2.229 1.974 3.221l-1.673 7.873h2.797l1.213-5.71c1.063.679 2.285 1.109 3.686 1.109 3 0 5.439-2.452 5.439-5.45 0-3-2.439-5.439-5.439-5.439z"/>
                            </svg>
                        </a>
                        <a href="https://linkedin.com/in/destiny-eghenayahiorre" target="_blank" rel="noopener noreferrer" class="icon-link" aria-label="LinkedIn Profile" title="LinkedIn">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <a href="https://github.com/El-Nation" target="_blank" rel="noopener noreferrer" class="icon-link" aria-label="GitHub Repository" title="GitHub">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>
                            </svg>
                        </a>
                    </div>
                    <a href="#contact" class="btn-nav">Consult</a>
                    <button class="hamburger" id="hamburger" type="button" aria-label="Toggle Menu" aria-expanded="false" aria-controls="mobileMenu">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </nav>
        </div>

        <!-- Mobile Slide Menu -->
        <div class="mobile-menu" id="mobileMenu" aria-hidden="true">
            <div class="container mobile-menu-inner">
                <a href="#value" class="mobile-link">Approach</a>
                <a href="#services" class="mobile-link">Services</a>
                <a href="#projects" class="mobile-link">Work</a>
                <a href="#tech" class="mobile-link">Stack</a>
                <a href="#about" class="mobile-link">About</a>
                <a href="#contact" class="btn btn-primary mobile-cta">Book a Technical Consultation</a>
                <div class="mobile-socials">
                    <a href="https://www.upwork.com/freelancers/~0115b4811e32b7417f" target="_blank" rel="noopener noreferrer" aria-label="Upwork Profile">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.561 13.158c-1.102 0-2.135-.467-3.074-1.227l.228-1.076.008-.042c.207-1.143.849-3.06 2.839-3.06 1.492 0 2.703 1.212 2.703 2.703-.001 1.489-1.212 2.702-2.704 2.702zm0-8.14c-2.539 0-4.51 1.649-5.31 4.366-1.22-1.834-2.148-4.036-2.687-5.892H7.828v7.112c-.002 1.406-1.141 2.546-2.547 2.548-1.405-.002-2.543-1.143-2.545-2.548V3.492H0v7.112c0 2.914 2.37 5.303 5.281 5.303 2.913 0 5.283-2.389 5.283-5.303v-1.19c.529 1.107 1.182 2.229 1.974 3.221l-1.673 7.873h2.797l1.213-5.71c1.063.679 2.285 1.109 3.686 1.109 3 0 5.439-2.452 5.439-5.45 0-3-2.439-5.439-5.439-5.439z"/></svg>
                        <span>Upwork</span>
                    </a>
                    <a href="https://linkedin.com/in/destiny-eghenayahiorre" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn Profile">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        <span>LinkedIn</span>
                    </a>
                    <a href="https://github.com/El-Nation" target="_blank" rel="noopener noreferrer" aria-label="GitHub Repository">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                        <span>GitHub</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero" id="home">
            <div class="hero-ambient" aria-hidden="true"></div>
            <div class="container">
                <div class="hero-layout">
                    <div class="hero-content">
                        <div class="hero-tag reveal">
                            <span class="dot" aria-hidden="true"></span>
                            <span>Eghe Destiny &middot; Independent Full-Stack Engineer</span>
                        </div>
                        <h1 class="reveal">I Engineer High-Performance Web Applications &amp; Custom Marketplaces.</h1>
                        <p class="hero-subtext reveal">Hi, I&rsquo;m Destiny. I specialize in turning complex business ideas into secure, blazing-fast digital systems using raw, optimized server-side architecture.</p>
                        <div class="hero-btns reveal">
                            <a href="#contact" class="btn btn-primary">
                                <span>Book a Technical Consultation</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                            <a href="#tech" class="btn btn-secondary">
                                <span>View Infrastructure Stack</span>
                            </a>
                        </div>
                        <div class="hero-meta reveal">
                            <div class="meta-item">
                                <span class="meta-value">9+</span>
                                <span class="meta-label">Production Systems Shipped</span>
                            </div>
                            <div class="meta-divider" aria-hidden="true"></div>
                            <div class="meta-item">
                                <span class="meta-value">Sub-Second</span>
                                <span class="meta-label">Performance Standard</span>
                            </div>
                            <div class="meta-divider" aria-hidden="true"></div>
                            <div class="meta-item">
                                <span class="meta-value">1:1</span>
                                <span class="meta-label">Direct Engineer Access</span>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Portrait (Preserved in exact hero location, elevated dark styling) -->
                    <div class="hero-image-wrapper reveal">
                        <div class="hero-portrait-frame">
                            <div class="portrait-glow" aria-hidden="true"></div>
                            <div class="portrait-card">
                                <img src="<?php echo htmlspecialchars($hero_portrait['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="Eghe Destiny - Independent Full-Stack Engineer" width="<?php echo (int) $hero_portrait['w']; ?>" height="<?php echo (int) $hero_portrait['h']; ?>" decoding="async" fetchpriority="high">
                                <div class="portrait-vignette" aria-hidden="true"></div>
                                <div class="portrait-caption">
                                    <span class="caption-name">Eghe Destiny</span>
                                    <span class="caption-role">Independent Full-Stack Engineer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Concept & Value Proposition Block -->
        <section class="section value-section" id="value">
            <div class="container">
                <div class="section-header align-left reveal">
                    <span class="section-eyebrow">Engineering Framework</span>
                    <h2>An Expert Engineer, Not an Agency Overhead.</h2>
                </div>
                <div class="value-grid">
                    <article class="value-card reveal">
                        <span class="card-index">01</span>
                        <h3>Complete Technical Ownership</h3>
                        <p>Skip the communication loops of expensive agencies. I handle your entire application lifecycle independently&mdash;managing everything from secure server-side logic and optimized relational databases to fast, pixel-perfect frontend interfaces.</p>
                    </article>
                    <article class="value-card reveal">
                        <span class="card-index">02</span>
                        <h3>Engineered for Business Growth</h3>
                        <p>Code must drive results. Every custom marketplace, enterprise dashboard, and SaaS architecture I engineer is meticulously optimized for sub-second performance, eliminating server latency and directly reducing user cart abandonment.</p>
                    </article>
                    <article class="value-card reveal">
                        <span class="card-index">03</span>
                        <h3>Transparent Engineering Milestones</h3>
                        <p>I treat software as a business asset. Before writing a single line of code, we align on explicit technical specifications, structured database schemas, and clear milestone timelines&mdash;ensuring your deployment stays predictable and on budget.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Premium Services Grid -->
        <section class="section" id="services">
            <div class="container">
                <div class="section-header align-left reveal">
                    <span class="section-eyebrow">Core Capabilities</span>
                    <h2>Engineering Systems Built to Scale.</h2>
                    <p>Focused technical delivery designed for revenue impact, security, and long-term maintainability.</p>
                </div>
                <div class="services-grid">
                    <article class="service-card reveal">
                        <div class="service-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                        </div>
                        <h3>Custom E-Commerce Engines</h3>
                        <p>Bespoke digital storefronts built from scratch. No heavy, slow plugins&mdash;just clean, lightweight code optimized to eliminate checkout latency and lower cart abandonment.</p>
                    </article>
                    <article class="service-card reveal">
                        <div class="service-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
                        </div>
                        <h3>Enterprise Database &amp; Portal Architecture</h3>
                        <p>Secure relational schema design using index-optimized MySQL and PostgreSQL. Engineered smoothly for multi-tier user dashboards and role-based access protocols.</p>
                    </article>
                    <article class="service-card reveal">
                        <div class="service-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        </div>
                        <h3>Interactive UI Optimization</h3>
                        <p>Fluid user flows built with native performance handling. Focused strictly on sub-second load times, cross-device mobile compatibility, and maximizing customer conversions.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Selected Work / Portfolio Section -->
        <section class="section" id="projects">
            <div class="container">
                <div class="section-header align-left reveal">
                    <span class="section-eyebrow">Selected Work</span>
                    <h2>Production Systems &amp; Live Architectures.</h2>
                    <p>Every platform below is engineered from the database up for real users, high reliability, and measurable business outcomes.</p>
                </div>

                <?php
                // Fetch Featured Projects, ordering Nation Market Hub first
                $featured_res = $conn->query("SELECT * FROM portfolio_projects WHERE is_featured = 1 ORDER BY CASE WHEN title LIKE '%Nation Market Hub%' THEN 0 ELSE 1 END, id ASC");
                if ($featured_res && $featured_res->num_rows > 0):
                ?>
                <div class="featured-list">
                    <?php while($fp = $featured_res->fetch_assoc()):
                        $title_safe = htmlspecialchars($fp['title'], ENT_QUOTES, 'UTF-8');
                        $trimmed_title = trim($fp['title']);
                        $img_asset = resolveImageAsset($fp['image_url'] ?? '', $optimized_images);
                        $img_safe = htmlspecialchars($img_asset['src'], ENT_QUOTES, 'UTF-8');
                        $img_dims = ($img_asset['w'] && $img_asset['h']) ? ' width="' . (int) $img_asset['w'] . '" height="' . (int) $img_asset['h'] . '"' : '';
                        $demo_safe = htmlspecialchars($fp['demo_url'], ENT_QUOTES, 'UTF-8');
                        $github_safe = htmlspecialchars($fp['github_url'] ?? '', ENT_QUOTES, 'UTF-8');
                        $breakdown = getProjectBreakdown($fp, $project_details);
                        $techs = array_filter(array_map('trim', explode(',', $fp['tech_stack'] ?? '')));
                    ?>
                    <article class="fp-card reveal">
                        <div class="fp-image">
                            <img src="<?php echo $img_safe; ?>" alt="<?php echo $title_safe; ?> web application preview"<?php echo $img_dims; ?> loading="lazy" decoding="async">
                        </div>
                        <div class="fp-content">
                            <div class="fp-top-meta">
                                <span class="fp-badge">Featured System</span>
                                <?php if (!empty($techs)): ?>
                                <div class="tech-pills">
                                    <?php foreach($techs as $tech): ?>
                                    <span class="tech-pill"><?php echo htmlspecialchars($tech, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>

                            <h3><?php echo $title_safe; ?></h3>

                            <ul class="project-breakdown">
                                <li>
                                    <span class="breakdown-label">Tech Stack Execution</span>
                                    <span class="breakdown-text"><?php echo htmlspecialchars($breakdown['stack'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                                <li>
                                    <span class="breakdown-label">Core Infrastructure Built</span>
                                    <span class="breakdown-text"><?php echo htmlspecialchars($breakdown['infra'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                                <li>
                                    <span class="breakdown-label">Business Value Created</span>
                                    <span class="breakdown-text"><?php echo htmlspecialchars($breakdown['value'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            </ul>

                            <?php if ($trimmed_title === 'MEDIFLOW'): ?>
                            <div class="fp-credentials">
                                <div class="cred-header">Demo Access Credentials</div>
                                <div class="cred-grid">
                                    <div class="cred-row"><span class="role">Admin</span><span class="user-pass">admin@test.com &middot; 123456</span></div>
                                    <div class="cred-row"><span class="role">Doctor</span><span class="user-pass">doc@test.com &middot; 123456</span></div>
                                    <div class="cred-row"><span class="role">Nurse</span><span class="user-pass">nurse@test &middot; 123456</span></div>
                                </div>
                            </div>
                            <?php elseif ($trimmed_title === 'ManageX'): ?>
                            <div class="fp-credentials">
                                <div class="cred-header">Secure Demo Access</div>
                                <div class="cred-grid">
                                    <div class="cred-row"><span class="role">Admin</span><span class="user-pass">admin@demo.com &middot; admin123</span></div>
                                    <div class="cred-row"><span class="role">Staff</span><span class="user-pass">staff@demo.com &middot; 123456</span></div>
                                </div>
                            </div>
                            <?php elseif ($trimmed_title === 'Apex Markets'): ?>
                            <div class="fp-credentials">
                                <div class="cred-header">Demo Login</div>
                                <div class="cred-grid">
                                    <div class="cred-row"><span class="role">User</span><span class="user-pass">demo</span></div>
                                    <div class="cred-row"><span class="role">Pass</span><span class="user-pass">Demo@1234</span></div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="project-actions">
                                <a href="<?php echo $demo_safe; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                    <span>Live Demo</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                                </a>
                                <?php if(!empty($github_safe)): ?>
                                <a href="<?php echo $github_safe; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                                    <span>GitHub</span>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>

                <div class="projects-subhead reveal">
                    <h3>Additional Deployed Platforms</h3>
                </div>

                <div class="project-grid">
                    <?php
                    $projects_res = $conn->query("SELECT * FROM portfolio_projects WHERE is_featured = 0 ORDER BY id DESC");
                    if ($projects_res && $projects_res->num_rows > 0):
                        while($row = $projects_res->fetch_assoc()):
                            $title_safe = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
                            $trimmed_grid_title = trim($row['title']);
                            $img_asset = resolveImageAsset($row['image_url'] ?? '', $optimized_images);
                            $img_safe = htmlspecialchars($img_asset['src'], ENT_QUOTES, 'UTF-8');
                            $img_dims = ($img_asset['w'] && $img_asset['h']) ? ' width="' . (int) $img_asset['w'] . '" height="' . (int) $img_asset['h'] . '"' : '';
                            $demo_safe = htmlspecialchars($row['demo_url'], ENT_QUOTES, 'UTF-8');
                            $github_safe = htmlspecialchars($row['github_url'] ?? '', ENT_QUOTES, 'UTF-8');
                            $breakdown = getProjectBreakdown($row, $project_details);
                            $techs = array_filter(array_map('trim', explode(',', $row['tech_stack'] ?? '')));
                    ?>
                    <article class="p-card reveal">
                        <div class="p-image">
                            <img src="<?php echo $img_safe; ?>" alt="<?php echo $title_safe; ?> web application preview"<?php echo $img_dims; ?> loading="lazy" decoding="async">
                        </div>
                        <div class="p-content">
                            <?php if (!empty($techs)): ?>
                            <div class="tech-pills compact">
                                <?php foreach($techs as $tech): ?>
                                <span class="tech-pill"><?php echo htmlspecialchars($tech, ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <h3><?php echo $title_safe; ?></h3>

                            <ul class="project-breakdown compact">
                                <li>
                                    <span class="breakdown-label">Tech Stack Execution</span>
                                    <span class="breakdown-text"><?php echo htmlspecialchars($breakdown['stack'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                                <li>
                                    <span class="breakdown-label">Core Infrastructure Built</span>
                                    <span class="breakdown-text"><?php echo htmlspecialchars($breakdown['infra'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                                <li>
                                    <span class="breakdown-label">Business Value Created</span>
                                    <span class="breakdown-text"><?php echo htmlspecialchars($breakdown['value'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            </ul>

                            <?php if ($trimmed_grid_title === 'ManageX'): ?>
                            <div class="fp-credentials compact">
                                <div class="cred-header">Demo Access</div>
                                <div class="cred-grid">
                                    <div class="cred-row"><span class="role">Admin</span><span class="user-pass">admin@demo.com &middot; admin123</span></div>
                                    <div class="cred-row"><span class="role">Staff</span><span class="user-pass">staff@demo.com &middot; 123456</span></div>
                                </div>
                            </div>
                            <?php elseif ($trimmed_grid_title === 'Apex Markets'): ?>
                            <div class="fp-credentials compact">
                                <div class="cred-header">Demo Login</div>
                                <div class="cred-grid">
                                    <div class="cred-row"><span class="role">User</span><span class="user-pass">demo</span></div>
                                    <div class="cred-row"><span class="role">Pass</span><span class="user-pass">Demo@1234</span></div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="project-actions">
                                <a href="<?php echo $demo_safe; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                    <span>Live Demo</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                                </a>
                                <?php if(!empty($github_safe)): ?>
                                <a href="<?php echo $github_safe; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                                    <span>GitHub</span>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                    <?php endwhile; endif; ?>
                </div>
            </div>
        </section>

        <!-- Infrastructure Stack -->
        <section class="section" id="tech">
            <div class="container">
                <div class="section-header align-left reveal">
                    <span class="section-eyebrow">Infrastructure Stack</span>
                    <h2>Tools I Rely On in Production.</h2>
                    <p>Proven server-side languages, relational databases, and modern frontend frameworks selected for speed and stability.</p>
                </div>
                <div class="tech-container reveal">
                    <div class="tech-group">
                        <h3>Frontend</h3>
                        <ul class="tech-list">
                            <li>React</li>
                            <li>TypeScript</li>
                            <li>JavaScript (ES6+)</li>
                            <li>HTML5 &amp; Semantic Markup</li>
                            <li>CSS3 &amp; Responsive Grids</li>
                            <li>Bootstrap</li>
                        </ul>
                    </div>
                    <div class="tech-group">
                        <h3>Backend</h3>
                        <ul class="tech-list">
                            <li>PHP (Optimized Core)</li>
                            <li>Node.js</li>
                            <li>Express.js</li>
                            <li>REST API Architecture</li>
                        </ul>
                    </div>
                    <div class="tech-group">
                        <h3>Database</h3>
                        <ul class="tech-list">
                            <li>MySQL (Indexed Schemas)</li>
                            <li>PostgreSQL</li>
                            <li>MongoDB</li>
                            <li>Firebase</li>
                        </ul>
                    </div>
                    <div class="tech-group">
                        <h3>Workflow &amp; API</h3>
                        <ul class="tech-list">
                            <li>Git &amp; GitHub CI/CD</li>
                            <li>Swagger / OpenAPI</li>
                            <li>Hostinger Auto-Deploy</li>
                            <li>Security &amp; RBAC Design</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Me -->
        <section class="section" id="about">
            <div class="container">
                <div class="about-grid">
                    <div class="about-content reveal">
                        <span class="section-eyebrow">About Destiny</span>
                        <h2>Independent Craft. Enterprise Standards.</h2>
                        <div class="about-list">
                            <div class="about-row">
                                <span class="about-key">Who I Am</span>
                                <p>I&rsquo;m Eghe Destiny, an independent full-stack developer dedicated to building clean, secure, and high-converting digital systems.</p>
                            </div>
                            <div class="about-row">
                                <span class="about-key">What I Build</span>
                                <p>Custom marketplaces, bespoke e-commerce engines, management portals, dashboards, and scalable business web applications.</p>
                            </div>
                            <div class="about-row">
                                <span class="about-key">Track Record</span>
                                <p>I&rsquo;ve architected production solutions ranging from enterprise hospital workflows like <strong>MEDIFLOW</strong> to multi-vendor service platforms like <strong>Nation Market Hub</strong>.</p>
                            </div>
                            <div class="about-row">
                                <span class="about-key">Availability</span>
                                <p>Open to freelance builds, long-term contract partnerships, and high-impact technical collaborations worldwide.</p>
                            </div>
                        </div>
                    </div>
                    <div class="about-image reveal">
                        <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80" alt="Laptop displaying code on Eghe Destiny's development desk" width="900" height="600" loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
        </section>

        <!-- Engineering Process (Accordion-inspired luxury list) -->
        <section class="section" id="process">
            <div class="container">
                <div class="section-header align-left reveal">
                    <span class="section-eyebrow">Delivery Process</span>
                    <h2>Predictable From Specification to Launch.</h2>
                </div>
                <div class="process-list">
                    <div class="process-row reveal">
                        <span class="process-num">01</span>
                        <h3>Technical Discovery &amp; Scope</h3>
                        <p>I align directly with you on business objectives, core user flows, and explicit technical requirements before writing code.</p>
                    </div>
                    <div class="process-row reveal">
                        <span class="process-num">02</span>
                        <h3>Database &amp; System Architecture</h3>
                        <p>I map out normalized relational schemas, API contracts, security protocols, and clear milestone timelines.</p>
                    </div>
                    <div class="process-row reveal">
                        <span class="process-num">03</span>
                        <h3>Full-Stack Engineering</h3>
                        <p>I build lean server-side logic paired with crisp, mobile-first interfaces optimized for zero bloat and sub-second loads.</p>
                    </div>
                    <div class="process-row reveal">
                        <span class="process-num">04</span>
                        <h3>QA &amp; Performance Optimization</h3>
                        <p>Every endpoint, query index, and mobile breakpoint is tested thoroughly across real devices prior to release.</p>
                    </div>
                    <div class="process-row reveal">
                        <span class="process-num">05</span>
                        <h3>Deployment &amp; Handoff</h3>
                        <p>Clean Git-connected deployment straight to production, ready for real traffic with full ownership in your hands.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact & Interactive Consultation Booking Section -->
        <section class="section contact-section" id="contact">
            <div class="container">
                <div class="booking-wrapper reveal" id="booking">
                    <div class="booking-intro">
                        <span class="section-eyebrow">Book a Consultation</span>
                        <h2>Schedule a 30-Minute Technical Call.</h2>
                        <p>Pick a preferred day and time directly on my calendar, then share your project details below so we can review scope, architecture, and milestones together.</p>
                    </div>

                    <!-- Reference-Style Interactive Calendar Card -->
                    <div class="calendar-card" role="region" aria-label="Consultation booking calendar">
                        <div class="cal-top">
                            <span class="cal-monogram" aria-hidden="true">ED</span>
                            <span class="cal-duration">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>30 min</span>
                            </span>
                        </div>

                        <h3 class="cal-title">Select a Day</h3>

                        <div class="cal-month-nav">
                            <button type="button" class="cal-nav-btn" id="calPrev" aria-label="Previous month">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                            <span class="cal-month-label" id="calMonthLabel">December 2026</span>
                            <button type="button" class="cal-nav-btn" id="calNext" aria-label="Next month">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        </div>

                        <div class="cal-weekdays" aria-hidden="true">
                            <span>Mon</span>
                            <span>Tue</span>
                            <span>Wed</span>
                            <span>Thu</span>
                            <span>Fri</span>
                            <span>Sat</span>
                            <span>Sun</span>
                        </div>

                        <div class="cal-days" id="calDays" role="grid" aria-label="Available dates"></div>
                        <p class="cal-tz-note">All times shown in WAT (UTC+1).</p>

                        <div class="cal-times" id="calTimes" hidden>
                            <div class="cal-times-header">
                                <span id="calSelectedDateLabel">Available Times</span>
                                <span class="cal-tz">WAT (GMT+1)</span>
                            </div>
                            <div class="cal-slot-grid" id="calSlotGrid">
                                <button type="button" class="cal-slot" data-time="09:00 AM">09:00 AM</button>
                                <button type="button" class="cal-slot" data-time="10:30 AM">10:30 AM</button>
                                <button type="button" class="cal-slot" data-time="12:00 PM">12:00 PM</button>
                                <button type="button" class="cal-slot" data-time="02:00 PM">02:00 PM</button>
                                <button type="button" class="cal-slot" data-time="03:30 PM">03:30 PM</button>
                                <button type="button" class="cal-slot" data-time="05:00 PM">05:00 PM</button>
                            </div>
                        </div>

                        <div class="cal-summary" id="calSummary" hidden>
                            <span class="cal-summary-dot" aria-hidden="true"></span>
                            <span id="calSummaryText"></span>
                            <button type="button" class="cal-clear" id="calClear">Clear</button>
                        </div>
                    </div>
                </div>

                <div class="contact-grid">
                    <div class="contact-info reveal">
                        <span class="section-eyebrow">Direct Inquiry</span>
                        <h2>Let&rsquo;s Architect Your Next System.</h2>
                        <p>Every project is unique, and investment depends on technical scope and deliverables. Send me your goals and I&rsquo;ll respond with a clear, honest engineering path.</p>

                        <div class="contact-details">
                            <a href="mailto:eghedestiny10@gmail.com" class="c-item">
                                <span class="c-label">Direct Email</span>
                                <span class="c-value">eghedestiny10@gmail.com</span>
                            </a>
                            <a href="tel:07066784058" class="c-item">
                                <span class="c-label">Phone</span>
                                <span class="c-value">07066784058</span>
                            </a>
                            <a href="https://wa.me/2347066784058" target="_blank" rel="noopener noreferrer" class="c-item">
                                <span class="c-label">WhatsApp</span>
                                <span class="c-value accent-inline">Start a Direct Chat &rarr;</span>
                            </a>
                        </div>

                        <div class="social-platforms">
                            <span class="c-label">Hire or Connect Directly</span>
                            <div class="social-btns">
                                <a href="https://www.upwork.com/freelancers/~0115b4811e32b7417f" target="_blank" rel="noopener noreferrer" class="s-btn">Upwork</a>
                                <a href="https://linkedin.com/in/destiny-eghenayahiorre" target="_blank" rel="noopener noreferrer" class="s-btn">LinkedIn</a>
                                <a href="https://github.com/El-Nation" target="_blank" rel="noopener noreferrer" class="s-btn">GitHub</a>
                                <a href="https://www.fiverr.com/elnation" target="_blank" rel="noopener noreferrer" class="s-btn">Fiverr</a>
                            </div>
                        </div>
                    </div>

                    <div class="contact-form-card reveal">
                        <form id="contact-form" action="contact_handler.php" method="POST">
                            <!-- Selected Consultation Slot (attached to message on submit) -->
                            <input type="hidden" id="bookingSlot" name="booking_slot" value="">
                            <!-- Honeypot Field (Anti-Spam) -->
                            <div class="hp-field" aria-hidden="true">
                                <label for="website">Website (Leave blank)</label>
                                <input type="text" id="website" name="website" class="form-control" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="selected-slot-banner" id="selectedSlotBanner" hidden>
                                <span>Consultation Slot:</span>
                                <strong id="selectedSlotText"></strong>
                            </div>
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Your name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="you@company.com" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Project Details &amp; Timeline</label>
                                <textarea id="message" name="message" class="form-control" rows="5" placeholder="Tell me what you're building, target timeline, and key goals..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-full" id="submitBtn">
                                <span>Send Consultation Request</span>
                            </button>
                            <p class="form-feedback" id="formFeedback" role="status" aria-live="polite"></p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Minimalist Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand">
                    <a href="#home" class="logo footer-logo" aria-label="EgheDev Home">EGHE<span class="logo-accent">DEV</span><span class="logo-dot">.</span></a>
                    <a href="mailto:eghedestiny10@gmail.com" class="footer-email">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                        <span>eghedestiny10@gmail.com</span>
                    </a>
                </div>
                <div class="social-links" aria-label="External Profiles">
                    <a href="https://www.upwork.com/freelancers/~0115b4811e32b7417f" target="_blank" rel="noopener noreferrer" aria-label="Upwork Profile" title="Upwork">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M18.561 13.158c-1.102 0-2.135-.467-3.074-1.227l.228-1.076.008-.042c.207-1.143.849-3.06 2.839-3.06 1.492 0 2.703 1.212 2.703 2.703-.001 1.489-1.212 2.702-2.704 2.702zm0-8.14c-2.539 0-4.51 1.649-5.31 4.366-1.22-1.834-2.148-4.036-2.687-5.892H7.828v7.112c-.002 1.406-1.141 2.546-2.547 2.548-1.405-.002-2.543-1.143-2.545-2.548V3.492H0v7.112c0 2.914 2.37 5.303 5.281 5.303 2.913 0 5.283-2.389 5.283-5.303v-1.19c.529 1.107 1.182 2.229 1.974 3.221l-1.673 7.873h2.797l1.213-5.71c1.063.679 2.285 1.109 3.686 1.109 3 0 5.439-2.452 5.439-5.45 0-3-2.439-5.439-5.439-5.439z"/>
                        </svg>
                    </a>
                    <a href="https://linkedin.com/in/destiny-eghenayahiorre" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn Profile" title="LinkedIn">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </a>
                    <a href="https://github.com/El-Nation" target="_blank" rel="noopener noreferrer" aria-label="GitHub Repository" title="GitHub">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Eghe Destiny. All rights reserved.</p>
                <p>Engineered independently for speed, security, and scale.</p>
            </div>
        </div>
    </footer>

    <!-- Subtle Floating WhatsApp Action -->
    <a href="https://wa.me/2347066784058" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat with Destiny on WhatsApp" title="Chat on WhatsApp">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.264 8.264 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.183 8.183 0 0 1 2.41 5.83c.02 4.54-3.68 8.23-8.22 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.23-.17-.48-.29z"/>
        </svg>
    </a>

    <script src="script.js?v=<?php echo $js_version; ?>"></script>
</body>
</html>
