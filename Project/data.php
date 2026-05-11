<?php
$username = $_POST['username']
$email = $_POST['email']
$contact = $_POST['contact']
$password = $_POST['password']

$conn = new mysqli('localhost','root','','347');

if($conn->connect_error){
    die('Connection Failed: ' .$conn->connect_error);
}
else{
    $stmt = $conn->prepare("insert into Registration(Username,Email,Contact, Password) value(?,?,?,?)");
    $stmt->bind_param('ssis',$username, $email, $contact, $password);
    $stmt->execute();
    echo "Registration Success";
    $stmt->close();
    $conn->close();
}
?>