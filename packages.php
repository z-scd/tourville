<?php
include 'includes/db.php';
include 'includes/functions.php';
$page = 'packages';
include 'layouts/header.php';
include 'layouts/navbar.php';

//Pagination
$per_page = 10;
$stmt = $pdo->prepare('SELECT count(*) FROM packages WHERE package_status = :package_status');
$stmt->execute([':package_status' => 'available']);
$package_count = $stmt->fetchColumn();
$package_count = ceil($package_count / $per_page);

if (isset($_GET['page_no'])) {
    $page_no = $_GET['page_no'];
} else {
    $page_no = '';
}
$prev = ' ';
$next = ' ';
if (!empty($page_no)) {
    $prev = $page_no - 1;
    $next = $page_no + 1;
}

if ($page_no === '' || $page_no === 1) {
    $start = 0;
} else {
    $start = ($page_no * $per_page) - $per_page;
}

//Package read Query.. All Packages
$stmt = $pdo->prepare('SELECT * FROM packages WHERE package_status = :package_status ORDER BY package_name LIMIT ' . $start . ', ' . $per_page);
$stmt->execute([':package_status' => 'available']);
$packages = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $packages[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Packages</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: #1a1a1a;
            background: #fafbfc;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 80vh;
            background: linear-gradient(135deg, rgba(17, 24, 39, 0.8), rgba(55, 65, 81, 0.6)),
                url('https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2074&q=80') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin-top: -20px;
        }

        .hero-content {
            max-width: 800px;
            padding: 0 2rem;
        }

        .hero-content h1 {
            font-size: 5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.5rem;
            font-weight: 300;
            opacity: 0.9;
            letter-spacing: 0.5px;
            margin-bottom: 3rem;
        }

        /* Search Section */
        .search-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2rem;
            margin-top: 2rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: center;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-input {
            flex: 1;
            padding: 1rem 1.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 1.125rem;
            font-weight: 400;
            background: white;
            color: #1a1a1a;
            transition: all 0.3s ease;
            outline: none;
        }

        .search-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .search-button {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: 50px;
            font-size: 1.125rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 120px;
            justify-content: center;
        }

        .search-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            margin-top: -150px;
            position: relative;
            z-index: 10;
            background: white;
            border-radius: 24px;
        }

        .packages-section {
            margin-top: 8rem;
            padding: 3rem 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .section-subtitle {
            font-size: 1.25rem;
            color: #64748b;
            font-weight: 300;
        }

        /* Package Cards */
        .packages-grid {
            display: grid;
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .package-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .package-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 60px rgba(0, 0, 0, 0.15);
        }

        .package-card-horizontal {
            display: grid;
            grid-template-columns: 350px 1fr;
            min-height: 280px;
        }

        .package-image-container {
            position: relative;
            overflow: hidden;
        }

        .package-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .package-card:hover .package-image {
            transform: scale(1.05);
        }

        .package-status-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            backdrop-filter: blur(10px);
        }

        .package-content {
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .package-header {
            margin-bottom: 1.5rem;
        }

        .package-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.75rem;
            letter-spacing: -0.01em;
        }

        .package-location {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6366f1;
            font-weight: 500;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .package-duration {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .package-description {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .package-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }

        .package-price {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .price-amount {
            font-size: 2rem;
            font-weight: 800;
            color: #111827;
        }

        .price-currency {
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 400;
        }

        .view-button {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }

        .view-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
            text-decoration: none;
            color: white;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            margin: 4rem 0;
        }

        .pagination-modern {
            display: flex;
            gap: 0.5rem;
            background: white;
            padding: 1rem;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }

        .pagination-item {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .pagination-item:hover {
            background: #f8fafc;
            color: #1e293b;
            text-decoration: none;
            transform: translateY(-1px);
        }

        .pagination-item.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
        }

        .pagination-item.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        .pagination-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #f8fafc;
            color: #64748b;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .pagination-nav:hover:not(.disabled) {
            background: #e2e8f0;
            color: #1e293b;
            text-decoration: none;
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 6rem 2rem;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }

        .empty-icon {
            font-size: 4rem;
            color: #e2e8f0;
            margin-bottom: 2rem;
        }

        .empty-title {
            font-size: 2rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .empty-subtitle {
            color: #9ca3af;
            font-size: 1.125rem;
        }

        /* Footer */
        .modern-footer {
            background: linear-gradient(135deg, #1f2937, #111827);
            color: white;
            text-align: center;
            padding: 3rem 0;
            margin-top: 5rem;
        }

        /* Loading Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .package-card {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .package-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .package-card:nth-child(3) {
            animation-delay: 0.2s;
        }

        .package-card:nth-child(4) {
            animation-delay: 0.3s;
        }

        .package-card:nth-child(5) {
            animation-delay: 0.4s;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .package-card-horizontal {
                grid-template-columns: 300px 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 3rem;
            }

            .hero-subtitle {
                font-size: 1.25rem;
            }

            .main-container {
                padding: 0 1rem;
                margin-top: -100px;
            }

            .package-card-horizontal {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .package-image-container {
                height: 250px;
            }

            .search-form {
                flex-direction: column;
                width: 100%;
            }

            .section-title {
                font-size: 2rem;
            }

            .package-content {
                padding: 2rem 1.5rem;
            }

            .package-footer {
                flex-direction: column;
                gap: 1.5rem;
                align-items: stretch;
            }

            .view-button {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .search-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .pagination-modern {
                padding: 0.5rem;
                gap: 0.25rem;
                flex-wrap: wrap;
            }

            .pagination-item,
            .pagination-nav {
                width: 40px;
                height: 40px;
                font-size: 0.875rem;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section with Search -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>Travel Packages</h1>
            <p class="hero-subtitle">Discover amazing destinations and create unforgettable memories</p>

            <div class="search-container">
                <form action="search.php" method="post" class="search-form">
                    <input type="text" name="search" placeholder="Search destinations, packages..." class="search-input" />
                    <button class="search-button" type="submit" name="submit">
                        <i class="fas fa-search"></i>
                        <span>Search</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="main-container">
        <div class="packages-section">
            <div class="section-header">
                <h2 class="section-title">Featured Packages</h2>
                <p class="section-subtitle">Choose from our carefully curated travel experiences</p>
            </div>

            <?php
            if (empty($packages)) {
            ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="empty-title">No Packages Found</h3>
                    <p class="empty-subtitle">Check back later for new exciting destinations</p>
                </div>
            <?php
            } else {
            ?>
                <div class="packages-grid">
                    <?php
                    foreach ($packages as $package) {
                        //get single image from database to show 
                        $place_img = getSingleImage($package['package_id']);
                    ?>
                        <div class="package-card">
                            <div class="package-card-horizontal">
                                <div class="package-image-container">
                                    <a href="package.php?package_id=<?php echo $package['package_id'] ?>">
                                        <img src="images/packages/<?php echo $place_img; ?>"
                                            class="package-image"
                                            alt="<?php echo $package['package_name']; ?>"
                                            loading="lazy">
                                    </a>
                                    <?php
                                    //read package date data
                                    $date = readPackageDates($package['package_id']);
                                    if (!empty($date) && $date['status'] == 'booking off') {
                                        echo '<div class="package-status-badge">' . ucwords($date['status']) . '</div>';
                                    }
                                    ?>
                                </div>

                                <div class="package-content">
                                    <div class="package-header">
                                        <h3 class="package-title"><?php echo $package['package_name']; ?></h3>

                                        <div class="package-location">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span><?php echo $package['location'] . ', ' . $package['country']; ?></span>
                                        </div>

                                        <div class="package-duration">
                                            <i class="far fa-clock"></i>
                                            <span><?php echo $package['num_days'] . ' days ' . $package['num_nights'] . ' nights' ?></span>
                                        </div>

                                        <p class="package-description">
                                            <?php echo substr($package['place_details'], 0, 120); ?>...
                                        </p>
                                    </div>

                                    <div class="package-footer">
                                        <div class="package-price">
                                            <div class="price-amount">BDT <?php echo number_format($package['budget_price']); ?></div>
                                            <div class="price-currency">per person</div>
                                        </div>

                                        <a href="package.php?package_id=<?php echo $package['package_id']; ?>" class="view-button">
                                            <span>View Details</span>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            <?php
            }
            ?>
        </div>

        <!-- Pagination -->
        <?php if (!empty($packages) && $package_count > 1): ?>
            <div class="pagination-container">
                <div class="pagination-modern">
                    <?php
                    if ($page_no == 1 || $page_no == '') {
                        echo '<span class="pagination-nav disabled">
                            <i class="fas fa-chevron-left"></i>
                          </span>';
                    } else {
                        echo '<a href="packages.php?page_no=' . $prev . '" class="pagination-nav">
                            <i class="fas fa-chevron-left"></i>
                          </a>';
                    }
                    ?>

                    <?php
                    for ($i = 1; $i <= $package_count; $i++) {
                        if ($i == $page_no) {
                            echo '<span class="pagination-item active">' . $i . '</span>';
                        } else {
                            echo '<a href="packages.php?page_no=' . $i . '" class="pagination-item">' . $i . '</a>';
                        }
                    }
                    ?>

                    <?php
                    if ($page_no == $package_count || empty($page_no)) {
                        echo '<span class="pagination-nav disabled">
                            <i class="fas fa-chevron-right"></i>
                          </span>';
                    } else {
                        echo '<a href="packages.php?page_no=' . $next . '" class="pagination-nav">
                            <i class="fas fa-chevron-right"></i>
                          </a>';
                    }
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="modern-footer">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <h6 style="margin: 0; font-weight: 300; font-size: 1rem; opacity: 0.8;">
                tourism@tourville &copy; 2020
            </h6>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading animation for images
            const images = document.querySelectorAll('.package-image');
            images.forEach((img, index) => {
                img.style.opacity = '0';
                img.addEventListener('load', function() {
                    setTimeout(() => {
                        this.style.opacity = '1';
                        this.style.transition = 'opacity 0.6s ease';
                    }, index * 100);
                });
            });

            // Add intersection observer for card animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe package cards for animation
            const packageCards = document.querySelectorAll('.package-card');
            packageCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
                observer.observe(card);
            });

            // Add parallax effect to hero section
            window.addEventListener('scroll', function() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const heroSection = document.querySelector('.hero-section');
                if (heroSection && scrollTop < heroSection.offsetHeight) {
                    const scrolled = scrollTop * 0.5;
                    heroSection.style.transform = `translateY(${scrolled}px)`;
                }
            });

            // Enhanced hover effects for package cards
            packageCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Search form enhancement
            const searchInput = document.querySelector('.search-input');
            const searchButton = document.querySelector('.search-button');

            searchInput.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.transition = 'transform 0.3s ease';
            });

            searchInput.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });

            // Add loading state to search button
            const searchForm = document.querySelector('.search-form');
            searchForm.addEventListener('submit', function() {
                searchButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Searching...</span>';
                searchButton.disabled = true;
            });
        });

        // Add smooth scrolling for pagination
        document.querySelectorAll('.pagination-item, .pagination-nav').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!this.classList.contains('disabled')) {
                    // Add loading state
                    this.style.opacity = '0.6';
                    setTimeout(() => {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    }, 100);
                }
            });
        });
    </script>
</body>

</html>

<?php
include 'layouts/footer.php';
?>