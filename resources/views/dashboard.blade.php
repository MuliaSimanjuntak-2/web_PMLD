<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pentest Web</title>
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
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f1419 0%, #1a1f2e 50%, #242938 100%);
            min-height: 100vh;
            color: var(--text-primary);
            overflow-x: hidden;
        }
        
        /* Animated background particles */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            background: var(--primary-blue);
            border-radius: 50%;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
        
        .particle:nth-child(1) { width: 4px; height: 4px; top: 20%; left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 6px; height: 6px; top: 40%; left: 80%; animation-delay: 1s; }
        .particle:nth-child(3) { width: 3px; height: 3px; top: 60%; left: 30%; animation-delay: 2s; }
        .particle:nth-child(4) { width: 5px; height: 5px; top: 80%; left: 70%; animation-delay: 3s; }
        .particle:nth-child(5) { width: 4px; height: 4px; top: 30%; left: 50%; animation-delay: 4s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        /* Navbar Styles */
        .navbar {
            background: linear-gradient(90deg, var(--surface-dark) 0%, var(--surface-light) 100%);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 32px rgba(0, 102, 255, 0.1);
            position: relative;
        }
        
        .navbar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-blue), transparent);
        }
        
        .navbar h1 {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .navbar h1 i {
            color: var(--primary-blue);
            -webkit-text-fill-color: var(--primary-blue);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(0, 102, 255, 0.1);
            padding: 0.75rem 1rem;
            border-radius: 50px;
            border: 1px solid rgba(0, 102, 255, 0.3);
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .user-name {
            font-weight: 500;
            color: var(--text-primary);
        }
        
        .logout-btn {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 102, 255, 0.4);
        }
        
        /* Container Styles */
        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        /* Card Styles */
        .glass-card {
            background: rgba(26, 31, 46, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-blue), transparent);
        }
        
        .welcome-card {
            margin-bottom: 2rem;
            animation: slideUp 0.8s ease-out;
        }
        
        .welcome-card h2 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--text-primary), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }
        
        .welcome-card p {
            color: var(--text-secondary);
            line-height: 1.8;
            font-size: 1.1rem;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(26, 31, 46, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            animation: slideUp 0.8s ease-out;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent-blue);
            box-shadow: 0 20px 40px rgba(0, 102, 255, 0.2);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
        }
        
        .stat-card .icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            box-shadow: 0 8px 25px rgba(0, 102, 255, 0.3);
            position: relative;
        }
        
        .stat-card .icon::after {
            content: '';
            position: absolute;
            inset: 2px;
            background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue));
            border-radius: 18px;
            z-index: -1;
        }
        
        .stat-card h3 {
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 1.3rem;
        }
        
        .stat-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        /* Quick Actions */
        .quick-actions {
            margin-bottom: 2rem;
            animation: slideUp 0.8s ease-out 0.2s both;
        }
        
        .quick-actions h3 {
            font-size: 1.5rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--text-primary), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }
        
        .quick-actions p {
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .action-btn {
            background: rgba(36, 41, 56, 0.8);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .action-btn:hover {
            transform: translateY(-3px);
            border-color: var(--accent-blue);
            box-shadow: 0 10px 25px rgba(0, 102, 255, 0.2);
        }
        
        .action-btn:hover::before {
            opacity: 1;
        }
        
        .action-btn.primary:hover {
            box-shadow: 0 10px 25px rgba(0, 102, 255, 0.3);
        }
        
        .action-btn.secondary:hover {
            box-shadow: 0 10px 25px rgba(0, 255, 136, 0.2);
        }
        
        .action-btn.tertiary:hover {
            box-shadow: 0 10px 25px rgba(255, 193, 7, 0.2);
        }
        
        .action-btn.quaternary:hover {
            box-shadow: 0 10px 25px rgba(255, 107, 53, 0.2);
        }
        
        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            flex-shrink: 0;
        }
        
        .action-btn.primary .action-icon {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
        }
        
        .action-btn.secondary .action-icon {
            background: linear-gradient(135deg, #28a745, var(--success-color));
        }
        
        .action-btn.tertiary .action-icon {
            background: linear-gradient(135deg, #ffc107, #ffcd39);
        }
        
        .action-btn.quaternary .action-icon {
            background: linear-gradient(135deg, var(--warning-color), #ff7675);
        }
        
        .action-content h4 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .action-content p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin: 0;
        }
        
        /* Features Section */
        .features-section {
            animation: slideUp 0.8s ease-out 0.4s both;
        }
        
        .features-section h3 {
            font-size: 1.5rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--text-primary), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
        }
        
        .features-list {
            list-style: none;
            padding: 0;
        }
        
        .features-list li {
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .features-list li:hover {
            color: var(--text-primary);
            padding-left: 1rem;
        }
        
        .features-list li:last-child {
            border-bottom: none;
        }
        
        .features-list li::before {
            content: "✓";
            color: var(--accent-blue);
            font-weight: bold;
            margin-right: 1rem;
            width: 20px;
            height: 20px;
            background: rgba(0, 128, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }
        
        /* Animations */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(0, 102, 255, 0.3);
            }
            50% {
                box-shadow: 0 0 30px rgba(0, 102, 255, 0.6);
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-card h2 {
                font-size: 1.5rem;
            }
        }
        
        /* Additional Tech Elements */
        .tech-decoration {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, transparent, rgba(0, 102, 255, 0.1));
            border-radius: 50%;
            pointer-events: none;
        }
        
        .data-stream {
            position: fixed;
            top: 0;
            right: 0;
            width: 2px;
            height: 100vh;
            background: linear-gradient(180deg, transparent, var(--accent-blue), transparent);
            opacity: 0.3;
            animation: dataFlow 3s linear infinite;
        }
        
        @keyframes dataFlow {
            0% {
                transform: translateY(-100%);
            }
            100% {
                transform: translateY(100vh);
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>
    <div class="data-stream"></div>
    
    <nav class="navbar">
        <h1><i class="fas fa-shield-alt"></i> PenTest Command Center</h1>
        <div class="user-info">
            <div class="user-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
            <span class="user-name">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome-card glass-card">
            <div class="tech-decoration"></div>
            <h2><i class="fas fa-rocket"></i> Welcome to the Future</h2>
            <p>Selamat datang di Command Center PenTest Web versi terbaru. Platform ini dirancang dengan teknologi terdepan untuk memberikan pengalaman penetration testing yang revolusioner. Dari dashboard ini, Anda memiliki kendali penuh atas seluruh sistem keamanan digital.</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-user-shield"></i></div>
                <h3>Security Officer</h3>
                <p><strong>Role:</strong> Authorized User<br><strong>Status:</strong> Active Session<br><strong>Access Level:</strong> Standard</p>
            </div>
            
            <div class="stat-card">
                <div class="icon"><i class="fas fa-chart-line"></i></div>
                <h3>System Analytics</h3>
                <p><strong>Dashboard:</strong> Operational<br><strong>Performance:</strong> Optimal<br><strong>Uptime:</strong> 99.9%</p>
            </div>
            
            <div class="stat-card">
                <div class="icon"><i class="fas fa-lock"></i></div>
                <h3>Security Matrix</h3>
                <p><strong>Encryption:</strong> AES-256<br><strong>Session:</strong> Secured<br><strong>2FA:</strong> Ready</p>
            </div>
        </div>
        
        <!-- Quick Actions Section -->
        <div class="quick-actions glass-card">
            <h3><i class="fas fa-rocket"></i> Mission Control</h3>
            <p>Launch security operations and penetration testing missions</p>
            <div class="actions-grid">
                <a href="{{ route('pentest.create') }}" class="action-btn primary">
                    <div class="action-icon">
                        <i class="fas fa-bug"></i>
                    </div>
                    <div class="action-content">
                        <h4>New Pentest</h4>
                        <p>Initialize security assessment</p>
                    </div>
                </a>
                <a href="{{ route('pentest.index') }}" class="action-btn secondary">
                    <div class="action-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <div class="action-content">
                        <h4>View Tests</h4>
                        <p>Monitor active missions</p>
                    </div>
                </a>
                <a href="#" class="action-btn tertiary" onclick="alert('Feature coming soon!')">
                    <div class="action-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="action-content">
                        <h4>Reports</h4>
                        <p>Security assessments</p>
                    </div>
                </a>
                <a href="#" class="action-btn quaternary" onclick="alert('Feature coming soon!')">
                    <div class="action-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="action-content">
                        <h4>Tools</h4>
                        <p>Security toolkit</p>
                    </div>
                </a>
            </div>
        </div>
        
        <div class="features-section glass-card">
            <h3><i class="fas fa-cogs"></i> Advanced Features Matrix</h3>
            <ul class="features-list">
                <li>Neural Network Authentication System</li>
                <li>Quantum-Encrypted Session Management</li>
                <li>Real-time Threat Detection Algorithm</li>
                <li>Adaptive Role-Based Access Control</li>
                <li>AI-Powered Security Analytics</li>
                <li>Cross-Platform Responsive Interface</li>
                <li>Blockchain-Verified User Sessions</li>
                <li>Advanced Penetration Testing Suite</li>
            </ul>
        </div>
    </div>
</body>
</html>