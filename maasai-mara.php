<?php 
include("includes/html_a.php");
include("includes/header.php");


?>
 

    <main>
      <section class="page-hero">
        <img
          src="images/migration.avif"
          alt="Mara"
        />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>Maasai Mara Safari</h1>
          <p>Home of the Great Migration and the Big Five.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span
          ><a href="safaris.php">Safaris</a><span>/</span
          ><strong>Maasai Mara</strong>
        </div>
      </div>

      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="about-intro fade-in">
            <img
              src="images/tours-section-image-1.webp"
              alt="Mara"
              loading="lazy"
            />
            <div class="about-text">
              <h2>4-Day Maasai Mara Safari</h2>
              <p>
                Experience the world's most iconic wildlife destination. Witness
                the Great Wildebeest Migration, spot the Big Five, and take a
                hot air balloon ride at dawn.
              </p>
              <p>
                Stay in luxury tented camps with gourmet dining and expert
                Maasai naturalist guides. Exclusive conservancy access with
                fewer vehicles.
              </p>
              <div
                class="pkg-features"
                style="border: none; padding: 0; margin-top: 20px"
              >
                <span><i class="fas fa-clock"></i> 4 Days / 3 Nights</span
                ><span><i class="fas fa-users"></i> Max 6</span
                ><span><i class="fas fa-star"></i> 4.9</span>
              </div>
              <div style="margin-top: 20px">
                <span class="pkg-price" style="font-size: 2rem">$1,890</span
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
                  >Book This Safari <i class="fas fa-arrow-right"></i></a
                ><a
                  href="https://wa.me/254700000000"
                  target="_blank"
                  rel="noopener"
                  class="btn btn-whatsapp"
                  ><i class="fab fa-whatsapp"></i> Ask a Question</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <h2 class="section-title">What's Included</h2>
          </div>
          <div class="why-grid">
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-bed"></i></div>
              <h3>Luxury Camp</h3>
              <p>3 nights premium tented camp.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-utensils"></i></div>
              <h3>Full Board</h3>
              <p>All meals and beverages.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-binoculars"></i></div>
              <h3>Game Drives</h3>
              <p>Twice daily in 4×4 vehicles.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-wind"></i></div>
              <h3>Balloon Ride</h3>
              <p>Optional sunrise flight.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-shuttle-van"></i></div>
              <h3>Transfers</h3>
              <p>Return from Nairobi included.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-camera"></i></div>
              <h3>Photo Tips</h3>
              <p>Expert photography guidance.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section" id="quote">
        <h2>Ready to Experience the Mara?</h2>
        <p>Limited availability during peak migration season.</p>
        <div class="cta-features">
          <div class="cta-feat">
            <i class="fas fa-check-circle"></i> Free Cancellation
          </div>
          <div class="cta-feat">
            <i class="fas fa-check-circle"></i> Best Price
          </div>
          <div class="cta-feat">
            <i class="fas fa-check-circle"></i> 24/7 Support
          </div>
        </div>
        <div class="cta-buttons">
          <a href="contact.php" class="btn btn-primary btn-lg"
            >Book Now <i class="fas fa-arrow-right"></i></a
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
