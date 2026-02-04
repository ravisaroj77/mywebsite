<?php

// Include the database configuration file
include 'connect.php';

// Initialize variables
$success = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect input data
    $authorname = $_POST['authorname'];

    // Prepare SQL query to insert new author
    $sql = "INSERT INTO tblauthors (AuthorName) VALUES ('$authorname')";

    if ($conn->query($sql) === TRUE) {
        $success = "New author added successfully!" ;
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
    <title>Add Author</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('lb.png') no-repeat center center fixed; 
            background-size: cover;
        }
        .container {
            max-width: 400px;
            margin: 100px auto;
            background-color: rgba(255, 255, 255, 0.9); /* Semi-transparent background for form */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007BFF;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Author</h2>
        
        <form action="" method="post">
            <label for="authorname">Author Name:</label>
            <input type="text" id="authorname" name="authorname" required><br><br>
            
            <input type="submit" value="Add Author">
        </form>

        <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
        <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

        <!-- Back button -->
        <a href="adashboard.php" class="back-button">Back </a>
    </div>
</body>
</html>
