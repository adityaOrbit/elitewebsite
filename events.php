<?php
$page = [
    'title'       => 'Events & Exhibitions | Elite Furnaces UK',
    'description' => 'Meet Elite Furnaces at UK laboratory and materials-science exhibitions. See our tube, muffle and custom furnaces in person — book a meeting with us.',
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
            "name": "Events",
            "item": "https://elitefurnaces.com/events"
        }
    ]
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Events",
    "url": "https://elitefurnaces.com/events",
    "description": "Discover upcoming exhibitions, industry events and conferences attended by Elite Thermal Systems Ltd.",
    "mainEntity": {
        "@type": "Organization",
        "name": "Elite Thermal Systems Ltd",
        "url": "https://elitefurnaces.com",
        "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png"
    }
}</script>
<style>
.btn {
    text-transform: capitalize;
    position: relative;
    z-index: 1;
    font-size: 15px;
    font-weight: 700;
    min-width: 155px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 0 20px;
    border: 0;
    border-radius: 3px;
    overflow: hidden;
    transition: all 0.3s linear;
}


.event-search {
  padding: 12px;
  font-size: 15px;
}

.event-section-title {
  font-size: 22px;
  font-weight: 600;
  margin-bottom: 20px;
}

.event-section-title.completed {
  color: #6c757d;
}

.event-wrapper {
  width: 100%;
}

.event-row {
  display: flex;
  align-items: center;
  background: #edf2f6;
  border-radius: 6px;
  padding: 16px 20px;
  margin-bottom: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  gap: 20px;
}

.event-row.completed {
  background: #f8f9fa;
}

.event-date {
  min-width: 120px;
  font-weight: 600;
  color: #e20118;
}

.event-details {
  flex: 1;
}

.event-details h5 {
  margin-bottom: 6px;
  font-size: 18px;
  color: #e20118;
}
.event-details h6 {
  margin-bottom: 6px;
  font-size: 16px; 
}

.event-details {
  font-size: 14px;
  color: #555;
}

.event-action a {
  padding: 8px 14px;
  background: #0d6efd;
  color: #fff;
  border-radius: 4px;
  text-decoration: none;
  font-size: 14px;
}

.event-action a:hover {
  background: #084298;
}

.event-action.done {
  font-size: 14px;
  color: #6c757d;
  font-weight: 600;
}

/* Responsive */
@media (max-width: 767px) {
  .event-row {
    flex-direction: column;
    align-items: flex-start;
  }
  .event-action {
    width: 100%;
    margin-top: 10px;
  }
}

.event-image {
  width: 120px;
  min-width: 120px;
}

.event-image img {
  width: 100%;
  height: auto;
  border-radius: 6px;
  object-fit: cover;
}

.event-date-text {
  margin-top: 6px;
  font-size: 14px;
  font-weight: 600;
  color: #31353b;
}

/* Mobile */
@media (max-width: 767px) {
  .event-image {
    width: 100%;
  }

  .event-image img {
    width: 100%;
  }
}
.event-section-title.completed {
  font-size: 22px;
  font-weight: 600;
  border-left: 4px solid #c62828;
  padding-left: 12px;
}

.event-wrapper {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

.event-row {
  display: flex;
  gap: 25px;
  padding: 20px;
  border: 1px solid #eee;
  border-radius: 8px;
  background: #edf2f6;
}

.event-row.completed {
  background: #fafafa;
}

.event-image {
  width: 220px;
  height: 160px;
  overflow: hidden;
  border-radius: 6px;
}

.event-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.event-details {
  flex: 1;
}

.event-desc {
  font-size: 14px;
  color: #31353b;
  margin-bottom: 15px;
}

.event-date-text {
  font-weight: 600;
  color: #c62828;
}

.event-action.done {
  min-width: 120px;
  font-weight: 600;
  color: #777;
}

@media (max-width: 768px) {
  .event-row {
    flex-direction: column;
  }

  .event-image {
    width: 100%;
    height: 200px;
  }
}

/* Search alignment */
.event-search-wrapper {
  display: flex;
  justify-content: flex-end; /* right side on desktop */
}

.event-search {
  max-width: 280px; /* small search box */
}

/* Mobile center */
@media (max-width: 767px) {
  .event-search-wrapper {
    justify-content: center;
  }

  .event-search {
    max-width: 100%;
  }
}
/* Top-align action button on desktop */
.event-action {
  align-self: flex-start;
}

/* Mobile behavior stays stacked */
@media (max-width: 768px) {
  .event-action {
    width: 100%;
    align-self: stretch;
    margin-top: 15px;
  }

  .event-action a {
    width: 100%;
    text-align: center;
  }
}


</style>
<?php
$page['head'] = ob_get_clean();
require __DIR__ . '/includes/header.php';
?>
 
    <!-- ========================
       page title 
    =========================== -->
    
     <section class="page-title-layout4 py-0" style="background-image:url(assets/images/service-banner.jpg);background-repeat: no-repeat !important; background-size: cover;">
      <div class="breadcrumb-area">
        <div class="container">
        <div class="row">
        <div class="col-xl-12">
          <div class="inner-content pt-80 pb-80 clearfix">
            <div class="title">
              <h1 style="color:#fff;">Events</h1>
       
            </div>
             
          </div>
        </div>
      </div>
    <!--  <nav>
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item">
                <a href=""  style="color:#fff;"><i class="icon-home"></i> <span>Home</span></a>
              </li>
              
              <li class="breadcrumb-item active" aria-current="page" style="color:#fff;">Events</li>
            </ol>
          </nav>  -->
        </div><!-- /.container -->
      </div><!-- /.breadcrumb-area -->
    </section><!-- /.page-title -->
      
   
      
      
<section class="blog-layout1 pt-0 pb-70">
  <div class="container">

    <!-- Search -->
    <!--<div class="row mb-4">
      <div class="col-12">
        <input type="text" id="eventSearch" class="form-control event-search"
               placeholder="Search events..."
               onkeyup="filterEvents()">
      </div>
    </div> -->
    
    <div class="row mb-4">
  <div class="col-12">
    <div class="event-search-wrapper">
      <input type="text" id="eventSearch" class="form-control event-search"
             placeholder="Search events..."
             onkeyup="filterEvents()">
    </div>
  </div>
</div>


    <!-- ================= UPCOMING EVENTS ================= -->
    <h4 class="event-section-title">Upcoming Events</h4>

    <div class="event-wrapper">
 
      

     <!-- Event 1 --> 
<div class="event-row upcoming">
    <div class="event-image">
        <img src="assets/images/gsrix-2026.webp" alt="GSRIX Supply Chain Forum 2026">
    </div>

    <div class="event-details">
        <h5>Global Science & Research Infrastructure Exchange 2026 | 1 December 2026 | Altrincham, UK</h5>

        <p class="event-desc">
            Elite Thermal Systems is proud to participate in the Global Science & Research Infrastructure Exchange 2026 at the Concorde Conference Centre, Altrincham, UK.
        </p>

        <p class="event-desc">
            We look forward to engaging with industry leaders, building valuable connections, and showcasing how our thermal processing and laboratory furnace solutions contribute to scientific research and industrial innovation.
        </p>
    </div>

    <div class="event-action">
<a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=Global+Science+&+Research+Infrastructure+Exchange+2026&dates=20261201T100000%2F20261201T143000&details=Elite+Thermal+Systems+is+proud+to+participate+in+the+Global+Science+&+Research+Infrastructure+Exchange+2026+at+the+Concorde+Conference+Centre,+Altrincham,+UK.
Visit+Stall%3A+C47&location=Concorde+Conference+Centre,+Altrincham,+UK"
   target="_blank"
   rel="noopener noreferrer"
   class="btn btn-secondary mr-30">Add to Calendar</a> 
    </div>
</div>

<div class="event-row upcoming">
    <div class="event-image">
        <img src="assets/images/iate-2027.webp" alt="IATE 2027">
    </div>

    <div class="event-details">
        <h5>IATE 2027 | 13 April 2027 | Booth 84 | Silverstone Race Circuit, UK</h5>

        <p class="event-desc">
            Elite Thermal Systems will be exhibiting at IATE 2027, connecting with professionals across the instrumentation, analysis, testing and engineering sectors.
        </p>

        <p class="event-desc">
            Visit Booth 84 to discover our laboratory furnaces—precise temperature control and reliable performance for testing, research, and analysis.
        </p>
    </div>

    <div class="event-action">
        <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=IATE+2027&dates=20270413/20270414&details=Elite+Thermal+Systems+will+be+exhibiting+at+IATE+2027.+Visit+Booth+84.&location=Silverstone+Race+Circuit,+UK"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-secondary mr-30">Add to Calendar</a>
    </div>
</div>

<div class="event-row upcoming">
    <div class="event-image">
        <img src="assets/images/the-advanced-materials-show-27.webp"
             alt="The Advanced Materials Show 2027">
    </div>

    <div class="event-details">
        <h5>The Advanced Materials Show 2027 | 16–17 June 2027 | Booth 355</h5>

        <p class="event-desc">
            Elite Thermal Systems is pleased to return to The Advanced Materials Show 2027, connecting with industry professionals and exploring the latest advancements in materials technology.
        </p>

        <p class="event-desc">
            Visit us at Booth 355 to discover our range of standard and bespoke furnace technologies, developed to support advanced materials processing and specialised high-temperature applications.
        </p>
    </div>

    <div class="event-action">
        <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=The+Advanced+Materials+Show+2027&dates=20270616/20270618&details=Elite+Thermal+Systems+is+pleased+to+return+to+The+Advanced+Materials+Show+2027.+Visit+us+at+Booth+355.&location=UK"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-secondary mr-30">Add to Calendar</a>
    </div>
</div>


<div class="event-row upcoming">
    <div class="event-image">
        <img src="assets/images/fatigue-27.webp"
             alt="FATIGUE 2027">
    </div>

    <div class="event-details">
        <h5>FATIGUE 2027 | 13–15 July 2027 | Jesus College, Cambridge, UK</h5>

        <p class="event-desc">
            Elite Thermal Systems looks forward to participating in FATIGUE 2027, bringing together researchers, engineers and industry professionals to explore advancements in material durability, structural integrity and fatigue performance.
        </p>

        <p class="event-desc">
            Connect with our team to learn more about our advanced furnace technologies and their applications in materials research, testing and engineering.
        </p>
    </div>

    <div class="event-action">
        <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=FATIGUE+2027&dates=20270713/20270716&details=Elite+Thermal+Systems+looks+forward+to+participating+in+FATIGUE+2027&location=Jesus+College,+Cambridge,+UK"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-secondary mr-30">Add to Calendar</a>
    </div>
</div>



      

</div>
    
    
    
    
    <!-- ================= COMPLETED EVENTS ================= -->
<div class="row mt-60">
  <div class="col-12">
    <h4 class="event-section-title completed mb-30">Completed Events</h4>
  </div>
</div>

<div class="event-wrapper">
    
 <div class="event-row completed">
  <div class="event-image">
    <img src="assets/images/arab-lab-live-2026.webp" alt="Arablab Live">
  </div>

  <div class="event-details">
    <h5>Arablab Live I Booth SSH3-B66 I 26 - 28 October 2026 I Dubai World Trade Centre</h5>

    <p class="event-desc">
      Elite Thermal Systems is pleased to announce that we will be exhibiting at ArabLab Dubai alongside the GAMBICA UK Pavilion.
    </p>

    <p class="event-desc">
      We invite you to visit our Booth SSH3-B66 to learn more about our advanced thermal processing solutions, including our high-temperature furnaces and thermal analysis systems. Our team will be available to discuss your specific application requirements and explore customised solutions to meet your needs.
    </p>
  </div>
</div>
    
<div class="event-row completed">
  <div class="event-image">
    <img src="assets/images/science-and-technology-solution-exhibition-uk-2026.webp" alt="Science & Technology Solutions Exhibition 2026">
  </div>

  <div class="event-details">
    <h5>Science & Technology Solutions Exhibition 2026 | Booth: AA1 | 22 October 2026 | Warrington, UK</h5>

    <p class="event-desc">
      Elite Thermal Systems exhibited at the Science & Technology Solutions Exhibition 2026 at STFC Daresbury Laboratory, a venue for showcasing innovative science and technology solutions.
    </p>

    <p class="event-desc">
      Visitors had the opportunity to meet our team at Booth AA1 to explore our advanced thermal processing and laboratory furnace solutions for research, development and industrial applications.
    </p>
  </div>
</div>

<div class="event-row completed">
  <div class="event-image">
    <img src="assets/images/advanced-materials-2026.jpg" alt="Advanced Materials Show 2026">
  </div>

  <div class="event-details">
    <h5>Advanced Materials Show | Booth: 441 | 8–9 July 2026 | Birmingham, UK</h5>

    <p class="event-desc">
      Elite Thermal Systems will be exhibiting at The Advanced Materials Show 2026, a leading event showcasing advanced materials and technologies.
    </p>

    <p class="event-desc">
      Visit us at Booth 441 to discover our latest thermal processing solutions and advanced furnace technologies. Meet our team to discuss your application requirements and explore how we can support your processes.
    </p>
  </div>
</div>
    
     <div class="event-row completed">
         <div class="event-image">
          <img src="assets/images/tct-3sixty.jpg" alt="TCT 3Sixty">
        </div>

        <div class="event-details">
          <h5>TCT 3Sixty | Booth: EE55 | 2–4 June 2026 | NEC, Birmingham, UK</h5>
 <p class="event-desc">Elite Thermal Systems will be exhibiting at TCT 3Sixty 2026, a leading event for additive manufacturing and 3D printing technologies.</p>
 <p class="event-desc">Visit us at Booth EE55 to meet our team and learn more about our advanced thermal processing solutions and capabilities. Our experts will be available to discuss your application requirements and explore how we can support your processes.</p>
       </div>
    </div>
    
    
    
    <div class="event-row completed">
        <div class="event-image">
          <img src="assets/images/analytica-2026.jpg" alt="Analytica 2026" />
        </div>

        <div class="event-details">
        <h5>Analytica I Booth: B1.331 I 24 – 27 March 2026 I Munich, Germany</h5>
          <!-- <h6>Discover innovation with Elite Thermal Systems at Analytica 2026.</h6> -->

          <p class="event-desc">
           Elite Thermal Systems is pleased to return to Analytica 2026, the world's leading trade fair for laboratory technology, analysis and biotechnology.</p>

<p class="event-desc">We invite you to visit us at the GAMBICA UK Pavilion to see our TGA in operation. Our team will be on hand to discuss your thermal processing requirements and bespoke furnace solutions.
          </p>

           
        </div>

        
      </div>

  <!-- SinS 2025 -->
  <div class="event-row completed">
    <div class="event-image">
      <img src="assets/images/sins2025.jpg" alt="Solutions in Science 2025">
    </div>
    <div class="event-details">
      <h5>Solutions in Science (SinS) I Stand 16 I 15 – 17 July 2025 I Brighton, UK</h5>
 <p class="event-desc">
        Elite Thermal Systems is excited to announce our participation in the upcoming Solutions in Science (SinS) exhibition, taking place from July 15th to 17th, 2025, at the Brighton Centre. We will be showcasing our latest industrial furnace technologies and innovative solutions at Stand 16. We warmly invite all attendees to visit Stand 16 to explore our products and connect with our expert team to discuss your thermal processing needs. We look forward to seeing you at SinS 2025!
      </p>
 
    </div>
   <!-- <div class="event-action done">Completed</div> -->
  </div>

  <!-- Advanced Materials & Ceramics Show 2025 -->
 
    <div class="event-row completed">
    <div class="event-image">
      <img src="assets/images/materials-ceramics-show.jpeg" alt="Advanced Materials Ceramics Show">
    </div>
    <div class="event-details">
      <h5>Advanced Materials Show I Booth 847 I 9th–10th July 2025 I Birmingham, UK</h5>
 <p class="event-desc">Advanced Materials Show I Booth 847 I 9th–10th July 2025 I Birmingham, UK</p>
 <p class="event-desc">We are proud to confirm our participation in The Advanced Materials/Ceramics Show.</p>
 <p class="event-desc">Join Elite Thermal Systems at Booth #847, where we will be presenting our Thermogravimetric Analyser (TGA) – designed to deliver high-performance thermal analysis. Come meet us to discuss how our thermal solutions can meet the evolving demands of your processes.</p>
      </p>
</div>
      
    </div>
  
   
  <!-- Analytica Lab Africa 2025 -->
  <div class="event-row completed">
    <div class="event-image">
      <img src="assets/images/analytica-africa-2025.jpeg" alt="Analytica Lab Africa 2025">
    </div>
    <div class="event-details">
      <h5>Analytica Lab Africa I Booth B031 I 8th to 10th July I Johannesburg, South Africa</h5>
 
      <p class="event-desc">We're pleased to announce that Elite Thermal Systems will be exhibiting at Analytica Lab Africa 2025.</p>
 <p class="event-desc">You'll find us at the UK Pavilion (Booth B031), exhibiting alongside GAMBICA – the UK’s Trade Association for Instrumentation, Control, Automation, and Laboratory Technology. Join us to explore innovations, meet our team, and discuss how we can support your thermal processing challenges.</p> 
    </div>
    
  </div>

  <!-- BEB Furnace Export -->
  <div class="event-row completed" style="display:none;">
    <div class="event-image">
      <img src="assets/images/BEB-News.jpg" alt="BEB Furnace Export to India">
    </div>
    <div class="event-details">
      <h5>BEB Furnace Export to India</h5>
 
      <p class="event-desc">Elite Thermal Systems is excited to announce the export of its popular BEB furnace model to India, marking a significant milestone for the company. Designed for quick and efficient sample loading and unloading, the Elite Thermal BEB furnace boasts fast ascent and descent, making it ideal for applications such as glass melting, advanced ceramics firing, metal heat treatment, thermal cycling tests, powder metallurgy, high-temperature research, etc.</p>

<p class="event-desc">Sylab Scientific, Elite Thermal Systems' trusted partner in India, has successfully installed the furnace at the customer’s site, ensuring it operates at peak performance. With customizable features like ceramic liners and flow meters, the BEB furnace is highly adaptable to a range of industrial applications. This export underscores Elite Thermal Systems’ commitment to delivering cutting-edge technology and outstanding service to global markets.</p>

     
    </div>
    
  </div>

  <!-- Ash Fusion Determinator -->
  <div class="event-row completed" style="display:none;">
    <div class="event-image">
      <img src="assets/images/AFT-News.jpg" alt="Ash Fusion Determinator Installation">
    </div>
    <div class="event-details">
      <h5>EATC16 Ash Fusion Determinator</h5>
<h6>EATC16 Ash Fusion Determinator Successfully Installed at a Steel Manufacturer in Taiwan</h6>
      <p class="event-desc">We are excited to announce the successful installation of the EATC16 Ash Fusion Determinator at a leading steel manufacturing facility in Taiwan. This state-of-the-art technology ensures accurate and reliable measurements of fusibility temperatures for coal, coke, biomass, and various other ash types. This milestone highlights our ongoing dedication to providing innovative, high-performance solutions that meet the needs of industries around the globe.</p>
 
    </div> 
  </div>
  
    <!-- Analytica Export -->
  <div class="event-row completed">
    <div class="event-image">
      <img src="assets/images/Analytica-Booth.jpg" alt="Analytica">
    </div>
    <div class="event-details">
      <h5>Analytica I  Booth A1 431 I 9th – 12th Apr 2024 I Munich, Germany</h5>

      <p class="event-desc">Elite thermal is pleased to announce that we will be exhibiting at Analytica, the world’s leading trade fair for laboratory technology, analysis and biotechnology. The exhibition brings together industry and research professionals to showcase innovative laboratory solutions and future-focused technologies.</p>

<p class="event-desc">We will be presenting the latest addition to our thermal analyser range, the TGA 2T500, alongside our best-selling tube furnace.</p>

<p class="event-desc">Visit our stand to see our technologies in action and meet our team to discuss your thermal processing requirements.</p>
    </div>
   
  </div>
  
      <!-- New Product Catalogue Export -->
  <div class="event-row completed" style="display:none;">
    <div class="event-image">
      <img src="assets/images/product.jpg" alt="New Product Catalogue">
    </div>
    <div class="event-details">
      <h5>New Product Catalogue</h5>
      
<h6>Introducing Our Latest Product Catalogue.</h6>
      <p class="event-desc">Explore our latest comprehensive catalogue for our entire range of Industrial Furnaces, Ovens &amp; Thermal Analysers. <a href="downloads">You can click on this link to view our catalogue flipbook</a></p>

      <div class="event-date-text">3 December 2023</div>
    </div>
    
  </div>
  
     <!-- New Product Catalogue Export -->
  <div class="event-row completed">
    <div class="event-image">
      <img src="assets/images/arab-lab.jpg" alt="Arabalab">
    </div>
    <div class="event-details">
      <h5>Arabalab I Booth S3 1127 I 19-21 September, 2023 I Dubai</h5>
 
      <p class="event-desc">Elite successfully participated in ArabLab 2023, one of the most influential annual exhibitions for the global laboratory and analytical industry.</p>

<p class="event-desc">The event provided an excellent platform to connect with industry professionals from around the world. We were delighted to welcome a diverse range of visitors to our stand and to showcase our latest thermal processing and analytical solutions.</p>
 
    </div>
   
  </div>
  

</div>
</div>
</section>

   

 
  
 
 
 







 

 <!-- ========================
      Footer
    ========================== -->
    

<script>
function downloadICS(title, start, end, location, description) {
  const data =
`BEGIN:VCALENDAR
VERSION:2.0
BEGIN:VEVENT
SUMMARY:${title}
DTSTART:${start}
DTEND:${end}
LOCATION:${location}
DESCRIPTION:${description}
END:VEVENT
END:VCALENDAR`;

  const blob = new Blob([data], { type: 'text/calendar;charset=utf-8;' });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = title.replace(/\s+/g, '_') + ".ics";
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}

function filterEvents() {
  const value = document.getElementById("eventSearch").value.toLowerCase();
  const events = document.querySelectorAll(".event-row");

  events.forEach(event => {
    event.style.display = event.innerText.toLowerCase().includes(value)
      ? "flex"
      : "none";
  });
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
