@extends('front.layouts.master')
@section('content')
    @php
        $og = new class {
            public function renderTags()
            {
                return ''; // Return an empty string or default OG tags if needed
            }
        };
    @endphp
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        .nav-bar {
            display: flex;
            background-color: black;
            justify-content: space-between;
            padding: 1.5rem;
        }

        .car-name {
            font-size: 14px;
            font-weight: 700;
            color: #1bab6e;
        }

        .nav-options {
            color: white;
            display: flex;
            list-style-type: none;
            padding: 0;
            margin: 0;
            gap: 2rem;

        }

        .nav-options>li {
            font-size: 14px;
            font-weight: 500;
        }

        .bread-crumb {
            font-size: 14px;
            font-weight: 400;
            color: #222222;
            padding-block: 1rem;
        }

        .hero-section {
            padding-inline: 1.5rem;
            margin-block: 1rem;
        }

        .tagline-car {
            font-size: 32px;
            font-weight: 700;
            color: #222;
        }

        .thumb-carousel img {
            cursor: pointer;
            margin-bottom: 10px;
            border: 2px solid transparent;
            border-radius: 5px;
            width: 100px;
            /* reduced width */
            height: 48px;
        }

        .thumb-carousel img:hover {
            border-color: #007bff;
        }

        .main-carousel img {
            border-radius: 10px;
            height: 373px;
            width: 100%;
        }

        .car-section {
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .car-details {
            min-width: 350px;
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
        }

        .star-rating {
            color: #00c853;
            font-size: 18px;
        }

        .mini-points {
            font-size: 14px;
            font-weight: 400;
            border-radius: 10px;
            border: 1px solid #dddfe2;
            width: 20%;
            padding: 1rem;
            background-color: #f2f3f5;
            display: flex;
            align-items: center;
            column-gap: .2rem;
            justify-content: center;
        }

        .section-mini-points {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem
        }

        .starting-heading {
            font-size: 12px;
            font-weight: 400;
            margin-bottom: .2rem;
            color: #1bab6e;
        }

        .price_tag {
            font-size: 29px;
            color: #1bab6e;
            margin-block: .4rem;
            font-weight: 700;

        }

        .detail_price_section {
            border: 1px solid #1bab6e;
            background-color: #d3f9e9;
            padding: 1rem;
            border-radius: 10px;
        }

        .detail_price_tag {
            font-size: 14px;
            font-weight: 400;
            color: rgba(70, 70, 70, 0.70);
        }

        .on_road_tag {
            font-size: 14px;
            text-decoration: underline;
            font-weight: 400;
            color: #222;
            border: none;
            background-color: transparent;
            display: flex;
            align-items: center;
            column-gap: .3rem;

        }

        .finance_tag {
            font-size: 12px;
            font-weight: 400;
            color: #222;
        }

        .finance_tag>strong {
            font-weight: 700;
        }

        .btn_for_usedcar {
            background-color: #1bab6e;
            color: white;
            padding: .6rem;
            margin-top: .5rem;
            border-radius: 6px;
            border: 1px solid #1bab6e;
        }

        /* faq section css  */
        .faq-section {
            padding: 40px;
            background-color: #f2f2f2;
        }

        .faq-heading {
            font-weight: 700;
            font-size: 14px;
            line-height: 100%;
            letter-spacing: 0%;
            color: #00B67A;
            text-align: center;
        }

        .faq-header {
            color: #000;
            font-weight: 700;
            font-size: 29px;
            text-align: center;
            margin-bottom: 30px;
        }

        .accordion-button {
            font-weight: 600;
            font-size: 14px;
            color: #000;
        }

        .accordion-button:not(.collapsed) {
            color: #000;
            background-color: #FFF;
            border: none;
            box-shadow: none;
            font-size: 14px;
            font-weight: 600;
        }

        .accordion-item {
            border: none;
            margin-bottom: 10px;
            border-radius: 8px;
            overflow: hidden;
            font-size: 14px;
            color: #666666;
        }

        /* 4.6 section css  */
        .review-section {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .review-section h2 {
            margin-bottom: 20px;
            color: #24272C;
            font-size: 29px;
            font-weight: 700;
        }

        .rating-section {
            display: flex;
            width: 100%;
        }

        .overall-rating {
            display: block;
            align-items: center;
            margin-bottom: 30px;
            margin-right: 20px;
            border-right: 1px solid #E1E1E1;
        }

        .icon-heading {
            display: flex;
            align-items: center;
        }

        .icon-heading .over-heading {
            color: #1BAB6E;
            font-size: 70px;
            font-weight: 700;
            margin: 0 10px;
        }

        .rating-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #e9f5f1;
            color: #00c853;
            font-size: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .overall-details {
            margin-left: 15px;
        }

        .overall-details h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 400;
            color: #24272C;
        }

        .overall-details p {
            margin: 0;
            font-size: 14px;
            font-weight: 400;
            color: #24272C;
        }

        .overall-details p span {
            font-weight: 700;
        }

        .ratings-breakdown {
            display: flex;
            column-gap: 3rem;
            margin-bottom: 30px;
            flex-wrap: wrap;
            padding: 10px;
        }

        .rating-item {
            text-align: left;
            flex: 1;
            min-width: 90px;
            margin-right: 10px;
            display: grid;
            border-right: 1px solid #E1E1E1;
        }

        .rating-item h4 {
            margin: 0;
            font-size: 1rem;
        }

        .rating-item p {
            margin: 0;
            font-size: 0.9rem;
            color: #777;
        }

        .reviews {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .review-card {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            flex: 1 1 calc(50% - 15px);
            box-sizing: border-box;
        }

        .review-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .review-header img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .reviewer-info h5 {
            margin: 0;
            font-size: 1rem;
        }

        .reviewer-info p {
            margin: 0;
            font-size: 0.8rem;
            color: #777;
        }

        .review-date {
            margin-left: auto;
            font-size: 0.8rem;
            color: #777;
        }

        .stars {
            color: #00c853;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .review-text {
            font-size: 0.9rem;
            color: #444;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .action-buttons button {
            padding: 6px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-outline {
            background-color: #fff;
            border: 1px solid #ccc;
            color: #333;
        }

        .btn-green {
            background-color: #1bab6e;
            color: #fff;
        }

        .option-section1 {
            background-image: url('images/8e38702486629454fea37ffc11365f1bac83507e.png');
            width: 30%;
            height: 320px;
            position: relative;
            border-radius: 10px;
            background-size: cover;

        }

        .triple-option-section {
            display: flex;
            justify-content: space-between;
        }

        .option-section-btn {
            position: absolute;
            background-color: #1bab6e;
            color: white;
            padding: 1rem;
            border-radius: 10px;
            bottom: 10px;
            transform: translateX(-50%);
            left: 50%;
        }

        @media (max-width: 768px) {
            .review-card {
                flex: 1 1 100%;
            }
        }

        .images-gallery-section {
            background-color: #f5f5f5;
            padding: 3rem;
        }

        .title-heading-text {
            text-align: center;
            font-size: 28px;
            margin-top: 4rem;
            margin-bottom: 1rem;
        }

        .car-main-image {
            width: fit-content;
            margin: auto;
        }

        .title-content-text {
            font-size: 14px;
            font-weight: 400;
            text-align: center;
            margin: 0;

        }

        .colors-section {
            width: fit-content;
            margin: auto;
            display: flex;
            column-gap: 2.5rem;
            margin-block: 2rem;
        }

        .color-attri {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 1px solid #fafafa;
            filter: drop-shadow(0px 4px 4px rgba(0, 0, 0, 0.10));

        }







        .car-wrapper {
            max-width: 100%;
            margin: 30px auto 0;
            position: relative;
            background-color: #ffffff;
            padding: 20px 20px 0 20px;
            z-index: 1;
            border-radius: 8px;
        }

        .car-title {
            text-align: center;
            color: #222;
            font-size: 22px;
            font-weight: bold;
        }

        .car-description {
            text-align: center;
            font-size: 14px;
            color: #555;
            margin-bottom: 30px;
        }

        .car-table {
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: white;
            width: 70%;
            margin: auto;
        }

        .car-table-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
        }

        .car-table-row {
            display: flex;
            border-bottom: 1px solid #eee;
            width: 100%;
        }

        .car-table-header {
            background-color: #f1f1f1;
            font-weight: bold;
        }

        .car-detailss {
            width: 70%;
            border-right: 1px solid #e1e1e1;
            padding: 1rem;
        }

        .car-model {
            margin: 0;
            color: #1aaf5d;
            font-size: 16px;
        }

        .car-specs {
            margin: 4px 0;
            font-size: 13px;
            color: #666;
        }

        .car-delivery {
            color: #1aaf5d;
            font-size: 13px;
            margin: 4px 0;
            display: flex;
            align-items: center;
        }

        .car-delivery::before {
            content: "🚚";
            margin-right: 6px;
        }

        .car-features {
            font-size: 13px;
            color: #444;
        }

        .car-price-box {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 1rem;
        }

        .car-price {
            color: #1aaf5d;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .car-price-btn {
            background-color: #1aaf5d;
            color: #fff !important;
            font-size: 12px;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            width: fit-content;
        }

        .car-compare-section {
            text-align: center;
            background-color: #111;
            color: #fff;
            padding: 4rem;
            position: relative;
            border-radius: 6px;
            width: 100%;
            margin: auto;
            z-index: -1;
            bottom: 40px;
        }

        .car-compare-title {
            font-size: 29px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .car-compare-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .car-select {
            padding: 1rem;
            border-radius: 4px;
            border: none;
            min-width: 30%;
        }

        .car-compare-btn {
            background-color: #1aaf5d;
            color: #fff;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .car-table-heading1 {
            width: 70%;
            padding: 1rem;
        }

        .car-table-heading2 {
            width: 30%;
            padding: 1rem;
        }










        .page-wrapper {
            width: 100%;
        }

        .intro-section {
            margin-bottom: 2rem;
        }

        .intro-heading {
            text-align: left;
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .intro-text {
            line-height: 1.6;
            margin-bottom: 1rem;
            color: #333;
        }

        .info-section {
            margin-bottom: 2rem;
        }

        .info-block {
            border-top: 1px solid #ddd;
        }

        .info-toggle {
            width: 100%;
            background-color: #e9e9e9;
            border: none;
            padding: 1rem;
            text-align: left;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .info-toggle.active {
            background-color: #dcdcdc;
        }

        .info-content {
            padding: 1rem;
            background-color: #f7f7f7;
            display: none;
        }

        .overview-section {
            padding: 3rem 1rem 1rem;
        }

        .custom-accordion-content {
            font-size: 17px;
            font-weight: 700;
            color: #222;
            border-bottom: 1px solid #e1e1e1;
        }

        .info-text {
            margin: 0;
            color: #444;
        }

        .spec-section {
            margin-top: 3rem;
            padding: 2rem;
            background-color: #ececec;
            border-radius: 8px;
            width: 80%;
            margin: auto;

        }

        .spec-heading {
            text-align: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .spec-grid {
            display: grid;
            grid-template-columns: auto auto auto auto;
            margin-top: 1rem;
            gap: 2rem;
        }

        .spec-item {
            padding: 0.75rem;
            border-radius: 4px;
        }

        .spec-item-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            column-gap: .5rem;
            color: #000;
        }

        .spec-item-content {
            font-size: 16px;
            font-weight: 500;
            color: #595960;
            margin-bottom: 1rem;
        }


        .title-video-section {
            font-size: 29px;
            font-weight: 700;
            padding: 1rem 0 0 1rem;
            color: #212121;
        }

        .videos-section {
            margin-top: 2rem;
            background-color: #f5f5f5;
        }

        .main-videos-section {
            display: flex;
            width: 100%;
            padding: 1rem;
            border-bottom: 1px solid #e1e1e1;
        }

        .first-video-section {
            width: 60%;
        }

        .second-video-section {
            width: 40%;
            display: flex;
            flex-direction: column;
            row-gap: 1rem;
            height: 385px;
            overflow-y: auto;
        }

        .element-attribute {
            background-color: white;
            width: 100%;
            padding: 1rem;
            display: flex;
            column-gap: 1rem;

        }

        .big-banner {
            padding: 2rem 3rem 0;
        }

        .big-banner>img {
            width: 100%;
        }

        .footer {
            background-color: #1F2323;
            width: 100%;
            height: 356px;
            padding: 1.5rem;
            padding-top: 3rem;
        }

        .footer-content-custom {
            display: flex;
            width: 100%;
            height: 83%;
            justify-content: space-between;
            align-items: start;
        }

        .custom-links {
            color: white;
        }

        .custom-social-links {
            display: flex;
            column-gap: .3rem;
        }

        .custom-social-links>div>button {
            background-color: transparent;
            border: none;
        }

        .main-header {
            height: 80px;
            width: 100%;
            padding: 2rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .main-header-nav {
            display: flex;
            column-gap: 2rem;
        }

        .main-header-nav>button {
            color: #222;
            font-size: 14px;
            font-weight: 500;
            border: none;
            background-color: transparent;
        }

        .main-header-nav>div>button {
            color: #222;
            font-size: 14px;
            font-weight: 500;
            border: none;
            background-color: transparent;
        }

        .footer-right-section {
            display: grid;
            grid-template-columns: auto auto auto;
            column-gap: 2rem;
        }

        .footer-right-section>div>div>button {
            border: none;
            background-color: transparent;
        }


        @media screen and (max-width:768px) {
            .main-header-nav {
                display: none;
            }

            .nav-bar {
                display: none;
            }

            .car-section {
                flex-direction: column;
            }

            .left-slide-carousel {
                display: none !important;
            }

            .triple-option-section {
                flex-direction: column;
                row-gap: 2rem;
                align-items: center;

            }

            .first-video-section>img {
                width: 90%;
            }

            .spec-section {
                display: none;
            }

            .car-main-image>img {
                width: 100%;
            }

            .colors-section {
                flex-wrap: wrap;
            }

            .footer {
                display: none;
            }

            .section-mini-points {
                display: none;
            }
        }






        .custom-table1 {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }

        .custom-row:nth-child(even) {
            background-color: #f9f9f9;
        }

        .custom-row:nth-child(odd) {
            background-color: #ffffff;
        }

        .custom-cell {
            padding: 8px 12px;
            border: 1px solid #ddd;
            color:#000;
            font-size: 14px;
            font-weight: 600;
        }
        .custom-cell1 {
            padding: 8px 12px;
            color:#000;
            font-size: 14px;
            font-weight: 400;
            border: 1px solid #ddd;
        }
    </style>

    <div class="container">

        <div class="nav-bar">
            <div class="car-name">Honda Civic 2025</div>
            <div>
                <ul class="nav-options">
                    <li>Price</li>
                    <li>Gallery</li>
                    <li>Colours</li>
                    <li>Specs & Features</li>
                    <li>Videos</li>
                    <li>Reviews</li>
                    <li>Alternative</li>
                    <li>Videos</li>
                    <li>More</li>
                </ul>
            </div>
        </div>
        <div class="hero-section">
            <div class="bread-crumb">
                Home > New Cars > Honda Civic 2025
            </div>
            <div class="images-specs">
                <h1 class="tagline-car">Honda Civic 2025 Price in Pakistan, Images, Specs & Features</h1>

                <div class="car-section">
                    <!-- Vertical Thumbnail Carousel -->
                    <div class="thumb-carousel d-flex flex-column left-slide-carousel">
                        <img src="images/user.png" class="img-fluid" data-bs-target="#mainCarousel" data-bs-slide-to="0" />
                        <img src="images/user.png" class="img-fluid" data-bs-target="#mainCarousel" data-bs-slide-to="1" />
                        <img src="images/user.png" class="img-fluid" data-bs-target="#mainCarousel" data-bs-slide-to="2" />
                        <img src="images/user.png" class="img-fluid" data-bs-target="#mainCarousel" data-bs-slide-to="3" />
                    </div>

                    <!-- Main Image Horizontal Carousel -->
                    <div id="mainCarousel" class="carousel slide main-carousel w-100" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="images/petrol-price-image-blod-1.png" class="d-block w-100" alt="Car 1">
                            </div>
                            <div class="carousel-item">
                                <img src="images/hundai-car-blog-3.png" class="d-block w-100" alt="Car 2">
                            </div>
                            <div class="carousel-item">
                                <img src="images/kia-car-blog-2.png" class="d-block w-100" alt="Car 3">
                            </div>
                            <div class="carousel-item">
                                <img src="images/auction-cars.png" class="d-block w-100" alt="Car 4">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>

                    <!-- Pricing & Rating Section -->
                    <div class="car-details">
                        <div class="detail_price_section">
                            <p class="starting-heading">STARTING PRICE</p>
                            <h4 class="price_tag">PKR 86.6 lacs</h4>
                            <small class="detail_price_tag">Ex-Factory Price</small>
                        </div>
                        <p class="finance_tag">(Financing starts at <strong>PKR 88,330/Month</strong>)</p>
                        <hr>
                        <p class="mb-1" style="font-size:12px;font-weight:400;">OVERALL RATING</p>
                        <div class="d-flex align-items-center mb-2">
                            <div class="star-rating me-2">
                                ★★★★★
                            </div>
                            <strong style="font-size: 24px;font-weight:500">4.6</strong> <small
                                style="font-size:12px;font-weight:400;margin-left:.3rem;">(456 Reviews)</small>
                        </div>
                        <button class="on_road_tag">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path
                                    d="M18 12H18.01M6 12H6.01M9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12ZM3 8C3 7.46957 3.21071 6.96086 3.58579 6.58579C3.96086 6.21071 4.46957 6 5 6H19C19.5304 6 20.0391 6.21071 20.4142 6.58579C20.7893 6.96086 21 7.46957 21 8V16C21 16.5304 20.7893 17.0391 20.4142 17.4142C20.0391 17.7893 19.5304 18 19 18H5C4.46957 18 3.96086 17.7893 3.58579 17.4142C3.21071 17.0391 3 16.5304 3 16V8Z"
                                    stroke="#1BAB6E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            On road Price</button>
                        <br>
                        <button class="btn_for_usedcar">Used Honda Civic For In Lahore</button>
                    </div>

                </div>
                <div class="section-mini-points">
                    <div class="mini-points">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" viewBox="0 0 16 18"
                            fill="none">
                            <path
                                d="M15.2904 4.37479L15.3001 4.3651L11.6932 0.758231L10.6655 1.78599L12.7113 3.83182C11.7999 4.18087 11.1503 5.0535 11.1503 6.09096C11.1503 6.40928 11.213 6.72448 11.3348 7.01857C11.4566 7.31266 11.6351 7.57988 11.8602 7.80497C12.3148 8.25955 12.9313 8.51493 13.5742 8.51493C13.9233 8.51493 14.2432 8.43736 14.5438 8.31132V15.302C14.5438 15.5592 14.4417 15.8058 14.2598 15.9876C14.078 16.1695 13.8314 16.2716 13.5742 16.2716C13.3171 16.2716 13.0705 16.1695 12.8886 15.9876C12.7068 15.8058 12.6046 15.5592 12.6046 15.302V10.9389C12.6046 10.4246 12.4003 9.93136 12.0367 9.56769C11.673 9.20403 11.1798 8.99972 10.6655 8.99972H9.69587V2.21261C9.69587 1.69831 9.49157 1.20507 9.1279 0.841409C8.76424 0.477743 8.271 0.273438 7.7567 0.273438H1.93917C1.42487 0.273438 0.931637 0.477743 0.567971 0.841409C0.204305 1.20507 0 1.69831 0 2.21261V17.726H9.69587V10.4541H11.1503V15.302C11.1503 15.9449 11.4056 16.5615 11.8602 17.016C12.3148 17.4706 12.9313 17.726 13.5742 17.726C13.8925 17.726 14.2077 17.6633 14.5018 17.5415C14.7959 17.4197 15.0631 17.2411 15.2882 17.016C15.5133 16.791 15.6919 16.5237 15.8137 16.2297C15.9355 15.9356 15.9982 15.6204 15.9982 15.302V6.09096C15.9982 5.42195 15.7267 4.81111 15.2904 4.37479ZM7.7567 10.4541V15.7868H1.93917V8.99972H7.7567V10.4541ZM7.7567 7.06055H1.93917V2.21261H7.7567V7.06055ZM13.5742 7.06055C13.3171 7.06055 13.0705 6.9584 12.8886 6.77656C12.7068 6.59473 12.6046 6.34811 12.6046 6.09096C12.6046 5.83381 12.7068 5.58719 12.8886 5.40536C13.0705 5.22353 13.3171 5.12137 13.5742 5.12137C13.8314 5.12137 14.078 5.22353 14.2598 5.40536C14.4417 5.58719 14.5438 5.83381 14.5438 6.09096C14.5438 6.34811 14.4417 6.59473 14.2598 6.77656C14.078 6.9584 13.8314 7.06055 13.5742 7.06055Z"
                                fill="#1BAB6E" />
                        </svg>
                        <span>Fuel : Petrol</span>
                    </div>
                    <div class="mini-points">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14"
                            fill="none">
                            <path
                                d="M8.20272 4.60156H13.0022V12.6006H7.80276L6.20292 11.0008H4.20312V5.80143L5.403 4.60156H8.20272Z"
                                stroke="#1BAB6E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M13 7.80207H16.1997V5.40234H16.9996V11.8016H16.1997V9.40189H13V7.80207Z" fill="#1BAB6E"
                                stroke="#1BAB6E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M4.19968 8.60285H1M1 6.20312V11.0026" stroke="#1BAB6E" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M8.19663 4.60198V1.40234M5.79688 1.40234H10.5964" stroke="#1BAB6E" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>

                            Engine : 1499 CC</span>
                    </div>
                    <div class="mini-points">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14"
                            fill="none">
                            <path
                                d="M2.18157 13.5465C1.57558 13.5465 1.06049 13.3344 0.636292 12.9102C0.212097 12.486 0 11.9709 0 11.3649C0 10.8922 0.136469 10.468 0.409408 10.0923C0.682347 9.71659 1.03067 9.45601 1.45438 9.31058V4.69292C1.03019 4.54748 0.681862 4.2869 0.409408 3.91119C0.136954 3.53547 0.000484794 3.11128 0 2.6386C0 2.03261 0.212097 1.51752 0.636292 1.09332C1.06049 0.669129 1.57558 0.457031 2.18157 0.457031C2.78756 0.457031 3.30266 0.669129 3.72685 1.09332C4.15105 1.51752 4.36314 2.03261 4.36314 2.6386C4.36314 3.11128 4.22692 3.53547 3.95446 3.91119C3.68201 4.2869 3.33344 4.54748 2.90876 4.69292V6.27456H7.27191V4.69292C6.84771 4.54748 6.49939 4.2869 6.22693 3.91119C5.95448 3.53547 5.81801 3.11128 5.81752 2.6386C5.81752 2.03261 6.02962 1.51752 6.45382 1.09332C6.87801 0.669129 7.3931 0.457031 7.9991 0.457031C8.60509 0.457031 9.12018 0.669129 9.54438 1.09332C9.96857 1.51752 10.1807 2.03261 10.1807 2.6386C10.1807 3.11128 10.0444 3.53547 9.77199 3.91119C9.49953 4.2869 9.15097 4.54748 8.72629 4.69292V6.27456H12.3622C12.5683 6.27456 12.7411 6.20499 12.8807 6.06585C13.0203 5.92672 13.0899 5.75389 13.0894 5.54737V4.69292C12.6652 4.54748 12.3169 4.2869 12.0445 3.91119C11.772 3.53547 11.6355 3.11128 11.635 2.6386C11.635 2.03261 11.8471 1.51752 12.2713 1.09332C12.6955 0.669129 13.2106 0.457031 13.8166 0.457031C14.4226 0.457031 14.9377 0.669129 15.3619 1.09332C15.7861 1.51752 15.9982 2.03261 15.9982 2.6386C15.9982 3.11128 15.862 3.53547 15.5895 3.91119C15.3171 4.2869 14.9685 4.54748 14.5438 4.69292V5.54737C14.5438 6.15336 14.3317 6.66845 13.9075 7.09265C13.4833 7.51684 12.9682 7.72894 12.3622 7.72894H8.72629V9.31058C9.15048 9.45601 9.49905 9.71659 9.77199 10.0923C10.0449 10.468 10.1812 10.8922 10.1807 11.3649C10.1807 11.9709 9.96857 12.486 9.54438 12.9102C9.12018 13.3344 8.60509 13.5465 7.9991 13.5465C7.3931 13.5465 6.87801 13.3344 6.45382 12.9102C6.02962 12.486 5.81752 11.9709 5.81752 11.3649C5.81752 10.8922 5.95399 10.468 6.22693 10.0923C6.49987 9.71659 6.8482 9.45601 7.27191 9.31058V7.72894H2.90876V9.31058C3.33296 9.45601 3.68152 9.71659 3.95446 10.0923C4.2274 10.468 4.36363 10.8922 4.36314 11.3649C4.36314 11.9709 4.15105 12.486 3.72685 12.9102C3.30266 13.3344 2.78756 13.5465 2.18157 13.5465ZM2.18157 12.0921C2.38761 12.0921 2.56044 12.0223 2.70006 11.8826C2.83968 11.743 2.90925 11.5704 2.90876 11.3649C2.90828 11.1593 2.83847 10.9868 2.69933 10.8471C2.5602 10.7075 2.38761 10.6377 2.18157 10.6377C1.97553 10.6377 1.80295 10.7075 1.66381 10.8471C1.52468 10.9868 1.45487 11.1593 1.45438 11.3649C1.4539 11.5704 1.52371 11.7433 1.66381 11.8834C1.80392 12.0235 1.9765 12.093 2.18157 12.0921ZM2.18157 3.36579C2.38761 3.36579 2.56044 3.29598 2.70006 3.15636C2.83968 3.01674 2.90925 2.84416 2.90876 2.6386C2.90828 2.43305 2.83847 2.26046 2.69933 2.12084C2.5602 1.98122 2.38761 1.91141 2.18157 1.91141C1.97553 1.91141 1.80295 1.98122 1.66381 2.12084C1.52468 2.26046 1.45487 2.43305 1.45438 2.6386C1.4539 2.84416 1.52371 3.01698 1.66381 3.15709C1.80392 3.2972 1.9765 3.36676 2.18157 3.36579ZM7.9991 12.0921C8.20513 12.0921 8.37796 12.0223 8.51758 11.8826C8.6572 11.743 8.72677 11.5704 8.72629 11.3649C8.7258 11.1593 8.65599 10.9868 8.51686 10.8471C8.37772 10.7075 8.20513 10.6377 7.9991 10.6377C7.79306 10.6377 7.62047 10.7075 7.48134 10.8471C7.3422 10.9868 7.27239 11.1593 7.27191 11.3649C7.27142 11.5704 7.34123 11.7433 7.48134 11.8834C7.62144 12.0235 7.79403 12.093 7.9991 12.0921ZM7.9991 3.36579C8.20513 3.36579 8.37796 3.29598 8.51758 3.15636C8.6572 3.01674 8.72677 2.84416 8.72629 2.6386C8.7258 2.43305 8.65599 2.26046 8.51686 2.12084C8.37772 1.98122 8.20513 1.91141 7.9991 1.91141C7.79306 1.91141 7.62047 1.98122 7.48134 2.12084C7.3422 2.26046 7.27239 2.43305 7.27191 2.6386C7.27142 2.84416 7.34123 3.01698 7.48134 3.15709C7.62144 3.2972 7.79403 3.36676 7.9991 3.36579ZM13.8166 3.36579C14.0227 3.36579 14.1955 3.29598 14.3351 3.15636C14.4747 3.01674 14.5443 2.84416 14.5438 2.6386C14.5433 2.43305 14.4735 2.26046 14.3344 2.12084C14.1952 1.98122 14.0227 1.91141 13.8166 1.91141C13.6106 1.91141 13.438 1.98122 13.2989 2.12084C13.1597 2.26046 13.0899 2.43305 13.0894 2.6386C13.0889 2.84416 13.1588 3.01698 13.2989 3.15709C13.439 3.2972 13.6116 3.36676 13.8166 3.36579Z"
                                fill="#1BAB6E" />
                        </svg>
                        <span>

                            Transmission : Manual</span>
                    </div>
                    <div class="mini-points">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                            fill="none">
                            <path
                                d="M15.0965 6.00905L13.4183 1.44866C13.3124 1.13493 13.1115 0.861928 12.8435 0.667459C12.5755 0.472991 12.2536 0.366689 11.9225 0.363281H4.07861C3.7519 0.364015 3.43329 0.464985 3.1658 0.652557C2.8983 0.84013 2.69481 1.10527 2.5828 1.41217L0.904571 5.97257C0.635266 6.10146 0.407241 6.30289 0.24612 6.55424C0.0849984 6.80559 -0.00283428 7.09689 -0.00750841 7.39541V11.4998C-0.0127467 11.7666 0.0497663 12.0303 0.174184 12.2664C0.298602 12.5025 0.48086 12.7032 0.703914 12.8496V14.7285C0.703914 14.9704 0.800007 15.2024 0.971056 15.3735C1.1421 15.5445 1.37409 15.6406 1.61599 15.6406H2.52807C2.76997 15.6406 3.00196 15.5445 3.17301 15.3735C3.34406 15.2024 3.44015 14.9704 3.44015 14.7285V13.1324H12.5609V14.7285C12.5609 14.9704 12.657 15.2024 12.8281 15.3735C12.9991 15.5445 13.2311 15.6406 13.473 15.6406H14.3851C14.627 15.6406 14.859 15.5445 15.03 15.3735C15.2011 15.2024 15.2972 14.9704 15.2972 14.7285V12.8496C15.5116 12.7044 15.6871 12.5087 15.8079 12.2796C15.9288 12.0505 15.9915 11.7953 15.9904 11.5363V7.4319C15.9874 7.13531 15.9023 6.84534 15.7445 6.59418C15.5867 6.34302 15.3624 6.14049 15.0965 6.00905ZM14.6131 11.5363C14.6131 11.5967 14.5891 11.6547 14.5463 11.6975C14.5036 11.7403 14.4456 11.7643 14.3851 11.7643H1.61599C1.55552 11.7643 1.49752 11.7403 1.45476 11.6975C1.412 11.6547 1.38797 11.5967 1.38797 11.5363V7.4319C1.38797 7.37142 1.412 7.31342 1.45476 7.27066C1.49752 7.2279 1.55552 7.20388 1.61599 7.20388H14.3851C14.4456 7.20388 14.5036 7.2279 14.5463 7.27066C14.5891 7.31342 14.6131 7.37142 14.6131 7.4319V11.5363ZM3.86883 1.87733C3.88522 1.83484 3.91397 1.79823 3.95135 1.77222C3.98874 1.74621 4.03306 1.73199 4.07861 1.7314H11.9225C11.968 1.73199 12.0124 1.74621 12.0497 1.77222C12.0871 1.79823 12.1159 1.83484 12.1323 1.87733L13.4092 5.37972H2.59192L3.86883 1.87733Z"
                                fill="#1BAB6E" />
                            <path
                                d="M4.35223 10.8522C5.10782 10.8522 5.72035 10.2397 5.72035 9.48408C5.72035 8.72848 5.10782 8.11596 4.35223 8.11596C3.59664 8.11596 2.98411 8.72848 2.98411 9.48408C2.98411 10.2397 3.59664 10.8522 4.35223 10.8522Z"
                                fill="#1BAB6E" />
                            <path
                                d="M11.6489 10.8522C12.4045 10.8522 13.017 10.2397 13.017 9.48408C13.017 8.72848 12.4045 8.11596 11.6489 8.11596C10.8933 8.11596 10.2807 8.72848 10.2807 9.48408C10.2807 10.2397 10.8933 10.8522 11.6489 10.8522Z"
                                fill="#1BAB6E" />
                        </svg>
                        <span>

                            Body : Sedan</span>
                    </div>
                    <div class="mini-points">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18"
                            fill="none">
                            <path
                                d="M8.10258 8.11128L3.65923 3.66793M2.77056 5.00094L4.99224 2.77926L2.32622 1.44625L1.43755 2.33493L2.77056 5.00094ZM16.0784 6.31173C16.5051 5.88545 16.7986 5.34432 16.9232 4.75422C17.0479 4.16412 16.9983 3.55051 16.7805 2.9881L15.5168 4.25179H13.7394V2.47445L15.0031 1.21076C14.4407 0.992447 13.8269 0.942433 13.2365 1.06681C12.6461 1.19118 12.1046 1.48458 11.6781 1.91124C11.2515 2.33791 10.9582 2.87943 10.834 3.46984C10.7097 4.06024 10.7599 4.67403 10.9783 5.23643L5.22862 10.987C4.66622 10.7686 4.05243 10.7184 3.46202 10.8427C2.87162 10.9669 2.3301 11.2602 1.90343 11.6868C1.47676 12.1133 1.18337 12.6548 1.05899 13.2452C0.93462 13.8356 0.984635 14.4494 1.20294 15.0118L2.46575 13.7481H4.24309V15.5255L2.9794 16.7892C3.54171 17.0075 4.15536 17.0576 4.74563 16.9333C5.3359 16.8091 5.87732 16.5159 6.30394 16.0895C6.73056 15.6631 7.02398 15.1218 7.14847 14.5316C7.27295 13.9413 7.22313 13.3277 7.00508 12.7653L12.7566 7.01378C13.3187 7.23122 13.932 7.28062 14.5217 7.15599C15.1115 7.03135 15.6523 6.73804 16.0784 6.31173Z"
                                stroke="#1BAB6E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M8.8125 11.2224L13.7926 16.2025C13.904 16.3141 14.0364 16.4027 14.1821 16.4632C14.3278 16.5236 14.484 16.5547 14.6417 16.5547C14.7995 16.5547 14.9557 16.5236 15.1014 16.4632C15.2471 16.4027 15.3794 16.3141 15.4909 16.2025L16.1947 15.4987C16.3063 15.3872 16.3949 15.2549 16.4553 15.1092C16.5158 14.9635 16.5469 14.8073 16.5469 14.6495C16.5469 14.4918 16.5158 14.3356 16.4553 14.1899C16.3949 14.0442 16.3063 13.9119 16.1947 13.8004L11.2146 8.82031"
                                stroke="#1BAB6E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>

                            Assembly : Imported</span>
                    </div>
                    <div class="mini-points">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                            fill="none">
                            <path
                                d="M10.4096 8.67838C10.4096 9.67378 10.2724 10.5164 10.0547 11.234L11.9524 11.8435C12.4222 11.0537 12.7771 10.0762 12.9041 8.86602C13.0452 7.52493 12.9667 6.37244 12.7621 5.39062L10.1303 6.57317C10.3015 7.21656 10.4096 7.91862 10.4096 8.67838Z"
                                fill="#1BAB6E" />
                            <path
                                d="M9.8432 11.8359C9.11011 13.658 7.86502 14.537 7.35156 15.05C7.35156 15.05 9.92562 14.6219 11.5843 12.3955L9.8432 11.8359Z"
                                fill="#1BAB6E" />
                            <path
                                d="M12.6124 4.75798C11.923 2.32016 10.4675 1.09737 10.0393 0.78125L7.73438 2.45834C8.29389 3.01592 9.34068 4.22561 9.94674 5.95652L12.6124 4.75798Z"
                                fill="#1BAB6E" />
                            <path
                                d="M7.64291 5.43478L7.57842 5.37029C7.47806 5.26944 7.30497 5.2612 7.19491 5.35284L4.73382 7.41199C4.60679 7.37175 4.47442 7.34411 4.33479 7.34411C3.59733 7.34411 3 7.94144 3 8.6789C3 9.41635 3.59733 10.0137 4.33479 10.0137C5.07224 10.0137 5.66958 9.41635 5.66958 8.6789C5.66958 8.53926 5.64194 8.40641 5.6017 8.27987L7.65988 5.81829C7.752 5.70872 7.74424 5.53563 7.64291 5.43478Z"
                                fill="#1BAB6E" />
                            <path
                                d="M4.82031 0.242188H6.56722V0.772612H5.42589V1.14401H6.45813V1.64679H5.42589V2.42595H4.82031V0.242188Z"
                                fill="#1BAB6E" />
                            <path
                                d="M4.82031 13.5742H6.57643V14.0896H5.4191V14.4203H6.46734V14.8974H5.4191V15.244H6.59146V15.758H4.82031V13.5742Z"
                                fill="#1BAB6E" />
                        </svg>
                        <span>

                            Mileage : 11 - 14 KM/L</span>
                    </div>
                </div>

            </div>
        </div>
        <!-- financing-section -->
        <div class="financing-section">
            <div class="car-wrapper">
                <h2 class="car-title">Honda Civic 2025 Price in Pakistan</h2>
                <p class="car-description">
                    The price of Honda Civic 2025 in Pakistan ranges from PKR 8,659,000 for the base variant Oriel to PKR
                    9,899,000 for the top of the line RS variant. These prices of Honda Civic in Pakistan are ex-factory.
                </p>

                <div class="car-table">
                    <div class="car-table-header">
                        <div class="car-table-heading1">Variant Details</div>
                        <div class="car-table-heading2">Ex-factory Price</div>
                    </div>

                    <div class="car-table-row">
                        <div class="car-detailss">
                            <h3 class="car-model">Honda Civic Oriel</h3>
                            <p class="car-specs">1498 cc, Automatic, Petrol</p>
                            <p class="car-delivery">Delivery Time: 11 months</p>
                            <p class="car-features">
                                2 Airbags, Sun Roof, Rear Central Control, Rear AC Vents, Navigation, Push Start, Driving
                                Modes
                            </p>
                        </div>
                        <div class="car-price-box">
                            <div class="car-price">PKR 8,659,000</div>
                            <a href="#" class="car-price-btn">Get Civic Oriel On Road Price</a>
                        </div>
                    </div>

                    <div class="car-table-row">
                        <div class="car-detailss">
                            <h3 class="car-model">Honda Civic Oriel</h3>
                            <p class="car-specs">1498 cc, Automatic, Petrol</p>
                            <p class="car-delivery">Delivery Time: 11 months</p>
                            <p class="car-features">
                                2 Airbags, Sun Roof, Rear Central Control, Rear AC Vents, Navigation, Push Start, Driving
                                Modes
                            </p>
                        </div>
                        <div class="car-price-box">
                            <div class="car-price">PKR 8,659,000</div>
                            <a href="#" class="car-price-btn">Get Civic Oriel On Road Price</a>
                        </div>
                    </div>
                </div>

                <div class="car-compare-section">
                    <div class="car-compare-title">Not sure what you need? Compare and choose your next ride</div>
                    <div class="car-compare-inputs">
                        <input type="text" placeholder="Select Vehicle 1" class="car-select" />
                        <input type="text" placeholder="Select Vehicle 2" class="car-select" />
                        <button class="car-compare-btn">Compare Now →</button>
                    </div>
                </div>







            </div>
        </div>

        <!-- Overview-section -->
        <div class="images-gallery-section">
            <div>
                <h2 class="title-heading-text">Images & Videos Gallery</h2>
            </div>
            <div class="triple-option-section">
                <div class="option-section1">
                    <button class="option-section-btn">View Interior -></button>
                </div>
                <div class="option-section1">
                    <button class="option-section-btn">View Interior -></button>
                </div>
                <div class="option-section1">
                    <button class="option-section-btn">View Interior -></button>
                </div>
            </div>
            <div class="car-image-&-title">
                <div>
                    <h2 class="title-heading-text">All Colors</h2>
                </div>
                <div class="car-main-image">
                    <img src="images/cfe211228828ca23ff9ed0d749ac276d3747a1f7.png" alt="">
                </div>
                <div>
                    <h2 class="title-heading-text">Urban Gray Pearl</h2>
                    <p class="title-content-text">Some trim and color combinations may be unavailable due to global supply
                        challenges. </p>
                </div>
                <div class="colors-section">
                    <div class="color-attri" style="background-color: red;">
                    </div>
                    <div class="color-attri" style="background-color: black;">
                    </div>
                    <div class="color-attri" style="background-color: white;">
                    </div>
                    <div class="color-attri" style="background-color: #898989;">
                    </div>
                    <div class="color-attri" style="background-color: #00324F;">
                    </div>
                    <div class="color-attri" style="background-color: #956938;">
                    </div>
                </div>
            </div>
        </div>



 <div class="accordion-section-overview">
    <h2 style="font-size:29px;font-weight:700;color:#222;text-align:center; padding:1rem;">
        Honda Civic 2025 Overview
    </h2>
    <div style="margin: auto;width:fit-content;"><Button style="border-top-left-radius:background-color:#1bab6e;font-weight:700;font-size:14px;padding:1rem;border:1px solid #1bab6e;color:white;">Specifications</Button><button style="border-right-radius:50%;background-color:#1bab6e;font-weight:700;font-size:14px;padding:1rem;">Features</button></div>
    <div>
        <h3>Specifications</h3>
        <div class="accordion" id="overview-accordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button custom-accordion-content" style="font-size:17px;font-weight:700;color:#222;" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                aria-controls="collapseOne">
                                Dimensions
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                               <div style="display: flex;column-gap:2rem;">
            <div style="width: 50%;">
                <table class="custom-table1">
                    <tr class="custom-row">
                        <td class="custom-cell">Overall Length</td>
                        <td class="custom-cell1">4687 mm</td>
                    </tr>
                    <tr class="custom-row">
                        <td class="custom-cell">Overall Width</td>
                        <td class="custom-cell1">1802 mm</td>
                    </tr>
                    <tr class="custom-row">
                        <td class="custom-cell">Overall Height</td>
                        <td class="custom-cell1">1432 mm</td>
                    </tr>
                    <tr class="custom-row">
                        <td class="custom-cell">Wheel Base</td>
                        <td class="custom-cell1">2735 mm</td>
                    </tr>
                    <tr class="custom-row">
                        <td class="custom-cell">Ground Clearance</td>
                        <td class="custom-cell1">154 mm</td>
                    </tr>
                </table>
            </div>
            <div style="width: 50%">
                <table class="custom-table1">
                    <tr class="custom-row">
                        <td class="custom-cell">Kerb Weight</td>
                        <td class="custom-cell1">4687 mm</td>
                    </tr>
                    <tr class="custom-row">
                        <td class="custom-cell">Boot Space</td>
                        <td class="custom-cell1">1802 mm</td>
                    </tr>
                    <tr class="custom-row">
                        <td class="custom-cell">Seating Capacity</td>
                        <td class="custom-cell1">1432 mm</td>
                    </tr>
                    <tr class="custom-row">
                        <td class="custom-cell">No. of Doors</td>
                        <td class="custom-cell1">2735 mm</td>
                    </tr>
                </table>
            </div>

        </div>
                            </div>
                        </div>
                    </div>
 </div>
    </div>
 </div>



        













        <div class="overview-section">
            <main class="page-wrapper">
                <section class="intro-section">
                    <h1 class="intro-heading">Honda Civic 2025 Overview</h1>
                    <p class="intro-text">Elevate your Las Vegas experience to new heights with a journey aboard The High
                        Roller at The LINQ. As the tallest observation wheel in the world, standing at an impressive 550
                        feet tall, The High Roller offers a bird's-eye perspective of the iconic Las Vegas Strip and its
                        surrounding desert landscape. From the moment you step into one of the spacious cabins, you'll be
                        transported on a mesmerizing adventure, where every turn offers a new and breathtaking vista of the
                        vibrant city below.Elevate your Las Vegas experience to new heights with a journey aboard The High
                        Roller at The LINQ. As the tallest observation wheel in the world, standing at an impressive 550
                        feet tall, The High Roller offers a bird's-eye perspective of the iconic Las Vegas Strip and its
                        surrounding desert landscape. From the moment you step into one of the spacious cabins, you'll be
                        transported on a mesmerizing adventure, where every turn offers a new and breathtaking vista of the
                        vibrant city below.</p>

                </section>
                <div class="accordion" id="overview-accordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button custom-accordion-content" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                aria-controls="collapseOne">
                                Honda Civic Exterior
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We provide an array of digital services designed to add value to your business operations
                                and ease your mind...
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed custom-accordion-content" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Honda Civic Interior
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Civic 2025 Engine
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed custom-accordion-content" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                Civic 2025 Ride & Handling
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The Honda Civic 2025 is highly rated for its features, performance, and style.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed custom-accordion-content" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                Civic 2025 Maintenance
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Both cars have their advantages, but the Civic stands out for...
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed custom-accordion-content" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Civic Competitors
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, Honda Civic car parts are widely available across Pakistan.
                            </div>
                        </div>
                    </div>
                </div>



                <section class="spec-section">
                    <h2 class="spec-heading">Honda Civic 2025 Specifications</h2>
                    <div class="spec-grid">
                        <!-- Block 1: Titles -->
                        <div class="spec-column spec-column-title">
                            <div class="spec-item-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22"
                                    viewBox="0 0 20 22" fill="none">
                                    <path
                                        d="M17.4961 3.73828C17.3919 3.39974 17.1999 3.1263 16.9199 2.91797C16.64 2.70963 16.3177 2.60547 15.9531 2.60547H4.03906C3.67448 2.60547 3.35547 2.70963 3.08203 2.91797C2.80859 3.1263 2.61328 3.39974 2.49609 3.73828L0.25 10.418V19.3633C0.25 19.6628 0.354167 19.9232 0.5625 20.1445C0.770833 20.3659 1.02474 20.4766 1.32422 20.4766H2.41797C2.71745 20.4766 2.97135 20.3659 3.17969 20.1445C3.38802 19.9232 3.49219 19.6628 3.49219 19.3633V18.25H16.5V19.3633C16.5 19.6628 16.6042 19.9232 16.8125 20.1445C17.0208 20.3659 17.2747 20.4766 17.5742 20.4766H18.668C18.9674 20.4766 19.2214 20.3659 19.4297 20.1445C19.638 19.9232 19.7422 19.6628 19.7422 19.3633V10.418L17.4961 3.73828ZM4.03906 14.8906C3.58333 14.8906 3.19922 14.7279 2.88672 14.4023C2.57422 14.0768 2.41797 13.6797 2.41797 13.2109C2.41797 12.7552 2.57422 12.3613 2.88672 12.0293C3.19922 11.6973 3.58333 11.5312 4.03906 11.5312C4.48177 11.5312 4.86263 11.6973 5.18164 12.0293C5.50065 12.3613 5.66016 12.7552 5.66016 13.2109C5.66016 13.6797 5.50065 14.0768 5.18164 14.4023C4.86263 14.7279 4.48177 14.8906 4.03906 14.8906ZM15.9531 14.8906C15.5104 14.8906 15.1296 14.7279 14.8105 14.4023C14.4915 14.0768 14.332 13.6797 14.332 13.2109C14.332 12.7552 14.4915 12.3613 14.8105 12.0293C15.1296 11.6973 15.5104 11.5312 15.9531 11.5312C16.4089 11.5312 16.793 11.6973 17.1055 12.0293C17.418 12.3613 17.5742 12.7552 17.5742 13.2109C17.5742 13.6797 17.418 14.0768 17.1055 14.4023C16.793 14.7279 16.4089 14.8906 15.9531 14.8906ZM2.41797 9.30469L4.03906 4.28516H15.9531L17.5742 9.30469H2.41797Z"
                                        fill="#1BAB6E" />
                                </svg><span>Condition:</span>
                            </div>
                            <div class="spec-item-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22"
                                    viewBox="0 0 20 22" fill="none">
                                    <g clip-path="url(#clip0_27641_2688)">
                                        <path
                                            d="M6.99609 9.94531H5.00391V11.9375H6.99609V9.94531ZM11 9.94531H9.00781V11.9375H11V9.94531ZM15.0039 9.94531H13.0117V11.9375H15.0039V9.94531ZM16.9961 2.93359H16V0.941406H14.0078V2.93359H6V0.941406H4.00781V2.93359H3.01172C2.45182 2.93359 1.97982 3.13216 1.5957 3.5293C1.21159 3.92643 1.01953 4.39844 1.01953 4.94531L1 18.9492C1 19.4961 1.19531 19.9648 1.58594 20.3555C1.97656 20.7461 2.45182 20.9414 3.01172 20.9414H16.9961C17.556 20.9414 18.0312 20.7461 18.4219 20.3555C18.8125 19.9648 19.0078 19.4961 19.0078 18.9492V4.94531C19.0078 4.39844 18.8125 3.92643 18.4219 3.5293C18.0312 3.13216 17.556 2.93359 16.9961 2.93359ZM16.9961 18.9492H3.01172V7.93359H16.9961V18.9492Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2688">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0 21.1914)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Cylinders:</span>
                            </div>
                            <div class="spec-item-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22"
                                    viewBox="0 0 20 22" fill="none">
                                    <g clip-path="url(#clip0_27641_2688)">
                                        <path
                                            d="M6.99609 9.94531H5.00391V11.9375H6.99609V9.94531ZM11 9.94531H9.00781V11.9375H11V9.94531ZM15.0039 9.94531H13.0117V11.9375H15.0039V9.94531ZM16.9961 2.93359H16V0.941406H14.0078V2.93359H6V0.941406H4.00781V2.93359H3.01172C2.45182 2.93359 1.97982 3.13216 1.5957 3.5293C1.21159 3.92643 1.01953 4.39844 1.01953 4.94531L1 18.9492C1 19.4961 1.19531 19.9648 1.58594 20.3555C1.97656 20.7461 2.45182 20.9414 3.01172 20.9414H16.9961C17.556 20.9414 18.0312 20.7461 18.4219 20.3555C18.8125 19.9648 19.0078 19.4961 19.0078 18.9492V4.94531C19.0078 4.39844 18.8125 3.92643 18.4219 3.5293C18.0312 3.13216 17.556 2.93359 16.9961 2.93359ZM16.9961 18.9492H3.01172V7.93359H16.9961V18.9492Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2688">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0 21.1914)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Stock Number:</span>
                            </div>
                            <div class="spec-item-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="22"
                                    viewBox="0 0 21 22" fill="none">
                                    <g clip-path="url(#clip0_27641_2659)">
                                        <path
                                            d="M20.5508 6.15625C20.5378 6.13021 20.5182 6.10742 20.4922 6.08789C20.4661 6.06836 20.4401 6.04557 20.4141 6.01953C20.388 6.00651 20.3587 5.99349 20.3262 5.98047C20.2936 5.96745 20.2578 5.95443 20.2188 5.94141C20.1927 5.94141 20.1602 5.94141 20.1211 5.94141C20.082 5.94141 20.0495 5.94141 20.0234 5.94141C19.9844 5.95443 19.9486 5.96745 19.916 5.98047C19.8835 5.99349 19.8542 6.00651 19.8281 6.01953L16.6641 8.03125C16.638 8.04427 16.6087 8.06706 16.5762 8.09961C16.5436 8.13216 16.5208 8.16797 16.5078 8.20703C16.4818 8.24609 16.4622 8.28516 16.4492 8.32422C16.4362 8.36328 16.4297 8.40234 16.4297 8.44141V17.4453C16.4297 17.5104 16.4167 17.5723 16.3906 17.6309C16.3646 17.6895 16.332 17.7448 16.293 17.7969C16.2409 17.849 16.1823 17.8848 16.1172 17.9043C16.0521 17.9238 15.9805 17.9336 15.9023 17.9336C15.8372 17.9336 15.7721 17.9238 15.707 17.9043C15.6419 17.8848 15.5833 17.849 15.5312 17.7969C15.4922 17.7448 15.4596 17.6895 15.4336 17.6309C15.4076 17.5723 15.3945 17.5104 15.3945 17.4453V13.4414C15.3945 13.2461 15.3522 13.0573 15.2676 12.875C15.1829 12.6927 15.069 12.5299 14.9258 12.3867C14.7695 12.2435 14.597 12.1328 14.4082 12.0547C14.2194 11.9766 14.0208 11.9375 13.8125 11.9375H13.2852V1.44922C13.2852 1.41016 13.2819 1.37435 13.2754 1.3418C13.2689 1.30924 13.2591 1.27995 13.2461 1.25391C13.2331 1.21484 13.2168 1.18229 13.1973 1.15625C13.1777 1.13021 13.1549 1.10417 13.1289 1.07812C13.1029 1.0651 13.0768 1.04883 13.0508 1.0293C13.0247 1.00977 12.9922 0.99349 12.9531 0.980469C12.9271 0.967447 12.8945 0.957682 12.8555 0.951172C12.8164 0.944662 12.7839 0.941406 12.7578 0.941406H1.17578C1.13672 0.941406 1.10091 0.944662 1.06836 0.951172C1.03581 0.957682 1.00651 0.967447 0.980469 0.980469C0.941406 0.99349 0.908854 1.00977 0.882812 1.0293C0.856771 1.04883 0.830729 1.0651 0.804688 1.07812C0.778646 1.10417 0.755859 1.13021 0.736328 1.15625C0.716797 1.18229 0.700521 1.21484 0.6875 1.25391C0.674479 1.27995 0.664714 1.30924 0.658203 1.3418C0.651693 1.37435 0.648438 1.41016 0.648438 1.44922V17.9336H13.2852V12.9336H13.8125C13.8776 12.9336 13.9427 12.9466 14.0078 12.9727C14.0729 12.9987 14.1315 13.0378 14.1836 13.0898C14.2357 13.1419 14.2747 13.1973 14.3008 13.2559C14.3268 13.3145 14.3398 13.3763 14.3398 13.4414V17.4453C14.3398 17.6406 14.3789 17.8294 14.457 18.0117C14.5352 18.194 14.6458 18.3568 14.7891 18.5C14.9453 18.6432 15.1178 18.7539 15.3066 18.832C15.4954 18.9102 15.694 18.9492 15.9023 18.9492C16.1237 18.9492 16.3288 18.9102 16.5176 18.832C16.7064 18.7539 16.8789 18.6432 17.0352 18.5C17.1784 18.3568 17.2891 18.194 17.3672 18.0117C17.4453 17.8294 17.4844 17.6406 17.4844 17.4453V9.94531H19.0664C19.1055 9.94531 19.1413 9.94206 19.1738 9.93555C19.2064 9.92904 19.2357 9.91927 19.2617 9.90625C19.3008 9.89323 19.3333 9.87695 19.3594 9.85742C19.3854 9.83789 19.4115 9.8151 19.4375 9.78906C19.4635 9.77604 19.4863 9.75325 19.5059 9.7207C19.5254 9.68815 19.5417 9.65885 19.5547 9.63281C19.5677 9.60677 19.5775 9.57747 19.584 9.54492C19.5905 9.51237 19.5938 9.47656 19.5938 9.4375V7.44531C19.5938 7.43229 19.5938 7.42253 19.5938 7.41602C19.5938 7.4095 19.5872 7.39974 19.5742 7.38672L20.4141 6.85938C20.4401 6.84635 20.4661 6.82682 20.4922 6.80078C20.5182 6.77474 20.5378 6.7487 20.5508 6.72266C20.5768 6.69661 20.5964 6.66732 20.6094 6.63477C20.6224 6.60221 20.6289 6.57292 20.6289 6.54688C20.6419 6.50781 20.6484 6.472 20.6484 6.43945C20.6484 6.4069 20.6419 6.3776 20.6289 6.35156C20.6289 6.3125 20.6224 6.27995 20.6094 6.25391C20.5964 6.22786 20.5768 6.19531 20.5508 6.15625ZM6.95703 15.9414C6.68359 15.9414 6.41667 15.8893 6.15625 15.7852C5.89583 15.681 5.66797 15.5378 5.47266 15.3555C5.27734 15.1732 5.1276 14.9583 5.02344 14.7109C4.91927 14.4635 4.86719 14.2096 4.86719 13.9492C4.86719 13.4935 5.0918 12.8783 5.54102 12.1035C5.99023 11.3288 6.46224 10.9414 6.95703 10.9414C7.46484 10.9414 7.94336 11.3288 8.39258 12.1035C8.8418 12.8783 9.06641 13.4935 9.06641 13.9492C9.06641 14.2096 9.01432 14.4635 8.91016 14.7109C8.80599 14.9583 8.65625 15.1732 8.46094 15.3555C8.2526 15.5378 8.02148 15.681 7.76758 15.7852C7.51367 15.8893 7.24349 15.9414 6.95703 15.9414ZM11.1758 8.44141C11.1758 8.48047 11.1725 8.51302 11.166 8.53906C11.1595 8.5651 11.1497 8.59766 11.1367 8.63672C11.1237 8.66276 11.1074 8.6888 11.0879 8.71484C11.0684 8.74089 11.0456 8.76693 11.0195 8.79297C10.9935 8.81901 10.9674 8.8418 10.9414 8.86133C10.9154 8.88086 10.8828 8.89714 10.8438 8.91016C10.8177 8.92318 10.7884 8.93294 10.7559 8.93945C10.7233 8.94596 10.6875 8.94922 10.6484 8.94922H3.28516C3.24609 8.94922 3.21029 8.94596 3.17773 8.93945C3.14518 8.93294 3.10938 8.92318 3.07031 8.91016C3.04427 8.89714 3.01823 8.88086 2.99219 8.86133C2.96615 8.8418 2.9401 8.81901 2.91406 8.79297C2.88802 8.76693 2.86523 8.74089 2.8457 8.71484C2.82617 8.6888 2.8099 8.66276 2.79688 8.63672C2.78385 8.59766 2.77409 8.5651 2.76758 8.53906C2.76107 8.51302 2.75781 8.48047 2.75781 8.44141V3.44141C2.75781 3.40234 2.76107 3.36979 2.76758 3.34375C2.77409 3.31771 2.78385 3.28516 2.79688 3.24609C2.8099 3.22005 2.82617 3.19401 2.8457 3.16797C2.86523 3.14193 2.88802 3.11588 2.91406 3.08984C2.9401 3.0638 2.96615 3.04102 2.99219 3.02148C3.01823 3.00195 3.04427 2.98568 3.07031 2.97266C3.10938 2.95963 3.14518 2.94987 3.17773 2.94336C3.21029 2.93685 3.24609 2.93359 3.28516 2.93359H10.6484C10.6875 2.93359 10.7233 2.93685 10.7559 2.94336C10.7884 2.94987 10.8177 2.95963 10.8438 2.97266C10.8828 2.98568 10.9154 3.00195 10.9414 3.02148C10.9674 3.04102 10.9935 3.0638 11.0195 3.08984C11.0456 3.11588 11.0684 3.14193 11.0879 3.16797C11.1074 3.19401 11.1237 3.22005 11.1367 3.24609C11.1497 3.28516 11.1595 3.31771 11.166 3.34375C11.1725 3.36979 11.1758 3.40234 11.1758 3.44141V8.44141ZM18.5391 8.94922H17.4844V8.71484L18.5391 8.05078V8.94922ZM0.648438 20.4336C0.648438 20.4727 0.651693 20.5085 0.658203 20.541C0.664714 20.5736 0.674479 20.6029 0.6875 20.6289C0.700521 20.668 0.716797 20.7005 0.736328 20.7266C0.755859 20.7526 0.778646 20.7786 0.804688 20.8047C0.830729 20.8177 0.856771 20.834 0.882812 20.8535C0.908854 20.873 0.941406 20.8893 0.980469 20.9023C1.00651 20.9154 1.03581 20.9251 1.06836 20.9316C1.10091 20.9382 1.13672 20.9414 1.17578 20.9414H12.7578C12.7839 20.9414 12.8164 20.9382 12.8555 20.9316C12.8945 20.9251 12.9271 20.9154 12.9531 20.9023C12.9922 20.8893 13.0247 20.873 13.0508 20.8535C13.0768 20.834 13.1029 20.8177 13.1289 20.8047C13.1549 20.7786 13.1777 20.7526 13.1973 20.7266C13.2168 20.7005 13.2331 20.668 13.2461 20.6289C13.2591 20.6029 13.2689 20.5736 13.2754 20.541C13.2819 20.5085 13.2852 20.4727 13.2852 20.4336V18.9492H0.648438V20.4336ZM3.8125 7.93359H6.11719L7.01562 6.21484C7.05469 6.16276 7.10026 6.11393 7.15234 6.06836C7.20443 6.02279 7.26302 5.98698 7.32812 5.96094C7.39323 5.94792 7.46159 5.94141 7.5332 5.94141C7.60482 5.94141 7.66667 5.96094 7.71875 6C7.78385 6.02604 7.83919 6.0651 7.88477 6.11719C7.93034 6.16927 7.96615 6.22786 7.99219 6.29297C8.01823 6.34505 8.02799 6.4069 8.02148 6.47852C8.01497 6.55013 7.99219 6.61198 7.95312 6.66406L7.28906 7.93359H10.1211V3.94922H3.8125V7.93359ZM6.95703 11.9766C6.78776 12.1068 6.57292 12.3965 6.3125 12.8457C6.05208 13.2949 5.92188 13.6628 5.92188 13.9492C5.92188 14.0794 5.94792 14.2064 6 14.3301C6.05208 14.4538 6.1237 14.5612 6.21484 14.6523C6.31901 14.7435 6.4362 14.8151 6.56641 14.8672C6.69661 14.9193 6.82682 14.9453 6.95703 14.9453C7.10026 14.9453 7.23698 14.9193 7.36719 14.8672C7.4974 14.8151 7.61458 14.7435 7.71875 14.6523C7.8099 14.5612 7.88151 14.4538 7.93359 14.3301C7.98568 14.2064 8.01172 14.0794 8.01172 13.9492C8.01172 13.6628 7.88151 13.2949 7.62109 12.8457C7.36068 12.3965 7.13932 12.1068 6.95703 11.9766Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2659">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0.648438 21.1914)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Fuel Type:</span>
                            </div>
                            <div class="spec-item-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22"
                                    viewBox="0 0 20 22" fill="none">
                                    <g clip-path="url(#clip0_27641_2688)">
                                        <path
                                            d="M6.99609 9.94531H5.00391V11.9375H6.99609V9.94531ZM11 9.94531H9.00781V11.9375H11V9.94531ZM15.0039 9.94531H13.0117V11.9375H15.0039V9.94531ZM16.9961 2.93359H16V0.941406H14.0078V2.93359H6V0.941406H4.00781V2.93359H3.01172C2.45182 2.93359 1.97982 3.13216 1.5957 3.5293C1.21159 3.92643 1.01953 4.39844 1.01953 4.94531L1 18.9492C1 19.4961 1.19531 19.9648 1.58594 20.3555C1.97656 20.7461 2.45182 20.9414 3.01172 20.9414H16.9961C17.556 20.9414 18.0312 20.7461 18.4219 20.3555C18.8125 19.9648 19.0078 19.4961 19.0078 18.9492V4.94531C19.0078 4.39844 18.8125 3.92643 18.4219 3.5293C18.0312 3.13216 17.556 2.93359 16.9961 2.93359ZM16.9961 18.9492H3.01172V7.93359H16.9961V18.9492Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2688">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0 21.1914)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>VIN Number:</span>
                            </div>
                            <div class="spec-item-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                                    viewBox="0 0 21 21" fill="none">
                                    <g clip-path="url(#clip0_27641_2663)">
                                        <path
                                            d="M4.14453 4.74219V9.74219H16.2539L13.207 4.74219H4.14453ZM20.0625 9.97656L15.0625 1.96875C15.0495 1.92969 15.0267 1.89713 14.9941 1.87109C14.9616 1.84505 14.9258 1.81901 14.8867 1.79297C14.8477 1.77995 14.8086 1.76693 14.7695 1.75391C14.7305 1.74088 14.6914 1.73438 14.6523 1.73438H1.64453C1.61849 1.73438 1.58919 1.73763 1.55664 1.74414C1.52409 1.75065 1.48828 1.76042 1.44922 1.77344C1.42318 1.78646 1.39714 1.80273 1.37109 1.82227C1.34505 1.8418 1.31901 1.86458 1.29297 1.89062C1.26693 1.90365 1.2474 1.92643 1.23438 1.95898C1.22135 1.99154 1.20833 2.02083 1.19531 2.04688C1.18229 2.07292 1.17253 2.10221 1.16602 2.13477C1.15951 2.16732 1.15625 2.20312 1.15625 2.24219V16.7344H20.1406V10.2305C20.1406 10.1914 20.1341 10.1491 20.1211 10.1035C20.1081 10.0579 20.0885 10.0156 20.0625 9.97656ZM5.64844 13.7461H3.65625C3.59115 13.7461 3.52604 13.7331 3.46094 13.707C3.39583 13.681 3.33724 13.6419 3.28516 13.5898C3.24609 13.5508 3.21354 13.4987 3.1875 13.4336C3.16146 13.3685 3.14844 13.3034 3.14844 13.2383C3.14844 13.1732 3.16146 13.1081 3.1875 13.043C3.21354 12.9779 3.24609 12.9258 3.28516 12.8867C3.33724 12.8346 3.39583 12.7956 3.46094 12.7695C3.52604 12.7435 3.59115 12.7305 3.65625 12.7305H5.64844C5.71354 12.7305 5.77865 12.7435 5.84375 12.7695C5.90885 12.7956 5.96094 12.8346 6 12.8867C6.05208 12.9258 6.09115 12.9779 6.11719 13.043C6.14323 13.1081 6.15625 13.1732 6.15625 13.2383C6.15625 13.3034 6.14323 13.3685 6.11719 13.4336C6.09115 13.4987 6.05208 13.5508 6 13.5898C5.96094 13.6419 5.90885 13.681 5.84375 13.707C5.77865 13.7331 5.71354 13.7461 5.64844 13.7461ZM17.582 10.4844C17.556 10.5234 17.5299 10.5592 17.5039 10.5918C17.4779 10.6243 17.4453 10.6471 17.4062 10.6602C17.3672 10.6862 17.3249 10.7057 17.2793 10.7188C17.2337 10.7318 17.1914 10.7383 17.1523 10.7383H3.65625C3.61719 10.7383 3.58138 10.735 3.54883 10.7285C3.51628 10.722 3.48698 10.7122 3.46094 10.6992C3.42188 10.6862 3.38932 10.6699 3.36328 10.6504C3.33724 10.6309 3.3112 10.6146 3.28516 10.6016C3.27214 10.5755 3.25586 10.5495 3.23633 10.5234C3.2168 10.4974 3.20052 10.4648 3.1875 10.4258C3.17448 10.3997 3.16471 10.3704 3.1582 10.3379C3.15169 10.3053 3.14844 10.2695 3.14844 10.2305V4.23438C3.14844 4.20833 3.15169 4.17904 3.1582 4.14648C3.16471 4.11393 3.17448 4.07812 3.1875 4.03906C3.20052 4.01302 3.2168 3.98698 3.23633 3.96094C3.25586 3.9349 3.27214 3.90885 3.28516 3.88281C3.3112 3.85677 3.33724 3.83724 3.36328 3.82422C3.38932 3.8112 3.42188 3.79818 3.46094 3.78516C3.48698 3.77214 3.51628 3.76237 3.54883 3.75586C3.58138 3.74935 3.61719 3.74609 3.65625 3.74609H13.5C13.5391 3.74609 13.5814 3.74935 13.627 3.75586C13.6725 3.76237 13.7083 3.77865 13.7344 3.80469C13.7734 3.81771 13.8092 3.8405 13.8418 3.87305C13.8743 3.9056 13.9036 3.94141 13.9297 3.98047L17.582 9.97656C17.5951 10.0156 17.6081 10.0579 17.6211 10.1035C17.6341 10.1491 17.6406 10.1914 17.6406 10.2305C17.6406 10.2695 17.6374 10.3118 17.6309 10.3574C17.6243 10.403 17.6081 10.4453 17.582 10.4844ZM1.15625 19.2344C1.15625 19.2734 1.15951 19.3092 1.16602 19.3418C1.17253 19.3743 1.18229 19.4036 1.19531 19.4297C1.20833 19.4557 1.22135 19.485 1.23438 19.5176C1.2474 19.5501 1.26693 19.5729 1.29297 19.5859C1.31901 19.612 1.34505 19.6348 1.37109 19.6543C1.39714 19.6738 1.42318 19.6901 1.44922 19.7031C1.48828 19.7161 1.52409 19.7259 1.55664 19.7324C1.58919 19.7389 1.61849 19.7422 1.64453 19.7422H19.6523C19.6784 19.7422 19.7077 19.7389 19.7402 19.7324C19.7728 19.7259 19.8086 19.7161 19.8477 19.7031C19.8737 19.6901 19.8997 19.6738 19.9258 19.6543C19.9518 19.6348 19.9779 19.612 20.0039 19.5859C20.0299 19.5729 20.0495 19.5501 20.0625 19.5176C20.0755 19.485 20.0885 19.4557 20.1016 19.4297C20.1146 19.4036 20.1243 19.3743 20.1309 19.3418C20.1374 19.3092 20.1406 19.2734 20.1406 19.2344V17.7305H1.15625V19.2344Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2663">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0.648438 20.9883)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Doors:</span>
                            </div>
                            <div class="spec-item-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21"
                                    viewBox="0 0 20 21" fill="none">
                                    <g clip-path="url(#clip0_27641_2696)">
                                        <path
                                            d="M6.99609 9.53516H5.00391V11.5273H6.99609V9.53516ZM11 9.53516H9.00781V11.5273H11V9.53516ZM15.0039 9.53516H13.0117V11.5273H15.0039V9.53516ZM16.9961 2.52344H16V0.53125H14.0078V2.52344H6V0.53125H4.00781V2.52344H3.01172C2.45182 2.52344 1.97982 2.72201 1.5957 3.11914C1.21159 3.51628 1.01953 3.98828 1.01953 4.53516L1 18.5391C1 19.0859 1.19531 19.5547 1.58594 19.9453C1.97656 20.3359 2.45182 20.5312 3.01172 20.5312H16.9961C17.556 20.5312 18.0312 20.3359 18.4219 19.9453C18.8125 19.5547 19.0078 19.0859 19.0078 18.5391V4.53516C19.0078 3.98828 18.8125 3.51628 18.4219 3.11914C18.0312 2.72201 17.556 2.52344 16.9961 2.52344ZM16.9961 18.5391H3.01172V7.52344H16.9961V18.5391Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2696">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0 20.7812)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Year:</span>
                            </div>
                            <div class="spec-item-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                                    viewBox="0 0 21 21" fill="none">
                                    <g clip-path="url(#clip0_27641_2667)">
                                        <path
                                            d="M14.4609 7.97266L7 0.53125L5.82812 1.70312L7.82031 3.69531L3.52344 7.97266C3.27604 8.22005 3.15234 8.51628 3.15234 8.86133C3.15234 9.20638 3.27604 9.5026 3.52344 9.75L8.09375 14.3398C8.22396 14.457 8.36719 14.5449 8.52344 14.6035C8.67969 14.6621 8.83594 14.6914 8.99219 14.6914C9.14844 14.6914 9.30469 14.6621 9.46094 14.6035C9.61719 14.5449 9.75391 14.457 9.87109 14.3398L14.4609 9.75C14.6953 9.5026 14.8125 9.20638 14.8125 8.86133C14.8125 8.51628 14.6953 8.22005 14.4609 7.97266ZM4.98828 8.87109L8.99219 4.86719L12.9766 8.87109H4.98828ZM16.4922 10.1211C16.4922 10.1211 16.2122 10.4661 15.6523 11.1562C15.0924 11.8464 14.8125 12.4714 14.8125 13.0312C14.8125 13.487 14.9753 13.8776 15.3008 14.2031C15.6263 14.5286 16.0234 14.6914 16.4922 14.6914C16.9479 14.6914 17.3385 14.5286 17.6641 14.2031C17.9896 13.8776 18.1523 13.487 18.1523 13.0312C18.1523 12.4714 17.8757 11.8464 17.3223 11.1562C16.7689 10.4661 16.4922 10.1211 16.4922 10.1211ZM2.3125 17.1914H18.9922V20.5312H2.3125V17.1914Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2667">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0.648438 20.7812)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Color:</span>
                            </div>
                        </div>



                        <!-- Block 2: Content -->
                        <div class="spec-column spec-column-content">
                            <div class="spec-item-content">New</div>
                            <div class="spec-item-content">6</div>
                            <div class="spec-item-content">N8990</div>
                            <div class="spec-item-content">Petrol</div>
                            <div class="spec-item-content">84HKFPXZXJDC</div>
                            <div class="spec-item-content">4</div>
                            <div class="spec-item-content">2023</div>
                            <div class="spec-item-content">Black</div>
                        </div>

                        <!-- Block 3: Titles -->
                        <div class="spec-column spec-column-title">
                            <div class="spec-item-title"><svg xmlns="http://www.w3.org/2000/svg" width="20"
                                    height="21" viewBox="0 0 20 21" fill="none">
                                    <path
                                        d="M16.9922 5.38672C16.862 5.25651 16.7025 5.18164 16.5137 5.16211C16.3249 5.14258 16.1523 5.1849 15.9961 5.28906C15.7096 5.48438 15.1758 5.84896 14.3945 6.38281C13.6263 6.91667 12.819 7.47982 11.9727 8.07227C11.1263 8.66471 10.3516 9.21484 9.64844 9.72266C8.93229 10.2305 8.49609 10.5625 8.33984 10.7188C7.88411 11.1745 7.65625 11.7279 7.65625 12.3789C7.65625 13.0299 7.88411 13.5833 8.33984 14.0391C8.57422 14.2604 8.83464 14.4297 9.12109 14.5469C9.40755 14.6641 9.70052 14.7227 10 14.7227C10.2995 14.7227 10.5924 14.6641 10.8789 14.5469C11.1654 14.4297 11.4258 14.2604 11.6602 14.0391C11.8164 13.8828 12.1484 13.4466 12.6562 12.7305C13.1641 12.0273 13.7142 11.2526 14.3066 10.4062C14.8991 9.5599 15.4622 8.7526 15.9961 7.98438C16.5299 7.20312 16.8945 6.66927 17.0898 6.38281C17.194 6.22656 17.2396 6.05404 17.2266 5.86523C17.2135 5.67643 17.1354 5.51693 16.9922 5.38672ZM10.5469 12.9258C10.4036 13.082 10.2214 13.1602 10 13.1602C9.77865 13.1602 9.59635 13.082 9.45312 12.9258C9.29688 12.7826 9.21875 12.6003 9.21875 12.3789C9.21875 12.1576 9.29688 11.9753 9.45312 11.832C9.57031 11.7018 10.0033 11.3698 10.752 10.8359C11.5007 10.3021 12.3828 9.68359 13.3984 8.98047C12.6953 9.99609 12.0768 10.8783 11.543 11.627C11.0091 12.3757 10.6771 12.8086 10.5469 12.9258ZM3.59375 16.0117L2.63672 16.4805C2.28516 15.8555 2.01823 15.1947 1.83594 14.498C1.65365 13.8014 1.5625 13.0951 1.5625 12.3789C1.5625 11.8581 1.60807 11.3438 1.69922 10.8359C1.79036 10.3281 1.92708 9.84635 2.10938 9.39062L3.22266 9.91797C3.27474 9.94401 3.33008 9.96354 3.38867 9.97656C3.44727 9.98958 3.5026 9.99609 3.55469 9.99609C3.69792 9.99609 3.83464 9.95703 3.96484 9.87891C4.09505 9.80078 4.19271 9.6901 4.25781 9.54688C4.34896 9.35156 4.35872 9.153 4.28711 8.95117C4.21549 8.74935 4.08203 8.60286 3.88672 8.51172L2.79297 7.98438C3.13151 7.42448 3.53516 6.91667 4.00391 6.46094C4.45964 5.99219 4.96094 5.58529 5.50781 5.24023C6.05469 4.89518 6.64062 4.61198 7.26562 4.39062C7.89062 4.18229 8.54167 4.04557 9.21875 3.98047V5.15234C9.21875 5.3737 9.29362 5.55925 9.44336 5.70898C9.5931 5.85872 9.77865 5.93359 10 5.93359C10.2214 5.93359 10.4069 5.85872 10.5566 5.70898C10.7064 5.55925 10.7812 5.3737 10.7812 5.15234V3.98047C11.25 4.01953 11.709 4.09766 12.1582 4.21484C12.6074 4.33203 13.0469 4.48828 13.4766 4.68359C13.6719 4.77474 13.8704 4.78125 14.0723 4.70312C14.2741 4.625 14.4141 4.48828 14.4922 4.29297C14.5833 4.09766 14.5931 3.89909 14.5215 3.69727C14.4499 3.49544 14.3099 3.34896 14.1016 3.25781C13.4635 2.97135 12.7995 2.75325 12.1094 2.60352C11.4193 2.45378 10.7161 2.37891 10 2.37891C9.33594 2.37891 8.67839 2.44401 8.02734 2.57422C7.38932 2.70443 6.77083 2.89323 6.17188 3.14062C5.57292 3.38802 5 3.69401 4.45312 4.05859C3.90625 4.42318 3.39844 4.83984 2.92969 5.30859C2.46094 5.77734 2.04427 6.28516 1.67969 6.83203C1.3151 7.37891 1.00911 7.95182 0.761719 8.55078C0.514323 9.14974 0.325521 9.76823 0.195312 10.4062C0.0651042 11.0573 0 11.7148 0 12.3789C0 13.3685 0.143229 14.3353 0.429688 15.2793C0.716146 16.2233 1.13932 17.1055 1.69922 17.9258C1.76432 18.043 1.85547 18.1309 1.97266 18.1895C2.08984 18.248 2.21354 18.2773 2.34375 18.2773C2.39583 18.2773 2.45117 18.2708 2.50977 18.2578C2.56836 18.2448 2.63021 18.2253 2.69531 18.1992L4.29688 17.418C4.47917 17.3268 4.60612 17.1771 4.67773 16.9688C4.74935 16.7604 4.73958 16.5586 4.64844 16.3633C4.55729 16.181 4.40755 16.054 4.19922 15.9824C3.99089 15.9108 3.78906 15.9206 3.59375 16.0117ZM19.1211 8.27734C19.0299 8.06901 18.8835 7.92904 18.6816 7.85742C18.4798 7.78581 18.2812 7.79557 18.0859 7.88672C17.8906 7.96484 17.7539 8.10482 17.6758 8.30664C17.5977 8.50846 17.6042 8.70703 17.6953 8.90234C17.9427 9.44922 18.1283 10.0156 18.252 10.6016C18.3757 11.1875 18.4375 11.7799 18.4375 12.3789C18.4375 13.0951 18.3464 13.8014 18.1641 14.498C17.9818 15.1947 17.7148 15.8555 17.3633 16.4805L16.3477 16.0117C16.1523 15.9206 15.9538 15.9108 15.752 15.9824C15.5501 16.054 15.4036 16.1875 15.3125 16.3828C15.2214 16.5781 15.2116 16.7767 15.2832 16.9785C15.3548 17.1803 15.4883 17.3268 15.6836 17.418L17.3242 18.1992C17.3763 18.2253 17.4316 18.2448 17.4902 18.2578C17.5488 18.2708 17.6042 18.2773 17.6562 18.2773C17.7865 18.2773 17.9102 18.248 18.0273 18.1895C18.1445 18.1309 18.2357 18.043 18.3008 17.9258C18.8607 17.1055 19.2839 16.2233 19.5703 15.2793C19.8568 14.3353 20 13.3685 20 12.3789C20 11.6628 19.9251 10.9596 19.7754 10.2695C19.6257 9.57943 19.4076 8.91536 19.1211 8.27734Z"
                                        fill="#1BAB6E" />
                                </svg><span>Mileage:</span></div>
                            <div class="spec-item-title"><svg xmlns="http://www.w3.org/2000/svg" width="21"
                                    height="21" viewBox="0 0 21 21" fill="none">
                                    <g clip-path="url(#clip0_27641_2671)">
                                        <path
                                            d="M17.4688 16.6953H3.83594C3.65365 16.6953 3.47786 16.7279 3.30859 16.793C3.13932 16.8581 2.99609 16.9557 2.87891 17.0859C2.7487 17.2161 2.64779 17.3659 2.57617 17.5352C2.50456 17.7044 2.46875 17.8802 2.46875 18.0625C2.46875 18.362 2.52734 18.6517 2.64453 18.9316C2.76172 19.2116 2.92448 19.4557 3.13281 19.6641C3.35417 19.8724 3.60156 20.0352 3.875 20.1523C4.14844 20.2695 4.4349 20.3281 4.73438 20.3281H16.5703C16.8698 20.3281 17.1562 20.2695 17.4297 20.1523C17.7031 20.0352 17.9505 19.8724 18.1719 19.6641C18.3802 19.4557 18.543 19.2116 18.6602 18.9316C18.7773 18.6517 18.8359 18.362 18.8359 18.0625C18.8359 17.8802 18.8001 17.7044 18.7285 17.5352C18.6569 17.3659 18.556 17.2161 18.4258 17.0859C18.3086 16.9557 18.1654 16.8581 17.9961 16.793C17.8268 16.7279 17.651 16.6953 17.4688 16.6953ZM6.78516 8.47266C6.78516 8.23828 6.83398 8.01042 6.93164 7.78906C7.0293 7.56771 7.16276 7.3724 7.33203 7.20312C7.5013 7.04688 7.69661 6.92318 7.91797 6.83203C8.13932 6.74089 8.36719 6.69531 8.60156 6.69531H12.7031C12.9375 6.69531 13.1686 6.74089 13.3965 6.83203C13.6243 6.92318 13.8229 7.05339 13.9922 7.22266C14.1615 7.39193 14.2917 7.58724 14.3828 7.80859C14.474 8.02995 14.5195 8.26432 14.5195 8.51172L14.9883 15.7773H17L16.5703 7.59375C16.5573 7.24219 16.4824 6.89714 16.3457 6.55859C16.209 6.22005 16.0169 5.92708 15.7695 5.67969C15.5091 5.41927 15.2129 5.2207 14.8809 5.08398C14.5488 4.94727 14.2005 4.87891 13.8359 4.87891H13.3867V3.96094H14.2852C14.4023 3.96094 14.5195 3.93815 14.6367 3.89258C14.7539 3.84701 14.8516 3.78516 14.9297 3.70703C15.0208 3.61588 15.0892 3.51497 15.1348 3.4043C15.1803 3.29362 15.2031 3.17969 15.2031 3.0625V2.14453C15.2031 1.91016 15.1543 1.67904 15.0566 1.45117C14.959 1.22331 14.8255 1.02474 14.6562 0.855469C14.487 0.686197 14.2917 0.55599 14.0703 0.464844C13.849 0.373697 13.6211 0.328125 13.3867 0.328125H7.91797C7.68359 0.328125 7.45573 0.373697 7.23438 0.464844C7.01302 0.55599 6.81771 0.686197 6.64844 0.855469C6.46615 1.02474 6.32943 1.22331 6.23828 1.45117C6.14714 1.67904 6.10156 1.91016 6.10156 2.14453V3.0625C6.10156 3.17969 6.12435 3.29362 6.16992 3.4043C6.21549 3.51497 6.28385 3.61588 6.375 3.70703C6.45312 3.78516 6.55078 3.84701 6.66797 3.89258C6.78516 3.93815 6.90234 3.96094 7.01953 3.96094H7.91797V4.87891H7.46875C7.10417 4.87891 6.75586 4.94727 6.42383 5.08398C6.0918 5.2207 5.80208 5.41276 5.55469 5.66016C5.29427 5.92057 5.0957 6.2168 4.95898 6.54883C4.82227 6.88086 4.7474 7.22266 4.73438 7.57422L4.30469 15.7773H6.29688L6.78516 8.47266ZM8.83594 3.96094H12.4688V4.87891H8.83594V3.96094ZM12.7031 7.59375H8.60156C8.48438 7.59375 8.37044 7.61654 8.25977 7.66211C8.14909 7.70768 8.04818 7.77604 7.95703 7.86719C7.87891 7.95833 7.81706 8.05925 7.77148 8.16992C7.72591 8.2806 7.70312 8.39453 7.70312 8.51172L7.19531 15.7773H14.0898L13.6211 8.53125C13.6211 8.47917 13.6146 8.42383 13.6016 8.36523C13.5885 8.30664 13.569 8.24479 13.543 8.17969C13.5299 8.1276 13.5072 8.07552 13.4746 8.02344C13.4421 7.97135 13.3997 7.92578 13.3477 7.88672C13.3086 7.83464 13.263 7.79232 13.2109 7.75977C13.1589 7.72721 13.1068 7.69792 13.0547 7.67188C13.0026 7.64583 12.9473 7.6263 12.8887 7.61328C12.8301 7.60026 12.7682 7.59375 12.7031 7.59375Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2671">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0.648438 20.5781)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Seats:</span></div>
                            <div class="spec-item-title"><svg xmlns="http://www.w3.org/2000/svg" width="20"
                                    height="22" viewBox="0 0 20 22" fill="none">
                                    <path
                                        d="M19.4336 3.86328C19.4336 3.23828 19.2122 2.70443 18.7695 2.26172C18.3268 1.81901 17.793 1.59766 17.168 1.59766C16.5299 1.59766 15.9928 1.81901 15.5566 2.26172C15.1204 2.70443 14.9023 3.23828 14.9023 3.86328C14.9023 4.38411 15.0521 4.83984 15.3516 5.23047C15.651 5.62109 16.0417 5.89453 16.5234 6.05078V10.0156H10.3711V6.05078C10.8398 5.89453 11.224 5.62109 11.5234 5.23047C11.8229 4.83984 11.9727 4.38411 11.9727 3.86328C11.9727 3.23828 11.7546 2.70443 11.3184 2.26172C10.8822 1.81901 10.3451 1.59766 9.70703 1.59766C9.08203 1.59766 8.54818 1.81901 8.10547 2.26172C7.66276 2.70443 7.44141 3.23828 7.44141 3.86328C7.44141 4.38411 7.5944 4.83984 7.90039 5.23047C8.20638 5.62109 8.59375 5.89453 9.0625 6.05078V10.0156H2.91016V6.05078C3.37891 5.89453 3.76628 5.62109 4.07227 5.23047C4.37826 4.83984 4.53125 4.38411 4.53125 3.86328C4.53125 3.23828 4.31315 2.70443 3.87695 2.26172C3.44076 1.81901 2.90365 1.59766 2.26562 1.59766C1.64062 1.59766 1.10677 1.81901 0.664062 2.26172C0.221354 2.70443 0 3.23828 0 3.86328C0 4.38411 0.152995 4.83984 0.458984 5.23047C0.764974 5.62109 1.15234 5.89453 1.62109 6.05078V15.3086C1.15234 15.4518 0.764974 15.7188 0.458984 16.1094C0.152995 16.5 0 16.9557 0 17.4766C0 18.1016 0.221354 18.6354 0.664062 19.0781C1.10677 19.5208 1.64062 19.7422 2.26562 19.7422C2.90365 19.7422 3.44076 19.5208 3.87695 19.0781C4.31315 18.6354 4.53125 18.1016 4.53125 17.4766C4.53125 16.9557 4.37826 16.5 4.07227 16.1094C3.76628 15.7188 3.37891 15.4518 2.91016 15.3086V11.3242H9.0625V15.3086C8.59375 15.4518 8.20638 15.7188 7.90039 16.1094C7.5944 16.5 7.44141 16.9557 7.44141 17.4766C7.44141 18.1016 7.66276 18.6354 8.10547 19.0781C8.54818 19.5208 9.08203 19.7422 9.70703 19.7422C10.3451 19.7422 10.8822 19.5208 11.3184 19.0781C11.7546 18.6354 11.9727 18.1016 11.9727 17.4766C11.9727 16.9557 11.8229 16.5 11.5234 16.1094C11.224 15.7188 10.8398 15.4518 10.3711 15.3086V11.3242H17.168C17.3372 11.3242 17.487 11.2591 17.6172 11.1289C17.7474 10.9987 17.8125 10.849 17.8125 10.6797V6.05078C18.2812 5.92057 18.6686 5.65365 18.9746 5.25C19.2806 4.84635 19.4336 4.38411 19.4336 3.86328ZM8.75 3.86328C8.75 3.61588 8.84115 3.39453 9.02344 3.19922C9.20573 3.00391 9.43359 2.90625 9.70703 2.90625C9.96745 2.90625 10.1953 2.9974 10.3906 3.17969C10.5859 3.36198 10.6836 3.58984 10.6836 3.86328C10.6836 4.1237 10.5924 4.35156 10.4102 4.54688C10.2279 4.74219 9.99349 4.83984 9.70703 4.83984C9.44661 4.83984 9.222 4.7487 9.0332 4.56641C8.8444 4.38411 8.75 4.14974 8.75 3.86328ZM1.28906 3.86328C1.28906 3.61588 1.38346 3.39453 1.57227 3.19922C1.76107 3.00391 1.99219 2.90625 2.26562 2.90625C2.52604 2.90625 2.75391 2.9974 2.94922 3.17969C3.14453 3.36198 3.24219 3.58984 3.24219 3.86328C3.24219 4.1237 3.14779 4.35156 2.95898 4.54688C2.77018 4.74219 2.53906 4.83984 2.26562 4.83984C1.99219 4.83984 1.76107 4.7487 1.57227 4.56641C1.38346 4.38411 1.28906 4.14974 1.28906 3.86328ZM3.24219 17.4766C3.24219 17.737 3.14779 17.9616 2.95898 18.1504C2.77018 18.3392 2.53906 18.4336 2.26562 18.4336C2.00521 18.4336 1.77734 18.3424 1.58203 18.1602C1.38672 17.9779 1.28906 17.75 1.28906 17.4766C1.28906 17.2031 1.38346 16.972 1.57227 16.7832C1.76107 16.5944 1.99219 16.5 2.26562 16.5C2.52604 16.5 2.75391 16.5944 2.94922 16.7832C3.14453 16.972 3.24219 17.2031 3.24219 17.4766ZM10.6836 17.4766C10.6836 17.737 10.5924 17.9616 10.4102 18.1504C10.2279 18.3392 9.99349 18.4336 9.70703 18.4336C9.44661 18.4336 9.222 18.3424 9.0332 18.1602C8.8444 17.9779 8.75 17.75 8.75 17.4766C8.75 17.2031 8.84115 16.972 9.02344 16.7832C9.20573 16.5944 9.43359 16.5 9.70703 16.5C9.96745 16.5 10.1953 16.5944 10.3906 16.7832C10.5859 16.972 10.6836 17.2031 10.6836 17.4766ZM17.168 4.83984C16.9076 4.83984 16.6797 4.7487 16.4844 4.56641C16.2891 4.38411 16.1914 4.14974 16.1914 3.86328C16.1914 3.61588 16.2858 3.39453 16.4746 3.19922C16.6634 3.00391 16.8945 2.90625 17.168 2.90625C17.4414 2.90625 17.6693 2.9974 17.8516 3.17969C18.0339 3.36198 18.125 3.58984 18.125 3.86328C18.125 4.14974 18.0339 4.38411 17.8516 4.56641C17.6693 4.7487 17.4414 4.83984 17.168 4.83984Z"
                                        fill="#1BAB6E" />
                                </svg><span>Transmission:</span></div>
                            <div class="spec-item-title"><svg xmlns="http://www.w3.org/2000/svg" width="21"
                                    height="22" viewBox="0 0 21 22" fill="none">
                                    <g clip-path="url(#clip0_27641_2675)">
                                        <path
                                            d="M12.6406 4.87891C12.6406 4.70963 12.5755 4.56315 12.4453 4.43945C12.3151 4.31576 12.1589 4.25391 11.9766 4.25391H5.31641C5.13411 4.25391 4.97786 4.31576 4.84766 4.43945C4.71745 4.56315 4.65234 4.70963 4.65234 4.87891V9.87891C4.65234 10.0482 4.71745 10.1947 4.84766 10.3184C4.97786 10.4421 5.13411 10.5039 5.31641 10.5039H11.9766C12.1589 10.5039 12.3151 10.4421 12.4453 10.3184C12.5755 10.1947 12.6406 10.0482 12.6406 9.87891V4.87891ZM11.3125 9.25391H5.98047V5.50391H11.3125V9.25391ZM20.2969 5.5625L17.6406 4.3125C17.4714 4.23438 17.3021 4.22135 17.1328 4.27344C16.9635 4.32552 16.8333 4.42969 16.7422 4.58594C16.6641 4.74219 16.6543 4.90169 16.7129 5.06445C16.7715 5.22721 16.8854 5.34766 17.0547 5.42578L18.0508 5.89453C18.0378 5.93359 18.0247 5.97266 18.0117 6.01172C17.9987 6.05078 17.9922 6.08984 17.9922 6.12891C17.9922 6.53255 18.1289 6.89388 18.4023 7.21289C18.6758 7.5319 18.9818 7.75651 19.3203 7.88672V15.5039C19.3203 15.6732 19.2552 15.8197 19.125 15.9434C18.9948 16.0671 18.8385 16.1289 18.6562 16.1289C18.4609 16.1289 18.2982 16.0671 18.168 15.9434C18.0378 15.8197 17.9727 15.6732 17.9727 15.5039V10.5039C17.9727 9.7487 17.696 9.08464 17.1426 8.51172C16.5892 7.9388 15.9805 7.58073 15.3164 7.4375V3.62891C15.3164 2.9388 15.0592 2.34961 14.5449 1.86133C14.0306 1.37305 13.4089 1.12891 12.6797 1.12891H4.67188C3.94271 1.12891 3.3112 1.37305 2.77734 1.86133C2.24349 2.34961 1.97656 2.9388 1.97656 3.62891V17.6133L1.01953 18.0625C0.902344 18.1146 0.811198 18.1895 0.746094 18.2871C0.68099 18.3848 0.648438 18.4987 0.648438 18.6289V20.5039C0.648438 20.6732 0.720052 20.8197 0.863281 20.9434C1.00651 21.0671 1.16927 21.1289 1.35156 21.1289H16.0195C16.2018 21.1289 16.3516 21.0671 16.4688 20.9434C16.5859 20.8197 16.6445 20.6732 16.6445 20.5039V18.6289C16.6445 18.4987 16.612 18.3848 16.5469 18.2871C16.4818 18.1895 16.3906 18.1146 16.2734 18.0625L15.3164 17.6133V8.72656C15.6549 8.85677 15.9609 9.08138 16.2344 9.40039C16.5078 9.7194 16.6445 10.0872 16.6445 10.5039V15.5039C16.6445 16.0117 16.8398 16.4512 17.2305 16.8223C17.6211 17.1934 18.0964 17.3789 18.6562 17.3789C19.2031 17.3789 19.6719 17.1934 20.0625 16.8223C20.4531 16.4512 20.6484 16.0117 20.6484 15.5039V6.12891C20.6484 5.9987 20.6191 5.88477 20.5605 5.78711C20.502 5.68945 20.4141 5.61458 20.2969 5.5625ZM15.3164 19.8789H1.97656V19L2.95312 18.5508C3.05729 18.4987 3.14518 18.4238 3.2168 18.3262C3.28841 18.2285 3.32422 18.1211 3.32422 18.0039V3.62891C3.32422 3.27734 3.45768 2.98112 3.72461 2.74023C3.99154 2.49935 4.30729 2.37891 4.67188 2.37891H12.6797C13.0443 2.37891 13.3535 2.49935 13.6074 2.74023C13.8613 2.98112 13.9883 3.27734 13.9883 3.62891V18.0039C13.9883 18.1211 14.0208 18.2285 14.0859 18.3262C14.151 18.4238 14.2422 18.4987 14.3594 18.5508L15.3164 19V19.8789Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2675">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0.648438 21.3789)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>City MPG:</span></div>
                            <div class="spec-item-title"><svg xmlns="http://www.w3.org/2000/svg" width="20"
                                    height="22" viewBox="0 0 20 22" fill="none">
                                    <path
                                        d="M17.9102 8.42969H17.5V8.01953C17.5 7.44661 17.2949 6.95508 16.8848 6.54492C16.4746 6.13477 15.9831 5.92969 15.4102 5.92969H13.3398V3.42969H15.8398C16.0612 3.42969 16.2533 3.34831 16.416 3.18555C16.5788 3.02279 16.6602 2.82422 16.6602 2.58984C16.6602 2.36849 16.5788 2.17643 16.416 2.01367C16.2533 1.85091 16.0612 1.76953 15.8398 1.76953H9.16016C8.9388 1.76953 8.74675 1.85091 8.58398 2.01367C8.42122 2.17643 8.33984 2.36849 8.33984 2.58984C8.33984 2.82422 8.42122 3.02279 8.58398 3.18555C8.74675 3.34831 8.9388 3.42969 9.16016 3.42969H11.6602V5.92969H9.53125C9.15365 5.92969 8.79883 6.00781 8.4668 6.16406C8.13477 6.32031 7.85156 6.54167 7.61719 6.82812L6.26953 8.42969H6.25C5.67708 8.42969 5.18555 8.63477 4.77539 9.04492C4.36523 9.45508 4.16016 9.94661 4.16016 10.5195V11.7695H1.66016V9.26953C1.66016 9.03516 1.57878 8.83659 1.41602 8.67383C1.25326 8.51107 1.0612 8.42969 0.839844 8.42969C0.605469 8.42969 0.406901 8.51107 0.244141 8.67383C0.0813802 8.83659 0 9.03516 0 9.26953V15.9297C0 16.1641 0.0813802 16.3626 0.244141 16.5254C0.406901 16.6882 0.605469 16.7695 0.839844 16.7695C1.0612 16.7695 1.25326 16.6882 1.41602 16.5254C1.57878 16.3626 1.66016 16.1641 1.66016 15.9297V13.4297H4.16016V15.2461C4.16016 15.5716 4.22526 15.8874 4.35547 16.1934C4.48568 16.4993 4.66797 16.7695 4.90234 17.0039L6.42578 18.5273C6.66016 18.7617 6.93034 18.944 7.23633 19.0742C7.54232 19.2044 7.85807 19.2695 8.18359 19.2695H15.4102C15.918 19.2695 16.3607 19.11 16.7383 18.791C17.1159 18.472 17.3568 18.0716 17.4609 17.5898H17.9102C18.4831 17.5898 18.9746 17.388 19.3848 16.9844C19.7949 16.5807 20 16.0924 20 15.5195V10.5195C20 9.94661 19.7949 9.45508 19.3848 9.04492C18.9746 8.63477 18.4831 8.42969 17.9102 8.42969ZM18.3398 15.5195C18.3398 15.6367 18.2975 15.7344 18.2129 15.8125C18.1283 15.8906 18.0273 15.9297 17.9102 15.9297H16.6602C16.4388 15.9297 16.2467 16.0111 16.084 16.1738C15.9212 16.3366 15.8398 16.5352 15.8398 16.7695V17.1797C15.8398 17.2969 15.7975 17.3945 15.7129 17.4727C15.6283 17.5508 15.5273 17.5898 15.4102 17.5898H8.18359C8.07943 17.5898 7.97526 17.5703 7.87109 17.5312C7.76693 17.4922 7.67578 17.4336 7.59766 17.3555L6.07422 15.832C5.99609 15.7539 5.9375 15.6628 5.89844 15.5586C5.85938 15.4544 5.83984 15.3503 5.83984 15.2461V10.5195C5.83984 10.4023 5.87891 10.3014 5.95703 10.2168C6.03516 10.1322 6.13281 10.0898 6.25 10.0898H6.66016C6.79036 10.0898 6.91081 10.0638 7.02148 10.0117C7.13216 9.95964 7.22656 9.88802 7.30469 9.79688L8.88672 7.90234C8.96484 7.79818 9.05925 7.72005 9.16992 7.66797C9.2806 7.61589 9.40104 7.58984 9.53125 7.58984H15.4102C15.5273 7.58984 15.6283 7.63216 15.7129 7.7168C15.7975 7.80143 15.8398 7.90234 15.8398 8.01953V9.26953C15.8398 9.49089 15.9212 9.68294 16.084 9.8457C16.2467 10.0085 16.4388 10.0898 16.6602 10.0898H17.9102C18.0273 10.0898 18.1283 10.1322 18.2129 10.2168C18.2975 10.3014 18.3398 10.4023 18.3398 10.5195V15.5195Z"
                                        fill="#1BAB6E" />
                                </svg><span>Engine Size:</span></div>
                            <div class="spec-item-title"><svg xmlns="http://www.w3.org/2000/svg" width="21"
                                    height="22" viewBox="0 0 21 22" fill="none">
                                    <g clip-path="url(#clip0_27641_2679)">
                                        <path
                                            d="M12.6406 4.67969C12.6406 4.51042 12.5755 4.36393 12.4453 4.24023C12.3151 4.11654 12.1589 4.05469 11.9766 4.05469H5.31641C5.13411 4.05469 4.97786 4.11654 4.84766 4.24023C4.71745 4.36393 4.65234 4.51042 4.65234 4.67969V9.67969C4.65234 9.84896 4.71745 9.99544 4.84766 10.1191C4.97786 10.2428 5.13411 10.3047 5.31641 10.3047H11.9766C12.1589 10.3047 12.3151 10.2428 12.4453 10.1191C12.5755 9.99544 12.6406 9.84896 12.6406 9.67969V4.67969ZM11.3125 9.05469H5.98047V5.30469H11.3125V9.05469ZM20.2969 5.36328L17.6406 4.11328C17.4714 4.03516 17.3021 4.02213 17.1328 4.07422C16.9635 4.1263 16.8333 4.23047 16.7422 4.38672C16.6641 4.54297 16.6543 4.70247 16.7129 4.86523C16.7715 5.028 16.8854 5.14844 17.0547 5.22656L18.0508 5.69531C18.0378 5.73438 18.0247 5.77344 18.0117 5.8125C17.9987 5.85156 17.9922 5.89062 17.9922 5.92969C17.9922 6.33333 18.1289 6.69466 18.4023 7.01367C18.6758 7.33268 18.9818 7.55729 19.3203 7.6875V15.3047C19.3203 15.474 19.2552 15.6204 19.125 15.7441C18.9948 15.8678 18.8385 15.9297 18.6562 15.9297C18.4609 15.9297 18.2982 15.8678 18.168 15.7441C18.0378 15.6204 17.9727 15.474 17.9727 15.3047V10.3047C17.9727 9.54948 17.696 8.88542 17.1426 8.3125C16.5892 7.73958 15.9805 7.38151 15.3164 7.23828V3.42969C15.3164 2.73958 15.0592 2.15039 14.5449 1.66211C14.0306 1.17383 13.4089 0.929688 12.6797 0.929688H4.67188C3.94271 0.929688 3.3112 1.17383 2.77734 1.66211C2.24349 2.15039 1.97656 2.73958 1.97656 3.42969V17.4141L1.01953 17.8633C0.902344 17.9154 0.811198 17.9902 0.746094 18.0879C0.68099 18.1855 0.648438 18.2995 0.648438 18.4297V20.3047C0.648438 20.474 0.720052 20.6204 0.863281 20.7441C1.00651 20.8678 1.16927 20.9297 1.35156 20.9297H16.0195C16.2018 20.9297 16.3516 20.8678 16.4688 20.7441C16.5859 20.6204 16.6445 20.474 16.6445 20.3047V18.4297C16.6445 18.2995 16.612 18.1855 16.5469 18.0879C16.4818 17.9902 16.3906 17.9154 16.2734 17.8633L15.3164 17.4141V8.52734C15.6549 8.65755 15.9609 8.88216 16.2344 9.20117C16.5078 9.52018 16.6445 9.88802 16.6445 10.3047V15.3047C16.6445 15.8125 16.8398 16.252 17.2305 16.623C17.6211 16.9941 18.0964 17.1797 18.6562 17.1797C19.2031 17.1797 19.6719 16.9941 20.0625 16.623C20.4531 16.252 20.6484 15.8125 20.6484 15.3047V5.92969C20.6484 5.79948 20.6191 5.68555 20.5605 5.58789C20.502 5.49023 20.4141 5.41536 20.2969 5.36328ZM15.3164 19.6797H1.97656V18.8008L2.95312 18.3516C3.05729 18.2995 3.14518 18.2246 3.2168 18.127C3.28841 18.0293 3.32422 17.9219 3.32422 17.8047V3.42969C3.32422 3.07812 3.45768 2.7819 3.72461 2.54102C3.99154 2.30013 4.30729 2.17969 4.67188 2.17969H12.6797C13.0443 2.17969 13.3535 2.30013 13.6074 2.54102C13.8613 2.7819 13.9883 3.07812 13.9883 3.42969V17.8047C13.9883 17.9219 14.0208 18.0293 14.0859 18.127C14.151 18.2246 14.2422 18.2995 14.3594 18.3516L15.3164 18.8008V19.6797Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2679">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0.648438 21.1797)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Highway MPG:</span></div>
                            <div class="spec-item-title"><svg xmlns="http://www.w3.org/2000/svg" width="20"
                                    height="21" viewBox="0 0 20 21" fill="none">
                                    <g clip-path="url(#clip0_27641_2712)">
                                        <path
                                            d="M10 0.71875C9.33594 0.71875 8.6849 0.783854 8.04688 0.914062C7.39583 1.04427 6.77083 1.23307 6.17188 1.48047C5.57292 1.72787 5 2.03385 4.45312 2.39844C3.90625 2.76302 3.39844 3.17969 2.92969 3.64844C2.46094 4.11719 2.04427 4.625 1.67969 5.17188C1.3151 5.71875 1.00911 6.29167 0.761719 6.89062C0.514323 7.48958 0.325521 8.11458 0.195312 8.76562C0.0651042 9.40365 0 10.0547 0 10.7188C0.117188 14.026 1.20443 16.513 3.26172 18.1797C5.31901 19.8333 7.5651 20.6602 10 20.6602C12.4349 20.6602 14.681 19.8268 16.7383 18.1602C18.7956 16.5065 19.8828 14.026 20 10.7188C20 10.0547 19.9349 9.40365 19.8047 8.76562C19.6745 8.11458 19.4857 7.48958 19.2383 6.89062C18.9909 6.29167 18.6849 5.71875 18.3203 5.17188C17.9557 4.625 17.5391 4.11719 17.0703 3.64844C16.6016 3.17969 16.0938 2.76302 15.5469 2.39844C15 2.03385 14.4271 1.72787 13.8281 1.48047C13.2292 1.23307 12.6042 1.04427 11.9531 0.914062C11.3151 0.783854 10.6641 0.71875 10 0.71875ZM10 2.37891C10.7682 2.37891 11.5202 2.48307 12.2559 2.69141C12.9915 2.89974 13.6849 3.20573 14.3359 3.60938C14.987 4 15.5729 4.47526 16.0938 5.03516C16.6146 5.59505 17.0508 6.21354 17.4023 6.89062L11.5234 8.0625C11.0026 8.16667 10.4753 8.21875 9.94141 8.21875C9.40755 8.21875 8.88021 8.16667 8.35938 8.0625L2.59766 6.91016C2.94922 6.23307 3.38542 5.61458 3.90625 5.05469C4.42708 4.49479 5.01302 4.01302 5.66406 3.60938C6.3151 3.20573 7.00846 2.89974 7.74414 2.69141C8.47982 2.48307 9.23177 2.37891 10 2.37891ZM7.5 18.668C6.73177 18.4206 6.01562 18.0723 5.35156 17.623C4.6875 17.1738 4.09505 16.6432 3.57422 16.0312C3.06641 15.4062 2.65299 14.7227 2.33398 13.9805C2.01497 13.2383 1.8099 12.4701 1.71875 11.6758L4.98047 12.3203C5.14974 12.3594 5.31901 12.4147 5.48828 12.4863C5.65755 12.5579 5.8138 12.6458 5.95703 12.75C6.11328 12.8672 6.25 12.9941 6.36719 13.1309C6.48438 13.2676 6.58854 13.4206 6.67969 13.5898L7.20703 14.5469C7.29818 14.7292 7.36979 14.9212 7.42188 15.123C7.47396 15.3249 7.5 15.5299 7.5 15.7383V18.668ZM12.5 18.668V15.7383C12.5 15.5299 12.526 15.3249 12.5781 15.123C12.6302 14.9212 12.7018 14.7292 12.793 14.5469L13.3203 13.5703C13.4115 13.4141 13.5156 13.2676 13.6328 13.1309C13.75 12.9941 13.8867 12.8672 14.043 12.75C14.1862 12.6458 14.3424 12.5579 14.5117 12.4863C14.681 12.4147 14.8568 12.3594 15.0391 12.3203L18.2812 11.6758C18.1901 12.4701 17.985 13.2383 17.666 13.9805C17.347 14.7227 16.9336 15.3997 16.4258 16.0117C15.918 16.6367 15.3288 17.1738 14.6582 17.623C13.9876 18.0723 13.2682 18.4206 12.5 18.668ZM14.707 10.6797C14.4076 10.7448 14.1178 10.8392 13.8379 10.9629C13.5579 11.0866 13.2943 11.2396 13.0469 11.4219C12.7995 11.6042 12.5749 11.8092 12.373 12.0371C12.1712 12.265 11.9987 12.5156 11.8555 12.7891L11.3281 13.7461C11.1719 14.0456 11.0514 14.3646 10.9668 14.7031C10.8822 15.0417 10.8398 15.3867 10.8398 15.7383V19.0195C10.5534 19.0456 10.2734 19.0586 10 19.0586C9.72656 19.0586 9.44661 19.0456 9.16016 19.0195V15.7383C9.16016 15.3867 9.11784 15.0417 9.0332 14.7031C8.94857 14.3646 8.82812 14.0456 8.67188 13.7461L8.14453 12.7891C8.0013 12.5156 7.82878 12.265 7.62695 12.0371C7.42513 11.8092 7.20052 11.6042 6.95312 11.4219C6.70573 11.2396 6.44206 11.0866 6.16211 10.9629C5.88216 10.8392 5.59245 10.7448 5.29297 10.6797L1.69922 9.95703C1.72526 9.70964 1.76107 9.46224 1.80664 9.21484C1.85221 8.96745 1.90755 8.72656 1.97266 8.49219L8.02734 9.70312C8.66536 9.82031 9.30339 9.87891 9.94141 9.87891C10.5794 9.87891 11.2174 9.82031 11.8555 9.70312L18.0273 8.45312C18.0924 8.70052 18.1478 8.95117 18.1934 9.20508C18.2389 9.45898 18.2747 9.70964 18.3008 9.95703L14.707 10.6797Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27641_2712">
                                            <rect width="20" height="20.5" fill="white"
                                                transform="matrix(1 0 0 -1 0 20.9688)" />
                                        </clipPath>
                                    </defs>
                                </svg><span>Driver Type:</span></div>
                        </div>


                        <!-- Block 4: Content -->
                        <div class="spec-column spec-column-content">
                            <div class="spec-item-content">28,000 miles</div>
                            <div class="spec-item-content">5</div>
                            <div class="spec-item-content">Automatic</div>
                            <div class="spec-item-content">18</div>
                            <div class="spec-item-content">4.8L</div>
                            <div class="spec-item-content">28</div>
                            <div class="spec-item-content">2WD</div>
                        </div>
                    </div>

                </section>
            </main>

        </div>
        <div class="videos-section">
            <div>
                <div>
                    <h2 class="title-video-section">Honda Civic 2025 Videos</h1>
                        <hr>
                </div>
                <div class="main-videos-section">
                    <div class="first-video-section">
                        <img width="709" height="264" src="images/aa22e030ee8f0f46f9dac462f0b51253ff95b5d7.png"
                            alt="" style="border-radius: 10px;">
                        <div>
                            <p style="font-size: 16px;font-weight:700;color:#212121;margin-bottom:.3rem;">New Mercedes GLB
                                spotted: boxy seven-seater coming soon!</p>
                            <p style="font-size:14px;font-weight:400;">February 20, 2025 by <span
                                    style='color:#1BAB6E;font-size:14px;font-weight:700;'>Wisemarket</span></p>
                            <div style="font-size:14px; font-weight:400;color:#212121">Mercedes is hard at work developing
                                a range of new electric and hybrid cars for 2025, one of them being this - the new GLB.
                                Carwow's spy photographers have snapped this SUV out and about during development testing
                            </div>
                            <button
                                style="text-decoration:underline; color:#1bab6e;background-color:transparent;font-weight:700;outline:none;margin-block:1rem;border:none ">Read
                                More</button>
                        </div>
                    </div>
                    <div class="second-video-section">
                        <div class="element-attribute">
                            <div class="side-section-box">
                                <p style="font-size:16px;font-weight:700;color:#000;margin-bottom:0px;">Wisewheels and All
                                    Pakistan Car Dealers Association...</p>
                                <p style="font-size:14px;font-weight:400;">February 20, 2025 by <span
                                        style='color:#1BAB6E;font-size:14px;font-weight:700;'>Wisemarket</span></p>
                            </div>
                            <div>
                                <img src="images/35c49d02a819a03c17a51dc91b86824859438cc6.png" width="100"
                                    height="100" alt="">
                            </div>
                        </div>
                        <div class="element-attribute">
                            <div class="side-section-box">
                                <p style="font-size:16px;font-weight:700;color:#000;margin-bottom:0px;">Wisewheels and All
                                    Pakistan Car Dealers Association...</p>
                                <p style="font-size:14px;font-weight:400;">February 20, 2025 by <span
                                        style='color:#1BAB6E;font-size:14px;font-weight:700;'>Wisemarket</span></p>
                            </div>
                            <div>
                                <img src="images/35c49d02a819a03c17a51dc91b86824859438cc6.png" width="100"
                                    height="100" alt="">
                            </div>
                        </div>
                        <div class="element-attribute">
                            <div class="side-section-box">
                                <p style="font-size:16px;font-weight:700;color:#000;margin-bottom:0px;">Wisewheels and All
                                    Pakistan Car Dealers Association...</p>
                                <p style="font-size:14px;font-weight:400;">February 20, 2025 by <span
                                        style='color:#1BAB6E;font-size:14px;font-weight:700;'>Wisemarket</span></p>
                            </div>
                            <div>
                                <img src="images/35c49d02a819a03c17a51dc91b86824859438cc6.png" width="100"
                                    height="100" alt="">
                            </div>
                        </div>
                        <div class="element-attribute">
                            <div class="side-section-box">
                                <p style="font-size:16px;font-weight:700;color:#000;margin-bottom:0px;">Wisewheels and All
                                    Pakistan Car Dealers Association...</p>
                                <p style="font-size:14px;font-weight:400;">February 20, 2025 by <span
                                        style='color:#1BAB6E;font-size:14px;font-weight:700;'>Wisemarket</span></p>
                            </div>
                            <div>
                                <img src="images/35c49d02a819a03c17a51dc91b86824859438cc6.png" width="100"
                                    height="100" alt="">
                            </div>
                        </div>
                        <div class="element-attribute">
                            <div class="side-section-box">
                                <p style="font-size:16px;font-weight:700;color:#000;margin-bottom:0px;">Wisewheels and All
                                    Pakistan Car Dealers Association...</p>
                                <p style="font-size:14px;font-weight:400;">February 20, 2025 by <span
                                        style='color:#1BAB6E;font-size:14px;font-weight:700;'>Wisemarket</span></p>
                            </div>
                            <div>
                                <img src="images/35c49d02a819a03c17a51dc91b86824859438cc6.png" width="100"
                                    height="100" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div style="padding:1rem;display:flex;justify-content:end;"><button
                        style="background-color:transparent; font-size: 16px;font-weight:600;color:#1bab6e;text-decoration:underline;border:none">Read
                        all news & updates ></button></div>
            </div>

        </div>





        <!-- 4.6 section  -->

        <section class="review-section">
            <h2>Honda Civic 2025 Reviews</h2>
            <div class="rating-section">
                <div class="overall-rating">
                    <div class="icon-heading">
                        <img src="/images/4.6 icon.png" alt="4.6 icon">
                        <h3 class="over-heading">4.6</h3>
                    </div>
                    <div class="overall-details">
                        <h3>Overall Rating</h3>
                        <p>Based on <span> 372 Reviews </span></p>
                    </div>
                </div>

                <div class="ratings-breakdown">
                    <div class="rating-item">
                        <div>
                            <h4>Style</h4>
                            <p>4.7</p>
                        </div>
                        <img src="/images/tabler-icon-color-swatch.png" alt="tabler-icon-color-swatch">
                    </div>
                    <div class="rating-item">
                        <div>
                            <h4>Style</h4>
                            <p>4.7</p>
                        </div>
                        <img src="/images/tabler-icon-color-swatch.png" alt="tabler-icon-color-swatch">
                    </div>
                    <div class="rating-item">
                        <div>
                            <h4>Style</h4>
                            <p>4.7</p>
                        </div>
                        <img src="/images/tabler-icon-color-swatch.png" alt="tabler-icon-color-swatch">
                    </div>
                    <div class="rating-item">
                        <div>
                            <h4>Style</h4>
                            <p>4.7</p>
                        </div>
                        <img src="/images/tabler-icon-color-swatch.png" alt="tabler-icon-color-swatch">
                    </div>
                    <div class="rating-item">
                        <div>
                            <h4>Style</h4>
                            <p>4.7</p>
                        </div>
                        <img src="/images/tabler-icon-color-swatch.png" alt="tabler-icon-color-swatch">
                    </div>
                </div>
            </div>
            <div class="reviews">
                <div class="review-card">
                    <div class="review-header">
                        <img src="/images/image 165.png" alt="profile" />
                        <div class="reviewer-info">
                            <h5>Ahmad Ali</h5>
                            <p>Lahore, Pakistan</p>
                        </div>
                        <div class="review-date">March 24, 2023</div>
                    </div>
                    <div class="stars">★★★★★</div>
                    <p class="review-text">
                        We promote the culture of recycling and reusing old, disused, and defective handsets. We refurbish
                        them and make them functional again, thereby helping the environment, mitigating e-waste.
                    </p>
                </div>

                <div class="review-card">
                    <div class="review-header">
                        <img src="/images/image 165.png" alt="profile" />
                        <div class="reviewer-info">
                            <h5>Ahmad Ali</h5>
                            <p>Lahore, Pakistan</p>
                        </div>
                        <div class="review-date">March 24, 2023</div>
                    </div>
                    <div class="stars">★★★★★</div>
                    <p class="review-text">
                        We promote the culture of recycling and reusing old, disused, and defective handsets. We refurbish
                        them and make them functional again, thereby helping the environment, mitigating e-waste.
                    </p>
                </div>

                <!-- More reviews as needed -->
            </div>
            <div class="action-buttons">
                <button class="btn-outline">Show All Reviews</button>
                <button class="btn-green">Write A Review</button>
            </div>
        </section>

        @include('front.custom-listing.index', [
            'heading' => ' Honda Civic Alternatives',
            'subheading' => 'Alternatives',
            'viewMore' => 'View all featured',
            'og' => $og,
        ]);

        <div class="row">
            <div class="mt-5 pb-1">
                <div class="row row-featured row-featured-category">
                    <div class="text-success font-bols fw-bold pb-0 text-center"
                        style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif; ">
                        {{ t('from_blog.pre_heading') }}</div>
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
                        <div class="fw-bold text-dark pb-0 font-size-17 text-truncate"
                            style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">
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
                        <div class="text-dark pb-0"
                            style="font-weight:600!important;
                    font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                            {{ t('from_blog.first_blog.details') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-12">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="fw-bold text-dark pb-0 font-size-17 text-truncate"
                            style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">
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
                        <div class="text-dark pb-0"
                            style="font-weight:600!important ;  font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                            {{ t('from_blog.second_blog.details') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-3 col-12">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="fw-bold text-dark pb-0 font-size-17 text-truncate"
                            style="max-width: 100%; font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif;">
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
                        <div class="text-dark pb-0"
                            style="font-weight:600!important ;  font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">
                            {{ t('from_blog.third_blog.details') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('front.sections.home.latest-listings')

        <!-- FAQ section -->
        <section class="faq-section">
            <div class="container">
                <p class="faq-heading">FAQS</p>
                <h2 class="faq-header">Honda Civic 2025 FAQs</h2>

                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                What is the price of Honda Civic 2025 in Pakistan?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We provide an array of digital services designed to add value to your business operations
                                and ease your mind...
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                What is the mileage/fuel average of Honda Civic 2025?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The Honda Civic 2025 offers impressive fuel efficiency with an average of...
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                What is the overall rating of Honda Civic?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The Honda Civic 2025 is highly rated for its features, performance, and style.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Which car is better Honda Civic vs Toyota Corolla Cross?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Both cars have their advantages, but the Civic stands out for...
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                Are the Civic Car parts easily available in Pakistan?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, Honda Civic car parts are widely available across Pakistan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="big-banner">
            <img src="images/Frame 1171277828.png" alt="">
        </div>

    </div>
@endsection
@section('before_scripts')
    @parent
    <script>
        document.querySelectorAll('.info-toggle').forEach(button => {
            button.addEventListener('click', () => {
                button.classList.toggle('active');
                const content = button.nextElementSibling;
                content.style.display = content.style.display === 'block' ? 'none' : 'block';
            });
        });
    </script>
@endsection
@section('after_scripts')
@endsection
