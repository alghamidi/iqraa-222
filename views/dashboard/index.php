<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Welcome to <?= APP_NAME ?>! This is your dashboard.
        </div>
    </div>
</div>

<div class="row">
    <?php if ($role === 'super_admin'): ?>
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Tenants</h6>
                        <h3 class="mb-0"><?= $stats['total_tenants'] ?></h3>
                    </div>
                    <div class="stat-icon bg-primary text-white">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Users</h6>
                        <h3 class="mb-0"><?= $stats['total_users'] ?></h3>
                    </div>
                    <div class="stat-icon bg-success text-white">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Students</h6>
                    <h3 class="mb-0"><?= $stats['total_students'] ?></h3>
                </div>
                <div class="stat-icon bg-info text-white">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Teachers</h6>
                    <h3 class="mb-0"><?= $stats['total_teachers'] ?></h3>
                </div>
                <div class="stat-icon bg-warning text-white">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>
    </div>
    
    <?php if ($role !== 'super_admin'): ?>
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Classes</h6>
                        <h3 class="mb-0"><?= $stats['total_classes'] ?></h3>
                    </div>
                    <div class="stat-icon bg-danger text-white">
                        <i class="fas fa-door-open"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Subjects</h6>
                        <h3 class="mb-0"><?= $stats['total_subjects'] ?></h3>
                    </div>
                    <div class="stat-icon bg-secondary text-white">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="stat-card">
            <h5 class="mb-4">Recent Activities</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>User</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><i class="fas fa-plus-circle text-success"></i> New student enrolled</td>
                            <td>John Doe</td>
                            <td>2 hours ago</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-edit text-primary"></i> Attendance marked</td>
                            <td>Jane Smith</td>
                            <td>3 hours ago</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-file-alt text-info"></i> Exam results published</td>
                            <td>Admin</td>
                            <td>5 hours ago</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-dollar-sign text-success"></i> Fee payment received</td>
                            <td>Accountant</td>
                            <td>1 day ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <h5 class="mb-4">Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="<?= APP_URL ?>/students/create" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Add Student
                </a>
                <a href="<?= APP_URL ?>/teachers/create" class="btn btn-success">
                    <i class="fas fa-chalkboard-teacher"></i> Add Teacher
                </a>
                <a href="<?= APP_URL ?>/attendance/mark" class="btn btn-info">
                    <i class="fas fa-clipboard-check"></i> Mark Attendance
                </a>
                <a href="<?= APP_URL ?>/fees/payments" class="btn btn-warning">
                    <i class="fas fa-dollar-sign"></i> Collect Fees
                </a>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
