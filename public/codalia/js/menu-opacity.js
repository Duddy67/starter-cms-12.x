document.addEventListener('DOMContentLoaded', () => {
    // Get the elements that need opacity change.
    let navbar = document.getElementById('navbar');
    const navbarToggler = document.getElementById('navbar-toggler');
    const heroHeight = document.getElementById('hero').clientHeight;
    let opacity = 0;

    // Compute whether the navbar toggler is collapsed.
    const togglerBreakPoint = 992;
    let isCollapsed = window.innerWidth < togglerBreakPoint;

    // Check if the navbar toggler is used (ie: small screens).
    if (isCollapsed) {
        navbarToggler.addEventListener('click', (e) => {
            // Menu closed
            if (navbarToggler.classList.contains('collapsed')) {
                navbar.style.backgroundColor = 'rgb(0,0,0, ' + opacity + ')';
            }
            // Menu opened
            else {
                // Apply background color.
                navbar.style.backgroundColor = 'rgb(0,0,0, 1)';
            }
        });
    }

    // Make sure background color is applied in case of page reloading while 
    // current scrolling is past the hero height.
    if (window.scrollY > heroHeight) {
        navbar.style.backgroundColor = 'rgb(0,0,0, 1)';
    }

    document.addEventListener('scroll', (e) => {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        // Change the opacity rate.
        opacity = 0 + scrollTop / 150;
        // Apply the opacity to the elements.
        navbar.style.backgroundColor = 'rgb(0,0,0, ' + opacity + ')';
    });
});

