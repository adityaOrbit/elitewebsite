<?php
$page = [
    'title'       => 'Terms of Use | Elite Furnaces',
    'description' => 'Terms that apply when you use the Elite Furnaces website, elitefurnaces.com.',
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
            "name": "Terms of Use",
            "item": "https://elitefurnaces.com/terms-of-use"
        }
    ]
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Terms of Use",
    "url": "https://elitefurnaces.com/terms-of-use",
    "description": "Terms that apply when you use the Elite Furnaces website, elitefurnaces.com.",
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
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--short in-lap lg-hero">
    <picture><img class="hm-video" src="assets/images/home/building-wide.webp" alt=""></picture>
    <?php hero_crumbs('Terms of Use'); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text"><h1>Terms of Use</h1></div>
    </div>
  </section>

  <div class="hm-wrap">
    <article class="lg-doc">
        <p class="lg-date"><strong>Last updated: 29 December 2026</strong></p>
        <p>These terms apply when you use the Elite Furnaces website, elitefurnaces.com. Please read them before you use the site. If you do not agree with them, please do not use it.</p>
        <h2>Who are we?</h2>
        <p>Elite Furnaces is a trading name of Elite Thermal Systems Limited, a company registered in England and Wales.</p>
        <ul>
          <li><strong>Company number:</strong> 03679821</li>
          <li><strong>Registered office:</strong> Units F1-F2 and F3, Welland Business Park, Valley Way, Market Harborough, Leicestershire, LE16 7PS, United Kingdom</li>
          <li><strong>Email:</strong> <a href="mailto:contact@elitefurnaces.com">contact@elitefurnaces.com</a></li>
          <li><strong>Phone:</strong> <a href="tel:+441858469834">+44 (0)1858 469834</a></li>
        </ul>
        <h2>How can you use our website?</h2>
        <p>You can view our pages and download our catalogues to learn about our products and services. Please do not:</p>
        <ul>
          <li>use the site in a way that breaks the law</li>
          <li>try to gain access to our site, forms or systems without permission</li>
          <li>send viruses, spam or other harmful material</li>
          <li>copy large parts of the site or collect its data automatically without our permission. This does not apply to normal search engines or AI search tools</li>
        </ul>
        <h2>Who owns the content?</h2>
        <p>We, or the companies that license it to us, own the text, photos, drawings, logos and documents on this site. You can print or download them for your own use or to share within your organisation when considering our products. Please ask us before you use them for anything else, such as publishing them or using them to sell other products.</p>
        <h2>Is the product information exact?</h2>
        <p>We take care to keep the site accurate, but it is for general information only. Products change, and photos may show optional features or a different model. Temperatures, sizes and other specifications may also change.</p>
        <p>Please confirm the details with us before you order. The specification in our written quotation or order confirmation is the one that applies.</p>
        <h2>Can you order through this website?</h2>
        <p>No. You can use the site to send an enquiry or ask for a quote, but this does not create a contract. Orders are covered by the terms we agree with you in writing, not by these Terms of Use.</p>
        <h2>Are we responsible for other websites?</h2>
        <p>Our site links to other websites and services, such as WhatsApp. We do not control them and are not responsible for their content. A link does not mean we recommend them.</p>
        <h2>Will the site always be available?</h2>
        <p>We try to keep the site working and secure, but we cannot promise that it will always be available or free from errors or viruses. We may change or remove any part of it at any time.</p>
        <h2>What is our responsibility to you?</h2>
        <p>Nothing in these terms limits our responsibility where the law does not allow it. This includes death or personal injury caused by our negligence, and fraud.</p>
        <p>If you use the site for business, we are not responsible for loss of profit, business or data, or for any indirect loss, that comes from using the site or relying on its general information.</p>
        <p>If you use the site as a consumer, your legal rights are not affected.</p>
        <p>This section is about the website only. It does not change our responsibility for products or services you buy from us.</p>
        <h2>How do we use your personal information?</h2>
        <p>Our <a href="privacy-policy">Privacy Policy</a> explains what we collect, why, and what rights you have. It also covers cookies.</p>
        <h2>Which law applies?</h2>
        <p>The law of England and Wales applies to these terms, and its courts will deal with any dispute. If you are a consumer living elsewhere in the UK, you can also use your local courts.</p>
        <h2>Will these terms change?</h2>
        <p>We may update them from time to time. The latest version will always be on this page, with the date at the top.</p>
        <h2>Questions?</h2>
        <p>Email <a href="mailto:contact@elitefurnaces.com">contact@elitefurnaces.com</a> or call <a href="tel:+441858469834">+44 (0)1858 469834</a>.</p>
    </article>
  </div>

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
<?php require __DIR__ . '/includes/footer.php'; ?>
