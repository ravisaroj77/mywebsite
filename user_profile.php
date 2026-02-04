<?php
// Include the database connection file
include 'connect.php';

// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['studentid'])) {
    header('Location: userlogin.php');
    exit;
}

// Fetch the user's details from the database
$studentid = $_SESSION['studentid'];
$query = $conn->prepare("SELECT * FROM tblstudents WHERE studentid = ?");
$query->bind_param("s", $studentid);
$query->execute();
$result = $query->get_result();

// Check if the user exists
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found!";
    exit;
}

// Initialize variables for success and error messages
$success = "";
$error = "";

// Handle form submission to update user profile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateProfile'])) {
    $fullname = $_POST['fullname'];
    $emailid = $_POST['emailid'];
    $password = $_POST['password'];

    // Update query
    if (!empty($password)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $updateQuery = $conn->prepare("UPDATE tblstudents SET fullname = ?, emailid = ?, password = ? WHERE studentid = ?");
        $updateQuery->bind_param("ssss", $fullname, $emailid, $passwordHash, $studentid);
    } else {
        $updateQuery = $conn->prepare("UPDATE tblstudents SET fullname = ?, emailid = ? WHERE studentid = ?");
        $updateQuery->bind_param("sss", $fullname, $emailid, $studentid);
    }

    // Execute the update query
    if ($updateQuery->execute()) {
        $success = "Profile updated successfully!";
        // Refresh the user data after update
        $query->execute();
        $user = $query->get_result()->fetch_assoc();
    } else {
        $error = "Error updating profile: " . $conn->error;
    }

    $updateQuery->close();
}

// Handle logout
if (isset($_GET['logout'])) {
    // Destroy the session
    session_destroy();
    // Redirect to login page
    header('Location: index.php');
    exit;
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('lb.png') no-repeat center center fixed; 
            background-size: cover;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .success {
            color: green;
            text-align: center;
        }
        .error {
            color: red;
            text-align: center;
        }
        .actions {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>User Profile</h1>
        
        <!-- Display success or error message -->
        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>

        <!-- User Profile Form -->
        <form id="profileForm" method="POST" action="">
            <label for="name">Name:</label>
            <input type="text" name="fullname" id="fullname" value="<?php echo $user['fullname']; ?>" disabled>

            <label for="email">Email:</label>
            <input type="email" name="emailid" id="emailid" value="<?php echo $user['emailid']; ?>" disabled>

            <label for="password">Password (Leave blank if you don't want to change):</label>
            <input type="password" name="password" id="password" placeholder="New password" disabled>

            <div class="actions">
                <button type="button" id="editBtn">Edit Profile</button>
                <button type="submit" name="updateProfile" id="saveBtn" style="display:none;">Save Changes</button>
                <a href="?logout=true"><button type="button">Logout</button></a>
                <a href="userdashboard.php"><button type="button">Back to Dashboard</button></a>
            </div>
        </form>
    </div>

    <script>
        // JavaScript to toggle between view and edit mode
        document.getElementById('editBtn').addEventListener('click', function() {
            document.getElementById('fullname').disabled = false;
            document.getElementById('emailid').disabled = false;
            document.getElementById('password').disabled = false;
            document.getElementById('editBtn').style.display = 'none';
            document.getElementById('saveBtn').style.display = 'inline-block';
        });
    </script>
</body>
</html>
