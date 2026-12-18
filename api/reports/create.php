<?php

require_once __DIR__ . '/../../db.php';

header('Content-Type: application/json; charset=utf-8');

// Standard JSON response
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

// Allow POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    sendResponse(405, 'Method not allowed.');
}

// Accept JSON only
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

if (stripos($contentType, 'application/json') !== 0) {
    sendResponse(415, 'Content-Type must be application/json.');
}

// Limit request size
if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 20000) {
    sendResponse(413, 'Request body is too large.');
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input) || json_last_error() !== JSON_ERROR_NONE) {
    sendResponse(400, 'Invalid JSON request.');
}

// Read and trim fields
$reporterName = trim($input['reporter_name'] ?? '');
$category     = trim($input['category'] ?? '');
$title        = trim($input['title'] ?? '');
$description  = trim($input['description'] ?? '');
$location     = trim($input['location'] ?? '');

$allowedCategories = [
    // Existing environmental categories
    'pollution',
    'waste',
    'wildlife',
    'water',
    'habitat',
    'other',

    // Oil and gas environmental risk pathways
    'accidental_release',
    'produced_water',
    'soil_groundwater',
    'air_emissions',
    'pipeline_transport',
    'industrial_waste'
];
// Validate required fields
if ($title === '' || $description === '' || $category === '') {
    sendResponse(422, 'Title, description and category are required.');
}

if (!in_array($category, $allowedCategories, true)) {
    sendResponse(422, 'Invalid report category.');
}

// Validate field lengths
if (strlen($title) > 200 ||
    strlen($description) > 10000 ||
    strlen($reporterName) > 150 ||
    strlen($location) > 255) {

    sendResponse(422, 'One or more fields exceed the allowed length.');
}

// Validate coordinates
$latitude = $input['latitude'] ?? null;
$longitude = $input['longitude'] ?? null;

if (($latitude === null) !== ($longitude === null)) {
    sendResponse(422, 'Both latitude and longitude must be provided together.');
}

if ($latitude !== null && $longitude !== null) {

    if (!is_numeric($latitude) || !is_numeric($longitude)) {
        sendResponse(422, 'Invalid coordinates.');
    }

    $latitude = (float) $latitude;
    $longitude = (float) $longitude;

    if ($latitude < -90 || $latitude > 90 ||
        $longitude < -180 || $longitude > 180) {

        sendResponse(422, 'Coordinates are outside the valid range.');
    }
}

try {

    // Generate unique report reference
    $reportCode = 'DHE-' . date('Ymd') . '-' .
                  strtoupper(bin2hex(random_bytes(4)));

    $sql = "INSERT INTO environmental_reports
            (
                report_code,
                reporter_name,
                category,
                title,
                description,
                location,
                latitude,
                longitude
            )
            VALUES
            (
                :report_code,
                :reporter_name,
                :category,
                :title,
                :description,
                :location,
                :latitude,
                :longitude
            )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':report_code'   => $reportCode,
        ':reporter_name' => $reporterName !== '' ? $reporterName : null,
        ':category'      => $category,
        ':title'         => $title,
        ':description'   => $description,
        ':location'      => $location !== '' ? $location : null,
        ':latitude'     => $latitude,
        ':longitude'    => $longitude
    ]);

    sendResponse(201, 'Environmental report submitted successfully.', [
        'report_code' => $reportCode,
        'report_id' => (int) $pdo->lastInsertId(),
        'status' => 'submitted'
    ]);

} catch (Throwable $e) {

    error_log('Environmental report API error: ' . $e->getMessage());

    sendResponse(500, 'Unable to submit the report. Please try again.');
}
