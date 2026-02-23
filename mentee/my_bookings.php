<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mentee'){
    header("Location: ../auth/login.php");
    exit();
}

$mentee_id = $_SESSION['user_id'];

$query = "
SELECT b.id, m.name AS mentor_name, s.slot_date, s.slot_time, b.status
FROM bookings b
JOIN mentor_slots s ON b.slot_id = s.id
JOIN users m ON s.mentor_id = m.id
WHERE b.mentee_id = ?
ORDER BY s.slot_date, s.slot_time
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $mentee_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
<h2>My Bookings</h2>

<a href="dashboard.php" class="button book">⬅ Back to Dashboard</a>
<a href="../auth/logout.php" class="button logout">Logout</a>

<table border="1">
<tr>
    <th>Date</th>
    <th>Time</th>
    <th>Mentor</th>
    <th>Status</th>
</tr>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
                <td>{$row['slot_date']}</td>
                <td>{$row['slot_time']}</td>
                <td>{$row['mentor_name']}</td>
                <td>{$row['status']}</td>
              </tr>";
    }
}else{
    echo "<tr><td colspan='4'>No bookings found</td></tr>";
}
?>

</table>
</div>
</body>
</html>