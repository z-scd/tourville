<?php
include 'includes/db.php';
include 'layouts/header.php';
include 'layouts/navbar.php';

if (empty($_SESSION['tourist_login']) || $_SESSION['tourist_login'] == '') {
    header('Location: includes/login.php');
    return;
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
            background: var(--neutral-light);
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

        /* Profile Hero Section */
        .profile-hero {
            position: relative;
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-blue), rgba(30, 58, 138, 0.8));
        }

        .profile-content {
            background: var(--white-alpha);
            border-radius: 1rem;
            padding: 3rem;
            position: relative;
            z-index: 1;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .profile-title {
            font-family: 'Ephesis', cursive;
            font-size: clamp(2.5rem, 6vw, 4rem);
            color: var(--primary-blue);
            position: relative;
        }

        .profile-title::after {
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

        /* Profile Content */
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-content {
                padding: 2rem;
                margin: 1rem;
            }

            .profile-hero {
                min-height: 50vh;
            }

            .profile-title {
                font-size: clamp(2rem, 5vw, 3rem);
            }
        }
    </style>
</head>

<!-- Profile Hero Section -->
<section class="profile-hero">
    <div class="container profile-content">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="profile-title mb-4">Your Profile</h1>
                <p class="lead text-muted mb-4">Manage your travel preferences and explore your journey with Tourville.</p>
            </div>
        </div>
    </div>
</section>

<!-- Profile Content Section -->
<section class="py-5">
    <div class="container profile-container">
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
        } else {
            $page = '';
        }
        switch ($page) {
            case 'edit_profile':
                include 'tourist/includes/edit_profile.php';
                break;
            default:
                include 'tourist/includes/view_profile.php';
                break;
        }
        ?>
    </div>
</section>


<footer class="footer bg-dark text-white text-center py-3">
    <p>tourism@tourville &copy;2020</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<?php
include 'layouts/footer.php';
?>