<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Fee Payments</h4>
            <a href="<?= APP_URL ?>/fees" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Fees
            </a>
        </div>
        
        <div class="stat-card mb-4">
            <h5 class="mb-3">Record New Payment</h5>
            <form method="POST" action="<?= APP_URL ?>/fees/payments">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Student Fee *</label>
                        <select name="student_fee_id" class="form-select" required>
                            <option value="">Select Pending Fee</option>
                            <?php foreach ($pending_fees as $fee): ?>
                            <option value="<?= $fee['id'] ?>">
                                <?= htmlspecialchars($fee['student_name']) ?> - <?= htmlspecialchars($fee['fee_name']) ?> (Balance: <?= number_format($fee['balance'], 2) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Amount *</label>
                        <input type="number" name="amount" class="form-control" required step="0.01" min="0">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Payment Method *</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="card">Card</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Payment Date *</label>
                        <input type="date" name="payment_date" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Transaction ID</label>
                        <input type="text" name="transaction_id" class="form-control">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks" class="form-control" rows="2"></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Record Payment
                </button>
            </form>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-3">Payment History</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Student</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Transaction ID</th>
                            <th>Received By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= $payment['payment_date'] ?></td>
                            <td><?= htmlspecialchars($payment['student_name']) ?></td>
                            <td><?= number_format($payment['amount'], 2) ?></td>
                            <td><?= ucfirst($payment['payment_method']) ?></td>
                            <td><?= htmlspecialchars($payment['transaction_id'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($payment['received_by_name']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No payment records found</td>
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
