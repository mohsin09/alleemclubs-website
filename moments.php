<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Moments — ALLEEM CLUBS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,600;9..144,700&family=Work+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#122E2C;
    --ink-2:#0C2220;
    --sand:#F1E7D4;
    --sand-2:#E7D9BE;
    --paper:#FBF6EC;
    --gold:#C7A15B;
    --gold-soft:#DBC38C;
    --rust:#A6522E;
    --text-dark:#182420;
    --text-mute:#4A5A54;
    line-height:1.5;
    -webkit-font-smoothing:antialiased;
  }
  *{box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    margin:0;
    background:var(--paper);
    color:var(--text-dark);
    font-family:'Work Sans',sans-serif;
    font-weight:400;
    overflow-x:hidden;
  }
  h1,h2,h3{
    font-family:'Fraunces',serif;
    margin:0;
    letter-spacing:-0.01em;
  }
  .eyebrow{
    font-family:'JetBrains Mono',monospace;
    font-size:0.72rem;
    letter-spacing:0.18em;
    text-transform:uppercase;
    color:var(--gold);
  }
  a{color:inherit;}
  img{max-width:100%;display:block;}
  .wrap{max-width:1160px;margin:0 auto;padding:0 32px;}

  @media (prefers-reduced-motion: reduce){
    *{animation-duration:0.001ms !important; animation-iteration-count:1 !important; transition-duration:0.001ms !important; scroll-behavior:auto !important;}
  }

  /* ---------- NAV ---------- */
  header.site-nav{
    position:sticky; top:0; z-index:40;
    background:rgba(18,46,44,0.92);
    backdrop-filter:blur(8px);
    border-bottom:1px solid rgba(199,161,91,0.25);
  }
  .site-nav .wrap{
    display:flex; align-items:center; justify-content:space-between;
    padding:16px 32px;
  }
  .brand{
    display:flex; align-items:center; gap:10px;
    font-family:'Fraunces',serif; font-weight:600; font-size:1.15rem;
    color:var(--paper); text-decoration:none;
  }
  .brand .mark{
    width:30px;height:30px;border-radius:50%;
    background:conic-gradient(from 180deg,var(--gold),var(--rust),var(--gold));
    flex-shrink:0;
  }
  nav.links{display:flex; gap:28px; font-size:0.88rem;}
  nav.links a{color:var(--sand-2); text-decoration:none; transition:color .2s;}
  nav.links a:hover, nav.links a:focus-visible{color:var(--gold);}
  nav.links a.current{color:var(--gold);}
  .nav-toggle{display:none;}
  @media (max-width:860px){
    nav.links{display:none;}
  }

  /* ---------- HERO ---------- */
  .hero{
    position:relative;
    background:
      radial-gradient(ellipse at 20% -10%, rgba(199,161,91,0.18), transparent 55%),
      linear-gradient(180deg, var(--ink) 0%, var(--ink-2) 100%);
    color:var(--paper);
    padding:96px 0 120px;
    overflow:hidden;
  }
  .arch-field{
    position:absolute; inset:0; pointer-events:none;
    opacity:0.5;
  }
  .hero .wrap{position:relative;}
  .hero-grid{
    display:grid; grid-template-columns:1.15fr 0.85fr; gap:56px; align-items:end;
  }
  @media (max-width:900px){ .hero-grid{grid-template-columns:1fr;} }

  .hero h1{
    font-size:clamp(4.2rem, 11vw, 8.5rem);
    font-weight:600;
    line-height:0.88;
    margin:14px 0 20px;
    color:var(--paper);
  }
  .hero h1 em{
    font-style:italic;
    font-weight:300;
    color:var(--gold-soft);
  }
  .hero .lede{
    max-width:46ch;
    font-size:1.08rem;
    color:#D9E3DE;
  }
  .hero-actions{
    display:flex; gap:14px; margin-top:34px; flex-wrap:wrap;
  }
  .btn{
    display:inline-flex; align-items:center; gap:8px;
    padding:13px 26px;
    border-radius:2px;
    font-size:0.92rem; font-weight:500;
    text-decoration:none;
    border:1px solid transparent;
    transition:transform .18s ease, background .18s ease, color .18s ease, border-color .18s ease;
  }
  .btn:hover{transform:translateY(-2px);}
  .btn-solid{background:var(--gold); color:var(--ink-2);}
  .btn-solid:hover{background:var(--gold-soft);}
  .btn-outline{border-color:rgba(241,231,212,0.4); color:var(--paper);}
  .btn-outline:hover{border-color:var(--gold); color:var(--gold-soft);}

  .hero-panel{
    border:1px solid rgba(199,161,91,0.3);
    padding:28px 26px;
    background:rgba(251,246,236,0.04);
  }
  .hero-panel .eyebrow{margin-bottom:10px; display:block;}
  .hero-panel p{
    color:#CBD8D3; font-size:0.95rem; margin:0;
  }
  .hero-panel strong{color:var(--gold-soft); font-weight:600;}

  /* ---------- ARCH MOTIF (signature) ---------- */
  .arch{
    --arch-w:120px; --arch-h:150px;
    width:var(--arch-w); height:var(--arch-h);
    border:1.5px solid var(--gold);
    border-bottom:none;
    border-radius:60px 60px 0 0;
    position:relative;
  }
  .arch-fill{
    width:var(--arch-w); height:var(--arch-h);
    background:var(--gold);
    border-radius:60px 60px 0 0;
    opacity:0.12;
  }

  /* ---------- INTRO STRIP ---------- */
  .intro{
    background:var(--sand);
    padding:80px 0;
    border-bottom:1px solid var(--sand-2);
  }
  .intro-grid{
    display:grid; grid-template-columns:0.5fr 1fr; gap:48px;
  }
  @media (max-width:800px){ .intro-grid{grid-template-columns:1fr;} }
  .intro h2{
    font-size:clamp(1.8rem,3vw,2.3rem);
    font-weight:600;
    color:var(--ink);
  }
  .intro p{
    color:var(--text-mute); font-size:1.02rem; max-width:62ch;
  }
  .intro .tag-num{
    font-family:'JetBrains Mono',monospace;
    color:var(--rust); font-size:0.8rem; letter-spacing:0.1em;
  }

  /* ---------- STATEMENT ---------- */
  .statement{
    background:var(--paper);
    padding:100px 0;
    text-align:center;
  }
  .statement .wrap{max-width:820px;}
  .statement h2{
    font-size:clamp(2rem,4.2vw,3.1rem);
    font-weight:500;
    line-height:1.18;
    color:var(--ink);
  }
  .statement h2 .accent{color:var(--rust); font-style:italic;}
  .statement p.sub{
    margin-top:18px; color:var(--text-mute); font-size:1.05rem;
  }

  /* ---------- GATHER GRID (signature cards) ---------- */
  .gather{
    background:var(--ink);
    padding:110px 0 100px;
    color:var(--paper);
    position:relative;
  }
  .gather .head{
    display:flex; justify-content:space-between; align-items:flex-end; gap:24px;
    margin-bottom:56px; flex-wrap:wrap;
  }
  .gather .head h2{
    font-size:clamp(2.1rem,4vw,3rem); font-weight:600; color:var(--paper); max-width:14ch;
  }
  .gather .head p{
    max-width:34ch; color:#B9C7C2; font-size:0.95rem; margin:0;
  }
  .gather-grid{
    display:grid; grid-template-columns:repeat(5,1fr); gap:1px;
    background:rgba(199,161,91,0.22);
    border:1px solid rgba(199,161,91,0.22);
  }
  @media (max-width:980px){ .gather-grid{grid-template-columns:repeat(2,1fr);} }
  @media (max-width:560px){ .gather-grid{grid-template-columns:1fr;} }
  .gather-card{
    background:var(--ink-2);
    padding:34px 26px 30px;
    transition:background .25s ease;
    position:relative;
  }
  .gather-card:hover{background:#0E2825;}
  .gather-card .arch-icon{
    width:44px; height:56px;
    border:1.5px solid var(--gold);
    border-bottom:none;
    border-radius:22px 22px 0 0;
    margin-bottom:22px;
    position:relative;
  }
  .gather-card .arch-icon::after{
    content:"";
    position:absolute; inset:6px 6px auto 6px; bottom:0;
    border:1px solid rgba(199,161,91,0.5);
    border-bottom:none;
    border-radius:16px 16px 0 0;
  }
  .gather-card h3{
    font-size:1.08rem; font-weight:600; color:var(--gold-soft);
    margin-bottom:10px; line-height:1.3;
  }
  .gather-card p{
    font-size:0.87rem; color:#AEBDB7; margin:0;
  }

  /* ---------- PARTNERS ---------- */
  .partners{
    background:var(--sand);
    padding:64px 0 72px;
    overflow:hidden;
  }
  .partners .eyebrow{color:var(--rust);}
  .partners h2{
    font-size:clamp(1.4rem,2.4vw,1.9rem);
    color:var(--ink); font-weight:600; margin:10px 0 6px;
  }
  .partners p{color:var(--text-mute); max-width:56ch; margin:0 0 40px;}
  .marquee{
    width:100%; overflow:hidden;
    mask-image:linear-gradient(90deg, transparent, black 8%, black 92%, transparent);
  }
  .marquee-track{
    display:flex; gap:20px; width:max-content;
    animation:scroll 32s linear infinite;
  }
  @keyframes scroll{
    from{transform:translateX(0);}
    to{transform:translateX(-50%);}
  }
  .marquee-track img{
    height:88px; width:auto; border-radius:3px;
    filter:grayscale(1) contrast(0.95) brightness(1.02);
    opacity:0.82; transition:opacity .2s, filter .2s;
  }
  .marquee-track img:hover{filter:grayscale(0); opacity:1;}

  /* ---------- CTA BAND ---------- */
  .cta-band{
    background:linear-gradient(120deg,var(--rust) 0%, #8C3E22 100%);
    color:var(--paper);
    padding:70px 0;
  }
  .cta-band .wrap{
    display:flex; justify-content:space-between; align-items:center; gap:24px; flex-wrap:wrap;
  }
  .cta-band h2{font-size:clamp(1.6rem,3vw,2.2rem); font-weight:600; max-width:16ch;}
  .cta-band .btn-outline{border-color:rgba(251,246,236,0.5);}
  .cta-band .btn-outline:hover{border-color:var(--paper); color:var(--paper); background:rgba(251,246,236,0.12);}

  /* ---------- CONTACT ---------- */
  .contact{
    background:var(--paper);
    padding:100px 0;
  }
  .contact-grid{
    display:grid; grid-template-columns:0.85fr 1.15fr; gap:52px;
  }
  @media (max-width:860px){ .contact-grid{grid-template-columns:1fr;} }
  .contact h2{
    font-size:clamp(2rem,4vw,2.7rem); color:var(--ink); font-weight:600; line-height:1.15;
  }
  .contact .sub{color:var(--text-mute); margin-top:14px; max-width:38ch;}
  .contact-info{margin-top:34px; display:flex; flex-direction:column; gap:12px; font-size:0.92rem;}
  .contact-info a{text-decoration:none; color:var(--ink); border-bottom:1px solid transparent;}
  .contact-info a:hover{border-color:var(--gold);}

  form.request{
    background:var(--sand);
    border:1px solid var(--sand-2);
    padding:38px;
    position:relative;
  }
  form.request::before{
    content:"";
    position:absolute; left:38px; right:38px; top:-1px; height:1.5px;
    background:linear-gradient(90deg,transparent,var(--gold),transparent);
  }
  .field{margin-bottom:20px;}
  .field label{
    display:block; font-family:'JetBrains Mono',monospace; font-size:0.72rem;
    letter-spacing:0.08em; text-transform:uppercase; color:var(--text-mute);
    margin-bottom:7px;
  }
  .field input, .field textarea{
    width:100%; border:none; border-bottom:1.5px solid #C9BC9E;
    background:transparent; padding:10px 2px; font-family:'Work Sans',sans-serif;
    font-size:0.98rem; color:var(--text-dark);
    transition:border-color .2s;
  }
  .field input:focus, .field textarea:focus{
    outline:none; border-color:var(--rust);
  }
  .field textarea{resize:vertical; min-height:90px;}
  .submit-btn{
    background:var(--ink); color:var(--paper); border:none;
    padding:14px 30px; font-size:0.92rem; font-weight:500;
    cursor:pointer; transition:background .2s;
    font-family:'Work Sans',sans-serif;
  }
  .submit-btn:hover{background:var(--rust);}

  /* ---------- FOOTER ---------- */
  footer{
    background:var(--ink-2); color:#B9C7C2; padding:64px 0 30px;
  }
  .footer-grid{
    display:grid; grid-template-columns:1.3fr 1fr 1fr 1fr; gap:40px;
    padding-bottom:40px; border-bottom:1px solid rgba(199,161,91,0.18);
  }
  @media (max-width:800px){ .footer-grid{grid-template-columns:1fr 1fr;} }
  @media (max-width:520px){ .footer-grid{grid-template-columns:1fr;} }
  footer h4{
    font-family:'JetBrains Mono',monospace; font-size:0.75rem; letter-spacing:0.1em;
    text-transform:uppercase; color:var(--gold); margin-bottom:16px;
  }
  footer .brand{margin-bottom:14px;}
  footer p.desc{font-size:0.87rem; color:#8FA09A; max-width:32ch;}
  footer ul{list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:9px;}
  footer ul a{font-size:0.87rem; text-decoration:none; color:#B9C7C2; transition:color .2s;}
  footer ul a:hover{color:var(--gold-soft);}
  .footer-bottom{
    display:flex; justify-content:space-between; align-items:center; gap:16px;
    flex-wrap:wrap; padding-top:24px; font-size:0.8rem; color:#7C8D87;
  }
  .socials{display:flex; gap:16px;}
  .socials a{color:#B9C7C2; text-decoration:none; font-size:0.8rem;}
  .socials a:hover{color:var(--gold-soft);}

  /* ---------- reveal on scroll ---------- */
  .reveal{
    opacity:0; transform:translateY(18px);
    transition:opacity .7s ease, transform .7s ease;
  }
  .reveal.is-visible{opacity:1; transform:translateY(0);}
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<section class="hero">
  <div class="wrap">
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Upcoming — Sustainable Development Club</span>
        <h1>Moments<br><em>worth gathering for</em></h1>
        <p class="lede">The Sustainable Development Club brings students, professionals, and community members together to build environmental awareness, social responsibility, and economic sustainability — rooted in the UN Sustainable Development Goals.</p>
        <div class="hero-actions">
          <a class="btn btn-solid" href="tel:+971568166781">Call us now</a>
          <a class="btn btn-outline" href="https://alleemclubs.com/contact-us/">Request a quote</a>
        </div>
      </div>
      <div class="hero-panel">
        <span class="eyebrow">Why it matters</span>
        <p><strong>Rooted in the SDGs,</strong> every gathering turns a global goal into a local, human-scale moment — a room where ideas become plans, and plans become action.</p>
      </div>
    </div>
  </div>
</section>

<section class="intro">
  <div class="wrap intro-grid">
    <div>
      <span class="tag-num">01 — Foundation</span>
      <h2>Turn your ideas into action</h2>
    </div>
    <p>Inspiring ideas. Empowering communities. Shaping the future with ALLEEM Clubs. Every Moment on this page is a door — walk through it, and you're no longer reading about change, you're building it alongside people who showed up for the same reason you did.</p>
  </div>
</section>

<section class="statement reveal">
  <div class="wrap">
    <h2>We don't host events. <span class="accent">We host moments</span> that outlast the room they happened in.</h2>
    <p class="sub">At ALLEEM Clubs, changemakers, thought leaders, and visionaries unite to advance innovation, leadership, sustainability, and social impact — one gathering at a time.</p>
  </div>
</section>

<section class="gather">
  <div class="wrap">
    <div class="head reveal">
      <h2>Five ways we gather</h2>
      <p>Not a sequence to follow in order — five different doors into the same purpose. Pick the one that fits what you're working on.</p>
    </div>
    <div class="gather-grid">
      <div class="gather-card reveal">
        <div class="arch-icon"></div>
        <h3>Leadership Dialogues</h3>
        <p>Speakers, leaders, and changemakers sit down together to work through real-world challenges and the visionary solutions that follow.</p>
      </div>
      <div class="gather-card reveal">
        <div class="arch-icon"></div>
        <h3>Purpose-Driven Events</h3>
        <p>Built to move people to act on sustainability, leadership, innovation, and social responsibility — aligned with UN and ALLEEM SDGs.</p>
      </div>
      <div class="gather-card reveal">
        <div class="arch-icon"></div>
        <h3>Knowledge Sharing Forums</h3>
        <p>A platform where ideas get exchanged, innovations get shown, and learning keeps going long after the session ends.</p>
      </div>
      <div class="gather-card reveal">
        <div class="arch-icon"></div>
        <h3>Community Engagement Initiatives</h3>
        <p>Grassroots work — education, mentorship, and programs that leave a community stronger than they found it.</p>
      </div>
      <div class="gather-card reveal">
        <div class="arch-icon"></div>
        <h3>Youth & Future Leaders</h3>
        <p>Mentorship, workshops, and leadership development built for students and young professionals stepping into their next role.</p>
      </div>
    </div>
  </div>
</section>

<section class="partners">
  <div class="wrap">
    <span class="eyebrow">02 — Trust</span>
    <h2>Our strategic partners</h2>
    <p>ALLEEM Clubs works alongside private and government entities across Sharjah, Dubai, Abu Dhabi, and beyond the UAE.</p>
  </div>
  <div class="marquee">
    <div class="marquee-track" id="marqueeTrack">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/12-768x768.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/11-768x768.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/10.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/9-768x361.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/8-768x404.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/7-768x375.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/6.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/5-768x718.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/4-768x152.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/3.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/2-768x274.jpg" alt="Partner logo">
      <img src="https://alleemclubs.com/wp-content/uploads/2025/07/1-768x200.jpg" alt="Partner logo">
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="wrap">
    <h2>Explore. Engage. Evolve. With ALLEEM Clubs.</h2>
    <a class="btn btn-outline" href="https://alleemclubs.com/contact-us/">Contact us</a>
  </div>
</section>

<section class="contact">
  <div class="wrap contact-grid">
    <div class="reveal">
      <h2>Tell us about the moment you want to create</h2>
      <p class="sub">Fill out the form and our team will get back to you shortly.</p>
      <div class="contact-info">
        <a href="tel:+971568166781">+971 50 616 1293</a>
        <a href="mailto:info@alleemclubs.com">info@alleemclubs.com</a>
        <span>Al Soor Building, Sharjah, UAE</span>
      </div>
    </div>
    <form class="request reveal" onsubmit="event.preventDefault(); this.querySelector('.submit-btn').textContent='Request sent';">
      <div class="field"><label for="name">Name</label><input id="name" type="text" required></div>
      <div class="field"><label for="email">Email</label><input id="email" type="email" required></div>
      <div class="field"><label for="message">Message</label><textarea id="message"></textarea></div>
      <button class="submit-btn" type="submit">Submit request</button>
    </form>
  </div>
</section>

<?php include('includes/footer.php'); ?>

<script>
  // scroll reveal
  const reveals = document.querySelectorAll('.reveal');
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting){ e.target.classList.add('is-visible'); io.unobserve(e.target); }
    });
  }, {threshold:0.15});
  reveals.forEach(el=>io.observe(el));

  // duplicate marquee track for seamless loop
  const track = document.getElementById('marqueeTrack');
  track.innerHTML += track.innerHTML;
</script>

</body>
</html>
