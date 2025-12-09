<?php
header('Content-Type: application/json');

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Security headers
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");

// CORS headers (adjust for production)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

// Sanitize input function
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Validate and sanitize inputs
$errors = [];
$formData = [];

// Required fields
$requiredFields = ['fullName', 'email', 'dob'];
foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        $errors[] = ucfirst($field) . " is required.";
    }
}

// Process form data
$formData['fullName'] = isset($_POST['fullName']) ? sanitizeInput($_POST['fullName']) : '';
$formData['email'] = isset($_POST['email']) ? sanitizeInput($_POST['email']) : '';
$formData['phone'] = isset($_POST['phone']) ? sanitizeInput($_POST['phone']) : '';
$formData['dob'] = isset($_POST['dob']) ? sanitizeInput($_POST['dob']) : '';
$formData['gender'] = isset($_POST['gender']) ? sanitizeInput($_POST['gender']) : '';
$formData['address'] = isset($_POST['address']) ? sanitizeInput($_POST['address']) : '';
$formData['city'] = isset($_POST['city']) ? sanitizeInput($_POST['city']) : '';
$formData['state'] = isset($_POST['state']) ? sanitizeInput($_POST['state']) : '';
$formData['zipcode'] = isset($_POST['zipcode']) ? sanitizeInput($_POST['zipcode']) : '';
$formData['country'] = isset($_POST['country']) ? sanitizeInput($_POST['country']) : '';
$formData['education'] = isset($_POST['education']) ? sanitizeInput($_POST['education']) : '';
$formData['comments'] = isset($_POST['comments']) ? sanitizeInput($_POST['comments']) : '';

// Process interests (checkboxes)
$formData['interests'] = [];
if (isset($_POST['interests']) && is_array($_POST['interests'])) {
    foreach ($_POST['interests'] as $interest) {
        $formData['interests'][] = sanitizeInput($interest);
    }
}

// Validate email
if (!empty($formData['email']) && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}

// Validate date
if (!empty($formData['dob'])) {
    $dobDate = DateTime::createFromFormat('Y-m-d', $formData['dob']);
    if (!$dobDate || $dobDate->format('Y-m-d') !== $formData['dob']) {
        $errors[] = "Invalid date format.";
    }
}

// If there are errors, return them
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors)
    ]);
    exit;
}

// Format date for display
$dobFormatted = '';
if (!empty($formData['dob'])) {
    $date = new DateTime($formData['dob']);
    $dobFormatted = $date->format('F j, Y');
}

// Format interests for display
$interestsFormatted = !empty($formData['interests']) ? 
    implode(', ', $formData['interests']) : 'None selected';

// Create HTML response
$htmlResponse = "
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Registration Confirmation</title>
    <link rel='stylesheet' href='style.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
    <style>
        .confirmation-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .confirmation-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .confirmation-icon {
            font-size: 80px;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .confirmation-title {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .user-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .info-section {
            margin-bottom: 25px;
        }
        
        .info-section h3 {
            color: #4a6491;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eaeaea;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-value {
            color: #333;
            padding-left: 26px;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }
        
        .btn-print {
            background: #4a6491;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .btn-print:hover {
            background: #2c3e50;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-back:hover {
            background: #545b62;
            transform: translateY(-2px);
        }
        
        @media print {
            .action-buttons {
                display: none;
            }
            
            body {
                background: white !important;
            }
            
            .confirmation-container {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 20px !important;
            }
        }
    </style>
</head>
<body style='background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); padding: 20px;'>
    <div class='confirmation-container'>
        <div class='confirmation-header'>
            <div class='confirmation-icon'>
                <i class='fas fa-check-circle'></i>
            </div>
            <h1 class='confirmation-title'>Registration Successful!</h1>
            <p>Thank you for registering. Here's your information:</p>
        </div>
        
        <div class='user-info'>
            <div class='info-section'>
                <h3><i class='fas fa-user-circle'></i> Personal Information</h3>
                <div class='info-grid'>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-user'></i> Full Name</div>
                        <div class='info-value'>{$formData['fullName']}</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-envelope'></i> Email Address</div>
                        <div class='info-value'>{$formData['email']}</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-phone'></i> Phone Number</div>
                        <div class='info-value'>" . ($formData['phone'] ?: 'Not provided') . "</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-birthday-cake'></i> Date of Birth</div>
                        <div class='info-value'>{$dobFormatted}</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-venus-mars'></i> Gender</div>
                        <div class='info-value'>" . ($formData['gender'] ? ucfirst($formData['gender']) : 'Not specified') . "</div>
                    </div>
                </div>
            </div>
            
            <div class='info-section'>
                <h3><i class='fas fa-address-card'></i> Address Information</h3>
                <div class='info-grid'>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-home'></i> Address</div>
                        <div class='info-value'>" . ($formData['address'] ?: 'Not provided') . "</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-city'></i> City</div>
                        <div class='info-value'>" . ($formData['city'] ?: 'Not provided') . "</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-map-marker-alt'></i> State/Province</div>
                        <div class='info-value'>" . ($formData['state'] ?: 'Not provided') . "</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-mail-bulk'></i> ZIP/Postal Code</div>
                        <div class='info-value'>" . ($formData['zipcode'] ?: 'Not provided') . "</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-globe'></i> Country</div>
                        <div class='info-value'>" . ($formData['country'] ? ucfirst($formData['country']) : 'Not specified') . "</div>
                    </div>
                </div>
            </div>
            
            <div class='info-section'>
                <h3><i class='fas fa-graduation-cap'></i> Education & Preferences</h3>
                <div class='info-grid'>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-university'></i> Education Level</div>
                        <div class='info-value'>" . ($formData['education'] ? ucfirst($formData['education']) : 'Not specified') . "</div>
                    </div>
                    <div class='info-item'>
                        <div class='info-label'><i class='fas fa-heart'></i> Interests</div>
                        <div class='info-value'>{$interestsFormatted}</div>
                    </div>
                    <div class='info-item' style='grid-column: span 2;'>
                        <div class='info-label'><i class='fas fa-comment'></i> Comments</div>
                        <div class='info-value'>" . ($formData['comments'] ?: 'No comments provided') . "</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class='action-buttons'>
            <button onclick='window.print()' class='btn-print'>
                <i class='fas fa-print'></i> Print Confirmation
            </button>
            <a href='index.html' class='btn-back'>
                <i class='fas fa-arrow-left'></i> Back to Registration
            </a>
        </div>
    </div>
    
    <script>
        // Add animation
        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.info-item');
            items.forEach((item, index) => {
                item.style.animation = `fadeInUp 0.5s ease ${index * 0.1}s both`;
            });
            
            // Add CSS animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fadeInUp {
                    from {
                        opacity: 0;
                        transform: translateY(20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>
";

// For AJAX response, return JSON
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    // This is an AJAX request
    echo json_encode([
        'success' => true,
        'message' => 'Registration submitted successfully!',
        'html' => $htmlResponse
    ]);
} else {
    // This is a direct POST request
    echo $htmlResponse;
}

// Optional: Save to file or database (uncomment if needed)
/*
$filename = 'registrations/' . date('Y-m-d') . '_' . uniqid() . '.json';
if (!is_dir('registrations')) {
    mkdir('registrations', 0755, true);
}
file_put_contents($filename, json_encode($formData, JSON_PRETTY_PRINT));
*/
?>