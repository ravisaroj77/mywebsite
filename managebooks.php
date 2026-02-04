<?php
// Include the database connection file
include 'connect.php';

// Initialize variables for success and error messages
$success = "";
$error = "";

// Handle delete request
if (isset($_GET['delete'])) {
    $bookId = $_GET['delete'];
    $deleteQuery = "DELETE FROM tblbooks WHERE id = $bookId";
    if ($conn->query($deleteQuery) === TRUE) {
        $success = "Book deleted successfully!";
    } else {
        $error = "Error deleting book: " . $conn->error;
    }
}

// Fetch all book records
$bookQuery = "SELECT tblbooks.id, tblbooks.bookname, tblbooks.categoryname, tblbooks.authorname, tblbooks.isbnnumber, tblbooks.bookprice, tblbooks.isIssued 
              FROM tblbooks";
$books = $conn->query($bookQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
        .back-button {
            margin-top: 20px;
            padding: 10px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
        p {
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <h2>Manage Book Details</h2>

    <!-- Success or error message display -->
    <?php if ($success) echo "<p>$success</p>"; ?>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <!-- Books Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Book Name</th>
                <th>Category Name</th>
                <th>Author Name</th>
                <th>ISBN Number</th>
                <th>Book Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($books->num_rows > 0): ?>
                <?php while ($book = $books->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $book['id']; ?></td>
                        <td><?php echo $book['bookname']; ?></td>
                        <td><?php echo $book['categoryname']; ?></td>
                        <td><?php echo $book['authorname']; ?></td>
                        <td><?php echo $book['isbnnumber']; ?></td>
                        <td><?php echo $book['bookprice']; ?></td>
                        <td>
                            <!-- Edit and Delete Buttons -->
                            <form action="editbook.php" method="get" style="display:inline;">
                                <input type="hidden" name="edit" value="<?php echo $book['id']; ?>">
                                <button type="submit">Edit</button>
                            </form>

                            <form action="managebooks.php" method="get" style="display:inline;">
                                <input type="hidden" name="delete" value="<?php echo $book['id']; ?>">
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this book?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No books found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Back button -->
    <a href="adashboard.php" class="back-button">Back</a>
</body>
</html>
