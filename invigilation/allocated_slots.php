<?php
require_once 'db.php';
session_start();

if (isset($_SESSION['username'])) {  // Use 'username' instead of 'user_id'
    $username = $_SESSION['username'];

    // Modify the query to JOIN the users table and fetch the teacher's name using 'username'
    $stmt = $conn->prepare("SELECT rd.id, rd.room_number, rd.status, rd.username AS assigned_teacher, 
                rd.exam_date, rd.exam_day, rd.start_time, rd.duration, rd.end_time, rd.block, rd.floor
            FROM room_details rd
            WHERE rd.username = ?");

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $slots = array();
        while ($row = $result->fetch_assoc()) {
            $slots[] = $row;
        }
        header('Content-Type: application/js.on'); // CRUCIAL
        echo json_encode($slots);
    } else {
        header('Content-Type: application/json'); // CRUCIAL
        echo json_encode(array('message' => 'No slots allocated for this user.'));
    }
    $stmt->close();

} else {  // User NOT logged in
    header('Content-Type: application/json'); // CRUCIAL
    echo json_encode(array('login_required' => true, 'message' => 'Login required'));
}

$conn->close();
?>
