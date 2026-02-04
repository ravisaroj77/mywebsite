<?php
// Include the database connection file
include 'connect.php';

// Start the session
session_start();

// Initialize variables for storing errors and success
$error = "";

// Handle form submission for login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $studentid = $_POST['studentid'];
    $password = $_POST['password'];

    // Basic validation for empty fields
    if (empty($studentid) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Prepare query to check if user exists in the database
        $query = $conn->prepare("SELECT * FROM tblstudents WHERE studentid = ?");
        $query->bind_param("s", $studentid);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            // Verify the password using password_verify() if password hashing is used
            if (password_verify($password, $user['password'])) {
                // Set session variables and redirect to user dashboard
                $_SESSION['studentid'] = $user['studentid'];
                header('Location: userdashboard.php');
                exit;
            } else {
                $error = "Incorrect password. Please try again.";
            }
        } else {
            $error = "User not found with the provided Student ID.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('lb.png'); /* Add your background image path here */
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            max-width: 400px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8); /* Slight transparency */
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .login-container h1 {
            margin-bottom: 20px;
            color: #333;
        }
        .login-container label {
            display: block;
            margin-top: 10px;
            color: #333;
        }
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .login-container button {
            margin-top: 20px;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .login-container button:hover {
            background-color: #0056b3;
        }
        .login-container .error {
            color: red;
            margin-bottom: 10px;
        }
        .login-container a {
            display: block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
        .login-container a:hover {
            text-decoration: underline;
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
        // Basic client-side validation
        function validateForm() {
            let studentid = document.getElementById('studentid').value;
            let password = document.getElementById('password').value;
            
            if (studentid == "" || password == "") {
                alert("All fields are required.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="login-container">
        <h1>User Login</h1>

        <!-- Display error message if any -->
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

        <!-- Login form -->
        <form method="post" action="" onsubmit="return validateForm();">
            <label for="studentid">Student ID:</label>
            <input type="text" name="studentid" id="studentid" placeholder="Enter your student ID" required>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>

            <!-- Login Button -->
            <button type="submit">Login</button>
        </form>

        <!-- Link to registration page -->
        <p style="text-align: center; margin-top: 10px;">Don't have an account? <a href="register.php">Register here</a></p>

        <!-- Back button centered below the form -->
        <div class="back-button">
            <a href="index.php">Back</a>
        </div>
    </div>
</body>
</html>
