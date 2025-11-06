<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pentest Web</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary-blue: #0066ff;
            --secondary-blue: #0052cc;
            --accent-blue: #0080ff;
            --light-blue: #e6f2ff;
            --dark-blue: #003d99;
            --tech-gray: #0f1419;
            --surface-dark: #1a1f2e;
            --surface-light: #242938;
            --text-primary: #ffffff;
            --text-secondary: #8892b0;
            --border-color: #233554;
            --success-color: #00ff88;
            --warning-color: #ff6b35;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f1419 0%, #1a1f2e 50%, #242938 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
            padding: 1rem;
            overflow-x: hidden;
        }
        
        /* Animated background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .grid-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 102, 255, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 102, 255, 0.1) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridMove 25s linear infinite;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }
        
        .circuit-lines {
            position: absolute;
            width: 100%;
            height: 100%;
        }
        
        .circuit-line {
            position: absolute;
            background: linear-gradient(90deg, transparent, var(--accent-blue), transparent);
            height: 1px;
            animation: circuitFlow 8s linear infinite;
            opacity: 0.3;
        }
        
        .circuit-line:nth-child(1) { 
            top: 20%; width: 100%; animation-delay: 0s; 
        }
        .circuit-line:nth-child(2) { 
            top: 60%; width: 100%; animation-delay: 3s; 
        }
        .circuit-line:nth-child(3) { 
            top: 80%; width: 100%; animation-delay: 6s; 
        }
        
        @keyframes circuitFlow {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        /* Register Container */
        .register-container {
            background: rgba(26, 31, 46, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 500px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.4),
                0 0 80px rgba(0, 102, 255, 0.1);
            position: relative;
            overflow: hidden;
            animation: slideIn 0.8s ease-out;
        }
        
        .register-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue), var(--primary-blue));
        }
        
        .register-container::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(transparent, rgba(0, 128, 255, 0.1), transparent, transparent);
            animation: rotate 12s linear infinite reverse;
            z-index: -1;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Header */
        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .register-header .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            box-shadow: 0 8px 25px rgba(0, 128, 255, 0.4);
        }
        
        .register-header h1 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--text-primary), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }
        
        .register-header p {
            color: var(--text-secondary);
            font-size: 1rem;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.75rem;
            color: var(--text-primary);
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            transition: color 0.3s ease;
        }
        
        .form-group input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: rgba(36, 41, 56, 0.8);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            color: var(--text-primary);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .form-group input::placeholder {
            color: var(--text-secondary);
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 20px rgba(0, 128, 255, 0.3);
            background: rgba(36, 41, 56, 0.9);
        }
        
        .form-group input:focus + .input-wrapper i {
            color: var(--accent-blue);
        }
        
        /* Button */
        .btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 128, 255, 0.4);
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        /* Links */
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--text-secondary);
        }
        
        .login-link a {
            color: var(--accent-blue);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .login-link a:hover {
            color: var(--primary-blue);
            text-shadow: 0 0 8px rgba(0, 128, 255, 0.5);
        }
        
        /* Error Messages */
        .error {
            background: rgba(255, 107, 53, 0.1);
            color: var(--warning-color);
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 107, 53, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .error ul {
            margin: 0;
            padding-left: 1.5rem;
        }
        
        .error li {
            margin: 0.25rem 0;
        }
        
        /* Password Requirements */
        .password-requirements {
            background: rgba(0, 255, 136, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(0, 255, 136, 0.3);
            backdrop-filter: blur(10px);
            position: relative;
        }
        
        .password-requirements::before {
            content: '🛡️';
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.2rem;
        }
        
        .password-requirements h4 {
            margin-bottom: 0.75rem;
            color: var(--success-color);
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .password-requirements h4 i {
            color: var(--success-color);
        }
        
        .password-requirements ul {
            margin: 0;
            padding-left: 1.5rem;
            color: var(--text-secondary);
        }
        
        .password-requirements li {
            margin: 0.5rem 0;
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .register-container {
                padding: 2rem;
                margin: 1rem;
            }
            
            .register-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="grid-bg"></div>
        <div class="circuit-lines">
            <div class="circuit-line"></div>
            <div class="circuit-line"></div>
            <div class="circuit-line"></div>
        </div>
    </div>
    
    <div class="register-container">
        <div class="register-header">
            <div class="logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1>Authorization Request</h1>
            <p>Join the Security Network</p>
        </div>
        
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-exclamation-triangle"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="password-requirements">
            <h4><i class="fas fa-info-circle"></i> Security Requirements</h4>
            <ul>
                <li>Minimum 8 characters required</li>
                <li>Password confirmation must match</li>
                <li>Unique email address only</li>
                <li>Full name identification needed</li>
            </ul>
        </div>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label for="name"><i class="fas fa-id-card"></i> Full Name:</label>
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email Address:</label>
                <div class="input-wrapper">
                    <i class="fas fa-at"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password:</label>
                <div class="input-wrapper">
                    <i class="fas fa-key"></i>
                    <input type="password" id="password" name="password" placeholder="Create secure password" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password_confirmation"><i class="fas fa-shield-alt"></i> Confirm Password:</label>
                <div class="input-wrapper">
                    <i class="fas fa-check"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
                </div>
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-rocket"></i> Request Authorization
            </button>
        </form>
        
        <div class="login-link">
            <p>Already authorized? <a href="{{ route('login') }}">Access System</a></p>
        </div>
    </div>
</body>
</html>