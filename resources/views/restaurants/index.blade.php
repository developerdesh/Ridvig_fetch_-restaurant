<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restaurant Finder</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        form {
            text-align: center;
            margin-bottom: 30px;
        }

        input[type="text"] {
            padding: 10px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 20px;
            border-radius: 5px;
            border: none;
            background: #007bff;
            color: #fff;
            cursor: pointer;
            margin-left: 5px;
        }

        button:hover {
            background: #0056b3;
        }

        .reset-btn {
            background: #6c757d;
        }

        .reset-btn:hover {
            background: #5a6268;
        }

        .errors {
            text-align: center;
            color: red;
            margin-bottom: 20px;
        }

        /* Loader */
        #loader {
            display: none;
            text-align: center;
            margin: 50px auto;
            font-size: 20px;
            color: #007bff;
        }

        #loader .spinner {
            display: block;
            margin: 20px auto;
            border: 6px solid #f3f3f3;
            border-top: 6px solid #007bff;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg);}
            100% { transform: rotate(360deg);}
        }

        /* Grid for restaurants */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .restaurant-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.2s;
            position: relative;
        }

        .restaurant-card:hover {
            transform: scale(1.02);
        }

        .restaurant-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .restaurant-info {
            padding: 15px;
        }

        .restaurant-info h3 {
            margin: 0 0 10px;
            color: #333;
        }

        .restaurant-info p {
            margin: 5px 0;
            color: #555;
        }

        .map-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background: #28a745;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.2s;
        }

        .map-btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Find Restaurants in Your City</h1>

        @if ($errors->any())
            <div class="errors">
                {{ implode(', ', $errors->all()) }}
            </div>
        @endif

        <form id="searchForm" method="POST" action="{{ route('restaurants.fetch') }}">
            @csrf
            <input type="text" name="city" placeholder="Enter city" value="{{ old('city', $city ?? '') }}" required>
            <button type="submit">Search</button>
            <button type="button" class="reset-btn" id="resetBtn">Reset</button>
        </form>

        <!-- Loader -->
        <div id="loader">
            <div class="spinner"></div>
            <div id="loaderText">Searching top restaurants...</div>
        </div>

        @isset($restaurants)
            <h2 style="text-align:center; margin-bottom:20px;">Top {{ $restaurants->count() }} Restaurants in {{ $city }}</h2>
            <div class="grid" id="restaurantGrid">
                @forelse ($restaurants as $r)
                    <div class="restaurant-card">
                        <!-- Single fixed restaurant image -->
                        <img src="https://images.pexels.com/photos/262978/pexels-photo-262978.jpeg" alt="Restaurant Image">
                        <div class="restaurant-info">
                            <h3>{{ $r['name'] }}</h3>
                            <p><strong>Address:</strong> {{ $r['address'] }}</p>
                            <!-- <p><strong>Rating:</strong> {{ $r['rating'] }}</p> -->
                            @if(isset($r['lat']) && isset($r['lon']))
                            <a class="map-btn" target="_blank"
                               href="https://www.google.com/maps/search/?api=1&query={{ $r['lat'] }},{{ $r['lon'] }}">
                               View on Map
                            </a>
                        @endif
                        
                        </div>
                    </div>
                @empty
                    <p>No restaurants found.</p>
                @endforelse
            </div>
        @endisset
    </div>

    <script>
        const form = document.getElementById('searchForm');
        const loader = document.getElementById('loader');
        const loaderText = document.getElementById('loaderText');
        const grid = document.getElementById('restaurantGrid');
        const resetBtn = document.getElementById('resetBtn');

        // Show loader on search
        form.addEventListener('submit', function(){
            const cityInput = form.querySelector('input[name="city"]').value;
            loaderText.textContent = 'Searching top restaurants in ' + cityInput + '...';
            loader.style.display = 'block';
            if(grid) grid.style.display = 'none';
        });

        // Reset button: clear input and reload page
        resetBtn.addEventListener('click', function(){
            form.querySelector('input[name="city"]').value = '';
            window.location.href = "{{ route('restaurants.index') }}";
        });
    </script>
</body>
</html>
