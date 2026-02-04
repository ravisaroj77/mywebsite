<?php

// Include the database connection file (if needed)
include 'connect.php';

// Start the session to manage user login (if needed)
session_start();

// Example check if user is logged in (you can replace this with your actual login check)
if (!isset($_SESSION['studentid'])) {
   header('Location: index.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('lb.png') no-repeat center center fixed; 
            background-size: cover;
        }
        .dashboard {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1); max-width: 400px;
            margin: 100px auto;
            background-color: rgba(255, 255, 255, 0.9); /* Semi-transparent background for form */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .dashboard h1 {
            text-align: center;
        }
        .dashboard button {
            display: block;
            width: 100%;
            padding: 15px;
            font-size: 18px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
        .dashboard button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h1>Welcome To Library</h1>
        <!-- Button to navigate to User Profile page -->
        <a href="user_profile.php">
            <button>User Profile</button>
        </a>
        <!-- Button to navigate to Books page -->
        <a href="books.php">
            <button>Books</button>
        </a>
        <!-- Button to navigate to Borrow Details page -->
        <a href="borrow_details.php">
            <button>Borrow Details</button>
        </a>
    </div>
</body>
</html>
