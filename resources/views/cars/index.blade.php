<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Cars - UrbanWheeler</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        .nav-links {
            text-align: center;
            margin-bottom: 20px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
            display: inline-block;
            transition: background 0.3s;
        }
        .nav-links a:hover {
            background: rgba(255,255,255,0.3);
        }
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        .alert-success {
            background: #4caf50;
            color: white;
        }
        .alert-error {
            background: #f44336;
            color: white;
        }
        .cars-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .car-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.3);
        }
        .car-card h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 22px;
        }
        .car-info {
            color: #666;
            margin: 8px 0;
            font-size: 14px;
        }
        .price {
            font-size: 24px;
            font-weight: bold;
            color: #764ba2;
            margin: 15px 0;
        }
        .form-group {
            margin: 15px 0;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="date"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="date"]:focus {
            outline: none;
            border-color: #667eea;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        button, .login-link {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
            text-decoration: none;
            text-align: center;
            display: block;
        }
        button {
            background: #667eea;
            color: white;
        }
        button:hover {
            background: #5568d3;
        }
        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .login-link {
            background: #764ba2;
            color: white;
        }
        .login-link:hover {
            background: #63408a;
        }
        .empty-state {
            text-align: center;
            color: white;
            padding: 40px;
            font-size: 18px;
        }
        .error-message {
            color: #f44336;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚗 UrbanWheeler - Car Rental</h1>
            <p>Book Your Perfect Car Today</p>
        </div>

        <div class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>✗ {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="cars-container">
            @forelse($cars as $car)
                <div class="car-card">
                    <h3>{{ $car->brand }} {{ $car->model }}</h3>
                    <div class="car-info">📍 Type: {{ ucfirst($car->type) }}</div>
                    <div class="car-info">🔧 Status: <strong>{{ ucfirst($car->status) }}</strong></div>
                    <div class="price">₱{{ number_format($car->price_per_day, 2) }}/day</div>
                    
                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="car_id" value="{{ $car->id }}">
                        <input type="hidden" name="price" value="{{ $car->price_per_day }}">
                        
                        <div class="form-group">
                            <label for="start_date_{{ $car->id }}">Start Date:</label>
                            <input 
                                type="date" 
                                id="start_date_{{ $car->id }}" 
                                name="start_date" 
                                value="{{ old('start_date') }}"
                                required>
                            @error('start_date')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="end_date_{{ $car->id }}">End Date:</label>
                            <input 
                                type="date" 
                                id="end_date_{{ $car->id }}" 
                                name="end_date" 
                                value="{{ old('end_date') }}"
                                required>
                            @error('end_date')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="button-group">
                            @auth
                                <button type="submit">📅 Book Now</button>
                            @else
                                <a href="{{ route('login') }}" class="login-link">Login to Book</a>
                            @endauth
                        </div>
                    </form>
                </div>
            @empty
                <div class="empty-state" style="grid-column: 1/-1;">
                    <p>No cars available at the moment. Please check back later!</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>



