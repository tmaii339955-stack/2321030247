<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        include "connect.php";
    ?>
    <!-- bắt đầu trang -->
    <header>
        <!-- danh mục -->
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <img class="logo" src="../ảnh/logo_next.png" alt="">
                <li class="muc dang-chon"><a class="lien-ket-muc dang-chon" href="#">Trang chủ</a></li>
                <li class="muc "><a class="lien-ket-muc " href="#">Nhân vật</a></li>
                <li class="muc "><a class="lien-ket-muc " href="#">Series</a></li>
                <li class="muc "><a class="lien-ket-muc " href="#">Phim</a></li>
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
        <div class="banner">
            <!-- <img class="banner-img" src="../ảnh/bìa.jpg" alt=""> -->
            <iframe class="banner-img" src="https://www.youtube.com/embed/hpLGi0dn3OA?si=-epcmfhoAZqDKeTu" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <!-- thể loại -->
        <?php
            $sql = "select * from the_loai";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result))
            {
        ?> 
        <div class="the-loai">
            <div class="ten-the-loai">
                <h3><?php echo $row['ten_the_loai']; ?></h3>
            </div>
            <div class="danh-sach-phim">
                <?php
                    $theLoaiId = $row['id'];
                    $sqlPhim = "select p.*, dd.ten_dao_dien, tl.ten_the_loai from phim p
                    join dao_dien dd on p.dao_dien_id = dd.id
                    join phim_the_loai ptl on p.id = ptl.phim_id
                    join the_loai tl on ptl.the_loai_id = tl.id where tl.id = $theLoaiId";
                    $ketQuaPhim = mysqli_query($conn, $sqlPhim);
                    while($rowPhim = mysqli_fetch_assoc($ketQuaPhim)){
                ?>
                <div class ="phim">
                    <p><?php echo $rowPhim['ten_phim'] ?></p>
                    <img src="../bai 13/<?php echo $rowPhim['poster'] ?>" alt="">
                </div>
                <?php } ?>
            </div>
        </div>
            <?php } ?>

        <div class="the-loai">
            <div class="ten-the-loai">
                <h3>Nhân vật</h3>
        </div>
            <div class="danh-sach-phim">
                <div class="nhan-vat">
                    <img src="../ảnh/4.1.1.jpg" alt="">
                </div>
                <div class="nhan-vat">
                    <img src="../ảnh/4.2.jpg" alt="">
                </div>
                <div class="nhan-vat">
                    <img src="../ảnh/4.3.jpg" alt="">
                </div>
                <div class="nhan-vat">
                    <img src="../ảnh/4.4.jpg" alt="">
                </div>
                <div class="nhan-vat">
                    <img src="../ảnh/4.5.jpg" alt="">
                </div>
                <div class="nhan-vat">
                    <img src="../ảnh/4.1.jpg" alt="">
                </div>
                <div class="nhan-vat">
                    <img src="../ảnh/4.7.jpg" alt="">
                </div>
            </div>
        </div>
    </main>
    <!-- chân trang -->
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