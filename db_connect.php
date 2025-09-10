<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$dbname = "uni_azad";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("خطا در اتصال به پایگاه‌داده: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST["name"]);
    $lastname = $conn->real_escape_string($_POST["lastname"]);
    $mobile = $conn->real_escape_string($_POST["mobile"]);
    $pass = $_POST["password"];




    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO profile (name, lastname, mobile, password)
            VALUES ('$name', '$lastname', '$mobile', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        header("Location: text.php");
        exit;
    } else {
        echo "خطا در ثبت‌نام: " . $conn->error;
    }

    $conn->close();
} else {
    echo "درخواست نامعتبر.";
}
?>