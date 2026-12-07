const revealElements = document.querySelectorAll(
    ".about-section, .mission-card, .vision-card, " +
    ".team-heading, .team-card, .contact-heading, " +
    ".contact-info, .contact-form"
);

revealElements.forEach((element, index) => {
    element.classList.add("reveal");
    if (element.classList.contains("team-card")) {
        element.style.transitionDelay = `${index * 0.1}s`;
    }
});

const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("show");
                observer.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.15 }
);

revealElements.forEach((element) => observer.observe(element));