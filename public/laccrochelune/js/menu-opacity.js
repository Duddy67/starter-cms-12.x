document.addEventListener('DOMContentLoaded', () => {
    // Get the elements that need opacity change.
    let navbar = document.getElementById('laccrochelune-navbar');
    let navbarBrand = document.getElementById('navbar-brand');
    let navbarSubtitle = document.getElementById('navbar-subtitle');
    const navbarToggler = document.getElementById('navbar-toggler');
    const heroHeight = document.getElementById('hero').clientHeight;
    let opacity = 0;

    // Compute whether the navbar toggler is collapsed.
    const togglerBreakPoint = 992;
    let isCollapsed = window.innerWidth < togglerBreakPoint;

    // Check for orientation (smartphone + tablet).
    screen.orientation.addEventListener('change', function(e) {
        // Check the min-width 992px media query.
        const mql = window.matchMedia('(min-width: 992px)');

        if (e.target.type == 'portrait-primary') {
            // Test the media query.
            // The screen size is less than 992px.
            if (mql.matches) {
                // The navbar brand is always visible.
                navbarBrand.style.opacity = 1;
                isCollapsed = true;
            }
        }
        // landscape-primary
        else {
            // The screen size is 992px wide or more.
            if (!mql.matches) {
                navbarBrand.style.opacity = 0;
                isCollapsed = false;
            }
        }
    });

    // Check if the navbar toggler is used (ie: small screens).
    if (isCollapsed) {
        navbarToggler.addEventListener('click', (e) => {
            // Menu closed
            if (navbarToggler.classList.contains('collapsed')) {
                navbar.style.backgroundColor = 'rgb(5,5,4, ' + opacity + ')';
                // Show navbar brand again with current opacity value.
                navbarBrand.style.opacity = opacity;
            }
            // Menu opened
            else {
                navbar.style.backgroundColor = 'rgb(5,5,4, 1)';
                // Always show navbar brand with full opacity
                navbarBrand.style.opacity = 1;
            }
        });
    }

    // Always start with navbar brand hidden.
    navbarBrand.style.opacity = 0;
    navbarSubtitle.style.opacity = 0;

    // Make sure navbar brand and subtitle are hidden when scrolling is at the top.
    if (window.scrollY < 10 && !isCollapsed) {
        navbarBrand.style.opacity = 0;
        navbarSubtitle.style.opacity = 0;
    }

    // Make sure navbar brand and subtitle are visible when scrolling is past the hero height.
    if (window.scrollY > heroHeight) {
        navbarBrand.style.opacity = 1;
        navbarSubtitle.style.opacity = 1;
    }

    document.addEventListener('scroll', (e) => {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        // Change the opacity rate.
        opacity = 0 + scrollTop / 500;
        // Apply the opacity to the elements.
        navbar.style.backgroundColor = 'rgb(5,5,4, ' + opacity + ')';

        if (!isCollapsed) {
            navbarBrand.style.opacity = opacity;
        }
            navbarBrand.style.opacity = opacity;

        navbarSubtitle.style.opacity = opacity;
    });
});

