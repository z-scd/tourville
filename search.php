<?php
include 'includes/db.php';
include 'includes/functions.php';
include 'layouts/header.php';
include 'layouts/navbar.php';

//Package Search Query..
if (isset($_POST['submit'])) {
    $search = $_POST['search'];

    if (empty($search)) {
        header('Location: index.php');
        return;
    }

    $stmt = $pdo->prepare('SELECT * FROM packages WHERE location LIKE :search OR country LIKE :search AND package_status = :package_status');
    $stmt->execute([
        ':search' => "%" . $search . "%",
        ':package_status' => 'available'
    ]);
    $package_count = $stmt->rowCount();
    $packages = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $packages[] = $row;
    }

    $stmt = $pdo->prepare('SELECT * FROM agencies WHERE agency_address LIKE :search AND agency_status = :agency_status');
    $stmt->execute([
        ':search' => "%" . $search . "%",
        ':agency_status' => 'approved'
    ]);
    $agency_count = $stmt->rowCount();
    $agencies = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $agencies[] = $row;
    }
}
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

        /* Search Hero Section */
        .search-hero {
            background: url('images/package-bg.jpg') no-repeat center center / cover;
            position: relative;
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--overlay-dark), rgba(30, 58, 138, 0.3));
        }

        .search-content {
            background: var(--white-alpha);
            border-radius: 1rem;
            padding: 3rem;
            position: relative;
            z-index: 1;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .search-title {
            font-family: 'Ephesis', cursive;
            font-size: clamp(2.5rem, 6vw, 4rem);
            color: var(--primary-blue);
            position: relative;
        }

        .search-title::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--accent-gold);
            border-radius: 2px;
        }

        /* Package and Agency Cards */
        .package-card,
        .agency-card {
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .package-card:hover,
        .agency-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .package-img,
        .agency-img {
            height: 200px;
            object-fit: cover;
        }

        .status-badge {
            background-color: #e5e7eb;
            color: #374151;
            font-size: 0.85rem;
            padding: 0.25rem 0.5rem;
        }

        .star {
            color: #d1d5db;
        }

        .star-active,
        .star-half {
            color: var(--accent-gold);
        }

        .star-active:hover,
        .star-half:hover {
            color: #d97706;
        }

        /* Testimonials Section */
        .testimonial-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .testimonial-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 1rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #64748b;
            font-size: 1.5rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .search-content {
                padding: 2rem;
                margin: 1rem;
            }

            .search-hero {
                min-height: 50vh;
            }

            .search-title {
                font-size: clamp(2rem, 5vw, 3rem);
            }

            .package-card,
            .agency-card {
                flex-direction: column;
            }

            .package-img,
            .agency-img {
                height: 180px;
            }
        }
    </style>
</head>

<!-- Search Hero Section -->
<section class="search-hero">
    <div class="search-overlay"></div>
    <div class="container search-content">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="search-title mb-4">Search Results</h1>
                <form action="search.php" method="post" class="input-group mb-3">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Search destinations, agencies..." aria-label="Search">
                    <button class="btn btn-gold" type="submit" name="submit" aria-label="Search">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section class="py-5 bg-light">
    <div class="container">
        <?php if (empty($packages)) { ?>
            <div class="empty-state">
                <h2>No Package Found</h2>
            </div>
        <?php } else { ?>
            <h2 class="text-center mb-4" style="color: var(--primary-blue);">Packages Found: <?php echo $package_count; ?></h2>
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <?php foreach ($packages as $package) {
                    $place_img = getSingleImage($package['package_id']);
                ?>
                    <div class="col">
                        <div class="package-card card h-100 shadow">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <a href="package.php?package_id=<?php echo $package['package_id']; ?>">
                                        <img src="images/packages/<?php echo htmlspecialchars($place_img); ?>" class="package-img card-img" alt="<?php echo htmlspecialchars($package['package_name']); ?>">
                                    </a>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <?php echo htmlspecialchars($package['package_name']); ?>
                                            <?php
                                            $date = readPackageDates($package['package_id']);
                                            if (!empty($date) && $date['status'] == 'booking off') {
                                                echo '<span class="badge status-badge ms-2">' . ucwords($date['status']) . '</span>';
                                            }
                                            ?>
                                        </h4>
                                        <p class="text-muted"><i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($package['location'] . ', ' . $package['country']); ?></p>
                                        <p class="text-muted"><i class="far fa-clock me-2"></i><?php echo htmlspecialchars($package['num_days'] . ' days ' . $package['num_nights'] . ' nights'); ?></p>
                                        <p class="text-muted mb-3" style="font-size: 0.9rem;"><?php echo htmlspecialchars(substr($package['place_details'], 0, 40)); ?>...</p>
                                        <hr>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">BDT <?php echo htmlspecialchars($package['budget_price']); ?> /-</h5>
                                            <a href="package.php?package_id=<?php echo $package['package_id']; ?>" class="btn btn-gold">View <i class="fas fa-angle-right ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>

<!-- Agencies Section -->
<section class="py-5">
    <div class="container">
        <?php if (empty($agencies)) { ?>
            <div class="empty-state">
                <h2>No Agency Found</h2>
            </div>
        <?php } else { ?>
            <h2 class="text-center mb-4" style="color: var(--primary-blue);">Agencies Found: <?php echo $agency_count; ?></h2>
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <?php foreach ($agencies as $agency) { ?>
                    <div class="col">
                        <div class="agency-card card h-100 shadow">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <a href="agency.php?agency_id=<?php echo $agency['agency_id']; ?>">
                                        <img src="images/<?php echo htmlspecialchars($agency['logo_image']); ?>" class="agency-img card-img" alt="<?php echo htmlspecialchars($agency['agency_name']); ?>">
                                    </a>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($agency['agency_name']); ?></h5>
                                        <?php
                                        $stmt = $pdo->prepare('SELECT avg(rating) AS avg_rate FROM reviews WHERE agency_id = :agency_id AND review_status = :review_status');
                                        $stmt->execute([':agency_id' => $agency['agency_id'], ':review_status' => 'published']);
                                        $avg_rate = $stmt->fetch(PDO::FETCH_ASSOC);
                                        ?>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="me-2 fw-bold"><?php echo number_format((float)$avg_rate['avg_rate'], 1, '.', ''); ?></span>
                                            <div>
                                                <?php
                                                $starActive = round($avg_rate['avg_rate'], 0, PHP_ROUND_HALF_DOWN);
                                                $starInactive = 5 - round($avg_rate['avg_rate'], 0, PHP_ROUND_HALF_UP);
                                                $starHalf = 5 - ($starActive + $starInactive);

                                                for ($i = 0; $i < $starActive; $i++) {
                                                    echo '<i class="fas fa-star star-active me-1"></i>';
                                                }
                                                for ($i = 0; $i < $starHalf; $i++) {
                                                    echo '<i class="fas fa-star-half-alt star-active me-1"></i>';
                                                }
                                                for ($i = 0; $i < $starInactive; $i++) {
                                                    echo '<i class="far fa-star star me-1"></i>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <p class="text-muted"><i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($agency['agency_address']); ?></p>
                                        <a href="agency.php?agency_id=<?php echo $agency['agency_id']; ?>" class="btn btn-gold">View Details <i class="fas fa-angle-right ms-2"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>

<!-- Testimonials Section -->


<footer class="footer bg-dark text-white text-center py-3">
    <p>tourism@tourville &copy;2020</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<?php
include 'layouts/footer.php';
?>