<?php
require_once 'session_handler.php';
requireLogin();

// Initialize variables
$errors = [];
$success = false;

// Function to sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate farm ID
    if (empty($_POST["farmId"])) {
        $errors[] = "Farm selection is required";
    } else {
        $farmId = sanitizeInput($_POST["farmId"]);
        if (!in_array($farmId, ['1', '2'])) {
            $errors[] = "Invalid farm selection";
        }
    }

    // Validate farm location
    if (empty($_POST["farmLocation"])) {
        $errors[] = "Farm location is required";
    } else {
        $farmLocation = sanitizeInput($_POST["farmLocation"]);
        if (strlen($farmLocation) < 3 || strlen($farmLocation) > 100) {
            $errors[] = "Farm location must be between 3 and 100 characters";
        }
    }

    // Validate crop
    if (empty($_POST["crop"])) {
        $errors[] = "Crop selection is required";
    } else {
        $crop = sanitizeInput($_POST["crop"]);
        $validCrops = ['wheat', 'rice', 'sugarcane', 'mustard', 'pulses', 'maize'];
        if (!in_array($crop, $validCrops)) {
            $errors[] = "Invalid crop selection";
        }
    }

    // Validate motor capacity
    if (empty($_POST["motorCapacity"])) {
        $errors[] = "Motor capacity is required";
    } else {
        $motorCapacity = floatval(sanitizeInput($_POST["motorCapacity"]));
        if ($motorCapacity <= 0 || $motorCapacity > 100) {
            $errors[] = "Motor capacity must be between 0.1 and 100 kW";
        }
    }

    // Validate land area
    if (empty($_POST["landArea"])) {
        $errors[] = "Land area is required";
    } else {
        $landArea = floatval(sanitizeInput($_POST["landArea"]));
        if ($landArea <= 0 || $landArea > 1000) {
            $errors[] = "Land area must be between 0.1 and 1000 acres";
        }
    }

    // Validate soil type
    if (empty($_POST["soilType"])) {
        $errors[] = "Soil type is required";
    } else {
        $soilType = sanitizeInput($_POST["soilType"]);
        $validSoilTypes = ['clay', 'sandy', 'loamy', 'silt'];
        if (!in_array($soilType, $validSoilTypes)) {
            $errors[] = "Invalid soil type selection";
        }
    }

    // Validate automation mode
    if (empty($_POST["automationMode"])) {
        $errors[] = "Automation mode is required";
    } else {
        $automationMode = sanitizeInput($_POST["automationMode"]);
        $validModes = ['full', 'semi', 'manual'];
        if (!in_array($automationMode, $validModes)) {
            $errors[] = "Invalid automation mode selection";
        }
    }

    // Validate irrigation time slot
    if (empty($_POST["irrigationTimeSlot"])) {
        $errors[] = "Irrigation time slot is required";
    } else {
        $timeSlot = sanitizeInput($_POST["irrigationTimeSlot"]);
        $validTimeSlots = ['early_morning', 'morning', 'late_morning', 'evening', 'late_evening', 'night'];
        if (!in_array($timeSlot, $validTimeSlots)) {
            $errors[] = "Invalid irrigation time slot selection";
        }
    }

    // Validate irrigation duration
    if (empty($_POST["irrigationDuration"])) {
        $errors[] = "Irrigation duration is required";
    } else {
        $duration = intval(sanitizeInput($_POST["irrigationDuration"]));
        $validDurations = [15, 30, 45, 60, 90, 120];
        if (!in_array($duration, $validDurations)) {
            $errors[] = "Invalid irrigation duration selection";
        }
    }

    // Validate irrigation days
    if (empty($_POST["irrigationDays"])) {
        $errors[] = "At least one irrigation day must be selected";
    } else {
        $irrigationDays = $_POST["irrigationDays"];
        if (!is_array($irrigationDays) || count($irrigationDays) === 0) {
            $errors[] = "At least one irrigation day must be selected";
        } else {
            $validDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
            foreach ($irrigationDays as $day) {
                if (!in_array($day, $validDays)) {
                    $errors[] = "Invalid irrigation day selection";
                    break;
                }
            }
        }
    }

    // Validate crop sowing date
    if (empty($_POST["cropSowingDate"])) {
        $errors[] = "Crop sowing date is required";
    } else {
        $sowingDate = sanitizeInput($_POST["cropSowingDate"]);
        $date = DateTime::createFromFormat('Y-m-d', $sowingDate);
        if (!$date || $date->format('Y-m-d') !== $sowingDate) {
            $errors[] = "Invalid crop sowing date";
        } else {
            // Check if date is not in the future
            $today = new DateTime();
            if ($date > $today) {
                $errors[] = "Crop sowing date cannot be in the future";
            }
        }
    }

    // If no errors, proceed with database update
    if (empty($errors)) {
        try {
            // Convert irrigation days array to JSON string
            $irrigationDaysJson = json_encode($irrigationDays);

            // Check if farm settings exist for this user and farm
            $checkStmt = $conn->prepare("SELECT id FROM farm_settings WHERE farm_id = ? AND user_id = ?");
            $checkStmt->bind_param("ii", $farmId, $_SESSION['user_id']);
            $checkStmt->execute();
            $result = $checkStmt->get_result();
            
            if ($result->num_rows > 0) {
                // Update existing settings
                $stmt = $conn->prepare("UPDATE farm_settings SET 
                    farm_location = ?,
                    crop = ?,
                    motor_capacity = ?,
                    land_area = ?,
                    soil_type = ?,
                    automation_mode = ?,
                    irrigation_time_slot = ?,
                    irrigation_duration = ?,
                    irrigation_days = ?,
                    crop_sowing_date = ?,
                    updated_at = NOW()
                    WHERE farm_id = ? AND user_id = ?");
            } else {
                // Insert new settings
                $stmt = $conn->prepare("INSERT INTO farm_settings (
                    farm_location, crop, motor_capacity, land_area, soil_type,
                    automation_mode, irrigation_time_slot, irrigation_duration,
                    irrigation_days, crop_sowing_date, farm_id, user_id, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
            }

            // Bind parameters
            if ($result->num_rows > 0) {
                $stmt->bind_param("ssddssssssii", 
                    $farmLocation,
                    $crop,
                    $motorCapacity,
                    $landArea,
                    $soilType,
                    $automationMode,
                    $timeSlot,
                    $duration,
                    $irrigationDaysJson,
                    $sowingDate,
                    $farmId,
                    $_SESSION['user_id']
                );
            } else {
                $stmt->bind_param("ssddssssssii", 
                    $farmLocation,
                    $crop,
                    $motorCapacity,
                    $landArea,
                    $soilType,
                    $automationMode,
                    $timeSlot,
                    $duration,
                    $irrigationDaysJson,
                    $sowingDate,
                    $farmId,
                    $_SESSION['user_id']
                );
            }

            // Execute the statement
            if ($stmt->execute()) {
                $success = true;
                
                // Log the action in admin_logs table
                $action = $result->num_rows > 0 ? "Updated farm settings" : "Created new farm settings";
                $logStmt = $conn->prepare("INSERT INTO admin_logs (user_id, action, details, created_at) VALUES (?, ?, ?, NOW())");
                $logDetails = json_encode([
                    'farm_id' => $farmId,
                    'farm_location' => $farmLocation,
                    'crop' => $crop,
                    'motor_capacity' => $motorCapacity,
                    'land_area' => $landArea,
                    'soil_type' => $soilType,
                    'automation_mode' => $automationMode,
                    'irrigation_time_slot' => $timeSlot,
                    'irrigation_duration' => $duration,
                    'irrigation_days' => $irrigationDays,
                    'crop_sowing_date' => $sowingDate
                ]);
                $logStmt->bind_param("iss", $_SESSION['user_id'], $action, $logDetails);
                $logStmt->execute();
                $logStmt->close();
            } else {
                error_log("Database error: " . $stmt->error);
                $errors[] = "Failed to update farm settings. Please try again.";
            }

            $stmt->close();
            $checkStmt->close();
        } catch (Exception $e) {
            error_log("Exception in update_farm_settings.php: " . $e->getMessage());
            $errors[] = "An error occurred while updating farm settings: " . $e->getMessage();
        }
    }

    // Store the result in session for display on the smart_irrigation.php page
    $_SESSION['form_result'] = [
        'success' => $success,
        'errors' => $errors,
        'form_data' => $_POST // Store form data to repopulate the form
    ];

    // Redirect back to the form page
    header("Location: smart_irrigation.php");
    exit();
}
?> 