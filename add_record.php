<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Add Service Record';
$errors = [];

// Default values so the form fields don't error out on first load
$form = [
    'vehicle_number' => '',
    'owner_name' => '',
    'vehicle_model' => '',
    'service_type' => '',
    'description' => '',
    'service_date' => date('Y-m-d'),
    'next_service_date' => '',
    'cost' => '',
    'status' => 'Pending',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Merge submitted values over the defaults so the form re-displays what the user typed
    foreach ($form as $key => $default) {
        $form[$key] = trim($_POST[$key] ?? $default);
    }

    $errors = validate_service_record($form);

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO service_records
                    (vehicle_number, owner_name, vehicle_model, service_type, description,
                     service_date, next_service_date, cost, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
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
            ]);

            header('Location: index.php?created=1');
            exit;
        } catch (PDOException $e) {
            // Handle query/database errors without crashing or exposing raw SQL errors
            $errors[] = 'Could not save the record due to a database error. Please try again.';
        }
    }
}

require 'includes/header.php';
?>

<h2 class="mb-4">Add a New Service Record</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card-form">
    <form method="POST" class="needs-validation" novalidate>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Vehicle Number <span class="required-star">*</span></label>
                <input type="text" name="vehicle_number" class="form-control" required
                       placeholder="e.g. TN-37-AB-1234" maxlength="20"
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
                       placeholder="e.g. Honda City" value="<?= htmlspecialchars($form['vehicle_model']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Service Type <span class="required-star">*</span></label>
                <select name="service_type" class="form-select" required>
                    <option value="">-- Select --</option>
                    <?php foreach (['Oil Change','Tire Replacement','Full Service','Brake Repair','Battery Replacement','Other'] as $t): ?>
                        <option value="<?= $t ?>" <?= $t === $form['service_type'] ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" maxlength="1000"
                      placeholder="Details of the work performed..."><?= htmlspecialchars($form['description']) ?></textarea>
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
                       value="<?= htmlspecialchars($form['next_service_date']) ?>">
                <div class="form-text">Optional - leave blank if not scheduled yet.</div>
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

        <button type="submit" class="btn btn-primary">Save Record</button>
        <a href="index.php" class="btn btn-link">Cancel</a>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
