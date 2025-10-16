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
<title>AgriPower - Smart Irrigation Control Panel</title>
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
</style>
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

<div class="container mx-auto py-24 px-4">

    <div id="farmSettingsSection" class="bg-white p-8 rounded-lg shadow-md mb-12" data-aos="fade-up">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-6">Change Farm Settings</h1>
        
        <?php
        // Display success/error messages if they exist
        if (isset($_SESSION['form_result'])) {
            if ($_SESSION['form_result']['success']) {
                echo '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">Farm settings updated successfully!</span>
                </div>';
            } else if (!empty($_SESSION['form_result']['errors'])) {
                echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <ul class="list-disc list-inside">';
                foreach ($_SESSION['form_result']['errors'] as $error) {
                    echo '<li>' . htmlspecialchars($error) . '</li>';
                }
                echo '</ul></div>';
            }
            // Clear the session message
            unset($_SESSION['form_result']);
        }
        ?>

        <form id="farmSettingsForm" method="POST" action="update_farm_settings.php" class="space-y-4">
        <div class="mb-4">
            <label for="farmId" class="block text-gray-700 text-sm font-bold mb-2">Select Your Farm To Modify Settings:</label>
                <select id="farmId" name="farmId" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="" disabled selected>Select Farm</option>
                    <option value="1">Farm 1 (Main Farm)</option>
                    <option value="2">Farm 2 (Secondary Farm)</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="farmLocation" class="block text-gray-700 text-sm font-bold mb-2">Farm Location:</label>
                <input type="text" id="farmLocation" name="farmLocation" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required minlength="3" maxlength="100">
        </div>
        <div class="mb-4">
            <label for="crop" class="block text-gray-700 text-sm font-bold mb-2">Crop:</label>
                <select id="crop" name="crop" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                <option value="" disabled selected>Select Crop</option>
                <option value="wheat">Wheat</option>
                <option value="rice">Rice</option>
                <option value="sugarcane">Sugarcane</option>
                <option value="mustard">Mustard</option>
                <option value="pulses">Pulses (Lentil, Chickpea)</option>
                <option value="maize">Maize (Corn)</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="motorCapacity" class="block text-gray-700 text-sm font-bold mb-2">Motor Capacity (in kW):</label>
                <input type="number" id="motorCapacity" name="motorCapacity" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required min="0.1" max="100" step="0.1">
        </div>
        <div class="mb-4">
            <label for="landArea" class="block text-gray-700 text-sm font-bold mb-2">Land Area (in acres):</label>
                <input type="number" id="landArea" name="landArea" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required min="0.1" max="1000" step="0.1">
            </div>
            <div class="mb-4">
                <label for="soilType" class="block text-gray-700 text-sm font-bold mb-2">Soil Type:</label>
                <select id="soilType" name="soilType" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="" disabled selected>Select Soil Type</option>
                    <option value="clay">Clay</option>
                    <option value="sandy">Sandy</option>
                    <option value="loamy">Loamy</option>
                    <option value="silt">Silt</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="automationMode" class="block text-gray-700 text-sm font-bold mb-2">Farm Operation Mode:</label>
                <select id="automationMode" name="automationMode" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="" disabled selected>Select Operation Mode</option>
                    <option value="full">Fully Automatic (24/7 Automated Control)</option>
                    <option value="semi">Semi-Automatic (Automated with Manual Override)</option>
                    <option value="manual">Manual Control (Human Intervention Required)</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="irrigationSchedule" class="block text-gray-700 text-sm font-bold mb-2">Preferred Irrigation Time:</label>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Time Slot:</label>
                        <select id="irrigationTimeSlot" name="irrigationTimeSlot" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            <option value="" disabled selected>Select Time Slot</option>
                            <option value="early_morning">Early Morning (4:00 AM - 6:00 AM)</option>
                            <option value="morning">Morning (6:00 AM - 8:00 AM)</option>
                            <option value="late_morning">Late Morning (8:00 AM - 10:00 AM)</option>
                            <option value="evening">Evening (4:00 PM - 6:00 PM)</option>
                            <option value="late_evening">Late Evening (6:00 PM - 8:00 PM)</option>
                            <option value="night">Night (8:00 PM - 10:00 PM)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Duration (minutes):</label>
                        <select id="irrigationDuration" name="irrigationDuration" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            <option value="" disabled selected>Select Duration</option>
                            <option value="15">15 minutes</option>
                            <option value="30">30 minutes</option>
                            <option value="45">45 minutes</option>
                            <option value="60">1 hour</option>
                            <option value="90">1.5 hours</option>
                            <option value="120">2 hours</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Irrigation Days:</label>
                <div class="grid grid-cols-7 gap-2">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="irrigationDays[]" value="monday" class="form-checkbox h-5 w-5 text-green-600">
                        <span class="text-gray-700">Mon</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="irrigationDays[]" value="tuesday" class="form-checkbox h-5 w-5 text-green-600">
                        <span class="text-gray-700">Tue</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="irrigationDays[]" value="wednesday" class="form-checkbox h-5 w-5 text-green-600">
                        <span class="text-gray-700">Wed</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="irrigationDays[]" value="thursday" class="form-checkbox h-5 w-5 text-green-600">
                        <span class="text-gray-700">Thu</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="irrigationDays[]" value="friday" class="form-checkbox h-5 w-5 text-green-600">
                        <span class="text-gray-700">Fri</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="irrigationDays[]" value="saturday" class="form-checkbox h-5 w-5 text-green-600">
                        <span class="text-gray-700">Sat</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="irrigationDays[]" value="sunday" class="form-checkbox h-5 w-5 text-green-600">
                        <span class="text-gray-700">Sun</span>
                    </label>
                </div>
        </div>
        <div class="mb-6">
            <label for="cropSowingDate" class="block text-gray-700 text-sm font-bold mb-2">Date of Crop Sowing:</label>
                <input type="date" id="cropSowingDate" name="cropSowingDate" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>
            <div class="flex justify-between">
                <button type="button" id="goToControlPanel" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
                    Go to Control Panel
                </button>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
                    Save Farm Settings
        </button>
            </div>
        </form>
    </div>

    <div id="controlPanelSection" class="mb-12 hidden" data-aos="fade-right">
        <?php
        // Fetch farm settings from database
        $farmSettingsStmt = $conn->prepare("SELECT * FROM farm_settings WHERE user_id = ? ORDER BY farm_id");
        $farmSettingsStmt->bind_param("i", $_SESSION['user_id']);
        $farmSettingsStmt->execute();
        $farmSettingsResult = $farmSettingsStmt->get_result();
        $farmSettings = [];
        while ($row = $farmSettingsResult->fetch_assoc()) {
            $farmSettings[$row['farm_id']] = $row;
        }
        $farmSettingsStmt->close();
        ?>

        <h1 class="text-4xl font-bold text-center text-gray-800 mb-12" data-aos="fade-up">Smart Irrigation Control Panel</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <!-- Farm Overview Cards -->
            <?php foreach ($farmSettings as $farmId => $settings): ?>
            <div class="bg-white p-8 rounded-lg shadow-md" data-aos="fade-right">
                <h3 class="text-2xl font-bold mb-4">Farm <?php echo $farmId; ?> Overview</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600">Location</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($settings['farm_location']); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Crop</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($settings['crop']); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Land Area</p>
                            <p class="font-semibold"><?php echo $settings['land_area']; ?> acres</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Soil Type</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($settings['soil_type']); ?></p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-gray-600">Automation Mode</p>
                        <span class="px-3 py-1 rounded-full text-sm 
                            <?php echo $settings['automation_mode'] === 'full' ? 'bg-green-100 text-green-800' : 
                                ($settings['automation_mode'] === 'semi' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800'); ?>">
                            <?php echo ucfirst($settings['automation_mode']); ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-md mb-12">
            <h3 class="text-2xl font-bold mb-6">Automation System</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($farmSettings as $farmId => $settings): ?>
                <div class="border rounded-lg p-6" data-aos="fade-up">
                    <h4 class="text-xl font-semibold mb-4">Farm <?php echo $farmId; ?> Controls</h4>
                    
                    <div class="space-y-4">
                        <!-- System Status -->
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">System Status</span>
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full <?php echo $settings['automation_mode'] === 'full' ? 'bg-green-500' : 'bg-gray-300'; ?> mr-2"></div>
                                <span><?php echo $settings['automation_mode'] === 'full' ? 'Active' : 'Standby'; ?></span>
                            </div>
                        </div>

                        <!-- Motor Control -->
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Motor Control</span>
                            <div class="flex space-x-2">
                                <button class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition">ON</button>
                                <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">OFF</button>
                            </div>
                        </div>

                        <!-- Irrigation Status -->
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <h5 class="font-medium mb-2">Irrigation Status</h5>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Current Mode</span>
                                    <span class="px-2 py-1 rounded-full text-sm <?php 
                                        echo $settings['automation_mode'] === 'full' ? 'bg-green-100 text-green-800' : 
                                            ($settings['automation_mode'] === 'semi' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800'); 
                                    ?>">
                                        <?php echo ucfirst($settings['automation_mode']); ?>
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Duration</span>
                                    <span class="font-medium"><?php echo $settings['irrigation_duration']; ?> minutes</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Time Slot</span>
                                    <span class="font-medium"><?php echo ucwords(str_replace('_', ' ', $settings['irrigation_time_slot'])); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <h5 class="font-medium mb-2">Quick Actions</h5>
                            <div class="flex flex-wrap gap-2">
                                <button class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-sm">Manual Override</button>
                                <button class="px-3 py-1 bg-yellow-600 text-white rounded hover:bg-yellow-700 transition text-sm">Schedule Change</button>
                                <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition text-sm">Emergency Stop</button>
                            </div>
                        </div>

                        <!-- Next Irrigation -->
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <h5 class="font-medium mb-2">Next Irrigation</h5>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Scheduled Time</span>
                                <span class="font-medium text-green-600">
                                    <?php
                                    $today = new DateTime();
                                    $nextIrrigation = new DateTime();
                                    $timeSlot = $settings['irrigation_time_slot'];
                                    
                                    switch($timeSlot) {
                                        case 'early_morning': $nextIrrigation->setTime(5, 0); break;
                                        case 'morning': $nextIrrigation->setTime(7, 0); break;
                                        case 'late_morning': $nextIrrigation->setTime(9, 0); break;
                                        case 'evening': $nextIrrigation->setTime(16, 0); break;
                                        case 'late_evening': $nextIrrigation->setTime(18, 0); break;
                                        case 'night': $nextIrrigation->setTime(20, 0); break;
                                    }
                                    
                                    $currentDay = strtolower($today->format('l'));
                                    $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                                    $currentDayIndex = array_search($currentDay, $days);
                                    
                                    $nextDayIndex = $currentDayIndex;
                                    $daysToAdd = 0;
                                    
                                    do {
                                        $nextDayIndex = ($nextDayIndex + 1) % 7;
                                        $daysToAdd++;
                                    } while (!in_array($days[$nextDayIndex], json_decode($settings['irrigation_days'], true)) && $daysToAdd < 7);
                                    
                                    $nextIrrigation->modify("+$daysToAdd days");
                                    echo $nextIrrigation->format('g:i A');
                                    ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <!-- Irrigation Schedule Cards -->
            <?php foreach ($farmSettings as $farmId => $settings): 
                $irrigationDays = json_decode($settings['irrigation_days'], true);
            ?>
            <div class="bg-white p-8 rounded-lg shadow-md" data-aos="fade-right">
                <h3 class="text-2xl font-bold mb-4">Farm <?php echo $farmId; ?> Schedule</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600">Time Slot</p>
                            <p class="font-semibold"><?php echo ucwords(str_replace('_', ' ', $settings['irrigation_time_slot'])); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Duration</p>
                            <p class="font-semibold"><?php echo $settings['irrigation_duration']; ?> minutes</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-600">Selected Days</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <?php 
                            $daysDisplay = array_map(function($day) {
                                return ucfirst($day);
                            }, $irrigationDays);
                            foreach ($daysDisplay as $day): ?>
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm"><?php echo $day; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-600">Next Irrigation</p>
                        <p class="font-semibold text-green-600">
                            <?php
                            $today = new DateTime();
                            $nextIrrigation = new DateTime();
                            $timeSlot = $settings['irrigation_time_slot'];
                            
                            switch($timeSlot) {
                                case 'early_morning': $nextIrrigation->setTime(5, 0); break;
                                case 'morning': $nextIrrigation->setTime(7, 0); break;
                                case 'late_morning': $nextIrrigation->setTime(9, 0); break;
                                case 'evening': $nextIrrigation->setTime(16, 0); break;
                                case 'late_evening': $nextIrrigation->setTime(18, 0); break;
                                case 'night': $nextIrrigation->setTime(20, 0); break;
                            }
                            
                            $currentDay = strtolower($today->format('l'));
                            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            $currentDayIndex = array_search($currentDay, $days);
                            
                            $nextDayIndex = $currentDayIndex;
                            $daysToAdd = 0;
                            
                            do {
                                $nextDayIndex = ($nextDayIndex + 1) % 7;
                                $daysToAdd++;
                            } while (!in_array($days[$nextDayIndex], $irrigationDays) && $daysToAdd < 7);
                            
                            $nextIrrigation->modify("+$daysToAdd days");
                            echo $nextIrrigation->format('l, F j, Y \a\t g:i A');
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12" data-aos="fade-up">Smart Irrigation System Overview</h2>

        <div class="bg-white p-8 rounded-lg shadow-md mb-12" data-aos="fade-right">
            <h3 class="text-2xl font-bold mb-4">Components Overview</h3>
            <ul>
                <?php
                $components = [
                    "NodeMCU ESP8266" => "Acts as the central controller and communicates with sensors and actuators.",
                    "12V Servo Motor" => "Used for controlling valves or gates.",
                    "12V DC Motor" => "Powers pumps for water distribution.",
                    "12V Stepper Motor" => "Provides precise control for rotating components.",
                    "5V Moisture Sensor" => "Measures soil moisture levels.",
                    "5V Ultrasonic Buzzer" => "Alerts for specific conditions.",
                    "Relay Modules" => "Control high voltage devices with low voltage signals.",
                    "Power Supply" => "12V DC and 5V sources for powering components."
                ];
                foreach ($components as $component => $description) {
                    echo "<li class='mb-2'><b>$component:</b> $description</li>";
                }
                ?>
            </ul>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-md mb-12" data-aos="fade-right">
            <h3 class="text-2xl font-bold mb-4">System Design</h3>
            <ul>
                <?php
                $system_design = [
                    "Power Management" => "Use a 12V DC power source for motors and relays. Use a 5V source for the NodeMCU, sensors, and buzzers. Ensure proper voltage regulation to avoid damage to components.",
                    "Sensor Integration" => "Connect moisture sensors to the NodeMCU to monitor soil moisture. Use the data to determine when to activate the irrigation system.",
                    "Actuator Control" => "Use relay modules to control the servo, DC, and stepper motors. Servo motors can open/close valves based on moisture readings. DC motors can pump water when needed. Stepper motors can adjust the position of irrigation equipment.",
                    "Communication and Control" => "Program the NodeMCU to read sensor data and control actuators. Implement Wi-Fi connectivity for remote monitoring and control. Use a web interface or mobile app to manage the system.",
                    "Alert System" => "Use ultrasonic buzzers to alert for low water levels or system faults."
                ];
                foreach ($system_design as $design => $description) {
                    echo "<li class='mb-2'><b>$design:</b> $description</li>";
                }
                ?>
            </ul>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-md mb-12" data-aos="fade-right">
            <h3 class="text-2xl font-bold mb-4">Future Planning</h3>
            <ul>
                <?php
                $future_planning = [
                    "Scalability" => "Design the system to easily add more sensors and actuators.",
                    "Data Logging" => "Implement data logging for analysis and optimization.",
                    "AI Integration" => "Use machine learning to predict irrigation needs based on weather forecasts and historical data.",
                    "Energy Efficiency" => "Optimize the system to minimize power consumption."
                ];
                foreach ($future_planning as $plan => $description) {
                    echo "<li class='mb-2'><b>$plan:</b> $description</li>";
                }
                ?>
            </ul>
        </div>

        <div class="text-center">
            <button id="editSettingsBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mt-4">Edit Farm Settings</button>
        </div>
    </div>
</div>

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
                        <li><a href="government_policies.php" class="text-gray-400 hover:text-white">Government Policies</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Email: itsayus0212@gmail.com</li>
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

<script src="smart_irrigation.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle Go to Control Panel button
    const goToControlPanelBtn = document.getElementById('goToControlPanel');
    const farmSettingsSection = document.getElementById('farmSettingsSection');
    const controlPanelSection = document.getElementById('controlPanelSection');
    const editSettingsBtn = document.getElementById('editSettingsBtn');

    // Handle Go to Control Panel button
    if (goToControlPanelBtn && farmSettingsSection && controlPanelSection) {
        goToControlPanelBtn.addEventListener('click', function() {
            farmSettingsSection.classList.add('hidden');
            controlPanelSection.classList.remove('hidden');
        });
    }

    // Handle Edit Farm Settings button
    if (editSettingsBtn && farmSettingsSection && controlPanelSection) {
        editSettingsBtn.addEventListener('click', function() {
            controlPanelSection.classList.add('hidden');
            farmSettingsSection.classList.remove('hidden');
        });
    }

    // Profile Dropdown Handling
    const profileDropdownButton = document.getElementById('profile-dropdown-button');
    const profileDropdown = document.getElementById('profile-dropdown');
    const mobileProfileDropdownButton = document.getElementById('mobile-profile-dropdown-button');
    const mobileProfileDropdown = document.getElementById('mobile-profile-dropdown');

    if (profileDropdownButton && profileDropdown) {
        profileDropdownButton.addEventListener('click', function() {
            profileDropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!profileDropdownButton.contains(event.target) && !profileDropdown.contains(event.target)) {
                profileDropdown.classList.add('hidden');
            }
        });
    }

    if (mobileProfileDropdownButton && mobileProfileDropdown) {
        mobileProfileDropdownButton.addEventListener('click', function() {
            mobileProfileDropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!mobileProfileDropdownButton.contains(event.target) && !mobileProfileDropdown.contains(event.target)) {
                mobileProfileDropdown.classList.add('hidden');
            }
        });
    }

    // Mobile Menu Handling
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Repopulate form data if validation failed
    <?php if (isset($_SESSION['form_result']) && !empty($_SESSION['form_result']['errors'])): ?>
        const formData = <?php echo json_encode($_SESSION['form_result']['form_data']); ?>;
        
        // Repopulate all form fields
        Object.keys(formData).forEach(key => {
            const element = document.getElementById(key);
            if (element) {
                if (element.type === 'checkbox') {
                    // Handle checkboxes (irrigation days)
                    const checkboxes = document.querySelectorAll(`input[name="${key}[]"]`);
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = formData[key].includes(checkbox.value);
                    });
                } else {
                    element.value = formData[key];
                }
            }
        });
    <?php endif; ?>
});
</script>
</body>
</html>