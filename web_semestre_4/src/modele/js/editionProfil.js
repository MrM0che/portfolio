// Animation des points de défilement
document.addEventListener("DOMContentLoaded", () => {
    const scrollContainer = document.querySelector('.main-scroll-wrapper');
    const dots = document.querySelectorAll('.nav-dot');
    const sections = document.querySelectorAll('.full-screen-section');

    if (!scrollContainer || sections.length === 0) return;

    console.log("Script Scrollspy chargé et actif");
    // Gestion du clic sur un point
    dots.forEach(dot => {
        dot.addEventListener('click', (e) => {
            e.preventDefault();

            const targetId = dot.getAttribute('href').substring(1);
            const targetSection = document.getElementById(targetId);

            if (targetSection) {
                targetSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    const observerOptions = {
        root: scrollContainer,
        threshold: 0.2
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                dots.forEach(d => d.classList.remove('active'));

                const activeDot = document.querySelector(`.nav-dot[href="#${entry.target.id}"]`);
                if (activeDot) activeDot.classList.add('active');
            }
        });
    }, observerOptions);

    sections.forEach(section => observer.observe(section));
});