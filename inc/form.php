<?php

// الاتصال بقاعدة البيانات (تأكد من معلومات الاتصال)
$conn = mysqli_connect('localhost', 'root', '', 'win');
if (!$conn) {
    echo 'فشل الاتصال بقاعدة البيانات';
    exit;
}

// مصفوفة الأخطاء
$errors = [
    'firstNameError' => '',
    'lastNameError'  => '',
    'emailError'     => ''
];

// تعريف المتغيرات قبل الاستخدام
$firstName = '';
$lastName  = '';
$email     = '';

if (isset($_POST['submit'])) {
    // جلب القيم من الفورم
    $firstName = $_POST['firstName'] ?? '';
    $lastName  = $_POST['lastName'] ?? '';
    $email     = $_POST['email'] ?? '';

    // التحقق من الحقول
    if (empty($firstName)) {
        $errors['firstNameError'] = 'يرجي إدخال الأسم الأول';
    }
    if (empty($lastName)) {
        $errors['lastNameError'] = 'يرجي إدخال الأسم الأخير';
    }
    if (empty($email)) {
        $errors['emailError'] = 'يرجي إدخال الإيميل';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['emailError'] = 'صيغة البريد الإلكتروني غير صحيحة';
    }

    // إذا لم توجد أخطاء، نحفظ البيانات
    if (!array_filter($errors)) {
        $firstName = mysqli_real_escape_string($conn, $firstName);
        $lastName  = mysqli_real_escape_string($conn, $lastName);
        $email     = mysqli_real_escape_string($conn, $email);

        $sql = "INSERT INTO users (firstName, lastName, email)
                VALUES ('$firstName', '$lastName', '$email')";

        if (mysqli_query($conn, $sql)) {
            header('Location:' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    }
}
?>
