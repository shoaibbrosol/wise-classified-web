@php

    $items = [
        ['text' => 'Transparency'],
        ['text' => 'Accident History'],
        ['text' => 'Mileage Verification'],
        ['text' => 'Grading System'],
        ['text' => 'Avoid Scams'],
        ['text' => 'Informed Decision'],
    ];

    $steps = [
        ['id' => '01', 'text' => 'Enter car chassis ID'],
        ['id' => '02', 'text' => 'Provide the required information'],
        ['id' => '03', 'text' => 'Process the one-time fee'],
        ['id' => '04', 'text' => 'Receive the Report via Email'],
    ];

    $instructions = [
        ['id' => '01', 'text' => 'Get a verified report in seconds with Wise Wheels!'],
        ['id' => '02', 'text' => 'With an auction sheet you can make fair negotiations.'],
        ['id' => '03', 'text' => 'Wise Wheel helps you verify Japanese reports online.'],
        ['id' => '04', 'text' => 'Buy a Japanese car with 100% peace of mind and trust.'],
        ['id' => '05', 'text' => 'Get a detailed car inspection report for better decisions.'],
        ['id' => '06', 'text' => 'Get online auction sheet verification with just chassis ID.'],
        ['id' => '07', 'text' => 'Get access to complete car history at home and save time.'],
    ];
    $reports = [
        ['id' => '01', 'text' => 'Receive a comprehensive report directly from Japan, detailing the vehicles condition at auction.'],
        ['id' => '02', 'text' => 'Trust in the odometer reading with our guaranteed mileage verification, protecting you from fraud.'],
        ['id' => '03', 'text' => 'Wise Wheels provides a thorough assessment of any prior accidents or repairs, ensuring transparency and safety.'],
        ['id' => '04', 'text' => 'Our experts analyze the auction sheet, highlighting key details and potential issues for your informed decision.'],
        ['id' => '05', 'text' => 'We cross-check data to identify potential risks, protecting you from fraudulent sellers and falsified vehicles.'],
        ['id' => '06', 'text' => 'Wise Wheels help you get a 100% authentic auction sheet at your home without spending extra time.']
    ];

    $accordionItems = [
        [
            'title' => 'What is a Japanese Auction Sheet?',
            'content' => 'The Auction Sheet is a document that includes either an autopsy report or an x-ray of the car. It is given to the buyer together with the vehicle. The car that was discovered at the time of the auction is mentioned in this document, which contains any and all information on the automobile.'
        ],
        [
            'title' => 'What information is provided in the Auction Sheet?',
            'content' => 'A Japanese car auction sheet provides a wealth of information about a vehicle\'s condition and history. Here’s a breakdown of the key details you\'ll typically find:
            <br><strong>General Vehicle Information:</strong>
            <ul>
                <li><strong>Car Model and Grade:</strong> The specific model and its grade (indicating overall condition).</li>
                <li><strong>Year of Manufacture:</strong> The year the car was produced.</li>
                <li><strong>Mileage (Kilometers):</strong> The total distance the car has traveled.</li>
                <li><strong>Chassis Number:</strong> The unique identification number for the vehicle.</li>
                <li><strong>Engine Number:</strong> The identification number for the engine.</li>
            </ul>
            <strong>Condition Assessment:</strong>
            <ul>
                <li><strong>Exterior Condition:</strong> Details about the car\'s exterior, including any scratches, dents, or paint imperfections. Often graded (e.g., A, B, C). </li>
                <li><strong>Interior Condition:</strong> Information about the interior, such as the condition of seats, dashboard, and other interior components. Also often graded</li>
                <li><strong>Overall Grade:</strong> A general grade assigned to the car, reflecting its overall condition.</li>
            </ul>
            <strong>Options and Accessories:</strong> List of installed features like navigation, sunroof, leather seats, etc.
            <br><strong>Vehicle History:</strong>
            <ul>
                <li><strong>Accident History:</strong> Information about any prior accidents, including the severity of the damage. This is a crucial piece of information</li>
                <li><strong>Repair History:</strong> Details about any repairs that have been done to the car.</li>
            </ul>'
        ],
        [
            'title' => 'How do I pay for this Online Auction Sheet Verification service?',
            'content' => 'WiseWheels accepts a number of online payment options such as Easy Paisa, Jazz Cash, bank transfer, Gpay, PayPal, and VISA/Master Credit/Debit Card.'
        ],
        [
            'title' => 'Does WiseWheels Modify the Auction Sheet?',
            'content' => 'A big NO! WiseWheels provides the auction sheet as it is, without making any kind of changes or tampering with the official details.'
        ],
        [
            'title' => 'How does WiseWheels facilitate me to get an authentic Japanese Auction Sheet?',
            'content' => 'You just have to provide the chassis ID of your Japanese vehicle. Upon verification, you will have to provide the required information and pay a one-time fee to receive the link to the authentic Japanese Auction Sheet via SMS and email.'
        ],
        [
            'title' => 'Do I need to provide any documents for the Auction Sheet?',
            'content' => 'No, you don’t have to provide any kind of documents. You just need to share the chassis ID to get access to the Auction Sheet.'
        ],
        [
            'title' => 'What\'s the oldest car I can get an auction sheet for?',
            'content' => 'You can get a verified auction sheet of an imported car from 14 years ago.'
        ]
    ];

@endphp

<script>
    function navigateToAuctionReport() {
        // Get the chassis number input value
        let chassisNumber = document.getElementById('chasis-number').value.trim();
        const errormsg = document.getElementById('error');

        if (chassisNumber === "") {
            errormsg.textContent = "Chassis number is required.";
            return;
        }

        //const chassisFormatRegex = /^[A-Za-z]{3}\d{2,4}-\d{6,9}$/;
        //const chassisFormatRegex = /^[A-Z0-9&]{2,10}-[A-Z0-9x]{5,10}$/i;
        const chassisFormatRegex = /^([A-Z0-9&]{2,10}-[A-Z0-9x]{5,10}|TEST)$/i;


        if (!chassisFormatRegex.test(chassisNumber)) {
            errormsg.textContent = "Invalid chassis number format.";
            return;
        } else {
            errormsg.textContent = "";
        }

        // Check if the input is empty
        if (chassisNumber === "") {
            alert("Please enter a chassis number.");
            return;
        }

        // Redirect to the auctionreport URL with the chassis number as a query parameter
        window.location.href = `/auctionreport?chassis=${encodeURIComponent(chassisNumber)}`;
    }
</script>

<style>
    label {
        position: absolute;
        top: -6px;
        left: 12px;
        text-align: left;
        display: inline-block;
        padding: 0 4px;
        height: 14px;
        line-height: 14px;
        font-size: 14px;
        font-weight: 400;
        background: #fff;
        color: #444;
        margin: 0px auto;
        cursor: text;
        transition: all .15s ease-in-out;
    }

    input,
    select {
        position: relative;
        display: block;
        width: 100%;
        border-radius: 8px;
        border: 1px solid #EDECEC;
        background-color: transparent;
        margin: 0px auto;
        padding: 14px 16px 16px 14px;
        font-weight: 400;
        height: 60px;
        outline: none !important;
        font-size: 14px;
        color: #888;
        transition: all .2s ease-in-out;
    }

    .form-group {
        margin-bottom: 16px;
        position: relative;
    }

    .gl-form-asterisk {
        background-color: inherit;
        color: #e32b2b;
        padding: 0;
        padding-left: 3px;

    }

    /* Arrow rotation using Bootstrap collapse state */
    .accordion-header[aria-expanded="true"] .arrow-icon {
        transform: rotate(180deg);
        transition: transform 0.3s ease-in-out;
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

    @media (max-width: 1400px) {
        .text-xs {
            font-size: 18px !important;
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
</style>

@extends('front.layouts.master')

@section('content')

    <section
        style="padding: 16px 50px; position: relative; align-items: center; text-align: center; background-image: url('images/auctionsheetbg.jpg'); height: 280px">
        <img class="d-none d-lg-block" src="{{ asset('images/verified.png') }}"
            style="position: absolute; right: 90px; top: 64px; object-fit: contain;" alt="Verified" width="213px"
            height="226px">
        <h1 style="color: #1BAB6E; font-size: 17px; font-weight: 400; line-height: 20.57px; margin-top: 36px;">Auction Sheet
            Verification</h1>
        <h1 class="text-xs" style="color: #FFFFFF; font-size: 29px; font-weight: 700; line-height: 35.1px;">Let’s Verify
            Your Auction Sheet with Wise Wheels!</h1>

        <div class="p-4 p-md-5 custom-padding" style="display: flex; align-items: center; transform: translateY(35px); box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background: white; border-radius: 8px; height: 202px;">
            <div class="d-lg-flex gap-3 justify-content-sm-center" style="width: 100%;">
                <div class="form-group chasis-number col-12 col-lg-6">
                    <input placeholder='e.g: ZXT490-012376' id="chasis-number" class="form-control" style="height: 56px;" type="text"
                        required>
                        <span id="error" style="color: red; display: flex;"></span>
                    <label for="chasis-number">Enter your chassis:<span class="gl-form-asterisk"></span></label>
                </div>

                <button style="padding: 14px 48px;
                background: #1BAB6E;
                border-radius: 8px;
                color: white;
                border: none;
                height: 56px;
                " onclick="navigateToAuctionReport()">
                    Verify Auction Sheet
                </button>
            </div>

        </div>

    </section>

    <section class="container" style="margin-top: 150px">
        <h2 style="color: #00B67A;
    text-align: center;
    font-size: 14px;
    font-weight: 700;
    line-height: 16.94px;
    ">Car Financing Banks</h2>
        <h2 style="color: #000000;
    text-align: center;
    font-size: 29px;
    font-weight: 700;
    line-height: 35.1px;
    ">Why Must Buyers Verify the Auction Sheet?</h2>
        <p style='font-size: 14px; text-align:center; font-weight: 700; margin-top: 10px'>A car auction sheet is like health
            report for the used car, it became super important for buyers because
        </p>
        <div style="display: flex; gap: 8%; justify-content: center; flex-wrap: wrap; margin-top: 15px">
            @foreach($items as $item)
                <div style="text-align: center; display: flex; flex-direction: column; align-items: center; width: 166px">
                    <img src="{{ asset('images/icon/payday-icon.png') }}" alt="Payday Icon" width="25" height="25">
                    <p style="font-size: 14px; font-weight: 700; margin-top: 10px">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>

    </section>

    <section class="container mt-5">

        <!-- Responsive Container (Two Equal Columns on Large Screens, Full Width on Small) -->
        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            <!-- Left Column (Shows List Items with Default Bullets) -->
            <div style="flex: 1; min-width: 300px; margin-top: 20px;">
                <h2 style="
            color: #000000;
            font-size: 29px;
            font-weight: 700;
            line-height: 35.1px;
            ">Don’t Risk Your Hard Earned Money!</h2>
                <p style="
            color: #222222;
            font-size: 17px;
            font-weight: 700;
            line-height: 20px;
            ">Get the original Auction Sheet with Wise Wheels.</p>
                <ul style="font-size: 14px; font-weight: 400;">
                    @foreach($instructions as $instruction)
                        <li style="display: flex; align-items: start; gap: 4px; line-height: 17px;">
                            <span style="font-size: 28px;">•</span> <!-- Bigger bullet -->
                            {{ $instruction['text'] }}
                        </li>
                    @endforeach
                </ul>
                <button style="
                padding: 14px 48px;
                background: #1BAB6E;
                border-radius: 8px;
                color: white;
                border: none;
                margin-top: 22px
                ">
                    Verify Auction Sheet
                </button>
            </div>
            <!-- Right Column (Empty for Now) -->
            <div style="flex: 1; min-width: 300px;">
                <img style="object-fit: contain;" src="{{ asset('images/auctioncars.png') }}" alt="Payday Icon"
                    width="714px" height="436px">
            </div>

        </div>
    </section>

    <section class="container mt-5" style="background: #F5F5F5; border-radius: 25px; padding: 53px 29px">
        <h2 style="color: #00B67A;
    text-align: center;
    font-size: 14px;
    font-weight: 700;
    line-height: 16.94px;
    ">How Does It Work?</h2>
        <h2 style="color: #000000;
    text-align: center;
    font-size: 29px;
    font-weight: 700;
    line-height: 35.1px;
    margin-bottom: 50px;
    ">Auction Sheet verification follows the 4 simple steps</h2>

        <div style="display: flex; justify-content: center; gap: 26px; margin-top: 15px; flex-wrap: wrap">
            @foreach($steps as $step)
                <div
                    style="position: relative; display: flex; align-items: center; gap: 9px; width: 266px; background: white; border-radius: 16px; border: 1px solid #E1E1E1; padding: 20px;">
                    <!-- Step Number -->
                    <h1 style="position: absolute; left: 0px; top: -20px; font-size: 40px; font-weight: 700; color: #E1E1E1;">
                        {{ $step['id'] }}
                    </h1>

                    <!-- Icon -->
                    <img src="{{ asset('images/icon/steps-icon.png') }}" alt="Payday Icon" width="45" height="54">

                    <!-- Step Text -->
                    <p style="font-size: 17px; font-weight: 700; line-height: 20px; margin-top: 14px">
                        {{ $step['text'] }}
                    </p>
                </div>
            @endforeach
        </div>

    </section>

    @include('front.brands.index')

    <section class="container">
        <h2 style="
            color: #00B67A;
            font-size: 14px;
            font-weight: 700;
            line-height: 17px;
            text-align: center;
            ">Why Choose Wise Wheels?</h2>
        <p style="
            color: #000000;
            font-size: 29px;
            font-weight: 700;
            line-height: 35.1px;
            text-align: center;
            ">Most Comprehensive Reports<br> in the Market!</p>
        <!-- Responsive Container (Two Equal Columns on Large Screens, Full Width on Small) -->
        <div style="display: flex; flex-wrap: wrap; gap: 85px; margin-top: 66px;">
            <!-- Left Column (Shows List Items with Default Bullets) -->
            <div style="flex: 1.3; min-width: 300px;">
                <img src="{{ asset('images/car-keys.png') }}" alt="Payday Icon" width="100%" height="350px">
            </div>
            <!-- Right Column (Empty for Now) -->
            <div style="flex: 2; min-width: 300px;">
                <p style="
            color: #000000;
            font-size: 20px;
            font-weight: 700;
            line-height: 24.2px;
            margin-bottom: 24px;
            ">If you have any vital queries about the car, the Wisweheels auction sheet can answer them all. Having an auction
                    sheet verification with Wise Wheels will help you to cater all of your concerns at once. Our detailed
                    reports will offer following informational value:</p>
                <ul style="color: #222222; font-size: 14px; font-weight: 500; line-height: 21px;">
                    @foreach($reports as $report)
                        <li style="display: flex; align-items: start; gap: 6px; margin-bottom: 12px;">
                            <div style="width: 16px; height: 16px; margin-top: 2px">
                                <svg width="16" height="17" viewBox="0 0 16 17" preserveAspectRatio="xMidYMid meet" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_26093_3225)">
                                        <mask id="mask0_26093_3225" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0"
                                            y="0" width="16" height="17">
                                            <path
                                                d="M8.00261 15.1673C8.87825 15.1684 9.74547 14.9965 10.5544 14.6614C11.3634 14.3263 12.0982 13.8346 12.7166 13.2147C13.3366 12.5963 13.8282 11.8615 14.1633 11.0525C14.4984 10.2435 14.6704 9.37629 14.6693 8.50066C14.6704 7.62502 14.4984 6.7578 14.1633 5.94882C13.8282 5.13984 13.3366 4.40505 12.7166 3.78666C12.0982 3.16671 11.3634 2.67506 10.5544 2.33996C9.74547 2.00486 8.87825 1.83291 8.00261 1.83399C7.12697 1.83291 6.25975 2.00486 5.45077 2.33996C4.64179 2.67506 3.907 3.16671 3.28861 3.78666C2.66866 4.40505 2.17702 5.13984 1.84191 5.94882C1.50681 6.7578 1.33486 7.62502 1.33594 8.50066C1.33486 9.37629 1.50681 10.2435 1.84191 11.0525C2.17702 11.8615 2.66866 12.5963 3.28861 13.2147C3.907 13.8346 4.64179 14.3263 5.45077 14.6614C6.25975 14.9965 7.12697 15.1684 8.00261 15.1673Z"
                                                fill="white" stroke="white" stroke-width="2" stroke-linejoin="round" />
                                            <path d="M5.33594 8.5L7.33594 10.5L11.3359 6.5" stroke="black" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </mask>
                                        <g mask="url(#mask0_26093_3225)">
                                            <path d="M0 0.5H16V16.5H0V0.5Z" fill="black" />
                                        </g>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_26093_3225">
                                            <rect width="16" height="16" fill="white" transform="translate(0 0.5)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                            {{ $report['text'] }}
                        </li>
                    @endforeach
                </ul>
                <button style="
                padding: 14px 48px;
                background: #1BAB6E;
                border-radius: 8px;
                color: white;
                border: none;
                margin-top: 33px
                ">
                    Verify Auction Sheet
                </button>
            </div>

        </div>
    </section>

    @include('front.custom-listing.index', ['heading' => 'Verified Auction Sheet Cars', 'subheading' => 'Featured', 'viewMore' => 'View all featured'])

    <section class="container mb-5">
        <h2 style="
            color: #00B67A;
            font-size: 14px;
            font-weight: 700;
            line-height: 17px;
            text-align: center;
            ">FAQS</h2>
        <p style="
            color: #000000;
            font-size: 29px;
            font-weight: 700;
            line-height: 35.1px;
            text-align: center;
            ">Find what you want to know about Auction Sheet Verification</p>

        <div class="accordion mt-4" id="accordionExample">
            @foreach($accordionItems as $index => $item)
                <div class="accordion-item border-0">
                    <div class="accordion-header d-flex align-items-center justify-content-between p-3 shadow-sm"
                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}"
                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}"
                        style="cursor: pointer; background: white; border-radius: 8px; margin-bottom: 12px;">

                        <div class="d-flex flex-column w-100">
                            <span style="font-size: 14px; font-weight: 600; line-height: 17px;">{{ $item['title'] }}</span>

                            <!-- Content is inside the same div -->
                            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}">
                                <p class="mt-2 mb-0" style="font-size: 14px; font-weight: 400; color: #222;">
                                    {!! $item['content'] !!}</p>
                            </div>
                        </div>

                        <!-- Arrow (rotates based on Bootstrap collapse state) -->
                        <svg class="arrow-icon" width="16" height="16" fill="none" stroke="#21B259" stroke-width="2"
                            viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            @endforeach
        </div>

    </section>

@endsection

@section('before_scripts')

    @parent

@endsection