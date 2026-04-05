<?php
session_start();
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "project_web_b");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
// Initialize message
$message = "";
// Handle form submission
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM registrations WHERE email='$email' AND password='$pass'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $user['name'];
        $message = "<h3 class='success'>Login Successful! Welcome, " . $_SESSION['user'] . "</h3>";
    } else {
        $message = "<h3 class='error'>Invalid Email or Password!</h3>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { margin: 0; font-family: Arial; background: #f0f2f5; }
        .msg { text-align: center; margin-top: 20px; }
        .error { color: #ff3333; }
        .success { color: #00cc66; }
        .container { display: flex; justify-content: center; align-items: center; height: 80vh; }
        .box { width: 350px; padding: 30px; background: #ffffff; border-radius: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); text-align: center; }
        label { display: inline-block; width: 90px; text-align: left; }
        input { padding: 8px; margin: 8px 0; border-radius: 10px; border: 1px solid #ccc; width: 70%; }
        button { background: #f36494; color: white; padding: 10px 20px; border: none; border-radius: 12px; cursor: pointer; }
    </style>
</head>
<body>

<div class="msg">
    <?php echo $message; ?>
</div>

<div class="container">
    <div class="box">
        <h2>Login Form</h2>
        <form method="post">
            <label>Email</label>
            <input type="email" name="email" required><br>
            <label>Password</label>
            <input type="password" name="password" required><br><br>
            <button name="login">Login</button>
        </form>
    </div>
</div>

</body>
</html>