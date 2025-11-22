<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Temporary test route - DELETE AFTER TESTING
Route::get('/test-admin-login', function() {
    $email = 'admin@aamusted-alumni.org';
    $password = 'admin123';
    
    echo "<h1>Admin Login Test</h1>";
    echo "<hr>";
    
    // Check if user exists
    $user = User::where('email', $email)->first();
    
    if (!$user) {
        echo "<p style='color: red;'>❌ User NOT found in database!</p>";
        return;
    }
    
    echo "<p style='color: green;'>✅ User found in database</p>";
    echo "<p><strong>Name:</strong> {$user->name}</p>";
    echo "<p><strong>Email:</strong> {$user->email}</p>";
    echo "<p><strong>Role:</strong> {$user->role}</p>";
    echo "<p><strong>Is Admin:</strong> " . ($user->isAdmin() ? 'YES' : 'NO') . "</p>";
    echo "<p><strong>First Login:</strong> {$user->first_login}</p>";
    echo "<p><strong>Email Verified:</strong> " . ($user->email_verified_at ? 'YES' : 'NO') . "</p>";
    echo "<hr>";
    
    // Test password
    $passwordValid = Hash::check($password, $user->password);
    echo "<p><strong>Password Check:</strong> " . ($passwordValid ? '<span style="color: green;">✅ VALID</span>' : '<span style="color: red;">❌ INVALID</span>') . "</p>";
    echo "<hr>";
    
    // Test Auth attempt
    $credentials = ['email' => $email, 'password' => $password];
    $authResult = Auth::guard('web')->attempt($credentials);
    
    echo "<p><strong>Auth::attempt Result:</strong> " . ($authResult ? '<span style="color: green;">✅ SUCCESS</span>' : '<span style="color: red;">❌ FAILED</span>') . "</p>";
    
    if ($authResult) {
        $loggedInUser = Auth::guard('web')->user();
        echo "<p style='color: green;'>✅ Successfully logged in as: {$loggedInUser->name}</p>";
        echo "<p><a href='/dashboard'>Go to Dashboard</a></p>";
    }
    
    echo "<hr>";
    echo "<p><a href='/login'>Go to Login Page</a></p>";
});
