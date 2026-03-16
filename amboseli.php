
<?php 
include("includes/html_a.php");
include("includes/header.php");


?>
    <main>
      <section class="page-hero">
        <img src="images/img3.avif" alt="Amboseli" />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>Amboseli National Park</h1>
          <p>Elephant herds beneath Africa's tallest peak.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span
          ><a href="safaris.php">Safaris</a><span>/</span
          ><strong>Amboseli</strong>
        </div>
      </div>

      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="about-intro fade-in">
            <img
              src="images/A herd of elephants walking in Amboseli National Park with Mount Kilimanjaro in the background.avif"
              alt="Amboseli"
              loading="lazy"
            />
            <div class="about-text">
              <h2>3-Day Amboseli Adventure</h2>
              <p>
                Large elephant herds crossing dusty plains with snow-capped
                Mount Kilimanjaro as backdrop. This is Africa at its most
                iconic.
              </p>
              <p>
                Luxury lodge overlooking a waterhole, expert-guided game drives,
                and Maasai village visit.
              </p>
              <div style="margin-top: 20px">
                <span class="pkg-price" style="font-size: 2rem">$1,290</span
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
                  >Book Safari <i class="fas fa-arrow-right"></i></a
                ><a
                  href="https://wa.me/254700000000"
                  target="_blank"
                  rel="noopener"
                  class="btn btn-whatsapp"
                  ><i class="fab fa-whatsapp"></i> Ask</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- What's Included -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <h2 class="section-title">What's Included</h2>
            <p class="section-sub">Everything taken care of — you just enjoy the experience.</p>
          </div>
          <div class="why-grid">
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-bed"></i></div>
              <h3>Luxury Lodge</h3>
              <p>2 nights at a premium waterhole-view lodge inside Amboseli.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-utensils"></i></div>
              <h3>All Meals</h3>
              <p>Full board — breakfast, lunch, dinner and sundowner drinks.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-binoculars"></i></div>
              <h3>Game Drives</h3>
              <p>Twice-daily drives in 4×4 with expert naturalist guide.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-shuttle-van"></i></div>
              <h3>Transfers</h3>
              <p>Return road or flight transfers from Nairobi included.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-village"></i></div>
              <h3>Maasai Village</h3>
              <p>Guided cultural visit to an authentic Maasai manyatta.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-mountain"></i></div>
              <h3>Kilimanjaro Views</h3>
              <p>Spectacular dawn views of Africa's highest peak on clear days.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section" id="quote">
        <h2>Book Your Amboseli Safari</h2>
        <p>Limited availability — secure your spot today.</p>
        <div class="cta-buttons">
          <a href="contact.php" class="btn btn-primary btn-lg"
            >Get Quote <i class="fas fa-arrow-right"></i></a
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
