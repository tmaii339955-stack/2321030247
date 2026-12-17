<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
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
                        <h2><?php echo $rowPhim['ten_phim'] ?></h2>
                        <a href="index.php?trang=chitietphim&id=<?php echo $rowPhim['id'] ?>">
                        <img src="../bai 13/<?php echo $rowPhim['poster'] ?>" alt="">
                        </a>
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
    </div>
    <main>
</body>
</html>
        