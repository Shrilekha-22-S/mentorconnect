<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    die("Access denied");
}

$mentee_id = $_SESSION['user_id'];

if (isset($_GET['booking_id']) && isset($_GET['slot_id'])) {

    $booking_id = intval($_GET['booking_id']);
    $slot_id = intval($_GET['slot_id']);

    // Delete booking
    $conn->query("
        DELETE FROM bookings 
        WHERE id=$booking_id AND mentee_id=$mentee_id
    ");

    // Make slot available again
    $conn->query("
        UPDATE mentor_slots 
        SET is_booked=0 
        WHERE id=$slot_id
    ");
}

header("Location: dashboard.php");
exit();
?>