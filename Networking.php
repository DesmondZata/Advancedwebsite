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
                            <li><a href="Networking.php" class="active3">Networking</a></li>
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
  <h2 class="section-title">Networking</h2>
  <p class="section-intro">
    Seamless Connectivity, Optimal Performance: Your Comprehensive Computer Networking Services.<br>
    In today’s digital age, a robust and reliable network is critical to business success. Our networking services are designed to deliver secure, high-performance connectivity across your organization.
  </p>

  <div class="services-list container">

    <!-- Network Design & Implementation -->
    <div class="service-item">
      <img src="./images/netinfra.jpg" alt="Network Design & Implementation" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Network Design & Implementation</h3>
        <p>
          We plan and build networks from the ground up, ensuring that your infrastructure supports current operations and future scalability. From structured cabling to logical design and equipment configuration, we deliver end-to-end solutions.
        </p>
        <ul>
          <li>Network architecture planning</li>
          <li>Cabling (Cat5e, Cat6, fiber) & infrastructure setup</li>
          <li>Router, switch, and firewall installation</li>
          <li>Rack mounting and patch panel organization</li>
        </ul>
        <p><strong>Build your network with confidence and clarity.</strong></p>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Wireless Networking (Wi-Fi) -->
    <div class="service-item">
      <img src="./images/netimp.jpeg" alt="Wireless Networking" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Wireless Networking (Wi-Fi)</h3>
        <p>
          We deploy reliable wireless networks for offices, campuses, and enterprise facilities. Our Wi-Fi solutions ensure strong signal coverage, secure access, and optimized performance across all devices.
        </p>
        <ul>
          <li>Wi-Fi heat mapping and design</li>
          <li>Access point installation and configuration</li>
          <li>Wireless security and encryption (WPA3, RADIUS)</li>
          <li>Signal optimization and interference resolution</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Network Security -->
    <div class="service-item">
      <img src="./images/netsec2.jpg" alt="Network Security Services" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Network Security</h3>
        <p>
          Protect your business from cyber threats with our comprehensive network security services. We secure both physical and cloud networks using advanced tools and best practices.
        </p>
        <ul>
          <li>Firewall setup and policy enforcement</li>
          <li>Intrusion detection/prevention (IDS/IPS)</li>
          <li>VPN configuration (remote & site-to-site)</li>
          <li>Security audits and penetration testing</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Network Monitoring & Troubleshooting -->
    <div class="service-item">
      <img src="./images/nettrouble.jpg" alt="Network Monitoring" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Network Monitoring & Troubleshooting</h3>
        <p>
          Ensure consistent performance with proactive monitoring and fast troubleshooting. We detect issues before they disrupt your operations and offer real-time diagnostics and remote assistance.
        </p>
        <ul>
          <li>24/7 network monitoring and alerting</li>
          <li>Performance optimization and fault detection</li>
          <li>Root cause analysis and reporting</li>
          <li>Remote and on-site issue resolution</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Cloud & Hybrid Networking -->
    <div class="service-item">
      <img src="./images/cloudnet.jpeg" alt="Cloud Networking" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Cloud & Hybrid Networking</h3>
        <p>
          Seamlessly connect on-premise networks with cloud platforms. We build secure, scalable hybrid networks that integrate services like AWS, Azure, and private cloud environments.
        </p>
        <ul>
          <li>Virtual Private Cloud (VPC) setup</li>
          <li>Hybrid WAN and cloud VPN integration</li>
          <li>Cloud firewall and secure access control</li>
          <li>Cloud performance monitoring and tuning</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Structured Cabling -->
    <div class="service-item">
      <img src="./images/cablingnet.jpeg" alt="Structured Cabling" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Structured Cabling</h3>
        <p>
          We provide professional structured cabling services for offices, campuses, and data centers. Our installations are neat, organized, and compliant with standards for speed and scalability.
        </p>
        <ul>
          <li>Cat5e, Cat6, and fiber optic installations</li>
          <li>Labeling, documentation, and certification</li>
          <li>Rack management and patch panel wiring</li>
          <li>Cable testing and fault identification</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

  </div>

  <p class="section-outro">
    <strong>Why Choose Our Networking Services?</strong><br>
    • Certified network engineers and structured delivery<br>
    • Reliable security practices and 24/7 monitoring<br>
    • Scalable designs for growing businesses<br>
    • Fast issue resolution and proactive management<br>
    <br>
    <strong>Ready to Build or Upgrade Your Network?</strong><br>
    Contact us today to schedule a consultation or request a tailored proposal.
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
          <p>Email: <a href="mailto:info@example.com">sales@advancedzim.com</a></p>
          <p>Tel: <a href="tel:+123456789">+263 877 020 102</a></p>
          <div class="social-icons">
            <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="mailto:info@example.com"><i class="fas fa-envelope"></i></a>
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