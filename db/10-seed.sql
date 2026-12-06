-- İlk açılışta ve "Reset lab" ile tekrar çalışır.
DROP TABLE IF EXISTS lab.challenges;
CREATE TABLE lab.challenges (id INT PRIMARY KEY, solved TINYINT(1) NOT NULL DEFAULT 0);
INSERT INTO lab.challenges (id) VALUES (1),(2),(3),(4),(5);

-- Case 1: login bypass
DROP TABLE IF EXISTS case1.users;
CREATE TABLE case1.users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), password VARCHAR(100));
INSERT INTO case1.users (username, password) VALUES
  ('admin', 'q7Vx-2mPz-Lk9R-wE4t'),
  ('john',  'summer2024'),
  ('alice', 'alice!pass');

-- Case 2: UNION based (products catalog shares DB with staff users)
DROP TABLE IF EXISTS case2.products;
CREATE TABLE case2.products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), price DECIMAL(8,2), category VARCHAR(40));
INSERT INTO case2.products (name, price, category) VALUES
  ('Mechanical Keyboard', 1499.90, 'Peripherals'),
  ('Wireless Mouse',       649.00, 'Peripherals'),
  ('USB-C Hub',            899.50, 'Accessories'),
  ('27" 4K Monitor',      7499.00, 'Displays'),
  ('Noise-Cancel Headset',2299.00, 'Audio'),
  ('1TB NVMe SSD',        1899.00, 'Storage');

DROP TABLE IF EXISTS case2.users;
CREATE TABLE case2.users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), password VARCHAR(100), email VARCHAR(100));
INSERT INTO case2.users (username, password, email) VALUES
  ('mark',  'mark1234',         'mark@shop.local'),
  ('admin', 'Un10n_S3l3ct_88k', 'admin@shop.local'),
  ('sara',  'sara_2025',        'sara@shop.local');

-- Case 3: error based
DROP TABLE IF EXISTS case3.users;
CREATE TABLE case3.users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), password VARCHAR(100));
INSERT INTO case3.users (username, password) VALUES
  ('bob',   'bobby99'),
  ('admin', 'Err0r_B4s3d_x7Q'),
  ('eve',   'evening!');

-- Case 4: Final CTF (UNION-based, self-directed). SELECT-only db 'ctf'.
DROP TABLE IF EXISTS ctf.members;
CREATE TABLE ctf.members (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80), title VARCHAR(80));
INSERT INTO ctf.members (name, title) VALUES
  ('Dr. Elif Kaya', 'Dekan'),
  ('Mert Demir',    'Arastirma Gorevlisi'),
  ('Zeynep Ak',     'Ogrenci Temsilcisi');

-- Flag 1: gizli tablo (information_schema ile bulunacak)
DROP TABLE IF EXISTS ctf.v4ult;
CREATE TABLE ctf.v4ult (id INT PRIMARY KEY, flag VARCHAR(100));
INSERT INTO ctf.v4ult (id, flag) VALUES (1, 'HSD{un10n_schema_hunt3r}');

-- Flag 2: md5 login-gate. admin parolasi MD5('sunshine'), kirilir, login -> secret
DROP TABLE IF EXISTS ctf.staff;
CREATE TABLE ctf.staff (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), pass_md5 CHAR(32), secret VARCHAR(100));
INSERT INTO ctf.staff (username, pass_md5, secret) VALUES
  ('admin',  MD5('sunshine'), 'HSD{cr4ck_th3_h4sh_2025}'),
  ('editor', MD5('qwerty'),   NULL);
