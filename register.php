<?php
include 'connect.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentid = $_POST['studentid'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobilenumber = $_POST['mobilenumber'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO tblstudents (studentid, fullname, emailid, mobilenumber, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $studentid, $fullname, $email, $mobilenumber, $password);

    if ($stmt->execute()) {
        header("location: index.php");
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('lb.png') no-repeat center center fixed; 
            background-size: cover;
        }
        form {
            max-width: 400px;
            margin: 100px auto;
            background-color: rgba(255, 255, 255, 0.9); /* Semi-transparent background for form */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        button {
            padding: 10px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .back-button {
            text-align: center;
            margin-top: 20px;
        }
        .back-button a {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        .back-button a:hover {
            background-color: #218838;
        }
    </style>
    <script>
        function validateForm() {
            var mobilenumber = document.forms["registerForm"]["mobilenumber"].value;
            if (!/^\d{10}$/.test(mobilenumber)) {
                alert("Please enter a valid 10-digit mobile number.");
                return false;
            }

            var email = document.forms["registerForm"]["email"].value;
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            var password = document.forms["registerForm"]["password"].value;
            if (password.length < 6) {
                alert("Password must be at least 6 characters long.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
    <h2 style="text-align:center; color:black; padding-top: 20px;">Register</center></h2>
    <form name="registerForm" method="POST" action="" onsubmit="return validateForm()">
        <input type="text" name="studentid" placeholder="Student ID" required>
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="mobilenumber" placeholder="Mobile Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <div class="back-button">
        <a href="index.php">Back </a>
    </div>
</body>
</html>
