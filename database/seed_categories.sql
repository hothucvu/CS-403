-- Chạy sau csdl.sql để có ít nhất một danh mục khi Đăng bán.
USE `cs403`;
INSERT INTO categories(name,slug,description)
SELECT 'Điện tử','dien-tu','Thiết bị điện tử đã qua sử dụng'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE slug='dien-tu');
INSERT INTO categories(name,slug,description)
SELECT 'Thời trang','thoi-trang','Quần áo, phụ kiện'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE slug='thoi-trang');
INSERT INTO categories(name,slug,description)
SELECT 'Sách','sach','Sách, tài liệu học tập'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE slug='sach');
INSERT INTO categories(name,slug,description)
SELECT 'Gia dụng','gia-dung','Đồ dùng gia đình'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE slug='gia-dung');
