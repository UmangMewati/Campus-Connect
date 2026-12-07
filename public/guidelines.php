<?php require_once __DIR__ . '/../includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Guidelines | CampusConnect</title>

    <!-- Main Website CSS (Member 1 Global Theme & Dark Mode) -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Subpage CSS (Shared Layout for About, Contact & Guidelines) -->
    <link rel="stylesheet" href="assets/css/about.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <!-- GUIDELINES HERO -->
    <section class="about-hero">
        <h1>Community Guidelines</h1>
        <p>
            Simple rules for respectful questions, helpful answers,
            and safe resource sharing across GGITS.
        </p>
    </section>

    <!-- CORE PRINCIPLES -->
    <section class="about-section">
        <h2>Our Campus Standards</h2>
        <p>
            CampusConnect is built exclusively for students of Gyan Ganga Institute
            of Technology &amp; Sciences. Following these guidelines keeps discussions
            constructive, academic resources reliable, and student privacy protected.
        </p>
    </section>

    <!-- RULES GRID -->
    <section class="mission-vision">
        <div class="mission-card">
            <h2>1. Be Respectful &amp; Supportive</h2>
            <p>
                Treat every classmate, junior, and senior with courtesy.
                Use respectful language, avoid personal attacks or harassment,
                and focus on helping peers learn.
            </p>
        </div>

        <div class="vision-card">
            <h2>2. Keep Content Relevant</h2>
            <p>
                Post genuine academic doubts, exam preparation tips,
                and campus-related updates. Avoid spam, duplicate posts,
                or off-topic advertisements.
            </p>
        </div>

        <div class="mission-card">
            <h2>3. Safe &amp; Accurate Notes</h2>
            <p>
                Label shared PDFs clearly with the proper subject, branch,
                and semester. Do not upload copyrighted textbooks illegally,
                misleading files, or harmful content.
            </p>
        </div>

        <div class="vision-card">
            <h2>4. Respect Student Privacy</h2>
            <p>
                Do not share another student's real name, enrollment number,
                college email, or private chat messages without permission.
                Anonymous posts remain subject to admin moderation.
            </p>
        </div>
    </section>

    <!-- HELPFUL LINKS & REPORTING NOTE -->
    <section class="about-section">
        <h2>Moderation &amp; Reporting</h2>
        <p>
            If you spot spam, abusive replies, or incorrect study files,
            use the report option on any question or answer so our student
            administrators can review and take action. Need help? Visit our
            <a href="contact.php" style="color: #3569e8; font-weight: 600;">Contact Page →</a>
        </p>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>
    <script src="assets/js/about.js"></script>

</body>

</html>