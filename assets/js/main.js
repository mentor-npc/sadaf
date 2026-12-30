// Sadaf (Marvarid) Partikllarini Yaratish
function createSadafParticles() {
    const container = document.getElementById('sadaf-container');
    const sadafIcons = ['💎', '✨', '🌟', '⭐', '🔶', '🔷', '💠', '💎', '✨', '🌟'];
    
    sadafIcons.forEach((icon, index) => {
        const particle = document.createElement('div');
        particle.className = 'sadaf-particle';
        particle.textContent = icon;
        particle.style.left = `${Math.random() * 100}vw`;
        particle.style.fontSize = `${Math.random() * 15 + 15}px`;
        
        // Rangi
        const colors = ['#e9c46a', '#f4a261', '#e76f51', '#2a9d8f', '#4a6fa5'];
        const color = colors[Math.floor(Math.random() * colors.length)];
        particle.style.color = color;
        
        container.appendChild(particle);
    });
}

// Mobile Menu Toggle
function setupMobileMenu() {
    const menuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    
    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
        menuBtn.innerHTML = mobileMenu.classList.contains('active') 
            ? '<i class="fas fa-times"></i>' 
            : '<i class="fas fa-bars"></i>';
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
        if (!menuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
            mobileMenu.classList.remove('active');
            menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
        }
    });
}

// Smooth Scroll for Anchor Links
function setupSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = targetElement.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                const mobileMenu = document.getElementById('mobileMenu');
                const menuBtn = document.getElementById('mobileMenuBtn');
                if (mobileMenu.classList.contains('active')) {
                    mobileMenu.classList.remove('active');
                    menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                }
            }
        });
    });
}

// Preview Chart
function createPreviewChart() {
    const ctx = document.getElementById('previewChart').getContext('2d');
    
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['1', '5', '10', '15', '20', '25', '30'],
            datasets: [{
                label: 'Xarajatlar',
                data: [65, 59, 80, 81, 56, 55, 40],
                backgroundColor: 'rgba(74, 111, 165, 0.1)',
                borderColor: 'rgba(74, 111, 165, 1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: 'white',
                pointBorderColor: 'rgba(74, 111, 165, 1)',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    }
                },
                x: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                }
            }
        }
    });
    
    return chart;
}

// Initialize everything when page loads
document.addEventListener('DOMContentLoaded', function() {
    createSadafParticles();
    setupMobileMenu();
    setupSmoothScroll();
    createPreviewChart();
});