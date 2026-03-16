<?php 
include("includes/html_a.php");
include("includes/header.php");


?>
 
    <main>
      <section class="page-hero">
        <img
          src="images/wildlife-section-image-1.webp"
          alt="Deals"
        />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>Featured Deals</h1>
          <p>Incredible savings on our most popular packages.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span
          ><strong>Featured Deals</strong>
        </div>
      </div>

      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">🎉 Limited Time</span>
            <h2 class="section-title">Hot Deals</h2>
            <p class="section-sub">
              Save up to 20% — book before they're gone!
            </p>
          </div>
          <div class="card-grid">
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/Maasai2.avif"
                  alt="Mara Deal"
                  loading="lazy"
                /><span class="pkg-badge hot">🔥 20% OFF</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Maasai Mara
                </div>
                <h3 class="pkg-title">4-Day Mara — Early Bird</h3>
                <p class="pkg-desc">Book before March 31 and save 20%.</p>
                <div class="pkg-foot">
                  <div>
                    <span class="old-price">$1,890</span
                    ><span class="pkg-price">$1,512</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="contact.php" class="btn btn-outline">Book</a>
                </div>
              </div>
            </article>
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/wildlife-section-image-1.webp"
                  alt="Combo"
                  loading="lazy"
                /><span class="pkg-badge value">🎯 Best Value</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Mara + Diani
                </div>
                <h3 class="pkg-title">10-Day Safari & Beach</h3>
                <p class="pkg-desc">15% off combo bookings.</p>
                <div class="pkg-foot">
                  <div>
                    <span class="old-price">$4,290</span
                    ><span class="pkg-price">$3,647</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="contact.php" class="btn btn-outline">Book</a>
                </div>
              </div>
            </article>
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/safari-section-image-2.webp"
                  alt="Diani Deal"
                  loading="lazy"
                /><span class="pkg-badge beach">🌊 15% OFF</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Diani Beach
                </div>
                <h3 class="pkg-title">5-Day Diani — Low Season</h3>
                <p class="pkg-desc">April-June special pricing.</p>
                <div class="pkg-foot">
                  <div>
                    <span class="old-price">$1,450</span
                    ><span class="pkg-price">$1,233</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="contact.php" class="btn btn-outline">Book</a>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- Book With Confidence -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">🔒 Book With Confidence</span>
            <h2 class="section-title">Why Our Deals Are Different</h2>
            <p class="section-sub">No hidden fees. No surprises. Just great travel.</p>
          </div>
          <div class="why-grid">
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-percentage"></i></div>
              <h3>Genuine Savings</h3>
              <p>Discounts applied directly off our standard rack rates — no inflated base prices.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-undo-alt"></i></div>
              <h3>Free Cancellation</h3>
              <p>Cancel up to 14 days before travel for a full refund — no questions asked.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-lock"></i></div>
              <h3>Secure Booking</h3>
              <p>KATO-bonded agency. Your payments are fully protected.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-clock"></i></div>
              <h3>Fast Response</h3>
              <p>Receive your confirmed itinerary within 2 hours of enquiry.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-tag"></i></div>
              <h3>Price Match</h3>
              <p>Found it cheaper? We'll match or beat any like-for-like quote.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-star"></i></div>
              <h3>5-Star Rated</h3>
              <p>Over 500 verified reviews across Google, Tripadvisor and Trustpilot.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section" id="quote">
        <h2>Don't Miss Out!</h2>
        <p>Limited deals — contact us today.</p>
        <div class="cta-buttons">
          <a href="contact.php" class="btn btn-primary btn-lg"
            >Claim Deal <i class="fas fa-arrow-right"></i></a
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
