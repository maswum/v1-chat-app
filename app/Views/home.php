<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chattr — Real-time Chat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    :root {
        --ink: #1a1a1a;
        --ink-muted: #666;
        --ink-faint: #999;
        --surface: #ffffff;
        --surface-2: #f6f5f2;
        --surface-3: #eeecea;
        --accent: #2a5cff;
        --accent-soft: #e8edff;
        --accent-dark: #1a3fcc;
        --green: #1d9e75;
        --green-soft: #e1f5ee;
        --border: rgba(0, 0, 0, 0.08);
        --radius: 14px;
        --radius-sm: 8px;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--surface);
        color: var(--ink);
        font-size: 16px;
        line-height: 1.6;
        -webkit-font-smoothing: antialiased;
    }

    /* NAV */
    nav {
        position: sticky;
        top: 0;
        z-index: 100;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
        padding: 0 1.5rem;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .nav-logo {
        font-family: 'DM Serif Display', serif;
        font-size: 1.4rem;
        color: var(--ink);
        text-decoration: none;
        letter-spacing: -0.02em;
    }

    .nav-logo span {
        color: var(--accent);
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .nav-links a {
        text-decoration: none;
        color: var(--ink-muted);
        font-size: 0.9rem;
        padding: 0.4rem 0.8rem;
        border-radius: var(--radius-sm);
        transition: background 0.15s, color 0.15s;
        font-weight: 400;
    }

    .nav-links a:hover {
        background: var(--surface-2);
        color: var(--ink);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
        font-weight: 500;
        border-radius: var(--radius-sm);
        transition: all 0.15s;
        cursor: pointer;
        border: none;
    }

    .btn-primary {
        background: var(--accent);
        color: #fff;
        padding: 0.5rem 1.2rem;
        font-size: 0.9rem;
    }

    .btn-primary:hover {
        background: var(--accent-dark);
    }

    .btn-outline {
        background: transparent;
        color: var(--ink);
        padding: 0.5rem 1.2rem;
        font-size: 0.9rem;
        border: 1px solid var(--border);
    }

    .btn-outline:hover {
        background: var(--surface-2);
    }

    .btn-large {
        padding: 0.85rem 2rem;
        font-size: 1rem;
        border-radius: var(--radius);
    }

    /* HERO */
    .hero {
        max-width: 700px;
        margin: 0 auto;
        padding: 5rem 1.5rem 4rem;
        text-align: center;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: var(--green-soft);
        color: var(--green);
        font-size: 0.8rem;
        font-weight: 500;
        padding: 0.3rem 0.9rem;
        border-radius: 100px;
        margin-bottom: 1.5rem;
    }

    .hero-badge::before {
        content: '';
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--green);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.4;
        }
    }

    .hero h1 {
        font-family: 'DM Serif Display', serif;
        font-size: clamp(2.4rem, 6vw, 3.8rem);
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin-bottom: 1.25rem;
        color: var(--ink);
    }

    .hero h1 em {
        font-style: italic;
        color: var(--accent);
    }

    .hero p {
        font-size: 1.1rem;
        color: var(--ink-muted);
        max-width: 480px;
        margin: 0 auto 2rem;
        font-weight: 300;
    }

    .hero-actions {
        display: flex;
        gap: 0.75rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* CHAT PREVIEW */
    .preview-wrap {
        background: var(--surface-2);
        padding: 2.5rem 1.5rem 0;
    }

    .preview-window {
        max-width: 680px;
        margin: 0 auto;
        background: var(--surface);
        border: 1px solid var(--border);
        border-bottom: none;
        border-radius: var(--radius) var(--radius) 0 0;
        overflow: hidden;
        box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.06);
    }

    .preview-topbar {
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 500;
        flex-shrink: 0;
    }

    .av-blue {
        background: var(--accent-soft);
        color: var(--accent);
    }

    .av-green {
        background: var(--green-soft);
        color: var(--green);
    }

    .av-amber {
        background: #faeeda;
        color: #ba7517;
    }

    .preview-topbar-info {
        flex: 1;
    }

    .preview-topbar-info strong {
        font-size: 0.9rem;
        font-weight: 500;
        display: block;
    }

    .preview-topbar-info span {
        font-size: 0.75rem;
        color: var(--green);
    }

    .preview-messages {
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        min-height: 220px;
    }

    .msg {
        display: flex;
        align-items: flex-end;
        gap: 0.5rem;
        animation: fadeUp 0.4s ease both;
    }

    .msg.right {
        flex-direction: row-reverse;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .msg:nth-child(1) {
        animation-delay: 0.1s;
    }

    .msg:nth-child(2) {
        animation-delay: 0.25s;
    }

    .msg:nth-child(3) {
        animation-delay: 0.4s;
    }

    .msg:nth-child(4) {
        animation-delay: 0.55s;
    }

    .bubble {
        max-width: 72%;
        padding: 0.55rem 0.9rem;
        border-radius: 14px;
        font-size: 0.88rem;
        line-height: 1.5;
    }

    .bubble-left {
        background: var(--surface-2);
        color: var(--ink);
        border-bottom-left-radius: 4px;
    }

    .bubble-right {
        background: var(--accent);
        color: #fff;
        border-bottom-right-radius: 4px;
    }

    .preview-input-bar {
        border-top: 1px solid var(--border);
        padding: 0.75rem 1rem;
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .preview-input {
        flex: 1;
        background: var(--surface-2);
        border: 1px solid var(--border);
        border-radius: 100px;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
        color: var(--ink-faint);
        font-family: 'DM Sans', sans-serif;
    }

    .send-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--accent);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
    }

    .send-btn svg {
        width: 15px;
        height: 15px;
        fill: white;
    }

    /* FEATURES */
    .features {
        max-width: 860px;
        margin: 0 auto;
        padding: 5rem 1.5rem;
    }

    .section-label {
        font-size: 0.78rem;
        font-weight: 500;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--ink-faint);
        margin-bottom: 0.75rem;
    }

    .section-title {
        font-family: 'DM Serif Display', serif;
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        line-height: 1.15;
        letter-spacing: -0.02em;
        margin-bottom: 3rem;
        max-width: 500px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.25rem;
    }

    .feature-card {
        background: var(--surface-2);
        border-radius: var(--radius);
        padding: 1.5rem;
        border: 1px solid var(--border);
        transition: border-color 0.15s;
    }

    .feature-card:hover {
        border-color: rgba(42, 92, 255, 0.25);
    }

    .feature-icon {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }

    .fi-blue {
        background: var(--accent-soft);
    }

    .fi-green {
        background: var(--green-soft);
    }

    .fi-amber {
        background: #faeeda;
    }

    .fi-pink {
        background: #fbeaf0;
    }

    .feature-card h3 {
        font-size: 0.95rem;
        font-weight: 500;
        margin-bottom: 0.4rem;
    }

    .feature-card p {
        font-size: 0.85rem;
        color: var(--ink-muted);
        line-height: 1.55;
        font-weight: 300;
    }

    /* CTA */
    .cta-section {
        background: var(--ink);
        color: #fff;
        padding: 5rem 1.5rem;
        text-align: center;
    }

    .cta-section h2 {
        font-family: 'DM Serif Display', serif;
        font-size: clamp(1.8rem, 4vw, 2.8rem);
        letter-spacing: -0.02em;
        margin-bottom: 1rem;
    }

    .cta-section p {
        color: rgba(255, 255, 255, 0.55);
        font-size: 1rem;
        margin-bottom: 2rem;
        font-weight: 300;
    }

    .btn-white {
        background: #fff;
        color: var(--ink);
        padding: 0.85rem 2rem;
        font-size: 1rem;
        font-weight: 500;
        border-radius: var(--radius);
    }

    .btn-white:hover {
        background: #f0f0f0;
    }

    /* FOOTER */
    footer {
        border-top: 1px solid var(--border);
        padding: 1.5rem;
        text-align: center;
        font-size: 0.8rem;
        color: var(--ink-faint);
    }

    /* MOBILE */
    .hamburger {
        display: none;
    }

    @media (max-width: 600px) {
        .nav-links .btn-outline {
            display: none;
        }

        .hamburger {
            display: flex;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
        }

        .hamburger span {
            width: 22px;
            height: 2px;
            background: var(--ink);
            border-radius: 2px;
            transition: all 0.2s;
        }

        .hero {
            padding: 3rem 1.25rem 2.5rem;
        }

        .features {
            padding: 3rem 1.25rem;
        }

        .features-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body>

    <!-- NAV -->
    <nav>
        <a class="nav-logo" href="#">Chattr<span>.</span></a>
        <div class="nav-links">
            <a href="#features">Features</a>
            <a href="<?= base_url('login') ?>" class="btn btn-outline">Log in</a>
            <a href="<?= base_url('register') ?>" class="btn btn-primary">Sign up</a>
        </div>
        <button class="hamburger" aria-label="Menu" onclick="this.classList.toggle('open')">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-badge">Live &amp; online now</div>
        <h1>Chat that feels<br><em>instant &amp; real</em></h1>
        <p>A clean, fast messaging app built with CodeIgniter 4. Connect with anyone, anywhere.</p>
        <div class="hero-actions">
            <a href="<?= base_url('register') ?>" class="btn btn-primary btn-large">Get started free</a>
            <a href="<?= base_url('login') ?>" class="btn btn-outline btn-large">Sign in</a>
        </div>
    </section>

    <!-- CHAT PREVIEW -->
    <div class="preview-wrap">
        <div class="preview-window">
            <div class="preview-topbar">
                <div class="avatar av-green">MR</div>
                <div class="preview-topbar-info">
                    <strong>Maya R.</strong>
                    <span>● Online</span>
                </div>
            </div>
            <div class="preview-messages">
                <div class="msg">
                    <div class="avatar av-green" style="width:26px;height:26px;font-size:0.65rem;">MR</div>
                    <div class="bubble bubble-left">Hey! Did you see the new design?</div>
                </div>
                <div class="msg right">
                    <div class="avatar av-blue" style="width:26px;height:26px;font-size:0.65rem;">ME</div>
                    <div class="bubble bubble-right">Just opened it — looks great 🔥</div>
                </div>
                <div class="msg">
                    <div class="avatar av-green" style="width:26px;height:26px;font-size:0.65rem;">MR</div>
                    <div class="bubble bubble-left">Can we hop on a call later?</div>
                </div>
                <div class="msg right">
                    <div class="avatar av-blue" style="width:26px;height:26px;font-size:0.65rem;">ME</div>
                    <div class="bubble bubble-right">Sure, 3pm works for me!</div>
                </div>
            </div>
            <div class="preview-input-bar">
                <div class="preview-input">Type a message…</div>
                <button class="send-btn" aria-label="Send">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 21l21-9L2 3v7l15 2-15 2v7z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- FEATURES -->
    <section class="features" id="features">
        <p class="section-label">Why Chattr</p>
        <h2 class="section-title">Everything you need, nothing you don't</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon fi-blue">⚡</div>
                <h3>Real-time messages</h3>
                <p>Messages appear instantly without page reloads, powered by polling or WebSockets.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon fi-green">🔒</div>
                <h3>Secure by default</h3>
                <p>Authentication, CSRF protection, and input sanitization built right in with CI4 Shield.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon fi-amber">👥</div>
                <h3>Group &amp; direct chats</h3>
                <p>Start a private conversation or spin up a group room in seconds.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon fi-pink">📱</div>
                <h3>Mobile friendly</h3>
                <p>Fully responsive layout that works great on any screen size.</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <h2>Ready to start chatting?</h2>
        <p>Create your free account in under 30 seconds.</p>
        <a href="<?= base_url('register') ?>" class="btn btn-white btn-large">Create account</a>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>Built with CodeIgniter 4 · <?= date('Y') ?></p>
    </footer>

</body>

</html>