<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mentee'){
    header("Location: ../auth/login.php");
    exit();
}

include('../config/db.php');
include('../includes/header.php');

$mentee_id = $_SESSION['user_id'];

/* Fetch Available Slots */
$slots = $conn->query("SELECT * FROM mentor_slots WHERE is_booked = 0");

/* Fetch My Bookings */
$myBookings = $conn->query("
    SELECT b.*, s.slot_date, s.slot_time
    FROM bookings b
    JOIN mentor_slots s ON b.slot_id = s.id
    WHERE b.mentee_id = $mentee_id
");
?>

<h2>Mentee Dashboard</h2>

<h3>Available Slots</h3>

<table>
<tr>
    <th>Date</th>
    <th>Time</th>
    <th>Action</th>
</tr>

<?php
if($slots->num_rows > 0){
    while($row = $slots->fetch_assoc()){
        echo "<tr>
                <td>{$row['slot_date']}</td>
                <td>{$row['slot_time']}</td>
                <td>
                    <a class='book-btn' href='book_slot.php?id={$row['id']}'>Book</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No slots available</td></tr>";
}
?>
</table>

<br><br>

<h3>My Bookings</h3>

<table>
<tr>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
</tr>

<?php
if($myBookings->num_rows > 0){
    while($row = $myBookings->fetch_assoc()){

        $statusClass = '';
        if($row['status'] == 'accepted') $statusClass = 'badge-accepted';
        elseif($row['status'] == 'rejected') $statusClass = 'badge-rejected';
        else $statusClass = 'badge-pending';

        echo "<tr>
                <td>{$row['slot_date']}</td>
                <td>{$row['slot_time']}</td>
                <td><span class='badge $statusClass'>{$row['status']}</span></td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No bookings yet</td></tr>";
}
?>
</table>

<?php include('../includes/footer.php'); ?>