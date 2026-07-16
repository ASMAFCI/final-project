<?php include 'navbar.php'; ?>

<!-- About Hero Section -->
<section class="about-hero d-flex align-items-center text-center text-white">

    <div class="container">

        <h1 class="display-3 fw-bold">
            About Us
        </h1>

        <p class="lead mt-3">
            Learn more about our transportation booking platform and how we make every journey easier.
        </p>

    </div>

</section>

<!-- About Company -->

<section class="py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 mb-4">

                <img src="images/about.jpg"
                     class="img-fluid rounded shadow"
                     alt="Transportation Booking">

            </div>

            <div class="col-lg-6">

                <h2 class="fw-bold mb-4">
                    Who We Are
                </h2>

                <p class="text-muted">

                    Transportation Booking System is an online platform that allows users
                    to book seats in buses and minibuses for travel and daily trips.
                    Our goal is to make transportation simple, safe, and accessible for everyone.

                </p>

                <p class="text-muted">

                    Whether you're traveling for work, visiting family, or planning a vacation,
                    our platform helps you find available trips, compare schedules,
                    and reserve your seat in just a few clicks.

                </p>

                <a href="contact.php" class="btn btn-primary mt-3">
                    Contact Us
                </a>

            </div>

        </div>

    </div>

</section>

<!-- Our Services -->

<section class="py-5 bg-light">

    <div class="container">

        <h2 class="text-center fw-bold mb-5">

            Our Services

        </h2>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="card service-card text-center p-4 h-100">

                    <i class="fa-solid fa-bus fa-3x text-primary mb-3"></i>

                    <h4>

                        Bus Booking

                    </h4>

                    <p>

                        Search available buses and reserve your seat quickly and easily.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card service-card text-center p-4 h-100">

                    <i class="fa-solid fa-van-shuttle fa-3x text-success mb-3"></i>

                    <h4>

                        Minibus Booking

                    </h4>

                    <p>

                        Find comfortable minibuses for daily travel and long-distance trips.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card service-card text-center p-4 h-100">

                    <i class="fa-solid fa-route fa-3x text-warning mb-3"></i>

                    <h4>

                        Route Management

                    </h4>

                    <p>

                        Browse available routes, departure times, and choose the best trip for you.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Statistics -->

<section class="statistics py-5">

    <div class="container">

        <div class="row text-center">

            <div class="col-lg-3 col-md-6">

                <h2>500+</h2>

                <p>Completed Trips</p>

            </div>

            <div class="col-lg-3 col-md-6">

                <h2>1200+</h2>

                <p>Happy Passengers</p>

            </div>

            <div class="col-lg-3 col-md-6">

                <h2>25+</h2>

                <p>Cities Covered</p>

            </div>

            <div class="col-lg-3 col-md-6">

                <h2>24/7</h2>

                <p>Customer Support</p>

            </div>

        </div>

    </div>

</section>

<!-- Our Team -->

<section class="py-5 bg-light">

    <div class="container">

        <h2 class="text-center fw-bold mb-5">
            Meet Our Team
        </h2>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="card team-card text-center p-4 border-0 shadow h-100">

                    <img src="images/team1.jpg"
                         class="rounded-circle mx-auto mb-3"
                         width="150"
                         height="150"
                         alt="John">

                    <h4>John Smith</h4>

                    <p class="text-primary">

                        Operations Manager

                    </p>

                    <p class="text-muted">

                        Oversees transportation schedules and ensures smooth daily operations.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card team-card text-center p-4 border-0 shadow h-100">

                    <img src="images/team2.jpg"
                         class="rounded-circle mx-auto mb-3"
                         width="150"
                         height="150"
                         alt="Sarah">

                    <h4>Sarah Johnson</h4>

                    <p class="text-success">

                        Booking Coordinator

                    </p>

                    <p class="text-muted">

                        Helps passengers find the best trips and complete their reservations.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card team-card text-center p-4 border-0 shadow h-100">

                    <img src="images/team3.jpg"
                         class="rounded-circle mx-auto mb-3"
                         width="150"
                         height="150"
                         alt="Michael">

                    <h4>Michael Brown</h4>

                    <p class="text-warning">

                        Customer Support

                    </p>

                    <p class="text-muted">

                        Available around the clock to assist passengers with bookings and inquiries.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FAQ -->

<section class="py-5">

    <div class="container">

        <h2 class="text-center fw-bold mb-5">

            Frequently Asked Questions

        </h2>

        <div class="accordion" id="faqAccordion">

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq1">

                        How do I book a trip?

                    </button>

                </h2>

                <div id="faq1"
                     class="accordion-collapse collapse show"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Search for your destination, select the available trip,
                        choose your preferred seat, and confirm your booking.

                    </div>

                </div>

            </div>

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq2">

                        Can I cancel my reservation?

                    </button>

                </h2>

                <div id="faq2"
                     class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Yes, reservations can be cancelled according to the trip's cancellation policy.

                    </div>

                </div>

            </div>

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq3">

                        Is customer support available?

                    </button>

                </h2>

                <div id="faq3"
                     class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Yes, our support team is available 24/7 to help with bookings and transportation inquiries.

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Call To Action -->

<section class="py-5 text-center bg-primary text-white">

    <div class="container">

        <h2 class="fw-bold">

            Ready to Start Your Journey?

        </h2>

        <p class="lead mt-3">

            Find your next trip and reserve your seat today.

        </p>

        <a href="index.php#search" class="btn btn-warning btn-lg mt-3">

            Search Trips

        </a>

    </div>

</section>

<?php include 'footer.php'; ?>