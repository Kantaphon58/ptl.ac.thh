<?php
session_start();
include('student_records.php'); // เชื่อมต่อฐานข้อมูล

if (isset($_POST['register'])) {
    // 1. รับค่าจากฟอร์มและป้องกัน SQL Injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']); // รับค่าจาก Select 'student' หรือ 'teacher'

    // 2. ตรวจสอบว่ามีอีเมลนี้อยู่ในระบบแล้วหรือยัง
    $check_email = "SELECT email FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $check_email);
    
    if (mysqli_num_rows($result) > 0) {
        // หากพบอีเมลซ้ำ
        echo "<script>alert('ขออภัย! อีเมลนี้ถูกใช้งานไปแล้ว'); window.history.back();</script>";
        exit();
    }

    // 3. บันทึกข้อมูลลงฐานข้อมูล
    // หมายเหตุ: ในฐานข้อมูลของคุณ รหัสผ่านถูกเก็บเป็นข้อความธรรมดา (Plain Text)
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";

    if (mysqli_query($conn, $sql)) {
        // สมัครสำเร็จ
        echo "<script>alert('สมัครสมาชิกสำเร็จแล้ว! กรุณาเข้าสู่ระบบ'); window.location.href='login.php';</script>";
        exit();
    } else {
        // หากเกิดข้อผิดพลาดจาก Query
        echo "<script>alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "'); window.history.back();</script>";
        exit();
    }

} else {
    // หากเข้าไฟล์นี้โดยตรงโดยไม่ผ่านฟอร์ม
    header("Location: register.php");
    exit();
}
?>