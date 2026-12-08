-- Câu lệnh tạo database
-- create database + tên db

-- create database if not exists wnetflix;

-- nguoi_dung
create table if not exists nguoi_dung (
    id int auto_increment primary key,
    ten_dang_nhap varchar(50) not null,
    mat_khau varchar(30) not null,
    email varchar(50) not null,
    so_dien_thoai varchar(10) not null
);

-- phim
create table if not exists phim (
    id int auto_increment primary key,
    ten_phim varchar(100),
    thoi_luong int,
    nam int,
    gioi_thieu varchar(255),
    dao_dien_id int
);

-- phim_dien_vien
create table if not exists phim_dien_vien (
    id int auto_increment primary key,
    phim_id int not null,
    dien_vien_id int not null
);

-- phim_the_loai
create table if not exists phim_the_loai (
    id int auto_increment primary key,
    phim_id int not null,
    the_loai_id int not null
);
-- dao_dien
create table if not exists dao_dien (
    id int auto_increment primary key,
    ten_dao_dien varchar(50)
);
-- dien_vien
create table if not exists dien_vien (
    id int auto_increment primary key,
    ten_dien_vien varchar(50)
);

-- the_loai
create table if not exists the_loai (
    id int auto_increment primary key,
    ten_the_loai varchar(100)
);

-- quoc_gia
create table if not exists quoc_gia (
    id int auto_increment primary key,
    ten_quoc_gia varchar(50)
);

-- Thêm dữ liệu vào bảng nguoi_dung
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, email, so_dien_thoai) VALUES ('mai', '123', 'admin@gmai.com', '0765733205');
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, email, so_dien_thoai) VALUES ('phuong', '456','phuong@gmail.com', '0377814598');
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, email, so_dien_thoai) VALUES ('ha', '012','ha@gmail.com', '2345678901');
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, email, so_dien_thoai) VALUES ('thuy', '205','thuy@gmail.com', '9999999999');

-- Thêm dữ liệu vào bảng dao_dien
INSERT INTO dao_dien (ten_dao_dien) VALUES ('Fujiko F.Fujio');
INSERT INTO dao_dien (ten_dao_dien) VALUES ('Trấn Thành');
INSERT INTO dao_dien (ten_dao_dien) VALUES ('phuong');
INSERT INTO dao_dien (ten_dao_dien) VALUES ('ha');


-- Thêm dữ liệu vào bảng dien_vien
INSERT INTO dien_vien (ten_dien_vien) VALUES ('tmai');
INSERT INTO dien_vien (ten_dien_vien) VALUES ('phuong');
INSERT INTO dien_vien (ten_dien_vien) VALUES ('thuy');
INSERT INTO dien_vien (ten_dien_vien) VALUES ('ha');
INSERT INTO dien_vien (ten_dien_vien) VALUES ('bach');

-- Thêm dữ liệu vào bảng phim
INSERT INTO phim (ten_phim, thoi_luong, nam, gioi_thieu, dao_dien_id) VALUES ('Doraemon', 120, 1969, 'Doraemon là một trong những biểu tượng văn hóa đại chúng lớn nhất của Nhật Bản', 1);
INSERT INTO phim (ten_phim, thoi_luong, nam, gioi_thieu, dao_dien_id) VALUES ('Bố già', 128, 2021, 'Là một tác phẩm điện ảnh Việt Nam rất nổi tiếng ', null);
INSERT INTO phim (ten_phim, thoi_luong, nam, gioi_thieu, dao_dien_id) VALUES ('Tom&Jerry', 100, 1940, 'Là Loạt phim hoạt hình hài hước kinh điển của Mỹ', null);

-- Thêm dữ liệu vào bảng quoc_gia
INSERT INTO quoc_gia (ten_quoc_gia) VALUES ('Nhật Bản');
INSERT INTO quoc_gia (ten_quoc_gia) VALUES ('Việt Nam');

-- Thêm dữ liệu vào bảng the_loai
INSERT INTO the_loai (ten_the_loai) VALUES ('kinh dị');
INSERT INTO the_loai (ten_the_loai) VALUES ('hài');
INSERT INTO the_loai (ten_the_loai) VALUES ('Lãng mạn');
INSERT INTO the_loai (ten_the_loai) VALUES ('kịch tính');
INSERT INTO the_loai (ten_the_loai) VALUES ('lãng mạn');

-- Join phim và the_loai
SELECT * FROM phim p -- select * from: lấy dữ liệu từ bảng phim, p: đặt tên viết tắt cho bảng phim
join phim_the_loai ptl -- join: kết hợp 2 bảng phim (phim và phim_the_loai)
on p.id = ptl.phim_id -- on: xác định điều kiện liên kết giữa 2 bảng, p.id = ptl.phim_id: ghép các dòng có id của bảng phim bằng với phim_id của bảng phim_the_loai
join the_loai tl -- join: kết hợp 2 bảng phim (phim_the_loai và the_loai)
on ptl.the_loai_id = tl.id -- on: xác định điều kiện liên kết giữa 2 bảng, ptl.the_loai_id = tl.id: ghép các dòng có the_loai_id của bảng phim_the_loai bằng với id của bảng the_loai
where p.id = 5; --where: lọc dữ liệu, p.id = 5: lấy ra phim có id = 5

-- Join phim và dien_vien
SELECT * FROM phim p -- select * from: lấy dữ liệu từ bảng phim, p: đặt tên viết tắt cho bảng phim
join phim_dien_vien pdv -- join: kết hợp 2 bảng phim (phim và phim_dien_vien)
on p.id = pdv.phim_id -- on : xác định điều kiện liên kết giữa 2 bảng, p.id = pdv.phim_id: ghép các dòng có id của bảng phim bằng với phim_id của bảng phim_dien_vien
join dien_vien dv -- join: kết hợp 2 bảng phim (phim_dien_vien và dien_vien)
on pdv.dien_vien_id = dv.id -- on: xác định điều kiện liên kết giữa 2 bảng, pdv.dien_vien_id = dv.id: ghép các dòng có dien_vien_id của bảng phim_dien_vien bằng với id của bảng dien_vien
where p.id = 6; --where: lọc dữ liệu, p.id = 6: lấy ra phim có id = 6

-- select * : Lấy hết dữ liệu trong bảng
SELECT * FROM phim;
-- select lấy ra dữ liệu
-- insert: thêm dữ liệu vào bảng
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, email, so_dien_thoai) VALUES ('Pthuy', 'Pthuynee', 'Pthuy@gmail.com', '0333797893'); --không cần thiết phải thêm id vì id là auto_increment
-- update: cập nhật dữ liệu trong bảng
UPDATE nguoi_dung SET ten_dang_nhap = 'Pthuy123' WHERE id = 1; --'Pthuy123' là giá trị mới, id = 1 là đổi tên đăng nhập của người dùng có id = 1 thành 'Pthuy123'
-- delete: xóa dữ liệu trong bảng
DELETE FROM nguoi_dung WHERE id = 1; -- id = 1 là xoá người dùng có id = 1; nếu bỏ WHERE thì sẽ xoá hết dữ liệu trong bảng