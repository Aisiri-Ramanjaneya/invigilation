<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';

if (isset($_POST['roomId'])) {
    $roomId = $_POST['roomId'];
    error_log("Room ID received (confirm_allocation.php): " . $roomId);

    $updateSql = "UPDATE room_details SET status = 'Confirmed' WHERE id = ?";

    try {
        $stmt = $conn->prepare($updateSql);
        if ($stmt === false) {
            throw new Exception("Error preparing statement: " . $conn->error);
        }

        $stmt->bind_param("i", $roomId);
        $result = $stmt->execute();

        if ($result) {
            $response = array('success' => true);
        } else {
            throw new Exception("Error confirming allocation: " . $stmt->error);
        }

        $stmt->close();

    } catch (Exception $e) {
        $response = array('success' => false, 'message' => $e->getMessage());
        error_log($e->getMessage());
    }

    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    $response = array('success' => false, 'message' => 'No roomId provided.');
    header('Content-Type: application/json');
    echo json_encode($response);
}

$conn->close();
?>