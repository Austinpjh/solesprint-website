<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = 'Contact Us - SoleSprint';
$pageDescription = 'Get in touch with SoleSprint. We\'re here to help with your running shoe needs.';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = cleanInput($_POST['name'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $subject = cleanInput($_POST['subject'] ?? '');
    $messageText = cleanInput($_POST['message'] ?? '');
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    if (empty($email) || !isValidEmail($email)) {
        $errors[] = 'Valid email is required';
    }
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }
    if (empty($messageText)) {
        $errors[] = 'Message is required';
    }
    
    if (empty($errors)) {
        // Send email
        $to = 'info@solesprint.com';
        $emailSubject = "Contact Form: $subject";
        $emailBody = "<h2>New Contact Form Submission</h2>";
        $emailBody .= "<p><strong>Name:</strong> $name</p>";
        $emailBody .= "<p><strong>Email:</strong> $email</p>";
        $emailBody .= "<p><strong>Subject:</strong> $subject</p>";
        $emailBody .= "<p><strong>Message:</strong><br>$messageText</p>";
        
        if (sendEmail($to, $emailSubject, $emailBody)) {
            $success = true;
            $message = 'Thank you for your message. We\'ll get back to you soon!';
        } else {
            $message = 'Error sending message. Please try again.';
        }
    } else {
        $message = implode('<br>', $errors);
    }
}
?>

<?php include 'includes/header.php'; ?>

<main class="contact-page">
    <div class="container">
        <section class="contact-hero section-block">
            <h1>Contact Us</h1>
            <p>Have questions? We're here to help!</p>
        </section>
        
        <section class="contact-content section-block">
            <div class="contact-info">
                <h2>Get In Touch</h2>
                <p>Whether you need help finding the perfect shoe, have questions about your order, or just want to chat about running, we'd love to hear from you.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <h3>Email</h3>
                        <p><a href="mailto:info@solesprint.com">info@solesprint.com</a></p>
                    </div>
                    <div class="contact-item">
                        <h3>Phone</h3>
                        <p><a href="tel:+6512345678">+65 1234 5678</a></p>
                    </div>
                    <div class="contact-item">
                        <h3>Hours</h3>
                        <p>Monday - Friday: 9am - 6pm SGT<br>
                        Saturday: 10am - 4pm SGT<br>
                        Sunday: Closed</p>
                    </div>
                    <div class="contact-item">
                        <h3>Location</h3>
                        <p>123 Orchard Road<br>
                        #01-234<br>
                        Singapore 238858</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper">
                <h2>Send Us a Message</h2>
                
                <?php if ($message): ?>
                <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
