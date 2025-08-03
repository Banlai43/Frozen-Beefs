<?php include 'header.php'; 
$page_title = $lang['contact_us_page_title'];
 ?>

<main>
    <section class="contact-section">
        <div class="container">
            <h2><?php echo $lang['contact_us_heading']; ?></h2>
            <div class="contact-info-grid">
                <div class="contact-item">
                    <h3><i class="fas fa-map-marker-alt"></i> <?php echo $lang['address_heading']; ?></h3>
                    <p><?php echo $lang['address_line1']; ?></p>
                    <p><?php echo $lang['address_line2']; ?></p>
                    <p><?php echo $lang['address_line3']; ?></p>
                    <div class="map-embed">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3840.048151970258!2d103.2459956153639!3d16.24682498877065!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3122a57361453267%3A0x2f33f3333467f10b!2sFaculty%20of%20Engineering%2C%20Mahasarakham%20University!5e0!3m2!1sen!2sth!4v1628854432098!5m2!1sen!2sth"
                            width="100%"
                            height="300"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
                <div class="contact-item">
                    <h3><i class="fas fa-phone-alt"></i> <?php echo $lang['contact_info_heading']; ?></h3>
                    <p><strong><?php echo $lang['tel_label']; ?>:</strong> <a href="tel:+66987654321">+66 (0) 98 765 4321</a></p>
                    <p><strong><?php echo $lang['email_label_contact']; ?>:</strong> <a href="mailto:contact@beefexportmsu.com">contact@beefexportmsu.com</a></p>
                    <p><strong><?php echo $lang['line_official_label']; ?>:</strong> @BeefExport</p>
                    <p><strong><?php echo $lang['working_hours_label']; ?>:</strong> <?php echo $lang['working_hours_time']; ?></p>
                </div>
            </div>

            <div class="contact-form-section">
                <h3><?php echo $lang['send_message_heading']; ?></h3>
                 <?php if(isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success" style="color: green; border: 1px solid green; padding: 15px; margin-bottom: 20px; background-color: #d4edda;">
                        <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                    </div>
                <?php endif; ?>
                 <?php if(isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger" style="color: #721c24; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; background-color: #f8d7da;">
                        <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                    </div>
                <?php endif; ?>
                <form id="contactForm" action="submit_contact.php" method="POST">
                    <div class="form-group">
                        <label for="contactName"><?php echo $lang['name_label']; ?>:</label>
                        <input type="text" id="contactName" name="contactName" required>
                    </div>
                    <div class="form-group">
                        <label for="contactEmail"><?php echo $lang['email_label']; ?>:</label>
                        <input type="email" id="contactEmail" name="contactEmail" required>
                    </div>
                    <div class="form-group">
                        <label for="contactSubject"><?php echo $lang['subject_label']; ?>:</label>
                        <input type="text" id="contactSubject" name="contactSubject" required>
                    </div>
                    <div class="form-group">
                        <label for="contactMessage"><?php echo $lang['your_message_label']; ?>:</label>
                        <textarea id="contactMessage" name="contactMessage" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><?php echo $lang['send_button']; ?></button>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>