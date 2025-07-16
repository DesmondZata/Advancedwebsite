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
                            <li><a href="Communication.php">Unified Communications</a></li>
                            <li><a href="Cyber.php" class="active3">Cybersecurity</a></li>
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
  <h2 class="section-title">Cybersecurity</h2>
  <p class="section-intro">
    Fortify Your Digital Fortress with Comprehensive Cybersecurity Solutions.<br>
    In an era of escalating threats, we deliver expert cybersecurity services to protect your data, systems, and reputation—ensuring business continuity and resilience.
  </p>

  <div class="services-list container">

    <!-- Risk Assessments & Vulnerability Scanning -->
    <div class="service-item">
      <img src="./images/cyber1.jpeg" alt="Risk Assessments & Vulnerability Scanning" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Risk Assessments & Vulnerability Scanning</h3>
        <p>
          Identify and address weaknesses in your infrastructure with our in-depth assessments and automated vulnerability scans.
        </p>
        <ul>
          <li>Comprehensive system assessments</li>
          <li>Internal & external vulnerability scans</li>
          <li>Remediation guidance and reporting</li>
          <li>Compliance gap analysis</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Penetration Testing -->
    <div class="service-item">
      <img src="./images/pentest1.jpeg" alt="Penetration Testing" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Penetration Testing</h3>
        <p>
          Simulate real-world attacks to uncover and eliminate exploitable security flaws before attackers do.
        </p>
        <ul>
          <li>Black-box and white-box testing</li>
          <li>Application and network testing</li>
          <li>Detailed exploitation reports</li>
          <li>Remediation strategies and verification</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Firewall & Intrusion Prevention -->
    <div class="service-item">
      <img src="./images/detectintru.jpeg" alt="Firewall & Intrusion Prevention" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Firewall & Intrusion Prevention</h3>
        <p>
          Implement and manage industry-grade firewalls, IDS, and IPS systems to secure your network perimeter.
        </p>
        <ul>
          <li>Next-gen firewall configuration</li>
          <li>Intrusion Detection/Prevention (IDS/IPS)</li>
          <li>Traffic monitoring & anomaly blocking</li>
          <li>Rule tuning and access controls</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Endpoint & DLP Security -->
    <div class="service-item">
      <img src="./images/dlp.jpeg" alt="Endpoint and DLP Security" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Endpoint & DLP Security</h3>
        <p>
          Protect every device in your network and prevent sensitive data from being exposed or exfiltrated.
        </p>
        <ul>
          <li>Anti-malware and ransomware protection</li>
          <li>Data Loss Prevention (DLP) configuration</li>
          <li>Policy enforcement and device control</li>
          <li>Real-time monitoring and alerts</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- SIEM & Incident Response -->
    <div class="service-item">
      <img src="./images/siem.jpeg" alt="SIEM and Incident Response" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">SIEM & Incident Response</h3>
        <p>
          Detect, analyze, and respond to threats with our real-time Security Information and Event Management systems.
        </p>
        <ul>
          <li>24/7 log collection and threat detection</li>
          <li>Automated alerts and correlation rules</li>
          <li>Incident triage and forensics</li>
          <li>Post-incident recovery plans</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Security Awareness & Phishing Training -->
    <div class="service-item">
      <img src="./images/cybert1.jpeg" alt="Security Awareness Training" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Security Awareness & Phishing Training</h3>
        <p>
          Equip your employees with the knowledge to recognize and avoid cyber threats with hands-on training and simulations.
        </p>
        <ul>
          <li>Interactive training programs</li>
          <li>Real-world phishing simulations</li>
          <li>Reporting & awareness metrics</li>
          <li>Customized modules by role</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Compliance & Managed Security -->
    <div class="service-item">
      <img src="./images/compliance2.png" alt="Compliance & MSSP" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Compliance & Managed Security</h3>
        <p>
          Ensure your organization meets all relevant regulations while outsourcing your cybersecurity to trusted experts.
        </p>
        <ul>
          <li>GDPR, HIPAA, PCI-DSS compliance support</li>
          <li>24/7 Managed Security Services (MSSP)</li>
          <li>Audit prep & documentation</li>
          <li>Cloud security governance</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

  </div>

  <p class="section-outro">
    <strong>Why Choose Our Cybersecurity Services?</strong><br>
    • Real-world protection against advanced threats<br>
    • Regulatory compliance and risk mitigation<br>
    • 24/7 monitoring and expert response teams<br>
    • Customized solutions for any industry<br>
    <br>
    <strong>Ready to Secure Your Digital Future?</strong><br>
    Contact us today to schedule a cybersecurity consultation or request a vulnerability assessment.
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