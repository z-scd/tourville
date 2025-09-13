<?php
include 'includes/db.php';
$page = 'agencies';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<head>
  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #3498db;
      --accent-color: #e74c3c;
      --success-color: #27ae60;
      --warning-color: #f39c12;
      --light-bg: #f8f9fa;
      --dark-text: #2c3e50;
      --light-text: #7f8c8d;
      --shadow-light: 0 2px 10px rgba(0, 0, 0, 0.08);
      --shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.15);
      --border-radius: 12px;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .hero-section {
      background: linear-gradient(135deg, rgba(44, 62, 80, 0.9), rgba(52, 152, 219, 0.8)),
        url("images/view/agency.jpg");
      background-attachment: fixed;
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center center;
      min-height: 60vh;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, rgba(0, 0, 0, 0.1) 25%, transparent 25%),
        linear-gradient(-45deg, rgba(0, 0, 0, 0.1) 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, rgba(0, 0, 0, 0.1) 75%),
        linear-gradient(-45deg, transparent 75%, rgba(0, 0, 0, 0.1) 75%);
      background-size: 30px 30px;
      background-position: 0 0, 0 15px, 15px -15px, -15px 0px;
      opacity: 0.3;
    }

    .hero-content {
      position: relative;
      z-index: 2;
    }

    .hero-title {
      font-size: 3.5rem;
      font-weight: 700;
      color: white;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
      margin-bottom: 1.5rem;
      line-height: 1.2;
    }

    .hero-subtitle {
      font-size: 1.25rem;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 2rem;
      font-weight: 300;
    }

    .search-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: var(--border-radius);
      padding: 2rem;
      box-shadow: var(--shadow-light);
      max-width: 600px;
      margin: 0 auto;
    }

    .search-input-group {
      position: relative;
      display: flex;
      gap: 1rem;
      align-items: stretch;
    }

    .search-input {
      flex: 1;
      border: 2px solid #e9ecef;
      border-radius: var(--border-radius);
      padding: 1rem 1.5rem;
      font-size: 1.1rem;
      transition: var(--transition);
      background: white;
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .search-input:focus {
      outline: none;
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
      transform: translateY(-1px);
    }

    .search-btn {
      background: linear-gradient(135deg, var(--success-color), #2ecc71);
      color: white;
      border: none;
      border-radius: var(--border-radius);
      padding: 1rem 2rem;
      font-size: 1.1rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: var(--shadow-light);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .search-btn:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-hover);
      background: linear-gradient(135deg, #2ecc71, var(--success-color));
    }

    .agencies-container {
      padding: 4rem 0;
      background: var(--light-bg);
    }

    .section-title {
      text-align: center;
      margin-bottom: 3rem;
    }

    .section-title h2 {
      font-size: 2.5rem;
      color: var(--dark-text);
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .section-title p {
      font-size: 1.1rem;
      color: var(--light-text);
      max-width: 600px;
      margin: 0 auto;
    }

    .agency-card {
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow-light);
      margin-bottom: 2rem;
      overflow: hidden;
      transition: var(--transition);
      border: 1px solid rgba(0, 0, 0, 0.05);
      height: 100%;
    }

    .agency-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-hover);
    }

    .agency-image-container {
      position: relative;
      overflow: hidden;
      height: 200px;
    }

    .agency-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: var(--transition);
    }

    .agency-card:hover .agency-image {
      transform: scale(1.05);
    }

    .agency-content {
      padding: 1.5rem;
    }

    .agency-name {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--dark-text);
      margin-bottom: 0.75rem;
      line-height: 1.3;
    }

    .rating-container {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 1rem;
    }

    .rating-score {
      font-size: 1rem;
      font-weight: 600;
      color: var(--warning-color);
      background: rgba(243, 156, 18, 0.1);
      padding: 0.25rem 0.5rem;
      border-radius: 6px;
    }

    .stars-container {
      display: flex;
      gap: 2px;
    }

    .star-active {
      color: var(--warning-color);
      font-size: 0.9rem;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
    }

    .star-half {
      color: var(--warning-color);
      font-size: 0.9rem;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
    }

    .star-inactive {
      color: #e9ecef;
      font-size: 0.9rem;
    }

    .agency-address {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
      color: var(--light-text);
      font-size: 0.95rem;
      margin-bottom: 1.5rem;
      line-height: 1.5;
    }

    .address-icon {
      color: var(--accent-color);
      margin-top: 0.1rem;
      flex-shrink: 0;
    }

    .view-details-btn {
      background: linear-gradient(135deg, var(--secondary-color), #3498db);
      color: white;
      text-decoration: none;
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 600;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      box-shadow: var(--shadow-light);
      border: none;
    }

    .view-details-btn:hover {
      color: white;
      text-decoration: none;
      transform: translateY(-1px);
      box-shadow: var(--shadow-hover);
      background: linear-gradient(135deg, #3498db, var(--secondary-color));
    }

    .no-agencies {
      text-align: center;
      padding: 4rem 2rem;
      background: white;
      border-radius: var(--border-radius);
      margin: 2rem auto;
      max-width: 600px;
      box-shadow: var(--shadow-light);
    }

    .no-agencies h2 {
      color: var(--light-text);
      font-size: 2rem;
      font-weight: 300;
      margin-bottom: 1rem;
    }

    .no-agencies p {
      color: var(--light-text);
      font-size: 1.1rem;
    }

    .footer {
      background: linear-gradient(135deg, var(--primary-color), #34495e);
      color: rgba(255, 255, 255, 0.8);
      text-align: center;
      padding: 2rem 0;
      margin-top: 4rem;
    }

    .footer h6 {
      font-size: 1rem;
      font-weight: 400;
      margin: 0;
      letter-spacing: 0.5px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .hero-title {
        font-size: 2.5rem;
      }

      .search-container {
        margin: 0 1rem;
        padding: 1.5rem;
      }

      .search-input-group {
        flex-direction: column;
      }

      .agencies-container {
        padding: 2rem 0;
      }

      .section-title h2 {
        font-size: 2rem;
      }

      .agency-content {
        padding: 1rem;
      }
    }

    @media (max-width: 576px) {
      .hero-title {
        font-size: 2rem;
      }

      .hero-subtitle {
        font-size: 1.1rem;
      }

      .search-container {
        margin: 0 0.5rem;
        padding: 1rem;
      }
    }

    /* Loading animation for images */
    .agency-image {
      background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
      background-size: 200% 100%;
      animation: loading 1.5s infinite;
    }

    @keyframes loading {
      0% {
        background-position: 200% 0;
      }

      100% {
        background-position: -200% 0;
      }
    }

    .agency-image[src] {
      animation: none;
      background: none;
    }
  </style>
</head>

<div class="hero-section">
  <div class="container hero-content">
    <div class="text-center">
      <h1 class="hero-title">Discover Amazing Agencies</h1>
      <p class="hero-subtitle">Find the perfect travel agency for your next adventure</p>

      <div class="search-container">
        <form action="search.php" method="post">
          <div class="search-input-group">
            <input type="text" name="search" placeholder="Search agencies by name or location..." class="search-input" autocomplete="off">
            <button class="search-btn" type="submit" name="submit">
              <i class="fas fa-search"></i>
              Search
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
//Agency Read Query ... approved agency
$stmt = $pdo->prepare('SELECT * FROM agencies WHERE agency_status = :agency_status ORDER BY agency_name');
$stmt->execute([':agency_status' => 'approved']);
$agencies = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $agencies[] = $row;
}

if (empty($agencies)) {
?>
  <div class="container">
    <div class="no-agencies">
      <h2><i class="fas fa-search mb-3" style="font-size: 3rem; color: #bdc3c7;"></i></h2>
      <h2>No Agencies Found</h2>
      <p>We're currently updating our agency listings. Please check back soon for exciting travel opportunities!</p>
    </div>
  </div>
<?php
} else {
?>

  <div class="agencies-container">
    <div class="container">
      <div class="section-title">
        <h2>Featured Travel Agencies</h2>
        <p>Explore our carefully curated selection of trusted travel partners</p>
      </div>

      <div class="row">
        <?php
        foreach ($agencies as $agency) {
        ?>
          <div class="col-lg-6 col-md-12 mb-4">
            <div class="agency-card">
              <div class="agency-image-container">
                <a href="agency.php?agency_id=<?php echo $agency['agency_id']; ?>">
                  <img src="images/<?php echo $agency['logo_image']; ?>"
                    class="agency-image"
                    alt="<?php echo htmlspecialchars($agency['agency_name']); ?>"
                    loading="lazy">
                </a>
              </div>

              <div class="agency-content">
                <h3 class="agency-name"><?php echo htmlspecialchars($agency['agency_name']); ?></h3>

                <div class="rating-container">
                  <?php
                  //Avg rating
                  $stmt = $pdo->prepare('SELECT avg(rating) AS avg_rate FROM reviews WHERE agency_id = :agency_id AND review_status = :review_status');
                  $stmt->execute([':agency_id' => $agency['agency_id'], ':review_status' => 'published']);
                  $avg_rate = $stmt->fetch(PDO::FETCH_ASSOC);

                  $rating_value = $avg_rate['avg_rate'] ? number_format((float)$avg_rate['avg_rate'], 1, '.', '') : '0.0';
                  ?>
                  <span class="rating-score"><?php echo $rating_value; ?></span>
                  <div class="stars-container">
                    <?php
                    $starActive = round($avg_rate['avg_rate'], 0, PHP_ROUND_HALF_DOWN);
                    $starInactive = 5 - round($avg_rate['avg_rate'], 0, PHP_ROUND_HALF_UP);
                    $starHalf = 5 - ($starActive + $starInactive);

                    for ($i = 0; $i < $starActive; $i++) {
                      echo '<span class="fa fa-star star-active"></span>';
                    }
                    for ($i = 0; $i < $starHalf; $i++) {
                      echo '<span class="fas fa-star-half-alt star-half"></span>';
                    }
                    for ($i = 0; $i < $starInactive; $i++) {
                      echo '<span class="fa fa-star star-inactive"></span>';
                    }
                    ?>
                  </div>
                </div>

                <div class="agency-address">
                  <i class="fas fa-map-marker-alt address-icon"></i>
                  <span><?php echo htmlspecialchars($agency['agency_address']); ?></span>
                </div>

                <a href="agency.php?agency_id=<?php echo $agency['agency_id']; ?>" class="view-details-btn">
                  View Details
                  <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        <?php
        }
        ?>
      </div>
    </div>
  </div>

<?php
}
?>

<footer class="footer">
  <div class="container">
    <h6>tourism@tourville &copy;2025 <?php echo date('Y'); ?></h6>
  </div>
</footer>

<?php
include 'layouts/footer.php';
?>