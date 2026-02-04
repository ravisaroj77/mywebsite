<?php
// manage_authors.php

// Include the database configuration file
include 'connect.php';

// Initialize variables for success and error messages
$success = "";
$error = "";

// Handle delete request
if (isset($_GET['delete'])) {
    $authorId = $_GET['delete'];
    $sql = "DELETE FROM tblauthors WHERE id='$authorId'";
    if ($conn->query($sql) === TRUE) {
        $success = "Author deleted successfully!";
    } else {
        $error = "Error deleting author: " . $conn->error;
    }
}

// Handle edit request
if (isset($_POST['editAuthor'])) {
    $authorId = $_POST['authorId'];
    $authorname = $_POST['authorname'];

    $sql = "UPDATE tblauthors SET authorname='$authorname' WHERE id='$authorId'";
    if ($conn->query($sql) === TRUE) {
        $success = "Author updated successfully!";
    } else {
        $error = "Error updating author: " . $conn->error;
    }
}

// Fetch all authors from the database
$sql = "SELECT * FROM tblauthors";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Authors</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        th {
            background-color: #f2f2f2;
        }
        td {
            text-align: center;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .back-button {
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
        .message {
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
    <script>
        function goBack() {
            window.location.href = 'admin_dashboard.php'; // Redirect to admin dashboard
        }
    </script>
</head>
<body>

    <h2>Authors List</h2>


    <!-- Success or error message display -->
    <?php if ($success) echo "<p class='message' style='color:green;'>$success</p>"; ?>
    <?php if ($error) echo "<p class='message' style='color:red;'>$error</p>"; ?>

    <?php
    if ($result->num_rows > 0) {
        // Output data for each author
        echo "<table>";
        echo "<tr><th>Author ID</th><th>Author Name</th><th>Actions</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['authorname'] . "</td>";
            echo "<td>
                    <a href='?edit=" . $row['id'] . "'>Edit</a> | 
                    <a href='?delete=" . $row['id'] . "'>Delete</a>
                  </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No authors found.</p>";
    }
    ?>

    <!-- If editing an author, display the edit form -->
    <?php
    if (isset($_GET['edit'])) {
        $authorId = $_GET['edit'];
        $sql = "SELECT * FROM tblauthors WHERE id='$authorId'";
        $editResult = $conn->query($sql);
        $editAuthor = $editResult->fetch_assoc();
    ?>
        <h3>Edit Author</h3>
        <form action="" method="post">
            <input type="hidden" name="authorId" value="<?php echo $editAuthor['id']; ?>">
            <label for="authorName">Author Name:</label>
            <input type="text" id="authorname" name="authorname" value="<?php echo $editAuthor['authorname']; ?>" required><br><br>
            <input type="submit" name="editAuthor" class="btn" value="Update Author">
        </form>
    <?php } ?>
         <!-- Back button -->
         <a href="adashboard.php" class="back-button">Back </a>
</html>

<?php
// Close the database connection
$conn->close();
?>
