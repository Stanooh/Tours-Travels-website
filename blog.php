<?php 
include("includes/html_a.php");
include("includes/header.php");


?>

    <main>
      <section class="page-hero">
        <img
          src="images/gallery-section-image-2.webp"
          alt="Blog"
        />
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
          <h1>Travel Blog</h1>
          <p>Stories, tips, and inspiration.</p>
        </div>
      </section>
      <div class="container">
        <div class="breadcrumb">
          <a href="index.php">Home</a><span>/</span><strong>Blog</strong>
        </div>
      </div>

      <section class="section" style="background: var(--white)">
        <div class="container">
          <div class="blog-grid">
            <article class="blog-card fade-in">
              <div class="blog-thumb">
                <img src="images/img1.avif" alt="Packing" loading="lazy" /><span
                  class="blog-cat"
                  >Tips</span
                >
              </div>
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Jan 15, 2025</span
                  ><span><i class="far fa-clock"></i> 5 min</span>
                </div>
                <h3><a href="blog-packing-guide.php">Ultimate Safari Packing Guide</a></h3>
                <p>Everything you need for the perfect African safari.</p>
                <a href="blog-packing-guide.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
            <article class="blog-card fade-in">
              <div class="blog-thumb">
                <img
                  src="images/migration.avif"
                  alt="Migration"
                  loading="lazy"
                /><span class="blog-cat">Wildlife</span>
              </div>
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Jan 10, 2025</span
                  ><span><i class="far fa-clock"></i> 8 min</span>
                </div>
                <h3><a href="blog-great-migration.php">Best Time for the Great Migration</a></h3>
                <p>Month-by-month guide to the wildebeest migration.</p>
                <a href="blog-great-migration.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
            <article class="blog-card fade-in">
              <div class="blog-thumb">
                <img
                  src="images/footer-section-image-2.webp"
                  alt="Beaches"
                  loading="lazy"
                /><span class="blog-cat">Destinations</span>
              </div>
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Jan 5, 2025</span
                  ><span><i class="far fa-clock"></i> 6 min</span>
                </div>
                <h3><a href="blog-hidden-beaches.php">Top 5 Hidden Beach Gems</a></h3>
                <p>Pristine beaches far from tourist crowds.</p>
                <a href="blog-hidden-beaches.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
            <article class="blog-card fade-in">
              <div class="blog-thumb">
                <img
                  src="images/tours-section-image-1.webp"
                  alt="Photo"
                  loading="lazy"
                /><span class="blog-cat">Photography</span>
              </div>
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Dec 20, 2024</span
                  ><span><i class="far fa-clock"></i> 7 min</span>
                </div>
                <h3><a href="blog-photography-tips.php">Safari Photography Tips</a></h3>
                <p>Master wildlife photography with expert tips.</p>
                <a href="blog-photography-tips.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
            <article class="blog-card fade-in">
              <div class="blog-thumb">
                <img
                  src="images/fahm.avif"
                  alt="Family"
                  loading="lazy"
                /><span class="blog-cat">Family</span>
              </div>
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Dec 15, 2024</span
                  ><span><i class="far fa-clock"></i> 6 min</span>
                </div>
                <h3><a href="blog-family-safaris.php">Best Family-Friendly Safaris</a></h3>
                <p>Kid-approved lodges and activities.</p>
                <a href="blog-family-safaris.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
            <article class="blog-card fade-in">
              <div class="blog-thumb">
                <img
                  src="images/honeymoon.avif"
                  alt="Honeymoon"
                  loading="lazy"
                /><span class="blog-cat">Romance</span>
              </div>
              <div class="blog-body">
                <div class="blog-meta">
                  <span><i class="far fa-calendar"></i> Dec 10, 2024</span
                  ><span><i class="far fa-clock"></i> 5 min</span>
                </div>
                <h3><a href="blog-honeymoon-kenya.php">Kenya: Ultimate Honeymoon</a></h3>
                <p>Private lodges, sunset dinners, beachfront villas.</p>
                <a href="blog-honeymoon-kenya.php" class="read-more"
                  >Read More <i class="fas fa-arrow-right"></i
                ></a>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="newsletter-section">
        <div class="container">
          <div class="nl-inner">
            <div>
              <h2>📬 Stay Updated</h2>
              <p>Subscribe for travel stories and deals.</p>
            </div>
            <form class="nl-form" id="nlForm">
              <input type="email" placeholder="Your email" required /><button
                type="submit"
              >
                Subscribe
              </button>
            </form>
          </div>
        </div>
      </section>
    </main>
<?php
 include("includes/footer.php");
 include("includes/html_z.php");

?>
