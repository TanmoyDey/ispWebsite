<?php
/**
 * AI Chat API Endpoint for Baizid Online (BOL)
 * Handles chat messages and communicates with AI API
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Rate limiting: 10 requests per minute per IP
function rateLimit() {
    $ip = $_SERVER['REMOTE_ADDR'];
    $rateFile = sys_get_temp_dir() . '/bol_chat_rate_' . md5($ip);
    
    if (file_exists($rateFile)) {
        $data = json_decode(file_get_contents($rateFile), true);
        $currentTime = time();
        
        // Remove old requests (older than 1 minute)
        $data = array_filter($data, function($timestamp) use ($currentTime) {
            return ($currentTime - $timestamp) < 60;
        });
        
        if (count($data) >= 10) {
            http_response_code(429);
            echo json_encode(['success' => false, 'error' => 'Too many requests. Please try again later.']);
            exit;
        }
    } else {
        $data = [];
    }
    
    $data[] = time();
    file_put_contents($rateFile, json_encode($data));
}

// Input validation and sanitization
function sanitizeInput($data) {
    if (empty($data) || !is_string($data)) {
        return null;
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    
    // Reasonable length limit
    if (strlen($data) > 1000) {
        return null;
    }
    
    return $data;
}

// Call AI API or use mock responses
function callAIAPI($message) {
    require_once 'config.php';
    
    // Mock responses for testing when API is not configured
    $mockResponses = [
        'প্যাকেজ' => 'আমরা বিভিন্ন স্পিডের আনলিমিটেড ইন্টারনেট প্যাকেজ অফার করি। আপনার এলাকার জন্য উপযুক্ত প্যাকেজ জানতে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
        'দাম' => 'প্যাকেজের দাম আপনার এলাকা এবং স্পিড অনুযায়ী ভিন্ন হয়। সঠিক তথ্যের জন্য আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
        'স্পিড' => 'আমরা 10Mbps থেকে 100Mbps পর্যন্ত বিভিন্ন স্পিডে ইন্টারনেট সার্ভিস দিচ্ছি। আপনার এলাকায় কোন স্পিড পাওয়া যাবে জানতে সাপোর্টে যোগাযোগ করুন।',
        'বিল' => 'আমাদের বিলিং সিস্টেম মাসিক। বিল মাসের শুরুতে জেনারেট হয় এবং নির্দিষ্ট তারিখের মধ্যে পরিশোধ করতে হয়।',
        'সাপোর্ট' => 'আমাদের সাপোর্ট টিম ২৪/৭ আপনার সেবায় প্রস্তুত। সমস্যার জন্য আপনার লোকেশন এবং রেজিস্টার্ড ফোন নম্বর দিন।',
        'connection' => 'সংযোগ সমস্যার জন্য আপনার এলাকা এবং রেজিস্টার্ড ফোন নম্বর জানান, আমরা দ্রুত সমাধান করব।',
        'onu' => 'ONU বায়েজিদ অনলাইনের সম্পত্তি। সার্ভিস বন্ধ করলে অবস্থা ভালো রেখে ফেরত দিতে হবে। ক্ষতির ক্ষেত্রে চার্জ প্রযোজ্য।',
        'hello' => 'Hello! I am the AI support assistant for Baizid Online (BOL). How can I help you with your internet service today?',
        'hi' => 'Hi! Welcome to Baizid Online (BOL) support. I\'m here to help with your internet service queries.',
        'speed' => 'We offer various speed packages from 10Mbps to 100Mbps. Please contact support for availability in your area.',
        'package' => 'We offer unlimited internet packages without FUP. Prices and speeds vary by area. Contact support for details.',
        'bill' => 'Our billing cycle is monthly. Bills must be paid within the due date to avoid service suspension.',
        'support' => 'Our support team is available 24/7. For connection issues, please provide your location and registered phone number.'
    ];
    
    // Check for keywords in the message
    $messageLower = strtolower($message);
    foreach ($mockResponses as $keyword => $response) {
        if (strpos($messageLower, $keyword) !== false) {
            return $response;
        }
    }
    
    // If no keyword matches, provide a default response
    if (strpos($messageLower, 'বায়েজিদ') !== false || strpos($messageLower, 'bol') !== false || strpos($messageLower, 'internet') !== false || strpos($messageLower, 'connection') !== false) {
        return 'বায়েজিদ অনলাইনের সাথে থাকার জন্য ধন্যবাদ। আপনার নির্দিষ্ট প্রশ্নের জন্য দয়া করে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন অথবা আপনার প্রশ্ন আরও স্পষ্ট করুন।';
    }
    
    // For non-ISP related questions
    return 'আমি শুধুমাত্র ISP-সম্পর্কিত প্রশ্নের উত্তর দিতে পারি। বায়েজিদ অনলাইনের ইন্টারনেট সার্ভিস সম্পর্কে জানতে চান?';
}

// Log chat for analytics (optional)
function logChat($userMessage, $botResponse) {
    $logFile = 'chat_logs.txt';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'];
    $logEntry = "[$timestamp] IP: $ip | User: $userMessage | Bot: $botResponse\n";
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

// Main execution
try {
    // Only allow POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'error' => 'Method not allowed']);
        exit;
    }

    // Get and decode JSON input
    $jsonInput = file_get_contents('php://input');
    $data = json_decode($jsonInput, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid JSON']);
        exit;
    }

    // Validate and sanitize input
    $userMessage = sanitizeInput($data['message'] ?? '');
    
    if ($userMessage === null) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid message format']);
        exit;
    }

    // Apply rate limiting
    rateLimit();

    // Get AI response
    $botResponse = callAIAPI($userMessage);
    
    if ($botResponse === null) {
        // Fallback response if AI API fails
        $botResponse = 'দুঃখিত, বর্তমানে আমি আপনার প্রশ্নের উত্তর দিতে পারছি না। অনুগ্রহ করে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।';
    }

    // Log the chat (for analytics)
    logChat($userMessage, $botResponse);

    // Return success response
    echo json_encode([
        'success' => true,
        'reply' => $botResponse,
        'timestamp' => date('Y-m-d H:i:s')
    ]);

} catch (Exception $e) {
    error_log("Chat API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Internal server error']);
}
?>