<?php
include 'db_conn.php';

header('Content-Type: application/json');

$sql = "SELECT id, date, start_time, end_time, teacher_name, status FROM teacher_availability ORDER BY date, start_time";
$result = $conn->query($sql);

$availabilities = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $availabilities[] = $row;
    }
}

echo json_encode($availabilities);
$conn->close();
?>
