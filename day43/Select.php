<?php

require_once "Connection.php"; 

$sql = "SELECT * FROM students";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Student ID is " . (int) $row['id'] . " - Name is " . htmlspecialchars($row['firstname'] . " " . $row['lastname']) . " - Email is " . htmlspecialchars($row['email']) . '<br>';
    }
} else {
    echo "No record found";
}

?>