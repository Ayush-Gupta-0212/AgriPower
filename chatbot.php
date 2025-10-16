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
    <title>AgriPower - AI Farming Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        .chat-message {
            transition: all 0.3s ease;
        }
        .user-message {
            background-color: #e2f3eb;
        }
        .bot-message {
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-green-600 text-white shadow-lg fixed w-full z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="index.php" class="text-2xl font-bold">AgriPower</a>
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="index.php" class="hover:text-green-200 transition">Home</a>
                    <a href="services.php" class="hover:text-green-200 transition">Services</a>
                    <a href="government_policies.php" class="hover:text-green-200 transition">Government Policies</a>
                    <a href="about.php" class="hover:text-green-200 transition">About</a>
                    <a href="contact.php" class="hover:text-green-200 transition">Contact</a>
                    <a href="chatbot.php" class="bg-white text-green-600 py-1 px-2 rounded-lg">AI Assistant</a>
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

    <section class="pt-28 pb-12 px-4">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-10" data-aos="fade-up">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">AgriBuddy AI Assistant</h1>
                <p class="text-xl text-gray-600">Your virtual farming expert. Ask any agriculture or power-related questions!</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden" data-aos="fade-up">
                <div id="chat-messages" class="h-96 overflow-y-auto p-4 space-y-4">
                    <div class="chat-message bot-message p-3 rounded-lg max-w-3/4">
                        <div class="flex items-start">
                            <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white mr-3">
                                <span>🤖</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">AgriBuddy</p>
                                <p class="text-gray-700">Hello! I'm your AgriPower Assistant. How can I help you with your farming or electrical needs today?</p>
                            </div>
                        </div>
                    </div>
                </div>

                <form id="chat-form" class="border-t border-gray-200 p-4">
                    <div class="flex items-center">
                        <input type="text" id="user-message" name="user_message" placeholder="Ask a question about farming or power systems..." 
                               class="flex-1 rounded-l-lg border border-gray-300 py-2 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-r-lg transition duration-300">
                            <span>Send</span>
                        </button>
                    </div>
                    <div id="typing-indicator" class="text-sm text-gray-500 mt-1 ml-2 hidden">
                        <span>AgriBuddy is typing...</span>
                    </div>
                </form>
            </div>

            <div class="mt-10" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Suggested Questions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <button onclick="askQuestion('How can I improve irrigation efficiency?')" class="text-left p-3 bg-gray-100 hover:bg-green-100 rounded-lg transition">
                        How can I improve irrigation efficiency?
                    </button>
                    <button onclick="askQuestion('What are the benefits of solar power for farming?')" class="text-left p-3 bg-gray-100 hover:bg-green-100 rounded-lg transition">
                        What are the benefits of solar power for farming?
                    </button>
                    <button onclick="askQuestion('How do I troubleshoot power issues in my farm equipment?')" class="text-left p-3 bg-gray-100 hover:bg-green-100 rounded-lg transition">
                        How do I troubleshoot power issues in my farm equipment?
                    </button>
                    <button onclick="askQuestion('What government subsidies are available for agricultural power systems?')" class="text-left p-3 bg-gray-100 hover:bg-green-100 rounded-lg transition">
                        What government subsidies are available for agricultural power systems?
                    </button>
                </div>
            </div>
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

        document.getElementById('chat-form').addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const userMessageInput = document.getElementById('user-message');
            const userMessage = userMessageInput.value.trim();
            
            if (userMessage) {
                addUserMessage(userMessage);
                userMessageInput.value = '';
                
                document.getElementById('typing-indicator').classList.remove('hidden');
                
                fetchBotResponse(userMessage);
            }
        });

        function addUserMessage(message) {
            const userMessageHtml = `
                <div class="chat-message user-message p-3 rounded-lg max-w-3/4 ml-auto">
                    <div class="flex items-start justify-end">
                        <div class="text-right">
                            <p class="font-medium text-gray-800">You</p>
                            <p class="text-gray-700">${message}</p>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white ml-3">
                            <span>👤</span>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('chat-messages').insertAdjacentHTML('beforeend', userMessageHtml);
            scrollToBottom();
        }

        function addBotMessage(message) {
            const botMessageContainer = `
                <div class="chat-message bot-message p-3 rounded-lg max-w-3/4">
                    <div class="flex items-start">
                        <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white mr-3">
                            <span>🤖</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">AgriBuddy</p>
                            <p class="text-gray-700 typing-text"></p>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('chat-messages').insertAdjacentHTML('beforeend', botMessageContainer);
            
            const typingElements = document.querySelectorAll('.typing-text');
            const textElement = typingElements[typingElements.length - 1];
            
            typeText(textElement, message);
        }
        
        function typeText(element, text, index = 0) {
            const baseSpeed = 3;
            const variableSpeed = Math.random() * 7;
            const speed = baseSpeed + variableSpeed;
            
            const charsPerIteration = 3; 
            
            if (index < text.length) {
                if (text[index] === '<') {
                    const closeTagIndex = text.indexOf('>', index);
                    if (closeTagIndex !== -1) {
                        element.innerHTML += text.substring(index, closeTagIndex + 1);
                        index = closeTagIndex + 1;
                    }
                } else {
                    const endIndex = Math.min(index + charsPerIteration, text.length);
                    element.innerHTML += text.substring(index, endIndex);
                    index = endIndex;
                }
                
                scrollToBottom();
                setTimeout(() => typeText(element, text, index), speed);
            }
        }

        function fetchBotResponse(userMessage) {
            const demoResponses = {
                'how can i improve irrigation efficiency?': 'You can improve irrigation efficiency by implementing drip irrigation systems, using soil moisture sensors, scheduling irrigation based on weather forecasts, and maintaining your equipment regularly.',
                'what are the benefits of solar power for farming?': 'Solar power offers numerous benefits for farming including reduced energy costs, independence from the grid, environmental sustainability, low maintenance, long-term reliability, and potential government incentives or tax credits.',
                'how do i troubleshoot power issues in my farm equipment?': 'To troubleshoot power issues: 1) Check all connections and wiring, 2) Inspect fuses and circuit breakers, 3) Test voltage at outlets, 4) Look for signs of damage or wear, and 5) Ensure proper grounding. For persistent issues, consider a professional electrical audit.',
                'what government subsidies are available for agricultural power systems?': 'Various government subsidies are available including USDA Rural Energy for America Program (REAP), Environmental Quality Incentives Program (EQIP), state-specific renewable energy incentives, and tax credits for solar installations. Contact your local agricultural extension office for specific programs in your area.'
            };

            const lowerCaseUserMessage = userMessage.toLowerCase();
            for (const key in demoResponses) {
                if (lowerCaseUserMessage === key) {
                    setTimeout(() => {
                        document.getElementById('typing-indicator').classList.add('hidden');
                        addBotMessage(demoResponses[key]);
                    }, 1500);
                    return;
                }
            }

            const formData = new FormData();
            formData.append('user_message', userMessage);
            formData.append('ajax', '1');
            
            fetch('process_chat.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                document.getElementById('typing-indicator').classList.add('hidden');
                if (data && data.response) {
                    addBotMessage(data.response);
                } else {
                    addBotMessage("I'm sorry, I couldn't understand your question. Please try asking in a different way.");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('typing-indicator').classList.add('hidden');
                addBotMessage("I'm sorry, I encountered an error processing your request. Please try again later.");
            });
        }

        function scrollToBottom() {
            const chatContainer = document.getElementById('chat-messages');
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        function askQuestion(question) {
            document.getElementById('user-message').value = question;
            document.getElementById('chat-form').dispatchEvent(new Event('submit'));
        }
    </script>
</body>
</html> 