<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Desa Huta Gurgur</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="sidebar">

<div class="logo">

<img src="image/Logo Desa Huta Gurgur.jpeg" alt="Logo Desa">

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

<li class="active">
<a href="datadesa.php">
<i class="fas fa-chart-pie"></i>
Data Desa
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
<li>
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
<a href="kontak.php">
<i class="fas fa-phone"></i>
Kontak
</a>
</li>

</ul>

</div>

<div class="content">

<section class="hero">

<div class="hero-content">

<div class="hero-text">

<h1>
Data
<span>Desa</span>
</h1>

<p>
Halaman ini menyajikan informasi statistik Desa Huta Gurgur dalam bentuk grafik yang meliputi jumlah penduduk, tingkat pendidikan, pekerjaan, agama, mata pencaharian, serta jumlah dusun.
</p>

<a href="#statistik" class="btn">
Lihat Statistik
</a>

</div>

</div>

</section>

<section class="menu-beranda" id="statistik">

<div class="card">
<h3>Jumlah Penduduk</h3>
<canvas id="pendudukChart"></canvas>
</div>

<div class="card">
<h3>Pendidikan</h3>
<canvas id="pendidikanChart"></canvas>
</div>

<div class="card">
<h3>Pekerjaan</h3>
<canvas id="pekerjaanChart"></canvas>
</div>

<div class="card">
<h3>Agama</h3>
<canvas id="agamaChart"></canvas>
</div>

<div class="card">
<h3>Mata Pencaharian</h3>
<canvas id="mataChart"></canvas>
</div>

<div class="card">
<h3>Jumlah Dusun</h3>
<canvas id="dusunChart"></canvas>
</div>

</section>

</div>

<script>

new Chart(document.getElementById('pendudukChart'),{
type:'bar',
data:{
labels:['Laki-laki','Perempuan'],
datasets:[{
label:'Jumlah Penduduk',
data:[500,480]
}]
}
});

new Chart(document.getElementById('pendidikanChart'),{
type:'pie',
data:{
labels:['SD','SMP','SMA','Sarjana'],
datasets:[{
data:[200,150,100,50]
}]
}
});

new Chart(document.getElementById('pekerjaanChart'),{
type:'bar',
data:{
labels:['Petani','Wiraswasta','PNS','Lainnya'],
datasets:[{
label:'Pekerjaan',
data:[250,120,30,80]
}]
}
});

new Chart(document.getElementById('agamaChart'),{
type:'pie',
data:{
labels:['Kristen','Katolik','Islam'],
datasets:[{
data:[700,200,80]
}]
}
});

new Chart(document.getElementById('mataChart'),{
type:'bar',
data:{
labels:['Pertanian','Perdagangan','Peternakan','Jasa'],
datasets:[{
label:'Mata Pencaharian',
data:[320,80,50,30]
}]
}
});

new Chart(document.getElementById('dusunChart'),{
type:'bar',
data:{
labels:['Dusun 1','Dusun 2','Dusun 3','Dusun 4'],
datasets:[{
label:'Jumlah Penduduk',
data:[250,240,260,230]
}]
}
});

</script>

</body>
</html>