<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Advanced Communication Systems</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <link rel="stylesheet" href="styles.css">

</head>


<body>
  <!-- Page Loader -->
  <div class="loader" id="page-loader">
    <div class="inner one"></div>
    <div class="inner two"></div>
    <div class="inner three"></div>
  </div>
  <header class="header">
    <div class="container">
      <div class="logo">
        <img src="./images/logo.jpg" alt="logo">
      </div>

      <nav class="menu">
        <ul class="main-menu">
          <li><a href="./index.php" class="active">Home</a></li>
          <li><a href="About.php">About Us</a></li>

          <li class="has-submenu">
            <div class="submenu-toggle">
              <a href="Services.php">Services</a>
              <button class="submenu-btn"><i class="fa fa-chevron-down"></i></button>
            </div>
            <ul class="submenu">
              <li><a href="Training.php">Training</a></li>
              <li><a href="Installation.php">Installations</a></li>
              <li><a href="Networking.php">Networking</a></li>
              <li><a href="Communication.php">Unified Communications</a></li>
              <li><a href="Cyber.php">Cybersecurity</a></li>
              <li><a href="Project.php">Project Management</a></li>
              <li><a href="Support.php">Managed Services and IT Support</a></li>
            </ul>
          </li>

          <li class="has-submenu">
            <div class="submenu-toggle">
              <a href="./products.php">Products</a>
              <button class="submenu-btn"><i class="fa fa-chevron-down"></i></button>
            </div>
            <ul class="submenu">
              <li><a href="pbx.php">IP PBX</a></li>
              <li><a href="./gateways.php">IP Gateways</a></li>
              <li><a href="./ipphones.php">IP Phones</a></li>
            </ul>
          </li>

          <li><a href="./Contact.php">Contact Us</a></li>
        </ul>
      </nav>

      <div class="header-right">
        <button type="button" class="search-btn icon-btn"><i class="fa-solid fa-search"></i></button>
        <button type="button" class="cart-btn icon-btn  icon-btn-cart"><i class="fa-solid fa-shopping-cart"></i></button>
        <button type="button" class="open-menu-btn">
          <span class="line1"></span>
          <span class="line1"></span>
          <span class="line1"></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Search Bar -->
  <div class="search-bar-wrapper" id="searchBar">
    <form class="search-bar">
      <input type="text" placeholder="Search..." />
      <button type="submit"><i class="fa fa-search"></i></button>
      <button type="button" class="close-search-bar"><i class="fa fa-times"></i></button>
    </form>
  </div>

  <!-- Cart Sidebar -->
  <div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
      <h3>Your Cart</h3>
      <button class="close-cart"><i class="fa fa-times"></i></button>
    </div>
    <div class="cart-content">
      <div class="cart-item">
        <p><strong>Mikrotik Router 1</strong></p>
        <p>Qty: 2</p>
        <p>$420.00</p>
      </div>
      <div class="cart-item">
        <p><strong>IP Gateway X100</strong></p>
        <p>Qty: 1</p>
        <p>$200.00</p>
      </div>
      <hr />
      <div class="cart-total">
        <p><strong>Total:</strong> $480.00</p>
      </div>
    </div>
  </div>

  <!-- Home Section with Carousel -->
  <section class="home_section">
    <div class="home-content container">
      <div class="welcome-text">
        <h1>Welcome to Advanced Communication Systems</h1>
        <p>Empowering Businesses Through Seamless IT Solutions</p>
      </div>

      <div class="carousel">
        <div class="carousel-track">
          <!-- Slide 1 -->
          <div class="carousel-slide">
            <img src="./images/ai1.png" alt="Managed IT">
            <div class="slide-overlay">
              <button class="slide-nav-btn prev-slide-btn" aria-label="Previous slide">&#10094;</button>
              <div class="slide-content">
                <h3>Managed Services</h3>
                <p>We deliver expert engineering, SLA-backed support, troubleshooting, and consulting to keep your business connected and productive.</p>
              </div>
              <button class="slide-nav-btn next-slide-btn" aria-label="Next slide">&#10095;</button>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="carousel-slide">
            <img src="./images/ai2.jpeg" alt="Networking">
            <div class="slide-overlay">
              <button class="slide-nav-btn prev-slide-btn" aria-label="Previous slide">&#10094;</button>
              <div class="slide-content">
                <h3>Network Solutions</h3>
                <p>Robust LAN/WAN/Wireless infrastructure design and implementation to support seamless, high-speed business connectivity.</p>
              </div>
              <button class="slide-nav-btn next-slide-btn" aria-label="Next slide">&#10095;</button>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="carousel-slide">
            <img src="./images/ai3.jpeg" alt="Linux Red Hat">
            <div class="slide-overlay">
              <button class="slide-nav-btn prev-slide-btn" aria-label="Previous slide">&#10094;</button>
              <div class="slide-content">
                <h3>Linux Red Hat</h3>
                <p>Enterprise-grade Linux solutions including virtualization, automation, storage, and secure infrastructure with Red Hat technologies.</p>
              </div>
              <button class="slide-nav-btn next-slide-btn" aria-label="Next slide">&#10095;</button>
            </div>
          </div>

          <!-- Additional slides... -->
          <div class="carousel-slide">
            <img src="./images/unf.jpg" alt="Unified Communications">
            <div class="slide-overlay">
              <button class="slide-nav-btn prev-slide-btn" aria-label="Previous slide">&#10094;</button>
              <div class="slide-content">
                <h3>Unified Communications</h3>
                <p>Empowering collaboration with IP Telephony, Microsoft Teams integration, video conferencing, and unified communication platforms.</p>
              </div>
              <button class="slide-nav-btn next-slide-btn" aria-label="Next slide">&#10095;</button>
            </div>
          </div>

          <div class="carousel-slide">
            <img src="./images/aboutuscyber.webp" alt="Cybersecurity">
            <div class="slide-overlay">
              <button class="slide-nav-btn prev-slide-btn" aria-label="Previous slide">&#10094;</button>
              <div class="slide-content">
                <h3>Cybersecurity</h3>
                <p>Protect your digital assets with next-gen firewalls, endpoint security, threat intelligence, and compliance-driven defense strategies.</p>
              </div>
              <button class="slide-nav-btn next-slide-btn" aria-label="Next slide">&#10095;</button>
            </div>
          </div>

          <div class="carousel-slide">
            <img src="./images/pgm2.jpg" alt="Project Management">
            <div class="slide-overlay">
              <button class="slide-nav-btn prev-slide-btn" aria-label="Previous slide">&#10094;</button>
              <div class="slide-content">
                <h3>Project Management</h3>
                <p>We ensure successful IT project execution with structured planning, risk mitigation, resource optimization, and on-time delivery.</p>
              </div>
              <button class="slide-nav-btn next-slide-btn" aria-label="Next slide">&#10095;</button>
            </div>
          </div>

          <div class="carousel-slide">
            <img src="./images/aboutuslinux2.jpg" alt="Training Programs">
            <div class="slide-overlay">
              <button class="slide-nav-btn prev-slide-btn" aria-label="Previous slide">&#10094;</button>
              <div class="slide-content">
                <h3>IT Training & Certification</h3>
<p>Master Red Hat Linux, Ansible, Kubernetes, DevOps, OpenShift, AWS, Terraform, Cloud, and Atlassian tools with hands-on labs and expert-led certification training.</p>

              </div>
              <button class="slide-nav-btn next-slide-btn" aria-label="Next slide">&#10095;</button>
            </div>
          </div>
        </div>

        <div class="carousel-controls">
          <button id="pauseBtn">Pause</button>
          <button id="resumeBtn" disabled>Resume</button>
        </div>
      </div>
    </div>
  </section>

  <section class="about_us">
    <h1 class="styled-about-heading">
      <span class="letter-a">A</span>
      <span class="letter-b">B</span>
      <span class="letter-o">O</span>
      <span class="letter-u">U</span>
      <span class="letter-t">T</span>
      <span class="space">&nbsp;</span>
      <span class="letter-u2">U</span>
      <span class="letter-s">S</span>
    </h1>

    <div class="about-container container">

      <!-- Text Card -->
      <div class="about-card about-text">
        <h2>About Our Company</h2>
        <p>
          Advanced Communication Systems (ACS) is a privately owned telecom company in Harare, licensed by POTRAZ to supply and install telecom equipment.

          Founded in 1999, ACS offers tailored communication and business solutions for enterprises of all sizes, helping clients stay competitive.

          Our expertise and focus on evolving ICT trends ensure clients benefit from the latest technologies.
        </p>
        <a href="./About.php" class="about-more-btn">Learn More</a>
      </div>

      <!-- Image Card -->
      <div class="about-card about-image">
        <div class="slider">
          <img src="./images/aboutusict.jpg" alt="Slide 1" class="active-slide">
          <img src="./images/aboutict2.jpg" alt="Slide 2">
          <img src="./images/aboutuslinux2.jpg" alt="Slide 3">
          <img src="./images/aboutusdatac.jpg" alt="Slide 4">
          <img src="./images/aboutuscyber.webp" alt="Slide 5">
          <img src="./images/aboutict2.jpg" alt="Slide 2">
          <img src="./images/aboutuslinux2.jpg" alt="Slide 3">
          <img src="./images/aboutusdatac.jpg" alt="Slide 4">
          <img src="./images/aboutuscyber.webp" alt="Slide 5">
          <img src="./images/aboutict2.jpg" alt="Slide 2">
          <img src="./images/aboutuslinux2.jpg" alt="Slide 3">
          <img src="./images/aboutusdatac.jpg" alt="Slide 4">
          <img src="./images/aboutuscyber.webp" alt="Slide 5">
          <img src="./images/aboutict2.jpg" alt="Slide 2">
          <img src="./images/aboutuslinux2.jpg" alt="Slide 3">
          <img src="./images/aboutusdatac.jpg" alt="Slide 4">
          <img src="./images/aboutuscyber.webp" alt="Slide 5">
          <img src="./images/aboutict2.jpg" alt="Slide 2">
          <img src="./images/aboutuslinux2.jpg" alt="Slide 3">
          <img src="./images/aboutusdatac.jpg" alt="Slide 4">
          <img src="./images/aboutuscyber.webp" alt="Slide 5">
          <img src="./images/aboutict2.jpg" alt="Slide 2">
          <img src="./images/aboutuslinux2.jpg" alt="Slide 3">
          <img src="./images/aboutusdatac.jpg" alt="Slide 4">
          <img src="./images/aboutuscyber.webp" alt="Slide 5">
          <img src="./images/aboutict2.jpg" alt="Slide 2">
          <img src="./images/aboutuslinux2.jpg" alt="Slide 3">
          <img src="./images/aboutusdatac.jpg" alt="Slide 4">
          <img src="./images/aboutuscyber.webp" alt="Slide 5">
          <img src="./images/aboutict2.jpg" alt="Slide 2">
          <img src="./images/aboutuslinux2.jpg" alt="Slide 3">
          <img src="./images/aboutusdatac.jpg" alt="Slide 4">
          <img src="./images/aboutuscyber.webp" alt="Slide 5">
        </div>
      </div>

    </div>




    <section class="services-section">
      <h2 class="section-title">Our Services</h2>
      <div class="services-container container">

        <!-- IT Training -->
        <div class="service-card" style="background-image: url('./images/aboutuslinux2.jpg');">
          <h3 class="service-name">IT Training & Certification</h3>
          <p class="service-description service-description-top">Advance your career with hands-on training and industry-recognized certifications in key IT domains.</p>
          <div class="overlay">
            <p>Expert-led courses in Linux, DevOps, AWS, Kubernetes, and more, complete with hands-on labs and real-world projects.</p>
            <div class="stars">★★★★★</div>
            <a href="#" class="learn-more-btn">Learn More</a>
          </div>
        </div>

        <!-- Installations -->
        <div class="service-card" style="background-image: url('./images/ins3.jpg');">
          <h3 class="service-name">Installations</h3>
          <p class="service-description service-description-top">Seamless deployment of servers, networks, and IT infrastructure customized for your business needs.</p>
          <div class="overlay">
            <p>Complete setup of IT infrastructure including servers, structured cabling, network devices, and communication systems.</p>
            <div class="stars">★★★★☆</div>
            <a href="#" class="learn-more-btn">Learn More</a>
          </div>
        </div>

        <!-- Networking -->
        <div class="service-card" style="background-image: url('./images/ai2.jpeg');">
          <h3 class="service-name">Networking</h3>
          <p class="service-description service-description-top">Designing and maintaining secure, high-speed wired and wireless networks for organizations of all sizes.</p>
          <div class="overlay">
            <p>Reliable LAN, WAN, and Wi-Fi network solutions built for speed, security, and scalability with modern network topologies.</p>
            <div class="stars">★★★★★</div>
            <a href="#" class="learn-more-btn">Learn More</a>
          </div>
        </div>

        <!-- Unified Communications -->
        <div class="service-card" style="background-image: url('./images/unf.jpg');">
          <h3 class="service-name">Unified Communications</h3>
          <p class="service-description service-description-top">Enhance collaboration with integrated voice, video, and chat systems that streamline communication.</p>
          <div class="overlay">
            <p>Comprehensive platforms that unify calling, video conferencing, messaging, and contact centers for seamless operations.</p>
            <div class="stars">★★★★☆</div>
            <a href="#" class="learn-more-btn">Learn More</a>
          </div>
        </div>

        <!-- Cybersecurity -->
        <div class="service-card" style="background-image: url('./images/aboutuscyber.webp');">
          <h3 class="service-name">Cybersecurity</h3>
          <p class="service-description service-description-top">Shield your systems and data from cyber threats through proactive protection and compliance strategies.</p>
          <div class="overlay">
            <p>Advanced protection using firewalls, endpoint security, intrusion detection, threat analytics, and regulatory compliance tools.</p>
            <div class="stars">★★★★★</div>
            <a href="#" class="learn-more-btn">Learn More</a>
          </div>
        </div>

        <!-- Project Management -->
        <div class="service-card" style="background-image: url('./images/pgm2.jpg');">
          <h3 class="service-name">Project Management</h3>
          <p class="service-description service-description-top">Delivering technology projects efficiently with agile planning, milestone tracking, and quality control.</p>
          <div class="overlay">
            <p>Structured execution of IT projects using agile and hybrid methods to meet scope, budget, and timeline expectations.</p>
            <div class="stars">★★★★☆</div>
            <a href="#" class="learn-more-btn">Learn More</a>
          </div>
        </div>

        <!-- Managed Services -->
        <div class="service-card" style="background-image: url('./images/ai1.png');">
          <h3 class="service-name">Managed Services & Support</h3>
          <p class="service-description service-description-top">End-to-end IT management, monitoring, and 24/7 expert support to keep your systems running smoothly.</p>
          <div class="overlay">
            <p>Proactive support with SLA-backed solutions, system monitoring, patch management, and responsive issue resolution.</p>
            <div class="stars">★★★★★</div>
            <a href="#" class="learn-more-btn">Learn More</a>
          </div>
        </div>

      </div>
    </section>





    <section class="products">
      <h2>Our Products</h2>
      <div class="product-cards">

        <article class="product-card" data-product-id="1">
          <img src="./images/yealinkdectp.jpeg" alt="Yealink IP Phones" />
          <h3>Yealink IP Phones</h3>
          <div class="price-likes">

          </div>
          <div class="stars" role="radiogroup" aria-label="Rate Yealink IP Phones">
            <span class="star" data-value="1" role="radio" aria-checked="false" tabindex="0">★</span>
            <span class="star" data-value="2" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="3" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="4" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="5" role="radio" aria-checked="false" tabindex="-1">★</span>
          </div>
          <div class="product-info">
            <p>Entry-level to executive desk phones (SIP-T Series) & smart media phones.</p>
            <a href="/products/yealink-ip-phones" class="learn-more">Learn More →</a>
          </div>
        </article>

        <article class="product-card" data-product-id="2">
          <img src="./images/vidcon.jpg" alt="Yealink Video Conferencing" />
          <h3>Yealink Video Conferencing</h3>
          <div class="price-likes">

          </div>
          <div class="stars" role="radiogroup" aria-label="Rate Yealink Video Conferencing">
            <span class="star" data-value="1" role="radio" aria-checked="false" tabindex="0">★</span>
            <span class="star" data-value="2" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="3" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="4" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="5" role="radio" aria-checked="false" tabindex="-1">★</span>
          </div>
          <div class="product-info">
            <p>MeetingBar A20/A30, Microsoft Teams Room Systems, UVC cameras & more.</p>
            <a href="/products/yealink-video-conferencing" class="learn-more">Learn More →</a>
          </div>
        </article>

        <article class="product-card" data-product-id="3">
          <img src="./images/fannvv.jpeg" alt="Fanvil IP Phones" />
          <h3>Fanvil IP Phones</h3>
          <div class="price-likes">

          </div>
          <div class="stars" role="radiogroup" aria-label="Rate Fanvil IP Phones">
            <span class="star" data-value="1" role="radio" aria-checked="false" tabindex="0">★</span>
            <span class="star" data-value="2" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="3" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="4" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="5" role="radio" aria-checked="false" tabindex="-1">★</span>
          </div>
          <div class="product-info">
            <p>Entry-level to high-end models including hospitality phones.</p>
            <a href="/products/fanvil-ip-phones" class="learn-more">Learn More →</a>
          </div>
        </article>



        <article class="product-card" data-product-id="5">
          <img src="./images/headsetyeaster.jpeg" width="100" alt="Poly Headsets" />
          <h3>Poly Headsets</h3>
          <div class="price-likes">

          </div>
          <div class="stars" role="radiogroup" aria-label="Rate Poly Headsets">
            <span class="star" data-value="1" role="radio" aria-checked="false" tabindex="0">★</span>
            <span class="star" data-value="2" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="3" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="4" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="5" role="radio" aria-checked="false" tabindex="-1">★</span>
          </div>
          <div class="product-info">
            <p>Voyager, Blackwire, and Savi series headsets for professional use.</p>
            <a href="/products/poly-headsets" class="learn-more">Learn More →</a>
          </div>
        </article>

        <article class="product-card" data-product-id="6">
          <img src="./images/msodevices.jpg" alt="Microsoft Teams Devices" />
          <h3>Microsoft Teams Devices</h3>
          <div class="price-likes">

          </div>
          <div class="stars" role="radiogroup" aria-label="Rate Microsoft Teams Devices">
            <span class="star" data-value="1" role="radio" aria-checked="false" tabindex="0">★</span>
            <span class="star" data-value="2" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="3" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="4" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="5" role="radio" aria-checked="false" tabindex="-1">★</span>
          </div>
          <div class="product-info">
            <p>Teams-certified phones, headsets, and video collaboration bars.</p>
            <a href="/products/microsoft-teams" class="learn-more">Learn More →</a>
          </div>
        </article>

        <article class="product-card" data-product-id="7">
          <img src="./images/asterisk.jpeg" alt="Asterisk PBX Systems" />
          <h3>Asterisk, Kamailio, FreePBX Solutions</h3>
          <div class="price-likes">
          </div>
          <div class="stars" role="radiogroup" aria-label="Rate Asterisk PBX Solutions">
            <span class="star" data-value="1" role="radio" aria-checked="false" tabindex="0">★</span>
            <span class="star" data-value="2" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="3" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="4" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="5" role="radio" aria-checked="false" tabindex="-1">★</span>
          </div>
          <div class="product-info">
            <p>Open-source PBX platforms for voice, video, and unified communications.</p>
            <a href="/products/asterisk-kamailio-freepbx" class="learn-more">Learn More →</a>
          </div>
        </article>

        <article class="product-card" data-product-id="8">
          <img src="./images/24portyeaster.jpeg" alt="IP Gateways" />
          <h3>IP Gateways</h3>
          <div class="price-likes">
         
          </div>
          <div class="stars" role="radiogroup" aria-label="Rate IP Gateways">
            <span class="star" data-value="1" role="radio" aria-checked="false" tabindex="0">★</span>
            <span class="star" data-value="2" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="3" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="4" role="radio" aria-checked="false" tabindex="-1">★</span>
            <span class="star" data-value="5" role="radio" aria-checked="false" tabindex="-1">★</span>
          </div>
          <div class="product-info">
            <p>Reliable IP-to-PSTN and PSTN-to-IP gateway solutions for enterprise communication systems.</p>
            <a href="/products/ip-gateways" class="learn-more">Learn More →</a>
          </div>
        </article>


      </div>
    </section>

<section class="partners-logos-section">
  <h2 class="section-title">Our Technology Partners</h2>
  <div class="partners-grid">
    <div class="partner-logo"><img src="./images/redhatlogo22.png" width="200" alt="Red Hat Logo" /></div>
    <div class="partner-logo"><img src="./images/atlassian2logo.png" alt="Atlassian Logo" /></div>
    <div class="partner-logo"><img src="./images/yeaster2logoo.png" alt="Yeastar Logo" /></div>
    <div class="partner-logo"><img src="./images/yealink2logo.png" alt="Yealink Logo" /></div>
    <div class="partner-logo"><img src="./images/asterisk2logo.png" alt="Asterisk Logo" /></div>
    <div class="partner-logo"><img src="./images/jira2logo.png" alt="Jira Logo" /></div>
  </div>
</section>


    <section class="partners-section">
      <h2 class="section-title">Companies We Worked With</h2>
      <div class="slider">

        <!-- First row -->
        <div class="slide-track">
          <div class="slide"><img src="./images/rtg1.png" alt="RTG Logo" /></div>
          <div class="slide"><img src="./images/econet2logo.png" alt="RTG Logo" /></div>
          <div class="slide"><img src="./images/tamarindlogo.svg" alt="Tamarind Logo" /></div>
          <div class="slide"><img src="./images/RM.jpg" alt="RM Logo" /></div>
          <div class="slide"><img src="./images/bkinnlogo.jpeg" alt="BK Inn Logo" /></div>
          <div class="slide"><img src="./images/morganco.png" alt="MorganCo Logo" /></div>
          <div class="slide"><img src="./images/nashp2.jpg" width="40" alt="Nash Logo" /></div>
          <div class="slide"><img src="./images/allianceh.jpeg" alt="Alliance Logo" /></div>
          <div class="slide"><img src="./images/seedco2.jpg" width="50" alt="SeedCo Logo" /></div>
          <div class="slide"><img src="./images/RM.jpg" alt="RM Logo" /></div>
          <div class="slide"><img src="./images/tamarindlogo.svg" alt="Tamarind Logo" /></div>
          <div class="slide"><img src="./images/rtg1.png" alt="RTG Logo" /></div>
          <div class="slide"><img src="./images/tamarindlogo.svg" alt="Tamarind Logo" /></div>
          <div class="slide"><img src="./images/RM.jpg" alt="RM Logo" /></div>
          <div class="slide"><img src="./images/bkinnlogo.jpeg" alt="BK Inn Logo" /></div>
          <div class="slide"><img src="./images/morganco.png" alt="MorganCo Logo" /></div>
          <div class="slide"><img src="./images/nashp2.jpg" width="40" alt="Nash Logo" /></div>
          <div class="slide"><img src="./images/marszim.jpg" width="50" alt="Alliance Logo" /></div>
          <div class="slide"><img src="./images/seedco2.jpg" width="50" alt="SeedCo Logo" /></div>
          <div class="slide"><img src="./images/RM.jpg" alt="RM Logo" /></div>
          <div class="slide"><img src="./images/tamarindlogo.svg" alt="Tamarind Logo" /></div>
        </div>

        <!-- Second row - shuffled -->
        <div class="slide-track">
          <div class="slide"><img src="./images/nashp2.jpg" width="40" alt="Nash Logo" /></div>
             <div class="slide"><img src="./images/liquidlogo2.png" alt="BK Inn Logo" /></div>
          <div class="slide"><img src="./images/bkinnlogo.jpeg" alt="BK Inn Logo" /></div>
          <div class="slide"><img src="./images/seedco2.jpg" width="50" alt="SeedCo Logo" /></div>
          <div class="slide"><img src="./images/morganco.png" alt="MorganCo Logo" /></div>
          <div class="slide"><img src="./images/tamarindlogo.svg" alt="Tamarind Logo" /></div>
          <div class="slide"><img src="./images/rtg1.png" alt="RTG Logo" /></div>
          <div class="slide"><img src="./images/allianceh.jpeg" alt="Alliance Logo" /></div>
          <div class="slide"><img src="./images/RM.jpg" alt="RM Logo" /></div>
          <div class="slide"><img src="./images/tamarindlogo.svg" alt="Tamarind Logo" /></div>
          <div class="slide"><img src="./images/bkinnlogo.jpeg" alt="BK Inn Logo" /></div>
          <div class="slide"><img src="./images/nashp2.jpg" width="40" alt="Nash Logo" /></div>
          <div class="slide"><img src="./images/bkinnlogo.jpeg" alt="BK Inn Logo" /></div>
          <div class="slide"><img src="./images/seedco2.jpg" width="50" alt="SeedCo Logo" /></div>
          <div class="slide"><img src="./images/morganco.png" alt="MorganCo Logo" /></div>
          <div class="slide"><img src="./images/tamarindlogo.svg" alt="Tamarind Logo" /></div>
          <div class="slide"><img src="./images/rtg1.png" alt="RTG Logo" /></div>
          <div class="slide"><img src="./images/allianceh.jpeg" alt="Alliance Logo" /></div>
          <div class="slide"><img src="./images/RM.jpg" alt="RM Logo" /></div>
          <div class="slide"><img src="./images/tamarindlogo.svg" alt="Tamarind Logo" /></div>
          <div class="slide"><img src="./images/bkinnlogo.jpeg" alt="BK Inn Logo" /></div>
        </div>

      </div>
    </section>



    <section class="contact" id="contact">
      <div class="contact-container">
        <!-- Contact Form -->
        <div class="contact-form">
          <h2>Get in Touch</h2>
          <form action="#contact" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
          </form>
        </div>

        <!-- Contact Info -->
        <div class="contact-info">
          <div class="info-card">
            <h3>Contact Details</h3>
            <p><strong>Tel: </strong>+263 877 020 102</p>
            <p><strong>Email: </strong>sales@advancedzim.com</p>
            <p><strong>Address: </strong>Suite 302, 3rd Floor, Longcheng Plaza
              Samora Machel Avenue
              Belvedere. Harare</p>
          </div>
          <div class="map-card">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3770.9325072140416!2d31.0006847!3d-17.8261372!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1931a5c920c6e1f3%3A0x87acf3aca622dc36!2sLongcheng%20Plaza!5e0!3m2!1sen!2szw!4v1718032999999"
              width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>

          </div>
        </div>
      </div>
    </section>



    <footer class="footer">
      <div class="footer-container">
        <!-- Company Info -->
        <div class="footer-col">
          <h3>Contact Us</h3>
          <p>Email: <a href="mailto:sales@advancedzim.com">sales@advancedzim.com</a></p>
          <p>Tel: <a href="tel:>+263877020102">+263 877 020 102</a></p>
          <div class="social-icons">
            <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="mailto:sales@advancedzim.com"><i class="fas fa-envelope"></i></a>
          </div>
        </div>

        <!-- Services Links -->
        <div class="footer-col">
          <h3>Our Services</h3>
          <ul class="footer-links">
            <li><a href="./Training.php">Training</a></li>
            <li><a href="./Installation.php">Installations</a></li>
            <li><a href="./Networking.php">Networking</a></li>
            <li><a href="./Communication.php">Unified Communications</a></li>
            <li><a href="./Cyber.php">Cybersecurity</a></li>
            <li><a href="./Project.php">Project Management</a></li>
            <li><a href="./Support.php">Managed Services & IT Support</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 Advanced Communication Systems. All rights reserved.</p>
      </div>
    </footer>

    <script>
      window.addEventListener("load", () => {
        const loader = document.getElementById("page-loader");
        loader.classList.add("fade-out");
        setTimeout(() => {
          loader.style.display = "none";
        }, 600); // match the transition duration
      });

      const openBtn = document.querySelector(".open-menu-btn");
      const menu = document.querySelector(".menu");
      const searchBtn = document.querySelector(".search-btn");
      const searchBar = document.getElementById("searchBar");
      const closeSearchBarBtn = document.querySelector(".close-search-bar");
      const cartBtn = document.querySelector(".cart-btn");
      const cartSidebar = document.getElementById("cartSidebar");
      const closeCartBtn = document.querySelector(".close-cart");

      function closeAll() {
        menu.classList.remove("active");
        searchBar.classList.remove("active");
        cartSidebar.classList.remove("active");

        document.querySelectorAll(".submenu").forEach(sm => sm.classList.remove("open"));
        document.querySelectorAll(".submenu-btn i").forEach(icon => {
          icon.classList.remove("fa-xmark");
          icon.classList.add("fa-chevron-down");
        });
      }

      openBtn.addEventListener("click", () => {
        const isActive = menu.classList.contains("active");
        closeAll();
        if (!isActive) menu.classList.add("active");
      });

      document.querySelectorAll(".submenu-btn").forEach((btn) => {
        btn.addEventListener("click", (e) => {
          e.preventDefault();
          const parent = btn.closest(".has-submenu");
          const submenu = parent.querySelector(".submenu");

          const isOpen = submenu.classList.contains("open");

          document.querySelectorAll(".submenu").forEach(sm => sm.classList.remove("open"));
          document.querySelectorAll(".submenu-btn i").forEach(icon => {
            icon.classList.remove("fa-xmark");
            icon.classList.add("fa-chevron-down");
          });

          if (!isOpen) {
            submenu.classList.add("open");
            btn.querySelector("i").classList.remove("fa-chevron-down");
            btn.querySelector("i").classList.add("fa-xmark");
          }
        });
      });

      searchBtn.addEventListener("click", () => {
        const isActive = searchBar.classList.contains("active");
        closeAll();
        if (!isActive) searchBar.classList.add("active");
      });

      closeSearchBarBtn.addEventListener("click", () => {
        searchBar.classList.remove("active");
      });

      document.querySelector(".search-bar").addEventListener("submit", (e) => {
        e.preventDefault();
        const query = e.target.querySelector("input").value;
        alert("You searched for: " + query);
      });

      cartBtn.addEventListener("click", () => {
        const isActive = cartSidebar.classList.contains("active");
        closeAll();
        if (!isActive) cartSidebar.classList.add("active");
      });

      closeCartBtn.addEventListener("click", () => {
        cartSidebar.classList.remove("active");
      });

      window.addEventListener("scroll", closeAll);

      // ===== Carousel Logic =====
      const track = document.querySelector('.carousel-track');
      const slides = document.querySelectorAll('.carousel-slide');
      const pauseBtn = document.getElementById('pauseBtn');
      const resumeBtn = document.getElementById('resumeBtn');
      let currentIndex = 0;
      let interval;

      function moveToSlide(index) {
        track.style.transform = `translateX(-${index * 100}%)`;
      }

      function startCarousel() {
        interval = setInterval(() => {
          currentIndex = (currentIndex + 1) % slides.length;
          moveToSlide(currentIndex);
        }, 10000); // 10 seconds
        pauseBtn.disabled = false;
        resumeBtn.disabled = true;
      }

      function stopCarousel() {
        clearInterval(interval);
        pauseBtn.disabled = true;
        resumeBtn.disabled = false;
      }

      function goToPrevSlide() {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        moveToSlide(currentIndex);
        resetInterval();
      }

      function goToNextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        moveToSlide(currentIndex);
        resetInterval();
      }

      function resetInterval() {
        stopCarousel();
        startCarousel();
      }

      // Event listeners for overlay buttons
      document.querySelectorAll('.prev-slide-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          goToPrevSlide();
        });
      });

      document.querySelectorAll('.next-slide-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          goToNextSlide();
        });
      });

      pauseBtn.addEventListener('click', stopCarousel);
      resumeBtn.addEventListener('click', startCarousel);

      // Start on load
      startCarousel();

      const slides1 = document.querySelectorAll('.slider img');
      let currentIndex1 = 0;

      setInterval(() => {
        slides1[currentIndex1].classList.remove('active-slide');
        currentIndex1 = (currentIndex1 + 1) % slides1.length;
        slides1[currentIndex1].classList.add('active-slide');
      }, 10000);
    </script>

</body>

</html>