<?php
// Include the database configuration file
include 'connect.php';

// Initialize variables for success and error messages
$success = "";
$error = "";

// Fetch categories from the database
$categoryOptions = "";
$categoryResult = $conn->query("SELECT * FROM tblcategory");
while ($categoryRow = $categoryResult->fetch_assoc()) {
    $categoryOptions .= "<option value='" . $categoryRow['categoryname'] . "'>" . $categoryRow['categoryname'] . "</option>";
}

// Fetch authors from the database
$authorOptions = "";
$authorResult = $conn->query("SELECT * FROM tblauthors");
while ($authorRow = $authorResult->fetch_assoc()) {
    $authorOptions .= "<option value='" . $authorRow['authorname'] . "'>" . $authorRow['authorname'] . "</option>";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $bookname = mysqli_real_escape_string($conn, $_POST['bookname']); // Escaping special characters like single quotes
    $categoryname = mysqli_real_escape_string($conn, $_POST['categoryname']); // Storing category name
    $authorname = mysqli_real_escape_string($conn, $_POST['authorname']); // Storing author name
    $isbnnumber = $_POST['isbnnumber'];
    $bookprice = $_POST['bookprice'];

    // Prepare SQL query to insert new book
    $sql = "INSERT INTO tblbooks (bookname, categoryname, authorname, isbnnumber, bookprice) 
            VALUES ('$bookname', '$categoryname', '$authorname', '$isbnnumber', '$bookprice')";

    if ($conn->query($sql) === TRUE) {
        $success = "New book added successfully!";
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
    <title>Add Book</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('lb.png') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: 100px auto;
            background-color: rgba(255, 255, 255, 0.9); /* Slightly transparent background */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 10px;
            font-weight: bold;
        }
        input[type="text"], select {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ddd;
            width: 100%;
        }
        input[type="submit"] {
            display: block;
            text-align: center;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            width: 100px; /* Reduced width of back button */
            margin: 0 auto;
            margin-bottom: 20px; /* Space between submit and back button */
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .back-button {
            display: block;
            text-align: center;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            width: 50px; /* Reduced width of back button */
            margin: 0 auto;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
        .message {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
        }
        .message-success {
            color: green;
        }
        .message-error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Book</h2>

        <!-- Success or error message display -->
        <?php if ($success) echo "<p class='message message-success'>$success</p>"; ?>
        <?php if ($error) echo "<p class='message message-error'>$error</p>"; ?>

        <!-- Book Form -->
        <form action="" method="post">
            <label for="bookname">Book Name:</label>
            <input type="text" id="bookname" name="bookname" required>

            <label for="categoryname">Category:</label>
            <select id="categoryname" name="categoryname" required>
                <option value="">Select a category</option>
                <?php echo $categoryOptions; ?>
            </select>

            <label for="authorname">Author:</label>
            <select id="authorname" name="authorname" required>
                <option value="">Select an author</option>
                <?php echo $authorOptions; ?>
            </select>

            <label for="isbnnumber">ISBN Number:</label>
            <input type="text" id="isbnnumber" name="isbnnumber" required>

            <label for="bookprice">Book Price:</label>
            <input type="text" id="bookprice" name="bookprice" required>

            <input type="submit" value="Add Book">
        </form>

        <!-- Back button -->
        <a href="adashboard.php" class="back-button">Back</a>
    </div>
</body>
</html>
