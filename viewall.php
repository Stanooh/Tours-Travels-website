<?php 
include("includes/html_a.php");
include("includes/header.php");
?>

    <main>
      <!-- Page Hero -->
      <section class="page-hero">
        <img
          src="images/tours-section-image-1.webp"
          alt="All Destinations"
        />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>All Destinations &amp; Packages</h1>
          <p>Browse our full collection of handpicked safari, beach, and combo experiences.</p>
        </div>
      </section>

      <!-- Breadcrumb -->
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span><strong>All Destinations</strong>
        </div>
      </div>

      <!-- All Packages -->
      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="section-header fade-in">
            <span class="section-badge">✨ Complete Collection</span>
            <h2 class="section-title">All Packages</h2>
            <p class="section-sub">Filter by type or browse everything we offer</p>
          </div>

          <!-- Filters -->
          <div class="filters fade-in">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="safari">Safaris</button>
            <button class="filter-btn" data-filter="beach">Beach</button>
            <button class="filter-btn" data-filter="combo">Combo</button>
          </div>

          <div class="card-grid">

            <!-- 1. Maasai Mara Safari -->
            <article class="pkg-card fade-in" data-cat="safari" data-href="maasai-mara.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/Maasai-mara.avif" alt="Maasai Mara" loading="lazy" />
                <span class="pkg-badge hot">🔥 Best Seller</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Maasai Mara, Kenya</div>
                <h3 class="pkg-title">4-Day Maasai Mara Safari</h3>
                <p class="pkg-desc">Big Five, hot air balloon, luxury tented camp.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 4 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$1,890</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="maasai-mara.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 2. Amboseli Safari -->
            <article class="pkg-card fade-in" data-cat="safari" data-href="amboseli.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/A herd of elephants walking in Amboseli National Park with Mount Kilimanjaro in the background.avif" alt="Amboseli" loading="lazy" />
                <span class="pkg-badge new">✨ New</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Amboseli, Kenya</div>
                <h3 class="pkg-title">3-Day Amboseli Adventure</h3>
                <p class="pkg-desc">Kilimanjaro views, elephant herds, luxury lodge.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 3 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.7</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$1,290</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="amboseli.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 3. Tsavo Safari -->
            <article class="pkg-card fade-in" data-cat="safari" data-href="safaris.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/wildlife-section-image-1.webp" alt="Tsavo East" loading="lazy" />
                <span class="pkg-badge new">✨ Added</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Tsavo East, Kenya</div>
                <h3 class="pkg-title">3-Day Tsavo Red Elephant Safari</h3>
                <p class="pkg-desc">Famous red elephants, man-eaters history, luxury lodge.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 3 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.8</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$1,150</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="safaris.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 4. Serengeti Safari -->
            <article class="pkg-card fade-in" data-cat="safari" data-href="international-tours.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/serengeti-plains.avif" alt="Serengeti" loading="lazy" />
                <span class="pkg-badge popular">⭐ Popular</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Serengeti, Tanzania</div>
                <h3 class="pkg-title">5-Day Serengeti Expedition</h3>
                <p class="pkg-desc">Endless plains, big cats, world-class lodges.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 5 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$2,350</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="international-tours.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 5. Diani Beach -->
            <article class="pkg-card fade-in" data-cat="beach" data-href="diani.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/Pristine white sand and turquoise waters of Diani Beach in Kenya.avif" alt="Diani" loading="lazy" />
                <span class="pkg-badge beach">🌊 Beach Escape</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Diani Beach, Kenya</div>
                <h3 class="pkg-title">5-Day Diani Beach Retreat</h3>
                <p class="pkg-desc">All-inclusive resort, snorkeling, turtle conservation.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 5 Days</span>
                  <span><i class="fas fa-users"></i> Max 8</span>
                  <span><i class="fas fa-star"></i> 4.8</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$1,450</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="diani.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 6. Zanzibar -->
            <article class="pkg-card fade-in" data-cat="beach" data-href="zanzibar.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/zanzibz.avif" alt="Zanzibar" loading="lazy" />
                <span class="pkg-badge beach">🏝️ Island</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Zanzibar, Tanzania</div>
                <h3 class="pkg-title">6-Day Zanzibar Escape</h3>
                <p class="pkg-desc">Stone Town, spice tours, pristine beaches.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 6 Days</span>
                  <span><i class="fas fa-users"></i> Max 8</span>
                  <span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$1,750</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="zanzibar.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 7. Watamu -->
            <article class="pkg-card fade-in" data-cat="beach" data-href="beach-holidays.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/Watamu.webp" alt="Watamu" loading="lazy" />
                <span class="pkg-badge beach">🌊 Coastal</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Watamu, Kenya</div>
                <h3 class="pkg-title">4-Day Watamu Tropical Retreat</h3>
                <p class="pkg-desc">Marine park snorkeling, pristine beaches, fresh seafood.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 4 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$1,250</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="beach-holidays.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 8. Kenya & Tanzania Combo -->
            <article class="pkg-card fade-in" data-cat="combo" data-href="international-tours.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/hero-section-image-3.webp" alt="Tanzania" loading="lazy" />
                <span class="pkg-badge limited">🏆 Limited</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Kenya &amp; Tanzania</div>
                <h3 class="pkg-title">7-Day Kenya &amp; Tanzania</h3>
                <p class="pkg-desc">Mara, Serengeti, Ngorongoro — luxury lodges.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 7 Days</span>
                  <span><i class="fas fa-users"></i> Max 4</span>
                  <span><i class="fas fa-star"></i> 5.0</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$3,450</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="international-tours.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 9. Mara + Diani Combo -->
            <article class="pkg-card fade-in" data-cat="combo" data-href="contact.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/mara-diani.avif" alt="Mara-Diani combo" loading="lazy" />
                <span class="pkg-badge value">🎯 Best Value</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Mara + Diani</div>
                <h3 class="pkg-title">10-Day Safari &amp; Beach Combo</h3>
                <p class="pkg-desc">Wildlife and white sand — best of both worlds.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 10 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 5.0</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$4,290</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="contact.php" class="btn btn-outline">Enquire</a>
                </div>
              </div>
            </article>

            <!-- 10. Amboseli & Tsavo Combo -->
            <article class="pkg-card fade-in" data-cat="combo" data-href="contact.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/tsavoandambosseli.avif" alt="Amboseli & Tsavo" loading="lazy" />
                <span class="pkg-badge popular">⭐ Popular</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Amboseli &amp; Tsavo</div>
                <h3 class="pkg-title">6-Day Amboseli &amp; Tsavo Combo</h3>
                <p class="pkg-desc">Kilimanjaro views, untamed wilderness, ultimate adventure.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 6 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$2,100</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="contact.php" class="btn btn-outline">Enquire</a>
                </div>
              </div>
            </article>

            <!-- 11. Spice Island (Zanzibar) -->
            <article class="pkg-card fade-in" data-cat="combo" data-href="zanzibar.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/spice-island.avif" alt="Spice Island Zanzibar" loading="lazy" />
                <span class="pkg-badge new">✨ New</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Zanzibar, Tanzania</div>
                <h3 class="pkg-title">8-Day Spice Island Adventure</h3>
                <p class="pkg-desc">Combine safari culture with Indian Ocean paradise.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 8 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.8</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$2,800</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="zanzibar.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 12. Great Migration -->
            <article class="pkg-card fade-in" data-cat="safari" data-href="maasai-mara.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/migration.avif" alt="Great Migration" loading="lazy" />
                <span class="pkg-badge hot">🔥 Seasonal</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Maasai Mara, Kenya</div>
                <h3 class="pkg-title">6-Day Great Migration Safari</h3>
                <p class="pkg-desc">Witness the world's greatest wildlife spectacle up close.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 6 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 5.0</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$2,650</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="maasai-mara.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 13. Samburu Safari -->
            <article class="pkg-card fade-in" data-cat="safari" data-href="safaris.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/gallery-section-image-3.webp" alt="Samburu Safari" loading="lazy" />
                <span class="pkg-badge new">✨ New</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Samburu, Kenya</div>
                <h3 class="pkg-title">3-Day Samburu Special Five</h3>
                <p class="pkg-desc">Discover the unique wildlife north of the equator in rugged terrain.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 3 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.8</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$1,350</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="safaris.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

            <!-- 14. Kenya Mega Safari Combo -->
            <article class="pkg-card fade-in" data-cat="combo" data-href="contact.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/tsavoandambosseli.avif" alt="Kenya Mega Safari" loading="lazy" />
                <span class="pkg-badge popular">⭐ Popular</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Kenya Circuit</div>
                <h3 class="pkg-title">12-Day Kenya Mega Safari</h3>
                <p class="pkg-desc">Mara, Nakuru, Samburu, and Amboseli — the ultimate circuit.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 12 Days</span>
                  <span><i class="fas fa-users"></i> Max 4</span>
                  <span><i class="fas fa-star"></i> 5.0</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$5,100</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="contact.php" class="btn btn-outline">Enquire</a>
                </div>
              </div>
            </article>

            <!-- 15. Mara & Zanzibar Escapade -->
            <article class="pkg-card fade-in" data-cat="combo" data-href="international-tours.php" style="cursor: pointer;">
              <div class="pkg-img">
                <img src="images/spice-island.avif" alt="Mara and Zanzibar" loading="lazy" />
                <span class="pkg-badge value">🎯 Best Value</span>
                <button class="pkg-wishlist"><i class="far fa-heart"></i></button>
              </div>
              <div class="pkg-body">
                <div class="pkg-loc"><i class="fas fa-map-marker-alt"></i> Kenya &amp; Tanzania</div>
                <h3 class="pkg-title">9-Day Mara &amp; Zanzibar</h3>
                <p class="pkg-desc">Thrill of the Mara plains followed by Stone Town and pristine beaches.</p>
                <div class="pkg-features">
                  <span><i class="fas fa-clock"></i> 9 Days</span>
                  <span><i class="fas fa-users"></i> Max 6</span>
                  <span><i class="fas fa-star"></i> 4.9</span>
                </div>
                <div class="pkg-foot">
                  <div>
                    <span class="pkg-price-from">From </span>
                    <span class="pkg-price">$3,850</span>
                    <span class="pkg-price-per"> /pp</span>
                  </div>
                  <a href="international-tours.php" class="btn btn-outline">Details</a>
                </div>
              </div>
            </article>

          </div><!-- /.card-grid -->
        </div>
      </section>

      <!-- CTA -->
      <section class="cta-section" id="quote">
        <span class="section-badge" style="color: var(--gold)">🎉 Ready to Go?</span>
        <h2>Can't Find What You're Looking For?</h2>
        <p>We create fully custom itineraries tailored exactly to you.</p>
        <div class="cta-buttons">
          <a href="contact.php" class="btn btn-primary btn-lg">Get a Custom Quote <i class="fas fa-arrow-right"></i></a>
          <a href="https://wa.me/254700000000" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
      </section>
    </main>

<?php
 include("includes/footer.php");
 include("includes/html_z.php");
?>
