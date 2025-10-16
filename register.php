<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AgriPower</title>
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
                <div class="bg-white p-8 rounded-xl shadow-xl border border-gray-100" data-aos="fade-up">
                    <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Create Your Account</h2>
                    <form action="process_register.php" method="POST" class="space-y-6" id="register-form">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="relative">
                                <label for="first_name" class="block text-gray-700 mb-2 text-sm font-medium">First Name</label>
                                <div class="flex items-center">
                                    <svg class="absolute ml-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <input type="text" id="first_name" name="first_name" required
                                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-gray-50 hover:bg-white transition duration-200">
                                </div>
                            </div>
                            <div class="relative">
                                <label for="last_name" class="block text-gray-700 mb-2 text-sm font-medium">Last Name</label>
                                <div class="flex items-center">
                                    <svg class="absolute ml-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <input type="text" id="last_name" name="last_name" required
                                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-gray-50 hover:bg-white transition duration-200">
                                </div>
                            </div>
                        </div>
                        <div class="relative">
                            <label for="email" class="block text-gray-700 mb-2 text-sm font-medium">Email Address</label>
                            <div class="flex items-center">
                                <svg class="absolute ml-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                                <input type="email" id="email" name="email" required
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-gray-50 hover:bg-white transition duration-200">
                            </div>
                        </div>
                        <div class="relative">
                            <label for="phone" class="block text-gray-700 mb-2 text-sm font-medium">Phone Number</label>
                            <div class="flex items-center">
                                <svg class="absolute ml-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <input type="tel" id="phone" name="phone" required
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-gray-50 hover:bg-white transition duration-200">
                            </div>
                        </div>
                        <div class="relative">
                            <label for="farm_location" class="block text-gray-700 mb-2 text-sm font-medium">Farm Location</label>
                            <div class="flex items-center">
                                <svg class="absolute ml-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <input type="text" id="farm_location" name="farm_location" required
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
                        <div class="relative">
                            <label for="confirm_password" class="block text-gray-700 mb-2 text-sm font-medium">Confirm Password</label>
                            <div class="flex items-center">
                                <svg class="absolute ml-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.104-.896-2-2-2s-2 .896-2 2c0 .738.402 1.378 1 1.723V15a1 1 0 001 1h4a1 1 0 001-1v-2.277c.598-.345 1-.985 1-1.723 0-1.104-.896-2-2-2s-2 .896-2 2"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11V7a5 5 0 0110 0v4"></path></svg>
                                <input type="password" id="confirm_password" name="confirm_password" required
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-gray-50 hover:bg-white transition duration-200">
                            </div>
                            <p id="password-error" class="text-red-500 text-sm mt-1 hidden">Passwords do not match!</p>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="terms" name="terms" required
                                class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label for="terms" class="ml-2 block text-sm text-gray-700">
                                I agree to the <a href="terms.php" class="text-green-600 hover:text-green-500">Terms of Service</a> and 
                                <a href="privacy.php" class="text-green-600 hover:text-green-500">Privacy Policy</a>
                            </label>
                        </div>
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-3 rounded-lg hover:from-green-700 hover:to-green-800 transition duration-300 font-semibold">
                            Create Account
                        </button>
                    </form>
                    <div class="mt-6 text-center">
                        <p class="text-gray-600">Already have an account? 
                            <a href="login.php" class="text-green-600 hover:text-green-500">Login here</a>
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

        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const form = document.getElementById('register-form');
        const passwordError = document.getElementById('password-error');

        form.addEventListener('submit', (e) => {
            if (password.value !== confirmPassword.value) {
                e.preventDefault();
                passwordError.classList.remove('hidden');
            } else {
                passwordError.classList.add('hidden');
            }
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