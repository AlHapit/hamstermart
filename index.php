<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>HamsterMart — Toko Hamster</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --accent:#ff7b38; --accent-2:#ffb98a;
      --bg:#fafafa; --card:#fff; --muted:#e6e6e6; --radius:14px;
      --text:#111;
    }
    *{box-sizing:border-box}
    body{font-family:'Poppins',system-ui,Segoe UI,Arial; margin:0; background:var(--bg); color:var(--text); -webkit-font-smoothing:antialiased}
    a{color:inherit}

    /* HEADER: only logo (clickable) */
    header{position:sticky;top:0;background:var(--card);z-index:40;padding:14px 20px;border-bottom:1px solid #eee; display:flex;align-items:center;justify-content:flex-start}
    .logo{font-weight:700;color:var(--accent);font-size:22px;text-decoration:none}

    /* LAYOUT for banner + right promos */
    .container{max-width:1180px;margin:18px auto;padding:0 16px}
    .banner-row{display:grid;grid-template-columns:1fr 320px;gap:18px;align-items:start}

    /* MAIN BANNER (single image) */
    .main-banner{height:auto;border-radius:var(--radius);overflow:hidden;background:var(--muted);display:block;padding:8px}
    .main-banner img{width:100%;height:auto;display:block;object-fit:contain;border-radius:12px}

    .promos{display:flex;flex-direction:column;gap:18px}
    .promo{height:auto;border-radius:12px;overflow:hidden;background:var(--muted);display:block}
    .promo img{width:100%;height:auto;object-fit:contain;display:block}

    /* promo strip */
    .promo-strip{margin-top:14px;background:linear-gradient(90deg,var(--accent),var(--accent-2));padding:12px;border-radius:12px;color:#fff;font-weight:600}

    /* menu icons compact */
    .menu-row{display:flex;gap:14px;margin:18px 0;flex-wrap:wrap}
    .menu-item{width:72px;text-align:center;text-decoration:none;color:var(--text);display:flex;flex-direction:column;align-items:center;gap:6px}
    .menu-item img{width:64px;height:64px;object-fit:cover;border-radius:10px;background:#fff;padding:6px;box-shadow:0 2px 8px rgba(0,0,0,0.06)}
    .menu-item span{font-size:13px}

    /* product carousel area */
    .section-title{margin:18px 0 10px;font-weight:600;font-size:18px}
    .carousel-wrap{background:var(--card);border-radius:12px;padding:14px;box-shadow:0 4px 18px rgba(0,0,0,0.04)}
    .carousel{display:flex;align-items:center;gap:12px}
    .arrow{cursor:pointer;font-size:36px;user-select:none;padding:8px;color:#444}
    .slide{width:520px;height:260px;border-radius:12px;overflow:hidden;background:var(--muted);display:flex;align-items:center;justify-content:center}
    .slide img{width:100%;height:100%;object-fit:cover}
    .slide-info{flex:1;padding-left:12px}
    .slide-info h3{margin:0 0 8px;font-size:20px}
    .slide-info p{margin:0 0 12px;color:#666}
    .dots{display:flex;gap:8px}
    .dot{width:10px;height:10px;border-radius:50%;background:#ddd;cursor:pointer}

    /* product grid */
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:18px;margin-top:22px}
    .card{background:var(--card);border-radius:12px;overflow:hidden;padding:12px;box-shadow:0 6px 18px rgba(0,0,0,0.04);display:flex;flex-direction:column;gap:8px}
    .card img{width:100%;height:140px;object-fit:cover;border-radius:8px;background:var(--muted)}
    .card h4{margin:0;font-size:16px}
    .price{color:var(--accent);font-weight:700;margin-top:6px}
    .btn-buy{margin-top:auto;background:var(--accent);color:#fff;border:none;padding:10px;border-radius:10px;cursor:pointer;font-weight:600}

    /* footer nav fixed */
    .footer-nav{position:fixed;left:0;right:0;bottom:0;height:68px;background:var(--card);display:flex;align-items:center;justify-content:space-around;border-top:1px solid #eee;z-index:50}
    .footer-nav a{display:flex;flex-direction:column;align-items:center;text-decoration:none;color:var(--text);font-size:13px}

    /* small screens */
    @media(max-width:980px){
      .banner-row{grid-template-columns:1fr}
      .slide{width:100%;height:240px}
      .carousel{flex-direction:column;align-items:stretch}
      .promos{flex-direction:row}
      .promos .promo{flex:1}
    }
    @media(max-width:520px){
      .menu-item img{width:52px;height:52px}
      .card img{height:120px}
    }
  </style>
</head>
<body>

  <!-- HEADER: only logo -->
  <header>
    <a class="logo" href="tentang.html">HamsterMart</a>
  </header>

  <div class="container">
    <!-- banner + side promos -->
    <div class="banner-row">
      <div class="main-banner">
        <!-- Single banner image (non-slider). Ganti file di images/banner1.png -->
        <a href="promo.html"><img src="images/banner.png" alt="Banner Utama"></a>
      </div>

      <div class="promos">
        <a class="promo" href="promo1.html"><img src="images/promo1.png" alt="Promo 1"></a>
        <a class="promo" href="promo2.html"><img src="images/promo2.png" alt="Promo 2"></a>
      </div>
    </div>

    <div class="promo-strip">Promo spesial minggu ini — ekstra voucher & gratis ongkir</div>

    <!-- menu icons (compact, image-only feel) -->
    <nav class="menu-row" aria-label="quick-menu">
      <a class="menu-item" href="beli.html"><img src="images/membeli.png" alt="Beli"><span>Beli</span></a>
      <a class="menu-item" href="keranjang.html"><img src="images/keranjang.png" alt="Keranjang"><span>Keranjang</span></a>
      <a class="menu-item" href="status.html"><img src="images/status.png" alt="Status"><span>Status</span></a>
      <a class="menu-item" href="voucher.html"><img src="images/voucher.png" alt="Voucher"><span>Voucher</span></a>
      <a class="menu-item" href="alamat.html"><img src="images/alamat.png" alt="Alamat"><span>Alamat</span></a>
    </nav>

    <!-- carousel rekomendasi -->
    <div class="section-title">Rekomendasi Hamster</div>
    <div class="carousel-wrap">
      <div class="carousel">
        <div class="arrow" id="prev">&#8249;</div>

        <div class="slide">
          <img id="slide-img" src="images/slide1.jpg" alt="slide">
        </div>

        <div class="slide-info">
          <h3 id="slide-title">Hamster Syria</h3>
          <p id="slide-desc">Jinak, cocok pemula. Perawatan mudah.</p>
          <div class="dots" id="dot-box"></div>
        </div>

        <div class="arrow" id="next">&#8250;</div>
      </div>
    </div>

    <!-- product grid (sample) -->
    <div class="section-title" style="margin-top:28px">Produk Populer</div>
    <div class="grid" id="product-grid">
      <!-- cards diisi oleh JS -->
    </div>

  </div>

  <!-- fixed footer nav -->
  <div class="footer-nav">
    <a href="index.php">🏠<span>Beranda</span></a>
    <a href="profile.php">👤<span>Akun</span></a>
  </div>

<script>
 
  const slides = [
    {img:'images/Hamster Syrian.jpg', title:'Hamster Syria', desc:'Temperamen tenang dengan bulu lembut—pilihan terbaik untuk kamu yang baru mulai memelihara hamster.'},
    {img:'images/Hamster Winter White.jpg', title:'Hamster Winter', desc:'Ukuran mungil dengan karakter ceria—pilihan favorit untuk pemula.'},
    {img:'images/Hamster Campbell.jpg', title:'Hamster Campbell', desc:'Hamster kecil yang energik dengan karakter ceria—pas untuk kamu yang suka tipe hamster aktif.'},
    {img:'images/Hamster Robo.jpg', title:'Hamster Robo', desc:'Mini, energik, dan gesit—pilihan ideal untuk pecinta hamster aktif.'},
    {img:'images/Hamster Hybrid.png', title:'Hamster Hybrid', desc:'Hamster mungil dengan tampilan unik dan sifat adaptif—cocok untuk pemula maupun kolektor.'},
    {img:'images/Hamster Panda.jpg', title:'Hamster Panda', desc:'Hamster Syria bercorak eksklusif hitam-putih—perpaduan tampilan elegan dan karakter lembut.'}
  ];

  let cur = 0;
  const imgEl = document.getElementById('slide-img');
  const titleEl = document.getElementById('slide-title');
  const descEl = document.getElementById('slide-desc');
  const dotsBox = document.getElementById('dot-box');

  // create dots
  slides.forEach((_, idx) => {
    const d = document.createElement('div');
    d.className = 'dot';
    d.onclick = () => { cur = idx; render(); resetAutoPlay(); };
    dotsBox.appendChild(d);
  });

  function render(){
    const s = slides[cur];
    imgEl.src = s.img;
    imgEl.alt = s.title;
    titleEl.textContent = s.title;
    descEl.textContent = s.desc;
    Array.from(dotsBox.children).forEach((d,i)=> d.style.background = i===cur ? '#333' : '#ddd');
  }

  document.getElementById('prev').addEventListener('click', ()=>{ cur = (cur-1+slides.length)%slides.length; render(); resetAutoPlay(); });
  document.getElementById('next').addEventListener('click', ()=>{ cur = (cur+1)%slides.length; render(); resetAutoPlay(); });

  // keyboard
  window.addEventListener('keydown', e => {
    if(e.key === 'ArrowLeft') document.getElementById('prev').click();
    if(e.key === 'ArrowRight') document.getElementById('next').click();
  });

  // autoplay
  let autoplay = setInterval(()=>{ cur = (cur+1)%slides.length; render(); }, 4500);
  function resetAutoPlay(){ clearInterval(autoplay); autoplay = setInterval(()=>{ cur = (cur+1)%slides.length; render(); }, 4500); }

  render();

  /* ===== product grid sample data (render by JS so easy to expand) ===== */
  const products = [
    {img:'images/Syrian.png', title:'Hamster Syrian - Emas', price:'Rp 95.000'},
    {img:'images/Robo Mini.png', title:'Hamster Robo Mini', price:'Rp 120.000'},
    {img:'images/Kerdil Campbell.png', title:'Hamster Kerdil Campbelli', price:'Rp 80.000'},
    {img:'images/product4.jpg', title:'Kandang Portable', price:'Rp 150.000'},
    {img:'images/product5.jpg', title:'Makanan Hamster 500g', price:'Rp 45.000'},
    {img:'images/product6.jpg', title:'Mainan Roda', price:'Rp 35.000'},
    {img:'images/product7.jpg', title:'Substrat Serbuk Kayu', price:'Rp 28.000'},
    {img:'images/product8.jpg', title:'Vitamin & Suplemen', price:'Rp 40.000'}
  ];

  const grid = document.getElementById('product-grid');
  products.forEach(p=>{
    const card = document.createElement('article');
    card.className = 'card';
    card.innerHTML = `
      <img src="${p.img}" alt="${p.title}">
      <h4>${p.title}</h4>
      <div class="price">${p.price}</div>
      <button class="btn-buy" onclick="location.href='beli.html'">Beli Sekarang</button>
    `;
    grid.appendChild(card);
  });
</script>
</body>
</html>
