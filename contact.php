<?php
// Local testing only: form works but does NOT send emails
$message_sent = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Do nothing with mail – just show success message
    $message_sent = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact - WebiQ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <img src="images/logo.png" alt="WebiQ Logo">
    <h1>WebiQ</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="services.php">Services</a>
    <a href="portfolio.php">Portfolio</a>
    <a href="contact.php">Contact</a>
</nav>

<section>
    <h2>Contact Us</h2>

    <?php if ($message_sent): ?>
        <p style="text-align:center; color:green; font-weight:bold;">
            Thank you, <?php echo htmlspecialchars($name); ?>! Your message has been received successfully.
        </p>
    <?php endif; ?>

    <form action="contact.php" method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <input type="submit" value="Send Message">
    </form>
</section>

<footer>
    &copy; 2026 WebiQ | contact@webiq.com
</footer>

</body>
</html>
