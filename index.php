<?php
// Чтение данных из products.json
$products = json_decode(file_get_contents('data/products.json'), true);

// Получение всех категорий
$categories = array_unique(array_column($products, 'category'));
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MaksProm - Каталог Губок</title>
<link rel="stylesheet" href="static/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* BASE */
body { margin:0; font-family:"Montserrat",sans-serif; background:#f9f9f9; color:#222; }
.container { max-width:1100px; margin:0 auto; padding:0 15px; }
a{text-decoration:none;color:inherit;}

/* HEADER */
.header { background:#fff; box-shadow:0 2px 6px rgba(0,0,0,.1); padding:15px 0; position:sticky; top:0; z-index:100; }
.header-inner { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
.logo img{height:50px;}
.nav a{margin:0 10px;font-weight:500;color:#333;transition:color .3s;}
.nav a:hover{color:#2b70ff;}
.contacts p{margin:0;font-size:14px;}

/* BUTTONS */
.btn{background:#2b70ff;color:#fff;border:none;border-radius:8px;padding:10px 20px;cursor:pointer;transition:background .3s;}
.btn:hover{background:#1e55cc;}

/* HERO */
.hero{text-align:center;padding:80px 20px;background:linear-gradient(135deg,#e8f0ff,#ffffff);}
.hero-inner h1{font-size:36px;margin-bottom:10px;color:#2b70ff;}
.hero-inner .subtitle{font-size:18px;color:#555;margin-bottom:20px;}
.hero-btn{display:inline-block;}

/* CATEGORIES */
.categories{padding:50px 20px;text-align:center;background:#eef4ff;}
.categories h2{margin-bottom:25px;color:#2b70ff;}
.category-list{display:flex;justify-content:center;flex-wrap:wrap;gap:15px;}
.category-card{background:#fff;padding:12px 20px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.1);transition:transform .3s;}
.category-card:hover{transform:translateY(-5px);}

/* PRODUCTS */
.products{padding:50px 20px;}
.products h2{text-align:center;margin-bottom:20px;}
.product-description { max-width:900px; margin:0 auto 30px; font-size:18px; line-height:1.8; color:#333; text-align:center; background:#eef4ff; padding:20px 25px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }

/* Products Slider */
.slider-container { display: flex; flex-direction: column; align-items: center; gap: 15px; }
.products-slider-wrapper { overflow: hidden; width: 100%; }
.products-slider { display: flex; transition: transform 0.5s ease; gap: 20px; }
.product-card { flex: 0 0 calc(25% - 15px); box-sizing: border-box; background:#fff; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,.1); text-align:center; padding:15px; transition:transform .3s; }
.product-card:hover { transform: translateY(-5px); }
.product-card img { width: 100%; height: 200px; object-fit: cover; border-radius:8px; }
.product-card .product-name { margin-top:10px; font-weight:600; display:block; text-align:center; word-wrap:break-word; white-space:normal; line-height:1.4; }

/* Pagination Buttons */
.slider-pagination { margin-top: 15px; display: flex; justify-content: center; align-items: center; gap: 5px; flex-wrap: wrap; }
.slider-pagination button { background:#2b70ff; color:#fff; border:none; border-radius:5px; padding:8px 12px; cursor:pointer; transition:background .3s; }
.slider-pagination button:hover, .slider-pagination button.active { background:#1e55cc; }

/* PROMO */
.promo{padding:50px 20px;text-align:center;background:#d6e4ff;}
.promo h2{margin-bottom:10px;color:#2b70ff;}
.promo p{font-size:16px;margin-bottom:5px;}

/* MAP */
.map iframe{border:0; border-radius:10px; width:100%; height:400px;}

/* CONTACT FORM */
.contact-form{padding:50px 20px;background:#eef4ff;text-align:center;}
.contact-form h2{margin-bottom:15px;color:#2b70ff;}
.contact-form .form-subtitle{margin-bottom:20px;font-size:16px;color:#555;}
.contact-form form{display:flex;flex-direction:column;align-items:center;gap:15px;}
.contact-form .form-row{display:flex;flex-direction:column;width:100%;max-width:400px;gap:10px;}
.contact-form input,.contact-form textarea{width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;font-size:14px;}
.contact-form button{width:150px;padding:12px 25px;border:none;border-radius:6px;background:#2b70ff;color:#fff;font-size:16px;cursor:pointer;transition:background .3s;}
.contact-form button:hover{background:#1e55cc;}
.success{color:green;font-weight:bold;margin-top:10px;}
.error{color:red;font-weight:bold;margin-top:10px;}

/* FOOTER */
.footer{background:#2b70ff;color:#fff;text-align:center;padding:25px 15px;}
.footer a{color:#fff;transition:color .3s;}
.footer a:hover{color:#d6e4ff;}
.footer-contacts p{margin:5px 0;}

/* Floating WhatsApp & Telegram buttons */
.social-buttons { position: fixed; right: 25px; bottom: 25px; display: flex; flex-direction: column; gap: 15px; z-index: 9999; }
.social-buttons a { width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background-color: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.15); transition: transform 0.3s ease, box-shadow 0.3s ease; position: relative; font-size:24px; color:#2b70ff; }
.social-buttons a:hover { transform: scale(1.1); box-shadow: 0 6px 15px rgba(0,0,0,0.25); }
.social-buttons a::after{ content: attr(title); position: absolute; right: 60px; background:#2b70ff; color:#fff; padding:5px 10px; border-radius:5px; font-size:12px; opacity:0; white-space:nowrap; pointer-events:none; transition:opacity 0.3s; }
.social-buttons a:hover::after{ opacity:1; }

/* Scroll Fade-In */
.scroll-fade, .scroll-fade-up { opacity:0; transform: translateY(30px); transition: all 0.8s ease-out; }
.in-view { opacity:1; transform: translateY(0); }

@media (max-width:1024px) { .product-card { flex: 0 0 48%; } }
@media (max-width:600px) { .product-card { flex: 0 0 100%; } }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body id="top">

<!-- HEADER -->
<header class="header">
    <div class="container header-inner">
        <div class="logo">
            <a href="#top"><img src="static/images/logo.jpg" alt="MaksProm">
            <span style="font-size:28px; font-weight:700; color:#2b70ff;">MaksProm</span>
            </a>
        </div>
        <nav class="nav">
            <a href="#categories">Категории</a>
            <a href="#products">Продукты</a>
            <a href="#contact">Контакты</a>
        </nav>
        <div class="contacts">
            <p>+7(987)508-75-65</p>
            <p>8(8412)99-97-77</p>
        </div>
    </div>
</header>

<!-- HERO -->
<section class="hero">
    <div class="container hero-inner">
        <h1 class="hero-title">Добро пожаловать в MaksProm</h1>
        <p class="subtitle">Создаём качественные хозяйственные и банные губки</p>
        <a href="#contact" class="btn hero-btn">Оставить заявку</a>
    </div>
</section>

<!-- CATEGORIES -->
<section class="categories" id="categories">
    <div class="container">
        <h2 class="section-title">Категории товаров</h2>
        <div class="category-list">
            <?php foreach($categories as $cat): ?>
                <a href="#products" class="category-card scroll-fade"><?= $cat ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PRODUCTS SLIDER -->
<section class="products" id="products">
    <div class="container">
        <h2 class="section-title">Наши продукты</h2>

        <div class="product-description scroll-fade-up">
            Мочалка MaksProm — это идеальный аксессуар для комфортного и эффективного очищения кожи. 
        </div>

        <div class="slider-container scroll-fade-up">
            <div class="products-slider-wrapper">
                <div class="products-slider" id="products-slider">
                    <?php foreach($products as $p): ?>
                        <a href="<?= $p['page'] ?? '#' ?>" class="product-card">
                            <img src="static/images/<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                            <div class="product-name"><?= $p['name'] ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Pagination -->
            <div class="slider-pagination" id="slider-pagination"></div>
        </div>
    </div>
</section>

<!-- PROMO -->
<section class="promo">
    <div class="container">
        <h2>Почему выбирают нас</h2>
        <p>Высокое качество продукции</p>
        <p>Доставка по всей России</p>
        <p>Удобный сервис и поддержка</p>
    </div>
</section>

<!-- MAP -->
<section class="map scroll-fade">
    <div class="container" style="padding:50px 0; text-align:center;">
        <h2 style="color:#2b70ff; margin-bottom:20px;">Наше местоположение</h2>
        <iframe src="https://www.google.com/maps/embed?..."></iframe>
    </div>
</section>

<!-- CONTACT FORM -->
<section class="contact-form" id="contact">
    <div class="container">
        <h2>Связаться с нами</h2>
        <form id="contactForm" method="post" action="send.php">
            <div class="form-row">
                <input type="text" name="name" placeholder="Ваше имя" required>
            </div>
            <div class="form-row">
                <input type="tel" name="phone" placeholder="Телефон" required>
            </div>
            <div class="form-row">
                <textarea name="message" placeholder="Сообщение" rows="4"></textarea>
            </div>
            <button type="submit">Отправить</button>
            <div class="success" style="display:none;">Спасибо! Ваше сообщение отправлено.</div>
            <div class="error" style="display:none;">Ошибка! Попробуйте позже.</div>
        </form>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container footer-contacts">
        <p>&copy; <?= date('Y') ?> MaksProm</p>
        <p><a href="mailto:info@maksprom.ru">info@maksprom.ru</a></p>
        <p>+7(987)508-75-65 | 8(8412)99-97-77</p>
    </div>
</footer>

<!-- Floating WhatsApp & Telegram buttons -->
<div class="social-buttons">
    <a href="https://wa.me/79200995988" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
    <a href="https://t.me/MaksPromi" target="_blank" title="Telegram"><i class="fab fa-telegram-plane"></i></a>
</div>


<script>
const slider = document.getElementById('products-slider');
const pagination = document.getElementById('slider-pagination');
let currentSlide = 0;
const slidesToShow = 4;

function renderPagination() {
    pagination.innerHTML = '';
    const totalItems = slider.children.length;
    const totalPages = Math.ceil(totalItems / slidesToShow);

    // Previous button
    const prevBtn = document.createElement('button');
    prevBtn.textContent = 'Предыдущая';
    prevBtn.disabled = currentSlide === 0;
    prevBtn.addEventListener('click', () => goToSlide(currentSlide - 1));
    pagination.appendChild(prevBtn);

    // Page numbers
    for(let i=0;i<totalPages;i++){
        const pageBtn = document.createElement('button');
        pageBtn.textContent = i+1;
        if(i === currentSlide) pageBtn.classList.add('active');
        pageBtn.addEventListener('click', () => goToSlide(i));
        pagination.appendChild(pageBtn);
    }

    // Next button
    const nextBtn = document.createElement('button');
    nextBtn.textContent = 'Следующая';
    nextBtn.disabled = currentSlide >= totalPages-1;
    nextBtn.addEventListener('click', () => goToSlide(currentSlide + 1));
    pagination.appendChild(nextBtn);
}

function goToSlide(pageIndex){
    const totalItems = slider.children.length;
    const totalPages = Math.ceil(totalItems / slidesToShow);
    if(pageIndex < 0) pageIndex = 0;
    if(pageIndex >= totalPages) pageIndex = totalPages-1;
    currentSlide = pageIndex;

    const slideWidth = slider.children[0].offsetWidth + 20;
    slider.style.transform = `translateX(-${currentSlide * slidesToShow * slideWidth}px)`;
    renderPagination();
}

renderPagination();

/* Scroll Fade-In */
const faders = document.querySelectorAll('.scroll-fade, .scroll-fade-up');
const options = { threshold:0.2 };
const observer = new IntersectionObserver((entries)=>{
    entries.forEach(entry => { if(entry.isIntersecting){ entry.target.classList.add('in-view'); } });
}, options);
faders.forEach(fader => observer.observe(fader));

/* AJAX Contact Form */
const form = document.getElementById('contactForm');
form.addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(form);
    fetch('send.php', {
        method:'POST',
        body: formData
    })
    .then(res => res.text())
    .then(response=>{
        if(response.includes('Сообщение отправлено')){
            form.querySelector('.success').style.display='block';
            form.querySelector('.error').style.display='none';
            form.reset();
        } else {
            form.querySelector('.error').style.display='block';
            form.querySelector('.success').style.display='none';
        }
    })
    .catch(err=>{
        form.querySelector('.error').style.display='block';
        form.querySelector('.success').style.display='none';
    });
});
</script>

</body>
</html>
