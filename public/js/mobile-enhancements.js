// Mobile Enhancements for EatzHub
document.addEventListener("DOMContentLoaded", function() {
    
    // Detect if it's a mobile device
    const isMobile = window.innerWidth <= 768;
    const isTablet = window.innerWidth > 768 && window.innerWidth <= 1024;
    
    // Improve cart behavior on mobile
    if (isMobile) {
        const cartDropdowns = document.querySelectorAll("[x-data*=\"open\"]");
        cartDropdowns.forEach(dropdown => {
            const button = dropdown.querySelector("button");
            const menu = dropdown.querySelector("div[x-show=\"open\"]");
            
            if (button && menu) {
                // Add mobile classes to cart menu
                menu.classList.add("mobile-cart-dropdown");
            }
        });
    }
    
    // Improve mobile menu behavior
    const mobileMenuButton = document.getElementById("mobile-menu-button");
    const mobileMenu = document.getElementById("mobile-menu");
    
    if (mobileMenuButton && mobileMenu) {
        // Close menu on scroll
        let scrollTimeout;
        window.addEventListener("scroll", function() {
            if (!mobileMenu.classList.contains("hidden")) {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(() => {
                    if (window.scrollY > 100) {
                        mobileMenu.classList.add("hidden");
                        mobileMenuButton.innerHTML = `
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        `;
                    }
                }, 150);
            }
        });
    }
    
    console.log("Mobile enhancements loaded successfully");
});
