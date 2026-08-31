<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alleem Clubs — A Community of Purpose and Progress</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,400&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#13211f;          /* deep evergreen-ink */
    --ink-soft:#1d322f;
    --paper:#f6f2e9;        /* warm paper */
    --paper-deep:#ece5d6;
    --gold:#b88a44;         /* muted brass */
    --gold-bright:#d8aa57;
    --rule:rgba(19,33,31,.14);
    --rule-light:rgba(246,242,233,.18);
    --maxw:1200px;
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{
    background:var(--paper);
    color:var(--ink);
    font-family:'Inter',system-ui,sans-serif;
    font-size:17px;
    line-height:1.6;
    -webkit-font-smoothing:antialiased;
  }
  h1,h2,h3,h4{font-family:'Fraunces',Georgia,serif;font-weight:400;line-height:1.07;letter-spacing:-.01em}
  .wrap{max-width:var(--maxw);margin:0 auto;padding:0 32px}
  .eyebrow{
    font-family:'JetBrains Mono',monospace;
    font-size:12px;letter-spacing:.22em;text-transform:uppercase;
    color:var(--gold);font-weight:500;
  }
  a{color:inherit;text-decoration:none}
  img{max-width:100%;display:block}

  /* ---------- NAV ---------- */
  header.nav{
    position:sticky;top:0;z-index:50;
    background:rgba(246,242,233,.86);
    backdrop-filter:blur(12px);
    border-bottom:1px solid var(--rule);
  }
  .nav-inner{display:flex;align-items:center;justify-content:space-between;height:74px}
  .brand{display:flex;align-items:center;gap:12px;font-family:'Fraunces',serif;font-size:21px;letter-spacing:-.02em}
  .brand .mark{
    width:34px;height:34px;border-radius:50%;
    background:var(--ink);color:var(--paper);
    display:grid;place-items:center;font-size:15px;
    border:1px solid var(--gold);
  }
  .navlinks{display:flex;gap:34px;align-items:center}
  .navlinks a{font-size:14.5px;font-weight:500;position:relative;padding:4px 0;color:var(--ink-soft)}
  .navlinks a::after{content:"";position:absolute;left:0;bottom:-2px;width:0;height:1px;background:var(--gold);transition:width .25s ease}
  .navlinks a:hover::after{width:100%}
  .nav-cta{
    background:var(--ink);color:var(--paper);
    padding:11px 22px;border-radius:100px;font-size:14px;font-weight:500;
    transition:background .25s, transform .2s;
  }
  .nav-cta:hover{background:var(--gold);transform:translateY(-1px)}
  .nav-cta::after{display:none}
  .menu-btn{display:none;background:none;border:0;font-size:26px;cursor:pointer;color:var(--ink)}

  /* ---------- HERO ---------- */
  .hero{position:relative;padding:104px 0 96px;overflow:hidden}
  .hero::before{
    content:"";position:absolute;inset:0;
    background:
      radial-gradient(900px 500px at 82% -8%, rgba(184,138,68,.16), transparent 60%),
      radial-gradient(700px 600px at -10% 110%, rgba(29,50,47,.07), transparent 55%);
    pointer-events:none;
  }
  .hero-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:64px;align-items:center;position:relative}
  .hero h1{font-size:clamp(44px,6vw,82px);margin:22px 0 26px}
  .hero h1 em{font-style:italic;color:var(--gold)}
  .hero p.lead{font-size:19px;max-width:30em;color:var(--ink-soft)}
  .hero-actions{display:flex;gap:16px;margin-top:38px;flex-wrap:wrap}
  .btn-primary{background:var(--ink);color:var(--paper);padding:15px 30px;border-radius:100px;font-weight:500;font-size:15px;transition:.25s}
  .btn-primary:hover{background:var(--gold);transform:translateY(-2px)}
  .btn-ghost{padding:15px 28px;border-radius:100px;font-weight:500;font-size:15px;border:1px solid var(--rule);transition:.25s}
  .btn-ghost:hover{border-color:var(--ink);background:var(--ink);color:var(--paper)}
  .hero-tag{display:inline-flex;gap:10px;align-items:center;font-weight:500;font-size:15px}
  .hero-tag .dot{width:7px;height:7px;border-radius:50%;background:var(--gold);box-shadow:0 0 0 4px rgba(184,138,68,.2)}

  /* hero visual: stacked emblem card */
  .hero-card{
    position:relative;aspect-ratio:4/5;border-radius:18px;
    background:linear-gradient(160deg,var(--ink),var(--ink-soft));
    color:var(--paper);padding:36px;
    display:flex;flex-direction:column;justify-content:space-between;
    box-shadow:0 40px 80px -30px rgba(19,33,31,.5);
    border:1px solid rgba(184,138,68,.35);
  }
  .hero-card .seal{
    width:84px;height:84px;border-radius:50%;border:1px solid var(--gold);
    display:grid;place-items:center;font-family:'Fraunces',serif;font-size:30px;color:var(--gold-bright);
  }
  .hero-card h3{font-size:30px;color:var(--paper)}
  .hero-card .roman{font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:.2em;color:rgba(246,242,233,.6)}
  .hero-card .clubrow{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
  .hero-card .chip{font-size:11.5px;font-family:'JetBrains Mono',monospace;letter-spacing:.04em;border:1px solid var(--rule-light);padding:5px 11px;border-radius:100px;color:rgba(246,242,233,.85)}

  /* ---------- MARQUEE / VALUES ---------- */
  .strip{border-top:1px solid var(--rule);border-bottom:1px solid var(--rule);background:var(--paper-deep)}
  .strip-inner{display:flex;gap:54px;padding:20px 0;overflow:hidden;white-space:nowrap;align-items:center;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
  .strip-track{display:inline-flex;gap:54px;animation:scroll 32s linear infinite}
  .strip span{font-family:'Fraunces',serif;font-style:italic;font-size:20px;color:var(--ink-soft);display:inline-flex;gap:54px;align-items:center}
  .strip .sep{color:var(--gold);font-style:normal}
  @keyframes scroll{to{transform:translateX(-50%)}}

  /* ---------- SECTION SHELL ---------- */
  section.block{padding:104px 0}
  .sec-head{display:flex;align-items:flex-end;justify-content:space-between;gap:30px;margin-bottom:54px;flex-wrap:wrap}
  .sec-head h2{font-size:clamp(32px,4vw,52px);max-width:14em}
  .sec-head p{max-width:30em;color:var(--ink-soft)}

  /* about */
  .about{background:var(--ink);color:var(--paper)}
  .about .eyebrow{color:var(--gold-bright)}
  .about-grid{display:grid;grid-template-columns:1fr 1fr;gap:70px;align-items:center}
  .about h2{font-size:clamp(30px,3.6vw,46px);color:var(--paper);margin:18px 0 24px}
  .about p{color:rgba(246,242,233,.78);margin-bottom:18px}
  .about-stats{display:grid;grid-template-columns:repeat(2,1fr);gap:1px;background:var(--rule-light);border:1px solid var(--rule-light);border-radius:14px;overflow:hidden}
  .stat{background:var(--ink-soft);padding:30px 28px}
  .stat .n{font-family:'Fraunces',serif;font-size:46px;color:var(--gold-bright);line-height:1}
  .stat .l{font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:rgba(246,242,233,.65);margin-top:10px}

  /* clubs grid */
  .clubs-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:1px;background:var(--rule);border:1px solid var(--rule)}
  .club{
    background:var(--paper);padding:42px 38px;position:relative;
    transition:background .3s, color .3s;cursor:pointer;min-height:230px;
    display:flex;flex-direction:column;
  }
  .club .num{font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:.15em;color:var(--gold)}
  .club h3{font-size:26px;margin:16px 0 12px;transition:color .3s}
  .club p{font-size:15px;color:var(--ink-soft);transition:color .3s}
  .club .arrow{margin-top:auto;padding-top:22px;font-family:'JetBrains Mono',monospace;font-size:13px;letter-spacing:.05em;color:var(--gold);display:inline-flex;align-items:center;gap:8px;transition:gap .25s,color .3s}
  .club:hover{background:var(--ink)}
  .club:hover h3{color:var(--paper)}
  .club:hover p{color:rgba(246,242,233,.72)}
  .club:hover .num{color:var(--gold-bright)}
  .club:hover .arrow{color:var(--gold-bright);gap:14px}

  /* leadership moments */
  .moments{background:var(--paper-deep)}
  .moment-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:26px}
  .moment{background:var(--paper);border:1px solid var(--rule);border-radius:14px;overflow:hidden;transition:transform .3s,box-shadow .3s}
  .moment:hover{transform:translateY(-6px);box-shadow:0 30px 50px -28px rgba(19,33,31,.4)}
  .moment .ph{aspect-ratio:4/3;background:linear-gradient(135deg,var(--ink),var(--ink-soft));position:relative;display:grid;place-items:center}
  .moment .ph span{font-family:'Fraunces',serif;font-size:40px;color:rgba(216,170,87,.5)}
  .moment .body{padding:24px 26px 28px}
  .moment .kicker{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:var(--gold)}
  .moment h4{font-size:19px;margin:10px 0 6px;line-height:1.2}
  .moment .who{font-size:14px;color:var(--ink-soft)}

  /* CTA band */
  .cta-band{background:var(--ink);color:var(--paper);text-align:center;padding:96px 0}
  .cta-band h2{font-size:clamp(34px,5vw,64px);margin-bottom:22px}
  .cta-band h2 em{font-style:italic;color:var(--gold-bright)}
  .cta-band p{color:rgba(246,242,233,.75);max-width:34em;margin:0 auto 40px}

  /* contact */
  .contact-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:64px}
  .field{margin-bottom:22px}
  .field label{display:block;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:var(--ink-soft);margin-bottom:9px}
  .field input,.field textarea{
    width:100%;padding:15px 18px;font-family:inherit;font-size:16px;
    background:var(--paper);border:1px solid var(--rule);border-radius:10px;color:var(--ink);transition:border .2s;
  }
  .field input:focus,.field textarea:focus{outline:none;border-color:var(--gold)}
  .contact-meta li{list-style:none;display:flex;gap:16px;align-items:flex-start;padding:20px 0;border-bottom:1px solid var(--rule)}
  .contact-meta .ic{width:42px;height:42px;border-radius:50%;border:1px solid var(--gold);display:grid;place-items:center;color:var(--gold);flex:none;font-size:18px}
  .contact-meta .k{font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:var(--ink-soft)}
  .contact-meta .v{font-family:'Fraunces',serif;font-size:21px}

  /* footer */
  footer.site{background:var(--ink);color:rgba(246,242,233,.7);padding:80px 0 40px}
  .foot-grid{display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:50px;padding-bottom:54px;border-bottom:1px solid var(--rule-light)}
  footer.site h4{color:var(--paper);font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:.18em;text-transform:uppercase;font-weight:500;margin-bottom:22px}
  footer.site .fbrand{display:flex;align-items:center;gap:12px;font-family:'Fraunces',serif;font-size:24px;color:var(--paper);margin-bottom:18px}
  footer.site ul li{list-style:none;margin-bottom:13px}
  footer.site ul a{font-size:14.5px;transition:color .2s}
  footer.site ul a:hover{color:var(--gold-bright)}
  .foot-bottom{display:flex;justify-content:space-between;align-items:center;padding-top:28px;font-size:13px;flex-wrap:wrap;gap:14px}
  .socials{display:flex;gap:12px}
  .socials a{width:38px;height:38px;border:1px solid var(--rule-light);border-radius:50%;display:grid;place-items:center;color:var(--paper);transition:.25s}
  .socials a:hover{background:var(--gold);border-color:var(--gold);color:var(--ink)}

  .reveal{opacity:0;transform:translateY(26px);transition:opacity .7s ease,transform .7s ease}
  .reveal.in{opacity:1;transform:none}

  @media(max-width:920px){
    .hero-grid,.about-grid,.contact-grid{grid-template-columns:1fr;gap:42px}
    .clubs-grid,.moment-grid{grid-template-columns:1fr}
    .foot-grid{grid-template-columns:1fr;gap:36px}
    .hero-card{aspect-ratio:auto}
    .navlinks{display:none}
    .menu-btn{display:block}
    section.block{padding:72px 0}
  }
  @media(prefers-reduced-motion:reduce){
    .strip-track{animation:none}
    .reveal{opacity:1;transform:none;transition:none}
  }
  .logo {
  height: 70px;
}

@media (max-width: 768px) {
  .logo {
    height: 40px;
  }
}
 .flogo {
  height: 70px;
}

@media (max-width: 768px) {
  .logo {
    height: 40px;
  }
}
</style>
</head>
<body>

<header class="nav">
  <div class="wrap nav-inner">
    
    <!-- Logo Image -->
    <a class="brand" href="#top">
      <img src="images/logo.png" alt="Alleem Clubs Logo" class="logo">
    </a>

    <nav class="navlinks">
      <a href="#about">About</a>
      <a href="#clubs">The Clubs</a>
      <a href="#moments">Moments</a>
      <a href="#contact">Contact</a>
    </nav>

    <a href="#contact" class="nav-cta">Be Engaged</a>
    <button class="menu-btn" aria-label="Menu">☰</button>

  </div>
</header>

<!-- HERO -->
<section class="hero" id="top">
  <div class="wrap hero-grid">
    <div>
      <span class="hero-tag"><span class="dot"></span> An initiative of Alleem Groups · Sharjah, UAE</span>
      <h1>A community of <em>purpose</em> and progress.</h1>
      <p class="lead">Eight specialized clubs, one shared mission — to inspire, empower and uplift society through knowledge, collaboration and purposeful engagement.</p>
      <div class="hero-actions">
        <a href="#clubs" class="btn-primary">Explore the clubs</a>
        <a href="#contact" class="btn-ghost">Get in touch</a>
      </div>
    </div>
    <div class="hero-card reveal">
      <div>
        <div class="seal">A</div>
      </div>
      <div>
        <span class="roman">EST. ALLEEM GROUPS</span>
        <h3>Explore. Engage. Evolve.</h3>
        <div class="clubrow">
          <span class="chip">Leadership</span>
          <span class="chip">Women</span>
          <span class="chip">Books</span>
          <span class="chip">Sustainability</span>
          <span class="chip">Research</span>
          <span class="chip">Kindness</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STRIP -->
<div class="strip">
  <div class="wrap"><div class="strip-inner">
    <div class="strip-track">
      <span>Networking<span class="sep">✦</span>Knowledge-sharing<span class="sep">✦</span>Leadership<span class="sep">✦</span>Innovation<span class="sep">✦</span>Social responsibility<span class="sep">✦</span>Lifelong learning<span class="sep">✦</span></span>
      <span>Networking<span class="sep">✦</span>Knowledge-sharing<span class="sep">✦</span>Leadership<span class="sep">✦</span>Innovation<span class="sep">✦</span>Social responsibility<span class="sep">✦</span>Lifelong learning<span class="sep">✦</span></span>
    </div>
  </div></div>
</div>

<!-- ABOUT -->
<section class="block about" id="about">
  <div class="wrap about-grid">
    <div class="reveal">
      <span class="eyebrow">About Alleem Clubs</span>
      <h2>Value-driven networks that lead to real change.</h2>
      <p>A visionary platform under Alleem Groups, uniting eight diverse clubs around a single purpose. From professionals to changemakers, thinkers to leaders, our clubs bring together individuals committed to personal growth and community impact.</p>
      <p>Through leadership sessions, sustainability forums, book discussions and empowerment initiatives, we foster a culture of learning, networking and social responsibility — building a better, kinder and more connected world together.</p>
    </div>
    <div class="about-stats reveal">
      <div class="stat"><div class="n">120<span style="font-size:24px">+</span></div><div class="l">Sessions held</div></div>
      <div class="stat"><div class="n">15<span style="font-size:24px">+</span></div><div class="l">Years of experience</div></div>
      <div class="stat"><div class="n">40<span style="font-size:24px">+</span></div><div class="l">Nationalities</div></div>
      <div class="stat"><div class="n">2K<span style="font-size:24px">+</span></div><div class="l">Happy members</div></div>
    </div>
  </div>
</section>

<!-- CLUBS -->
<section class="block" id="clubs">
  <div class="wrap">
    <div class="sec-head reveal">
      <h2>Home to eight specialized clubs.</h2>
      <p>Each club is a hub of connection and contribution — a platform for purposeful action across leadership, learning and community life.</p>
    </div>
    <div class="clubs-grid">
      <a class="club reveal"><span class="num">01</span><h3>Professionals Club</h3><p>Supporting professionals in building skills, staying relevant and achieving success in today's competitive global marketplace.</p><span class="arrow">Discover →</span></a>
      <a class="club reveal"><span class="num">02</span><h3>Sustainable Development Club</h3><p>A dynamic platform fostering environmental awareness, social responsibility and economic sustainability across the community.</p><span class="arrow">Discover →</span></a>
      <a class="club reveal"><span class="num">03</span><h3>Leadership &amp; Management Club</h3><p>Cultivating the next generation of visionary leaders through strategic thinking and the art and science of leadership.</p><span class="arrow">Discover →</span></a>
      <a class="club reveal"><span class="num">04</span><h3>Book Club</h3><p>A vibrant intellectual community celebrating the power of reading to inspire critical thinking and personal growth.</p><span class="arrow">Discover →</span></a>
      <a class="club reveal"><span class="num">05</span><h3>Project Management Club</h3><p>Bringing together aspiring project leaders and innovators to master planning, executing and delivering successful projects.</p><span class="arrow">Discover →</span></a>
      <a class="club reveal"><span class="num">06</span><h3>Research &amp; Development Club</h3><p>A future-focused launchpad fostering curiosity, critical inquiry and innovative thinking for aspiring researchers.</p><span class="arrow">Discover →</span></a>
      <a class="club reveal"><span class="num">07</span><h3>Women's Club</h3><p>An inclusive platform advancing the role of women across academia, business, leadership, innovation and community.</p><span class="arrow">Discover →</span></a>
      <a class="club reveal"><span class="num">08</span><h3>Kindness Revolution Club</h3><p>A community making kindness a conscious, consistent way of life — because every act of kindness matters.</p><span class="arrow">Discover →</span></a>
    </div>
  </div>
</section>

<!-- MOMENTS -->
<section class="block moments" id="moments">
  <div class="wrap">
    <div class="sec-head reveal">
      <h2>Leadership moments.</h2>
      <p>Thought-provoking sessions, expert talks and encounters with changemakers shaping leadership, innovation and ethical governance.</p>
    </div>
    <div class="moment-grid">
      <div class="moment reveal"><div class="ph"><span>“</span></div><div class="body"><span class="kicker">Leadership Moment</span><h4>In conversation on visionary enterprise</h4><div class="who">Dr Thumbay Moideen · Founder & President, Thumbay Group</div></div></div>
      <div class="moment reveal"><div class="ph"><span>“</span></div><div class="body"><span class="kicker">Purpose-Driven Encounter</span><h4>Building businesses with intent</h4><div class="who">Alberto De Matteis · CEO, Elcon Megarad</div></div></div>
      <div class="moment reveal"><div class="ph"><span>“</span></div><div class="body"><span class="kicker">Inspiring Connection</span><h4>On dreams, science and nationhood</h4><div class="who">Dr. A. P. J. Abdul Kalam · Former President of India</div></div></div>
      <div class="moment reveal"><div class="ph"><span>“</span></div><div class="body"><span class="kicker">Honoring Excellence</span><h4>Recognising service and impact</h4><div class="who">Sheikh Hamdan bin Rashid Al Maktoum</div></div></div>
      <div class="moment reveal"><div class="ph"><span>“</span></div><div class="body"><span class="kicker">Voices of Impact</span><h4>Education as a force for change</h4><div class="who">Prof. Muthanna Abdul Razzaq · President & CEO, AUE</div></div></div>
      <div class="moment reveal"><div class="ph"><span>“</span></div><div class="body"><span class="kicker">Engaging Changemakers</span><h4>Brand, purpose and global reach</h4><div class="who">Kamal Mehra · Global Brand Ambassador</div></div></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-band">
  <div class="wrap">
    <span class="eyebrow" style="color:var(--gold-bright)">Turn ideas into action</span>
    <h2 style="margin-top:18px">Explore. Engage. <em>Evolve.</em></h2>
    <p>Join a community of purpose-driven members across the UAE and beyond — and help build a more connected world.</p>
    <a href="#contact" class="btn-primary" style="background:var(--gold);color:var(--ink)">Become a member</a>
  </div>
</section>

<!-- CONTACT -->
<section class="block" id="contact">
  <div class="wrap contact-grid">
    <div class="reveal">
      <span class="eyebrow">Get in touch</span>
      <h2 style="font-size:clamp(30px,3.6vw,44px);margin:16px 0 20px">Let's start a conversation.</h2>
      <p style="color:var(--ink-soft);margin-bottom:30px">Fill out the form and our team will contact you shortly.</p>
      <ul class="contact-meta">
        <li><span class="ic">✆</span><div><div class="k">Phone</div><div class="v">+971 50 616 1293</div></div></li>
        <li><span class="ic">✉</span><div><div class="k">Email</div><div class="v">info@alleemclubs.com</div></div></li>
        <li><span class="ic">⌖</span><div><div class="k">Address</div><div class="v">Al Soor Building, Sharjah, UAE</div></div></li>
      </ul>
    </div>
    <div class="reveal">
      <div class="field"><label>Name</label><input type="text" placeholder="Your full name"></div>
      <div class="field"><label>Email</label><input type="email" placeholder="you@example.com"></div>
      <div class="field"><label>Club of interest</label><input type="text" placeholder="e.g. Leadership & Management Club"></div>
      <div class="field"><label>Message</label><textarea rows="5" placeholder="Tell us how you'd like to be involved"></textarea></div>
      <button class="btn-primary" style="width:100%;border:0;cursor:pointer" onclick="alert('Thank you — our team will be in touch shortly.')">Submit request</button>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="site">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <!-- Logo Image -->
    <a class="fbrand" href="#top">
      <img src="images/logo.png" alt="Alleem Clubs Logo" class="logo">
    </a>
        <p style="max-width:30em">A community of purpose and progress — nurturing leadership, empowering communities and inspiring lifelong learning across the UAE.</p>
      </div>
      <div>
        <h4>The Clubs</h4>
        <ul>
          <li><a href="#clubs">Professionals</a></li>
          <li><a href="#clubs">Sustainable Development</a></li>
          <li><a href="#clubs">Leadership & Management</a></li>
          <li><a href="#clubs">Book Club</a></li>
          <li><a href="#clubs">Women's Club</a></li>
        </ul>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="#about">About us</a></li>
          <li><a href="#moments">Upcoming Events</a></li>
          <li><a href="#contact">Be Engaged</a></li>
          <li><a href="#contact">Contact us</a></li>
        </ul>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© 2025 Alleem Clubs — All Rights Reserved.</span>
      <div class="socials">
        <a href="#" aria-label="Facebook">f</a>
        <a href="#" aria-label="LinkedIn">in</a>
      </div>
    </div>
  </div>
</footer>

<script>
  const io=new IntersectionObserver((es)=>{es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.12});
  document.querySelectorAll('.reveal').forEach((el,i)=>{el.style.transitionDelay=(i%4*60)+'ms';io.observe(el)});
</script>
</body>
</html>