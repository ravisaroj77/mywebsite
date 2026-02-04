<?php
// add_category.php

// Include the database configuration file
include 'connect.php';

// Initialize variables
$success = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect input data
    $categoryName = $_POST['categoryName'];

    // Prepare SQL query to insert new category
    $sql = "INSERT INTO tblcategory (CategoryName) VALUES ('$categoryName')";

    if ($conn->query($sql) === TRUE) {
        $success = "New category added successfully!";
    } else {
        $error = "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('lb.png') no-repeat center center fixed; /* Replace with your image */
            background-size: cover;
        }
        .container {
            max-width: 600px;
            margin: 100px auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        label, input[type="text"] {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
            font-size: 16px;
        }
        input[type="text"] {
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
        p {
            text-align: center;
            font-size: 16px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Category</h2>
        
        <!-- Category Form -->
        <form action="" method="post">
            <label for="categoryName">Category Name:</label>
            <input type="text" id="categoryName" name="categoryName" required><br><br>
            
            <input type="submit" value="Add Category">
        </form>
         
        <!-- Back button -->
        <div style="text-align:center;">
            <a href="adashboard.php" class="back-button">Back</a>
        </div>
        
        <!-- Success or error message display -->
        <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
        <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
    </div>
</body>
</html>
