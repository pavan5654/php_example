<?php
$name     = $_POST['name'];
$email    = $_POST['email'];
$phone    = $_POST['phone'];
$gender   = $_POST['gender'];
$password = $_POST['password'];

$conn = new mysqli("localhost", "root", "Pavan@1234", "userdb", 3306);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$sql = "INSERT INTO users (name, email, phone, gender, password)
        VALUES ('$name', '$email', '$phone', '$gender', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Data inserted successfully";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
