<?php 

require_once 'conexiune.php'; 

// Pregătim comanda SQL pentru a lua toate produsele
$query = $conn->prepare("SELECT * FROM produse");
$query->execute();

// Salvăm toate produsele într-o variabilă sub formă de listă (tablou)
$produse = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakery</title>
</head>
<style>
    * { 
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }
    body{
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    }
.navbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #4C0700;
    padding: 15px 15%;
}
.navbar__brand{
    display: flex;
    align-items: center;
    gap: 10px;
    color: antiquewhite;
}
.navbar__menu{
    display: flex;
    list-style: none;
    gap: 30px;
}
.btn{
    border-radius: 50px;
    border: none;
    padding: 10px 25px;
    cursor: pointer;
    background-color: #f7f0ea;
    display: inline-block;
    text-decoration: none;
    font-weight: bold;
}
.btn:hover{
background-color: #290604;
color: white;
}
.navbar__logo-img{
    height: 30px;
    width: 40px;
}
.navbar__link{
    color: antiquewhite;
    text-decoration: none;
    font-size: 16px;
}
.navbar__link:hover{
    opacity: 0.8;
}
    
.hero{
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #4C0700;
    padding: 60px 15%;
    gap: 60px;
}

.hero__content {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 20px;
}

.hero__image-wrapper{
    flex: 1;
    display: flex;
    justify-content: flex-end;
    margin-top: -30px;
}
.hero__img{
    max-width: 100%;
    width: 350px;
    height: 420px;
    border-radius: 15px;
}
.hero__title{
    color: antiquewhite;
    font-family: Georgia, 'Times New Roman', Times, serif;
    font-size: 48px;
    line-height: 1.2;
}
.hero__description{
    color: antiquewhite;
    font-size: 16px;
    opacity: 0.9;
    max-width: 450px;
    margin-bottom: 15px;
}

.menu{
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 60px 15%;
    gap: 25px ;
}

.manu__categories{
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 60px;

}

.menu__img{
    height: 50px;
    width: 50px;
}

.menu__title{
    font-family: Georgia, 'Times New Roman', Times, serif;
    margin-top: 10px;
    margin-bottom: 10px;
}
.menu__description{
    color: rgba(31, 30, 30, 0.849);
    font-size: 13px;
    line-height: 20px;
    
}
.highlights{
    padding: 40px 15%;
}
.highlights__header{
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 40px;
}
.highlights__title{
    font-family: Georgia, 'Times New Roman', Times, serif;
}
.highlights__description{
    font-size: small;
    color: rgba(0, 0, 0, 0.767);
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}

.cards{
    display: flex;
    justify-content: space-between;
    gap: 30px;
}
.card{
    position: relative;
    flex: 1;
    border-radius: 15px;
    overflow: hidden;
    height: 400px;
    box-shadow: 2px 2px 4px #000;
}
.card__img{
    width: 100%;
    height: 100% ;
    object-fit: cover; /* Această linie salvează imaginile de la deformare! */
    display: block;
}
.card__text{
    position: absolute;
    bottom: 20px;
    left: 20px;
    font-family: Georgia, 'Times New Roman', Times, serif;
    font-size: xx-large;
    color: #ffffff;
    text-shadow: 2px 2px 4px #00000098;
}

.about{
    padding: 60px 15%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 80px;
    color: antiquewhite;
    background-color: #4C0700;
}

.about__img{
    height: 500px;
    width: 440px;
    border-radius: 15px;
    box-shadow: 1px 1px 10px #f7f0ea42;
}
.about__title{
    font-family: Georgia, 'Times New Roman', Times, serif;
    font-size: 50px;
}
.about__description{
    margin-bottom: 30px;
    margin-top: 30px;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    line-height: 1.5;
}
.footer{
    padding: 60px 15%;
    background: #5701012d;
}
.footer__info{
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 30px;
    margin-bottom: 40px;
}
 hr{
    border: none;
    height: 1px;
    background-color: #4c0800b9;
    
 }
.footer__img{
    height: 50px;
    width: 60px;
}
.footer__links a{
    text-decoration: none;
    color: #350303;
}
.footer__logo p{
    color: #350303;
}
</style>
<body>
<nav class="navbar">
    <div class="navbar__brand">
        <img src="https://www.butterback.de/fileadmin/butterback_repository/Produktbilder/B0335-00.png" alt="logo" class="navbar__logo-img">
        <span class="navbar__title">Bakery / Cafe</span>
    </div>

    <ul class="navbar__menu">
    <li class="navbar__item"><a href="" class="navbar__link">HOME</a></li>
    <li class="navbar__item"><a href="" class="navbar__link">MENU</a></li>
    <li class="navbar__item"><a href="" class="navbar__link">CONTACT US</a></li>
    <li class="navbar__item"><a href="" class="navbar__link">GALLERY</a></li>
    <li class="navbar__item"><a href="admin.php" class="navbar__link" style="color: #DA9A52; font-weight: bold;">ADMIN</a></li>
</ul>
<button class="btn">Order online</button>
</nav>
<section class="hero">
<div class="hero__content">
    <h1 class="hero__title">
        Fresh Coffee <br> & Pastries, <br> Every Day
    </h1> 
    <p class="hero__description">A cozy neighborhood spot where specialty espresso meets warm flaky croissants. 
            Order ahead, skip the line, and savor the moment.</p>

    <button class="btn">Order online</button>
</div>

<div class="hero__image-wrapper">
    <img src="https://brooklynsbites.com/wp-content/uploads/2024/03/Heart-Pastries-1-1-768x1024.jpg" class="hero__img">
</div>
</section>
 <section class="menu">
    <div class="menu__categories">
        <img src="https://marketplace.canva.com/jKMmI/MAG-rXjKMmI/1/tl/canva-coffee-cup-icon-MAG-rXjKMmI.png" alt="" class="menu__img">
        <h5 class="menu__title">Specially Coffee</h5>
        <p class="menu__description">Partner roasters - 100% Arabica - precise extraction.</p>
    </div>
    <div class="menu__categories">
        <img src="https://cdn-icons-png.flaticon.com/512/4682/4682450.png" alt="" class="menu__img">
        <h5 class="menu__title">Morning Bakery</h5>
        <p class="menu__description">Croissants, danishes, tarts & focacia baked in-house</p>
    </div>
    <div class="menu__categories">
        <img src="https://cdn-icons-png.flaticon.com/512/534/534188.png" alt="" class="menu__img">
        <h5 class="menu__title">All-day Breakfast</h5>
        <p class="menu__description">Stretch your morning - classics serve until closing.</p>
    </div>
    <div class="menu__categories">
        <img src="https://cdn-icons-png.flaticon.com/512/2838/2838912.png" alt="" class="menu__img">
        <h5 class="menu__title">First Pickup</h5>
        <p class="menu__description">Order ahead, be on your way in 15 minutes.</p>
    </div>
    

 </section>
 <section class="highlights">
    <div class="highlights__header">
        <h2 class="highlights__title">Menu Highlights</h2>
        <p class="highlights__description">Full menu available in-store and online</p>

    </div>
<div class="cards">
    <?php foreach($produse as $produs): ?>
        <div class="card">
            <img src="<?php echo $produs['imagine']; ?>" alt="<?php echo $produs['nume']; ?>" class="card__img">
            
            <p class="card__text"><?php echo $produs['nume']; ?></p>
        </div>
    <?php endforeach; ?>
</div>
 </section>
<section class="about">
    <div class="about__image"> <img src="https://i.pinimg.com/webp85/736x/f5/b6/67/f5b667e2372189d7eca0409ffff12d5a.webp" alt="" class="about__img"></div>
    <div>
        <h1 class="about__title">About Our <br> Bakery & Cafe</h1>
        <p class="about__description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea doloribus, officia repellat ipsa, vero minus iusto possimus dicta voluptatum, unde sunt accusamus. Cupiditate corrupti commodi architecto libero pariatur voluptatibus quibusdam!</p>
        <p>&bull; In-house bakery</p>
        <p>&bull; Partner roasters & single-origin beans</p>
        <p>&bull; Warm service and a calm atmosphere</p>
    </div>
 </section>

 <footer class="footer">
    <div class="footer__info">
    <div class="footer__logo">
        <p> <b> Bakery / Cafe</b></p>
        <a href=""><img src="https://www.butterback.de/fileadmin/butterback_repository/Produktbilder/B0335-00.png" alt="" class="footer__img"></a>
        
    </div>
    <div  class="footer__links">
        <a href="page.html">WEEBLY THEMES</a> <br>
        <a href="page.html">PRE-SALE FAQS</a> <br> 
        <a href="page.html">SUBMIT A TICKET</a>
    </div>

    <div  class="footer__links">
        <a href="page.html">WEEBLY THEMES</a> <br>
        <a href="page.html">PRE-SALE FAQS</a>
    
    </div>
    <div  class="footer__links">
        <a href="page.html">WEEBLY THEMES</a> <br>
        <a href="page.html">PRE-SALE FAQS</a> <br>
        <a href="page.html">SUBMIT A TICKET</a>
    </div>
    <div  class="footer__links">
        <a href="page.html">Weebly Themes</a> <br>
        <a href="page.html">Pre-sale FAQS</a> <br>
        <a href="page.html">Order something</a>
    </div>
</div>
<hr>
<div class="footer__icons">
    <img src="" alt="" class="footer_icon">
    <img src="" alt="" class="footer_icon">
    <img src="" alt="" class="footer_icon">
    <img src="" alt="" class="footer_icon">
    <img src="" alt="" class="footer_icon">
</div>
<p>@Copyright. All rights reserved.</p>
 </footer>
</body>
</html>