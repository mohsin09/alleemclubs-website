<?php include('includes/header.php'); ?>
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