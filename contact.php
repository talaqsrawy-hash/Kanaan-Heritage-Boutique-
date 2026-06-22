<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <main>
            <section class="contact-section">
                <h2>Get in Touch</h2>
                <p>We would love to hear from you. Whether you have a question about our products, shipping, or our artisans, please reach out to us using the details or the form below.</p>

                <address>
                    <strong>Main Showroom:</strong><br>
                    Kanaan Heritage Boutique<br>
                    Star Street, Bethlehem<br>
                    Palestine<br><br>
                    <strong>Telephone:</strong> <a href="tel:+97022740000">+970-2-274-0000</a><br>
                    <strong>Email:</strong> <a href="mailto:contact@kanaanheritage.ps">contact@kanaanheritage.ps</a>
                </address>
            </section>

            <section class="contact-section">
                <h3>Send us a Message</h3>
                <form action="#" method="get">
                    <fieldset>
                        <legend>Contact Form</legend>
                        <div class="form-row">
                            <label for="sender-name">Your Full Name:</label>
                            <input type="text" id="sender-name" name="sender-name" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="form-row">
                            <label for="sender-email">Your Email Address:</label>
                            <input type="email" id="sender-email" name="sender-email" placeholder="e.g. john@example.com" required>
                        </div>
                        <div class="form-row">
                            <label for="sender-location">Your City:</label>
                            <input type="text" id="sender-location" name="sender-location" placeholder="e.g. New York" required>
                        </div>
                        <div class="form-row">
                            <label for="message-subject">Subject:</label>
                            <input type="text" id="message-subject" name="message-subject" placeholder="Order Inquiry" required>
                        </div>
                        <div class="form-row">
                            <label for="message-body">Message:</label>
                            <textarea id="message-body" name="message-body" rows="6" cols="45" placeholder="Write your message here..." required></textarea>
                        </div>
                        <p>
                            <button type="submit" class="btn-submit">Send Message</button>
                            <button type="reset" class="btn-reset">Clear Form</button>
                        </p>
                    </fieldset>
                </form>
            </section>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>