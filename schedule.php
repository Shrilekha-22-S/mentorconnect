<?php
include('../config/db.php');

if(isset($_POST['add_slot'])) {
    $mentor_id = 1; // for now, hardcode or use session
    $slot_date = $_POST['slot_date'];
    $slot_time = $_POST['slot_time'];

    $sql = "INSERT INTO OKmentor_slots (mentor_id, slot_date, slot_time) VALUES ('$mentor_id','$slot_date','$slot_time')";
    if($conn->query($sql)) {
        echo "Slot added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="post">
    Date: <input type="date" name="slot_date" required><br>
    Time: <input type="time" name="slot_time" required><br>
    <button type="submit" name="add_slot">Add Slot</button>
</form>
