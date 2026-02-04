<?php
session_start();
include "db.php";

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $number = trim($_POST['number']); 
    
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $error = "Email already registered!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name,email,password,number) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $number);
        mysqli_stmt_execute($stmt);
        header("Location: signin.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <div class="center">
<h2>Sign Up</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
    <input name="name" placeholder="Name" placeholder="Name" required><br><br>
    <input name="email" type="email" placeholder="Email" required><br><br>
    <input name="password" type="password" placeholder="Password" required><br><br>
    <input name="number" type="number" placeholder="mobile number" required>

    <button name="register">Register</button>
</form>
<p><a href="signin.php">Login</a></p>
    </div>
    <style>
        .center{
            text-align: center;
        }
    </style>

</body>
</html>
