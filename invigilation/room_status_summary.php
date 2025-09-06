<?php

require_once 'db.php'; // Include your database connection file

// Test database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // echo "Connected successfully to database."; // Uncomment for debugging
}

// SQL query to fetch room details and count booked/remaining rooms
$sql = "SELECT 
            COUNT(CASE WHEN status = 'Booked' THEN 1 END) AS booked_rooms, 
            COUNT(CASE WHEN status <> 'Booked' THEN 1 END) AS remaining_rooms 
        FROM room_details"; 

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $booked_rooms = $row['booked_rooms'];
  $remaining_rooms = $row['remaining_rooms'];

  echo "<h2>Room Status</h2>";
  echo "<p>Booked Rooms: " . $booked_rooms . "</p>";
  echo "<p>Remaining Rooms: " . $remaining_rooms . "</p>"; 
} else {
  echo "<p>Error: Could not fetch room status summary.</p>"; 
}

$conn->close();

?>