


@php


	$carBrands = [
    ['name' => 'Suzuki', 'image' => 'https://i.postimg.cc/ry0KR7ZV/Frame-427321471.png'],
    ['name' => 'Audi', 'image' => 'https://i.postimg.cc/V60LwbGN/Frame-427321580.png'],
    ['name' => 'Jaguar', 'image' => 'https://i.postimg.cc/RhcS6xz5/Frame-427321581.png'],
    ['name' => 'Nissan', 'image' => 'https://i.postimg.cc/zfvJZR9z/Frame-427321582.png'],
    ['name' => 'Mitsubishi', 'image' => 'https://i.postimg.cc/TPsTR36r/Frame-427321583.png'],
    ['name' => 'Hyundai', 'image' => 'https://i.postimg.cc/85rNsgpx/Frame-427321584.png'],
    ['name' => 'Mercedes', 'image' => 'https://i.postimg.cc/gjVpqy6D/Frame-427321589.png'],
    ['name' => 'Proton', 'image' => 'https://i.postimg.cc/59LfVJkC/Frame-427321590.png'],
    ['name' => 'BMW', 'image' => 'https://i.postimg.cc/905V7gz0/Frame-427321588.png'],
];

$carouselEl = '_' . createRandomString(6);

@endphp
<div>


<section class="container mx-auto py-5 text-center">
    <h5 class="text-success font-bols fw-bold pb-0 text-center">{{ t('popular_makes') }}</h5>
    <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{ t('browse_by_make_cars') }}</h2>
    <div class="relative content featured-list-row clearfix">
        <div class="large-12 columns">
            <div class="no-margin featured-list-slider {{ $carouselEl }} owl-carousel owl-theme">
                @foreach($carBrands as $brand)
                    <div class="item" style="width: 100%; min-width:120px;">
                        <a href="{{ url('/search') }}?q={{ urlencode($brand['name']) }}">
                            <div class="m-auto flex items-center justify-center rounded-lg bg-white">
                                <img src="{{ $brand['image'] }}" alt="{{ $brand['name'] }}" class="h-12 sm:h-12">
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
</div>
@section('before_scripts')
@parent
@section('before_scripts')

@parent
<script>
	document.addEventListener("DOMContentLoaded", function () {
            let isRTLEnabled = document.documentElement.getAttribute('dir') === 'rtl';

            // Initialize Carousel
            let carouselObject = $('.featured-list-slider.{{ $carouselEl }}');
            carouselObject.owlCarousel({
                rtl: isRTLEnabled,
                nav: false,
                loop: true,
                responsiveClass: true,
                responsive: {
                    0: { items: 1, nav: true },
                    576: { items: 2, nav: false },
                    768: { items: 3, nav: false },
                    992: { items: 5, nav: false, loop: true }
                },
                autoWidth: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true
            });
        });
</script>

@endsection


@endsection

@section('after_scripts')
@endsection