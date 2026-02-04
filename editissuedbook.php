<?php
// Include the database connection file
include 'connect.php';

// Initialize variables
$success = "";
$error = "";

// Check if the ID is set in the URL
if (isset($_GET['id'])) {
    $issueId = $_GET['id'];

    // Fetch the current details of the issued book based on the ID
    $query = $conn->prepare("SELECT tblissuedbookdetails.id, tblbooks.isbnnumber, tblbooks.bookname, tblstudents.studentid, 
                             tblissuedbookdetails.issuesdate, tblissuedbookdetails.returndate, tblissuedbookdetails.fine
                             FROM tblissuedbookdetails
                             JOIN tblbooks ON tblissuedbookdetails.bookid = tblbooks.isbnnumber
                             JOIN tblstudents ON tblissuedbookdetails.studentid = tblstudents.studentid
                             WHERE tblissuedbookdetails.id = ?");
    $query->bind_param("i", $issueId);
    $query->execute();
    $result = $query->get_result();

    // Check if the record exists
    if ($result->num_rows > 0) {
        $issuedBook = $result->fetch_assoc();
    } else {
        $error = "No record found with the given ID.";
    }

    $query->close();
} else {
    $error = "No ID specified.";
}

// Handle form submission to update the issued book details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $returndate = $_POST['returndate'];
    $fine = $_POST['fine'];

    // Prepare the update query
    $updateQuery = $conn->prepare("UPDATE tblissuedbookdetails SET returndate = ?, fine = ? WHERE id = ?");
    $updateQuery->bind_param("sii", $returndate, $fine, $issueId);

    // Execute the query and check for success
    if ($updateQuery->execute()) {
        // Update the book's isIssued status to make it available again
        $getBookIdQuery = $conn->prepare("SELECT bookid FROM tblissuedbookdetails WHERE id = ?");
        $getBookIdQuery->bind_param("i", $issueId);
        $getBookIdQuery->execute();
        $bookResult = $getBookIdQuery->get_result();
        
        if ($bookResult->num_rows > 0) {
            $bookRow = $bookResult->fetch_assoc();
            $bookId = $bookRow['bookid'];
            
            $updateBookQuery = $conn->prepare("UPDATE tblbooks SET isIssued = 0 WHERE id = ?");
            $updateBookQuery->bind_param("i", $bookId);
            
            if ($updateBookQuery->execute()) {
                $success = "Issued book details updated successfully and book status updated.";
            } else {
                $error = "Error updating book status: " . $conn->error;
            }
            $updateBookQuery->close();
        }
        $getBookIdQuery->close();
    } else {
        $error = "Error updating details: " . $conn->error;
    }

    $updateQuery->close();
}

// Close the database connection at the end
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Issued Book Details</title>
    <style>
        label {
            display: block;
            margin-top: 10px;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
        table {
            margin: 20px 0;
            border-collapse: collapse;
            width: 50%;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Edit Issued Book Details</h2>

    <!-- Display success or error message -->
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <!-- Form for updating issued book details -->
    <?php if (isset($issuedBook)): ?>
        <form method="post" action="">
            <table>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td><label>ISBN Number:</label></td>
                    <td><?php echo htmlspecialchars($issuedBook['isbnnumber']); ?></td>
                </tr>
                <tr>
                    <td><label>Book Name:</label></td>
                    <td><?php echo htmlspecialchars($issuedBook['bookname']); ?></td>
                </tr>
                <tr>
                    <td><label>Student Username:</label></td>
                    <td><?php echo htmlspecialchars($issuedBook['studentid']); ?></td>
                </tr>
                <tr>
                    <td><label>Issue Date:</label></td>
                    <td><?php echo htmlspecialchars($issuedBook['issuesdate']); ?></td>
                </tr>
                <tr>
                    <td><label for="returndate">Return Date:</label></td>
                    <td><input type="date" name="returndate" id="returndate" value="<?php echo htmlspecialchars($issuedBook['returndate']); ?>"></td>
                </tr>
                <tr>
                    <td><label for="fine">Fine:</label></td>
                    <td><input type="number" name="fine" id="fine" value="<?php echo htmlspecialchars($issuedBook['fine']); ?>" placeholder="Enter fine amount"></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center;">
                        <button type="submit">Update Details</button>
                    </td>
                </tr>
            </table>
        </form>
    <?php endif; ?>

    <!-- Back to Manage Issue Page -->
    <a href="manageissue.php">Back</a>
</body>
</html>
