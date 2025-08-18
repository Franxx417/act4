// Bootstrap 5.3.7
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// Simple smooth scrolling for navigation
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Function to update active navigation links
    function updateActiveNav() {
        // Get all navigation links in header and footer navigation section
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link, .footer-section:first-child .footer-links a');
        
        // Remove active class from all links
        navLinks.forEach(link => {
            link.classList.remove('active');
        });
        
        // Get current hash from URL
        const currentHash = window.location.hash;
        
        // If we have a hash, find matching links and add active class
        if (currentHash) {
            // Find header links
            const headerLinks = document.querySelectorAll(`.navbar-nav .nav-link[href="${currentHash}"]`);
            headerLinks.forEach(link => {
                link.classList.add('active');
            });
            
            // Find footer links (only in the first footer section which is navigation)
            const footerLinks = document.querySelectorAll(`.footer-section:first-child .footer-links a[href="${currentHash}"]`);
            footerLinks.forEach(link => {
                link.classList.add('active');
            });
        } else {
            // If no hash, set home as active by default
            const homeLinks = document.querySelectorAll('.navbar-nav .nav-link[href="#home"], .footer-section:first-child .footer-links a[href="#home"]');
            homeLinks.forEach(link => {
                link.classList.add('active');
            });
        }
    }
    
    // Update active nav on page load
    updateActiveNav();
    
    // Update active nav on hash change
    window.addEventListener('hashchange', updateActiveNav);
    
    // Add click event listeners to navigation links for instant update
    document.querySelectorAll('.navbar-nav .nav-link, .footer-section:first-child .footer-links a').forEach(link => {
        link.addEventListener('click', function(e) {
            // Update active state immediately
            setTimeout(updateActiveNav, 50);
        });
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNav');
        if (navbar) {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }
    });
    
    // Client logo hover effect
    const clientLogos = document.querySelectorAll('.client-logo');
    clientLogos.forEach(logo => {
        logo.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.filter = 'grayscale(0%)';
        });
        
        logo.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
            this.style.filter = 'grayscale(100%)';
        });
    });
});

// Debug: verify Vite assets and footer CSS application
(function debugFooterStyles(){
  const whenReady = () => {
    const footer = document.querySelector('footer.custom-footer');
    const newsletter = document.querySelector('.newsletter-section');
    const firstUl = footer ? footer.querySelector('ul') : null;

    console.group('[EsetUp] Frontend Debug');
    console.log('Vite mode (DEV expected during npm run vite):', typeof import.meta !== 'undefined' ? import.meta.env?.MODE : 'unknown');
    console.log('Vite DEV flag:', typeof import.meta !== 'undefined' ? import.meta.env?.DEV : 'unknown');
    console.log('Footer .custom-footer present:', !!footer);
    if (footer) {
      const cs = getComputedStyle(footer);
      console.log('Footer background:', cs.background || cs.backgroundColor);
      console.log('Footer top border height check (should be 3-4px gradient if applied):', cs.borderTopWidth, cs.borderTopStyle);
    }
    console.log('Newsletter present:', !!newsletter);
    if (newsletter) {
      const ns = getComputedStyle(newsletter);
      console.log('Newsletter background image (should include radial-gradient):', ns.backgroundImage);
      console.log('Newsletter border radius top-left/top-right:', ns.borderTopLeftRadius, ns.borderTopRightRadius);
    }
    console.log('First UL exists inside footer:', !!firstUl);
    if (firstUl) {
      const ulcs = getComputedStyle(firstUl);
      console.log('UL list-style-type (should be "none"):', ulcs.listStyleType);
      console.log('UL padding-left (should be 0):', ulcs.paddingLeft);
    }
    console.groupEnd();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', whenReady);
  } else {
    whenReady();
  }
})();
