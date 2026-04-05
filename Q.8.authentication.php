<?php
session_start();
$conn = mysqli_connect("localhost","root","","project_web_b");

// Registration
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure hash

    $sql = "INSERT INTO registrations (name,email,password) VALUES ('$name','$email','$password')";
    if(mysqli_query($conn, $sql)){
        echo "<p style='color:green; text-align:center;'>Registration successful!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: ".mysqli_error($conn)."</p>";
    }
}

// Login
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM registrations WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['user'] = $row['name'];
            echo "<p style='color:green; text-align:center;'>Login successful! Welcome ".$_SESSION['user']."</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>Invalid password!</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Email not found!</p>";
    }
}

// Logout
if(isset($_POST['logout'])){
    session_destroy();
    echo "<p style='color:orange; text-align:center;'>Logged out!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient( #f4eef3); /* pink to light blue */
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 40px 0;
}

.container {
    display: flex;
    justify-content: center;
    gap: 40px; /* space between forms */
    flex-wrap: wrap; /* responsive on smaller screens */
}

form {
    width: 300px;
    background: white;
    padding: 25px;
    border-radius: 20px;
    margin: 20px 0;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    border: 2px solid #ffb6c1; /* subtle pink border */
}

h3 {
    text-align: center;
    margin-bottom: 20px;
    color: #ff69b4; /* pink title */
    font-family: 'Comic Sans MS', cursive, sans-serif;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #1e90ff; /* light blue labels */
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 10px;
    border: 1px solid #ccc;
    outline: none;
    font-size: 14px;
}

input:focus {
    border: 2px solid #ff69b4; /* pink focus */
}

input[type="submit"] {
    background: linear-gradient(to right, #ffb6c1, #87cefa); /* pink to light blue */
    color: white;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

input[type="submit"]:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(255,182,193,0.6);
}

/* Logout form styling */
.logout-form {
    margin-top: 30px;
}
</style>
</head>
<body>

<div class="container">
    <!-- Registration Form -->
    <form method="post">
        <h3>Register</h3>
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" name="register" value="Register">
    </form>

    <!-- Login Form -->
    <form method="post">
        <h3>Login</h3>
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" name="login" value="Login">
    </form>
</div>

<!-- Logout Form -->
<form method="post" class="logout-form">
    <input type="submit" name="logout" value="Logout">
</form>

</body>
</html>