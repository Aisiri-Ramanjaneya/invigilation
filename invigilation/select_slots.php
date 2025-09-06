<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "if0_38248793"; 
$password = ""; 
$dbname = "f0_38248793_exam_invigilation"; 

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database Connection Failed"]));
}

// Fetch the slots, their status, and the assigned teacher's username
$sql = "SELECT r.room_number, r.block, r.floor, r.exam_date, 
               r.start_time, r.end_time, 
               CASE 
                   WHEN u.username IS NOT NULL THEN 'Booked' 
                   ELSE 'Not Booked' 
               END AS status, 
               u.username AS booked_by 
        FROM room_details r
        LEFT JOIN users u ON r.username = u.username";  // Changed 'assigned_teacher' to 'username'

$result = $conn->query($sql);
$slots = [];

while ($row = $result->fetch_assoc()) {
    $slots[] = $row;
}

echo json_encode($slots);

$conn->close();
?>
