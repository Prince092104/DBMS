<?php
header('Content-Type: application/json');

// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "appointment_booking";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['error' => 'Connection failed: ' . $conn->connect_error]);
    exit;
}

// Retrieve all assignments
$assignments_query = "SELECT ta.id, ai.username, ai.faculty_id, ta.area FROM teacher_assignments ta JOIN admin_info ai ON ta.teacher_id = ai.id ORDER BY ta.area, ai.username";
$assignments_result = $conn->query($assignments_query);

$assignments = [];
if ($assignments_result->num_rows > 0) {
    while ($row = $assignments_result->fetch_assoc()) {
        $assignments[] = $row;
    }
}

$conn->close();

echo json_encode($assignments);
?>
