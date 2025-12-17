<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $location = $_POST['location'];
    $issue = $_POST['issue'];
    $description = $_POST['description'];

    echo "<h2>Civic Complaint Submitted Successfully</h2>";
    echo "<b>Name:</b> $name <br>";
    echo "<b>Email:</b> $email <br>";
    echo "<b>Mobile:</b> $mobile <br>";
    echo "<b>Location:</b> $location <br>";
    echo "<b>Issue Type:</b> $issue <br>";
    echo "<b>Description:</b> $description <br>";
}
?>
