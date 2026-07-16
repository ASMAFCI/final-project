<?php 

include 'navbar.php'; ?>

<!-- Hero Section -->
<section class="hero">

    <div class="overlay"></div>

    <div class="container hero-content">

        <div class="row justify-content-center">

            <div class="col-lg-8 text-center text-white">

                <h1 class="display-3 fw-bold">
                    Book Your Transportation Easily
                </h1>

                <p class="lead mt-3 mb-5">
                    Reserve your bus or minibus seat quickly and travel comfortably across Egypt.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- Search Box -->

<section class="search-section">

    <div class="container">

        <div class="search-card">

            <form action="trips.php" method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-4">

                        <label class="form-label">
                            From
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="from"
                            placeholder="Departure City"
                            required>

                    </div>

                    <div class="col-lg-4">

                        <label class="form-label">
                            To
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="to"
                            placeholder="Arrival City"
                            required>

                    </div>

                    <div class="col-lg-2">

                        <label class="form-label">
                            Date
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            name="date"
                            required>

                    </div>

                    <div class="col-lg-2">

                        <button class="btn btn-primary w-100">

                            <i class="fa-solid fa-magnifying-glass me-2"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</section>

<!-- Popular Routes -->

<section class="py-5">

    <div class="container">

        <h2 class="text-center fw-bold mb-5">
            Popular Routes
        </h2>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="card destination-card h-100">

                    <img
                        src="images/Cairo -Alexandria.png"
                        class="destination-img"
                        alt="Cairo to Alexandria">

                    <div class="card-body">

                        <h4>Cairo → Alexandria</h4>

                        <p>
                            Comfortable daily bus trips with multiple departure times and affordable prices.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card destination-card h-100">

                    <img
                        src="images/cairo-hurghada.jpg"
                        class="destination-img"
                        alt="Cairo to Hurghada">

                    <div class="card-body">

                        <h4>Cairo → Hurghada</h4>

                        <p>
                            Enjoy a safe and relaxing journey with modern buses and professional drivers.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card destination-card h-100">

                    <img
                        src="images/Cairo -Sharm El-Sheikh.jpg"
                        class="destination-img"
                        alt="Cairo to Sharm El Sheikh">

                    <div class="card-body">

                        <h4>Cairo → Sharm El-Sheikh</h4>

                        <p>
                            Reserve your seat online and enjoy a smooth transportation experience.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Why Choose Us -->

<section class="why-us py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            Why Choose Us
        </h2>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="card text-center p-4 feature-card">

                    <i class="fa-solid fa-ticket fa-3x text-primary mb-3"></i>

                    <h4>Easy Booking</h4>

                    <p>
                        Book your transportation online in just a few clicks.
                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card text-center p-4 feature-card">

                    <i class="fa-solid fa-bus fa-3x text-warning mb-3"></i>

                    <h4>Comfortable Vehicles</h4>

                    <p>
                        Modern buses and minibuses with comfortable seating.
                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card text-center p-4 feature-card">

                    <i class="fa-solid fa-headset fa-3x text-success mb-3"></i>

                    <h4>24/7 Support</h4>

                    <p>
                        Our customer service team is always ready to assist you.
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

                <h2>150+</h2>

                <p>Daily Trips</p>

            </div>

            <div class="col-lg-3 col-md-6">

                <h2>8000+</h2>

                <p>Passengers</p>

            </div>

            <div class="col-lg-3 col-md-6">

                <h2>30+</h2>

                <p>Cities</p>

            </div>

            <div class="col-lg-3 col-md-6">

                <h2>99%</h2>

                <p>Customer Satisfaction</p>

            </div>

        </div>

    </div>

</section>

<!-- Testimonials -->

<section class="py-5 bg-light">

    <div class="container">

        <h2 class="text-center mb-5">
            What Our Customers Say
        </h2>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="card p-4 testimonial">

                    <p>★★★★★</p>

                    <p>
                        Booking my trip was simple and the journey was very comfortable.
                    </p>

                    <h5>Ahmed Ali</h5>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card p-4 testimonial">

                    <p>★★★★★</p>

                    <p>
                        Excellent service, punctual departure, and friendly staff.
                    </p>

                    <h5>Sara Mohamed</h5>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card p-4 testimonial">

                    <p>★★★★★</p>

                    <p>
                        I always use this system to reserve my transportation. Highly recommended.
                    </p>

                    <h5>Omar Hassan</h5>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Call To Action -->

<section class="cta py-5">

    <div class="container text-center">

        <h2>
            Ready To Book Your Trip?
        </h2>

        <p class="mb-4">
            Choose your destination, reserve your seat, and travel with confidence.
        </p>

       <?php
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == false){
?>

<a href="trips.php" class="btn btn-primary btn-lg">
    Book Now
</a>

<?php
}
?>

    </div>

</section>

<?php include 'footer.php'; ?>