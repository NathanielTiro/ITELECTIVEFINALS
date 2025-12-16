@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Book a Car</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('book.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="car_id">Select Car:</label>
            <select name="car_id" id="car_id" required>
                <option value="">-- Select a Car --</option>
                @foreach($cars as $car)
                    <option value="{{ $car->id }}">
                        {{ $car->brand }} {{ $car->model }} - ${{ $car->price_per_day }}/day
                    </option>
                @endforeach
            </select>
            @error('car_id')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="start_date">Start Date:</label>
            <input type="date" name="start_date" id="start_date" required>
            @error('start_date')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="end_date">End Date:</label>
            <input type="date" name="end_date" id="end_date" required>
            @error('end_date')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Price Per Day:</label>
            <input type="number" name="price" id="price" step="0.01" required>
            @error('price')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Book Car</button>
    </form>
</div>
@endsection
