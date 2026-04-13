<?php
session_start();

// Load existing data.json
$data_file = __DIR__ . '/data.json';

if (!file_exists($data_file)) {
    die("Error: data.json file not found!");
}

$data = json_decode(file_get_contents($data_file), true);

// Handle login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    
    $login_success = false;
    
    foreach ($data['parents'] as $parent) {
        if ($parent['email'] == $email && $parent['password'] == $password) {
            $_SESSION['parent'] = $parent;
            $login_success = true;
            header('Location: dashboard.php');
            exit;
        }
    }
    
    if (!$login_success) {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ACE Edutrack - Parent Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5, user-scalable=yes">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            background: white;
            padding: 50px 40px;
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.6s ease;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .logo {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .logo-icon {
            background: linear-gradient(135deg, #1a472a, #0d2818);
            width: 85px;
            height: 85px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .logo-icon span {
            font-size: 48px;
            color: white;
        }
        
        .logo h1 {
            color: #1a472a;
            font-size: 32px;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }
        
        .logo .since {
            color: #999;
            font-size: 12px;
            margin-bottom: 8px;
        }
        
        .logo .tagline {
            color: #666;
            font-size: 14px;
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 600;
        }
        
        .input-group {
            margin-bottom: 20px;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }
        
        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s;
            background: #f9f9f9;
        }
        
        .input-group input:focus {
            border-color: #1a472a;
            outline: none;
            background: white;
            box-shadow: 0 0 0 3px rgba(26,71,42,0.1);
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #1a472a, #0d2818);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26,71,42,0.3);
        }
        
        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            border: 1px solid #fcc;
        }
        
        .demo-note {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 2px dashed #eee;
            text-align: center;
        }
        
        .demo-note p {
            color: #888;
            font-size: 13px;
            margin-bottom: 15px;
        }
        
        .demo-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        
        .demo-card {
            background: #f8f8f8;
            padding: 10px;
            border-radius: 10px;
            text-align: left;
            font-size: 11px;
            border: 1px solid #eee;
        }
        
        .demo-card strong {
            color: #1a472a;
            display: block;
            margin-bottom: 5px;
        }
        
        .demo-card p {
            color: #777;
            margin: 3px 0;
            font-size: 10px;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }
            
            .logo h1 {
                font-size: 28px;
            }
            
            h2 {
                font-size: 20px;
            }
            
            .demo-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
       <div class="logo">
    <img src="logo.png" alt="ACE College Logo" style="max-width: 150px; height: auto; margin-bottom: 15px;">
    <h1>ACE-EduTrack</h1>
    <p>Edutrack - Parent Portal</p>
</div>        
        <h2>👪 Parent Login</h2>
        
        <?php if (isset($error)): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="input-group">
                <label>📧 Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
            </div>
            
            <div class="input-group">
                <label>🔒 Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" name="login">Login to Dashboard</button>
        </form>
        
        <div class="demo-note">
            <p>🔑 Demo Parents Login (Password: 123456)</p>
            <div class="demo-grid">
                <div class="demo-card">
                    <strong>👨 Ravi Sharma</strong>
                    <p>📧 ravi.sharma@demo.com</p>
                    <p>👦 Arjun (2-2)</p>
                </div>
                <div class="demo-card">
                    <strong>👩 Priya Patel</strong>
                    <p>📧 priya.patel@demo.com</p>
                    <p>👧 Kavya (1-2)</p>
                </div>
                <div class="demo-card">
                    <strong>👨 Amit Singh</strong>
                    <p>📧 amit.singh@demo.com</p>
                    <p>👦 Rahul (3-1)</p>
                </div>
                <div class="demo-card">
                    <strong>👩 Sneha Reddy</strong>
                    <p>📧 sneha.reddy@demo.com</p>
                    <p>👧 Ananya (1-1)</p>
                </div>
                <div class="demo-card">
                    <strong>👨 Vikram Joshi</strong>
                    <p>📧 vikram.joshi@demo.com</p>
                    <p>👦 Rohan (4-1)</p>
                </div>
            </div>
            <p style="margin-top: 15px; font-size: 11px; color: #aaa;">
                ⚡ Each parent sees ONLY their own child's data
            </p>
        </div>
    </div>
</body>
</html>