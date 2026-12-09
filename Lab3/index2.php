<?php
require __DIR__ . "/includes/header.php";
require __DIR__ . "/classes/Student.php";
$student=[
    new Student("SV001","Nguyễn Văn A","Nam",2005,8.5,9.0,7,5),
    new Student("SV002","Trần Thị B","Nữ",2004,9.0,8.0,9.5),
    new Student("SV003","Lê Văn C","Nam",2005,7.5,8.0,8.5),
    new Student("SV004","Lê Minh Gia Mẫn","Nam",2000,7,8.8,8.5),
    new Student("SV005","Võ Phi Thái","Nữ",2007,8.5,9.0,8.5),
    new Student("SV006","Trần Thế Duy","Nữ",2007,9.5,7.0,7.5),
    new Student("SV007","Trần Thị Yến Nhi","Nữ",2007,5,2,0),
    new Student("SV008","Đỗ Trung Nghĩa","Nam",2002,9.5,9.0,9.9),
    new Student("SV009","Đỗ Nam Trum","Nam",1952,9.9,9.9,9.9),
    new Student("SV010","Trần Thanh Hoài siêu cấp đẹp trai vô địch","Nam",2006,10,10,10)
];
?>
<main class="container my-5">
    <section class="mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Năm sinh</th>
                <th>Điểm HTML</th>
                <th>Điểm CSS</th>
                <th>Điểm PHP</th>
                <th>Tổng điểm</th>
                <th>Tuổi</th>
                <th>Xếp loại</th>
                <th>Học bổng</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($student as $student){
                $student->showInfo();
            }
            ?>
        </tbody>
        </table>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php" ?>
