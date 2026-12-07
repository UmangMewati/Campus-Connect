<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$studentCount  = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE is_verified = 1")->fetchColumn();
$questionCount = (int)$pdo->query("SELECT COUNT(*) FROM questions WHERE status = 'approved'")->fetchColumn();
$answerCount   = (int)$pdo->query("SELECT COUNT(*) FROM answers")->fetchColumn();
$resourceCount = 0;
try {
    $resourceCount = (int)$pdo->query("SELECT COUNT(*) FROM notes")->fetchColumn();
} catch (Throwable $e) {
    $resourceCount = (int)$pdo->query("SELECT COUNT(*) FROM campus_posts WHERE category = 'Resources'")->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusConnect | GGITS Student Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main>

        <!-- Hero Section -->
        <section class="hero">

            <div class="hero-content">

                <p class="welcome-text">
                    WELCOME TO THE GGITS STUDENT COMMUNITY
                </p>

                <h1>
                    Your campus.<br>
                    Your community.
                </h1>

                <p class="hero-description">
                    Ask questions, share knowledge, discover study resources
                    and connect with fellow students — all in one place.
                </p>

                <div class="hero-buttons">
                    <a href="register.php" class="primary-btn">
                        Join CampusConnect
                    </a>

                    <a href="about.php" class="secondary-btn">
                        Learn More →
                    </a>
                </div>

            </div>

            <div class="hero-visual">

                <div class="visual-card">
                    <div class="visual-icon">🎓</div>

                    <h3>Learn Together</h3>

                    <p>
                        A community where students help students.
                    </p>

                    <div class="visual-tags">
                        <span>Questions</span>
                        <span>Notes</span>
                        <span>Connections</span>
                    </div>
                </div>

            </div>

        </section>


        <!-- Features Section -->
        <section class="features-section">

            <div class="section-heading">

                <p class="section-label">WHAT YOU CAN DO</p>

                <h2>Everything you need, in one place</h2>

                <p>
                    Make your student journey easier with a connected
                    campus community.
                </p>

            </div>


            <div class="feature-container">

                <div class="feature-card">
                    <div class="feature-icon blue">💬</div>
                    <h3>Ask &amp; Answer</h3>
                    <p>
                        Have a doubt? Ask your fellow students and
                        share what you know.
                    </p>
                    <a href="explore.php">Explore Questions →</a>
                </div>

                <div class="feature-card">
                    <div class="feature-icon purple">📚</div>
                    <h3>Study Resources</h3>
                    <p>
                        Find notes, PDFs and academic materials
                        shared by students.
                    </p>
                    <a href="resources.php">Browse Resources →</a>
                </div>

                <div class="feature-card">
                    <div class="feature-icon green">🤝</div>
                    <h3>Build Connections</h3>
                    <p>
                        Discover students, make connections
                        and collaborate with your peers.
                    </p>
                    <a href="connections.php">Find Students →</a>
                </div>

            </div>

        </section>

        <!-- Community Statistics Section -->
        <section class="stats-section">

            <div class="stats-heading">
                <p class="section-label">OUR COMMUNITY</p>
                <h2>Growing together, learning together.</h2>
                <p>
                    A community built on sharing knowledge,
                    helping others and making connections.
                </p>
            </div>

            <div class="stats-container">

                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <h3 class="counter" data-target="<?= max($studentCount, 1) ?>">0</h3>
                    <p>Students Joined</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💬</div>
                    <h3 class="counter" data-target="<?= max($questionCount, 1) ?>">0</h3>
                    <p>Questions Asked</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <h3 class="counter" data-target="<?= max($resourceCount, 1) ?>">0</h3>
                    <p>Resources Shared</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🤝</div>
                    <h3 class="counter" data-target="<?= max($answerCount, 1) ?>">0</h3>
                    <p>Answers Shared</p>
                </div>

            </div>

        </section>

        <!-- Daily Inspiration -->
        <section class="daily-inspiration">
            <div class="inspiration-card">
                <div class="inspiration-label">✨ DAILY INSPIRATION</div>
                <div class="quote-icon">"</div>
                <h2 id="daily-quote">It always seems impossible until it's done.</h2>
                <p id="quote-author">— Nelson Mandela</p>

                <div class="inspiration-footer">
                    <span>💙 A little motivation for your journey today</span>
                    <button id="new-quote-btn">Inspire Me ✨</button>
                </div>
            </div>
        </section>

        <!-- Explore Section -->
        <section class="explore-section">

            <div class="explore-content">
                <p class="section-label">EXPLORE THE PORTAL</p>
                <h2>There's more to discover.</h2>
                <p>
                    CampusConnect brings your academic and student
                    community activities together.
                </p>
            </div>

            <div class="explore-grid">

                <a href="explore.php" class="explore-card">
                    <span class="explore-number">01</span>
                    <h3>Questions &amp; Answers</h3>
                    <p>Discuss doubts and help your classmates.</p>
                    <span class="arrow">↗</span>
                </a>

                <a href="resources.php" class="explore-card">
                    <span class="explore-number">02</span>
                    <h3>Notes &amp; Resources</h3>
                    <p>Access useful academic PDFs and notes.</p>
                    <span class="arrow">↗</span>
                </a>

                <a href="connections.php" class="explore-card">
                    <span class="explore-number">03</span>
                    <h3>Student Connections</h3>
                    <p>Meet students and build your network.</p>
                    <span class="arrow">↗</span>
                </a>

                <a href="about.php" class="explore-card">
                    <span class="explore-number">04</span>
                    <h3>About CampusConnect</h3>
                    <p>Learn about our purpose and community.</p>
                    <span class="arrow">↗</span>
                </a>

            </div>

        </section>

        <!-- Call To Action -->
        <section class="cta-section">
            <h2>Be a part of your campus community.</h2>
            <p>Connect, learn and grow with fellow GGITS students.</p>
            <a href="register.php" class="primary-btn">Get Started →</a>
        </section>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>

</body>
</html>