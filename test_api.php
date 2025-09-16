<?php

/**
 * Simple test script to verify JWT authentication endpoints
 * Run this script to test the API functionality
 */

$baseUrl = 'http://127.0.0.1:8000/api';

function makeRequest($url, $method = 'GET', $data = null, $token = null) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'status_code' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

echo "=== Testing JWT Authentication API ===\n\n";

// Test 1: Register a new user
echo "1. Testing user registration...\n";
$randomId = time() . rand(1000, 9999);
$registerData = [
    'full_name' => 'John Doe',
    'email' => "john{$randomId}@example.com",
    'phone_number' => '+1234567890',
    'address' => '123 Main St, City, Country',
    'image' => 'profile.jpg',
    'password' => 'password123',
    'password_confirmation' => 'password123'
];

$response = makeRequest($baseUrl . '/auth/register', 'POST', $registerData);
echo "Status: " . $response['status_code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";

if ($response['status_code'] === 201) {
    $token = $response['body']['token'];
    echo "✅ Registration successful!\n";
    echo "Token: " . substr($token, 0, 50) . "...\n\n";
    
    // Test 2: Login with the same user
    echo "2. Testing user login...\n";
    $loginData = [
        'email' => "john{$randomId}@example.com",
        'password' => 'password123'
    ];
    
    $loginResponse = makeRequest($baseUrl . '/auth/login', 'POST', $loginData);
    echo "Status: " . $loginResponse['status_code'] . "\n";
    echo "Response: " . json_encode($loginResponse['body'], JSON_PRETTY_PRINT) . "\n\n";
    
    if ($loginResponse['status_code'] === 200) {
        echo "✅ Login successful!\n\n";
        
        // Test 3: Get user profile
        echo "3. Testing protected route - Get user profile...\n";
        $profileResponse = makeRequest($baseUrl . '/auth/me', 'GET', null, $token);
        echo "Status: " . $profileResponse['status_code'] . "\n";
        echo "Response: " . json_encode($profileResponse['body'], JSON_PRETTY_PRINT) . "\n\n";
        
        if ($profileResponse['status_code'] === 200) {
            echo "✅ Protected route access successful!\n\n";
        }
        
        // Test 4: Create a task
        echo "4. Testing task creation...\n";
        $taskData = [
            'title' => 'Complete Laravel API',
            'description' => 'Implement JWT authentication and task management',
            'priority' => 'high',
            'due_date' => date('Y-m-d', strtotime('+7 days'))
        ];
        
        $taskResponse = makeRequest($baseUrl . '/tasks', 'POST', $taskData, $token);
        echo "Status: " . $taskResponse['status_code'] . "\n";
        echo "Response: " . json_encode($taskResponse['body'], JSON_PRETTY_PRINT) . "\n\n";
        
        if ($taskResponse['status_code'] === 201) {
            echo "✅ Task creation successful!\n";
            $taskId = $taskResponse['body']['task']['id'];
            
            // Test 5: Get all tasks
            echo "5. Testing get all tasks...\n";
            $tasksResponse = makeRequest($baseUrl . '/tasks', 'GET', null, $token);
            echo "Status: " . $tasksResponse['status_code'] . "\n";
            echo "Response: " . json_encode($tasksResponse['body'], JSON_PRETTY_PRINT) . "\n\n";
            
            if ($tasksResponse['status_code'] === 200) {
                echo "✅ Get tasks successful!\n\n";
            }
            
            // Test 6: Update the task
            echo "6. Testing task update...\n";
            $updateData = [
                'completed' => true,
                'priority' => 'medium'
            ];
            
            $updateResponse = makeRequest($baseUrl . '/tasks/' . $taskId, 'PUT', $updateData, $token);
            echo "Status: " . $updateResponse['status_code'] . "\n";
            echo "Response: " . json_encode($updateResponse['body'], JSON_PRETTY_PRINT) . "\n\n";
            
            if ($updateResponse['status_code'] === 200) {
                echo "✅ Task update successful!\n\n";
            }
        }
        
        // Test 7: Test access without token
        echo "7. Testing access without authentication token...\n";
        $unauthorizedResponse = makeRequest($baseUrl . '/tasks', 'GET');
        echo "Status: " . $unauthorizedResponse['status_code'] . "\n";
        echo "Response: " . json_encode($unauthorizedResponse['body'], JSON_PRETTY_PRINT) . "\n\n";
        
        if ($unauthorizedResponse['status_code'] === 401) {
            echo "✅ Unauthorized access properly blocked!\n\n";
        }
        
        // Test 8: Logout
        echo "8. Testing logout...\n";
        $logoutResponse = makeRequest($baseUrl . '/auth/logout', 'POST', null, $token);
        echo "Status: " . $logoutResponse['status_code'] . "\n";
        echo "Response: " . json_encode($logoutResponse['body'], JSON_PRETTY_PRINT) . "\n\n";
        
        if ($logoutResponse['status_code'] === 200) {
            echo "✅ Logout successful!\n\n";
        }
    } else {
        echo "❌ Login failed!\n\n";
    }
} else {
    echo "❌ Registration failed!\n\n";
}

echo "=== Test completed ===\n";