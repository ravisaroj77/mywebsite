<?php
include 'connect.php'; // Ensure this matches your actual database connection file

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare the SQL statement
    $sql = "SELECT * FROM admin WHERE username = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        // Verify the password and start session
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $username;
            header("Location: adashboard.php");
            exit();
        } else {
            $error = "Invalid Username or Password.";
        }

        $stmt->close();
    } else {
        $error = "Error preparing statement: " . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body { 
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('lb.png') no-repeat center center fixed; 
            background-size: cover;
        }
        .login-container {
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
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button { 
            width: 100%;
            padding: 10px; 
            background-color: #007BFF; 
            color: #fff; 
            border: none; 
            cursor: pointer;
            border-radius: 5px;
            margin-bottom: 20px; /* Added space between login and back button */
        }
        button:hover { 
            background-color: #0056b3; 
        }
        .error { 
            color: red; 
            text-align: center;
        }
        .back-button {
            text-align: center;
            margin-top: 10px;
        }
        .back-button a {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-button a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <form method="POST" action="">
            <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <!-- Back button to go to the index page -->
        <div class="back-button">
            <a href="index.php">Back</a>
        </div>
    </div>
</body>
</html>
