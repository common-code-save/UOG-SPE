<?php require "header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - UoG Election Portal</title>
  <link rel="stylesheet" href="style.css"> <!-- External CSS link -->
</head>
<body>

<main class="content">
  <h2>Contact Us</h2>
  <p>If you have questions, suggestions, or need assistance with the UoG Election Portal, our team is here to help. Reach out to us using the information below.</p>

  <section>
    <h3>Contact Information</h3>
    <ul>
      <li><strong>Email:</strong> <a href="mailto:serviceportal@uog.edu.et">serviceportal@uog.edu.et</a></li>
      <li><strong>Phone:</strong> <a href="tel:+251581114747">+251 58 111 4747</a></li>
      <li><strong>Address:</strong> University of Gondar, P.O. Box 196, Gondar, Ethiopia</li>
    </ul>
  </section>

  <section>
    <h3>Send Us a Message</h3>
    <p>Fill out the form below and we will get back to you as soon as possible.</p>
    <form action="send_message.php" method="POST">
      <label for="name">Name:</label><br>
      <input type="text" id="name" name="name" placeholder="Your Name" required><br><br>

      <label for="email">Email:</label><br>
      <input type="email" id="email" name="email" placeholder="Your Email" required><br><br>

      <label for="subject">Subject:</label><br>
      <input type="text" id="subject" name="subject" placeholder="Subject" required><br><br>

      <label for="message">Message:</label><br>
      <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea><br><br>

      <button type="submit">Send Message</button>
    </form>
  </section>

  <section>
    <h3>Follow Us</h3>
    <p>Stay updated with our latest news and events:</p>
    <ul>
      <li><a href="https://www.facebook.com/TheUniversityofGondar" target="_blank">Facebook</a></li>
      <li><a href="https://twitter.com/uogondar" target="_blank">Twitter</a></li>
      <li><a href="https://www.instagram.com/uogondar" target="_blank">Instagram</a></li>
      <li><a href="https://www.linkedin.com/school/university-of-gondar/" target="_blank">LinkedIn</a></li>
      <li><a href="https://t.me/UofGondar" target="_blank">Telegram</a></li>
    </ul>
  </section>
</main>

<?php require "footer.php"; ?>
</body>
</html>
