<?php
session_start();
$teacher_id = $_SESSION['user_id']; // Assuming teacher ID is stored in session

$conn = new mysqli("localhost", "if0_38248793", "", "f0_38248793_exam_invigilation");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$slots = $_POST['slots'];

foreach ($slots as $slot_id) {
    $stmt = $conn->prepare("INSERT INTO teacher_slots (teacher_id, slot_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $teacher_id, $slot_id);
    $stmt->execute();
}

echo "Slots successfully booked!";

$conn->close();
?>
