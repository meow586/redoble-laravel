<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>La Luna Cocina</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="../../../landing-page/assets/img/logo.png" rel="icon">
  <link href="../../../landing-page/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../../landing-page/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../../landing-page/assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Restaurantly
  * Template URL: https://bootstrapmade.com/restaurantly-restaurant-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header fixed-top">

    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">lalunacocina@gmail.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+9367898051</span></i>
        </div>
        
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-cente">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <!-- <img src="../../../landing-page/assets/img/logo.png" alt=""> -->
          <h1 class="sitename">La Luna Sangre </h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#hero" class="active">Dashboard<br></a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#menu">Menu</a></li>
            <li><a href="#specials">Specials</a></li>
            <li><a href="#events">Events</a></li>
            <li><a href="#chefs">Chefs</a></li>
            <li><a href="#gallery">Gallery</a></li>
        
            </li>
            <li><a href="#contact">Contact</a></li>
             <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
             <form action="{{route('logout')}}" id="logout-form" method="POST">@csrf</form>
            </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-book-a-table d-none d-xl-block" href="#book-a-table">Reserve a Table</a>
        

      </div>

    </div>

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="../../../landing-page/assets/img/hero-bg.jpg" alt="" data-aos="fade-in">

      <div class="container">
        <div class="row">
          <div class="col-lg-8 d-flex flex-column align-items-center align-items-lg-start">
            <h2 data-aos="fade-up" data-aos-delay="100">Welcome to <span>La Luna Cocina</span></h2>
            <p data-aos="fade-up" data-aos-delay="200">At La Luna Cocina, we believe food is best enjoyed under the soft glow of the moon surrounded by friends, family, and laughter. Our cozy, elegant restaurant brings together timeless recipes, locally sourced ingredients, and a touch of celestial charm.</p>
            <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
              <a href="#menu" class="cta-btn">Our Menu</a>
              <a href="#book-a-table" class="cta-btn">Reserve a Table</a>
            </div>
          </div>
          
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
<section id="about" class="about section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">
      <div class="col-lg-6 order-1 order-lg-2">
        <img src="../../../landing-page/assets/img/about.jpg" class="img-fluid about-img" alt="Our cozy dining area at La Luna Cocina">
      </div>
      <div class="col-lg-6 order-2 order-lg-1 content">
        <h3>Welcome to La Luna Cocina</h3>
        <p class="fst-italic">
          Where every meal is kissed by moonlight. Gather with us for warm, hearty dishes and unforgettable moments.
        </p>
        <ul>
          <li><i class="bi bi-check2-all"></i> <span>Fresh, locally sourced ingredients in every dish.</span></li>
          <li><i class="bi bi-check2-all"></i> <span>Cozy, elegant atmosphere perfect for any occasion.</span></li>
          <li><i class="bi bi-check2-all"></i> <span>Seasonal menus inspired by rustic flavors and family recipes.</span></li>
        </ul>
        <p>
          At La Luna Cocina, we believe food should nourish the soul and bring people together. Join us under the soft glow of the moon for a dining experience you’ll cherish.
        </p>
      </div>
    </div>

  </div>

</section><!-- /About Section -->


    <!-- Why Us Section -->
<section id="why-us" class="why-us section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>WHY US</h2>
    <p>Why Choose Our Restaurant</p>
  </div><!-- End Section Title -->

  <div class="container">

    <div class="row gy-4">

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card-item">
          <span>01</span>
          <h4><a href="#" class="stretched-link">Fresh Local Ingredients</a></h4>
          <p>We believe great food starts with the finest, locally sourced ingredients fresh, seasonal, and full of flavor.</p>
        </div>
      </div><!-- Card Item -->

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card-item">
          <span>02</span>
          <h4><a href="#" class="stretched-link">Cozy & Elegant Atmosphere</a></h4>
          <p>Dine under soft lighting with warm décor that makes every meal feel special whether it’s date night or family time.</p>
        </div>
      </div><!-- Card Item -->

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card-item">
          <span>03</span>
          <h4><a href="#" class="stretched-link">Heartfelt Hospitality</a></h4>
          <p>Our friendly team welcomes you like family, making sure your dining experience is memorable, comfortable, and delicious.</p>
        </div>
      </div><!-- Card Item -->

    </div>

  </div>

</section><!-- /Why Us Section -->


    <!-- Menu Section -->
    <section id="menu" class="menu section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Menu</h2>
        <p>Check Our Tasty Menu</p>
      </div><!-- End Section Title -->

      <div class="container isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-12 d-flex justify-content-center">
            <ul class="menu-filters isotope-filters">
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-starters">Starters</li>
              <li data-filter=".filter-salads">Salads</li>
              <li data-filter=".filter-specialty">Specialty</li>
            </ul>
          </div>
        </div><!-- Menu Filters -->

        <div class="row isotope-container" data-aos="fade-up" data-aos-delay="200">

          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/menu/S1.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a> Heirloom Tomato Bruschetta </a><span>₱250</span>
            </div>
            <div class="menu-ingredients">
             Toasted baguette with sweet heirloom tomatoes, fresh basil, and balsamic glaze.
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/menu/S1.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a> Beet Carpaccio with Goat Cheese </a><span> ₱320</span>
            </div>
            <div class="menu-ingredients">
            Thin-sliced roasted beets, microgreens, walnuts, and local chèvre.
            </div>
          </div>
          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/menu/S2.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a> Local Cheese & Honey Board </a><span> ₱320</span>
            </div>
            <div class="menu-ingredients">
             Artisan cheeses, seasonal fruits, nuts, and wildflower honey.
            </div>
          </div>

          <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/menu/grillled.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Grilled Herb Pork Chop  </a><span> ₱720</span>
            </div>
            <div class="menu-ingredients">
              Thick-cut local pork chop marinated in rosemary and garlic, grilled to juicy perfection. Served with roasted baby potatoes and a cider mustard sauce.
            <br>Why it’s special: Simple, hearty, and showcases local pork a comforting crowd pleaser.
  
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/menu/S3.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Seasonal Veggie Fritters</a><span>₱280</span>
            </div>
            <div class="menu-ingredients">
              Crispy fritters made with local garden vegetables and herbed yogurt dip.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-salads">
            <img src="../../../landing-page/assets/img/menu/caesar salad.webp" class="menu-img" alt="">
            <div class="menu-content">
              <a>Classic Caesar Salad</a><span>₱320</span>
            </div>
            <div class="menu-ingredients">
              Crisp romaine lettuce, house-made Caesar dressing, parmesan shavings, and garlic croutons.

            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/menu/herb.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Herb-Crusted Roast Chicken</a><span>₱680</span>
            </div>
            <div class="menu-ingredients">
              Free range chicken marinated in garden herbs, roasted to golden perfection, served with garlic mashed potatoes and sautéed seasonal veggies.
             <br> Why it’s special: Comfort food done right simple, rustic, and full of local flavors.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/menu/S4.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Herb Stuffed Mushrooms</a><span>₱260</span>
            </div>
            <div class="menu-ingredients">
             Locally grown mushrooms filled with garlic herb cheese and breadcrumbs.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-salads">
            <img src="../../../landing-page/assets/img/menu/garden salad.webp" class="menu-img" alt="">
            <div class="menu-content">
              <a>Garden Salad</a><span>₱320</span>
            </div>
            <div class="menu-ingredients">
              A classic. Crisp baby greens, cherry tomatoes, cucumber, radish, shredded carrots, and your house herb vinaigrette all from local farms.
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-salads">
            <img src="../../../landing-page/assets/img/menu/spinach and strawberry salad.webp" class="menu-img" alt="">
            <div class="menu-content">
              <a>Spinach & Strawberry Salad</a><span>₱350</span>
            </div>
            <div class="menu-ingredients">
Tender baby spinach, sweet local strawberries, creamy goat cheese, candied walnuts, and a touch of balsamic glaze.
            </div>
          </div><!-- Menu Item -->

                    <div class="col-lg-6 menu-item isotope-item filter-salads">
            <img src="../../../landing-page/assets/img/menu/watermelon-salad.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Watermelon & Feta Salad</a><span>₱350</span>
            </div>
            <div class="menu-ingredients">
             Juicy watermelon cubes, crumbly local feta, fresh mint, baby arugula, and balsamic glaze drizzle.


            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-salads">
            <img src="../../../landing-page/assets/img/menu/heirloom tomato salad.webp" class="menu-img" alt="">
            <div class="menu-content">
              <a>Heirloom Tomato salad</a><span>₱320</span>
            </div>
            <div class="menu-ingredients">
              Ripe heirloom tomatoes, fresh mozzarella, basil leaves, local olive oil, and a drizzle of balsamic reduction.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/menu/lamb.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Slow-Cooked Lamb Shank </a><span> ₱980</span>
            </div>
            <div class="menu-ingredients">
             Tender lamb shank braised with garlic, herbs, and local red wine, served on creamy mashed potatoes.
            <br>   Why it’s special: Deep, rich flavor a true signature for special dinners.
            </div>
            </div><!-- Menu Item -->
                      <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/menu/prosciutto-and-fig-flatbread_06.webp" class="menu-img" alt="">
            <div class="menu-content">
              <a>Rustic Fig & Prosciutto Flatbread</a><span>  ₱460</span>
            </div>
            <div class="menu-ingredients">
            Thin crispy flatbread topped with sweet figs, local prosciutto, goat cheese, and arugula.
          <br>  Why it’s special: A beautiful balance of sweet and savory  perfect for sharing.


            </div>
             </div><!-- Menu Item -->
                      <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/menu/seafoood.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Seafood Paella with Local Prawns</a><span>  ₱890</span>
            </div>
            <div class="menu-ingredients">
            Saffron-infused rice loaded with local prawns, mussels, and squid, garnished with roasted bell peppers and fresh lemon.
           <br>Why it’s special: Beautiful for sharing hearty, festive, and locally inspired.

            </div>
          </div><!-- Menu Item -->

        </div><!-- Menu Container -->

      </div>

    </section><!-- /Menu Section -->

    
    <!-- Menu Section -->
    <section id="menu" class="menu section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Menu</h2>
        <p>Check Our Menu Drinks</p>
      </div><!-- End Section Title -->

      <div class="container isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-12 d-flex justify-content-center">
            <ul class="menu-filters isotope-filters">
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-starters">Cocktails</li>
              <li data-filter=".filter-salads">Wines</li>
              <li data-filter=".filter-specialty">Non-Alcoholic</li>
            </ul>
          </div>
        </div><!-- Menu Filters -->

        <div class="row isotope-container" data-aos="fade-up" data-aos-delay="200">

          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/Smoked-Old-Fashioned.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Smoked Old Fashioned</a><span> ₱650</span>
            </div>
            <div class="menu-ingredients">
              Aged bourbon, brown sugar, bitters, smoked tableside under a glass cloche.Pairs beautifully with the Wagyu Striploin.
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/Lemongrass Gin Fizz 2.jpeg" class="menu-img" alt="">
            <div class="menu-content">
              <a> Lemongrass Gin Fizz  </a><span> ₱480</span>
            </div>
            <div class="menu-ingredients">
            Premium gin, house-made lemongrass syrup, fresh lime juice, topped with soda.Bright and refreshing, perfect with seafood. 
            </div>
          </div>
          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/mango chili margarita.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Mango Chili Margarita </a><span>₱520</span>
            </div>
            <div class="menu-ingredients">
             Tequila, fresh mango purée, triple sec, chili salt rim.A local twist vibrant and playful.
            </div>
          </div>

          <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/Virgin Lychee Mojito.webp" class="menu-img" alt="">
            <div class="menu-content">
              <a>Virgin Lychee Mojito </a><span>₱370</span>
            </div>
            <div class="menu-ingredients">
              Lychee purée, fresh lime, muddled mint, and soda.Delicately sweet with an Asian twist, excellent for balancing rich or spicy dishes.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-starters">
            <img src="../../../landing-page/assets/img/French 75 Royale.webp" class="menu-img" alt="">
            <div class="menu-content">
              <a>French 75 Royale </a><span> ₱550</span>
            </div>
            <div class="menu-ingredients">
               Gin, fresh lemon juice, sugar, topped with sparkling wine.Light and bubbly great with oysters.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-salads">
            <img src="../../../landing-page/assets/img/Cabernet Sauvignon (Napa Valley)2.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a> Cabernet Sauvignon (Napa Valley)</a><span>₱1,600 per glass | ₱8,200 per bottle</span>
            </div>
            <div class="menu-ingredients">
               bold and structured, excellent with Wagyu.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/sunset cooler.png" class="menu-img" alt="">
            <div class="menu-content">
              <a>Tropical Sunset Cooler</a><span>₱380</span>
            </div>
            <div class="menu-ingredients">
             Pineapple, mango, and passionfruit juice layered over crushed ice, topped with soda and fresh mint.A tropical vibe that feels like a mini-vacation in a glass.
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-salads">
            <img src="../../../landing-page/assets/img/Sauvignon Blanc (New Zealand).jpeg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Sauvignon Blanc (New Zealand) </a><span>₱1,200 per glass | ₱5,800 per bottle</span>
            </div>
            <div class="menu-ingredients">
               bright citrus notes, pairs well with lobster and oysters. 
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-salads">
            <img src="../../../landing-page/assets/img/Pinot Noir (Oregon) 2.png" class="menu-img" alt="">
            <div class="menu-content">
              <a>Pinot Noir (Oregon)</a><span>₱1,400 per glass | ₱6,800 per bottle</span>
            </div>
            <div class="menu-ingredients">
             light-bodied, silky tannins, complements duck confit.
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/Rose Lemonade Sparkler.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a>Rose Lemonade Sparkler </a><span>₱380</span>
            </div>
            <div class="menu-ingredients">
            Fresh lemonade infused with rose water, topped with soda and edible rose petals.Elegant and aromatic perfect for romantic dinners or celebrations
            </div>
            </div><!-- Menu Item -->
                      <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/Berry Ginger Refresher.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a> Berry Ginger Refresher </a><span>  ₱380</span>
            </div>
            <div class="menu-ingredients">
            Mixed berries, fresh ginger syrup, and lemon, shaken and topped with soda.Fruity with a subtle zing, refreshing and beautiful with desserts.
            </div>
             </div><!-- Menu Item -->
                      <div class="col-lg-6 menu-item isotope-item filter-specialty">
            <img src="../../../landing-page/assets/img/Cucumber Mint Spritz.jpg" class="menu-img" alt="">
            <div class="menu-content">
              <a> Cucumber Mint Spritz</a><span> ₱350</span>
            </div>
            <div class="menu-ingredients">
            Fresh cucumber juice, muddled mint leaves, elderflower syrup, and soda water.Light, crisp, and palate-cleansing perfect with seafood or salads.
            </div>
          </div><!-- Menu Item -->

        </div><!-- Menu Container -->

      </div>

    </section><!-- /Menu Section -->

    <!-- Specials Section -->
    <section id="specials" class="specials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Chef’s Specials</h2>
        <p>Check Our Chef’s Specials</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-3">
            <ul class="nav nav-tabs flex-column">
              <li class="nav-item">
                <a class="nav-link active show" data-bs-toggle="tab" href="#specials-tab-1">Surf & Turf Plate</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-2">Smoked Wagyu Striploin</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-3">Black Cod Miso</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-4"> Octopus Carpaccio with Citrus Vinaigrette </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-5">Butter Poached Lobster</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-9 mt-4 mt-lg-0">
            <div class="tab-content">
              <div class="tab-pane active show" id="specials-tab-1">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Surf & Turf Plate</h3>
                    <p class="fst-italic"> Grilled tender beef medallions paired with garlic butter prawns, served with seasonal sautéed veggies and rosemary potatoes.</p>
                    <p>Why it’s special: A little indulgent ideal for date nights and celebrations.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/special 1 surf turf 12.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-2">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Smoked Wagyu Striploin</h3>
                    <p class="fst-italic">12-hour smoked A5 Wagyu striploin, carved tableside. Served with truffle mashed potatoes and bourbon-peppercorn sauce.</p>
                <p>Why it’s special: Premium A5 Wagyu is prized for its marbling and tenderness. The smoking process adds depth and drama, while tableside carving elevates the dining experience.</p>
              </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/wagyu-ribeye-steak- special 3.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-3">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Black Cod Miso</h3>
                    <p class="fst-italic">Black cod fillet marinated in miso, oven baked, served with sautéed baby bok choy and jasmine rice.
                      <p>Why it’s special: Inspired by Nobu style flavors buttery, melt in your mouth fish with subtle umami.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/Black Cod Miso.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-4">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Octopus Carpaccio with Citrus Vinaigrette</h3>
                    <p class="fst-italic">Thinly sliced octopus, micro herbs, and pink grapefruit segments, drizzled with citrus vinaigrette.
                    <p>Why it’s special: Light, refreshing, and visually stunning ideal for warm nights.</p>
                    
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/Octopus Carpaccio with Citrus Vinaigrette.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-5">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Butter Poached Lobster</h3>
                    <p class="fst-italic">French style duck leg confit, crisped to perfection and balanced with a sweet-sour mango glaze.</p>
                <p>Why it’s special: Combines French tradition with a Filipino twist. The mango gastrique offers tropical acidity to cut through the richness of the duck.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/poached-lobster-1 special 2.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Specials Section -->

    <!-- Events Section -->
    <section id="events" class="events section">

      <img class="slider-bg" src="../../../landing-page/assets/img/events-bg.jpg" alt="" data-aos="fade-in">

      <div class="container">

        <div class="swiper init-swiper" data-aos="fade-up" data-aos-delay="100">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/birthday (2).jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Birthday Parties</h3>
                  <div class="price">
                    <p><span>₱10,500</span></p>
                  </div>
                  <p class="fst-italic">
                    Celebrate your birthday in style with a personalized dining experience.
                  </p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span>Custom menu designed by our chef.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Decor and setup included.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Complimentary birthday cake.</span></li>
                  </ul>
                  <p>
                   Let us take care of every detail so you can enjoy your special day.
                  </p>
                </div>
              </div>
            </div><!-- End Slider item -->

            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/private.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Private Parties</h3>
                  <div class="price">
                    <p><span>₱15,000</span></p>
                  </div>
                  <p class="fst-italic">
                    Host an exclusive gathering for family, friends, or colleagues.
                  </p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span>Private room with dedicated staff.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Flexible dining and bar options.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Customizable themes and decor.</span></li>
                  </ul>
                  <p>
                   We handle the details so you can relax and enjoy the company.
                  </p>
                </div>
              </div>
            </div><!-- End Slider item -->

            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/costum.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Custom Parties</h3>
                  <div class="price">
                    <p><span>₱8,500</span></p>
                  </div>
                  <p class="fst-italic">
                    From themed parties to intimate gatherings, we make your vision come alive.
                  </p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span>Fully customizable packages.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Personal event planner support.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Flexible menu and bar options.</span></li>
                  </ul>
                  <p>
                               No idea is too big or too small your perfect party awaits!

                  </p>
                </div>
              </div>
            </div><!-- End Slider item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Events Section -->

    <!-- Book A Table Section -->
    <section id="book-a-table" class="book-a-table section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>RESERVATION</h2>
        <p>Book a Table</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <form action="forms/book-a-table.php" method="post" role="form" class="php-email-form">
          <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
              <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="text" class="form-control" name="phone" id="phone" placeholder="Your Phone" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="date" name="date" class="form-control" id="date" placeholder="Date" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="time" class="form-control" name="time" id="time" placeholder="Time" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="number" class="form-control" name="people" id="people" placeholder="# of people" required="">
            </div>
          </div>

          <div class="form-group mt-3">
            <textarea class="form-control" name="message" rows="5" placeholder="Message"></textarea>
          </div>

          <div class="text-center mt-3">
            <div class="loading">Loading</div>
            <div class="sent-message">Your booking request was sent. We will call back or send an Email to confirm your reservation. Thank you!</div>
            <button type="submit">Book a Table</button>
          </div>
        </form><!-- End Reservation Form -->

      </div>

    </section><!-- /Book A Table Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Testimonials</h2>
        <p>What they're saying about us</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper" data-speed="600" data-delay="5000" data-breakpoints="{ &quot;320&quot;: { &quot;slidesPerView&quot;: 1, &quot;spaceBetween&quot;: 40 }, &quot;1200&quot;: { &quot;slidesPerView&quot;: 3, &quot;spaceBetween&quot;: 40 } }">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 40
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 20
                }
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item" "="">
            <p>
              <i class=" bi bi-quote quote-icon-left"></i>
                <span>The ambiance was absolutely breathtaking and the chef’s tasting menu blew us away. Every bite was exquisite worth every peso for our anniversary!
              <i class="bi bi-quote quote-icon-right"></i></span>
                <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="../../../landing-page/assets/img/testimonials/resaba.png" class="testimonial-img" alt="">
                <h3>Niel Resaba</h3>
                <h4>Marketing Director</h4>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span> We booked a private dinner for our company’s milestone celebration. Exceptional service, flawless presentation, and the food was unforgettable. Highly recommended!</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="../../../landing-page/assets/img/testimonials/Marc.png" class="testimonial-img" alt="">
                <h3>Marc Ray Genilla</h3>
                <h4>Entrepreneur</h4>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span> Absolutely the best dining experience in the city. The sommelier’s wine pairing was spot on and the Surf & Turf was melt in your mouth perfect.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="../../../landing-page/assets/img/testimonials/ritsxxzzxxx.png" class="testimonial-img" alt="">
                <h3>Ritz Mariano</h3>
                <h4>Food Blogger</h4>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span> The staff made my parents’ golden wedding anniversary so special. The custom cake and decor were stunning. Thank you for making it unforgettable!</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="../../../landing-page/assets/img/testimonials/Chrys.jpg" class="testimonial-img" alt="">
                <h3>Chrysler Duazo</h3>
                <h4>Event Planner</h4>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span> From the handcrafted cocktails to the signature mains, every detail was 5 star quality. Can’t wait to come back for our next celebration!</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="../../../landing-page/assets/img/testimonials/Robic.jpg" class="testimonial-img" alt="">
                <h3>Robic Revira</h3>
                <h4>Architect</h4>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Gallery Section -->
    <section id="gallery" class="gallery section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Gallery</h2>
        <p>Some photos from Our Restaurant</p>
      </div><!-- End Section Title -->

      <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-0">

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery1.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery1.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery2.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery2.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery3.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery3.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/galerry4.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/galerry4.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery5.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery5.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery6.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery6.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery7.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery7.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery8.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery8.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

        </div>

      </div>

    </section><!-- /Gallery Section -->

    <!-- Chefs Section -->
    <section id="chefs" class="chefs section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Meet Our Culinary Team</h2>
        <p>Crafting Exceptional Dining Experiences</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <img src="../../../landing-page/assets/img/chefs/maria triksi.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>James Karl</h4>
                  <span>Master Chef</span>
                </div>
                <div class="social">
                  <a href="https://www.facebook.com/jameskarl.pataganao.9" ><i class="bi bi-facebook" ></i></a>

                  <a href="https://www.instagram.com/james_karl_pataganao"><i class="bi bi-instagram"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <img src="../../../landing-page/assets/img/chefs/Trixie.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>Trixie Tinapao</h4>
                  <span>Seafood Specialist</span>
                </div>
                <div class="social">
                  <a href="https://www.facebook.com/trixie.tinapao"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/trixielendio"><i class="bi bi-instagram"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <img src="../../../landing-page/assets/img/chefs/Ma. Luna.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>Ma. luna Redoble</h4>
                  <span>Cook</span>
                </div>
                <div class="social">
                  <a href="https://www.facebook.com/luna.291778"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/luna_redoble/"><i class="bi bi-instagram"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->
        </div>
      </div>
    </section><!-- /Chefs Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Contact Us</p>
      </div><!-- End Section Title -->
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Location</h3>
                <p>San fernando Cebu City</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Open Hours</h3>
                <p>Monday-Saturday:<br>11:00 AM - 10:00 PM</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p+9367898051</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>lalunacocina@gmail.com</p>
              </div>
            </div><!-- End Info Item -->

          </div>

          <div class="col-lg-8">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div>
                  <button type="submit">Send Message</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">La Luna Cocina</span>
          </a>
          <div class="footer-contact pt-3">
            <p>San Fernando</p>
            <p>Cebu City</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+9367898051</span></p>
            <p><strong>Email:</strong> <span>lalunacocina@gmail.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Signature Experiences</h4>
          <ul>
            <li><a href="#">Chef’s Table</a></li>
            <li><a href="#">Wine Pairings</a></li>
            <li><a href="#">Tasting Events</a></li>
            <li><a href="#">Reservations</a></li>
            <li><a href="#">Gift Cards</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Join Our Newsletter</h4>
          <p>Be the first to know about exclusive menus, special events, and seasonal offers.</p>
          <form action="forms/newsletter.php" method="post" class="php-email-form">
            <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">Your subscription request has been sent. Thank you!</div>
          </form>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">La Luna Cocina</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">MLPR</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="../../../landing-page/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../../landing-page/assets/vendor/php-email-form/validate.js"></script>
  <script src="../../../landing-page/assets/vendor/aos/aos.js"></script>
  <script src="../../../landing-page/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../../../landing-page/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="../../../landing-page/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="../../../landing-page/assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="../../../landing-page/assets/js/main.js"></script>

</body>

</html>