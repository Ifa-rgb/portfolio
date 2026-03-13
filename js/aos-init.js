/**
 * AOS Animation Initialization
 */

document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        // Global settings
        disable: false, // accepts: 'phone', 'tablet', 'mobile', boolean, expression function
        startEvent: 'DOMContentLoaded', // name of the event dispatched on the document, that AOS should initialize on
        initClassName: 'aos-init', // class applied after initialization
        animatedClassName: 'aos-animate', // class applied on animation
        useClassNames: false, // if true, will add content of `data-aos` as classes on scroll
        
        // Duration (in ms)
        duration: 800,
        
        // Easing
        easing: 'ease-in-out',
        
        // Delay (in ms)
        delay: 0,
        
        // Offset (in px)
        offset: 120,
        
        // Whether animation should happen only once - while scrolling down
        once: true,
        
        // Whether element should animate out while scrolling past them
        mirror: false,
        
        // Whether to anchor placement right away
        anchorPlacement: 'top-bottom',
    });
    
    // Refresh AOS when new content is loaded (for dynamic content)
    document.addEventListener('newContentLoaded', function() {
        AOS.refresh();
    });
    
    // Refresh on window resize
    window.addEventListener('resize', function() {
        AOS.refresh();
    });
    
    // Handle theme changes
    window.addEventListener('themeChanged', function() {
        // Small delay to allow theme to apply
        setTimeout(() => {
            AOS.refresh();
        }, 100);
    });
});
