<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Google Fonts: Poppins + Inter + General Sans -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- General Sans (from Fontshare CDN) -->
    <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700&display=swap" rel="stylesheet">

    {{-- Noto-Sans --}}
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap"
        rel="stylesheet">

    <!-- Akira Expanded (CDN since it's not on Google Fonts) -->
    <link href="https://db.onlinewebfonts.com/c/21dbcf2f9c6b187be564fd52d0a4c6d4?family=Akira+Expanded"
        rel="stylesheet">
    <style>
        <style>body {
            font-family: 'Poppins', sans-serif;
        }

        .font-poppins {
            font-family: 'Poppins', sans-serif !important;
        }

        .font-inter {
            font-family: 'Inter', sans-serif !important;
        }

        .font-general {
            font-family: 'General Sans', sans-serif !important;
        }

        .font-akira {
            font-family: 'Akira Expanded', sans-serif !important;
        }

        .car-mela-section {
            background-image: url('/images/car-mela-bg.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 52px 72px 24px 72px;
            margin-top: -24px !important;
            text-align: center;
        }

        .car-gala-heading {
            font-size: 90px;
            font-weight: 800;
            line-height: 118%;
            color: #FFFFFF;
        }

        .car-mela-summary {
            font-size: 18px;
            font-weight: 500;
            line-height: 28px;
            color: #000000;
        }

        .car-mela-sub-summary {
            font-size: 15px;
            font-weight: 400;
            line-height: 28px;
            color: #FFFFFF;
        }

        #countdown .time-box {
            background: #FFFFFF26;
            /* translucent white */
            border-radius: 8px;
            padding: 24px 36px;
            font-family: 'Inter';
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* vertical */
            align-items: center;
            /* horizontal */
            min-width: 70px;
            text-align: center;
            /* just in case */
        }

        .countdown-number {
            display: block;
            color: #0A2A86;
            font-weight: 700;
            font-size: 60px;
            line-height: 1;
            /* prevents extra spacing */
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .fade-out {
            opacity: 0;
            transform: translateY(-8px);
        }

        .fade-in {
            opacity: 1;
            transform: translateY(0);
        }

        .countdown-text {
            color: #FFFFFF;
            font-weight: 400;
            font-size: 18px;
        }

        .event-heading {
            font-size: 54px;
            font-weight: 600;
            color: #404040;
            margin-top: 36px;
        }

        .faqs-heading {
            font-size: 54px;
            font-weight: 600;
            color: #404040;
            padding-top: 92px;
            text-align: center;
            line-height: 92px;
        }

        .faq-section {
            margin: auto;
            width: 50%;
            display: block;
        }

        .faq-question-text {
            font-size: 20px;
            font-weight: 500;
            text-align: left;
            color: #2D2D34;
        }

        .btn-close-custom {
            position: absolute;
            top: 12px;
            right: 12px;
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
            z-index: 10;
        }

        @media (max-width: 991.98px) {

            /* < lg */
            .car-mela-section {
                padding: 52px 24px 24px 24px;
                /* smaller side padding */
            }

            .car-gala-heading {
                font-size: 45px;
            }

            .event-heading {
                font-size: 28px;
                margin-top: 20px;
            }

            .countdown-number {
                font-size: 30px;
            }

            .countdown-text {
                font-size: 12px;
            }

            .faqs-heading {
                font-size: 28px;
                padding-top: 72px;
            }

            .faq-section {
                width: 90%;
            }

            .faq-question-text {
                font-size: 13px;
                /* smaller */
            }
        }
    </style>
</head>

<body>

    @php
        $carPoints = [
            'One-stop platform for used car sales & purchases',
            'Exclusive showcase of luxury, modified & exotic cars',
            'Inspections On-Site & Verified Deals',
            'Networking Hub for Auto Enthusiasts & Dealers',
        ];

        $faqs = [
            [
                'q' => 'What is the Car Gala about?',
                'a' =>
                    'The Car Gala is an automotive event where buyers and sellers of used cars can meet, explore options, and close deals. It also features displays of luxury, modified, and exotic cars for enthusiasts to enjoy.',
            ],
            [
                'q' => 'Can I buy or sell my used car at the event?',
                'a' =>
                    'Yes! Dedicated spaces will be available for individuals and dealerships to showtheir used cars for sale, and buyers can directly interact with sellers.',
            ],
            [
                'q' => 'Are luxury, modified, and exotic cars also for sale?',
                'a' =>
                    'Most luxury, modified, and exotic cars will be on display for viewing and networking. Only selected cars are invited for display.',
            ],
            [
                'q' => 'Who can participate in the Car Gala?',
                'a' =>
                    "Car owners, dealers, auto enthusiasts, buyers, and families all are welcome. Whether you're buying, selling, or simply a car lover, there's something for everyone.",
            ],
            [
                'q' => 'How do I register my car for sale?',
                'a' =>
                    'You can pre-register through our official website or at the on-site registration desk on the day of the event. Limited slots will be available, so early booking is recommended. Or call at our helpline number 042 111 10 9473.',
            ],
            [
                'q' => 'Will there be inspection services for used cars?',
                'a' =>
                    'Yes, professional car inspection services will be available to help buyers evaluate vehicle condition before purchase.',
            ],
            [
                'q' => 'Are there any entry fees?',
                'a' => 'There is no entry fee for visitors. Selling a car involve a registration fee.',
            ],
            [
                'q' => 'Can I bring my modified car for display?',
                'a' =>
                    'Absolutely! We encourage car enthusiasts to showcase their modified rides. Registration is required for display slots. Allowed/selected allowed for display only.',
            ],
            [
                'q' => 'Will there be food and entertainment at the event?',
                'a' =>
                    'Yes, food stalls and interactive activities will be arranged to make the event enjoyable for families and car lovers alike.',
            ],
            [
                'q' => 'Where and when is the Car Gala taking place?',
                'a' =>
                    'Event is planned for November 1 , 2025 at Bahria Town Lahore stay tuned for more updates on our official pages and registration channels.',
            ],
        ];

    @endphp

    @extends('front.layouts.master')
    @section('content')
     <!-- Toast Container -->
    <div id="toastContainer" 
     class="toast-container position-fixed top-0 end-0 p-3"
     style="z-index: 2000;">
</div>

        <section class="car-mela-section">
            <h1 class="font-akira car-gala-heading">CAR GALA 2025</h1>
            <p class="font-inter car-mela-summary">
                Experience the Power of Used, Luxury & Exotic Cars Under One Roof Discover the ultimate automotive showcase
                where car lovers, buyers, and sellers come together. From budget-friendly used cars ready for purchase, to
                rare luxury rides, custom-modified masterpieces, and exotic supercars, Car Gala 2025 brings every passion on
                wheels into one grand event.
            </p>
            <p class="font-inter car-mela-sub-summary">
                <strong>Buy & Sell</strong> trusted used cars with on-site inspections and direct negotiations.<br /><strong>Explore</strong> luxury brands,
                modified rides, and exotic cars up-close.<br /><strong>Connect</strong> with dealers, auto experts, and fellow enthusiasts.
            </p>
            <div id="countdown" class="d-flex gap-3 gap-md-5 justify-content-center text-center">
                <div class="time-box">
                    <span class="countdown-number" id="days">00</span>
                    <small class="countdown-text">DAYS</small>
                </div>
                <div class="time-box">
                    <span class="countdown-number" id="hours">00</span>
                    <small class="countdown-text">HOURS</small>
                </div>
                <div class="time-box">
                    <span class="countdown-number" id="minutes">00</span>
                    <small class="countdown-text">MINUTES</small>
                </div>
                <div class="time-box">
                    <span class="countdown-number" id="seconds">00</span>
                    <small class="countdown-text">SECONDS</small>
                </div>
            </div>

        </section>
        <section class="container">
            <div class="row" style="margin: 62px 0 45px 0">
                <div class="col-12 col-lg-6">
                    <h5 class="event-heading font-inter">
                        Event Details
                    </h5>
                    <p class="font-inter"
                        style="
        font-size: 16px;
        font-weight: 400;
        color: #000C21;
        margin-block: 28px;
        ">
                        Join us for an unforgettable automotive festival packed with experiences for enthusiasts and
                        families alike
                    </p>

                    {{-- @php
                        $modalTarget = doesGuestHaveAbilityToCreateListings() ? '#enrolModal' : '#quickLogin';
                    @endphp --}}
                    <button class="font-inter"
                        style="font-weight: 700; font-size: 16px; width: 100%; color: #FFFFFF; background: #000C21; border: 1px solid #000C21;
        padding: 12px 28px; display: flex; align-items: center; justify-content: space-between; border-radius: 8px;
        "data-bs-toggle="modal"
                        {{-- data-bs-target="{{ $modalTarget }}" --}}
                        data-bs-target="#enrolModal"
                        ><span>Book Your Spot Today</span> <svg width="6"
                            height="11" viewBox="0 0 6 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M0.854028 0.146215L5.85403 5.14622C5.90052 5.19265 5.9374 5.2478 5.96256 5.3085C5.98772 5.36919 6.00067 5.43426 6.00067 5.49997C6.00067 5.56567 5.98772 5.63074 5.96256 5.69144C5.9374 5.75214 5.90052 5.80728 5.85403 5.85372L0.854028 10.8537C0.760208 10.9475 0.63296 11.0002 0.500278 11.0002C0.367596 11.0002 0.240348 10.9475 0.146528 10.8537C0.0527074 10.7599 -1.60681e-08 10.6326 -2.18678e-08 10.5C-2.76676e-08 10.3673 0.0527074 10.24 0.146528 10.1462L4.7934 5.49997L0.146527 0.853716C0.100072 0.807261 0.063222 0.75211 0.0380807 0.691414C0.0129394 0.630717 -4.5611e-07 0.565663 -4.58982e-07 0.499966C-4.61853e-07 0.434268 0.0129394 0.369214 0.0380807 0.308517C0.063222 0.247821 0.100072 0.192671 0.146527 0.146215C0.192982 0.09976 0.248133 0.062911 0.308829 0.0377693C0.369526 0.0126276 0.43458 -0.000312824 0.500278 -0.000312827C0.565975 -0.00031283 0.631029 0.0126276 0.691726 0.0377693C0.752422 0.062911 0.807573 0.09976 0.854028 0.146215Z"
                                fill="white" />
                        </svg>
                    </button>

                    <div class="font-poppins" style="margin-block: 28px; font-weight: 500; font-size: 16px;">

                        {{-- Row 1: Date --}}
                        <div class="d-flex border-top py-4" style="align-items: center">
                            <div class="me-3">
                                <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_67735_19046)">
                                        <path
                                            d="M22.5 2.25001H19.25V0.750012C19.2501 0.551099 19.1712 0.360281 19.0307 0.219535C18.8901 0.0787893 18.6994 -0.000355495 18.5005 -0.000488103C18.3016 -0.000620711 18.1108 0.0782697 17.97 0.218828C17.8293 0.359387 17.7501 0.550099 17.75 0.749012V2.25001H13.25V0.750012C13.2501 0.65152 13.2307 0.553981 13.1931 0.462961C13.1555 0.371942 13.1003 0.289226 13.0307 0.219535C12.9611 0.149845 12.8784 0.0945453 12.7875 0.0567936C12.6965 0.0190419 12.599 -0.000422453 12.5005 -0.000488114C12.3016 -0.000620723 12.1108 0.0782697 11.97 0.218828C11.8293 0.359387 11.7501 0.550099 11.75 0.749012V2.25001H7.25V0.750012C7.25007 0.65152 7.23073 0.553981 7.1931 0.462961C7.15547 0.371942 7.10028 0.289226 7.03068 0.219535C6.96109 0.149845 6.87844 0.0945453 6.78747 0.0567936C6.69651 0.0190419 6.59899 -0.000422453 6.5005 -0.000488114C6.30159 -0.000620723 6.11077 0.0782697 5.97002 0.218828C5.82928 0.359387 5.75013 0.550099 5.75 0.749012V2.25001H2.5C1.96974 2.25001 1.46118 2.46059 1.08614 2.83544C0.711096 3.2103 0.500265 3.71875 0.5 4.24901V21.999C0.5 22.5294 0.710714 23.0382 1.08579 23.4132C1.46086 23.7883 1.96957 23.999 2.5 23.999H22.5C23.0304 23.999 23.5391 23.7883 23.9142 23.4132C24.2893 23.0382 24.5 22.5294 24.5 21.999V4.24901C24.4997 3.71875 24.2889 3.2103 23.9139 2.83544C23.5388 2.46059 23.0303 2.25001 22.5 2.25001ZM23 22C23 22.1324 22.9475 22.2595 22.8539 22.3532C22.7604 22.447 22.6334 22.4997 22.501 22.5H2.5C2.36739 22.5 2.24021 22.4473 2.14645 22.3536C2.05268 22.2598 2 22.1326 2 22V4.25001C2.00026 4.11758 2.05306 3.99066 2.1468 3.8971C2.24054 3.80355 2.36756 3.75101 2.5 3.75101H5.75V5.25101C5.74987 5.44992 5.82876 5.64074 5.96932 5.78149C6.10988 5.92223 6.30059 6.00138 6.4995 6.00151C6.69841 6.00164 6.88923 5.92275 7.02998 5.7822C7.17072 5.64164 7.24987 5.45092 7.25 5.25201V3.75101H11.75V5.25101C11.7499 5.44992 11.8288 5.64074 11.9693 5.78149C12.1099 5.92223 12.3006 6.00138 12.4995 6.00151C12.6984 6.00164 12.8892 5.92275 13.03 5.7822C13.1707 5.64164 13.2499 5.45092 13.25 5.25201V3.75101H17.75V5.25101C17.7499 5.44992 17.8288 5.64074 17.9693 5.78149C18.1099 5.92223 18.3006 6.00138 18.4995 6.00151C18.6984 6.00164 18.8892 5.92275 19.03 5.7822C19.1707 5.64164 19.2499 5.45092 19.25 5.25201V3.75101H22.5C22.6323 3.75128 22.759 3.80393 22.8526 3.89746C22.9461 3.99098 22.9987 4.11775 22.999 4.25001L23 22Z"
                                            fill="#9B9B9B" />
                                        <path
                                            d="M5.75 9H8.75V11.25H5.75V9ZM5.75 12.75H8.75V15H5.75V12.75ZM5.75 16.5H8.75V18.75H5.75V16.5ZM11 16.5H14V18.75H11V16.5ZM11 12.75H14V15H11V12.75ZM11 9H14V11.25H11V9ZM16.25 16.5H19.25V18.75H16.25V16.5ZM16.25 12.75H19.25V15H16.25V12.75ZM16.25 9H19.25V11.25H16.25V9Z"
                                            fill="#9B9B9B" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_67735_19046">
                                            <rect width="24" height="24" fill="white" transform="translate(0.5)" />
                                        </clipPath>
                                    </defs>
                                </svg>

                            </div>
                            <div style="margin-top: 4px">
                                <span style="font-weight: 300">Date:</span>
                                <span>November 1, 2025</span>
                            </div>
                        </div>

                        {{-- Row 2: Time --}}
                        <div class="d-flex align-items-start border-top py-4">
                            <div class="me-3">
                                <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2.5 12C2.5 6.477 6.977 2 12.5 2C18.023 2 22.5 6.477 22.5 12C22.5 17.523 18.023 22 12.5 22C6.977 22 2.5 17.523 2.5 12Z"
                                        stroke="#9B9B9B" stroke-width="2" stroke-linecap="square" />
                                    <path d="M12.5 6.5V12L15.5 15" stroke="#9B9B9B" stroke-width="2"
                                        stroke-linecap="square" />
                                </svg>

                            </div>
                            <div style="margin-top: 2px">
                                <span style="font-weight: 300">Time:</span>
                                <span>10:00 AM - 06:00 PM</span>
                            </div>
                        </div>

                        {{-- Row 3: Venue --}}
                        <div class="d-flex align-items-start border-top py-4">
                            <div class="me-3">
                                <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.5 13C14.1569 13 15.5 11.6569 15.5 10C15.5 8.34315 14.1569 7 12.5 7C10.8431 7 9.5 8.34315 9.5 10C9.5 11.6569 10.8431 13 12.5 13Z"
                                        stroke="#9B9B9B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M12.5 2C10.3783 2 8.34344 2.84285 6.84315 4.34315C5.34285 5.84344 4.5 7.87827 4.5 10C4.5 11.892 4.902 13.13 6 14.5L12.5 22L19 14.5C20.098 13.13 20.5 11.892 20.5 10C20.5 7.87827 19.6571 5.84344 18.1569 4.34315C16.6566 2.84285 14.6217 2 12.5 2Z"
                                        stroke="#9B9B9B" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>

                            </div>
                            <div style="margin-top: 1px">
                                <span style="font-weight: 300">Venue:</span>
                                <span>Venue: Bahria Town, Lahore, Pakistan</span>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="col-12 col-lg-6">
                    <img src="{{ asset('images/car-mela-cars.png') }}" alt="CarMela Cars"
                        style="display: block; margin: auto">
                    @foreach ($carPoints as $index => $point)
                        <div class="d-flex align-items-center border-bottom {{ $index === 0 ? 'pt-0 pb-3' : 'py-3' }}">
                            <!-- Icon (same for all) -->
                            <div class="me-3">
                                <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.875 4.125H4.625V19.875H20.375V14.625" stroke="#1BAB6E"
                                        stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M9.125 11.625L12.875 15.375L21.875 5.625" stroke="#1BAB6E"
                                        stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <!-- Description -->
                            <span
                                style="font-size: 16px; font-weight: 500; margin-top: 1px; color: #373E56;">{{ $point }}</span>
                        </div>
                    @endforeach

                </div>

            </div>
        </section>

        <section style="margin-bottom: 48px; background: #F4F4F4;">
            <h5 class="faqs-heading font-inter">
                FAQ's
            </h5>

            <div class="faq-section">
                @foreach ($faqs as $index => $faq)
                    <div class="faq-item" style="border-bottom: 1px solid #F0F1F7;">
                        <button class="faq-question d-flex justify-content-between align-items-center w-100 py-3"
                            style="background:none; border:none; outline:none; box-shadow:none; padding:0; cursor:pointer;"
                            data-bs-toggle="collapse" data-bs-target="#faq-{{ $index }}">

                            <span class="faq-question-text font-poppins">{{ $faq['q'] }}</span>

                            <!-- Default Plus Icon -->
                            <span class="faq-icon" style="display:flex; align-items:center; justify-content:center;">
                                <svg class="icon-plus" width="18" height="18" viewBox="0 0 18 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.8125 9H15.1875" stroke="#0936AC" stroke-width="1.6875"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M9 2.8125V15.1875" stroke="#0936AC" stroke-width="1.6875"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <!-- Minus icon hidden by default -->
                                <svg class="icon-minus d-none" width="18" height="18" viewBox="0 0 18 18"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.8125 9H15.1875" stroke="#0936AC" stroke-width="1.6875"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </button>

                        <div id="faq-{{ $index }}" class="collapse">
                            <p class="mt-2 text-muted">{{ $faq['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        <div style="height: 72px"></div>
    @endsection

    <!-- Enrol Modal -->
    <div class="modal fade" id="enrolModal" data-bs-backdrop="static" tabindex="-1"
        aria-labelledby="enrolModalLabel" aria-hidden="true" style="display:none;">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border-radius: 16px;">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="container">
                        <h2 class="mb-3 font-inter gala-model-heading" style="text-align: left">Enrol for Car Gala
                        </h2>

                        <!-- Alerts -->
                        <div id="cm-alert" class="d-none"></div>

                        <!-- Type selector (two columns) -->
                        {{-- <div style="display: flex; justify-content: space-between; align-items: baseline"
                            class=" align-items-center g-3 cm-type-wrap mb-3">
                            <div style="width: 240px; height: 124px">
                                <div class="cm-type-card sell">
                                    <input class="visually-hidden" type="radio" name="enrol_type" id="typeSell"
                                        value="sell" checked>
                                    <label class="cm-type" for="typeSell">
                                        <span class="cm-type__icon">
                                            <svg width="50" height="49" viewBox="0 0 50 49" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="24.8501" cy="24.5" r="24.25" fill="white" />
                                                <g clip-path="url(#clip0_67735_22621)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M14.9863 26.5135C12.8413 25.4545 13.0879 24.274 15.2423 24.3974L15.7246 25.276L16.3893 23.2684C16.0368 23.1563 15.7204 22.9641 15.4631 22.7141L15.4138 22.6622C15.0215 22.2564 14.7791 21.7112 14.7791 21.1164V16.2631C14.7791 15.6405 15.0412 15.0739 15.4626 14.6645C15.8845 14.2546 16.4671 14 17.1079 14H32.8916C33.5291 14 34.1118 14.256 34.5341 14.6663C34.9579 15.0749 35.2204 15.6419 35.2204 16.2631V21.1164C35.2204 21.734 34.957 22.3001 34.5351 22.7109L34.5309 22.7155C34.4418 22.8015 34.3457 22.8813 34.2435 22.9528L34.8154 25.1831L35.2448 24.3974C37.4596 24.2722 37.657 25.5229 35.3127 26.6027L35.6943 27.1702C37.2346 28.7092 37.0907 30.2459 36.8502 34.0466V35.2954C36.8502 35.683 36.524 36 36.1256 36H33.0337C32.6352 36 32.309 35.683 32.309 35.2959V34.7302H17.6952V35.2954C17.6952 35.683 17.369 36 16.9706 36H13.8787C13.4802 36 13.154 35.683 13.154 35.2959V33.6731C13.154 33.6353 13.1582 33.5993 13.162 33.5633C12.9276 30.6462 12.5976 28.0164 14.9863 26.5135ZM19.3827 20.3458L19.5412 19.485C19.8885 19.5692 20.2002 19.6111 20.4773 19.6111C20.7543 19.6111 20.9779 19.6002 21.1471 19.5783V19.2582L20.6385 19.2144C20.1787 19.1739 19.8627 19.0669 19.6912 18.8929C19.5196 18.7189 19.4343 18.4616 19.4343 18.1209C19.4343 17.6522 19.5388 17.3298 19.7479 17.1544C19.957 16.9782 20.3127 16.8903 20.8134 16.8903C21.3149 16.8903 21.7673 16.9363 22.1709 17.0278L22.0293 17.8618C21.6787 17.8062 21.3979 17.7789 21.187 17.7789C20.9756 17.7789 20.7965 17.7884 20.6493 17.8062V18.1209L21.0566 18.1596C21.5507 18.207 21.8915 18.3213 22.0799 18.5026C22.2684 18.6843 22.3631 18.9362 22.3631 19.2582C22.3631 19.4891 22.3307 19.684 22.2665 19.8434C22.2027 20.0028 22.1263 20.1235 22.0377 20.2059C21.9491 20.2884 21.824 20.3517 21.6618 20.3954C21.4996 20.4396 21.3576 20.466 21.2348 20.4751C21.1124 20.4847 20.9493 20.4888 20.7459 20.4888C20.2556 20.4888 19.8018 20.4414 19.3827 20.3458ZM25.0485 19.1101H23.9179V19.5273H25.3031V20.4063H22.7873V16.9732H25.2749L25.1338 17.8517H23.9179V18.3136H25.0485V19.1101ZM28.0452 20.4063H25.7835V16.9732H26.9141V19.5273H28.0452V20.4063ZM30.6173 20.4063H28.356V16.9732H29.4866V19.5273H30.6173V20.4063ZM17.1079 14.8016H32.8916C33.719 14.8016 34.3954 15.462 34.3954 16.2631V21.1164C34.3954 21.9175 33.7157 22.5779 32.8916 22.5779H17.1079C16.2838 22.5779 15.6041 21.9207 15.6041 21.1164V16.2631C15.6041 15.4588 16.2801 14.8016 17.1079 14.8016ZM33.0777 23.3718C33.0159 23.3772 32.954 23.3795 32.8916 23.3795H17.5466L16.7559 25.9387H33.7134L33.0777 23.3718ZM18.9337 29.9721L16.1877 29.6365C15.539 29.5663 15.3651 29.8323 15.5859 30.3752L15.8831 31.0752C15.9782 31.2556 16.1057 31.3863 16.2538 31.4774C16.4277 31.5817 16.6368 31.6332 16.8693 31.6423L19.3185 31.6614C19.9101 31.6596 20.166 31.43 19.9804 30.9026C19.8285 30.4071 19.4807 30.096 18.9337 29.9721ZM31.0668 29.9721L33.8132 29.6365C34.4615 29.5663 34.6349 29.8323 34.4146 30.3752L34.1179 31.0752C34.0223 31.2556 33.8948 31.3863 33.7467 31.4774C33.5727 31.5817 33.3637 31.6332 33.1317 31.6423L30.6824 31.6614C30.0899 31.6596 29.8345 31.43 30.0201 30.9026C30.1724 30.4071 30.5202 30.096 31.0668 29.9721Z"
                                                        fill="#1BAB6E" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_67735_22621">
                                                        <rect width="24" height="22" fill="white"
                                                            transform="translate(13 14)" />
                                                    </clipPath>
                                                </defs>
                                            </svg>

                                        </span>
                                        <span class="cm-type__text">Sell my Car</span>
                                        <span class="cm-type__tick"></span>
                                    </label>
                                </div>
                            </div>
                            <p>- or -</p>
                            <div style="width: 240px; height: 124px">
                                <div class="cm-type-card display">
                                    <input class="visually-hidden" type="radio" name="enrol_type" id="typeDisplay"
                                        value="display">
                                    <label class="cm-type" for="typeDisplay">
                                        <span class="cm-type__icon">
                                            <svg width="50" height="49" viewBox="0 0 50 49" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="24.8501" cy="24.5" r="24.25" fill="white" />
                                                <path
                                                    d="M18.7945 25.8682C17.4436 25.8682 16.3499 26.9626 16.3499 28.3136C16.3499 29.6645 17.4443 30.759 18.7945 30.759C20.1439 30.759 21.2392 29.6645 21.2392 28.3136C21.2392 26.9626 20.1439 25.8682 18.7945 25.8682ZM18.7945 29.0524C18.3885 29.0524 18.0557 28.7211 18.0557 28.3143C18.0557 27.9075 18.3885 27.5763 18.7945 27.5763C19.1998 27.5763 19.5318 27.9075 19.5318 28.3143C19.5318 28.7211 19.2005 29.0524 18.7945 29.0524Z"
                                                    fill="#1B5CB8" />
                                                <path
                                                    d="M36.5955 26.3101L36.1955 23.0572C36.1169 22.4328 35.5712 21.9749 34.9415 22.0092L34.0654 22.0581L31.3452 19.6073C31.0826 19.3715 30.7445 19.2417 30.3919 19.2417L24.8653 19.241C23.625 19.241 22.4222 19.6646 21.4551 20.4415L18.3717 22.919L14.225 23.9555C13.6923 24.0883 13.3183 24.5676 13.3183 25.1164V26.3116C13.1427 26.3108 13 26.4528 13 26.6283V28.209C13 28.4342 13.1824 28.6166 13.4076 28.6166H15.7484C15.7385 28.5151 15.7179 28.4181 15.7179 28.3143C15.7179 26.6146 17.0948 25.2392 18.7937 25.2392C20.4927 25.2392 21.8688 26.6146 21.8688 28.3143C21.8688 28.4189 21.8474 28.5158 21.8375 28.6166H28.3197C28.3105 28.5151 28.2899 28.4181 28.2899 28.3143C28.2899 26.6146 29.6668 25.2392 31.365 25.2392C33.0647 25.2392 34.4393 26.6146 34.4393 28.3143C34.4393 28.4189 34.4195 28.5158 34.4088 28.6166H36.5924C36.8176 28.6166 36.9992 28.4342 36.9992 28.209V26.7184C37.0031 26.494 36.8206 26.3101 36.5955 26.3101ZM28.393 22.313L20.6827 22.703L22.1588 21.5162C22.961 20.8712 23.9578 20.5202 24.9874 20.5202H28.393V22.313ZM29.6737 22.2481V20.5209H30.1751C30.3491 20.5209 30.5163 20.585 30.6453 20.7018L32.2191 22.1184L29.6737 22.2481Z"
                                                    fill="#1B5CB8" />
                                                <path
                                                    d="M31.3665 25.8682C30.0156 25.8682 28.9219 26.9626 28.9219 28.3136C28.9219 29.6645 30.0164 30.759 31.3665 30.759C32.7167 30.759 33.8112 29.6645 33.8112 28.3136C33.8112 26.9626 32.7167 25.8682 31.3665 25.8682ZM31.3665 29.0524C30.9597 29.0524 30.6285 28.7211 30.6285 28.3143C30.6285 27.9075 30.9597 27.5763 31.3665 27.5763C31.7718 27.5763 32.1046 27.9075 32.1046 28.3143C32.1046 28.7211 31.7726 29.0524 31.3665 29.0524Z"
                                                    fill="#1B5CB8" />
                                            </svg>
                                        </span>
                                        <span class="cm-type__text">Just Display my Car</span>
                                        <span class="cm-type__tick"></span>
                                    </label>
                                </div>
                            </div>
                        </div> --}}

                        <div class="row g-3 my-3 justify-content-center">
                            <!-- Sell my car -->
                            <div class="col-12 col-md-5 col-lg-4">
                                <div class="cm-type-card sell h-100">
                                    <input class="visually-hidden" type="radio" name="enrol_type" id="typeSell"
                                        value="sell" checked>
                                    <label
                                        class="cm-type d-flex flex-column align-items-center justify-content-center h-100"
                                        for="typeSell">
                                        <span class="cm-type__icon">
                                            <svg width="50" height="49" viewBox="0 0 50 49" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="24.8501" cy="24.5" r="24.25" fill="white" />
                                                <g clip-path="url(#clip0_67735_22621)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M14.9863 26.5135C12.8413 25.4545 13.0879 24.274 15.2423 24.3974L15.7246 25.276L16.3893 23.2684C16.0368 23.1563 15.7204 22.9641 15.4631 22.7141L15.4138 22.6622C15.0215 22.2564 14.7791 21.7112 14.7791 21.1164V16.2631C14.7791 15.6405 15.0412 15.0739 15.4626 14.6645C15.8845 14.2546 16.4671 14 17.1079 14H32.8916C33.5291 14 34.1118 14.256 34.5341 14.6663C34.9579 15.0749 35.2204 15.6419 35.2204 16.2631V21.1164C35.2204 21.734 34.957 22.3001 34.5351 22.7109L34.5309 22.7155C34.4418 22.8015 34.3457 22.8813 34.2435 22.9528L34.8154 25.1831L35.2448 24.3974C37.4596 24.2722 37.657 25.5229 35.3127 26.6027L35.6943 27.1702C37.2346 28.7092 37.0907 30.2459 36.8502 34.0466V35.2954C36.8502 35.683 36.524 36 36.1256 36H33.0337C32.6352 36 32.309 35.683 32.309 35.2959V34.7302H17.6952V35.2954C17.6952 35.683 17.369 36 16.9706 36H13.8787C13.4802 36 13.154 35.683 13.154 35.2959V33.6731C13.154 33.6353 13.1582 33.5993 13.162 33.5633C12.9276 30.6462 12.5976 28.0164 14.9863 26.5135ZM19.3827 20.3458L19.5412 19.485C19.8885 19.5692 20.2002 19.6111 20.4773 19.6111C20.7543 19.6111 20.9779 19.6002 21.1471 19.5783V19.2582L20.6385 19.2144C20.1787 19.1739 19.8627 19.0669 19.6912 18.8929C19.5196 18.7189 19.4343 18.4616 19.4343 18.1209C19.4343 17.6522 19.5388 17.3298 19.7479 17.1544C19.957 16.9782 20.3127 16.8903 20.8134 16.8903C21.3149 16.8903 21.7673 16.9363 22.1709 17.0278L22.0293 17.8618C21.6787 17.8062 21.3979 17.7789 21.187 17.7789C20.9756 17.7789 20.7965 17.7884 20.6493 17.8062V18.1209L21.0566 18.1596C21.5507 18.207 21.8915 18.3213 22.0799 18.5026C22.2684 18.6843 22.3631 18.9362 22.3631 19.2582C22.3631 19.4891 22.3307 19.684 22.2665 19.8434C22.2027 20.0028 22.1263 20.1235 22.0377 20.2059C21.9491 20.2884 21.824 20.3517 21.6618 20.3954C21.4996 20.4396 21.3576 20.466 21.2348 20.4751C21.1124 20.4847 20.9493 20.4888 20.7459 20.4888C20.2556 20.4888 19.8018 20.4414 19.3827 20.3458ZM25.0485 19.1101H23.9179V19.5273H25.3031V20.4063H22.7873V16.9732H25.2749L25.1338 17.8517H23.9179V18.3136H25.0485V19.1101ZM28.0452 20.4063H25.7835V16.9732H26.9141V19.5273H28.0452V20.4063ZM30.6173 20.4063H28.356V16.9732H29.4866V19.5273H30.6173V20.4063ZM17.1079 14.8016H32.8916C33.719 14.8016 34.3954 15.462 34.3954 16.2631V21.1164C34.3954 21.9175 33.7157 22.5779 32.8916 22.5779H17.1079C16.2838 22.5779 15.6041 21.9207 15.6041 21.1164V16.2631C15.6041 15.4588 16.2801 14.8016 17.1079 14.8016ZM33.0777 23.3718C33.0159 23.3772 32.954 23.3795 32.8916 23.3795H17.5466L16.7559 25.9387H33.7134L33.0777 23.3718ZM18.9337 29.9721L16.1877 29.6365C15.539 29.5663 15.3651 29.8323 15.5859 30.3752L15.8831 31.0752C15.9782 31.2556 16.1057 31.3863 16.2538 31.4774C16.4277 31.5817 16.6368 31.6332 16.8693 31.6423L19.3185 31.6614C19.9101 31.6596 20.166 31.43 19.9804 30.9026C19.8285 30.4071 19.4807 30.096 18.9337 29.9721ZM31.0668 29.9721L33.8132 29.6365C34.4615 29.5663 34.6349 29.8323 34.4146 30.3752L34.1179 31.0752C34.0223 31.2556 33.8948 31.3863 33.7467 31.4774C33.5727 31.5817 33.3637 31.6332 33.1317 31.6423L30.6824 31.6614C30.0899 31.6596 29.8345 31.43 30.0201 30.9026C30.1724 30.4071 30.5202 30.096 31.0668 29.9721Z"
                                                        fill="#1BAB6E" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_67735_22621">
                                                        <rect width="24" height="22" fill="white"
                                                            transform="translate(13 14)" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                        </span>
                                        <span class="cm-type__text">Sell my Car</span>
                                        <div class="cm-type__tick">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M8.99996 0.666626C4.41663 0.666626 0.666626 4.41663 0.666626 8.99996C0.666626 13.5833 4.41663 17.3333 8.99996 17.3333C13.5833 17.3333 17.3333 13.5833 17.3333 8.99996C17.3333 4.41663 13.5833 0.666626 8.99996 0.666626ZM8.99996 15.6666C5.32496 15.6666 2.33329 12.675 2.33329 8.99996C2.33329 5.32496 5.32496 2.33329 8.99996 2.33329C12.675 2.33329 15.6666 5.32496 15.6666 8.99996C15.6666 12.675 12.675 15.6666 8.99996 15.6666ZM12.825 5.31663L7.33329 10.8083L5.17496 8.65829L3.99996 9.83329L7.33329 13.1666L14 6.49996L12.825 5.31663Z"
                                                    fill="white" />
                                            </svg>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- OR separator (optional, only show on md+ screens) -->
                            <div class="col-12 d-none d-md-flex align-items-center justify-content-center col-md-2">
                                <p class="mb-0">- or -</p>
                            </div>

                            <!-- Just display my car -->
                            <div class="col-12 col-md-5 col-lg-4">
                                <div class="cm-type-card display h-100">
                                    <input class="visually-hidden" type="radio" name="enrol_type" id="typeDisplay"
                                        value="display">
                                    <label
                                        class="cm-type d-flex flex-column align-items-center justify-content-center h-100"
                                        for="typeDisplay">
                                        <span class="cm-type__icon">
                                            <svg width="50" height="49" viewBox="0 0 50 49" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="24.8501" cy="24.5" r="24.25" fill="white" />
                                                <path
                                                    d="M18.7945 25.8682C17.4436 25.8682 16.3499 26.9626 16.3499 28.3136C16.3499 29.6645 17.4443 30.759 18.7945 30.759C20.1439 30.759 21.2392 29.6645 21.2392 28.3136C21.2392 26.9626 20.1439 25.8682 18.7945 25.8682ZM18.7945 29.0524C18.3885 29.0524 18.0557 28.7211 18.0557 28.3143C18.0557 27.9075 18.3885 27.5763 18.7945 27.5763C19.1998 27.5763 19.5318 27.9075 19.5318 28.3143C19.5318 28.7211 19.2005 29.0524 18.7945 29.0524Z"
                                                    fill="#1B5CB8" />
                                                <path
                                                    d="M36.5955 26.3101L36.1955 23.0572C36.1169 22.4328 35.5712 21.9749 34.9415 22.0092L34.0654 22.0581L31.3452 19.6073C31.0826 19.3715 30.7445 19.2417 30.3919 19.2417L24.8653 19.241C23.625 19.241 22.4222 19.6646 21.4551 20.4415L18.3717 22.919L14.225 23.9555C13.6923 24.0883 13.3183 24.5676 13.3183 25.1164V26.3116C13.1427 26.3108 13 26.4528 13 26.6283V28.209C13 28.4342 13.1824 28.6166 13.4076 28.6166H15.7484C15.7385 28.5151 15.7179 28.4181 15.7179 28.3143C15.7179 26.6146 17.0948 25.2392 18.7937 25.2392C20.4927 25.2392 21.8688 26.6146 21.8688 28.3143C21.8688 28.4189 21.8474 28.5158 21.8375 28.6166H28.3197C28.3105 28.5151 28.2899 28.4181 28.2899 28.3143C28.2899 26.6146 29.6668 25.2392 31.365 25.2392C33.0647 25.2392 34.4393 26.6146 34.4393 28.3143C34.4393 28.4189 34.4195 28.5158 34.4088 28.6166H36.5924C36.8176 28.6166 36.9992 28.4342 36.9992 28.209V26.7184C37.0031 26.494 36.8206 26.3101 36.5955 26.3101ZM28.393 22.313L20.6827 22.703L22.1588 21.5162C22.961 20.8712 23.9578 20.5202 24.9874 20.5202H28.393V22.313ZM29.6737 22.2481V20.5209H30.1751C30.3491 20.5209 30.5163 20.585 30.6453 20.7018L32.2191 22.1184L29.6737 22.2481Z"
                                                    fill="#1B5CB8" />
                                                <path
                                                    d="M31.3665 25.8682C30.0156 25.8682 28.9219 26.9626 28.9219 28.3136C28.9219 29.6645 30.0164 30.759 31.3665 30.759C32.7167 30.759 33.8112 29.6645 33.8112 28.3136C33.8112 26.9626 32.7167 25.8682 31.3665 25.8682ZM31.3665 29.0524C30.9597 29.0524 30.6285 28.7211 30.6285 28.3143C30.6285 27.9075 30.9597 27.5763 31.3665 27.5763C31.7718 27.5763 32.1046 27.9075 32.1046 28.3143C32.1046 28.7211 31.7726 29.0524 31.3665 29.0524Z"
                                                    fill="#1B5CB8" />
                                            </svg>
                                        </span>
                                        <span class="cm-type__text">Just Display my Car</span>
                                        <div class="cm-type__tick">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M8.99996 0.666626C4.41663 0.666626 0.666626 4.41663 0.666626 8.99996C0.666626 13.5833 4.41663 17.3333 8.99996 17.3333C13.5833 17.3333 17.3333 13.5833 17.3333 8.99996C17.3333 4.41663 13.5833 0.666626 8.99996 0.666626ZM8.99996 15.6666C5.32496 15.6666 2.33329 12.675 2.33329 8.99996C2.33329 5.32496 5.32496 2.33329 8.99996 2.33329C12.675 2.33329 15.6666 5.32496 15.6666 8.99996C15.6666 12.675 12.675 15.6666 8.99996 15.6666ZM12.825 5.31663L7.33329 10.8083L5.17496 8.65829L3.99996 9.83329L7.33329 13.1666L14 6.49996L12.825 5.31663Z"
                                                    fill="white" />
                                            </svg>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>


                        <!-- Form -->
                        <form id="carMelaForm" class="needs-validation" novalidate enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="type" id="typeHidden" value="sell">

                            @php
                                $user = auth()->user();
                            @endphp
                            <div class="row g-4">
                                {{-- LEFT COLUMN (one field per row) --}}
                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label cm-lbl">Name</label>
                                        <input type="text" class="form-control cm-input" name="name"
                                            value="{{ @$user->name }}" placeholder="Example: Ali" required>
                                        <div class="invalid-feedback name_err">Name is required.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label cm-lbl">Make</label>
                                        <input type="text" class="form-control cm-input" name="make"
                                            placeholder="Example (e.g., Toyota)" minlength="2" maxlength="100"
                                            required>
                                        <div class="invalid-feedback make_err">
                                            Make is required (must be between 2 and 100 characters).
                                        </div>
                                    </div>


                                    <div class="mb-3">
                                        <label class="form-label cm-lbl">Model</label>
                                        <input type="text" class="form-control cm-input" name="model"
                                            placeholder="Example (e.g., Corolla)" minlength="2" maxlength="100"
                                            required>
                                        <div class="invalid-feedback model_err">
                                            Model is required (must be between 2 and 100 characters).
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label cm-lbl">Variant</label>
                                        <input type="text" class="form-control cm-input" name="variant"
                                            placeholder="Example (e.g., GLI)" minlength="2" maxlength="100"
                                            required>
                                        <div class="invalid-feedback variant_err">
                                            Variant is required (must be between 2 and 100 characters).
                                        </div>
                                    </div>


                                    <div class="sell-only mb-3">
                                        <label class="form-label cm-lbl">Engine Capacity</label>
                                        <input type="number" class="form-control cm-input" name="engine_capacity"
                                            min="600" max="8000" required
                                            placeholder="Example (e.g., 1300 cc)">
                                        <div class="invalid-feedback">
                                            Please enter a valid engine capacity between 600 cc and 8000 cc.
                                        </div>
                                    </div>

                                    <div class="sell-only mb-3">
                                        <label class="form-label cm-lbl">Year of Manufacture</label>
                                        <input type="number" class="form-control cm-input"
                                            name="year_of_manufacture" placeholder="Example (e.g., 2020)"
                                            min="1950" max="<?= date('Y') ?>" required>
                                        <div class="invalid-feedback">
                                            Year must be between 1950 and <?= date('Y') ?>.
                                        </div>
                                    </div>

                                    <div class="display-only mt-3 d-none">
                                        <label class="form-label cm-lbl">Horsepower</label>
                                        <input type="number" class="form-control cm-input" name="horsepower"
                                            placeholder="Example Horsepower (2 - 2000)" min="2" max="2000"
                                            required>
                                        <div class="invalid-feedback">
                                            Horsepower must be between 2 and 2000.
                                        </div>
                                    </div>

                                    <div class="display-only mt-3 d-none">
                                        <label class="form-label cm-lbl">Top Speed</label>
                                        <input type="number" class="form-control cm-input" name="top_speed"
                                            min="0" max="500" required
                                            placeholder="Example Top Speed (0 - 500 km/h)">
                                        <div class="invalid-feedback">
                                            Please enter a valid top speed between 0 and 500 km/h.
                                        </div>
                                    </div>

                                </div>

                                {{-- RIGHT COLUMN (one field per row) --}}
                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                    <label class="form-label cm-lbl">Contact Number</label>
                                    <input type="tel" class="form-control cm-input" id="contact_number"
                                        name="contact_number" value="{{ @$user->phone_national }}"
                                        placeholder="03XXXXXXXXX or +923XXXXXXXXX"
                                        pattern="^(?:0|\+92)3\d{9}$" required>
                                    <div class="invalid-feedback contact_number_err">
                                        Please enter a valid Pakistan mobile number (e.g., 03XXXXXXXXX or +923XXXXXXXXX).
                                    </div>
                                </div>

                                    <div class="mb-3">
                                        <label class="form-label cm-lbl">Email</label>
                                        <input type="text" class="form-control cm-input" name="email"
                                            value="{{ @$user->email }}" placeholder="example@gmail.com" required>
                                        <div class="invalid-feedback email_err">Email is required.</div>
                                    </div>

                                    <div class="sell-only mb-3">
                                        <label class="form-label cm-lbl">Transmission</label>
                                        <input type="text" class="form-control cm-input" name="transmission"
                                            placeholder="Example (e.g., Automatic, Manual)" minlength="2"
                                            maxlength="100" required>
                                        <div class="invalid-feedback transmission_err">
                                            Transmission is required (must be between 2 and 100 characters).
                                        </div>
                                    </div>


                                    <div class="mb-0">
                                        <label class="form-label cm-lbl">Ride/Chassis Number</label>
                                        <input type="text" class="form-control cm-input" name="chassis_number"
                                            maxlength="30"
                                            placeholder="Example (e.g., ABC123456789XYZ01)" required>
                                        <div class="invalid-feedback chassis_err">Please enter a valid chassis number.</div>
                                    </div>
                                    <div class="sell-only mt-3">
                                        <label class="form-label cm-lbl">Asking Price</label>
                                        <input type="number" class="form-control cm-input" name="price"
                                            min="0" placeholder="Enter price" required>
                                        <div class="invalid-feedback">
                                            Please enter a valid asking price (must be 0 or higher).
                                        </div>
                                    </div>
                                    <div class="display-only mt-3 d-none">
                                        <label class="form-label cm-lbl">0-100 km/h (seconds)</label>
                                        <input type="number" class="form-control cm-input" name="zero_to_hundred"
                                            step="0.1" min="0.1" required placeholder="Example (e.g., 7.5)">
                                        <div class="invalid-feedback">
                                            Please enter a valid acceleration time greater than 0 seconds.
                                        </div>
                                    </div>

                                    <div class="display-only mt-3 d-none">
                                        <label class="form-label cm-lbl">What's Cool About My Ride</label>
                                        <textarea class="form-control cm-input" style="min-height: 130px;" name="whats_cool" rows="10"
                                            placeholder="Write what's cool"></textarea>
                                    </div>
                                    <div class="sell-only mt-3">
                                        <label class="form-label cm-lbl">Mileage</label>
                                        <input type="number" class="form-control cm-input" name="mileage"
                                            min="0" required placeholder="Example (e.g., 45000)">
                                        <div class="invalid-feedback">
                                            Please enter a valid mileage (numbers only, 0 or higher).
                                        </div>
                                    </div>

                                </div>

                                {{-- ALL IMAGE BOXES IN ONE ROW --}}
                                <div class="col-12">
                                    <label class="upload-image-text">Upload Images <span style="color: red;">*</span></label>

                                    {{-- Equal-size boxes using CSS Grid --}}
                                    <div class="upload-grid">
                                        <label class="upload-box">
                                            <span class="plus">+</span>
                                            <img class="preview d-none" alt="Preview">
                                            <input type="file" name="pictures[]" accept="image/*">
                                        </label>

                                        <label class="upload-box">
                                            <span class="plus">+</span>
                                            <img class="preview d-none" alt="Preview">
                                            <input type="file" name="pictures[]" accept="image/*">
                                        </label>

                                        <label class="upload-box">
                                            <span class="plus">+</span>
                                            <img class="preview d-none" alt="Preview">
                                            <input type="file" name="pictures[]" accept="image/*">
                                        </label>

                                        <label class="upload-box">
                                            <span class="plus">+</span>
                                            <img class="preview d-none" alt="Preview">
                                            <input type="file" name="pictures[]" accept="image/*">
                                        </label>
                                    </div>
                                    <div id="imageError" class="text-danger small mt-1"></div>
                                </div>


                                {{-- OPTIONAL SERVICES --}}
                                <div style="margin-inline: 15px; font-family: 'Noto Sans JP', sans-serif;"
                                    class="col-12 optional_div">
                                    <label style="margin-left: -10px" class="optional-services-text">Optional
                                        services</label>
                                    <div class="row g-3 g-lg-4">
                                        <!-- Car Inspection Report -->
                                        <div class="col-12 col-md-5 opt-card">
                                            <div class="opt-title mb-3">Upload Car Inspection<br /> Report (if
                                                available)</div>

                                            <label for="inspection_report"
                                                style="display:inline-block; padding:6px 24px; background:#0A2A86; color:#fff; font-size:11px; font-weight:400; border-radius:2px; cursor:pointer;">
                                                Upload
                                            </label>

                                            <input type="file" class="form-control cm-input"
                                                id="inspection_report" name="inspection_report" accept=".pdf"
                                                style="display:none;">

                                            <span id="inspection_report_name"
                                                style="font-size:12px; margin-left:10px; color:#333;"></span>

                                            <div class="invalid-feedback inspection_report_err">
                                                Only PDF file type is allowed. Please upload a valid PDF file.
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-7">
                                            <div class="option-service-heading">Car Inspection - Buy with Confidence
                                                
                                            </div>
                                            <span class="option-service-deiscription">Don't just buy a car buy peace of
                                                mind.</span>
                                            <ul style="list-style-type:disc; padding-left:20px; margin:0;"
                                                class="option-service-items">
                                                <li style="display:list-item; list-style-type:disc;">
                                                    Get a <strong>detailed 190+ point inspection</strong> before making
                                                    a decision.
                                                </li>
                                                <li style="display:list-item; list-style-type:disc;">
                                                    Verify the <strong>engine, body, suspension, and
                                                        electronics</strong> with expert
                                                    checks.
                                                </li>
                                                <li style="display:list-item; list-style-type:disc;">
                                                    Avoid hidden issues and costly repairs later.
                                                </li>
                                                <li style="display:list-item; list-style-type:disc;">
                                                    Trusted by thousands of car buyers for <strong>accurate and unbiased
                                                        reports.</strong>
                                                </li>
                                            </ul>
                                            <span style="text-decoration: underline; color: #0094E3"><a
                                                        href="/car-inspection" target="_blank">Get Car Inspection Peport: Boost Your Deal</a></span>
                                        </div>
                                    </div>
                                </div>

                                <div style="margin-inline: 15px; font-family: 'Noto Sans JP', sans-serif;"
                                    class="col-12 optional_div">
                                    <div class="row g-3 g-lg-4">
                                        <!-- Auction Sheet Report -->
                                        <div class="col-12 col-md-5 opt-card">
                                            <div class="opt-title mb-3">Upload Auction Sheet<br /> Report (if
                                                available)</div>

                                            <label for="auction_sheet_report"
                                                style="display:inline-block; padding:6px 24px; background:#0A2A86; color:#fff; font-size:11px; font-weight:400; border-radius:2px; cursor:pointer;">
                                                Upload
                                            </label>

                                            <input type="file" class="form-control cm-input"
                                                id="auction_sheet_report" name="auction_sheet_report" accept=".pdf"
                                                style="display:none;">

                                            <span id="auction_sheet_report_name"
                                                style="font-size:12px; margin-left:10px; color:#333;"></span>

                                            <div class="invalid-feedback auction_sheet_report_err">
                                                Only PDF file type is allowed. Please upload a valid PDF file.
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-7">
                                            <div class="option-service-heading">Auction Sheet Verification - Know the
                                                
                                            </div>
                                            <span class="option-service-deiscription">Every imported car has a past
                                                make sure you know it.</span>
                                            <ul style="list-style-type:disc; padding-left:20px; margin:0;"
                                                class="option-service-items">

                                                <li style="display:list-item; list-style-type:disc;">
                                                    Verify the <strong>authentic auction sheet</strong> for accident,
                                                    repair, and mileage
                                                    history.
                                                </li>
                                                <li style="display:list-item; list-style-type:disc;">
                                                    Ensure you're paying the <strong>right price</strong> for the right
                                                    car
                                                </li>
                                                <li style="display:list-item; list-style-type:disc;">
                                                    Protect yourself from <strong>tampered or fake Milage.</strong>
                                                </li>
                                                <li style="display:list-item; list-style-type:disc;">
                                                    Fast, reliable, and 100% verified reports directly from Japan.
                                                </li>
                                            </ul>
                                            <span style="text-decoration: underline; color: #0094E3"><a
                                                        href="/auctionsheet" target="_blank">Check Auction Sheet: Be Confident</a></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit centered -->
                            <div style="margin-top: 56px; margin-bottom: 50px;" class="d-flex justify-content-center">
                                <button id="submitBtn" type="submit" style="background: #1BA16E; width: 50%"
                                    class="btn btn-success px-5">
                                    <span class="spinner-border spinner-border-sm me-2 d-none" role="status"></span>
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Page loader -->
                    <div id="pageLoader">
                        <div class="h-100 d-flex align-items-center justify-content-center">
                            <div class="spinner-border" role="status" aria-label="Loading"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        .upload-image-text {
            font-family: 'Noto Sans JP', sans-serif;
            font-weight: 400;
            font-size: 13px;
            color: #000000A6;
        }

        .optional-services-text {
            font-family: 'Noto Sans JP', sans-serif;
            font-weight: 700;
            font-size: 16px;
            color: #000000D9;
        }

        .option-service-heading {
            font-family: 'Noto Sans JP', sans-serif;
            font-weight: 700;
            font-size: 12px;
            color: #000000;
        }

        .option-service-deiscription {
            ont-family: 'Noto Sans JP', sans-serif;
            font-weight: 400;
            font-size: 12px;
            color: #000000;
        }

        .option-service-items {
            font-family: 'Noto Sans JP', sans-serif;
            list-style-type: disc;
            /* show default bullets */
            font-weight: 300;
            font-size: 11px;
            color: #000000;
            padding-left: 20px;
            /* ensure bullets have space */
        }

        .gala-model-heading {
            font-size: 32px;
            font-weight: 600;
            color: #000000;
        }

        /* .container-narrow{max-width:1024px} */
        .cm-input {
            border-radius: 2px;
        }

        .cm-lbl {
            font-family: 'Noto Sans JP', sans-serif;
            font-size: .92rem;
            font-weight: 400;
            color: #000000A6;
        }

        /* Type radio cards — two columns aligned */
        .cm-type-wrap .col-lg-6 {
            display: flex;
        }

        .cm-type-card {
            position: relative;
            width: 100%;
        }

        .cm-type {
            display: flex;
            align-items: center;
            gap: .8rem;
            width: 100%;
            min-height: 86px;
            padding: 0 18px;
            border-radius: 14px;
            cursor: pointer;
            user-select: none;
            border: 1px solid #e6e6e6;
            background: #fff;
            transition: box-shadow .2s, background .2s, color .2s;
        }

        .cm-type__icon {
            display: grid;
            place-items: center;
            color: #1a73e8;
            flex: 0 0 44px;
            margin-top: 19px;
        }

        .cm-type__text {
            font-weight: 600;
            white-space: nowrap;
            margin-bottom: 19px;
        }

        .cm-type__tick {
            position: absolute;
            top: 10px;
            right: 12px;
        }

        .cm-type-card.sell input:checked+.cm-type {
            background: linear-gradient(180deg, #16b45c, #0f9a4b);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 6px 24px rgba(23, 155, 79, .25);
        }

        .cm-type-card.sell input:checked+.cm-type .cm-type__icon {
            color: #fff
        }

        /* .cm-type-card.sell input:checked+.cm-type .cm-type__tick {
            background: #29d17a;
            border-color: #fff
        } */

        .cm-type-card.display input:checked+.cm-type {
            background: linear-gradient(180deg, #3182f6, #2769d9);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 6px 24px rgba(39, 105, 217, .25);
        }

        .cm-type-card.display input:checked+.cm-type .cm-type__icon {
            color: #fff
        }

        /* .cm-type-card.display input:checked+.cm-type .cm-type__tick {
            background: #5aa0ff;
            border-color: #fff
        } */

        /* Center “or” on lg+ */
        .cm-or {
            display: none;
        }

        @media (min-width:992px) {
            .cm-or {
                display: block;
                text-align: center;
                font-size: .85rem;
                color: #9aa6b2;
                line-height: 86px;
            }

            #enrolModal .modal-dialog {
                max-width: 60%;
                /* or set px like 1400px */
                width: 60%;
                /* ensures it grows wider */
            }
        }

        /* Upload boxes with preview */
        .upload-box {
            border: 2px dashed #00000026;
            border-radius: 2px;
            height: 146px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: #fafbfc;
            position: relative;
            cursor: pointer;
            overflow: hidden;
        }

        .upload-box .plus {
            font-size: 28px;
            line-height: 1;
            color: #00000073;
        }

        .upload-box input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .upload-box img.preview {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .file-error {
        display: none;
        }

        .file-error.show {
        display: block;
        margin-top: 4px;
        }

        /* Optional services */
        .opt-card {
            border: 1px dashed #00000026;
            border-radius: 2px;
            background: #fff;
            padding: 18px;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .opt-title {
            font-size: 11px;
            font-weight: 400;
            color: #000000A6;
        }

        .opt-sub {
            font-size: .82rem;
            color: #6c757d
        }

        .opt-link {
            font-size: .78rem
        }

        /* Grid guarantees same width; aspect-ratio guarantees same height */
        .upload-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 48px;
        }

        @media (max-width: 992px) {
            .upload-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
            }
        }

        @media (max-width: 480px) {
            .upload-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            /* still two across on very small phones */
        }

        /* The box itself */
        .upload-box {
            position: relative;
            width: 100%;
            height: 146px;
            /* aspect-ratio: 16/6;              <- uniform height; tweak to taste (e.g., 16/7) */
            border: 1px dashed #e1e5eb;
            border-radius: 2px;
            background: #fafbfc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
        }

        .upload-box .plus {
            font-size: 28px;
            line-height: 1;
            color: #00000073;
        }

        .upload-box input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .upload-box img.preview {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }


        /* page loader */
        #pageLoader {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, .6);
            backdrop-filter: blur(2px);
            display: none;
            z-index: 1050
        }
    </style>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true"
        style="display:none;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center" style="border-radius: 12px; padding: 20px;">

                <!-- Close Icon -->
                <button type="button" class="btn-close ms-auto me-2 mt-2" data-bs-dismiss="modal"
                    aria-label="Close"></button>

                <!-- Success Image -->
                <img src="{{ asset('images/enrol-success.png') }}" alt="Success" class="img-fluid mb-3"
                    style="max-width: 200px; margin: 0 auto;">

                <!-- Terms and Conditions -->
                <a href="https://wisewheels.com.pk/page/wisewheels-car-gala-terms-conditions" target="_blank"
                    rel="noopener noreferrer"
                    style="font-size: 12px; margin-bottom: 20px; font-weight: 500; text-decoration: underline;"
                    class="font-inter fw-bold">
                    Terms & Conditions
                </a>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById('typeSell').addEventListener('change', function() {
                document.querySelectorAll('.optional_div').forEach(div => div.style.display = 'block');
            });
            document.getElementById('typeDisplay').addEventListener('change', function() {
                document.querySelectorAll('.optional_div').forEach(div => div.style.display = 'none');
            });

            function bindFileName(inputId, spanId) {
                const input = document.getElementById(inputId);
                const span = document.getElementById(spanId);
                if (!input || !span) return;

                input.addEventListener("change", function() {
                    const file = this.files?.[0];
                    span.textContent = file ? file.name : "";
                });
            }

            bindFileName("inspection_report", "inspection_report_name");
            bindFileName("auction_sheet_report", "auction_sheet_report_name");
        });
    </script>

    <script>
        function validatePDF(inputId, nameId, errorClass) {
            const fileInput = document.getElementById(inputId);
            const fileNameSpan = document.getElementById(nameId);
            const errorBox = document.querySelector("." + errorClass);

            fileInput.addEventListener("change", function() {
                const file = fileInput.files[0];

                if (file) {
                    if (file.type !== "application/pdf") {
                        fileInput.value = ""; // reset input
                        fileNameSpan.textContent = "";
                        errorBox.style.display = "block";
                        errorBox.textContent = "Only PDF files are allowed.";
                        fileInput.classList.add("is-invalid");
                    } else {
                        fileNameSpan.textContent = file.name;
                        errorBox.style.display = "none";
                        fileInput.classList.remove("is-invalid");
                    }
                }
            });
        }

        // ✅ Apply validation for both fields
        validatePDF("inspection_report", "inspection_report_name", "inspection_report_err");
        validatePDF("auction_sheet_report", "auction_sheet_report_name", "auction_sheet_report_err");
    </script>

    <script>

        function showToast(messages) {
    const toastContainer = document.getElementById("toastContainer");
    if (!toastContainer) return;

    const toastEl = document.createElement("div");
    toastEl.className = "toast align-items-center text-bg-danger border-0 mb-2";
    toastEl.setAttribute("role", "alert");
    toastEl.setAttribute("aria-live", "assertive");
    toastEl.setAttribute("aria-atomic", "true");

    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${messages.map(m => `<div>• ${m}</div>`).join("")}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;

    toastContainer.appendChild(toastEl);

    const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
    toast.show();
}

        (function() {
            var api_header_token = "{{ config('larapen.core.api.token') }}";
            const form = document.getElementById('carMelaForm');
            const typeSell = document.getElementById('typeSell');
            const typeDisplay = document.getElementById('typeDisplay');
            const typeHidden = document.getElementById('typeHidden');
            const sellOnly = [...document.querySelectorAll('.sell-only')];
            const displayOnly = [...document.querySelectorAll('.display-only')];
            const submitBtn = document.getElementById('submitBtn');
            const btnSpin = submitBtn.querySelector('.spinner-border');
            const alertBox = document.getElementById('cm-alert');
            const pageLoader = document.getElementById('pageLoader');

            // Toggle sections based on type
            function setMode(mode) {
    const isSell = mode === 'sell';
    sellOnly.forEach(el => el.classList.toggle('d-none', !isSell));
    displayOnly.forEach(el => el.classList.toggle('d-none', isSell));

    // Fields required in SELL mode
    const sellFields = ['price', 'mileage', 'year_of_manufacture', 'engine_capacity', 'transmission'];

    // Fields required in DISPLAY mode
    const displayFields = ['horsepower', 'top_speed', 'zero_to_hundred'];

    // Apply requirements for SELL fields
    sellFields.forEach(name => {
        if (form[name]) {
            form[name].toggleAttribute('required', isSell);
            if (!isSell) form[name].value = ''; // clear when switching away
        }
    });

    // Apply requirements for DISPLAY fields
    displayFields.forEach(name => {
        if (form[name]) {
            form[name].toggleAttribute('required', !isSell);
            if (isSell) form[name].value = ''; // clear when switching away
        }
    });

    // Special handling for "what's cool"
    if (isSell && form['whats_cool']) form['whats_cool'].value = '';

    // Clear validation state for hidden inputs
    form.querySelectorAll('.sell-only input, .sell-only select, .sell-only textarea, .display-only input, .display-only select, .display-only textarea')
        .forEach(el => {
            if (el.closest('.d-none')) {
                el.classList.remove("is-valid", "is-invalid");
                el.removeAttribute("required"); // hidden should not block validation
            }
        });
}

            setMode('sell');
            typeSell.addEventListener('change', () => {
                typeHidden.value = 'sell';
                setMode('sell');
            });
            typeDisplay.addEventListener('change', () => {
                typeHidden.value = 'display';
                setMode('display');
            });

            // Alerts + loader helpers
            function showAlert(kind, msg) {
                alertBox.className = 'alert alert-' + kind;
                alertBox.textContent = msg;
            }

            function clearAlert() {
                alertBox.className = 'd-none';
                alertBox.textContent = '';
            }

            // Reset form when modal closes
            const enrolModal = document.getElementById("enrolModal");

            enrolModal.addEventListener("hidden.bs.modal", function() {
                form.reset();
                form.classList.remove('was-validated'); // 🔑 clear validation state
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove(
                'is-invalid')); // 🔑 clear invalids
                document.querySelectorAll('.upload-box').forEach(b => {
                    b.querySelector('input').value = '';
                    b.querySelector('.preview').src = '';
                    b.querySelector('.preview').classList.add('d-none');
                    b.querySelector('.plus').classList.remove('d-none');
                });
                typeSell.checked = true;
                typeHidden.value = 'sell';
                // reset file name spans
                document.getElementById("inspection_report_name").textContent = "";
                document.getElementById("auction_sheet_report_name").textContent = "";
                setMode('sell');
                clearAlert(); // 🔑 also clear old alert messages
                document.querySelectorAll('.file-error').forEach(el => (el.textContent = ''));
                imageError.textContent = '';
                imageError.classList.add('d-none');

            });

            function startLoading() {
                submitBtn.disabled = true;
                btnSpin.classList.remove('d-none');
                pageLoader.style.display = 'block';
            }

            function stopLoading() {
                submitBtn.disabled = false;
                btnSpin.classList.add('d-none');
                pageLoader.style.display = 'none';
            }

                    // Real-time validation (on input/change) 
                    form.querySelectorAll("input, select, textarea").forEach(el => {
                    el.addEventListener("input", () => {
                        // ❌ skip hidden (d-none) or disabled fields
                        if (el.closest('.d-none') || el.disabled) {
                            el.classList.remove("is-valid", "is-invalid");
                            return;
                        }

                        if (el.checkValidity()) {
                            el.classList.remove("is-invalid");
                            el.classList.add("is-valid");
                        } else {
                            el.classList.remove("is-valid");
                            el.classList.add("is-invalid");
                        }
                    });
                });

                    // Image preview and validation error for each dashed box
                    document.querySelectorAll('.upload-box input[type="file"]').forEach(inp => {
                    const box = inp.closest('.upload-box');
                   const errorSpan = document.createElement('div');
                    errorSpan.className = 'file-error text-danger small mt-1';
                    box.appendChild(errorSpan);

                    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                    const maxSizeMB = 4;

                    inp.addEventListener('change', () => {
  const file = inp.files?.[0];
  const plus = box.querySelector('.plus');
  const img = box.querySelector('.preview');
  const imageError = document.getElementById('imageError');
  errorSpan.textContent = '';
  errorSpan.classList.remove('show');

  // Reset preview if no file
  if (!file) {
    img.src = '';
    img.classList.add('d-none');
    plus.classList.remove('d-none');
    return;
  }

  // Type check
  if (!allowedTypes.includes(file.type)) {
    inp.value = '';
    img.src = '';
    img.classList.add('d-none');
    plus.classList.remove('d-none');
    errorSpan.textContent = 'Only JPG, JPEG, PNG, or WEBP images are allowed.';
    errorSpan.classList.add('show');
    return;
  }

  // Size check
  if (file.size > maxSizeMB * 1024 * 1024) {
    inp.value = '';
    img.src = '';
    img.classList.add('d-none');
    plus.classList.remove('d-none');
    errorSpan.textContent = `Image size must be less than ${maxSizeMB} MB.`;
    errorSpan.classList.add('show');
    return;
  }

  // Valid image — show preview
  const reader = new FileReader();
  reader.onload = e => {
    img.src = e.target.result;
    img.classList.remove('d-none');
    plus.classList.add('d-none');
  };
  reader.readAsDataURL(file);

  // Remove global error if enough valid images
  const imageInputs = document.querySelectorAll('.upload-box input[type="file"]');
  const validImages = Array.from(imageInputs).filter(i => {
    const f = i.files?.[0];
    return f && allowedTypes.includes(f.type) && f.size <= maxSizeMB * 1024 * 1024;
  });
  if (validImages.length >= 3) {
    imageError.textContent = '';
  }
});

                });


            // Submit via AJAX
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearAlert();
                    // ensure only visible fields are required
                    form.querySelectorAll("input[required], select[required], textarea[required]").forEach(el => {
                        if (el.closest('.d-none')) {
                            el.removeAttribute("required");
                        }
                    });

                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    showAlert('danger', 'Please fill all required fields correctly.');
                    return;
                }
                // Validate images (JPG, JPEG, PNG, WEBP under 4MB)
                const imageError = document.getElementById('imageError');
                let hasError = false;

                 const imageInputs = document.querySelectorAll('.upload-box input[type="file"]');
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
  const maxSizeMB = 4;
  const validImages = [];

  // loop through each input
  imageInputs.forEach(inp => {
    const file = inp.files?.[0];
    const fileError = inp.closest('.upload-box').querySelector('.file-error');

    if (!file) {
      // no file for this input
      return;
    }

    if (!allowedTypes.includes(file.type)) {
      hasError = true;
    } else if (file.size > maxSizeMB * 1024 * 1024) {
      hasError = true;
    } else {
      validImages.push(file);
    }
  });

  // global message for minimum valid images
  if (validImages.length < 3) {
    imageError.textContent =
      'Please upload at least 3 valid images (JPG, JPEG, PNG, or WEBP under 4 MB each).';
    imageError.classList.remove('d-none');
    hasError = true;
  }

  // stop form submission if any invalid image OR <3 valid images
  if (hasError) {
    showAlert('danger', 'Please fix the image upload errors before submitting.');
    return;
  }

                const fd = new FormData(form);
                fd.set('type', typeHidden.value);
                const url = "{{ route('store_car_mela_data') }}";
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (token) fd.append('_token', token);

                try {
                    startLoading();
                    const res = await fetch(url, {
                        method: 'POST',
                        body: fd,
                        headers: {
                            'Accept': 'application/json',
                            'X-AppApiToken': api_header_token
                        }
                    });

                    if (res.status === 422) {
    const { errors = {} } = await res.json();

    let allErrors = [];

    Object.entries(errors).forEach(([name, msgs]) => {
        const field = form.querySelector(`[name="${name}"]`);
        if (field) field.classList.add('is-invalid');

        // find feedback element
        const fb = field?.parentElement.querySelector('.invalid-feedback');

        if (fb) {
            // show all messages for that field
            fb.innerHTML = msgs.join('<br>');
        }

        // collect for global alert
        allErrors.push(...msgs);
    });

    // show all errors in alert
    showAlert('danger', allErrors.map(e => `- ${e}`).join('\n'));
    // Show all errors in toast as well
    showToast(allErrors);
    return;
}
                    if (!res.ok) {
                        showAlert('danger', 'Server error. Try again.');
                        stopLoading(); // stop loader on error
                        return;
                    }

                    const data = await res.json();
                    if (data.success ?? true) {
                         window.location.href = '/car-mela-event/success';
                        showAlert('success', data.message ?? 'Submitted successfully.');
                        // Reset previews
                        document.querySelectorAll('.upload-box').forEach(b => {
                            b.querySelector('input').value = '';
                            b.querySelector('.preview').src = '';
                            b.querySelector('.preview').classList.add('d-none');
                            b.querySelector('.plus').classList.remove('d-none');
                        });
                        form.reset();
                        form.classList.remove('was-validated');
                        typeSell.checked = true;
                        typeHidden.value = 'sell';
                        setMode('sell');
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });

                        //form

                        // ✅ Close enrol modal
                        // let enrolModalEl = document.getElementById('enrolModal');
                        // let enrolModal = bootstrap.Modal.getInstance(enrolModalEl);
                        // enrolModal.hide();

                        // ✅ Show success modal
                        // let successModal = new bootstrap.Modal(document.getElementById('successModal'), {
                        //     backdrop: true,
                        //     keyboard: true
                        // });
                        // successModal.show();
                    } else {
                        showAlert('danger', data.message ?? 'Submission failed.');
                        stopLoading(); // stop loader if submission fails
                    }
                } catch (err) {
                    console.error(err);
                    showAlert('danger', 'Network error. Please try again.');
                    stopLoading(); // stop loader on network error
                } 
                // finally {
                //     stopLoading();
                // }
            });

        })();
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const contactInput = document.getElementById("contact_number");

            function cleanNumber() {
                if (contactInput.value) {
                    contactInput.value = contactInput.value
                        .replace(/\s+/g, "") // remove ALL spaces (inner + outer)
                }
            }

            // Handle typing, paste, and autofill
            contactInput.addEventListener("input", cleanNumber);
            contactInput.addEventListener("change", cleanNumber);

            // Extra: clean once after page load (for silent autofill)
            setTimeout(cleanNumber, 500);

            // ✅ Run again every time modal is opened
            const enrolModal = document.getElementById("enrolModal");
            if (enrolModal) {
                enrolModal.addEventListener("shown.bs.modal", function() {
                    cleanNumber();
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Ensure the main container exists
            const countdownEl = document.getElementById('countdown');
            if (!countdownEl) {
                console.warn('Countdown element not found (#countdown). Aborting timer.');
                return;
            }

            // Target: November 1, 2025 at 10:00:00 (local time)
            const targetDate = new Date("2025-11-01T10:00:00").getTime();

            // Robust animate update (does nothing if element missing)
            function animateUpdate(id, newValue) {
                const el = document.getElementById(id);
                if (!el) return;
                const newText = String(newValue).padStart(2, '0');
                if (el.textContent === newText) return; // no change

                // Fade out -> change -> fade in
                el.classList.add('fade-out');
                setTimeout(() => {
                    el.textContent = newText;
                    el.classList.remove('fade-out');
                    el.classList.add('fade-in');

                    // cleanup after animation
                    setTimeout(() => el.classList.remove('fade-in'), 300);
                }, 200); // match transition timing (200-250ms)
            }

            let timer = null;

            function updateCountdown() {
                const now = Date.now();
                const distance = targetDate - now;

                if (distance <= 0) {
                    // Event reached — replace content safely
                    countdownEl.innerHTML = '<div style="color:#fff;font-weight:700">Event Started!</div>';
                    if (timer) clearInterval(timer);
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                animateUpdate('days', days);
                animateUpdate('hours', hours);
                animateUpdate('minutes', minutes);
                animateUpdate('seconds', seconds);
            }

            // Run once immediately, then every second
            updateCountdown();
            timer = setInterval(updateCountdown, 1000);
        });
    </script>

    <!-- Script to handle icon toggle -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.faq-item .collapse').forEach(collapseEl => {
                const iconWrapper = collapseEl.previousElementSibling.querySelector('.faq-icon');
                const plusIcon = iconWrapper.querySelector('.icon-plus');
                const minusIcon = iconWrapper.querySelector('.icon-minus');

                // On open -> show minus
                collapseEl.addEventListener('show.bs.collapse', function() {
                    plusIcon.classList.add('d-none');
                    minusIcon.classList.remove('d-none');
                });

                // On close -> back to plus
                collapseEl.addEventListener('hide.bs.collapse', function() {
                    minusIcon.classList.add('d-none');
                    plusIcon.classList.remove('d-none');
                });
            });
        });
    </script>
</body>

</html>
