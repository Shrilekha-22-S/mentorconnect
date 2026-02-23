<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mentee'){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_GET['id'])){

    $slot_id = $_GET['id'];
    $mentee_id = $_SESSION['user_id'];

    // Check slot exists and not booked
    $checkSlot = $conn->prepare("SELECT is_booked FROM mentor_slots WHERE id=?");
    $checkSlot->bind_param("i", $slot_id);
    $checkSlot->execute();
    $slotResult = $checkSlot->get_result();

    if($slotResult->num_rows == 0){
        echo "Invalid slot.";
        exit();
    }

    $slot = $slotResult->fetch_assoc();

    if($slot['is_booked'] == 1){
        echo "Slot already booked.";
        exit();
    }

    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings (slot_id, mentee_id, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("ii", $slot_id, $mentee_id);
    $stmt->execute();

    // Update slot
    $update = $conn->prepare("UPDATE mentor_slots SET is_booked=1 WHERE id=?");
    $update->bind_param("i", $slot_id);
    $update->execute();

    header("Location: dashboard.php");
}
?>