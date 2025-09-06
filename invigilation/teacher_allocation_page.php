<?php
// Include database connection
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $minWeekdayMorning = $_POST['minWeekdayMorning'];
    $minWeekdayAfternoon = $_POST['minWeekdayAfternoon'];
    $minWeekends = $_POST['minWeekends'];
    $teacherSlots = $_POST['teacherSlots'];
    $lastDate = $_POST['lastDate'];

    $sql = "INSERT INTO teacher_allocation (min_weekday_morning, min_weekday_afternoon, min_weekends, teacher_slots, last_date)
            VALUES ('$minWeekdayMorning', '$minWeekdayAfternoon', '$minWeekends', '$teacherSlots', '$lastDate')";

    if ($conn->query($sql) === TRUE) {
        header("Location: teacher_allocation.html");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>