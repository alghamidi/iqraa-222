<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4F46E5;
            --secondary-color: #10B981;
            --sidebar-width: 250px;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
        }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, var(--primary-color) 0%, #3730a3 100%);
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-menu {
            padding: 20px 0;
        }
        .sidebar-menu a {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: all 0.3s;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 4px solid var(--secondary-color);
        }
        .sidebar-menu a i {
            width: 25px;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        .top-navbar {
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0"><i class="fas fa-graduation-cap"></i> <?= $settings['system_name'] ?? APP_NAME ?></h4>
            <?php if (isset($user['tenant_name'])): ?>
                <small class="text-white-50"><?= $user['tenant_name'] ?></small>
            <?php endif; ?>
        </div>
        <div class="sidebar-menu">
            <a href="<?= APP_URL ?>/dashboard" class="<?= $_SERVER['REQUEST_URI'] == '/school_erp/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
            
            <?php if ($role === 'super_admin'): ?>
                <a href="<?= APP_URL ?>/tenants">
                    <i class="fas fa-building"></i> Tenants
                </a>
            <?php endif; ?>
            
            <a href="<?= APP_URL ?>/users">
                <i class="fas fa-users"></i> Users
            </a>
            
            <a href="<?= APP_URL ?>/roles">
                <i class="fas fa-shield-alt"></i> Roles & Permissions
            </a>
            
            <a href="<?= APP_URL ?>/students">
                <i class="fas fa-user-graduate"></i> Students
            </a>
            
            <a href="<?= APP_URL ?>/teachers">
                <i class="fas fa-chalkboard-teacher"></i> Teachers
            </a>
            
            <a href="<?= APP_URL ?>/faculties">
                <i class="fas fa-university"></i> Faculties
            </a>
            
            <a href="<?= APP_URL ?>/departments">
                <i class="fas fa-sitemap"></i> Departments
            </a>
            
            <a href="<?= APP_URL ?>/classes">
                <i class="fas fa-door-open"></i> Classes
            </a>
            
            <a href="<?= APP_URL ?>/subjects">
                <i class="fas fa-book"></i> Subjects
            </a>
            
            <a href="<?= APP_URL ?>/attendance">
                <i class="fas fa-clipboard-check"></i> Attendance
            </a>
            
            <a href="<?= APP_URL ?>/exams">
                <i class="fas fa-file-alt"></i> Exams
            </a>
            
            <a href="<?= APP_URL ?>/fees">
                <i class="fas fa-dollar-sign"></i> Fees
            </a>
            
            <a href="<?= APP_URL ?>/reports">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
            
            <?php if ($role === 'branch_admin' || $role === 'super_admin'): ?>
                <a href="<?= APP_URL ?>/cms">
                    <i class="fas fa-cog"></i> CMS Settings
                </a>
                
                <a href="<?= APP_URL ?>/report-sheets">
                    <i class="fas fa-file-alt"></i> Report Sheets
                </a>
                
                <a href="<?= APP_URL ?>/bulk-results">
                    <i class="fas fa-upload"></i> Bulk Import
                </a>
                
                <a href="<?= APP_URL ?>/registration-tokens">
                    <i class="fas fa-ticket-alt"></i> Reg Tokens
                </a>
                
                <a href="<?= APP_URL ?>/payment-types">
                    <i class="fas fa-credit-card"></i> Payment Types
                </a>
                
                <a href="<?= APP_URL ?>/application-forms/applications">
                    <i class="fas fa-user-plus"></i> Applications
                </a>
                
                <a href="<?= APP_URL ?>/payment-gateway/settings">
                    <i class="fas fa-money-bill"></i> Payment Gateway
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0"><?= $title ?? 'Dashboard' ?></h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= APP_URL ?>" target="_blank" class="btn btn-outline-primary">
                    <i class="fas fa-globe"></i> View Website
                </a>
                
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="badge bg-danger">3</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Notification 1</a></li>
                        <li><a class="dropdown-item" href="#">Notification 2</a></li>
                        <li><a class="dropdown-item" href="#">Notification 3</a></li>
                    </ul>
                </div>
                
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <?php if ($user['avatar']): ?>
                            <img src="<?= $user['avatar'] ?>" class="user-avatar" alt="User">
                        <?php else: ?>
                            <div class="user-avatar bg-primary d-flex align-items-center justify-content-center text-white">
                                <?= strtoupper(substr($user['first_name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <span><?= $user['first_name'] ?> <?= $user['last_name'] ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= APP_URL ?>/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Flash Messages -->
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
        
        <!-- Content -->
        <main>
            <?= $content ?? '' ?>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Ensure forms submit properly
        document.addEventListener('DOMContentLoaded', function() {
            // Handle form submissions
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    // Allow default form submission
                });
            });
            
            // Handle select dropdowns
            const selects = document.querySelectorAll('select');
            selects.forEach(select => {
                select.addEventListener('change', function() {
                    // Select change handling
                });
            });
            
            // Handle button clicks
            const buttons = document.querySelectorAll('button[type="submit"]');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Allow default button behavior
                });
            });
        });
    </script>
</body>
</html>
