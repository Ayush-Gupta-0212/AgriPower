<?php
require_once 'session_handler.php';

if (isLoggedIn() || checkRememberMe()) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AgriPower</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body class="bg-gray-50">

    <section class="pt-24 pb-12">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h1 id="main-heading" class="text-4xl md:text-5xl font-bold text-green-700" data-aos="fade-down"></h1>
                <h2 id="sub-heading" class="text-xl md:text-2xl text-gray-600 mt-4" data-aos="fade-down" data-aos-delay="200"></h2>
            </div>
            <div class="max-w-lg mx-auto">
                <?php if (isset($_SESSION['success'])): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <?php 
                            echo $_SESSION['success'];
                            unset($_SESSION['success']);
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <?php 
                            echo $_SESSION['error'];
                            unset($_SESSION['error']);
                            ?>
                        </div>
                    <?php endif; ?>
                <div class="bg-white p-8 rounded-xl shadow-xl border border-gray-100" data-aos="fade-up">
                    <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Login to Your Account</h2>
                    <form action="process_login.php" method="POST" class="space-y-6">
                        <div class="relative">
                            <label for="email" class="block text-gray-700 mb-2 text-sm font-medium">Email Address</label>
                            <div class="flex items-center">
                                <svg class="absolute ml-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                                <input type="email" id="email" name="email" required
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-gray-50 hover:bg-white transition duration-200">
                            </div>
                        </div>
                        <div class="relative">
                            <label for="password" class="block text-gray-700 mb-2 text-sm font-medium">Password</label>
                            <div class="flex items-center">
                                <svg class="absolute ml-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.104-.896-2-2-2s-2 .896-2 2c0 .738.402 1.378 1 1.723V15a1 1 0 001 1h4a1 1 0 001-1v-2.277c.598-.345 1-.985 1-1.723 0-1.104-.896-2-2-2s-2 .896-2 2"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11V7a5 5 0 0110 0v4"></path></svg>
                                <input type="password" id="password" name="password" required
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-gray-50 hover:bg-white transition duration-200">
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="remember" name="remember"
                                    class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                                <label for="remember" class="ml-2 block text-sm text-gray-700">Remember me</label>
                            </div>
                            <a href="forgot-password.php" class="text-sm text-green-600 hover:text-green-500">
                                Forgot password?
                            </a>
                        </div>
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-3 rounded-lg hover:from-green-700 hover:to-green-800 transition duration-300 font-semibold">
                            Login
                        </button>
                    </form>
                    <div class="mt-6 text-center">
                        <p class="text-gray-600">Don't have an account? 
                            <a href="register.php" class="text-green-600 hover:text-green-500">Register here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        function typeWriter(element, text, speed, callback) {
            let i = 0;
            element.innerHTML = '';
            function type() {
                if (i < text.length) {
                    element.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                } else if (callback) {
                    callback();
                }
            }
            type();
        }

        const mainHeading = document.getElementById('main-heading');
        const subHeading = document.getElementById('sub-heading');

        const mainText = "Welcome to AgriPower";
        const subText = "Ready to Power Your Agriculture?";

        typeWriter(mainHeading, mainText, 50, () => {
            typeWriter(subHeading, subText, 50);
        });

        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>