<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .landing-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 50px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        .logo {
            font-size: 80px;
            color: #4F46E5;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="landing-card">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h1 class="mb-4">School ERP</h1>
        <p class="lead mb-4">Multi-Tenant School Management System</p>
        <p class="text-muted mb-4">A comprehensive solution for managing educational institutions</p>
        <div class="d-grid gap-3">
            <a href="<?= APP_URL ?>/login" class="btn btn-primary btn-lg">
                <i class="fas fa-sign-in-alt me-2"></i> Admin Login
            </a>
            <a href="<?= APP_URL ?>/login" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-user me-2"></i> Parent Login
            </a>
        </div>
        <hr class="my-4">
        <p class="text-muted small mb-0">
            <i class="fas fa-info-circle me-1"></i>
            Access your school's portal by using your school's subdomain
        </p>
    </div>
</body>
</html>
