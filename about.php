<?php
$page = 'about';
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

        /* About Hero Section */
        .about-hero {
            background: url('https://images.unsplash.com/photo-1523712999610-f77fbcfc3843?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fGxhbmRzY2FwZXxlbnwwfHwwfHx8MA%3D%3D') no-repeat center center / cover;
            position: relative;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .about-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--overlay-dark), rgba(30, 58, 138, 0.3));
        }

        .about-content {
            background: var(--white-alpha);
            border-radius: 1rem;
            padding: 3rem;
            position: relative;
            z-index: 1;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .about-title {
            font-family: 'Ephesis', cursive;
            font-size: clamp(2.5rem, 6vw, 4rem);
            color: var(--primary-blue);
            position: relative;
        }

        .about-title::after {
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

        .about-text {
            font-size: 1.125rem;
            line-height: 1.8;
            color: #475569;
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

        .star {
            color: #d1d5db;
        }

        .star-active {
            color: var(--accent-gold);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .about-content {
                padding: 2rem;
                margin: 1rem;
            }

            .about-hero {
                min-height: 60vh;
            }

            .about-title {
                font-size: clamp(2rem, 5vw, 3rem);
            }

            .about-text {
                font-size: 1rem;
            }
        }
    </style>
</head>

<!-- About Hero Section -->
<section class="about-hero">
    <div class="about-overlay"></div>
    <div class="container about-content">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="about-title mb-4">About Tourville</h1>
                <p class="about-text mb-4">
                    At Tourville, we are passionate about transforming travel into unforgettable experiences. Our platform connects you with trusted travel agencies worldwide, offering curated adventures, cultural immersions, and serene escapes. With a commitment to quality and authenticity, we empower travelers to explore the world with confidence. Join us on a journey to discover new horizons and create stories that last a lifetime.
                </p>
                <a href="search.php" class="btn btn-gold btn-lg"><i class="fas fa-search me-2"></i>Start Exploring</a>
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