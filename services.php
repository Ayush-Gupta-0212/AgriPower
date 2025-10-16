<?php
require_once 'session_handler.php';
requireLogin();

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - AgriPower</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-green-600 text-white shadow-lg fixed w-full z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="index.php" class="text-2xl font-bold">AgriPower</a>
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="index.php" class="hover:text-green-200 transition">Home</a>
                    <a href="services.php" class="bg-white text-green-600 py-1 px-2 rounded-lg">Services</a>
                    <a href="government_policies.php" class="hover:text-green-200 transition">Government Policies</a>
                    <a href="about.php" class="hover:text-green-200 transition">About</a>
                    <a href="contact.php" class="hover:text-green-200 transition">Contact</a>
                    <a href="chatbot.php" class="hover:text-green-200 transition">AI Assistant</a>
                    <div class="relative">
                        <button id="profile-dropdown-button" class="flex items-center space-x-2 hover:text-green-200 transition">
                            <span><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="dashboard.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                            <a href="maintenance.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Maintenance</a>
                            <a href="logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
                        </div>
                    </div>
                </div>
                <button class="md:hidden" id="mobile-menu-button">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="index.php" class="block px-3 py-2 hover:bg-green-700 rounded">Home</a>
                    <a href="services.php" class="block px-3 py-2 hover:bg-green-700 rounded">Services</a>
                    <a href="government_policies.php" class="block px-3 py-2 hover:bg-green-700 rounded">Government Policies</a>
                    <a href="about.php" class="block px-3 py-2 hover:bg-green-700 rounded">About</a>
                    <a href="contact.php" class="block px-3 py-2 hover:bg-green-700 rounded">Contact</a>
                    <a href="chatbot.php" class="block px-3 py-2 hover:bg-green-700 rounded">AI Assistant</a>
                    <div class="px-3 py-2">
                        <button id="mobile-profile-dropdown-button" class="flex items-center justify-between w-full text-left hover:bg-green-700 rounded">
                            <span><?php echo $username; ?></span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="mobile-profile-dropdown" class="hidden mt-1 bg-green-700 rounded">
                            <a href="dashboard.php" class="block px-4 py-2 hover:bg-green-600 rounded">Dashboard</a>
                            <a href="maintenance.php" class="block px-4 py-2 hover:bg-green-600 rounded">Maintenance</a>
                            <a href="logout.php" class="block px-4 py-2 hover:bg-green-600 rounded">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="pt-24 pb-12 bg-green-600 text-white">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-center mb-4" data-aos="fade-up">Our Services</h1>
            <p class="text-xl text-center max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Comprehensive power distribution solutions tailored for agricultural needs
            </p>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="500">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">🌊</div>
                        <h3 class="text-2xl font-semibold mb-4"><a href="smart_irrigation.php">Smart Irrigation</a></h3>
                        <p class="text-gray-600 mb-4">Advanced technology integration for modern irrigation systems.</p>
                        <ul class="space-y-2 text-gray-600">
                            <li>• IoT integration</li>
                            <li>• Automation systems</li>
                        </ul>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="fade-up">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">🔌</div>
                        <h3 class="text-2xl font-semibold mb-4">Power Distribution</h3>
                        <p class="text-gray-600 mb-4">Efficient and reliable power distribution systems for agricultural operations.</p>
                        <ul class="space-y-2 text-gray-600">
                            <li>• Smart grid integration</li>
                            <li>• Load management</li>
                            <li>• Voltage optimization</li>
                        </ul>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">⚡</div>
                        <h3 class="text-2xl font-semibold mb-4">Energy Monitoring</h3>
                        <p class="text-gray-600 mb-4">Real-time monitoring and analytics for optimal energy usage.</p>
                        <ul class="space-y-2 text-gray-600">
                            <li>• Usage tracking</li>
                            <li>• Performance analytics</li>
                            <li>• Cost optimization</li>
                        </ul>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">🌱</div>
                        <h3 class="text-2xl font-semibold mb-4">Sustainable Solutions</h3>
                        <p class="text-gray-600 mb-4">Environmentally friendly power solutions for modern farming.</p>
                        <ul class="space-y-2 text-gray-600">
                            <li>• Solar integration</li>
                            <li>• Energy storage</li>
                            <li>• Green technology</li>
                        </ul>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">🛠️</div>
                        <h3 class="text-2xl font-semibold mb-4">Maintenance Services</h3>
                        <p class="text-gray-600 mb-4">Regular maintenance and support for power systems.</p>
                        <ul class="space-y-2 text-gray-600">
                            <li>• System inspection</li>
                            <li>• Preventive maintenance</li>
                            <li>• Emergency support</li>
                        </ul>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="400">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">📊</div>
                        <h3 class="text-2xl font-semibold mb-4">Consulting Services</h3>
                        <p class="text-gray-600 mb-4">Expert guidance for power system optimization.</p>
                        <ul class="space-y-2 text-gray-600">
                            <li>• System design</li>
                            <li>• Efficiency analysis</li>
                            <li>• Upgrade planning</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-green-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6" data-aos="fade-up">Ready to Power Your Agriculture?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Contact us today to learn more about our services and how we can help optimize your agricultural power distribution.
            </p>
            <a href="contact.php" class="bg-white text-green-600 px-8 py-3 rounded-lg hover:bg-green-50 transition duration-300 inline-block" data-aos="fade-up" data-aos-delay="200">
                Get Started
            </a>
        </div>
    </section>

    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">AgriPower</h3>
                    <p class="text-gray-400">Empowering agriculture with sustainable energy solutions.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-400 hover:text-white">Home</a></li>
                        <li><a href="about.php" class="text-gray-400 hover:text-white">About</a></li>
                        <li><a href="contact.php" class="text-gray-400 hover:text-white">Contact</a></li>
                        <li><a href="government_policies.php" class="text-gray-400 hover:text-white">Government Policies</a></li>
                        <li><a href="chatbot.php" class="text-gray-400 hover:text-white">AI Assistant</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Email: itsayush0212@gmail.com</li>
                        <li>Phone: +91 70602 49340</li>
                        <li>Address: LPU University, Jalandhar, Punjab</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 AgriPower. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        const profileDropdownButton = document.getElementById('profile-dropdown-button');
        const profileDropdown = document.getElementById('profile-dropdown');

        profileDropdownButton.addEventListener('click', () => {
            profileDropdown.classList.toggle('hidden');
        });

        const mobileProfileDropdownButton = document.getElementById('mobile-profile-dropdown-button');
        const mobileProfileDropdown = document.getElementById('mobile-profile-dropdown');

        mobileProfileDropdownButton.addEventListener('click', () => {
            mobileProfileDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!profileDropdownButton.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
            if (!mobileProfileDropdownButton.contains(e.target) && !mobileProfileDropdown.contains(e.target)) {
                mobileProfileDropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>