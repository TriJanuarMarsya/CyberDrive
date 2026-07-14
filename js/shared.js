// shared.js - Hamburger menu toggle
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.hamburger').forEach(function(btn) {
        btn.addEventListener('click', function() {
            this.classList.toggle('active');
            var navRight = this.closest('nav').querySelector('.nav-right');
            if (navRight) navRight.classList.toggle('show');
        });
    });

    // Close menu when clicking a link
    document.querySelectorAll('.nav-links a').forEach(function(link) {
        link.addEventListener('click', function() {
            var nav = this.closest('nav');
            var btn = nav.querySelector('.hamburger');
            var navRight = nav.querySelector('.nav-right');
            if (btn) btn.classList.remove('active');
            if (navRight) navRight.classList.remove('show');
        });
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('nav')) {
            document.querySelectorAll('.hamburger.active').forEach(function(btn) {
                btn.classList.remove('active');
                var navRight = btn.closest('nav').querySelector('.nav-right');
                if (navRight) navRight.classList.remove('show');
            });
        }
    });
});
