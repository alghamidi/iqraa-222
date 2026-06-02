<?php ob_start(); ?>
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Manage Sliders</h4>
            <div>
                <a href="<?= APP_URL ?>/cms" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
        
        <?php if (Session::hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= Session::getFlash('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="stat-card mb-4">
            <h5 class="mb-4">Add New Slider</h5>
            <form method="POST" action="<?= APP_URL ?>/cms/sliders">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Order Index</label>
                        <input type="number" name="order_index" class="form-control" value="0">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <textarea name="subtitle" class="form-control" rows="2"></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image" class="form-control">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Link URL</label>
                        <input type="text" name="link" class="form-control">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Slider
                </button>
            </form>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-4">Existing Sliders</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Title</th>
                            <th>Subtitle</th>
                            <th>Image</th>
                            <th>Link</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sliders as $slider): ?>
                        <tr>
                            <td><?= $slider['order_index'] ?></td>
                            <td><?= htmlspecialchars($slider['title']) ?></td>
                            <td><?= htmlspecialchars(substr($slider['subtitle'] ?? '', 0, 50)) ?>...</td>
                            <td><?= htmlspecialchars($slider['image']) ?></td>
                            <td><?= htmlspecialchars($slider['link']) ?></td>
                            <td>
                                <span class="badge bg-<?= $slider['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= ucfirst($slider['status']) ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="<?= APP_URL ?>/cms/sliders/delete/<?= $slider['id'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($sliders)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No sliders found</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
