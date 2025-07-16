<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Advanced Communication Systems</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="./Services.css">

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
                            <a href="./Services.php" class="active2">Services</a>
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



    <section class="services-section">
        <h2 class="section-title">Our Services</h2>
        <div class="services-list container">

            <!-- IT Training & Certification -->
            <div class="service-item">
                <img src="./images/aboutuslinux2.jpg" alt="IT Training" class="service-img octagon">
                <div class="service-content">
                    <h3 class="service-name">IT Training & Certification</h3>
                    <p>Advance your career with hands-on, expert-led training and industry-recognized certifications. Our comprehensive programs cover Linux, DevOps, AWS, Kubernetes, Ansible, OpenShift, Terraform, and more. Through real-world labs and certification preparation, we empower professionals with the practical skills needed to excel in today’s rapidly evolving tech landscape.</p>
                    <ul>
                        <li>Expert instructors with industry experience</li>
                        <li>Hands-on labs and real-time practice</li>
                        <li>Flexible training options: onsite, remote, or hybrid</li>
                        <li>Focused certification preparation and exam readiness</li>
                    </ul>
                    <p><strong>Ready to elevate your IT skills? Contact us to enroll today!</strong></p>
                    <div class="stars">★★★★★</div>
                </div>
            </div>

            <!-- Installations -->
            <div class="service-item reverse">
                <img src="./images/ins3.jpg" alt="Installations" class="service-img octagon">
                <div class="service-content">
                    <h3 class="service-name">Installations</h3>
                    <p>Our experienced team delivers seamless IT infrastructure deployments tailored specifically to your business. From structured cabling, server setups, and network device configurations to full communication platform installations, we ensure your systems are robust, scalable, and ready to support your growth.</p>
                    <ul>
                        <li>Structured cabling and rack installations</li>
                        <li>Server and storage system setups</li>
                        <li>Network devices and firewall configuration</li>
                        <li>Communication platform integration and testing</li>
                    </ul>
                    <p><strong>Let us handle your installations with precision and care.</strong></p>
                    <div class="stars">★★★★☆</div>
                </div>
            </div>

            <!-- Networking -->
            <div class="service-item">
                <img src="./images/ai2.jpeg" alt="Networking" class="service-img octagon">
                <div class="service-content">
                    <h3 class="service-name">Networking</h3>
                    <p>We design, implement, and manage secure, high-performance networks tailored to your organization’s needs. Our expertise spans LAN/WAN setups, wireless networking, firewall deployments, and network optimization, ensuring your data flows efficiently and securely across all systems.</p>
                    <ul>
                        <li>End-to-end network design and deployment</li>
                        <li>Secure wireless and VPN configurations</li>
                        <li>Firewall management and intrusion prevention</li>
                        <li>Performance tuning and network monitoring</li>
                    </ul>
                    <p><strong>Ensure seamless connectivity and network resilience with our expert services.</strong></p>
                    <div class="stars">★★★★★</div>
                </div>
            </div>

            <!-- Unified Communications -->
            <div class="service-item reverse">
                <img src="./images/unf.jpg" alt="Unified Communications" class="service-img octagon">
                <div class="service-content">
                    <h3 class="service-name">Unified Communications</h3>
                    <p>Transform your communication with our unified communications solutions that integrate voice, video, messaging, and collaboration tools into a single seamless platform. Leverage Microsoft Teams Direct Routing to combine your existing PABX with Teams, enabling flexible, mobile, and future-proof communication.</p>
                    <ul>
                        <li>Consolidate tools for streamlined communication</li>
                        <li>Enable employees to make and receive calls anywhere</li>
                        <li>Enhance customer engagement through seamless Teams integration</li>
                        <li>Boost productivity with integrated workflows and collaboration</li>
                        <li>Deploy crystal-clear Yealink IP Phones with advanced features</li>
                    </ul>
                    <p><strong>Unlock the full potential of your communication infrastructure. Contact us for a consultation.</strong></p>
                    <div class="stars">★★★★☆</div>
                </div>
            </div>

            <!-- Cybersecurity -->
            <div class="service-item">
                <img src="./images/aboutuscyber.webp" alt="Cybersecurity" class="service-img octagon">
                <div class="service-content">
                    <h3 class="service-name">Cybersecurity</h3>
                    <p>Protect your business with comprehensive cybersecurity solutions designed to guard against evolving threats. Our services include risk assessments, penetration testing, firewall and endpoint protection, compliance management, and employee training, ensuring your data and infrastructure remain secure and resilient.</p>
                    <ul>
                        <li>Proactive threat detection and incident response</li>
                        <li>Firewall management and intrusion prevention</li>
                        <li>Security awareness training and phishing simulations</li>
                        <li>Cloud security and compliance assurance (GDPR, HIPAA, PCI DSS)</li>
                        <li>Managed security services for 24/7 protection</li>
                    </ul>
                    <p><strong>Secure your digital fortress — contact us for a cybersecurity consultation.</strong></p>
                    <div class="stars">★★★★★</div>
                </div>
            </div>

            <!-- Project Management -->
            <div class="service-item reverse">
                <img src="./images/pgm2.jpg" alt="Project Management" class="service-img octagon">
                <div class="service-content">
                    <h3 class="service-name">Project Management</h3>
                    <p>Streamline your IT projects with our expert project management services powered by Atlassian tools (Jira, Confluence, etc.). We help you improve collaboration, gain real-time visibility, manage risks, and ensure your projects are delivered on time and within budget using agile, waterfall, or hybrid methodologies.</p>
                    <ul>
                        <li>Workflow design, agile boards, and automation</li>
                        <li>Collaborative knowledge base and documentation</li>
                        <li>Integration with third-party tools like Slack and GitHub</li>
                        <li>Resource and portfolio management with advanced reporting</li>
                        <li>Comprehensive Atlassian training and ongoing support</li>
                    </ul>
                    <p><strong>Transform your project delivery — contact us for a consultation.</strong></p>
                    <div class="stars">★★★★☆</div>
                </div>
            </div>

            <!-- Managed Services -->
            <div class="service-item">
                <img src="./images/ai1.png" alt="Managed Services" class="service-img octagon">
                <div class="service-content">
                    <h3 class="service-name">Managed Services & Support</h3>
                    <p>Focus on growing your business while we keep your IT systems running smoothly. Our managed services include 24/7 monitoring, helpdesk support, patch management, and proactive maintenance, all backed by strict SLAs to ensure reliability, security, and performance.</p>
                    <ul>
                        <li>Round-the-clock network and system monitoring</li>
                        <li>Rapid helpdesk and technical support</li>
                        <li>Patch and update management to keep systems secure</li>
                        <li>Proactive maintenance to prevent downtime</li>
                        <li>Custom SLAs tailored to your business needs</li>
                    </ul>
                    <p><strong>Partner with us for worry-free IT management.</strong></p>
                    <div class="stars">★★★★★</div>
                </div>
            </div>

        </div>
    </section>



<section class="partners-section">
  <h2 class="section-title">Companies We Worked With</h2>
  <div class="slider">

    <!-- First row -->
    <div class="slide-track">
      <div class="slide"><img src="./images/rtg1.png" alt="RTG Logo" /></div>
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