<?php
include "config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}

$id = $_GET['id'];
$action = $_GET['action'];

if($action == "accept"){
    $conn->query("UPDATE mentorship_requests SET status='accepted' WHERE id=$id");
    echo "Request Accepted!";
}
elseif($action == "reject"){
    $conn->query("UPDATE mentorship_requests SET status='rejected' WHERE id=$id");
    echo "Request Rejected!";
}

echo "<br><a href='mentor/dashboard.php'>Go Back</a>";
?>
