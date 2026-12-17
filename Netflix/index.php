<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- bắt đầu trang -->
    <header>
        <!-- danh mục -->
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <img class="logo" src="../ảnh/logo_next.png" alt="">
                <li class="muc dang-chon"><a class="lien-ket-muc dang-chon" href="index.php?trang=trangchu">Trang chủ</a></li>
                <li class="muc "><a class="lien-ket-muc " href="index.php?trang=nhanvat">Nhân vật</a></li>
                <li class="muc "><a class="lien-ket-muc " href="#">Series</a></li>
                <li class="muc "><a class="lien-ket-muc " href="index.php?trang=phim">Phim</a></li>
                <li class="muc "><a class="lien-ket-muc " href="#">Mới & Phổ biến</a></li>
                <li class="muc "><a class="lien-ket-muc " href="#">Netflix của tôi</a></li>
                <li class="muc "><a class="lien-ket-muc " href="#">Duyệt tìm theo ngôn ngữ</a></li>
            </ul>
        </nav>
        <div class="chuc-nang">
            <img class="avata" src="../ảnh/trẻ em.jpg" alt="">
        </div>
    </header>
    <!-- nội dung chính trang -->
    <main>
        <?php
            include "connect.php";
            if(isset($_GET['trang'])){
                switch($_GET['trang']){
                    case "trangchu":
                        include("trangchu.php");
                        break;
                    case "phim":
                        include("phim.php");
                        break;
                    case "chitietphim":
                        include("chitietphim.php");
                        break;
                    case "dangxuat":
                        session_destroy();
                        header('location: dangnhap.php');
                        break;
                } 
            }
            else{
                include("trangchu.php");
            }
        ?>
    </main>
    <!-- chân trang -->
    <footer>
        <div class="danh-sach-mo-ta">
            <!-- cột1 -->            
            <div>
                <p>Mô tả âm thanh</p>
                <p>Việc làm</p>
                <p>Tùy chọn cookie</p>
                <p>1997-2026 Netflix,lnc.</p>
            </div>
            <!-- cột 2 -->
            <div>
                <p>Thẻ quà tặng</p>
                <p>Điều khoản sử dụng</p>
                <p>Thông tin doanh nghiệp</p>
            </div>
            <!-- cột 3 -->
            <div>
                <p>Trung tâm đa phương tiện</p>
                <p>Quyền riêng tư</p>
                <p>Liên hệ với chúng tôi</p>
            </div>
            <!-- cột 4 -->
            <div>
                <p>Quan hệ với nhà đầu tư</p>
                <p>Thông báo hợp pháp</p>
            </div>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>