<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'All Records';

// ---- Search & filter ----
$search = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$allowed_statuses = ['Pending', 'In Progress', 'Completed'];

$records = [];
$queryError = '';

try {
    $sql = 'SELECT * FROM service_records WHERE 1=1';
    $params = [];

    if ($search !== '') {
        $sql .= ' AND (vehicle_number LIKE ? OR owner_name LIKE ? OR vehicle_model LIKE ?)';
        $like = '%' . $search . '%';
        array_push($params, $like, $like, $like);
    }

    if ($statusFilter !== '' && in_array($statusFilter, $allowed_statuses, true)) {
        $sql .= ' AND status = ?';
        $params[] = $statusFilter;
    }

    $sql .= ' ORDER BY service_date DESC, id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $records = $stmt->fetchAll();

    // Quick stats for the dashboard cards
    $totalRecords = $pdo->query('SELECT COUNT(*) FROM service_records')->fetchColumn();
    $pendingCount = $pdo->query("SELECT COUNT(*) FROM service_records WHERE status = 'Pending'")->fetchColumn();
    $completedCount = $pdo->query("SELECT COUNT(*) FROM service_records WHERE status = 'Completed'")->fetchColumn();
    $totalRevenue = $pdo->query("SELECT COALESCE(SUM(cost), 0) FROM service_records WHERE status = 'Completed'")->fetchColumn();

} catch (PDOException $e) {
    // Catch query errors gracefully instead of letting them crash the page
    $queryError = 'Something went wrong while loading records. Please try again later.';
    // In a real deployment you'd log $e->getMessage() to a file instead of showing it.
}

require 'includes/header.php';
?>

<?php if (isset($_GET['created'])): ?>
    <div class="alert alert-success alert-auto-dismiss">✅ Service record added successfully.</div>
<?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success alert-auto-dismiss">✅ Service record updated successfully.</div>
<?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success alert-auto-dismiss">🗑️ Service record deleted successfully.</div>
<?php endif; ?>

<?php if ($queryError): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($queryError) ?></div>
<?php endif; ?>

<?php if (!empty($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<!-- Stats cards -->
<div class="row mb-4 g-3">
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="text-muted small">Total Records</div>
            <h3 class="mb-0"><?= (int) ($totalRecords ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="text-muted small">Pending</div>
            <h3 class="mb-0 text-warning"><?= (int) ($pendingCount ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="text-muted small">Completed</div>
            <h3 class="mb-0 text-success"><?= (int) ($completedCount ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="text-muted small">Revenue (Completed)</div>
            <h3 class="mb-0">₹<?= number_format((float) ($totalRevenue ?? 0), 2) ?></h3>
        </div>
    </div>
</div>

<!-- Search & filter -->
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="q" class="form-control" placeholder="Search by vehicle number, owner, or model..."
               value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All Statuses</option>
            <?php foreach ($allowed_statuses as $s): ?>
                <option value="<?= $s ?>" <?= $s === $statusFilter ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-outline-primary w-100">Search / Filter</button>
    </div>
</form>

<?php if (empty($records) && !$queryError): ?>
    <p class="text-muted text-center py-5">No service records found. <a href="add_record.php">Add the first one.</a></p>
<?php elseif (!$queryError): ?>
    <div class="table-responsive table-records">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vehicle No.</th>
                    <th>Owner</th>
                    <th>Model</th>
                    <th>Service Type</th>
                    <th>Service Date</th>
                    <th>Cost</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= (int) $r['id'] ?></td>
                        <td><strong><?= htmlspecialchars($r['vehicle_number']) ?></strong></td>
                        <td><?= htmlspecialchars($r['owner_name']) ?></td>
                        <td><?= htmlspecialchars($r['vehicle_model']) ?></td>
                        <td><?= htmlspecialchars($r['service_type']) ?></td>
                        <td><?= htmlspecialchars($r['service_date']) ?></td>
                        <td>₹<?= number_format((float) $r['cost'], 2) ?></td>
                        <td><span class="badge <?= status_badge_class($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                        <td class="text-nowrap">
                            <a href="view_record.php?id=<?= (int) $r['id'] ?>" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="edit_record.php?id=<?= (int) $r['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="delete_record.php" class="d-inline"
                                  onsubmit="return confirmDelete('<?= htmlspecialchars($r['vehicle_number'], ENT_QUOTES) ?>');">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
