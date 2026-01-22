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

// Navbar background change on scroll
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = 'none';
    }
});

// Form submission
document.getElementById('inquiryForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    // Here you would typically send data to server
    console.log('Form submitted:', data);
    
    // Show success message
    alert('Thank you for your inquiry! We will contact you soon.');
    this.reset();
});

// Project card interactions
document.querySelectorAll('.project-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

// Gallery lightbox functionality
document.querySelectorAll('.gallery-item').forEach(item => {
    item.addEventListener('click', function() {
        const imgSrc = this.querySelector('img').src;
        // Create lightbox
        const lightbox = document.createElement('div');
        lightbox.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            cursor: pointer;
        `;
        
        const img = document.createElement('img');
        img.src = imgSrc;
        img.style.cssText = `
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            border-radius: 10px;
        `;
        
        lightbox.appendChild(img);
        document.body.appendChild(lightbox);
        
        // Close lightbox on click
        lightbox.addEventListener('click', function() {
            document.body.removeChild(lightbox);
        });
    });
});

// Animation on scroll
function checkScroll() {
    const elements = document.querySelectorAll('.about-content, .project-card, .amenity-item, .gallery-item, .investment-card, .amenity-item-detailed');
    
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        
        if (elementTop < windowHeight - 100) {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }
    });
}

// Initialize elements for animation
document.querySelectorAll('.about-content, .project-card, .amenity-item, .gallery-item, .investment-card, .amenity-item-detailed').forEach(element => {
    element.style.opacity = '0';
    element.style.transform = 'translateY(30px)';
    element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
});

window.addEventListener('scroll', checkScroll);
window.addEventListener('load', checkScroll);

// Counter animation for stats
function animateCounters() {
    const counters = document.querySelectorAll('.stat h4');
    const speed = 200;
    
    counters.forEach(counter => {
        const target = +counter.innerText.replace('+', '');
        const count = +counter.innerText;
        const increment = target / speed;
        
        if (count < target) {
            counter.innerText = Math.ceil(count + increment) + (counter.innerText.includes('+') ? '+' : '');
            setTimeout(animateCounters, 1);
        } else {
            counter.innerText = target + (counter.innerText.includes('+') ? '+' : '');
        }
    });
}

// Intersection Observer for counter animation
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            animateCounters();
            observer.unobserve(entry.target);
        }
    });
});

const aboutStats = document.querySelector('.about-stats');
if (aboutStats) {
    observer.observe(aboutStats);
}

// Mobile menu toggle
document.querySelector('.hamburger')?.addEventListener('click', function() {
    this.classList.toggle('active');
    document.querySelector('.nav-menu').classList.toggle('active');
});

// Slideshow functionality for amenities
let currentSlides = [0, 0]; // For two slideshows

function changeSlide(direction, slideshowIndex) {
    const slideshows = document.querySelectorAll('.amenity-slideshow');
    if (!slideshows[slideshowIndex]) return;
    
    const slides = slideshows[slideshowIndex].querySelectorAll('.slide');
    const totalSlides = slides.length;
    
    // Hide current slide
    slides[currentSlides[slideshowIndex]].classList.remove('active');
    
    // Calculate new slide index
    currentSlides[slideshowIndex] += direction;
    
    if (currentSlides[slideshowIndex] >= totalSlides) {
        currentSlides[slideshowIndex] = 0;
    } else if (currentSlides[slideshowIndex] < 0) {
        currentSlides[slideshowIndex] = totalSlides - 1;
    }
    
    // Show new slide
    slides[currentSlides[slideshowIndex]].classList.add('active');
}

// Auto slideshow
function startSlideshow() {
    setInterval(() => {
        changeSlide(1, 0); // First slideshow
    }, 4000);
    
    setInterval(() => {
        changeSlide(1, 1); // Second slideshow
    }, 4500);
}

// Virtual Tour Functionality
function openVirtualTour() {
    const tourWindow = window.open('', '_blank', 'width=1200,height=800');
    tourWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Virtual Tour - Elite Bungalows</title>
            <style>
                body { margin: 0; padding: 0; background: #000; color: white; font-family: Arial, sans-serif; }
                .tour-container { position: relative; width: 100%; height: 100vh; }
                .tour-nav { position: absolute; bottom: 20px; left: 0; right: 0; text-align: center; z-index: 1000; }
                .nav-btn { background: rgba(201, 169, 110, 0.8); color: white; border: none; padding: 15px 30px; margin: 0 10px; border-radius: 5px; cursor: pointer; }
            </style>
        </head>
        <body>
            <div class="tour-container">
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                    <i class="fas fa-vr-cardboard" style="font-size: 4rem; color: #c9a96e; margin-bottom: 1rem;"></i>
                    <h2>Virtual Tour Coming Soon</h2>
                    <p style="margin: 1rem 0;">Our immersive 360° virtual tour is under development</p>
                    <p>In the meantime, please schedule a site visit to experience our properties</p>
                </div>
                <div class="tour-nav">
                    <button class="nav-btn" onclick="window.close()">Close Tour</button>
                </div>
            </div>
        </body>
        </html>
    `);
}

// Loan Calculator Modal
function openLoanCalculator() {
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
    `;
    
    modal.innerHTML = `
        <div style="background: white; padding: 2rem; border-radius: 15px; max-width: 500px; width: 90%;">
            <h3 style="margin-bottom: 1rem;">Home Loan Calculator</h3>
            <div style="margin: 1rem 0;">
                <label>Loan Amount (₹)</label>
                <input type="range" id="loanAmount" min="1000000" max="100000000" value="5000000" style="width: 100%;">
                <div id="amountValue" style="text-align: center; margin-top: 0.5rem;">₹50,00,000</div>
            </div>
            <div style="margin: 1rem 0;">
                <label>Interest Rate (%)</label>
                <input type="range" id="interestRate" min="5" max="15" step="0.1" value="8.5" style="width: 100%;">
                <div id="rateValue" style="text-align: center; margin-top: 0.5rem;">8.5%</div>
            </div>
            <div style="margin: 1rem 0;">
                <label>Loan Tenure (Years)</label>
                <input type="range" id="loanTenure" min="1" max="30" value="20" style="width: 100%;">
                <div id="tenureValue" style="text-align: center; margin-top: 0.5rem;">20 Years</div>
            </div>
            <div id="loanResult" style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin: 1rem 0; text-align: center;">
                <h4>EMI: ₹45,845/month</h4>
            </div>
            <button onclick="this.closest('div').parentElement.remove()" style="background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%;">Close</button>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Add event listeners for calculator
    const loanAmount = modal.querySelector('#loanAmount');
    const interestRate = modal.querySelector('#interestRate');
    const loanTenure = modal.querySelector('#loanTenure');
    const amountValue = modal.querySelector('#amountValue');
    const rateValue = modal.querySelector('#rateValue');
    const tenureValue = modal.querySelector('#tenureValue');
    const loanResult = modal.querySelector('#loanResult');
    
    function calculateEMI() {
        const principal = parseInt(loanAmount.value);
        const rate = parseFloat(interestRate.value) / 12 / 100;
        const tenure = parseInt(loanTenure.value) * 12;
        
        const emi = principal * rate * Math.pow(1 + rate, tenure) / (Math.pow(1 + rate, tenure) - 1);
        
        loanResult.innerHTML = `<h4>EMI: ₹${emi.toFixed(0)}/month</h4>`;
    }
    
    loanAmount.addEventListener('input', function() {
        amountValue.textContent = '₹' + parseInt(this.value).toLocaleString('en-IN');
        calculateEMI();
    });
    
    interestRate.addEventListener('input', function() {
        rateValue.textContent = this.value + '%';
        calculateEMI();
    });
    
    loanTenure.addEventListener('input', function() {
        tenureValue.textContent = this.value + ' Years';
        calculateEMI();
    });
}

// Particle Background
function createParticles() {
    const container = document.querySelector('.hero');
    if (!container) return;
    
    for (let i = 0; i < 50; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.cssText = `
            position: absolute;
            width: ${Math.random() * 10 + 2}px;
            height: ${Math.random() * 10 + 2}px;
            background: var(--primary);
            border-radius: 50%;
            opacity: 0.3;
            left: ${Math.random() * 100}%;
            top: ${Math.random() * 100}%;
            animation: float 6s ease-in-out infinite;
            animation-delay: ${Math.random() * 5}s;
        `;
        container.appendChild(particle);
    }
}

// Initialize enhanced features
document.addEventListener('DOMContentLoaded', function() {
    createParticles();
    startSlideshow();
    
    // Add floating animation to elements
    document.querySelectorAll('.feature-card, .project-card, .investment-card').forEach(card => {
        card.style.animation = 'float 3s ease-in-out infinite';
    });
});

console.log('Elite Bungalows Website Loaded Successfully! 🏡');