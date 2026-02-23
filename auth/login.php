<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('../config/db.php');

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'mentor'){
                header("Location: ../mentor/dashboard.php");
                exit();
            } 
            elseif($user['role'] == 'mentee'){
                header("Location: ../mentee/dashboard.php");
                exit();
            }
            elseif($user['role'] == 'leadership'){
                header("Location: ../leadership/dashboard.php");
                exit();
            }

        } else {
            $error = "Wrong Password";
        }

    } else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - MentorConnect</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

<h2>Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

Email:
<input type="email" name="email" required>

Password:
<input type="password" name="password" required>

<button type="submit" name="login" class="book">Login</button>

</form>

<br>
<a href="register.php" class="button accept">Register</a>

</div>

</body>
</html>