<?php
// Database connection
$conn = mysqli_connect("localhost","root","","project_web_b");

// Check connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit']))
{
    // Get values safely
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $phone = $_POST['phone'];

    // Avoid undefined error
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $faculty = isset($_POST['faculty']) ? $_POST['faculty'] : "";

    // Validate all fields
    if($name=="" || $email=="" || $pass=="" || $phone=="" || $gender=="" || $faculty=="")
    {
        echo "<h3 style='color:red;text-align:center'>Fill all fields</h3>";
    }
    else
    {
        // Encrypt password
        $pass = password_hash($pass, PASSWORD_DEFAULT);

        // Use prepared statement (secure)
        $stmt = mysqli_prepare($conn, "INSERT INTO registrations (name,email,password,phone,gender,faculty) VALUES (?,?,?,?,?,?)");

        mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $pass, $phone, $gender, $faculty);

        if(mysqli_stmt_execute($stmt))
        {
            echo "<h3 style='color:green;text-align:center'>Registered Successfully!</h3>";
        }
        else
        {
            echo "<h3 style='color:red;text-align:center'>Error occurred!</h3>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    margin: 0;
    font-family: Arial;
    background-size: 400% 400%;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.box {
    width: 400px;
    padding: 30px;
    background: #5a1d1d8f;
    border-radius: 15px;
}
label {
    width: 100px;
    display: inline-block;
}
input, select {
    margin: 5px;
    padding: 6px;
}
button {
    padding: 8px 20px;
    background: #b91116a5;
    border: none;
    border-radius: 8px;
    color: white;
}
</style>
</head>
<body>

<div class="box">
<h2 align="center">Registration Form</h2>

<form method="post">

<label>Name</label>
<input type="text" name="name"><br>

<label>Email</label>
<input type="email" name="email"><br>

<label>Password</label>
<input type="password" name="password"><br>

<label>Phone</label>
<input type="text" name="phone"><br>

<label>Gender</label>
<input type="radio" name="gender" value="Male">Male
<input type="radio" name="gender" value="Female">Female<br>

<label>Faculty</label>
<select name="faculty">
    <option value="">Select</option>
    <option>BCA</option>
    <option>BBS</option>
    <option>BIM</option>
</select><br><br>

<center>
<button type="submit" name="submit">Register</button>
</center>

</form>
</div>

</body>
</html>