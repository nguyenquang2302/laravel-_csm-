<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CICI GAMING</title>
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600&display=swap" rel="stylesheet">
<style>
* { box-sizing:border-box; margin:0; padding:0; }
body { font-family:'Chakra Petch',sans-serif; background:radial-gradient(circle at top left,#1b1b1b,#0a0a0a); color:#fff; overflow-x:hidden; scroll-behavior:smooth; }
header { background:linear-gradient(90deg,#ff0000,#ff9900); padding:25px 0; text-align:center; box-shadow:0 0 25px #ff0000; position:sticky; top:0; z-index:100; height:90px; }
header h1 { font-size:48px; line-height:1; text-shadow:3px 3px 10px #000; }
header {
    position: relative;
    padding: 20px 25px;
}

header h1 {
    margin: 0;
    text-align: left;
}
.sidebar { position:fixed; top:90px; left:10px; display:flex; flex-direction:column; gap:15px; z-index:1000; }
.sidebar ul { list-style:none; padding:0; margin:0; }
.sidebar li { margin:12px 0; }
.sidebar a { display:block; padding:12px 18px; background: rgba(255,204,0,0.2); color:#fff; font-weight:700; text-decoration:none; border-left:4px solid #ffcc00; border-radius:10px; transition:all 0.3s; box-shadow:0 0 10px rgba(255,204,0,0.5); }
.sidebar a:hover { color:#000; background:#ffcc00; border-left-color:#ff9900; text-shadow:0 0 12px #fff; transform: scale(1.08); box-shadow:0 0 20px #ffcc00; }
#callOwner { display:block; margin-top:20px; padding:12px 18px; background:#ff3333; color:#fff; font-weight:700; text-align:center; border-radius:10px; cursor:pointer; transition:0.3s; box-shadow:0 0 10px #ff5555; }
#callOwner:hover { background:#ff5555; transform:scale(1.05); box-shadow:0 0 20px #ff7777; }
.section { max-width:900px; margin:60px auto; padding:35px 25px; border-radius:20px; box-sizing:border-box;scroll-margin-top: 110px;}
.promotion { background: linear-gradient(145deg,#111,#1f1f1f); border:2px solid #ffcc00; box-shadow:0 0 30px rgba(255,204,0,0.4); text-align:center; }
.rules { background: linear-gradient(145deg,#0f0f0f,#1a1a1a); border:2px solid #00ccff; box-shadow:0 0 25px rgba(0,204,255,0.4); text-align:left; padding:35px 40px; }
.promotion h2, .rules h2 { text-align:center; margin-bottom:15px; }
.container { max-width:1200px; margin:50px auto; display:flex; flex-wrap:wrap; justify-content:center; gap:40px; padding:0 20px; }
.combo { background:transparent; border-radius:20px; padding:30px 20px; width:300px; text-align:center; position:relative; overflow:hidden; transition:all 0.4s ease; }
.combo::before { content:""; position:absolute; inset:-15px; background:conic-gradient(red,orange,yellow,lime,cyan,blue,magenta,red); animation:rotate 4s linear infinite; border-radius:35px; filter:blur(6px) brightness(1.6); }
.combo::after { content:""; position:absolute; inset:2px; background:#111; border-radius:18px; box-shadow:inset 0 0 20px rgba(0,0,0,0.6); }
.combo>* { position:relative; z-index:2; }
.combo:hover { transform:translateY(-10px) scale(1.05); }
.combo h2 { font-size:26px; color:#ffcc00; margin-bottom:15px; text-shadow:0 0 10px #ffcc00; }
.combo p { font-size:16px; color:#ccc; margin-bottom:12px; }
.price { font-size:28px; color:#00ff99; font-weight:bold; text-shadow:0 0 10px #00ff99; }
.thankyou { text-align:center; margin:60px auto 30px; animation:fadeIn 2s ease-in-out; }
.thankyou img { max-width:280px; width:80%; border-radius:20px; box-shadow:0 0 25px rgba(255,255,255,0.15); transition:0.4s; }
.thankyou img:hover { transform:scale(1.05); box-shadow:0 0 35px rgba(255,255,255,0.3); }
footer { background:#000; color:#aaa; text-align:center; padding:20px; font-size:14px; margin-top:60px; }
#popupForm { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:2000; justify-content:center; align-items:center; }
#popupForm .formContainer { background:#111; padding:30px; border-radius:15px; width:90%; max-width:400px; text-align:center; }
#popupForm input, #popupForm textarea { width:100%; padding:12px; margin:10px 0; border-radius:8px; border:none; outline:none; }
#popupForm button { padding:12px 20px; border:none; border-radius:8px; background:#ff3333; color:#fff; font-weight:700; cursor:pointer; transition:0.3s; }
#popupForm button:hover { background:#ff5555; }
@keyframes rotate { to{ transform:rotate(360deg); } }
@keyframes fadeIn { from{opacity:0; transform:translateY(30px);} to{opacity:1; transform:translateY(0);} }
@keyframes buttonShake {0%{transform:translate(1px,1px) rotate(0deg);}10%{transform:translate(-1px,-2px) rotate(-1deg);}20%{transform:translate(-3px,0px) rotate(1deg);}30%{transform:translate(3px,2px) rotate(0deg);}40%{transform:translate(1px,-1px) rotate(1deg);}50%{transform:translate(-1px,2px) rotate(-1deg);}60%{transform:translate(-3px,1px) rotate(0deg);}70%{transform:translate(3px,1px) rotate(-1deg);}80%{transform:translate(-1px,-1px) rotate(1deg);}90%{transform:translate(1px,2px) rotate(0deg);}100%{transform:translate(1px,-2px) rotate(-1deg);}}
.shaking { animation: buttonShake 0.5s; }
@media (max-width:1024px) { .sidebar { display:none; } }
@media (max-width:768px) { header { height:70px; padding:15px 0; } header h1{ font-size:32px; } .combo{width:90%;} }
#toast{
  position:fixed;
  bottom:30px;
  right:30px;
  min-width:260px;
  max-width:360px;
  padding:14px 18px;
  border-radius:12px;
  font-weight:600;
  color:#fff;
  box-shadow:0 0 25px rgba(0,0,0,.6);
  opacity:0;
  transform:translateY(20px);
  transition:.35s ease;
  z-index:9999;
}
#toast.show{
  opacity:1;
  transform:translateY(0);
}
.toast-success{ background:#00c853; }
.toast-error{ background:#d50000; }
.toast-warn{ background:#ff6d00; }
#zaloQR:hover{
  transform:scale(1.08);
  box-shadow:0 0 45px rgba(0,255,255,1);
}

.facebook-menu{
  padding:12px 18px;
  background:#1877f2;
  color:#fff;
  font-weight:700;
  text-align:center;
  border-radius:10px;
  cursor:pointer;
  box-shadow:0 0 15px rgba(24,119,242,.8);
  transition:.3s;
}
.facebook-menu:hover{
  background:#2d88ff;
  transform:scale(1.07);
  box-shadow:0 0 28px rgba(24,119,242,1);
}
.messenger-menu{
  padding:12px 18px;
  background:#0084ff;
  color:#fff;
  font-weight:700;
  text-align:center;
  border-radius:10px;
  cursor:pointer;
  box-shadow:0 0 15px rgba(0,132,255,.8);
  transition:.3s;
}
.messenger-menu:hover{
  background:#1a8cff;
  transform:scale(1.07);
  box-shadow:0 0 28px rgba(0,132,255,1);
}

.promotion{
  margin:30px auto;
  padding:25px;
  max-width:720px;
  border-radius:18px;
  background:linear-gradient(145deg,#1a1a1a,#0b0b0b);
  border:2px solid #ff3333;
  box-shadow:0 0 30px rgba(255,0,0,.6);
  text-align:center;
}

.promo-title{
  font-size:30px;
  color:#ffd700;
  text-shadow:0 0 12px #ff0000;
  margin-bottom:12px;
}

.promo-sub{
  font-size:20px;
  margin-bottom:18px;
  color:#ffb347;
}

.promo-list{
  display:grid;
  gap:12px;
}

.promo-item{
  background:linear-gradient(90deg,#ff0000,#ff9900);
  padding:5px 15px;
  border-radius:12px;
  font-size:18px;
  font-weight:600;
  color:#fff;
  box-shadow:0 0 15px rgba(255,120,0,.8);
  transition:.25s;
}

.promo-item span{
  color:#fff600;
}

.promo-item:hover{
  transform:scale(1.05);
  box-shadow:0 0 25px rgba(255,180,0,1);
}

.promo-note{
  margin-top:18px;
  font-size:18px;
  color:#ff5555;
  text-shadow:0 0 10px red;
}

/* =========================
   TOP SLIDER FULL CSS
========================= */

.top-slider{
  position:relative;
  width:100%;
  height:720px;
  overflow:hidden;
  background:#000;
  display:flex;
  justify-content:center;
  align-items:center;
  box-shadow:0 0 35px rgba(255,0,0,.35);
  border-bottom:2px solid rgba(255,80,0,.5);
}

/* container */
.slides{
  position:relative;
  width:100%;
  height:100%;
}

/* image */
.slide{
  position:absolute;
  inset:0;
  width:100%;
  height:100%;

  object-fit:contain;
  object-position:center;

  opacity:0;
  transition:opacity .8s ease;

  background:#111;

  filter:
    brightness(1.08)
    contrast(1.05)
    saturate(1.1);
}

/* active image */
.slide.active{
  opacity:1;
}

/* ===== BUTTON ===== */

.slider-btn{
  position:absolute;
  top:50%;
  transform:translateY(-50%);

  width:58px;
  height:58px;

  border:none;
  border-radius:50%;

  background:rgba(0,0,0,.45);
  color:#fff;

  font-size:30px;
  font-weight:bold;

  cursor:pointer;

  z-index:20;

  transition:.3s;

  backdrop-filter:blur(5px);

  box-shadow:0 0 15px rgba(255,255,255,.15);
}

.slider-btn:hover{
  background:#ff0000;
  color:#fff;

  transform:translateY(-50%) scale(1.1);

  box-shadow:
    0 0 15px #ff0000,
    0 0 30px #ff0000,
    0 0 45px #ff5500;
}

/* prev */
.slider-btn.prev{
  left:20px;
}

/* next */
.slider-btn.next{
  right:20px;
}

/* ===== EFFECT OVERLAY ===== */

.top-slider::after{
  content:"";
  position:absolute;
  inset:0;
  background:rgba(0,0,0,.05);
  pointer-events:none;
}

.user-menu{
    position:absolute;
    right:25px;
    top:50%;
    transform:translateY(-50%);
    display:flex;
    align-items:center;
    gap:10px;
}

.user-menu a,
.user-menu span{
    padding:9px 14px;
    border-radius:8px;
    background:rgba(0,0,0,.35);
    color:#fff;
    text-decoration:none;
    font-weight:600;
}

.user-menu a:hover{
    background:#ffcc00;
    color:#000;
}

.user-menu .account-link{ background:rgba(0,0,0,.35); border:1px solid rgba(255,255,255,.25); } .user-menu .account-link:hover{ background:#ffcc00; color:#000; border-color:#ffcc00; }

.user-menu{
    position:absolute;
    right:25px;
    top:50%;
    transform:translateY(-50%);
    display:flex;
    align-items:center;
    gap:10px;
}


.user-menu .my-keys-link{
    background:linear-gradient(135deg,#7b1fa2,#e040fb);
    color:#fff;
    border:1px solid rgba(255,255,255,.2);
    box-shadow:0 0 12px rgba(224,64,251,.55);
}

.user-menu .my-keys-link:hover{
    background:#e040fb;
    color:#fff;
    transform:scale(1.08);
    box-shadow:
        0 0 15px rgba(224,64,251,.8),
        0 0 30px rgba(224,64,251,.4);
}

.user-menu a,
.user-menu span{
    padding:9px 14px;
    border-radius:8px;
    background:rgba(0,0,0,.35);
    color:#fff;
    text-decoration:none;
    font-weight:600;
    white-space:nowrap;
}

.user-menu a:hover{
    background:#ffcc00;
    color:#000;
}

/* ===== NÚT MUA KEY ===== */

.user-menu .buy-key{
    background:linear-gradient(135deg,#00c853,#00e676);
    color:#fff;
    box-shadow:0 0 12px rgba(0,255,120,.7);
    animation:buyKeyGlow 1.8s infinite alternate;
}

.user-menu .buy-key:hover{
    background:#00ff88;
    color:#000;
    transform:scale(1.08);
}

@keyframes buyKeyGlow{
    from{
        box-shadow:0 0 8px rgba(0,255,120,.5);
    }
    to{
        box-shadow:
            0 0 12px rgba(0,255,120,.8),
            0 0 25px rgba(0,255,120,.4);
    }
}

@media(max-width:768px){

    .user-menu{
        right:10px;
        top:auto;
        bottom:5px;
        transform:none;
        font-size:12px;
        gap:5px;
    }

    .user-menu a,
    .user-menu span{
        padding:6px 8px;
    }

}


@media(max-width:768px){
    .user-menu{
        right:10px;
        top:auto;
        bottom:5px;
        transform:none;
        font-size:12px;
    }
}

/* ===== MOBILE ===== */

@media(max-width:1024px){

  .top-slider{
    height:320px;
  }

}

@media(max-width:768px){

  .top-slider{
    height:220px;
  }

  .slider-btn{
    width:42px;
    height:42px;
    font-size:22px;
  }

}

@media(max-width:480px){

  .top-slider{
    height:180px;
  }

  .slider-btn{
    width:38px;
    height:38px;
    font-size:18px;
  }

}
</style>
</head>

<body>
  <script>
document.addEventListener("DOMContentLoaded", () => {

  const slides = document.querySelectorAll(".slide");
  const nextBtn = document.querySelector(".next");
  const prevBtn = document.querySelector(".prev");

  let current = 0;

  // hiển thị slide
  function showSlide(index){

    slides.forEach(slide => {
      slide.classList.remove("active");
    });

    slides[index].classList.add("active");
  }

  // next
  function nextSlide(){

    current++;

    if(current >= slides.length){
      current = 0;
    }

    showSlide(current);
  }

  // prev
  function prevSlide(){

    current--;

    if(current < 0){
      current = slides.length - 1;
    }

    showSlide(current);
  }

  // button
  if(nextBtn){
    nextBtn.addEventListener("click", nextSlide);
  }

  if(prevBtn){
    prevBtn.addEventListener("click", prevSlide);
  }

  // auto slide
  setInterval(nextSlide, 4000);

});
</script>
<div id="toast"></div>


<header>

    <h1>🔥 CICI GAMING 🔥</h1>

    <div class="user-menu">

        @auth

            <!-- Mua Key -->
            <a
                href="{{ route('purchase') }}"
                class="buy-key"
            >
                🔑 Mua Key
            </a>


            <!-- Đơn hàng -->
            <a
                href="{{ route('purchase.my-orders') }}"
                class="orders-link"
            >
                📋 Đơn hàng
            </a>


            <!-- Key đã mua -->
            <a
                href="{{ route('purchase.my-keys') }}"
                class="my-keys-link"
            >
                🎫 Key đã mua
            </a>


            <!-- Tài khoản -->
            <a
                href="{{ route('account') }}"
                class="account-link"
            >
                👤 {{ auth()->user()->name }}
            </a>


            <!-- Đăng xuất -->
            <a
                href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            >
                🚪 Đăng xuất
            </a>


            <!-- Logout form -->
            <form
                id="logout-form"
                action="{{ route('logout') }}"
                method="POST"
                style="display:none;"
            >
                @csrf
            </form>

        @else

            <!-- Chưa đăng nhập -->

            <a href="{{ route('login') }}">
                🔑 Đăng nhập
            </a>

            <a href="{{ route('register') }}">
                📝 Đăng ký
            </a>

        @endauth

    </div>

</header>



<!-- TOP SLIDER -->
{{-- <div class="top-slider">
  <div class="slides">
   <img src="1072.png" class="slide active">
    <img src="1072679.JPG" class="slide"> 
  </div>

  <button class="slider-btn prev">❮</button>
  <button class="slider-btn next">❯</button>
</div> --}}

<nav class="sidebar">
<ul>
<li><a href="#promotion">Tri ân khách hàng</a></li>
<li><a href="#price">Bảng giá nước</a></li>
<li><a href="#rules">Nội quy quán net</a></li>
<li><a href="#combo">Combo VIP</a></li>
<!-- <li><a href="#thankyou">Cảm ơn khách</a></li> -->
<li><a href="#zalo">💬 Zalo Nhóm</a></li>

<li><a href="#facebook" id="facebookMenu" class="facebook-menu">
  📘 Facebook Page</a>
</li>
<li ><a href="#messenger" id="messengerMenu" class="messenger-menu">
  💬 Nhóm Messenger </a>
</li>
<li  href="#combo" id="callOwner">🔔 Gọi Chủ Quán</li>

</ul>

</nav>


<!-- Combo VIP -->
<div class="container" id="combo">
<div class="combo"><h2>Gói Sáng</h2><p>⏰ 7:00 - 11:15</p><p>&nbsp</p><div class="price">20.000đ</div></div>
<div class="combo"><h2>Gói Ngày</h2><p>⏰ 7:00 - 17:00</p><p>🎁 Mì ly + Nước ngọt</p><div class="price">75.000đ</div></div>
<div class="combo"><h2>Gói Đêm</h2><p>⏰ 22:00 - 7:00</p><p>🎁   Nước ngọt</p><div class="price">60.000đ</div></div>
</div>

<div class="section promotion" id="promotion">
<h2 class="promo-title">🧧 Tham Gia DISCORD để nhận thông báo 🧧</h2>
<p class="promo-note">🧧 -LIÊN HỆ- 🧧</p>
  <div class="promo-list">

    <div class="promo-item"><span> <a href="https://discord.gg/tPS5g4zeJE">JOINT DISCORD </a> </span></div>
  </div>
</div>

<!-- Promotion -->
<div class="section promotion" id="promotion">
<h2 class="promo-title">🧧 KHUYẾN MÃI 25/09/2026🧧</h2>
<p class="promo-note">🧧🧧</p>
  <div class="promo-list">
    <div class="promo-item">👉<span>5.000đ/H</span></div>
  </div>

  <!-- <p class="promo-note">🔥 Mỗi khách hàng chỉ được áp dụng <b>1 lần duy nhất</b> 🔥</p>s -->
</div>

<!-- Price -->
<div class="section promotion" id="price">
<h2>📢 BẢNG GIÁ NƯỚC UỐNG 📢</h2>
  <p style="color:#ff9999; font-size:15px; margin-bottom:10px;">
  ⚠️ Giá nước điều chỉnh do chi phí thuế tăng theo quy định
</p>
<p style="color:#ffcc00; font-size:16px; margin-bottom:10px;">
  ⏰ Áp dụng từ ngày <strong>01/01/2026</strong>
</p>
<p>🥤 Sting, Warrior Dâu, Twister, Warrior Nho, Coca-Cola, Nutri: <strong>12.000đ</strong></p>
<p>⚡ Bò Húc: <strong>15.000đ</strong></p>
<p>💧 Nước lọc: <strong>6.000đ</strong></p>
</div>

<!-- Rules -->
<div class="section rules" id="rules">
<h2>📜 NỘI QUY CICI GAMING 📜</h2>
<ul>
  <li style="color:red;font-size:20px">🚫 KHÔNG TỰ Ý LẤY NƯỚC / OSHI ( TỰ Ý LẤY CHECK CAMERA SẼ TÍNH X2)</li>
  <br>
  <hr>
  <br>
    <li style="color:red">Hãy nhân chuông gọi khi cần hoặc bấm nút gọi chủ quán bên trái</li>
  <li style="color:red">🚫 Dép trong nhà vệ sinh vui lòng không mang ra ngoài</li>
<li style="color:red">👟 Khi ra về vui lòng đi đúng dép của mình</li>
<li>🚫 Không mang chất kích thích vào quán</li>
<li>🤝 Không gây ồn ào, chửi thề, gây gổ</li>
<li>💻 Giữ gìn máy móc và tài sản của quán</li>
<li>🍔 Không mang thức ăn nặng mùi vào khu vực máy</li>
<li>🪑 Không tự ý đổi máy khi chưa có sự cho phép</li>
<li>🔞 Tuân thủ quy định về độ tuổi và nội dung</li>
<li style="color:red">⚠️ Làm hư hỏng tài sản phải bồi thường</li>
<li>⏰ Quán chỉ phục vụ đến 23h</li>
<li style="color:red">👟 Khi ra về vui lòng đi đúng dép của mình</li>
<li style="color:red">💬 Khách hàng có thể đặt nước/Oishi qua mục Giao tiếp</li>
</ul>
</div>


<!-- Zalo QR -->
<div class="section promotion" id="zalo">
  <h2>📱 NHÓM ZALO CICI GAMING 📱</h2>
  <p>👆 Bấm vào QR để tham gia nhóm</p>

  <img
    {{ asset('zalo.jpg') }}
    id="zaloQR"
    alt="QR Zalo CICI GAMING"
    style="
      max-width:260px;
      width:80%;
      border-radius:20px;
      box-shadow:0 0 30px rgba(0,255,255,.8);
      cursor:pointer;
      transition:.4s;
    "
  >

  <p style="margin-top:15px;color:#00ffcc;">
    ⚡ Mở trực tiếp Zalo – Không cần link
  </p>
</div>
<!-- facebook -->
 <div class="section promotion" id="facebook">
  <h2>📘 FACEBOOK CICI GAMING 📘</h2>
  <p>👆 Bấm vào QR để vào Facebook</p>

  <img
    {{ asset('fanpage.png') }}
    id="facebookQR"
    alt="QR Facebook CICI GAMING"
    style="
      max-width:260px;
      width:80%;
      border-radius:20px;
      box-shadow:0 0 30px rgba(24,119,242,.9);
      cursor:pointer;
      transition:.4s;
    "
  >

  <p style="margin-top:15px;color:#7fbfff;">
    ⚡ Mở trực tiếp Facebook – Không cần link
  </p>
</div>
<!-- mess -->
 <div class="section promotion" id="messenger">
  <h2>📱 NHÓM MESSENGER CICI GAMING 📱</h2>
  <p>👆 Bấm vào QR mở Messenger</p>

  <img
    {{ asset('facebook.jpg') }}
    id="messengerQR"
    alt="QR Messenger CICI GAMING"
    style="
      max-width:260px;
      width:80%;
      border-radius:20px;
      box-shadow:0 0 30px rgba(0,132,255,.8);
      cursor:pointer;
      transition:.4s;
    "
  >

  <p style="margin-top:15px;color:#7fbfff;">
    ⚡ Mở trực tiếp Messenger
  </p>
</div>

<!-- Thank you -->
<div class="thankyou" id="thankyou">
<img src="https://i.ibb.co/Fb15kK8y/Screen-Shot-2025-12-25-at-23-28-34.png" alt="Cảm ơn quý khách">
</div>

<!-- Popup Form -->
<div id="popupForm">
<div class="formContainer">
<h2>📩 Gửi yêu cầu đến chủ quán</h2>
<input type="text" id="userName" placeholder="Tên Tài Khoản">
<textarea id="userMessage" placeholder="Nội dung bạn muốn gửi..." rows="4"></textarea>
<button id="sendMessage">Gửi</button>
<p style="margin-top:10px; font-size:12px; color:#ccc;">Nhấn ngoài popup để đóng</p>
</div>
</div>

<footer>
© 2025 CICI GAMING – Gaming • Chill • Đỉnh cao 🎮
</footer>

<script>
const callBtn = document.getElementById("callOwner");
const popup = document.getElementById("popupForm");
const sendBtn = document.getElementById("sendMessage");
const nameInput = document.getElementById("userName");
const msgInput = document.getElementById("userMessage");
let isWaiting = false;

/* ===== TOAST ===== */
function showToast(msg,type){
  const t=document.getElementById("toast");
  t.className="";
  t.textContent=msg;
  t.classList.add("show","toast-"+type);
  setTimeout(()=>t.classList.remove("show"),3000);
}

/* ===== OPEN POPUP ===== */
callBtn.addEventListener("click", ()=>{
  if(isWaiting){
    showToast("⏳ Vui lòng đợi 60 giây trước khi gửi tiếp","warn");
    return;
  }
  popup.style.display="flex";
  callBtn.classList.add("shaking");
  setTimeout(()=>callBtn.classList.remove("shaking"),500);
});

/* ===== CLOSE POPUP ===== */
popup.addEventListener("click", e=>{
  if(e.target===popup) popup.style.display="none";
});

/* ===== SEND MESSAGE ===== */
function sendMessage(){
  if(isWaiting) return;

  const name=nameInput.value.trim();
  const message=msgInput.value.trim();

  if(!name || !message){
    showToast("⚠️ Vui lòng nhập đầy đủ thông tin","warn");
    return;
  }

  fetch("http://192.168.1.240/send_telegram.php",{
    method:"POST",
    headers:{ "Content-Type":"application/x-www-form-urlencoded" },
    body:`name=${encodeURIComponent(name)}&message=${encodeURIComponent(message)}`
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.status==="success"){
      showToast("✅ Gửi yêu cầu thành công","success");
      popup.style.display="none";
      isWaiting=true;
      callBtn.style.opacity=0.5;
      callBtn.style.cursor="not-allowed";
      setTimeout(()=>{
        isWaiting=false;
        callBtn.style.opacity=1;
        callBtn.style.cursor="pointer";
      },60000);
    }else{
      showToast("❌ Gửi thất bại","error");
    }
  })
  .catch(()=>{
    showToast("❌ Không kết nối được server","error");
  });
}

sendBtn.addEventListener("click", sendMessage);

/* ===== ENTER TO SEND ===== */
msgInput.addEventListener("keydown",e=>{
  if(e.key==="Enter" && !e.shiftKey){
    e.preventDefault();
    sendMessage();
  }
});
</script>
<script>
const zaloQR = document.getElementById("zaloQR");

zaloQR.addEventListener("click", () => {

  const ZALO_GROUP_ID = "sqirjx555"; // ← ID nhóm Zalo

  const isMobile = /Android|iPhone|iPad/i.test(navigator.userAgent);

  // Ưu tiên mở app Zalo
  if (isMobile) {
    window.location.href = `zalo://group/${ZALO_GROUP_ID}`;

    // fallback nếu không mở được app
    setTimeout(() => {
      window.location.href = `https://zalo.me/g/${ZALO_GROUP_ID}`;
    }, 800);
  }
  // PC mở Zalo Web
  else {
    window.open(`https://zalo.me/g/${ZALO_GROUP_ID}`, "_blank");
  }

});

</script>
<script>
const FACEBOOK_PAGE = "100063904053062"; // username hoặc page id

function openFacebook(){
  const isMobile = /Android|iPhone|iPad/i.test(navigator.userAgent);

  if(isMobile){
    // mở app Facebook
    window.location.href = `fb://page/${FACEBOOK_PAGE}`;

    // fallback web
    setTimeout(()=>{
      window.location.href = `https://www.facebook.com/${FACEBOOK_PAGE}`;
    },800);
  }else{
    window.open(`https://www.facebook.com/${FACEBOOK_PAGE}`,"_blank");
  }
}

// MENU
// document.getElementById("facebookMenu").addEventListener("click",openFacebook);

// QR
document.getElementById("facebookQR").addEventListener("click",openFacebook);
</script>
<script>
function openMessengerGroup(){
  const inviteURL = "https://www.messenger.com/cm/AbY2sfpGd__omG_j/?send_source=cm%3Acopy_invite_link";

  if(/Android|iPhone|iPad/i.test(navigator.userAgent)){
    // Mở app Messenger nếu có
    window.location.href = "fb-messenger://user-thread/"+inviteURL;
    // fallback web messenger
    setTimeout(()=>{
      window.location.href = inviteURL;
    },800);
  } else {
    window.open(inviteURL,"_blank");
  }
}

// MENU
// document.getElementById("messengerMenu").addEventListener("click", openMessengerGroup);
// QR
document.getElementById("messengerQR").addEventListener("click", openMessengerGroup);
</script>
<canvas id="fireworks"></canvas>


</body>
</html>
