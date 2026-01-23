<link rel="stylesheet" href="<?php echo WEB_ROOT; ?>contactus/css/contact.css">
<section class="contact-us">
    <div class="img-background d-flex justify-content-center align-items-center">
        <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedSilay.png">
    </div>

    <div class="fields">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 text-center icon-header">
                    <i class="fa fa-headphones fa-5x"></i>
                    <h2>Contact Us</h2>
                    <p class="lead">Feel free to contact us</p>
                </div>

                <div class="col-12">
                    <form id="contactForm" class="row g-4">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <input type="text" class="form-control" placeholder="Full Name *" required />
                            </div>
                            <div class="form-group mb-3">
                                <input type="email" class="form-control" placeholder="Email Address *" required />
                            </div>
                            <div class="form-group mb-lg-0">
                                <input type="tel" class="form-control" placeholder="Phone Number" />
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <textarea class="form-control" placeholder="Your Message *" required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger btn-lg btn-contact">
                                    <i class="fa fa-paper-plane"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Full Width Map Section -->
<section class="map-section">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1421.285971007411!2d122.97367332823994!3d10.796330167113979!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33af29e26438628b%3A0x2cfe11e1f7b921e3!2sDep%20Ed%20DIVISION%20OF%20SILAY%20CITY!5e1!3m2!1sen!2sph!4v1768868701693!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Get form values
        const fullName = document.querySelector('input[placeholder="Full Name *"]').value;
        const email = document.querySelector('input[placeholder="Email Address *"]').value;
        const phoneNumber = document.querySelector('input[placeholder="Phone Number"]').value;
        const message = document.querySelector('textarea[placeholder="Your Message *"]').value;

        // Create form data object
        const formData = new FormData();
        formData.append('full_name', fullName);
        formData.append('email_address', email);
        formData.append('phone_number', phoneNumber);
        formData.append('message', message);

        // Send data using fetch
        fetch('<?php echo WEB_ROOT; ?>contactus/api/send.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Thank you for contacting Schools Division of Silay City. Your message has been received and we will respond to you shortly.');
                // Reset form
                document.getElementById('contactForm').reset();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while sending your message. Please try again later.');
        });
    });
</script>