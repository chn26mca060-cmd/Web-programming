<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);

echo "<h2>Student Details</h2>";

echo "<table border='1' cellpadding='10'>";

echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Department</th>
        <th>Age</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result))
{
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['department'] . "</td>";
    echo "<td>" . $row['age'] . "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);
?>
