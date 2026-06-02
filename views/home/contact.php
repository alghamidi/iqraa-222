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
                        <a class="nav-link" href="<?= APP_URL ?>/about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= APP_URL ?>/contact">Contact</a>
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
            <h1 class="display-4 fw-bold mb-4">Contact Us</h1>
            <p class="lead">Get in touch with us for any inquiries</p>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h2 class="mb-4">Contact Information</h2>
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5 class="mb-0">Email</h5>
                                <p class="text-muted mb-0"><?= $settings['contact_email'] ?? $tenant['email'] ?></p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h5 class="mb-0">Phone</h5>
                                <p class="text-muted mb-0"><?= $settings['contact_phone'] ?? $tenant['phone'] ?></p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5 class="mb-0">Address</h5>
                                <p class="text-muted mb-0"><?= $settings['contact_address'] ?? $tenant['address'] ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <h4 class="mb-3">Follow Us</h4>
                    <div class="d-flex gap-2">
                        <?php if ($settings['social_facebook']): ?>
                            <a href="<?= $settings['social_facebook'] ?>" class="btn btn-primary"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['social_twitter']): ?>
                            <a href="<?= $settings['social_twitter'] ?>" class="btn btn-info"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['social_instagram']): ?>
                            <a href="<?= $settings['social_instagram'] ?>" class="btn btn-danger"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['social_linkedin']): ?>
                            <a href="<?= $settings['social_linkedin'] ?>" class="btn btn-primary"><i class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="bg-light p-4 rounded">
                        <h2 class="mb-4">Send us a message</h2>
                        <?php if (Session::hasFlash('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= Session::getFlash('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (Session::hasFlash('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= Session::getFlash('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?= APP_URL ?>/contact" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <div class="mb-3">
                                <label class="form-label">Your Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Your Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message *</label>
                                <textarea name="message" class="form-control" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Send Message</button>
                        </form>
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
