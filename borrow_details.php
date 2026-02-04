<?php
// Include the database connection file
include 'connect.php';

// Start session and fetch current logged-in user ID
session_start();
if (!isset($_SESSION['studentid'])) {
    die("Session not set. Please log in.");
}

$studentid = $_SESSION['studentid']; // Assuming the user's ID is stored in the session

// Fetch all borrowed book records for the current user
$bookQuery = "
    SELECT tblbooks.id, tblbooks.isbnnumber, tblbooks.bookname, tblissuedbookdetails.issuesdate, 
           tblissuedbookdetails.returndate, tblissuedbookdetails.fine
    FROM tblissuedbookdetails
    JOIN tblbooks ON tblissuedbookdetails.bookid = tblbooks.isbnnumber
    WHERE tblissuedbookdetails.studentid = ?"; // Only show books borrowed by the current user

$stmt = $conn->prepare($bookQuery);

if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("s", $studentid); // Bind as string since studentid is VARCHAR

if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}

$books = $stmt->get_result();

if ($books === false) {
    die("Error getting result: " . $stmt->error);
}

// Close the statement and database connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Borrowed Books</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('lb.png') no-repeat center center fixed; 
            background-size: cover;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
            color: #333;
        }
        .back-button {
            display: inline-block;
            margin: 20px 0;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
        .no-books {
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Your Borrowed Book Details</h2>

        <!-- Books Table -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ISBN Number</th>
                    <th>Book Name</th>
                    <th>Issue Date</th>
                    <th>Return Date</th>
                    <th>Fine</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($books->num_rows > 0): ?>
                    <?php while ($book = $books->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['id']); ?></td>
                            <td><?php echo htmlspecialchars($book['isbnnumber']); ?></td>
                            <td><?php echo htmlspecialchars($book['bookname']); ?></td>
                            <td><?php echo htmlspecialchars($book['issuesdate']); ?></td>
                            <td><?php echo $book['returndate'] ? htmlspecialchars($book['returndate']) : 'Not returned yet'; ?></td>
                            <td><?php echo $book['fine'] ? htmlspecialchars($book['fine']) : 'No fine'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="no-books">You haven't borrowed any books.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Back button -->
        <a href="userdashboard.php" class="back-button">Back to Dashboard</a>
    </div>
</body>
</html>
