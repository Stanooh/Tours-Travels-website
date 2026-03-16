<?php 
include("includes/html_a.php");
include("includes/header.php");


?>
 

    <main>
      <section class="page-hero">
        <img
          src="images/tours-section-image-1.webp"
          alt="Safaris"
        />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>Kenya Safaris</h1>
          <p>Experience the untamed beauty of Kenya's world-famous parks.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span><strong>Safaris</strong>
        </div>
      </div>

      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="section-header fade-in">
            <h2 class="section-title">All Safari Packages</h2>
          </div>
          <div class="card-grid">
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/hot-air-balloon.avif"
                  alt="Mara"
                  loading="lazy"
                /><span class="pkg-badge hot">🔥 Best Seller</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Maasai Mara
                </div>
                <h3 class="pkg-title">4-Day Maasai Mara Safari</h3>
                <p class="pkg-desc">Big Five, balloon ride, luxury camp.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 4 Days</span
                  ><span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price">$1,890</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="maasai-mara.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/Amboseli-wildlife.avif"
                  alt="Amboseli"
                  loading="lazy"
                /><span class="pkg-badge new">✨ New</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Amboseli
                </div>
                <h3 class="pkg-title">3-Day Amboseli Adventure</h3>
                <p class="pkg-desc">
                  Kilimanjaro views, elephants, luxury lodge.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 3 Days</span
                  ><span><i class="fas fa-star"></i> 4.7</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price">$1,290</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="amboseli.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>
            <article class="pkg-card fade-in">
              <div class="pkg-img">
                <img
                  src="images/hero-section-image-3.webp"
                  alt="Tsavo"
                  loading="lazy"
                /><span class="pkg-badge limited">🏆 Popular</span>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Tsavo
                </div>
                <h3 class="pkg-title">5-Day Tsavo Explorer</h3>
                <p class="pkg-desc">
                  Red elephants, Mzima Springs, vast wilderness.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 5 Days</span
                  ><span><i class="fas fa-star"></i> 4.8</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price">$1,650</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="contact.php" class="btn btn-outline">Enquire</a>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- Safari Experience Strip -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">🦁 The Safari Experience</span>
            <h2 class="section-title">Everything Included</h2>
            <p class="section-sub">Every package comes fully loaded — no hidden extras.</p>
          </div>
          <div class="why-grid">
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-car-side"></i></div>
              <h3>4×4 Game Drives</h3>
              <p>Custom Land Cruisers with pop-up roofs and charging points.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-utensils"></i></div>
              <h3>All Meals</h3>
              <p>Full board at each lodge — bush breakfasts and sundowner drinks.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-user-tie"></i></div>
              <h3>Expert Guides</h3>
              <p>KWS-certified guides with 10+ years wildlife experience.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-shuttle-van"></i></div>
              <h3>Airport Transfers</h3>
              <p>Comfortable pickup and drop-off from Nairobi included.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-bed"></i></div>
              <h3>Luxury Lodges</h3>
              <p>Carefully selected camps and lodges — inside the park.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-camera"></i></div>
              <h3>Photography Tips</h3>
              <p>Wildlife photography coaching included at no extra cost.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section" id="quote">
        <h2>Can't Decide? Let Us Help!</h2>
        <p>Our experts will craft a personalized safari just for you.</p>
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
