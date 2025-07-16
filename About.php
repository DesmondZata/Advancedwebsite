<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Advanced Communication Systems</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="./About.css">

</head>

<body>

    <header class="header">
        <div class="container">
            <div class="logo">
                <img src="./images/logo.jpg" alt="logo">
            </div>

            <nav class="menu">
                <ul class="main-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="./About.php" class="active">About Us</a></li>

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
            <!-- Company Introduction -->
            <div class="about-card about-text">
                <h2>Who We Are</h2>
                <p>
                    <strong>Advanced Communication Systems</strong>is a privately owned Telecommunication Company with its office in Harare. It is licensed by POTRAZ to supply and install telecommunications equipment. ACS is a Telecommunications and Business Solutions company that provides tailored solutions aimed at addressing business communications for small to large enterprises. Our solutions provide the platform from which our clients derive a competitive edge within their business sector. Our level of expertise and commitment to keeping up with the constantly changing ICT landscape ensures that we are always at the top of our game – and so are our clients.
                </p>
            </div>

            <!-- Mission & Vision -->
            <div class="about-card about-text">
                <h2>Our Mission & Vision</h2>
                <p>
                    <strong>Mission:</strong> To serve our customers with solutions that truly maximise shareholder value and continually improve customer satisfaction.
                </p>
                <p>
                    <strong>Vision:</strong>To be a customer-focused company that creates and delivers outstanding value to our customers and stakeholders through the provision of innovative, competitive, efficient and tailored ICT solutions.
                </p>
            </div>

            <!-- Team Image -->
            <div class="about-card about-image round-image">
                <img src="./images/about-3.jpg" alt="Our Team" />
                <p class="caption">Our certified experts and trainers at work</p>
            </div>
            <!-- Our Values -->
<div class="about-card about-text">
    <h2>Our Values</h2>
    <p>
        At the core of Advanced Communication Systems are values that guide our work and relationships—internally and with our clients.
    </p>
    <ul>
        <li>We believe in Jesus Christ</li>
        <li>Commitment to Justice and Peace</li>
        <li>Collaboration</li>
        <li>Treating everyone with respect and dignity</li>
        <li>Delivering on our promises</li>
        <li>Always exceeding expectations</li>
    </ul>
</div>

<!-- Our Purpose -->
<div class="about-card about-text">
    <h2>Our Purpose</h2>
    <p>
        Our purpose goes beyond technology. It’s about creating meaningful relationships with both our partners and customers.
    </p>
    <ul>
        <li><strong>Our Partners:</strong> We’re called partners because it’s not just a job, it’s our passion. We embrace diversity, respect, and dignity—holding each other to a high standard of integrity and care.</li>
        <li><strong>Our Customers:</strong> We connect deeply with our customers, uplifting their experience through perfectly crafted solutions. Our impact goes beyond technology—it's rooted in human connection.</li>
    </ul>
</div>


            <!-- What We Offer -->
            <div class="about-card about-text">
                <h2>What We Offer</h2>
                <ul>
                    <li><strong>Training:</strong> Hands-on courses in Red Hat Linux, Ansible, Kubernetes, OpenShift, AWS, Terraform, and DevOps.</li>
                    <li><strong>Managed IT Services:</strong> Proactive support, monitoring, and infrastructure optimization.</li>
                    <li><strong>Networking:</strong> LAN/WAN solutions, structured cabling, and Wi-Fi optimization.</li>
                    <li><strong>Unified Communications:</strong> IP PABX (Asterisk, Kamailio, FreePBX), Yealink Video Conferencing, Teams Direct Routing.</li>
                    <li><strong>Cybersecurity:</strong> Risk assessments, firewalls, endpoint protection, and compliance.</li>
                    <li><strong>Project Management:</strong> ICT project design, deployment, monitoring, and documentation.</li>
                </ul>
            </div>

            <!-- Certifications Image -->
            <div class="about-card about-image diamond-image">
                <img src="./images/aboutusdatac.jpg" alt="Certifications" />
                <p class="caption">Industry-recognized certifications & partnerships</p>
            </div>

            <!-- Why Choose Us -->
            <div class="about-card about-text">
                <h2>Why Choose Us?</h2>
                <p>
                    At Advanced Communication Systems, we go beyond implementation. Our team combines strategic insight with technical expertise to deliver scalable, secure, and cost-effective solutions that align with your goals.
                </p>
                <ul>
                    <li>Certified and experienced professionals</li>
                    <li>Custom-tailored training and IT services</li>
                    <li>24/7 support and proactive maintenance</li>
                    <li>Strong focus on security and compliance</li>
                    <li>Proven track record across multiple industries</li>
                </ul>
            </div>

            <!-- Client Project Showcase Image -->
            <div class="about-card about-image round-image">
                <img src="./images/aboutusict.jpg" alt="Project Showcase" />
                <p class="caption">Delivering transformative IT solutions across industries</p>
            </div>

            <!-- Call to Action -->
            <div class="about-card about-text center-text">
                <h2>Ready to Partner with Us?</h2>
                <p>
                    Let’s build your business’s digital future together. Explore our services or get in touch to start a consultation with our experts.
                </p>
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
          <p>Tel: <a href="tel:>+263877 020102">+263 877 020 102</a></p>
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