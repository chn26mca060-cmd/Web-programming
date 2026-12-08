<!DOCTYPE HTML>
<html>
<head>
<title>Book Details</title>
</head>
<body>

<h2>Enter book details</h2>

<form method="POST" action="">

Book no:
<input type="number" name="accession" required><br><br>

Title:
<input type="text" name="title" required><br><br>

Author:
<input type="text" name="author" required><br><br>

Edition:
<input type="text" name="edition" required><br><br>

Published:
<input type="text" name="published" required><br><br>

<input type="submit" name="insert" value="Insert">

</form>

<?php

$conn = mysqli_connect("localhost", "root", "", "Library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['insert'])) {

    $accession = $_POST['accession'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $edition = $_POST['edition'];
    $published = $_POST['published'];

    $sql = "INSERT INTO book_details
    VALUES ('$accession', '$title', '$author', '$edition', '$published')";

    if (mysqli_query($conn, $sql)) {
        echo "Book details inserted successfully";
    }
    else {
        echo "Error: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT * FROM book_details");

echo "<h2>Book Details</h2>";

echo "<table border='1' cellpadding='10'>";

echo "<tr>
<th>Book No</th>
<th>Title</th>
<th>Author</th>
<th>Edition</th>
<th>Published</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";
    echo "<td>".$row['accession']."</td>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['author']."</td>";
    echo "<td>".$row['edition']."</td>";
    echo "<td>".$row['PUBLISHED']."</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);

?>

</body>
</html>

