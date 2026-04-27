<?php
$servername = "localhost";
$username = "root";
$password = "shaurya270903";
$dbname = "webapp";

$con = new mysqli($servername, $username, $password, $dbname);

if($con->connect_error) {
    die("Error" .$con->connect_error);
}

$cid = $_POST['cid'];
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];

$sql = "INSERT INTO customers(cid, fname, lname, gender, email, phone, address) VALUES('$cid', '$fname', '$lname', '$gender', '$email', '$phone', '$address')";

if($con->query($sql) === TRUE) {
    echo "New record created successfully";
}
else {
    echo "Error" .$sql .$con->connect_error;
}

$con->close();
?>