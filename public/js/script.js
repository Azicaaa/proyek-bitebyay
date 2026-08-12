// ================= NAVBAR =================
const navMenu = document.querySelector(".nav-menu");
const btnMenu = document.querySelector("#btn-menu");

btnMenu.onclick = (e) => {
  e.preventDefault();
  navMenu.classList.toggle("active");
};

document.addEventListener("click", (e) => {
  if (!btnMenu.contains(e.target) && !navMenu.contains(e.target)) {
    navMenu.classList.remove("active");
  }
});

// ================= SEARCH =================
const btnCari = document.getElementById("btn-find");
const kotakCari = document.getElementById("kotak-cari");
const teksCari = document.getElementById("teks-cari");

btnCari.onclick = (e) => {
  e.preventDefault();
  kotakCari.classList.toggle("active");
  teksCari.focus();
};

document.addEventListener("click", (e) => {
  if (!btnCari.contains(e.target) && !kotakCari.contains(e.target)) {
    kotakCari.classList.remove("active");
  }
});

// ================= SEARCH ADVANCED =================
const inputSearch = document.getElementById("teks-cari");
const menuSection = document.getElementById("menu");
const cards = document.querySelectorAll(".galeri .card");
const warningText = document.getElementById("search-warning");

inputSearch.addEventListener("keyup", () => {
  const keyword = inputSearch.value.toLowerCase().trim();
  let found = false;

  // scroll otomatis ke menu
  menuSection.scrollIntoView({
    behavior: "smooth",
    block: "start",
  });

  cards.forEach((card) => {
    const name = card.querySelector("h3").innerText.toLowerCase();

    if (name.includes(keyword)) {
      card.style.display = "block";
      found = true;
    } else {
      card.style.display = "none";
    }
  });

  // tampilkan pesan jika tidak ada hasil
  if (!found && keyword !== "") {
    warningText.style.display = "block";
  } else {
    warningText.style.display = "none";
  }

  // jika input kosong → reset semua
  if (keyword === "") {
    cards.forEach((card) => (card.style.display = "block"));
    warningText.style.display = "none";
  }
});

cards.forEach((card) => {
  card.addEventListener("click", () => {
    kotakCari.classList.remove("active");
  });
});

// ================= CART TOGGLE =================
const btnCart = document.getElementById("btn-cart");
const cart = document.getElementById("cart");

cart.addEventListener("click", (e) => {
  e.stopPropagation();
});

btnCart.onclick = (e) => {
  e.preventDefault();
  e.stopPropagation();

  cart.classList.toggle("active");

  // render ulang isi cart setiap kali dibuka
  if (cart.classList.contains("active")) {
    renderCart();
  }
};

document.addEventListener("click", (e) => {
  if (!btnCart.contains(e.target) && !cart.contains(e.target)) {
    cart.classList.remove("active");
  }
});

// ================= MODAL DINAMIS =================
const modalMenu = document.querySelector(".modal-menu");
const modalClose = document.querySelector(".modal-close");

const modalImg = modalMenu.querySelector(".modal-body img");
const modalTitle = modalMenu.querySelector(".deskripsi h3");
const modalDesc = modalMenu.querySelector(".deskripsi p");
const modalPrice = modalMenu.querySelector(".deskripsi h4");
const modalAddCart = modalMenu.querySelector(".cart-modal");

const detailMenu = document.querySelectorAll(".detail-menu");

detailMenu.forEach((item) => {
  item.addEventListener("click", (e) => {
    e.preventDefault();

    // ambil data dari produk yang diklik
    const name = item.dataset.name;
    const price = item.dataset.price;
    const img = item.dataset.img;
    const desc = item.dataset.desc;

    // isi modal sesuai produk
    modalImg.src = img;
    modalTitle.innerText = name;
    modalDesc.innerText = desc;
    modalPrice.innerText = "Rp " + Number(price).toLocaleString("id-ID");

    // data untuk add to cart dari modal
    modalAddCart.dataset.name = name;
    modalAddCart.dataset.price = price;
    modalAddCart.dataset.img = img;

    modalMenu.style.display = "block";
  });
});

// close modal
modalClose.addEventListener("click", (e) => {
  e.preventDefault();
  modalMenu.style.display = "none";
});

// klik luar modal → tutup
window.addEventListener("click", (e) => {
  if (e.target === modalMenu) {
    modalMenu.style.display = "none";
  }
});

modalAddCart.addEventListener("click", (e) => {
  e.preventDefault();

  const { name, price, img } = modalAddCart.dataset;
  const existing = cartItems.find((item) => item.name === name);

  if (existing) {
    existing.qty++;
  } else {
    cartItems.push({
      name,
      price: parseInt(price),
      img,
      qty: 1,
    });
  }

  renderCart();
  modalMenu.style.display = "none";
});
// ambil semua container stars
const allStarContainers = document.querySelectorAll(".menu-stars");

allStarContainers.forEach((container) => {
  const stars = container.querySelectorAll("i");

  // hover stars
  stars.forEach((star) => {
    star.addEventListener("mouseover", () => {
      updateStars(stars, star.dataset.value);
    });

    star.addEventListener("mouseout", () => {
      const rating = container.dataset.rating || 0;
      updateStars(stars, rating);
    });

    // klik untuk rating
    star.addEventListener("click", () => {
      container.dataset.rating = star.dataset.value; // simpan rating di HTML
      updateStars(stars, star.dataset.value);
    });
  });
});

// fungsi highlight stars
function updateStars(stars, rating) {
  stars.forEach((star) => {
    if (star.dataset.value <= rating) {
      star.classList.remove("fa-regular");
      star.classList.add("fa-solid");
    } else {
      star.classList.remove("fa-solid");
      star.classList.add("fa-regular");
    }
  });
}

// ================= CART FUNCTION =================
const cartCount = document.getElementById("cart-count");
const addToCartBtns = document.querySelectorAll(".cart-menu");

let cartItems = [];

function formatRupiah(number) {
  return "Rp " + number.toLocaleString("id-ID");
}

function renderCart() {
  cart.innerHTML = "";
  let total = 0;
  let totalQty = 0;

  if (cartItems.length === 0) {
    cart.innerHTML = `
      <div class="cart-empty">
        Keranjang masih kosong
      </div>
    `;
    cartCount.innerText = 0;
    return;
  }

  const cartBody = document.createElement("div");
  cartBody.className = "cart-body";

  cartItems.forEach((item, index) => {
    total += item.price * item.qty;
    totalQty += item.qty;

    const itemEl = document.createElement("div");
    itemEl.className = "cart-item";

    itemEl.innerHTML = `
      <div class="item-brg">
        <img src="${item.img}">
        <div class="item-detail">
          <h3>${item.name}</h3>
          <div class="item-harga">
            ${item.qty} x ${formatRupiah(item.price)}
          </div>
        </div>
      </div>
      <i class="fa-solid fa-trash" data-index="${index}"></i>
    `;

    cartBody.appendChild(itemEl);
  });

  cart.appendChild(cartBody);

  cart.innerHTML += `
    <hr>
    <h3 style="color:white;margin:10px 0">
      Total: ${formatRupiah(total)}
    </h3>
    <button id="checkout-btn"
      style="
      width:100%;
      padding:10px;
      background:#a84259;
      color:white;
      border:none;
      border-radius:4px;
      cursor:pointer">
      Checkout
    </button>
  `;

  cartCount.innerText = totalQty;
}

const cartBody = cart.querySelector(".cart-body");
if (cartBody) {
  cartBody.scrollTop = 0;
}

// ADD TO CART
addToCartBtns.forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.preventDefault();

    const { name, price, img } = btn.dataset;
    const existing = cartItems.find((item) => item.name === name);

    if (existing) {
      existing.qty++;
    } else {
      cartItems.push({
        name,
        price: parseInt(price),
        img,
        qty: 1,
      });
    }

    renderCart();
  });
});

// DELETE ITEM
cart.addEventListener("click", (e) => {
  if (e.target.classList.contains("fa-trash")) {
    cartItems.splice(e.target.dataset.index, 1);
    renderCart();
  }
});

cart.addEventListener("click", (e) => {
  if (e.target.id === "checkout-btn") {
    checkout();
  }
});

function checkout() {
  if (cartItems.length === 0) {
    alert("Keranjang masih kosong!");
    return;
  }

  let summary = "RINGKASAN PESANAN:\n\n";
  let total = 0;

  cartItems.forEach((item, index) => {
    summary += `${index + 1}. ${item.name}\n`;
    summary += `   ${item.qty} x ${formatRupiah(item.price)}\n\n`;
    total += item.qty * item.price;
  });

  summary += `Total: ${formatRupiah(total)}\n\n`;
  summary += "Checkout backend akan segera hadir.";

  alert(summary);
}

function getFavoriteCategory() {
  const prefs = JSON.parse(localStorage.getItem("userPrefs"));
  if (!prefs) return null;

  return Object.keys(prefs).reduce((a, b) => (prefs[a] > prefs[b] ? a : b));
}

function getRecommendedProducts(favCategory) {
  const products = document.querySelectorAll(".card");
  let result = [];

  products.forEach((card) => {
    const categories = card.dataset.category.split(",");
    if (categories.includes(favCategory)) {
      result.push(card);
    }
  });

  return result;
}

function renderRecommendations() {
  const favCategory = getFavoriteCategory();
  if (!favCategory) return;

  const list = document.getElementById("recommendation-list");
  list.innerHTML = "";

  const products = getRecommendedProducts(favCategory);

  products.forEach((card) => {
    const clone = card.cloneNode(true);
    list.appendChild(clone);
  });
}

document.addEventListener("DOMContentLoaded", () => {
  renderRecommendations();
});

function saveUserPreference(categories) {
  let prefs = JSON.parse(localStorage.getItem("userPrefs")) || {};

  categories.forEach((cat) => {
    prefs[cat] = (prefs[cat] || 0) + 1;
  });

  localStorage.setItem("userPrefs", JSON.stringify(prefs));
}

document.querySelectorAll(".cart-menu").forEach((btn) => {
  btn.addEventListener("click", () => {
    const card = btn.closest(".card");
    const categories = card.dataset.category.split(",");

    saveUserPreference(categories);
    renderRecommendations();
  });
});

const orderModal = document.getElementById("order-modal");
const orderClose = document.querySelector(".order-close");
const orderItemsEl = document.getElementById("order-items");
const orderTotalEl = document.getElementById("order-total");

// buka modal saat checkout
cart.addEventListener("click", (e) => {
  if (e.target.id === "checkout-btn") {
    showOrderSummary();
    orderModal.classList.add("active");
  }
});

orderClose.onclick = () => {
  orderModal.classList.remove("active");
};

function showOrderSummary() {
  orderItemsEl.innerHTML = "";
  let total = 0;

  cartItems.forEach((item) => {
    total += item.price * item.qty;

    orderItemsEl.innerHTML += `
      <div class="order-item">
        <span>${item.qty} x ${item.name}</span>
        <span>${formatRupiah(item.price * item.qty)}</span>
      </div>
    `;
  });

  orderTotalEl.innerText = formatRupiah(total);
}

// submit dummy
document.querySelector(".btn-order-submit").addEventListener("click", () => {
  alert("Pesanan berhasil dikirim (dummy)");
  orderModal.classList.remove("active");
});

// ================= AUTH MODAL =================
const authModal = document.getElementById("auth-modal");
const loginBtn = document.getElementById("btn-login");
const authClose = document.querySelector(".auth-close");
const tabs = document.querySelectorAll(".auth-tabs .tab");
const forms = document.querySelectorAll(".auth-form");

// buka modal
if (loginBtn) {
  loginBtn.addEventListener("click", (e) => {
    e.preventDefault();
    authModal.classList.add("active");
  });
}

// tutup modal
if (authClose) {
  authClose.addEventListener("click", () => {
    authModal.classList.remove("active");
  });
}

// klik luar modal
window.addEventListener("click", (e) => {
  if (e.target === authModal) {
    authModal.classList.remove("active");
  }
});

// tab login / register
tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs.forEach((t) => t.classList.remove("active"));
    forms.forEach((f) => f.classList.remove("active"));

    tab.classList.add("active");
    document.getElementById(tab.dataset.tab + "-form").classList.add("active");
  });
});

// submit login dummy
document.getElementById("login-form").addEventListener("submit", (e) => {
  e.preventDefault();
  alert("Login berhasil (dummy)");
  authModal.classList.remove("active");
});

const phoneInput = document.getElementById("order-phone");

phoneInput.addEventListener("input", () => {
  phoneInput.value = phoneInput.value.replace(/[^0-9]/g, "");
});
