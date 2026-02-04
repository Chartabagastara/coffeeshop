-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 07 Feb 2025 pada 08.14
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coffee_shop`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `coffee_shops`
--

CREATE TABLE `coffee_shops` (
  `id` int(11) NOT NULL,
  `nama_coffee_shop` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `menu` set('minuman coffee','minuman non coffee','makanan ringan','makanan berat') DEFAULT NULL,
  `nomor_telepon` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `jam_operasional` varchar(50) DEFAULT NULL,
  `pemilik_coffee_shop` varchar(255) DEFAULT NULL,
  `warna` varchar(7) DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `denah_geojson` longtext DEFAULT NULL CHECK (json_valid(`denah_geojson`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `coffee_shops`
--

INSERT INTO `coffee_shops` (`id`, `nama_coffee_shop`, `alamat`, `menu`, `nomor_telepon`, `email`, `jam_operasional`, `pemilik_coffee_shop`, `warna`, `gambar`, `denah_geojson`, `created_at`, `updated_at`, `latitude`, `longitude`) VALUES
(20, 'Charta Studio & Coffee', 'Jln.K.H.Ahmad Dahlan 110b', 'minuman coffee,minuman non coffee,makanan ringan,makanan berat', '082388-036982', 'Charta.bagas@gmail.com', '10:00 - 24:00', 'Charta Bagastara', '#EF0404', 'Charta_Studio.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.621504,-0.205221]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.621279,-0.205246],[100.621389,-0.205425],[100.621521,-0.205462],[100.621642,-0.205393],[100.621658,-0.20522],[100.621279,-0.205246]]]}}]}', '2025-02-06 12:32:43', '2025-02-07 03:50:01', '-0.20522137', '100.62150423'),
(22, 'Decoffee 2.0', 'Jl. Tan Malaka No.km4, ', 'minuman coffee,minuman non coffee,makanan ringan,makanan berat', '085363779489', 'Decoffee@gmail.com', '06:00 - 00:00', 'Dede kurniawan', '#078C79', 'de_coffee.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.616966,-0.20045]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.616619,-0.200519],[100.616577,-0.200324],[100.616945,-0.200287],[100.616966,-0.20045],[100.616619,-0.200519]]]}}]}', '2025-02-07 02:54:00', '2025-02-07 06:59:35', '-0.20052385', '100.61665572'),
(23, 'Palano hill', 'Jl. Diponegoro,payakumbuh barat', 'minuman coffee,minuman non coffee,makanan ringan,makanan berat', '085263223001', 'eky.anas@gmail.com', '14:00 - 22:00', 'Eky anas', '#04F30F', 'palano_hill_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.601204,-0.228577]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.600878,-0.228272],[100.600047,-0.229187],[100.600847,-0.229482],[100.600983,-0.229029],[100.601204,-0.228577],[100.600878,-0.228272]]]}}]}', '2025-02-07 03:00:34', '2025-02-07 06:30:59', '-0.22826148', '100.60089915'),
(24, 'Fianda Coffee', 'Jl. Tan Malaka No.146, Napar, ', 'minuman coffee,minuman non coffee,makanan ringan', '083833155336', 'fianda@gmail.com', '09:00 - 23:00', 'Hanafi Rusianda', '#0A6A90', 'Fianda_coffee_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[]}', '2025-02-07 03:05:17', '2025-02-07 07:11:54', '-0.20973071', '100.62026346'),
(25, 'SUDIMORO', 'Sarilamak, Kec. Harau,', 'minuman coffee,minuman non coffee,makanan ringan,makanan berat', '082384826590', 'sudimoro@gmail.com', '10:00 - 22:00', 'sudimoro', '#077943', 'sudimoro_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.661848,-0.162282]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.661627,-0.162261],[100.661543,-0.162467],[100.661806,-0.162493],[100.661848,-0.162282],[100.661627,-0.162261]]]}}]}', '2025-02-07 03:11:37', '2025-02-07 06:59:53', '-0.16228247', '100.66184785'),
(26, 'Ribian coffee', 'Jl. Soekarno - Hatta No.70', 'minuman coffee,minuman non coffee,makanan ringan,makanan berat', '081378119054', 'ribian@gmail.com', '12:00 - 23:30', 'Da in ', '#0AA47F', 'ribian_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.619331,-0.234156]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.619216,-0.234298],[100.619405,-0.234419],[100.619505,-0.234403],[100.619568,-0.23433],[100.619431,-0.234225],[100.619331,-0.234156],[100.619216,-0.234298]]]}}]}', '2025-02-07 03:19:00', '2025-02-07 07:11:36', '-0.23415630', '100.61933134'),
(27, 'Gudang Coffee', 'Jl. Ir. Soekarno hatta No.137', 'minuman coffee,minuman non coffee,makanan ringan', '081374616923', 'gudang.coffee@gmail.com', '09:00 - 00:00', 'Teguh Putra S.H', '#960D0D', 'gudang_coffee_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.624245,-0.229515]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.624187,-0.229441],[100.624287,-0.229336],[100.624366,-0.22942],[100.624245,-0.229515],[100.624187,-0.229441]]]}}]}', '2025-02-07 03:23:11', '2025-02-07 07:11:22', '-0.22951506', '100.62424480'),
(28, 'Sky Way Coffee ', 'Jl. Jeruk No.54, Kubu Gadang', 'minuman coffee,minuman non coffee,makanan ringan', '083160265829', 'skyway@gmail.com', '08:00 - 23:00', 'Muhammad Ikhsan', '#E31919', 'sky_way_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.643501,-0.227545]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.643343,-0.227655],[100.643496,-0.227734],[100.643612,-0.227603],[100.643501,-0.227545],[100.643343,-0.227655]]]}}]}', '2025-02-07 03:40:53', '2025-02-07 07:11:05', '-0.22754487', '100.64350100'),
(29, 'KOPIGO', 'Jl. Soekarno - Hatta No.203', 'minuman coffee,minuman non coffee,makanan ringan', '081363333174', 'kopigo@gmail.com', '07:00 - 22:30', 'saham bersama', '#633707', 'kopi_go_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.613478,-0.242592]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.613515,-0.242661],[100.613625,-0.242845],[100.613751,-0.242629],[100.613657,-0.242582],[100.613562,-0.242577],[100.613478,-0.242592],[100.613515,-0.242661]]]}}]}', '2025-02-07 03:45:42', '2025-02-07 07:12:32', '-0.24259235', '100.61347777'),
(30, 'GRBK Coffee', 'Jl. Ade Irma Suryani No.12,', 'minuman coffee,minuman non coffee,makanan ringan', '082298596801', 'GRBK.coffee@gmail.com', '09:00 - 23:00', 'Andi', '#B60909', 'GRBK_coffee_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.636086,-0.222894]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.636254,-0.222946],[100.636165,-0.223114],[100.635981,-0.223025],[100.636086,-0.222894],[100.636254,-0.222946]]]}}]}', '2025-02-07 06:28:59', '2025-02-07 07:12:15', '-0.22289353', '100.63608587'),
(31, 'dela_jadi', 'Jl. Pahlawan No.26, ', 'minuman coffee,minuman non coffee,makanan ringan,makanan berat', '081275553133', 'della@gmail.com', '13:00 - 23:00', 'della', '#DF0C0C', 'dela_jadi_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.638421,-0.236236]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.638237,-0.236121],[100.638142,-0.236273],[100.638332,-0.23641],[100.638421,-0.236236],[100.638237,-0.236121]]]}}]}', '2025-02-07 06:38:48', '2025-02-07 06:38:48', '-0.23623631', '100.63842120'),
(32, 'onicoffee.id', 'Jl. Soekarno - Hatta No.70', 'minuman coffee,minuman non coffee,makanan ringan', '081371204613', 'habib@gmail.com', '08:00 - 23:00', 'habib gafara', '#276508', 'oni_coffee_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.619477,-0.233893]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.619429,-0.233998],[100.619629,-0.234109],[100.619703,-0.23403],[100.619477,-0.233893],[100.619429,-0.233998]]]}}]}', '2025-02-07 06:49:09', '2025-02-07 06:49:09', '-0.23389324', '100.61947679'),
(33, 'Foresthree Coffee', 'Jl. Soekarno - Hatta', 'minuman coffee,minuman non coffee,makanan ringan', '085265025727', 'adila_wiska@gmail.com', '08:00 - 00:00', 'Adila Wiska', '#530404', 'fores_thre_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.627419,-0.227084]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.627325,-0.227152],[100.62743,-0.227299],[100.627546,-0.227263],[100.627419,-0.227084],[100.627325,-0.227152]]]}}]}', '2025-02-07 06:55:10', '2025-02-07 06:55:10', '-0.22708385', '100.62741935'),
(34, 'Tansu Om Chenk', 'Jl. Soekarno hatta koto nan ampek', 'minuman coffee,minuman non coffee,makanan ringan,makanan berat', '081378453532', 'omchenk@gmail.com', '11:00 - 23:00', 'chenk opus', '#DD1717', 'tansu_om_chenk_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.610826,-0.249109]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.610778,-0.249378],[100.6106,-0.249351],[100.6107,-0.249104],[100.610826,-0.249109],[100.610778,-0.249378]]]}}]}', '2025-02-07 06:59:06', '2025-02-07 06:59:06', '-0.24938280', '100.61080477'),
(35, 'Heyya coffee', 'Jl. Jend Sudirman No.24', 'minuman coffee,minuman non coffee,makanan ringan', '082211159303', 'heyya@gmail.com', '09:00 - 23:00', 'saham bersama', '#9A0C0C', 'heyya_coffee_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.63726,-0.221388]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.637202,-0.22133],[100.63707,-0.22142],[100.637154,-0.221472],[100.63726,-0.221388],[100.637202,-0.22133]]]}}]}', '2025-02-07 07:02:54', '2025-02-07 07:13:22', '-0.22138835', '100.63725953'),
(36, 'One Sky', 'Payakumbuh, Sumatera barat', 'minuman coffee,minuman non coffee,makanan ringan,makanan berat', '082284235707', 'one.sky@gmail.com', '09:00 - 22:00', 'funky ', '#690202', 'one_sky_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.59516,-0.234673]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.595381,-0.234599],[100.595455,-0.234484],[100.59516,-0.234273],[100.594913,-0.23452],[100.59516,-0.234673],[100.595381,-0.234599]]]}}]}', '2025-02-07 07:05:45', '2025-02-07 07:10:53', '-0.23467286', '100.59516032'),
(37, 'coffee bike ', 'Jl. Raya Bukittinggi ', 'minuman coffee,makanan ringan', '085356676037', 'coffee.bike@gmail.com', '17:00 - 00:00', 'rahmad', '#730F0F', 'coffee_bike_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.612203,-0.24689]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.612045,-0.246816],[100.611829,-0.246727],[100.611924,-0.246574],[100.612245,-0.246785],[100.612203,-0.24689],[100.612045,-0.246816]]]}}]}', '2025-02-07 07:07:52', '2025-02-07 07:07:52', '-0.24688984', '100.61220257'),
(38, 'coffee Kobeng', 'Jl. Ahmad Yani No.41,', 'minuman coffee,makanan ringan', '082368728833', 'kobeng@gmail.com', '24 jam', 'iqbal', '#285706', 'kobeng_jpg.JPG', '{\"type\":\"FeatureCollection\",\"features\":[{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Point\",\"coordinates\":[100.633401,-0.226508]}},{\"type\":\"Feature\",\"properties\":{},\"geometry\":{\"type\":\"Polygon\",\"coordinates\":[[[100.633459,-0.226577],[100.633617,-0.226424],[100.633565,-0.226361],[100.633401,-0.226508],[100.633459,-0.226577]]]}}]}', '2025-02-07 07:10:34', '2025-02-07 07:10:34', '-0.22650817', '100.63340136');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `is_admin`, `created_at`) VALUES
(1, 'admin', '$2y$10$QuMp0eSUkLbXrkfezI7pR.3DdAmjOEhgoQeqko3sIKTIkQ/6nFC96', 1, '2025-02-05 19:45:47'),
(2, 'Charta', '$2y$10$DURyFInnRIDqcbjRIdTTnu1/pdBTpyGHbuLeoQaTjUACb1DuSDMD2', 1, '2025-02-07 05:16:39'),
(3, 'Charta.bagastara', '$2y$10$bRQkdjvdHudKTMBNmUuY0OpFpR1UANPBRJmFcpn6ucpjf9smyRVHy', 1, '2025-02-07 05:18:46');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `coffee_shops`
--
ALTER TABLE `coffee_shops`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `coffee_shops`
--
ALTER TABLE `coffee_shops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
