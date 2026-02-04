<?php
// Include the database connection file
include 'connect.php';

// Initialize variables for success and error messages
$success = "";
$error = "";

// Check if the edit parameter is set in the GET request
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    // Fetch the book details to edit
    $editQuery = "SELECT * FROM tblbooks WHERE id = $id";
    $editResult = $conn->query($editQuery);
    $editBook = $editResult->fetch_assoc();

    // Fetch categories and authors for the form
    $categoryOptions = "";
    $authorOptions = "";

    // Fetch categories
    $categoryResult = $conn->query("SELECT * FROM tblcategory");
    while ($categoryRow = $categoryResult->fetch_assoc()) {
        $selected = $categoryRow['categoryname'] == $editBook['categoryname'] ? "selected" : "";
        $categoryOptions .= "<option value='" . $categoryRow['categoryname'] . "' $selected>" . $categoryRow['categoryname'] . "</option>";
    }

    // Fetch authors
    $authorResult = $conn->query("SELECT * FROM tblauthors");
    while ($authorRow = $authorResult->fetch_assoc()) {
        $selected = $authorRow['authorname'] == $editBook['authorname'] ? "selected" : "";
        $authorOptions .= "<option value='" . $authorRow['authorname'] . "' $selected>" . $authorRow['authorname'] . "</option>";
    }

    // Handle edit form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Escape special characters for security and avoid SQL errors
        $bookname = mysqli_real_escape_string($conn, $_POST['bookname']);
        $categoryname = mysqli_real_escape_string($conn, $_POST['categoryname']);
        $authorname = mysqli_real_escape_string($conn, $_POST['authorname']);
        $isbnnumber = mysqli_real_escape_string($conn, $_POST['isbnnumber']);
        $bookprice = mysqli_real_escape_string($conn, $_POST['bookprice']);

        // Update query to store categoryname and authorname directly in the table
        $updateQuery = "UPDATE tblbooks 
                        SET bookname='$bookname', categoryname='$categoryname', authorname='$authorname', isbnnumber='$isbnnumber', bookprice='$bookprice'
                        WHERE id = $id";

        if ($conn->query($updateQuery) === TRUE) {
            $success = "Book updated successfully!";
            header("Location: managebooks.php"); // Redirect to the main page after updating
            exit;
        } else {
            $error = "Error updating book: " . $conn->error;
        }
    }
} else {
    header("Location: managebooks.php"); // Redirect to the main page if no book is selected for editing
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
    <title>Edit Book</title>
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
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 150px;
            margin: 0 auto;
        }
        input[type="submit"]:hover {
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
        <h2>Edit Book Details</h2>

        <!-- Success or error message display -->
        <?php if ($success) echo "<p class='message message-success'>$success</p>"; ?>
        <?php if ($error) echo "<p class='message message-error'>$error</p>"; ?>

        <!-- Edit Form -->
        <form action="" method="post">
            <label for="bookname">Book Name:</label>
            <input type="text" id="bookname" name="bookname" value="<?php echo $editBook['bookname']; ?>" required>

            <label for="categoryname">Category:</label>
            <select id="categoryname" name="categoryname" required>
                <?php echo $categoryOptions; ?>
            </select>

            <label for="authorname">Author:</label>
            <select id="authorname" name="authorname" required>
                <?php echo $authorOptions; ?>
            </select>

            <label for="isbnnumber">ISBN Number:</label>
            <input type="text" id="isbnnumber" name="isbnnumber" value="<?php echo $editBook['isbnnumber']; ?>" required>

            <label for="bookprice">Book Price:</label>
            <input type="text" id="bookprice" name="bookprice" value="<?php echo $editBook['bookprice']; ?>" required>

            <input type="submit" value="Update Book">
        </form>
    </div>
</body>
</html>
