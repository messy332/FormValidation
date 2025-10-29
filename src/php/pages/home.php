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
    
    <!-- Prevent caching and back navigation -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <link rel="icon" href="../../images/logo/logo.png">

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">

    <title>Prem Fitness - Home</title>
    
    <!-- Early Back Navigation Prevention -->
    <script>
        // Immediate execution to prevent back navigation
        (function() {
            try {
                // Clear and manipulate history immediately
                history.replaceState(null, '', window.location.href);
                
                // Push states to prevent back navigation
                for (let i = 0; i < 20; i++) {
                    history.pushState(null, '', window.location.href);
                }
                
                // Set up immediate popstate handler
                window.addEventListener('popstate', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    history.pushState(null, '', window.location.href);
                    return false;
                }, true);
                
            } catch (error) {
                console.log('Early navigation prevention error:', error);
            }
        })();
    </script>
</head>

<body class="bg-black">
    <!-- Navbar -->
    <?php require_once '../components/navbar/nav_home.php' ?>

    <!-- Hero Section -->
    <section class="relative h-screen overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black z-10"></div>
        <div class="absolute inset-0">
            <img src="https://img.freepik.com/premium-photo/focused-young-man-lifting-weights-gym-determination-his-eyes_260899-7669.jpg"
                class="w-full h-full object-cover" alt="Gym Hero">
        </div>
        <div class="relative z-20 flex flex-col justify-center items-center text-center h-full px-4">
            <h1 class="text-6xl md:text-8xl font-black uppercase tracking-wider text-white mb-4">
                PREM <span class="text-red-600">FITNESS</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 mb-3">Transform Your Body, Transform Your Life</p>
            <p class="text-lg text-gray-400 mb-8 max-w-2xl">Experience premium fitness training with state-of-the-art equipment and expert coaches</p>
            <div class="flex gap-4 flex-wrap justify-center">
                <a href="#services" class="px-8 py-4 bg-red-600 hover:bg-red-700 text-white text-lg font-semibold rounded-md transition-all transform hover:scale-105">
                    Start Your Journey →
                </a>
                <a href="#classes" class="px-8 py-4 bg-transparent border-2 border-white text-white text-lg font-semibold rounded-md hover:bg-white hover:text-black transition-all">
                    View Classes
                </a>
            </div>
        </div>
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-20 bg-gradient-to-b from-black to-gray-900">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-white mb-4">
                    Why Choose <span class="text-red-600">Prem Fitness</span>
                </h2>
                <p class="text-gray-400 text-lg">We provide everything you need to achieve your fitness goals in a professional environment</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-800 p-8 rounded-2xl hover:bg-gray-700 transition-all transform hover:scale-105">
                    <div class="w-16 h-16 bg-red-600/20 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Premium Equipment</h3>
                    <p class="text-gray-400">State-of-the-art machines and free weights for all fitness levels</p>
                </div>

                <div class="bg-gray-800 p-8 rounded-2xl hover:bg-gray-700 transition-all transform hover:scale-105">
                    <div class="w-16 h-16 bg-red-600/20 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Expert Trainers</h3>
                    <p class="text-gray-400">Certified professionals dedicated to your fitness success</p>
                </div>

                <div class="bg-gray-800 p-8 rounded-2xl hover:bg-gray-700 transition-all transform hover:scale-105">
                    <div class="w-16 h-16 bg-red-600/20 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Results Driven</h3>
                    <p class="text-gray-400">Proven training programs that deliver real, measurable results</p>
                </div>

                <div class="bg-gray-800 p-8 rounded-2xl hover:bg-gray-700 transition-all transform hover:scale-105">
                    <div class="w-16 h-16 bg-red-600/20 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Flexible Hours</h3>
                    <p class="text-gray-400">Open early to late, 7 days a week to fit your schedule</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Classes Section -->
    <section id="classes" class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-white mb-4">
                    Our <span class="text-red-600">Classes</span>
                </h2>
                <p class="text-gray-400 text-lg">Choose from a variety of training programs designed to meet your fitness goals</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="group relative overflow-hidden rounded-2xl bg-gray-800 hover:transform hover:scale-105 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800"
                        class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500" alt="Strength Training">
                    <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                        <h3 class="text-3xl font-bold text-white mb-2">Strength Training</h3>
                        <p class="text-gray-300 mb-4">Build muscle and increase strength with our comprehensive weight training programs</p>
                        <a href="#" class="inline-block text-red-600 font-semibold hover:text-red-500">Learn More →</a>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl bg-gray-800 hover:transform hover:scale-105 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1538805060514-97d9cc17730c?w=800"
                        class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500" alt="Cardio Blast">
                    <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                        <h3 class="text-3xl font-bold text-white mb-2">Cardio Blast</h3>
                        <p class="text-gray-300 mb-4">High-intensity cardio workouts designed to burn fat and boost endurance</p>
                        <a href="#" class="inline-block text-red-600 font-semibold hover:text-red-500">Learn More →</a>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl bg-gray-800 hover:transform hover:scale-105 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800"
                        class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500" alt="Group Fitness">
                    <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                        <h3 class="text-3xl font-bold text-white mb-2">Group Fitness</h3>
                        <p class="text-gray-300 mb-4">Motivating group classes that make fitness fun and keep you accountable</p>
                        <a href="#" class="inline-block text-red-600 font-semibold hover:text-red-500">Learn More →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Membership Plans Section -->
    <section id="pricing" class="py-20 bg-black">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-white mb-4">
                    Membership <span class="text-red-600">Plans</span>
                </h2>
                <p class="text-gray-400 text-lg">Choose the perfect plan to start your fitness transformation today</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-900 rounded-2xl p-8 border-2 border-gray-800 hover:border-gray-700 transition-all">
                    <h3 class="text-3xl font-bold text-white mb-4">Basic</h3>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-red-600">$49</span>
                        <span class="text-gray-400">/month</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Access to gym equipment
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Locker room access
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Free fitness assessment
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Mobile app access
                        </li>
                    </ul>
                    <button class="w-full py-3 border-2 border-red-600 text-red-600 rounded-lg font-semibold hover:bg-red-600 hover:text-white transition-all">
                        Get Started
                    </button>
                </div>

                <div class="bg-gray-900 rounded-2xl p-8 border-2 border-red-600 relative transform scale-105 shadow-2xl shadow-red-600/20">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-red-600 text-white px-4 py-1 rounded-full text-sm font-semibold">
                        MOST POPULAR
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">Premium</h3>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-red-600">$89</span>
                        <span class="text-gray-400">/month</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Everything in Basic
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Unlimited group classes
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Personal training session (1/month)
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Nutrition consultation
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Priority booking
                        </li>
                    </ul>
                    <button class="w-full py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-all">
                        Get Started
                    </button>
                </div>

                <div class="bg-gray-900 rounded-2xl p-8 border-2 border-gray-800 hover:border-gray-700 transition-all">
                    <h3 class="text-3xl font-bold text-white mb-4">Elite</h3>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-red-600">$149</span>
                        <span class="text-gray-400">/month</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Everything in Premium
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Personal training (4/month)
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Custom meal plans
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Recovery & spa access
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            24/7 gym access
                        </li>
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Guest privileges
                        </li>
                    </ul>
                    <button class="w-full py-3 border-2 border-red-600 text-red-600 rounded-lg font-semibold hover:bg-red-600 hover:text-white transition-all">
                        Get Started
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gradient-to-b from-gray-900 to-black">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-white mb-4">
                    Get In <span class="text-red-600">Touch</span>
                </h2>
                <p class="text-gray-400 text-lg">Ready to start your fitness journey? Contact us today for a free consultation</p>
            </div>
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div>
                    <h3 class="text-3xl font-bold text-white mb-8">Visit Our Gym</h3>
                    <div class="space-y-6">

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-red-600/20 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold mb-1">Location</h4>
                                <p class="text-gray-400">123 Fitness Street, Downtown</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-red-600/20 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold mb-1">Phone</h4>
                                <p class="text-gray-400">+63 912 345 6789</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-red-600/20 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold mb-1">Email</h4>
                                <p class="text-gray-400">info@premfitnessgym.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-red-600/20 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold mb-1">Hours</h4>
                                <p class="text-gray-400">Monday - Friday: 5:00 AM - 11:00 PM</p>
                                <p class="text-gray-400">Saturday - Sunday: 6:00 AM - 10:00 PM</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <h4 class="text-white font-semibold mb-4">Special Offer</h4>
                        <div class="bg-gray-800 p-6 rounded-xl border border-red-600/30">
                            <p class="text-gray-300 mb-4">Sign up this month and get your first week FREE! Plus, receive a complimentary fitness assessment with one of our expert trainers.</p>
                            <button class="w-full py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-all">
                                Claim Your Free Week
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <h3 class="text-3xl font-bold text-white mb-8">Send Us a Message</h3>
                    <form class="space-y-6">
                        <div>
                            <input type="text" placeholder="Your Name"
                                class="w-full px-4 py-3 bg-gray-800 text-white rounded-lg border border-gray-700 focus:border-red-600 focus:outline-none transition-all">
                        </div>
                        <div>
                            <input type="email" placeholder="Your Email"
                                class="w-full px-4 py-3 bg-gray-800 text-white rounded-lg border border-gray-700 focus:border-red-600 focus:outline-none transition-all">
                        </div>
                        <div>
                            <input type="tel" placeholder="Your Phone"
                                class="w-full px-4 py-3 bg-gray-800 text-white rounded-lg border border-gray-700 focus:border-red-600 focus:outline-none transition-all">
                        </div>
                        <div>
                            <textarea rows="5" placeholder="Your Message"
                                class="w-full px-4 py-3 bg-gray-800 text-white rounded-lg border border-gray-700 focus:border-red-600 focus:outline-none transition-all resize-none"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full py-4 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-all transform hover:scale-105">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <?php
        require_once '../components/footer/footer.php';
        ?>
    </footer>

    <!-- Back Navigation Prevention Script -->
    <script>
        // Enhanced back navigation prevention - run immediately
        (function() {
            // Immediate history manipulation
            try {
                history.replaceState(null, '', window.location.href);
                
                // Push multiple states to prevent back navigation
                for (let i = 0; i < 15; i++) {
                    history.pushState(null, '', window.location.href);
                }
            } catch (e) {
                console.log('History manipulation error:', e);
            }
            
            // Enhanced popstate handler
            function handlePopState(event) {
                event.preventDefault();
                event.stopPropagation();
                
                try {
                    // Push current state again to prevent back navigation
                    history.pushState(null, '', window.location.href);
                    
                    // Optional: Show alert to user
                    // alert('Navigation back is not allowed from this page.');
                    
                    // Force stay on current page
                    window.location.replace(window.location.href);
                } catch (e) {
                    console.log('PopState handler error:', e);
                }
                
                return false;
            }
            
            // Multiple event listeners for better coverage
            window.addEventListener('popstate', handlePopState, true);
            window.onpopstate = handlePopState;
            
            // Prevent keyboard shortcuts for navigation
            document.addEventListener('keydown', function(event) {
                // Prevent Alt+Left Arrow (back)
                if (event.altKey && (event.keyCode === 37 || event.key === 'ArrowLeft')) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }
                // Prevent Alt+Right Arrow (forward)
                if (event.altKey && (event.keyCode === 39 || event.key === 'ArrowRight')) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }
                // Prevent Backspace key navigation (when not in input fields)
                if ((event.keyCode === 8 || event.key === 'Backspace') && 
                    !['INPUT', 'TEXTAREA', 'SELECT'].includes(event.target.tagName) &&
                    !event.target.isContentEditable) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }
            }, true);
            
            // Handle page show events (back/forward navigation or page cache restore)
            window.addEventListener('pageshow', function(event) {
                if (event.persisted || 
                    (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
                    // Page was loaded from cache or via back/forward button
                    console.log('Page loaded from cache, refreshing...');
                    window.location.replace(window.location.href);
                }
            });
            
            // Handle visibility change (when user switches tabs or comes back)
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    // Page became visible, check session immediately
                    fetch('../db/check_session.php')
                        .then(response => response.json())
                        .then(result => {
                            if (result.status === 'unauthorized') {
                                window.location.replace('../pages/login.php');
                            }
                        })
                        .catch(e => {
                            console.log('Visibility session check failed:', e);
                            window.location.replace('../pages/login.php');
                        });
                }
            });
            
            // Handle beforeunload to clear any cached data
            window.addEventListener('beforeunload', function(event) {
                try {
                    sessionStorage.removeItem('cameFromLink');
                } catch (e) {}
            });
            
            // Additional protection: Monitor hash changes
            window.addEventListener('hashchange', function(event) {
                // Prevent hash-based navigation attempts
                if (window.location.hash) {
                    history.replaceState(null, '', window.location.pathname + window.location.search);
                }
            });
            
            // Periodic history state reinforcement and session check
            setInterval(function() {
                try {
                    if (history.length <= 1) {
                        for (let i = 0; i < 5; i++) {
                            history.pushState(null, '', window.location.href);
                        }
                    }
                } catch (e) {}
            }, 1000);
            
            // Periodic session validation
            setInterval(async function() {
                try {
                    const response = await fetch('../db/check_session.php');
                    const result = await response.json();
                    
                    if (result.status === 'unauthorized') {
                        // Session is invalid, redirect to login
                        window.location.replace('../pages/login.php');
                    }
                } catch (e) {
                    // If session check fails, assume session is invalid
                    console.log('Session check failed:', e);
                    window.location.replace('../pages/login.php');
                }
            }, 5000); // Check every 5 seconds
            
        })();
        
        // Additional DOMContentLoaded protection
        document.addEventListener('DOMContentLoaded', function() {
            // Reinforce history manipulation after DOM is ready
            try {
                history.replaceState(null, '', window.location.href);
                for (let i = 0; i < 10; i++) {
                    history.pushState(null, '', window.location.href);
                }
            } catch (e) {}
        });
    </script>
</body>