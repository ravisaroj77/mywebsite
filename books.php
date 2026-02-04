<?php
// Include the database connection file
include 'connect.php';

// Initialize search term
$searchTerm = "";
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
}

// Fetch all book records with optional search filter
$bookQuery = "
    SELECT tblbooks.id, tblbooks.bookname, tblcategory.categoryname, tblauthors.authorname, tblbooks.isbnnumber, tblbooks.bookprice 
    FROM tblbooks
    JOIN tblcategory ON tblbooks.categoryname = tblcategory.id
    JOIN tblauthors ON tblbooks.authorname = tblauthors.id
    WHERE tblbooks.bookname LIKE ? 
    OR tblcategory.categoryname LIKE ?
    OR tblauthors.authorname LIKE ?
";

$searchTermWildcard = "%$searchTerm%";
$stmt = $conn->prepare($bookQuery);
$stmt->bind_param("sss", $searchTermWildcard, $searchTermWildcard, $searchTermWildcard);

if (!$stmt->execute()) {
    die("Error executing query: " . $stmt->error);
}

$books = $stmt->get_result();

// Check for query execution errors
if ($books === false) {
    die("Error getting result: " . $stmt->error);
}

// Close the database connection at the end
$conn->close();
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
        .search-container {
            margin-bottom: 20px;
            text-align: center;
        }
        .search-bar {
            padding: 10px;
            width: 80%;
            max-width: 500px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .search-button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .search-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Books</h2>

        <!-- Search Form -->
        <div class="search-container">
            <form method="GET" action="">
                <input type="text" name="search" class="search-bar" placeholder="Search by author, book name, or category" value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="search-button">Search</button>
            </form>
        </div>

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
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="no-books">No books found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Back button -->
        <a href="userdashboard.php" class="back-button">Back to Dashboard</a>
    </div>
</body>
</html>
