<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BItebyay - Delicious Dessert</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  </head>
  <body>
    <nav>
  <div class="navbar"> 
    
    <div class="nav-brand">
      <a href="#" class="btn-menu" id="btn-menu">
        <i class="fa-solid fa-bars"></i>
      </a>
      <h2>Bitebyay</h2>
    </div>

    <ul class="nav-menu" id="menubar">
      <li><a href="#home">Home</a></li>
      <li><a href="#menu">Menu</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#contact">Contact</a></li>
      <li class="nav-icon">
        <a href="#" id="btn-login">
          <i class="fa-regular fa-user"></i>
        </a>
      </li>
      <li class="nav-icon">
        <a href="admin.html" title="Admin Panel">
          <i class="fa-solid fa-user-shield"></i>
        </a>
      </li>
    </ul>
    
    <div class="nav-btn">
      <a href="#" id="btn-find">
        <i class="fa-solid fa-magnifying-glass"></i>
      </a>

      <a href="#" class="btn-cart" id="btn-cart">
        <i class="fa-solid fa-cart-shopping"></i>
        <span id="cart-count">0</span>
      </a>
    </div>

  </div>
  <!-- search box -->
   <div class="kotak-cari"
   id="kotak-cari">
    <input type="text" id="teks-cari"
    placeholder="cari sesuatu..">
    <label for="teks-cari">
      <i class="fa-solid fa-magnifying-glass"></i>
    </label>
   </div>

   <!-- keranjang belanja -->
    <div class="cart" id="cart">
    </div>  

</nav>

<main id="home">
  <div class="banner">

    <div class="slide active" style="background-image: url('{{ asset('img/backgroundmochi.jpg') }}')"></div>
    <div class="slide" style="background-image: url('{{ asset('img/background2.jpg') }}')"></div>
    <div class="slide" style="background-image: url('{{ asset('img/background3.jpg') }}')"></div>
    <div class="slide" style="background-image: url('{{ asset('img/background4.jpg') }}')"></div>

    <div class="tagline">
      <p class="tag">Dessert Lezat</p>
      <h1>Nikmati Dessert dengan Cita Rasa Tinggi</h1>
      <p class="deskripsi">
        Sajian dessert premium dengan cita rasa lembut dan manis yang dibuat dari bahan berkualitas untuk menemani momen istimewa Anda.
      </p>
      <a href="#menu" class="btn-order">Order Now</a>
    </div>

  </div>
</main>

<section id="menu">
  <div class="container">
    <p id="search-warning" style="
      display:none;
      text-align:center;
      margin:20px 0;
      color:#a84259;
      font-weight:600;
    ">
     Produk yang kamu cari tidak tersedia.
    </p>

    <p class="title">Our Menu</p>
    <h2>Menu Delicious Kami</h2>

      <div class="galeri">
        

        @foreach ($products as $product)

            <div class="card" data-category="{{ $product->category }}">

                <img src="{{ asset('img/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="detail-menu"
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-price="{{ $product->price }}"
                    data-img="{{ asset('img/' . $product->image) }}"
                    data-desc="{{ $product->description }}"
                    width="300" />

                <div class="menu-info">
                    <h3>{{ $product->name }}</h3>

                    <span>
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>

                <div class="menu-info rating">

                    <a href="#"
                    class="cart-menu"
                    data-name="{{ $product->name }}"
                    data-price="{{ $product->price }}"
                    data-img="{{ asset('img/' . $product->image) }}">

                        <i class="fa-solid fa-cart-shopping"></i>
                        add to cart

                    </a>

                    <div class="menu-stars" data-rating="{{ $product->rating }}">

                        <i class="fa-regular fa-star" data-value="1"></i>
                        <i class="fa-regular fa-star" data-value="2"></i>
                        <i class="fa-regular fa-star" data-value="3"></i>
                        <i class="fa-regular fa-star" data-value="4"></i>
                        <i class="fa-regular fa-star" data-value="5"></i>

                    </div>

                </div>

            </div>

        @endforeach
    </div>
</section>

<section id="recommendation">
  <div class="container">
    <p class="title">Rekomendasi</p>
    <h2>Rekomendasi Untuk Anda</h2>

    <div class="galeri" id="recommendation-list">
      <!-- produk rekomendasi akan masuk di sini -->
    </div>
  </div>
</section>


<section id="about">
  <div class="container">
    <p class="title">About Us</p>
    <h1>Tentang Toko Kami</h1>
    <div class="row">
      <div class="about-teks">
        <h2>One Step Delicious</h2>
        <br>
        <p>Selamat datang di <strong>Bitebyay</strong> — tempat di mana setiap gigitan menghadirkan kebahagiaan.
          Bitebyay adalah toko online dessert yang menghadirkan aneka camilan manis berkualitas,
          mulai dari mochi lembut dengan berbagai isian favorit hingga dessert pilihan lainnya.</p>
        <br>
        <p class="p2">
          Setiap produk kami dibuat dengan perhatian penuh terhadap rasa, tekstur, dan kebersihan, sehingga aman dan nikmat untuk dinikmati kapan saja. Bitebyay hadir untuk menemani momen spesialmu — mulai dari camilan santai, hadiah untuk orang tersayang, hingga pelengkap acara istimewa.
        </p>
        <a href="#" class="more">Read More</a>
      </div>
      <div class="img-box">
        <img src="img/tokokue2.jpg" alt="Toko Kue" />
        <div class="btn-map">
          <a 
          href="https://maps.app.goo.gl/kHgnTSmUYddwVXG88"
          target="_blank" 
          title="lihat map"
          >
          <i class="fa-solid fa-location-dot"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="contact">
  <div class="container">
    <div class="row">

      <div class="column">
        <h2>Alamat</h2>
        <p>Takkalao, Parepare - Sulawesi Selatan</p>
      </div>

      <div class="column">
        <h2>Kontak</h2>
        <p><i class="fa-brands fa-whatsapp"></i> +62895324738587</p>
        <p><i class="fa-regular fa-envelope"></i> bitebyay@gmail.com</p>
      </div>

      <div class="column">
        <h2>Jam Operasional</h2>
        <p>Senin - Minggu : 07.00 - 22.00</p>
      </div>

      <div class="column">
        <h2>Ikuti Kami</h2>
        <p>
          <a href="#" class="social">
            <i class="fa-brands fa-youtube"></i>
          </a>
          <a href="https://vm.tiktok.com/ZSHEUMsG4M5oF-hkEKs/" class="social">
            <i class="fa-brands fa-tiktok"></i>
          </a>
          <a href="#" class="social">
            <i class="fa-brands fa-facebook"></i>
          </a>
          <a href="https://www.instagram.com/bitebyay?igsh=b2R3dGN5eG8xNXhp" class="social">
            <i class="fa-brands fa-instagram"></i>
          </a>
        </p>
      </div>

    </div>
  </div>
</section>

<section class="credit">
  <div class="container">
    created by <b>siti nur azizah, nur ayu khalifah & nur safikah </b>  | &copy; 2025.
  </div>
</section>

<!-- modal box detail menu -->
 <div class="modal-menu">
   <div class="modal-box">
    <div class="modal-header">
      <h2>Detail Menu</h2>
      <a href="#" class="modal-close" title="close modal">
        <i class="fa-solid fa-xmark"></i>
      </a>
     </div>
     <div class="modal-body">
      <img src="./img/mangocream.jpg"
      alt="gambar barang"/>
      <div class="deskripsi">
        <h3>Mochi Mango Cream</h3>
        <p>
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam expedita ad laboriosam, repudiandae consequatur ea quasi dolorem sapiente nobis sunt.
        </p>
        <h4>Rp 5.000</h4>
        <a href="#" class="cart-modal"> 
          <i class="fa-solid fa-cart-shopping">
          </i>add to cart</a>
     </div>
    </div>
   </div>
  </div>

<!-- ================= MODAL LOGIN ================= -->
<div class="modal-auth" id="auth-modal">
  <div class="auth-box">
    <span class="auth-close">&times;</span>

    <!-- Tabs -->
    <div class="auth-tabs">
      <button class="tab active" data-tab="login">Login</button>
      <button class="tab" data-tab="register">Sign Up</button>
    </div>

    <!-- LOGIN -->
    <form class="auth-form active" id="login-form">
      <h2>Login Akun</h2>

      <input type="email" placeholder="Masukkan email" required>
      <input type="password" placeholder="Masukkan password" required>

      <div class="auth-extra">
        <label><input type="checkbox"> Ingat saya</label>
        <a href="#">Lupa sandi?</a>
      </div>

      <button type="submit" class="btn-auth">Masuk</button>
    </form>

    <!-- REGISTER -->
    <form class="auth-form" id="register-form">
      <h2>Daftar Akun Baru</h2>

      <div class="two-col">
        <input type="text" placeholder="Nama Depan*" required>
        <input type="text" placeholder="Nama Belakang*" required>
      </div>

      <input type="email" placeholder="Alamat Email*" required>
      <input type="password" placeholder="Buat Kata Sandi*" required>

      <button type="submit" class="btn-auth">Daftar Sekarang</button>
    </form>
  </div>
</div>

<!-- ================= MODAL ORDER ================= -->
<div class="modal-order" id="order-modal">
  <div class="order-box">
    <span class="order-close">&times;</span>

    <h2>Form Pemesanan</h2>

    <!-- DATA PEMESAN -->
    <div class="order-section">
      <input type="text" id="order-name" placeholder="Nama Pemesan" required>
      <input 
        type="tel" 
        id="order-phone" 
        placeholder="Nomor WhatsApp"
        inputmode="numeric"
        pattern="[0-9]*" 
        required
      >
      <textarea id="order-address" placeholder="Alamat Lengkap" required></textarea>
    </div>

    <!-- RINGKASAN PESANAN -->
    <div class="order-section">
      <h3>Pesanan Anda</h3>
      <div id="order-items"></div>
      <div class="order-total">
        Total: <span id="order-total">Rp 0</span>
      </div>
    </div>

    <!-- METODE PEMBAYARAN -->
    <div class="order-section">
      <h3>Metode Pembayaran</h3>

      <label class="pay-option">
        <input type="radio" name="payment" value="Cash" required>
        <span>💵 Cash</span>
      </label>

      <label class="pay-option">
        <input type="radio" name="payment" value="Transfer">
        <span>🏦 Transfer Bank</span>
      </label>

      <label class="pay-option">
        <input type="radio" name="payment" value="QRIS">
        <span>📱 QRIS</span>
      </label>
    </div>

    <button class="btn-order-submit">Buat Pesanan</button>
  </div>
</div>


<script src="{{ asset('js/script.js') }}"></script>

<script>
  const slides = document.querySelectorAll(".slide");
  let current = 0;

  setInterval(() => {
    slides[current].classList.remove("active");
    current = (current + 1) % slides.length;
    slides[current].classList.add("active");
  }, 4000); // ganti tiap 4 detik
</script>

  </body>
</html>