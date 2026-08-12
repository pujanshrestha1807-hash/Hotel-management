<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Grand Palace Hotel</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: #111827;
            padding: 15px 0;
        }

        .navbar-brand {
            color: #f5c542 !important;
            font-size: 25px;
            font-weight: bold;
        }

        .navbar-nav .nav-link {
            color: white !important;
            margin-left: 20px;
            font-weight: 500;
        }

        .navbar-nav .nav-link:hover {
            color: #f5c542 !important;
        }

        .btn-book {
            background: #f5c542;
            color: #111;
            border-radius: 5px;
            padding: 10px 20px;
            font-weight: bold;
        }

        .btn-book:hover {
            background: #dcae25;
            color: #111;
        }

        /* Hero */
        .hero {
            height: 600px;
            background:
                linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url("https://images.unsplash.com/photo-1566073771259-6a8506099945")
                center/cover no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-content h1 {
            font-size: 55px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero-content p {
            font-size: 20px;
            margin-bottom: 30px;
        }

        .hero-btn {
            background: #f5c542;
            color: #111;
            padding: 14px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .hero-btn:hover {
            background: white;
            color: #111;
        }

        /* Booking Box */
        .booking-box {
            margin-top: -50px;
            position: relative;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }

        .booking-box h4 {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .booking-box label {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .search-btn {
            background: #111827;
            color: white;
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 5px;
        }

        .search-btn:hover {
            background: #f5c542;
            color: #111;
        }

        /* About */
        .section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-weight: bold;
            font-size: 35px;
        }

        .section-title p {
            color: #777;
        }

        .about-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
        }

        .about-text h2 {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .about-text p {
            line-height: 1.8;
            color: #666;
        }

        /* Rooms */
        .room-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .room-card:hover {
            transform: translateY(-8px);
        }

        .room-card img {
            height: 220px;
            object-fit: cover;
        }

        .room-card .card-body {
            padding: 25px;
        }

        .price {
            color: #d49e00;
            font-size: 20px;
            font-weight: bold;
        }

        /* Services */
        .service-box {
            text-align: center;
            padding: 35px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .service-box:hover {
            transform: translateY(-5px);
        }

        .service-box i {
            font-size: 45px;
            color: #f5c542;
            margin-bottom: 20px;
        }

        .service-box h4 {
            font-weight: bold;
        }

        .service-box p {
            color: #777;
        }

        /* Contact */
        .contact-section {
            background: #f5f5f5;
        }

        .contact-box {
            text-align: center;
            padding: 30px;
        }

        .contact-box i {
            font-size: 35px;
            color: #dcae25;
        }

        /* Footer */
        footer {
            background: #111827;
            color: white;
            padding: 40px 0 20px;
        }

        footer h4 {
            color: #f5c542;
            margin-bottom: 20px;
        }

        footer p {
            color: #ccc;
        }

        .footer-bottom {
            border-top: 1px solid #444;
            margin-top: 30px;
            padding-top: 20px;
            text-align: center;
            color: #aaa;
        }

        @media(max-width: 768px) {
            .hero-content h1 {
                font-size: 38px;
            }

            .hero {
                height: 500px;
            }

            .booking-box {
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="#">
            <i class="bi bi-building"></i>
            Grand Palace
        </a>

        <button
            class="navbar-toggler bg-light"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#rooms">Rooms</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#services">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>

                <li class="nav-item ms-3">
                    <a href="dashboard.php" class="btn btn-book">
                        Dashboard
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>


<!-- ================= HERO ================= -->

<section class="hero">

    <div class="hero-content">

        <h1>Welcome to Grand Palace Hotel</h1>

        <p>
            Experience luxury, comfort and unforgettable hospitality.
        </p>

        <a href="#booking" class="hero-btn">
            Book Your Stay
        </a>

    </div>

</section>


<!-- ================= BOOKING ================= -->

<section id="booking">

    <div class="container">

        <div class="booking-box">

            <h4 class="text-center">
                Find Your Perfect Room
            </h4>

            <form>

                <div class="row g-3">

                    <div class="col-md-3">

                        <label>Check In</label>

                        <input
                            type="date"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-3">

                        <label>Check Out</label>

                        <input
                            type="date"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-2">

                        <label>Guests</label>

                        <select class="form-control">

                            <option>1 Guest</option>
                            <option>2 Guests</option>
                            <option>3 Guests</option>
                            <option>4 Guests</option>
                            <option>5+ Guests</option>

                        </select>

                    </div>

                    <div class="col-md-2">

                        <label>Room Type</label>

                        <select class="form-control">

                            <option>Single</option>
                            <option>Double</option>
                            <option>Deluxe</option>
                            <option>Suite</option>

                        </select>

                    </div>

                    <div class="col-md-2">

                        <label>&nbsp;</label>

                        <button
                            type="submit"
                            class="search-btn"
                        >
                            Search Rooms
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</section>


<!-- ================= ABOUT ================= -->

<section id="about" class="section">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">

                <img
                    src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa"
                    class="about-img"
                    alt="Hotel"
                >

            </div>

            <div class="col-md-6 about-text">

                <h2>Experience Comfort & Luxury</h2>

                <p>
                    Grand Palace Hotel provides a perfect combination
                    of comfort, luxury and modern hospitality.
                    Whether you are travelling for business or leisure,
                    our hotel provides everything you need for a
                    comfortable and memorable stay.
                </p>

                <p>
                    Our professional staff is always ready to provide
                    excellent service and make your stay special.
                </p>

                <a href="#rooms" class="btn btn-dark">
                    Explore Our Rooms
                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= ROOMS ================= -->

<section id="rooms" class="section bg-light">

    <div class="container">

        <div class="section-title">

            <h2>Our Rooms</h2>

            <p>
                Choose the perfect room for your stay.
            </p>

        </div>

        <div class="row g-4">

            <!-- Room 1 -->

            <div class="col-md-4">

                <div class="card room-card">

                    <img
                        src="https://images.unsplash.com/photo-1611892440504-42a792e24d32"
                        alt="Single Room"
                    >

                    <div class="card-body">

                        <h4>Single Room</h4>

                        <p>
                            Comfortable room perfect for solo travellers.
                        </p>

                        <span class="price">
                            $50 / Night
                        </span>

                        <a
                            href="#booking"
                            class="btn btn-dark float-end"
                        >
                            Book
                        </a>

                    </div>

                </div>

            </div>


            <!-- Room 2 -->

            <div class="col-md-4">

                <div class="card room-card">

                    <img
                        src="https://images.unsplash.com/photo-1590490360182-c33d57733427"
                        alt="Double Room"
                    >

                    <div class="card-body">

                        <h4>Double Room</h4>

                        <p>
                            Spacious room designed for couples and friends.
                        </p>

                        <span class="price">
                            $80 / Night
                        </span>

                        <a
                            href="#booking"
                            class="btn btn-dark float-end"
                        >
                            Book
                        </a>

                    </div>

                </div>

            </div>


            <!-- Room 3 -->

            <div class="col-md-4">

                <div class="card room-card">

                    <img
                        src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b"
                        alt="Luxury Suite"
                    >

                    <div class="card-body">

                        <h4>Luxury Suite</h4>

                        <p>
                            Premium suite with luxurious facilities.
                        </p>

                        <span class="price">
                            $150 / Night
                        </span>

                        <a
                            href="#booking"
                            class="btn btn-dark float-end"
                        >
                            Book
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= SERVICES ================= -->

<section id="services" class="section">

    <div class="container">

        <div class="section-title">

            <h2>Our Services</h2>

            <p>
                Everything you need for a comfortable stay.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-3">

                <div class="service-box">

                    <i class="bi bi-wifi"></i>

                    <h4>Free Wi-Fi</h4>

                    <p>
                        High-speed internet available throughout
                        the hotel.
                    </p>

                </div>

            </div>


            <div class="col-md-3">

                <div class="service-box">

                    <i class="bi bi-cup-hot"></i>

                    <h4>Restaurant</h4>

                    <p>
                        Enjoy delicious meals prepared by
                        professional chefs.
                    </p>

                </div>

            </div>


            <div class="col-md-3">

                <div class="service-box">

                    <i class="bi bi-car-front"></i>

                    <h4>Parking</h4>

                    <p>
                        Safe and secure parking facilities for
                        our guests.
                    </p>

                </div>

            </div>


            <div class="col-md-3">

                <div class="service-box">

                    <i class="bi bi-person-check"></i>

                    <h4>24/7 Service</h4>

                    <p>
                        Our staff is available 24 hours a day
                        for your assistance.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= CONTACT ================= -->

<section id="contact" class="section contact-section">

    <div class="container">

        <div class="section-title">

            <h2>Contact Us</h2>

            <p>
                We are here to help you.
            </p>

        </div>

        <div class="row">

            <div class="col-md-4">

                <div class="contact-box">

                    <i class="bi bi-geo-alt"></i>

                    <h5>Location</h5>

                    <p>Kathmandu, Nepal</p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="contact-box">

                    <i class="bi bi-telephone"></i>

                    <h5>Phone</h5>

                    <p>+977 9800000000</p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="contact-box">

                    <i class="bi bi-envelope"></i>

                    <h5>Email</h5>

                    <p>info@grandpalace.com</p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <div class="container">

        <div class="row">

            <div class="col-md-6">

                <h4>Grand Palace Hotel</h4>

                <p>
                    Your comfort is our priority.
                    Enjoy a luxurious and memorable stay
                    with us.
                </p>

            </div>

            <div class="col-md-3">

                <h4>Quick Links</h4>

                <p>Home</p>
                <p>Rooms</p>
                <p>Services</p>
                <p>Contact</p>

            </div>

            <div class="col-md-3">

                <h4>Follow Us</h4>

                <p>
                    <i class="bi bi-facebook"></i>
                    Facebook
                </p>

                <p>
                    <i class="bi bi-instagram"></i>
                    Instagram
                </p>

            </div>

        </div>

        <div class="footer-bottom">

            © 2026 Grand Palace Hotel.
            All Rights Reserved.

        </div>

    </div>

</footer>


<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
