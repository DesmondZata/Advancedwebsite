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
                            <li><a href="Training.php" class="active3">Training</a></li>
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
                            <li><a href="#">IP PBX</a></li>
                            <li><a href="#">IP Gateways</a></li>
                            <li><a href="#">IP Phones</a></li>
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
  <h2 class="section-title">Training</h2>
  <p class="section-intro">
    Supercharge Your IT Career with Our Comprehensive Training Programs.<br>
    In today's fast-paced tech landscape, mastering cutting-edge technologies is essential for career advancement. Our expert-led training programs provide you with the skills and knowledge to excel in high-demand fields like Linux administration, automation, container orchestration, cloud computing, and DevOps.
  </p>

  <div class="services-list container">

    <!-- Red Hat Linux Administration -->
    <div class="service-item">
      <img src="./images/aboutuslinux2.jpg" alt="Red Hat Linux Administration" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Red Hat Linux Administration</h3>
        <p><strong>Duration:</strong> 2 Months | <strong>Cost:</strong> $400</p>
        <p>
          Gain a robust foundation in Red Hat Enterprise Linux (RHEL) administration. Learn to configure, manage, and troubleshoot Linux systems. Master key skills such as command-line usage, user and file system management, package handling, and essential system services.
        </p>
        <ul>
          <li><strong>Advantages:</strong> Hands-on labs, RHCSA readiness, core Linux skills</li>
          <li><strong>Careers:</strong> Linux System Administrator, IT Support Engineer, DevOps Associate</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Ansible Automation -->
    <div class="service-item">
      <img src="./images/ansible1.jpg" alt="Ansible Automation" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Ansible Automation</h3>
        <p><strong>Duration:</strong> 2 Months | <strong>Cost:</strong> $350</p>
        <p>
          Automate your IT operations with Ansible. Learn configuration management, application deployment, and Infrastructure as Code (IaC). Build scalable and efficient automation workflows using playbooks and reusable modules.
        </p>
        <ul>
          <li><strong>Advantages:</strong> Efficient provisioning, hands-on automation skills, improved scalability</li>
          <li><strong>Careers:</strong> Automation Engineer, DevOps Engineer, System Integrator</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Kubernetes (CKA) -->
    <div class="service-item">
      <img src="./images/kubernates.jpg" alt="Certified Kubernetes Administrator" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Certified Kubernetes Administrator (CKA)</h3>
        <p><strong>Duration:</strong> 2 Months | <strong>Cost:</strong> $450</p>
        <p>
          Prepare for the CKA exam and gain deep expertise in Kubernetes cluster deployment, application scaling, and security. Learn to manage and troubleshoot container orchestration environments effectively.
        </p>
        <ul>
          <li><strong>Advantages:</strong> CKA exam prep, Kubernetes fluency, container orchestration mastery</li>
          <li><strong>Careers:</strong> Kubernetes Administrator, Site Reliability Engineer, Platform Engineer</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- OpenShift -->
    <div class="service-item">
      <img src="./images/openshift.jpg" alt="Red Hat OpenShift" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Red Hat OpenShift</h3>
        <p><strong>Duration:</strong> 2 Months | <strong>Cost:</strong> $400</p>
        <p>
          Learn to develop and manage enterprise-grade containerized applications using OpenShift. Integrate CI/CD pipelines, enhance application scalability, and leverage OpenShift's robust features for resilient deployments.
        </p>
        <ul>
          <li><strong>Advantages:</strong> OpenShift architecture, CI/CD integration, container lifecycle mastery</li>
          <li><strong>Careers:</strong> OpenShift Engineer, Cloud Developer, DevOps Specialist</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- DevOps Practices -->
    <div class="service-item">
      <img src="./images/devops.jpg" alt="DevOps Practices" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">DevOps Practices</h3>
        <p><strong>Duration:</strong> 2 Months | <strong>Cost:</strong> $450</p>
        <p>
          Embrace the DevOps mindset. Learn to design and implement CI/CD pipelines, automate infrastructure with tools like Terraform and Ansible, and monitor systems for performance and reliability.
        </p>
        <ul>
          <li><strong>Advantages:</strong> Real-world DevOps tools, agile delivery, automation-first mindset</li>
          <li><strong>Careers:</strong> DevOps Engineer, Release Manager, SRE (Site Reliability Engineer)</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- AWS Cloud Computing -->
    <div class="service-item">
      <img src="./images/aws.jpg" alt="AWS Cloud Computing" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">AWS Cloud Computing</h3>
        <p><strong>Duration:</strong> 2 Months | <strong>Cost:</strong> $450</p>
        <p>
          Gain in-depth knowledge of AWS services including EC2, S3, VPC, and Lambda. Learn to design secure cloud architectures and automate infrastructure using CloudFormation.
        </p>
        <ul>
          <li><strong>Advantages:</strong> AWS hands-on, serverless computing, security & architecture design</li>
          <li><strong>Careers:</strong> Cloud Engineer, AWS Solutions Architect, Cloud Administrator</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

    <!-- Terraform -->
    <div class="service-item">
      <img src="./images/teraform.png" alt="Terraform Infrastructure as Code" class="service-img octagon">
      <div class="service-content">
        <h3 class="service-name">Terraform Infrastructure as Code</h3>
        <p><strong>Duration:</strong> 1 Month | <strong>Cost:</strong> $300</p>
        <p>
          Master Infrastructure as Code (IaC) with Terraform. Learn to deploy modular, reusable cloud infrastructure across multi-cloud environments with proper state management and version control.
        </p>
        <ul>
          <li><strong>Advantages:</strong> IaC skills, scalable deployments, cloud-agnostic expertise</li>
          <li><strong>Careers:</strong> Infrastructure Engineer, DevOps Automation Specialist, Cloud Consultant</li>
        </ul>
        <div class="stars">★★★★★</div>
      </div>
    </div>

  </div>

  <p class="section-outro">
    <strong>Why Choose Us?</strong><br>
    • Learn from industry professionals with hands-on experience.<br>
    • Real-world labs and practical projects.<br>
    • Certification-focused curriculum aligned with job market demands.<br>
    • Flexible schedules and online/offline options.<br>
    <br>
    <strong>Invest in Your Future Today!</strong><br>
    Contact us to enroll and accelerate your IT career journey.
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