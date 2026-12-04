document.addEventListener('DOMContentLoaded', function () {
    console.log('🌱 EcoSmart loaded successfully.');
    const currentPath = window.location.pathname;
    document.querySelectorAll('.eco-navbar .nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && currentPath.endsWith(href.split('/').pop())) {
            link.classList.add('active');
        }
    });
});