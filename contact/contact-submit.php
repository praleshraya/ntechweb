<?php
// the message
$msg = "First line of text\nSecond line of text";
$_POST["name"];

$msg = "Email: ".$_POST["email"]."\n\nPhone: ".$_POST["phone"]."\n\nMessage: ".$_POST["message"];


// send email
mail("abishkar@gmail.com","Web Contact [".$_POST["email"]."]",$msg);
?>
<?php $title = 'Contact | N-Tech IT International'; include("../assets/include/header.php"); ?>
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
                            Thank you for your message. We will contact you as soon as we can.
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