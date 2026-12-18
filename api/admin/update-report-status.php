
<?php
require_once '../../db.php';
require_once '../../auth.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
    exit;
}

requireAdmin();

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid JSON input.'
    ]);
    exit;
}

$reportId = filter_var(
    $input['report_id'] ?? null,
    FILTER_VALIDATE_INT
);

$newStatus = $input['status'] ?? '';

$allowedStatuses = [
    'submitted',
    'under_review',
    'in_progress',
    'resolved',
    'rejected'
];

if (!$reportId || !in_array($newStatus, $allowedStatuses, true)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Valid report ID and status are required.'
    ]);
    exit;
}

try {
    $pdo->beginTransaction();

    // Lock the report row during the update
    $stmt = $pdo->prepare(
        "SELECT id, status
         FROM environmental_reports
         WHERE id = ?
         FOR UPDATE"
    );

    $stmt->execute([$reportId]);
    $report = $stmt->fetch();

    if (!$report) {
        $pdo->rollBack();

        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Report not found.'
        ]);
        exit;
    }

    $oldStatus = $report['status'];

    if ($oldStatus === $newStatus) {
        $pdo->rollBack();

        echo json_encode([
            'success' => true,
            'message' => 'Report already has this status.'
        ]);
        exit;
    }

    // Update report status
    $stmt = $pdo->prepare(
        "UPDATE environmental_reports
         SET status = ?, updated_at = CURRENT_TIMESTAMP
         WHERE id = ?"
    );

    $stmt->execute([$newStatus, $reportId]);

    // Record the status change
    $stmt = $pdo->prepare(
        "INSERT INTO environmental_report_logs
         (report_id, admin_id, old_status, new_status)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $reportId,
        $_SESSION['admin_id'],
        $oldStatus,
        $newStatus
    ]);

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Report status updated successfully.',
        'data' => [
            'report_id' => $reportId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to update report status.'
    ]);
}
