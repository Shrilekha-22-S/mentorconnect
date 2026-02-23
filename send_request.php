<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once "../config/db.php"; // adjust path
include "config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}

$mentee_id = $_SESSION['user_id'];
$mentor_id = $_GET['mentor_id'];

// Check mentee limit (max 2 mentors)
$checkMentee = $conn->query("
    SELECT COUNT(*) as total 
    FROM mentorship_requests 
    WHERE mentee_id=$mentee_id AND status='accepted'
");

$menteeCount = $checkMentee->fetch_assoc()['total'];

if($menteeCount >= 2){
    die("You already have 2 mentors.");
}

// Check mentor limit (max 2 mentees)
$checkMentor = $conn->query("
    SELECT COUNT(*) as total 
    FROM mentorship_requests 
    WHERE mentor_id=$mentor_id AND status='accepted'
");

$mentorCount = $checkMentor->fetch_assoc()['total'];

if($mentorCount >= 2){
    die("This mentor already has 2 mentees.");
}

// Insert request
$conn->query("
    INSERT INTO mentorship_requests (mentee_id, mentor_id, status)
    VALUES ($mentee_id, $mentor_id, 'pending')
");

echo "Request Sent Successfully!";
echo "<br><a href='mentee/dashboard.php'>Go Back</a>";
?>
