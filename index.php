<?php
$servername = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASS');
$database = getenv('DB_NAME');

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
} 
echo "<h2>Connected to MySQL DB Successfully!</h2>";

$sql = "SELECT NOW() as current_time";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
echo "Server Time: " . $row['current_time'];

$conn->close();
?>
