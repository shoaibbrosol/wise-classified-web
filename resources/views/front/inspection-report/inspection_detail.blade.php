@php
    $inspectionSections = [
        ['id' => '01', 'text' => 'Exterior: Scratches, dents, paint condition'],
        ['id' => '02', 'text' => 'Interior: Seats, dashboard, electronics'],
        ['id' => '03', 'text' => 'Engine & Transmission: Performance, leaks, abnormal sounds'],
        ['id' => '04', 'text' => 'Suspension & Brakes: Safety check'],
        ['id' => '05', 'text' => 'Road Test: Driving performance analysis'],
        ['id' => '06', 'text' => 'Accidental/Repair History: Detect prior damages'],
    ];

    $chooses = [
        ['id' => '01', 'text' => 'Comprehensive, rating-based inspection report'],
        ['id' => '02', 'text' => 'Qualified and certified technicians'],
        ['id' => '03', 'text' => 'Neutral & unbiased evaluation (for both buyers and sellers)'],
        ['id' => '04', 'text' => 'Fast turnaround - get your report within 24 hours'],
        ['id' => '05', 'text' => 'Transparent and reliable reports'],
    ];

    $benifits = [
        ['id' => '01', 'text' => 'For Sellers: Increase buyer trust & demand the right price'],
        ['id' => '02', 'text' => 'For Buyers: Avoid fraud & make an informed purchase decision'],
    ];
@endphp

<style>
    .service-heading {
        color: #222222;
        font-family: Inter, sans-serif;
        font-weight: 800;
        font-size: 28px;
        margin-top: 73px;
    }

    .service-text {
        color: #222222;
        font-family: Inter, sans-serif;
        font-weight: 400;
        font-size: 24px;
        text-align: center;
    }

    .booknow-button {
        font-family: Inter, sans-serif;
        padding: 13px 106px;
        background: #1BAB6E;
        border-radius: 8px;
        color: white;
        border: none;
        font-size: 17px;
        font-weight: 700;
        margin-top: 48px
    }

    .view-report {
        font-family: Inter, sans-serif;
        padding: 17.5px 44.5px;
        background: #1BAB6E;
        border-radius: 8px;
        color: white;
        border: none;
        font-size: 17px;
        font-weight: 700;
        display: block;
        margin: 0 auto 67px;
    }

    .right-section {
        margin-top: 20px !important;
    }

    .whats-included {
        font-family: Inter, sans-serif;
        color: #000000;
        font-size: 20px;
        font-weight: 700;
        padding: 0;
    }

    .why-choose {
        font-family: Inter, sans-serif;
        color: #000000;
        font-size: 20px;
        font-weight: 700;
        padding: 0;
    }

    .vehicle-inspection-section {
        margin: 78px 70px 60px 70px;
    }

    .vehicle-inspection-service {
        margin: 60px 70px 77px 70px;
    }

    .grid-image {
        height: 509px;
        "

    }

    .list-item {
        font-family: Inter, sans-serif;
        font-size: 17px;
        font-weight: 500;
    }

    @media (max-width: 576px) {
        .grid-image {
            height: 350px;
            "

        }

        .whats-included {
            font-size: 18px;
        }

        .why-choose {
            font-size: 14px;
        }

        .list-item {
            font-size: 14px;
        }

        .service-heading {
            font-weight: 600;
            font-size: 16px;
            margin-top: 45px;
        }

        .service-text {
            font-weight: 400;
            font-size: 12px;
        }

        .booknow-button {
            padding: 13px 120px;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 45px
        }

        .view-report {
            margin: 0 auto 101px !important;
        }

        .vehicle-inspection-section {
            margin: 58px 35px 92px 35px;
        }

        .vehicle-inspection-service {
            margin: 90px 35px 54px 35px;
        }

    }

    @media (min-width: 1024px) {
        .right-section {
            margin-top: 72px !important;
        }

    }
</style>

@extends('front.layouts.master')

@section('content')
    <section
        style="display: flex; flex-direction: column; justify-content: center; align-items: center; background-image: url('images/auctionsheetbg.jpg'); height: 280px">
        <h5 style="color: #FFFFFF; font-size: clamp(20px, 3vw, 29px); font-weight: 700; margin: 0;">WiseWheels Car Inspection
            Service</h5>
        <h6 style="color: #1BAB6E; font-size: clamp(14px, 2vw, 17px); font-weight: 400; margin: 0;">Make Confident
            Car Buying & Selling Decisions</h6>
    </section>

    <section style="display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 20px">
        <h2 class="service-heading">
            Service Availability</h2>
        <p class="service-text">WiseWheels Car Inspection service
            is
            available in Lahore.<br /> Book your inspection today to get a detailed vehicle health
            report.
        </p>
        @php
            $modalTarget = doesGuestHaveAbilityToCreateListings() ? '#exampleModal' : '#quickLogin';
        @endphp

        <button class="booknow-button" id="book-now" data-bs-toggle="modal" data-bs-target="{{ $modalTarget }}">
            Book Now
        </button>

    </section>

    <section class="vehicle-inspection-section">
        <!-- Responsive Container (Two Equal Columns on Large Screens, Full Width on Small) -->
        <!-- Left Column -->
        <div class="row align-items-center g-5">
            <div class="col-lg-6 col-xl-5">
                <img class="grid-image w-100" src="{{ asset('images/vehicle-inspection.png') }}"
                    alt="Vehicle Inspection Image">
            </div>

            <!-- Right Column (Shows List Items with Default Bullets) -->
            <div class="col-lg-6 col-xl-7 right-section">
                <h6 class="whats-included">
                    What's Included in the Inspection?</h6>
                <p
                    style="
                    font-family: Inter, sans-serif;
                    color: #222222;
                    font-size: 14px;
                    font-weight: 400;
                    margin: 10px 0 36px 0;
            ">
                    Our 190+ points inspection covers:</p>
                <ul class="list-item" style="list-style: none; padding: 0; margin: 0;">
                    @foreach ($inspectionSections as $section)
                        @php
                            // Split text into "label" (before colon) and "description" (after colon)
                            [$label, $desc] = array_pad(explode(':', $section['text'], 2), 2, '');
                        @endphp
                        <li style="display: flex; align-items: start; gap: 4px; line-height: 20px; margin-bottom: 24px;">

                            <!-- ✅ Circle with white tick -->
                            <span
                                style="
                                display: inline-flex;
                                justify-content: center;
                                align-items: center;
                                width: 16px;
                                height: 16px;
                                background-color: #000000;
                                border-radius: 50%;
                                color: white;
                                font-size: 11px;
                                margin-top:2px;
                                flex-shrink: 0;">
                                ✓
                            </span>

                            <!-- ✅ Bold "label" before colon -->
                            <span>
                                <span style="font-weight: 700;">{{ trim($label) }}:</span> {{ $desc }}
                            </span>
                        </li>
                    @endforeach
                </ul>

            </div>

        </div>
    </section>

    <section class="vehicle-inspection-service">
        <div class="row align-items-center">
            <div class="col-lg-6 col-xl-7 right-section order-2 order-lg-1">
                <h6 class="why-choose">
                    Why Choose WiseWheels Car Inspection?</h6>
                <ul class="list-item" style="list-style: none; padding: 0; margin-top: 38px;">
                    @foreach ($chooses as $choose)
                        <li style="display: flex; align-items: start; gap: 4px; line-height: 20px; margin-bottom: 24px;">
                            <span
                                style="
                                display: inline-flex;
                                justify-content: center;
                                align-items: center;
                                width: 16px;
                                height: 16px;
                                background-color: #000000;
                                border-radius: 50%;
                                color: white;
                                font-size: 11px;
                                margin-top:2px;
                                flex-shrink: 0;">
                                ✓
                            </span>
                            {{ $choose['text'] }}
                        </li>
                    @endforeach
                </ul>

                <h6 class="whats-included">
                    Benefits</h6>
                <ul class="list-item" style="list-style: none; padding: 0; margin: 38px 0 29px 0;">
                    @foreach ($benifits as $benifit)
                        @php
                            // Split text into "label" (before colon) and "description" (after colon)
                            [$label, $desc] = array_pad(explode(':', $benifit['text'], 2), 2, '');
                        @endphp
                        <li style="display: flex; align-items: start; gap: 4px; line-height: 20px; margin-bottom: 24px;">

                            <!-- ✅ Circle with white tick -->
                            <span
                                style="
                                display: inline-flex;
                                justify-content: center;
                                align-items: center;
                                width: 16px;
                                height: 16px;
                                background-color: #000000;
                                border-radius: 50%;
                                color: white;
                                font-size: 11px;
                                margin-top:2px;
                                flex-shrink: 0;">
                                ✓
                            </span>

                            <!-- ✅ Bold "label" before colon -->
                            <span>
                                <span style="font-weight: 700;">{{ trim($label) }}:</span> {{ $desc }}
                            </span>
                        </li>
                    @endforeach
                </ul>

            </div>

            <div class="col-lg-6 col-xl-5 order-1 order-lg-2">
                <img class="grid-image w-100" src="{{ asset('images/inspection-service.png') }}"
                    alt="Vehicle Inspection Image">
            </div>

        </div>
    </section>

    <button class="view-report"
        onclick="window.open('https://wisewheels.com.pk/inspection-report/2445e4ff-8fb9-4d5b-8648-5cf87e7c3175', '_blank', 'noopener,noreferrer');">
        View Sample Report
    </button>


    <br />
@endsection
