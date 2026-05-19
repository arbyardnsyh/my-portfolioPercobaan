<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Portofolio – Arby Ardiansyah</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet"/>
  <style>
    /* ── RESET & TOKENS ───────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:        #1a0a00;
      --bg2:       #200e00;
      --card:      #2b1200;
      --card2:     #341500;
      --orange:    #f97316;
      --gold:      #fbbf24;
      --text:      #f5ebe0;
      --muted:     #c4a882;
      --border:    rgba(249,115,22,.18);
      --glow:      rgba(249,115,22,.35);
      --r:         14px;
    }

    html { scroll-behavior: smooth; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      overflow-x: hidden;
    }

    /* ── NOISE OVERLAY ────────────────────────────────── */
    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 0; pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.04'/%3E%3C/svg%3E");
      background-size: 180px;
      opacity: .5;
    }

    section, nav, footer { position: relative; z-index: 1; }

    /* ── NAVBAR ───────────────────────────────────────── */
    nav {
      display: flex; align-items: center; justify-content: space-between;
      padding: 1.2rem 6%;
      position: sticky; top: 0; z-index: 100;
      backdrop-filter: blur(14px);
      background: rgba(26,10,0,.78);
      border-bottom: 1px solid var(--border);
    }

    .logo {
      font-family: 'Syne', sans-serif;
      font-size: 1.4rem; font-weight: 800;
      color: var(--text);
    }
    .logo span { color: var(--orange); }

    .nav-links { display: flex; gap: 2rem; list-style: none; }
    .nav-links a {
      color: var(--muted); font-size: .9rem; text-decoration: none;
      font-weight: 500; transition: color .2s;
    }
    .nav-links a:hover { color: var(--text); }

    .btn { display: inline-flex; align-items: center; gap: .45rem;
           padding: .6rem 1.4rem; border-radius: 50px; font-weight: 600;
           font-size: .88rem; cursor: pointer; text-decoration: none;
           transition: transform .15s, box-shadow .2s; }
    .btn:hover { transform: translateY(-2px); }

    .btn-primary {
      background: var(--orange); color: #fff;
      box-shadow: 0 0 20px var(--glow);
    }
    .btn-primary:hover { box-shadow: 0 0 32px var(--glow); }

    .btn-outline {
      background: transparent; color: var(--text);
      border: 1.5px solid var(--border);
    }
    .btn-outline:hover { border-color: var(--orange); }

    /* ── HAMBURGER ────────────────────────────────────── */
    .hamburger { display: none; flex-direction: column; gap: 5px;
                 cursor: pointer; padding: .3rem; }
    .hamburger span { display: block; width: 24px; height: 2px;
                      background: var(--text); border-radius: 2px;
                      transition: .3s; }

    /* ── HERO ─────────────────────────────────────────── */
    #hero {
      min-height: 92vh;
      display: grid; grid-template-columns: 1fr 1fr; align-items: center;
      padding: 4rem 6%;
      gap: 2rem;
    }

    .hero-text h1 {
      font-family: 'Syne', sans-serif;
      font-size: clamp(2.4rem, 5vw, 4rem); font-weight: 800;
      line-height: 1.1; margin-bottom: 1rem;
    }
    .hero-text h1 .name { color: var(--orange); }
    .hero-text .tagline {
      font-size: 1rem; color: var(--muted); font-weight: 500;
      margin-bottom: 1rem; letter-spacing: .02em;
    }
    .hero-text p {
      color: var(--muted); line-height: 1.7;
      max-width: 440px; margin-bottom: 2rem;
    }

    .hero-ctas { display: flex; gap: 1rem; flex-wrap: wrap; }

    .stats {
      display: flex; gap: 2.5rem; margin-top: 2.5rem;
    }
    .stat-item { text-align: left; }
    .stat-item .num {
      font-family: 'Syne', sans-serif; font-size: 1.7rem;
      font-weight: 800; color: var(--orange);
    }
    .stat-item .label { font-size: .78rem; color: var(--muted); margin-top: .1rem; }

    /* portrait */
    .hero-portrait {
      display: flex; justify-content: center; align-items: center;
      position: relative;
    }
    .portrait-blob {
      width: clamp(280px, 38vw, 420px);
      height: clamp(280px, 38vw, 420px);
      border-radius: 60% 40% 55% 45% / 50% 60% 40% 50%;
      background: radial-gradient(circle at 40% 40%, var(--orange), #7c2d00 70%);
      display: flex; align-items: flex-end; justify-content: center;
      overflow: hidden;
      box-shadow: 0 0 80px rgba(249,115,22,.3);
      animation: morph 8s ease-in-out infinite;
    }
    @keyframes morph {
      0%,100% { border-radius: 60% 40% 55% 45% / 50% 60% 40% 50%; }
      33%      { border-radius: 40% 60% 45% 55% / 60% 40% 55% 45%; }
      66%      { border-radius: 55% 45% 40% 60% / 40% 55% 50% 60%; }
    }

    .portrait-img {
      width: 90%; object-fit: cover;
      border-radius: 0; filter: drop-shadow(0 -10px 30px rgba(0,0,0,.4));
    }

    /* floating dots */
    .dot {
      position: absolute; border-radius: 50%;
      background: var(--orange); opacity: .7;
      animation: float 5s ease-in-out infinite;
    }
    .dot-1 { width: 14px; height: 14px; top: 15%; right: 8%; animation-delay: 0s; }
    .dot-2 { width: 8px;  height: 8px;  bottom: 25%; left: 5%; animation-delay: 1.5s; }
    .dot-3 { width: 10px; height: 10px; top: 55%; right: 3%; animation-delay: 3s; }
    @keyframes float {
      0%,100% { transform: translateY(0); }
      50%      { transform: translateY(-14px); }
    }

    /* ── SECTION HEADINGS ─────────────────────────────── */
    .section-head { text-align: center; margin-bottom: 3rem; }
    .section-head h2 {
      font-family: 'Syne', sans-serif; font-size: clamp(1.8rem, 3.5vw, 2.6rem);
      font-weight: 800; color: var(--text);
    }
    .section-head h2 span { color: var(--orange); }
    .section-head p { color: var(--muted); margin-top: .5rem; font-size: .95rem; }

    /* ── SERVICES ─────────────────────────────────────── */
    #services { padding: 6rem 6%; }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.4rem;
    }

    .service-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 1.8rem;
      transition: transform .2s, box-shadow .2s, border-color .2s;
      cursor: default;
    }
    .service-card:hover {
      transform: translateY(-5px);
      border-color: var(--orange);
      box-shadow: 0 8px 32px rgba(249,115,22,.15);
    }

    .svc-icon {
      width: 48px; height: 48px;
      background: rgba(249,115,22,.12);
      border: 1px solid var(--border);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 1.2rem;
      font-size: 1.3rem; color: var(--orange);
    }
    .service-card h3 {
      font-family: 'Syne', sans-serif; font-size: 1.05rem;
      font-weight: 700; margin-bottom: .55rem;
    }
    .service-card p { font-size: .88rem; color: var(--muted); line-height: 1.65; }

    .services-cta { display: flex; justify-content: center; gap: 1rem; margin-top: 3rem; flex-wrap: wrap; }

    /* ── ABOUT ────────────────────────────────────────── */
    #about {
      padding: 6rem 6%;
      display: grid; grid-template-columns: 1fr 1fr; gap: 4rem;
      align-items: center;
    }

    .about-gallery {
      display: grid; grid-template-columns: 1fr 1fr; gap: .8rem;
      position: relative;
    }
    .gallery-card {
      border-radius: var(--r);
      overflow: hidden;
      background: var(--card2);
      border: 1px solid var(--border);
      aspect-ratio: 4/3;
      display: flex; align-items: center; justify-content: center;
    }
    .gallery-card.tall { grid-row: span 2; aspect-ratio: unset; }

    .gallery-badge {
      position: absolute; bottom: 0; left: 50%;
      transform: translateX(-50%) translateY(20%);
      background: var(--orange);
      color: #fff; font-family: 'Syne', sans-serif;
      font-weight: 800; font-size: .85rem; text-align: center;
      padding: .9rem 1.4rem; border-radius: var(--r);
      white-space: nowrap;
      box-shadow: 0 8px 28px var(--glow);
    }

    .gallery-label {
      font-size: .7rem; color: var(--muted); font-weight: 600;
      letter-spacing: .08em; text-transform: uppercase; padding: .5rem;
      text-align: center;
    }

    .about-text h2 {
      font-family: 'Syne', sans-serif;
      font-size: clamp(1.8rem, 3vw, 2.4rem); font-weight: 800;
      margin-bottom: .4rem;
    }
    .about-text h2 span { color: var(--orange); }
    .about-sub { color: var(--orange); font-weight: 600; font-size: .95rem; margin-bottom: 1rem; }
    .about-text > p { color: var(--muted); line-height: 1.7; margin-bottom: 1.8rem; }

    .skills-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem; }
    .skill-group h4 {
      font-family: 'Syne', sans-serif; font-size: .85rem;
      color: var(--orange); margin-bottom: .35rem;
      display: flex; align-items: center; gap: .4rem;
    }
    .skill-group p { font-size: .8rem; color: var(--muted); line-height: 1.6; }

    .about-ctas { display: flex; gap: 1rem; flex-wrap: wrap; }

    /* ── SKILLS BARS ──────────────────────────────────── */
    #skills { padding: 6rem 6%; }

    .skills-section {
      display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;
    }

    .skill-col h3 {
      font-family: 'Syne', sans-serif; font-size: 1.1rem;
      font-weight: 700; margin-bottom: 1.5rem; color: var(--text);
    }

    .skill-bar-item { margin-bottom: 1.1rem; }
    .skill-bar-label {
      display: flex; justify-content: space-between;
      font-size: .83rem; margin-bottom: .4rem; color: var(--muted);
    }
    .skill-bar-track {
      height: 6px; background: var(--card); border-radius: 99px;
      overflow: hidden;
    }
    .skill-bar-fill {
      height: 100%; border-radius: 99px;
      background: linear-gradient(90deg, var(--orange), var(--gold));
      width: 0; transition: width 1.2s cubic-bezier(.4,0,.2,1);
    }

    /* ── PROJECTS ─────────────────────────────────────── */
    #projects { padding: 6rem 6%; }

    .projects-grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.4rem;
    }
    .project-card {
      background: var(--card); border: 1px solid var(--border);
      border-radius: var(--r); overflow: hidden;
      transition: transform .2s, box-shadow .2s;
    }
    .project-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(249,115,22,.18);
    }
    .project-thumb {
      height: 180px;
      background: linear-gradient(135deg, var(--card2), #3d1900);
      display: flex; align-items: center; justify-content: center;
      font-size: 3rem;
      border-bottom: 1px solid var(--border);
    }
    .project-body { padding: 1.4rem; }
    .project-tag {
      font-size: .7rem; color: var(--orange); font-weight: 700;
      letter-spacing: .08em; text-transform: uppercase; margin-bottom: .5rem;
    }
    .project-body h3 {
      font-family: 'Syne', sans-serif; font-size: 1rem;
      font-weight: 700; margin-bottom: .45rem;
    }
    .project-body p { font-size: .83rem; color: var(--muted); line-height: 1.6; }
    .project-links { display: flex; gap: .7rem; margin-top: 1rem; }
    .project-link {
      font-size: .8rem; color: var(--orange); text-decoration: none;
      font-weight: 600; border: 1px solid var(--border); border-radius: 50px;
      padding: .3rem .9rem; transition: background .2s, color .2s;
    }
    .project-link:hover { background: var(--orange); color: #fff; }

    /* ── TESTIMONIALS ─────────────────────────────────── */
    #testimonials { padding: 6rem 6%; }
    .testi-grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.4rem;
    }
    .testi-card {
      background: var(--card); border: 1px solid var(--border);
      border-radius: var(--r); padding: 1.8rem;
    }
    .testi-stars { color: var(--gold); font-size: 1rem; margin-bottom: .8rem; }
    .testi-card p { font-size: .88rem; color: var(--muted); line-height: 1.7; font-style: italic; }
    .testi-author {
      display: flex; align-items: center; gap: .8rem;
      margin-top: 1.2rem;
    }
    .testi-avatar {
      width: 42px; height: 42px; border-radius: 50%;
      background: linear-gradient(135deg, var(--orange), var(--gold));
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; color: #fff; font-family: 'Syne', sans-serif;
    }
    .testi-info h4 { font-size: .88rem; font-family: 'Syne', sans-serif; font-weight: 700; }
    .testi-info span { font-size: .76rem; color: var(--muted); }

    /* ── CONTACT ──────────────────────────────────────── */
    #contact {
      padding: 6rem 6%; display: grid;
      grid-template-columns: 1fr 1fr; gap: 4rem; align-items: start;
    }
    .contact-info h2 {
      font-family: 'Syne', sans-serif;
      font-size: clamp(1.8rem, 3vw, 2.4rem); font-weight: 800; margin-bottom: .5rem;
    }
    .contact-info h2 span { color: var(--orange); }
    .contact-info p { color: var(--muted); line-height: 1.7; margin-bottom: 2rem; }

    .contact-item {
      display: flex; align-items: center; gap: 1rem;
      margin-bottom: 1.2rem;
    }
    .contact-icon {
      width: 44px; height: 44px; border-radius: 10px;
      background: rgba(249,115,22,.12); border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem; color: var(--orange); flex-shrink: 0;
    }
    .contact-item-text span { font-size: .76rem; color: var(--muted); }
    .contact-item-text p { font-size: .9rem; font-weight: 500; }

    .contact-form { display: flex; flex-direction: column; gap: 1rem; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: .35rem; }
    .form-group label { font-size: .8rem; color: var(--muted); font-weight: 500; }
    .form-group input,
    .form-group textarea,
    .form-group select {
      background: var(--card); border: 1px solid var(--border);
      border-radius: 8px; padding: .75rem 1rem;
      color: var(--text); font-family: 'DM Sans', sans-serif; font-size: .9rem;
      outline: none; transition: border-color .2s;
    }
    .form-group input:focus,
    .form-group textarea:focus { border-color: var(--orange); }
    .form-group textarea { min-height: 120px; resize: vertical; }
    .form-submit { margin-top: .5rem; }

    /* ── FOOTER ───────────────────────────────────────── */
    footer {
      text-align: center; padding: 2rem 6%;
      border-top: 1px solid var(--border);
      color: var(--muted); font-size: .82rem;
    }
    footer .logo { display: inline-block; margin-bottom: .5rem; }
    .socials { display: flex; gap: 1rem; justify-content: center; margin: 1rem 0; }
    .social-btn {
      width: 38px; height: 38px; border-radius: 50%;
      background: var(--card); border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      color: var(--muted); text-decoration: none; font-size: .95rem;
      transition: border-color .2s, color .2s;
    }
    .social-btn:hover { border-color: var(--orange); color: var(--orange); }

    /* ── ANIMATIONS ───────────────────────────────────── */
    .reveal {
      opacity: 0; transform: translateY(28px);
      transition: opacity .6s ease, transform .6s ease;
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    /* ── RESPONSIVE ───────────────────────────────────── */
    @media (max-width: 900px) {
      #hero     { grid-template-columns: 1fr; text-align: center; }
      .hero-ctas, .stats { justify-content: center; }
      .hero-portrait { margin-top: 2rem; }
      #about    { grid-template-columns: 1fr; }
      .skills-section { grid-template-columns: 1fr; }
      #contact  { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
      .nav-links { display: none; flex-direction: column; }
      .nav-links.open {
        display: flex; position: fixed; top: 64px; left: 0; right: 0;
        background: rgba(26,10,0,.97); padding: 1.5rem 2rem;
        border-bottom: 1px solid var(--border);
      }
      .hamburger { display: flex; }
      .form-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<!-- ══ NAV ══════════════════════════════════════════════ -->
<nav>
  <div class="logo">Arby Ardiansyah<span> Portfolio</span></div>
  <ul class="nav-links" id="navLinks">
    <li><a href="#services">Services</a></li>
    <li><a href="#about">About Me</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#projects">Projects</a></li>
    <li><a href="#testimonials">Testimonials</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
  <a href="#contact" class="btn btn-primary">Let's Talk</a>
  <div class="hamburger" id="hamburger">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- ══ HERO ══════════════════════════════════════════════ -->
<section id="hero">
  <div class="hero-text reveal">
    <h1>Hi, Iam <span class="name">Arby Ardiansyah</span> 👋</h1>
    <p class="tagline">Full-Stack Developer &amp; UI/UX Enthusiast</p>
    <p>I craft digital solutions that combine cutting-edge technology with beautiful design. Let's turn your ideas into reality.</p>
    <div class="hero-ctas">
      <a href="#contact" class="btn btn-primary">Contact Me →</a>
      <a href="#" class="btn btn-outline">⬇ Download CV</a>
    </div>
    <div class="stats">
      <div class="stat-item"><div class="num">50+</div><div class="label">Projects</div></div>
      <div class="stat-item"><div class="num">3+</div><div class="label">Years</div></div>
      <div class="stat-item"><div class="num">40+</div><div class="label">Clients</div></div>
    </div>
  </div>

  <div class="hero-portrait reveal">
    <div class="portrait-blob">
      <!-- Replace with <img class="portrait-img" src="your-photo.jpg" alt="Mary"> -->
      <div style="font-size:7rem;padding-bottom:1rem;">👩‍💻</div>
    </div>
    <div class="dot dot-1"></div>
    <div class="dot dot-2"></div>
    <div class="dot dot-3"></div>
  </div>
</section>

<!-- ══ SERVICES ══════════════════════════════════════════ -->
<section id="services">
  <div class="section-head reveal">
    <h2>My <span>Services</span></h2>
    <p>Comprehensive digital solutions tailored to your business needs</p>
  </div>

  <div class="services-grid">
    <div class="service-card reveal">
      <div class="svc-icon">&#60;/&#62;</div>
      <h3>Web Development</h3>
      <p>Custom web applications built with modern technologies for optimal performance and user experience.</p>
    </div>
    <div class="service-card reveal">
      <div class="svc-icon">📄</div>
      <h3>Technical Writing</h3>
      <p>Clear and comprehensive documentation to help users understand and utilize your products effectively.</p>
    </div>
    <div class="service-card reveal">
      <div class="svc-icon">📱</div>
      <h3>Mobile Development</h3>
      <p>Native and cross-platform mobile apps that deliver seamless experiences on all devices.</p>
    </div>
    <div class="service-card reveal">
      <div class="svc-icon">✉️</div>
      <h3>Email Marketing</h3>
      <p>Strategic email campaigns that engage your audience and drive conversions effectively.</p>
    </div>
    <div class="service-card reveal">
      <div class="svc-icon">🎨</div>
      <h3>UI/UX Design</h3>
      <p>User-centered designs that combine aesthetics with functionality for exceptional digital experiences.</p>
    </div>
    <div class="service-card reveal">
      <div class="svc-icon">🖥️</div>
      <h3>Web Design</h3>
      <p>Responsive and visually stunning website designs that captivate visitors and reflect your brand.</p>
    </div>
  </div>

  <div class="services-cta reveal">
    <a href="#projects" class="btn btn-primary">View All Projects →</a>
    <a href="#contact" class="btn btn-outline">Get In Touch ✉</a>
  </div>
</section>

<!-- ══ ABOUT ══════════════════════════════════════════════ -->
<section id="about">
  <div class="about-gallery reveal">
    <div class="gallery-card">
      <span style="font-size:2.5rem">💻</span>
      <div class="gallery-label">Professional</div>
    </div>
    <div class="gallery-card">
      <span style="font-size:2.5rem">🎨</span>
      <div class="gallery-label">Creative</div>
    </div>
    <div class="gallery-card">
      <span style="font-size:2.5rem">⌨️</span>
      <div class="gallery-label">Developer</div>
    </div>
    <div class="gallery-card">
      <span style="font-size:2.5rem">🖌️</span>
      <div class="gallery-label">Designer</div>
    </div>
    <div class="gallery-badge">3+ Years<br>Experience</div>
  </div>

  <div class="about-text reveal">
    <h2><span>About</span> Me</h2>
    <p class="about-sub">Full-Stack Developer &amp; UI/UX Designer</p>
    <p>I create digital experiences that combine innovative technology with elegant design. With expertise in both frontend and backend development, I deliver solutions that are visually stunning, highly functional, and user-friendly.</p>
    <div class="skills-grid">
      <div class="skill-group">
        <h4>🖥 Frontend</h4>
        <p>Vue.js, React, JavaScript, TypeScript, Tailwind CSS</p>
      </div>
      <div class="skill-group">
        <h4>⚙️ Backend</h4>
        <p>Node.js, Express, MongoDB, PostgreSQL, REST APIs</p>
      </div>
      <div class="skill-group">
        <h4>✏️ Design</h4>
        <p>UI/UX Design, Figma, Responsive Design, Prototyping</p>
      </div>
      <div class="skill-group">
        <h4>🔧 Tools</h4>
        <p>Git, Docker, AWS, VSCode, Webpack</p>
      </div>
    </div>
    <div class="about-ctas">
      <a href="#projects" class="btn btn-primary">View Portfolio</a>
      <a href="#contact" class="btn btn-outline">Contact Me</a>
    </div>
  </div>
</section>

<!-- ══ SKILLS ══════════════════════════════════════════════ -->
<section id="skills">
  <div class="section-head reveal">
    <h2>Skills <span>&amp; Experience</span></h2>
    <p>My technical expertise and professional journey</p>
  </div>

  <div class="skills-section">
    <div class="skill-col reveal">
      <h3>Technical Skills</h3>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>HTML / CSS</span><span>95%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="95"></div></div>
      </div>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>JavaScript / TypeScript</span><span>88%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="88"></div></div>
      </div>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>React / Vue.js</span><span>85%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="85"></div></div>
      </div>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>Node.js / Express</span><span>80%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="80"></div></div>
      </div>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>Laravel / PHP</span><span>78%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="78"></div></div>
      </div>
    </div>
    <div class="skill-col reveal">
      <h3>Professional Skills</h3>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>UI/UX Design</span><span>90%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="90"></div></div>
      </div>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>Problem Solving</span><span>93%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="93"></div></div>
      </div>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>Communication</span><span>87%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="87"></div></div>
      </div>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>Team Collaboration</span><span>92%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="92"></div></div>
      </div>
      <div class="skill-bar-item">
        <div class="skill-bar-label"><span>Project Management</span><span>82%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-pct="82"></div></div>
      </div>
    </div>
  </div>
</section>

<!-- ══ PROJECTS ══════════════════════════════════════════ -->
<section id="projects">
  <div class="section-head reveal">
    <h2>My <span>Projects</span></h2>
    <p>A selection of work I'm proud of</p>
  </div>

  <div class="projects-grid">
    <div class="project-card reveal">
      <div class="project-thumb">🛒</div>
      <div class="project-body">
        <p class="project-tag">E-Commerce</p>
        <h3>ShopNest – Full-Stack Store</h3>
        <p>A modern e-commerce platform with real-time inventory, payment gateway integration, and an admin dashboard.</p>
        <div class="project-links">
          <a href="#" class="project-link">Live Demo</a>
          <a href="#" class="project-link">GitHub</a>
        </div>
      </div>
    </div>
    <div class="project-card reveal">
      <div class="project-thumb">📊</div>
      <div class="project-body">
        <p class="project-tag">Dashboard</p>
        <h3>Analytics Pro</h3>
        <p>Interactive analytics dashboard with charts, KPI tracking, and CSV export built in React + D3.js.</p>
        <div class="project-links">
          <a href="#" class="project-link">Live Demo</a>
          <a href="#" class="project-link">GitHub</a>
        </div>
      </div>
    </div>
    <div class="project-card reveal">
      <div class="project-thumb">📱</div>
      <div class="project-body">
        <p class="project-tag">Mobile App</p>
        <h3>FitTrack – Fitness App</h3>
        <p>Cross-platform fitness tracker built with React Native featuring workout plans and progress analytics.</p>
        <div class="project-links">
          <a href="#" class="project-link">App Store</a>
          <a href="#" class="project-link">GitHub</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ TESTIMONIALS ══════════════════════════════════════ -->
<section id="testimonials">
  <div class="section-head reveal">
    <h2>Client <span>Testimonials</span></h2>
    <p>What people say about working with me</p>
  </div>

  <div class="testi-grid">
    <div class="testi-card reveal">
      <div class="testi-stars">★★★★★</div>
      <p>"Mary delivered outstanding work! Our e-commerce conversion rate jumped 40% after the redesign. Highly recommend."</p>
      <div class="testi-author">
        <div class="testi-avatar">AK</div>
        <div class="testi-info"><h4>Ahmad Kurniawan</h4><span>CEO, TechStore ID</span></div>
      </div>
    </div>
    <div class="testi-card reveal">
      <div class="testi-stars">★★★★★</div>
      <p>"Incredibly talented developer. She understood our vision instantly and executed it perfectly. The app launch was smooth!"</p>
      <div class="testi-author">
        <div class="testi-avatar">SR</div>
        <div class="testi-info"><h4>Sarah Rahmawati</h4><span>Founder, StartupKit</span></div>
      </div>
    </div>
    <div class="testi-card reveal">
      <div class="testi-stars">★★★★★</div>
      <p>"Best developer I've ever worked with. Attention to detail is exceptional, deadlines always met. Will hire again!"</p>
      <div class="testi-author">
        <div class="testi-avatar">BW</div>
        <div class="testi-info"><h4>Budi Wijaya</h4><span>CTO, DigitalNusa</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ══ CONTACT ══════════════════════════════════════════ -->
<section id="contact">
  <div class="contact-info reveal">
    <h2>Get In <span>Touch</span></h2>
    <p>Have a project in mind? Let's discuss how I can help bring your ideas to life. I'm available for freelance work and full-time positions.</p>
    <div class="contact-item">
      <div class="contact-icon">📧</div>
      <div class="contact-item-text"><span>Email</span><p>mary@devportfolio.com</p></div>
    </div>
    <div class="contact-item">
      <div class="contact-icon">📞</div>
      <div class="contact-item-text"><span>Phone</span><p>+62 812-3456-7890</p></div>
    </div>
    <div class="contact-item">
      <div class="contact-icon">📍</div>
      <div class="contact-item-text"><span>Location</span><p>Jakarta, Indonesia</p></div>
    </div>
  </div>

  <div class="reveal">
    <div class="contact-form">
      <div class="form-row">
        <div class="form-group">
          <label>First Name</label>
          <input type="text" placeholder="John"/>
        </div>
        <div class="form-group">
          <label>Last Name</label>
          <input type="text" placeholder="Doe"/>
        </div>
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" placeholder="john@example.com"/>
      </div>
      <div class="form-group">
        <label>Subject</label>
        <input type="text" placeholder="Project Inquiry"/>
      </div>
      <div class="form-group">
        <label>Message</label>
        <textarea placeholder="Tell me about your project..."></textarea>
      </div>
      <div class="form-submit">
        <button class="btn btn-primary" style="width:100%;justify-content:center;">Send Message →</button>
      </div>
    </div>
  </div>
</section>

<!-- ══ FOOTER ══════════════════════════════════════════ -->
<footer>
  <div class="logo">Dev<span>Portfolio</span></div>
  <div class="socials">
    <a href="#" class="social-btn" title="GitHub">GH</a>
    <a href="#" class="social-btn" title="LinkedIn">in</a>
    <a href="#" class="social-btn" title="Twitter">𝕏</a>
    <a href="#" class="social-btn" title="Instagram">IG</a>
  </div>
  <p>© 2026 DevPortfolio – Mary. All rights reserved.</p>
</footer>

<!-- ══ SCRIPTS ══════════════════════════════════════════ -->
<script>
  // Hamburger
  const ham = document.getElementById('hamburger');
  const nav = document.getElementById('navLinks');
  ham.addEventListener('click', () => nav.classList.toggle('open'));

  // Scroll reveal
  const revealEls = document.querySelectorAll('.reveal');
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 80);
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  revealEls.forEach(el => io.observe(el));

  // Skill bars
  const barIO = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('.skill-bar-fill').forEach(bar => {
          bar.style.width = bar.dataset.pct + '%';
        });
        barIO.unobserve(e.target);
      }
    });
  }, { threshold: 0.3 });
  document.querySelectorAll('.skill-col').forEach(col => barIO.observe(col));
</script>
</body>
</html>