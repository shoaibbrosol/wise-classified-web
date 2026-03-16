<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ad Listings</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { margin-bottom: 10px; }
        .ad { margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .ad img { max-width: 100%; height: auto; }
    </style>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<h1>Ad Listings</h1>
@php
    $host = 'https://'.parse_url(request()->fullUrl(), PHP_URL_HOST);
@endphp
@foreach($ads as $index => $ad)
    <div class="ad">
        {{--        <h1>{{ $ad->id }}</h1>--}}
        <h2>Ad Listing: {{ sprintf('%02d', $index + 1) }}</h2>
        <p><strong>Title:</strong> {{ $ad->title ?? 'Not Found / Not Available' }}</p>
        <p><strong>Category / Body Type:</strong> {{ !empty($ad->category_name) ? $ad->category_name : 'Not Found / Not Available' }}</p>
        {{--        <p><strong>Category / Body Type:</strong> {{ $ad->category_name }} > {{ $ad->body_type }}</p>--}}
        <p><strong>Make / Brand:</strong> {{ !empty($ad->make) ? $ad->make : 'Not Found / Not Available' }}</p>
        <p><strong>Model:</strong> {{ !empty($ad->model) ? $ad->model : 'Not Found / Not Available' }}</p>
        <p><strong>Variant:</strong> {{ !empty($ad->title) ? $ad->title : 'Not Found / Not Available' }}</p>
        <p><strong>Year:</strong> {{ !empty($ad->year) ? $ad->year : 'Not Found / Not Available' }}</p>
        <p><strong>Engine Capacity:</strong> {{ !empty($ad->engine_capacity) ? $ad->engine_capacity . 'CC' : 'Not Found / Not Available' }}</p>
        @php
            $slug = \Illuminate\Support\Str::slug($ad->title);
        @endphp
        <p><strong>Ad Listing URL:</strong> {{$host}}/{{$slug}}/{{$ad->id}}: {{ $ad->title}}<br>
            {{ generateAdDescription($ad) }}
        </p>
        {{--        <p><strong>[Featured Image](<img src="{{ $ad->file_path }}">)</strong></p>--}}
        <p>![Example Image]({{ asset('storage/' . $ad->file_path) }})</p>
        {{--        <p><strong>Images:</strong></p>--}}
        {{--        @foreach($ad->images as $image)--}}
        {{--            <img src="{{ $image }}" alt="Ad Image">--}}
        {{--        @endforeach--}}
        <p><strong>Location: </strong></p>
        <ul>

            <li><strong>Province:</strong> {{ !empty($ad->province) ? $ad->province : 'Not Found / Not Available'}}</li>
            <li><strong>City:</strong> {{ !empty($ad->city_name) ? $ad->city_name : 'Not Found / Not Available'}}</li>
            <li><strong>Area:</strong> {{ !empty($ad->area_name) ? $ad->area_name : 'Not Found / Not Available'}}</li>
        </ul>
        {{--        <p><strong>Price:</strong> {{ $ad->price ? formatPrice($ad->price) : 'Not Found / Not Available' }}</p>--}}

        <p><strong>Price:</strong>
            {{ !empty($ad->price)
                ? rtrim(rtrim(number_format($ad->price, 2), '0'), '.') . ' PKR'
                : 'Not Found / Not Available'
            }}
        </p>

        <p><strong>Highlights:</strong></p>
        <ul>
            <li><strong>Year:</strong> {{ !empty($ad->year) ? $ad->year : 'Not Found / Not Available'}}</li>
            <li><strong>Mileage:</strong> {{ !empty($ad->mileage) ? $ad->mileage : 'Not Found / Not Available'}}</li>
            <li><strong>Engine/Fuel Type:</strong> {{ !empty($ad->engine_type) ? $ad->engine_type : 'Not Found / Not Available' }}</li>
            <li><strong>Transmission Type:</strong> {{ !empty($ad->transmision) ? $ad->transmision : 'Not Found / Not Available' }}</li>
        </ul>
        <p><strong>Body Color:</strong> {{ !empty($ad->color) ? $ad->color : 'Not Found / Not Available' }}</p>
        {{--        <p><strong>Assembly:</strong> {{ $ad->assembly }}</p>--}}
        <p><strong>Seating Capacity:</strong> {{ !empty($ad->seating_capacity) ? $ad->seating_capacity : 'Not Found / Not Available' }}</p>

        <p><strong>Features:</strong></p>
        @if($ad->features)
            <ul>
                @foreach(explode(',', $ad->features) as $feature)
                    <li> {{ trim($feature) }}</li>
                @endforeach
            </ul>
        @endif
        <p><strong>Posted By / Seller / Dealer:</strong> {{ !empty($ad->contact_name) ? $ad->contact_name : 'Not Found / Not Available'}}</p>
        <p><strong>Seller / Dealer Contact Number:</strong> {{ !empty($ad->phone) ? $ad->phone : 'Not Found / Not Available'}}</p>
        <p><strong>Seller / Dealer Contact Email:</strong> {{ !empty($ad->email) ? $ad->email : 'Not Found / Not Available'}}</p>
        <p><strong>Seller / Dealer Location:</strong> {{ $ad->province }}, {{ $ad->city_name }}, {{ $ad->area_name }}</p>

        {{--        <p><strong>Seller Rating:</strong> {{ $ad->seller_rating }}/5</p>--}}
        <p><strong>Posted On:</strong> {{ \Carbon\Carbon::parse($ad->created_at)->format('jS F, Y') }}</p>
        <p><strong>Description:</strong> {{ strip_tags($ad->description) }}</p>
        <p><strong>Tags:</strong> {{ !empty($ad->tags) ? $ad->tags : 'Not Found / Not Available'}}</p>
        {{--        <p><strong>Status:</strong> {{ $ad->status }}</p>--}}
        <p><strong>Featured:</strong> {{ $ad->featured == 1 ? 'Yes' : 'No' }}</p>
        {{--        <p><strong>Listing Type:</strong> {{ $ad->listing_type }}</p>--}}


        <p>------------------------------------------------------------------</p>
    </div>

@endforeach

</body>
</html>
