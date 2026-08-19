<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Posyandu Desa Huta Gurgur</title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="style.css">

    <!-- GOOGLE FONT POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<div class="sidebar">

    <div class="logo">

        <img src="image/Logo Desa Huta Gurgur.jpeg"
             alt="Logo Desa Huta Gurgur">

        <h2>DESA HUTA GURGUR</h2>

        <p>Website Resmi Desa</p>

    </div>


    <ul>

        <li>
            <a href="index.php">
                <i class="fas fa-house"></i>
                Home
            </a>
        </li>


        <li>
            <a href="profil.php">
                <i class="fas fa-landmark"></i>
                Profil Desa
            </a>
        </li>


        <li>
            <a href="pemerintahan.php">
                <i class="fas fa-users"></i>
                Pemerintahan
            </a>
        </li>


        <li>
            <a href="potensi.php">
                <i class="fas fa-seedling"></i>
                Potensi Desa
            </a>
        </li>


        <li>
            <a href="umkm.php">
                <i class="fas fa-store"></i>
                UMKM Desa
            </a>
        </li>


        <li>
            <a href="wisata.php">
                <i class="fas fa-map-marked-alt"></i>
                Wisata Desa
            </a>
        </li>


        <li class="active">
            <a href="agenda.php">
                <i class="fas fa-calendar-days"></i>
                Agenda Desa
            </a>
        </li>


        <li>
            <a href="berita.php">
                <i class="fas fa-newspaper"></i>
                Berita
            </a>
        </li>


        <li>
            <a href="galeri.php">
                <i class="fas fa-image"></i>
                Galeri
            </a>
        </li>


        <li>
            <a href="datadesa.php">
                <i class="fas fa-chart-pie"></i>
                Data Desa
            </a>
        </li>


        <li>
            <a href="kontak.php">
                <i class="fas fa-phone"></i>
                Kontak
            </a>
        </li>

    </ul>

</div>


<!-- =====================================================
     CONTENT
===================================================== -->

<div class="content">


<!-- =====================================================
     HERO
===================================================== -->

<section class="hero">

    <div class="hero-content">

        <div class="hero-text">

            <h1>
                Kegiatan
                <span>Posyandu</span>
            </h1>

            <p>
                Informasi mengenai jadwal pelaksanaan Posyandu
                Desa Huta Gurgur sebagai salah satu kegiatan
                pelayanan kepada masyarakat.
            </p>

            <a href="#posyandu" class="btn">

                <i class="fas fa-heartbeat"></i>

                Lihat Informasi

            </a>

        </div>

    </div>

</section>


<!-- =====================================================
     INFORMASI POSYANDU
===================================================== -->

<section class="welcome" id="posyandu">

    <div class="welcome-box">

        <h2>
            Posyandu Desa Huta Gurgur
        </h2>

        <p>
            Kegiatan Posyandu Desa Huta Gurgur dilaksanakan secara
            rutin setiap bulan sebagai salah satu bentuk pelayanan
            kepada masyarakat desa.
        </p>

        <p>
            Pelaksanaan Posyandu dijadwalkan pada
            <strong>tanggal 16 setiap bulannya</strong>.
            Sasaran kegiatan Posyandu mencakup seluruh
            <strong>siklus hidup masyarakat, mulai dari usia
            0 tahun hingga lanjut usia (lansia)</strong>.
        </p>

    </div>

</section>


<!-- =====================================================
     TABEL JADWAL POSYANDU
===================================================== -->

<section class="posyandu-section">

    <h2 class="section-title">
        Jadwal <span>Posyandu</span>
    </h2>


    <div class="table-responsive">

        <table class="tabel-posyandu">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Waktu Pelaksanaan</th>
                    <th>Kegiatan</th>
                    <th>Sasaran</th>
                </tr>

            </thead>


            <tbody>

                <tr>

                    <td>1</td>

                    <td>
                        Setiap tanggal 16
                        di setiap bulan
                    </td>

                    <td>
                        Kegiatan Posyandu
                        Desa Huta Gurgur
                    </td>

                    <td>
                        Seluruh siklus hidup,
                        mulai dari usia 0 tahun
                        hingga lanjut usia (lansia)
                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</section>


<!-- =====================================================
     TOMBOL KEMBALI
===================================================== -->

<div style="
    text-align:center;
    margin-top:50px;
    margin-bottom:50px;
">

    <a href="agenda.php" class="btn">

        <i class="fas fa-arrow-left"></i>

        Kembali ke Agenda Desa

    </a>

</div>


</div>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script src="script.js"></script>


</body>

</html>