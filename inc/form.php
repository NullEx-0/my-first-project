<?php
$fname = $_POST["firstname"];
$lname = $_POST["lastname"];
$email = $_POST["email"];

$errors = [
    'firstnameError' => '',
    'lastnameError' => '',
    'emailError' => '',
];

if (isset($_POST["submit"])){
    
    // تحقق الاسم الاول
    if(empty($fname)){
        $errors['firstnameError'] = 'ادخال الاسم الاول';
    }
    // تحقق الاسم الاخير
    if(empty($lname)){
        $errors['lastnameError'] = 'ادخال الاسم الاخير';
    }
    // تحقق الايميل
    if(empty($email)){
        $errors['emailError'] = 'ادخل البريد الالكتروني';
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['emailError'] = 'ادخل بريد الكتروني صحيح';
    }
    // تحقق عدم وجود اخطاء
    if(!array_filter($errors)){
        $fname = mysqli_real_escape_string($conn, $_POST["firstname"]);
        $lname = mysqli_real_escape_string($conn, $_POST["lastname"]);
        $email = mysqli_real_escape_string($conn, $_POST["email"]);

        $sql = "INSERT INTO users(firstname, lastname, email) VALUE ('$fname', '$lname', '$email')";
        
        if(mysqli_query($conn, $sql)){
            header('Location: ' . $_SERVER['PHP_SELF']);
        }else{
            echo 'Error: ' . mysqli_error($conn);
        }
    }
}


