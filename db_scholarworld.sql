-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 02, 2026 at 09:49 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_scholarworld`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookmarks`
--

CREATE TABLE `bookmarks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `scholarship_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookmarks`
--

INSERT INTO `bookmarks` (`id`, `user_id`, `scholarship_id`, `created_at`) VALUES
(1, 2, 41, '2026-05-16 09:34:29'),
(2, 2, 45, '2026-05-16 09:34:29'),
(3, 3, 42, '2026-05-16 09:34:29'),
(4, 3, 48, '2026-05-16 09:34:29'),
(5, 4, 43, '2026-05-16 09:34:29'),
(6, 4, 50, '2026-05-16 09:34:29'),
(7, 5, 44, '2026-05-16 09:34:29'),
(8, 5, 47, '2026-05-16 09:34:29'),
(9, 6, 46, '2026-05-16 09:34:29'),
(10, 6, 49, '2026-05-16 09:34:29'),
(11, 7, 41, '2026-05-16 09:34:29'),
(12, 7, 48, '2026-05-16 09:34:29'),
(13, 8, 45, '2026-05-16 09:34:29'),
(14, 8, 50, '2026-05-16 09:34:29'),
(15, 9, 42, '2026-05-16 09:34:29'),
(16, 9, 47, '2026-05-16 09:34:29'),
(17, 10, 43, '2026-05-16 09:34:29'),
(18, 10, 49, '2026-05-16 09:34:29'),
(22, 13, 43, '2026-05-22 08:48:11');

-- --------------------------------------------------------

--
-- Table structure for table `pertanyaan_user`
--

CREATE TABLE `pertanyaan_user` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `pertanyaan` longtext NOT NULL,
  `jawaban` longtext DEFAULT NULL,
  `status` enum('Menunggu Jawaban','Sudah Dijawab') DEFAULT 'Menunggu Jawaban',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pertanyaan_user`
--

INSERT INTO `pertanyaan_user` (`id`, `user_id`, `nama`, `email`, `pertanyaan`, `jawaban`, `status`, `created_at`) VALUES
(61, 3, 'Alya Rahma Putri', 'alya@gmail.com', 'Saya ingin menanyakan mengenai beasiswa fully funded untuk jenjang S1 di luar negeri, khususnya negara Korea Selatan dan Jepang. Saya saat ini merupakan mahasiswa semester 2 dan memiliki IPK yang cukup baik. Namun saya masih bingung mengenai persiapan awal yang harus dilakukan sejak sekarang agar peluang lolos beasiswa semakin besar di masa depan. Saya juga ingin mengetahui apakah pengalaman organisasi, volunteer, lomba, dan kemampuan bahasa asing benar-benar sangat berpengaruh dalam proses seleksi penerima beasiswa internasional.', 'Terima kasih telah menghubungi tim ScholarWorld. Untuk meningkatkan peluang mendapatkan beasiswa fully funded di luar negeri, terutama Korea Selatan dan Jepang, ada beberapa hal penting yang perlu dipersiapkan sejak dini. Pertama, pertahankan IPK sebaik mungkin karena sebagian besar penyedia beasiswa menjadikan nilai akademik sebagai salah satu indikator utama seleksi. Kedua, aktiflah dalam organisasi kampus, volunteer, seminar nasional maupun internasional, dan kegiatan sosial lainnya karena hal tersebut menunjukkan kemampuan kepemimpinan, komunikasi, serta kontribusi sosial yang sangat dihargai oleh pihak penyelenggara beasiswa.\r\n\r\nSelain itu, kemampuan bahasa asing juga menjadi faktor yang sangat penting. Untuk Korea Selatan biasanya membutuhkan TOPIK atau IELTS, sedangkan Jepang dapat membutuhkan JLPT maupun IELTS atau TOEFL tergantung universitas tujuan. Kami juga menyarankan agar mulai membangun portofolio prestasi, sertifikat pelatihan, pengalaman proyek, dan relasi akademik dengan dosen. Jangan lupa untuk melatih kemampuan menulis motivation letter dan essay sejak sekarang karena bagian tersebut sering menjadi penentu utama lolos atau tidaknya kandidat beasiswa internasional.\r\n\r\nPersiapan beasiswa sebenarnya merupakan proses jangka panjang yang membutuhkan konsistensi. Semakin awal Anda mempersiapkan diri, maka semakin besar peluang Anda untuk memiliki profil yang kuat dan kompetitif dibandingkan kandidat lainnya dari berbagai negara.', 'Sudah Dijawab', '2026-05-20 01:10:00'),
(62, 4, 'Salsa Bila Putri', 'salsa@gmail.com', 'Saya ingin bertanya apakah mahasiswa semester akhir masih memiliki kesempatan besar untuk mengikuti program beasiswa exchange student ke luar negeri? Saya merasa terlambat mempersiapkan diri karena baru mulai tertarik dengan program internasional di semester 6 ini.', 'Mahasiswa semester akhir masih memiliki kesempatan mengikuti program exchange student maupun short course internasional selama memenuhi persyaratan yang ditentukan oleh penyelenggara program. Banyak program pertukaran pelajar yang menerima mahasiswa semester 5 hingga semester 7 selama status akademiknya masih aktif dan mendapatkan izin dari universitas asal.\r\n\r\nKami menyarankan agar segera mulai mencari informasi program yang sesuai dengan jurusan dan minat Anda. Fokuslah pada persiapan dokumen seperti transkrip nilai, surat rekomendasi dosen, motivation letter, sertifikat bahasa asing, serta paspor. Selain itu, penting juga untuk aktif mengikuti seminar internasional atau kegiatan kampus yang dapat memperkuat profil akademik Anda.\r\n\r\nJangan merasa terlambat karena banyak penerima beasiswa yang justru baru mulai mempersiapkan diri di semester akhir namun berhasil lolos karena memiliki strategi persiapan yang baik, disiplin, serta konsisten dalam memperbaiki kualitas diri.', 'Sudah Dijawab', '2026-05-20 02:15:00'),
(63, 5, 'Nabila Azzahra', 'nabila@gmail.com', 'Saya ingin bertanya mengenai perbedaan antara fully funded dan partially funded scholarship. Saya masih bingung fasilitas apa saja yang biasanya ditanggung oleh kedua jenis beasiswa tersebut.', 'Fully funded scholarship merupakan jenis beasiswa yang menanggung hampir seluruh kebutuhan penerima selama masa studi berlangsung. Umumnya cakupan fully funded meliputi biaya kuliah penuh, biaya hidup bulanan, tiket pesawat, asuransi kesehatan, biaya visa, biaya penelitian, hingga akomodasi. Program seperti LPDP, Chevening, Erasmus+, MEXT, dan Global Korea Scholarship termasuk contoh beasiswa fully funded yang sangat populer.\r\n\r\nSedangkan partially funded scholarship hanya menanggung sebagian kebutuhan saja. Misalnya hanya membebaskan biaya kuliah tanpa biaya hidup, atau hanya memberikan bantuan dana tertentu. Oleh karena itu, penerima partially funded biasanya tetap perlu menyiapkan dana tambahan pribadi.\r\n\r\nKami menyarankan untuk membaca detail benefit pada setiap program beasiswa dengan teliti agar memahami fasilitas apa saja yang benar-benar ditanggung oleh penyelenggara. Jangan hanya melihat istilah fully funded atau partially funded tanpa membaca rincian benefit secara lengkap.', 'Sudah Dijawab', '2026-05-20 03:20:00'),
(64, 6, 'Cindy Maharani', 'cindy@gmail.com', 'Saya ingin mengetahui apakah pengalaman membuat project digital atau website dapat membantu meningkatkan peluang lolos beasiswa internasional di bidang teknologi informasi?', 'Pengalaman membuat project digital, website, aplikasi, maupun penelitian teknologi sangat membantu dalam meningkatkan peluang lolos beasiswa internasional, terutama untuk bidang teknologi informasi, sistem informasi, computer science, dan bidang digital lainnya. Banyak universitas luar negeri sangat menghargai calon mahasiswa yang memiliki kemampuan praktik dan portofolio nyata dibandingkan hanya nilai akademik semata.\r\n\r\nKami menyarankan agar Anda mulai membangun portofolio online seperti GitHub, website pribadi, atau dokumentasi project yang pernah dibuat. Jika memungkinkan, ikuti lomba teknologi, hackathon, penelitian dosen, atau sertifikasi digital untuk memperkuat profil akademik dan profesional Anda.\r\n\r\nPortofolio yang baik akan menunjukkan bahwa Anda memiliki kemampuan problem solving, kreativitas, kemampuan teknis, dan kesiapan menghadapi lingkungan akademik internasional yang kompetitif. Hal tersebut tentu akan menjadi nilai tambah yang sangat besar dalam proses seleksi scholarship.', 'Sudah Dijawab', '2026-05-20 04:10:00'),
(65, 7, 'Putri Ameliana', 'putri@gmail.com', 'Saya ingin bertanya apakah motivation letter benar-benar sangat penting dalam proses seleksi beasiswa? Bagaimana cara membuat motivation letter yang bagus dan menarik perhatian reviewer?', 'Motivation letter merupakan salah satu dokumen paling penting dalam proses seleksi beasiswa karena melalui dokumen tersebut pihak reviewer dapat memahami tujuan, motivasi, pengalaman, visi masa depan, serta alasan mengapa Anda layak dipilih sebagai penerima beasiswa.\r\n\r\nUntuk membuat motivation letter yang baik, Anda perlu menulis secara jujur, personal, dan terstruktur. Jelaskan latar belakang pendidikan, pengalaman organisasi atau sosial, alasan memilih jurusan dan universitas tujuan, tujuan karier masa depan, serta kontribusi yang ingin diberikan setelah menyelesaikan studi.\r\n\r\nHindari menulis terlalu umum atau menggunakan template tanpa penyesuaian. Gunakan bahasa formal namun tetap menunjukkan karakter dan passion Anda secara kuat. Motivation letter yang baik bukan hanya menjelaskan prestasi, tetapi juga mampu menunjukkan mimpi, tujuan hidup, dan dampak positif yang ingin Anda berikan kepada masyarakat.', 'Sudah Dijawab', '2026-05-20 05:05:00'),
(66, 8, 'Dinda Safitri', 'dinda@gmail.com', 'Saya sering merasa minder karena belum pernah memenangkan lomba tingkat nasional. Apakah peluang saya untuk mendapatkan beasiswa masih besar?', 'Tentu saja peluang Anda masih sangat besar. Banyak penerima beasiswa internasional maupun dalam negeri yang tidak memiliki prestasi lomba tingkat nasional namun tetap berhasil lolos karena memiliki keunggulan lain seperti IPK yang baik, pengalaman organisasi, kontribusi sosial, kemampuan komunikasi, essay yang kuat, dan motivasi belajar yang jelas.\r\n\r\nPerlu dipahami bahwa seleksi beasiswa biasanya mempertimbangkan kandidat secara menyeluruh, bukan hanya berdasarkan satu aspek saja. Oleh karena itu, fokuslah pada pengembangan diri secara konsisten.\r\n\r\nAnda dapat mulai mengikuti seminar, volunteer, proyek sosial, pelatihan online, penelitian dosen, maupun kegiatan kepemimpinan kampus. Hal-hal tersebut tetap sangat bernilai dalam proses seleksi beasiswa dan bahkan sering menjadi pertimbangan penting bagi pihak reviewer.', 'Sudah Dijawab', '2026-05-20 06:00:00'),
(67, 9, 'Rara Khairunnisa', 'rara@gmail.com', 'Saya ingin bertanya apakah ScholarWorld menyediakan informasi jadwal pembukaan beasiswa luar negeri setiap tahunnya?', 'ScholarWorld menyediakan berbagai informasi mengenai jadwal pembukaan beasiswa dalam negeri maupun luar negeri yang diperbarui secara berkala. Kami berusaha membantu mahasiswa Indonesia agar tidak tertinggal informasi penting terkait deadline pendaftaran, persyaratan administrasi, jadwal wawancara, hingga pengumuman hasil seleksi.\r\n\r\nKami menyarankan agar Anda rutin memantau website ScholarWorld serta mengikuti media sosial resmi kami agar mendapatkan update terbaru mengenai program scholarship internasional seperti LPDP, Erasmus+, Chevening, Fulbright, DAAD, MEXT, GKS, dan berbagai program lainnya.\r\n\r\nSelain itu, kami juga menyediakan berbagai tips persiapan dokumen, essay, motivation letter, hingga wawancara scholarship agar mahasiswa dapat mempersiapkan diri dengan lebih matang dan terarah.', 'Sudah Dijawab', '2026-05-20 06:40:00'),
(68, 10, 'Siti Nurhaliza', 'siti@gmail.com', 'Saya ingin mengetahui apakah sertifikat webinar dan seminar online masih dianggap penting untuk pendaftaran beasiswa?', 'Sertifikat webinar dan seminar online tetap dapat menjadi nilai tambahan dalam pendaftaran beasiswa, terutama jika seminar tersebut relevan dengan bidang studi, pengembangan diri, kepemimpinan, atau isu global tertentu. Walaupun sertifikat webinar bukan faktor utama, namun keberadaan sertifikat tersebut menunjukkan bahwa Anda aktif belajar dan memiliki semangat meningkatkan kapasitas diri.\r\n\r\nNamun demikian, kami menyarankan agar Anda tidak hanya fokus mengumpulkan sertifikat semata. Akan lebih baik jika diimbangi dengan pengalaman nyata seperti organisasi, volunteer, penelitian, project, atau kontribusi sosial yang dapat menunjukkan dampak nyata dari kemampuan dan minat Anda.\r\n\r\nFokus utama tetaplah pada kualitas pengalaman dan konsistensi pengembangan diri, bukan sekadar jumlah sertifikat yang dimiliki.', 'Sudah Dijawab', '2026-05-20 07:20:00'),
(69, 11, 'Aulia Ramadhani', 'aulia@gmail.com', 'Saya ingin bertanya apakah mahasiswa hubungan internasional memiliki peluang besar mendapatkan beasiswa pertukaran pelajar?', 'Mahasiswa hubungan internasional memiliki peluang yang sangat besar untuk mengikuti program pertukaran pelajar karena bidang studi tersebut sangat berkaitan dengan isu global, diplomasi internasional, budaya lintas negara, dan kerja sama internasional.\r\n\r\nBanyak universitas dan lembaga internasional justru secara aktif mencari mahasiswa dengan latar belakang hubungan internasional untuk mengikuti exchange program. Kami menyarankan agar Anda mulai meningkatkan kemampuan bahasa Inggris, memperluas wawasan internasional, aktif dalam organisasi kampus atau konferensi internasional, serta memperkuat kemampuan komunikasi dan public speaking.\r\n\r\nHal tersebut akan sangat membantu dalam proses seleksi program internasional dan meningkatkan peluang diterima pada program scholarship maupun exchange student.', 'Sudah Dijawab', '2026-05-20 08:00:00'),
(70, 12, 'Nisa Aprilia', 'nisa@gmail.com', 'Saya ingin mengetahui tips menghadapi wawancara beasiswa agar tidak gugup dan bisa menjawab dengan baik.', 'Wawancara beasiswa merupakan tahap penting yang bertujuan untuk mengenal karakter, motivasi, kesiapan, dan tujuan masa depan kandidat secara lebih mendalam. Agar tidak gugup, Anda perlu mempersiapkan diri dengan memahami profil beasiswa, universitas tujuan, alasan memilih program studi, serta rencana kontribusi setelah lulus.\r\n\r\nLatihlah jawaban untuk pertanyaan umum seperti perkenalan diri, alasan memilih negara tujuan, pengalaman organisasi, tantangan terbesar dalam hidup, hingga rencana karier masa depan.\r\n\r\nSelain itu, penting untuk menjaga kontak mata, berbicara dengan tenang, serta menunjukkan antusiasme dan rasa percaya diri selama wawancara berlangsung. Semakin sering Anda berlatih, maka rasa gugup akan semakin berkurang.', 'Sudah Dijawab', '2026-05-20 08:45:00'),
(71, 13, 'Mitha Aulia Nisrina', 'mithaaulianisrina@gmail.com', 'Saya ingin bertanya bagaimana cara membangun CV yang menarik untuk pendaftaran beasiswa internasional khususnya di bidang teknologi dan sistem informasi?', 'CV untuk pendaftaran beasiswa internasional sebaiknya dibuat secara profesional, rapi, dan fokus pada pencapaian akademik maupun pengalaman relevan. Untuk bidang teknologi dan sistem informasi, Anda dapat mencantumkan pengalaman membuat website, aplikasi, project UI/UX, penelitian teknologi, sertifikasi digital, hingga pengalaman organisasi yang berkaitan dengan teknologi.\r\n\r\nPastikan CV tidak terlalu panjang namun tetap informatif. Gunakan desain yang modern dan mudah dibaca. Cantumkan kemampuan teknis seperti HTML, CSS, JavaScript, PHP, database, UI/UX, atau tools lainnya jika memang dikuasai.\r\n\r\nSelain itu, tambahkan juga pengalaman kepanitiaan, volunteer, maupun pelatihan yang pernah diikuti agar profil Anda terlihat lebih aktif, produktif, dan kompetitif dibandingkan kandidat lainnya.', 'Sudah Dijawab', '2026-05-20 09:20:00'),
(72, 14, 'Intan Nuraini', 'intan.nuraini040806@gmail.com', 'Saya ingin bertanya apakah IPK rendah masih memiliki peluang mendapatkan beasiswa luar negeri?', 'IPK memang menjadi salah satu komponen penting dalam seleksi beasiswa, namun IPK bukan satu-satunya faktor penentu. Banyak penyelenggara beasiswa juga mempertimbangkan pengalaman organisasi, kontribusi sosial, kemampuan kepemimpinan, kemampuan bahasa asing, essay, motivation letter, dan pengalaman profesional kandidat.\r\n\r\nJika IPK Anda belum terlalu tinggi, fokuslah memperkuat aspek lain seperti kemampuan bahasa Inggris, pengalaman volunteer, penelitian, project, atau kontribusi sosial yang berdampak nyata.\r\n\r\nSelain itu, pilihlah program beasiswa yang memiliki persyaratan IPK yang masih sesuai dengan kondisi akademik Anda. Tetap optimis dan terus tingkatkan kualitas diri secara bertahap.', 'Sudah Dijawab', '2026-05-20 10:00:00'),
(73, 13, '', 'mithaaulianisrina@gmail.com', 'Halo tim ScholarWorld, saya ingin bertanya apakah mahasiswa semester 2 yang belum memiliki pengalaman organisasi masih memiliki peluang besar untuk mendapatkan beasiswa fully funded ke luar negeri? Selain itu, apa saja hal yang sebaiknya mulai saya persiapkan dari sekarang agar peluang lolos beasiswa menjadi lebih tinggi?', 'Halo Mitha Aulia Nisrina, terima kasih telah menghubungi ScholarWorld. Tentu saja mahasiswa semester 2 masih memiliki peluang yang sangat besar untuk mendapatkan beasiswa fully funded ke luar negeri. Banyak awardee internasional memulai persiapannya sejak awal kuliah, sehingga ini justru menjadi waktu yang sangat baik untuk membangun portofolio secara bertahap. Kami menyarankan Anda mulai aktif mengikuti organisasi, volunteer, project sosial, lomba, webinar, maupun kegiatan pengembangan diri lainnya. Selain itu, tingkatkan kemampuan bahasa Inggris, mulai menyusun CV akademik, serta pelajari jenis-jenis scholarship yang sesuai dengan jurusan dan negara tujuan Anda. Konsistensi, perkembangan diri, dan motivasi yang kuat menjadi nilai penting dalam proses seleksi beasiswa internasional. Semangat mempersiapkan masa depan terbaik Anda bersama ScholarWorld.', 'Sudah Dijawab', '2026-05-26 05:19:11'),
(75, 13, '', 'mithaaulianisrina@gmail.com', 'Halo admin ScholarWorld, saya ingin bertanya apakah sertifikat webinar dan kursus online dari platform seperti Coursera, Dicoding, atau webinar kampus dapat membantu meningkatkan peluang lolos beasiswa luar negeri? Saya masih merasa belum memiliki prestasi besar dan takut kalah saing dengan peserta lain?', '', 'Menunggu Jawaban', '2026-05-26 05:32:22');

-- --------------------------------------------------------

--
-- Table structure for table `scholarships`
--

CREATE TABLE `scholarships` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `provider` varchar(150) NOT NULL,
  `universitas` varchar(200) NOT NULL,
  `negara` enum('Dalam Negeri','Luar Negeri') NOT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `jenjang` enum('D2','D3','D4','S1','S2','S3','Non-Degree','Gap Year','Profesi') NOT NULL,
  `tipe` enum('Fully Funded','Partially Funded','Mentoring','Riset','Exchange','Pelatihan/Studi Singkat','Self Funded','Pendanaan Project','Internship') NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `bidang_studi` varchar(150) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `benefit` text NOT NULL,
  `syarat` text NOT NULL,
  `dokumen` text NOT NULL,
  `kuota` int(11) DEFAULT 0,
  `minimum_ipk` decimal(3,2) DEFAULT NULL,
  `usia_maksimal` int(11) DEFAULT NULL,
  `deadline` date NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `link_pendaftaran` text DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `bookmark` int(11) DEFAULT 0,
  `status` enum('Buka','Tutup') DEFAULT 'Buka',
  `featured` enum('Ya','Tidak') DEFAULT 'Tidak',
  `bulan` enum('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember') NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scholarships`
--

INSERT INTO `scholarships` (`id`, `judul`, `slug`, `provider`, `universitas`, `negara`, `kota`, `jenjang`, `tipe`, `kategori`, `bidang_studi`, `deskripsi`, `benefit`, `syarat`, `dokumen`, `kuota`, `minimum_ipk`, `usia_maksimal`, `deadline`, `tanggal_mulai`, `tanggal_selesai`, `link_pendaftaran`, `views`, `bookmark`, `status`, `featured`, `bulan`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Beasiswa LPDP Reguler 2026', 'beasiswa-lpdp-reguler-2026', 'LPDP', 'Berbagai Universitas Dunia', 'Luar Negeri', 'Jakarta', 'S2', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Program beasiswa penuh dari LPDP untuk jenjang magister di universitas terbaik dunia.', 'Biaya kuliah penuh, uang hidup, tiket pesawat, asuransi kesehatan, dana tesis.', 'WNI, memiliki LoA atau memenuhi syarat universitas tujuan.', 'CV, Essay, Transkrip, Sertifikat Bahasa.', 500, 3.25, 35, '2026-02-28', '2026-01-10', '2026-02-28', 'https://lpdp.kemenkeu.go.id/', 2501, 800, 'Tutup', 'Ya', 'Januari', 2, '2026-05-16 08:47:35', '2026-06-02 07:45:16'),
(2, 'Chevening Scholarship 2026', 'chevening-scholarship-2026', 'Chevening UK', 'University in United Kingdom', 'Luar Negeri', 'London', 'S2', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Program beasiswa pemerintah Inggris untuk mahasiswa internasional.', 'Tuition fee, living allowance, tiket pesawat PP.', 'Minimal pengalaman kerja 2 tahun.', 'Essay, CV, Passport, LoA.', 120, 3.00, 35, '2026-03-15', '2026-02-01', '2026-03-15', 'https://www.chevening.org/', 2100, 640, 'Tutup', 'Ya', 'Februari', 2, '2026-05-16 08:47:35', '2026-05-16 08:47:35'),
(3, 'DAAD Scholarship Germany 2026', 'daad-scholarship-germany-2026', 'DAAD', 'German Universities', 'Luar Negeri', 'Berlin', 'S2', 'Fully Funded', 'Internasional', 'Engineering', 'Beasiswa studi magister di Jerman dari DAAD.', 'Biaya kuliah, uang saku bulanan, asuransi.', 'Minimal pengalaman kerja 2 tahun.', 'Passport, CV, Motivation Letter.', 150, 3.00, 36, '2026-04-10', '2026-03-01', '2026-04-10', 'https://www.daad.de/en/', 1800, 550, 'Tutup', 'Tidak', 'Maret', 2, '2026-05-16 08:47:35', '2026-05-16 08:47:35'),
(4, 'Erasmus Mundus Scholarship 2026', 'erasmus-mundus-scholarship-2026', 'European Union', 'European Universities', 'Luar Negeri', 'Brussels', 'S2', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Program beasiswa gabungan universitas Eropa.', 'Tuition Fee, Living Cost, Travel Allowance', 'Mahasiswa Internasional.', 'Essay, CV, IELTS', 200, 3.20, 35, '2026-04-20', '2026-03-15', '2026-04-20', 'https://erasmus-plus.ec.europa.eu/', 3202, 900, 'Tutup', 'Ya', 'April', 2, '2026-05-16 08:47:35', '2026-05-24 06:27:02'),
(5, 'Beasiswa Bank Indonesia GenBI 2026', 'beasiswa-bank-indonesia-genbi-2026', 'Bank Indonesia', 'Universitas Mitra', 'Dalam Negeri', 'Jakarta', 'S1', 'Partially Funded', 'Pemerintah', 'Semua Jurusan', 'Program bantuan pendidikan dari Bank Indonesia.', 'Uang saku bulanan dan pelatihan.', 'Mahasiswa aktif semester 4.', 'KHS, Transkrip, Surat Aktif Kuliah.', 1000, 3.00, 24, '2026-04-12', '2026-04-01', '2026-04-12', 'https://www.generasibaruindonesia.com/beasiswa', 1703, 430, 'Tutup', 'Tidak', 'April', 2, '2026-05-16 08:47:35', '2026-06-02 07:44:08'),
(6, 'MEXT Scholarship Japan 2026', 'mext-scholarship-japan-2026', 'MEXT Japan', 'Japanese Universities', 'Luar Negeri', 'Tokyo', 'S1', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Beasiswa pemerintah Jepang untuk mahasiswa internasional.', 'Biaya kuliah, tiket pesawat, uang hidup.', 'Lulus seleksi administrasi dan wawancara.', 'Ijazah, Passport, Essay.', 300, 3.25, 30, '2026-05-30', '2026-04-15', '2026-05-30', 'https://www.id.emb-japan.go.jp/', 4002, 1300, 'Buka', 'Ya', 'Mei', 2, '2026-05-16 08:47:35', '2026-05-22 04:33:15'),
(7, 'Australia Awards Scholarship 2026', 'australia-awards-scholarship-2026', 'Australia Awards', 'Australian Universities', 'Luar Negeri', 'Canberra', 'S2', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Beasiswa penuh dari Pemerintah Australia.', 'Tuition fee, living allowance, tiket pesawat.', 'WNI dan memenuhi syarat akademik.', 'CV, IELTS, Essay.', 220, 3.00, 40, '2026-05-31', '2026-04-20', '2026-05-31', 'https://www.australiaawardsindonesia.org/', 2800, 740, 'Buka', 'Ya', 'Mei', 2, '2026-05-16 08:47:35', '2026-05-16 08:47:35'),
(8, 'KAIST International Scholarship 2026', 'kaist-international-scholarship-2026', 'KAIST', 'KAIST University', 'Luar Negeri', 'Daejeon', 'S1', 'Fully Funded', 'Universitas', 'Technology', 'Beasiswa internasional dari KAIST Korea Selatan.', 'Biaya kuliah penuh dan uang hidup.', 'Memiliki kemampuan akademik tinggi.', 'Essay, Passport, Recommendation Letter.', 150, 3.30, 25, '2026-06-15', '2026-05-01', '2026-06-15', 'https://www.kaist.ac.kr/', 2204, 510, 'Buka', 'Tidak', 'Juni', 2, '2026-05-16 08:47:35', '2026-06-02 07:44:47'),
(9, 'Beasiswa KIP Kuliah 2026', 'beasiswa-kip-kuliah-2026', 'Kemendikbud', 'Perguruan Tinggi Indonesia', 'Dalam Negeri', 'Jakarta', 'S1', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Bantuan pendidikan untuk mahasiswa kurang mampu.', 'Biaya kuliah dan uang saku.', 'Memiliki keterbatasan ekonomi.', 'KK, KTP, Raport.', 5000, 0.00, 21, '2026-07-01', '2026-05-10', '2026-07-01', 'https://kip-kuliah.kemdiktisaintek.go.id/siswa/pendaftaran/baru', 5108, 1600, 'Buka', 'Ya', 'Juli', 2, '2026-05-16 08:47:35', '2026-06-02 07:41:59'),
(10, 'YSEALI Academic Fellowship 2026', 'yseali-academic-fellowship-2026', 'US Department of State', 'Universitas Amerika', 'Luar Negeri', 'Washington DC', 'Non-Degree', 'Exchange', 'Leadership', 'Leadership dan Social Entrepreneurship', 'Program pertukaran pelajar dan kepemimpinan di Amerika.', 'Akomodasi, tiket pesawat, pelatihan.', 'Usia 18-25 tahun.', 'Essay, Passport, CV.', 80, 3.00, 25, '2026-08-20', '2026-07-01', '2026-08-20', 'https://yseali.state.gov/', 1602, 320, 'Buka', 'Tidak', 'Agustus', 2, '2026-05-16 08:47:35', '2026-05-17 11:42:41'),
(11, 'Beasiswa DAAD EPOS Jerman 2026', 'beasiswa-daad-epos-jerman-2026', 'DAAD', 'Universitas di Jerman', 'Luar Negeri', 'Berlin', 'S2', 'Fully Funded', 'Pascasarjana', 'Teknik, Ekonomi, Kebijakan Publik', 'Program beasiswa DAAD EPOS untuk mahasiswa internasional yang ingin melanjutkan studi magister di Jerman.', 'Biaya kuliah penuh, tiket pesawat, tunjangan hidup bulanan, asuransi kesehatan.', 'Lulusan S1, pengalaman kerja minimal 2 tahun, kemampuan bahasa Inggris.', 'CV, paspor, ijazah, transkrip, motivation letter.', 120, 3.25, 35, '2026-10-15', '2026-08-01', '2026-10-15', 'https://www.daad.de/en/', 0, 0, 'Buka', 'Ya', 'Oktober', 2, '2026-05-16 08:51:16', '2026-05-16 08:51:16'),
(12, 'MEXT Scholarship Jepang 2026', 'mext-scholarship-jepang-2026', 'Pemerintah Jepang', 'Universitas di Jepang', 'Luar Negeri', 'Tokyo', 'S1', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Program beasiswa penuh dari Pemerintah Jepang untuk mahasiswa internasional.', 'Biaya kuliah, tiket pesawat, tunjangan hidup, bebas biaya visa.', 'Lulusan SMA/sederajat, nilai akademik baik, sehat jasmani dan rohani.', 'Ijazah, transkrip, pas foto, formulir pendaftaran.', 200, 3.00, 24, '2026-05-30', '2026-04-15', '2026-05-30', 'https://www.id.emb-japan.go.jp/sch.html', 1, 0, 'Tutup', 'Ya', 'Mei', 2, '2026-05-16 08:51:16', '2026-05-19 12:44:47'),
(13, 'Beasiswa Eiffel Excellence Prancis', 'beasiswa-eiffel-francis', 'Campus France', 'Universitas di Prancis', 'Luar Negeri', 'Paris', 'S2', 'Fully Funded', 'Internasional', 'Engineering, Science, Law', 'Beasiswa bergengsi Pemerintah Prancis untuk mahasiswa internasional.', 'Tunjangan hidup, tiket pesawat, asuransi kesehatan.', 'Mahasiswa internasional dengan prestasi akademik tinggi.', 'CV, motivation letter, ijazah, transkrip.', 80, 3.40, 30, '2026-01-08', '2025-11-01', '2026-01-08', 'https://www.campusfrance.org/en/eiffel-scholarship-program-of-excellence', 0, 0, 'Tutup', 'Ya', 'Januari', 2, '2026-05-16 08:51:16', '2026-05-16 08:51:16'),
(14, 'Australia Awards Scholarship', 'australia-awards-scholarship', 'Pemerintah Australia', 'Universitas di Australia', 'Luar Negeri', 'Canberra', 'S2', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Beasiswa penuh untuk studi magister dan doktoral di Australia.', 'Biaya kuliah, tiket pesawat, living allowance, pelatihan bahasa.', 'WNI, pengalaman kerja, kemampuan bahasa Inggris.', 'IELTS, CV, ijazah, paspor.', 150, 3.20, 40, '2026-04-30', '2026-02-01', '2026-04-30', 'https://www.australiaawardsindonesia.org/', 0, 0, 'Tutup', 'Ya', 'April', 2, '2026-05-16 08:51:16', '2026-05-16 08:51:16'),
(15, 'Chevening Scholarship Inggris', 'chevening-scholarship-inggris', 'UK Government', 'Universitas di Inggris', 'Luar Negeri', 'London', 'S2', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Beasiswa penuh Pemerintah Inggris untuk calon pemimpin masa depan.', 'Biaya kuliah, tiket pesawat, tunjangan hidup.', 'Minimal pengalaman kerja 2 tahun.', 'Essay, recommendation letter, paspor.', 100, 3.25, 35, '2026-11-05', '2026-08-01', '2026-11-05', 'https://www.chevening.org/', 2, 0, 'Buka', 'Ya', 'November', 2, '2026-05-16 08:51:16', '2026-05-19 12:03:45'),
(16, 'YSEALI Academic Fellowship', 'yseali-academic-fellowship', 'US Department of State', 'Universitas di Amerika Serikat', 'Luar Negeri', 'Washington DC', 'S1', 'Exchange', 'Exchange', 'Leadership dan Sosial', 'Program pertukaran pelajar jangka pendek di Amerika Serikat.', 'Tiket pesawat, akomodasi, konsumsi.', 'Mahasiswa aktif usia 18-25 tahun.', 'Essay, passport, recommendation letter.', 60, 3.00, 25, '2026-07-15', '2026-05-20', '2026-07-15', 'https://yseali.fulbright.edu.vn/', 1, 0, 'Buka', 'Tidak', 'Juli', 2, '2026-05-16 08:51:16', '2026-05-17 11:46:25'),
(17, 'Beasiswa IISMA 2026', 'beasiswa-iisma-2026', 'Kemendikbud RI', 'Perguruan Tinggi Mitra IISMA', 'Luar Negeri', 'Berbagai Kota', 'S1', 'Exchange', 'Merdeka Belajar', 'Semua Jurusan', 'Program pertukaran mahasiswa Indonesia ke universitas top dunia.', 'Biaya kuliah, tiket pesawat, living allowance.', 'Mahasiswa aktif S1/D4.', 'Essay, sertifikat bahasa Inggris, transkrip.', 1000, 3.00, 23, '2026-03-20', '2026-02-01', '2026-03-20', 'https://iisma.kemdikbud.go.id/', 0, 0, 'Tutup', 'Ya', 'Maret', 2, '2026-05-16 08:51:16', '2026-05-16 08:51:16'),
(18, 'Beasiswa Pertamina Sobat Bumi', 'beasiswa-pertamina-sobat-bumi', 'Pertamina Foundation', 'Perguruan Tinggi Indonesia', 'Dalam Negeri', 'Jakarta', 'S1', 'Partially Funded', 'Prestasi', 'Semua Jurusan', 'Program bantuan pendidikan dan pelatihan kepemimpinan.', 'Biaya pendidikan dan pembinaan.', 'Mahasiswa aktif dan aktif organisasi.', 'CV, KTM, transkrip.', 500, 3.00, 25, '2026-02-28', '2026-01-10', '2026-02-28', 'https://pertaminafoundation.org/', 0, 0, 'Tutup', 'Tidak', 'Februari', 2, '2026-05-16 08:51:16', '2026-05-16 08:51:16'),
(19, 'Beasiswa Bakti BCA', 'beasiswa-bakti-bca', 'BCA', 'Perguruan Tinggi Indonesia', 'Dalam Negeri', 'Jakarta', 'S1', 'Partially Funded', 'Prestasi', 'Ekonomi dan Teknologi', 'Program bantuan pendidikan mahasiswa berprestasi.', 'Dana pendidikan dan mentoring.', 'Mahasiswa aktif minimal semester 4.', 'KHS, essay, CV.', 300, 3.20, 24, '2026-09-12', '2026-07-01', '2026-09-12', 'https://www.bca.co.id/', 2, 0, 'Buka', 'Tidak', 'September', 2, '2026-05-16 08:51:16', '2026-05-22 04:35:02'),
(20, 'Google Generation Scholarship', 'google-generation-scholarship', 'Google', 'Universitas Global', 'Luar Negeri', 'California', 'S1', 'Fully Funded', 'Teknologi', 'Computer Science', 'Beasiswa untuk mahasiswa bidang teknologi dan computer science.', 'Dana pendidikan dan mentoring Google.', 'Mahasiswa aktif bidang teknologi.', 'Essay, CV, transkrip.', 100, 3.30, 25, '2026-08-18', '2026-06-01', '2026-08-18', 'https://buildyourfuture.withgoogle.com/scholarships', 1, 0, 'Buka', 'Ya', 'Agustus', 2, '2026-05-16 08:51:16', '2026-05-22 12:34:44'),
(21, 'Beasiswa ASEAN Undergraduate Scholarship', 'beasiswa-asean-undergraduate-scholarship', 'National University of Singapore', 'National University of Singapore', 'Luar Negeri', 'Singapore', 'S1', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Beasiswa untuk mahasiswa ASEAN yang ingin kuliah di Singapura.', 'Biaya kuliah, uang saku tahunan, akomodasi.', 'Lulusan SMA/sederajat dengan prestasi akademik.', 'Ijazah, transkrip, passport.', 150, 3.40, 23, '2026-12-10', '2026-09-01', '2026-12-10', 'https://nus.edu.sg/oam/scholarships', 2500, 500, 'Buka', 'Ya', 'Desember', 2, '2026-05-16 08:55:41', '2026-05-16 08:55:41'),
(22, 'Beasiswa CIMB ASEAN Scholarship', 'beasiswa-cimb-asean-scholarship', 'CIMB Foundation', 'Universitas Mitra ASEAN', 'Luar Negeri', 'Kuala Lumpur', 'S1', 'Fully Funded', 'Perbankan', 'Finance dan Business', 'Program beasiswa untuk mahasiswa ASEAN di bidang bisnis dan keuangan.', 'Biaya kuliah, mentoring, internship.', 'Mahasiswa berprestasi dan aktif organisasi.', 'CV, essay, recommendation letter.', 100, 3.25, 24, '2026-06-30', '2026-05-15', '2026-06-30', 'https://www.cimb.com/', 1201, 300, 'Buka', 'Tidak', 'Juni', 2, '2026-05-16 08:55:41', '2026-05-17 12:23:23'),
(23, 'Beasiswa Jardine Scholarship Oxford', 'beasiswa-jardine-scholarship-oxford', 'Jardine Foundation', 'University of Oxford', 'Luar Negeri', 'Oxford', 'S1', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Beasiswa penuh untuk mahasiswa Asia belajar di Oxford.', 'Full tuition fee, accommodation, living allowance.', 'Prestasi akademik tinggi dan leadership.', 'Essay, recommendation letter, IELTS.', 30, 3.70, 25, '2026-09-30', '2026-07-01', '2026-09-30', 'https://www.jardines.com/en/community/jardine-foundation/', 3400, 850, 'Buka', 'Ya', 'September', 2, '2026-05-16 08:55:41', '2026-05-16 08:55:41'),
(24, 'Beasiswa INPEX Jepang', 'beasiswa-inpex-jepang', 'INPEX Scholarship Foundation', 'Universitas di Jepang', 'Luar Negeri', 'Tokyo', 'S2', 'Fully Funded', 'Engineering', 'Teknik dan Energi', 'Beasiswa magister di Jepang bidang teknik dan energi.', 'Biaya kuliah, uang saku, tiket pesawat.', 'Lulusan teknik dengan IPK tinggi.', 'Passport, proposal riset, CV.', 50, 3.50, 35, '2026-11-01', '2026-08-15', '2026-11-01', 'https://www.inpex-s.com/', 901, 150, 'Buka', 'Tidak', 'November', 2, '2026-05-16 08:55:41', '2026-05-17 11:29:21'),
(25, 'Beasiswa Stuned Belanda', 'beasiswa-stuned-belanda', 'StuNed', 'Universitas di Belanda', 'Luar Negeri', 'Amsterdam', 'S2', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Program beasiswa kerja sama Indonesia dan Belanda.', 'Tuition Fee, Living Allowance, Visa', 'WNI dan memenuhi syarat universitas.', 'IELTS, CV, LoA', 90, 3.25, 40, '2026-10-20', '2026-08-01', '2026-10-20', 'https://www.nesoindonesia.or.id/', 1603, 430, 'Buka', 'Ya', 'Oktober', 2, '2026-05-16 08:55:41', '2026-05-24 06:26:08'),
(26, 'Beasiswa Brunei Darussalam Government Scholarship', 'beasiswa-brunei-government-scholarship', 'Pemerintah Brunei', 'Universiti Brunei Darussalam', 'Luar Negeri', 'Bandar Seri Begawan', 'S1', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Program beasiswa pemerintah Brunei untuk mahasiswa internasional.', 'Biaya kuliah, asrama, tiket pesawat.', 'Lulusan SMA/sederajat.', 'Passport, ijazah, transkrip.', 120, 3.00, 25, '2026-02-15', '2026-01-01', '2026-02-15', 'https://www.mfa.gov.bn/', 1801, 500, 'Tutup', 'Tidak', 'Februari', 2, '2026-05-16 08:55:41', '2026-05-17 11:45:40'),
(27, 'Beasiswa Ajinomoto Scholarship', 'beasiswa-ajinomoto-scholarship', 'Ajinomoto Foundation', 'Universitas Jepang', 'Luar Negeri', 'Tokyo', 'S2', 'Partially Funded', 'Science', 'Pangan dan Gizi', 'Program beasiswa untuk bidang pangan dan nutrisi.', 'Dana pendidikan dan uang saku.', 'Lulusan bidang sains terkait.', 'Proposal riset, CV, ijazah.', 40, 3.30, 35, '2026-03-01', '2026-01-15', '2026-03-01', 'https://www.ajinomoto.com/', 701, 100, 'Tutup', 'Tidak', 'Maret', 2, '2026-05-16 08:55:41', '2026-05-17 11:45:14'),
(28, 'Beasiswa Erasmus+ Exchange Program', 'beasiswa-erasmus-exchange-program', 'European Union', 'Universitas Eropa', 'Luar Negeri', 'Brussels', 'S1', 'Exchange', 'Internasional', 'Semua Jurusan', 'Program pertukaran mahasiswa ke universitas Eropa.', 'Biaya hidup, tiket pesawat, tuition fee.', 'Mahasiswa aktif minimal semester 4.', 'Essay, passport, recommendation letter.', 300, 3.00, 27, '2026-08-10', '2026-06-01', '2026-08-10', 'https://erasmus-plus.ec.europa.eu/', 2501, 700, 'Buka', 'Ya', 'Agustus', 2, '2026-05-16 08:55:41', '2026-05-22 04:34:53'),
(29, 'Beasiswa Tokopedia Academy', 'beasiswa-tokopedia-academy', 'Tokopedia', 'Tokopedia Academy', 'Dalam Negeri', 'Jakarta', 'Non-Degree', 'Pelatihan/Studi Singkat', 'Teknologi', 'Programming dan Data', 'Pelatihan intensif teknologi dan digital skill.', 'Mentoring dan sertifikat.', 'Mahasiswa atau fresh graduate.', 'CV dan motivation letter.', 500, 0.00, 28, '2026-07-05', '2026-06-01', '2026-07-05', 'https://www.tokopedia.com/', 1100, 220, 'Buka', 'Tidak', 'Juli', 2, '2026-05-16 08:55:41', '2026-05-16 08:55:41'),
(30, 'Beasiswa Shopee Code League', 'beasiswa-shopee-code-league', 'Shopee', 'Shopee Indonesia', 'Dalam Negeri', 'Jakarta', 'Non-Degree', 'Mentoring', 'Programming', 'Teknik Informatika', 'Program mentoring dan pelatihan coding dari Shopee.', 'Mentoring, bootcamp, sertifikat.', 'Mahasiswa aktif bidang IT.', 'CV, GitHub, transkrip.', 350, 3.00, 27, '2026-06-18', '2026-05-20', '2026-06-18', 'https://careers.shopee.co.id/', 951, 210, 'Buka', 'Tidak', 'Juni', 2, '2026-05-16 08:55:41', '2026-05-17 11:29:34'),
(41, 'Beasiswa Australia Awards Scholarship', 'beasiswa-australia-awards-scholarship', 'Pemerintah Australia', 'Universitas di Australia', 'Luar Negeri', 'Canberra', 'S2', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Program beasiswa penuh dari Pemerintah Australia untuk mahasiswa internasional.', 'Biaya Kuliah Penuh, Tiket Pesawat, Tunjangan Hidup, Asuransi Kesehatan', 'WNI, pengalaman kerja, dan kemampuan bahasa Inggris.', 'Passport, Ijazah, Transkrip, IELTS', 200, 3.25, 40, '2026-04-30', '2026-02-01', '2026-04-30', 'https://www.australiaawardsindonesia.org/', 4525, 1200, 'Tutup', 'Ya', 'April', 2, '2026-05-16 08:58:47', '2026-05-30 06:33:48'),
(42, 'Beasiswa LPDP Reguler', 'beasiswa-lpdp-reguler', 'LPDP', 'Universitas Dalam dan Luar Negeri', 'Dalam Negeri', 'Jakarta', 'S2', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Program pendanaan pendidikan jenjang magister dari LPDP.', 'Biaya kuliah, uang hidup, riset, transportasi.', 'WNI, memiliki LoA atau memenuhi syarat universitas tujuan.', 'KTP, ijazah, transkrip, essay.', 1000, 3.25, 35, '2026-02-20', '2026-01-10', '2026-02-20', 'https://lpdp.kemenkeu.go.id/', 9006, 2500, 'Tutup', 'Ya', 'Februari', 2, '2026-05-16 08:58:47', '2026-05-25 07:40:23'),
(43, 'Beasiswa DAAD EPOS', 'beasiswa-daad-epos', 'DAAD', 'Universitas di Jerman', 'Luar Negeri', 'Berlin', 'S2', 'Fully Funded', 'Internasional', 'Engineering dan Sosial', 'Beasiswa studi magister di Jerman untuk negara berkembang.', 'Biaya kuliah, uang hidup, tiket pesawat.', 'Pengalaman kerja minimal 2 tahun.', 'CV, IELTS, proposal studi.', 150, 3.30, 40, '2026-09-15', '2026-07-01', '2026-09-15', 'https://www.daad.de/', 3251, 871, 'Buka', 'Ya', 'September', 2, '2026-05-16 08:58:47', '2026-06-02 07:46:26'),
(44, 'Beasiswa MEXT Jepang', 'beasiswa-mext-jepang', 'Pemerintah Jepang', 'Universitas di Jepang', 'Luar Negeri', 'Tokyo', 'S1', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Program beasiswa pemerintah Jepang untuk mahasiswa internasional.', 'Biaya kuliah, tiket pesawat, uang saku.', 'Lulusan SMA/sederajat dengan nilai baik.', 'Ijazah, passport, formulir pendaftaran.', 300, 3.20, 24, '2026-05-10', '2026-04-01', '2026-05-10', 'https://www.id.emb-japan.go.jp/', 8505, 2100, 'Tutup', 'Ya', 'Mei', 2, '2026-05-16 08:58:47', '2026-05-24 05:50:48'),
(45, 'Beasiswa Chevening UK', 'beasiswa-chevening-uk', 'Pemerintah Inggris', 'Universitas di Inggris', 'Luar Negeri', 'London', 'S2', 'Fully Funded', 'Pemerintah', 'Semua Jurusan', 'Program beasiswa penuh dari Pemerintah Inggris.', 'Biaya Kuliah, Living Allowance, Tiket Pesawat', 'Pengalaman kerja dan kemampuan leadership.', 'Essay, Recommendation Letter, Passport', 120, 3.30, 35, '2026-11-05', '2026-08-01', '2026-11-05', 'https://www.chevening.org/', 6012, 1800, 'Buka', 'Ya', 'November', 2, '2026-05-16 08:58:47', '2026-06-02 07:46:05'),
(46, 'Beasiswa IISMA', 'beasiswa-iisma', 'Kemendikbud', 'Universitas Mitra Internasional', 'Luar Negeri', 'Jakarta', 'S1', 'Exchange', 'Pertukaran Pelajar', 'Semua Jurusan', 'Program pertukaran mahasiswa Indonesia ke luar negeri.', 'Biaya kuliah, transportasi, living allowance.', 'Mahasiswa aktif semester 4 atau 6.', 'Essay, sertifikat bahasa Inggris, transkrip.', 500, 3.00, 24, '2026-03-20', '2026-02-01', '2026-03-20', 'https://iisma.kemdikbud.go.id/', 7200, 1700, 'Tutup', 'Ya', 'Maret', 2, '2026-05-16 08:58:47', '2026-05-16 08:58:47'),
(47, 'Beasiswa Orange Tulip Scholarship', 'beasiswa-orange-tulip-scholarship', 'Nuffic Neso', 'Universitas di Belanda', 'Luar Negeri', 'Amsterdam', 'S2', 'Partially Funded', 'Internasional', 'Semua Jurusan', 'Program beasiswa parsial untuk studi di Belanda.', 'Potongan tuition fee dan bantuan dana.', 'LoA universitas dan kemampuan bahasa Inggris.', 'IELTS, CV, motivation letter.', 90, 3.20, 35, '2026-06-01', '2026-04-20', '2026-06-01', 'https://www.nesoindonesia.or.id/', 1905, 400, 'Buka', 'Tidak', 'Juni', 2, '2026-05-16 08:58:47', '2026-05-24 06:10:21'),
(48, 'Beasiswa UWC Indonesia', 'beasiswa-uwc-indonesia', 'UWC Indonesia', 'United World Colleges', 'Luar Negeri', 'Singapore', 'S1', 'Fully Funded', 'Internasional', 'Semua Jurusan', 'Program pendidikan internasional bagi siswa SMA.', 'Biaya sekolah dan asrama.', 'Siswa SMA berprestasi dan aktif organisasi.', 'Essay, rapor, recommendation letter.', 60, 3.40, 20, '2026-01-15', '2025-11-20', '2026-01-15', 'https://www.uwcindonesia.org/', 2500, 650, 'Tutup', 'Tidak', 'Januari', 2, '2026-05-16 08:58:47', '2026-05-16 08:58:47'),
(49, 'Beasiswa PMDSU', 'beasiswa-pmdsu', 'Kemendikbud', 'Universitas Indonesia', 'Dalam Negeri', 'Depok', 'S3', 'Riset', 'Riset', 'Sains dan Teknologi', 'Program percepatan doktor untuk lulusan unggul.', 'Biaya pendidikan dan riset penuh.', 'Lulusan S1 unggul dengan IPK tinggi.', 'Proposal riset, CV, transkrip.', 100, 3.60, 30, '2026-08-25', '2026-06-15', '2026-08-25', 'https://pmdsu.kemdikbud.go.id/', 1301, 300, 'Buka', 'Tidak', 'Agustus', 2, '2026-05-16 08:58:47', '2026-05-17 11:44:56'),
(50, 'Beasiswa Google Generation', 'beasiswa-google-generation', 'Google', 'Google Career Program', 'Luar Negeri', 'California', 'Non-Degree', 'Pelatihan/Studi Singkat', 'Teknologi', 'Programming dan Data', 'Program pelatihan teknologi dan coding dari Google.', 'Pelatihan online dan sertifikat.', 'Mahasiswa atau fresh graduate.', 'CV dan motivation letter.', 700, 0.00, 30, '2026-10-01', '2026-08-10', '2026-10-01', 'https://buildyourfuture.withgoogle.com/', 2807, 760, 'Buka', 'Tidak', 'Oktober', 2, '2026-05-16 08:58:47', '2026-06-02 07:46:42'),
(51, 'Beasiswa Schwarzman Scholars 2026', 'beasiswa-schwarzman-scholars-2026', 'Schwarzman Scholars', 'Tsinghua University', 'Luar Negeri', 'Beijing', 'S2', 'Fully Funded', 'Internasional', 'Public Policy, Economics, International Studies', 'Program beasiswa internasional bergengsi di Tsinghua University China untuk calon pemimpin muda dunia dengan fokus pada kepemimpinan global, kebijakan publik, ekonomi, dan hubungan internasional.', 'Biaya Kuliah Penuh, Akomodasi, Tiket Pesawat PP, Uang Saku, Asuransi Kesehatan, Study Tour, Networking Internasional', 'Lulusan S1, Memiliki Kemampuan Leadership, Kemampuan Bahasa Inggris yang Baik, dan Aktif Organisasi atau Kegiatan Sosial', 'CV, Passport, Essay, Recommendation Letter, Transkrip, IELTS/TOEFL', 200, 3.30, 27, '2026-09-10', '2026-06-01', '2026-09-10', 'https://www.schwarzmanscholars.org/', 14, 0, 'Buka', 'Ya', 'Juni', 2, '2026-05-25 05:15:45', '2026-06-02 07:45:50');

-- --------------------------------------------------------

--
-- Table structure for table `scholarship_categories`
--

CREATE TABLE `scholarship_categories` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(150) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scholarship_categories`
--

INSERT INTO `scholarship_categories` (`id`, `nama_kategori`, `slug`, `icon`, `warna`, `deskripsi`, `status`, `created_at`) VALUES
(1, 'Pemerintah', 'pemerintah', 'building', 'blue', 'Kategori beasiswa dari pemerintah dalam dan luar negeri.', 'Aktif', '2026-05-16 09:37:07'),
(2, 'Internasional', 'internasional', 'globe', 'green', 'Kategori beasiswa internasional untuk studi luar negeri.', 'Aktif', '2026-05-16 09:37:07'),
(3, 'Teknologi', 'teknologi', 'microchip', 'purple', 'Kategori beasiswa bidang teknologi dan digital.', 'Aktif', '2026-05-16 09:37:07'),
(4, 'Pertukaran Pelajar', 'pertukaran-pelajar', 'plane', 'orange', 'Kategori program exchange dan student mobility.', 'Aktif', '2026-05-16 09:37:07'),
(5, 'Riset', 'riset', 'microscope', 'red', 'Kategori beasiswa penelitian dan riset.', 'Aktif', '2026-05-16 09:37:07'),
(6, 'Prestasi', 'prestasi', 'trophy', 'yellow', 'Kategori beasiswa berbasis prestasi akademik dan non akademik.', 'Aktif', '2026-05-22 13:57:03'),
(7, 'Leadership', 'leadership', 'users', 'indigo', 'Kategori beasiswa untuk pengembangan kepemimpinan mahasiswa.', 'Aktif', '2026-05-22 13:57:03'),
(8, 'Engineering', 'engineering', 'gear', 'gray', 'Kategori beasiswa bidang teknik dan rekayasa.', 'Aktif', '2026-05-22 13:57:03'),
(9, 'Science', 'science', 'microscope', 'cyan', 'Kategori beasiswa bidang sains dan penelitian ilmiah.', 'Aktif', '2026-05-22 13:57:03'),
(10, 'Programming', 'programming', 'code', 'emerald', 'Kategori beasiswa bidang pemrograman dan software development.', 'Aktif', '2026-05-22 13:57:03'),
(11, 'Pascasarjana', 'pascasarjana', 'graduation-cap', 'purple', 'Kategori beasiswa untuk jenjang magister dan doktor.', 'Aktif', '2026-05-22 13:57:03'),
(12, 'Merdeka Belajar', 'merdeka-belajar', 'book-open', 'sky', 'Kategori program MBKM dan pembelajaran kampus merdeka.', 'Aktif', '2026-05-22 13:57:03'),
(13, 'Perbankan', 'perbankan', 'building-columns', 'blue', 'Kategori beasiswa dari sektor perbankan dan finansial.', 'Aktif', '2026-05-22 13:57:03'),
(14, 'Universitas', 'universitas', 'school', 'pink', 'Kategori beasiswa yang disediakan langsung oleh universitas.', 'Aktif', '2026-05-22 13:57:03'),
(15, 'Exchange', 'exchange', 'right-left', 'orange', 'Kategori program pertukaran pelajar internasional.', 'Aktif', '2026-05-22 13:57:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `foto` varchar(255) DEFAULT 'default.png',
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `universitas` varchar(150) DEFAULT NULL,
  `jurusan` varchar(150) DEFAULT NULL,
  `jenjang` enum('D2','D3','D4','S1','S2','S3','Non-Degree','Gap Year','Profesi') DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `email`, `password`, `role`, `foto`, `jenis_kelamin`, `tanggal_lahir`, `no_hp`, `universitas`, `jurusan`, `jenjang`, `alamat`, `bio`, `status`, `last_login`, `created_at`) VALUES
(2, 'Admin ScholarWorld', 'Admin', 'admin@scholarworld.com', '$2y$10$79AQGWvfI4ztfIsjfyqXkO7Sucq85bDfIjyOawBaungURj6l/kYsy', 'admin', '1779511353_scholarworld.png', 'Perempuan', '1998-05-12', '081234567890', 'Universitas Airlangga', 'Sistem Informasi', 'S2', 'Surabaya, Jawa Timur', 'Administrator utama sekaligus pengembang platform ScholarWorld yang berfokus dalam menyediakan informasi beasiswa terpercaya, lengkap, dan mudah diakses bagi pelajar serta mahasiswa di Indonesia. ScholarWorld dibuat sebagai wadah digital untuk membantu generasi muda menemukan peluang pendidikan terbaik, baik beasiswa dalam negeri maupun luar negeri, mulai dari jenjang D2, D3, D4, S1, S2, hingga S3. Melalui platform ini, pengguna dapat memperoleh berbagai informasi penting mengenai program beasiswa, universitas, persyaratan pendaftaran, jadwal seleksi, hingga detail fully funded scholarship secara lebih praktis dan terstruktur. ScholarWorld hadir dengan tujuan untuk mempermudah akses pendidikan, meningkatkan semangat belajar, serta mendukung mahasiswa agar dapat meraih pendidikan impian tanpa terkendala keterbatasan informasi.', 'Aktif', '2026-06-02 14:41:02', '2026-05-16 08:10:29'),
(3, 'Alya Rahma Putri', 'alya', 'alya@gmail.com', '$2y$10$WeQxGL7EgZ6Axo4.nYx8LeNgyqpzBrCzQiW8skRlyoHa5zT1kE8M2', 'user', 'alya.jpg', 'Perempuan', '2005-01-15', '081222111001', 'Universitas Airlangga', 'Teknik Informatika', 'S1', 'Surabaya, Jawa Timur', 'Mahasiswa aktif yang tertarik dengan beasiswa luar negeri.', 'Aktif', '2026-05-22 11:44:23', '2026-05-16 08:10:29'),
(4, 'Salsa Bila Putri', 'salsa', 'salsa@gmail.com', '$2y$10$RSr9Vu707lw5Rw0ZwwS5COhUxdaJpjbx6sUaFQmxj96HmoVCC7F7W', 'user', 'salsa.jpg', 'Perempuan', '2004-08-20', '081222111002', 'Universitas Negeri Surabaya', 'Pendidikan Matematika', 'S1', 'Surabaya, Jawa Timur', 'Aktif mengikuti organisasi dan lomba akademik.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(5, 'Nabila Azzahra', 'nabila', 'nabila@gmail.com', '$2y$10$rLB8KV5OvEZyheJu14fsleHIpMHzr/CG5LLwbPkgJbwU8SCp/phYG', 'user', 'nabila.jpg', 'Perempuan', '2005-03-10', '081222111003', 'Universitas Brawijaya', 'Ilmu Komunikasi', 'S1', 'Malang, Jawa Timur', 'Memiliki minat pada program exchange student.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(6, 'Cindy Maharani', 'cindy', 'cindy@gmail.com', '$2y$10$vvUfe.OUk4g.7a6wNJhraOHGys1kmHTmxMjM5mqrJPH0SIhgLnfHC', 'user', 'cindy.jpg', 'Perempuan', '2004-11-02', '081222111004', 'Institut Teknologi Sepuluh Nopember', 'Sistem Informasi', 'S1', 'Surabaya, Jawa Timur', 'Fokus pada bidang teknologi dan riset digital.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(7, 'Putri Ameliana', 'putri', 'putri@gmail.com', '$2y$10$iGZb3ULinddrCIovMplLk.iP/pJImT/fW.FBw20190daYYy3chM/C', 'user', 'putri.jpg', 'Perempuan', '2005-06-18', '081222111005', 'Universitas Negeri Malang', 'Manajemen', 'S1', 'Malang, Jawa Timur', 'Tertarik dengan beasiswa fully funded.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(8, 'Dinda Safitri', 'dinda', 'dinda@gmail.com', '$2y$10$6EcVQpROKzCnMoIc8FCOJe7S56Eq2p/Z5gTOs0BKteDAFB9U.GUY6', 'user', 'dinda.jpg', 'Perempuan', '2004-12-01', '081222111006', 'Universitas Jember', 'Akuntansi', 'S1', 'Jember, Jawa Timur', 'Aktif dalam kegiatan kepanitiaan kampus.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(9, 'Rara Khairunnisa', 'rara', 'rara@gmail.com', '$2y$10$KvfmbCsmH1/NXLyRssTtAehhVRkV4f0uXNAMG6CqROIOqEFSdlvVm', 'user', 'rara.jpg', 'Perempuan', '2005-09-09', '081222111007', 'Universitas Trunojoyo Madura', 'Sistem Informasi', 'S1', 'Bangkalan, Jawa Timur', 'Memiliki minat di bidang UI/UX dan web development.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(10, 'Siti Nurhaliza', 'siti', 'siti@gmail.com', '$2y$10$MlEphTiHHb3CFDzjmnUd4...6aUsib//h04PJAGWoeKD0NNUuMg.C', 'user', 'siti.jpg', 'Perempuan', '2004-07-07', '081222111008', 'Universitas Negeri Surabaya', 'Psikologi', 'S1', 'Surabaya, Jawa Timur', 'Aktif mengikuti seminar nasional dan volunteer.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(11, 'Aulia Ramadhani', 'aulia', 'aulia@gmail.com', '$2y$10$8Xytacd6oWyUxJRo2OjA/.SC0MyBsj8p9NVctkuFz3y9mlYk7PWG6', 'user', 'aulia.jpg', 'Perempuan', '2005-04-25', '081222111009', 'Universitas Airlangga', 'Hubungan Internasional', 'S1', 'Surabaya, Jawa Timur', 'Tertarik pada program pertukaran pelajar internasional.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(12, 'Nisa Aprilia', 'nisa', 'nisa@gmail.com', '$2y$10$ESqVPwo21blbwIW8Lu7xIOD9Fk3gfczCTYAjP2kqyVuZ4AIap4S2u', 'user', 'nisa.jpg', 'Perempuan', '2004-10-13', '081222111010', 'Universitas Negeri Malang', 'Teknik Industri', 'S1', 'Malang, Jawa Timur', 'Memiliki pengalaman lomba karya tulis ilmiah.', 'Aktif', NULL, '2026-05-16 08:10:29'),
(13, 'Mitha Aulia Nisrina', 'Mitha', 'mithaaulianisrina@gmail.com', '$2y$10$p6LBcsOU425Km/eq7KoqjeF2TZhtmFUghaus2sFkIVHyDplu60I5u', 'user', '1779200414_default.jpeg', 'Perempuan', '2006-11-30', '082220004944', 'Universitas Trunojoyo Madura', 'Sistem Informasi', 'S1', 'Jl. Halim Perdana Kusuma, Perumahan Pondok Halim 2, Bangkalan, Madura, Jawa Timur.', 'Dalam tahap ini, saya sedang mempelajari mengenai penggunaan website dan pembuatannya dari matakuliah pemrograman berbasis web dasar, dimulai dari penggunaan HTML, CSS, Framewrok CSS (TailwindCSS dan Bootstrap), JavaScript, PHP, serta HTML Form dan PHP Koneksi, serta penggunaan database.', 'Aktif', '2026-06-02 13:35:42', '2026-05-19 08:12:17'),
(14, 'Intan Nuraini', 'Intan', 'intan.nuraini040806@gmail.com', '$2y$10$Rc/BvsyuEt9fjmsMr7wNa..0ac/Ba4CssnYQ006qyOn5FWQxt7h/e', 'user', '1779425517_foto intan.jpeg', 'Perempuan', '2006-08-04', '082233280318', 'Universitas Trunojoyo Madura', 'Sistem Informasi', 'S1', 'Jl. Mata Air, Kesek, Labang, Bangkalan, Madura, Jawa Timur', 'Saya salah satu mahasiswa jurusan sistem informasi yang tertarik dengan dunia teknologi digital mulai dari cara membuat website hingga ingin belajar lebih dalam lagi tentang coding.', 'Aktif', '2026-05-22 11:50:51', '2026-05-22 04:49:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `scholarship_id` (`scholarship_id`);

--
-- Indexes for table `pertanyaan_user`
--
ALTER TABLE `pertanyaan_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pertanyaan_user` (`user_id`);

--
-- Indexes for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `scholarship_categories`
--
ALTER TABLE `scholarship_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookmarks`
--
ALTER TABLE `bookmarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `pertanyaan_user`
--
ALTER TABLE `pertanyaan_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `scholarships`
--
ALTER TABLE `scholarships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `scholarship_categories`
--
ALTER TABLE `scholarship_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD CONSTRAINT `bookmarks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookmarks_ibfk_2` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pertanyaan_user`
--
ALTER TABLE `pertanyaan_user`
  ADD CONSTRAINT `fk_pertanyaan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD CONSTRAINT `scholarships_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
