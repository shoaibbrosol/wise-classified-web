@php
	$sectionOptions = $categoriesOptions ?? [];
	$sectionData ??= [];
	$categories = (array) data_get($sectionData, 'categories');
	$subCategories = (array) data_get($sectionData, 'subCategories');
	$countPostsPerCat = (array) data_get($sectionData, 'countPostsPerCat');
	$countPostsPerCat = collect($countPostsPerCat)->keyBy('id')->toArray();

	$hideOnMobile = (data_get($sectionOptions, 'hide_on_mobile') == '1') ? ' hidden-sm' : '';

	$catDisplayType = data_get($sectionOptions, 'cat_display_type');
	$maxSubCats = (int) data_get($sectionOptions, 'max_sub_cats');

@endphp
<style>
	.list-unstyled-style {
		background-color: #FFFFFF80;
		color: black;
		border-radius: 8px;
	}

	@media (max-width: 991px) {
		.image-container-mobile {
			margin-top: -6rem;
		}

		.hide-on-mobile {
			display: none !important;
		}

		.show-on-mobile {
			display: block !important;
		}

	}

	@media (min-width: 991px) {

		.hide-on-desktop {
			display: none !important;
		}

		.show-on-desktop {
			display: block !important;
		}
	}

	@media (max-width: 575px) {
		div.f-category {
			width: 33.33% !important;
		}
	
  }
  .custom-carousel-btn{
    background-color: rgba(0, 0, 0,0.5);
    border:none;
    border-radius: 50%;
    padding: 1.2rem;
  }


</style>
@include('front.sections.spacer', ['hideOnMobile' => $hideOnMobile])

{{-- <section class="container py-2 mb-10">
        <div class="row justify-content-center align-items-center mb-5">
          <!-- Left Side - Dark Box with Background Image (60%) -->
          <div class="col-lg-7 col1-mr-gap position-relative left-bg">
            <div class="p-4 p-md-5 text-white rounded bg-overlay">
              <!-- <h2 class="fw-bold text-white">{{ t('list_free_cars.heading') }}</h2> -->
              <p class="fw-normal font-size-16">
                {{ t('list_free_cars.sub_heading') }}
              </p>
              <ul class="list-unstyled list-unstyled-style p-3">
                <li class="mb-2 font-size-16"><i class="fa-solid fa-check pr-2" style="padding-right: 5px;"></i>
                  {{ t('list_free_cars.l1') }}</li>
                <li class="mb-2 font-size-16"><i class="fa-solid fa-check pr-1" style="padding-right: 5px;"></i>
                  {{ t('list_free_cars.l2') }}</li>
                <li class="mb-2 font-size-16"><i class="fa-solid fa-check pr-1" style="padding-right: 5px;"></i>
                  {{ t('list_free_cars.l3') }}</li>
              </ul>
              <button class="btn btn-success ww-bg-primary-color mt-3 py-2 px-5 fw-semibold"
                onclick="window.location.href='/posts/create'">{{ t('list_free_cars.button_text') }}</button>
            </div>
          </div>

          <!-- Right Side - Stats and Image (40%) -->
          <div class="col-lg-5 col1-ml-gap position-relative text-center text-lg-start mt-4 mt-lg-0">
            <div class="bg-light p-4 p-md-5 rounded-16 detail-container hide-on-desktop second-sec-col">
              <div class="fw-bolder display-4 pb-0 mb-0 text-center opacity-75" style="font-size:24px ;font-family: Roboto, Helvetica, Arial, sans-serif; ">
                {{ t('list_free_cars.second_heading') }} {{ t('list_free_cars.second_sub_heading') }}
              </div>

              <p class="text-muted text-center fw-normal pb-5 mb-5" style="font-size:20px">
                {{ t('list_free_cars.muted_text1') }}<em> {{ t('list_free_cars.muted_text2') }}</em>
              </p>

            </div>
            <div class="image-container image-container-mobile hide-on-desktop">
              <img src="https://i.postimg.cc/Qx5cXF9V/image-91.png" alt="Car with Happy Seller" class="img-fluid">
            </div>
            <div class="bg-light p-4 p-md-5 rounded-16 detail-container hide-on-mobile">
              <div class="fw-bolder display-4 pb-0 mb-0 text-center opacity-75" style="font-size:96px; font-family: Roboto, Helvetica, Arial, sans-serif;">
                {{ t('list_free_cars.second_heading') }}
              </div>
              <div class="fw-bolder display-6 pb-0 mb-0 text-center opacity-75" style="font-size:36px; font-family: Roboto, Helvetica, Arial, sans-serif;"><span
                  class="fs-3">{{ t('list_free_cars.second_sub_heading') }}</span></div>
              <p class="text-muted text-center fw-normal" style="font-size:20px">
                {{ t('list_free_cars.muted_text1') }}<em> {{ t('list_free_cars.muted_text2') }}</em>
              </p>
            </div>
            <div class="image-container d-none d-md-block">
              <img src="https://i.postimg.cc/Qx5cXF9V/image-91.png" alt="Car with Happy Seller" class="img-fluid">
            </div>
          </div>
          <div class="hide-on-desktop">
            <button class="btn btn-success ww-bg-primary-color mt-5 py-3 px-5 fw-semibold w-100"
              onclick="window.location.href='{{ urlGen()->searchWithoutQuery() }}'">{{ t('list_free_cars.button_text') }}</button>
          </div>
        </div>
      </section> --}}
<div id="customCarousel" class="carousel slide carousel-dark" data-bs-ride="carousel">
  <!-- Carousel inner -->
  <div class="carousel-inner">
    <!-- Single Slide -->
    <div class="carousel-item active ">
      
      <a href="{{ env('APP_URL') . '/auctionsheet' }}">
		<img class="img-fluid mx-auto d-block" src="images/main-slider-images/WW June Slider 3 new.png" alt="">
	  </a>
    </div>
	  <div class="carousel-item ">
		  @if (!doesGuestHaveAbilityToCreateListings())
                    <button
                        id="book-now"
                        class="book-now-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#quickLogin"
                        style="border:none;background-color:transparent;outline:none;width:100%;padding:0;">
                        <img class="img-fluid mx-auto d-block" src="images/main-slider-images/WW June Slider 2.png" alt="">
                    </button>
                    @else
                        <button style="border:none;background-color:transparent;outline:none;width:100%;padding:0;" id="book-now" class="book-now-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
                             <img class="img-fluid mx-auto d-block" src="images/main-slider-images/WW June Slider 2.png" alt="">
                        </button>
                    @endif
    </div> 
	  <div class="carousel-item ">
      <a href="{{ env('APP_URL') . '/create' }}">
		<img class="img-fluid mx-auto d-block" src="images/main-slider-images/WW June Slider 4.png" alt="">
	  </a>
    </div> 
  </div>

 <!-- Previous Button -->
<button class="carousel-control-prev " type="button" data-bs-target="#customCarousel" data-bs-slide="prev">
  <span class="carousel-control-prev-icon custom-carousel-btn" aria-hidden="true"></span>
  <span class="visually-hidden">Previous</span>
</button>

<!-- Next Button -->
<button class="carousel-control-next " type="button" data-bs-target="#customCarousel" data-bs-slide="next">
  <span class="carousel-control-next-icon custom-carousel-btn" aria-hidden="true"></span>
  <span class="visually-hidden">Next</span>
</button>
</div>

<!-- <section class="container py-2 mb-10">
	<div class="row align-items-stretch">
		<div
			class="col-lg-7 col1-mr-gap position-relative bg-light d-flex align-items-center show-on-mobile hide-on-desktop">
			<div class="p-4 p-md-5 text-dark rounded w-100 text-center">
				<h1 class="fw-bold font-size-16">{{ t('looking_new_cars.heading') }}</h1>
				<h2 class="fw-bold font-size-16">{{ t('looking_new_cars.subheading') }}</h2>
				<p class="fw-normal font-size-14">{{ t('looking_new_cars.detail') }}</p>

				<button class="btn btn-success ww-bg-primary-color mt-3 py-2 px-5 fw-semibold"
					onclick="window.location.href='{{ urlGen()->searchWithoutQuery() }}'">{{ t('looking_new_cars.button') }}</button>


			</div>
		</div>

		<div
			class="col-lg-7 col1-mr-gap position-relative bg-light d-flex align-items-center show-on-desktop hide-on-mobile">
			<div class="p-4 p-md-5 text-dark rounded w-100">
				<h1 class="fw-bold">{{ t('looking_new_cars.heading') }}</h1>
				<h2 class="fw-bold">{{ t('looking_new_cars.subheading') }}</h2>
				<p class="fw-normal">{{ t('looking_new_cars.detail') }}</p>

				<button class="btn btn-success ww-bg-primary-color mt-3 py-2 px-5 fw-semibold"
					onclick="window.location.href='{{ urlGen()->searchWithoutQuery() }}'">{{ t('looking_new_cars.button') }}</button>


			</div>
		</div>

		<div
			class="col-lg-5 col1-ml-gap position-relative text-center text-lg-start mt-4 mt-lg-0 d-flex align-items-center">
			<div class="w-100">
				<img src="https://i.postimg.cc/pXSh6R9n/Group-336250.png" alt="Car with Happy Seller"
					class="w-100 rounded">
			</div>
		</div>
	</div>
</section> -->




<div class="container{{ $hideOnMobile }}">
	<div class="col-12 layout-section mt-3">
		<div class="row row-featured row-featured-category mb-5 mt-md-5 pt-md-5">

			<div class="text-success font-bols fw-bold pb-0 text-center" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">{{ t('Browse by') }} <span
					class="fw-bold">{{ t('category') }}</span></div>
			<h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{ t('big_deals_heading') }}</h2>

			<div class="text-dark mb-2 text-center pb-md-2">
				<a href="/search" class="color-gray-1">
					{{ t('View more') }} <i class="bi bi-chevron-right"></i>
					<!-- <i class="fa-solid fa-bars"></i> -->
				</a>
			</div>

			<div class="row align-items-stretch bg-light">
				<!-- Left Side - Dark Box with Background Image (60%) -->
				<div class="col-lg-5 col1-mr-gap position-relative bg-light d-flex align-items-center">
					<div class="p-4 p-md-5 text-dark rounded w-100 text-center hide-on-desktop show-on-mobile">
						<h2 class="fw-bold font-size-16 ">{{ t('category_deals.heading') }}</h2>
						<p class="fw-normal font-size-14 ">{{ t('category_deals.details') }}</p>

						<button class="btn btn-success m-auto ww-bg-primary-color mt-3 py-2 px-5 fw-semibold"
							onclick="window.location.href='{{ urlGen()->searchWithoutQuery() }}'">{{ t('category_deals.button') }}</button>


					</div>
					<div class="p-4 p-md-5 text-dark rounded w-100 show-on-desktop hide-on-mobile">
						<div class="fw-bold" style="font-size: 24px;font-family: Roboto, Helvetica, Arial, sans-serif; line-height: 24px; padding-bottom: 15px;">{{ t('category_deals.heading') }}</div>
						<p class="fw-normal">{{ t('category_deals.details') }}</p>

						<button class="btn btn-success ww-bg-primary-color mt-3 py-2 px-5 fw-semibold"
							onclick="window.location.href='{{ urlGen()->searchWithoutQuery() }}'">{{ t('category_deals.button') }}</button>

					</div>
				</div>

				<!-- Right Side - Stats and Image (40%) -->
				<div
					class="col-lg-7 l-4 position-relative text-center text-lg-start mt-4 mt-lg-0 d-flex align-items-center">
					<div class="col-12">
						@if ($catDisplayType == 'c_picture_list')

							@include('front.sections.home.categories.c-picture-list')
						@elseif ($catDisplayType == 'c_bigIcon_list')
							@include('front.sections.home.categories.c-big-icon-list')
						@elseif (in_array($catDisplayType, ['cc_normal_list', 'cc_normal_list_s']))
							@include('front.sections.home.categories.cc-normal-list')
						@elseif (in_array($catDisplayType, ['c_normal_list', 'c_border_list']))
							@include('front.sections.home.categories.c-normal-list')
						@else

							{{-- Called only when issue occurred --}}
							@include('front.sections.home.categories.c-big-icon-list')
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@include('front.sections.home.inspection')

@section('before_scripts')
@parent
@if ($maxSubCats >= 0)
	<script>
		var maxSubCats = {{ $maxSubCats }};
	</script>
@endif
@endsection