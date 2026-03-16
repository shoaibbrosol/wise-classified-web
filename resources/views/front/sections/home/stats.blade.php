@php
    $sectionOptions = $statsOptions ?? [];
    $sectionData ??= [];
    $stats = (array) data_get($sectionData, 'count');

    $iconPosts = $sectionOptions['icon_count_listings'] ?? 'bi bi-megaphone';
    $iconUsers = $sectionOptions['icon_count_users'] ?? 'bi bi-people';
    $iconLocations = $sectionOptions['icon_count_locations'] ?? 'bi bi-geo-alt';
    $prefixPosts = $sectionOptions['prefix_count_listings'] ?? '';
    $suffixPosts = $sectionOptions['suffix_count_listings'] ?? '';
    $prefixUsers = $sectionOptions['prefix_count_users'] ?? '';
    $suffixUsers = $sectionOptions['suffix_count_users'] ?? '';
    $prefixLocations = $sectionOptions['prefix_count_locations'] ?? '';
    $suffixLocations = $sectionOptions['suffix_count_locations'] ?? '';
    $disableCounterUp = $sectionOptions['disable_counter_up'] ?? false;
    $counterUpDelay = $sectionOptions['counter_up_delay'] ?? 10;
    $counterUpTime = $sectionOptions['counter_up_time'] ?? 2000;
    $hideOnMobile = (data_get($sectionOptions, 'hide_on_mobile') == '1') ? ' hidden-sm' : '';
    $carouselEl = '_' . createRandomString(3);

@endphp
@php
    $reviews = [
        [
            'stars' => '★★★★★',
            'title' => 'Bought a refurbished iPhone X Max',
            'content' => '“Wise Wheels is a game changer! The platform is super-easy to use and I found so many options for cars in my budget. I would highly recommend it to anyone who is looking for a trustworthy marketplace in Pakistan.”',
            'image' => 'https://i.postimg.cc/yxf7dJjt/Mask-group.png',
            'name' => 'Ayesha Khan',
            'role' => 'Retired Headmistress High School'
        ],
        [
            'stars' => '★★★★★',
            'title' => 'Bought a refurbished Samsung Galaxy S10',
            'content' => '““I was doubtful at first, but Wise Wheels Pakistan exceeded my expectations. It’s a reliable platform with verified listings, making it easy for buyers & sellers”',
            'image' => 'https://i.postimg.cc/yxf7dJjt/Mask-group.png',
            'name' => 'Ahmad Raza',
            'role' => 'Branch Manager BOP, Pakistan'
        ],
        [
            'stars' => '★★★★★',
            'title' => 'Bought a refurbished MacBook Pro',
            'content' => '“I recently listed my car on Wise Wheels, and it was sold within just a few days. The platform was super-easy to use and I got genuine buyers contacting me. It was a tremendous experience and I got a fresh deal. I would highly recommend other sellers in my community as well”',
            'image' => 'https://i.postimg.cc/yxf7dJjt/Mask-group.png',
            'name' => 'Khuram Javed',
            'role' => 'Unique Car Dealers- Pakistan'
        ]
    ];


@endphp

@include('front.sections.spacer', ['hideOnMobile' => $hideOnMobile])
<style>
    .card-hover {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        height: 100%;
    }

    .card {
        background-color: white !important;
        box-shadow: none !important;
    }

    .card-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0);
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s ease, background 0.3s ease;
    }

    .card-hover:hover .overlay {
        background: rgba(0, 0, 0, 0.5);
        opacity: 1;
    }

    .overlay a {
        font-size: 18px;
        font-weight: bold;
    }


    @media (max-width: 768px) {

        .col-md-6,
        .col-md-3 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .card-img {
            height: 200px;
        }
    }

    .circle-with-border1 {
        width: 20px;
        height: 20px;
        border: 2px solid #000;
        /* Change the color to your desired border color */
        padding: 5px;
        /* Adjust the padding as needed */
        display: flex;
        justify-content: center;
        align-items: center;
        background-clip: content-box;
        /* Ensures the padding doesn't affect the background */
    }

    .circle-with-border2 {
        width: 20px;
        height: 20px;
        border: 2px solid #1bab6e;
        /* Change the color to your desired border color */
        padding: 5px;
        /* Adjust the padding as needed */
        display: flex;
        justify-content: center;
        align-items: center;
        background-clip: content-box;
        /* Ensures the padding doesn't affect the background */
    }

    /* Reviews Styling */
    .review-card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 10px 20px;
        background: #fff;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
    }

    .review-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .review-stars {
        color: #009f4d;
        font-size: 12px;
    }

    .review-content {
        font-size: 14px;
        color: #555;
    }

    .review-author {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 15px;
    }

    .author-image {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    .author-name {
        font-weight: bold;
        color: #009f4d;
        margin-bottom: 2px;
    }

    .author-role {
        font-size: 12px;
        color: #777;
    }

    .author-initials {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: rgba(0, 0, 0, 0.1);
        /* Transparent-like effect */
        color: #009f4d;
        /* Text color */
        font-weight: bold;
        font-size: 18px;
        opacity: 70%;
        text-transform: uppercase;
    }


    @media (min-width: 992px) {
        .left-section-col {
            margin-left: 4rem;
            margin-right: -9rem;
            position: absolute;
            top: -8rem;
            z-index: 7;
        }

        .tag-float-right {
            float: right;
        }

        .text-float-right {
            text-align: right;
        }

        .c-width-75 {
            width: 75%;
        }
    }

    @media (max-width: 991px) {
        .left-col {
            width: 100%;
        }

        .right-col {
            width: 100%;
        }

        .left-col-mobile {
            margin-top: -4rem !important;
        }

    }


    .custom-carousel-btn{
    background-color: rgba(0, 0, 0,0.5);
    border:none;
    border-radius: 50%;
    padding: 1.2rem;
  }
</style>


<section class=" py-md-5 py-4 mb-10">
    {{-- <div class="row align-items-center mb-0 mb-md-5">

        <!-- Left Side - Image -->
        <div
            class="col-lg-5 col1-ml-gap position-relative text-center text-lg-start mt-4 mt-lg-0 left-col show-on-desktop hide-on-mobile">
            <div class="left-section-col">
                <img src="{{ asset('images/home/second-image-for-car.png') }}" alt="image" />
            </div>

        </div>

        <!-- Right Side - Background Image with Text -->
        <div
            class="col-lg-7 col1-mr-gap position-relative right-sec-bg text-white p-4 p-md-5 right-col hide-on-desktop show-on-mobile">
            <div class="bg-overlay rounded">
                <div class="fw-bold text-white text-float-right font-size-16" style="font-size: 16px;font-family: Roboto, Helvetica, Arial, sans-serif; ">Looking for new car?</div>
                <p class="fw-normal font-size-16 text-float-right">
                    Search over 150,000 vehicles across Pakistan
                </p>
                <ul
                    class="list-unstyled list-unstyled-style p-3 text-float-right c-width-75 tag-float-right font-size-16 mb-5">
                    <p>Choose from thousands of trusted used/new cars, commercial vehicles, and spare parts across
                        Pakistan, from our national network of dealers and individuals.</p>
                </ul>
                <button
                    class="btn btn-success ww-bg-primary-color mt-3 py-2 px-5 fw-semibold tag-float-right show-on-desktop hide-on-mobile"
                    onclick="window.location.href='{{ urlGen()->searchWithoutQuery() }}'">{{ t('list_free_cars.button_text') }}</button>
            </div>



        </div>
        <div
            class="col-lg-5 col1-ml-gap position-relative text-center text-lg-start mt-4 mt-lg-0 left-col left-col-mobile show-on-mobile hide-on-desktop">
            <div class="left-section-col">
                <img src="{{ asset('images/home/second-image-for-car.png') }}" alt="image" />
            </div>

            <button class="btn btn-success ww-bg-primary-color mt-3 py-2 px-5 fw-semibold tag-float-right"
                onclick="window.location.href='{{ urlGen()->searchWithoutQuery() }}'">{{ t('list_free_cars.button_text') }}</button>

        </div>

        <div
            class="col-lg-7 col1-mr-gap position-relative right-sec-bg text-white p-4 p-md-5 right-col show-on-desktop hide-on-mobile">
            <div class="bg-overlay rounded">
                <div class="fw-bold text-white text-float-right" style="font-size: 24px;font-family: Roboto, Helvetica, Arial, sans-serif; ">Looking for new car?</div>
                <p class="fw-normal font-size-16 text-float-right">
                    Search over 150,000 vehicles across Pakistan
                </p>
                <ul class="list-unstyled list-unstyled-style p-3 text-float-right c-width-75 tag-float-right">
                    <p>Choose from thousands of trusted used/new cars, commercial vehicles, and spare parts across
                        Pakistan, from our national network of dealers and individuals.</p>
                </ul>
                <button
                    class="btn btn-success ww-bg-primary-color mt-3 py-2 px-5 fw-semibold tag-float-right show-on-desktop hide-on-mobile"
                    onclick="window.location.href='/posts/create'">{{ t('list_free_cars.button_text') }}</button>
            </div>
        </div>

    </div> --}}
   
<div id="customCarousel1" class="carousel slide carousel-dark" data-bs-ride="carousel">
  <!-- Carousel inner -->
  <div class="carousel-inner">
    <!-- Single Slide -->
    <div class="carousel-item active ">
      
      <a href="{{ env('APP_URL') . '/car-finance' }}">
        <img class="img-fluid mx-auto d-block" src="images/main-slider-images/WW June Slider 1.png" alt="">
      </a>
    </div>
	  <div class="carousel-item ">
      <a href="{{ env('APP_URL') . '/create' }}">
        <img class="img-fluid mx-auto d-block" src="images/main-slider-images/WW June Slider 3.png" alt="">
      </a>
    </div> 
	  <div class="carousel-item ">
      <a href="{{ env('APP_URL') . '/search' }}">
        <img class="img-fluid mx-auto d-block" src="images/main-slider-images/WW June Slider 5.png" alt="">
      </a>
    </div> 
	  
  </div>

  <!-- Controls (Optional, you can remove them since there's only one slide) -->
  <button class="carousel-control-prev" type="button" data-bs-target="#customCarousel1" data-bs-slide="prev">
    <span class="carousel-control-prev-icon custom-carousel-btn" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#customCarousel1" data-bs-slide="next">
    <span class="carousel-control-next-icon custom-carousel-btn" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</section>


{{--<section class="py-md-5 py-1 bg-light">--}}
{{--    <div class="container">--}}
{{--        <div class="mt-5 pb-1">--}}
{{--            <div class="row row-featured row-featured-category">--}}
{{--                <div class="text-success font-bols fw-bold pb-0 text-center" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">{{ t('our_usps.heading') }}</h>--}}
{{--                    <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{ t('our_usps.subheading') }}--}}
{{--                    </h2>--}}
{{--            </div>--}}

{{--            <div class="row justify-content-center position-relative py-md-5 py-4">--}}
{{--                <!-- Left Side (5 Columns) -->--}}

{{--                <div--}}
{{--                    class="col-12 col-md-5 d-flex flex-column align-items-md-end text-md-end pe-md-4 show-on-mobile hide-on-desktop">--}}
{{--                    <!-- First Item -->--}}
{{--                    <div class="d-flex flex-column align-items-end mb-md-5">--}}
{{--                        <div class="d-flex align-items-center justify-content-start justify-content-md-end w-100">--}}
{{--                            <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"--}}
{{--                                style="width: 45px; height: 45px;">--}}
{{--                                <img src="https://i.postimg.cc/xTD8b7mR/material-symbols-verified-outline-rounded.png"--}}
{{--                                    alt="Trusted" width="25">--}}
{{--                            </div>--}}
{{--                            <h3 class="fw-bold font-size-16 mb-0 mt-3">{{ t('our_usps.column1.heading') }}</h3>--}}

{{--                        </div>--}}
{{--                        <p class="text-muted font-size-13">{{ t('our_usps.column1.details') }}--}}
{{--                        </p>--}}
{{--                    </div>--}}

{{--                    <!-- Third Item -->--}}
{{--                    <div class="d-flex flex-column align-items-end mb-md-5 mt-md-5">--}}
{{--                        <div class="d-flex align-items-center justify-content-start justify-content-md-end w-100">--}}
{{--                            <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"--}}
{{--                                style="width: 45px; height: 45px;">--}}
{{--                                <img src="https://i.postimg.cc/fyKbsWbR/Frame-427321712.png" alt="Trusted" width="25">--}}
{{--                            </div>--}}
{{--                            <h3 class="fw-bold font-size-16 mb-0 mt-3">{{ t('our_usps.column2.heading') }}</h3>--}}

{{--                        </div>--}}
{{--                        <p class="text-muted font-size-13">{{ t('our_usps.column2.details') }}</p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div--}}
{{--                    class="col-12 col-md-5 d-flex flex-column align-items-md-end text-md-end pe-md-4 show-on-desktop hide-on-mobile">--}}
{{--                    <!-- First Item -->--}}
{{--                    <div class="d-flex flex-column align-items-end mb-md-5">--}}
{{--                        <div class="d-flex align-items-center justify-content-start justify-content-md-end w-100">--}}

{{--                            <h3 class="fw-bold mb-0 mt-3">{{ t('our_usps.column1.heading') }}</h3>--}}
{{--                            <div class="bg-white p-2 rounded ms-2 d-flex align-items-center justify-content-center"--}}
{{--                                style="width: 45px; height: 45px;">--}}
{{--                                <img src="https://i.postimg.cc/xTD8b7mR/material-symbols-verified-outline-rounded.png"--}}
{{--                                    alt="Trusted" width="25">--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <p class="text-muted font-size-14">{{ t('our_usps.column1.details') }}--}}
{{--                        </p>--}}
{{--                    </div>--}}

{{--                    <!-- Third Item -->--}}
{{--                    <div class="d-flex flex-column align-items-end mb-md-5 mt-md-5">--}}
{{--                        <div class="d-flex align-items-center justify-content-start justify-content-md-end w-100">--}}

{{--                            <h3 class="fw-bold mb-0 mt-3">{{ t('our_usps.column2.heading') }}</h3>--}}
{{--                            <div class="bg-white p-2 rounded ms-2 d-flex align-items-center justify-content-center"--}}
{{--                                style="width: 45px; height: 45px;">--}}
{{--                                <img src="https://i.postimg.cc/fyKbsWbR/Frame-427321712.png" alt="Trusted" width="25">--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <p class="text-muted font-size-14">{{ t('our_usps.column2.details') }}</p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- Middle Column (Timeline) -->--}}
{{--                <div class="col-md-2 d-none d-md-flex flex-column align-items-center" style="height:28rem">--}}
{{--                    <div class="bg-secondary rounded-circle circle-with-border1" style="margin-top: 1.4rem;"></div>--}}
{{--                    <div class="border-start border-secondary flex-grow-1" style="width: 2px;"></div>--}}
{{--                    <div class="bg-success rounded-circle circle-with-border2"></div>--}}
{{--                    <div class="border-start border-secondary flex-grow-1" style="width: 2px;"></div>--}}
{{--                    <div class="bg-secondary rounded-circle circle-with-border1"></div>--}}
{{--                    <div class="border-start border-secondary flex-grow-1" style="width: 2px;"></div>--}}
{{--                    <div class="bg-success rounded-circle circle-with-border2"></div>--}}
{{--                    <div class="border-start border-secondary flex-grow-1" style="width: 2px;"></div>--}}
{{--                </div>--}}


{{--                <div--}}
{{--                    class="col-12 col-md-5 d-flex flex-column align-items-md-start text-md-start ps-md-4 hide-on-desktop show-on-mobile">--}}
{{--                    <!-- Second Item -->--}}
{{--                    <div class="d-flex flex-column align-items-start mb-md-5 mt-md-5">--}}
{{--                        <div class="d-flex align-items-center justify-content-start w-100 mt-md-5 pt-md-4">--}}
{{--                            <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"--}}
{{--                                style="width: 45px; height: 45px;">--}}
{{--                                <img src="https://i.postimg.cc/1zJVGHSz/Frame-427321711.png" alt="Trusted" width="25">--}}
{{--                            </div>--}}
{{--                            <h3 class="fw-bold font-size-16 mb-0 mt-3">{{ t('our_usps.column3.heading') }}</h3>--}}
{{--                        </div>--}}
{{--                        <p class="text-muted font-size-13">{{ t('our_usps.column3.details') }}--}}
{{--                        </p>--}}
{{--                    </div>--}}

{{--                    <!-- Fourth Item -->--}}
{{--                    <div class="d-flex flex-column align-items-start mb-md-5 mt-md-5">--}}
{{--                        <div class="d-flex align-items-center justify-content-start w-100">--}}
{{--                            <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"--}}
{{--                                style="width: 45px; height: 45px;">--}}
{{--                                <img src="https://i.postimg.cc/RVWr4Vhp/Frame-427321713.png" alt="Trusted" width="25">--}}
{{--                            </div>--}}
{{--                            <h3 class="fw-bold font-size-16 mb-0 mt-3">{{ t('our_usps.column4.heading') }}</h3>--}}
{{--                        </div>--}}
{{--                        <p class="text-muted font-size-13">{{ t('our_usps.column4.details') }}--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- Right Side (5 Columns) -->--}}
{{--                <div--}}
{{--                    class="col-12 col-md-5 d-flex flex-column align-items-md-start text-md-start ps-md-4 hide-on-mobile show-on-desktop">--}}
{{--                    <!-- Second Item -->--}}
{{--                    <div class="d-flex flex-column align-items-start mb-md-5 mt-md-5">--}}
{{--                        <div class="d-flex align-items-center justify-content-start w-100 mt-md-5 pt-md-4">--}}
{{--                            <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"--}}
{{--                                style="width: 45px; height: 45px;">--}}
{{--                                <img src="https://i.postimg.cc/1zJVGHSz/Frame-427321711.png" alt="Trusted" width="25">--}}
{{--                            </div>--}}
{{--                            <h3 class="fw-bold mb-0 mt-3">{{ t('our_usps.column3.heading') }}</h3>--}}
{{--                        </div>--}}
{{--                        <p class="text-muted font-size-14">{{ t('our_usps.column3.details') }}--}}
{{--                        </p>--}}
{{--                    </div>--}}

{{--                    <!-- Fourth Item -->--}}
{{--                    <div class="d-flex flex-column align-items-start mb-md-5 mt-md-5">--}}
{{--                        <div class="d-flex align-items-center justify-content-start w-100">--}}
{{--                            <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"--}}
{{--                                style="width: 45px; height: 45px;">--}}
{{--                                <img src="https://i.postimg.cc/RVWr4Vhp/Frame-427321713.png" alt="Trusted" width="25">--}}
{{--                            </div>--}}
{{--                            <h3 class="fw-bold mb-0 mt-3">{{ t('our_usps.column4.heading') }}</h3>--}}
{{--                        </div>--}}
{{--                        <p class="text-muted font-size-14">{{ t('our_usps.column4.details') }}--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}
{{--</section>--}}


<div id="blogs" class="container mb-4">

{{--    <div class="row">--}}
{{--        <div class="mt-5 pb-1">--}}
{{--            <div class="row row-featured row-featured-category">--}}
{{--            <div class="text-success font-bols fw-bold pb-0 text-center" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">{{ t('from_blog.pre_heading') }}</div>--}}
{{--            <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{ t('from_blog.heading') }}</h2>--}}
{{--            <div class="text-dark mb-2 text-center">--}}
{{--                <a href="/blogs" class="color-gray-1">--}}
{{--                    {{ t('from_blog.view_more') }} <i class="bi bi-chevron-right"></i>--}}
{{--                </a>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}


{{--        <div class="col-md-6 col-12">--}}
{{--            <div class="card border-0">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="fw-bold text-dark pb-0 font-size-17 text-truncate" style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">--}}
{{--                        {{ t('from_blog.first_blog.heading') }}--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="position-relative card-hover">--}}
{{--                    <img src="{{ asset('images/petrol-price-image-blod-1.png') }}" class="card-img img-fluid rounded"--}}
{{--                        alt="Car Image">--}}

{{--                    <div class="overlay">--}}
{{--                        <a href="/blogs/petrol-price-in-pakistan-may-rise-up-to-rs-3-47-per-liter/"--}}
{{--                            class="text-white text-decoration-none">{{ t('from_blog.view_more') }} →</a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="card-body">--}}
{{--                    <div class="text-dark pb-0" style="font-weight:600!important;--}}
{{--                    font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">--}}
{{--                        {{ t('from_blog.first_blog.details') }}--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <div class="col-md-3 col-12">--}}
{{--            <div class="card border-0">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="fw-bold text-dark pb-0 font-size-17 text-truncate" style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">--}}
{{--                        {{ t('from_blog.second_blog.heading') }}--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="position-relative card-hover">--}}
{{--                    <img src="{{ asset('images/kia-car-blog-2.png') }}" class="card-img img-fluid rounded"--}}
{{--                        alt="Car Image">--}}
{{--                    <div class="overlay">--}}
{{--                        <a href="/blogs/kia-carnival-facelift-price-in-pakistan-specs-features/"--}}
{{--                            class="text-white text-decoration-none">{{ t('from_blog.view_more') }} →</a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="card-body">--}}
{{--                    <div class="text-dark pb-0" style="font-weight:600!important ;  font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">--}}
{{--                        {{ t('from_blog.second_blog.details') }}</div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <!-- Card 3 -->--}}
{{--        <div class="col-md-3 col-12">--}}
{{--            <div class="card border-0">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="fw-bold text-dark pb-0 font-size-17 text-truncate" style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">--}}
{{--                        {{ t('from_blog.second_blog.heading') }}--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="position-relative card-hover">--}}
{{--                    <img src="{{ asset('images/hundai-car-blog-3.png') }}" class="card-img img-fluid rounded"--}}
{{--                        alt="Car Image">--}}
{{--                    <div class="overlay">--}}
{{--                        <a href="/blogs/hyundai-sonata-n-line-vs-sonata-2-5/"--}}
{{--                            class="text-white text-decoration-none">{{ t('from_blog.view_more') }} →</a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="card-body">--}}
{{--                    <div class="text-dark pb-0" style="font-weight:600!important ;  font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">--}}
{{--                        {{ t('from_blog.third_blog.details') }}</div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <div class="my-5">--}}
{{--        <div class="row gy-4 d-flex align-items-stretch">--}}
{{--            <div class="mt-5 pb-1">--}}
{{--                <div class="row row-featured row-featured-category">--}}
{{--                    <div class="text-success font-bold fw-bold pb-0 text-center" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">{{t('testimonials.pre_heading')}}</div>--}}
{{--                    <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{t('testimonials.heading')}}</h2>--}}
{{--                    <div class="text-dark mb-2 text-center">--}}
{{--                        <a href="" class="color-gray-1">--}}
{{--                            {{ t('testimonials.view_all') }} <i class="bi bi-chevron-right"></i>--}}
{{--                            <!-- <i class="fa-solid fa-bars"></i> -->--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}

{{--            <!-- <div class="relative content clearfix">--}}
{{--					--}}
{{--					<div class="large-12 columns">--}}
{{--						<div class="no-margin featured-list-slider {{ $carouselEl }} owl-carousel owl-theme">--}}
{{--						@foreach($reviews as $review)--}}
{{--                <div class="item">--}}
{{--                <div class="review-card">--}}
{{--                    <div class="review-header">--}}
{{--                        <div class="review-stars">{{ $review['stars'] }}</div>--}}
{{--                    </div>--}}
{{--                    <h5 class="fw-bold">{{ $review['title'] }}</h5>--}}
{{--                    <p class="review-content">{{ $review['content'] }}</p>--}}
{{--                    <div class="review-author">--}}
{{--                        <img src="{{ $review['image'] }}" alt="Reviewer Image" class="author-image">--}}
{{--                        <div>--}}
{{--                            <p class="author-name">{{ $review['name'] }}</p>--}}
{{--                            <p class="author-role mb-0 font-size-13">{{ $review['role'] }}</p>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--            </div>--}}
{{--                </div>--}}
{{--            @endforeach--}}
{{--						</div>--}}
{{--					</div>--}}
{{--		--}}
{{--				</div> -->--}}


{{--            <div class="row d-flex align-items-stretch">--}}
{{--                <div class="col-md-4 col-sm-6 col-12 d-flex my-2 my-md-0">--}}
{{--                    <div class="review-card flex-grow-1 d-flex flex-column">--}}
{{--                        <div class="review-header">--}}
{{--                            <div class="review-stars">★★★★★</div>--}}
{{--                        </div>--}}
{{--                        <p class="review-content flex-grow-1">{{t('testimonials_reviews.review1.review')}}</p>--}}
{{--                        <div class="review-author d-flex align-items-center">--}}
{{--                            <div class="author-initials d-flex align-items-center justify-content-center">--}}
{{--                                {{ strtoupper(substr('Ayesha Khan', 0, 1)) }}--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <p class="author-name font-size-16">--}}
{{--                                    {{t('testimonials_reviews.review1.author_name')}}--}}
{{--                                </p>--}}
{{--                                <p class="author-role mb-0 font-size-13">--}}
{{--                                    {{t('testimonials_reviews.review1.position')}}--}}
{{--                                </p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-md-4 col-sm-6 col-12 d-flex my-2 my-md-0">--}}
{{--                    <div class="review-card flex-grow-1 d-flex flex-column">--}}
{{--                        <div class="review-header">--}}
{{--                            <div class="review-stars">★★★★★</div>--}}
{{--                        </div>--}}
{{--                        <p class="review-content flex-grow-1">{{t('testimonials_reviews.review2.review')}}</p>--}}
{{--                        <div class="review-author d-flex align-items-center">--}}
{{--                            <div class="author-initials d-flex align-items-center justify-content-center">--}}
{{--                                {{ strtoupper(substr('Ahmad Raza', 0, 1)) }}--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <p class="author-name font-size-16">--}}
{{--                                    {{t('testimonials_reviews.review2.author_name')}}--}}
{{--                                </p>--}}
{{--                                <p class="author-role mb-0 font-size-13">--}}
{{--                                    {{t('testimonials_reviews.review2.position')}}--}}
{{--                                </p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-md-4 col-sm-6 col-12 d-flex my-2 my-md-0">--}}
{{--                    <div class="review-card flex-grow-1 d-flex flex-column">--}}
{{--                        <div class="review-header">--}}
{{--                            <div class="review-stars">★★★★★</div>--}}
{{--                        </div>--}}
{{--                        <p class="review-content flex-grow-1">{{t('testimonials_reviews.review3.review')}}</p>--}}
{{--                        <div class="review-author d-flex align-items-center">--}}
{{--                            <div class="author-initials d-flex align-items-center justify-content-center">--}}
{{--                                {{ strtoupper(substr('Khuram Javed', 0, 1)) }}--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <p class="author-name font-size-16">--}}
{{--                                    {{t('testimonials_reviews.review3.author_name')}}--}}
{{--                                </p>--}}
{{--                                <p class="author-role mb-0 font-size-13">--}}
{{--                                    {{t('testimonials_reviews.review3.position')}}--}}
{{--                                </p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}

{{--        </div>--}}
{{--    </div>--}}
    <div class="container my-5">
        <h2 class="fw-600">{{ t('seo_data.heading') }}</h2>

        <div class="row">
            <div class="col-12 mb-4">
                <p class="font-size-14 fw-500">{{ t('seo_data.details1') }}</p>
                <p class="font-size-14 fw-500">{{ t('seo_data.details2') }}</p>
            </div>

            <div class="col-md-6 col-lg-6 mb-4">
                <h3 class="text-dark fw-500 opacity-75">{{ t('seo_data.column1.heading') }}</h3>
                <p class="font-size-14 fw-normal">{{ t('seo_data.column1.details') }}</p>
            </div>

            <div class="col-md-6 col-lg-6 mb-4">
                <h3 class="text-dark fw-500 opacity-75">{{ t('seo_data.column2.heading') }}</h3>
                <p class="font-size-14 fw-normal">{{ t('seo_data.column2.details') }}</p>
            </div>

            <div class="col-md-6 col-lg-6 mb-4">
                <h3 class="text-dark fw-500 opacity-75">{{ t('seo_data.column3.heading') }}</h3>
                <p class="font-size-14 fw-normal">{{ t('seo_data.column3.details') }}</p>
            </div>

            <div class="col-md-6 col-lg-6 mb-4">
                <h3 class="text-dark fw-500 opacity-75">{{ t('seo_data.column4.heading') }}</h3>
                <p class="font-size-14 fw-normal">{{ t('seo_data.column4.details') }}</p>
            </div>

            <div class="col-md-6 col-lg-6">
                <h3 class="text-dark fw-500 opacity-75">{{ t('seo_data.column5.heading') }}</h3>
                <p class="font-size-14 fw-normal">{{ t('seo_data.column5.details') }}</p>
            </div>

            <div class="col-12 mb-4">
                <p>{{ t('seo_data.details3') }}</p>
            </div>
        </div>

        <div class="fw-500 mt-4 text-center" style="font-size: 16px;font-family: Roboto, Helvetica, Arial, sans-serif; line-height: 18px;">{{ t('seo_data.details4') }}</div>
    </div>

    <!-- <div class="container{{ $hideOnMobile }}">

	<div class="page-info page-info-lite rounded">
		<div class="section-promo">

		<div class="my-5">
    <div class="row justify-content-center text-center">
        <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div>
                <img src="https://i.postimg.cc/N00xF4dy/Vector.png" alt="Trusted" class="mb-1" width="25">
                <h3 class="fw-bold text-dark">470+</h5>
                <p class="text-dark">Trusted Sellers</p>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div>
            <img src="https://i.postimg.cc/N00xF4dy/Vector.png" alt="Trusted" class="mb-1" width="25">
                <h3 class="fw-bold text-dark">470+</h5>
                <p class="text-dark">Trusted Sellers</p>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div>
                <img src="https://i.postimg.cc/N00xF4dy/Vector.png" alt="Trusted" class="mb-1" width="25">
                <h3 class="fw-bold text-dark">470+</h5>
                <p class="text-dark">Trusted Sellers</p>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div>
            <img src="https://i.postimg.cc/N00xF4dy/Vector.png" alt="Trusted" class="mb-1" width="25">
                <h3 class="fw-bold text-dark">470+</h5>
                <p class="text-dark">Trusted Sellers</p>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div>
                <img src="https://i.postimg.cc/N00xF4dy/Vector.png" alt="Trusted" class="mb-1" width="25">
                <h3 class="fw-bold text-dark">470+</h5>
                <p class="text-dark">Trusted Sellers</p>
            </div>
        </div>
    </div>
</div>




			<div class="row">
				
				<div class="col-sm-4 col-12">
					<div class="iconbox-wrap">
						<div class="iconbox">
							<div class="iconbox-wrap-icon">
								<i class="{{ $iconPosts }}"></i>
							</div>
							<div class="iconbox-wrap-content">
								<h5>
									@if (!empty($prefixPosts))<span>{{ $prefixPosts }}</span>@endif
									<span class="counter">{{ (int)data_get($stats, 'posts') }}</span>
									@if (!empty($suffixPosts))<span>{{ $suffixPosts }}</span>@endif
								</h5>
								<div class="iconbox-wrap-text">{{ t('classified_ads') }}</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-sm-4 col-12">
					<div class="iconbox-wrap">
						<div class="iconbox">
							<div class="iconbox-wrap-icon">
								<i class="{{ $iconUsers }}"></i>
							</div>
							<div class="iconbox-wrap-content">
								<h5>
									@if (!empty($prefixUsers))<span>{{ $prefixUsers }}</span>@endif
									<span class="counter">{{ (int)data_get($stats, 'users') }}</span>
									@if (!empty($suffixUsers))<span>{{ $suffixUsers }}</span>@endif
								</h5>
								<div class="iconbox-wrap-text">{{ t('Trusted Sellers') }}</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-sm-4 col-12">
					<div class="iconbox-wrap">
						<div class="iconbox">
							<div class="iconbox-wrap-icon">
								<i class="{{ $iconLocations }}"></i>
							</div>
							<div class="iconbox-wrap-content">
								<h5>
									@if (!empty($prefixLocations))<span>{{ $prefixLocations }}</span>@endif
									<span class="counter">{{ (int)data_get($stats, 'locations') }}</span>
									@if (!empty($suffixLocations))<span>{{ $suffixLocations }}</span>@endif
								</h5>
								<div class="iconbox-wrap-text">{{ t('locations') }}</div>
							</div>
						</div>
					</div>
				</div>
	
			</div>
		</div>
	</div>
</div> -->

    @section('after_scripts')
    @parent
    <script>
        onDocumentReady((event) => {
            { { --Check if RTL or LTR-- } }
            let isRTLEnabled = (document.documentElement.getAttribute('dir') === 'rtl');

            { { --Carousel Parameters-- } }
            {
                {
                    --Documentation: https://owlcarousel2.github.io/OwlCarousel2/ --}}
                    let carouselItems = {{ 0 }};
                    let carouselAutoplay = {{ data_get($sectionOptions, 'autoplay') ?? 'false' }};
                    let carouselAutoplayTimeout = {{ (int) (data_get($sectionOptions, 'autoplay_timeout') ?? 1500) }};
                    let carouselLang = {
                        'navText': {
                            'prev': "{{ t('prev') }}",
                            'next': "{{ t('next') }}"
                        }
                    };

                    { { --Featured Listings Carousel-- } }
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
                            items: 3,
                            nav: false,
                            loop: (carouselItems > 2)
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
    @if (!isset($disableCounterUp) || !$disableCounterUp)
        <script>
            onDocumentReady((event) => {
                const counterUp = window.counterUp.default;
                const counterEl = document.querySelector('.counter');
                if (counterEl) {
                    counterUp(counterEl, {
                        duration: {{ $counterUpTime }},
                        delay: {{ $counterUpDelay }}
                                        });
                }
            });
        </script>
    @endif
    @endsection