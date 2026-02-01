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

// শুধুমাত্র বায়েজিদ অনলাইন / ISP সম্পর্কিত বা গ্রিটিং/আত্মপরিচয় থাকলে true
function isMessageRelatedToBOL($message) {
    $keywords = [
        'প্যাকেজ', 'দাম', 'স্পিড', 'বিল', 'সাপোর্ট', 'সংযোগ', 'ইন্টারনেট', 'বায়েজিদ', 'নেট', 'লাইন', 'কানেকশন', 'বিলিং', 'পেমেন্ট',
        'package', 'price', 'bill', 'speed', 'support', 'connection', 'internet', 'bol', 'onu', 'payment', 'net', 'line',
        'mbps', 'ফাইবার', 'fiber', 'রাউটার', 'router', 'সার্ভিস', 'service', 'কভারেজ', 'coverage', 'এলাকা', 'area',
        'hi', 'hello', 'হাই', 'হ্যালো', 'আসসালামু', 'নাম', 'name', 'কে', 'কোথায়', 'কোথায়', 'এরিয়া', 'এরিয়া', 'কোভারেজ'
    ];
    $msg = mb_strtolower($message, 'UTF-8');
    foreach ($keywords as $kw) {
        if (mb_strpos($msg, $kw) !== false) {
            return true;
        }
    }
    return false;
}

// অফ-টপিক প্রশ্ন অ্যাডমিনের কাছে সেভ করা
function forwardToAdmin($userMessage) {
    try {
        require_once __DIR__ . '/../config.php';
        if (empty($pdo)) return;
        $stmt = $pdo->prepare("INSERT INTO ai_forwarded_queries (message, ip_address) VALUES (?, ?)");
        $stmt->execute([$userMessage, $_SERVER['REMOTE_ADDR'] ?? null]);
    } catch (Exception $e) {
        error_log("AI forward to admin failed: " . $e->getMessage());
    }
}

// অ্যাডমিনের ট্রেনিং ডেটা AI মডেলের কনটেক্সট হিসেবে লোড (অটোমেটিক যোগ হবে)
function getTrainingContextForAI() {
    try {
        require_once __DIR__ . '/../config.php';
        if (empty($pdo)) return '';
        $rows = $pdo->query("SELECT keywords, response FROM ai_chat_training WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
        if (empty($rows)) return '';
        $lines = ["বায়েজিদ অনলাইন (BOL) সাপোর্টের জানা প্রশ্ন-উত্তর (Admin Training):"];
        foreach ($rows as $i => $row) {
            $kw = trim($row['keywords']);
            $ans = trim($row['response']);
            if ($kw !== '' && $ans !== '') {
                $lines[] = ($i + 1) . ". কীওয়ার্ড: " . $kw . " → উত্তর: " . $ans;
            }
        }
        return implode("\n", $lines);
    } catch (Exception $e) {
        return '';
    }
}

// বাহ্যিক AI API কল – অ্যাডমিনের ট্রেনিং অটোমেটিক কনটেক্সটে যায়
function callExternalAI($userMessage) {
    require_once __DIR__ . '/config.php';
    if (!defined('AI_API_KEY') || !defined('AI_API_URL') || !defined('AI_MODEL')) return null;
    $key = AI_API_KEY;
    if (empty($key) || strpos($key, '1234567890') !== false || strpos($key, 'আপনার-আসল') !== false) return null; // প্লেসহোল্ডার কী দিয়ে API কল করবেন না
    $trainingContext = getTrainingContextForAI();
    $systemContent = "You are the AI support assistant for Baizid Online (BOL), an ISP in Bangladesh. Answer only in Bengali or English based on user language. Keep replies short and helpful (2-4 sentences). Use ONLY the following knowledge for BOL-related questions. If the user question is not covered below, say to contact BOL support.\n\n" . $trainingContext;
    $payload = [
        'model' => AI_MODEL,
        'messages' => [
            ['role' => 'system', 'content' => $systemContent],
            ['role' => 'user', 'content' => $userMessage]
        ],
        'max_tokens' => 300,
        'temperature' => 0.5
    ];
    $ch = curl_init(AI_API_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $key],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 25
    ]);
    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err || $response === false) return null;
    $data = json_decode($response, true);
    $reply = $data['choices'][0]['message']['content'] ?? null;
    return is_string($reply) ? trim($reply) : null;
}

// অ্যাডমিনের ট্রেনিং (DB) থেকে ম্যাচ করা – থাকলে সেই উত্তর ফেরত
function getTrainingResponse($message) {
    $messageLower = mb_strtolower($message, 'UTF-8');
    try {
        require_once __DIR__ . '/../config.php';
        if (empty($pdo)) return null;
        $rows = $pdo->query("SELECT keywords, response FROM ai_chat_training WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $keywords = array_map('trim', explode(',', $row['keywords']));
            foreach ($keywords as $kw) {
                if ($kw !== '' && mb_strpos($messageLower, mb_strtolower($kw, 'UTF-8')) !== false) {
                    return $row['response'];
                }
            }
        }
    } catch (Exception $e) {
        // টেবিল না থাকলে নিঃশব্দে উপেক্ষা
    }
    return null;
}

// Call AI API or use mock responses (শুধু BOL-সম্পর্কিত উত্তর)
function callAIAPI($message) {
    require_once __DIR__ . '/config.php';
    
    $messageLower = mb_strtolower($message, 'UTF-8');
    
    // ১) অ্যাডমিন ট্রেনিং – DB থেকে কীওয়ার্ড ম্যাচ হলে সেটাই দেবে
    $trainingReply = getTrainingResponse($message);
    if ($trainingReply !== null && $trainingReply !== '') {
        return $trainingReply;
    }
    
    // ২) গ্রিটিং ও আত্মপরিচয়
    $greetingResponses = [
        'hi' => 'Hi! Welcome to Baizid Online (BOL) support. I\'m here to help with your internet service queries.',
        'hello' => 'Hello! I am the AI support assistant for Baizid Online (BOL). How can I help you with your internet service today?',
        'হাই' => 'হাই! বায়েজিদ অনলাইন (BOL) সাপোর্টে স্বাগতম। প্যাকেজ, বিল, স্পিড বা সাপোর্ট নিয়ে জিজ্ঞাসা করুন।',
        'আসসালামু' => 'ওয়ালাইকুম আসসালাম। আমি বায়েজিদ অনলাইনের AI সাপোর্ট। প্যাকেজ, বিল বা সাপোর্ট সম্পর্কে জানতে চান?',
        'নাম' => 'আমি বায়েজিদ অনলাইনের AI সাপোর্ট সহকারী। প্যাকেজ, বিল, স্পিড বা সাপোর্ট নিয়ে যেকোনো প্রশ্ন করতে পারেন।',
        'name' => 'I am the AI support assistant for Baizid Online (BOL). You can ask about packages, bill, speed or support.',
        'কে' => 'আমি বায়েজিদ অনলাইনের AI সাপোর্ট। ইন্টারনেট প্যাকেজ, বিল, স্পিড বা সংযোগ নিয়ে সাহায্য করতে পারি।',
        'আপনি কি' => 'আমি বায়েজিদ অনলাইনের AI সাপোর্ট। প্যাকেজ, বিল, স্পিড বা সাপোর্ট সম্পর্কে জিজ্ঞাসা করুন।',
    ];
    foreach ($greetingResponses as $keyword => $response) {
        if (mb_strpos($messageLower, $keyword) !== false) {
            return $response;
        }
    }
    
    // এলাকা / কভারেজ (কোথায় / কোথায় উভয় বানান)
    if (mb_strpos($messageLower, 'কোথায়') !== false || mb_strpos($messageLower, 'কোথায়') !== false || mb_strpos($messageLower, 'এরিয়া') !== false || mb_strpos($messageLower, 'এরিয়া') !== false || mb_strpos($messageLower, 'কোভারেজ') !== false) {
        return 'আমাদের সেবা বায়েজিদ বোস্তামী ও আশপাশের এলাকায় দেওয়া হয়। আপনার ঠিকানা অনুযায়ী কভারেজ ও প্যাকেজ জানতে সাপোর্টে যোগাযোগ করুন।';
    }
    
    // Mock responses – প্যাকেজ/বিল/সাপোর্ট ইত্যাদি
    $mockResponses = [
        'প্যাকেজ' => 'আমরা বিভিন্ন স্পিডের আনলিমিটেড ইন্টারনেট প্যাকেজ অফার করি। আপনার এলাকার জন্য উপযুক্ত প্যাকেজ জানতে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
        'দাম' => 'প্যাকেজের দাম আপনার এলাকা এবং স্পিড অনুযায়ী ভিন্ন হয়। সঠিক তথ্যের জন্য আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
        'স্পিড' => 'আমরা 10Mbps থেকে 100Mbps পর্যন্ত বিভিন্ন স্পিডে ইন্টারনেট সার্ভিস দিচ্ছি। আপনার এলাকায় কোন স্পিড পাওয়া যাবে জানতে সাপোর্টে যোগাযোগ করুন।',
        'বিল' => 'আমাদের বিলিং সিস্টেম মাসিক। বিল মাসের শুরুতে জেনারেট হয় এবং নির্দিষ্ট তারিখের মধ্যে পরিশোধ করতে হয়।',
        'সাপোর্ট' => 'আমাদের সাপোর্ট টিম ২৪/৭ আপনার সেবায় প্রস্তুত। সমস্যার জন্য আপনার লোকেশন এবং রেজিস্টার্ড ফোন নম্বর দিন।',
        'connection' => 'সংযোগ সমস্যার জন্য আপনার এলাকা এবং রেজিস্টার্ড ফোন নম্বর জানান, আমরা দ্রুত সমাধান করব।',
        'onu' => 'ONU বায়েজিদ অনলাইনের সম্পত্তি। সার্ভিস বন্ধ করলে অবস্থা ভালো রেখে ফেরত দিতে হবে। ক্ষতির ক্ষেত্রে চার্জ প্রযোজ্য।',
        'speed' => 'We offer various speed packages from 10Mbps to 100Mbps. Please contact support for availability in your area.',
        'package' => 'We offer unlimited internet packages without FUP. Prices and speeds vary by area. Contact support for details.',
        'bill' => 'Our billing cycle is monthly. Bills must be paid within the due date to avoid service suspension.',
        'support' => 'Our support team is available 24/7. For connection issues, please provide your location and registered phone number.'
    ];
    foreach ($mockResponses as $keyword => $response) {
        if (mb_strpos($messageLower, $keyword) !== false) {
            return $response;
        }
    }
    
    // If no keyword matches, provide a default response (still BOL-related)
    if (mb_strpos($messageLower, 'বায়েজিদ') !== false || mb_strpos($messageLower, 'bol') !== false || mb_strpos($messageLower, 'internet') !== false || mb_strpos($messageLower, 'connection') !== false) {
        return 'বায়েজিদ অনলাইনের সাথে থাকার জন্য ধন্যবাদ। আপনার নির্দিষ্ট প্রশ্নের জন্য দয়া করে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন অথবা আপনার প্রশ্ন আরও স্পষ্ট করুন।';
    }
    
    // অ্যাডমিনের ট্রেনিং অটোমেটিক AI মডেলে – API কল করলে ট্রেনিং কনটেক্সটে যায়
    $apiReply = callExternalAI($message);
    if ($apiReply !== null && $apiReply !== '') {
        return $apiReply;
    }
    
    // এখানে পৌঁছালে উত্তর দেব না – caller অফ-টপিক ধরে ফরওয়ার্ড করবে
    return null;
}

// Log chat for analytics (optional)
function logChat($userMessage, $botResponse) {
    $logFile = __DIR__ . '/chat_logs.txt';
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

    // ১) অ্যাডমিন ট্রেনিং – ম্যাচ করলে সেটাই দেবে (অফ-টপিক কীওয়ার্ডও অ্যাডমিন যোগ করতে পারেন)
    $botResponse = getTrainingResponse($userMessage);
    
    // ২) ট্রেনিং ম্যাচ না হলে বিল্ট-ইন BOL লজিক
    if ($botResponse === null || $botResponse === '') {
        if (isMessageRelatedToBOL($userMessage)) {
            $botResponse = callAIAPI($userMessage);
        }
    }
    
    if ($botResponse === null || $botResponse === '') {
        // অফ-টপিক: অ্যাডমিনের কাছে ফরওয়ার্ড করুন
        forwardToAdmin($userMessage);
        $botResponse = 'আপনার প্রশ্ন বায়েজিদ অনলাইন সেবার সাথে সরাসরি সম্পর্কিত নয়। প্রশ্নটি অ্যাডমিনের কাছে পাঠানো হয়েছে। প্রয়োজন হলে শীঘ্রই আপনার সাথে যোগাযোগ করা হবে। বায়েজিদ অনলাইনের প্যাকেজ, বিল, স্পিড বা সাপোর্ট জানতে আবার জিজ্ঞাসা করুন।';
    } else {
        // Fallback if API returned null (shouldn't happen for in-scope)
        if ($botResponse === null) {
            $botResponse = 'দুঃখিত, বর্তমানে আমি আপনার প্রশ্নের উত্তর দিতে পারছি না। অনুগ্রহ করে আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।';
        }
    }

    // Log the chat (for analytics)
    logChat($userMessage, $botResponse);

    // রিচ রিপ্লাই: প্যাকেজ/সাপোর্ট/কন্টাক্টের জন্য বাটন ও কার্ড
    $rich = null;
    $msgLower = mb_strtolower($userMessage, 'UTF-8');
    if (mb_strpos($msgLower, 'প্যাকেজ') !== false || mb_strpos($msgLower, 'package') !== false || mb_strpos($msgLower, 'দাম') !== false || mb_strpos($msgLower, 'প্যাকেজসমূহ') !== false) {
        $rich = [
            'buttons' => [['label' => 'প্যাকেজ পেজে যান', 'url' => 'package.php']],
            'card' => ['title' => 'ইন্টারনেট প্যাকেজ', 'description' => 'বিভিন্ন স্পিডের আনলিমিটেড প্যাকেজ। দাম ও কভারেজ জানতে পেজে যান।']
        ];
    } elseif (mb_strpos($msgLower, 'সাপোর্ট') !== false || mb_strpos($msgLower, 'support') !== false || mb_strpos($msgLower, 'যোগাযোগ') !== false || mb_strpos($msgLower, 'contact') !== false || mb_strpos($msgLower, 'সংযোগ') !== false) {
        $rich = [
            'buttons' => [['label' => 'কন্টাক্ট পেজে যান', 'url' => 'contact.php']],
            'card' => ['title' => 'সাপোর্ট', 'description' => '২৪/৭ সাপোর্ট। ফোন বা কন্টাক্ট ফর্ম দিয়ে যোগাযোগ করুন।']
        ];
    } elseif (mb_strpos($msgLower, 'বিল') !== false || mb_strpos($msgLower, 'bill') !== false || mb_strpos($msgLower, 'পেমেন্ট') !== false || mb_strpos($msgLower, 'payment') !== false) {
        $rich = [
            'buttons' => [['label' => 'পেমেন্ট পেজে যান', 'url' => 'payment.php']],
            'card' => ['title' => 'বিল ও পেমেন্ট', 'description' => 'মাসিক বিল। বিকাশ/নগদ দিয়ে অনলাইন পেমেন্ট করুন।']
        ];
    }

    // Return success response
    $output = ['success' => true, 'reply' => $botResponse, 'timestamp' => date('Y-m-d H:i:s')];
    if ($rich !== null) {
        $output['rich'] = $rich;
    }
    echo json_encode($output);

} catch (Exception $e) {
    error_log("Chat API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Internal server error']);
}
?>