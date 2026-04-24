{{-- Navbar JS: scroll shadow, user dropdown, hamburger mobile menu --}}
<script>
    // Navbar scroll shadow
    window.addEventListener('scroll', function() {
        var navbar = document.getElementById('navbar');
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 10);
        }
    });

    // User dropdown (logged in)
    var navUserBtn = document.getElementById('navUserBtn');
    if (navUserBtn) {
        navUserBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('navUserDropdown').classList.toggle('open');
        });
        document.addEventListener('click', function() {
            var dd = document.getElementById('navUserDropdown');
            if (dd) dd.classList.remove('open');
        });
    }

    // Mobile hamburger menu
    var hamburger = document.querySelector('.hamburger');
    if (hamburger) {
        hamburger.addEventListener('click', function() {
            var links = document.querySelector('.navbar-links');
            if (links.style.display === 'flex') {
                links.style.display = 'none';
            } else {
                links.style.display = 'flex';
                links.style.flexDirection = 'column';
                links.style.position = 'absolute';
                links.style.top = '72px';
                links.style.left = '0';
                links.style.right = '0';
                links.style.background = 'white';
                links.style.padding = '24px';
                links.style.gap = '16px';
                links.style.boxShadow = '0 8px 24px rgba(0,0,0,0.1)';
            }
        });
    }
</script>
