
<?php 
include("includes/html_a.php");
include("includes/header.php");


?>
    <main>
      <section class="page-hero">
        <img
          src="images/safari-section-image-2.webp"
          alt="Diani"
        />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>Diani Beach</h1>
          <p>Award-winning white sand, warm waters, world-class resorts.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span
          ><a href="beach-holidays.php">Beach</a><span>/</span
          ><strong>Diani</strong>
        </div>
      </div>

      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="about-intro fade-in">
            <img src="images/Diani.avif" alt="Diani" loading="lazy" />
            <div class="about-text">
              <h2>5-Day Diani Beach Retreat</h2>
              <p>
                17 km of powder-white sand fringed by coral reefs and tropical
                forest. All-inclusive 5-star beachfront resort, snorkeling in
                Kisite Marine Park, Colobus Conservation visit, sunset dhow
                cruise.
              </p>
              <div style="margin-top: 20px">
                <span class="pkg-price" style="font-size: 2rem">$1,450</span
                ><span class="pkg-price-per"> /person</span>
              </div>
              <div
                style="
                  margin-top: 24px;
                  display: flex;
                  gap: 12px;
                  flex-wrap: wrap;
                "
              >
                <a href="contact.php" class="btn btn-primary"
                  >Book Now <i class="fas fa-arrow-right"></i></a
                ><a
                  href="https://wa.me/254700000000"
                  target="_blank"
                  rel="noopener"
                  class="btn btn-whatsapp"
                  ><i class="fab fa-whatsapp"></i> WhatsApp</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Diani Highlights -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <h2 class="section-title">What's Included</h2>
            <p class="section-sub">Your complete Diani beach escape — all taken care of.</p>
          </div>
          <div class="why-grid">
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-umbrella-beach"></i></div>
              <h3>5-Star Resort</h3>
              <p>All-inclusive beachfront resort on Diani's finest stretch of sand.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-fish"></i></div>
              <h3>Snorkeling</h3>
              <p>Guided snorkel trip to Kisite-Mpunguti Marine National Park.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-ship"></i></div>
              <h3>Dhow Cruise</h3>
              <p>Sunset sailing on a traditional wooden dhow with sundowners.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-paw"></i></div>
              <h3>Colobus Safari</h3>
              <p>Visit Colobus Conservation to spot black-&amp;-white colobus monkeys.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-plane"></i></div>
              <h3>Return Flights</h3>
              <p>40-minute Nairobi–Ukunda return flights included in price.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-glass-cheers"></i></div>
              <h3>All Meals &amp; Drinks</h3>
              <p>Fully all-inclusive — no extra costs once you arrive.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section" id="quote">
        <h2>Escape to Diani</h2>
        <p>Book your tropical getaway today.</p>
        <div class="cta-buttons">
          <a href="contact.php" class="btn btn-primary btn-lg"
            >Get Quote <i class="fas fa-arrow-right"></i
          ></a>
        </div>
      </section>
    </main>

   <?php
 include("includes/footer.php");
 include("includes/html_z.php");

?>
