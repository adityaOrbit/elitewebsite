<?php
// Shared page top: <head>, top bar, mobile menu, main menu.
// Each page sets $page (title, description, ...) before including this file.
// Text values are HTML, so they may contain entities such as &deg; and &ndash;.
require_once __DIR__ . '/config.php';

$slug = page_slug();
$url  = SITE_URL . ($slug === 'index' ? '/' : '/' . $slug);
$page += ['description' => '', 'keywords' => '', 'image' => '', 'head' => ''];
$page += [
    'og_title'            => $page['title'],
    'og_description'      => $page['description'],
    'twitter_title'       => $page['title'],
    'twitter_description' => $page['description'],
    'twitter_image'       => $page['image'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php if (NOINDEX): ?>
<meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title><?= $page['title'] ?></title>
<meta name="description" content="<?= $page['description'] ?>">
<?php if ($page['keywords'] !== ''): ?>
<meta name="keywords" content="<?= $page['keywords'] ?>">
<?php endif; ?>
<meta property="og:title" content="<?= $page['og_title'] ?>">
<meta property="og:description" content="<?= $page['og_description'] ?>">
<meta property="twitter:title" content="<?= $page['twitter_title'] ?>">
<meta property="twitter:description" content="<?= $page['twitter_description'] ?>">
<?php if ($page['twitter_image'] !== ''): ?>
<meta name="twitter:image" content="<?= $page['twitter_image'] ?>">
<?php endif; ?>
<?php if ($page['image'] !== ''): ?>
<meta property="og:image" content="<?= $page['image'] ?>">
<?php endif; ?>
<?php if (isset($page['og_type'])): ?>
<meta property="og:type" content="<?= $page['og_type'] ?>">
<?php endif; ?>
<?php if (isset($page['twitter_card'])): ?>
<meta property="twitter:card" content="<?= $page['twitter_card'] ?>">
<?php endif; ?>
<meta property="og:url" content="<?= $url ?>">
<link rel="canonical" href="<?= $url ?>">
<link rel="alternate" hreflang="en" href="<?= $url ?>">
<meta property="og:image:type" content="image/webp">
<link
    href="https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.1/css/all.css">
<?= versioned('<link rel="stylesheet" href="assets/css/libraries.css">
<link rel="stylesheet" href="assets/css/style.css">') ?>

<link rel="icon" href="assets/images/favicon/favicon.png" sizes="72x72">
<?= versioned($page['head']) ?>
<?= versioned('<link rel="stylesheet" type="text/css" href="tipuesearch.css">
<link rel="stylesheet" type="text/css" href="assets/css/customstyle.css">
<link rel="stylesheet" type="text/css" href="assets/css/mobilemenu.css">') ?>

<style>
    .mobile-search input {

        flex: 1;

        min-width: 0;

                border: 1px #ececec solid!important;

        outline: none;

        padding: 0 14px;

        font-size: 13px;

        color: #333;
    }
</style>
<style> 
 @media only screen and (max-width: 768px) {
    .header-topbar {
        background: #f8f9fa;
        display: none !important;
    } 
 }
   @media (max-width: 991px) {
    .sticky-navbar:after {
        display: none !important;
        content: none !important;
    }
}

</style>
</head>

<body> 

<div class="wrapper">

<div class="preloader">
    <div class="loading">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>


    <!-- =========================
        Header
    =========================== -->
    <header class="header header-layout1">
      <div class="header-topbar">
        <div class="container-fluid">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="d-flex align-items-center justify-content-between">
                <ul class="contact-list d-flex flex-wrap align-items-center list-unstyled mt-20 mb-0">
                  <!--  <li class="miniPopup-language-area">
                    <button class="miniPopup-language-trigger" type="button">Change language</button>
                    <ul class="miniPopup miniPopup-language list-unstyled">
                      <li>
                        <button>
                          <img src="assets/images/flags/en.png" alt="en">
                          <span>English</span>
                        </button>
                      </li>
                      <li>
                        <button>
                          <img src="assets/images/flags/gr.png" alt="en">
                          <span>Germany</span>
                        </button>
                      </li>
                    </ul> 
                  </li> -->
                  <li>
                    <i class="icon-phone"></i><a href="tel:+441858469834"> +44(0)1858 469834</a>
                  </li>
                  <li>
                    <i class="icon-location"></i><a href="https://maps.app.goo.gl/Ket2kU7F867GzEmA6" target="_blank"> Market Harborough, UK</a>
                  </li>
                  <li>
                    <i class="icon-clock"></i><a href="contactus"> Mon - Fri: 8:30 am - 5:00 pm</a>
                  </li>
                </ul><!-- /.contact-list -->
                <div class="d-flex mt-10">
                  <ul class="social-icons list-unstyled  mb-0 mr-30">
                    <li><a href="https://www.facebook.com/elitethermalsystems" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="https://www.linkedin.com/company/elitethermalsystems" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                    <!-- YouTube hidden: this address is not found. Put the right one in and uncomment. <li><a href="https://www.youtube.com/@elitefurnaces" target="_blank"><i class="fab fa-youtube"></i></a></li> -->
                   
                  </ul><!-- /.social-icons -->
                 
                
<div>
    <a class="pull-right time">

        <form class="header-topbar-search site-search-form"
              action="https://elitefurnaces.com/search"
              method="get">

            <div style="float:left">
                <input type="text"
                       name="q"
                       class="form-control site-search-input"
                       id="tipue_search_input"
                       placeholder="Search..."
                       autocomplete="off"
                       required>
            </div>

            <div style="float:left; margin-left:13px; margin-top:3px;">

                <button type="submit"
                        id="tipue_search_button"
                        class="site-search-button"
                        aria-label="Search">

                    <i class="fas fa-search"></i>

                </button>

            </div>

        </form>

    </a>
</div>


                 <!-- <form class="header-topbar-search">
                    <input type="text" class="form-control" placeholder="Type Search Words">
                    <button class="header-topbar-search-btn"><i class="fa fa-search"></i></button>
                  </form> -->
                </div>
              </div>
            </div><!-- /.col-12 -->
          </div><!-- /.row -->
        </div><!-- /.container -->
      </div><!-- /.header-top -->
      <nav class="navbar navbar-expand-lg sticky-navbar">
        <div class="container-fluid">
          <a class="navbar-brand" href="./">
            <img src="assets/images/logo/elitelogo.png" class="logo-dark" alt="Elite Furnaces Logo"  />
          </a>
          
           <a class="navbar-brand" href="sylab-products">
            <img src="assets/images/sylablogo.png" alt="Sylab Logo Logo" class="sylablogo"  />
          </a>
          
         <!-- <button class="navbar-toggler" type="button">
            <span class="menu-lines"><span></span></span>
          </button>  -->
          
          
    <button class="navbar-toggler" type="button">
        <span class="menu-lines"><span></span></span>
    </button>

          
          
          
<?php require __DIR__ . '/mobile-menu.php'; ?>         
          
          
          
          <div class="collapse navbar-collapse justify-content-end" id="mainNavigation">
            <?php require __DIR__ . '/menu.php'; ?> 
           
            <button class="close-mobile-menu d-block d-lg-none"><i class="fas fa-times"></i></button>
          </div> 
          
   
          
        <!-- <div class="d-none d-xl-flex align-items-center position-relative ml-30">
            <div class="contact-phone d-flex align-items-center">
              <div class="contact-icon"><i class="icon-chemical9"></i></div>
              <div>
                <span class="d-block">Call Us Now:</span>
                <a class="phone-link d-block" href="tel:+44(0)1858469834">+44(0)1858 469834</a>
              </div> -->
              
              
            </div>
          </div>
        </div><!-- /.container -->
      </nav><!-- /.navabr -->
      
      </header> <!-- /.Header -->
