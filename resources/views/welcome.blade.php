<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eset Up - Software Development Company</title>
    
    <!-- Bootstrap CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-dark" href="#home">Eset Up</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark" href="#service">Service</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark" href="#price">Price</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark" href="#testimonial">Testimonial</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-3" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section id="home" class="py-7" style="padding-top: 8rem !important;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-dark mb-3">
                        Great software is built with <span class="text-primary">amazing developers</span>
                    </h1>
                    <p class="lead text-muted mb-4">
                        We help build and manage a team of world-class developers to bring your vision to life.
                    </p>
                    <a href="#contact" class="btn btn-primary btn-lg px-4 py-2">Get Started</a>
                </div>
                <div class="col-lg-6">
                    <!-- Placeholder for 3D illustration of person with laptop -->
                    <div class="d-flex justify-content-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 300px; height: 300px;">
                            <i class="fas fa-user fa-5x text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Decorative line -->
        <div class="decoration-line"></div>
    </section>
    
    <!-- Wide Purple Banner -->
    <section class="wide-banner">
        <div class="wide-banner-content">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="display-5 fw-bold mb-3">Hire the world's best developers and designers around!</h2>
                    </div>
                    <div class="col-lg-4 text-lg-end text-center">
                        <a href="#contact" class="btn hire-developers-btn">HIRE DEVELOPERS</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Decorative shapes -->
        <div class="decoration-shape decoration-shape-1"></div>
        <div class="decoration-shape decoration-shape-2"></div>
    </section>
    
    <!-- Clients Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="fw-bold text-danger mb-3">Meet Our Clients</h2>
                    <p class="text-muted">These guys are using our service and they're more than happier ever.</p>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-2 col-6">
                    <div class="client-logo text-center p-3">
                        <div class="bg-light rounded p-4 text-center fw-bold">UBER</div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="client-logo text-center p-3">
                        <div class="bg-light rounded p-4 text-center fw-bold">Google</div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="client-logo text-center p-3">
                        <div class="bg-light rounded p-4 text-center fw-bold">PayPal</div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="client-logo text-center p-3">
                        <div class="bg-light rounded p-4 text-center fw-bold">Microsoft</div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="client-logo text-center p-3">
                        <div class="bg-light rounded p-4 text-center fw-bold">Dribbble</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Decorative line -->
        <div class="decoration-line"></div>
    </section>
    
    <!-- Feature/Boost Section -->
    <section id="about" class="py-7">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <!-- Placeholder for 3D illustration of person riding a rocket -->
                    <div class="d-flex justify-content-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 300px; height: 300px;">
                            <i class="fas fa-rocket fa-5x text-muted"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-dark mb-4">
                        Boost your agencies by choosing <span class="text-secondary">Ninja Developers</span>
                    </h2>
                    <p class="lead text-muted mb-4">
                        Create custom landing pages with Shades that convert more visitors than any website, no coding required.
                    </p>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <span class="fw-medium text-dark">Custom Software Development</span>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <span class="fw-medium text-dark">Mobile App Development</span>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <span class="fw-medium text-dark">Cloud Infrastructure</span>
                    </div>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <span class="fw-medium text-dark">24/7 Support & Maintenance</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Decorative shapes -->
    <div class="decoration-shape decoration-shape-1"></div>
    <div class="decoration-shape decoration-shape-2"></div>
    
    <!-- Services Section -->
    <section id="services" class="py-7 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold text-dark-gray mb-3 fadeInUp">
                        Our <span class="text-primary">Services</span>
                    </h2>
                    <p class="lead text-light-gray fadeInUp" style="animation-delay: 0.3s;">
                        Comprehensive software solutions to help your business thrive in the digital age
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm fadeInUp" style="animation-delay: 0.6s;">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-gradient-primary">
                                <i class="fas fa-globe fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Web Development</h5>
                            <p class="card-text text-light-gray">Custom websites and web applications built with modern technologies and best practices.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm fadeInUp" style="animation-delay: 0.7s;">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-gradient-primary">
                                <i class="fas fa-mobile-alt fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Mobile Development</h5>
                            <p class="card-text text-light-gray">Native and cross-platform mobile applications for iOS and Android platforms.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm fadeInUp" style="animation-delay: 0.8s;">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-gradient-primary">
                                <i class="fas fa-cloud fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Cloud Solutions</h5>
                            <p class="card-text text-light-gray">Scalable cloud infrastructure and DevOps solutions for modern applications.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm fadeInUp" style="animation-delay: 0.9s;">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-gradient-primary">
                                <i class="fas fa-palette fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">UI/UX Design</h5>
                            <p class="card-text text-light-gray">Beautiful and intuitive user interfaces designed for optimal user experience.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm fadeInUp" style="animation-delay: 1.0s;">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-gradient-primary">
                                <i class="fas fa-cogs fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">DevOps</h5>
                            <p class="card-text text-light-gray">Automated deployment, monitoring, and infrastructure management solutions.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm fadeInUp" style="animation-delay: 1.1s;">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-gradient-primary">
                                <i class="fas fa-headset fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Support & Maintenance</h5>
                            <p class="card-text text-light-gray">24/7 technical support and ongoing maintenance for your applications.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Decorative line -->
    <div class="decoration-line"></div>
    
    <!-- Pricing Section -->
    <section id="price" class="py-7 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold text-dark mb-3">Our Price</h2>
                    <p class="lead text-muted">choose the price that suits your needs, we will always give the best for you.</p>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Base Plan -->
                <div class="col-lg-4">
                    <div class="card pricing-card h-100">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold text-dark mb-3">Base</h5>
                            <div class="d-flex align-items-baseline justify-content-center mb-4">
                                <span class="text-primary fw-bold fs-4">$</span>
                                <span class="display-4 fw-bold text-dark">50</span>
                                <span class="text-muted">/month</span>
                            </div>
                            <ul class="list-unstyled mb-4">
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Basic Website</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>5 Pages</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Contact Form</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Basic SEO</span>
                                </li>
                            </ul>
                            <a href="#contact" class="btn btn-outline-primary w-100">Choose plan</a>
                        </div>
                    </div>
                </div>
                
                <!-- Pro Plan -->
                <div class="col-lg-4">
                    <div class="card pricing-card h-100 popular">
                        <div class="popular-badge">Most Popular</div>
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold text-white mb-3">Pro</h5>
                            <div class="d-flex align-items-baseline justify-content-center mb-4">
                                <span class="text-white fw-bold fs-4">$</span>
                                <span class="display-4 fw-bold text-white">100</span>
                                <span class="text-white">/month</span>
                            </div>
                            <ul class="list-unstyled mb-4">
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Custom Web Application</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Unlimited Pages</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Database Integration</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Advanced SEO</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Priority Support</span>
                                </li>
                            </ul>
                            <a href="#contact" class="btn hire-developers-btn w-100">Choose plan</a>
                        </div>
                    </div>
                </div>
                
                <!-- Enterprise Plan -->
                <div class="col-lg-4">
                    <div class="card pricing-card h-100">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold text-dark mb-3">Enterprise</h5>
                            <div class="d-flex align-items-baseline justify-content-center mb-4">
                                <span class="text-primary fw-bold fs-4">$</span>
                                <span class="display-4 fw-bold text-dark">200</span>
                                <span class="text-muted">/month</span>
                            </div>
                            <ul class="list-unstyled mb-4">
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Full-Stack Solution</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Mobile App</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Cloud Infrastructure</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>Analytics Dashboard</span>
                                </li>
                                <li class="feature-check">
                                    <i class="fas fa-check"></i>
                                    <span>24/7 Dedicated Support</span>
                                </li>
                            </ul>
                            <a href="#contact" class="btn btn-outline-primary w-100">Choose plan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Decorative line -->
    <div class="decoration-line"></div>
    
    <!-- Testimonials Section -->
    <section id="testimonial" class="py-7 bg-white">
        <div class="container">
            <div class="row">
                <!-- Testimonial Card (Left) -->
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="testimonial-card card h-100 border-0 shadow-sm">
                        <div class="card-body p-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="testimonial-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h5 class="testimonial-title mb-1">Jhone Lown</h5>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                                <p class="card-text fst-italic text-dark mb-0">
                                    "Eset Up transformed our business with their innovative web solution. The team was professional, responsive, and delivered exactly what we needed. User engagement increased by 300% within the first month."
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonials Title and Description (Right) -->
                <div class="col-lg-6 d-flex align-items-center">
                    <div>
                        <h2 class="display-5 fw-bold text-dark mb-4">Testimonials Eset Up Customers</h2>
                        <p class="lead text-muted mb-4">What our customers have to say about our service, check below!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Decorative line -->
    <div class="decoration-line"></div>
    
    <!-- Contact Section -->
    <section id="contact" class="py-7 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold text-dark-gray mb-3 fadeInUp">
                        Get In <span class="text-primary">Touch</span>
                    </h2>
                    <p class="lead text-light-gray fadeInUp" style="animation-delay: 0.3s;">
                        Ready to start your project? Let's discuss how we can help you succeed
                    </p>
                </div>
            </div>
            
            <div class="row g-5">
                <div class="col-lg-6">
                    <h3 class="fw-bold text-dark-gray mb-4 fadeInUp" style="animation-delay: 0.6s;">Contact Information</h3>
                    
                    <div class="d-flex align-items-start mb-4 fadeInUp" style="animation-delay: 0.7s;">
                        <div class="icon-circle bg-gradient-primary me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-map-marker-alt text-white"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-gray mb-1">Address</h6>
                            <p class="text-light-gray mb-0">123 Tech Street, Silicon Valley, CA 94025</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4 fadeInUp" style="animation-delay: 0.8s;">
                        <div class="icon-circle bg-gradient-primary me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-phone text-white"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-gray mb-1">Phone</h6>
                            <p class="text-light-gray mb-0">+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4 fadeInUp" style="animation-delay: 0.9s;">
                        <div class="icon-circle bg-gradient-primary me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-envelope text-white"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-gray mb-1">Email</h6>
                            <p class="text-light-gray mb-0">hello@techcorp.com</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start fadeInUp" style="animation-delay: 1.0s;">
                        <div class="icon-circle bg-gradient-primary me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-gray mb-1">Working Hours</h6>
                            <p class="text-light-gray mb-0">Mon - Fri: 9:00 AM - 6:00 PM PST</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm fadeInUp" style="animation-delay: 1.1s;">
                        <div class="card-body p-4">
                            <form>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Your Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" class="form-control" placeholder="Your Email" required>
                                    </div>
                                    <div class="col-12">
                                        <input type="text" class="form-control" placeholder="Subject" required>
                                    </div>
                                    <div class="col-12">
                                        <textarea class="form-control" rows="5" placeholder="Your Message" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter/Subscribe Section -->
    <section class="newsletter-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="display-5 fw-bold mb-3">Subscribe to get notified about update</h2>
                    <p class="lead mb-5">By subscribing with your mail, you will accept our privacy policy.</p>
                    
                    <div class="newsletter-form">
                        <div class="input-group input-group-lg">
                            <input type="email" class="form-control py-3" placeholder="Your email address">
                            <button class="btn subscribe-btn px-4" type="button">Subscribe us</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Decorative shapes -->
    <div class="decoration-shape decoration-shape-1"></div>
    <div class="decoration-shape decoration-shape-2"></div>
    
<!-- Custom Footer -->
    <footer class="custom-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h2 class="footer-logo">Eset Up</h2>
                    <p class="footer-description">Great software is built with amazing developers</p>
                </div>
                
                <div class="footer-links-container">
                    <div class="footer-section">
                        <h3 class="footer-heading">Navigation</h3>
                        <ul class="footer-links">
                            <li><a href="#home">Home</a></li>
                            <li><a href="#about">About</a></li>
                            <li><a href="#services">Service</a></li>
                            <li><a href="#price">Price</a></li>
                            <li><a href="#testimonial">Testimonials</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h3 class="footer-heading">Contact</h3>
                        <ul class="footer-links">
                            <li><i class="fas fa-map-marker-alt"></i> 123 Tech Street, Silicon Valley, CA 94025</li>
                            <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                            <li><i class="fas fa-envelope"></i> hello@techcorp.com</li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h3 class="footer-heading">Follow Us</h3>
                        <div class="social-links">
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p class="copyright">&copy; 2024 Eset Up. All rights reserved.</p>
                    <div class="footer-legal">
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms of Service</a>
                        <a href="#">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
