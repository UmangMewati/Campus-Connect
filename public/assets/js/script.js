// Dark Mode Toggle
const themeToggle = document.getElementById("theme-toggle");
let savedTheme = localStorage.getItem("theme");

if (savedTheme === "dark") {
    document.body.classList.add("dark-mode");
    if (themeToggle) themeToggle.innerHTML = "☀️";
}

if (themeToggle) {
    themeToggle.addEventListener("click", function () {
        document.body.classList.toggle("dark-mode");
        if (document.body.classList.contains("dark-mode")) {
            themeToggle.innerHTML = "☀️";
            localStorage.setItem("theme", "dark");
        } else {
            themeToggle.innerHTML = "🌙";
            localStorage.setItem("theme", "light");
        }
    });
}

// Community Statistics Counter Animation
const counters = document.querySelectorAll(".counter");
if (counters.length > 0) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = Number(counter.dataset.target);
                let count = 0;
                const increment = Math.ceil(target / 100);
                const updateCounter = () => {
                    count += increment;
                    if (count >= target) {
                        counter.innerText = target + "+";
                    } else {
                        counter.innerText = count;
                        requestAnimationFrame(updateCounter);
                    }
                };
                updateCounter();
                observer.unobserve(counter);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
}

// Daily Inspiration Quote Generator
const quotes = [
    { text: "It always seems impossible until it's done.", author: "Nelson Mandela" },
    { text: "Believe you can and you're halfway there.", author: "Theodore Roosevelt" },
    { text: "Great things are done by a series of small things brought together.", author: "Vincent van Gogh" },
    { text: "Your limitation—it's only your imagination.", author: "Unknown" },
    { text: "The secret of getting ahead is getting started.", author: "Mark Twain" },
    { text: "Don't watch the clock; do what it does. Keep going.", author: "Sam Levenson" },
    { text: "Success is the sum of small efforts, repeated day in and day out.", author: "Robert Collier" },
    { text: "Dream big. Start small. Act now.", author: "Robin Sharma" },
    { text: "The beautiful thing about learning is that nobody can take it away from you.", author: "B. B. King" }
];

const quoteElement = document.getElementById("daily-quote");
const authorElement = document.getElementById("quote-author");
const quoteButton = document.getElementById("new-quote-btn");

if (quoteElement && authorElement && quoteButton) {
    let currentQuote = -1;
    function showQuote(index) {
        quoteElement.textContent = `"${quotes[index].text}"`;
        authorElement.textContent = `— ${quotes[index].author}`;
    }
    function generateQuote() {
        let randomIndex;
        do {
            randomIndex = Math.floor(Math.random() * quotes.length);
        } while (randomIndex === currentQuote && quotes.length > 1);
        currentQuote = randomIndex;
        showQuote(currentQuote);
    }
    quoteButton.addEventListener("click", generateQuote);
    generateQuote();
}