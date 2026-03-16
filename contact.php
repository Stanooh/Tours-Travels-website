
<?php 
include("includes/html_a.php");
include("includes/header.php");


?>
    <main>
      <section class="page-hero">
        <img
          src="images/wildlife-section-image-1.webp"
          alt="Contact"
        />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>Contact Us</h1>
          <p>Let's start planning your dream trip.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span><strong>Contact</strong>
        </div>
      </div>

      <section
        class="section"
        style="background: var(--white)"
        id="contact-form"
      >
        <div class="container">
          <div class="contact-grid">
            <div class="fade-in">
              <h2 class="section-title" style="text-align: left">
                Get In Touch
              </h2>
              <p
                class="section-sub"
                style="text-align: left; margin-bottom: 32px"
              >
                Our team responds within 2 hours.
              </p>
              <div class="contact-info-list">
                <div class="ci-item">
                  <div class="ci-icon">
                    <i class="fas fa-map-marker-alt"></i>
                  </div>
                  <div>
                    <h4>Office</h4>
                    <p>Westlands, Nairobi, Kenya</p>
                  </div>
                </div>
                <div class="ci-item">
                  <div class="ci-icon"><i class="fas fa-phone-alt"></i></div>
                  <div>
                    <h4>Phone</h4>
                    <a href="tel:+254700000000">+254 700 000 000</a>
                  </div>
                </div>
                <div class="ci-item">
                  <div class="ci-icon"><i class="fas fa-envelope"></i></div>
                  <div>
                    <h4>Email</h4>
                    <a href="mailto:info@wilderafrica.com"
                      >info@wilderafrica.com</a
                    >
                  </div>
                </div>
                <div class="ci-item">
                  <div class="ci-icon"><i class="fab fa-whatsapp"></i></div>
                  <div>
                    <h4>WhatsApp</h4>
                    <a
                      href="https://wa.me/254700000000"
                      target="_blank"
                      rel="noopener"
                      >Chat with us</a
                    >
                  </div>
                </div>
                <div class="ci-item">
                  <div class="ci-icon"><i class="fas fa-clock"></i></div>
                  <div>
                    <h4>Hours</h4>
                    <p>Mon–Sat: 8 AM – 6 PM EAT</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-card fade-in">
              <h3>Request a Free Quote</h3>
              <form
                action="https://formspree.io/f/mpwdaaby"
                method="post"
                id="contactForm"
              >
                <div class="form-row">
                  <div class="form-group">
                    <label>First Name *</label
                    ><input type="text" name="firstname" required />
                  </div>
                  <div class="form-group">
                    <label>Last Name *</label
                    ><input type="text" name="lastname" required />
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label>Email *</label
                    ><input type="email" name="email" required />
                  </div>
                  <div class="form-group">
                    <label>Phone</label><input type="tel" name="phone" />
                  </div>
                </div>
                <div class="form-group">
                  <label>Interested In</label
                  ><select name="interest">
                    <option value="">Select…</option>
                    <option>Maasai Mara Safari</option>
                    <option>Amboseli Safari</option>
                    <option>Diani Beach</option>
                    <option>Zanzibar</option>
                    <option>International Tour</option>
                    <option>Custom Trip</option>
                  </select>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label>Travel Date</label
                    ><input type="date" name="travelDate" />
                  </div>
                  <div class="form-group">
                    <label>Guests</label
                    ><select name="guests">
                      <option>1</option>
                      <option selected>2</option>
                      <option>3</option>
                      <option>4</option>
                      <option>5+</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label>Message</label
                  ><textarea
                    name="message"
                    rows="4"
                    placeholder="Tell us about your dream trip…"
                  ></textarea>
                </div>
                <button
                  type="submit"
                  class="btn btn-primary btn-lg"
                  style="width: 100%"
                >
                  Send Request <i class="fas fa-paper-plane"></i>
                </button>
              </form>
            </div>
          </div>
        </div>
      </section>

      <!-- ── Interactive Map ── -->
      <section class="map-section">
        <div class="map-header">
          <span class="section-badge">📍 Find Us</span>
          <h2 class="section-title">Our Office Location</h2>
          <p class="section-sub">Visit us in Westlands, Nairobi — or reach out anytime online.</p>
        </div>
        <div class="map-wrapper">
          <iframe
            class="google-map-embed"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.808!2d36.8094!3d-1.2684!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f173c0a1f9de7%3A0x6c3f0d2a2e6e2b5e!2sWestlands%2C%20Nairobi%2C%20Kenya!5e0!3m2!1sen!2ske!4v1709558400000!5m2!1sen!2ske"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
          <div class="map-card">
            <div class="map-card-icon"><i class="fas fa-building"></i></div>
            <h4>Wilder Africa HQ</h4>
            <p><i class="fas fa-map-marker-alt"></i> Westlands, Nairobi, Kenya</p>
            <p><i class="fas fa-phone-alt"></i> <a href="tel:+254700000000">+254 700 000 000</a></p>
            <p><i class="fas fa-envelope"></i> <a href="mailto:info@wilderafrica.com">info@wilderafrica.com</a></p>
            <p><i class="fas fa-clock"></i> Mon–Sat: 8 AM – 6 PM EAT</p>
            <a href="https://www.google.com/maps/dir/?api=1&destination=Westlands,Nairobi,Kenya" target="_blank" rel="noopener" class="btn btn-primary" style="margin-top:16px; width:100%; justify-content:center;">
              <i class="fas fa-directions"></i> Get Directions
            </a>
          </div>
        </div>
      </section>

    </main>
<?php
 include("includes/footer.php");
?>



<?php
 include("includes/html_z.php");
?>
