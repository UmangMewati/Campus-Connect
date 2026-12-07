<?php
require_once __DIR__ . '/../includes/auth.php';
$contactSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contactSuccess = 'Thank you! Your message has been received by the CampusConnect team.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | CampusConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/about.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <!-- ABOUT HERO -->
    <section class="about-hero">
        <h1>About CampusConnect</h1>
        <p>
            Connecting students, sharing knowledge,
            and building a stronger campus community.
        </p>
    </section>

    <!-- WHO WE ARE -->
    <section class="about-section">
        <h2>Who We Are</h2>
        <p>
            CampusConnect is a student platform that brings
            students together to ask questions, share resources,
            connect, and collaborate in one place.
        </p>
    </section>

    <!-- MISSION AND VISION -->
    <section class="mission-vision">
        <div class="mission-card">
            <h2>Our Mission</h2>
            <p>
                To create an accessible and collaborative student
                community where knowledge, resources, and ideas
                can be shared freely.
            </p>
        </div>

        <div class="vision-card">
            <h2>Our Vision</h2>
            <p>
                To build a connected campus where every student
                can find academic support, meaningful connections,
                and opportunities to grow.
            </p>
        </div>
    </section>

    <!-- MEET OUR TEAM -->
    <section class="team-section">
        <div class="team-heading">
            <h2>Meet Our Team</h2>
            <p>
                The team behind CampusConnect, working together
                to build a connected student community.
            </p>
        </div>

        <div class="team-grid">
            <div class="team-card">
                <div class="team-image">
                    <img src="assets/images/member1.jpg" alt="Team Member 1">
                </div>
                <h3>Member 1</h3>
                <h4>Research, Planning &amp; Homepage</h4>
                <p>
                    Responsible for project research, planning,
                    homepage development, website layout,
                    navigation, and overall design consistency.
                </p>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="assets/images/member2.jpg" alt="Team Member 2">
                </div>
                <h3>Member 2</h3>
                <h4>Registration, Login &amp; Student Profile</h4>
                <p>
                    Responsible for student registration,
                    login functionality, and student profile
                    management.
                </p>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="assets/images/member3.jpg" alt="Team Member 3">
                </div>
                <h3>Member 3</h3>
                <h4>Questions &amp; Answers</h4>
                <p>
                    Responsible for question posting,
                    answering questions, question details,
                    and managing student discussions.
                </p>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="assets/images/member4.jpg" alt="Team Member 4">
                </div>
                <h3>Member 4</h3>
                <h4>Notes, Resources &amp; Explore</h4>
                <p>
                    Responsible for sharing study resources,
                    uploading and downloading notes, and
                    exploring questions and resources.
                </p>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="assets/images/member5.jpg" alt="Team Member 5">
                </div>
                <h3>Member 5</h3>
                <h4>Connections &amp; Personal Chats</h4>
                <p>
                    Responsible for student connections,
                    connection requests, and private chat
                    functionality between connected students.
                </p>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="assets/images/member6.jpg" alt="Team Member 6">
                </div>
                <h3>Member 6</h3>
                <h4>Admin, Database &amp; Integration</h4>
                <p>
                    Responsible for admin dashboard,
                    database management, backend integration,
                    and website testing.
                </p>
            </div>
        </div>
    </section>

    <!-- CONTACT US -->
    <section class="contact-section" id="contact">
        <div class="contact-heading">
            <h2>Contact Us</h2>
            <p>
                Have a question, suggestion, or feedback?
                We'd love to hear from you.
            </p>
        </div>

        <div class="contact-container">
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p>
                    Feel free to reach out to us regarding
                    CampusConnect or any suggestions for
                    improving our student community.
                </p>

                <div class="contact-detail">
                    <strong>Email</strong>
                    <p>campusconnect@ggits.edu</p>
                </div>

                <div class="contact-detail">
                    <strong>Project</strong>
                    <p>CampusConnect Student Portal</p>
                </div>

                <div class="contact-detail">
                    <strong>Location</strong>
                    <p>Gyan Ganga Institute of Technology &amp; Sciences</p>
                </div>
            </div>

            <div class="contact-form">
                <h3>Send Us a Message</h3>

                <?php if ($contactSuccess): ?>
                    <p style="color:#15803d;font-weight:600;margin-bottom:14px;"><?= htmlspecialchars($contactSuccess) ?></p>
                <?php endif; ?>

                <form method="POST" action="about.php#contact">
                    <div class="form-group">
                        <label for="contact-name">Your Name</label>
                        <input type="text" id="contact-name" name="name" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-email">Email Address</label>
                        <input type="email" id="contact-email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-message">Message</label>
                        <textarea id="contact-message" name="message" rows="4" placeholder="Write your message here..." required></textarea>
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