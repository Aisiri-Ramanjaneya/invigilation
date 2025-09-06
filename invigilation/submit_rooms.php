<?php
// submit_rooms.php

// Database credentials
$servername = "localhost"; // Your database server (e.g., localhost)
$username = "if0_38248793"; // Your database username
$password = ""; // Your database password
$dbname = "f0_38248793_exam_invigilation"; // Your database name

// Create a connection to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read the POST request body
$data = json_decode(file_get_contents("php://input"), true);

// Check if rooms data is provided
if (isset($data['rooms']) && is_array($data['rooms'])) {
    // Insert general details first
    $num_students = $data['num_students'];  // Get the number of students from the data
    $room_capacity = $data['room_capacity'];  // Get the room capacity from the data

    // Insert into general_details table
    $stmt = $conn->prepare("INSERT INTO general_details (num_students, room_capacity) VALUES (?, ?)");
    $stmt->bind_param("ii", $num_students, $room_capacity);
    
    if (!$stmt->execute()) {
        echo json_encode(['message' => 'Error saving general details', 'error' => $stmt->error]);
        exit;
    }
    // Get the ID of the inserted general details record
    $general_id = $stmt->insert_id;

    // Prepare and insert room details
    $rooms = $data['rooms'];
    foreach ($rooms as $room) {
        $stmt = $conn->prepare("INSERT INTO room_details (general_id, room_number, exam_date, exam_day, start_time, duration, end_time, block, floor) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssisss", 
            $general_id, 
            $room['roomNumber'], 
            $room['examDate'], 
            $room['examDay'], 
            $room['startTime'], 
            $room['duration'], 
            $room['endTime'], 
            $room['block'], 
            $room['floor']
        );

        // Execute the statement
        if (!$stmt->execute()) {
            echo json_encode(['message' => 'Error saving room details', 'error' => $stmt->error]);
            exit;
        }
    }

    // If everything was successful
    echo json_encode(['message' => 'Room allocation saved successfully']);
} else {
    echo json_encode(['message' => 'No room data provided']);
}

$conn->close();
?>
