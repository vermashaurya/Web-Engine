<?php
$servername = "localhost";
$username = "root";
$password = "shaurya270903";
$dbname = "webapp";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM customers";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
echo "<table border='1'><tr><th>Customer ID</th><th>First Name</th><th>Last
Name</th><th>Gender</th><th>Email</th><th>Phone</th><th>Address</th></tr>";
while ($row = $result->fetch_assoc()) {
echo "<tr><td>" . $row["customer_id"] . "</td><td>" . $row["first_name"] .
"</td><td>" . $row["last_name"] . "</td><td>" . $row["gender"] . "</td><td>" .
$row["email"] . "</td><td>" . $row["phone"] . "</td><td>" . $row["address"] .
"</td></tr>";
}
echo "</table>";
} else {
echo "0 results";
}
$conn->close();
?>