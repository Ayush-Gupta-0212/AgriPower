<?php
require_once 'session_handler.php';
requireLogin();

// Get user data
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
    <title>Government Policies - AgriPower</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color: white;
            padding: 2rem;
            border-radius: 1rem;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
        }
        .close-modal {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: #4B5563;
        }
        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background-color: #059669;
            color: white;
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 100;
        }
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        .back-to-top:hover {
            background-color: #047857;
            transform: translateY(-3px);
        }
        /* Policy box hover effect */
        .policy-box {
            transition: all 0.3s ease;
        }
        .policy-box:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-green-600 text-white shadow-lg fixed w-full z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="index.php" class="text-2xl font-bold">AgriPower</a>
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="index.php" class="hover:text-green-200 transition">Home</a>
                    <a href="services.php" class="hover:text-green-200 transition">Services</a>
                    <a href="government_policies.php" class="bg-white text-green-600 py-1 px-2 rounded-lg">Government Policies</a>
                    <a href="about.php" class="hover:text-green-200 transition">About</a>
                    <a href="contact.php" class="hover:text-green-200 transition">Contact</a>
                    <a href="chatbot.php" class="hover:text-green-200 transition">AI Assistant</a>
                    <!-- Profile Dropdown -->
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
            <!-- Mobile Menu -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="index.php" class="block px-3 py-2 hover:bg-green-700 rounded">Home</a>
                    <a href="services.php" class="block px-3 py-2 hover:bg-green-700 rounded">Services</a>
                    <a href="government_policies.php" class="block px-3 py-2 hover:bg-green-700 rounded">Government Policies</a>
                    <a href="about.php" class="block px-3 py-2 hover:bg-green-700 rounded">About</a>
                    <a href="contact.php" class="block px-3 py-2 hover:bg-green-700 rounded">Contact</a>
                    <a href="chatbot.php" class="block px-3 py-2 hover:bg-green-700 rounded">AI Assistant</a>
                    <!-- Mobile Profile Dropdown -->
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

    <!-- Government Policies Header -->
    <section class="pt-24 pb-12 bg-green-600 text-white">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-center mb-4" data-aos="fade-up">Government Policies</h1>
            <p class="text-xl text-center max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Information about Government Policies/Subsidies/Schemes
            </p>
        </div>
    </section>

    <!-- Government Policies Grid -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden policy-box" data-aos="fade-up" onclick="openModal('pmkusum')">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">⚡</div>
                        <h3 class="text-2xl font-semibold mb-4">PM-KUSUM</h3>
                        <p class="text-gray-600 mb-4">Launched in March 2019, PM-KUSUM aims to increase farmers' income and provide reliable irrigation sources by promoting the use of solar energy in agriculture.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden policy-box" data-aos="fade-up" data-aos-delay="100" onclick="openModal('jyotigram')">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">🌿</div>
                        <h3 class="text-2xl font-semibold mb-4">Jyotigram Yojana</h3>
                        <p class="text-gray-600 mb-4">The scheme involves separating feeder lines to ensure uninterrupted power for both agricultural and household use.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden policy-box" data-aos="fade-up" data-aos-delay="200" onclick="openModal('subsidies')">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">🌳</div>
                        <h3 class="text-2xl font-semibold mb-4">Transmission and Distribution Subsidies</h3>
                        <p class="text-gray-600 mb-4">The Indian government allocates substantial funds to subsidize electricity transmission and distribution, benefiting the agricultural sector.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden policy-box" data-aos="fade-up" data-aos-delay="300" onclick="openModal('baliraja')">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">🌱</div>
                        <h3 class="text-2xl font-semibold mb-4">Maharashtra Mukhyamantri Baliraja Free Electricity Scheme</h3>
                        <p class="text-gray-600 mb-4">Under this scheme, farmers in Maharashtra using agricultural water pumps up to a capacity of 7.5 HP receive free electricity for agricultural use.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden policy-box" data-aos="fade-up" data-aos-delay="400" onclick="openModal('dbte')">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">💧</div>
                        <h3 class="text-2xl font-semibold mb-4">Direct Benefit Transfer for Electricity (DBTE)</h3>
                        <p class="text-gray-600 mb-4">This initiative aims to create a monetary incentive for farmers who reduce electricity consumption below a specified allocation, encouraging water conservation and reducing groundwater depletion.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden policy-box" data-aos="fade-up" data-aos-delay="500" onclick="openModal('maharashtra')">
                    <div class="p-6">
                        <div class="text-green-600 text-4xl mb-4">🌿</div>
                        <h3 class="text-2xl font-semibold mb-4">Maharashtra's Agricultural Policy 2020</h3>
                        <p class="text-gray-600 mb-4">The Maharashtra State Electricity Distribution Company Limited (MSEDCL) introduced measures to incentivize regular payment of electricity bills by farmers. Farmers who pay their bills on time and have no arrears receive an additional 5% discount on their current electricity bill.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Back to top button -->
    <button class="back-to-top" onclick="scrollToTop()">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <!-- Modals -->
    <div id="pmkusum-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('pmkusum')">&times;</span>
            <h2 class="text-2xl font-bold mb-4">PM-KUSUM Scheme Details</h2>
            <div class="space-y-4">
                <p><strong>Launch Date:</strong> March 2019</p>
                <p><strong>Objective:</strong> To increase farmers' income and provide reliable irrigation sources</p>
                <p><strong>Key Features:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Promotion of solar energy in agriculture</li>
                    <li>Installation of solar pumps</li>
                    <li>Solarization of existing grid-connected pumps</li>
                    <li>Development of solar power plants on barren lands</li>
                </ul>
                <p><strong>Benefits:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Reduced electricity costs for farmers</li>
                    <li>Additional income through sale of surplus power</li>
                    <li>Reliable irrigation source</li>
                    <li>Reduced carbon footprint</li>
                </ul>
                <div class="mt-6">
                    <a href="https://pmkusum.mnre.gov.in/" target="_blank" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                        Read More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="jyotigram-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('jyotigram')">&times;</span>
            <h2 class="text-2xl font-bold mb-4">Jyotigram Yojana Details</h2>
            <div class="space-y-4">
                <p><strong>Objective:</strong> To ensure uninterrupted power supply for agricultural and household use</p>
                <p><strong>Key Features:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Separation of feeder lines</li>
                    <li>Dedicated power supply for agriculture</li>
                    <li>Improved power quality</li>
                    <li>Better load management</li>
                </ul>
                <p><strong>Benefits:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Reliable power supply for irrigation</li>
                    <li>Reduced power theft</li>
                    <li>Improved voltage quality</li>
                    <li>Better power distribution management</li>
                </ul>
                <div class="mt-6">
                    <a href="https://gujaratindia.gov.in/scheme/jyotigram-yojana.htm" target="_blank" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                        Read More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="subsidies-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('subsidies')">&times;</span>
            <h2 class="text-2xl font-bold mb-4">Transmission and Distribution Subsidies Details</h2>
            <div class="space-y-4">
                <p><strong>Objective:</strong> To support agricultural sector through electricity infrastructure funding</p>
                <p><strong>Key Features:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Government funding for electricity transmission</li>
                    <li>Subsidized distribution costs</li>
                    <li>Infrastructure development support</li>
                    <li>Rural electrification programs</li>
                </ul>
                <p><strong>Benefits:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Reduced electricity costs for farmers</li>
                    <li>Improved power infrastructure</li>
                    <li>Better access to electricity in rural areas</li>
                    <li>Enhanced agricultural productivity</li>
                </ul>
                <div class="mt-6">
                    <a href="https://powermin.gov.in/en/content/power-sector-schemes" target="_blank" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                        Read More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="baliraja-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('baliraja')">&times;</span>
            <h2 class="text-2xl font-bold mb-4">Maharashtra Mukhyamantri Baliraja Free Electricity Scheme Details</h2>
            <div class="space-y-4">
                <p><strong>Objective:</strong> To provide free electricity to farmers for agricultural purposes</p>
                <p><strong>Key Features:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Free electricity for agricultural water pumps</li>
                    <li>Up to 7.5 HP capacity coverage</li>
                    <li>State government funded scheme</li>
                    <li>Direct benefit to farmers</li>
                </ul>
                <p><strong>Benefits:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Zero electricity costs for irrigation</li>
                    <li>Reduced farming expenses</li>
                    <li>Increased agricultural productivity</li>
                    <li>Better water management</li>
                </ul>
                <div class="mt-6">
                    <a href="https://www.mahadiscom.in/agriculture/baliraja-free-electricity-scheme/" target="_blank" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                        Read More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="dbte-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('dbte')">&times;</span>
            <h2 class="text-2xl font-bold mb-4">Direct Benefit Transfer for Electricity (DBTE) Details</h2>
            <div class="space-y-4">
                <p><strong>Objective:</strong> To encourage electricity conservation and water management</p>
                <p><strong>Key Features:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Monetary incentives for reduced consumption</li>
                    <li>Direct transfer to farmers' accounts</li>
                    <li>Consumption-based benefits</li>
                    <li>Water conservation focus</li>
                </ul>
                <p><strong>Benefits:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Financial rewards for conservation</li>
                    <li>Reduced groundwater depletion</li>
                    <li>Better resource management</li>
                    <li>Additional income for farmers</li>
                </ul>
                <div class="mt-6">
                    <a href="https://powermin.gov.in/en/content/direct-benefit-transfer" target="_blank" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                        Read More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="maharashtra-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('maharashtra')">&times;</span>
            <h2 class="text-2xl font-bold mb-4">Maharashtra's Agricultural Policy 2020 Details</h2>
            <div class="space-y-4">
                <p><strong>Objective:</strong> To incentivize regular electricity bill payments</p>
                <p><strong>Key Features:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>5% discount on current bills</li>
                    <li>Timely payment incentives</li>
                    <li>No arrears requirement</li>
                    <li>MSEDCL implementation</li>
                </ul>
                <p><strong>Benefits:</strong></p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Reduced electricity costs</li>
                    <li>Financial discipline</li>
                    <li>Better credit history</li>
                    <li>Improved power infrastructure</li>
                </ul>
                <div class="mt-6">
                    <a href="https://www.mahadiscom.in/agriculture/agricultural-policy-2020/" target="_blank" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                        Read More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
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
                        <li><a href="services.php" class="text-gray-400 hover:text-white">Services</a></li>
                        <li><a href="about.php" class="text-gray-400 hover:text-white">About</a></li>
                        <li><a href="contact.php" class="text-gray-400 hover:text-white">Contact</a></li>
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

        // Smooth scrolling for all links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Back to top button visibility
        const backToTopButton = document.querySelector('.back-to-top');
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('visible');
            } else {
                backToTopButton.classList.remove('visible');
            }
        });

        // Scroll to top function
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Profile dropdown toggle (desktop)
        const profileDropdownButton = document.getElementById('profile-dropdown-button');
        const profileDropdown = document.getElementById('profile-dropdown');

        profileDropdownButton.addEventListener('click', () => {
            profileDropdown.classList.toggle('hidden');
        });

        // Mobile profile dropdown toggle
        const mobileProfileDropdownButton = document.getElementById('mobile-profile-dropdown-button');
        const mobileProfileDropdown = document.getElementById('mobile-profile-dropdown');

        mobileProfileDropdownButton.addEventListener('click', () => {
            mobileProfileDropdown.classList.toggle('hidden');
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (!profileDropdownButton.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
            if (!mobileProfileDropdownButton.contains(e.target) && !mobileProfileDropdown.contains(e.target)) {
                mobileProfileDropdown.classList.add('hidden');
            }
        });

        // Modal functions
        function openModal(modalId) {
            document.getElementById(`${modalId}-modal`).style.display = 'flex';
            document.body.style.overflow = 'hidden';
            // Add fade-in animation to modal
            setTimeout(() => {
                document.querySelector(`#${modalId}-modal .modal-content`).style.opacity = '1';
                document.querySelector(`#${modalId}-modal .modal-content`).style.transform = 'scale(1)';
            }, 10);
        }

        function closeModal(modalId) {
            const modal = document.getElementById(`${modalId}-modal`);
            const modalContent = modal.querySelector('.modal-content');
            modalContent.style.opacity = '0';
            modalContent.style.transform = 'scale(0.9)';
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }, 300);
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                const modalId = event.target.id.replace('-modal', '');
                closeModal(modalId);
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = document.querySelectorAll('.modal');
                modals.forEach(modal => {
                    const modalId = modal.id.replace('-modal', '');
                    closeModal(modalId);
                });
            }
        });

        // Add hover effect to policy boxes
        document.querySelectorAll('.policy-box').forEach(box => {
            box.addEventListener('mouseenter', () => {
                box.style.transform = 'translateY(-5px)';
            });
            box.addEventListener('mouseleave', () => {
                box.style.transform = 'translateY(0)';
            });
        });

        // Add animation to modal content
        document.querySelectorAll('.modal-content').forEach(content => {
            content.style.transition = 'all 0.3s ease';
            content.style.opacity = '0';
            content.style.transform = 'scale(0.9)';
        });
    </script>
</body>
</html>
