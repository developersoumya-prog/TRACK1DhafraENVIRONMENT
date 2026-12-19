
<?php

require_once __DIR__ . '/../../db.php';
require_once '../../auth.php';
requireAdmin();

header('Content-Type: application/json; charset=utf-8');

function sendResponse($status, $message, $data = null)
{
    http_response_code($status);

    echo json_encode([
        'success' => $status >= 200 && $status < 300,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// GET method only
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    sendResponse(405, 'Method not allowed.');
}

// Filters
$category = trim($_GET['category'] ?? '');
$status = trim($_GET['status'] ?? '');
$search = trim($_GET['search'] ?? '');

if (strlen($search) > 100) {
    sendResponse(422, 'Search text is too long.');
}

// Allowed categories

$allowedCategories = [
    // Existing categories
    'pollution',
    'waste',
    'wildlife',
    'water',
    'habitat',
    'other',

    // Oil & Gas environmental categories
    'accidental_release',
    'produced_water',
    'soil_groundwater',
    'air_emissions',
    'pipeline_transport',
    'industrial_waste'
];


$allowedStatuses = [
    'submitted',
    'under_review',
    'in_progress',
    'resolved',
    'rejected'
];

if ($category !== '' &&
    !in_array($category, $allowedCategories, true)) {
    sendResponse(422, 'Invalid category filter.');
}

if ($status !== '' &&
    !in_array($status, $allowedStatuses, true)) {
    sendResponse(422, 'Invalid status filter.');
}

// Pagination
$page = filter_var(
    $_GET['page'] ?? 1,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$limit = filter_var(
    $_GET['limit'] ?? 10,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 50]]
);

if ($page === false || $limit === false) {
    sendResponse(422, 'Invalid pagination parameters.');
}

$offset = ($page - 1) * $limit;

try {

    $conditions = [];
    $params = [];

    if ($category !== '') {
        $conditions[] = 'category = :category';
        $params[':category'] = $category;
    }

    if ($status !== '') {
        $conditions[] = 'status = :status';
        $params[':status'] = $status;
    }

    // Search across report fields
    if ($search !== '') {

        $conditions[] = "(
            report_code LIKE :search_code
            OR title LIKE :search_title
            OR reporter_name LIKE :search_reporter
            OR location LIKE :search_location
        )";

        $searchTerm = '%' . $search . '%';

        $params[':search_code'] = $searchTerm;
        $params[':search_title'] = $searchTerm;
        $params[':search_reporter'] = $searchTerm;
        $params[':search_location'] = $searchTerm;
    }

    $where = '';

    if (!empty($conditions)) {
        $where = ' WHERE ' . implode(' AND ', $conditions);
    }

    // Count matching records
    $countSql = "
        SELECT COUNT(*)
        FROM environmental_reports
        $where
    ";

    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);

    $totalRecords = (int) $countStmt->fetchColumn();

    // Fetch paginated reports
    $sql = "
        SELECT
            id,
            report_code,
            reporter_name,
            category,
            title,
            description,
            location,
            latitude,
            longitude,
            status,
            created_at,
            updated_at
        FROM environmental_reports
        $where
        ORDER BY created_at DESC, id DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $pdo->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    $reports = $stmt->fetchAll();

    sendResponse(200, 'Reports retrieved successfully.', [
        'pagination' => [
            'current_page' => $page,
            'per_page' => $limit,
            'total_records' => $totalRecords,
            'total_pages' => (int) ceil($totalRecords / $limit)
        ],
        'reports' => $reports
    ]);

} catch (Throwable $e) {

    error_log('Environmental report listing error: ' . $e->getMessage());

    sendResponse(500, 'Unable to retrieve reports.');
}
