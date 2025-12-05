<?php
include 'db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'update';

    if ($action === 'update') {
        $time = $_POST['time'];
        $day = $_POST['day'];
        $status = $_POST['status'];

        // Validate inputs
        $valid_days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        if (!in_array($day, $valid_days) || !in_array($status, ['NIL', 'CLASS', 'Break'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
            exit;
        }

        // Update the database
        $sql = "UPDATE timetable SET $day = ? WHERE time = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $status, $time);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database update failed']);
        }

        $stmt->close();
    } elseif ($action === 'insert') {
        $time = $_POST['time'];
        $monday = $_POST['monday'] ?? 'NIL';
        $tuesday = $_POST['tuesday'] ?? 'NIL';
        $wednesday = $_POST['wednesday'] ?? 'NIL';
        $thursday = $_POST['thursday'] ?? 'NIL';
        $friday = $_POST['friday'] ?? 'NIL';

        // Validate time format (simple check)
        if (!preg_match('/^\d{1,2}:\d{2}(am|pm)-\d{1,2}:\d{2}(am|pm)$/', $time)) {
            echo json_encode(['success' => false, 'message' => 'Invalid time format']);
            exit;
        }

        // Insert new row
        $sql = "INSERT INTO timetable (time, monday, tuesday, wednesday, thursday, friday) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $time, $monday, $tuesday, $wednesday, $thursday, $friday);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database insert failed']);
        }

        $stmt->close();
    } elseif ($action === 'delete') {
        $time = $_POST['time'];

        // Delete the row
        $sql = "DELETE FROM timetable WHERE time = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $time);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database delete failed']);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }

    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
