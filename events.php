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
<link rel="stylesheet" href="assets/css/home.css"><link rel="stylesheet" href="assets/css/about-contact.css"><link rel="stylesheet" href="assets/css/inner-pages.css">
<?php
$page['head'] = ob_get_clean();
$img = 'assets/images/';
// 'ends' is the last day. An event moves to Completed Events by itself the day after; leave it empty for past events.
$events = [
    ['ends' => '2026-12-01', 'image' => 'gsrix-2026.webp', 'alt' => 'GSRIX Supply Chain Forum 2026', 'name' => 'Global Science &amp; Research Infrastructure Exchange 2026',
     'meta' => [['calendar-alt', '1 December 2026'], ['map-marker-alt', 'Altrincham, UK']],
     'text' => ['Elite Thermal Systems is proud to participate in the Global Science &amp; Research Infrastructure Exchange 2026 at the Concorde Conference Centre, Altrincham, UK.', 'We look forward to engaging with industry leaders, building valuable connections, and showcasing how our thermal processing and laboratory furnace solutions contribute to scientific research and industrial innovation.'], 'calendar' => ['Global Science & Research Infrastructure Exchange 2026', '20261201T100000/20261201T143000', 'Elite Thermal Systems is proud to participate in the Global Science & Research Infrastructure Exchange 2026 at the Concorde Conference Centre, Altrincham, UK. Visit Stall: C47', 'Concorde Conference Centre, Altrincham, UK']],
    ['ends' => '2027-04-13', 'image' => 'iate-2027.webp', 'alt' => 'IATE 2027', 'name' => 'IATE 2027',
     'meta' => [['calendar-alt', '13 April 2027'], ['store', 'Booth 84'], ['map-marker-alt', 'Silverstone Race Circuit, UK']],
     'text' => ['Elite Thermal Systems will be exhibiting at IATE 2027, connecting with professionals across the instrumentation, analysis, testing and engineering sectors.', 'Visit Booth 84 to discover our laboratory furnaces—precise temperature control and reliable performance for testing, research, and analysis.'], 'calendar' => ['IATE 2027', '20270413/20270414', 'Elite Thermal Systems will be exhibiting at IATE 2027. Visit Booth 84.', 'Silverstone Race Circuit, UK']],
    ['ends' => '2027-06-17', 'image' => 'the-advanced-materials-show-27.webp', 'alt' => 'The Advanced Materials Show 2027', 'name' => 'The Advanced Materials Show 2027',
     'meta' => [['calendar-alt', '16–17 June 2027'], ['store', 'Booth 355']],
     'text' => ['Elite Thermal Systems is pleased to return to The Advanced Materials Show 2027, connecting with industry professionals and exploring the latest advancements in materials technology.', 'Visit us at Booth 355 to discover our range of standard and bespoke furnace technologies, developed to support advanced materials processing and specialised high-temperature applications.'], 'calendar' => ['The Advanced Materials Show 2027', '20270616/20270618', 'Elite Thermal Systems is pleased to return to The Advanced Materials Show 2027. Visit us at Booth 355.', 'UK']],
    ['ends' => '2027-07-15', 'image' => 'fatigue-27.webp', 'alt' => 'FATIGUE 2027', 'name' => 'FATIGUE 2027',
     'meta' => [['calendar-alt', '13–15 July 2027'], ['map-marker-alt', 'Jesus College, Cambridge, UK']],
     'text' => ['Elite Thermal Systems looks forward to participating in FATIGUE 2027, bringing together researchers, engineers and industry professionals to explore advancements in material durability, structural integrity and fatigue performance.', 'Connect with our team to learn more about our advanced furnace technologies and their applications in materials research, testing and engineering.'], 'calendar' => ['FATIGUE 2027', '20270713/20270716', 'Elite Thermal Systems looks forward to participating in FATIGUE 2027', 'Jesus College, Cambridge, UK']],
    ['ends' => '', 'image' => 'arab-lab-live-2026.webp', 'alt' => 'Arablab Live', 'name' => 'Arablab Live',
     'meta' => [['calendar-alt', '26 - 28 October 2026'], ['store', 'Booth SSH3-B66'], ['map-marker-alt', 'Dubai World Trade Centre']],
     'text' => ['Elite Thermal Systems is pleased to announce that we will be exhibiting at ArabLab Dubai alongside the GAMBICA UK Pavilion.', 'We invite you to visit our Booth SSH3-B66 to learn more about our advanced thermal processing solutions, including our high-temperature furnaces and thermal analysis systems. Our team will be available to discuss your specific application requirements and explore customised solutions to meet your needs.']],
    ['ends' => '', 'image' => 'science-and-technology-solution-exhibition-uk-2026.webp', 'alt' => 'Science &amp; Technology Solutions Exhibition 2026', 'name' => 'Science &amp; Technology Solutions Exhibition 2026',
     'meta' => [['calendar-alt', '22 October 2026'], ['store', 'Booth: AA1'], ['map-marker-alt', 'Warrington, UK']],
     'text' => ['Elite Thermal Systems exhibited at the Science &amp; Technology Solutions Exhibition 2026 at STFC Daresbury Laboratory, a venue for showcasing innovative science and technology solutions.', 'Visitors had the opportunity to meet our team at Booth AA1 to explore our advanced thermal processing and laboratory furnace solutions for research, development and industrial applications.']],
    ['ends' => '', 'image' => 'advanced-materials-2026.jpg', 'alt' => 'Advanced Materials Show 2026', 'name' => 'Advanced Materials Show',
     'meta' => [['calendar-alt', '8–9 July 2026'], ['store', 'Booth: 441'], ['map-marker-alt', 'Birmingham, UK']],
     'text' => ['Elite Thermal Systems will be exhibiting at The Advanced Materials Show 2026, a leading event showcasing advanced materials and technologies.', 'Visit us at Booth 441 to discover our latest thermal processing solutions and advanced furnace technologies. Meet our team to discuss your application requirements and explore how we can support your processes.']],
    ['ends' => '', 'image' => 'tct-3sixty.jpg', 'alt' => 'TCT 3Sixty', 'name' => 'TCT 3Sixty',
     'meta' => [['calendar-alt', '2–4 June 2026'], ['store', 'Booth: EE55'], ['map-marker-alt', 'NEC, Birmingham, UK']],
     'text' => ['Elite Thermal Systems will be exhibiting at TCT 3Sixty 2026, a leading event for additive manufacturing and 3D printing technologies.', 'Visit us at Booth EE55 to meet our team and learn more about our advanced thermal processing solutions and capabilities. Our experts will be available to discuss your application requirements and explore how we can support your processes.']],
    ['ends' => '', 'image' => 'analytica-2026.jpg', 'alt' => 'Analytica 2026', 'name' => 'Analytica',
     'meta' => [['calendar-alt', '24 – 27 March 2026'], ['store', 'Booth: B1.331'], ['map-marker-alt', 'Munich, Germany']],
     'text' => ['Elite Thermal Systems is pleased to return to Analytica 2026, the world\'s leading trade fair for laboratory technology, analysis and biotechnology.', 'We invite you to visit us at the GAMBICA UK Pavilion to see our TGA in operation. Our team will be on hand to discuss your thermal processing requirements and bespoke furnace solutions.']],
    ['ends' => '', 'image' => 'sins2025.jpg', 'alt' => 'Solutions in Science 2025', 'name' => 'Solutions in Science (SinS)',
     'meta' => [['calendar-alt', '15 – 17 July 2025'], ['store', 'Stand 16'], ['map-marker-alt', 'Brighton, UK']],
     'text' => ['Elite Thermal Systems is excited to announce our participation in the upcoming Solutions in Science (SinS) exhibition, taking place from July 15th to 17th, 2025, at the Brighton Centre. We will be showcasing our latest industrial furnace technologies and innovative solutions at Stand 16. We warmly invite all attendees to visit Stand 16 to explore our products and connect with our expert team to discuss your thermal processing needs. We look forward to seeing you at SinS 2025!']],
    ['ends' => '', 'image' => 'materials-ceramics-show.jpeg', 'alt' => 'Advanced Materials Ceramics Show', 'name' => 'Advanced Materials Show',
     'meta' => [['calendar-alt', '9th–10th July 2025'], ['store', 'Booth 847'], ['map-marker-alt', 'Birmingham, UK']],
     'text' => ['We are proud to confirm our participation in The Advanced Materials/Ceramics Show.', 'Join Elite Thermal Systems at Booth #847, where we will be presenting our Thermogravimetric Analyser (TGA) – designed to deliver high-performance thermal analysis. Come meet us to discuss how our thermal solutions can meet the evolving demands of your processes.']],
    ['ends' => '', 'image' => 'analytica-africa-2025.jpeg', 'alt' => 'Analytica Lab Africa 2025', 'name' => 'Analytica Lab Africa',
     'meta' => [['calendar-alt', '8th to 10th July'], ['store', 'Booth B031'], ['map-marker-alt', 'Johannesburg, South Africa']],
     'text' => ['We\'re pleased to announce that Elite Thermal Systems will be exhibiting at Analytica Lab Africa 2025.', 'You\'ll find us at the UK Pavilion (Booth B031), exhibiting alongside GAMBICA – the UK’s Trade Association for Instrumentation, Control, Automation, and Laboratory Technology. Join us to explore innovations, meet our team, and discuss how we can support your thermal processing challenges.']],
    ['ends' => '', 'image' => 'Analytica-Booth.jpg', 'alt' => 'Analytica', 'name' => 'Analytica',
     'meta' => [['calendar-alt', '9th – 12th Apr 2024'], ['store', 'Booth A1 431'], ['map-marker-alt', 'Munich, Germany']],
     'text' => ['Elite thermal is pleased to announce that we will be exhibiting at Analytica, the world’s leading trade fair for laboratory technology, analysis and biotechnology. The exhibition brings together industry and research professionals to showcase innovative laboratory solutions and future-focused technologies.', 'We will be presenting the latest addition to our thermal analyser range, the TGA 2T500, alongside our best-selling tube furnace.', 'Visit our stand to see our technologies in action and meet our team to discuss your thermal processing requirements.']],
    ['ends' => '', 'image' => 'arab-lab.jpg', 'alt' => 'Arabalab', 'name' => 'Arabalab',
     'meta' => [['calendar-alt', '19-21 September, 2023'], ['store', 'Booth S3 1127'], ['map-marker-alt', 'Dubai']],
     'text' => ['Elite successfully participated in ArabLab 2023, one of the most influential annual exhibitions for the global laboratory and analytical industry.', 'The event provided an excellent platform to connect with industry professionals from around the world. We were delighted to welcome a diverse range of visitors to our stand and to showcase our latest thermal processing and analytical solutions.']],
];
$today = date('Y-m-d');
$upcoming = array_filter($events, fn ($e) => $e['ends'] >= $today);
$completed = array_filter($events, fn ($e) => $e['ends'] < $today);
usort($completed, fn ($a, $b) => strcmp($b['ends'], $a['ends'])); // newest first
$cols = count($upcoming) % 3 === 0 ? 3 : min(2, count($upcoming));
function event_card(array $e, bool $open): void { ?>
        <li class="ev-card">
          <img src="assets/images/<?= $e['image'] ?>" alt="<?= $e['alt'] ?>" loading="lazy">
          <div class="ev-top">
            <h3><?= $e['name'] ?></h3>
<?php foreach ($e['meta'] as [$icon, $line]): ?>
            <p class="ev-meta"><i class="fas fa-<?= $icon ?>" aria-hidden="true"></i><?= $line ?></p>
<?php endforeach; ?>
          </div>
          <div class="ev-text">
            <div><?php foreach ($e['text'] as $p): ?><p><?= $p ?></p><?php endforeach; ?></div>
<?php if ($open): [$name, $dates, $details, $place] = $e['calendar']; ?>
            <a class="hm-btn hm-btn--navy" href="https://calendar.google.com/calendar/render?<?= htmlspecialchars(http_build_query(['action' => 'TEMPLATE', 'text' => $name, 'dates' => $dates, 'details' => $details, 'location' => $place])) ?>" target="_blank" rel="noopener noreferrer">Add to Calendar</a>
<?php else: ?>
            <button type="button" class="ev-more" aria-expanded="false">Read more</button>
<?php endif; ?>
          </div>
        </li>
<?php }
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--short in-find">
    <picture><img class="hm-video" src="<?= $img ?>home/custom-furnaces-centre.webp" alt=""></picture>
    <?php hero_crumbs('Events'); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text"><h1>Events</h1></div>
    </div>
  </section>

  <div class="hm-wrap in-search"><label><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="eventSearch" placeholder="Search events..." aria-label="Search events"></label></div>

<?php if ($upcoming): ?>
  <section class="hm-sec">
    <div class="hm-wrap">
      <div class="hm-head"><h2>Upcoming Events</h2></div>
      <ul class="ev-grid ev-grid--up ev-cols-<?= $cols ?>">
<?php foreach ($upcoming as $e) event_card($e, true); ?>
      </ul>
    </div>
  </section>
<?php endif; ?>

  <section class="hm-sec hm-sec--grey">
    <div class="hm-wrap">
      <div class="hm-head"><h2>Completed Events</h2></div>
      <ul class="ev-grid ev-grid--done">
<?php foreach ($completed as $e) event_card($e, false); ?>
      </ul>
      <div class="ev-all" hidden><button type="button" class="hm-btn hm-btn--navy">View More Events</button></div>
    </div>
  </section>
  <p class="in-none" role="status" hidden>No events found.</p>

  <section class="hm-close">
    <img src="<?= $img ?>home/building.webp" alt="" loading="lazy">
    <div class="hm-wrap">
      <h2>Tell us what you need to heat or test, the temperature and the size.</h2>
      <p>Elite Thermal will recommend a standard model or a custom build.</p>
      <div class="hm-actions">
        <a class="hm-btn hm-btn--red" href="contactus">Request a Free Consultation</a>
        <a class="hm-btn hm-btn--white" href="tel:+441858469834">Call us</a>
      </div>
    </div>
  </section>

</main>
<script>
(function () {
  var cards = [].slice.call(document.querySelectorAll('.ev-card')), none = document.querySelector('.in-none');
  // short texts need no "Read more"
  function fit() {
    cards.forEach(function (c) {
      var b = c.querySelector('.ev-more'), t = c.querySelector('.ev-text > div');
      if (b && !c.classList.contains('is-open')) b.hidden = !c.hidden && t.scrollHeight <= t.clientHeight + 2;
    });
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.ev-more');
    if (!b) return;
    var open = b.closest('.ev-card').classList.toggle('is-open');
    b.setAttribute('aria-expanded', open); b.textContent = open ? 'Read less' : 'Read more';
  });
  document.getElementById('eventSearch').addEventListener('input', function () {
    var v = this.value.trim().toLowerCase(), any = false;
    cards.forEach(function (c) { c.hidden = c.textContent.toLowerCase().indexOf(v) < 0; if (!c.hidden) any = true; });
    document.querySelectorAll('.ev-grid').forEach(function (g) { g.classList.toggle('is-filtered', v !== ''); g.closest('.hm-sec').hidden = !g.querySelector('.ev-card:not([hidden])'); });
    none.hidden = any; fit();
  });
  // completed events: only the newest few at first (number set in the CSS); search still looks through all of them
  var done = document.querySelector('.ev-grid--done'), all = document.querySelector('.ev-all');
  if (done.children.length > 4) {
    done.classList.add('is-short'); all.hidden = false;
    all.firstElementChild.onclick = function () { done.classList.remove('is-short'); all.remove(); fit(); };
  }
  window.addEventListener('resize', fit); window.addEventListener('load', fit); fit();
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
