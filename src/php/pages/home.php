<?php
  session_start();
  if (!isset($_SESSION['username'])) {
      header("Location:../pages/login.php");
      exit;
  }
// Prevent caching of protected page
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="../../images/logo/logo.png">

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">

    <title>Login Form</title>
</head>

<body class="inset-0 bg-[url(../../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10">
    <div class="absolute inset-0 bg-white/20 -z-10"></div>

    <!-- Navbar -->
    <?php require_once '../components/navbar/nav_home.php' ?>

    <!-- Image -->
    <section class="relative mt-0 h-[60vh] overflow-visible">
        <div class="absolute inset-0 bg-black opacity-50 z-0"></div>
        <div class="absolute inset-0 flex fade delay-3000">
            <img src="https://img.freepik.com/premium-photo/focused-young-man-lifting-weights-gym-determination-his-eyes_260899-7669.jpg" class="w-full object-cover" alt="Gym 2">
        </div>
        <div class="absolute inset-0 flex flex-col justify-center items-center text-center z-20">
            <h2 class="text-5xl md:text-6xl font-extrabold uppercase tracking-wide text-red-800">Push Your Limits</h2>
            <p class="text-xl mt-2 text-red-800">Transform your body, mind, and lifestyle.</p>
            <a href="#services" class="mt-6 px-6 py-3 bg-red-600 hover:bg-red-950 text-lg rounded-full transition text-gray-200">Get Started</a>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="bg-black py-12" id="home">
        <div class="max-w-6xl mx-auto text-center mb-8">
            <h2 class="text-4xl font-bold text-red-600 mb-2">Our Gym in Action</h2>
            <p class="text-gray-300">Experience the energy inside our fitness center.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4 px-6 ml-[20px]">
            <img src="https://www.mygymfitness.com.au/wp-content/uploads/2019/03/mygym_weights_14.jpg" class="rounded-xl shadow-lg hover:scale-105 transition">
            <img src="https://tse2.mm.bing.net/th/id/OIP.1HkOeJBgKzwBnqEaj9WIXQHaE7?cb=12&w=2048&h=1365&rs=1&pid=ImgDetMain&o=7&rm=3" class="rounded-xl shadow-lg hover:scale-105 transition">
            <img src="https://images.unsplash.com/photo-1558611848-73f7eb4001a1?auto=format&fit=crop&w=800&q=80" class="rounded-xl shadow-lg hover:scale-105 transition">
            <img src="https://tse2.mm.bing.net/th/id/OIP.lW_03Z7VuBBvRwFnX0JE-AHaE8?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3" class="rounded-xl shadow-lg hover:scale-105 transition">
            <img src="https://cdn.pixabay.com/photo/2021/02/03/11/32/gym-5977600_1280.jpg" class="rounded-xl shadow-lg hover:scale-105 transition h-[185px] w-[250px]">
        </div>
    </section>

    <!-- About Us Section -->
    <section id="aboutus" class="bg-black py-12">
        <div class="max-w-5xl mx-auto text-center px-4">
            <h2 class="text-4xl font-bold text-red-600 mb-6">About Us</h2>
            <p class="text-gray-300 text-lg leading-relaxed">
                At Prem Fitness Gym, we believe in building not just muscles, but confidence and discipline.
                Our world-class facilities and certified trainers are here to guide you every step of the way
                on your fitness journey.
            </p>
        </div>
    </section>

    <!--Services -->
    <section id="services" class="py-16 bg-black">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold text-red-600 mb-6">Our Services</h2>
            <div class="grid md:grid-cols-3 gap-8 text-gray-300">
                <div class="p-6 bg-gray-900 rounded-xl hover:bg-gray-800 transition">
                    <h3 class="text-2xl font-semibold mb-3 text-white">Personal Training</h3>
                    <p>Customized workouts designed by certified trainers to help you achieve your fitness goals.</p>
                </div>
                <div class="p-6 bg-gray-900 rounded-xl hover:bg-gray-800 transition">
                    <h3 class="text-2xl font-semibold mb-3 text-white">Group Classes</h3>
                    <p>Join fun, high-energy classes including Zumba, CrossFit, Yoga, and Strength Training.</p>
                </div>
                <div class="p-6 bg-gray-900 rounded-xl hover:bg-gray-800 transition">
                    <h3 class="text-2xl font-semibold mb-3 text-white">Nutrition Guidance</h3>
                    <p>Work with our nutrition experts to craft a diet plan that fuels your performance.</p>
                </div>
            </div>
        </div>
    </section>

    <!--Our Team -->
    <section id="team" class="py-16 bg-gradient-to-b from-gray-900 to-black">
        <div class="max-w-6xl mx-auto text-center px-4">
            <h2 class="text-4xl font-bold text-red-600 mb-10">Meet Our Team</h2>
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">
                <div class="bg-gray-900 p-6 rounded-xl hover:bg-gray-800 transition">
                    <img src="https://images.unsplash.com/photo-1552058544-f2b08422138a?auto=format&fit=crop&w=400&q=80" class="w-40 h-40 mx-auto rounded-full mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-white">Alex Tan</h3>
                    <p class="text-red-500">Head Coach</p>
                </div>
                <div class="bg-gray-900 p-6 rounded-xl hover:bg-gray-800 transition">
                    <img src="https://tse1.mm.bing.net/th/id/OIP.2ekoO1Q1Zx5ngmAqoZ5BhAHaE7?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3" class="w-40 h-40 mx-auto rounded-full mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-white">Marie Cruz</h3>
                    <p class="text-red-500">Yoga Instructor</p>
                </div>
                <div class="bg-gray-900 p-6 rounded-xl hover:bg-gray-800 transition">
                    <img src="https://as2.ftcdn.net/v2/jpg/09/05/26/81/1000_F_905268111_oq7Ip3vVnZBhcEUewIL7X0wrb985qTY1.jpg" class="w-40 h-40 mx-auto rounded-full mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-white">John Reyes</h3>
                    <p class="text-red-500">Nutrition Specialist</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Us -->
    <section id="contact" class="py-16 bg-black text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-red-600 mb-6">Contact Us</h2>
            <p class="text-gray-300 mb-6">
                <span class="inline-flex items-center gap-2 align-middle ml-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-red-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    Visit us at Caraga State University, Cabadbaran Campus
                </span>
            </p>
            <p class="text-gray-400 mb-8">
                <span class="inline-flex items-center gap-2 align-middle ml-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-red-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                    </svg>
                    +63 912 345 6789 |
                </span>
                <span class="inline-flex items-center gap-2 align-middle ml-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-red-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 3.75H6.912a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859M12 3v8.25m0 0-3-3m3 3 3-3" />
                    </svg>
                    <a href="mailto:info@premfitnessgym.com" class="hover:text-white underline underline-offset-4 align-middle">
                        info@premfitnessgym.com
                    </a>
                </span>
            </p>

            <!-- Embedded Map -->
            <div class="w-full h-96 rounded-xl overflow-hidden border-4 border-red-700 shadow-lg">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d62823.70643390575!2d125.493!3d9.122!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3301d3cbd1b94445%3A0xf58b4efcd3aa3d0!2sCabadbaran%20City%2C%20Agusan%20del%20Norte!5e0!3m2!1sen!2sph!4v1696300000000!5m2!1sen!2sph"
                    width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer>
        <?php
        // Disable anti-inspect/lock overlay on home page only
        $disableAntiInspect = 1;
        require_once '../components/footer/footer.php';
        ?>
    </footer>
</body>