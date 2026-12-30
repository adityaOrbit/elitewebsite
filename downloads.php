<?php
$page = [
    'title'               => 'Downloads - Catalogues and other files  | Elite Furnaces',
    'description'         => 'Download Products - Elite Thermal has set the standard since 1998 for high-quality standard and custom-designed electric furnaces, ovens, and thermal analyzers',
    'keywords'            => 'furnaces, elite thermal, elite UK, elite thermal systems uk, tube furnaces, tube furnace, industrial furnaces, laboratory furnaces, muffle furnaces, kilns, laboratory ovens, thermal analysers, coal and coke, elite, furnaces uk',
    'image'               => 'https://elitefurnaces.com/assets/images/downloads.webp',
    'og_description'      => 'Download Products - Elite Thermal has Set The Standard For High Quality Products Since 1998 for Standard and Custom-designed Electric Furnaces, Ovens & Thermal Analysers.',
    'twitter_description' => 'Download Products - Elite Thermal has Set The Standard For High Quality Products Since 1998 for Standard and Custom-designed Electric Furnaces, Ovens & Thermal Analysers.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://elitefurnaces.com/"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Downloads",
            "item": "https://elitefurnaces.com/downloads"
        }
    ]
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "Downloads",
    "url": "https://elitefurnaces.com/downloads",
    "description": "Download brochures, product catalogues, technical specifications and furnace documentation from Elite Thermal Systems Ltd.",
    "mainEntity": {
        "@type": "Organization",
        "name": "Elite Thermal Systems Ltd",
        "url": "https://elitefurnaces.com",
        "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png"
    }
}</script>
<style>


/* LOGO ALIGNMENT GROUP */
.header-logo-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Elite logo size */
.elite-logo {
    height: 48px;
    width: auto;
}

/* Sylab logo smaller */
.sylab-logo {
    height: 28px;
    width: auto;
    opacity: 0.95;
}

/* Mobile Adjustments */
@media (max-width: 768px) {

    .elite-logo {
        height: 42px;
    }

    .sylab-logo {
        height: 24px;
    }

    /* Keep logos on left & menu on right */
    .header-logo-group {
        flex-direction: row;
        align-items: center;
    }

    .navbar-brand {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }
}





.document {
    display: flex;
    gap: 20px;
    background: #edf2f6;
    border: 1px solid #ddd;
    padding: 15px;
    border-radius: 6px;
    align-items: center;
}

.document img {
    width: 120px;
    height: auto;
    object-fit: contain;
}

.doc-info h3 {
    font-size: 20px;
    font-weight: 400;
    margin-bottom: 10px;
}

.download-link {
    background: #d90000;
    color: #fff;
    padding: 8px 18px;
    border-radius: 4px;
    text-decoration: none;
}

.download-link:hover {
    background: #b10000;
}

/* Search Clear X Button */
.search-wrapper {
    position: relative;
}

.clear-btn {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 26px;
    color: #777;
    cursor: pointer;
    display: none;
}
.mt-8 {
    margin-top:60px;
}


/* Search alignment */
.search-wrapper {
    max-width: 280px;
    margin-left: auto; /* Right align desktop */
    position: relative;
}

/* Mobile center */
@media (max-width: 768px) {
    .search-wrapper {
        margin-left: auto;
        margin-right: auto;
        max-width: 100%;
    }
}

/* PDF Title link */
.doc-info h3 a {
    color: #2e3192;
    text-decoration: none;
    transition: color 0.3s ease;
}

.doc-info h3 a:hover {
    color: #d90000; /* Red on hover */
}

/* Version text */
.doc-version {
    color: #777;
    font-size: 14px;
    margin-top: 6px;
}

</style>
<?php
$page['head'] = ob_get_clean();
require __DIR__ . '/includes/header.php';
?>
 
    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout2 page-title-light text-center pb-0 bg-overlay bg-parallax">
      <div class="bg-img"><img src="assets/images/page-titles/10.jpg" alt="background"></div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Downloads</h1>
             
          </div><!-- /.col-xl-6 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
      <div class="breadcrumb-area">
        <div class="container">
          <nav>
            <ol class="breadcrumb justify-content-center mb-0">
              <li class="breadcrumb-item">
                <a href="./"><i class="icon-home"></i> <span>Home</span></a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Downloads</li>
            </ol>
          </nav>
        </div><!-- /.container -->
      </div><!-- /.breadcrumb-area -->
    </section>
    

 <section class="about-layout2 pt-60 pb-80">
  <div class="container my-4">

    <!-- SEARCH -->
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="search-wrapper">
          <input type="text" id="searchBox" class="form-control form-control-lg"
                 placeholder="Search Downloads...">
          <span id="clearSearch" class="clear-btn">&times;</span>
        </div>
      </div>
    </div>

    <!-- DOWNLOAD LIST -->
    <div class="row mt-8" id="downloadGrid">

      <!-- ITEM 1 -->
      <div class="col-md-6 mb-4 download-item" data-title="ELITE New Catalogue Ver 01.26">
        <div class="document">
          <a href="https://elitefurnaces.com/pdfbrochure/ELITE-Catalogue-Ver-01-26.pdf" target="_blank"> <img src="https://elitefurnaces.com/pdfbrochure/ELITE-New-Catalogue-Ver-02-25-Catalog.jpg" alt="ELITE Catalogue" /></a>
          <div class="doc-info">
            <h3>
              <a href="https://elitefurnaces.com/pdfbrochure/ELITE-Catalogue-Ver-01-26.pdf" target="_blank">
                ELITE Catalogue
              </a>
            </h3>
            <div class="doc-version">Ver-01.26</div>
          </div>
        </div>
      </div>

      <!-- ITEM 2 -->
      <div class="col-md-6 mb-4 download-item" data-title="ELITE Coal Coke Thermal Catalog Ver 01.26">
        <div class="document">
          <a href="https://elitefurnaces.com/pdfbrochure/ELITE-Coal-Coke-Thermal-Catalog-Ver-01-26.pdf" target="_blank"> <img src="https://elitefurnaces.com/pdfbrochure/coal-coke-analysis.jpg" alt="Coal & Coke Thermal Catalogue" /></a>
          <div class="doc-info">
            <h3>
              <a href="https://elitefurnaces.com/pdfbrochure/ELITE-Coal-Coke-Thermal-Catalog-Ver-01-26.pdf" target="_blank">
                ELITE Coal & Coke Thermal Catalogue
              </a>
            </h3>
            <div class="doc-version">Ver-01.26</div>
          </div>
        </div>
      </div>

      <!-- ITEM 3 -->
      <div class="col-md-6 mb-4 download-item" data-title="Elite TGA ET250 Catalog Ver 01.26">
        <div class="document">
          <a href="https://elitefurnaces.com/pdfbrochure/Elite-TGA-et250-Catalog-Ver-01-26.pdf" target="_blank"> <img src="https://elitefurnaces.com/pdfbrochure/tga-et250.jpg" alt="Elite TGA ET250" /></a>
          <div class="doc-info">
            <h3>
              <a href="https://elitefurnaces.com/pdfbrochure/Elite-TGA-et250-Catalog-Ver-01-26.pdf" target="_blank">
                Elite TGA ET250 Catalogue
              </a>
            </h3>
            <div class="doc-version">Ver-01.26</div>
          </div>
        </div>
      </div>

      <!-- ITEM 4 -->
      <div class="col-md-6 mb-4 download-item" data-title="Elite TGA ET500 Catalog Ver 01.26">
        <div class="document">
          <a href="https://elitefurnaces.com/pdfbrochure/thermo-gravimetric-analyser-et500-catalogue.pdf" target="_blank"> <img src="https://elitefurnaces.com/pdfbrochure/tga-et500.jpg" alt="Elite TGA ET500" /></a>
          <div class="doc-info">
            <h3>
              <a href="https://elitefurnaces.com/pdfbrochure/thermo-gravimetric-analyser-et500-catalogue.pdf" target="_blank">
                Elite TGA ET500 Catalogue
              </a>
            </h3>
            <div class="doc-version">Ver-01.26</div>
          </div>
        </div>
      </div>

      <!-- ITEM 5 -->
      <div class="col-md-6 mb-4 download-item" data-title="Elite AFT EATC16 Series Catalog Ver 01.26">
        <div class="document">
          <a href="https://elitefurnaces.com/pdfbrochure/Elite-AFT-EATC16-Series-Catalog.pdf" target="_blank"><img src="https://elitefurnaces.com/pdfbrochure/eatc16-series.jpg" alt="Elite AFT EATC16 Series" /></a>
          <div class="doc-info">
            <h3>
              <a href="https://elitefurnaces.com/pdfbrochure/Elite-AFT-EATC16-Series-Catalog.pdf" target="_blank">
                Elite AFT EATC16 Series Catalogue
              </a>
            </h3>
            <div class="doc-version">Ver-01.26</div>
          </div>
        </div>
      </div>

      <!-- ITEM 6 -->
      <div class="col-md-6 mb-4 download-item" data-title="Elite AFT EATC17 Catalog Ver 01.26">
        <div class="document">
           <a href="https://elitefurnaces.com/pdfbrochure/Elite-AFT-EATC17-Catalog-Ver-01-26.pdf" target="_blank"><img src="https://elitefurnaces.com/pdfbrochure/eatc17.jpg" alt="Elite AFT EATC17" /></a>
          <div class="doc-info">
            <h3>
              <a href="https://elitefurnaces.com/pdfbrochure/Elite-AFT-EATC17-Catalog-Ver-01-26.pdf" target="_blank">
                Elite AFT EATC17 Catalogue
              </a>
            </h3>
            <div class="doc-version">Ver-01.26</div>
          </div>
        </div>
      </div>

      <!-- ITEM 7 -->
      <div class="col-md-6 mb-4 download-item" data-title="Elite Thermal Analyser Catalog Ver 01.26">
        <div class="document">
         <a href="https://elitefurnaces.com/pdfbrochure/Elite-Thermal-Analyser-Catalog-Ver-01-26.pdf" target="_blank"> <img src="https://elitefurnaces.com/pdfbrochure/Elite-Thermal-Analyser-Catalog-Ver-01-26.jpg" alt="Elite Thermal Analyser" / ></a>
          <div class="doc-info">
            <h3>
              <a href="https://elitefurnaces.com/pdfbrochure/Elite-Thermal-Analyser-Catalog-Ver-01-26.pdf" target="_blank">
                Elite Thermal Analyser Catalogue
              </a>
            </h3>
            <div class="doc-version">Ver-01.26</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

     
     
    <script>
const searchBox = document.getElementById("searchBox");
const clearBtn = document.getElementById("clearSearch");

searchBox.addEventListener("input", function () {
    clearBtn.style.display = this.value ? "block" : "none";

    let value = this.value.toLowerCase();
    let items = document.querySelectorAll(".download-item");

    items.forEach(item => {
        let title = item.getAttribute("data-title").toLowerCase();
        item.style.display = title.includes(value) ? "block" : "none";
    });
});

clearBtn.addEventListener("click", function () {
    searchBox.value = "";
    clearBtn.style.display = "none";

    document.querySelectorAll(".download-item").forEach(item => {
        item.style.display = "block";
    });
});
</script>
 
     

  
 
 
 







 

 <!-- ========================
      Footer
    ========================== -->
    
<?php require __DIR__ . '/includes/footer.php'; ?>
