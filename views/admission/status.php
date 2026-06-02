<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        .navbar {
            background: #4F46E5;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= APP_URL ?>">
                <i class="fas fa-graduation-cap"></i> School ERP
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow">
                    <div class="card-body text-center py-5">
                        <?php if ($is_open): ?>
                            <div class="text-success mb-4">
                                <i class="fas fa-check-circle fa-5x"></i>
                            </div>
                            <h2 class="text-success mb-3">Admission is Open</h2>
                            <p class="lead mb-4"><?= $admission_period ? 'Current Period: ' . htmlspecialchars($admission_period) : '' ?></p>
                            <?php if ($admission_message): ?>
                                <div class="alert alert-info">
                                    <?= nl2br(htmlspecialchars($admission_message)) ?>
                                </div>
                            <?php endif; ?>
                            <a href="<?= APP_URL ?>/admission" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Apply Now
                            </a>
                        <?php else: ?>
                            <div class="text-warning mb-4">
                                <i class="fas fa-times-circle fa-5x"></i>
                            </div>
                            <h2 class="text-warning mb-3">Admission is Closed</h2>
                            <p class="lead mb-4"><?= $admission_period ? 'Last Period: ' . htmlspecialchars($admission_period) : '' ?></p>
                            <?php if ($admission_message): ?>
                                <div class="alert alert-info">
                                    <?= nl2br(htmlspecialchars($admission_message)) ?>
                                </div>
                            <?php endif; ?>
                            <p class="text-muted">Please check back later for admission announcements.</p>
                        <?php endif; ?>
                        
                        <hr class="my-4">
                        
                        <a href="<?= APP_URL ?>" class="btn btn-secondary">
                            <i class="fas fa-home"></i> Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
