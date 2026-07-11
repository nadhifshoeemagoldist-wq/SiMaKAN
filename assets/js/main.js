document.addEventListener('DOMContentLoaded', function() {
    // Dropdown yang stabil - tidak ilang saat mouse pindah
    const navDropdowns = document.querySelectorAll('.nav-dropdown');
    
    navDropdowns.forEach(dropdown => {
        const button = dropdown.querySelector('.btn-admin-dropdown');
        const menu = dropdown.querySelector('.dropdown-menu');
        
        if (button && menu) {
            // Show on button hover
            button.addEventListener('mouseenter', () => {
                menu.style.display = 'flex';
            });
            
            // Keep showing while on dropdown
            dropdown.addEventListener('mouseleave', () => {
                menu.style.display = 'none';
            });
        }
    });

    // Scroll reveal animation untuk food cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                entry.target.style.animation = `slideInUp 0.5s ease forwards`;
                entry.target.style.animationDelay = `${(index % 6) * 0.05}s`;
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all food cards
    const foodCards = document.querySelectorAll('.food-card');
    foodCards.forEach(card => {
        card.style.opacity = '0';
        observer.observe(card);
    });
});
