<?php

// Include the database configuration file
include 'connect.php';

// Initialize variables for success and error messages
$success = "";
$error = "";

// Handle delete request
if (isset($_GET['delete'])) {
    $categoryId = $_GET['delete'];
    $sql = "DELETE FROM tblcategory WHERE id='$categoryId'";
    if ($conn->query($sql) === TRUE) {
        $success = "Category deleted successfully!";
    } else {
        $error = "Error deleting category: " . $conn->error;
    }
}

// Handle edit request
if (isset($_POST['editCategory'])) {
    $categoryId = $_POST['categoryId'];
    $categoryname = $_POST['categoryname'];

    $sql = "UPDATE tblcategory SET categoryname='$categoryname' WHERE id='$categoryId'";
    if ($conn->query($sql) === TRUE) {
        $success = "Category updated successfully!";
    } else {
        $error = "Error updating category: " . $conn->error;
    }
}

// Fetch all categories from the database
$sql = "SELECT * FROM tblcategory";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
          
            background-size: cover;
        }
        .container {
            width: 80%;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.8); /* Slight transparency */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2, h3 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .success-message {
            color: green;
            text-align: center;
        }
        .error-message {
            color: red;
            text-align: center;
        }
        form {
            width: 100%;
            text-align: center;
        }
        input[type="text"], input[type="submit"] {
            padding: 10px;
            margin: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        input[type="submit"] {
            background-color: #007BFF;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .back-button {
            display: inline-block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            width: auto; /* Makes the button width based on its content */
        }
        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Categories List</h2>

        <!-- Success or error message display -->
        <?php if ($success) echo "<p class='success-message'>$success</p>"; ?>
        <?php if ($error) echo "<p class='error-message'>$error</p>"; ?>

        <?php
        if ($result->num_rows > 0) {
            // Output data for each category
            echo "<table>";
            echo "<tr><th>Category ID</th><th>Category Name</th><th>Actions</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['categoryname'] . "</td>";
                echo "<td>
                        <a href='?edit=" . $row['id'] . "'>Edit</a> | 
                        <a href='?delete=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this category?');\">Delete</a>
                      </td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No categories found.</p>";
        }
        ?>

        <!-- If editing a category, display the edit form -->
        <?php
        if (isset($_GET['edit'])) {
            $categoryId = $_GET['edit'];
            $sql = "SELECT * FROM tblcategory WHERE id='$categoryId'";
            $editResult = $conn->query($sql);
            $editCategory = $editResult->fetch_assoc();
        ?>
            <h3>Edit Category</h3>
            <form action="" method="post">
                <input type="hidden" name="categoryId" value="<?php echo $editCategory['id']; ?>">
                <label for="categoryname">Category Name:</label>
                <input type="text" id="categoryname" name="categoryname" value="<?php echo $editCategory['categoryname']; ?>" required><br><br>
                <input type="submit" name="editCategory" value="Update Category">
            </form>
        <?php } ?>

        <!-- Back button -->
        <a href="adashboard.php" class="back-button">Back to Dashboard</a>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
