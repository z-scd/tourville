<?php
include 'includes/db.php';
include 'includes/functions.php';
$page = 'index';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<head>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Ephesis&family=Inter:wght@300;400;500;600;700&display=swap');

    :root {
      --primary-blue: #1e3a8a;
      --accent-gold: #f59e0b;
      --neutral-light: #f8fafc;
      --neutral-dark: #0f172a;
      --overlay-dark: rgba(0, 0, 0, 0.4);
      --white-alpha: rgba(255, 255, 255, 0.95);
    }

    body {
      font-family: 'Inter', sans-serif;
    }

    /* Custom overrides for Bootstrap */
    .bg-primary-blue {
      background-color: var(--primary-blue) !important;
    }

    .text-accent-gold {
      color: var(--accent-gold) !important;
    }

    .btn-gold {
      background-color: var(--accent-gold);
      border-color: var(--accent-gold);
    }

    .btn-gold:hover {
      background-color: #d97706;
      border-color: #d97706;
    }

    /* Video Background */
    .video-container {
      position: relative;
      min-height: 100vh;
      overflow: hidden;
    }

    .video-background {
      position: absolute;
      top: 50%;
      left: 50%;
      min-width: 100%;
      min-height: 100%;
      transform: translate(-50%, -50%);
      z-index: -2;
    }

    .video-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--overlay-dark);
      z-index: -1;
    }

    .hero-content {
      background: var(--white-alpha);
      border-radius: 1rem;
      padding: 3rem;
    }

    .hero-title {
      font-family: 'Ephesis', cursive;
      font-size: 4rem;
      color: var(--primary-blue);
    }

    /* About Section */
    .about-section {
      background: url('https://images.unsplash.com/photo-1434725039720-aaad6dd32dfe?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjF8fGxhbmRzY2FwZXxlbnwwfHwwfHx8MA%3D%3D') no-repeat center center / cover;
      position: relative;
      color: white;
    }

    .about-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--overlay-dark);
    }

    .about-content {
      position: relative;
      z-index: 1;
    }

    /* Testimonials */
    .testimonial-card {
      background: white;
      border-radius: 1rem;
      padding: 1.5rem;
      text-align: center;
    }

    .testimonial-img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      margin-bottom: 1rem;
    }

    .star {
      color: #d1d5db;
    }

    .star-active {
      color: var(--accent-gold);
    }
  </style>
</head>

<!-- Hero Section with Video Background -->
<section class="video-container d-flex align-items-center justify-content-center">
  <video class="video-background" loop muted autoplay playsinline>
    <source src="videos/Dubrovnik.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
  <div class="video-overlay"></div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 hero-content">
        <h1 class="hero-title text-center mb-4">Welcome To Tourville</h1>
        <figure class="text-center mb-4">
          <blockquote class="blockquote">
            <p>The world is a book and those who do not travel read only one page.</p>
          </blockquote>
          <figcaption class="blockquote-footer">
            Saint Augustine
          </figcaption>
        </figure>
        <form action="search.php" method="post" class="input-group mb-3">
          <input type="text" name="search" class="form-control" placeholder="Where to next? Search destinations, agencies..." aria-label="Search">
          <button class="btn btn-gold" type="submit" name="submit" aria-label="Search">
            <i class="fas fa-search"></i> Explore
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Top Agencies Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5" style="color: var(--primary-blue);">Top Agencies</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">

      <?php
      $stmt = $pdo->prepare('SELECT agency_id, avg(rating) AS avg_rate FROM reviews WHERE review_status = :review_status GROUP BY agency_id ORDER BY avg(rating) DESC LIMIT 9');
      $stmt->execute([':review_status' => 'published']);
      $top_agencies = [];
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $top_agencies[] = $row;
      }

      if (empty($top_agencies)) {
        echo '<div class="col text-center"><h2>No Agency Found</h2></div>';
      } else {
        foreach ($top_agencies as $top_agency) {
          $agency = readAgency($top_agency['agency_id']);
      ?>

          <div class="col">
            <div class="card h-100 shadow">
              <a href="agency.php?agency_id=<?php echo $top_agency['agency_id']; ?>">
                <img src="images/<?php echo $agency['logo_image']; ?>" class="card-img-top" alt="<?php echo $agency['agency_name']; ?> logo" style="height: 200px; object-fit: cover;">
              </a>
              <div class="card-body">
                <p class="card-text text-muted"><i class="fas fa-map-marker-alt me-2"></i><?php echo $agency['agency_address']; ?></p>
                <h5 class="card-title"><a href="agency.php?agency_id=<?php echo $top_agency['agency_id']; ?>" class="text-decoration-none"><?php echo $agency['agency_name']; ?></a></h5>
                <div class="d-flex align-items-center mb-3">
                  <span class="me-2 fw-bold"><?php echo number_format((float)$top_agency['avg_rate'], 1, '.', ''); ?></span>
                  <div>
                    <?php
                    $starActive = round($top_agency['avg_rate'], 0, PHP_ROUND_HALF_DOWN);
                    $starInactive = 5 - round($top_agency['avg_rate'], 0, PHP_ROUND_HALF_UP);
                    $starHalf = 5 - ($starActive + $starInactive);

                    for ($i = 0; $i < $starActive; $i++) {
                      echo '<i class="fas fa-star star-active me-1"></i>';
                    }
                    for ($i = 0; $i < $starHalf; $i++) {
                      echo '<i class="fas fa-star-half-alt star-active me-1"></i>';
                    }
                    for ($i = 0; $i < $starInactive; $i++) {
                      echo '<i class="far fa-star me-1"></i>';
                    }
                    ?>
                  </div>
                </div>
                <p class="card-text"><i class="fas fa-envelope me-2"></i><?php echo $agency['agency_email']; ?></p>
              </div>
            </div>
          </div>

      <?php
        }
      }
      ?>

    </div>
  </div>
</section>

<!-- About Section -->
<section class="about-section py-5 text-white">
  <div class="about-overlay"></div>
  <div class="container about-content">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h2 class="text-center mb-4" style="font-family: 'Ephesis', cursive; font-size: 3rem;">About Tourville</h2>
        <p class="lead text-center">
          At Tourville, we believe travel transforms lives. Our mission is to connect you with the world's most inspiring destinations through trusted agencies, curated experiences, and a passion for exploration. Whether you're seeking adventure, culture, or relaxation, we're here to make your journey unforgettable.
        </p>
        <div class="text-center mt-4">
          <a href="about.php" class="btn btn-gold btn-lg"><i class="fas fa-globe me-2"></i>Discover Our Story</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5" style="color: var(--primary-blue);">What Our Travelers Say</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <!-- Testimonial 1 -->
      <div class="col">
        <div class="testimonial-card shadow">
          <img src="https://images.unsplash.com/photo-1496345875659-11f7dd282d1d?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fHJhbmRvbSUyMHBlcnNvbnxlbnwwfHwwfHx8MA%3D%3D" class="testimonial-img mx-auto d-block" alt="John Doe">
          <h5 class="mt-3">John Doe</h5>
          <div class="mb-2">
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
          </div>
          <p class="text-muted">"Tourville made my dream vacation a reality! The agencies they recommended were top-notch."</p>
        </div>
      </div>
      <!-- Testimonial 2 -->
      <div class="col">
        <div class="testimonial-card shadow">
          <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8cmFuZG9tJTIwcGVyc29ufGVufDB8fDB8fHww" class="testimonial-img mx-auto d-block" alt="Jane Smith">
          <h5 class="mt-3">Jane Smith</h5>
          <div class="mb-2">
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star-half-alt star-active"></i>
          </div>
          <p class="text-muted">"Excellent platform with great search features. Found the perfect tour in minutes!"</p>
        </div>
      </div>
      <!-- Testimonial 3 -->
      <div class="col">
        <div class="testimonial-card shadow">
          <img src="https://images.unsplash.com/photo-1463453091185-61582044d556?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fHJhbmRvbSUyMHBlcnNvbnxlbnwwfHwwfHx8MA%3D%3D" class="testimonial-img mx-auto d-block" alt="Alex Martinez">
          <h5 class="mt-3">Alex Martinez</h5>
          <div class="mb-2">
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
            <i class="fas fa-star star-active"></i>
          </div>
          <p class="text-muted">"Highly recommend Tourville for anyone planning a trip. The reviews and ratings are spot on."</p>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="footer bg-dark text-white text-center py-3">
  <p>tourism@tourville &copy;2025</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<?php
include 'layouts/footer.php';
?>