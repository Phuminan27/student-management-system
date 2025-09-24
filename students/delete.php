<?php
include "../config/db.php";
 
// ตรวจสอบว่ามีการส่ง id มาหรือไม่
if (!isset($_GET['id'])) {
  die("ไม่พบรหัสนักเรียน");
}
 
$id = $_GET['id'];
 
// ลบนักเรียนจากฐานข้อมูล
$sql = "DELETE FROM students WHERE StudentID=$id";
 
if ($conn->query($sql)) {
  echo "ลบข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
} else {
  echo "เกิดข้อผิดพลาด: " . $conn->error;
}
?>