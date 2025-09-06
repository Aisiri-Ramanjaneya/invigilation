<?php
// Database connection
$servername = "localhost"; // Update with your server
$username = "if0_38248793";        // Update with your username
$password = "";            // Update with your password
$dbname = "f0_38248793_exam_invigilation"; // Update with your database name

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Decode the JSON data from the client-side
    $roomData = json_decode(file_get_contents("php://input"), true);

    if (!empty($roomData)) {
        $numStudents = $roomData['numStudents'] ?? 0;
        $roomCapacity = $roomData['roomCapacity'] ?? 1;
        $rooms = $roomData['rooms'] ?? [];

        // Insert general details
        $stmt = $conn->prepare("INSERT INTO general_details (num_students, room_capacity) VALUES (?, ?)");
        $stmt->bind_param("ii", $numStudents, $roomCapacity);
        $stmt->execute();
        $generalId = $stmt->insert_id; // Get the ID of the inserted general details
        $stmt->close();

        // Insert room details
        $stmt = $conn->prepare("
            INSERT INTO room_details 
            (general_id, room_number, exam_date, exam_day, start_time, duration, end_time, block, floor) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($rooms as $room) {
            $stmt->bind_param(
                "issssdsss",
                $generalId,
                $room['roomNumber'],
                $room['examDate'],
                $room['examDay'],
                $room['startTime'],
                $room['duration'],
                $room['endTime'],
                $room['block'],
                $room['floor']
            );
            $stmt->execute();
        }
        $stmt->close();

        echo json_encode(["status" => "success", "message" => "Room allocation saved successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "No data received."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}

$conn->close();
?>
