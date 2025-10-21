<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="assets/css/styles.css" />
    <title>Продуктовый магазин Фасоль</title>
    <style>
        
        .app__container {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
          align-items: center;
          column-gap: 2rem;
          row-gap: 2rem;
          margin-bottom: 3rem;
        }

        .app__img {
          max-width: 100%;
          border-radius: 0.5rem;
          box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .store__map {
          width: 100%;
          height: 300px;
          border-radius: 0.5rem;
          box-shadow: 0 4px 8px rgba(0,0,0,0.1);
          margin-top: 1rem;
        }
    </style>
</head>
<body>

    <a href="#" class="scrolltop" id="scroll-top">
        <i class='bx bx-chevron-up scrolltop__icon'></i>
    </a>

    <header class="l-header" id="header">
        <nav class="nav bd-container">
            <a href="#" class="nav__logo">Фасолька</a>

            <div class="nav__menu" id="nav-menu">
                <ul class="nav__list">
                    <li class="nav__item"><a href="#home" class="nav__link active-link">Главная</a></li>
                    <li class="nav__item"><a href="#about" class="nav__link">О нас</a></li>
                    <li class="nav__item"><a href="#services" class="nav__link">Услуги</a></li>
                    <li class="nav__item"><a href="#menu" class="nav__link">Акции</a></li>
                    <li class="nav__item"><a href="#contact" class="nav__link">Контакты</a></li>

                    <?php if (isset($_SESSION['username'])): ?>
                        <li class="nav__item"><a href="order.php" class="nav__link">Оформить заказ</a></li>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li class="nav__item"><a href="admin.php" class="nav__link">Админ-панель</a></li>
                        <?php endif; ?>
                        <li class="nav__item"><a href="logout.php" class="nav__link">Выход</a></li>
                    <?php else: ?>
                        <li class="nav__item"><a href="login.php" class="nav__link">Вход</a></li>
                        <li class="nav__item"><a href="register.php" class="nav__link">Регистрация</a></li>
                    <?php endif; ?>

                    <li><i class='bx bx-moon change-theme' id="theme-button"></i></li>
                </ul>
            </div>

            <div class="nav__toggle" id="nav-toggle">
                <i class='bx bx-menu'></i>
            </div>
        </nav>
    </header>

    <main class="l-main">

        <section class="home" id="home">
            <div class="home__container bd-container bd-grid">
                <div class="home__data">
                    <h1 class="home__title">Вкусная еда</h1>
                    <h2 class="home__subtitle">Попробуйте лучшую еду <br> этой недели.</h2>
                    <a href="#" class="button">Посмотреть товары по акции</a>
                </div>
                <img src="assets/img/home.png" alt="" class="home__img">
            </div>
        </section>

        <section class="about section bd-container" id="about">
            <div class="about__container bd-grid">
                <div class="about__data">
                    <span class="section-subtitle about__initial">О нас</span>
                    <h2 class="section-title about__initial">Мы предлагаем самые <br /> качественные продукты</h2>
                    <p class="about__description">
                        Магазин "Фасолька" – это ваш надежный партнер в выборе качественных и вкусных продуктов! Мы гордимся тем, что предоставляем нашим клиентам только лучшие продукты, отобранные с любовью и заботой. Наш ассортимент включает свежие овощи и фрукты, мясные и молочные изделия, а также разнообразные товары для домашнего приготовления. Каждый продукт проходит строгий контроль качества, чтобы вы могли наслаждаться истинным вкусом и пользой.

                        Наша команда опытных сотрудников всегда готова помочь вам с выбором и поделиться советами по подготовке вкусных блюд из наших продуктов. Мы создаем атмосферу дружелюбия и уюта, где каждый покупатель чувствует себя важным и ценным. 

                        Посетите наш магазин, и вы найдете не только широкий выбор продуктов, но и регулярные скидки и акции, позволяющие вам покупать лучшее по доступной цене. У нас есть всё, что нужно для того, чтобы ваш стол был всегда полон свежести и разнообразия. Мы работаем для вашего удобства ежедневно, стремясь сделать каждую вашу покупку максимально приятной и выгодной. Откройте мир качественных продуктов вместе с "Фасолька"!
                    </p>
                    <a href="#" class="button">Узнать больше</a>
                </div>
                <img src="assets/img/about.jpg" alt="" class="about__img">
            </div>
        </section>

        <section class="services section bd-container" id="services">
            <span class="section-subtitle">Мы предлагаем</span>
            <h2 class="section-title">Наши потрясающие услуги</h2>

            <div class="services__container bd-grid">
                <div class="services__content">
                    <svg class="services__img" xmlns="http://www.w3.org/2000/svg"></svg>
                    <h3 class="services__title">Свежая еда</h3>
                    <p class="services__description">Мы следим за качеством и свежестью наших продуктов и не можем себе позволить вас огорчить.</p>
                </div>

                <div class="services__content">
                    <svg class="services__img" xmlns="http://www.w3.org/2000/svg"></svg>
                    <h3 class="services__title">Качественнная еда</h3>
                    <p class="services__description">Наши продукты привозят от проверенных временем компаний, а овощи и фрукты прямиком из соседних ферм.</p>
                </div>

                <div class="services__content">
                    <svg class="services__img" xmlns="http://www.w3.org/2000/svg"></svg>
                    <h3 class="services__title">Доставка</h3>
                    <p class="services__description">Мы предлагаем нашим клиентам доставку продуктов на дом внутри села.</p>
                </div>
            </div>
        </section>

        <section class="menu section bd-container" id="menu">
            <span class="section-subtitle">Специальное</span>
            <h2 class="section-title">Акции недели</h2>

            <div class="menu__container bd-grid">
                <div class="menu__content">
                    <img src="assets/img/plate1.png" alt="" class="menu__img">
                    <h3 class="menu__name">Картофель</h3>
                    <span class="menu__detail">Вкусное предложение</span>
                    <span class="menu__preci">$22.00</span>
                    <a href="#" class="button menu__button"><i class='bx bx-cart-alt'></i></a>
                </div>

                <div class="menu__content">
                    <img src="assets/img/plate2.png" alt="" class="menu__img">
                    <h3 class="menu__name">Помидоры</h3>
                    <span class="menu__detail">Вкусное предложение</span>
                    <span class="menu__preci">$12.00</span>
                    <a href="#" class="button menu__button"><i class='bx bx-cart-alt'></i></a>
                </div>

                <div class="menu__content">
                    <img src="assets/img/plate3.png" alt="" class="menu__img">
                    <h3 class="menu__name">Огурцы</h3>
                    <span class="menu__detail">Вкусное предложение</span>
                    <span class="menu__preci">$9.50</span>
                    <a href="#" class="button menu__button"><i class='bx bx-cart-alt'></i></a>
                </div>
            </div>

            <div class="menu__container bd-grid">
                <div class="menu__content">
                    <img src="assets/img/plate1.png" alt="" class="menu__img">
                    <h3 class="menu__name">Картофель мытый</h3>
                    <span class="menu__detail">Вкусное предложение</span>
                    <span class="menu__preci">$22.00</span>
                    <a href="#" class="button menu__button"><i class='bx bx-cart-alt'></i></a>
                </div>

                <div class="menu__content">
                    <img src="assets/img/plate2.png" alt="" class="menu__img">
                    <h3 class="menu__name">Помидоры мытые</h3>
                    <span class="menu__detail">Вкусное предложение</span>
                    <span class="menu__preci">$12.00</span>
                    <a href="#" class="button menu__button"><i class='bx bx-cart-alt'></i></a>
                </div>

                <div class="menu__content">
                    <img src="assets/img/plate3.png" alt="" class="menu__img">
                    <h3 class="menu__name">Огурцы мытые</h3>
                    <span class="menu__detail">Вкусное предложение</span>
                    <span class="menu__preci">$9.50</span>
                    <a href="#" class="button menu__button"><i class='bx bx-cart-alt'></i></a>
                </div>
            </div>
        </section>

        <section class="app section bd-container" id="app">
            <div class="app__container bd-grid">
                <div class="app__data">
                    <span class="section-subtitle app__initial">Магазин</span>
                    <h2 class="section-title app__initial">Магазин рядом с тобой</h2>
                    <p class="app__description">
                        Магазин "Фасолька" – это ваш надежный партнер в выборе качественных и вкусных продуктов! Мы гордимся тем, что предоставляем нашим клиентам только лучшие продукты, отобранные с любовью и заботой.
                    </p>

                    
                    <iframe
                        src="https://yandex.ru/map-widget/v1/?um=constructor%3A9faac3900f61256b78d30c837460f2f1dc83473ba34506ff70abbe1a932578ff&amp;source=constructor"
                        frameborder="0"
                        class="store__map"
                        allowfullscreen>
                    </iframe>

                
                </div>
                <img src="assets/img/app.png" alt="" class="app__img">
            </div>
        </section>

        <section class="contact section bd-container" id="contact">
            <span class="section-subtitle">Свяжитесь с нами</span>
            <h2 class="section-title">Контакты</h2>

        
        </section>

    </main>

    <footer class="footer section bd-container">
        <div class="footer__container bd-grid">
            <div class="footer__content">
                <h3 class="footer__title">О магазине</h3>
                <p class="footer__description">Наш магазин – это место, где качество и свежесть продуктов сочетаются с отличным сервисом. Мы стремимся радовать наших клиентов лучшими товарами и доступными ценами.</p>
            </div>
            <div class="footer__content">
                <h3 class="footer__title">Категории</h3>
                <ul>
                    <li><a href="#menu" class="footer__link">Акции</a></li>
                    <li><a href="#services" class="footer__link">Услуги</a></li>
                    <li><a href="#about" class="footer__link">О нас</a></li>
                    <li><a href="#contact" class="footer__link">Контакты</a></li>
                </ul>
            </div>
            <div class="footer__content">
                <h3 class="footer__title">Связаться</h3>
                <ul>
                    <li>Телефон: +7 (900) 123-45-67</li>
                    <li>Email: info@fasolka.ru</li>
                    <li>Адрес: Село Фасольное, ул. Примерная, д. 1</li>
                </ul>
            </div>
        </div>
        <p class="footer__copy">&#169; 2025 Фасолька. Все права защищены.</p>
    </footer>

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
