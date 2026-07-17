<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Edit Service Record';
$errors = [];
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// ---- Fetch the existing record ----
try {
    $stmt = $pdo->prepare('SELECT * FROM service_records WHERE id = ?');
    $stmt->execute([$id]);
    $record = $stmt->fetch();
} catch (PDOException $e) {
    $record = false;
    $errors[] = 'Could not load the record due to a database error.';
}

if (!$record) {
    // Invalid id or record doesn't exist - send the user back to the list
    header('Location: index.php');
    exit;
}

$form = $record;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['vehicle_number','owner_name','vehicle_model','service_type','description',
              'service_date','next_service_date','cost','status'] as $key) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    $errors = validate_service_record($form);

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE service_records
                 SET vehicle_number = ?, owner_name = ?, vehicle_model = ?, service_type = ?,
                     description = ?, service_date = ?, next_service_date = ?, cost = ?, status = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                $form['vehicle_number'],
                $form['owner_name'],
                $form['vehicle_model'],
                $form['service_type'],
                $form['description'],
                $form['service_date'],
                $form['next_service_date'] ?: null,
                $form['cost'],
                $form['status'],
                $id,
            ]);

            header('Location: index.php?updated=1');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Could not update the record due to a database error. Please try again.';
        }
    }
}

require 'includes/header.php';
?>

<h2 class="mb-4">Edit Service Record #<?= $id ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card-form">
    <form method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Vehicle Number <span class="required-star">*</span></label>
                <input type="text" name="vehicle_number" class="form-control" required maxlength="20"
                       value="<?= htmlspecialchars($form['vehicle_number']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Owner Name <span class="required-star">*</span></label>
                <input type="text" name="owner_name" class="form-control" required maxlength="100"
                       value="<?= htmlspecialchars($form['owner_name']) ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Vehicle Model <span class="required-star">*</span></label>
                <input type="text" name="vehicle_model" class="form-control" required maxlength="100"
                       value="<?= htmlspecialchars($form['vehicle_model']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Service Type <span class="required-star">*</span></label>
                <select name="service_type" class="form-select" required>
                    <?php foreach (['Oil Change','Tire Replacement','Full Service','Brake Repair','Battery Replacement','Other'] as $t): ?>
                        <option value="<?= $t ?>" <?= $t === $form['service_type'] ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" maxlength="1000"><?= htmlspecialchars($form['description'] ?? '') ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Service Date <span class="required-star">*</span></label>
                <input type="date" name="service_date" class="form-control" required
                       value="<?= htmlspecialchars($form['service_date']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Next Service Date</label>
                <input type="date" name="next_service_date" class="form-control"
                       value="<?= htmlspecialchars($form['next_service_date'] ?? '') ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Cost (₹) <span class="required-star">*</span></label>
                <input type="number" name="cost" class="form-control" required min="0" step="0.01"
                       value="<?= htmlspecialchars($form['cost']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status <span class="required-star">*</span></label>
                <select name="status" class="form-select" required>
                    <?php foreach (['Pending','In Progress','Completed'] as $s): ?>
                        <option value="<?= $s ?>" <?= $s === $form['status'] ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Record</button>
        <a href="index.php" class="btn btn-link">Cancel</a>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
