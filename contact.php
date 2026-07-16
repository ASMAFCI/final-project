<?php include 'navbar.php'; ?>

<!-- Contact Hero -->
<section class="contact-hero text-white d-flex align-items-center">

    <div class="container text-center">

        <h1 class="display-3 fw-bold">
            Contact Us
        </h1>

        <p class="lead">
            Have questions about your trip or booking? We're here to help.
        </p>

    </div>

</section>

<!-- Contact Section -->
<section class="py-5">

    <div class="container">

        <div class="row g-5">

            <!-- Contact Form -->
            <div class="col-lg-7">

                <div class="card border-0 shadow p-4 h-100">

                    <h2 class="mb-4">
                        Send Us a Message
                    </h2>

                    <form>

                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Enter your full name">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                placeholder="Enter your email">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Subject
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Booking inquiry">

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Message
                            </label>

                            <textarea
                                class="form-control"
                                rows="6"
                                placeholder="Write your message here..."></textarea>

                        </div>

                        <button class="btn btn-primary px-5">

                            <i class="fa-solid fa-paper-plane me-2"></i>

                            Send Message

                        </button>

                    </form>

                </div>

            </div>

            <!-- Contact Information -->
            <div class="col-lg-5">

                <div class="card border-0 shadow p-4 h-100">

                    <img src="images/contact.jpg"
                         class="card-img-top rounded mb-4"
                         alt="Transportation Booking"
                         style="height:220px; object-fit:cover;">

                    <h2 class="mb-4">
                        Contact Information
                    </h2>

                    <p class="mb-3">

                        <i class="fa-solid fa-location-dot text-primary me-2"></i>

                        Cairo, Egypt

                    </p>

                    <p class="mb-3">

                        <i class="fa-solid fa-phone text-primary me-2"></i>

                        +20 100 123 4567

                    </p>

                    <p class="mb-3">

                        <i class="fa-solid fa-envelope text-primary me-2"></i>

                        support@transportbooking.com

                    </p>

                    <p class="mb-4">

                        <i class="fa-solid fa-clock text-primary me-2"></i>

                        Everyday
                        <br>
                        8:00 AM - 10:00 PM

                    </p>

                    <hr>

                    <h5 class="mb-3">
                        Follow Us
                    </h5>

                    <div class="social-icons">

                        <a href="#">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-instagram"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-twitter"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-linkedin-in"></i>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Google Map -->
<section class="pb-5">

    <div class="container">

        <div class="ratio ratio-21x9 rounded shadow overflow-hidden">

            <iframe
                src="https://www.google.com/maps?q=Cairo,Egypt&output=embed"
                allowfullscreen
                loading="lazy">
            </iframe>

        </div>

    </div>

</section>

<?php include 'footer.php'; ?>