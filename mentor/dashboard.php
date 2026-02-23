<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mentor'){
    header("Location: ../auth/login.php");
    exit();
}

include('../config/db.php');
include('../includes/header.php');

$mentor_id = $_SESSION['user_id'];

/* ================================
   ADD SLOT
================================ */

if(isset($_POST['add_slot'])){

    $slot_date = $_POST['slot_date'];
    $slot_time = $_POST['slot_time'];

    $today = date("Y-m-d");

    // Prevent past date
    if($slot_date < $today){
        echo "<p style='color:red;'>❌ Cannot add past date slot.</p>";
    } else {

        // Prevent duplicate slot
        $check = $conn->prepare("SELECT id FROM mentor_slots WHERE mentor_id=? AND slot_date=? AND slot_time=?");
        $check->bind_param("iss", $mentor_id, $slot_date, $slot_time);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0){
            echo "<p style='color:red;'>❌ Slot already exists.</p>";
        } else {

            $stmt = $conn->prepare("INSERT INTO mentor_slots (mentor_id, slot_date, slot_time, is_booked) VALUES (?, ?, ?, 0)");
            $stmt->bind_param("iss", $mentor_id, $slot_date, $slot_time);
            $stmt->execute();

            echo "<p style='color:lightgreen;'>✅ Slot added successfully.</p>";
        }
    }
}

/* ================================
   ACCEPT / REJECT
================================ */

if(isset($_GET['action']) && isset($_GET['id'])){

    $booking_id = $_GET['id'];
    $action = $_GET['action'];

    if($action == 'accept'){
        $stmt = $conn->prepare("UPDATE bookings SET status='accepted' WHERE id=?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
    }

    if($action == 'reject'){

        // Get slot id
        $stmt = $conn->prepare("SELECT slot_id FROM bookings WHERE id=?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $slot_id = $row['slot_id'];

        // Make slot available
        $updateSlot = $conn->prepare("UPDATE mentor_slots SET is_booked=0 WHERE id=?");
        $updateSlot->bind_param("i", $slot_id);
        $updateSlot->execute();

        // Update booking status
        $updateBooking = $conn->prepare("UPDATE bookings SET status='rejected' WHERE id=?");
        $updateBooking->bind_param("i", $booking_id);
        $updateBooking->execute();
    }

    header("Location: dashboard.php");
    exit();
}

/* ================================
   FETCH BOOKINGS
================================ */

$bookings = $conn->prepare("
    SELECT b.*, u.name, s.slot_date, s.slot_time
    FROM bookings b
    JOIN users u ON b.mentee_id = u.id
    JOIN mentor_slots s ON b.slot_id = s.id
    WHERE s.mentor_id = ?
");
$bookings->bind_param("i", $mentor_id);
$bookings->execute();
$bookings = $bookings->get_result();

/* ================================
   DASHBOARD STATS
================================ */

$totalSlots = $conn->query("SELECT COUNT(*) as total FROM mentor_slots WHERE mentor_id=$mentor_id")->fetch_assoc()['total'];

$pending = $conn->query("
    SELECT COUNT(*) as total FROM bookings b
    JOIN mentor_slots s ON b.slot_id=s.id
    WHERE s.mentor_id=$mentor_id AND b.status='pending'
")->fetch_assoc()['total'];

$accepted = $conn->query("
    SELECT COUNT(*) as total FROM bookings b
    JOIN mentor_slots s ON b.slot_id=s.id
    WHERE s.mentor_id=$mentor_id AND b.status='accepted'
")->fetch_assoc()['total'];
?>

<h2>Mentor Dashboard</h2>

<h3>Add Slot</h3>

<form method="POST">
    <input type="date" name="slot_date" required>
    <input type="time" name="slot_time" required>
    <button type="submit" name="add_slot" class="book-btn">Add Slot</button>
</form>

<br>

<div class="stats">
    <div class="card">Total Slots<br><strong><?php echo $totalSlots; ?></strong></div>
    <div class="card">Pending<br><strong><?php echo $pending; ?></strong></div>
    <div class="card">Accepted<br><strong><?php echo $accepted; ?></strong></div>
</div>

<h3>Bookings</h3>

<table>
<tr>
    <th>Date</th>
    <th>Time</th>
    <th>Mentee</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
if($bookings->num_rows > 0){
    while($row = $bookings->fetch_assoc()){

        $badgeClass = '';
        if($row['status'] == 'accepted') $badgeClass = 'badge-accepted';
        elseif($row['status'] == 'rejected') $badgeClass = 'badge-rejected';
        else $badgeClass = 'badge-pending';

        echo "<tr>
                <td>{$row['slot_date']}</td>
                <td>{$row['slot_time']}</td>
                <td>{$row['name']}</td>
                <td><span class='badge $badgeClass'>{$row['status']}</span></td>
                <td>";

        if($row['status'] == 'pending'){
            echo "
                <a href='dashboard.php?action=accept&id={$row['id']}' class='accept'>Accept</a>
                <a href='dashboard.php?action=reject&id={$row['id']}' class='reject'>Reject</a>
            ";
        } else {
            echo "-";
        }

        echo "</td></tr>";
    }
} else {
    echo "<tr><td colspan='5'>No bookings yet</td></tr>";
}
?>

</table>

<?php include('../includes/footer.php'); ?>