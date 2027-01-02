<?php
$page = [
    'title'               => 'Careers - Current Job Vacancies | Elite Furnaces',
    'description'         => 'Elite Furnaces offers dynamic careers in thermal systems, R&D, manufacturing, and global support. Join our expert team today and shape the future of innovation.',
    'keywords'            => 'furnaces, elite thermal, elite UK, elite thermal systems uk, tube furnaces, tube furnace, industrial furnaces, laboratory furnaces, muffle furnaces, kilns, laboratory ovens, thermal analysers, coal and coke, elite, furnaces uk',
    'image'               => 'https://elitefurnaces.com/assets/images/careers.webp',
    'og_description'      => 'Join Our Team at Elite, where Innovations meets Excellence.',
    'twitter_description' => 'Join Our Team at Elite, where Innovations meets Excellence.',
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
            "name": "Careers",
            "item": "https://elitefurnaces.com/careers"
        }
    ]
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Careers",
    "url": "https://elitefurnaces.com/careers",
    "description": "Explore career opportunities with Elite Thermal Systems Ltd and join our growing team of thermal engineering professionals.",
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
// Title, type, place, text, demo? Only Sales Manager is a real vacancy. Replace or delete the demo jobs before going live.
$jobs = [
    ['Sales Manager', 'Full Time', 'UK', 'Having Experience in selling Laboratory Instruments/ Furnaces &amp; Equipment.', false],
    ['Furnace Design Engineer', 'Full Time', 'UK', 'Demo text. Design standard and custom furnaces and prepare drawings for the workshop.', true],
    ['Service Engineer', 'Full Time', 'UK', 'Demo text. Install, calibrate and repair furnaces and ovens at customer sites.', true],
    ['Electrical Assembly Technician', 'Full Time', 'UK', 'Demo text. Wire control panels and test finished furnaces before delivery.', true],
];
// DEMO job descriptions, same order as $jobs: [what you will do], [what you need]. All of them are placeholder text, Sales Manager included.
$descriptions = [
    [['Find new customers for furnaces, ovens and analysers', 'Prepare quotations and follow up enquiries', 'Visit customers and exhibitions'], ['Experience in selling laboratory instruments, furnaces or equipment', 'Clear written and spoken English', 'Full driving licence']],
    [['Design standard and custom furnaces', 'Prepare drawings and parts lists for the workshop', 'Support production and testing'], ['Experience in mechanical or thermal design', 'Good knowledge of CAD software', 'Able to work with customers and the workshop']],
    [['Install furnaces and ovens at customer sites', 'Carry out calibration, maintenance and repairs', 'Write a short service report after each visit'], ['Electrical or mechanical experience', 'Willing to travel', 'Full driving licence']],
    [['Wire control panels from drawings', 'Fit heating elements, thermocouples and controllers', 'Test finished furnaces before delivery'], ['Experience in electrical assembly', 'Able to read wiring diagrams', 'Careful and safe way of working']],
];
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--short in-person in-lap">
    <picture><img class="hm-video" src="<?= $img ?>careers-banners.jpg" alt=""></picture>
    <?php hero_crumbs('Careers'); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text"><h1>Careers</h1></div>
    </div>
  </section>

  <div class="hm-wrap cr-top">
    <div>
      <p>Current Job Vacancies</p>
      <h2>Join Our Team at Elite, where Innovations meets Excellence</h2>
    </div>
  </div>

  <section class="hm-sec cr-sec">
    <div class="hm-wrap">
      <ul class="cr-grid">
<?php foreach ($jobs as $n => [$title, $type, $place, $text, $demo]): ?>
        <li class="cr-job">
          <p class="cr-tags"><span><?= $type ?></span> <i class="fas fa-map-marker-alt" aria-hidden="true"></i> <?= $place ?><?php if ($demo): ?> <em>Demo</em><?php endif; ?></p>
          <h3><?= $title ?></h3>
          <p><?= $text ?></p>
          <div class="cr-btns">
            <button type="button" class="hm-btn hm-btn--red" data-job="<?= $title ?>" aria-haspopup="dialog" aria-label="Apply Now: <?= $title ?>">Apply Now</button>
            <button type="button" class="hm-btn hm-btn--line" data-jd="jd<?= $n ?>" aria-haspopup="dialog" aria-label="Job Description: <?= $title ?>">Job Description</button>
          </div>
        </li>
<?php endforeach; ?>
      </ul>
      <div class="cr-apply">
        <p>If you are interested in a long-term career with one of the leading Furnace Manufacturing companies in the UK, please email your CV to: <a href="mailto:elite@elitefurnaces.com">elite@elitefurnaces.com</a>.</p>
        <a class="hm-btn hm-btn--navy" href="contactus">Contact Us</a>
      </div>
    </div>
  </section>

<?php foreach ($jobs as $n => [$title, $type, $place, $text]): [$duties, $needs] = $descriptions[$n]; ?>
  <dialog class="cr-pop" id="jd<?= $n ?>" aria-labelledby="jdTitle<?= $n ?>">
    <div class="cr-pop__head">
      <div><p>Job Description</p><h2 id="jdTitle<?= $n ?>"><?= $title ?></h2></div>
      <button type="button" class="cr-pop__x" aria-label="Close"><i class="fas fa-times" aria-hidden="true"></i></button>
    </div>
    <div class="cr-jd">
      <p class="cr-tags"><span><?= $type ?></span> <i class="fas fa-map-marker-alt" aria-hidden="true"></i> <?= $place ?> <em>Demo text</em></p>
      <p><?= $text ?></p>
      <h3>What you will do</h3>
      <ul><?php foreach ($duties as $line): ?><li><?= $line ?></li><?php endforeach; ?></ul>
      <h3>What you need</h3>
      <ul><?php foreach ($needs as $line): ?><li><?= $line ?></li><?php endforeach; ?></ul>
    </div>
    <div class="cr-jd__foot"><button type="button" class="hm-btn hm-btn--red" data-job="<?= $title ?>">Apply Now</button></div>
  </dialog>
<?php endforeach; ?>

  <dialog class="cr-pop" id="applyPop" aria-labelledby="applyTitle">
    <div class="cr-pop__head">
      <div><p>Apply Now</p><h2 id="applyTitle"></h2></div>
      <button type="button" class="cr-pop__x" aria-label="Close"><i class="fas fa-times" aria-hidden="true"></i></button>
    </div>
    <!-- DEMO: this form is not connected. Nothing is sent or saved until it has somewhere to go. -->
    <form class="ct-form" id="applyForm">
      <input type="hidden" name="job">
      <p class="ct-field ct-field--full"><label for="apName">Name <span aria-hidden="true">*</span></label><input type="text" id="apName" name="name" maxlength="80" required autocomplete="name"></p>
      <p class="ct-field"><label for="apEmail">Email <span aria-hidden="true">*</span></label><input type="email" id="apEmail" name="email" maxlength="100" required autocomplete="email"></p>
      <p class="ct-field"><label for="apPhone">Phone Number <span aria-hidden="true">*</span></label><input type="tel" id="apPhone" name="phone" maxlength="30" required autocomplete="tel"></p>
      <div class="ct-field ct-field--full">
        <label for="apResume">Resume <span aria-hidden="true">*</span></label>
        <div class="cr-file"><i class="fas fa-file-upload" aria-hidden="true"></i><span><b>Choose file</b><small>PDF or Word, up to 5 MB</small></span><input type="file" id="apResume" name="resume" accept=".pdf,.doc,.docx" required aria-describedby="apError"></div>
        <p class="cr-error" id="apError" role="alert" hidden></p>
      </div>
      <p class="ct-field ct-field--full"><label for="apMessage">Message</label><textarea id="apMessage" name="message" rows="3"></textarea></p>
      <p class="ct-agree">By submitting, you agree to our <a href="privacy-policy" target="_blank">Privacy Policy</a>.</p>
      <div class="ct-send"><button type="submit" class="hm-btn hm-btn--red">Submit</button></div>
    </form>
    <div class="cr-done" role="status" tabindex="-1" hidden><i class="fas fa-info" aria-hidden="true"></i><h3>Demo only</h3><p>The form works, but your application was not sent. It still has to be connected.</p></div>
  </dialog>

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
  var pop = document.getElementById('applyPop'), form = document.getElementById('applyForm'), done = pop.querySelector('.cr-done');
  var file = document.getElementById('apResume'), name = pop.querySelector('.cr-file b'), error = document.getElementById('apError');
  function checkFile() {
    var f = file.files[0], msg = '';
    if (f && !/\.(pdf|docx?)$/i.test(f.name)) msg = 'Please choose a PDF or Word file.';
    else if (f && f.size > 5 * 1024 * 1024) msg = 'This file is larger than 5 MB.';
    name.textContent = f ? f.name : 'Choose file';
    error.textContent = msg; error.hidden = !msg; file.setCustomValidity(msg);
  }
  document.querySelectorAll('[data-job]').forEach(function (b) {
    b.addEventListener('click', function () {
      var from = b.closest('dialog');
      if (from) from.close();
      if (!done.hidden) { form.reset(); checkFile(); }
      form.hidden = false; done.hidden = true;
      form.elements.job.value = document.getElementById('applyTitle').textContent = b.dataset.job;
      pop.showModal(); pop.scrollTop = 0;
      document.getElementById('apName').focus();
    });
  });
  file.addEventListener('change', checkFile);
  document.querySelectorAll('[data-jd]').forEach(function (b) {
    b.addEventListener('click', function () { var d = document.getElementById(b.dataset.jd); d.showModal(); d.scrollTop = 0; });
  });
  document.querySelectorAll('.cr-pop').forEach(function (d) {
    d.querySelector('.cr-pop__x').addEventListener('click', function () { d.close(); });
    // close only when the press starts on the dark area, so selecting text in a box never closes it
    d.addEventListener('mousedown', function (e) { if (e.target === d) d.close(); });
  });
  form.addEventListener('submit', function (e) { e.preventDefault(); form.hidden = true; done.hidden = false; done.focus(); });
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
