<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Record Details';
$id = (int) ($_GET['id'] ?? 0);
$errorMsg = '';

try {
    $stmt = $pdo->prepare('SELECT * FROM service_records WHERE id = ?');
    $stmt->execute([$id]);
    $record = $stmt->fetch();
} catch (PDOException $e) {
    $record = false;
    $errorMsg = 'Could not load this record due to a database error.';
}

if (!$record && !$errorMsg) {
    header('Location: index.php');
    exit;
}

require 'includes/header.php';
?>

<?php if ($errorMsg): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
    <a href="index.php" class="btn btn-secondary">Back to All Records</a>
<?php else: ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Service Record #<?= (int) $record['id'] ?></h2>
        <span class="badge <?= status_badge_class($record['status']) ?> fs-6"><?= htmlspecialchars($record['status']) ?></span>
    </div>

    <div class="card-form">
        <dl class="row mb-0">
            <dt class="col-sm-4">Vehicle Number</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($record['vehicle_number']) ?></dd>

            <dt class="col-sm-4">Owner Name</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($record['owner_name']) ?></dd>

            <dt class="col-sm-4">Vehicle Model</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($record['vehicle_model']) ?></dd>

            <dt class="col-sm-4">Service Type</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($record['service_type']) ?></dd>

            <dt class="col-sm-4">Description</dt>
            <dd class="col-sm-8"><?= nl2br(htmlspecialchars($record['description'] ?: '—')) ?></dd>

            <dt class="col-sm-4">Service Date</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($record['service_date']) ?></dd>

            <dt class="col-sm-4">Next Service Date</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($record['next_service_date'] ?: 'Not scheduled') ?></dd>

            <dt class="col-sm-4">Cost</dt>
            <dd class="col-sm-8">₹<?= number_format((float) $record['cost'], 2) ?></dd>

            <dt class="col-sm-4">Record Created</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($record['created_at']) ?></dd>

            <dt class="col-sm-4">Last Updated</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($record['updated_at']) ?></dd>
        </dl>

        <div class="mt-3">
            <a href="edit_record.php?id=<?= (int) $record['id'] ?>" class="btn btn-primary">Edit</a>
            <a href="index.php" class="btn btn-secondary">Back to All Records</a>
        </div>
    </div>

<?php endif; ?>

<?php require 'includes/footer.php'; ?>
