<?php
header('Content-Type: application/json');
session_start();

$host = "localhost";
$user = "if0_38248793"; 
$password = ""; 
$dbname = "f0_38248793_exam_invigilation"; 

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database Connection Failed: " . $conn->connect_error]));
}

// **1️⃣ Debug: Log Incoming Data**
$raw_data = file_get_contents("php://input");
error_log("Received Data: " . $raw_data); // Debugging

if (!$raw_data) {
    die(json_encode(["error" => "No data received."]));
}

$data = json_decode($raw_data, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die(json_encode(["error" => "Invalid JSON format: " . json_last_error_msg()]));
}

// **2️⃣ Debug: Log Parsed Data**
error_log("Parsed Data: " . print_r($data, true));

if (!isset($data["slots"]) || empty($data["slots"])) {
    die(json_encode(["error" => "No slots selected."]));
}

// **3️⃣ Debug: Check Teacher Username**
if (!isset($_SESSION['username'])) {
    die(json_encode(["error" => "User not logged in."]));
}

$username = $_SESSION['username']; // Get the logged-in teacher's username
error_log("Teacher Booking: " . $username);

$slots = $data["slots"];

foreach ($slots as $room_number) {
    // **4️⃣ Debug: Check Slot Availability**
    $sql_check = "SELECT status FROM room_details WHERE room_number = ? AND status = 'available'";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $room_number);
    $stmt_check->execute();
    $stmt_check->store_result();
    error_log("Checking Room: " . $room_number . " - Found Rows: " . $stmt_check->num_rows);

    if ($stmt_check->num_rows > 0) {
        // Slot is available, update it
        $sql_update = "UPDATE room_details SET status = 'booked', username = ? WHERE room_number = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ss", $username, $room_number);

        if (!$stmt_update->execute()) {
            die(json_encode(["error" => "Failed to book slot for room $room_number. MySQL Error: " . $conn->error]));
        }
        
        $stmt_update->close();
    } else {
        die(json_encode(["error" => "Slot $room_number is already booked."]));
    }

    $stmt_check->close();
}

// Fetch updated slots
$sql = "SELECT room_number, status, block, floor, exam_date, start_time, end_time, username FROM room_details";
$result = $conn->query($sql);
$updatedSlots = [];

while ($row = $result->fetch_assoc()) {
    $updatedSlots[] = $row;
}

echo json_encode([
    "message" => "Slots booked successfully.",
    "updatedSlots" => $updatedSlots
]);

$conn->close();
?>
