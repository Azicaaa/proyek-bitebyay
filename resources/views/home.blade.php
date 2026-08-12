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

      <div class="card" data-category="mochi"> 
        <img src="./img/mochimatcha.jpg"
             alt="mochimatcha" 
             class="detail-menu"
             data-name="Mochi Matcha"
             data-price="8000"
             data-img="./img/mochimatcha.jpg" 
             data-desc="Mochi lembut berbalut matcha premium, dengan isian pasta kacang hijau yang lembut dan potongan strawberry segar yang manis dan menyegarkan."
             width="300" />

        <div class="menu-info">
          <h3>Mochi Matcha</h3>
          <span>Rp 8.000</span>
        </div>

        <div class="menu-info rating">
          <a href="#" class="cart-menu" 
             data-name="Mochi Mango Cream" 
             data-price="8000" 
             data-img="./img/mangocream.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars" data-rating="0">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="mochi"> 
        <img src="./img/mangocream.jpg"
             alt="mochimangocream" 
             class="detail-menu"
             data-name="Mochi Mango Cream"
             data-price="8000"
             data-img="./img/mangocream.jpg"
             data-desc="Mochi lembut dengan isian potongan mangga segar dan cream cheese lembut yang creamy, menghadirkan perpaduan rasa manis dan gurih yang menyegarkan."
             width="300" />

        <div class="menu-info">
          <h3>Mochi Mango Cream</h3>
          <span>Rp 8.000</span>
        </div>

        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Mango Cream"
             data-price="8000"
             data-img="./img/mangocream.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="mochi,cheese">
        <img src="./img/creamcheese.jpg"
             alt="mochicreamcheese" 
             class="detail-menu"
             data-name="Mochi Cream Cheese"
             data-price="8000"
             data-img="./img/creamcheese.jpg" 
             data-desc=" Mochi lembut dengan isian cream cheese lembut dan keju pilihan yang gurih, menghadirkan perpaduan rasa creamy dan asin yang seimbang di setiap gigitan."
             width="300" />

        <div class="menu-info">
          <h3>Mochi Cream Cheese</h3>
          <span>Rp 8.000</span>
        </div>

        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Cream Cheese"
             data-price="8000"
             data-img="./img/creamcheese.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="mochi">
        <img src="./img/redvelvet.jpg"
             alt="mochiredvelvet" 
             class="detail-menu"
             data-name="Mochi Redvelvet"
             data-price="8000"
             data-img="./img/redvelvet.jpg"
             data-desc="Mochi lembut dengan isian red velvet yang manis dan cream cheese lembut yang creamy, menghadirkan perpaduan rasa manis dan gurih yang elegan di setiap gigitan.." 
             width="300" />

        <div class="menu-info">
          <h3>Mochi Redvelvet</h3>
          <span>Rp 8.000</span>
        </div>

        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Redvelvet"
             data-price="8000"
             data-img="./img/redvelvet.jpg">
          <i class="fa-solid fa-cart-shopping"></i> add to cart
         </a>
         
         <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
         </div>
        </div>
      </div>

      <div class="card" data-category="mochi,strawberry">
        <img src="./img/strawberrycream.jpg"
             alt="mochistrawberrycream" 
             class="detail-menu"
             data-name="Mochi Strawberry Cream"
             data-price="8000"
             data-img="./img/strawberrycream.jpg"
             data-desc="Mochi lembut dengan isian selai strawberry yang manis dan cream cheese lembut yang creamy, menghadirkan perpaduan rasa segar dan gurih yang harmonis di setiap gigitan."
             width="300" />

        <div class="menu-info">
          <h3>Strawberry Cream</h3>
          <span>Rp 8.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Strawberry Cream"
             data-price="8000"
             data-img="./img/strawberrycream.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="mochi,strawberry,choco">
        <img src="./img/strawberrychoco.jpg"
             alt="mochi strawberrychoco" 
             class="detail-menu"
             data-name="Strawberry Choco"
             data-price="8000"
             data-img="./img/strawberrychoco.jpg" 
             data-desc="Mochi lembut dengan balutan coklat premium, berisi coklat lumer dan potongan strawberry segar yang manis dan menyegarkan.."
             width="300" />

        <div class="menu-info">
          <h3>Mochi Strawberry Choco</h3>
          <span>Rp 8.000</span>
        </div>

        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Strawberry Choco"
             data-price="8000"
             data-img="./img/strawberrychoco.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="mochi">
        <img src="./img/cookiesandcream.jpg"
             alt="mochicookiesandcream"
             class="detail-menu" 
             data-name="mochicookiesandcream"
             data-price="8000"
             data-img="./img/cookiesandcream.jpg" 
             data-desc="Mochi lembut dengan isian wafer renyah dan cream cheese lembut yang creamy, menghadirkan perpaduan tekstur renyah dan lembut dengan rasa manis yang lezat di setiap gigitan.."
             width="300"/>

        <div class="menu-info">
          <h3>Mochi Cookies & Cream</h3>
          <span>Rp 8.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Cookies & Cream"
             data-price="8000"
             data-img="./img/cookiesandcream.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="mochi">
        <img src="./img/caramellow (1).jpg"
             alt="mochicaramellow"
             class="detail-menu"
             data-name="Mochi Caramellow"
             data-price="8000"
             data-img="./img/caramellow (1).jpg" 
             data-desc="Mochi lembut dengan isian marshmallow yang manis dan kenyal serta cream cheese lembut yang creamy, menghadirkan perpaduan rasa manis dan gurih yang lembut di setiap gigitan.." 
             width="300"/>

        <div class="menu-info">
          <h3>Mochi Caramellow</h3>
          <span>Rp 8.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Caramellow"
             data-price="8000"
             data-img="./img/caramellow (1).jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/blueberry .jpg"
             alt="mochi blueberry"
             class="detail-menu" 
             data-name="Mochi Blueberry"
             data-price="8000"
             data-img="./img/blueberry .jpg" 
             data-desc="Mochi lembut dengan isian selay blueberry dengan cream cheese dan biskuit renyah.." 
             width="300"/>

        <div class="menu-info">
          <h3>Mochi Blueberry</h3>
          <span>Rp 8.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Blueberry"
             data-price="8000"
             data-img="./img/blueberry .jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="mochi,choco,cheese">
        <img src="./img/chococheese.jpg"
             alt="mochi chococheese"
             class="detail-menu" 
             data-name="Mochi Chococheese"
             data-price="8000"
             data-img="./img/chococheese.jpg"
             data-desc="Mochi dengan isian cokelat lumer dan keju berlimpah." 
             width="300"/>

        <div class="menu-info">
          <h3>Mochi Choco Cheese</h3>
          <span>Rp 8.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Chococheese"
             data-price="8000"
             data-img="./img/chococheese.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/cheesecakeminichoco.jpg"
             alt="cheesecake"
             class="detail-menu" 
             data-name="Cheese Cake Mini Choco"
             data-price="13000"
             data-img="./img/cheesecakeminichoco.jpg"
             data-desc="." 
             width="300"/>

        <div class="menu-info">
          <h3>Cheese Cake Mini Choco</h3>
          <span>Rp 13.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Cheese Cake Mini Choco"
             data-price="13000"
             data-img="./img/cheesecakeminichoco.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="cheese">
        <img src="./img/cheesecakeminilotusbiscoff.jpg"
             alt="cheesecakeminilotusbiscoff"
             class="detail-menu" 
             data-name="Cheese Cake Mini Lotusbiscoff"
             data-price="13000"
             data-img="./img/cheesecakeminilotusbiscoff.jpg"
             data-desc="." 
             width="300"/>

        <div class="menu-info">
          <h3>Cheese Cake Mini Lotusbiscoff</h3>
          <span>Rp 13.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Cheese Cake Mini Lotusbiscoff"
             data-price="13000"
             data-img="./img/cheesecakeminilotusbiscoff.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card" data-category="strawberry">
        <img src="./img/cheesecakeministrawberry .jpg"
             alt="cheesecakeministrawberry"
             class="detail-menu" 
             data-name="Cheese Cake Mini Strawberry"
             data-price="13000"
             data-img="./img/cheesecakeministrawberry .jpg" 
             data-desc="." 
             width="300"/>

        <div class="menu-info">
          <h3>Cheese Cake Mini Strawberry</h3>
          <span>Rp 13.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Cheese Cake Mini Strawberry"
             data-price="13000"
             data-img="./img/cheesecakeministrawberry .jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/cookiesoriginal.jpg"
             alt="tiramisuchoco"
             class="detail-menu" 
             data-name="Cookies Original"
             data-price="13000"
             data-img="./img/cookiesoriginal.jpg"
             data-desc="." 
             width="300"/>

        <div class="menu-info">
          <h3>Cookies Original</h3>
          <span>Rp 13.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Cookies Original"
             data-price="13000"
             data-img="./img/cookiesoriginal.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/cookiesoreo.jpg"
             alt="cookiesoreo"
             class="detail-menu" 
             data-name="Cookies Oreo"
             data-price="13000"
             data-img="./img/cookiesoreo.jpg" 
             data-desc="." 
             width="300"/>

        <div class="menu-info">
          <h3>Cookies Oreo</h3>
          <span>Rp 13.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Cookies Oreo"
             data-price="13000"
             data-img="./img/cookiesoreo.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/cookiesredvelvetcheese.jpg"
             alt="cookiesredvelvetcheese"
             class="detail-menu" 
             data-name="Cookies Redvelvet Cheese"
             data-price="13000"
             data-img="./img/cookiesredvelvetcheese.jpg" 
             data-desc="." 
             width="300"/>

        <div class="menu-info">
          <h3>Cookies Redvelvet Cheese</h3>
          <span>Rp 13.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Cookies Redvelvet Cheese"
             data-price="13000"
             data-img="./img/cookiesredvelvetcheese.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/mochicheesecakeslice.jpg"
             alt="mochicheesecakeslice"
             class="detail-menu" 
             data-name="Mochi Cheese Cake Slice"
             data-price="13000"
             data-img="./img/mochicheesecakeslice.jpg" 
             data-desc="." 
             width="300"/>

        <div class="menu-info">
          <h3>Mochi Cheese Cake Slice</h3>
          <span>Rp 13.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Mochi Cheese Cake Slice"
             data-price="13000"
             data-img="./img/mochicheesecakeslice.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/tiramisucakeoriginal.jpg"
             alt="tiramisucakeoriginal"
             class="detail-menu"
             data-name="Tiramisu Cake Original"
             data-price="22000"
             data-img="./img/tiramisucakeoriginal.jpg"
             data-desc="."  
             width="300"/>

        <div class="menu-info">
          <h3>Tiramisu Cake Original</h3>
          <span>Rp 22.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Tiramisu Cake Original"
             data-price="22000"
             data-img="./img/tiramisucakeoriginal.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/tiramisucakechocolate.jpg"
             alt="tiramisucakechocolate"
             class="detail-menu" 
             data-name="Tiramisu Cake Chocolate"
             data-price="22000"
             data-img="./img/tiramisucakechocolate.jpg"
             data-desc="." 
             width="300"/>

        <div class="menu-info">
          <h3>Tiramisu Cake Chocolate</h3>
          <span>Rp 22.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Tiramisu Cake Chocolate"
             data-price="22000"
             data-img="./img/tiramisuchoco.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/tiramisustrawbery.jpg"
             alt="Tiramisu Strawberry"
             class="detail-menu"
             data-name="Tiramisu Strawberry"
             data-price="22000"
             data-img="./img/tiramisustrawbery.jpg" 
             data-desc="."  
             width="300"/>

        <div class="menu-info">
          <h3>Tiramisu Strawberry</h3>
          <span>Rp 22.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="tiramisustrawbery"
             data-price="22000"
             data-img="./img/tiramisustrawbery.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/tiramisucakematcha.jpg"
             alt="tiramisucakematcha"
             class="detail-menu"
             data-name="Tiramisu Cake Matcha"
             data-price="22000"
             data-img="./img/tiramisucakematcha.jpg" 
             data-desc="."  
             width="300"/>

        <div class="menu-info">
          <h3>Tiramisu Cake Matcha</h3>
          <span>Rp 22.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Tiramisu Cake Matcha"
             data-price="22000"
             data-img="./img/tiramisucakematcha.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <img src="./img/tiramisucakecookiesandcream.jpg"
             alt="tiramisucakecookiesandcream"
             class="detail-menu"
             data-name="Tiramisu Cake Cookies & Cream"
             data-price="22000"
             data-img="./img/tiramisucakecookiesandcream.jpg" 
             data-desc="."  
             width="300"/>

        <div class="menu-info">
          <h3>Tiramisu Cake Cookies & Cream</h3>
          <span>Rp 22.000</span>
        </div>
        
        <div class="menu-info rating">
          <a href="#"
             class="cart-menu"
             data-name="Tiramisu Cake Cookies & Cream"
             data-price="22000"
             data-img="./img/tiramisucakecookiesandcream.jpg">
            <i class="fa-solid fa-cart-shopping"></i> add to cart
          </a>
          <div class="menu-stars">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>
          </div>
        </div>
      </div>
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