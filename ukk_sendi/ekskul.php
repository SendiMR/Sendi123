<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./vendor/bs/bs.min.css">
    <title>SMA 1 MANONJAYA</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-success p-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><img src="gambar/sma manonjaya.png" class="w-50  h-50" alt=""></a>
        <h4 class="text-warning p-3">SMAN 1 MANONJAYA</h4>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
        <ul class="navbar-nav  mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="profil.php">profil</a>
            </li>
            <a class="nav-link" href="ekskul.php">Ekstrakurikuler</a>
            </li>
            
          
        </li>
            <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Galeri
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="Galeri.php">Galeri Foto</a></li>
            <li><a class="dropdown-item" href="Video.php">video</a></li>
            <li><hr class="dropdown-divider"></li>
          </ul>
        </li>
            <li class="nav-item">
            <a class="nav-link" href="Visi.php">Visi & Misi</a>
            </li>
        </div>
    </div>
    </nav>
    <!-- TUTUP NAV -->
      <section> <!-- SECTION EKSKUL -->
        <div class="container-fluid">
            <div class="row">
                <col class="col-lg-12">
                <h3 class="mt-3 text-center">Ekstrakulikuler</h3>
                <div class="row">
                    <?php
                    $ekskuls = [
                        [
                            "title" => "English",
                            "image" => "gambar/English.png",
                        ],
                        [
                            "title" => "Cinematic",
                            "image" => "gambar/Cinematic.png",
                        ],
                        [
                            "title" => "PD",
                            "image" => "gambar/PD.jpg",

                        ],
                        [
                            "title" => "PLH",
                             "image" => "gambar/PLH.png",
                        ],
                        [
                            "title" => "IT CLUB",
                            "image" => "gambar/IT CLUB.png",
                        ],
                        [
                            "title" => "Paskibra",
                            "image" => "gambar/Paskibra.png",
                        ],
                        [
                            "title" => "PMR",
                            "image" => "gambar/PMR.png",
                        ],
                        [
                             "title" => "Irma",
                            "image" => "gambar/Irma.png",
                        ],

                    ];
                    ?>
                    <?php foreach ($ekskuls as $ekskul): ?>
                        <div class="col-md-3 mb-4">
                        <div class="card text-center border-0 shadow-lg">
                            <div class="card-header">
                                <h4 class="mb-0"><?= $ekskul['title']; ?></h4>
                </div>
                <div class="card-body">
                    <img src="<?= $ekskul['image']; ?>" class="w-50 h-25 img-fluid mx-auto d-block my-3">
                    </div>
                    </div>
                    </div>
                    <?php endforeach; ?>
                    </div>
                    </div>
                    </div>
                    </div>


    
      
          <!--  TUTUP Section Galeri -->
            
    <!-- Section Footer -->
     <div class="container-fluid bg-success">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="text-black ">Hubungi Kami</h3>
            </div>
        </div>
    <div class="row">
        <div class="col-lg-4">
            <div class="p-5 text-white">
                <h4>SMAN 1 Manonjaya</h4>
                <hr>
                <p>Jl. Patrol Kulon RT. 03 RW. 01 <br>Kabupaten.Tasikmalaya</p>
                <p><img src="gambar/icons8-telephone-50 (3).png" alt="">+0265-380054
</p>
                <p><img src="gambar/icons8-mail-50.png"  alt=""> isman1manonjaya@gmail.com</p>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="p-5 text-white">
                <h4>Tags</h4>
                <hr>
                <p><a href="https://www.sman1manonjaya.sch.id/tag/pengumuman" class="text-decoration-none text-white">Pengumuman</a></p>
                <p><a href="https://www.sman1manonjaya.sch.id/tag/berita" class="text-decoration-none text-white">Berita</a></p>
                <p><a href="https://www.sman1manonjaya.sch.id/tag/sekilas-info" class="text-decoration-none text-white">Sekilas Info</a></p>
                <p><a href="https://www.sman1manonjaya.sch.id/tag/sekilas-info" class="text-decoration-none text-white">Sekelas-Info</a></p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="p-5 text-white">
                <h4>Ikuti Kami</h4>
                <hr>
                <p><img src="gambar/icons8-instagram-logo-50 (2).png" alt="">Instagram</p>
                <p><img src="gambar/icons8-twitter-squared-48.png" alt="">Twiter</p>
                <p><img src="gambar/icons8-youtube-50 (1).png" alt="">Youtube</p>
                <p><img src="gambar/icons8-tiktok-50 (1).png" alt="">Tiktok</p>
            </div>
        </div>
        <div class="text-center">
            <h5 class="text-white text-center">© 2020 - 2025 SMAN 1 MANONJAYA All rights reserved.</h5>
            <h5 class="text-white text-center">Powered By Sendi Muhammad Rizki</h5>
        </div>
    </div>
    <!-- TUTUP SECTION FOOTER -->
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</body>
</html>