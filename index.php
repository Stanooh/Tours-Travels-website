<?php 
include("includes/html_a.php");
include("includes/header.php");


?>
    <!-- Floating -->

    <main>
      <!-- Hero -->
      <section class="hero">
        <div class="hero-slides">
          <img
            src="images/tours-section-image-1.webp"
            alt="Elephants"
            class="active"
          />
          <img
            src="images/hero-section-image-2.webp"
            alt="Lion"
          />
          <img
            src="images/gallery-section-image-2.webp"
            alt="Beach"
          />
          <img
            src="images/wildlife-section-image-1.webp"
            alt="Coast"
          />
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-inner">
          <span class="hero-badge"
            ><i class="fas fa-star"></i> Award-Winning Safari Company</span
          >
          <h1>
            Discover Africa.<br />Experience the Wild.<br />Travel Without
            Limits.
          </h1>
          <p>
            Private safaris, luxury beach holidays, and curated adventures
            across Kenya and beyond.
          </p>
          <div class="hero-buttons">
            <a href="safaris.php" class="btn btn-primary btn-lg"
              >Book Your Safari <i class="fas fa-arrow-right"></i
            ></a>
            <a href="featured-deals.php" class="btn btn-secondary btn-lg"
              ><i class="fas fa-play-circle"></i> Explore Packages</a
            >
          </div>
          <div class="hero-stats">
            <div>
              <span class="stat-num" data-count="15">0</span>+<br /><span
                class="stat-label"
                >Years Experience</span
              >
            </div>
            <div>
              <span class="stat-num" data-count="5000">0</span>+<br /><span
                class="stat-label"
                >Happy Travelers</span
              >
            </div>
            <div>
              <span class="stat-num" data-count="50">0</span>+<br /><span
                class="stat-label"
                >Destinations</span
              >
            </div>
          </div>
          <form class="search-panel" action="featured-deals.php">
            <select name="dest">
              <option value="">Where to?</option>
              <option>Maasai Mara</option>
              <option>Amboseli</option>
              <option>Diani Beach</option>
              <option>Zanzibar</option>
            </select>
            <input type="date" name="date" />
            <select name="guests">
              <option>2 Guests</option>
              <option>1 Guest</option>
              <option>3 Guests</option>
              <option>4+</option>
            </select>
            <button type="submit" class="search-btn">
              <i class="fas fa-search"></i> Search
            </button>
          </form>
        </div>
        <div class="scroll-hint">
          <span>Scroll to explore</span><i class="fas fa-chevron-down"></i>
        </div>
      </section>

      <!-- Destinations -->
      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">🌍 Destinations</span>
            <h2 class="section-title">Explore Our Destinations</h2>
          </div>
          <div class="dest-grid fade-in">
            <a href="maasai-mara.php" class="dest-card span2c span2r">
              <img src="images/migration.avif" alt="Mara" loading="lazy" />
              <div class="dest-info">
                <h3>Maasai Mara</h3>
                <p class="dest-pkg-count">(1) Package</p>
              </div>
            </a>
            <a href="amboseli.php" class="dest-card">
              <img src="images/A herd of elephants walking in Amboseli National Park with Mount Kilimanjaro in the background.avif" alt="Amboseli" loading="lazy" />
              <div class="dest-info">
                <h3>Amboseli</h3>
                <p class="dest-pkg-count">(1) Package</p>
              </div>
            </a>
            <a href="diani.php" class="dest-card">
              <img src="images/Pristine white sand and turquoise waters of Diani Beach in Kenya.avif" alt="Diani" loading="lazy" />
              <div class="dest-info">
                <h3>Diani/Ukunda</h3>
                <p class="dest-pkg-count">(1) Package</p>
              </div>
            </a>
            <a href="zanzibar.php" class="dest-card span2r">
              <img src="images/spice-island.avif" alt="spice-island" loading="lazy" />
              <div class="dest-info">
                <h3>Zanzibar</h3>
                <p class="dest-pkg-count">(1) Package</p>
              </div>
            </a>
            <a href="international-tours.php#tanzania" class="dest-card">
              <img src="images/serengeti-plains.avif" alt="Serengeti plains" loading="lazy" />
              <div class="dest-info">
                <h3>Serengeti</h3>
                <p class="dest-pkg-count">(3) Packages</p>
              </div>
            </a>
            <a href="international-tours.php#dubai" class="dest-card">
              <img src="images/Dubai.avif" alt="Dubai" loading="lazy" />
              <div class="dest-info">
                <h3>Dubai</h3>
                <p class="dest-pkg-count">(2) Packages</p>
              </div>
            </a>
            <a href="beach-holidays.php" class="dest-card">
              <img src="images/Watamu.webp" alt="Watamu" loading="lazy" />
              <div class="dest-info">
                <h3>Malindi/Watamu</h3>
                <p class="dest-pkg-count">(3) Packages</p>
              </div>
            </a>
            <a href="international-tours.php#egypt" class="dest-card">
              <img src="images/Nile%20Cruise%20&%20Cairo.avif" alt="Egypt" loading="lazy" />
              <div class="dest-info">
                <h3>Egypt</h3>
                <p class="dest-pkg-count">(2) Packages</p>
              </div>
            </a>
          </div>
          <div class="section-cta fade-in">
            <a href="viewall.php" class="btn btn-outline btn-lg">View All Destinations <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </section>

      <!-- About Us Teaser -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="about-intro fade-in">
            <img
              src="images/about-us-hero.jpg"
              alt="Wilder Africa team on safari"
              loading="lazy"
            />
            <div class="about-text">
              <span class="section-badge" style="margin-bottom:12px;display:inline-block">🌿 Our Story</span>
              <h2>Born from a Love of the Wild</h2>
              <p>
                Founded in 2009 by Kenyan safari enthusiasts, Wilder Africa has grown into
                East Africa's most trusted luxury travel operator. We believe travel should
                be <strong>transformative</strong> — connecting guests with nature, culture,
                and community.
              </p>
              <p>
                15+ years of experience, 5,000+ happy travelers, and a 4.9-star rating across
                every major platform. Every trip we craft is guided by passion, integrity,
                and a deep respect for the land.
              </p>
              <div class="pkg-features" style="border:none;padding:0;margin:20px 0 28px">
                <span><i class="fas fa-calendar-alt"></i> Est. 2009</span>
                <span><i class="fas fa-users"></i> 5,000+ Travelers</span>
                <span><i class="fas fa-star"></i> 4.9 Rating</span>
                <span><i class="fas fa-leaf"></i> Eco-Certified</span>
              </div>
              <a href="about.php" class="btn btn-primary">
                Discover Our Journey <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- Why Us -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">💎 Why Wilder Africa</span>
            <h2 class="section-title">Why Travel With Us</h2>
          </div>
          <div class="why-grid">
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-user-tie"></i></div>
              <h3>Expert Guides</h3>
              <p>Certified wildlife specialists and cultural experts.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-pen-ruler"></i></div>
              <h3>Custom Trips</h3>
              <p>Every trip tailor-made to your preferences.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-shield-alt"></i></div>
              <h3>Best Price</h3>
              <p>Transparent pricing, no hidden fees.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-headset"></i></div>
              <h3>24/7 Support</h3>
              <p>Round-the-clock assistance always.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-leaf"></i></div>
              <h3>Eco Tourism</h3>
              <p>Supporting conservation and communities.</p>
            </div>
            <div class="why-card fade-in">
              <div class="why-icon"><i class="fas fa-car"></i></div>
              <h3>Premium Fleet</h3>
              <p>Modern 4×4 vehicles with WiFi.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Featured Packages -->
      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">✨ Handpicked Experiences</span>
            <h2 class="section-title">Featured Packages</h2>
            <p class="section-sub">
              Curated adventures for the discerning traveler
            </p>
          </div>
          <div class="filters fade-in">
            <button class="filter-btn active" data-filter="safari">Safaris</button>
            <button class="filter-btn" data-filter="beach">Beach</button>
            <button class="filter-btn" data-filter="combo">Combo</button>
          </div>
          <div class="card-grid">
            <article class="pkg-card fade-in" data-cat="safari" data-href="maasai-mara.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/Maasai-mara.avif"
                  alt="Mara"
                  loading="lazy"
                /><span class="pkg-badge hot">🔥 Best Seller</span
                ><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Maasai Mara, Kenya
                </div>
                <h3 class="pkg-title">4-Day Maasai Mara Safari</h3>
                <p class="pkg-desc">
                  Big Five, hot air balloon, luxury tented camp.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 4 Days</span
                  ><span><i class="fas fa-users"></i> Max 6</span
                  ><span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span
                    ><span class="pkg-price">$1,890</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>

            <article class="pkg-card fade-in" data-cat="beach" data-href="diani.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/Pristine white sand and turquoise waters of Diani Beach in Kenya.avif"
                  alt="Diani"
                  loading="lazy"
                /><span class="pkg-badge beach">🌊 Beach Escape</span
                ><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Diani Beach, Kenya
                </div>
                <h3 class="pkg-title">5-Day Diani Beach Retreat</h3>
                <p class="pkg-desc">
                  All-inclusive resort, snorkeling, turtle conservation.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 5 Days</span
                  ><span><i class="fas fa-users"></i> Max 8</span
                  ><span><i class="fas fa-star"></i> 4.8</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span
                    ><span class="pkg-price">$1,450</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>

            <article class="pkg-card fade-in" data-cat="combo" data-href="international-tours.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/hero-section-image-3.webp"
                  alt="Tanzania"
                  loading="lazy"
                /><span class="pkg-badge limited">🏆 Limited</span
                ><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Kenya & Tanzania
                </div>
                <h3 class="pkg-title">7-Day Kenya & Tanzania</h3>
                <p class="pkg-desc">
                  Mara, Serengeti, Ngorongoro — luxury lodges.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 7 Days</span
                  ><span><i class="fas fa-users"></i> Max 4</span
                  ><span><i class="fas fa-star"></i> 5.0</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span
                    ><span class="pkg-price">$3,450</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>

            <article class="pkg-card fade-in" data-cat="safari" data-href="amboseli.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/A herd of elephants walking in Amboseli National Park with Mount Kilimanjaro in the background.avif"
                  alt="Amboseli"
                  loading="lazy"
                /><span class="pkg-badge new">✨ New</span
                ><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Amboseli, Kenya
                </div>
                <h3 class="pkg-title">3-Day Amboseli Adventure</h3>
                <p class="pkg-desc">
                  Kilimanjaro views, elephant herds, luxury lodge.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 3 Days</span
                  ><span><i class="fas fa-users"></i> Max 6</span
                  ><span><i class="fas fa-star"></i> 4.7</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span
                    ><span class="pkg-price">$1,290</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>

            <article class="pkg-card fade-in" data-cat="beach" data-href="zanzibar.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/zanzibz.avif"
                  alt="Zanzibar"
                  loading="lazy"
                /><span class="pkg-badge beach">🏝️ Island</span
                ><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Zanzibar, Tanzania
                </div>
                <h3 class="pkg-title">6-Day Zanzibar Escape</h3>
                <p class="pkg-desc">
                  Stone Town, spice tours, pristine beaches.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 6 Days</span
                  ><span><i class="fas fa-users"></i> Max 8</span
                  ><span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span
                    ><span class="pkg-price">$1,750</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>

            <article class="pkg-card fade-in" data-cat="combo" data-href="featured-deals.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/mara-diani.avif"
                  alt="mara-diani combo"
                  loading="lazy"
                /><span class="pkg-badge value">🎯 Best Value</span
                ><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Mara + Diani
                </div>
                <h3 class="pkg-title">10-Day Safari & Beach Combo</h3>
                <p class="pkg-desc">
                  Wildlife and white sand — best of both worlds.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 10 Days</span
                  ><span><i class="fas fa-users"></i> Max 6</span
                  ><span><i class="fas fa-star"></i> 5.0</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span
                    ><span class="pkg-price">$4,290</span
                    ><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>

            <article class="pkg-card fade-in" data-cat="safari" data-href="featured-deals.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/wildlife-section-image-1.webp"
                  alt="Tsavo East"
                  loading="lazy"
                /><span class="pkg-badge new">✨ Added</span><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Tsavo East, Kenya
                </div>
                <h3 class="pkg-title">3-Day Tsavo Red Elephant Safari</h3>
                <p class="pkg-desc">
                  Famous red elephants, man-eaters history, luxury lodge.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 3 Days</span><span><i class="fas fa-users"></i> Max 6</span><span><i class="fas fa-star"></i> 4.8</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span><span class="pkg-price">$1,150</span><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>

            <article class="pkg-card fade-in" data-cat="beach" data-href="featured-deals.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/Watamu.webp"
                  alt="Watamu"
                  loading="lazy"
                /><span class="pkg-badge beach">🌊 Coastal</span><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Watamu, Kenya
                </div>
                <h3 class="pkg-title">4-Day Watamu Tropical Retreat</h3>
                <p class="pkg-desc">
                  Marine park snorkeling, pristine beaches, fresh seafood.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 4 Days</span><span><i class="fas fa-users"></i> Max 6</span><span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span><span class="pkg-price">$1,250</span><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>

            <article class="pkg-card fade-in" data-cat="combo" data-href="featured-deals.php" style="cursor:pointer;">
              <div class="pkg-img">
                <img
                  src="images/tsavoandambosseli.avif"
                  alt="Amboseli & Tsavo"
                  loading="lazy"
                /><span class="pkg-badge popular">⭐ Popular</span><button class="pkg-wishlist">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc">
                  <i class="fas fa-map-marker-alt"></i> Amboseli & Tsavo
                </div>
                <h3 class="pkg-title">6-Day Amboseli & Tsavo Combo</h3>
                <p class="pkg-desc">
                  Kilimanjaro views, untamed wilderness, ultimate adventure.
                </p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 6 Days</span><span><i class="fas fa-users"></i> Max 6</span><span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span><span class="pkg-price">$2,100</span><span class="pkg-price-per"> /pp</span>
                  </div>
                </div>
              </div>
            </article>
          </div>
          <div class="section-cta fade-in">
            <a href="viewall.php" class="btn btn-primary btn-lg"
              >View All Destinations <i class="fas fa-arrow-right"></i
            ></a>
          </div>
        </div>
      </section>

      <!-- Testimonials -->
      <section class="section" style="background: var(--cream)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">💬 Reviews</span>
            <h2 class="section-title">What Travelers Say</h2>
          </div>
          <div class="test-track fade-in">
            <div class="test-card">
              <div class="test-head">
                <img
                  src="images/user1.jpg"
                  class="test-avatar"
                  alt="Sarah"
                />
                <div>
                  <div class="test-name">Sarah Mitchell</div>
                  <div class="test-from">New York, USA</div>
                </div>
              </div>
              <div class="test-stars">★★★★★</div>
              <blockquote>
                "The most incredible safari! We saw all the Big Five."
              </blockquote>
              <div class="test-trip">
                <i class="fas fa-map-marker-alt"></i> Maasai Mara Safari
              </div>
            </div>
            <div class="test-card">
              <div class="test-head">
                <img
                  src="images/user2.jpg"
                  class="test-avatar"
                  alt="David"
                />
                <div>
                  <div class="test-name">David Kaufmann</div>
                  <div class="test-from">Berlin, Germany</div>
                </div>
              </div>
              <div class="test-stars">★★★★★</div>
              <blockquote>
                "Diani Beach escape was pure bliss. Everything perfect."
              </blockquote>
              <div class="test-trip">
                <i class="fas fa-map-marker-alt"></i> Diani Beach Retreat
              </div>
            </div>
            <div class="test-card">
              <div class="test-head">
                <img
                  src="images/user3.jpg"
                  class="test-avatar"
                  alt="Anna"
                />
                <div>
                  <div class="test-name">Anna Schmidt</div>
                  <div class="test-from">Munich, Germany</div>
                </div>
              </div>
              <div class="test-stars">★★★★★</div>
              <blockquote>
                "The wildebeest crossing was unforgettable!"
              </blockquote>
              <div class="test-trip">
                <i class="fas fa-map-marker-alt"></i> Great Migration Safari
              </div>
            </div>
            <div class="test-card">
              <div class="test-head">
                <img
                  src="images/user4.jpg"
                  class="test-avatar"
                  alt="James"
                />
                <div>
                  <div class="test-name">James Lee</div>
                  <div class="test-from">London, UK</div>
                </div>
              </div>
              <div class="test-stars">★★★★★</div>
              <blockquote>
                "Perfect honeymoon — safari and beach combo!"
              </blockquote>
              <div class="test-trip">
                <i class="fas fa-map-marker-alt"></i> Safari + Beach
              </div>
            </div>
          </div>
          <div class="accreditations-section fade-in">
            <div class="acc-header">
              <h2>OUR ACCREDITATIONS AND BOOKING SECURITY</h2>
              <div class="acc-divider"></div>
              <p>People who always support and endorse our good work</p>
            </div>
            <div class="acc-logos">
              <!-- Your African Safari -->
              <div class="acc-logo">
                <i
                  class="fas fa-globe-africa"
                  style="color: #4a5d23; font-size: 2.8rem; margin-bottom: 5px"
                ></i>
                <span
                  style="
                    font-size: 0.85rem;
                    font-weight: 700;
                    letter-spacing: 0.5px;
                    color: #333;
                  "
                  >YOUR<span style="color: #d35400">AFRICAN</span>SAFARI</span
                >
              </div>

              <!-- Tourism Regulatory Authority (TRA) -->
              <div
                class="acc-logo"
                style="flex-direction: row; gap: 8px; align-items: center"
              >
                <span
                  style="
                    color: #6a1b9a;
                    font-weight: 900;
                    font-size: 3rem;
                    letter-spacing: -3px;
                    line-height: 1;
                  "
                  >TRA</span
                >
                <div
                  style="
                    display: flex;
                    flex-direction: column;
                    text-align: left;
                  "
                >
                  <span
                    style="
                      color: #1976d2;
                      font-size: 0.65rem;
                      font-weight: 800;
                      text-transform: uppercase;
                      line-height: 1.2;
                    "
                    >Tourism<br />Regulatory<br />Authority</span
                  >
                  <span style="color: #6a1b9a; font-size: 0.6rem"
                    >★ ★ ★ ★ ★</span
                  >
                </div>
              </div>

              <!-- Tripadvisor -->
              <div class="acc-logo">
                <i
                  class="fab fa-tripadvisor"
                  style="font-size: 3rem; color: #34e0a1"
                ></i>
                <span style="font-weight: 700; font-size: 1.2rem"
                  >Tripadvisor</span
                >
              </div>

              <!-- SafariBookings.com -->
              <div class="acc-logo">
                <div
                  style="
                    color: #c0392b;
                    font-size: 1.4rem;
                    font-weight: 300;
                    letter-spacing: -0.5px;
                  "
                >
                  SAFARI<span style="font-weight: 800">BOOKINGS</span
                  ><span style="font-size: 1rem; font-weight: 600">.com</span>
                </div>
                <span
                  style="
                    color: #7f8c8d;
                    font-size: 0.65rem;
                    font-weight: 600;
                    letter-spacing: 0.5px;
                  "
                  >COMPARE TOUR OPERATORS & SAFARI TOURS</span
                >
              </div>

              <!-- KATO Bonded -->
              <div class="acc-logo" style="align-items: flex-start">
                <div style="display: flex; align-items: center; gap: 6px">
                  <i
                    class="fas fa-paw"
                    style="
                      color: #2e8138;
                      font-size: 2.5rem;
                      transform: rotate(-15deg);
                    "
                  ></i>
                  <div
                    style="
                      display: flex;
                      flex-direction: column;
                      line-height: 1;
                      text-align: left;
                    "
                  >
                    <span
                      style="
                        color: #2e8138;
                        font-weight: 900;
                        font-size: 2.2rem;
                        letter-spacing: 2px;
                      "
                      >KATO</span
                    >
                    <span
                      style="
                        font-weight: 800;
                        font-size: 1.1rem;
                        letter-spacing: 5px;
                        color: #333;
                      "
                      >BONDED</span
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="cta-section" id="quote">
        <span class="section-badge" style="color: var(--gold)"
          >🎉 Special Offer</span
        >
        <h2>Ready for Your Next Adventure?</h2>
        <p>Book now and get 15% off your first safari.</p>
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
            >Get Free Quote <i class="fas fa-arrow-right"></i
          ></a>
          <a
            href="https://wa.me/254700000000"
            target="_blank"
            rel="noopener"
            class="btn btn-whatsapp btn-lg"
            ><i class="fab fa-whatsapp"></i> WhatsApp Us</a
          >
        </div>
        <div class="cta-note-wrapper">
          <p class="cta-note">
            <i class="fas fa-clock"></i> Response within 2 hours
          </p>
        </div>
      </section>

      <!-- Blog -->
      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">📝 Blog</span>
            <h2 class="section-title">From Our Blog</h2>
          </div>
          <div class="blog-grid">
            <article class="blog-card fade-in">
              <a href="blog-packing-guide.php" class="blog-thumb"
                ><img
                  src="images/ultimate safari packing guide.avif"
                  alt="Packing"
                  loading="lazy"
                /><span class="blog-cat">Tips</span></a
              >
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Jan 15</span
                  ><span><i class="far fa-clock"></i> 5 min</span>
                </div>
                <h3><a href="blog-packing-guide.php">Ultimate Safari Packing Guide</a></h3>
                <p>Everything you need for your safari…</p>
                <a href="blog-packing-guide.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
            <article class="blog-card fade-in">
              <a href="blog-great-migration.php" class="blog-thumb"
                ><img
                  src="images/migration.avif"
                  alt="Migration"
                  loading="lazy"
                /><span class="blog-cat">Wildlife</span></a
              >
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Jan 10</span
                  ><span><i class="far fa-clock"></i> 8 min</span>
                </div>
                <h3>
                  <a href="blog-great-migration.php">Best Time for the Great Migration</a>
                </h3>
                <p>Month-by-month migration guide…</p>
                <a href="blog-great-migration.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
            <article class="blog-card fade-in">
              <a href="blog-hidden-beaches.php" class="blog-thumb"
                ><img
                  src="images/footer-section-image-2.webp"
                  alt="Beach"
                  loading="lazy"
                /><span class="blog-cat">Destinations</span></a
              >
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Jan 5</span
                  ><span><i class="far fa-clock"></i> 6 min</span>
                </div>
                <h3><a href="blog-hidden-beaches.php">Top 5 Hidden Beach Gems</a></h3>
                <p>Pristine beaches away from crowds…</p>
                <a href="blog-hidden-beaches.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
          </div>
          <div class="section-cta fade-in">
            <a href="blog.php" class="btn btn-outline btn-lg"
              >All Articles <i class="fas fa-arrow-right"></i
            ></a>
          </div>
        </div>
      </section>

      <!-- Newsletter -->
      <section class="newsletter-section">
        <div class="container">
          <div class="nl-inner">
            <div>
              <h2>🌍 Get Exclusive Deals</h2>
              <p>Subscribe for special offers and travel tips.</p>
            </div>
            <form class="nl-form" id="nlForm">
              <input type="email" placeholder="Your email" required /><button
                type="submit"
              >
                Subscribe <i class="fas fa-paper-plane"></i>
              </button>
            </form>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
   
<?php
 include("includes/footer.php");
 include("includes/html_z.php");

?>
