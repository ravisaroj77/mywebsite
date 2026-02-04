<?php
// Include the database connection file
include 'connect.php';

// Fetch all registered users from the database
$sql = "SELECT * FROM tblstudents";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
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
            margin-top: 20px;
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
    <h2><center>Registered Users</center></h2>

   
    <?php
    if ($result->num_rows > 0) {
        // Display user details in a table format
        echo "<table>";
        echo "<tr><th>User ID</th><th>Student ID</th><th>Full Name</th><th>Email ID</th><th>Contact No</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['studentid'] . "</td>";
            echo "<td>" . $row['fullname'] . "</td>";
            echo "<td>" . $row['emailid'] . "</td>";
            echo "<td>" . $row['mobilenumber'] . "</td>";
           
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No registered users found.</p>";
    }
    ?>
         <!-- Back to Admin Dashboard button -->
    <a href="adashboard.php" class="back-button">Back</a>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
