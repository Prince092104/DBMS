<?php
include 'db_conn.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$date = $_POST['date'] ?? '';
$start_time = $_POST['start_time'] ?? '';
$end_time = $_POST['end_time'] ?? '';
$teacher_id = $_POST['teacher_id'] ?? '';
$status = $_POST['status'] ?? '';

if (empty($date) || empty($start_time) || empty($end_time) || empty($teacher_id) || empty($status)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Validate time format
if (!preg_match('/^\d{2}:\d{2}$/', $start_time) || !preg_match('/^\d{2}:\d{2}$/', $end_time)) {
    echo json_encode(['success' => false, 'message' => 'Invalid time format']);
    exit;
}

// Check if end time is after start time
if (strtotime($start_time) >= strtotime($end_time)) {
    echo json_encode(['success' => false, 'message' => 'End time must be after start time']);
    exit;
}

// Check if teacher exists
$teacher_check = $conn->prepare("SELECT username FROM teacher_info WHERE faculty_id = ?");
$teacher_check->bind_param("s", $teacher_id);
$teacher_check->execute();
$teacher_result = $teacher_check->get_result();

if ($teacher_result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Teacher not found']);
    exit;
}

$teacher_row = $teacher_result->fetch_assoc();
$teacher_name = $teacher_row['username'];

// Check for overlapping availabilities
$overlap_check = $conn->prepare("
    SELECT id FROM teacher_availability
    WHERE teacher_id = ? AND date = ? AND (
        (start_time <= ? AND end_time > ?) OR
        (start_time < ? AND end_time >= ?) OR
        (start_time >= ? AND end_time <= ?)
    )
");
$overlap_check->bind_param("ssssssss", $teacher_id, $date, $start_time, $start_time, $end_time, $end_time, $start_time, $end_time);
$overlap_check->execute();
$overlap_result = $overlap_check->get_result();

if ($overlap_result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Overlapping availability exists for this teacher and time']);
    exit;
}

// Insert new availability
$insert_stmt = $conn->prepare("
    INSERT INTO teacher_availability (date, start_time, end_time, teacher_id, teacher_name, status)
    VALUES (?, ?, ?, ?, ?, ?)
");
$insert_stmt->bind_param("ssssss", $date, $start_time, $end_time, $teacher_id, $teacher_name, $status);

if ($insert_stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to set availability: ' . $conn->error]);
}

$conn->close();
?>
