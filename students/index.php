    <?php
    include "../config/db.php";
    include "../includes/header.php";

    //ดึงข้อมูลนักเรียนทั้งหมด
    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);
    ?>

    <h2>รายชื่อนักเรียน</h2>
    <a href="add.php">+ เพิ่มนักเรียน</a>
    <a href="report.php" target="_blank"> Export PDF</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>ชื่อ-นามสกุล</th>
            <th>เพศ</th>
            <th>วันเกิด</th>
            <th>GPA</th>
            <th>การจัดการ</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['StudentID']; ?></td>
                <td><?php echo $row['FullName']; ?></td>
                <td><?php echo $row['Gender']; ?></td>
                <td><?php echo $row['BirthDate']; ?></td>
                <td><?php echo $row['GPA']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['StudentID'] ?>">แก้ไข</a>
                    <a href="delete.php?id=<?= $row['StudentID'] ?>" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php include "../includes/footer.php"; ?>