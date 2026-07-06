<?php
// =============================================================================
// index.php — Pure Static Intro / Landing Page (Privacy Protected)
// =============================================================================
require_once __DIR__ . '/includes/db.php';
startSession();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentForge - Freelance Services</title>
    <style>
        /* ── Global & Static Header ── */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Macan', sans-serif; background-color: #ffffff; color: #404145; overflow-x: hidden; }
        .static-header { width: 100vw; background: #ffffff; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e4e5e7; position: relative; z-index: 10; }
        .static-logo { font-size: 1.5rem; font-weight: 800; color: #404145; text-decoration: none; }
        .static-logo span { color: #ff7a00; } 
        .header-join-btn { background: #1dbf73; color: white; padding: 8px 20px; border-radius: 4px; text-decoration: none; font-weight: 600; transition: background 0.3s; }
        .header-join-btn:hover { background: #19a463; }

        /* 👇 NAYA: Sticky Search Header CSS 👇 */
        .sticky-search-header {
            position: fixed; top: 0; left: 0; width: 100vw; background: white; padding: 10px 50px;
            display: flex; align-items: center; justify-content: center; gap: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); z-index: 1000;
            transform: translateY(-100%); transition: transform 0.3s ease;
        }
        .sticky-search-header.visible { transform: translateY(0); }
        .sticky-search-bar { display: flex; width: 100%; max-width: 600px; border: 1px solid #e4e5e7; border-radius: 4px; overflow: hidden; }
        .sticky-search-input { flex: 1; padding: 10px 15px; border: none; outline: none; font-size: 1rem; color: #333; }
        .sticky-search-btn { background: #1dbf73; color: white; border: none; padding: 0 20px; font-weight: bold; cursor: pointer; transition: background 0.3s; }
        .sticky-search-btn:hover { background: #19a463; }

        /* ── Hero CSS ── */
        .fiverr-hero { position: relative; height: 80vh; min-height: 500px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .fiverr-video-bg { position: absolute; top: 50%; left: 50%; min-width: 100%; min-height: 100%; width: auto; height: auto; z-index: 0; transform: translate(-50%, -50%); object-fit: cover; }
        .fiverr-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); z-index: 1; }
        .fiverr-content { position: relative; z-index: 2; width: 100%; max-width: 800px; padding: 0 20px; color: white; }
        .fiverr-title { font-size: 3.5rem; font-weight: 700; line-height: 1.2; margin-bottom: 2rem; }
        .fiverr-search-bar { display: flex; background: white; border-radius: 4px; overflow: hidden; margin-bottom: 1.5rem; }
        .fiverr-search-input { flex: 1; padding: 15px 20px; font-size: 1.1rem; border: none; outline: none; color: #333; }
        .fiverr-search-btn { background: #1dbf73; color: white; border: none; padding: 0 30px; font-size: 1.2rem; cursor: pointer; font-weight: bold; }
        
        /* ── Popular Services Cards CSS ── */
        .services-wrapper { padding: 4rem 3rem; background: #ffffff; }
        .section-heading-left { font-size: 2rem; color: #404145; margin-bottom: 2rem; max-width: 1200px; margin: 0 auto; font-weight: 700; text-align: left; }
        .services-carousel { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; max-width: 1200px; margin: 0 auto; }
        .service-card { height: 280px; background-color: #005c2b; border-radius: 12px; padding: 20px; position: relative; text-decoration: none; color: white; transition: opacity 0.3s ease; box-sizing: border-box; overflow: hidden; }
        .service-card:hover { opacity: 0.9; }
        .service-card span { font-size: 1.3rem; font-weight: bold; line-height: 1.3; z-index: 2; position: relative; display: block; }
        .service-card img { position: absolute; bottom: 15px; right: 15px; width: 85%; height: 130px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .bg-orange { background-color: #be5a24; }
        .bg-dark { background-color: #222222; }
        .bg-teal { background-color: #0d5f5f; }

        /* ── Features & Guides CSS ── */
        .features-section, .guides-wrapper { padding: 4rem 3rem; background: #ffffff; }
        .features-container, .guides-container { max-width: 1200px; margin: 0 auto; }
        .features-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e4e5e7; padding-bottom: 1.5rem; margin-bottom: 3rem; }
        .features-header h2 { font-size: 2.2rem; color: #404145; font-weight: 700; margin: 0; }
        .btn--dark { background: #222; color: white; padding: 10px 24px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 1rem; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2.5rem; margin-bottom: 4rem; }
        .feature-item svg { width: 40px; height: 40px; margin-bottom: 1rem; color: #404145; stroke-width: 1.5; }
        .feature-item p { font-size: 1.1rem; color: #404145; line-height: 1.4; }
        
        .custom-banner { width: 100vw; margin-left: calc(50% - 50vw); height: 600px; object-fit: cover; display: block; background-color: #005c2b; }
        
        .guides-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 5rem; }
        .guide-card img { width: 100%; height: 240px; object-fit: cover; border-radius: 4px; margin-bottom: 1rem; }
        .guide-card h3 { font-size: 1.1rem; color: #404145; font-weight: 600; }
        .cta-banner { background-color: #4d1727; border-radius: 12px; padding: 4rem 2rem; text-align: center; color: white; display: flex; flex-direction: column; align-items: center; }
        .cta-banner h2 { font-size: 3rem; font-weight: 700; margin-bottom: 2rem; }
        .cta-banner h2 span { color: #fc835b; font-style: italic; font-family: Georgia, serif; } 
        .cta-btn { background-color: white; color: #4d1727; padding: 12px 30px; border-radius: 4px; font-weight: bold; font-size: 1.1rem; text-decoration: none; }

        /* ── Bottom Video Section CSS ── */
        .bottom-video-section { position: relative; height: 60vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .bottom-video-content { position: relative; z-index: 2; text-align: center; color: white; padding: 0 20px; }
        .bottom-aesthetic-text { font-size: 4rem; font-weight: 800; line-height: 1.1; margin: 0; }
        .bottom-aesthetic-text span { color: #1dbf73; }
        .bottom-sub-text { font-size: 1.5rem; margin-top: 15px; }
        footer { text-align: center; padding: 3rem; color: #b5b6ba; font-size: 0.9rem; border-top: 1px solid #e4e5e7; }
    </style>
</head>
<body>

    <nav class="static-header">
        <a href="#" class="static-logo">⚡ TalentForge</a>
        <a href="<?= BASE_URL ?>/pages/login.php?force_login=1" class="header-join-btn">Sign In</a>
    </nav>

    <div id="stickyHeader" class="sticky-search-header">
        <a href="#" class="static-logo">⚡ TalentForge</a>
        <form action="<?= BASE_URL ?>/services.php" method="GET" class="sticky-search-bar">
            <input type="text" name="service" class="sticky-search-input" placeholder="What service are you looking for today?">
            <button type="submit" class="sticky-search-btn">Search</button>
        </form>
    </div>

    <div class="fiverr-hero">
        <video autoplay muted loop playsinline class="fiverr-video-bg">
            <source src="<?= BASE_URL ?>/assets/background.mp4" type="video/mp4">
        </video>
        <div class="fiverr-overlay"></div>
        <div class="fiverr-content">
            <h1 class="fiverr-title">Our students<br>will take it from here</h1>
            <form action="<?= BASE_URL ?>/services.php" method="GET" class="fiverr-search-bar">
                <input type="text" name="service" class="fiverr-search-input" placeholder="Search for any service or skill...">
                <button type="submit" class="fiverr-search-btn">Search</button>
            </form>
        </div>
    </div>

    <div class="services-wrapper">
        <h2 class="section-heading-left">Popular services</h2>
        <div class="services-carousel">
            <a href="<?= BASE_URL ?>/services.php?service=Website+Development" class="service-card">
                <span>Website<br>Development</span>
                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=300&q=80" alt="Web Dev">
            </a>
            <a href="<?= BASE_URL ?>/services.php?service=UI" class="service-card bg-orange">
                <span>UI/UX<br>Design</span>
                <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=300&q=80" alt="UI Design">
            </a>
            <a href="<?= BASE_URL ?>/services.php?service=Video+Editing" class="service-card bg-dark">
                <span>Video<br>Editing</span>
                <img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?w=300&q=80" alt="Video Editing">
            </a>
            <a href="<?= BASE_URL ?>/services.php?service=Software+Development" class="service-card bg-teal">
                <span>Software<br>Development</span>
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=300&q=80" alt="Software Dev">
            </a>
        </div>
    </div>

    <div class="features-section">
        <div class="features-container">
            <div class="features-header">
                <h2>Make it all happen with freelancers</h2>
                <a href="<?= BASE_URL ?>/pages/login.php?force_login=1" class="btn--dark">Join now</a>
            </div>
            
            <div class="features-grid">
                <div class="feature-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <p>Access a pool of top talent across various categories</p>
                </div>
                <div class="feature-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p>Enjoy a simple, easy-to-use matching experience</p>
                </div>
                <div class="feature-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <p>Get quality work done quickly and within budget</p>
                </div>
                <div class="feature-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p>Only pay when you're happy</p>
                </div>
            </div>
            
            <img src="<?= BASE_URL ?>/assets/your-custom-banner.jpg" alt="" class="custom-banner">
        </div>
    </div>

    <div class="guides-wrapper">
        <div class="guides-container">
            <h2 class="section-heading-left">Guides to help you grow</h2>
            <div class="guides-grid">
                <div class="guide-card">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&q=80" alt="1">
                    <h3>Start a side business</h3>
                </div>
                <div class="guide-card">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&q=80" alt="2">
                    <h3>Ecommerce business Ideas</h3>
                </div>
                <div class="guide-card">
                    <img src="https://images.unsplash.com/photo-1434626881859-194d67b2b86f?w=600&q=80" alt="3">
                    <h3>Start an online business and work from home</h3>
                </div>
            </div>

            <div class="cta-banner">
                <h2>Freelance services at your <span>fingertips</span></h2>
                <a href="<?= BASE_URL ?>/pages/login.php?force_login=1" class="cta-btn">Join TalentForge</a>
            </div>
        </div>
    </div>

    <div class="bottom-video-section">
        <video autoplay muted loop playsinline class="fiverr-video-bg">
            <source src="<?= BASE_URL ?>/assets/background2.mp4" type="video/mp4">
        </video>
        <div class="fiverr-overlay" style="background: rgba(0, 0, 0, 0.6);"></div>
        <div class="bottom-video-content">
            <h2 class="bottom-aesthetic-text">Unleash your potential.<br>Be great with <span>TalentForge</span>.</h2>
            <p class="bottom-sub-text">Connecting the brightest minds with the best opportunities.</p>
        </div>
    </div>

    <footer>
        <p>&copy; <?= date('Y') ?> TalentForge. All rights reserved.</p>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            var stickyHeader = document.getElementById('stickyHeader');
            // Jab user 400px neeche scroll karega tab yeh header bahar aayega
            if (window.scrollY > 400) {
                stickyHeader.classList.add('visible');
            } else {
                stickyHeader.classList.remove('visible');
            }
        });
    </script>
</body>
</html>