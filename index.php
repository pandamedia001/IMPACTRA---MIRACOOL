<?php
declare(strict_types=1);
// IMPACTRA public homepage starter.
// Replace image files in /assets/images/ using the filenames listed in IMAGE-GUIDE.txt.
$siteName = 'IMPACTRA';
$tagline = 'Igniting Potential. Transforming Lives.';
$services = [
  ['title'=>'Rent Relief','desc'=>'Explore available support programmes for eligible rent-related needs.','image'=>'rent-relief.jpg','tone'=>'navy','icon'=>'⌂'],
  ['title'=>'Anonymous Aid','desc'=>'Discover support pathways for essential needs and urgent challenges.','image'=>'anonymous-aid.jpg','tone'=>'red','icon'=>'♡'],
  ['title'=>'Scholarships','desc'=>'Find educational support opportunities and application information.','image'=>'scholarship.jpg','tone'=>'gold','icon'=>'✦'],
  ['title'=>'Workline','desc'=>'Explore work opportunities and programme announcements.','image'=>'workline.jpg','tone'=>'green','icon'=>'↗'],
  ['title'=>'Food & Rewards','desc'=>'See food-related activities, submissions and eligible reward programmes.','image'=>'food-rewards.jpg','tone'=>'red','icon'=>'♧'],
  ['title'=>'Gifts & Rewards','desc'=>'Browse available gifts, rewards and claim instructions.','image'=>'gifts.jpg','tone'=>'navy','icon'=>'◇'],
  ['title'=>'Visibility Boost','desc'=>'Learn how eligible community stories and support requests may be shared.','image'=>'visibility-boost.jpg','tone'=>'gold','icon'=>'◎'],
  ['title'=>'Community Tasks','desc'=>'Discover community activities and their published participation rules.','image'=>'community-tasks.jpg','tone'=>'green','icon'=>'☷'],
];
$faqs = [
  ['What is IMPACTRA?','IMPACTRA is a digital ecosystem bringing together support programmes, learning, work opportunities, rewards and community initiatives.'],
  ['How do I apply for support?','Create an account when registration is available, review the programme requirements, and submit the relevant application. Approval and funding depend on each programme’s published criteria and available resources.'],
  ['How do gifts and rewards work?','Each gift or reward programme will display its eligibility rules, availability and claim steps. Only rewards confirmed in your account should be treated as approved.'],
  ['Can I track an application?','The member area is planned to show application progress and updates once account services are launched.'],
  ['Does joining guarantee financial assistance?','No. Applications are subject to eligibility checks, programme rules, verification and available funding.'],
];
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function image_url(string $file): string { return 'assets/images/' . rawurlencode($file); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#fff8e9">
  <meta name="description" content="Explore support programmes, learning, work opportunities, gifts and community initiatives with IMPACTRA.">
  <title>IMPACTRA — <?= e($tagline) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php" aria-label="IMPACTRA home">
    <img src="<?= e(image_url('logo.png')) ?>" alt="IMPACTRA logo" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
    <span class="logo-fallback" aria-hidden="true">I</span>
    <span class="brand-word">IMPACTRA</span>
  </a>
  <nav class="desktop-nav" aria-label="Main navigation">
    <a href="#about">About</a><a href="#ecosystem">Our ecosystem</a><a href="#how">How it works</a><a href="#faq">FAQs</a>
  </nav>
  <div class="header-actions">
    <a class="btn btn-navy btn-small" href="register.php">Get started <span>↗</span></a>
    <button class="menu-toggle" aria-label="Open menu" aria-expanded="false"><i></i><i></i><i></i></button>
  </div>
  <div class="mobile-menu" hidden>
    <a href="#about">About us</a><a href="#ecosystem">Our ecosystem</a><a href="#how">How it works</a>
    <a href="contact.php">Contact</a><a href="privacy.php">Privacy policy</a><a href="refund.php">Refund policy</a>
  </div>
</header>

<main>
<section class="hero section-wrap">
  <div class="hero-copy">
    <div class="eyebrow"><span class="eyebrow-dot"></span> ONE ECOSYSTEM. MORE POSSIBILITIES.</div>
    <h1>Opportunity should <em>reach</em> everyone.</h1>
    <p class="hero-lead">A connected ecosystem for support, learning, work opportunities, gifts and community impact — designed to help people move forward.</p>
    <div class="hero-buttons">
      <a class="btn btn-red" href="register.php">Get started <span>↗</span></a>
      <a class="btn btn-outline" href="#ecosystem">Explore IMPACTRA <span>↓</span></a>
    </div>
    <div class="hero-note"><span class="note-mark">✳</span><span>Igniting Potential. Transforming Lives.</span></div>
  </div>
  <div class="hero-visual">
    <div class="hero-image-frame">
      <img src="<?= e(image_url('hero1.jpg')) ?>" alt="IMPACTRA community and opportunities" onerror="this.style.display='none';this.parentElement.classList.add('image-empty')">
      <div class="image-placeholder"><span class="placeholder-icon">✳</span><b>Hero image</b><small>Upload <code>hero1.jpg</code></small></div>
      <div class="hero-image-label"><span class="label-pulse"></span> PEOPLE · PURPOSE · POSSIBILITY</div>
    </div>
    <div class="floating-card float-top"><span class="float-icon green">✦</span><span><b>Learn & grow</b><small>Skills and opportunity</small></span></div>
    <div class="floating-card float-bottom"><span class="float-icon red">♡</span><span><b>Support that matters</b><small>Community-led impact</small></span></div>
    <div class="hero-orbit"></div>
  </div>
  <div class="hero-bottom-line"><span>01 / THE IMPACTRA ECOSYSTEM</span><span>SCROLL TO EXPLORE ↓</span></div>
</section>

<section class="ticker" aria-label="IMPACTRA services"><div class="ticker-track"><span>SUPPORT</span>✳<span>LEARN</span>✳<span>WORK</span>✳<span>GROW</span>✳<span>GIVE</span>✳<span>TRANSFORM</span>✳<span>SUPPORT</span>✳<span>LEARN</span>✳<span>WORK</span>✳<span>GROW</span>✳<span>GIVE</span>✳<span>TRANSFORM</span></div></section>

<section class="intro section-wrap" id="about">
  <div class="section-kicker">01 — WHO WE ARE</div>
  <div class="intro-grid">
    <h2>More than a platform.<br><span>A place to move forward.</span></h2>
    <div class="intro-text"><p>IMPACTRA brings different kinds of opportunity into one connected digital environment. From support programmes and scholarships to work, learning and rewards, our goal is to make it easier to discover pathways that can make a meaningful difference.</p><a class="text-link" href="about.php">Discover our story <span>↗</span></a></div>
  </div>
</section>

<section class="ecosystem section-wrap" id="ecosystem">
  <div class="section-heading">
    <div><div class="section-kicker">02 — EXPLORE THE ECOSYSTEM</div><h2>One home. <span>Many possibilities.</span></h2></div>
    <p>Explore the areas of IMPACTRA and find the programmes that match what you’re looking for.</p>
  </div>
  <div class="service-grid">
  <?php foreach ($services as $i => $service): ?>
    <article class="service-card">
      <div class="service-image <?= e($service['tone']) ?>">
        <img src="<?= e(image_url($service['image'])) ?>" alt="<?= e($service['title']) ?>" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('image-empty')">
        <div class="image-placeholder"><span><?= e($service['icon']) ?></span><small>Upload <?= e($service['image']) ?></small></div>
        <span class="service-number"><?= sprintf('%02d', $i + 1) ?></span>
      </div>
      <div class="service-info"><div><h3><?= e($service['title']) ?></h3><p><?= e($service['desc']) ?></p></div><a href="register.php" aria-label="Explore <?= e($service['title']) ?>">↗</a></div>
    </article>
  <?php endforeach; ?>
  </div>
</section>

<section class="feature-band section-wrap" id="how">
  <div class="feature-copy"><div class="section-kicker light">03 — GETTING STARTED</div><h2>Your next step<br>starts <em>here.</em></h2><p>Getting started is simple. Explore the ecosystem, understand the requirements of a programme, then follow its application or participation steps.</p><a class="btn btn-cream" href="register.php">Join the ecosystem <span>↗</span></a></div>
  <div class="steps">
    <div class="step"><span>01</span><div><h3>Create your account</h3><p>Set up your member profile when registration opens.</p></div><b>↗</b></div>
    <div class="step"><span>02</span><div><h3>Explore opportunities</h3><p>Browse support, learning, work and reward programmes.</p></div><b>↗</b></div>
    <div class="step"><span>03</span><div><h3>Apply or participate</h3><p>Follow the requirements and submit the information requested.</p></div><b>↗</b></div>
    <div class="step"><span>04</span><div><h3>Follow your progress</h3><p>Check updates and decisions through the member experience.</p></div><b>↗</b></div>
  </div>
  <div class="feature-decoration">I</div>
</section>

<section class="quote-section section-wrap">
  <div class="quote-image">
    <img src="<?= e(image_url('community.jpg')) ?>" alt="IMPACTRA community" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('image-empty')">
    <div class="image-placeholder"><span>✳</span><b>Community image</b><small>Upload community.jpg</small></div>
  </div>
  <div class="quote-copy"><div class="section-kicker">04 — OUR PURPOSE</div><div class="quote-mark">“</div><h2>When people have access to opportunity, <em>possibility grows.</em></h2><p>We believe meaningful progress begins when people can discover support, build skills and connect with opportunities.</p><span class="quote-signature">THE IMPACTRA VISION</span></div>
</section>

<section class="testimonials section-wrap">
  <div class="section-heading"><div><div class="section-kicker">05 — COMMUNITY VOICES</div><h2>Stories make the <span>impact real.</span></h2></div><p>Real member experiences can appear here once verified and approved for publication.</p></div>
  <div class="testimonial-placeholder"><div class="testimonial-avatar">✳</div><div><b>Your community stories belong here.</b><p>Upload approved testimonial images and add verified member feedback when available.</p></div><span class="testimonial-tag">MEMBER STORIES</span></div>
</section>

<section class="faq-section section-wrap" id="faq">
  <div class="faq-heading"><div class="section-kicker">06 — GOOD TO KNOW</div><h2>Questions?<br><span>We’ve got answers.</span></h2><p>Find out more about the IMPACTRA ecosystem.</p><a class="text-link" href="contact.php">Still need help? Contact us ↗</a></div>
  <div class="faq-list">
    <?php foreach ($faqs as $i => $faq): ?>
    <details class="faq-item" <?= $i === 0 ? 'open' : '' ?>><summary><span><?= e($faq[0]) ?></span><b>+</b></summary><p><?= e($faq[1]) ?></p></details>
    <?php endforeach; ?>
  </div>
</section>

<section class="cta-section section-wrap">
  <div class="cta-orb"></div><div class="section-kicker light">YOUR JOURNEY. YOUR POSSIBILITIES.</div><h2>Let’s make room<br>for <em>what’s possible.</em></h2><p>Discover the IMPACTRA ecosystem and take your next step.</p><a class="btn btn-cream" href="register.php">Get started <span>↗</span></a>
</section>
</main>

<footer class="site-footer">
  <div class="footer-main">
    <div class="footer-brand"><a class="brand" href="index.php"><img src="<?= e(image_url('logo.png')) ?>" alt="IMPACTRA logo" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"><span class="logo-fallback">I</span><span class="brand-word">IMPACTRA</span></a><p>Igniting Potential.<br>Transforming Lives.</p></div>
    <div class="footer-column"><b>Explore</b><a href="#ecosystem">Our ecosystem</a><a href="#how">How it works</a><a href="about.php">About us</a></div>
    <div class="footer-column"><b>Information</b><a href="contact.php">Contact us</a><a href="privacy.php">Privacy policy</a><a href="refund.php">Refund policy</a><a href="terms.php">Terms & conditions</a></div>
    <div class="footer-column"><b>Get in touch</b><a href="mailto:info@impactra.example">Email: add official email</a><span>Location: add official address</span><span>Support: add official phone</span></div>
  </div>
  <div class="footer-bottom"><span>© <?= date('Y') ?> IMPACTRA. All rights reserved.</span><span>Built around people. Driven by possibility.</span></div>
</footer>
<script src="assets/js/main.js"></script>
</body>
</html>
