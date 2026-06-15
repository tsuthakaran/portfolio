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

$blog_title = $_POST["blog_title"];
$blog_content = $_POST["blog_content"];
$date_time = date("jS F Y, g:i A T");
$month = date("m");

$sql = "INSERT INTO `BLOG`(`title`, `post`, `dateTime`, `month`) VALUES ('$blog_title','$blog_content','$date_time', '$month');";

if ($conn->query($sql) === TRUE) {
    header("Location: viewBlog.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
    header(index.php);
}
$conn->close();
?>