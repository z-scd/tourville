<?php
include 'includes/db.php';
include 'includes/functions.php';
$page = 'agencies';
include 'layouts/header.php';
include 'layouts/navbar.php';

if (isset($_GET['agency_id'])) {
    $agency_id = $_GET['agency_id'];

    $agency = readAgency($agency_id);
}

?>

<head>
    <script src="js/script.js"></script>
    <link rel="stylesheet" type="text/css" href="css/agency.php?agency_id=<?php echo $agency['agency_id']; ?>" />
    <style>
        /* Modern CSS for redesigned UI */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            color: #334155;
        }

        .agency-hero {
            background: linear-gradient(135deg, #00BFA5 0%, #00796B 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .agency-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%23ffffff20"><path d="M0 0L500 100L1000 0Z"/></svg>');
        }

        .agency-logo {
            width: 150px;
            height: 150px;
            border: 4px solid white;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .agency-logo:hover {
            transform: scale(1.05);
        }

        .agency-details {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            margin: 2rem 0;
        }

        .nav-tabs {
            border: none;
            justify-content: center;
            margin: 2rem 0;
        }

        .nav-tabs .nav-link {
            border: none;
            background: none;
            color: #64748b;
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 50px;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link.active {
            background: #00BFA5;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 191, 165, 0.3);
        }

        .nav-tabs .nav-link:hover {
            background: #e0f2fe;
            color: #00BFA5;
        }

        .section-content {
            display: none;
            padding: 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin: 1rem 0;
        }

        .section-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .package-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 2rem;
        }

        .package-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.15);
        }

        .package-card img {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }

        .package-card .card-body {
            padding: 1.25rem;
        }

        .package-card h4 {
            color: #1e293b;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .status {
            background: #ef4444;
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            vertical-align: middle;
        }

        .price {
            font-size: 1.25rem;
            font-weight: 600;
            color: #00BFA5;
            margin-bottom: 0;
        }

        .package-meta {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 0.5rem;
            line-height: 1.5;
        }

        .package-details {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 1rem;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .btn-primary {
            background: #00BFA5;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            transition: background 0.3s ease;
        }

        .btn-primary:hover {
            background: #00796B;
        }

        .search-form {
            max-width: 400px;
            margin: 1rem auto;
        }

        .search-form .input-group {
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .search-form input {
            border: none;
            padding: 1rem;
        }

        .search-form button {
            background: #00BFA5;
            border: none;
            padding: 1rem 1.5rem;
        }

        .rating-summary {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin: 1rem 0;
        }

        .rating-circle {
            font-size: 3rem;
            font-weight: bold;
            color: #FDD835;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background: #e2e8f0;
        }

        .progress-bar {
            transition: width 0.3s ease;
        }

        .review-item {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #00BFA5;
        }

        .review-item .profile-pic {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .stars {
            color: #FDD835;
        }

        .star-inactive {
            color: #d1d5db;
        }

        .review-form {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .review-stars {
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .review-stars:hover {
            color: #FDD835;
        }

        .info-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .info-card .section-title {
            border-bottom: 2px solid #00BFA5;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
            color: #1e293b;
        }

        footer {
            background: #f1f5f9;
            padding: 1rem;
            text-align: center;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .nav-tabs {
                flex-direction: column;
            }

            .package-card {
                margin: 1rem;
            }

            .rating-summary {
                text-align: center;
            }
        }
    </style>
</head>

<br><br><br>
<section class="agency-hero">
    <div class="container position-relative">
        <h1 class="display-4 font-weight-bold mb-3"><?php echo $agency['agency_name']; ?></h1>
        <p class="lead mb-4"><?php echo $agency['agency_address']; ?></p>
        <img src="images/<?php echo $agency['logo_image']; ?>" class="agency-logo rounded-circle mx-auto d-block" alt="<?php echo $agency['agency_name']; ?>">
    </div>
</section>

<div class="container">
    <ul class="nav nav-tabs" id="agencyTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active package" href="#packages" data-toggle="tab" role="tab">Packages</a>
        </li>
        <li class="nav-item">
            <a class="nav-link reviews" href="#reviews" data-toggle="tab" role="tab">Reviews</a>
        </li>
        <li class="nav-item">
            <a class="nav-link info" href="#info" data-toggle="tab" role="tab">Info</a>
        </li>
    </ul>
</div>

<?php
if (isset($_GET['agency_id'])) {
    $agency_id = $_GET['agency_id'];

    $stmt = $pdo->prepare('SELECT * FROM packages WHERE agency_id = :agency_id AND package_status = :package_status');
    $stmt->execute([
        ':agency_id'        => $agency_id,
        ':package_status'   => 'available'
    ]);
    $packages = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $packages[] = $row;
    }
}
?>

<div class="tab-content container">
    <div class="tab-pane fade show active section-content package-content" id="packages" role="tabpanel">
        <h2 class="mt-3 mb-4 text-center">Explore Our Packages</h2>

        <form action="search_agency_package.php?agency_id=<?php echo $agency_id; ?>" method="post" class="search-form">
            <div class="input-group">
                <input type="text" name="search" id="" placeholder="Search packages..." class="form-control" aria-label="Search packages">
                <div class="input-group-append">
                    <button class="btn" type="submit" name="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
        </form>

        <?php
        if (empty($packages)) {
            echo '<div class="text-center py-5"><h2 class="text-muted">No Packages Found</h2><p class="text-muted">Check back soon for exciting offers!</p></div>';
        } else {
        ?>
            <div class="row">
                <?php foreach ($packages as $package) {
                    $place_img = getSingleImage($package['package_id']);
                ?>
                    <div class="col-lg-6 col-xl-4">
                        <div class="card package-card">
                            <a href="package.php?package_id=<?php echo $package['package_id']; ?>">
                                <img src="images/packages/<?php echo $place_img; ?>" class="card-img-top" alt="<?php echo $package['package_name']; ?>">
                            </a>
                            <div class="card-body">
                                <h4 class="card-title">
                                    <?php echo $package['package_name']; ?>
                                    <?php
                                    $date = readPackageDates($package['package_id']);
                                    if (!empty($date) && $date['status'] == 'booking off') {
                                        echo '<span class="badge status">' . ucwords($date['status']) . '</span>';
                                    }
                                    ?>
                                </h4>
                                <p class="package-meta"><i class="fas fa-map-marker-alt mr-1"></i><?php echo $package['location'] . ', ' . $package['country']; ?></p>
                                <p class="package-meta"><i class="far fa-clock mr-1"></i><?php echo $package['num_days'] . ' days, ' . $package['num_nights'] . ' nights'; ?></p>
                                <p class="package-details"><?php echo substr($package['place_details'], 0, 60); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="price">BDT <?php echo number_format($package['budget_price'], 0); ?>/-</h5>
                                    <a href="package.php?package_id=<?php echo $package['package_id']; ?>" class="btn btn-primary"><i class="fas fa-eye mr-1"></i>View</a>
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

    <?php
    $stmt = $pdo->prepare('SELECT * FROM reviews WHERE agency_id = :agency_id AND review_status = :review_status ORDER BY review_id DESC');
    $stmt->execute([
        ':agency_id'    => $_GET['agency_id'],
        ':review_status' => 'published'
    ]);
    $reviews = [];
    $rates = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $reviews[] = $row;
        $rates[] = $row['rating'];
    }
    ?>

    <div class="tab-pane fade section-content review-content" id="reviews" role="tabpanel">
        <?php
        $total_person = sizeof($rates);
        $total_rate = 0;
        $rate5 = 0;
        $rate4 = 0;
        $rate3 = 0;
        $rate2 = 0;
        $rate1 = 0;
        for ($i = 0; $i < $total_person; $i++) {
            $total_rate += $rates[$i];
            if ($rates[$i] == 5) $rate5++;
            elseif ($rates[$i] == 4) $rate4++;
            elseif ($rates[$i] == 3) $rate3++;
            elseif ($rates[$i] == 2) $rate2++;
            elseif ($rates[$i] == 1) $rate1++;
        }
        $avg_rate = $total_person != 0 ? $total_rate / $total_person : 0;
        ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="rating-summary text-center">
                    <div class="rating-circle"><?php echo number_format((float)$avg_rate, 1, '.', ''); ?></div>
                    <p class="text-muted mb-3">out of 5 (<?php echo $total_person; ?> reviews)</p>
                    <div class="stars mb-4">
                        <?php
                        $starActive = round($avg_rate, 0, PHP_ROUND_HALF_DOWN);
                        $starInactive = 5 - round($avg_rate, 0, PHP_ROUND_HALF_UP);
                        $starHalf = 5 - ($starActive + $starInactive);
                        for ($i = 0; $i < $starActive; $i++) echo '<i class="fas fa-star text-warning mx-1"></i>';
                        for ($i = 0; $i < $starHalf; $i++) echo '<i class="fas fa-star-half-alt text-warning mx-1"></i>';
                        for ($i = 0; $i < $starInactive; $i++) echo '<i class="far fa-star text-muted mx-1"></i>';
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-right text-muted">Excellent</td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: <?php echo round(($rate5 / $total_person) * 100); ?>%"></div>
                            </div>
                        </td>
                        <td class="text-right"><?php echo $rate5; ?></td>
                    </tr>
                    <tr>
                        <td class="text-right text-muted">Good</td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: <?php echo round(($rate4 / $total_person) * 100); ?>%"></div>
                            </div>
                        </td>
                        <td class="text-right"><?php echo $rate4; ?></td>
                    </tr>
                    <tr>
                        <td class="text-right text-muted">Average</td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: <?php echo round(($rate3 / $total_person) * 100); ?>%"></div>
                            </div>
                        </td>
                        <td class="text-right"><?php echo $rate3; ?></td>
                    </tr>
                    <tr>
                        <td class="text-right text-muted">Poor</td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar bg-danger" style="width: <?php echo round(($rate2 / $total_person) * 100); ?>%"></div>
                            </div>
                        </td>
                        <td class="text-right"><?php echo $rate2; ?></td>
                    </tr>
                    <tr>
                        <td class="text-right text-muted">Terrible</td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar bg-dark" style="width: <?php echo round(($rate1 / $total_person) * 100); ?>%"></div>
                            </div>
                        </td>
                        <td class="text-right"><?php echo $rate1; ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <?php if (empty($reviews)) { ?>
                    <div class="text-center py-5">
                        <h2 class="text-muted">No Reviews Yet</h2>
                        <p class="text-muted">Be the first to share your experience!</p>
                    </div>
                    <?php } else {
                    foreach ($reviews as $review) {
                        $tourist = readTourist($review['tourist_id']);
                        $profile_img = !empty($tourist['profile_image']) ? $tourist['profile_image'] : 'default_user.png';
                    ?>
                        <div class="review-item">
                            <div class="d-flex align-items-center mb-3">
                                <img src="images/<?php echo $profile_img; ?>" class="profile-pic rounded-circle mr-3" alt="Reviewer">
                                <div class="flex-grow-1">
                                    <h5 class="mb-1"><?php echo ucwords($tourist['tourist_firstname']) . ' ' . ucwords($tourist['tourist_lastname']); ?></h5>
                                    <div class="d-flex align-items-center">
                                        <span class="text-dark mr-2"><?php echo $review['rating']; ?>/5</span>
                                        <?php for ($i = 0; $i < $review['rating']; $i++) echo '<i class="fas fa-star stars"></i>';
                                        for ($i = 0; $i < (5 - $review['rating']); $i++) echo '<i class="fas fa-star star-inactive"></i>'; ?>
                                    </div>
                                </div>
                                <small class="text-muted ml-auto"><?php echo $review['review_date']; ?></small>
                            </div>
                            <p class="mb-0"><?php echo $review['comment']; ?></p>
                        </div>
                <?php }
                } ?>
            </div>

            <div class="col-lg-4">
                <?php
                if (isset($_POST['post_review'])) {
                    $tourist_id = $_SESSION['tourist_id'];
                    $agency_id  = $_GET['agency_id'];
                    $rate       = $_POST['rating'];
                    $comment    = $_POST['comment'];
                    $date       = date("y.m.d");

                    if (empty($rate)) {
                        $_SESSION['error'] = "Rating can not be Zero";
                        header('Location: agency.php?agency_id=' . $agency_id);
                        return;
                    }

                    $stmt = $pdo->prepare('SELECT * FROM reviews WHERE tourist_id = :tourist_id AND agency_id = :agency_id');
                    $stmt->execute([':tourist_id' => $tourist_id, ':agency_id' => $agency_id]);
                    $review = $stmt->fetch(PDO::FETCH_ASSOC);
                    $count = $stmt->rowCount();

                    if (!empty($count)) {
                        $stmt = $pdo->prepare('UPDATE reviews SET agency_id = :agency_id, tourist_id = :tourist_id, rating = :rating, comment = :comment, review_status = :review_status, review_date = :review_date WHERE review_id = :review_id');
                        $stmt->execute([
                            ':review_id'        => $review['review_id'],
                            ':agency_id'        => $review['agency_id'],
                            ':tourist_id'       => $review['tourist_id'],
                            ':rating'           => $rate,
                            ':comment'          => $comment,
                            ':review_status'    => 'published',
                            ':review_date'      => $date
                        ]);
                    } else {
                        $stmt = $pdo->prepare('INSERT INTO reviews(agency_id, tourist_id, rating, comment, review_status, review_date) VALUES(:agency_id, :tourist_id, :rating, :comment, :review_status, :review_date)');
                        $stmt->execute([
                            ':agency_id'        => $agency_id,
                            ':tourist_id'       => $tourist_id,
                            ':rating'           => $rate,
                            ':comment'          => $comment,
                            ':review_status'    => 'published',
                            ':review_date'      => $date
                        ]);
                    }
                    header('Location: agency.php?agency_id=' . $agency_id);
                    return;
                }

                if (isset($_SESSION['tourist_id'])) {
                    $stmt = $pdo->prepare('SELECT * FROM payments WHERE tourist_id = :tourist_id AND agency_id = :agency_id');
                    $stmt->execute([':tourist_id' => $_SESSION['tourist_id'], ':agency_id' => $agency_id]);
                    $payment = $stmt->fetch(PDO::FETCH_ASSOC);
                }
                ?>

                <div class="review-form">
                    <?php include 'includes/flash_msg.php'; ?>
                    <h5 class="mb-3">Leave a Review</h5>
                    <form action="" method="post">
                        <div class="form-group">
                            <label>Rate Your Experience</label>
                            <div class="review-stars d-flex mb-3" aria-label="Rating stars">
                                <span class="fa fa-star review mx-1" data-index="1" tabindex="0"></span>
                                <span class="fa fa-star review mx-1" data-index="2" tabindex="0"></span>
                                <span class="fa fa-star review mx-1" data-index="3" tabindex="0"></span>
                                <span class="fa fa-star review mx-1" data-index="4" tabindex="0"></span>
                                <span class="fa fa-star review mx-1" data-index="5" tabindex="0"></span>
                            </div>
                            <input type="hidden" name="rating" id="rating" value="0">
                        </div>
                        <div class="form-group">
                            <label>Write a Comment (optional)</label>
                            <textarea name="comment" class="form-control" rows="5" placeholder="Share your thoughts..."></textarea>
                        </div>
                        <?php if (isset($_SESSION['tourist_id']) && (!empty($payment) && $payment['tour_status'] == 'completed')) { ?>
                            <button type="submit" name="post_review" class="btn btn-primary w-100">Post Review</button>
                        <?php } else { ?>
                            <p class="text-muted small">Complete a tour to review.</p>
                        <?php } ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade section-content info-content" id="info" role="tabpanel">
        <h2 class="mb-4 text-center">Agency Information</h2>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="info-card">
                    <h5 class="section-title">Owner</h5>
                    <p class="mb-1"><strong>Name:</strong> <?php echo $agency['owner_firstname'] . ' ' . $agency['owner_lastname']; ?></p>
                    <p class="mb-1"><i class="fas fa-envelope text-muted mr-2"></i><strong>Email:</strong> <?php echo $agency['agency_email']; ?></p>
                    <p class="mb-0"><i class="fas fa-phone-alt text-muted mr-2"></i><strong>Phone:</strong> <?php echo $agency['agency_contact']; ?></p>
                </div>

                <?php
                $stmt = $pdo->prepare('SELECT * FROM agency_employees WHERE role = :role AND agency_id = :agency_id');
                $stmt->execute([':role' => 'manager', ':agency_id' => $agency['agency_id']]);
                $managers = $stmt->fetchAll();
                if (!empty($managers)) {
                ?>
                    <div class="info-card">
                        <h5 class="section-title">Manager(s)</h5>
                        <?php foreach ($managers as $manager) { ?>
                            <div class="mb-3 pb-2 border-bottom">
                                <p class="mb-1"><strong>Name:</strong> <?php echo $manager['employee_firstname'] . ' ' . $manager['employee_lastname']; ?></p>
                                <p class="mb-1"><i class="fas fa-envelope text-muted mr-2"></i><strong>Email:</strong> <?php echo $manager['employee_email']; ?></p>
                                <p class="mb-0"><i class="fas fa-phone-alt text-muted mr-2"></i><strong>Phone:</strong> <?php echo $manager['employee_contact']; ?></p>
                            </div>
                        <?php } ?>
                    </div>
                <?php }

                $stmt->execute([':role' => 'staff', ':agency_id' => $agency['agency_id']]);
                $staffs = $stmt->fetchAll();
                if (!empty($staffs)) {
                ?>
                    <div class="info-card">
                        <h5 class="section-title">Staff(s)</h5>
                        <?php foreach ($staffs as $staff) { ?>
                            <div class="mb-3 pb-2 border-bottom">
                                <p class="mb-1"><strong>Name:</strong> <?php echo $staff['employee_firstname'] . ' ' . $staff['employee_lastname']; ?></p>
                                <p class="mb-1"><i class="fas fa-envelope text-muted mr-2"></i><strong>Email:</strong> <?php echo $staff['employee_email']; ?></p>
                                <p class="mb-0"><i class="fas fa-phone-alt text-muted mr-2"></i><strong>Phone:</strong> <?php echo $staff['employee_contact']; ?></p>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<footer class="mt-5">
    <p class="mb-0">&copy; 2020 tourism@tourville. All rights reserved.</p>
</footer>

<script src="js/agency.js"></script>
<script>
    $(document).ready(function() {
        $('#agencyTab a').on('click', function(e) {
            e.preventDefault();
            $(this).tab('show');
            $('.section-content').removeClass('active');
            $($(this).attr('href')).addClass('active');
        });

        const star = $('.review');
        let ratedIndex = $('#rating').val() || 0;

        function setStarColor(max) {
            star.css('color', '#d1d5db').attr('aria-label', 'Inactive star');
            for (let i = 0; i < max; i++) {
                $(star[i]).css('color', '#FDD835').attr('aria-label', `Selected star ${i+1}`);
            }
        }

        function resetColor() {
            setStarColor(0);
        }

        if (ratedIndex > 0) setStarColor(ratedIndex);

        star.on('click keypress', function(e) {
            if (e.type === 'keypress' && e.which !== 13 && e.which !== 32) return;
            ratedIndex = parseInt($(this).data('index'));
            $('#rating').val(ratedIndex);
            setStarColor(ratedIndex);
        }).on('mouseover focus', function() {
            let current = parseInt($(this).data('index'));
            setStarColor(current);
        }).on('mouseleave blur', function() {
            if (ratedIndex > 0) {
                setStarColor(ratedIndex);
            } else {
                resetColor();
            }
        });
    });
</script>

<?php include 'layouts/footer.php'; ?>