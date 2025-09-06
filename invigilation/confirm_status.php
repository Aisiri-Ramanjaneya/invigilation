<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';

if (isset($_POST['roomId'])) {
    $roomId = $_POST['roomId'];
    $response = array(); // Initialize an empty response array

    try {
        $conn->begin_transaction(); // Start a transaction for atomicity

        $updateSql = "UPDATE room_details SET status = 'Confirmed' WHERE id = ?";
        $stmtUpdate = $conn->prepare($updateSql);

        if ($stmtUpdate === false) {
            throw new Exception("Error preparing update statement: " . $conn->error);
        }

        $stmtUpdate->bind_param("i", $roomId);
        $stmtUpdate->execute();

        if ($stmtUpdate->affected_rows > 0) { // Check if the update was successful (affected rows > 0)
            $getUserSql = "SELECT user_id FROM room_details WHERE id = ?";
            $stmtUser = $conn->prepare($getUserSql);

            if ($stmtUser === false) {
                throw new Exception("Error preparing user retrieval statement: " . $conn->error);
            }

            $stmtUser->bind_param("i", $roomId);
            $stmtUser->execute();
            $userResult = $stmtUser->get_result();

            if ($userResult->num_rows > 0) {
                $userRow = $userResult->fetch_assoc();
                $userId = $userRow['user_id'];
                $response = array('success' => true, 'roomId' => $roomId, 'userId' => $userId);
            } else {
                throw new Exception("Error retrieving user ID.");
            }
            $stmtUser->close();

        } else {
          throw new Exception("Room not found or already confirmed.");
        }
        $stmtUpdate->close();

        $conn->commit(); // Commit the transaction if everything is successful

    } catch (Exception $e) {
        $conn->rollback(); // Rollback the transaction if there's an error
        $response = array('success' => false, 'message' => $e->getMessage());
        error_log($e->getMessage()); // Log the error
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