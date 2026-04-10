<?php
$conn = new mysqli("localhost", "root", "", "nsti_howrah");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create table
$sql1 = "CREATE TABLE table_name (
    id INT,
    name VARCHAR(20),
    address VARCHAR(100)
)";

$conn->query($sql1);

// Insert data
$sql2 = "INSERT INTO table_name (id, name, address) 
         VALUES (1, 'ashish', 'gomia')";

$conn->query($sql2);

echo "Table created and data inserted successfully";

$conn->close();
?>