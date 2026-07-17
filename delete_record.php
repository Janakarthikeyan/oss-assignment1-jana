<?php
require_once 'config.php';

// Only accept POST requests to avoid accidental deletion via a bare GET link
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        try {
            $stmt = $pdo->prepare('DELETE FROM service_records WHERE id = ?');
            $stmt->execute([$id]);
            header('Location: index.php?deleted=1');
            exit;
        } catch (PDOException $e) {
            // Redirect with a generic error rather than exposing SQL details
            header('Location: index.php?error=' . urlencode('Could not delete the record. Please try again.'));
            exit;
        }
    }
}

header('Location: index.php');
exit;
