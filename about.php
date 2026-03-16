<?php 
include("includes/html_a.php");
include("includes/header.php");


?>
 

  <main>
    <section class="page-hero" style="background: url('images/about-us-hero.jpg') center/cover no-repeat; z-index: 0;">
      <div class="hero-overlay"></div>
      <div class="page-hero-content">
        <h1>About Wilder Africa</h1>
        <p>Your trusted partner for African adventures since 2009.</p>
      </div>
    </section>
    <div class="container">
      <div class="breadcrumb">
        <a href="index.php">Home</a><span>/</span><strong>About</strong>
      </div>
    </div>

    <section class="section" style="background: var(--white)">
      <div class="container">
        <div class="about-intro fade-in">
          <img src="images/tours-section-image-1.webp" alt="Story"
            loading="lazy" />
          <div class="about-text">
            <h2>Our Story</h2>
            <p>
              Founded in 2009 by Kenyan safari enthusiasts, we've grown into
              East Africa's most trusted luxury travel operator.
            </p>
            <p>
              We believe travel should be transformative — connecting guests
              with nature, culture, and community. We partner with
              conservancies, eco-lodges, and community projects.
            </p>
            <p>15+ years, 5,000+ happy travelers, 4.9-star rating.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section" style="background: var(--cream)">
      <div class="container">
        <div class="section-header fade-in">
          <h2 class="section-title">Our Values</h2>
        </div>
        <div class="why-grid">
          <div class="why-card fade-in">
            <div class="why-icon"><i class="fas fa-heart"></i></div>
            <h3>Passion</h3>
            <p>We love what we do.</p>
          </div>
          <div class="why-card fade-in">
            <div class="why-icon"><i class="fas fa-handshake"></i></div>
            <h3>Integrity</h3>
            <p>Transparent and honest.</p>
          </div>
          <div class="why-card fade-in">
            <div class="why-icon"><i class="fas fa-leaf"></i></div>
            <h3>Sustainability</h3>
            <p>Protecting wildlife.</p>
          </div>
          <div class="why-card fade-in">
            <div class="why-icon"><i class="fas fa-gem"></i></div>
            <h3>Excellence</h3>
            <p>Only the finest experiences.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section" style="background: var(--white)">
      <div class="container">
        <div class="section-header fade-in">
          <h2 class="section-title">Meet the Team</h2>
        </div>
        <div class="team-grid fade-in">
          <div class="team-card">
            <img src="images/team_john_mwangi.avif" alt="John Mwangi" />
            <h4>John Mwangi</h4>
            <span>Founder & Lead Guide</span>
          </div>
          <div class="team-card">
            <img src="images/team_grace_wanjiku.avif" alt="Grace Wanjiku" />
            <h4>Grace Wanjiku</h4>
            <span>Operations Director</span>
          </div>
          <div class="team-card">
            <img src="images/team_peter_ochieng.avif" alt="Peter Ochieng" />
            <h4>Peter Ochieng</h4>
            <span>Senior Guide</span>
          </div>
          <div class="team-card">
            <img src="images/team_amina_hassan.avif" alt="Amina Hassan" />
            <h4>Amina Hassan</h4>
            <span>Travel Consultant</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Reviews by Source -->
    <section class="section reviews-section" style="background: var(--cream)">
      <div class="container">
        <div class="section-header fade-in">
          <span class="section-badge">💬 Reviews</span>
          <h2 class="section-title">What Travelers Say</h2>
          <p class="section-sub">Verified reviews from our guests across top platforms</p>
        </div>

        <!-- Platform Summary Bar -->
        <div class="review-platform-bar fade-in">
          <div class="rpb-item">
            <i class="fab fa-google rpb-icon google"></i>
            <div>
              <div class="rpb-name">Google</div>
              <div class="rpb-stars">★★★★★ <span>4.9</span> · 320+ reviews</div>
            </div>
          </div>
          <div class="rpb-divider"></div>
          <div class="rpb-item">
            <i class="fa-brands fa-tripadvisor rpb-icon tripadvisor"></i>
            <div>
              <div class="rpb-name">TripAdvisor</div>
              <div class="rpb-stars">★★★★★ <span>5.0</span> · 180+ reviews</div>
            </div>
          </div>
          <div class="rpb-divider"></div>
          <div class="rpb-item">
            <span class="rpb-icon trustpilot-icon">★</span>
            <div>
              <div class="rpb-name">Trustpilot</div>
              <div class="rpb-stars">★★★★★ <span>4.8</span> · 95+ reviews</div>
            </div>
          </div>
        </div>

        <!-- Tab Buttons -->
        <div class="review-tabs fade-in">
          <button class="rev-tab active" data-tab="google">
            <i class="fab fa-google"></i> Google
          </button>
          <button class="rev-tab" data-tab="tripadvisor">
            <i class="fa-brands fa-tripadvisor"></i> TripAdvisor
          </button>
          <button class="rev-tab" data-tab="trustpilot">
            <span class="tp-star-sm">★</span> Trustpilot
          </button>
        </div>

        <!-- Google Reviews -->
        <div class="rev-panel active" id="tab-google">
          <div class="rev-grid">
            <div class="rev-card">
              <div class="rev-source google-badge"><i class="fab fa-google"></i> Google</div>
              <div class="rev-head">
                <img src="images/reviewer-1.jpg" alt="Sarah" />
                <div>
                  <div class="rev-name">Sarah Mitchell</div>
                  <div class="rev-loc">New York, USA</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"The most incredible safari of my life! We saw all of the Big Five within the first two days.
                Absolutely outstanding guiding."</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Maasai Mara Safari</div>
            </div>
            <div class="rev-card">
              <div class="rev-source google-badge"><i class="fab fa-google"></i> Google</div>
              <div class="rev-head">
                <img src="images/reviewer-2.jpg" alt="David" />
                <div>
                  <div class="rev-name">David Kaufmann</div>
                  <div class="rev-loc">Berlin, Germany</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"Diani Beach escape was pure bliss — the resort, the service, everything was perfect. We'll be
                back!"</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Diani Beach Retreat</div>
            </div>
            <div class="rev-card">
              <div class="rev-source google-badge"><i class="fab fa-google"></i> Google</div>
              <div class="rev-head">
                <img src="images/reviewer-3.jpg" alt="Claire" />
                <div>
                  <div class="rev-name">Claire Dubois</div>
                  <div class="rev-loc">Paris, France</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"Wilder Africa made our honeymoon unforgettable. From the balloon safari to the beach — every
                detail was perfect."</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Safari + Beach Combo</div>
            </div>
          </div>
        </div>

        <!-- TripAdvisor Reviews -->
        <div class="rev-panel" id="tab-tripadvisor">
          <div class="rev-grid">
            <div class="rev-card">
              <div class="rev-source ta-badge"><i class="fa-brands fa-tripadvisor"></i> TripAdvisor</div>
              <div class="rev-head">
                <img src="images/reviewer-4.jpg" alt="James" />
                <div>
                  <div class="rev-name">James Lee</div>
                  <div class="rev-loc">London, UK</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"Perfect honeymoon — the safari and beach combo is a dream. Our guide Joseph was incredibly
                knowledgeable."</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Mara + Diani Combo</div>
            </div>
            <div class="rev-card">
              <div class="rev-source ta-badge"><i class="fa-brands fa-tripadvisor"></i> TripAdvisor</div>
              <div class="rev-head">
                <img src="images/reviewer-5.jpg" alt="Anna" />
                <div>
                  <div class="rev-name">Anna Schmidt</div>
                  <div class="rev-loc">Munich, Germany</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"The wildebeest crossing was one of the most breathtaking moments of my life. I can't
                recommend Wilder Africa enough."</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Great Migration Safari</div>
            </div>
            <div class="rev-card">
              <div class="rev-source ta-badge"><i class="fa-brands fa-tripadvisor"></i> TripAdvisor</div>
              <div class="rev-head">
                <img src="images/reviewer-6.jpg" alt="Luca" />
                <div>
                  <div class="rev-name">Luca Rossi</div>
                  <div class="rev-loc">Milan, Italy</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"Absolutely flawless from start to finish. The Zanzibar leg of our trip was paradise —
                turquoise water, fresh seafood, perfect."</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Zanzibar Island Escape</div>
            </div>
          </div>
        </div>

        <!-- Trustpilot Reviews -->
        <div class="rev-panel" id="tab-trustpilot">
          <div class="rev-grid">
            <div class="rev-card">
              <div class="rev-source tp-badge"><span class="tp-star-sm">★</span> Trustpilot</div>
              <div class="rev-head">
                <img src="images/reviewer-7.jpg" alt="Emma" />
                <div>
                  <div class="rev-name">Emma Thompson</div>
                  <div class="rev-loc">Toronto, Canada</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"Booked online and was blown away by the responsiveness of the team. Every question answered
                immediately. The trip exceeded all expectations."</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Amboseli Adventure</div>
            </div>
            <div class="rev-card">
              <div class="rev-source tp-badge"><span class="tp-star-sm">★</span> Trustpilot</div>
              <div class="rev-head">
                <img src="images/reviewer-8.jpg" alt="Mark" />
                <div>
                  <div class="rev-name">Mark Johnson</div>
                  <div class="rev-loc">Sydney, Australia</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"The best travel company I have ever booked with. Completely transparent pricing, no hidden
                fees. Highly trustworthy and professional."</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Kenya & Tanzania</div>
            </div>
            <div class="rev-card">
              <div class="rev-source tp-badge"><span class="tp-star-sm">★</span> Trustpilot</div>
              <div class="rev-head">
                <img src="images/reviewer-9.jpg" alt="Nina" />
                <div>
                  <div class="rev-name">Nina Petersen</div>
                  <div class="rev-loc">Copenhagen, Denmark</div>
                </div>
              </div>
              <div class="rev-stars">★★★★★</div>
              <blockquote>"Five stars across the board. Wilder Africa handled our family group of 8 with care and
                professionalism. The kids are already asking to go back!"</blockquote>
              <div class="rev-trip"><i class="fas fa-map-marker-alt"></i> Family Safari</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-section" id="quote" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('images/wildlife-section-image-1.webp') center/cover no-repeat;">
      <h2 style="color: var(--white); text-shadow: 0 2px 4px rgba(0,0,0,0.5);">Let's Plan Your Adventure</h2>
      <p style="color: rgba(255,255,255,0.9); margin-bottom: 40px; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Our team is ready to create a trip you'll never forget.</p>
      <div class="cta-buttons">
        <a href="contact.php" class="btn btn-primary btn-lg">Contact Us <i class="fas fa-arrow-right"></i></a>
      </div>
    </section>
  </main>

  
<?php
 include("includes/footer.php");
 include("includes/html_z.php");

?>
