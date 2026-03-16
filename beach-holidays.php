<?php 
include("includes/html_a.php");
include("includes/header.php");
?>
    <main>
      <section class="page-hero" style="background: url('images/beach-holidays-section-image-1.webp') center/cover no-repeat; z-index: 0;">
        <div class="hero-overlay" style="background: rgba(0, 0, 0, 0.4);"></div>
        <div class="page-hero-content">
          <h1>Beach Holidays</h1>
          <p>Pristine white sands, turquoise waters, and tropical bliss.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span><strong>Beach Holidays</strong>
        </div>
      </div>

      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="section-header fade-in">
            <h2 class="section-title">All Beach Packages</h2>
          </div>
          <div class="card-grid">
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/Pristine white sand and turquoise waters of Diani Beach in Kenya.avif"
                  alt="Diani"
                  loading="lazy"
                /><span class="pkg-badge hot">🔥 Classic</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Diani Beach, Kenya
                </div>
                <h3 class="pkg-title">5-Day Diani Retreat</h3>
                <p class="pkg-desc">All-inclusive resort, snorkeling, dhow cruise.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 5 Days</span
                  ><span><i class="fas fa-star"></i> 4.8</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price">$1,450</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="diani.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/zanzibz.avif"
                  alt="Zanzibar"
                  loading="lazy"
                /><span class="pkg-badge beach">🏝️ Island</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Zanzibar, Tanzania
                </div>
                <h3 class="pkg-title">6-Day Zanzibar Escape</h3>
                <p class="pkg-desc">
                  Stone Town tours, spice farms, and Nungwi beaches.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 6 Days</span
                  ><span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price">$1,750</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="zanzibar.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/Watamu.webp"
                  alt="Watamu"
                  loading="lazy"
                /><span class="pkg-badge new">✨ New</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Watamu, Kenya
                </div>
                <h3 class="pkg-title">4-Day Watamu Tropical</h3>
                <p class="pkg-desc">
                  Marine park snorkeling, pristine beaches, fresh seafood.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 4 Days</span
                  ><span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price">$1,250</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="contact.php" class="btn btn-outline">Enquire</a>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- Beach Experience Strip -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">🌊 The Coastal Experience</span>
            <h2 class="section-title">Everything Included</h2>
            <p class="section-sub">Relaxation guaranteed with our all-inclusive beach deals.</p>
          </div>
          <div class="why-grid">
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-hotel"></i></div>
              <h3>Beachfront Resorts</h3>
              <p>Hand-picked 4 and 5-star properties right on the sand.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-cocktail"></i></div>
              <h3>All-Inclusive</h3>
              <p>Most packages include all meals, drinks, and local taxes.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-fish"></i></div>
              <h3>Excursions</h3>
              <p>Snorkeling trips and dhow cruises included in your itinerary.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-plane"></i></div>
              <h3>Internal Flights</h3>
              <p>Quick coastal flights from Nairobi already built into the price.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-shuttle-van"></i></div>
              <h3>Transfers</h3>
              <p>Seamless airport-to-hotel private transfers.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-spa"></i></div>
              <h3>Spa & Wellness</h3>
              <p>Access to world-class coastal spa facilities.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section" id="quote">
        <h2>Ready for Paradise?</h2>
        <p>Let us book your dream beach holiday.</p>
        <div class="cta-buttons">
          <a href="contact.php" class="btn btn-primary btn-lg"
            >Free Quote <i class="fas fa-arrow-right"></i></a
          ><a
            href="https://wa.me/254700000000"
            target="_blank"
            rel="noopener"
            class="btn btn-whatsapp btn-lg"
            ><i class="fab fa-whatsapp"></i> WhatsApp</a
          >
        </div>
      </section>
    </main>

   <?php
 include("includes/footer.php");
 include("includes/html_z.php");
?>
