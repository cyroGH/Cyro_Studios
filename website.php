<?php

$conn = new mysqli("localhost","root","","ishaan");

if ($conn->connect_error) {
    die("Connection Failed". $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course = $_POST['course'];

$sql = "INSERT INTO cyros (name,email,phone,course) VALUES ('$name','$email','$phone','$course')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
}
else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>