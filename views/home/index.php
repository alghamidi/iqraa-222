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
            padding: 15px 0;
        }
        .navbar-brand img {
            max-height: 50px;
        }
        .navbar-nav .nav-link {
            color: white !important;
            margin: 0 10px;
        }
        .navbar-nav .nav-link:hover {
            color: rgba(255,255,255,0.8) !important;
        }
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 80px 0;
            min-height: 500px;
            display: flex;
            align-items: center;
        }
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            text-align: center;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 20px;
            background: var(--primary-color);
            color: white;
        }
        .section-title {
            position: relative;
            margin-bottom: 50px;
            text-align: center;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary-color);
        }
        .teacher-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .teacher-card:hover {
            transform: translateY(-10px);
        }
        .teacher-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        .teacher-card-body {
            padding: 25px;
            text-align: center;
        }
        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .course-card:hover {
            transform: translateY(-10px);
        }
        .course-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .course-card-body {
            padding: 20px;
        }
        .pricing-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            text-align: center;
            border: 2px solid transparent;
        }
        .pricing-card:hover {
            transform: translateY(-10px);
        }
        .pricing-card.featured {
            border-color: var(--primary-color);
            transform: scale(1.05);
        }
        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
        }
        .price {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        .contact-section {
            background: var(--primary-color);
            color: white;
            padding: 80px 0;
        }
        .footer {
            background: #1a1a2e;
            color: white;
            padding: 50px 0;
        }
        .footer a {
            color: white;
            text-decoration: none;
        }
        .footer a:hover {
            color: var(--secondary-color);
        }
        .slider-item {
            display: none;
        }
        .slider-item.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= APP_URL ?>">
                <?php if ($tenant['logo']): ?>
                    <img src="<?= $tenant['logo'] ?>" alt="<?= $tenant['name'] ?>">
                <?php else: ?>
                    <i class="fas fa-graduation-cap fa-2x"></i>
                <?php endif; ?>
                <span class="ms-2 fw-bold"><?= $tenant['name'] ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= APP_URL ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= APP_URL ?>/about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#teachers">Teachers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#courses">Courses</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= APP_URL ?>/contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= APP_URL ?>/admission">Admission</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= APP_URL ?>/login">Parent Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white ms-2" href="<?= APP_URL ?>/register">
                            <i class="fas fa-user-plus"></i> Sign Up
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Slider -->
    <section class="hero-section">
        <div class="container">
            <div id="heroSlider" class="carousel slide" data-bs-ride="carousel">
                <?php if (!empty($sliders)): ?>
                    <div class="carousel-inner">
                        <?php foreach ($sliders as $index => $slider): ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <div class="text-center">
                                    <h1 class="display-4 fw-bold mb-4"><?= htmlspecialchars($slider['title']) ?></h1>
                                    <p class="lead mb-4"><?= htmlspecialchars($slider['subtitle']) ?></p>
                                    <?php if ($slider['link']): ?>
                                        <a href="<?= $slider['link'] ?>" class="btn btn-light btn-lg">Learn More</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                <?php else: ?>
                    <div class="text-center">
                        <h1 class="display-4 fw-bold mb-4">Kids Are The Best Explorers In The World</h1>
                        <p class="lead mb-4">Perfect Learned For Your Child</p>
                        <a href="<?= APP_URL ?>/contact" class="btn btn-light btn-lg">Contact Us</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title mb-5"><?= $settings['features_heading'] ?? 'What We Offer' ?></h2>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5>Safety First</h5>
                        <p class="text-muted">Safe and secure learning environment for all students</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h5>Regular Classes</h5>
                        <p class="text-muted">Consistent schedule for effective learning</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h5>Certified Teachers</h5>
                        <p class="text-muted">Qualified and experienced educators</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <h5>Sufficient Classrooms</h5>
                        <p class="text-muted">Well-equipped learning spaces</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Welcome Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4">
                    <h2 class="section-title text-center">Welcome to <?= $tenant['name'] ?></h2>
                    <p class="lead mb-4"><?= $settings['about_content'] ?? 'We are committed to providing quality education and nurturing young minds to become future leaders.' ?></p>
                    <a href="<?= APP_URL ?>/about" class="btn btn-primary">Read More</a>
                </div>
                <div class="col-md-6">
                    <?php if ($settings['welcome_image']): ?>
                        <img src="<?= $settings['welcome_image'] ?>" class="img-fluid rounded" alt="Welcome">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/600x400/4F46E5/ffffff?text=Welcome" class="img-fluid rounded" alt="Welcome">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Teachers Section -->
    <section class="py-5" id="teachers">
        <div class="container">
            <h2 class="section-title mb-5"><?= $settings['teachers_heading'] ?? 'Our Teachers' ?></h2>
            <div class="row">
                <?php foreach ($staff as $member): ?>
                    <div class="col-md-3 mb-4">
                        <div class="teacher-card">
                            <?php if ($member['avatar']): ?>
                                <img src="<?= $member['avatar'] ?>" alt="<?= $member['name'] ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x300/4F46E5/ffffff?text=<?= urlencode($member['name']) ?>" alt="<?= $member['name'] ?>">
                            <?php endif; ?>
                            <div class="teacher-card-body">
                                <h5 class="fw-bold"><?= htmlspecialchars($member['name']) ?></h5>
                                <p class="text-muted mb-0"><?= htmlspecialchars($member['qualification'] ?? 'Teacher') ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="py-5 bg-light" id="courses">
        <div class="container">
            <h2 class="section-title mb-5"><?= $settings['courses_heading'] ?? 'Our Courses' ?></h2>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="course-card">
                        <?php if ($settings['arts_image']): ?>
                            <img src="<?= $settings['arts_image'] ?>" class="card-img-top" alt="Arts Lesson">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x200/4F46E5/ffffff?text=Arts" class="card-img-top" alt="Arts Lesson">
                        <?php endif; ?>
                        <div class="course-card-body">
                            <h5>Arts Lesson</h5>
                            <p class="text-muted">Creative arts and crafts activities</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="course-card">
                        <?php if ($settings['language_image']): ?>
                            <img src="<?= $settings['language_image'] ?>" class="card-img-top" alt="Language Lesson">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x200/10B981/ffffff?text=Language" class="card-img-top" alt="Language Lesson">
                        <?php endif; ?>
                        <div class="course-card-body">
                            <h5>Language Lesson</h5>
                            <p class="text-muted">English and other languages</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="course-card">
                        <?php if ($settings['music_image']): ?>
                            <img src="<?= $settings['music_image'] ?>" class="card-img-top" alt="Music Lesson">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x200/F59E0B/ffffff?text=Music" class="card-img-top" alt="Music Lesson">
                        <?php endif; ?>
                        <div class="course-card-body">
                            <h5>Music Lesson</h5>
                            <p class="text-muted">Musical instruments and singing</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="course-card">
                        <?php if ($settings['sports_image']): ?>
                            <img src="<?= $settings['sports_image'] ?>" class="card-img-top" alt="Sports Lesson">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x200/8B5CF6/ffffff?text=Sports" class="card-img-top" alt="Sports Lesson">
                        <?php endif; ?>
                        <div class="course-card-body">
                            <h5>Sports Lesson</h5>
                            <p class="text-muted">Physical education and sports</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-5" id="pricing">
        <div class="container">
            <h2 class="section-title mb-5"><?= $settings['pricing_heading'] ?? 'Our Pricing' ?></h2>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="pricing-card">
                        <h5>Basic</h5>
                        <div class="price">$99</div>
                        <p class="text-muted">per month</p>
                        <ul class="list-unstyled text-start mt-4">
                            <li><i class="fas fa-check text-success me-2"></i> Basic Classes</li>
                            <li><i class="fas fa-check text-success me-2"></i> Standard Materials</li>
                            <li><i class="fas fa-check text-success me-2"></i> Regular Hours</li>
                        </ul>
                        <button class="btn btn-outline-primary mt-4">Choose Plan</button>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="pricing-card featured">
                        <span class="badge bg-primary position-absolute top-0 start-50 translate-middle-x mt-n3">Popular</span>
                        <h5>Standard</h5>
                        <div class="price">$149</div>
                        <p class="text-muted">per month</p>
                        <ul class="list-unstyled text-start mt-4">
                            <li><i class="fas fa-check text-success me-2"></i> All Basic Features</li>
                            <li><i class="fas fa-check text-success me-2"></i> Extended Hours</li>
                            <li><i class="fas fa-check text-success me-2"></i> Extra Activities</li>
                        </ul>
                        <button class="btn btn-primary mt-4">Choose Plan</button>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="pricing-card">
                        <h5>Premium</h5>
                        <div class="price">$199</div>
                        <p class="text-muted">per month</p>
                        <ul class="list-unstyled text-start mt-4">
                            <li><i class="fas fa-check text-success me-2"></i> All Standard Features</li>
                            <li><i class="fas fa-check text-success me-2"></i> Private Tutoring</li>
                            <li><i class="fas fa-check text-success me-2"></i> Premium Materials</li>
                        </ul>
                        <button class="btn btn-outline-primary mt-4">Choose Plan</button>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="pricing-card">
                        <h5>Platinum</h5>
                        <div class="price">$299</div>
                        <p class="text-muted">per month</p>
                        <ul class="list-unstyled text-start mt-4">
                            <li><i class="fas fa-check text-success me-2"></i> All Premium Features</li>
                            <li><i class="fas fa-check text-success me-2"></i> VIP Access</li>
                            <li><i class="fas fa-check text-success me-2"></i> 24/7 Support</li>
                        </ul>
                        <button class="btn btn-outline-primary mt-4">Choose Plan</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title mb-5"><?= $settings['testimonials_heading'] ?? 'What Parents Say' ?></h2>
            <div class="row">
                <?php foreach ($testimonials as $testimonial): ?>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="mb-3">
                                <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                                    <i class="fas fa-star text-warning"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-4">"<?= htmlspecialchars($testimonial['content']) ?>"</p>
                            <h6 class="fw-bold"><?= htmlspecialchars($testimonial['name']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($testimonial['designation'] ?? 'Parent') ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Parent Portal Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4">
                    <h2 class="mb-4">Parent Portal</h2>
                    <p class="lead mb-4">Track your child's progress, view attendance, check results, and stay connected with the school.</p>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> View child's academic performance</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Monitor attendance records</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Access report sheets and results</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Check fee payment status</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Communicate with teachers</li>
                    </ul>
                    <a href="<?= APP_URL ?>/login" class="btn btn-primary btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Parent Login
                    </a>
                </div>
                <div class="col-md-6 text-center">
                    <div class="feature-card p-5">
                        <i class="fas fa-user-friends fa-5x text-primary mb-4"></i>
                        <h4>Stay Connected</h4>
                        <p class="text-muted">Access your parent dashboard anytime, anywhere.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h2 class="mb-4"><?= $settings['contact_heading'] ?? 'Get In Touch' ?></h2>
                    <p class="mb-4">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                    <div class="mb-3">
                        <i class="fas fa-envelope me-2"></i>
                        <?= $settings['contact_email'] ?? $tenant['email'] ?>
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-phone me-2"></i>
                        <?= $settings['contact_phone'] ?? $tenant['phone'] ?>
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <?= $settings['contact_address'] ?? $tenant['address'] ?>
                    </div>
                    <div class="mt-4">
                        <?php if ($settings['social_facebook']): ?>
                            <a href="<?= $settings['social_facebook'] ?>" class="btn btn-light me-2"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['social_twitter']): ?>
                            <a href="<?= $settings['social_twitter'] ?>" class="btn btn-light me-2"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['social_instagram']): ?>
                            <a href="<?= $settings['social_instagram'] ?>" class="btn btn-light me-2"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['social_linkedin']): ?>
                            <a href="<?= $settings['social_linkedin'] ?>" class="btn btn-light"><i class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-white p-4 rounded">
                        <h4 class="mb-4">Send us a message</h4>
                        <form action="<?= APP_URL ?>/contact" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea>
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
                        <li><a href="#teachers">Teachers</a></li>
                        <li><a href="#courses">Courses</a></li>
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
