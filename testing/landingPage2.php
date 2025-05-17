<?php
session_start();
$show_success = isset($_SESSION['show_success']) && $_SESSION['show_success'];
$show_error = isset($_SESSION['show_error']) && $_SESSION['show_error'];
unset($_SESSION['show_success'], $_SESSION['show_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CareClerge | Empowering Healthcare</title>

    <link rel="stylesheet" href="landing.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <script defer src="app.js"></script>

    <style>
        #popup-message {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 16px 24px;
            border-radius: 8px;
            font-weight: bold;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease-in-out;
            z-index: 9999;
            color: #fff;
        }
        #popup-message.success { background-color: #28a745; }
        #popup-message.error { background-color: #dc3545; }
        #popup-message.show {
            opacity: 1;
            pointer-events: auto;
        }
    </style>
</head>

<body>
    <header>
        <nav class="nav-bar">
            <div class="logo">CareClerge</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <a href="loginAs.html" target="_blank" class="btn-login">Login</a>
        </nav>
    </header>

    <main>
        <!-- Home -->
        <section id="home" class="section home-section">
            <div class="section-container">
                <div class="hero-content">
                    <h1 class="animate-on-scroll">Redefining Patient-Centered Care</h1>
                    <h2 class="animate-on-scroll">Smart Tools for Health Professionals</h2>
                    <p class="lead-text animate-on-scroll">
                        Seamlessly coordinate tasks, collaborate as a team, and analyze outcomes — all from one integrated platform.
                    </p>
                    <div class="cta-buttons animate-on-scroll">
                        <a href="#" class="btn-primary">Get Started</a>
                        <a href="#" class="btn-secondary">Learn More</a>
                    </div>
                </div>
                <div class="hero-image animate-on-scroll">
                    <div class="image-placeholder"></div>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section id="services" class="section services-section">
            <div class="section-container">
                <h2 class="section-title animate-on-scroll">What We Offer</h2>
                <p class="section-subtitle animate-on-scroll">Optimize your healthcare delivery with our key features.</p>

                <div class="services-grid">
                    <article class="service-card animate-on-scroll">
                        <div class="service-icon"><i class="fas fa-tasks"></i></div>
                        <h3>Task Management</h3>
                        <p>Stay on top of every patient detail with structured task assignment and status tracking.</p>
                    </article>
                    <article class="service-card animate-on-scroll">
                        <div class="service-icon"><i class="fas fa-users"></i></div>
                        <h3>Team Collaboration</h3>
                        <p>Communicate clearly and work in sync with your medical team in real time.</p>
                    </article>
                    <article class="service-card animate-on-scroll">
                        <div class="service-icon"><i class="fas fa-chart-line"></i></div>
                        <h3>Performance Analytics</h3>
                        <p>Track team efficiency, patient outcomes, and operational metrics at a glance.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section id="testimonials" class="section testimonials-section">
            <div class="section-container">
                <h2 class="section-title animate-on-scroll">What Our Patients Say</h2>
                <p class="section-subtitle animate-on-scroll">Real stories. Real impact.</p>

                <div class="testimonials-flex-container">
                    <article class="testimonial-card animate-on-scroll">
                        <figure class="testimonial-image">
                            <img src="pics/462567465_1289495932226193_8545378951424611502_n.jpg" alt="Earl Fred Reyes" class="img-property" />
                        </figure>
                        <div class="testimonial-content">
                            <div class="patient-rating">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <p class="testimonial-text">"Maganda ang serbisyo, dating adik ngayon adik na sayo."</p>
                            <div class="patient-info">
                                <h4>Earl Fred Reyes</h4>
                                <p>Cardiac Patient</p>
                            </div>
                        </div>
                    </article>

                    <article class="testimonial-card animate-on-scroll">
                        <figure class="testimonial-image">
                            <img src="pics/462558992_543182501932913_1174374121030395817_n.jpg" alt="Marvin Acuin" class="img-property" />
                        </figure>
                        <div class="testimonial-content">
                            <div class="patient-rating">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                            </div>
                            <p class="testimonial-text">"Nurse pa lang, gumagaling na ako."</p>
                            <div class="patient-info">
                                <h4>Marvin Acuin</h4>
                                <p>Diabetic sa Sweet Words</p>
                            </div>
                        </div>
                    </article>

                    <article class="testimonial-card animate-on-scroll">
                        <figure class="testimonial-image">
                            <img src="pics/494819621_1777377559507472_7252744918688497641_n.jpg" alt="Jr Marcellana" class="img-property" />
                        </figure>
                        <div class="testimonial-content">
                            <div class="patient-rating">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <p class="testimonial-text">"Akala ko appendicitis na, gutom lang pala. Salamat sa accurate diagnosis!"</p>
                            <div class="patient-info">
                                <h4>Jr Marcellana</h4>
                                <p>Gutom-Not-Apendicitis Survivor</p>
                            </div>
                        </div>
                    </article>

                    <article class="testimonial-card animate-on-scroll">
                        <figure class="testimonial-image">
                            <i class="fas fa-user-circle fa-6x"></i>
                        </figure>
                        <div class="testimonial-content">
                            <div class="patient-rating">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <p class="testimonial-text">"Post-surgery care was seamless. Everything happened right on time."</p>
                            <div class="patient-info">
                                <h4>Michael Chen</h4>
                                <p>Post-Op Patient</p>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Contact -->
        <section id="contact" class="section contact-section">
            <div class="section-container">
                <h2 class="section-title animate-on-scroll">Get in Touch</h2>
                <p class="section-subtitle animate-on-scroll">We’re here to support your healthcare journey.</p>

                <div class="contact-grid">
                    <div class="contact-form animate-on-scroll">
                        <?php if (isset($_GET['msg'])): ?>
                            <?php if ($_GET['msg'] === 'success'): ?>
                                <p style="color:green; font-weight:bold;">Thank you! Your message has been sent successfully.</p>
                            <?php elseif ($_GET['msg'] === 'error'): ?>
                                <p style="color:red; font-weight:bold;">Oops! Something went wrong. Please try again.</p>
                            <?php endif; ?>
                        <?php endif; ?>

                        <form action="contact_submit.php" method="POST">
                            <div class="form-group"><input type="text" name="c_name" placeholder="Your Name" required /></div>
                            <div class="form-group"><input type="email" name="c_email" placeholder="Your Email" required /></div>
                            <div class="form-group"><textarea name="c_message" placeholder="Your Message" rows="5" required></textarea></div>
                            <button type="submit" class="btn-primary">Send Message</button>
                        </form>
                    </div>

                    <div class="contact-info animate-on-scroll">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><p>123 Care Street, Health City, HC 12345</p></div>
                        <div class="info-item"><i class="fas fa-phone"></i><p>+1 (234) 567-8900</p></div>
                        <div class="info-item"><i class="fas fa-envelope"></i><p>info@careclerge.com</p></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-logo">
                <div class="logo">CareClerge</div>
                <p>Compassion-driven technology for modern healthcare.</p>
            </div>
            <div class="footer-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h3>Connect</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 CareClerge. All rights reserved.</p>
        </div>
    </footer>

    <div id="popup-message" class="<?php echo $show_success ? 'success' : ($show_error ? 'error' : ''); ?>">
        <p>
            <?php
            if ($show_success) {
                echo "✅ Thank you for submitting! Your message has been sent.";
            } elseif ($show_error) {
                echo "❌ Error sending message. Please try again.";
            }
            ?>
        </p>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const popup = document.getElementById("popup-message");
            if (popup.classList.contains("success") || popup.classList.contains("error")) {
                popup.classList.add("show");
                setTimeout(() => popup.classList.remove("show"), 4000);
            }
        });
    </script>
</body>
</html>
