<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Website - Software Development Company</title>
    
    <!-- Bootstrap CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-dark-gray" href="#home">TechCorp</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark-gray" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark-gray" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark-gray" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark-gray" href="#pricing">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark-gray" href="#testimonials">Testimonials</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark-gray" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="bg-light py-5" style="padding-top: 8rem !important;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-dark-gray mb-4">
                        We Build <span class="text-primary">Amazing</span> Digital Solutions
                    </h1>
                    <p class="lead text-light-gray mb-4">
                        Transform your business with cutting-edge software solutions. We specialize in web development, mobile apps, and cloud infrastructure.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#contact" class="btn btn-primary btn-lg px-4">Get Started</a>
                        <a href="#services" class="btn btn-outline-primary btn-lg px-4">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-gradient-primary rounded-3 p-5 text-white text-center" style="background: linear-gradient(135deg, var(--primary-pink) 0%, var(--primary-purple) 100%);">
                        <i class="fas fa-code fa-4x mb-3"></i>
                        <h3 class="fw-bold">Modern Development</h3>
                        <p class="mb-0">Built with the latest technologies</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Clients Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <p class="text-light-gray mb-4">Trusted by leading companies worldwide</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-2 col-6">
                    <div class="bg-dark text-white rounded p-3 text-center fw-bold">LOGO 1</div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="bg-dark text-white rounded p-3 text-center fw-bold">LOGO 2</div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="bg-dark text-white rounded p-3 text-center fw-bold">LOGO 3</div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="bg-dark text-white rounded p-3 text-center fw-bold">LOGO 4</div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="bg-dark text-white rounded p-3 text-center fw-bold">LOGO 5</div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="bg-dark text-white rounded p-3 text-center fw-bold">LOGO 6</div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-light py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-dark-gray mb-4">
                        Boost Your <span class="text-primary">Business</span> Growth
                    </h2>
                    <p class="lead text-light-gray mb-4">
                        We help businesses scale and succeed in the digital world with innovative software solutions and expert guidance.
                    </p>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <span class="fw-medium text-dark-gray">Custom Software Development</span>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <span class="fw-medium text-dark-gray">Mobile App Development</span>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <span class="fw-medium text-dark-gray">Cloud Infrastructure</span>
                    </div>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <span class="fw-medium text-dark-gray">24/7 Support & Maintenance</span>
                    </div>
                    
                    <a href="#contact" class="btn btn-primary btn-lg px-4">Get Started Today</a>
                </div>
                <div class="col-lg-6">
                    <div class="bg-gradient-primary rounded-3 p-5 text-white text-center" style="background: linear-gradient(135deg, var(--primary-pink) 0%, var(--primary-purple) 100%);">
                        <i class="fas fa-rocket fa-4x mb-3"></i>
                        <h3 class="fw-bold">Scale Fast</h3>
                        <p class="mb-0">Grow your business with our solutions</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold text-dark-gray mb-3">
                        Our <span class="text-primary">Services</span>
                    </h2>
                    <p class="lead text-light-gray">
                        Comprehensive software solutions to help your business thrive in the digital age
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                                <i class="fas fa-globe fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Web Development</h5>
                            <p class="card-text text-light-gray">Custom websites and web applications built with modern technologies and best practices.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                                <i class="fas fa-mobile-alt fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Mobile Development</h5>
                            <p class="card-text text-light-gray">Native and cross-platform mobile applications for iOS and Android platforms.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                                <i class="fas fa-cloud fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Cloud Solutions</h5>
                            <p class="card-text text-light-gray">Scalable cloud infrastructure and DevOps solutions for modern applications.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                                <i class="fas fa-palette fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">UI/UX Design</h5>
                            <p class="card-text text-light-gray">Beautiful and intuitive user interfaces designed for optimal user experience.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                                <i class="fas fa-cogs fa-2x text-white"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">DevOps</h5>
                            <p class="card-text text-light-gray">Automated deployment, monitoring, and infrastructure management solutions.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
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

    <!-- Pricing Section -->
    <section id="pricing" class="bg-light py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold text-dark-gray mb-3">
                        Simple <span class="text-primary">Pricing</span>
                    </h2>
                    <p class="lead text-light-gray">
                        Choose the perfect plan for your business needs
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Starter</h5>
                            <div class="d-flex align-items-baseline justify-content-center mb-3">
                                <span class="text-primary fw-bold fs-4">$</span>
                                <span class="display-4 fw-bold text-dark-gray">999</span>
                                <span class="text-light-gray">/month</span>
                            </div>
                            <ul class="list-unstyled mb-4">
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Basic Website
                                </li>
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    5 Pages
                                </li>
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Contact Form
                                </li>
                                <li class="py-2 d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Basic SEO
                                </li>
                            </ul>
                            <a href="#contact" class="btn btn-outline-primary w-100">Get Started</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm border-primary" style="transform: scale(1.05);">
                        <div class="card-body text-center p-4">
                            <span class="badge bg-primary position-absolute top-0 start-50 translate-middle-x mt-3">Most Popular</span>
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Professional</h5>
                            <div class="d-flex align-items-baseline justify-content-center mb-3">
                                <span class="text-primary fw-bold fs-4">$</span>
                                <span class="display-4 fw-bold text-dark-gray">2,499</span>
                                <span class="text-light-gray">/month</span>
                            </div>
                            <ul class="list-unstyled mb-4">
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Custom Web Application
                                </li>
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Unlimited Pages
                                </li>
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Database Integration
                                </li>
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Advanced SEO
                                </li>
                                <li class="py-2 d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Priority Support
                                </li>
                            </ul>
                            <a href="#contact" class="btn btn-primary w-100">Get Started</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold text-dark-gray mb-3">Enterprise</h5>
                            <div class="d-flex align-items-baseline justify-content-center mb-3">
                                <span class="text-primary fw-bold fs-4">$</span>
                                <span class="display-4 fw-bold text-dark-gray">4,999</span>
                                <span class="text-light-gray">/month</span>
                            </div>
                            <ul class="list-unstyled mb-4">
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Full-Stack Solution
                                </li>
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Mobile App
                                </li>
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Cloud Infrastructure
                                </li>
                                <li class="py-2 border-bottom d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    Analytics Dashboard
                                </li>
                                <li class="py-2 d-flex align-items-center">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    24/7 Dedicated Support
                                </li>
                            </ul>
                            <a href="#contact" class="btn btn-outline-primary w-100">Get Started</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-5 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold text-dark-gray mb-3">
                        What Our <span class="text-primary">Clients</span> Say
                    </h2>
                    <p class="lead text-light-gray">
                        Don't just take our word for it - hear from our satisfied clients
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <p class="card-text fst-italic text-dark-gray mb-4">
                                "TechCorp transformed our business with their innovative web solution. The team was professional, responsive, and delivered exactly what we needed."
                            </p>
                            <div class="d-flex align-items-center">
                                <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                                    <i class="fas fa-user fa-lg text-white"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark-gray mb-1">Sarah Johnson</h6>
                                    <p class="text-light-gray mb-0">CEO, InnovateTech</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <p class="card-text fst-italic text-dark-gray mb-4">
                                "The mobile app they developed for us exceeded all expectations. User engagement increased by 300% within the first month."
                            </p>
                            <div class="d-flex align-items-center">
                                <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                                    <i class="fas fa-user fa-lg text-white"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark-gray mb-1">Michael Chen</h6>
                                    <p class="text-light-gray mb-0">CTO, StartupHub</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <p class="card-text fst-italic text-dark-gray mb-4">
                                "Outstanding service and support. They helped us migrate to the cloud seamlessly and our performance improved dramatically."
                            </p>
                            <div class="d-flex align-items-center">
                                <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                                    <i class="fas fa-user fa-lg text-white"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark-gray mb-1">Emily Rodriguez</h6>
                                    <p class="text-light-gray mb-0">Operations Director, GlobalCorp</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="bg-light py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold text-dark-gray mb-3">
                        Get In <span class="text-primary">Touch</span>
                    </h2>
                    <p class="lead text-light-gray">
                        Ready to start your project? Let's discuss how we can help you succeed
                    </p>
                </div>
            </div>
            
            <div class="row g-5">
                <div class="col-lg-6">
                    <h3 class="fw-bold text-dark-gray mb-4">Contact Information</h3>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                            <i class="fas fa-map-marker-alt text-white"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-gray mb-1">Address</h6>
                            <p class="text-light-gray mb-0">123 Tech Street, Silicon Valley, CA 94025</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                            <i class="fas fa-phone text-white"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-gray mb-1">Phone</h6>
                            <p class="text-light-gray mb-0">+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                            <i class="fas fa-envelope text-white"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-gray mb-1">Email</h6>
                            <p class="text-light-gray mb-0">hello@techcorp.com</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-gray mb-1">Working Hours</h6>
                            <p class="text-light-gray mb-0">Mon - Fri: 9:00 AM - 6:00 PM PST</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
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

    <!-- Footer -->
    <footer class="bg-dark-gray text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="fw-bold mb-3">TechCorp</h4>
                    <p class="text-light-gray mb-3">
                        We help businesses succeed in the digital world with innovative software solutions and expert guidance.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-pink), var(--primary-purple));">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Services</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light-gray text-decoration-none">Web Development</a></li>
                        <li class="mb-2"><a href="#" class="text-light-gray text-decoration-none">Mobile Apps</a></li>
                        <li class="mb-2"><a href="#" class="text-light-gray text-decoration-none">Cloud Solutions</a></li>
                        <li class="mb-2"><a href="#" class="text-light-gray text-decoration-none">UI/UX Design</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Company</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light-gray text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="#" class="text-light-gray text-decoration-none">Our Team</a></li>
                        <li class="mb-2"><a href="#" class="text-light-gray text-decoration-none">Careers</a></li>
                        <li class="mb-2"><a href="#" class="text-light-gray text-decoration-none">Blog</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-3">Newsletter</h6>
                    <p class="text-light-gray mb-3">Subscribe to our newsletter for updates and insights</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Your email address">
                        <button class="btn btn-primary" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-light-gray mb-0">&copy; 2024 TechCorp. All rights reserved.</p>
                </div>
                <div class="col-md-6">
                    <ul class="list-unstyled d-flex gap-4 justify-content-md-end mb-0">
                        <li><a href="#" class="text-light-gray text-decoration-none">Privacy Policy</a></li>
                        <li><a href="#" class="text-light-gray text-decoration-none">Terms of Service</a></li>
                        <li><a href="#" class="text-light-gray text-decoration-none">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
