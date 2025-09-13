<?php
include 'includes/db.php';
include 'includes/functions.php';
$page = 'packages';
include 'layouts/header.php';
include 'layouts/navbar.php';

if (isset($_GET['package_id'])) {
    $package_id = $_GET['package_id'];

    // $stmt = $pdo->prepare('SELECT * FROM packages WHERE package_id = :package_id');
    // $stmt->execute([':package_id'  => $package_id]);
    $package = readPackage($package_id);
}
?>

<head>
    <link rel="stylesheet" href="css/package.css">
    <script defer src="js/script.js"></script>
    <script defer src="js/package.js"></script> <!-- Enhanced JS below -->
    <style>
        /* Global Styles */
        :root {
            --primary-green: #2C5530;
            --accent-blue: #1976D2;
            --warning-yellow: #FFC107;
            --success-green: #4CAF50;
            --danger-red: #F44336;
            --light-bg: #F8F9FA;
            --text-dark: #212529;
            --border-radius: 0.5rem;
            --shadow-sm: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            --transition: all 0.3s ease-in-out;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--light-bg);
        }

        .container-fluid {
            max-width: 1400px;
        }

        /* Hero Section */
        .package-hero {
            background: linear-gradient(rgba(44, 85, 48, 0.7), rgba(44, 85, 48, 0.7)), url('images/hero-bg.jpg') center/cover;
            /* Assume a travel bg image */
            color: white;
            padding: 4rem 0;
            text-align: center;
        }

        .package-hero-container {
            max-width: 1400px;
            margin: 0 auto;
            margin-top: 5rem;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        /* Main Layout */
        .package-main {
            padding: 2rem 0;
        }

        .main-content {
            padding-right: 1rem;
        }

        .sidebar {
            padding-left: 1rem;
        }

        /* Cards & Effects */
        .card {
            border: none;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .effect:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow) !important;
        }

        .effect {
            box-shadow: var(--shadow-sm);
        }

        /* Sidebar Nav */
        .nav-sidebar {
            top: 2rem;
            background: white;
            border-radius: var(--border-radius);
        }

        .nav-sidebar .nav-link {
            color: var(--text-dark);
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 0.25rem;
            transition: var(--transition);
            font-weight: 500;
        }

        .nav-sidebar .nav-link:hover,
        .nav-sidebar .nav-link.active {
            background-color: var(--primary-green);
            color: white;
            transform: translateX(5px);
        }

        /* Content Sections */
        .content-section {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }

        .content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .place-details p {
            font-size: 1.1rem;
            color: var(--text-dark);
        }

        .alert {
            border-radius: var(--border-radius);
            border: none;
            font-weight: 500;
        }

        /* Inclusions Grid */
        .inclusions-grid ul li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .inclusions-grid ul li:last-child {
            border-bottom: none;
        }

        .pricing-section h4 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        /* Gallery */
        .gallery-grid {
            gap: 1rem;
        }

        .gallery-thumb {
            height: 200px;
            object-fit: cover;
            cursor: pointer;
            transition: var(--transition);
        }

        .gallery-thumb:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow);
        }

        /* Comments */
        .comment-card {
            transition: var(--transition);
        }

        .comment-text {
            margin-bottom: 0;
            font-size: 1rem;
            line-height: 1.5;
        }

        .comment-form-card textarea {
            border-radius: var(--border-radius);
            border: 1px solid #dee2e6;
            resize: vertical;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .package-hero {
                padding: 2rem 0;
            }

            .hero-title {
                font-size: 2rem;
            }

            .sidebar {
                position: static !important;
                padding: 0;
                margin-top: 2rem;
            }

            .nav-sidebar .nav-link {
                text-align: center;
                padding: 0.5rem;
            }

            .gallery-thumb {
                height: 150px;
            }

            .inclusions-grid .col-md-4 {
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 576px) {

            .main-content,
            .sidebar {
                padding: 0;
            }

            .row>div {
                margin-bottom: 1rem;
            }
        }

        /* Accessibility */
        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                animation: none !important;
            }
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
</head>
<div class="package-hero">
    <div class="package-hero-container ">
        <h1 class="hero-title">Package Details</h1>
    </div>
</div>

<div class="container-fluid package-main">
    <div class="row">
        <!-- Main Content Area -->
        <div class="col-lg-9 col-md-8 main-content">
            <!-- Hero Package Card -->
            <article class="package-hero-card card shadow-sm mb-5 effect">
                <div class="card-body p-4">
                    <h2 class="card-title font-weight-bold mb-3"><?php echo $package['package_name']; ?></h2>
                    <p class="card-subtitle text-muted mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i><?php echo $package['location']; ?>, <?php echo $package['country']; ?>
                    </p>
                    <div class="agency-info lead">
                        <?php
                        $agency_id = $package['agency_id'];

                        $stmt = $pdo->prepare('SELECT * FROM agencies WHERE agency_id = :agency_id');
                        $stmt->execute([':agency_id' => $agency_id]);
                        $agency = $stmt->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <div class="mb-2">
                            Arranged by: <a href="agency.php?agency_id=<?php echo $package['agency_id']; ?>" class="text-decoration-none fw-bold"><?php echo $agency['agency_name']; ?></a>
                        </div>
                        <div class="contact-details">
                            <p class="mb-1"><i class="fas fa-envelope me-2"></i> <?php echo $agency['agency_email']; ?></p>
                            <p class="mb-0"><i class="fas fa-phone-alt me-2"></i> <?php echo $agency['agency_contact']; ?></p>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Tabbed Content Sections -->
            <section id="tour-details" class="content-section active" aria-labelledby="tab-tour">
                <div class="card shadow-sm mb-5 effect">
                    <div class="card-body p-4">
                        <h3 id="tab-tour" class="card-title mb-4">Tour Details</h3>
                        <div class="place-details mb-4">
                            <h4 class="mb-3">Place Details</h4>
                            <p class="lead"><?php echo $package['place_details']; ?></p>
                        </div>
                        <div class="alert alert-warning text-dark mb-4" role="alert">
                            <p class="mb-0"><i class="far fa-clock me-2"></i> Duration: <span class="fw-bold"><?php echo $package['num_days']; ?></span> days <span class="fw-bold"><?php echo $package['num_nights']; ?></span> nights</p>
                        </div>
                        <div class="alert alert-secondary text-dark mb-4" role="alert">
                            <p class="mb-0"><i class="fas fa-users me-2"></i> Minimum <span class="fw-bold"><?php echo $package['min_people']; ?></span> Persons Required.
                                <?php
                                $package_id = $package['package_id'];
                                $stmt = $pdo->prepare('SELECT * FROM bookings WHERE package_id = :package_id AND booking_status = :booking_status');
                                $stmt->execute([
                                    ':package_id'       => $package_id,
                                    ':booking_status'   => 'confirm'
                                ]);

                                $books = [];
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $books[] = $row['persons'];
                                }
                                $size = sizeof($books);

                                $book_person = 0;
                                for ($i = 0; $i < $size; $i++) {
                                    $book_person += $books[$i];
                                }
                                ?>
                                Already Booked by <span class="fw-bold"><?php echo $book_person; ?></span> persons.
                            </p>
                        </div>
                        <?php
                        $stmt = $pdo->prepare('SELECT * FROM package_dates WHERE package_id = :package_id');
                        $stmt->execute([':package_id'   => $package['package_id']]);
                        $date = $stmt->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <div class="pricing-section mb-4">
                            <p class="mb-2">Starting from</p>
                            <h4 class="text-success mb-3">BDT <?php echo $package['budget_price']; ?>/- <small class="text-muted">per person</small></h4>
                            <?php
                            if (!isset($_SESSION['tourist_email']) || (!empty($date) && $date['status'] == 'booking off')) {
                                echo '<a href="booking.php?package_id=' . $package['package_id'] . '" class="btn btn-primary disabled">Book this tour</a>';
                            } else {
                                echo '<a href="booking.php?package_id=' . $package['package_id'] . '" class="btn btn-primary">Book this tour</a>';
                            }
                            ?>
                        </div>
                        <?php
                        if (!empty($date)) {
                        ?>
                            <div class="alert alert-info text-dark" role="alert">
                                <p class="mb-0"><i class="far fa-calendar-alt me-2"></i> Last Booking Date: <span class="fw-bold"><?php echo $date['last_date']; ?></span>. Travel Date: <span class="fw-bold"><?php echo $date['travel_date']; ?></span></p>
                            </div>
                        <?php
                        }
                        ?>
                        <div class="inclusions-grid row">
                            <div class="col-md-4 mb-4">
                                <h5 class="border-bottom border-success pb-2 mb-3">Included</h5>
                                <ul class="list-unstyled"><?php echo $package['includes']; ?></ul>
                            </div>
                            <div class="col-md-4 mb-4">
                                <h5 class="border-bottom border-danger pb-2 mb-3">Excluded</h5>
                                <ul class="list-unstyled"><?php echo $package['excludes']; ?></ul>
                            </div>
                            <div class="col-md-4 mb-4">
                                <h5 class="border-bottom border-primary pb-2 mb-3">Optional</h5>
                                <ul class="list-unstyled"><?php echo $package['optional']; ?></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="itinerary" class="content-section" aria-labelledby="tab-itinerary">
                <div class="card shadow-sm mb-5 effect">
                    <div class="card-body p-4">
                        <h3 id="tab-itinerary" class="card-title mb-4">Itinerary</h3>
                        <div class="itinerary-text lead"><?php echo $package['itinerary']; ?></div>
                    </div>
                </div>
            </section>

            <section id="gallery" class="content-section" aria-labelledby="tab-gallery">
                <div class="card shadow-sm mb-5 effect">
                    <div class="card-body p-4">
                        <h3 id="tab-gallery" class="card-title mb-4">Photo Gallery</h3>
                        <div class="gallery-grid row" id="gallery" data-bs-toggle="modal" data-bs-target="#imageModal">
                            <?php
                            //getting multiple image from database..
                            $stmt = $pdo->prepare('SELECT place_images FROM packages WHERE package_id = :package_id');
                            $stmt->execute([':package_id' => $package['package_id']]);
                            $img = $stmt->fetchColumn();
                            //convert string to array
                            $img = explode(',', $img);
                            // print_r($img);
                            $img_count = count($img);
                            //replace the special character to space
                            $search = ["(", "'", ")"];
                            for ($i = 0; $i < $img_count; $i++) {
                                $place_img = str_replace($search, '', $img[$i]);
                                echo '<div class="col-6 col-md-4 col-lg-3 mb-3">';
                                echo '<img class="gallery-thumb w-100 rounded" src="images/packages/' . $place_img . '" alt="' . $package['package_name'] . ' Image ' . ($i + 1) . '" loading="lazy" data-bs-target="#carouselExample" data-bs-slide-to="' . $i . '">';
                                echo '</div>';
                            }
                            ?>
                        </div>

                        <!-- Updated Modal for Fullscreen Gallery -->
                        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-fullscreen">
                                <div class="modal-content border-0">
                                    <div class="modal-body p-0">
                                        <div id="carouselExample" class="carousel slide h-100" data-bs-ride="carousel">
                                            <div class="carousel-indicators position-absolute bottom-0 start-0 mb-3">
                                                <?php
                                                for ($i = 0; $i < $img_count; $i++) {
                                                    $active = $i === 0 ? 'active' : '';
                                                    echo '<button type="button" data-bs-target="#carouselExample" data-bs-slide-to="' . $i . '" class="' . $active . '" aria-label="Slide ' . ($i + 1) . '"></button>';
                                                }
                                                ?>
                                            </div>
                                            <div class="carousel-inner h-100">
                                                <?php
                                                for ($i = 0; $i < $img_count; $i++) {
                                                    $place_img = str_replace($search, '', $img[$i]);
                                                    $active = $i === 0 ? 'active' : '';
                                                    echo '<div class="carousel-item h-100 ' . $active . '">';
                                                    echo '<img class="d-block w-100 h-100 object-fit-cover" src="images/packages/' . $place_img . '" alt="' . $package['package_name'] . ' Full Image ' . ($i + 1) . '">';
                                                    echo '</div>';
                                                }
                                                ?>
                                            </div>
                                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Previous</span>
                                            </button>
                                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Next</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="review" class="content-section" aria-labelledby="tab-review">
                <?php
                //Read Comment
                if (isset($_GET['package_id'])) {
                    $package_id = $_GET['package_id'];

                    $stmt = $pdo->prepare('SELECT * FROM comments WHERE package_id = :package_id AND comment_status = :comment_status ORDER BY comment_id DESC');
                    $stmt->execute([
                        ':package_id'       => $package_id,
                        ':comment_status'   => 'published'
                    ]);
                    $comments = [];
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $comments[] = $row;
                    }
                }
                ?>
                <div class="card shadow-sm mb-5 effect">
                    <div class="card-body p-4">
                        <h3 id="tab-review" class="card-title mb-4">Comments (<?php echo $count = $stmt->rowCount(); ?>)</h3>
                        <div class="row">
                            <div class="col-lg-8">
                                <?php
                                //comment delete
                                if (isset($_GET['delete_comment'])) {
                                    $comment_id = $_GET['delete_comment'];
                                    $package_id = $_GET['package_id'];

                                    $stmt = $pdo->prepare('DELETE FROM comments WHERE comment_id = :comment_id');
                                    $stmt->execute([':comment_id' => $comment_id]);

                                    header('Location: package.php?package_id=' . $package_id);
                                    return;
                                }

                                if (empty($comments)) {
                                    echo '<div class="text-center py-5"><h4 class="text-muted">No Comments to Show</h4></div>';
                                } else {
                                    foreach ($comments as $comment) {
                                ?>
                                        <article class="comment-card card mb-4 shadow-sm effect">
                                            <div class="card-body p-4">
                                                <div class="d-flex align-items-start mb-3">
                                                    <?php
                                                    $tourist_id = $comment['tourist_id'];

                                                    $stmt = $pdo->prepare('SELECT * FROM tourists WHERE tourist_id = :tourist_id');
                                                    $stmt->execute([':tourist_id'  => $tourist_id]);
                                                    $tourist = $stmt->fetch(PDO::FETCH_ASSOC);

                                                    $profile_img = !empty($tourist['profile_image']) ? $tourist['profile_image'] : 'default_user.png';
                                                    ?>
                                                    <img class="rounded-circle me-3" src="images/<?php echo $profile_img; ?>" alt="<?php echo $tourist['tourist_firstname']; ?> Profile" width="50" height="50">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1"><?php echo $tourist['tourist_firstname'] . ' ' . $tourist['tourist_lastname']; ?></h6>
                                                        <small class="text-muted"><?php echo $comment['comment_date']; ?></small>
                                                    </div>
                                                    <?php
                                                    if (isset($_SESSION['tourist_id']) && $_SESSION['tourist_id'] == $tourist['tourist_id']) {
                                                        echo '<a href="package.php?package_id=' . $comment['package_id'] . '&delete_comment=' . $comment['comment_id'] . '" class="btn btn-sm btn-outline-danger ms-2"><i class="fas fa-trash-alt"></i></a>';
                                                    }
                                                    ?>
                                                </div>
                                                <p class="comment-text"><?php echo $comment['content']; ?></p>
                                            </div>
                                        </article>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                            <div class="col-lg-4">
                                <?php
                                if (isset($_POST['post_comment'])) {
                                    $tourist_id = $_SESSION['tourist_id'];
                                    $package_id = $_GET['package_id'];
                                    $content    = $_POST['content'];
                                    $date       = date("y.m.d");

                                    $package = readPackage($package_id);

                                    if (empty($content)) {
                                        header('Location: package.php?package_id=' . $package_id);
                                        return;
                                    } else {
                                        $stmt = $pdo->prepare('INSERT INTO comments(tourist_id, package_id, agency_id, content, comment_status, comment_date) VALUES(:tourist_id, :package_id, :agency_id, :content, :comment_status, :comment_date)');

                                        $stmt->execute([
                                            ':tourist_id'       => $tourist_id,
                                            ':package_id'       => $package_id,
                                            ':agency_id'        => $package['agency_id'],
                                            ':content'          => $content,
                                            ':comment_status'   => 'published',
                                            ':comment_date'     => $date
                                        ]);

                                        header('Location: package.php?package_id=' . $package_id);
                                        return;
                                    }
                                }

                                if (isset($_SESSION['tourist_id'])) {
                                    $stmt = $pdo->prepare('SELECT * FROM payments WHERE tourist_id = :tourist_id AND package_id = :package_id');
                                    $stmt->execute([
                                        ':tourist_id' => $_SESSION['tourist_id'],
                                        ':package_id' => $package_id
                                    ]);
                                    $payment = $stmt->fetch(PDO::FETCH_ASSOC);
                                }
                                ?>
                                <div class="comment-form-card card shadow-sm">
                                    <div class="card-body p-4">
                                        <h5 class="card-title mb-3">Leave a Comment</h5>
                                        <form action="" method="post">
                                            <div class="mb-3">
                                                <label for="content" class="form-label">Write a Comment</label>
                                                <textarea class="form-control" name="content" id="content" rows="6" placeholder="Share your thoughts..."></textarea>
                                            </div>
                                            <?php
                                            if (isset($_SESSION['tourist_id'])  && (!empty($payment) && $payment['tour_status'] == 'completed')) {
                                                echo '<button type="submit" class="btn btn-primary w-100" name="post_comment">Post Comment</button>';
                                            } else {
                                                echo '<p class="text-muted">Complete a tour to comment.</p>';
                                            }
                                            ?>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Sticky Sidebar Navigation -->
        <aside class="col-lg-3 col-md-4 sidebar">
            <nav class="nav-sidebar sticky-top" aria-label="Package Navigation">
                <ul class="nav flex-column rounded shadow-sm p-3 bg-light">
                    <li class="nav-item"><a class="nav-link active tour-details" href="#tour-details"><i class="fas fa-info-circle me-2"></i>Tour Details</a></li>
                    <li class="nav-item"><a class="nav-link itinerary" href="#itinerary"><i class="fas fa-route me-2"></i>Itinerary</a></li>
                    <li class="nav-item"><a class="nav-link gallery" href="#gallery"><i class="fas fa-images me-2"></i>Gallery</a></li>
                    <li class="nav-item"><a class="nav-link review" href="#review"><i class="fas fa-comments me-2"></i>Comments</a></li>
                </ul>
            </nav>
        </aside>
    </div>
</div>

<footer class="text-center p-3 mt-5 bg-light">
    <small class="text-muted">tourism@tourville &copy;2025</small>
</footer>

<?php include 'layouts/footer.php'; ?>