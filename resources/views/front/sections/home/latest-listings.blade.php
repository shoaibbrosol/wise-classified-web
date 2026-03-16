@php
	$sectionOptions = $latestListingsOptions ?? [];
	$sectionData ??= [];
	$widget = (array)data_get($sectionData, 'latest');
	$widgetType = (data_get($sectionOptions, 'items_in_carousel') == '1') ? 'carousel' : 'normal';
@endphp
@include('front.search.inc.posts.widget.' . $widgetType, [
	'widget'         => $widget,
	'sectionOptions' => $sectionOptions
])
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
</style>
<section class="py-md-5 py-1 bg-light" style="margin-top: 2%">
    <div class="container">
        <div class="mt-5 pb-1">
            <div class="row row-featured row-featured-category">
                <div class="text-success font-bols fw-bold pb-0 text-center" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">{{ t('our_usps.heading') }}</h>
                    <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{ t('our_usps.subheading') }}
                    </h2>
                </div>

                <div class="row justify-content-center position-relative py-md-5 py-4">
                    <!-- Left Side (5 Columns) -->

                    <div
                            class="col-12 col-md-5 d-flex flex-column align-items-md-end text-md-end pe-md-4 show-on-mobile hide-on-desktop">
                        <!-- First Item -->
                        <div class="d-flex flex-column align-items-end mb-md-5">
                            <div class="d-flex align-items-center justify-content-start justify-content-md-end w-100">
                                <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"
                                     style="width: 45px; height: 45px;">
                                    <img src="https://i.postimg.cc/xTD8b7mR/material-symbols-verified-outline-rounded.png"
                                         alt="Trusted" width="25">
                                </div>
                                <h3 class="fw-bold font-size-16 mb-0 mt-3">{{ t('our_usps.column1.heading') }}</h3>

                            </div>
                            <p class="text-muted font-size-13">{{ t('our_usps.column1.details') }}
                            </p>
                        </div>

                        <!-- Third Item -->
                        <div class="d-flex flex-column align-items-end mb-md-5 mt-md-5">
                            <div class="d-flex align-items-center justify-content-start justify-content-md-end w-100">
                                <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"
                                     style="width: 45px; height: 45px;">
                                    <img src="https://i.postimg.cc/fyKbsWbR/Frame-427321712.png" alt="Trusted" width="25">
                                </div>
                                <h3 class="fw-bold font-size-16 mb-0 mt-3">{{ t('our_usps.column2.heading') }}</h3>

                            </div>
                            <p class="text-muted font-size-13">{{ t('our_usps.column2.details') }}</p>
                        </div>
                    </div>

                    <div
                            class="col-12 col-md-5 d-flex flex-column align-items-md-end text-md-end pe-md-4 show-on-desktop hide-on-mobile">
                        <!-- First Item -->
                        <div class="d-flex flex-column align-items-end mb-md-5">
                            <div class="d-flex align-items-center justify-content-start justify-content-md-end w-100">

                                <h3 class="fw-bold mb-0 mt-3">{{ t('our_usps.column1.heading') }}</h3>
                                <div class="bg-white p-2 rounded ms-2 d-flex align-items-center justify-content-center"
                                     style="width: 45px; height: 45px;">
                                    <img src="https://i.postimg.cc/xTD8b7mR/material-symbols-verified-outline-rounded.png"
                                         alt="Trusted" width="25">
                                </div>
                            </div>
                            <p class="text-muted font-size-14">{{ t('our_usps.column1.details') }}
                            </p>
                        </div>

                        <!-- Third Item -->
                        <div class="d-flex flex-column align-items-end mb-md-5 mt-md-5">
                            <div class="d-flex align-items-center justify-content-start justify-content-md-end w-100">

                                <h3 class="fw-bold mb-0 mt-3">{{ t('our_usps.column2.heading') }}</h3>
                                <div class="bg-white p-2 rounded ms-2 d-flex align-items-center justify-content-center"
                                     style="width: 45px; height: 45px;">
                                    <img src="https://i.postimg.cc/fyKbsWbR/Frame-427321712.png" alt="Trusted" width="25">
                                </div>
                            </div>
                            <p class="text-muted font-size-14">{{ t('our_usps.column2.details') }}</p>
                        </div>
                    </div>

                    <!-- Middle Column (Timeline) -->
                    <div class="col-md-2 d-none d-md-flex flex-column align-items-center" style="height:28rem">
                        <div class="bg-secondary rounded-circle circle-with-border1" style="margin-top: 1.4rem;"></div>
                        <div class="border-start border-secondary flex-grow-1" style="width: 2px;"></div>
                        <div class="bg-success rounded-circle circle-with-border2"></div>
                        <div class="border-start border-secondary flex-grow-1" style="width: 2px;"></div>
                        <div class="bg-secondary rounded-circle circle-with-border1"></div>
                        <div class="border-start border-secondary flex-grow-1" style="width: 2px;"></div>
                        <div class="bg-success rounded-circle circle-with-border2"></div>
                        <div class="border-start border-secondary flex-grow-1" style="width: 2px;"></div>
                    </div>


                    <div
                            class="col-12 col-md-5 d-flex flex-column align-items-md-start text-md-start ps-md-4 hide-on-desktop show-on-mobile">
                        <!-- Second Item -->
                        <div class="d-flex flex-column align-items-start mb-md-5 mt-md-5">
                            <div class="d-flex align-items-center justify-content-start w-100 mt-md-5 pt-md-4">
                                <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"
                                     style="width: 45px; height: 45px;">
                                    <img src="https://i.postimg.cc/1zJVGHSz/Frame-427321711.png" alt="Trusted" width="25">
                                </div>
                                <h3 class="fw-bold font-size-16 mb-0 mt-3">{{ t('our_usps.column3.heading') }}</h3>
                            </div>
                            <p class="text-muted font-size-13">{{ t('our_usps.column3.details') }}
                            </p>
                        </div>

                        <!-- Fourth Item -->
                        <div class="d-flex flex-column align-items-start mb-md-5 mt-md-5">
                            <div class="d-flex align-items-center justify-content-start w-100">
                                <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"
                                     style="width: 45px; height: 45px;">
                                    <img src="https://i.postimg.cc/RVWr4Vhp/Frame-427321713.png" alt="Trusted" width="25">
                                </div>
                                <h3 class="fw-bold font-size-16 mb-0 mt-3">{{ t('our_usps.column4.heading') }}</h3>
                            </div>
                            <p class="text-muted font-size-13">{{ t('our_usps.column4.details') }}
                            </p>
                        </div>
                    </div>

                    <!-- Right Side (5 Columns) -->
                    <div
                            class="col-12 col-md-5 d-flex flex-column align-items-md-start text-md-start ps-md-4 hide-on-mobile show-on-desktop">
                        <!-- Second Item -->
                        <div class="d-flex flex-column align-items-start mb-md-5 mt-md-5">
                            <div class="d-flex align-items-center justify-content-start w-100 mt-md-5 pt-md-4">
                                <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"
                                     style="width: 45px; height: 45px;">
                                    <img src="https://i.postimg.cc/1zJVGHSz/Frame-427321711.png" alt="Trusted" width="25">
                                </div>
                                <h3 class="fw-bold mb-0 mt-3">{{ t('our_usps.column3.heading') }}</h3>
                            </div>
                            <p class="text-muted font-size-14">{{ t('our_usps.column3.details') }}
                            </p>
                        </div>

                        <!-- Fourth Item -->
                        <div class="d-flex flex-column align-items-start mb-md-5 mt-md-5">
                            <div class="d-flex align-items-center justify-content-start w-100">
                                <div class="bg-white p-2 rounded me-2 d-flex align-items-center justify-content-center"
                                     style="width: 45px; height: 45px;">
                                    <img src="https://i.postimg.cc/RVWr4Vhp/Frame-427321713.png" alt="Trusted" width="25">
                                </div>
                                <h3 class="fw-bold mb-0 mt-3">{{ t('our_usps.column4.heading') }}</h3>
                            </div>
                            <p class="text-muted font-size-14">{{ t('our_usps.column4.details') }}
                            </p>
                        </div>
                    </div>
                </div>

            </div></div></div>
</section>
<div id="blogs" class="container mb-4">
    <div class="row">
        <div class="mt-5 pb-1">
            <div class="row row-featured row-featured-category">
                <div class="text-success font-bols fw-bold pb-0 text-center" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">{{ t('from_blog.pre_heading') }}</div>
                <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{ t('from_blog.heading') }}</h2>
                <div class="text-dark mb-2 text-center">
                    <a href="/blogs" class="color-gray-1">
                        {{ t('from_blog.view_more') }} <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>

        </div>


        <div class="col-md-6 col-12">
            <div class="card border-0">
                <div class="card-body">
                    <div class="fw-bold text-dark pb-0 font-size-17 text-truncate" style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                        {{ t('from_blog.first_blog.heading') }}
                    </div>
                </div>
                <div class="position-relative card-hover">
                    <img src="{{ asset('images/petrol-price-image-blod-1.png') }}" class="card-img img-fluid rounded"
                         alt="Car Image">

                    <div class="overlay">
                        <a href="/blogs/petrol-price-in-pakistan-may-rise-up-to-rs-3-47-per-liter/"
                           class="text-white text-decoration-none">{{ t('from_blog.view_more') }} →</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-dark pb-0" style="font-weight:600!important;
                    font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                        {{ t('from_blog.first_blog.details') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-12">
            <div class="card border-0">
                <div class="card-body">
                    <div class="fw-bold text-dark pb-0 font-size-17 text-truncate" style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                        {{ t('from_blog.second_blog.heading') }}
                    </div>
                </div>
                <div class="position-relative card-hover">
                    <img src="{{ asset('images/kia-car-blog-2.png') }}" class="card-img img-fluid rounded"
                         alt="Car Image">
                    <div class="overlay">
                        <a href="/blogs/kia-carnival-facelift-price-in-pakistan-specs-features/"
                           class="text-white text-decoration-none">{{ t('from_blog.view_more') }} →</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-dark pb-0" style="font-weight:600!important ;  font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                        {{ t('from_blog.second_blog.details') }}</div>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-3 col-12">
            <div class="card border-0">
                <div class="card-body">
                    <div class="fw-bold text-dark pb-0 font-size-17 text-truncate" style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                        {{ t('from_blog.second_blog.heading') }}
                    </div>
                </div>
                <div class="position-relative card-hover">
                    <img src="{{ asset('images/hundai-car-blog-3.png') }}" class="card-img img-fluid rounded"
                         alt="Car Image">
                    <div class="overlay">
                        <a href="/blogs/hyundai-sonata-n-line-vs-sonata-2-5/"
                           class="text-white text-decoration-none">{{ t('from_blog.view_more') }} →</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-dark pb-0" style="font-weight:600!important ;  font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                        {{ t('from_blog.third_blog.details') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="my-5">
        <div class="row gy-4 d-flex align-items-stretch">
            <div class="mt-5 pb-1">
                <div class="row row-featured row-featured-category">
                    <div class="text-success font-bold fw-bold pb-0 text-center" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">{{t('testimonials.pre_heading')}}</div>
                    <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{t('testimonials.heading')}}</h2>
                    <div class="text-dark mb-2 text-center">
                        <a href="" class="color-gray-1">
                            {{ t('testimonials.view_all') }} <i class="bi bi-chevron-right"></i>
                            <!-- <i class="fa-solid fa-bars"></i> -->
                        </a>
                    </div>
                </div>

            </div>


            <div class="row d-flex align-items-stretch">
                <div class="col-md-4 col-sm-6 col-12 d-flex my-2 my-md-0">
                    <div class="review-card flex-grow-1 d-flex flex-column">
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                        </div>
                        <p class="review-content flex-grow-1">{{t('testimonials_reviews.review1.review')}}</p>
                        <div class="review-author d-flex align-items-center">
                            <div class="author-initials d-flex align-items-center justify-content-center">
                                {{ strtoupper(substr('Ayesha Khan', 0, 1)) }}
                            </div>
                            <div>
                                <p class="author-name font-size-16">
                                    {{t('testimonials_reviews.review1.author_name')}}
                                </p>
                                <p class="author-role mb-0 font-size-13">
                                    {{t('testimonials_reviews.review1.position')}}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12 d-flex my-2 my-md-0">
                    <div class="review-card flex-grow-1 d-flex flex-column">
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                        </div>
                        <p class="review-content flex-grow-1">{{t('testimonials_reviews.review2.review')}}</p>
                        <div class="review-author d-flex align-items-center">
                            <div class="author-initials d-flex align-items-center justify-content-center">
                                {{ strtoupper(substr('Ahmad Raza', 0, 1)) }}
                            </div>
                            <div>
                                <p class="author-name font-size-16">
                                    {{t('testimonials_reviews.review2.author_name')}}
                                </p>
                                <p class="author-role mb-0 font-size-13">
                                    {{t('testimonials_reviews.review2.position')}}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12 d-flex my-2 my-md-0">
                    <div class="review-card flex-grow-1 d-flex flex-column">
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                        </div>
                        <p class="review-content flex-grow-1">{{t('testimonials_reviews.review3.review')}}</p>
                        <div class="review-author d-flex align-items-center">
                            <div class="author-initials d-flex align-items-center justify-content-center">
                                {{ strtoupper(substr('Khuram Javed', 0, 1)) }}
                            </div>
                            <div>
                                <p class="author-name font-size-16">
                                    {{t('testimonials_reviews.review3.author_name')}}
                                </p>
                                <p class="author-role mb-0 font-size-13">
                                    {{t('testimonials_reviews.review3.position')}}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>