<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "appointment_booking";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['assignment_id'])) {
    $assignment_id = $_POST['assignment_id'];

    // Delete the assignment
    $delete_query = "DELETE FROM teacher_assignments WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $assignment_id);
    if ($stmt->execute()) {
        echo '<script>alert("Assignment removed successfully!"); window.location.href = "assign_teachers.php";</script>';
    } else {
        echo '<script>alert("Error removing assignment.");</script>';
    }
    $stmt->close();
}

$conn->close();
?>
