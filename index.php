<?php include('includes/header.php'); ?>
<!--
  NOTE: This page now relies entirely on Bootstrap 5 classes/components.
  Make sure header.php includes the Bootstrap CSS (and Bootstrap Icons if you want icon glyphs),
  and footer.php includes the Bootstrap JS bundle, e.g.:

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  ...
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
-->

<!-- HERO -->

<section class="py-5 py-lg-6 bg-light" id="top">
  <div class="container py-5">
    <div class="row g-5">

      <div class="col-lg-6">
        <div>
          <span class="hero-tag"><span class="dot"></span> An initiative of Alleem Groups · Sharjah, UAE</span>

          <h1 class="display-5 fw-bold mb-3">A community of <em class="custom-purpose fst-italic">purpose</em> and progress.</h1>

          <p class="lead text-secondary">
            Eight specialized clubs, one shared mission — to inspire, empower and uplift society through knowledge, collaboration and purposeful engagement.
          </p>

          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="#clubs" class="btn btn-primary btn-lg px-4">Explore the clubs</a>
            <a href="#contact" class="btn btn-primary btn-lg px-4">Get in touch</a>
          </div>
        </div>
      </div>

              <div class="col-lg-6">
                  <div class="hero-card reveal">
                    <div class="card-body">
                      <div class="seal">A</div>
                      <span class="text-uppercase small fw-semibold text-secondary">Est. Alleem Groups</span>
                      <h3 class="mb-3">Explore. Engage. Evolve.</h3>
                      <div class="d-flex flex-wrap gap-2">
                        <span class="chip">Leadership</span>
                        <span class="chip">Women</span>
                        <span class="chip">Books</span>
                        <span class="chip">Sustainability</span>
                        <span class="chip">Research</span>
                        <span class="chip">Kindness</span>
                      </div>
                      <script src="js/contact.js"></script>
                    </div>
                  </div>
               </div>  

    </div>
  </div>
</section>

<!-- STRIP (marquee) -->
<div class="strip">
  <div class="wrap"><div class="strip-inner">
    <div class="strip-track">
      <span>Networking<span class="sep">✦</span>Knowledge-sharing<span class="sep">✦</span>Leadership<span class="sep">✦</span>Innovation<span class="sep">✦</span>Social responsibility<span class="sep">✦</span>Lifelong learning<span class="sep">✦</span></span>
      <span>Networking<span class="sep">✦</span>Knowledge-sharing<span class="sep">✦</span>Leadership<span class="sep">✦</span>Innovation<span class="sep">✦</span>Social responsibility<span class="sep">✦</span>Lifelong learning<span class="sep">✦</span></span>
    </div>
  </div></div>
</div>

<!-- ABOUT -->
<section class="py-5 py-lg-6 custom-bg" id="about">
  <div class="container py-5">
    <div class="row g-5 align-items-center">

      <div class="col-lg-7">
        <span class="text-uppercase small fw-semibold custom-purpose">About Alleem Clubs</span>

        <h2 class="fw-bold mb-3 text-white" reveal>Value-driven networks that lead to real change.</h2>

        <p class="text-white">
          A visionary platform under Alleem Groups, uniting eight diverse clubs around a single purpose.
          From professionals to changemakers, thinkers to leaders, our clubs bring together individuals
          committed to personal growth and community impact.
        </p>

        <p class="text-white">
          Through leadership sessions, sustainability forums, book discussions and empowerment initiatives,
          we foster a culture of learning, networking and social responsibility — building a better,
          kinder and more connected world together.
        </p>
      </div>

      <div class="col-lg-5">
        <div class="row row-cols-2 g-3">
          <div class="col">
            <div class="card h-100 border-0 shadow-sm text-center py-3">
              <div class="card-body">
                <div class="fs-2 fw-bold custom-purpose">120+</div>
                <div class="text-secondary small">Sessions held</div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-0 shadow-sm text-center py-3">
              <div class="card-body">
                <div class="fs-2 fw-bold custom-purpose">15+</div>
                <div class="text-secondary small">Years of experience</div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-0 shadow-sm text-center py-3">
              <div class="card-body">
                <div class="fs-2 fw-bold custom-purpose">40+</div>
                <div class="text-secondary small">Nationalities</div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-0 shadow-sm text-center py-3">
              <div class="card-body">
                <div class="fs-2 fw-bold custom-purpose">2K+</div>
                <div class="text-secondary small">Happy members</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CLUBS -->
<section class="py-5 py-lg-6 custom-bg-light" id="clubs" >
  <div class="container py-5">

    <div class="text-center mx-auto mb-5" style="max-width:640px;">
      <h2 class="fw-bold">Home to eight specialized clubs.</h2>
      <p class="text-secondary">
        Each club is a hub of connection and contribution — a platform for purposeful action across leadership,
        learning and community life.
      </p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 g-4">

            <div class="col">
                <a href="#" class="card h-100 text-decoration-none border-0 shadow-sm p-3 club-card club-1" style="--club-bg:#f6f2e9; --club-bg-hover:#16241f;">
                  <div class="card-body">
                    <span class="badge rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">01</span>
                    <h3 class="h5">Professionals Club</h3>
                    <p class="small">Supporting professionals in building skills and success.</p>
                    <span class="fw-semibold small text-primary">Discover <i class="bi bi-arrow-right"></i></span>
                  </div>
                </a>
           </div>

      <div class="col">
        <a href="#" class="card h-100 text-decoration-none border-0 shadow-sm p-3 club-card club-1" style="--club-bg:#f6f2e9; --club-bg-hover:#16241f;">
          <div class="card-body">
            <span class="badge text-bg-primary-subtle text-primary-emphasis rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">02</span>
            <h3 class="h5 text-body">Sustainable Development Club</h3>
            <p class="text-secondary small">Fostering environmental awareness and sustainability.</p>
            <span class="text-primary fw-semibold small">Discover <i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="#" class="card h-100 text-decoration-none border-0 shadow-sm p-3 club-card club-1" style="--club-bg:#f6f2e9; --club-bg-hover:#16241f;">
          <div class="card-body">
            <span class="badge text-bg-primary-subtle text-primary-emphasis rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">03</span>
            <h3 class="h5 text-body">Leadership &amp; Management Club</h3>
            <p class="text-secondary small">Developing visionary leaders.</p>
            <span class="text-primary fw-semibold small">Discover <i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="#" class="card h-100 text-decoration-none border-0 shadow-sm p-3 club-card club-1" style="--club-bg:#f6f2e9; --club-bg-hover:#16241f;">
          <div class="card-body">
            <span class="badge text-bg-primary-subtle text-primary-emphasis rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">04</span>
            <h3 class="h5 text-body">Book Club</h3>
            <p class="text-secondary small">Celebrating the power of reading.</p>
            <span class="text-primary fw-semibold small">Discover <i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="#" class="card h-100 text-decoration-none border-0 shadow-sm p-3 club-card club-1" style="--club-bg:#f6f2e9; --club-bg-hover:#16241f;">
          <div class="card-body">
            <span class="badge text-bg-primary-subtle text-primary-emphasis rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">05</span>
            <h3 class="h5 text-body">Project Management Club</h3>
            <p class="text-secondary small">Master planning and execution.</p>
            <span class="text-primary fw-semibold small">Discover <i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="#" class="card h-100 text-decoration-none border-0 shadow-sm p-3 club-card club-1" style="--club-bg:#f6f2e9; --club-bg-hover:#16241f;">
          <div class="card-body">
            <span class="badge text-bg-primary-subtle text-primary-emphasis rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">06</span>
            <h3 class="h5 text-body">Research &amp; Development Club</h3>
            <p class="text-secondary small">Encouraging innovation and research.</p>
            <span class="text-primary fw-semibold small">Discover <i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="#" class="card h-100 text-decoration-none border-0 shadow-sm p-3 club-card club-1" style="--club-bg:#f6f2e9; --club-bg-hover:#16241f;">
          <div class="card-body">
            <span class="badge text-bg-primary-subtle text-primary-emphasis rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">07</span>
            <h3 class="h5 text-body">Women's Club</h3>
            <p class="text-secondary small">Empowering women across sectors.</p>
            <span class="text-primary fw-semibold small">Discover <i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="#" class="card h-100 text-decoration-none border-0 shadow-sm p-3 club-card club-1" style="--club-bg:#f6f2e9; --club-bg-hover:#16241f;">
          <div class="card-body">
            <span class="badge text-bg-primary-subtle text-primary-emphasis rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">08</span>
            <h3 class="h5 text-body">Kindness Revolution Club</h3>
            <p class="text-secondary small">Promoting kindness as a way of life.</p>
            <span class="text-primary fw-semibold small">Discover <i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- MOMENTS -->
 
<section class="py-5" id="moments">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <h2 class="fw-bold text-gold">Leadership moments.</h2>
      <p class="text-muted mx-auto" style="max-width: 700px;">
        Thought-provoking sessions, expert talks and encounters with changemakers shaping leadership, innovation and ethical governance.
      </p>
    </div>

    <div class="row g-4">
      <div class="col-12 col-sm-6 col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm overflow-hidden testimonial-card">
          <div class="testimonial-card-top d-flex align-items-center justify-content-center">
            <span class="testimonial-quote">&ldquo;</span>
          </div>
          <div class="card-body testimonial-card-bottom">
            <span class="badge-label mb-2 d-inline-block">Leadership Moment</span>
            <h4 class="card-title h5 fw-bold mb-2">In conversation on visionary enterprise</h4>
            <p class="card-text text-muted small mb-0">Dr Thumbay Moideen &middot; Founder &amp; President, Thumbay Group</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm overflow-hidden testimonial-card">
          <div class="testimonial-card-top d-flex align-items-center justify-content-center">
            <span class="testimonial-quote">&ldquo;</span>
          </div>
          <div class="card-body testimonial-card-bottom">
            <span class="badge-label mb-2 d-inline-block">Purpose-Driven Encounter</span>
            <h4 class="card-title h5 fw-bold mb-2">Building businesses with intent</h4>
            <p class="card-text text-muted small mb-0">Alberto De Matteis &middot; CEO, Elcon Megarad</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm overflow-hidden testimonial-card">
          <div class="testimonial-card-top d-flex align-items-center justify-content-center">
            <span class="testimonial-quote">&ldquo;</span>
          </div>
          <div class="card-body testimonial-card-bottom">
            <span class="badge-label mb-2 d-inline-block">Inspiring Connection</span>
            <h4 class="card-title h5 fw-bold mb-2">On dreams, science and nationhood</h4>
            <p class="card-text text-muted small mb-0">Dr. A. P. J. Abdul Kalam &middot; Former President of India</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm overflow-hidden testimonial-card">
          <div class="testimonial-card-top d-flex align-items-center justify-content-center">
            <span class="testimonial-quote">&ldquo;</span>
          </div>
          <div class="card-body testimonial-card-bottom">
            <span class="badge-label mb-2 d-inline-block">Honoring Excellence</span>
            <h4 class="card-title h5 fw-bold mb-2">Recognising service and impact</h4>
            <p class="card-text text-muted small mb-0">Sheikh Hamdan bin Rashid Al Maktoum</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm overflow-hidden testimonial-card">
          <div class="testimonial-card-top d-flex align-items-center justify-content-center">
            <span class="testimonial-quote">&ldquo;</span>
          </div>
          <div class="card-body testimonial-card-bottom">
            <span class="badge-label mb-2 d-inline-block">Voices of Impact</span>
            <h4 class="card-title h5 fw-bold mb-2">Education as a force for change</h4>
            <p class="card-text text-muted small mb-0">Prof. Muthanna Abdul Razzaq &middot; President &amp; CEO, AUE</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm overflow-hidden testimonial-card">
          <div class="testimonial-card-top d-flex align-items-center justify-content-center">
            <span class="testimonial-quote">&ldquo;</span>
          </div>
          <div class="card-body testimonial-card-bottom">
            <span class="badge-label mb-2 d-inline-block">Engaging Changemakers</span>
            <h4 class="card-title h5 fw-bold mb-2">Brand, purpose and global reach</h4>
            <p class="card-text text-muted small mb-0">Kamal Mehra &middot; Global Brand Ambassador</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-5 custom-bg text-white text-center">
  <div class="container py-4">
    <span class="text-uppercase small fw-semibold">Turn ideas into action</span>
    <h2 class="fw-bold mt-2">Explore. Engage. <em class="fst-italic">Evolve.</em></h2>
    <p class="mb-4">Join a community of purpose-driven members.</p>
    <a href="#contact" class="btn btn-primary btn-lg px-4 " style="background:var(--gold);color:var(--ink)">Become a member</a>
  </div>
</section>

<!-- CONTACT -->
<section class="py-5 py-lg-6" id="contact">
  <div class="container py-5">
    <div class="row g-5">

      <div class="col-lg-6">
        <h2 class="fw-bold">Let's start a conversation.</h2>
        <p class="text-secondary">Fill the form and we will contact you.</p>
        <ul class="contact-meta">
        <li><span class="ic">✆</span><div><div class="k">Phone</div><div class="v">+971 50 616 1293</div></div></li>
        <li><span class="ic">✉</span><div><div class="k">Email</div><div class="v">info@alleemclubs.com</div></div></li>
        <li><span class="ic">⌖</span><div><div class="k">Address</div><div class="v">Al Soor Building, Sharjah, UAE</div></div></li>
      </ul>
      </div>

      <div class="col-lg-6">
                          <form id="contactForm">
                              <div class="mb-3">
                                <input type="text" name="name" class="form-control form-control-lg" placeholder="Name" required>
                              </div>

                              <div class="mb-3">
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" required>
                              </div>

                              <div class="mb-3">
                                <textarea name="message" class="form-control form-control-lg" placeholder="Message" rows="4" required></textarea>
                              </div>

                              <button type="submit" class="btn btn-primary btn-lg px-4">
                                Submit
                              </button>

                              <!-- response message -->
                              <div id="responseMsg" style="margin-top:10px;"></div>
                         </form>
      </div>

    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>