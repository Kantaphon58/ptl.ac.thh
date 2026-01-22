<?php
session_start();
include('student_records.php'); // เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่าเป็นครูหรือไม่ (สมมติว่าใช้ $_SESSION['role'])
if (!isset($_SESSION['user_id']) || $_GET['id'] == '') {
    header("Location: index.php");
    exit();
}

$subject_id = mysqli_real_escape_string($conn, $_GET['id']);
$user_id = $_SESSION['user_id'];

// ดึงข้อมูลวิชา
$sub_sql = "SELECT subject_name FROM subjects WHERE id = '$subject_id'";
$sub_res = mysqli_query($conn, $sub_sql);
$subject = mysqli_fetch_assoc($sub_res);

// คำสั่ง SQL ดึงงานของนักเรียนทุกคนในวิชานี้ (JOIN ตาราง users เพื่อเอาชื่อนักเรียน)
$sql_work = "SELECT notes.*, users.username AS student_name 
             FROM notes 
             JOIN users ON notes.user_id = users.id 
             WHERE notes.subject_id = '$subject_id' 
             ORDER BY notes.created_at DESC";
$res_work = mysqli_query($conn, $sql_work);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบตรวจงาน - <?php echo $subject['subject_name']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #38a1bd; --bg: #f4f7f9; }
        body { font-family: 'Sarabun', sans-serif; background-color: var(--bg); padding: 30px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 20px; shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: var(--primary); color: white; }
        .btn-check { background: var(--primary); color: white; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-size: 0.9rem; }
        .status-badge { background: #e3f2fd; color: #1976d2; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" style="text-decoration: none; color: var(--primary);">← กลับหน้าหลัก</a>
    <h2>📊 รายงานการส่งงาน: <?php echo htmlspecialchars($subject['subject_name']); ?></h2>
    
    <table>
        <thead>
            <tr>
                <th>นักเรียน</th>
                <th>หัวข้องาน</th>
                <th>วันที่ส่ง</th>
                <th>ไฟล์แนบ</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($res_work)) { 
                // นับจำนวนไฟล์แนบของงานชิ้นนี้
                $note_id = $row['id'];
                $f_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM note_files WHERE note_id = '$note_id'"));
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['student_name']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><small><?php echo $row['created_at']; ?></small></td>
                <td><span class="status-badge">📎 <?php echo $f_count; ?> ไฟล์</span></td>
                <td>
                    <a href="view_note.php?id=<?php echo $row['id']; ?>" class="btn-check">🔍 เปิดตรวจงาน</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>