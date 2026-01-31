<?php $title = 'Contact | N-Tech IT International'; //include $_SERVER['DOCUMENT_ROOT'] . './assets/include/header.php'; ?>
<?php include_once __DIR__ . '/../assets/include/header.php'; ?>
    <!-- slider-banner -->
    <section class="about_title_head" style="background-image: linear-gradient( rgb(0 0 0 / 50%), rgb(0 0 0 / 50%)), url(../assets/image/ntech_002.png);">
        <div class="container">
            <h1>Contact Us</h1>
        </div>
    </section>
    <section class="conact_all_wrapper">
        <div class="container">
            <div class="contact_wrap">
                <div class="row no-gutters ">
                    <div class="col-md-6 col-lg-8 ">
                        <div class="form h-100">
                            <h3>Send us a message</h3>

                                  <form class="mb-5 needs-validation" method="post" id="contactForm" name="contactForm" novalidate="novalidate">

                                <div class="row">
                                                                        <div class="col-md-6 form-group mb-5">
                                        <label for="" class="col-form-label">Name *</label>
                                        <input type="text" class="form-control" name="name" id="name" placeholder="Your name" id="validationTooltip03" required>
                                       <div class="invalid-tooltip">
        Please provide a info.
      </div>
                                    </div>
                                    <div class="col-md-6 form-group mb-5">
                                        <label for="" class="col-form-label">Email *</label>
                                        <input type="text" class="form-control" name="email" id="email" placeholder="Your email" id="validationTooltip04" required>
                                       <div class="invalid-tooltip">
        Please provide a info.
      </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 form-group mb-5">
                                        <label for="" class="col-form-label">Phone *</label>
                                        <input type="text" class="form-control" name="phone" id="phone" id="validationTooltip05" placeholder="Phone #"  required>
                                       <div class="invalid-tooltip">
        Please provide a info.
      </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 form-group mb-5">
                                        <label for="message" class="col-form-label">Message *</label>
                                        <textarea class="form-control" name="message" id="message" cols="30" rows="4" placeholder="Write your message"></textarea>
                                    </div>
                                </div>
                                <p class="form_varify">
                                    <span >14 + 2</span> = <input type="text" size="1" class="input et_pb_contact_captcha" data-first_digit="14" data-second_digit="2" value="" name="et_pb_contact_captcha_0" data-required_mark="required" autocomplete="disabled">
                                </p>
                                <div class="row">
                                    <div class="col-md-12 form-group">
                                        <input type="submit" value="Send Message" class="btn banner_btn ">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="contact_info h-100">
                            <h3>Contact Information</h3>
                            <p class="mb-5">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Molestias, magnam!</p>
                            <ul class="list-unstyled">
                                <li class="d-flex">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span class="text"> Nacchen Galli Newroad Kathmandu</span>
                                </li>
                                <li class="d-flex">
                                    <i class="fas fa-phone-alt"></i>
                                    <span class="text"> +977-9851139826</span>
                                </li>
                                <li class="d-flex">
                                    <i class="fas fa-envelope"></i>
                                    <span class="text">sales@ntechnepal.info</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.451124662574!2d85.30937981438449!3d27.703354332275687!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb18550c29af13%3A0x8efc346d0fd5e569!2z4KSo4KSv4KS-4KSBIOCkuOCkoeCklSwgS2F0aG1hbmR1IDQ0NjAw!5e0!3m2!1sen!2snp!4v1644384677428!5m2!1sen!2snp" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>
    <?php include '../assets/include/footer.php';?>