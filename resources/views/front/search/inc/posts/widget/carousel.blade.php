@php
	$widget ??= [];
	$posts = (array)data_get($widget, 'posts');
	$totalPosts = (int)data_get($widget, 'totalPosts', 0);
	
	$sectionOptions ??= [];
	$hideOnMobile = (data_get($sectionOptions, 'hide_on_mobile') == '1') ? ' hidden-sm' : '';
	$carouselEl = '_' . createRandomString(6);
	
	$isFromHome ??= false;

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

@endphp
<style>
	.list-unstyled-style {
		background-color: #FFFFFF80;
		color: black;
		border-radius: 8px;
	}
	@media (max-width: 991px) {
		.image-container-mobile{
margin-top: -6rem;
		}
.hide-on-mobile{
    display: none!important;
}
.show-on-mobile{
    display: block!important;
}
.second-sec-col{
	margin-top: -5.5rem !important;
}
    }

    @media (min-width: 991px) {

       .hide-on-desktop{
    display: none!important;
}
.show-on-desktop{
    display: block!important;
}
     
    }
</style>

@if ($totalPosts > 0)
	@if ($isFromHome)
		@include('front.sections.spacer', ['hideOnMobile' => $hideOnMobile])
	@endif
	<div class="container{{ $isFromHome ? '' : ' my-3' }}{{ $hideOnMobile }}">
		<div class="col-xl-12 layout-section">
			<div class="row row-featured row-featured-category"></div>
			<div class="text-success font-bols pb-0 text-center fw-bold" >{!! data_get($widget, 'title') !!}</div>
			<div class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">{{ t('big_deals_heading') }}</div>
			
						<div class="text-dark mb-2 text-center">
				<a href="{{ data_get($widget, 'link') }}" class="color-gray-1">
				{{ t('View more') }} <i class="bi bi-chevron-right"></i>
							</a>
						</div>
			
				
				<div style="clear: both"></div>
		
				<div class="relative content featured-list-row clearfix">
					
					<div class="large-12 columns">
						<div class="no-margin featured-list-slider {{ $carouselEl }} owl-carousel owl-theme">
							@foreach($posts as $key => $post)
								<div class="item">
									<a href="{{ urlGen()->post($post) }}" class="p-1">
										<div class="border rounded px-2 py-1">
										<span class="item-carousel-thumb">
											@if(auth()->check())
											<span class="photo-count" style="z-index:1">
												<i class="fa-solid fa-camera"></i> {{ data_get($post, 'count_pictures') }}
											</span>
											@endif
											@php
												$src = data_get($post, 'picture.url.medium');
												$webpSrc = data_get($post, 'picture.url.webp.medium');
												$alt = str(data_get($post, 'title'))->slug();
												$attr = ['style' => ' margin-top: 2px;'];
												echo generateImageHtml($src, $alt, $webpSrc, $attr);
											@endphp
										</span>
										<span class="text-left text-dark item-name">{{ str(data_get($post, 'title'))->limit(70) }}</span>
										@if (!config('settings.listings_list.hide_date'))
												@if(auth()->check())
												<span class="text-left text-dark date"{!! (config('lang.direction')=='rtl') ? ' dir="rtl"' : '' !!}>
													<i class="fa-regular fa-clock"></i> {!! data_get($post, 'created_at_formatted') !!}
												</span>
												@endif
										@endif
										
										@if (config('plugins.reviews.installed'))
											@if (view()->exists('reviews::ratings-list'))
												@include('reviews::ratings-list')
											@endif
										@endif
										
										<span class="text-left ww-primary-color price h5 fw-bold">
											{!! data_get($post, 'price_formatted') !!}
										</span>
										</div>
									</a>
								</div>
							@endforeach
						</div>
					</div>
		
				</div>
			</div>
		</div>
	</div>
@endif


<section class="container mx-auto py-md-5 py-0 text-center mb-4 mt-md-0 pt-md-0">

	<div class="mt-5 pb-1">
            <div class="row row-featured row-featured-category">
            <div class="text-success font-bols fw-bold pb-0 text-center" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">{{ t('popular_makes') }}</div>
            <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{ t('browse_by_make_cars') }}</h2>
            
            </div>

        </div>


	<div class="relative content featured-list-row clearfix">
					
					<div class="large-12 columns">
						<div class="no-margin featured-list-slider {{ $carouselEl }} owl-carousel owl-theme">
						@foreach($carBrands as $brand)
                <div class="item" style="width: 100%; min-width:120px;">
                    <a href="{{ url('/search') }}?q={{ urlencode($brand['name']) }}" >
                        <div style="width: 100%" class="m-auto flex items-center justify-center rounded-lg bg-white">
                            <img src="{{ $brand['image'] }}" alt="{{ $brand['name'] }}" class="h-12 sm:h-12">
                        </div>
                    </a>
                </div>
            @endforeach
						</div>
					</div>
		
				</div>

</section>



@section('after_style')
	@parent
@endsection

@section('after_scripts')
	@parent
	<script>
		onDocumentReady((event) => {
			{{-- Check if RTL or LTR --}}
			let isRTLEnabled = (document.documentElement.getAttribute('di  r') === 'rtl');
			
			{{-- Carousel Parameters --}}
			{{-- Documentation: https://owlcarousel2.github.io/OwlCarousel2/ --}}
			let carouselItems = {{ $totalPosts ?? 0 }};
			let carouselAutoplay = {{ data_get($sectionOptions, 'autoplay') ?? 'false' }};
			let carouselAutoplayTimeout = {{ (int)(data_get($sectionOptions, 'autoplay_timeout') ?? 1500) }};
			let carouselLang = {
				'navText': {
					'prev': "{{ t('prev') }}",
					'next': "{{ t('next') }}"
				}
			};
			
			{{-- Featured Listings Carousel --}}
			let carouselObject = $('.featured-list-slider.{{ $carouselEl }}');
			let responsiveObject = {
				0: {
					items: 1,
					nav: true
				},
				576: {
					items: 2,
					nav: false
				},
				768: {
					items: 3,
					nav: false
				},
				992: {
					items: 5,
					nav: false,
					loop: (carouselItems > 5)
				}
			};
			carouselObject.owlCarousel({
				rtl: isRTLEnabled,
				nav: false,
				navText: [carouselLang.navText.prev, carouselLang.navText.next],
				loop: true,
				responsiveClass: true,
				responsive: responsiveObject,
				autoWidth: true,
				autoplay: carouselAutoplay,
				autoplayTimeout: carouselAutoplayTimeout,
				autoplayHoverPause: true
			});
		});
	</script>
@endsection
