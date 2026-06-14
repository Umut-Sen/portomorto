<!-- LET OP!!! Deze pagina is eigenlijk gemaakt met wordpress maar omdat dat niet te hosten is het gemaakt met claude AI -->

<?php // Portfolio — Umut Sen ?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Umut Sen — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Quantico:ital,wght@0,400;0,700;1,400&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --purple:   #6B35DC;
      --purple-dark: #4e22a8;
      --green:    #8DCA1A;
      --green-dark: #639922;
      --green-bg: #EAF3DE;
      --green-mid: #C0DD97;
      --yellow:   #FFB944;
      --red:      #F90000;
      --white:    #FFFFFF;
      --offwhite: #F7F4FF;
      --black:    #0E0E0E;
      --gray:     #666;
      --radius:   20px;
      --radius-lg: 32px;
      --font:     'Quantico', sans-serif;
      --mono:     'Space Mono', monospace;
    }

    html { scroll-behavior: smooth; }
    body { font-family: var(--font); background: #F9F7FF; color: var(--black); overflow-x: hidden; }

    /* ── NAV ── */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 56px; height: 64px;
      background: rgba(107,53,220,.96);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255,255,255,.08);
    }
    nav .logo {
      font-family: var(--mono); font-weight: 700; font-size: 1rem;
      color: #fff; letter-spacing: 3px;
    }
    nav .logo span { color: var(--yellow); }
    nav ul { list-style: none; display: flex; gap: 36px; }
    nav ul li a {
      color: rgba(255,255,255,.75); text-decoration: none;
      font-size: .78rem; font-weight: 700; letter-spacing: 2px;
      text-transform: uppercase; transition: color .2s;
      padding-bottom: 2px; border-bottom: 2px solid transparent;
    }
    nav ul li a:hover { color: #fff; border-bottom-color: var(--yellow); }

    /* ── HERO ── */
    #hero {
      min-height: 100vh; background: var(--purple);
      display: flex; align-items: center; padding: 120px 56px 80px;
      position: relative; overflow: hidden;
    }
    #hero::after {
      content: ''; position: absolute;
      width: 700px; height: 700px; border-radius: 50%;
      background: rgba(141,202,26,.07);
      top: -200px; right: -200px; pointer-events: none;
    }
    #hero::before {
      content: ''; position: absolute;
      width: 400px; height: 400px; border-radius: 50%;
      background: rgba(255,185,68,.06);
      bottom: -100px; left: 30%; pointer-events: none;
    }
    .hero-inner {
      max-width: 1160px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr 420px; gap: 80px;
      align-items: center; width: 100%; position: relative; z-index: 1;
    }
    .hero-eyebrow {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2);
      border-radius: 999px; padding: 6px 16px; margin-bottom: 24px;
    }
    .hero-eyebrow .dot {
      width: 8px; height: 8px; border-radius: 50%; background: var(--green);
      box-shadow: 0 0 0 3px rgba(141,202,26,.3);
      animation: glow 2s ease-in-out infinite;
    }
    @keyframes glow { 0%,100%{box-shadow:0 0 0 3px rgba(141,202,26,.3)} 50%{box-shadow:0 0 0 7px rgba(141,202,26,.0)} }
    .hero-eyebrow span { font-size: .75rem; font-weight: 700; color: rgba(255,255,255,.8); letter-spacing: 1.5px; text-transform: uppercase; }

    .hero-name {
      font-size: clamp(3rem, 6vw, 5.5rem); font-weight: 900;
      color: #fff; line-height: 1; margin-bottom: 12px;
    }
    .hero-name em { color: var(--yellow); font-style: normal; }
    .typing-wrap { margin-bottom: 28px; }
    .typing-label { font-family: var(--mono); font-size: .8rem; color: rgba(255,255,255,.4); letter-spacing: 1px; margin-bottom: 6px; }
    .typing-line {
      display: inline-flex; align-items: center; gap: 4px;
      background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15);
      border-radius: 8px; padding: 8px 16px;
      font-size: 1.1rem; font-weight: 700; color: #fff;
      min-width: 200px;
    }
    .cursor { display: inline-block; width: 2px; height: 1.1em; background: var(--yellow); animation: blink .9s step-end infinite; vertical-align: text-bottom; }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0} }

    .hero-desc { font-size: .95rem; line-height: 1.8; color: rgba(255,255,255,.7); max-width: 500px; margin-bottom: 36px; }

    .hero-ctas { display: flex; gap: 14px; flex-wrap: wrap; }
    .btn-primary {
      display: inline-block; background: var(--yellow); color: var(--black);
      font-family: var(--font); font-weight: 900; font-size: .85rem;
      padding: 14px 28px; border-radius: 999px; text-decoration: none;
      letter-spacing: 1px; transition: transform .2s, box-shadow .2s;
      box-shadow: 0 4px 20px rgba(255,185,68,.4);
    }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(255,185,68,.5); }
    .btn-outline {
      display: inline-block; background: transparent;
      border: 1.5px solid rgba(255,255,255,.3); color: #fff;
      font-family: var(--font); font-weight: 700; font-size: .85rem;
      padding: 14px 28px; border-radius: 999px; text-decoration: none;
      letter-spacing: 1px; transition: border-color .2s, background .2s;
    }
    .btn-outline:hover { border-color: #fff; background: rgba(255,255,255,.08); }

    .hero-photo-wrap {
      position: relative;
    }
    .hero-photo-wrap::before {
      content: ''; position: absolute;
      inset: -12px; border-radius: 24px;
      border: 2px dashed rgba(141,202,26,.35);
    }
    .hero-photo-wrap img {
      width: 100%; border-radius: 20px;
      display: block; object-fit: cover;
      box-shadow: 0 30px 80px rgba(0,0,0,.4);
    }
    .hero-badge {
      position: absolute; bottom: -16px; left: -16px;
      background: var(--green); color: #173404;
      font-family: var(--mono); font-weight: 700; font-size: .75rem;
      padding: 10px 16px; border-radius: 12px; letter-spacing: 1px;
      box-shadow: 0 8px 24px rgba(141,202,26,.4);
    }

    /* ── STATS BAR ── */
    .stats-bar {
      background: var(--white); padding: 36px 56px;
      border-bottom: 1px solid #EDE8FB;
    }
    .stats-inner {
      max-width: 1160px; margin: 0 auto;
      display: grid; grid-template-columns: repeat(4,1fr); gap: 0;
    }
    .stat-item {
      text-align: center; padding: 0 20px;
      border-right: 1px solid #EDE8FB;
    }
    .stat-item:last-child { border-right: none; }
    .stat-number { font-family: var(--mono); font-size: 2rem; font-weight: 700; color: var(--purple); }
    .stat-label { font-size: .78rem; font-weight: 700; color: var(--gray); letter-spacing: 1.5px; text-transform: uppercase; margin-top: 4px; }

    /* ── SECTION WRAPPER ── */
    .section-wrap { max-width: 1160px; margin: 0 auto; padding: 0 56px; }
    section { padding: 100px 0; }

    /* ── OVER MIJ ── */
    #over-mij { background: var(--green-bg); }
    .about-grid {
      display: grid; grid-template-columns: 1fr 1.4fr; gap: 80px; align-items: center;
    }
    .about-left {}
    .section-tag {
      display: inline-block; background: var(--green); color: #173404;
      font-size: .7rem; font-weight: 700; letter-spacing: 2px;
      text-transform: uppercase; padding: 6px 14px; border-radius: 999px;
      margin-bottom: 20px;
    }
    .section-tag.purple { background: var(--purple); color: #fff; }
    .section-h2 { font-size: clamp(2.2rem, 4vw, 3.5rem); font-weight: 900; line-height: 1.05; margin-bottom: 20px; }
    .about-left p { font-size: .95rem; line-height: 1.8; color: #3a3a3a; }

    .license-list { display: flex; flex-direction: column; gap: 14px; margin-top: 28px; }
    .license-item {
      display: flex; align-items: flex-start; gap: 14px;
      background: var(--white); border-radius: var(--radius);
      padding: 16px 20px; border: 1px solid var(--green-mid);
    }
    .license-icon {
      width: 36px; height: 36px; border-radius: 10px;
      background: var(--green); color: #173404;
      display: flex; align-items: center; justify-content: center;
      font-weight: 900; font-size: .8rem; flex-shrink: 0;
    }
    .license-item h4 { font-size: .85rem; font-weight: 900; color: var(--black); margin-bottom: 3px; }
    .license-item p  { font-size: .78rem; color: var(--gray); line-height: 1.5; }

    .about-photo {
      position: relative;
    }
    .about-photo img {
      width: 100%; border-radius: var(--radius-lg);
      display: block; object-fit: cover; object-position: top;
      box-shadow: 0 20px 60px rgba(99,153,34,.2);
      border: 3px solid var(--green-mid);
    }
    .about-skills-badge {
      position: absolute; top: 24px; right: -20px;
      background: var(--white); border: 1.5px solid var(--green-mid);
      border-radius: 16px; padding: 14px 20px;
      box-shadow: 0 8px 32px rgba(99,153,34,.15);
    }
    .skill-tag {
      display: inline-block; background: var(--green-bg);
      color: var(--green-dark); font-size: .7rem; font-weight: 700;
      padding: 4px 10px; border-radius: 999px; margin: 3px;
      letter-spacing: .5px;
    }

    /* ── PROJECTEN ── */
    #projecten { background: var(--purple); }
    #projecten .section-h2 { color: #fff; }
    .projects-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 60px; }
    .projects-header p { color: rgba(255,255,255,.6); font-size: .9rem; max-width: 320px; line-height: 1.7; }

    .projects-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; }
    .project-card {
      background: rgba(255,255,255,.07);
      border: 1px solid rgba(255,255,255,.12);
      border-radius: var(--radius-lg); overflow: hidden;
      transition: transform .35s cubic-bezier(.25,.8,.25,1), background .35s, border-color .35s;
      text-decoration: none; display: block;
    }
    .project-card:hover {
      transform: translateY(-8px);
      background: rgba(255,255,255,.12);
      border-color: rgba(141,202,26,.4);
    }
    .project-card .card-img {
      height: 200px; overflow: hidden; position: relative;
    }
    .project-card .card-img img {
      width: 100%; height: 100%; object-fit: cover; object-position: top;
      transition: transform .5s;
    }
    .project-card:hover .card-img img { transform: scale(1.04); }
    .project-card .card-body { padding: 22px 22px 20px; }
    .project-card .card-label {
      font-size: .7rem; font-weight: 700; letter-spacing: 2px;
      text-transform: uppercase; color: var(--green); margin-bottom: 8px;
    }
    .project-card .card-title { font-size: 1.15rem; font-weight: 900; color: #fff; margin-bottom: 8px; }
    .project-card .card-desc { font-size: .8rem; color: rgba(255,255,255,.55); line-height: 1.6; }
    .project-card .card-arrow {
      margin-top: 16px; display: inline-flex; align-items: center; gap: 6px;
      font-size: .78rem; font-weight: 700; color: var(--green); letter-spacing: 1px;
    }
    .wip-pill {
      display: inline-block; background: rgba(255,185,68,.15);
      border: 1px solid rgba(255,185,68,.3); color: var(--yellow);
      font-size: .65rem; font-weight: 700; padding: 3px 10px;
      border-radius: 999px; letter-spacing: 1px; margin-left: 8px; vertical-align: middle;
    }

    /* ── PROJECT DETAILS ── */
    .detail-section { background: var(--white); }
    .detail-section:nth-child(even) { background: var(--offwhite); }
    .detail-grid {
      display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;
    }
    .detail-grid.flip { direction: rtl; }
    .detail-grid.flip > * { direction: ltr; }

    .detail-card {
      padding: 40px; border-radius: var(--radius-lg);
      background: var(--white); border: 1.5px solid #EDE8FB;
      box-shadow: 0 4px 32px rgba(107,53,220,.06);
    }
    .detail-card h2 { font-size: 1.8rem; font-weight: 900; margin-bottom: 6px; color: var(--black); }
    .detail-card h2 .sub { font-size: 1rem; font-weight: 400; color: var(--gray); }
    .detail-card .intro { font-size: .9rem; line-height: 1.75; color: #444; margin-bottom: 24px; margin-top: 14px; }

    .detail-items { display: flex; flex-direction: column; gap: 16px; }
    .detail-item {
      display: flex; gap: 14px; align-items: flex-start;
    }
    .detail-item .di-icon {
      width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
      background: var(--offwhite); border: 1px solid #EDE8FB;
      display: flex; align-items: center; justify-content: center;
      font-size: .8rem; color: var(--purple);
    }
    .detail-item h4 { font-size: .85rem; font-weight: 900; color: var(--black); margin-bottom: 4px; }
    .detail-item p  { font-size: .8rem; line-height: 1.65; color: #555; }

    .detail-link {
      display: inline-flex; align-items: center; gap: 8px;
      margin-top: 28px; background: var(--purple); color: #fff;
      font-family: var(--font); font-weight: 700; font-size: .8rem;
      padding: 12px 22px; border-radius: 999px; text-decoration: none;
      letter-spacing: 1px; transition: background .2s;
    }
    .detail-link:hover { background: var(--purple-dark); }
    .detail-link.wip { background: var(--yellow); color: var(--black); }

    .detail-img {
      border-radius: var(--radius-lg); overflow: hidden;
      height: 560px;
      box-shadow: 0 20px 60px rgba(107,53,220,.12);
      border: 1.5px solid #EDE8FB;
      perspective: 800px; transform: perspective(800px) rotateY(8deg);
      transition: transform .6s cubic-bezier(.25,.8,.25,1);
    }
    .detail-img:hover { transform: perspective(800px) rotateY(-8deg); }
    .detail-img img {
      width: 100%; height: 100%; object-fit: cover; object-position: top; display: block;
    }

    /* ── CONTACT ── */
    #contact {
      background: var(--purple); text-align: center;
    }
    .contact-inner { max-width: 640px; margin: 0 auto; }
    .contact-inner .section-h2 { color: #fff; margin-bottom: 16px; }
    .contact-inner p { color: rgba(255,255,255,.65); font-size: .95rem; line-height: 1.8; margin-bottom: 36px; }

    /* ── FOOTER ── */
    footer {
      background: #0a0a0a; color: rgba(255,255,255,.3);
      text-align: center; padding: 28px;
      font-family: var(--mono); font-size: .75rem; letter-spacing: 1px;
    }
    footer span { color: var(--yellow); }

    /* ── RESPONSIVE ── */
    @media (max-width: 1000px) {
      nav { padding: 0 24px; }
      .section-wrap { padding: 0 24px; }
      #hero { padding: 100px 24px 60px; }
      .stats-bar { padding: 28px 24px; }
      .hero-inner, .about-grid, .detail-grid, .detail-grid.flip { grid-template-columns: 1fr; direction: ltr; gap: 40px; }
      .hero-photo-wrap, .about-photo { display: none; }
      .projects-grid { grid-template-columns: 1fr; max-width: 440px; }
      .detail-img { height: 240px; transform: none; }
      .stats-inner { grid-template-columns: 1fr 1fr; gap: 20px; }
      .stat-item { border-right: none; border-bottom: 1px solid #EDE8FB; padding: 14px 0; }
      .stat-item:last-child, .stat-item:nth-child(2n) { border-bottom: none; }
      .projects-header { flex-direction: column; align-items: flex-start; gap: 12px; }
    }
    @media (max-width: 600px) {
      nav ul { display: none; }
      .hero-ctas { flex-direction: column; }
      .stats-inner { grid-template-columns: 1fr 1fr; }
    }
  </style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="logo">U<span>.</span>SEN</div>
  <ul>
    <li><a href="#over-mij">Over mij</a></li>
    <li><a href="#projecten">Projecten</a></li>
    <li><a href="#detail-beautysen">Beautysen</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<!-- HERO -->
<section id="hero">
  <div class="hero-inner">
    <div>
      <div class="hero-eyebrow">
        <div class="dot"></div>
        <span>Beschikbaar voor projecten</span>
      </div>
      <h1 class="hero-name">Umut<br><em>Sen.</em></h1>
      <div class="typing-wrap">
        <div class="typing-label">// momenteel</div>
        <div class="typing-line">
          <span id="typing-text">Programmeur</span><span class="cursor"></span>
        </div>
      </div>
      <p>LET OP!!! Deze pagina is eigenlijk gemaakt met wordpress maar omdat dat niet te hosten is het gemaakt met claude AI</p>
      <p class="hero-desc">
        Momenteel studeer ik nog, maar in mijn vrije tijd en tijdens projecten vertaal ik vette concepten
        naar pixel-perfecte websites. Ik focus me op schone code, modern design en een soepele gebruikerservaring.
      </p>
      <div class="hero-ctas">
        <a href="#projecten" class="btn-primary">Bekijk mijn werk</a>
        <a href="#contact" class="btn-outline">Neem contact op</a>
      </div>
    </div>
    <div class="hero-photo-wrap">
      <img src="WIN_20260606_13_02_21_Pro.jpg" alt="Umut Sen">
      <div class="hero-badge">ROC Student &amp; Developer</div>
    </div>
  </div>
</section>

<!-- STATS -->
<div class="stats-bar">
  <div class="stats-inner">
    <div class="stat-item">
      <div class="stat-number">3+</div>
      <div class="stat-label">Live projecten</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">3</div>
      <div class="stat-label">Rijbewijzen</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">WP</div>
      <div class="stat-label">WordPress expert</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">SEO</div>
      <div class="stat-label">On-page optimalisatie</div>
    </div>
  </div>
</div>

<!-- OVER MIJ -->
<section id="over-mij">
  <div class="section-wrap">
    <div class="about-grid">
      <div class="about-left">
        <div class="section-tag">Over mij</div>
        <h2 class="section-h2">Gedreven MBO-student &amp; ondernemer</h2>
        <p>
          Ik ben de ondernemer achter <strong>Beautysen.nl</strong> en zet mijn passie voor webdevelopment, SEO en software testing direct om in praktische resultaten. Naast de code ben ik ook breed inzetbaar op de weg:
        </p>
        <div class="license-list">
          <div class="license-item">
            <div class="license-icon">A1</div>
            <div>
              <h4>Motorrijbewijs A1</h4>
              <p>Sterk verkeersinzicht, snelle anticipatie en een hoog niveau van voertuigbeheersing.</p>
            </div>
          </div>
          <div class="license-item">
            <div class="license-icon">B</div>
            <div>
              <h4>Rijbewijs B</h4>
              <p>Ruime ervaring en diepgaande kennis van de CBR-rijprocedures en verkeersregels (RVV 1990).</p>
            </div>
          </div>
          <div class="license-item">
            <div class="license-icon">AM</div>
            <div>
              <h4>Rijbewijs AM</h4>
              <p>Ervaring met vlotte en flexibele stadsmobiliteit.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="about-photo">
        <img src="WIN_20260606_13_02_21_Pro.jpg" alt="Umut Sen">
        <div class="about-skills-badge">
          <div style="font-size:.7rem;font-weight:900;color:var(--green-dark);margin-bottom:8px;letter-spacing:1px;">SKILLS</div>
          <div>
            <span class="skill-tag">WordPress</span>
            <span class="skill-tag">Breakdance</span>
            <span class="skill-tag">SEO</span>
            <span class="skill-tag">Laragon</span>
            <span class="skill-tag">Google Ads</span>
            <span class="skill-tag">Testing</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROJECTEN OVERZICHT -->
<section id="projecten">
  <div class="section-wrap">
    <div class="projects-header">
      <div>
        <div class="section-tag">Portfolio</div>
        <h2 class="section-h2">Mijn projecten</h2>
      </div>
      <p>Van e-commerce tot lokale webshops — elk project gebouwd met schone code en een focus op resultaat.</p>
    </div>
    <div class="projects-grid">

      <a href="#detail-beautysen" class="project-card">
        <div class="card-img">
          <img src="screencapture-beautysen-nl-2026-06-06-13_16_31-scaled.png" alt="Beautysen.nl">
        </div>
        <div class="card-body">
          <div class="card-label">Schoonheidssalon</div>
          <div class="card-title">Beautysen.nl</div>
          <div class="card-desc">WordPress webshop gebouwd met Breakdance. On-page SEO, Google Ads voorbereiding en gestructureerde kwaliteitstests.</div>
          <div class="card-arrow">Bekijk project →</div>
        </div>
      </a>

      <a href="#detail-senshop" class="project-card">
        <div class="card-img">
          <img src="screencapture-senshop-nl-2026-06-06-13_19_13-scaled.png" alt="Senshop.nl">
        </div>
        <div class="card-body">
          <div class="card-label">E-commerce</div>
          <div class="card-title">Senshop.nl</div>
          <div class="card-desc">Tuinsproducten &amp; elektrotechniek webshop. WordPress + Breakdance met sterke SEO-structuur en kwaliteitscontrole.</div>
          <div class="card-arrow">Bekijk project →</div>
        </div>
      </a>

      <a href="#detail-biosen" class="project-card">
        <div class="card-img">
          <img src="screencapture-biosen-nl-2026-06-06-13_21_51-scaled.png" alt="Biosen.nl">
        </div>
        <div class="card-body">
          <div class="card-label">B2C webshop <span class="wip-pill">WIP</span></div>
          <div class="card-title">Biosen.nl</div>
          <div class="card-desc">Direct-to-consumer shop voor afslankkoffie &amp; anti-aging crème. Lokaal ontwikkeld in Laragon, klaar voor lancering.</div>
          <div class="card-arrow">Bekijk project →</div>
        </div>
      </a>

    </div>
  </div>
</section>

<!-- DETAIL: BEAUTYSEN -->
<section class="detail-section" id="detail-beautysen" style="padding:100px 56px;">
  <div class="section-wrap" style="padding:0;">
    <div class="detail-grid">
      <div class="detail-card">
        <div class="section-tag" style="margin-bottom:16px;">Project 01</div>
        <h2>Beautysen<span class="sub">.nl</span></h2>
        <p class="intro">Volledige technische en strategische realisatie van een professionele WordPress webshop voor een schoonheidssalon.</p>
        <div class="detail-items">
          <div class="detail-item">
            <div class="di-icon">💻</div>
            <div>
              <h4>Webontwikkeling</h4>
              <p>Gebouwd in WordPress met de <strong>Breakdance builder</strong>. Lokale ontwikkelomgeving via <strong>Laragon</strong>. Schone, conversiegerichte code zonder overbodige ballast.</p>
            </div>
          </div>
          <div class="detail-item">
            <div class="di-icon">📈</div>
            <div>
              <h4>SEO &amp; Marketing</h4>
              <p>Uitgebreid zoekwoordenonderzoek, on-page SEO geoptimaliseerd en fundering gelegd voor Google Ads campagnes.</p>
            </div>
          </div>
          <div class="detail-item">
            <div class="di-icon">✅</div>
            <div>
              <h4>Kwaliteitswaarborging</h4>
              <p>Gestructureerde testplannen met equivalentieklassen en randwaardenanalyse. Alle flows—productoverzicht tot afrekenproces—grondig getest.</p>
            </div>
          </div>
        </div>
        <a href="https://beautysen.nl/" target="_blank" class="detail-link">Bekijk live site →</a>
      </div>
      <div class="detail-img">
        <img src="screencapture-beautysen-nl-2026-06-06-13_16_31-scaled.png" alt="Beautysen.nl screenshot">
      </div>
    </div>
  </div>
</section>

<!-- DETAIL: SENSHOP -->
<section class="detail-section" id="detail-senshop" style="padding:100px 56px;">
  <div class="section-wrap" style="padding:0;">
    <div class="detail-grid flip">
      <div class="detail-card">
        <div class="section-tag" style="margin-bottom:16px;">Project 02</div>
        <h2>Senshop<span class="sub">.nl</span></h2>
        <p class="intro">Technische opbouw en optimalisatie van een e-commerce webshop voor tuinsproducten, luchttechniek &amp; elektrotechniek.</p>
        <div class="detail-items">
          <div class="detail-item">
            <div class="di-icon">🎨</div>
            <div>
              <h4>Development &amp; Design</h4>
              <p>Complete website gebouwd in WordPress met de <strong>Breakdance builder</strong>, gericht op snelle, schone code en een sterke visuele structuur.</p>
            </div>
          </div>
          <div class="detail-item">
            <div class="di-icon">🔍</div>
            <div>
              <h4>SEO &amp; Vindbaarheid</h4>
              <p>On-page SEO geoptimaliseerd en gericht zoekwoordenonderzoek uitgevoerd om de organische vindbaarheid in Google te maximaliseren.</p>
            </div>
          </div>
          <div class="detail-item">
            <div class="di-icon">🧪</div>
            <div>
              <h4>Kwaliteitscontrole</h4>
              <p>Webshop grondig getest op gebruiksvriendelijkheid en technische werking, zodat het bestelproces vlekkeloos verloopt.</p>
            </div>
          </div>
        </div>
        <a href="https://senshop.nl/" target="_blank" class="detail-link">Bekijk live site →</a>
      </div>
      <div class="detail-img">
        <img src="screencapture-senshop-nl-2026-06-06-13_19_13-scaled.png" alt="Senshop.nl screenshot">
      </div>
    </div>
  </div>
</section>

<!-- DETAIL: BIOSEN -->
<section class="detail-section" id="detail-biosen" style="padding:100px 56px;">
  <div class="section-wrap" style="padding:0;">
    <div class="detail-grid">
      <div class="detail-card">
        <div class="section-tag" style="background:var(--yellow);color:#412402;margin-bottom:16px;">Work in Progress</div>
        <h2>Biosen <span class="sub">(in aanbouw)</span></h2>
        <p class="intro">B2C webshop voor afslankkoffie en anti-aging crème. Technisch stevig in de steigers, klaar voor de definitieve lancering.</p>
        <div class="detail-items">
          <div class="detail-item">
            <div class="di-icon">🏗️</div>
            <div>
              <h4>Development &amp; Design</h4>
              <p>Volledig lokaal ontwikkeld met <strong>Laragon</strong>, opgebouwd in WordPress via <strong>Breakdance builder</strong>. Schone code en conversiegerichte lay-out.</p>
            </div>
          </div>
          <div class="detail-item">
            <div class="di-icon">🎯</div>
            <div>
              <h4>SEO &amp; Marketing</h4>
              <p>On-page SEO geoptimaliseerd en zoekwoordenonderzoek uitgevoerd. Google Ads zoekwoorden klaarstaan voor lancering.</p>
            </div>
          </div>
          <div class="detail-item">
            <div class="di-icon">📋</div>
            <div>
              <h4>Kwaliteitswaarborging</h4>
              <p>Gestructureerde testplannen in opbouw. Met equivalentieklassen en randwaardenanalyse worden alle functies vooraf grondig getest.</p>
            </div>
          </div>
        </div>
        <span class="detail-link wip" style="cursor:default;">Binnenkort live 🚀</span>
      </div>
      <div class="detail-img">
        <img src="screencapture-biosen-nl-2026-06-06-13_21_51-scaled.png" alt="Biosen.nl screenshot">
      </div>
    </div>
  </div>
</section>



<!-- FOOTER -->
<footer>
  <p>&copy; <?php echo date('Y'); ?> <span>Umut Sen</span> — Alle rechten voorbehouden.</p>
</footer>

<script>
  const words = ['Programmeur', 'ROC Student', 'WordPress Dev', 'SEO Specialist'];
  let wi = 0, dir = 1, ci = 0;
  const el = document.getElementById('typing-text');
  function type() {
    const w = words[wi];
    if (dir === 1) { ci++; el.textContent = w.slice(0, ci); if (ci === w.length) { dir = -1; setTimeout(type, 2000); return; } }
    else { ci--; el.textContent = w.slice(0, ci); if (ci === 0) { dir = 1; wi = (wi + 1) % words.length; setTimeout(type, 400); return; } }
    setTimeout(type, dir === 1 ? 75 : 40);
  }
  type();

  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const t = document.querySelector(a.getAttribute('href'));
      if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
    });
  });
</script>
</body>
</html>