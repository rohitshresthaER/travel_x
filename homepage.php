
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once(__DIR__ . "/connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel_X - Vehicle Rental Service</title>

    <!-- Swiper CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/swiper@7/swiper-bundle.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Homepage CSS -->
    <link rel="stylesheet" href="css/homepage.css">

    <!-- Homepage hero visibility fix -->
    <style>
        .home {
            opacity: 1 !important;
            visibility: visible !important;
            transform: none !important;
        }

        .home.in-view {
            opacity: 1 !important;
            visibility: visible !important;
            transform: none !important;
        }
    </style>
</head>

<body>

<!-- Navigation -->
<?php include(__DIR__ . "/nav.php"); ?>


<!-- Login Form -->
<div class="login-form-container">

    <span id="close-login-form" class="fas fa-times"></span>

    <form action="loging.php" method="POST">

        <h3>USER LOGIN</h3>

        <input
            type="email"
            name="email"
            placeholder="Email"
            class="box"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            class="box"
            required
        >

        <p>
            Forget Your Password?
            <a href="#">Click Here</a>
        </p>

        <input type="submit" value="Login" class="btn">

        <p>Or Login With</p>

        <div class="buttons">
            <a href="#" class="btn">Google</a>
            <a href="#" class="btn">Facebook</a>
        </div>

        <p>
            Don't Have An Account?
            <a href="signUp.php">Create One</a>
        </p>

        <p>
            Are you an admin?
            <a href="adminLogin.php" onclick="closeLoginPopup()">
                Login as Admin
            </a>
        </p>

    </form>
</div>


<!-- Home Section -->
<section class="home" id="home">

    <h3 data-speed="0.2" class="home-parallax">
        welcome to
        <span style="text-transform: none;">Travel_X</span>
    </h3>

    <h4 data-speed="0.3" class="home-parallax">
        "The name you can trust"
    </h4>

    <h5 data-speed="0.4" class="home-parallax">
        vehicle rental service in Nepal
    </h5>

    <p data-speed="0.5" class="home-parallax slogan">
        spells out beyond the travelling
    </p>

    <img
        data-speed="0.6"
        class="home-parallax"
        src="image/vehicles 5.png"
        alt="Travel_X Vehicles"
    >

    <a data-speed="0.7" href="#vehicles" class="btn home-parallax">
        rent vehicles
    </a>

</section>


<!-- Statistics Section -->
<section class="icons-container">

    <div class="icons">
        <i class="fas fa-home"></i>
        <div class="content">
            <h3>100+</h3>
            <p>branches</p>
        </div>
    </div>

    <div class="icons">
        <i class="fas fa-car"></i>
        <div class="content">
            <h3>5430+</h3>
            <p>rented out</p>
        </div>
    </div>

    <div class="icons">
        <i class="fas fa-users"></i>
        <div class="content">
            <h3>720+</h3>
            <p>happy clients</p>
        </div>
    </div>

    <div class="icons">
        <i class="fas fa-taxi"></i>
        <div class="content">
            <h3>250+</h3>
            <p>new arrivals</p>
        </div>
    </div>

</section>


<!-- Popular Vehicles Section -->
<section class="vehicles" id="vehicles">

    <h1 class="heading">
        popular renting vehicles <span></span>
    </h1>

    <div class="swiper vehicles-slider">

        <div class="swiper-wrapper">

            <!-- Vehicle 1 -->
            <div class="swiper-slide box">
                <img src="image/vehicle-1.png"
                     alt="Rosso Corsa Red Ferrari"
                     loading="lazy">

                <div class="content">
                    <h3>Rosso Corsa Red Ferrari</h3>

                    <div class="price">
                        <span>type:</span> luxury car
                    </div>

                    <p>
                        new
                        <span class="fas fa-circle"></span> 2021
                        <span class="fas fa-circle"></span> automatic
                        <span class="fas fa-circle"></span> petrol
                        <span class="fas fa-circle"></span> 211mph
                    </p>

                    <a href="checkout.php?vehicle_id=1" class="btn">
                        Check Out
                    </a>
                </div>
            </div>


            <!-- Vehicle 2 -->
            <div class="swiper-slide box">
                <img src="image/vehicle-2.png"
                     alt="Grigio Silverstone Ferrari"
                     loading="lazy">

                <div class="content">
                    <h3>Grigio Silverstone Ferrari</h3>

                    <div class="price">
                        <span>type:</span> luxury car
                    </div>

                    <p>
                        new
                        <span class="fas fa-circle"></span> 2022
                        <span class="fas fa-circle"></span> automatic
                        <span class="fas fa-circle"></span> petrol
                        <span class="fas fa-circle"></span> 211mph
                    </p>

                    <a href="checkout.php?vehicle_id=2" class="btn">
                        Check Out
                    </a>
                </div>
            </div>


            <!-- Vehicle 3 -->
            <div class="swiper-slide box">
                <img src="image/Yellow-Truck.png"
                     alt="GENLVON Yellow Truck"
                     loading="lazy">

                <div class="content">
                    <h3>GENLVON Yellow Truck</h3>

                    <div class="price">
                        <span>type:</span> Truck
                    </div>

                    <p>
                        new
                        <span class="fas fa-circle"></span> 2021
                        <span class="fas fa-circle"></span> manual
                        <span class="fas fa-circle"></span> diesel
                        <span class="fas fa-circle"></span> 55mph
                    </p>

                    <a href="checkout.php?vehicle_id=3" class="btn">
                        Check Out
                    </a>
                </div>
            </div>


            <!-- Vehicle 4 -->
            <div class="swiper-slide box">
                <img src="image/truck.png"
                     alt="IVECO Red Cargo Truck"
                     loading="lazy">

                <div class="content">
                    <h3>IVECO Red Cargo Truck</h3>

                    <div class="price">
                        <span>type:</span> Truck
                    </div>

                    <p>
                        new
                        <span class="fas fa-circle"></span> 2017
                        <span class="fas fa-circle"></span> manual
                        <span class="fas fa-circle"></span> diesel
                        <span class="fas fa-circle"></span> 51mph
                    </p>

                    <a href="checkout.php?vehicle_id=4" class="btn">
                        Check Out
                    </a>
                </div>
            </div>


            <!-- Vehicle 5 -->
            <div class="swiper-slide box">
                <img src="image/indian-trucks.png"
                     alt="Ashok Leyland Lorry"
                     loading="lazy">

                <div class="content">
                    <h3>Ashok Leyland Lorry</h3>

                    <div class="price">
                        <span>type:</span> Lorry
                    </div>

                    <p>
                        new
                        <span class="fas fa-circle"></span> 2020
                        <span class="fas fa-circle"></span> manual
                        <span class="fas fa-circle"></span> diesel
                        <span class="fas fa-circle"></span> 53mph
                    </p>

                    <a href="checkout.php?vehicle_id=5" class="btn">
                        Check Out
                    </a>
                </div>
            </div>


            <!-- Vehicle 6 -->
            <div class="swiper-slide box">
                <img src="image/lorry.png"
                     alt="Eicher Motors Box Lorry"
                     loading="lazy">

                <div class="content">
                    <h3>Eicher Motors Box Lorry</h3>

                    <div class="price">
                        <span>type:</span> Lorry
                    </div>

                    <p>
                        new
                        <span class="fas fa-circle"></span> 2018
                        <span class="fas fa-circle"></span> manual
                        <span class="fas fa-circle"></span> diesel
                        <span class="fas fa-circle"></span> 65mph
                    </p>

                    <a href="checkout.php?vehicle_id=6" class="btn">
                        Check Out
                    </a>
                </div>
            </div>

        </div>

        <div class="swiper-pagination"></div>

    </div>

</section>


<!-- Recommendation Section -->
<?php include(__DIR__ . "/recommendation.php"); ?>


<!-- Services Section -->
<section class="services" id="services">

    <h1 class="heading">
        our services <span></span>
    </h1>

    <div class="box-container">

        <div class="box">
            <i class="fas fa-car"></i>
            <h3>self drive</h3>
            <p>
                We offer a wide range of self drive cars in Nepal
                from economical to luxury on daily, weekly and monthly terms.
            </p>
            <a href="#" class="btn">read more</a>
        </div>

        <div class="box">
            <i class="fas fa-taxi"></i>
            <h3>tours/chauffeur driven</h3>
            <p>
                At Travel_X VEHICLE RENTAL SERVICE, providing you with
                the best experience of Nepal is our highest priority.
            </p>
            <a href="#" class="btn">read more</a>
        </div>

        <div class="box">
            <i class="fas fa-calendar"></i>
            <h3>weddings & events</h3>
            <p>
                We are well geared for weddings and special occasions
                ensuring that the day's transport runs smoothly.
            </p>
            <a href="#" class="btn">read more</a>
        </div>

        <div class="box">
            <i class="fas fa-plane"></i>
            <h3>airport/city transfers</h3>
            <p>
                We offer city and airport transfers in Nepal from
                Kathmandu International Airport to any location in the country.
            </p>
            <a href="#" class="btn">read more</a>
        </div>

        <div class="box">
            <i class="fas fa-gas-pump"></i>
            <h3>oil change</h3>
            <p>
                We provide vehicle maintenance and oil change services.
            </p>
            <a href="#" class="btn">read more</a>
        </div>

        <div class="box">
            <i class="fas fa-headset"></i>
            <h3>24/7 support</h3>
            <p>
                Our support team is available to assist customers
                with their rental service requirements.
            </p>
            <a href="#" class="btn">read more</a>
        </div>

    </div>

</section>


<!-- Featured Vehicles Section -->
<section class="featured" id="featured">

    <h1 class="heading">
        Car Vehicle Conditions <span></span>
    </h1>

    <h2 class="sub-heading">our sudden references:</h2>

    <div class="swiper featured-slider">

        <div class="swiper-wrapper">

            <!-- Featured Vehicle 1 -->
            <div class="swiper-slide box">
                <img src="image/car-1.png"
                     alt="Mercedes Benz C350E"
                     loading="lazy">

                <div class="content">
                    <h3>MERCEDES BENZ C350E NEW C-CLASS</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>

                    <div class="condition">
                        Leather Int. A/C, Ambient/Mood lighting,
                        Power Steering, Blue Tooth, With Driver Only
                    </div>

                    <a href="checkout.php?vehicle_id=3" class="btn">
                        Check Out
                    </a>
                </div>
            </div>


            <!-- Featured Vehicle 2 -->
            <div class="swiper-slide box">
                <img src="image/car-2.png"
                     alt="Chrysler 300C"
                     loading="lazy">

                <div class="content">
                    <h3>CHRYSLER 300C (ROLLS ROYCE FACELIFT)</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>

                    <div class="condition">
                        Leather Int. A/C, Power Steering,
                        CD Player, With Driver Only
                    </div>

                    <a href="checkout.php?vehicle_id=4" class="btn">
                        Check Out
                    </a>
                </div>
            </div>


            <!-- Featured Vehicle 3 -->
            <div class="swiper-slide box">
                <img src="image/car-3.png"
                     alt="Jaguar XF 3.0 V6"
                     loading="lazy">

                <div class="content">
                    <h3>JAGUAR XF 3.0 V6</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>

                    <div class="condition">
                        Leather Int. A/C, Power Steering,
                        CD Player, With Driver Only
                    </div>

                    <a href="checkout.php?vehicle_id=5" class="btn">
                        Check Out
                    </a>
                </div>
            </div>

        </div>

        <div class="swiper-pagination"></div>

    </div>

</section>


<!-- Newsletter Section -->
<section class="newsletter" id="newsletter">

    <h3>subscribe for latest updates</h3>

    <p>You are able to receive new updates about us</p>

    <form action="#" method="POST">
        <input
            type="email"
            name="email"
            placeholder="enter your email"
            required
        >

        <input type="submit" value="subscribe">
    </form>

</section>


<!-- Reviews Section -->
<section class="reviews" id="reviews">

    <h1 class="heading">
        client's reviews <span></span>
    </h1>

    <div class="swiper review-slider">

        <div class="swiper-wrapper">

            <div class="swiper-slide box">
                <img src="image/pic-1.png"
                     alt="Rajesh Thapa"
                     loading="lazy">

                <div class="content">
                    <p>
                        Ohh wow it was really nice😍.
                        I received a good service from them without delay.
                    </p>

                    <h3>Rajesh Thapa</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>


            <div class="swiper-slide box">
                <img src="image/pic-2.png"
                     alt="Sunita Gurung"
                     loading="lazy">

                <div class="content">
                    <p>
                        Really happy for being a customer with Travel_X.
                    </p>

                    <h3>Sunita Gurung</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>


            <div class="swiper-slide box">
                <img src="image/pic-3.png"
                     alt="Bikash Shrestha"
                     loading="lazy">

                <div class="content">
                    <p>
                        I admire their punctuality and attendance.
                        Keep it up👍
                    </p>

                    <h3>Bikash Shrestha</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>

        </div>

        <div class="swiper-pagination"></div>

    </div>

</section>


<!-- Contact Section -->
<section class="contact" id="contact">

    <h1 class="heading">
        <span></span>contact us
    </h1>

    <div class="row">

        <div class="map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.464434429981!2d85.3239493150562!3d27.70259938279401"
                width="100%"
                height="100%"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <form action="#" method="POST">

            <h3>get in touch</h3>

            <input
                type="text"
                name="name"
                placeholder="your name"
                class="box"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="your email"
                class="box"
                required
            >

            <input
                type="tel"
                name="phone"
                placeholder="your phone"
                class="box"
            >

            <textarea
                name="message"
                placeholder="your message"
                class="box"
                cols="30"
                rows="10"
                required>
            </textarea>

            <input
                type="submit"
                value="send message"
                class="btn"
            >

        </form>

    </div>

</section>


<!-- Footer Section -->
<section class="footer" id="footer">

    <div class="box-container">

        <div class="box">
            <h3>our branches</h3>

            <a href="#"><i class="fas fa-map-marker-alt"></i> Kathmandu</a>
            <a href="#"><i class="fas fa-map-marker-alt"></i> Pokhara</a>
            <a href="#"><i class="fas fa-map-marker-alt"></i> Chitwan</a>
            <a href="#"><i class="fas fa-map-marker-alt"></i> Lumbini</a>
            <a href="#"><i class="fas fa-map-marker-alt"></i> Bhaktapur</a>
        </div>


        <div class="box">
            <h3>quick links</h3>

            <a href="#home"><i class="fas fa-arrow-right"></i> home</a>
            <a href="#vehicles"><i class="fas fa-arrow-right"></i> vehicles</a>
            <a href="#services"><i class="fas fa-arrow-right"></i> services</a>
            <a href="#featured"><i class="fas fa-arrow-right"></i> featured</a>
            <a href="#reviews"><i class="fas fa-arrow-right"></i> reviews</a>
            <a href="#contact"><i class="fas fa-arrow-right"></i> contact</a>
        </div>


        <div class="box">
            <h3>contact info</h3>

            <a href="tel:+9774567890">
                <i class="fas fa-phone"></i> +977-456-7890
            </a>

            <a href="tel:+9772223333">
                <i class="fas fa-phone"></i> +977-222-3333
            </a>

            <a href="mailto:travelx@gmail.com">
                <i class="fas fa-envelope"></i> travelx@gmail.com
            </a>

            <a href="#">
                <i class="fas fa-map-marker-alt"></i>
                Kathmandu, Nepal - 44600
            </a>
        </div>


        <div class="box">
            <h3>follow us</h3>

            <a href="#"><i class="fab fa-facebook-f"></i> facebook</a>
            <a href="#"><i class="fab fa-twitter"></i> twitter</a>
            <a href="#"><i class="fab fa-instagram"></i> instagram</a>
            <a href="#"><i class="fab fa-linkedin"></i> linkedin</a>
        </div>

    </div>

    <div class="credit">
        created by Travel_X | all copyrights reserved by Travel_X - 2025
    </div>

</section>


<!-- Scroll To Top -->
<div class="scroll-top" id="scrollTop">
    <i class="fas fa-arrow-up"></i>
</div>


<!-- JavaScript -->
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<script src="js/homepage.js"></script>

<script>
function closeLoginPopup() {
    const loginPopup = document.querySelector('.login-form-container');

    if (loginPopup) {
        loginPopup.classList.remove('active');
    }
}

// Scroll to top
const scrollTopButton = document.getElementById('scrollTop');

if (scrollTopButton) {

    scrollTopButton.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Show / hide scroll button
    window.addEventListener('scroll', function () {

        if (window.scrollY > 300) {
            scrollTopButton.classList.add('active');
        } else {
            scrollTopButton.classList.remove('active');
        }

    });
}
</script>

</body>
</html>
