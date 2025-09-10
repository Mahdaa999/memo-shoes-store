<?php
$host = "localhost";
$dbname = "uni_azad";
$user = "root";
$password = "";


// اتصال به دیتابیس
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// گرفتن داده از POST
$product_id = $_POST['product_id'];
$name = $_POST['name'];
$price = $_POST['price'];
$image = $_POST['image'];

// آماده‌سازی کوئری
$stmt = $conn->prepare("INSERT INTO cart (product_id, name, price, image) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $product_id, $name, $price, $image);

// اجرا
if ($stmt->execute()) {
    echo "محصول با موفقیت ذخیره شد.";
} else {
    echo "خطا در ذخیره محصول: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
