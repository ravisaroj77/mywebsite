<?php
// Include the database connection file
include 'connect.php';

// Initialize variables for success and error messages
$success = "";
$error = "";

// Handle delete (return) request
if (isset($_GET['delete'])) {
    $issueId = $_GET['delete'];
    
    // Get the book ISBN linked to the issued book
    $getBookISBNQuery = $conn->prepare("SELECT bookid FROM tblissuedbookdetails WHERE id = ?");
    $getBookISBNQuery->bind_param("i", $issueId);
    $getBookISBNQuery->execute();
    $getBookISBNResult = $getBookISBNQuery->get_result();
    
    if ($getBookISBNResult->num_rows > 0) {
        $bookRow = $getBookISBNResult->fetch_assoc();
        $bookISBN = $bookRow['bookid'];
        
        // Begin transaction
        $conn->begin_transaction();
        
        // Delete the issued book record from tblissuedbookdetails
        $deleteQuery = $conn->prepare("DELETE FROM tblissuedbookdetails WHERE id = ?");
        $deleteQuery->bind_param("i", $issueId);
        
        // If the deletion is successful, update the book's isIssued status
        if ($deleteQuery->execute()) {
            // Update the book status to make it available (isIssued = 0)
            $updateBookQuery = $conn->prepare("UPDATE tblbooks SET isIssued = 0 WHERE isbnnumber = ?");
            $updateBookQuery->bind_param("s", $bookISBN);
            
            if ($updateBookQuery->execute()) {
                $conn->commit(); // Commit the transaction
                $success = "Book returned successfully!";
            } else {
                $conn->rollback(); // Rollback transaction on failure
                $error = "Error updating book status: " . $conn->error;
            }
            $updateBookQuery->close();
        } else {
            $error = "Error deleting record: " . $conn->error;
        }
        
        $deleteQuery->close();
    } else {
        $error = "Book ISBN not found for the issued record.";
    }

    $getBookISBNQuery->close();
}

// Fetch issued book details
$issuedBooksQuery = "SELECT tblissuedbookdetails.id, tblbooks.isbnnumber, tblbooks.bookname, tblstudents.studentid, 
                     tblissuedbookdetails.issuesdate, tblissuedbookdetails.returndate, tblissuedbookdetails.fine
                     FROM tblissuedbookdetails
                     JOIN tblbooks ON tblissuedbookdetails.bookid = tblbooks.isbnnumber
                     JOIN tblstudents ON tblissuedbookdetails.studentid = tblstudents.studentid";
$issuedBooksResult = $conn->query($issuedBooksQuery);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Issued Books</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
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
    </style>
</head>
<body>
    <h2>Manage Issued Books</h2>

    <!-- Success or error message display -->
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <!-- Issued Books Table -->
    <table border="1" cellspacing="0" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>ISBN Number</th>
                <th>Book Name</th>
                <th>Student Username</th>
                <th>Issue Date</th>
                <th>Return Date</th>
                <th>Fine</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($issuedBooksResult->num_rows > 0): ?>
                <?php while ($issuedBook = $issuedBooksResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $issuedBook['id']; ?></td>
                        <td><?php echo $issuedBook['isbnnumber']; ?></td>
                        <td><?php echo $issuedBook['bookname']; ?></td>
                        <td><?php echo $issuedBook['studentid']; ?></td>
                        <td><?php echo $issuedBook['issuesdate']; ?></td>
                        <td><?php echo $issuedBook['returndate'] ? $issuedBook['returndate'] : 'Not returned yet'; ?></td>
                        <td><?php echo $issuedBook['fine']; ?></td>
                        <td>
                            <!-- Edit and Delete (Return) Buttons -->
                            <a href="editissuedbook.php?id=<?php echo $issuedBook['id']; ?>">Edit</a> |
                            <a href="manageissue.php?delete=<?php echo $issuedBook['id']; ?>" 
                               onclick="return confirm('Are you sure you want to return this book?')">Return</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">No issued books found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Back button -->
    <a href="adashboard.php" class="back-button">Back</a>

</body>
</html>

<?php
// Close the database connection after processing all operations
$conn->close();
?>
