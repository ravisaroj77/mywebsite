<?php
include 'connect.php';

// Fetching ISBN numbers and Student IDs
$booksQuery = "SELECT isbnnumber FROM tblbooks WHERE isIssued IS NULL OR isIssued = 0";
$studentsQuery = "SELECT studentid, fullname FROM tblstudents";

$booksResult = $conn->query($booksQuery);
$studentsResult = $conn->query($studentsQuery);

// Handle book issue submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentId = $_POST['studentid'];
    $isbnnumber = $_POST['isbnnumber'];

    // Insert issue details into tblissuedbookdetails
    $issueQuery = "INSERT INTO tblissuedbookdetails (bookid, studentid) VALUES ('$isbnnumber', '$studentId')";

    if ($conn->query($issueQuery) === TRUE) {
        // Find the book ID using the ISBN number to update status
        $bookIdQuery = "SELECT id FROM tblbooks WHERE isbnnumber = '$isbnnumber'";
        $bookIdResult = $conn->query($bookIdQuery);

        if ($bookIdResult->num_rows > 0) {
            $bookIdRow = $bookIdResult->fetch_assoc();
            $bookId = $bookIdRow['id'];

            // Update book status to issued
            $updateBookQuery = "UPDATE tblbooks SET isIssued = 1 WHERE id = '$bookId'";
            $conn->query($updateBookQuery);

            echo "<div class='success'>Book issued successfully!</div>";
        } else {
            echo "<div class='error'>Error: Book ID not found for ISBN number</div>";
        }
    } else {
        echo "<div class='error'>Error: " . $conn->error . "</div>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('lb.png') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 40%;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0px 0px 10px 0px #000;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #555;
        }
        select, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #5cb85c;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #4cae4c;
        }
        .success {
            color: green;
            text-align: center;
            margin-bottom: 15px;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
        .back-button {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #5cb85c;
            text-decoration: none;
        }
        .back-button:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Issue Book</h2>
    <form method="POST" action="">
        <label for="studentid">Select Student ID</label>
        <select name="studentid" id="studentid" required>
            <option value="">Select a Student</option>
            <?php
            if ($studentsResult->num_rows > 0) {
                while ($row = $studentsResult->fetch_assoc()) {
                    echo "<option value='" . $row['studentid'] . "'>" . $row['studentid'] . " - " . $row['fullname'] . "</option>";
                }
            }
            ?>
        </select>

        <label for="isbnnumber">Select ISBN Number</label>
        <select name="isbnnumber" id="isbnnumber" required>
            <option value="">Select a Book</option>
            <?php
            if ($booksResult->num_rows > 0) {
                while ($row = $booksResult->fetch_assoc()) {
                    echo "<option value='" . $row['isbnnumber'] . "'>" . $row['isbnnumber'] . "</option>";
                }
            }
            ?>
        </select>

        <button type="submit">Issue Book</button>
        <!-- Back button -->
        <a href="adashboard.php" class="back-button">Back</a>
    </form>
</div>
         
</body>
</html>
