<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portofolio | Misbah Salsabilah</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
body{
    background:#0b1120;
    color:white;
    font-family:'Segoe UI',sans-serif;
    scroll-behavior:smooth;
}
#particles-js{
    position:fixed;
    width:100%;
    height:100%;
    z-index:-1;
}
.navbar{
    background:rgba(15,23,42,.8);
    backdrop-filter:blur(10px);
}
.hero{
    min-height:100vh;
    display:flex;
    align-items:center;
    text-align:center;
}
.profile{
    width:220px;
    height:220px;
    object-fit:cover;
    border-radius:50%;
    border:5px solid #38bdf8;
}
.glass{
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,.1);
    border-radius:20px;
}
.timeline{
    position:relative;
    max-width:900px;
    margin:auto;
}

.timeline::before{
    content:'';
    position:absolute;
    left:30px;
    top:0;
    width:4px;
    height:100%;
    background:linear-gradient(
        #6366f1,
        #8b5cf6
    );
}

.timeline-item{
    position:relative;
    padding-left:80px;
    margin-bottom:40px;
}

.timeline-dot{
    position:absolute;
    left:18px;
    top:10px;
    width:28px;
    height:28px;
    border-radius:50%;
    background:#8b5cf6;
    border:4px solid white;
    box-shadow:0 0 15px #8b5cf6;
}

.timeline-content{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
    transition:.3s;
}

.timeline-content:hover{
    transform:translateY(-5px);
}

.timeline-content h4{
    color:#fff;
    margin-bottom:5px;
}

.timeline-content h6{
    color:#8b5cf6;
}

.timeline-content span{
    color:#cbd5e1;
    font-size:14px;
}

.timeline-content p{
    margin-top:10px;
    color:#e2e8f0;
}
.section{
    padding:100px 0;
}
..skill-card{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
    transition:.3s;
}

.skill-card:hover{
    transform:translateY(-8px);
}

.progress{
    height:10px;
    border-radius:10px;
    background:#e5e7eb;
}

.progress-bar{
    background:linear-gradient(90deg,#6366f1,#9333ea);
    border-radius:10px;
}

.skill-card i{
    color:#8b5cf6;
    margin-right:8px;
}

.project-card:hover{
    transform:translateY(-8px);
    transition:.3s;
}
.gradient{
background:linear-gradient(90deg,#38bdf8,#8b5cf6);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}
footer{
padding:25px;
text-align:center;
background:#020617;
}
</style>
</head>
<body>

<div id="particles-js"></div>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
<a class="navbar-brand fw-bold" href="#">Misbah Salsabilah</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
<li class="nav-item"><a class="nav-link" href="#education">Pendidikan</a></li>
<li class="nav-item"><a class="nav-link" href="#skills">Skill</a></li>
<li class="nav-item"><a class="nav-link" href="#projects">Project</a></li>
<li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
</ul>
</div>
</div>
</nav>

<section class="hero">
   <section class="container mb-5">

<div class="row text-center">

<div class="col-md-4">
<div class="glass p-4">
<h1 class="gradient">4</h1>
<p>Semester</p>
</div>
</div>

<div class="col-md-4">
<div class="glass p-4">
<h1 class="gradient">3</h1>
<p>Project Selesai</p>
</div>
</div>

<div class="col-md-4">
<div class="glass p-4">
<h1 class="gradient">8</h1>
<p>Technical Skills</p>
<a href="{{ asset('cv/cv-misbah.pdf') }}"
   class="btn btn-info btn-lg me-1"
   download>

   <i class="fas fa-download"></i>
   Download CV
</a>
</div>
</div>

</div>

</section> 
<div class="container">
<img src="{{ asset('images/profile.jpg.jpeg') }}" class="profile mb-4">
<h1 class="display-3 fw-bold">Halo, Saya</h1>
<h1 class="display-2 fw-bold gradient">Misbah Salsabilah</h1>
<h4><span id="typing"></span></h4>
</div>
</section>

<section id="about" class="section">
<div class="container">
<div class="glass p-5" data-aos="fade-up">
<h2 class="mb-4">Tentang Saya</h2>
<p>
Saya adalah mahasiswa Program Studi Teknik Informatika Universitas Malikussaleh yang saat ini menempuh pendidikan pada semester 4.
Saya memiliki minat dalam bidang pengembangan web, analisis data, dan Internet of Things (IoT).
Saya telah mempelajari HTML, CSS, JavaScript, PHP, Laravel, MySQL, Java, dan Python serta menerapkannya dalam berbagai proyek akademik.
</p>
</div>
</div>
</section>

<section id="education" class="section">

<div class="container">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Riwayat Pendidikan</h2>
        <p class="text-secondary">
            Perjalanan pendidikan yang membentuk kemampuan akademik saya hingga saat ini.
        </p>
    </div>

    <div class="timeline">

        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <h4><i class="fas fa-graduation-cap"></i> Universitas Malikussaleh</h4>
                <h6>Teknik Informatika</h6>
                <span>2024 - Sekarang</span>
                <p>
                    Saat ini menempuh pendidikan pada Program Studi Teknik Informatika
                    dengan fokus pada pengembangan web, basis data, dan Internet of Things.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <h4><i class="fas fa-school"></i> SMA Negeri 4 Padangsidimpuan</h4>
                <span>2021 - 2024</span>
                <p>
                    Menyelesaikan pendidikan tingkat menengah atas dan mulai
                    mengembangkan minat pada bidang teknologi informasi.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <h4><i class="fas fa-book"></i> Pondok Pesantren ANNUR</h4>
                <span>2018 - 2021</span>
                <p>
                    Menempuh pendidikan menengah pertama dengan menyeimbangkan
                    pendidikan akademik dan pendidikan keagamaan.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <h4><i class="fas fa-pencil-alt"></i> SD Negeri 200113</h4>
                <span>2012 - 2018</span>
                <p>
                    Menempuh pendidikan dasar sebagai fondasi awal dalam pengembangan
                    ilmu pengetahuan dan keterampilan belajar.
                </p>
            </div>
        </div>

    </div>

</div>

</section>

<section id="skills" class="section">

<div class="container">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Keahlian</h2>
        <p class="text-secondary">
            Teknologi dan bahasa pemrograman yang saya pelajari dan gunakan.
        </p>
    </div>

    <div class="row g-4">

        <!-- HTML -->
        <div class="col-md-6">
            <div class="skill-card">
                <div class="d-flex justify-content-between mb-3">
                    <h5><i class="fab fa-html5"></i> HTML</h5>
                    <span>85%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:85%"></div>
                </div>
            </div>
        </div>

        <!-- CSS -->
        <div class="col-md-6">
            <div class="skill-card">
                <div class="d-flex justify-content-between mb-3">
                    <h5><i class="fab fa-css3-alt"></i> CSS</h5>
                    <span>85%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:85%"></div>
                </div>
            </div>
        </div>

        <!-- JavaScript -->
        <div class="col-md-6">
            <div class="skill-card">
                <div class="d-flex justify-content-between mb-3">
                    <h5><i class="fab fa-js"></i> JavaScript</h5>
                    <span>75%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:75%"></div>
                </div>
            </div>
        </div>

        <!-- PHP -->
        <div class="col-md-6">
            <div class="skill-card">
                <div class="d-flex justify-content-between mb-3">
                    <h5><i class="fab fa-php"></i> PHP</h5>
                    <span>85%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:85%"></div>
                </div>
            </div>
        </div>

        <!-- Laravel -->
        <div class="col-md-6">
            <div class="skill-card">
                <div class="d-flex justify-content-between mb-3">
                    <h5><i class="fab fa-laravel"></i> Laravel</h5>
                    <span>80%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:80%"></div>
                </div>
            </div>
        </div>

        <!-- MySQL -->
        <div class="col-md-6">
            <div class="skill-card">
                <div class="d-flex justify-content-between mb-3">
                    <h5><i class="fas fa-database"></i> MySQL</h5>
                    <span>85%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:85%"></div>
                </div>
            </div>
        </div>

        <!-- Java -->
        <div class="col-md-6">
            <div class="skill-card">
                <div class="d-flex justify-content-between mb-3">
                    <h5><i class="fab fa-java"></i> Java</h5>
                    <span>75%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:75%"></div>
                </div>
            </div>
        </div>

        <!-- Python -->
        <div class="col-md-6">
            <div class="skill-card">
                <div class="d-flex justify-content-between mb-3">
                    <h5><i class="fab fa-python"></i> Python</h5>
                    <span>80%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:80%"></div>
                </div>
            </div>
        </div>

    </div>

</div>

</section>
<section id="projects" class="section">
<div class="container">
<h2 class="text-center mb-5">Project</h2>
<div class="row g-4">

<div class="col-md-4">
<div class="glass project-card overflow-hidden">

<img src="{{ asset('images/supermart.jpg.jpg') }}"
class="img-fluid">

<div class="p-4">

<h4>Website SuperMart Management</h4>

<p>
Sistem manajemen supermarket berbasis web yang digunakan untuk
mengelola produk, stok, pelanggan, transaksi, dan laporan.
</p>

</div>
</div>
</div>

<div class="col-md-4">
<div class="glass project-card overflow-hidden">

<img src="{{ asset('images/pulsa.jpg.jpg') }}"
class="img-fluid">

<div class="p-4">

<h4>Sistem Pulsa</h4>

<p>
Aplikasi transaksi pulsa digital yang menyediakan
fitur pengelolaan produk, transaksi, dan laporan penjualan.
</p>

</div>
</div>
</div>

<div class="col-md-4">
<div class="glass project-card overflow-hidden">

<img src="{{ asset('images/gas-iot.jpg.jfif') }}"
class="img-fluid">

<div class="p-4">

<h4>Sistem Pendeteksi Kebocoran Gas IoT</h4>

<p>
Sistem berbasis ESP8266 dan sensor gas yang dapat
memberikan peringatan dini melalui internet ketika terjadi kebocoran gas.
</p>

</div>
</div>
</div>

</div>
</section>
</section>

<section id="contact" class="section">
    <div class="container text-center">

        <h2 class="mb-5">Hubungi Saya</h2>

        <p class="mb-4">
            Saya terbuka untuk diskusi, kolaborasi, maupun kesempatan belajar dan pengembangan diri di bidang teknologi informasi.
        </p>

        <div class="d-flex justify-content-center flex-wrap gap-3">

            <!-- WhatsApp -->
            <a href="https://wa.me/6285191139880"
               target="_blank"
               class="btn btn-success btn-lg px-4">

                <i class="fab fa-whatsapp"></i>
                WhatsApp
            </a>

            <!-- Email -->
            <a href="mailto:misbah.240270156@mhs.unimal.ac.id"
               class="btn btn-danger btn-lg px-4">

                <i class="fas fa-envelope"></i>
                Email
            </a>

            <!-- Instagram -->
            <a href="https://instagram.com/misbahsng"
               target="_blank"
               class="btn btn-warning btn-lg px-4">

                <i class="fab fa-instagram"></i>
                Instagram
            </a>

        </div>

    </div>
</section>


<footer>
© 2026 Misbah Salsabilah - Teknik Informatika
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

<script>
AOS.init();

new Typed('#typing',{
strings:['Mahasiswa Teknik Informatika','Web Developer','Laravel Developer','IoT Enthusiast'],
typeSpeed:60,
backSpeed:40,
loop:true
});

particlesJS("particles-js",{
particles:{number:{value:60},size:{value:3},move:{speed:2}}
});
</script>
<a href="#"
class="btn btn-primary position-fixed"
style="
bottom:20px;
right:20px;
border-radius:50%;
">

↑

</a>
</body>
</html>'''


