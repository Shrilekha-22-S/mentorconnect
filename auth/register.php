<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/db.php";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $error = "Email already registered!";
    } else {

        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);

        if($stmt->execute()){
            $success = "Registered Successfully! You can now login.";
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - MentorConnect</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

<h2>Register</h2>

<?php 
if(isset($error)) echo "<p style='color:red;'>$error</p>";
if(isset($success)) echo "<p style='color:green;'>$success</p>";
?>

<form method="POST">

Name:
<input type="text" name="name" required>

Email:
<input type="email" name="email" required>

Password:
<input type="password" name="password" required>

Role:
<select name="role">
    <option value="mentor">Mentor</option>
    <option value="mentee">Mentee</option>
    <option value="leadership">Leadership</option>
</select>

<button type="submit" name="register" class="book">Register</button>

</form>

<br>
<a href="login.php" class="button accept">Go to Login</a>

</div>

</body>
</html>