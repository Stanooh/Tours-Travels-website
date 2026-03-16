<?php 
include("includes/html_a.php");
include("includes/header.php");


?>

    <main>
      <section class="page-hero">
        <img
          src="images/zanzibar-cover.avif"
          alt="Zanzibar granite and turquoise waters"
        />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>Zanzibar</h1>
          <p>Turquoise waters, ancient Stone Town, tropical bliss.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span
          ><a href="beach-holidays.php">Beach</a><span>/</span
          ><strong>Zanzibar</strong>
        </div>
      </div>

      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="about-intro fade-in">
            <img
              src="images/zanzibar-turquoise water.avif"
              alt="zanzibar-turquoise water"
              loading="lazy"
            />
            <div class="about-text">
              <h2>6-Day Zanzibar Escape</h2>
              <p>
                UNESCO-listed Stone Town, spice plantations, Nungwi beaches,
                traditional dhow sunset cruise. Boutique beachfront resort with
                gourmet Swahili cuisine.
              </p>
              <div style="margin-top: 20px">
                <span class="pkg-price" style="font-size: 2rem">$1,750</span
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

      <!-- Zanzibar Highlights -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <h2 class="section-title">What's Included</h2>
            <p class="section-sub">Six nights of island magic — fully arranged for you.</p>
          </div>
          <div class="why-grid">
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-hotel"></i></div>
              <h3>Boutique Resort</h3>
              <p>6 nights at a handpicked beachfront resort with ocean views.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-mosque"></i></div>
              <h3>Stone Town Tour</h3>
              <p>Guided walking tour of the UNESCO-listed historic Stone Town.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-leaf"></i></div>
              <h3>Spice Plantation</h3>
              <p>Half-day spice farm tour — taste cloves, vanilla and cinnamon.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-ship"></i></div>
              <h3>Dhow Sunset</h3>
              <p>Traditional dhow cruise with fresh seafood dinner on the water.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-fish"></i></div>
              <h3>Snorkeling Trip</h3>
              <p>Boat trip to Mnemba Atoll — one of Africa's best snorkel spots.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-plane"></i></div>
              <h3>Flights Included</h3>
              <p>Return Nairobi–Zanzibar flights included in the package price.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section" id="quote">
        <h2>Discover Zanzibar</h2>
        <p>Book your island escape today.</p>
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
