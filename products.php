<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Advanced Communication Systems</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="./products.css">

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
                            <li><a href="Cyber.php">Cybersecurity</a></li>
                            <li><a href="Project.php">Project Management</a></li>
                            <li><a href="Support.php">Managed Services and IT Support</a></li>
                        </ul>
                    </li>

                    <li class="has-submenu">
                        <div class="submenu-toggle">
                            <a href="./products.php" class="active2">Products</a>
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

    <section class="products-section">
        <h2>Our Products</h2>

        <!-- Yealink IP Phones -->
        <div class="product-paragraph">
            <img src="./images/yealinkdectp.jpeg" alt="Yealink IP Phones">
            <div>
                <h3>Yealink IP Phones – </h3>
                <p>
                    Yealink IP phones offer powerful communication tools for modern businesses, featuring HD voice quality, easy configuration, and a sleek user interface. These SIP-based phones integrate seamlessly with various VoIP systems, supporting multiple lines and accounts for high-volume operations. Built-in Power over Ethernet (PoE) simplifies setup and reduces cabling. They are ideal for desk-based workers, receptionists, and executives. Their intuitive design ensures users can easily navigate calls, transfers, and conferencing. Remote provisioning and centralized management tools allow IT teams to deploy and maintain devices efficiently. Yealink models also include enhanced security protocols to protect VoIP traffic. Their compatibility with Asterisk, FreePBX, and other platforms make them flexible. From small offices to large corporations, Yealink scales with ease. Regular firmware updates improve performance and extend lifespan. Yealink's global reputation ensures long-term reliability.
                    <br><br>
                    <strong>Advantages:</strong> Crystal-clear call quality, PoE-enabled simplicity, scalable for teams, multi-platform support, strong security, and remote configuration.
                </p>
                <a href="#" class="learn-more-btn">Learn More</a>
            </div>
        </div>

        <!-- Yealink Video Conferencing -->
        <div class="product-paragraph">
            <img src="./images/vidcon.jpg" alt="Yealink Video Conferencing">
            <div>
                <h3>Yealink Video Conferencing </h3>
                <p>
                    Yealink’s video conferencing systems transform any space into a high-efficiency meeting room. Designed with powerful hardware and software, these solutions include MeetingBar A20, A30, and MVC kits. Features include AI-based auto-framing, voice tracking, noise suppression, and seamless collaboration with Microsoft Teams and Zoom. These all-in-one devices reduce cable clutter and eliminate the need for dedicated PCs. Built-in Android or Windows OS ensures compatibility and flexibility. Ideal for both remote and hybrid teams, they support wireless content sharing and dual-screen output. With touch panel integration, users can control meetings with ease. These systems reduce the learning curve for employees and improve meeting outcomes. Yealink hardware integrates with calendars, enabling one-touch join. Enhanced camera quality ensures participants feel present. Compact designs make them easy to mount and deploy in any room.
                    <br><br>
                    <strong>Advantages:</strong> All-in-one setup, native Teams/Zoom compatibility, smart tracking features, ease of use, and better meeting collaboration.
                </p>
                <a href="#" class="learn-more-btn">Learn More</a>
            </div>
        </div>

        <!-- Fanvil IP Phones -->
        <div class="product-paragraph">
            <img src="./images/fannvv.jpeg" alt="Fanvil IP Phones">
            <div>
                <h3>Fanvil IP Phones – </h3>
                <p>
                    Fanvil IP phones offer feature-rich communication at competitive prices, catering to enterprises, hotels, and industrial environments. Their models support HD voice, up to six SIP lines, and programmable function keys for operational efficiency. With a focus on affordability, they’re ideal for cost-conscious deployments. Fanvil’s hospitality phones allow branding and guest-service customization. Their industrial models are rugged and IP-rated for harsh conditions. The UI is intuitive, minimizing user training. With PoE and dual Ethernet ports, installation is fast and flexible. Compatible with most SIP platforms, including Asterisk and FreePBX. Firmware is regularly updated for security and performance. Their design supports both wall-mounting and desk use. These phones are a reliable, scalable choice for growing businesses.
                    <br><br>
                    <strong>Advantages:</strong> Affordable pricing, industry versatility, strong SIP support, hotel and rugged models, and easy provisioning.
                </p>
                <a href="#" class="learn-more-btn">Learn More</a>
            </div>
        </div>

        <!-- Poly Headsets -->
        <div class="product-paragraph">
            <img src="./images/headsetyeaster.jpeg" alt="Poly Headsets">
            <div>
                <h3>Poly Headsets – </h3>
                <p>
                    Poly (formerly Plantronics) produces top-tier headsets for professional communication. Whether it’s the Voyager for wireless mobility, Blackwire for USB connections, or the DECT-enabled Savi series, these headsets are engineered for productivity. They support stereo and mono output with built-in noise cancellation. Comfortable ear cushions and lightweight design make them ideal for long usage. Optimized for UC platforms like Teams and Zoom, they simplify voice interaction. They enhance customer service in call centers and facilitate distraction-free meetings in open spaces. Poly’s mic technology blocks out ambient sound and captures the user’s voice clearly. They are also equipped with smart sensors for auto call answer/pause. Long battery life supports full work shifts. They help employees focus and collaborate better.
                    <br><br>
                    <strong>Advantages:</strong> Superior comfort, smart call features, platform compatibility, long-lasting build, and enhanced audio clarity.
                </p>
                <a href="#" class="learn-more-btn">Learn More</a>
            </div>
        </div>

        <!-- Microsoft Teams Devices -->
        <div class="product-paragraph">
            <img src="./images/msodevices.jpg" alt="Microsoft Teams Devices">
            <div>
                <h3>Microsoft Teams Devices – </h3>
                <p>
                    Microsoft Teams-certified devices create a seamless Teams experience in meeting rooms and at desks. These include Teams Phones with built-in screens, Teams Rooms conference kits, webcams, and speakerphones. All devices are preloaded with native Teams UI and provide secure sign-in options. One-touch join, calendar sync, and automatic firmware updates simplify IT management. For enterprises with Microsoft 365, these tools provide tight ecosystem integration. Devices support HD video, echo cancellation, and background blur. Touch panels can control cameras and mute states. They offer policy-based management via Microsoft Endpoint Manager. From hot-desking to executive suites, these tools improve communication flow. With standardized interfaces, training time is minimal.
                    <br><br>
                    <strong>Advantages:</strong> Native Teams support, single-vendor ecosystem, managed deployment, modern UI, and optimized AV.
                </p>
                <a href="#" class="learn-more-btn">Learn More</a>
            </div>
        </div>

        <!-- Open-Source PBX -->
        <div class="product-paragraph">
            <img src="./images/asterisk.jpeg" alt="Asterisk, Kamailio, FreePBX Solutions">
            <div>
                <h3>Asterisk, Kamailio, FreePBX Solutions –</h3>
                <p>
                    We specialize in deploying Asterisk, Kamailio, and FreePBX platforms—open-source solutions that power VoIP systems globally. Asterisk provides a powerful telephony engine, while FreePBX adds a user-friendly web GUI. Kamailio is suited for high-volume SIP routing. Together, they enable custom solutions including call centers, multi-tenant systems, and secure SIP trunking. You can build IVRs, call queues, and enforce dial plans to match business rules. Deployment can be on-prem or in the cloud. These platforms reduce licensing costs and allow granular control. Admins can modify dial plans and modules to meet changing needs. Community support ensures access to updates and features. Our team provides training and support for long-term success.
                    <br><br>
                    <strong>Advantages:</strong> Deep customizability, license-free usage, scalable performance, SIP routing flexibility, and enterprise-grade control.
                </p>
                <a href="#" class="learn-more-btn">Learn More</a>
            </div>
        </div>

        <!-- IP Gateways -->
        <div class="product-paragraph">
            <img src="./images/24portyeaster.jpeg" alt="IP Gateways">
            <div>
                <h3>IP Gateways – </h3>
                <p>
                    Our IP gateways from Grandstream, Dinstar, and Sangoma offer the essential link between analog systems and modern SIP-based infrastructure. These include FXO/FXS, GSM, and E1 gateways. They enable continued use of analog phones and PBXs while connecting to VoIP trunks or cloud PBXs. Gateways support SIP protocols, call routing, failover, and advanced codecs. Great for offices upgrading in phases or merging old and new systems. They ensure voice quality and network redundancy. Web-based GUIs allow easy configuration. Some models offer VPN, QoS, and VLAN tagging for secure integration. These devices lower upgrade costs. Businesses avoid full replacement of existing phone systems and maintain service during transition.
                    <br><br>
                    <strong>Advantages:</strong> Hybrid voice continuity, cost savings, flexible migration, and integration with legacy infrastructure.
                </p>
                <a href="#" class="learn-more-btn">Learn More</a>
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
          <p>Email: <a href="mailto:sales@advancedzim.com">sales@advancedzim.com</a></p>
          <p>Tel: <a href="tel:+123456789">+263 877 020 102</a></p>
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