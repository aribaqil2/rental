@extends('layouts.frontend')

@section('content')
 <!-- carousel -->
<div class="" id="Beranda">
  <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="/img/Baru 1.jpg" class="d-block w-100" alt="..." />  
      </div>
      <div class="carousel-item">
        <img src="/img/Baru 2.jpg" class="d-block w-100" alt="..." />
        <div class="carousel-caption d-none d-md-block">
          <h5></h5>
    </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>
<!-- akhir carousel -->
  <section id="pilihan">
    <div class="container-sm">
      <div class="row text-center mb-3 mt-5">
        <div class="co align-content-center">
          <h2> PAKET TOUR & TRAVEL</h2>
          <div class="line "></div>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-md-4 mb-3">
          <div class="card">
            <img src="/img/Gambar 1.jpg" class="card-img-top" style="aspect-ratio:16/10;object-fit:cover" alt="projects1" />
            <div class="card-body">
              <p class="card-text">CANDI PRAMBANAN
                Sebagai peninggalan kebudayaan Hindu terbesar di Indonesia, Candi Prambanan memang memiliki pesona keindahan tersendiri. Sebab selain bentuk bangunan dan tata letaknya yang menakjubkan, candi Prambanan juga menyimpan kisah sejarah dan legenda yang sangat menarik wisatawan. Tak heran bila candi yang terletak di tepi jalan raya 17 Km dari Yogyakarta menuju Solo ini menjadi obyek wisata andalan bagi kedua kota tersebut. Komplek candi yang dibangun pada abad 9 M ini memiliki tiga bangunan utama berarsitektur indah setinggi 47 meter. Ketiga bangunan tersebut melambangkan Trimurti, yaitu ajaran tentang tiga dewa utama yang terdiri dari Candi Siwa (Dewa Pelebur) di tengah, Candi Brahma (Dewa Penjaga) di selatan, dan Candi Wisnu (Dewa Pencipta) di utara. Kemudian di depan bangunan utama ini terdapat tiga candi yang lebih kecil sebagai perlambang Wahana (kendaraan) dari Trimurti. Ketiga candi tersebut adalah Candi Nandi (kerbau) yang merupakan kendaraan Siwa, Candi Angsa kendaraannya Brahma, dan Candi Garuda kendaraan Wisnu. 
                Pengunjung juga dapat melihat dan mengikuti kisah cerita Ramayana yang reliefnya dipahatkan searah jarum jam pada dinding pagar langkan Candi Siwa dan bersambung di Candi Brahma. Sedangkan pada pagar langkan Candi Wisnu dipahatkan relief cerita Krisnayana..</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="card">
            <img src="/img/Gambar 2.jpg" class="card-img-top" style="aspect-ratio:16/10;object-fit:cover" alt="projects1" />
            <div class="card-body">
              <p class="card-text">GUNUNG Bromo
                Taman Nasional Bromo Tengger Semeru ditinggali oleh suku Tengger. Penduduk tersebut membuat rumah dengan pekarangan untuk ditanami tanaman lokal. Dua desa yang ada di dalam Taman Nasional Bromo Tengger Semeru adalah Desa Ngadas dan Desa Ranu Pani. Penduduk suku Tengger
                ini telah menetap di kawasan pegunungan Tengger pada abad ke-9 Masehi. Mereka menetap sejak zaman Kerajaan Medang di Jawa Timur. Suku Tengger yang tinggal di dalam taman nasional ini hidup dengan memanfaatkan hasil alam dari pegunungan Tengger
                Selain penduduk kedua desa tersebut, di sekeliling perbatasan Taman Nasional Bromo Semeru Tengger juga hidup masyarakat Tengger dalam beberapa kabupaten. Kabupaten ini ialah Kabupaten Malang, Kabupaten Pasuruan, Kabupaten Probolinggo dan Kabupaten Lumajang. Ekosistem di taman nasional ini masih asli karena dijaga kelestariannya oleh penduduka asli. Selain itu, pemerintah juga mengelolanya dengan sistem zonasi. Taman Nasional Bromo Tengger Semeru juga dimanfaatkan untuk konservasi, penelitian, pendidikan dan pariwisata.
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="card">
            <img src="/img/New 1.jpg" class="card-img-top" style="aspect-ratio:16/10;object-fit:cover" alt="projects1" />
            <div class="card-body">
              <p class="card-text">Wisata Dieng Wonosobo Jawa Tengah 
                salah satu tempat wisata yang berada di Desa Dieng Wetan, Kecamatan Kejajar, Kabupaten Wonosobo, Provinsi Jawa Tengah. Wisata Dieng Wonosobo Jawa Tengah adalah tempat wisata yang ramai untuk di kunjungi pada hari biasa maupun hari liburan. Tempat ini sangat indah dan bisa memberikan sensasi yang berbeda dengan aktivitas anda sehari hari
                Wisata Dieng Wonosobo Jawa Tengah merupakan tempat wisata yang harus anda kunjungi karena pesona keindahannya tidak ada duanya. Dataran Tinggi Dieng adalah kawasan vulkanik aktif di Jawa Tengah, yang masuk wilayah Kabupaten Wonosobo. Letaknya berada di sebelah barat kompleks Gunung Sindoro dan Gunung Sumbing. Dieng memiliki Ketinggian rata-rata adalah sekitar 2.000 m di atas permukaan laut. Suhu berkisar 12—20 °C di siang hari dan 6—10 °C di malam hari.</p>
            </div>
          </div>
        </div>
      </div>
    </div>    
</section>    <!-- Optional JavaScript; choose one of the two! -->

@endsection
