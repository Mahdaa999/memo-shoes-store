<?php


?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>MabahesVizhe2</title>
    <style>
        body {
            background-color: rgba(220, 123, 167, 0.24);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            direction: rtl;
        }

        .signup-container {
            background-color: #f4eaed;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(253, 217, 232, 0.65);
            width: 580px;
            height: 540px;
        }

        .signup-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #f49fc5;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: rgba(101, 72, 87, 0.54);
        }

        .form-group input {
            width: 440px;
            padding: 10px;
            border-radius: 10px;
            border: none;
            background-color: rgba(255, 255, 248, 0.82);
            color: #612134;
        }

        .form-group input:focus {
            outline: 2px solid #f8ddec;
        }

        .submit-btn {
            width: 440px;
            padding: 10px;
            background-color: rgba(243, 135, 176, 0.56);
            color: #faf6f7;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background-color: #f8e399;
        }

        .footer2 {
            text-align: center;
            margin-top: 10px;
            font-size: 0.9em;
            color: #888;
        }
    </style>
</head>
<body>
<div class="signup-container">
    <h2>ثبت‌نام در سایت</h2>
    <form action="db_connect.php" method="POST">
        <div class="form-group">
            <label for="name">نام</label>
            <input type="text" id="name" name="name"/>
        </div>
        <div class="form-group">
            <label for="lastname">نام خانوادگی</label>
            <input type="text" id="lastname" name="lastname"/>
        </div>
        <div class="form-group">
            <label for="mobile">شماره همراه</label>
            <input type="number" id="mobile" name="mobile" />
        </div>
        <div class="form-group">
            <label for="password">رمز عبور</label>
            <input type="password" id="password" name="password" />
        </div>

        <button type="submit" class="submit-btn">ثبت‌نام</button>
    </form>
    <div class="footer2">
        قبلاً ثبت‌نام کرده‌اید؟ <a href="#" style="color:#430524;">وارد شوید</a>
    </div>


    <img src="../image/sneaker.png"
         style="height: 90px; width: 90px;margin-right: 500px;margin-top: -50px;transition: transform 0.3s ease;
               transform: rotate(30deg);opacity: 0.8" >
    <img src="../image/sneaker.png"
             style="height: 40px; width: 40px;margin-right: 526px;margin-top: -850px;transition: transform 0.3s ease;
               transform: rotate(11deg);opacity: 0.4" >

    <img src="../image/sneaker.png"
         style="height: 73px; width: 73px;margin-right: 510px;margin-top: -580px;transition: transform 0.3s ease;
               transform: rotate(-30deg);opacity: 0.4" >
    <img src="../image/sneaker.png"
         style="height: 70px; width: 70px;margin-right: 526px;margin-top: -850px;transition: transform 0.3s ease;
               transform: rotate(-15deg);opacity: 0.6" >

    <img src="../image/sneaker.png"
         style="height: 90px; width: 90px;margin-right: 500px;margin-top: -1230px;transition: transform 0.3s ease;
               transform: rotate(30deg); opacity: 0.7" >
    <img src="../image/sneaker.png"
         style="height: 70px; width: 70px;margin-right: 526px;margin-top: -1150px;transition: transform 0.3s ease;
               transform: rotate(-11deg);opacity: 0.5" >
    <img src="../image/sneaker.png"
         style="height: 50px; width: 50px;margin-right: 520px;margin-top: -860px;transition: transform 0.3s ease;
               transform: rotate(17deg);opacity: 0.6" >

    <img src="../image/sneaker.png"
         style="height: 50px; width: 50px;margin-right: 515px;margin-top: -540px;transition: transform 0.3s ease;
               transform: rotate(11deg);opacity: 0.5" >
    <img src="../image/sneaker.png"
         style="height: 40px; width: 40px;margin-right: 530px;margin-top: -710px;transition: transform 0.3s ease;
               transform: rotate(-20deg);opacity: 0.6" >

</div>
</body>
</html>