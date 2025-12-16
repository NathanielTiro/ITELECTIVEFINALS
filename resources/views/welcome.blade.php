<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UrbanWheeler - Car Rental System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            text-align: center;
            color: white;
        }
        .logo {
            font-size: 48px;
            margin-bottom: 20px;
        }
        h1 {
            font-size: 48px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .subtitle {
            font-size: 24px;
            opacity: 0.9;
            margin-bottom: 40px;
        }
        .nav-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: white;
            color: #667eea;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }
        .btn-secondary:hover {
            background: white;
            color: #667eea;
        }
        .features {
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 10px;
            margin-top: 40px;
            backdrop-filter: blur(10px);
        }
        .features h2 {
            font-size: 28px;
            margin-bottom: 30px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .feature-item {
            padding: 20px;
        }
        .feature-item h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        .feature-item p {
            font-size: 14px;
            opacity: 0.9;
        }
        .footer {
            margin-top: 50px;
            opacity: 0.8;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🚗</div>
        <h1>UrbanWheeler</h1>
        <p class="subtitle">Your Premium Car Rental Solution</p>

        @auth
    <div style="margin-bottom: 40px;">
        <p style="font-size: 18px; margin-bottom: 20px;">
            Welcome back, <strong>{{ Auth::user()->name }}</strong>!
        </p>

        <div class="nav-buttons">
            <a href="{{ route('cars.index') }}" class="btn btn-primary">Browse Cars</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
        </div>

        <!-- ✅ LOGOUT BUTTON -->
        <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px;">
            @csrf
            <button type="submit" class="btn btn-secondary">
                Logout
            </button>
        </form>
    </div>
@else

            <div class="nav-buttons">
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
            </div>
        @endauth

        <div class="features">
            <h2>Why Choose UrbanWheeler?</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <h3>🚙 Wide Selection</h3>
                    <p>Choose from our diverse fleet of quality vehicles</p>
                </div>
                <div class="feature-item">
                    <h3>💰 Affordable Rates</h3>
                    <p>Competitive pricing with transparent booking</p>
                </div>
                <div class="feature-item">
                    <h3>⚡ Easy Booking</h3>
                    <p>Quick and hassle-free reservation process</p>
                </div>
                <div class="feature-item">
                    <h3>🛡️ Safe & Secure</h3>
                    <p>Your data and payment are protected</p>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2025 UrbanWheeler. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
