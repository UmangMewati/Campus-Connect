<?php
require_once __DIR__ . '/../includes/auth.php';
$contactSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contactSuccess = 'Thank you! Your message has been sent to the CampusConnect admins.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | CampusConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/about.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <section class="about-hero">
        <h1>Contact &amp; Support</h1>
        <p>
            Have a question about account approval, community rules,
            or portal features? Reach out to the CampusConnect team.
        </p>
    </section>

    <section class="contact-section" id="contact">
        <div class="contact-container">
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p>
                    Feel free to reach out to us regarding CampusConnect,
                    registration approvals, or suggestions for improving
                    our GGITS student community.
                </p>

                <div class="contact-detail">
                    <strong>Email</strong>
                    <p>campusconnect@ggits.edu</p>
                </div>

                <div class="contact-detail">
                    <strong>Project</strong>
                    <p>CampusConnect | GGITS Student Portal</p>
                </div>

                <div class="contact-detail">
                    <strong>Location</strong>
                    <p>
                        Gyan Ganga Institute of Technology &amp; Sciences,
                        Jabalpur (M.P.)
                    </p>
                </div>

                <div class="contact-detail">
                    <strong>Helpful Links</strong>
                    <p>
                        <a href="index.php" style="color: #3569e8;">Home</a> &bull;
                        <a href="register.php" style="color: #3569e8;">Register</a> &bull;
                        <a href="login.php" style="color: #3569e8;">Login</a> &bull;
                        <a href="guidelines.php" style="color: #3569e8;">Guidelines</a>
                    </p>
                </div>
            </div>

            <div class="contact-form">
                <h3>Send Us a Message</h3>

                <?php if ($contactSuccess): ?>
                    <p style="color:#15803d;font-weight:600;margin-bottom:14px;"><?= htmlspecialchars($contactSuccess) ?></p>
                <?php endif; ?>

                <form action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="contact-name">Your Name</label>
                        <input type="text" id="contact-name" name="name" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-email">College Email Address</label>
                        <input type="email" id="contact-email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-message">Message</label>
                        <textarea id="contact-message" name="message" rows="4" placeholder="Write your message or query here..." required></textarea>
                    </div>

                    <button type="submit">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>
    <script src="assets/js/about.js"></script>

</body>

</html>