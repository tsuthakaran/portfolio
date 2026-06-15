<?php
$servername = "127.0.0.1";
$username = "root";
$password = "root";
$dbname = "ecs417";

// Creates connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Checks connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$email = $_POST["email"];
$userPassword = $_POST["password"];
$sql = "SELECT * FROM USERS WHERE email = '$email'";
$result = $conn->query($sql);
$result = $result->fetch_assoc();
if($result != null) {   
    if ($userPassword == $result["password"]) {
        session_start();
        echo $_SESSION['loggedin'] = true;
        echo "<p>Welcome, User!</p>";
        header("location: addEntry.php");
    } else {
        header ("Location: login.html?error=Invalid email and/or password");
        exit();
    }
} else {
    header ("Location: login.html?error=Invalid email and/or password");
    exit();
}
$conn->close();
?>