CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(30) NOT NULL UNIQUE,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(255) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    jumlah_halaman INT NOT NULL,
    sinopsis TEXT,
    rating DECIMAL(2,1) DEFAULT 0.0,
    status ENUM('Tersedia', 'Dipinjam') DEFAULT 'Tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE borrow_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    nama_peminjam VARCHAR(255) NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE DEFAULT NULL,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

INSERT INTO books (isbn, judul, penulis, tahun_terbit, jumlah_halaman, sinopsis, rating, status) VALUES
('978-602-8519-93-9', 'Laskar Pelangi', 'Andrea Hirata', 2005, 534, 'Kisah perjuangan anak-anak Belitung dalam meraih pendidikan di tengah keterbatasan.', 4.5, 'Tersedia'),
('978-979-3062-92-1', 'Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 535, 'Novel sejarah yang mengisahkan perjuangan Minke, seorang pribumi terdidik di era kolonial Belanda.', 4.8, 'Dipinjam'),
('978-602-03-3231-8', 'Pulang', 'Tere Liye', 2015, 400, 'Seorang anak harus memilih antara mengikuti jejak ayahnya atau menentukan jalan hidupnya sendiri.', 4.2, 'Tersedia'),
('978-602-02-0342-9', 'Dilan: Dia adalah Dilanku Tahun 1990', 'Pidi Baiq', 2014, 332, 'Kisah cinta antara Dilan dan Milea yang berlatar belakang tahun 1990-an di Bandung.', 4.0, 'Dipinjam'),
('978-979-780-123-0', 'Perahu Kertas', 'Dee Lestari', 2009, 444, 'Dua insan dengan impian besar yang takdirnya dipertemukan melalui perahu kertas.', 4.3, 'Tersedia'),
('978-602-291-203-5', 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 1982, 408, 'Kisah Srintil, seorang ronggeng di Dukuh Paruk yang hidup dalam kemiskinan dan pergolakan sosial.', 4.6, 'Tersedia'),
('978-979-1227-88-9', 'Sang Pemimpi', 'Andrea Hirata', 2006, 292, 'Sekuel Laskar Pelangi yang mengisahkan perjuangan Arai dan Ikal meraih mimpi ke Eropa.', 4.4, 'Dipinjam'),
('978-602-02-0001-0', 'Negeri 5 Menara', 'Ahmad Fuadi', 2009, 416, 'Kisah enam santri dari berbagai daerah yang bersekolah di Pondok Madani dan mewujudkan impian mereka.', 4.1, 'Tersedia'),
('978-979-1610-06-1', 'Habis Gelap Terbitlah Terang', 'R.A. Kartini', 1911, 368, 'Kumpulan surat-surat Kartini yang menggambarkan pemikiran dan perjuangan emansipasi wanita.', 4.7, 'Tersedia'),
('978-602-03-0897-9', 'Koala Kumal', 'Raditya Dika', 2015, 248, 'Kumpulan cerita lucu dan absurd tentang kehidupan sehari-hari penulis.', 3.8, 'Tersedia');

INSERT INTO borrow_history (book_id, nama_peminjam, tanggal_pinjam, tanggal_kembali) VALUES
(1, 'Ahmad Rizki', '2026-01-15', '2026-01-22'),
(1, 'Siti Nurhaliza', '2026-02-10', '2026-02-17'),
(2, 'Bambang Supriyadi', '2026-01-20', NULL),
(2, 'Dewi Lestari', '2026-03-01', '2026-03-08'),
(3, 'Rudi Hartono', '2026-02-05', '2026-02-12'),
(3, 'Mega Sari', '2026-03-15', '2026-03-22'),
(4, 'Fajar Nugroho', '2026-01-10', NULL),
(4, 'Indah Permata', '2026-04-01', '2026-04-08'),
(5, 'Agus Wijaya', '2026-02-20', '2026-02-27'),
(5, 'Rina Marlina', '2026-05-10', '2026-05-17'),
(6, 'Hendra Gunawan', '2026-03-05', '2026-03-12'),
(6, 'Sri Wahyuni', '2026-06-01', NULL),
(7, 'Doni Prasetyo', '2026-01-25', NULL),
(7, 'Lina Susanti', '2026-04-15', '2026-04-22'),
(8, 'Tono Suhartono', '2026-02-15', '2026-02-22'),
(8, 'Fitri Handayani', '2026-05-20', '2026-05-27'),
(9, 'Yudi Setiawan', '2026-03-20', '2026-03-27'),
(9, 'Nina Rahmawati', '2026-06-15', NULL),
(10, 'Adi Firmansyah', '2026-04-10', '2026-04-17'),
(10, 'Cici Permata Sari', '2026-07-01', '2026-07-08');
