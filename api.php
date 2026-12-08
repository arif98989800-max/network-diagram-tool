<?php
header('Content-Type: application/json; charset=utf-8');

$dataFile = __DIR__ . DIRECTORY_SEPARATOR . 'diagram_data.json';
$action = $_GET['action'] ?? '';

if ($action === 'save') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        exit;
    }

    $decoded = json_decode(file_get_contents('php://input'), true);
    if (!is_array($decoded)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'รูปแบบข้อมูลไม่ถูกต้อง']);
        exit;
    }

    $encoded = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($encoded === false) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถแปลงข้อมูลเป็น JSON ได้']);
        exit;
    }

    if (is_file($dataFile) &&
        !copy($dataFile, __DIR__ . DIRECTORY_SEPARATOR . 'diagram_data.backup.json')) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถสำรองข้อมูลเดิมได้ จึงยกเลิกการบันทึก']);
        exit;
    }

    if (file_put_contents($dataFile, $encoded, LOCK_EX) === false) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถเขียนไฟล์ข้อมูลได้ กรุณาตรวจสอบสิทธิ์โฟลเดอร์']);
        exit;
    }

    echo json_encode(['status' => 'success', 'message' => 'บันทึกแผนผังและข้อมูล IT Asset เรียบร้อยแล้ว!']);
    exit;
}

if ($action === 'upload_underlay') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        exit;
    }

    if (!isset($_FILES['underlay']) || $_FILES['underlay']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'กรุณาเลือกไฟล์รูปแปลนที่ถูกต้อง']);
        exit;
    }

    $upload = $_FILES['underlay'];
    $maxBytes = 12 * 1024 * 1024;
    if (!is_uploaded_file($upload['tmp_name']) || $upload['size'] <= 0 ||
        $upload['size'] > $maxBytes) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ไฟล์ต้องมีขนาดไม่เกิน 12 MB']);
        exit;
    }

    $imageInfo = getimagesize($upload['tmp_name']);
    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $fileInfo->file($upload['tmp_name']);
    $extensions = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp'
    ];
    if ($imageInfo === false || !isset($extensions[$mime]) ||
        $imageInfo['mime'] !== $mime) {
        http_response_code(415);
        echo json_encode(['status' => 'error', 'message' => 'รองรับเฉพาะไฟล์ PNG, JPG และ WebP']);
        exit;
    }

    $uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($uploadDirectory) &&
        !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถสร้างโฟลเดอร์ uploads ได้']);
        exit;
    }

    try {
        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    } catch (Throwable $error) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถสร้างชื่อไฟล์ที่ปลอดภัยได้']);
        exit;
    }

    $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($upload['tmp_name'], $destination)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถบันทึกไฟล์รูปแปลนได้']);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'url' => 'uploads/' . $filename
    ]);
    exit;
}

if ($action === 'load') {
    if (is_file($dataFile)) {
        readfile($dataFile);
    } else {
        echo json_encode([
            'floors' => [],
            'currentFloorId' => null,
            'nodes' => [],
            'connections' => [],
            'walls' => [],
            'rooms' => []
        ]);
    }
    exit;
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
