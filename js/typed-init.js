/**
 * Typed.js Initialization
 */

document.addEventListener('DOMContentLoaded', function() {
    const typedElement = document.getElementById('typed');
    
    if(typedElement) {
        const typed = new Typed('#typed', {
            strings: [
                'Software Engineering Student',
                'Full Stack Developer',
                'Problem Solver',
                'Tech Enthusiast',
                'UI/UX Designer'
            ],
            typeSpeed: 50,
            backSpeed: 30,
            backDelay: 2000,
            startDelay: 500,
            loop: true,
            showCursor: true,
            cursorChar: '|',
            autoInsertCss: true,
            smartBackspace: true
        });
    }
});
