<?php include('includes/header.php'); ?>

<style>
  .about-page{
    --ivory:#F6F3EC;
    --sand:#EAE3D3;
    --deep-teal:#0E2E2B;
    --deep-teal-2:#123B36;
    --emerald:#1F6F5C;
    --gold:#B98A2E;
    --gold-light:#D9B15C;
    --ink:#1B211E;
    --ink-soft:#4B564F;
  }

  .about-page *{box-sizing:border-box;}

  .about-page{
    background:var(--ivory);
    color:var(--ink);
    font-family:'Inter',sans-serif;
    -webkit-font-smoothing:antialiased;
  }

  .about-page h1,.about-page h2,.about-page h3,.about-page .display-font{
    font-family:'Fraunces',serif;
    letter-spacing:-0.01em;
  }

  .about-page .eyebrow{
    font-family:'Inter',sans-serif;
    font-size:.78rem;
    font-weight:600;
    letter-spacing:.18em;
    text-transform:uppercase;
    color:var(--gold);
  }

  .about-page a{ text-decoration:none; }

  /* ---------- Star / octagon signature marks ---------- */
  .about-page .star-mark{
    display:inline-block;
    width:1em;
    height:1em;
    background:currentColor;
    clip-path:polygon(50% 0%,61% 35%,98% 35%,68% 57%,79% 91%,50% 70%,21% 91%,32% 57%,2% 35%,39% 35%);
  }

  .about-page .divider-row{
    display:flex;
    align-items:center;
    gap:.6rem;
    color:var(--gold);
    margin-bottom:1rem;
  }
  .about-page .divider-row .line{
    height:1px;
    width:48px;
    background:var(--gold);
    opacity:.6;
  }

  /* ---------- Hero ---------- */
  .about-page .hero{
    background:
      radial-gradient(circle at 88% 12%, rgba(185,138,46,.16), transparent 45%),
      var(--deep-teal);
    color:var(--ivory);
    padding:5.5rem 0 5rem;
    position:relative;
    overflow:hidden;
  }
  .about-page .hero::after{
    content:"";
    position:absolute;
    right:-60px; bottom:-90px;
    width:340px;height:340px;
    background:var(--gold);
    opacity:.06;
    clip-path:polygon(50% 0%,61% 35%,98% 35%,68% 57%,79% 91%,50% 70%,21% 91%,32% 57%,2% 35%,39% 35%);
  }
  .about-page .hero h1{
    font-size:clamp(2.4rem,4.2vw,3.6rem);
    font-weight:500;
    line-height:1.1;
    color:var(--ivory);
  }
  .about-page .hero h1 em{
    font-style:italic;
    color:var(--gold-light);
    font-weight:300;
  }
  .about-page .hero p.lead{
    color:rgba(246,243,236,.82);
    font-size:1.08rem;
    max-width:46ch;
  }
  .about-page .founder-frame{
    position:relative;
    border-radius:.25rem;
    overflow:hidden;
    box-shadow:0 30px 60px -20px rgba(0,0,0,.5);
  }
  .about-page .founder-frame img{ width:100%; display:block; }
  .about-page .founder-caption{
    position:absolute;
    left:0; right:0; bottom:0;
    background:linear-gradient(0deg, rgba(14,46,43,.92), transparent);
    color:var(--ivory);
    padding:1.4rem 1.2rem .8rem;
    font-family:'Fraunces',serif;
    font-size:.95rem;
  }

  /* ---------- Section framing ---------- */
  .about-page section{ padding:5rem 0; }
  .about-page .section-alt{ background:var(--sand); }
  .about-page .section-title{
    font-size:clamp(1.8rem,2.6vw,2.4rem);
    font-weight:500;
    color:var(--deep-teal);
  }

  /* ---------- Why choose list ---------- */
  .about-page .why-item{
    display:flex;
    gap:1rem;
    padding:1.15rem 0;
    border-bottom:1px solid rgba(14,46,43,.1);
  }
  .about-page .why-item .star-mark{
    color:var(--gold);
    flex:none;
    margin-top:.3rem;
    width:.8em;height:.8em;
  }
  .about-page .why-item h3{
    font-size:1.02rem;
    font-weight:600;
    font-family:'Inter',sans-serif;
    color:var(--deep-teal);
    margin-bottom:.15rem;
  }
  .about-page .why-item p{ color:var(--ink-soft); font-size:.93rem; margin:0; }

  /* ---------- Mission / Vision ---------- */
  .about-page .mv-card{
    background:var(--deep-teal);
    color:var(--ivory);
    border-radius:.5rem;
    padding:2.6rem 2.4rem;
    height:100%;
    position:relative;
  }
  .about-page .mv-card.gold{
    background:linear-gradient(160deg, var(--gold) 0%, #A6791F 100%);
  }
  .about-page .mv-card .star-mark{
    width:1.6rem;height:1.6rem;
    color:var(--gold-light);
    margin-bottom:1.2rem;
  }
  .about-page .mv-card.gold .star-mark{ color:var(--deep-teal); }
  .about-page .mv-card h3{
    font-family:'Fraunces',serif;
    font-weight:500;
    font-size:1.5rem;
    margin-bottom:.9rem;
  }
  .about-page .mv-card p{
    font-size:.98rem;
    line-height:1.65;
    color:rgba(246,243,236,.88);
  }
  .about-page .mv-card.gold p{ color:rgba(14,46,43,.92); }

  /* ---------- Eight clubs wheel ---------- */
  .about-page .wheel-wrap{
    position:relative;
    width:100%;
    max-width:620px;
    aspect-ratio:1/1;
    margin:3rem auto 0;
  }
  .about-page .wheel-center{
    position:absolute;
    top:50%; left:50%;
    transform:translate(-50%,-50%);
    width:34%;
    aspect-ratio:1/1;
    background:var(--deep-teal);
    border-radius:50%;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    color:var(--ivory);
    text-align:center;
    box-shadow:0 20px 40px -12px rgba(14,46,43,.4);
  }
  .about-page .wheel-center .num{
    font-family:'Fraunces',serif;
    font-size:2.4rem;
    color:var(--gold-light);
    line-height:1;
  }
  .about-page .wheel-center .lbl{
    font-size:.68rem;
    letter-spacing:.14em;
    text-transform:uppercase;
    margin-top:.3rem;
    opacity:.8;
  }
  .about-page .wheel-item{
    position:absolute;
    width:150px;
    top:50%; left:50%;
    margin:-45px 0 0 -75px;
    text-align:center;
    transform-origin:50% 50%;
  }
  .about-page .wheel-item .card-inner{
    background:#fff;
    border:1px solid rgba(14,46,43,.08);
    border-radius:.5rem;
    padding:.8rem .6rem;
    font-size:.78rem;
    font-weight:600;
    color:var(--deep-teal);
    box-shadow:0 8px 20px -10px rgba(14,46,43,.25);
    transition:transform .2s ease, box-shadow .2s ease;
  }
  .about-page .wheel-item a{ color:inherit; }
  .about-page .wheel-item:hover .card-inner{
    transform:translateY(-4px);
    box-shadow:0 14px 26px -10px rgba(185,138,46,.35);
  }
  /* 8 positions, 45deg apart, radius via translate */
  .about-page .wheel-item:nth-child(2){ transform:rotate(0deg) translate(0,-220px) rotate(0deg); }
  .about-page .wheel-item:nth-child(3){ transform:rotate(45deg) translate(0,-220px) rotate(-45deg); }
  .about-page .wheel-item:nth-child(4){ transform:rotate(90deg) translate(0,-220px) rotate(-90deg); }
  .about-page .wheel-item:nth-child(5){ transform:rotate(135deg) translate(0,-220px) rotate(-135deg); }
  .about-page .wheel-item:nth-child(6){ transform:rotate(180deg) translate(0,-220px) rotate(-180deg); }
  .about-page .wheel-item:nth-child(7){ transform:rotate(225deg) translate(0,-220px) rotate(-225deg); }
  .about-page .wheel-item:nth-child(8){ transform:rotate(270deg) translate(0,-220px) rotate(-270deg); }
  .about-page .wheel-item:nth-child(9){ transform:rotate(315deg) translate(0,-220px) rotate(-315deg); }

  @media (max-width: 767px){
    .about-page .wheel-wrap{ display:none; }
    .about-page .wheel-list-mobile{ display:block !important; }
  }
  .about-page .wheel-list-mobile{ display:none; }

  /* ---------- CTA ---------- */
  .about-page .cta{
    background:var(--deep-teal);
    color:var(--ivory);
    text-align:center;
    padding:5rem 0;
    position:relative;
  }
  .about-page .cta h2{
    font-weight:500;
    font-size:clamp(1.7rem,3vw,2.4rem);
    max-width:20ch;
    margin:0 auto 1.6rem;
  }
  .about-page .btn-gold{
    background:var(--gold);
    color:var(--deep-teal);
    font-weight:600;
    padding:.75rem 2rem;
    border-radius:2rem;
    border:none;
    letter-spacing:.02em;
    transition:background .2s ease, transform .2s ease;
  }
  .about-page .btn-gold:hover{
    background:var(--gold-light);
    color:var(--deep-teal);
    transform:translateY(-2px);
  }
</style>

<!-- ============ ABOUT US CONTENT ============ -->
<div class="about-page">

  <!-- ============ HERO ============ -->
  <section class="hero">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6" data-reveal>
          <p class="eyebrow mb-3">Alleem Clubs · United Arab Emirates</p>
          <h1 class="mb-4">A community built on <em>purpose</em>, not just membership.</h1>
          <p class="lead mb-4">
            Alleem Clubs is a non-profit initiative in the UAE, founded under the guidance of
            H.E. Dr. Rashid Alleem. It brings together eight member clubs spanning leadership,
            professional growth, women's empowerment, reading, research, sustainability, kindness
            and project management &mdash; each built around knowledge-sharing, community and
            ethical leadership.
          </p>
          <a href="#mission" class="btn btn-gold">Explore our mission</a>
        </div>
        <div class="col-lg-6" data-reveal>
          <div class="founder-frame">
            <img src="https://alleemclubs.com/wp-content/uploads/elementor/thumbs/Dr-Rashid-Alleem-r8g6080qz2y1zom9fdenmzuhtm33yda4rbrkztw6u8.jpg" alt="H.E. Dr. Rashid Alleem">
            <div class="founder-caption">H.E. Dr. Rashid Alleem &mdash; Founder</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ WHY CHOOSE ============ -->
  <section>
    <div class="container">
      <div class="row g-5 align-items-start">
        <div class="col-lg-5">
          <div class="divider-row"><span class="star-mark"></span><span class="line"></span></div>
          <h2 class="section-title mb-3">Why members choose<br>Alleem Clubs</h2>
          <p class="text-secondary" style="max-width:38ch;">
            Every club sits under one shared standard &mdash; a commitment to purpose over prestige.
          </p>
        </div>
        <div class="col-lg-7">
          <div class="why-item">
            <span class="star-mark"></span>
            <div><h3>Guided by visionary leadership</h3><p>Direction shaped by an experienced founder committed to ethical, purpose-led growth.</p></div>
          </div>
          <div class="why-item">
            <span class="star-mark"></span>
            <div><h3>Purpose-driven development</h3><p>Programs built around real personal and professional growth, not credentials for their own sake.</p></div>
          </div>
          <div class="why-item">
            <span class="star-mark"></span>
            <div><h3>A network worth joining</h3><p>Access to experts, leaders and changemakers across sectors and disciplines.</p></div>
          </div>
          <div class="why-item">
            <span class="star-mark"></span>
            <div><h3>Community-first initiatives</h3><p>Workshops, seminars and social impact projects designed around collective benefit.</p></div>
          </div>
          <div class="why-item" style="border-bottom:none;">
            <span class="star-mark"></span>
            <div><h3>Inclusive by design</h3><p>A diverse, forward-thinking environment open to anyone ready to contribute.</p></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ MISSION / VISION ============ -->
  <section class="section-alt" id="mission">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6">
          <div class="mv-card">
            <span class="star-mark"></span>
            <h3>Our Mission</h3>
            <p>To empower individuals and communities through knowledge, leadership and social
            impact &mdash; helping build a more sustainable future for everyone involved.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="mv-card gold">
            <span class="star-mark"></span>
            <h3>Our Vision</h3>
            <p>To grow a community of responsible speakers, leaders and engaged citizens who
            champion sustainable development, ethical leadership and lifelong learning.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ EIGHT CLUBS WHEEL ============ -->
  <section>
    <div class="container text-center">
      <div class="divider-row justify-content-center mx-auto"><span class="line"></span><span class="star-mark"></span><span class="line"></span></div>
      <h2 class="section-title">Eight clubs, one mission</h2>
      <p class="text-secondary mx-auto" style="max-width:52ch;">
        Each club focuses on a distinct area of growth, united by the same commitment to
        knowledge-sharing and community impact.
      </p>

      <div class="wheel-wrap">
        <div class="wheel-center">
          <div class="num">8</div>
          <div class="lbl">Clubs</div>
        </div>
        <div class="wheel-item"><a href="#"><div class="card-inner">Leadership &amp; Management Club</div></a></div>
        <div class="wheel-item"><a href="#"><div class="card-inner">Professionals Club</div></a></div>
        <div class="wheel-item"><a href="#"><div class="card-inner">Women's Club</div></a></div>
        <div class="wheel-item"><a href="#"><div class="card-inner">Book Club</div></a></div>
        <div class="wheel-item"><a href="#"><div class="card-inner">Research &amp; Development Club</div></a></div>
        <div class="wheel-item"><a href="#"><div class="card-inner">Sustainable Development Club</div></a></div>
        <div class="wheel-item"><a href="#"><div class="card-inner">Kindness Revolution Club</div></a></div>
        <div class="wheel-item"><a href="#"><div class="card-inner">Project Management Club</div></a></div>
      </div>

      <div class="wheel-list-mobile text-start mt-4">
        <div class="row g-2">
          <div class="col-6"><div class="card-inner p-2">Leadership &amp; Management Club</div></div>
          <div class="col-6"><div class="card-inner p-2">Professionals Club</div></div>
          <div class="col-6"><div class="card-inner p-2">Women's Club</div></div>
          <div class="col-6"><div class="card-inner p-2">Book Club</div></div>
          <div class="col-6"><div class="card-inner p-2">Research &amp; Development Club</div></div>
          <div class="col-6"><div class="card-inner p-2">Sustainable Development Club</div></div>
          <div class="col-6"><div class="card-inner p-2">Kindness Revolution Club</div></div>
          <div class="col-6"><div class="card-inner p-2">Project Management Club</div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ CTA ============ -->
  <section class="cta">
    <div class="container">
      <p class="eyebrow mb-3">Get involved</p>
      <h2>Take the first step toward purposeful engagement with Alleem Clubs</h2>
      <a href="#" class="btn btn-gold">Contact us today</a>
    </div>
  </section>

</div>
<!-- ============ END ABOUT US CONTENT ============ -->

<script>
  // Simple fade-up reveal for hero content — safe to skip if you already
  // have your own scroll/entrance animation handling.
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-reveal]').forEach(function (el, i) {
      el.style.opacity = 0;
      el.style.transform = 'translateY(16px)';
      el.style.transition = 'opacity .7s ease, transform .7s ease';
      el.style.transitionDelay = (i * 0.12) + 's';
      requestAnimationFrame(function () {
        setTimeout(function () {
          el.style.opacity = 1;
          el.style.transform = 'translateY(0)';
        }, 50);
      });
    });
  });
</script>
<?php include('includes/footer.php'); ?>