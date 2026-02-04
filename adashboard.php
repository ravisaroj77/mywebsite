<?php
session_start();
include 'connect.php'; // Ensure this matches the actual file name

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Logout functionality
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('lb.png') no-repeat center center fixed; 
            background-size: cover;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9); /* White with slight transparency */
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .button-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .button-table td {
            padding: 20px 10px; /* Add padding between table cells */
            text-align: center;
        }
        .button {
            background-color: #007BFF;
            color: #fff;
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            transition: background-color 0.3s ease;
            display: inline-block;
            margin: 10px 0; /* Adds margin between buttons vertically */
        }
        .button:hover {
            background-color: #0056b3;
        }
        .logout-form {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <table class="button-table">
            <tr>
                <td><a href="addauthor.php" class="button">Add Author</a></td>
                <td><a href="manageauthors.php" class="button">Manage Authors</a></td>
                <td><a href="addcategory.php" class="button">Add Category</a></td>
            </tr>
            <tr>
                <td><a href="managecategories.php" class="button">Manage Categories</a></td>
                <td><a href="addbook.php" class="button">Add Book</a></td>
                <td><a href="managebooks.php" class="button">Manage Books</a></td>
            </tr>
            <tr>
                <td><a href="issue.php" class="button">Issue Books</a></td>
                <td><a href="manageissue.php" class="button">Manage Issue Books</a></td>
                <td><a href="registeredusers.php" class="button">Registered Users</a></td>
            </tr>
        </table>
        <div class="logout-form">
            <form method="POST" action="">
                <button type="submit" name="logout" class="button">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
