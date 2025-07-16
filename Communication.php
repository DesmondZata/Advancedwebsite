<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Advanced Communication Systems</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="./Networking.css">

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
                    <li><a href="./index.php">Home</a></li>
                    <li><a href="./About.php">About Us</a></li>

                    <li class="has-submenu">
                        <div class="submenu-toggle">
                            <a href="./Services.php">Services</a>
                            <button class="submenu-btn"><i class="fa fa-chevron-down"></i></button>
                        </div>
                        <ul class="submenu">
                            <li><a href="Training.php">Training</a></li>
                            <li><a href="Installation.php">Installations</a></li>
                            <li><a href="Networking.php">Networking</a></li>
                            <li><a href="Communication.php" class="active3">Unified Communications</a></li>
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
                            <li><a href="./pbx.php">IP PBX</a></li>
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


<section class="services-section">
  <h2 class="section-title">Unified Communications</h2>
  <p class="section-intro">
    Elevate Your Business Connectivity with Seamless Unified Communications.<br>
    From advanced video conferencing to IP-based telephony and cloud collaboration, we deliver integrated communication systems that empower teams and streamline operations.
  </p>

  <div class="services-list container">

    <!-- Video Conferencing -->
    <div class="service-item">
      <img src="./images/vidcon1.png" alt="Video Conferencing" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Video Conferencing</h3>
        <p>
          Experience superior meetings with Yealink's boardroom video conferencing solutions. Designed for clarity, ease, and collaboration, our systems integrate seamlessly with Zoom, Teams, and Google Meet.
        </p>
        <ul>
          <li>All-in-One conference systems</li>
          <li>HD PTZ cameras with speaker tracking</li>
          <li>Crystal-clear audio and noise suppression</li>
          <li>Touch panels and smart whiteboarding</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- IP PABX Systems -->
    <div class="service-item">
      <img src="./images/pabxsys1.jpeg" alt="IP PABX Systems" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">IP PABX Systems</h3>
        <p>
          Revolutionize communication with flexible, scalable IP PABX solutions powered by Asterisk, Kamailio, and FreePBX. From IVR to call queues, we build powerful systems tailored to your operations.
        </p>
        <ul>
          <li>Asterisk, Kamailio, and FreePBX-based setups</li>
          <li>VoIP trunking and SIP/IAX integration</li>
          <li>Call recording, IVR, and CRM linking</li>
          <li>Voicemail, queues, and graphical interface</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Microsoft Teams Direct Routing -->
    <div class="service-item">
      <img src="./images/moficeteamsdr1.webp" alt="Microsoft Teams Direct Routing" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Microsoft Teams Direct Routing</h3>
        <p>
          Connect your existing PABX infrastructure with Microsoft Teams for unified communication. Our Direct Routing solutions enhance collaboration without replacing your phone system.
        </p>
        <ul>
          <li>SIP trunk & number porting</li>
          <li>Direct Routing setup & PSTN access</li>
          <li>Call routing & Teams integration</li>
          <li>Call recording, conferencing, and reporting</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- IP Phones -->
    <div class="service-item">
      <img src="./images/yearlinkphone.jpeg" alt="IP Phones" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">IP Phones</h3>
        <p>
          Empower your teams with Yealink IP phones. From entry-level to executive-grade models, Yealink delivers HD audio, intuitive controls, and seamless VoIP platform integration.
        </p>
        <ul>
          <li>Yealink T5, T4, T3, DECT & Video Series</li>
          <li>HD voice with noise suppression</li>
          <li>PoE, Bluetooth, and Wi-Fi support</li>
          <li>Custom key programming and LCD displays</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- VoIP Gateways -->
    <div class="service-item">
      <img src="./images/yeastergtfx0.jpeg" alt="VoIP Gateways" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">VoIP Gateways</h3>
        <p>
          Bridge traditional telephony systems with modern VoIP networks using high-performance VoIP gateways. Ideal for businesses transitioning to IP telephony while preserving analog lines.
        </p>
        <ul>
          <li>FXS, FXO, and GSM gateway installation</li>
          <li>Trunking with legacy PBX systems</li>
          <li>SIP protocol support & routing rules</li>
          <li>Failover and high-availability options</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Kamailio SIP Server -->
    <div class="service-item">
      <img src="./images/kamaliosever1.jpeg" alt="Kamailio SIP Server" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Kamailio SIP Server</h3>
        <p>
          Deploy carrier-grade SIP routing with Kamailio. Our solutions include load balancing, SIP proxying, and advanced traffic handling for scalable, secure VoIP infrastructures.
        </p>
        <ul>
          <li>Carrier-level SIP routing</li>
          <li>Load balancing & NAT traversal</li>
          <li>Advanced security policies</li>
          <li>VoIP infrastructure integration</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

  </div>

  <p class="section-outro">
    <strong>Why Choose Our Unified Communications Services?</strong><br>
    • Enterprise-grade video and voice systems<br>
    • Seamless integration across cloud and on-premise platforms<br>
    • Feature-rich and scalable solutions<br>
    • Certified engineers and end-to-end project delivery<br>
    <br>
    <strong>Need Help Building a Unified Communications Strategy?</strong><br>
    Contact us now to schedule a personalized consultation and system assessment.
  </p>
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