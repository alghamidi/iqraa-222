<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: <?= $tenant['primary_color'] ?? '#4F46E5' ?>;
            --secondary-color: <?= $tenant['secondary_color'] ?? '#10B981' ?>;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: var(--primary-color);
        }
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 100px 0;
        }
        .footer {
            background: #1a1a2e;
            color: white;
            padding: 50px 0;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= APP_URL ?>">
                <?php if ($tenant['logo']): ?>
                    <img src="<?= $tenant['logo'] ?>" alt="<?= $tenant['name'] ?>" style="max-height: 50px;">
                <?php else: ?>
                    <i class="fas fa-graduation-cap fa-2x"></i>
                <?php endif; ?>
                <span class="ms-2"><?= $tenant['name'] ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= APP_URL ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= APP_URL ?>/about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= APP_URL ?>/contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= APP_URL ?>/login">Parent Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">About Us</h1>
            <p class="lead">Learn more about our institution and our commitment to excellence</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-md-6 mb-4">
                    <img src="https://via.placeholder.com/600x400/4F46E5/ffffff?text=Our+Mission" class="img-fluid rounded" alt="Our Mission">
                </div>
                <div class="col-md-6">
                    <h2 class="mb-4">Our Mission</h2>
                    <p class="lead"><?= $settings['about_content'] ?? 'To provide quality education that nurtures intellectual curiosity, critical thinking, and character development in a supportive and inclusive environment.' ?></p>
                </div>
            </div>
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="mb-4">Our Vision</h2>
                    <p class="lead">To be a leading educational institution recognized for academic excellence, innovation, and the development of well-rounded individuals who contribute positively to society.</p>
                </div>
                <div class="col-md-6 mb-4">
                    <img src="https://via.placeholder.com/600x400/10B981/ffffff?text=Our+Vision" class="img-fluid rounded" alt="Our Vision">
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Our Core Values</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 30px;">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Excellence</h4>
                        <p class="text-muted">Striving for the highest standards in everything we do</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 30px;">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Integrity</h4>
                        <p class="text-muted">Honesty and ethical behavior in all our actions</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 30px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Community</h4>
                        <p class="text-muted">Fostering a supportive and inclusive environment</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><?= $tenant['name'] ?></h5>
                    <p class="text-white-50">Providing quality education and shaping future leaders since <?= date('Y') ?>.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= APP_URL ?>">Home</a></li>
                        <li><a href="<?= APP_URL ?>/about">About Us</a></li>
                        <li><a href="<?= APP_URL ?>/contact">Contact</a></li>
                        <li><a href="<?= APP_URL ?>/login">Parent Login</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Info</h5>
                    <p class="text-white-50 mb-2"><i class="fas fa-envelope me-2"></i><?= $tenant['email'] ?></p>
                    <p class="text-white-50 mb-2"><i class="fas fa-phone me-2"></i><?= $tenant['phone'] ?></p>
                    <p class="text-white-50"><i class="fas fa-map-marker-alt me-2"></i><?= $tenant['address'] ?></p>
                </div>
            </div>
            <hr class="mt-4">
            <div class="text-center text-white-50">
                <p>&copy; <?= date('Y') ?> <?= $tenant['name'] ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
