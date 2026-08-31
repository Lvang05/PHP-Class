<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leon Krueger — Junior Developer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg: #0E141B;
            --panel: #141C25;
            --panel-raised: #182130;
            --ink: #E9ECEE;
            --ink-dim: #A9B2BC;
            --meta: #66707C;
            --line: #26303C;
            --accent: #FF7A45;
            --accent-dim: #7A3A20;
            --teal: #5FBBAE;
            --teal-dim: #24413C;
            --radius: 3px;
            --grid-cell: 34px;
        }

        *{ box-sizing: border-box; }
        html{ scroll-behavior: smooth; }

        body{
            margin:0;
            background:
                    linear-gradient(var(--bg), var(--bg)),
                    repeating-linear-gradient(0deg, rgba(95,187,174,0.05) 0, rgba(95,187,174,0.05) 1px, transparent 1px, transparent var(--grid-cell)),
                    repeating-linear-gradient(90deg, rgba(95,187,174,0.05) 0, rgba(95,187,174,0.05) 1px, transparent 1px, transparent var(--grid-cell));
            color: var(--ink);
            font-family: 'Inter', sans-serif;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        h1,h2,h3{
            font-family: 'Space Grotesk', sans-serif;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .mono{ font-family: 'IBM Plex Mono', monospace; }

        a{ color: inherit; }
        :focus-visible{ outline: 2px solid var(--teal); outline-offset: 3px; }

        .wrap{
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 28px;
        }

        /* ---------- NAV ---------- */
        header.site{
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(10px);
            background: rgba(14,20,27,0.85);
            border-bottom: 1px solid var(--line);
        }
        .navbar{
            display:flex;
            align-items:center;
            justify-content: space-between;
            padding: 18px 0;
        }
        .brand{
            display:flex;
            align-items:center;
            gap: 10px;
            font-family:'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 1.05rem;
        }
        .brand .tag-id{
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.68rem;
            color: var(--accent);
            border: 1px solid var(--accent-dim);
            padding: 2px 6px;
            border-radius: 2px;
            letter-spacing: 0.04em;
        }
        nav.links{ display:flex; gap: 28px; }
        nav.links a{
            text-decoration:none;
            font-size: 0.88rem;
            color: var(--ink-dim);
            font-weight: 500;
            transition: color 0.15s ease;
        }
        nav.links a:hover{ color: var(--ink); }

        /* ---------- HERO ---------- */
        .hero{
            padding: 88px 0 70px;
        }
        .hero-grid{
            display:grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 48px;
            align-items: start;
        }
        .eyebrow{
            display:inline-flex;
            align-items:center;
            gap: 8px;
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            color: var(--teal);
            margin-bottom: 22px;
        }
        .eyebrow::before{
            content:'';
            width: 7px; height: 7px;
            background: var(--teal);
            border-radius: 50%;
            box-shadow: 0 0 0 3px var(--teal-dim);
        }
        .hero h1{
            font-size: clamp(2.3rem, 4.4vw, 3.4rem);
            line-height: 1.08;
            font-weight: 700;
        }
        .hero h1 span{ color: var(--accent); }
        .hero p.sub{
            margin-top: 20px;
            max-width: 46ch;
            color: var(--ink-dim);
            font-size: 1.04rem;
        }
        .hero-cta{
            margin-top: 32px;
            display:flex;
            gap: 14px;
            flex-wrap: wrap;
        }
        .btn{
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.82rem;
            text-decoration:none;
            padding: 12px 20px;
            border-radius: var(--radius);
            display:inline-flex;
            align-items:center;
            gap: 8px;
            letter-spacing: 0.02em;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .btn-primary{
            background: var(--accent);
            color: #17120E;
            font-weight: 500;
        }
        .btn-primary:hover{ transform: translateY(-1px); background:#ff8b5c; }
        .btn-ghost{
            border: 1px solid var(--line);
            color: var(--ink-dim);
        }
        .btn-ghost:hover{ border-color: var(--teal); color: var(--ink); }

        /* spec tag panel */
        .spec-tag{
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 22px 22px 18px;
            position: relative;
            margin-top: 6px;
        }
        .spec-tag::before{
            content:'';
            position:absolute;
            top: -1px; left: 24px;
            width: 12px; height: 12px;
            background: var(--bg);
            border: 1px solid var(--line);
            border-radius: 50%;
            transform: translateY(-50%);
        }
        .spec-tag .spec-head{
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-bottom: 1px dashed var(--line);
            padding-bottom: 12px;
            margin-bottom: 14px;
        }
        .spec-tag .spec-head span:first-child{
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.72rem;
            color: var(--meta);
            letter-spacing: 0.06em;
        }
        .spec-tag .status-dot{
            display:inline-flex; align-items:center; gap:6px;
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.68rem;
            color: var(--teal);
        }
        .spec-tag .status-dot::before{
            content:''; width:6px; height:6px; border-radius:50%;
            background: var(--teal);
        }
        .spec-row{
            display:flex;
            justify-content: space-between;
            padding: 9px 0;
            border-bottom: 1px solid var(--line);
            font-size: 0.86rem;
        }
        .spec-row:last-child{ border-bottom:none; }
        .spec-row .k{ color: var(--meta); font-family:'IBM Plex Mono', monospace; font-size: 0.72rem; letter-spacing:0.04em; }
        .spec-row .v{ color: var(--ink); font-weight: 500; text-align:right; }

        /* ---------- SECTION SHELL ---------- */
        section{ padding: 64px 0; }
        .section-head{
            display:flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 40px;
            border-bottom: 1px solid var(--line);
            padding-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .section-head h2{
            font-size: 1.7rem;
        }
        .section-head .count{
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.76rem;
            color: var(--meta);
        }

        /* ---------- WORK ORDER CARDS ---------- */
        .orders{
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .order{
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 24px;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        .order.in-view{ opacity: 1; transform: translateY(0); }
        .order::before{
            content:'';
            position:absolute;
            inset: 0 0 auto 0;
            height: 4px;
            background: repeating-linear-gradient(90deg, var(--line) 0 6px, transparent 6px 10px);
        }
        .order-top{
            display:flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
        }
        .order-id{
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.72rem;
            color: var(--meta);
        }
        .stamp{
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.62rem;
            letter-spacing: 0.09em;
            padding: 4px 9px;
            border-radius: 2px;
            transform: rotate(-3deg);
            border: 1px solid currentColor;
        }
        .stamp.live{ color: var(--teal); }
        .stamp.shipped{ color: var(--accent); }
        .stamp.progress{ color: #C9A24B; }
        .order h3{
            font-size: 1.18rem;
            margin-bottom: 6px;
        }
        .order .role{
            font-size: 0.78rem;
            color: var(--meta);
            font-family:'IBM Plex Mono', monospace;
            margin-bottom: 12px;
            display:block;
        }
        .order p{
            color: var(--ink-dim);
            font-size: 0.92rem;
            margin: 0 0 16px;
        }
        .tags{ display:flex; flex-wrap: wrap; gap: 8px; }
        .tags span{
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.68rem;
            color: var(--ink-dim);
            border: 1px solid var(--line);
            padding: 4px 8px;
            border-radius: 2px;
        }

        /* ---------- ABOUT ---------- */
        .about-grid{
            display:grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: start;
        }
        .about-grid p{
            color: var(--ink-dim);
            font-size: 1rem;
            margin: 0 0 16px;
        }
        .stat-block{
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
        }
        .stat-row{
            display:flex;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--line);
        }
        .stat-row:last-child{ border-bottom: none; }
        .stat-row .label{ color: var(--meta); font-size: 0.84rem; }
        .stat-row .value{ font-family:'IBM Plex Mono', monospace; font-size: 0.86rem; color: var(--ink); }

        /* ---------- CONTACT ---------- */
        .contact-panel{
            background: var(--panel-raised);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 46px;
            text-align: center;
        }
        .contact-panel h2{
            font-size: 2rem;
            margin-bottom: 12px;
        }
        .contact-panel p{
            color: var(--ink-dim);
            max-width: 44ch;
            margin: 0 auto 28px;
        }
        .contact-links{
            display:flex;
            justify-content:center;
            gap: 14px;
            flex-wrap: wrap;
        }

        footer{
            padding: 30px 0 46px;
            text-align:center;
            color: var(--meta);
            font-family:'IBM Plex Mono', monospace;
            font-size: 0.72rem;
        }

        @media (max-width: 780px){
            .hero-grid{ grid-template-columns: 1fr; }
            .orders{ grid-template-columns: 1fr; }
            .about-grid{ grid-template-columns: 1fr; }
            nav.links{ display:none; }
            .contact-panel{ padding: 32px 22px; }
        }

        @media (prefers-reduced-motion: reduce){
            html{ scroll-behavior: auto; }
            .order{ transition: none; opacity:1; transform:none; }
        }
    </style>
</head>
<body>

<header class="site">
    <div class="wrap navbar">
        <div class="brand">
            YOUR NAME <span class="tag-id">DEV-01</span>
        </div>
        <nav class="links">
            <a href="#work">Work</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <div class="eyebrow mono">PORTFOLIO — REV 2026.08</div>
            <h1>I build sites that <span>ship</span>, not just render.</h1>
            <p class="sub">Junior developer focused on clean, functional front-end work. I treat every project like a build sheet — tracked, checked, and closed out clean.</p>
            <div class="hero-cta">
                <a href="#work" class="btn btn-primary">View work orders</a>
                <a href="#contact" class="btn btn-ghost">Get in touch</a>
            </div>
        </div>

        <div class="spec-tag">
            <div class="spec-head">
                <span class="mono">SPEC SHEET</span>
                <span class="status-dot">AVAILABLE</span>
            </div>
            <div class="spec-row"><span class="k">ROLE</span><span class="v">Junior Web Developer</span></div>
            <div class="spec-row"><span class="k">BASED</span><span class="v">Your City, ST</span></div>
            <div class="spec-row"><span class="k">STACK</span><span class="v">HTML · CSS · JS</span></div>
            <div class="spec-row"><span class="k">TOOLS</span><span class="v">Git · Figma</span></div>
            <div class="spec-row"><span class="k">EDUCATION</span><span class="v">Your degree / program</span></div>
        </div>
    </div>
</section>

<section id="work">
    <div class="wrap">
        <div class="section-head">
            <h2>Work orders</h2>
            <span class="count mono">05 COMPLETED / IN PROGRESS</span>
        </div>

        <div class="orders">

            <article class="order">
                <div class="order-top">
                    <span class="order-id mono">WO-2024-01</span>
                    <span class="stamp live">LIVE</span>
                </div>
                <h3>Project Name One</h3>
                <span class="role">Short project type — e.g. client site</span>
                <p>One or two sentences on what this project is, who it was for, and what you built or solved.</p>
                <div class="tags"><span>HTML</span><span>CSS</span><span>JavaScript</span></div>
            </article>

            <article class="order">
                <div class="order-top">
                    <span class="order-id mono">WO-2024-02</span>
                    <span class="stamp live">LIVE</span>
                </div>
                <h3>Project Name Two</h3>
                <span class="role">Short project type — e.g. client site</span>
                <p>One or two sentences on what this project is, who it was for, and what you built or solved.</p>
                <div class="tags"><span>HTML</span><span>CSS</span><span>JavaScript</span></div>
            </article>

            <article class="order">
                <div class="order-top">
                    <span class="order-id mono">WO-2025-03</span>
                    <span class="stamp shipped">SHIPPED</span>
                </div>
                <h3>Project Name Three</h3>
                <span class="role">Short project type — e.g. design project</span>
                <p>One or two sentences on what this project is, who it was for, and what you built or solved.</p>
                <div class="tags"><span>Design</span><span>Branding</span></div>
            </article>

            <article class="order">
                <div class="order-top">
                    <span class="order-id mono">WO-2025-04</span>
                    <span class="stamp live">LIVE</span>
                </div>
                <h3>Project Name Four</h3>
                <span class="role">Short project type — e.g. personal tool</span>
                <p>One or two sentences on what this project is, who it was for, and what you built or solved.</p>
                <div class="tags"><span>JavaScript</span><span>DOM</span></div>
            </article>

            <article class="order">
                <div class="order-top">
                    <span class="order-id mono">WO-2025-05</span>
                    <span class="stamp progress">IN PROGRESS</span>
                </div>
                <h3>Project Name Five</h3>
                <span class="role">Short project type — e.g. practice build</span>
                <p>One or two sentences on what this project is, who it was for, and what you built or solved.</p>
                <div class="tags"><span>HTML</span><span>CSS</span></div>
            </article>

        </div>
    </div>
</section>

<section id="about">
    <div class="wrap about-grid">
        <div>
            <div class="eyebrow mono">ABOUT</div>
            <h2 style="font-size:1.7rem; margin-bottom:16px;">A short line about how you approach your work.</h2>
            <p>A couple sentences about your background — what got you into development, what you've been working on, and how you like to work.</p>
            <p>Another short paragraph about your skills, what you're currently learning, or what kind of projects you enjoy most.</p>
            <p>A closing line about what you're looking for next — roles, freelance work, collaborations, etc.</p>
        </div>
        <div class="stat-block">
            <div class="stat-row"><span class="label">Experience</span><span class="value">X yrs</span></div>
            <div class="stat-row"><span class="label">Focus</span><span class="value">Front-end, HTML/CSS/JS</span></div>
            <div class="stat-row"><span class="label">Currently learning</span><span class="value">Your topic</span></div>
            <div class="stat-row"><span class="label">Tools</span><span class="value">Your tools</span></div>
            <div class="stat-row"><span class="label">Location</span><span class="value">Your City, ST</span></div>
        </div>
    </div>
</section>

<section id="contact">
    <div class="wrap">
        <div class="contact-panel">
            <h2>Let's build something.</h2>
            <p>Open to junior developer roles, freelance web builds, and anything that needs a site done right.</p>
            <div class="contact-links">
                <a class="btn btn-primary" href="mailto:[email protected]">Email me</a>
                <a class="btn btn-ghost" href="https://github.com/yourusername" target="_blank" rel="noopener">GitHub</a>
                <a class="btn btn-ghost" href="https://linkedin.com/in/yourusername" target="_blank" rel="noopener">LinkedIn</a>
            </div>
        </div>
    </div>
</section>

<footer class="mono">
    © 2026 YOUR NAME — BUILT WITH HTML/CSS/JS — REV 2026.08
</footer>

<script>
    const orders = document.querySelectorAll('.order');
    if('IntersectionObserver' in window){
        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting){
                    entry.target.classList.add('in-view');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        orders.forEach(o => io.observe(o));
    } else {
        orders.forEach(o => o.classList.add('in-view'));
    }
</script>

</body>
</html>