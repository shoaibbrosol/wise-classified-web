<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="icon" href="assets/img/favicon.png"> -->
    <title>Car Inspection</title>
    <link rel="shortcut icon" href="{{ config('settings.app.favicon_url') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/progressbar.js/1.0.1/progressbar.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .customBg {
            background-color: #FAFAFA !important;
            padding: 24px 48px;
        }

        .pointname {
            font-size: 14px;
            font-weight: 600;
            color: #000000;
            margin-left: 12px;
        }

        .pointdescription {
            font-size: 14px;
            font-weight: 400;
            color: #000000;
        }

        .cardparent {
            border: 1px solid #E1E1E1;
            border-radius: 4px;
        }

        .goodtoknowsection {
            display: flex;
            gap: 8px;
            align-items: start;
            padding: 16px;
            background: #FDF8E9;
            border: 1px solid #F8EABE;
            border-radius: 5px;
            margin-bottom: 37px;
            margin-left: 15%;
            margin-right: 15%;
        }

        .goodtoknowtext {
            font-size: 12px;
            font-weight: 700;
            color: #222222;
        }

        .goodtoknowdescription {
            font-size: 14px;
            font-weight: 400;
            color: #222222;
        }

        .mechanical-table td:first-child {
            font-weight: bold;
        }

        .good-know h3 {
            font-size: 14px;
            font-weight: 700;
        }

        .post-btn,
        .print-btn {
            background-color: #1bab6e;
            color: white;
            font-size: 14px;
            font-weight: 700;
            color: white;
            padding: .5rem 1rem;
            border-radius: 4px;
            border: none;
        }

        .main-section {
            background-color: white;
            padding: 3rem 2rem;
            border-radius: 8px;
        }

        .header {
            background-image: url('{{ asset('images/image-77.jpg') }}');
            height: 300px;
        }

        .image-previews {
            margin-top: 16px;
            display: flex;
            justify-content: center;
            gap: 4px;
        }

        .image-previews img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .image-previews img.active {
            border-color: #007bff;
        }



        .issues-container {
            background-color: #fafafa;
            border-radius: 25px;
            padding-block: 1rem;

        }


        .image-container {
            position: relative;
            display: inline-block;
            width: 100%;

        }



        .inspection-image {
            width: 100%;
            height: auto;
            display: block;
            margin: auto;
        }

        /* Point marker */
        .point {
            position: absolute;
            width: 30px;
            height: 30px;
            background-color: #d3f9e9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #222;
            cursor: pointer;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        /* Point label (e.g., A2, A3) */
        .point-label {
            color: #222;
            font-size: 12px;
            font-weight: bold;
        }

        .good-to-know-section {
            background-color: #FDF8E9;
            border: 1px solid #F8EABE;
            padding: .5rem;
            display: flex;
            align-items: start;
            column-gap: 1rem;
            margin-block: 2rem;
            width: 70%;
            margin-inline: auto;
            border-radius: 10px;
        }

        .good-to-know-section>h1 {
            color: #222;
            font-size: 14px;
            font-weight: 700;
        }

        .good-to-know-section>p {
            color: #222;
            font-size: 14px;
            font-weight: 400;
        }

        /* Point description (shown on hover) */
        .point-description {
            position: absolute;
            /* left: 50%; */
            bottom: 10px;
            display: flex;
            width: 138px;
            flex-direction: column;
            border: 1px solid #e1e1e1;
            transform: translateX(30%);
            background-color: #fafafa;
            z-index: 999;
            padding: .2rem;
            border-radius: 8px;

            opacity: 0;
            visibility: hidden;
            box-shadow: 0px 0px 7.2px 0px rgba(78, 78, 78, 0.25);
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }

        .point-description>p {
            color: #666;
            font-size: 12px;
            font-weight: 500;
            padding-block: .2rem;
        }

        /* Show description on hover */
        .point:hover .point-description {
            opacity: 1;
            visibility: visible;
        }

        /* Add a small animation to the point on hover */
        .point:hover {
            background-color: #1bab6e;
            color: white;
            border: transparent;
        }

        .point:hover .point-label {
            color: white;
        }

        .multiple-car-images>img {
            margin: auto;
            display: block;
            width: 350px;

        }


        .summary-container {
            padding: 15px;

            margin-bottom: 2rem;
            width: 100%;
            display: flex;
            justify-content: space-between;
        }

        .column {
            width: 48%;
        }

        .summary-header {
            font-weight: 700;
            padding: 17px;
        }

        .summary-item {
            margin-bottom: 10px;
        }

        .summary-item p {
            margin: 0;
        }

        .summary-item .label {
            font-weight: 700;
            font-size: 14px;
        }


        .mechanical-header {
            display: flex;
            column-gap: 1rem;
            align-items: center;
            margin-bottom: 1rem;
            border: 1px solid #dcdcdc;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            background-color: #fff;
            box-shadow: 0 0 5px #1BAB6E;
        }

        .mechanical-header h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 0;
            color: #222;
        }

        .mechanical-header .score {
            font-size: 17px;
            font-weight: 700;
            color: #1bab6e;
            background-color: #d3f9e9;
            padding: 0.1rem 1rem;
            border-radius: 25px;
        }

        .mechanical-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .mechanical-table th,
        .mechanical-table td {
            padding: 0.8rem;
            border: 1px solid #f2f2f2;
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        .mechanical-table>tbody {

            min-width: 100%;
        }

        .mechanical-table tr:nth-child(odd) {
            background-color: #fafafa;
        }



        .main-title {
            font-size: 29px;
            color: black;
            font-weight: 700;
        }

        .main-image-section>img {
            border-radius: 20px;
            margin-block: 1rem;
            height: 600px;
        }

        .rating-section {
            display: flex;
            flex-direction: column;
            gap: 36px;
            align-items: center;
            justify-content: center;
            background: #FAFAFA;
            border-radius: 25px;
            padding: 38px 60px;
            height: 446px;
        }

        .score-section {
            background-color: #E6F4EA;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            padding: 1rem;
        }

        .excellent-text {
            font-size: 29px;
            font-weight: 700;
            color: #1bab6e;
        }

        .icon {
            margin-left: auto;
            position: relative;
            color: #1BAB6E;
            font-weight: 800;
            transition: transform 0.2s ease-in-out;
            transform: rotate(90deg);
            cursor: pointer;
        }


        table>tbody>tr>td {
            border: 1px solid #f2f2f2;
            outline: none;
            padding: 1rem;
        }

        table {
            width: 100%;
        }

        table>tbody>tr:nth-child(odd)>td {
            background-color: #fafafa;
        }

        .score-heading {
            font-size: 17px;
            font-weight: 700;
            color: #222;
            margin-bottom: .5rem;
        }

        .score-text {
            font-size: 17px;
            font-weight: 400;
            color: #1bab6e;
        }

        .multiple-car-section {
            margin-top: 1rem;
            row-gap: 1.5rem;
            padding: 1rem;
            box-shadow: 0px 4px 8.7px 0px rgba(146, 146, 146, 0.25);
            border-radius: 8px;
        }

        .score-container {
            display: flex;
            margin-block: 1rem;
            flex-direction: column;
            row-gap: 1rem;
        }

        .car-specs-heading {
            font-size: 14px;
            font-weight: 400;
            color: #666;
        }

        .car-specs {
            font-size: 17px;
            font-weight: 600;
            color: #222;
        }

        .car-heading-section {
            display: flex;
            column-gap: 1rem;
        }

        .specs-heading {
            background-color: #FAFAFA;
            border-radius: 25px;
            padding: 1.5rem 2rem;
            row-gap: 4rem;
        }

        .multiple-car-images>img {
            border-radius: 20px;
        }

        .chart-container {
            /* width: 200px;
            height: 200px;
            margin: 0 0 0 auto; */
            position: relative;
        }

        .chart-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            font-family: Arial, sans-serif;
        }

        .chart-text .value {
            font-size: 41px;
            font-weight: 700;
            color: #1BAB6E;
        }

        .value-small {
            font-size: 17px;
            font-weight: 700;
        }

        .chart-text .label {
            font-size: 14px;
            color: #222;
            font-weight: 400;
        }

        .additional-comment-section {
            border-radius: 25px;
            background-color: #FAFAFA;
            padding: 2rem;
            list-style-type: disc;
        }

        .additional-comment-section>li {
            padding-bottom: .4rem;
            font-size: 14px;
            font-weight: 400;
            color: black;
        }

        .additional-comment-container {
            margin-top: 1rem;
        }

        .disclaimer-content {
            color: black;
            border-radius: 25px;
            background-color: #FAFAFA;
            padding: 2rem 1rem;
            margin-top: 1rem;
            font-size: 14px;
            font-weight: 400;
            color: #000;
        }


        #imageModal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }

        #imageModal img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 8px;
        }

        .mechanical-table>tbody>tr>td>img {
            cursor: pointer
        }

        .carousel-inner {
            border-radius: 25px;
        }

        @media (max-width: 1048px) {
            .main-title {
                font-size: 20px;
            }

            .watermark-img {
                top: 15% !important;
                left: 0% !important
            }
        }

        @media screen and (max-width: 767px) {
            .mechanical-table {
                display: block;
                overflow-x: auto;
            }

            .watermark-img {
                top: 55% !important;
                left: 0% !important
            }
        }

        .mechanical-table {
            table-layout: fixed;
        }




        .imgModalbtn {
            outline: none;
            border: none;
            text-decoration: underline;
            color: #1bad6e;
            padding-left: 0;
            text-align: left;
            background-color: transparent;
        }
    </style>
</head>


<body>

    @php
        $bodyframePoints = $data['inspection_details']['document_data'] ?? [];
        $mechanicalPoints = $data['inspection_details']['inspection_points']['mechanical'] ?? [];
        $suspensionPoints = $data['inspection_details']['inspection_points']['suspension'] ?? [];
        $exteriorFrontPoints = $data['inspection_details']['inspection_points']['exterior']['front'] ?? [];
        $exteriorBackPoints = $data['inspection_details']['inspection_points']['exterior']['back'] ?? [];
        $exteriorLeftSidePoints = $data['inspection_details']['inspection_points']['exterior']['left_side'] ?? [];
        $exteriorRightSidePoints = $data['inspection_details']['inspection_points']['exterior']['right_side'] ?? [];
        $interiorPoints = $data['inspection_details']['inspection_points']['interior'] ?? [];
        $tyresPoints = $data['inspection_details']['new_tyres_data'] ?? [];
        $brakesPoints = $data['inspection_details']['new_brakes_data'] ?? [];
        $acheaterPoints = $data['inspection_details']['inspection_points']['acheater_condition'] ?? [];
        $accessoriesPoints = $data['inspection_details']['inspection_points']['accessories'] ?? [];
        $electronicsPoints = $data['inspection_details']['electrical_electronics_data'] ?? [];
        $suspensionsteerPoints = $data['inspection_details']['suspension_steering_data'] ?? [];
        $testdrivePoints = $data['inspection_details']['inspection_points']['testdrive_condition'] ?? [];
        $newinteriorPoints = $data['inspection_details']['interior_data'] ?? [];
        $newexteriorPoints = $data['inspection_details']['exterior_body_data'] ?? [];
        $newmechanicalPoints = $data['inspection_details']['engine_transmission_clutch_data'] ?? [];
        $InteriorScore = $data['inspection_details']['section_scores'][2]['percentage'] ?? 0;
        $ExteriorScore = $data['inspection_details']['section_scores'][1]['percentage'] ?? 0;
        $SuspensionScore = $data['inspection_details']['section_scores'][7]['percentage'] ?? 0;
        $ElectronicScore = $data['inspection_details']['section_scores'][5]['percentage'] ?? 0;
        $TyresScore = $data['inspection_details']['section_scores'][8]['percentage'] ?? 0;
        $TestDriveScore = $data['inspection_details']['section_scores'][9]['percentage'] ?? 0;
        $MechanicalScore = $data['inspection_details']['section_scores'][4]['percentage'] ?? 0;
        $BodyEvalScore = $data['inspection_details']['section_scores'][3]['percentage'] ?? 0;
        $DocumentScore = $data['inspection_details']['section_scores'][0]['percentage'] ?? 0;
        $AccessoriesScore = $data['inspection_details']['section_scores'][6]['percentage'] ?? 0;
        $accessoriesPercentage = round(calculatePercentage($accessoriesPoints));
        $interiorPercentage = round(calculatePercentage($newinteriorPoints));
        $exteriorRightSidePercentage = round(calculatePercentage($exteriorRightSidePoints));
        $exteriorLeftSidePercentage = round(calculatePercentage($exteriorLeftSidePoints));
        $exteriorBackPercentage = round(calculatePercentage($exteriorBackPoints));
        $exteriorFrontPercentage = round(calculatePercentage($exteriorFrontPoints));
        $mechanicalPercentage = round(calculatePercentage($mechanicalPoints));
        $suspensionPercentage = round(calculatePercentage($suspensionPoints));
        $brakesPercentage = round(calculatePercentage($brakesPoints));
        $tyresPercentage = round(calculatePercentage($tyresPoints));
        $acheaterPercentage = round(calculatePercentage($acheaterPoints));
        $bodyframePercentage = round(calculatePercentage($bodyframePoints));
        $electronicsPercentage = round(calculatePercentage($electronicsPoints));
        $suspensionsteerPercentage = round(calculatePercentage($suspensionsteerPoints));
        $testdrivePercentage = round(calculatePercentage($testdrivePoints));
        $newinteriorPercentage = round(calculatePercentage($interiorPoints));
        $newexteriorPercentage = round(calculatePercentage($exteriorFrontPoints));
        $newmechanicalPercentage = round(calculatePercentage($newmechanicalPoints));
        $overallExteriorPercentage = 0;
        $exteriorParts = [
            $exteriorRightSidePercentage,
            $exteriorLeftSidePercentage,
            $exteriorBackPercentage,
            $exteriorFrontPercentage,
        ];

        if (count($exteriorParts) > 0) {
            $overallExteriorPercentage = round(array_sum($exteriorParts) / count($exteriorParts));
        }

        if (!function_exists('getScoreDetails')) {
            function getScoreDetails($percentage)
            {
                if ($percentage > 90) {
                    return ['text' => 'Excellent', 'color' => '#1bab6e', 'bgColor' => '#E7F6FA'];
                } elseif ($percentage > 70) {
                    return ['text' => 'Good', 'color' => '#04A1CB', 'bgColor' => '#E7F6FA'];
                } elseif ($percentage > 50) {
                    return ['text' => 'Average', 'color' => '#E89202', 'bgColor' => '#FFF9EF'];
                } else {
                    return ['text' => 'Bad', 'color' => '#D9534F', 'bgColor' => '#FDECEC'];
                }
            }
        }

        $overallRating = round(
            ($InteriorScore +
                $ElectronicScore +
                $ExteriorScore +
                $SuspensionScore +
                $MechanicalScore +
                $TestDriveScore +
                $TyresScore +
                $BodyEvalScore +
                $AccessoriesScore +
                $DocumentScore) /
                10,
        );
        $overallRatingScore = getScoreDetails($overallRating);
    @endphp



    <div class="header">
        <div class="container d-flex justify-content-between align-items-center p-3">
            <a href="{{ url('/') }}">
                <img width="150" height="70" src="{{ asset('images/Logo-new.png') }}" alt="Inspection">
            </a>

            <div style="text-align: end;">
                <button class="post-btn" onclick="window.location.href=window.location.origin + '/create'">Post Your
                    Ad</button>
                <button class="print-btn">Print Report</button>
            </div>
        </div>

        <div class="container main-section">

            <div class="row g-sm-4 mb-4">
                <div class="col-lg-8 col-sm-12">
                    <div class="main-title mb-4">
                        Auction Sheet Verification
                        <span>{{ $data['inspection_details']['vehicle_details']['make'] ?? '-' }}
                            {{ $data['inspection_details']['vehicle_details']['model'] ?? '-' }} -
                            {{ $data['inspection_details']['vehicle_details']['model_year'] ?? '-' }}</span>
                    </div>

                    <div class="main-image-section">
                        <?php
                        $images = $data['inspection_details']['images'] ?? [];
                        $mainImage = 'images/no-image.png';
                        
                        if (!empty($images)) {
                            $featured = collect($images)->firstWhere('is_featured', true);
                            $mainImage = $featured['image'] ?? ($images[0]['image'] ?? $mainImage);
                            if ($featured) {
        $images = array_values(array_filter($images, fn($img) => $img['image'] !== $featured['image']));
        array_unshift($images, $featured); // add featured image to start
    }
                        }
                        ?>

                        <div id="carouselExample" class="carousel slide">
                            <div class="carousel-inner">
                                <?php
                                if (!empty($images)) {
                                    foreach ($images as $index => $image) {
                                        $active = $index === 0 ? 'active' : '';
                                        echo '<div class="carousel-item ' . $active . '">';
                                        echo '<img src="' . htmlspecialchars($image['image']) . '" class="d-block w-100" style="height: 354px !important; border-radius: 25px !important; object-fit: contain !important;"  alt="Slide ' . ($index + 1) . '">';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<div class="carousel-item active"><img src="/images/no-image.png" style="height:446px !important;" class="d-block w-100" alt="No Image Available"></div>';
                                }
                                ?>
                            </div>
                            @if (!empty($images))
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" style="filter: invert(1);"
                                        aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon" style="filter: invert(1);"
                                        aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            @endif

                        </div>
                        <div class="image-previews mt-3 d-flex">
                            <?php
                            if (!empty($images)) {
                                foreach ($images as $index => $image) {
                                    echo '<img style="max-height: 76px; width: 96px; border-radius: 4px;" src="' . htmlspecialchars($image['image']) . '" class="preview-img" onclick="changeSlide(' . $index . ')">';
                                }
                            }
                            ?>
                        </div>
                    </div>



                </div>


                <div class="col-lg-4 col-sm-12">
                    <div class="main-title mb-4">
                        Auction Grade
                    </div>
                    <div class="rating-section">
                        <span class="excellent-text"
                            style="color: {{ $overallRatingScore['color'] }}">{{ $overallRatingScore['text'] }}</span>
                        <div class="chart-container">
                            <div id="circle"></div>
                            <div class="chart-text">
                                <div class="value" style="color: {{ $overallRatingScore['color'] }}">
                                    {{ number_format($overallRating / 10, 1) }}</div>
                                <!-- <div class="label">Overall Rating</div> -->
                            </div>
                        </div>

                    </div>


                </div>

            </div>

            {{-- WaterMark --}}
            <div class="position-relative">
                <img class="watermark-img" src="{{ asset('images/watermark.png') }}" alt="Watermark"
                    style="
                    position: absolute;
                    top: 5%;
                    left: 1%;
                    opacity: 1; /* adjust transparency */;
                    width: 100%;
                ">
            

            <div class="row">

                <div class="main-title">Car Basic Details</div>
                <!-- Car Basic Details -->
                <div class="specs-heading row">

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8.75 3.75V5C8.75 5.66304 9.01339 6.29893 9.48223 6.76777C9.95107 7.23661 10.587 7.5 11.25 7.5H18.75C19.413 7.5 20.0489 7.23661 20.5178 6.76777C20.9866 6.29893 21.25 5.66304 21.25 5V3.75H22.5C23.163 3.75 23.7989 4.01339 24.2678 4.48223C24.7366 4.95107 25 5.58696 25 6.25V20C25 21.9891 24.2098 23.8968 22.8033 25.3033C21.3968 26.7098 19.4891 27.5 17.5 27.5H7.5C6.83696 27.5 6.20107 27.2366 5.73223 26.7678C5.26339 26.2989 5 25.663 5 25V6.25C5 5.58696 5.26339 4.95107 5.73223 4.48223C6.20107 4.01339 6.83696 3.75 7.5 3.75H8.75ZM15 17.5H11.25C10.9185 17.5 10.6005 17.6317 10.3661 17.8661C10.1317 18.1005 10 18.4185 10 18.75C10 19.0815 10.1317 19.3995 10.3661 19.6339C10.6005 19.8683 10.9185 20 11.25 20H15C15.3315 20 15.6495 19.8683 15.8839 19.6339C16.1183 19.3995 16.25 19.0815 16.25 18.75C16.25 18.4185 16.1183 18.1005 15.8839 17.8661C15.6495 17.6317 15.3315 17.5 15 17.5ZM18.75 12.5H11.25C10.9314 12.5004 10.625 12.6223 10.3933 12.8411C10.1616 13.0598 10.0222 13.3587 10.0035 13.6767C9.98486 13.9948 10.0883 14.308 10.2928 14.5523C10.4973 14.7966 10.7874 14.9536 11.1038 14.9913L11.25 15H18.75C19.0815 15 19.3995 14.8683 19.6339 14.6339C19.8683 14.3995 20 14.0815 20 13.75C20 13.4185 19.8683 13.1005 19.6339 12.8661C19.3995 12.6317 19.0815 12.5 18.75 12.5ZM17.5 2.5C17.8186 2.50035 18.125 2.62235 18.3567 2.84106C18.5884 3.05977 18.7278 3.35869 18.7465 3.67674C18.7651 3.9948 18.6617 4.30797 18.4572 4.55229C18.2527 4.79661 17.9626 4.95362 17.6462 4.99125L17.5 5H12.5C12.1814 4.99965 11.875 4.87765 11.6433 4.65894C11.4116 4.44023 11.2722 4.14131 11.2535 3.82326C11.2349 3.5052 11.3383 3.19203 11.5428 2.94771C11.7473 2.70339 12.0374 2.54638 12.3538 2.50875L12.5 2.5H17.5Z"
                                        fill="#1BAB6E" />
                                </svg>


                            </div>
                            <div>
                                <div class="car-specs-heading">Auction:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['auction'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_27412_5346)">
                                        <path
                                            d="M24.3757 20.6253C26.8757 23.2378 28.1257 25.191 28.1257 26.4847C28.1257 28.4272 26.4475 30.0003 24.3757 30.0003C22.3038 30.0003 20.6257 28.4253 20.6257 26.4847C20.6257 25.191 21.8757 23.2378 24.3757 20.6253ZM10.9825 0.281577L22.87 12.3753L22.9 12.4128L23.5075 13.0147C24.001 13.5051 24.2953 14.161 24.3334 14.8557C24.3715 15.5504 24.1507 16.2345 23.7138 16.776L23.5207 16.9897L15.1319 25.4516C14.8717 25.7142 14.5622 25.9229 14.2212 26.0658C13.8803 26.2088 13.5144 26.283 13.1447 26.2844C12.775 26.2858 12.4086 26.2143 12.0666 26.074C11.7245 25.9336 11.4135 25.7272 11.1513 25.4666L2.74567 16.9878C2.22072 16.4587 1.92724 15.7429 1.9297 14.9976C1.93216 14.2523 2.23036 13.5384 2.7588 13.0128L11.1438 4.66908C11.4157 4.39533 11.7307 4.19283 12.0663 4.05595L9.64567 1.59408C9.48319 1.41462 9.39642 1.17927 9.40354 0.937287C9.41066 0.695306 9.5111 0.465459 9.68385 0.295861C9.8566 0.126262 10.0883 0.030063 10.3303 0.0274005C10.5724 0.024738 10.8061 0.115819 10.9825 0.281577ZM13.7875 5.99845C13.6119 5.82384 13.3743 5.72583 13.1266 5.72583C12.8789 5.72583 12.6413 5.82384 12.4657 5.99845L4.08255 14.3441C3.90729 14.5178 3.80758 14.7536 3.80505 15.0003H22.4613C22.4588 14.7536 22.3591 14.5178 22.1838 14.3441L13.7875 6.00033V5.99845Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27412_5346">
                                            <rect width="30" height="30" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>

                            </div>
                            <div>
                                <div class="car-specs-heading">Color:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['color'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                    viewBox="0 0 30 30" fill="none">
                                    <path
                                        d="M23.4659 10.612C25.2685 10.612 26.7351 9.14549 26.7351 7.34285V3.26918C26.7351 1.46654 25.2685 0 23.4659 0C21.6632 0 20.1967 1.46654 20.1967 3.26918V4.00482H9.80393V3.26918C9.80398 1.46654 8.33744 0 6.53486 0C4.73223 0 3.26562 1.46654 3.26562 3.26918V7.34285C3.26562 9.14549 4.73223 10.612 6.53486 10.612C8.3375 10.612 9.80404 9.14549 9.80404 7.34285V6.60721H13.6992V15.2248H12.3977C11.8587 15.2248 11.4218 15.6617 11.4218 16.2006V21.5263C11.4218 22.0652 11.8587 22.5022 12.3977 22.5022H13.6992V23.3927H9.80404V22.6571C9.80404 20.8545 8.3375 19.3879 6.53486 19.3879C4.73223 19.3879 3.26562 20.8545 3.26562 22.6571V26.7308C3.26562 28.5334 4.73223 29.9999 6.53486 29.9999C8.3375 29.9999 9.80404 28.5334 9.80404 26.7308V25.9951H20.1968V26.7308C20.1968 28.5334 21.6634 29.9999 23.466 29.9999C25.2686 29.9999 26.7352 28.5334 26.7352 26.7308V22.6571C26.7352 20.8545 25.2686 19.3879 23.466 19.3879C21.6634 19.3879 20.1968 20.8545 20.1968 22.6571V23.3927H16.3016V22.5022H17.7234C18.2623 22.5022 18.6993 22.0652 18.6993 21.5263V16.2006C18.6993 15.6617 18.2623 15.2248 17.7234 15.2248H16.3016V6.60721H20.1968V7.34285C20.1968 9.14549 21.6633 10.612 23.4659 10.612Z"
                                        fill="#1BAB6E" />
                                </svg>
                            </div>
                            <div>
                                <div class="car-specs-heading">Chassis Number:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['chassis_number'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="23"
                                    viewBox="0 0 30 23" fill="none">
                                    <g clip-path="url(#clip0_27051_74582)">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M10.6396 22.4189L7.78809 19.5812H5.8252C5.13916 19.5812 4.57764 19.022 4.57764 18.3387V16.2233H3.38867V18.6986C3.38867 19.2262 2.9541 19.6591 2.42432 19.6591H0.964355C0.43457 19.6591 0 19.2262 0 18.6986V10.3098C0 9.78211 0.43457 9.3493 0.964355 9.3493H2.42432C2.9541 9.3493 3.38867 9.78211 3.38867 10.3098V12.7851H4.57764V10.5091C4.57764 9.82588 5.13916 9.26662 5.8252 9.26662H7.91016L10.8569 6.14695C11.1987 5.8503 11.6528 5.74574 12.1826 5.76763H24.3237C24.7437 5.81383 25.0635 5.97431 25.2588 6.27582C25.4541 6.57247 25.4224 6.74025 25.4224 7.07337V12.7851H26.6113V10.3098C26.6113 9.78211 27.0459 9.3493 27.5757 9.3493H29.0356C29.5654 9.3493 30 9.78211 30 10.3098V18.6986C30 19.2262 29.5654 19.6591 29.0356 19.6591H27.5757C27.0459 19.6591 26.6113 19.2262 26.6113 18.6986V16.2233H25.4224V16.447C25.4224 17.1108 25.4419 17.512 25.0171 18.0615C24.9365 18.1661 24.8462 18.2658 24.7461 18.3582L20.3931 22.6037C20.1758 22.8444 19.8462 22.9757 19.4116 23H11.9897C11.4355 22.9757 10.9839 22.786 10.6396 22.4189ZM15.5542 15.0221L12.4683 14.7327L15.0269 9.14991H18.5254L16.5405 12.3523L20.1099 12.7462L13.5571 20.5806L15.5542 15.0221ZM12.6904 0H21.1133C21.6431 0 22.0776 0.432815 22.0776 0.960461V2.41453C22.0776 2.94217 21.6431 3.37499 21.1133 3.37499H18.6279V4.59805H15.1758V3.37499H12.6904C12.1606 3.37499 11.7261 2.94217 11.7261 2.41453V0.960461C11.7261 0.432815 12.1606 0 12.6904 0Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27051_74582">
                                            <rect width="30" height="23" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                            <div>
                                <div class="car-specs-heading">Engine Capacity:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['engine_capacity'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M25.2222 26.2H5.77778V10.8H25.2222M21.0556 1V3.8H9.94444V1H7.16667V3.8H5.77778C4.23611 3.8 3 5.046 3 6.6V26.2C3 26.9426 3.29266 27.6548 3.81359 28.1799C4.33453 28.705 5.04107 29 5.77778 29H25.2222C25.9589 29 26.6655 28.705 27.1864 28.1799C27.7073 27.6548 28 26.9426 28 26.2V6.6C28 5.85739 27.7073 5.1452 27.1864 4.6201C26.6655 4.095 25.9589 3.8 25.2222 3.8H23.8333V1M22.4444 16.4H15.5V23.4H22.4444V16.4Z"
                                        fill="#1BAB6E" />
                                </svg>

                            </div>
                            <div>
                                <div class="car-specs-heading">Date:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['inspection_date'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.75 11.25H21.25V23.75H13.125L10.625 21.25H7.5V13.125L9.375 11.25H13.75Z"
                                        fill="#1BAB6E" stroke="#1BAB6E" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M21.25 16.25H26.25V12.5H27.5V22.5H26.25V18.75H21.25V16.25Z" fill="#1BAB6E"
                                        stroke="#1BAB6E" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M7.5 17.5H2.5M2.5 13.75V21.25" stroke="#1BAB6E" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M13.75 11.25V6.25M10 6.25H17.5" stroke="#1BAB6E" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                            </div>
                            <div>
                                <div class="car-specs-heading">Engine Number:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['engine_number'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="28"
                                    viewBox="0 0 30 28" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M0.771484 10.7093H2.59766V0H7.30469V10.7093H9.04053V2.54879H12.6587V10.7093H17.3535V7.25708L22.7637 10.7093H23.7476V7.25708L29.1577 10.7093H29.2285C29.6533 10.7093 30.0024 11.0595 30.0024 11.4855V27.2263C30.0024 27.6523 29.6533 28.0024 29.2285 28.0024H0.771484C0.34668 28.0024 0 27.6523 0 27.2263V11.4855C0 11.0595 0.34668 10.7093 0.771484 10.7093ZM18.5156 18.3043H15.8008C15.6787 18.3043 15.5786 18.4047 15.5786 18.5271V21.2497C15.5786 21.3722 15.6787 21.4725 15.8008 21.4725H18.5156C18.6377 21.4725 18.7378 21.3722 18.7378 21.2497V18.5271C18.7378 18.4047 18.6377 18.3043 18.5156 18.3043ZM18.7378 14.2253H16.0229C15.9009 14.2253 15.8008 14.3256 15.8008 14.4481V17.1707C15.8008 17.2931 15.9009 17.3935 16.0229 17.3935H18.7378C18.8599 17.3935 18.96 17.2931 18.96 17.1707V14.4481C18.96 14.3256 18.8599 14.2253 18.7378 14.2253ZM20.7935 14.4481H23.5083C23.6304 14.4481 23.7305 14.5484 23.7305 14.6709V17.3935C23.7305 17.5159 23.6304 17.6163 23.5083 17.6163H20.7935C20.6714 17.6163 20.5713 17.5159 20.5713 17.3935V14.6709C20.5713 14.5484 20.6714 14.4481 20.7935 14.4481ZM25.1196 14.6709H27.8345C27.9565 14.6709 28.0566 14.7712 28.0566 14.8937V17.6163C28.0566 17.7387 27.9565 17.8391 27.8345 17.8391H25.1196C24.9976 17.8391 24.8975 17.7387 24.8975 17.6163V14.8937C24.8975 14.7712 24.9976 14.6709 25.1196 14.6709ZM24.8975 19.198H27.6123C27.7344 19.198 27.8345 19.2984 27.8345 19.4208V22.1434C27.8345 22.2658 27.7344 22.3662 27.6123 22.3662H24.8975C24.7754 22.3662 24.6753 22.2658 24.6753 22.1434V19.4208C24.6753 19.2959 24.7729 19.198 24.8975 19.198ZM20.1245 19.4208H22.8394C22.9614 19.4208 23.0615 19.5212 23.0615 19.6436V22.3662C23.0615 22.4886 22.9614 22.589 22.8394 22.589H20.1245C20.0024 22.589 19.9023 22.4886 19.9023 22.3662V19.6436C19.9023 19.5187 20.0024 19.4208 20.1245 19.4208Z"
                                        fill="#1BAB6E" />
                                </svg>
                            </div>
                            <div>
                                <div class="car-specs-heading">Make:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['make'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                    viewBox="0 0 30 30" fill="none">
                                    <g clip-path="url(#clip0_27051_74589)">
                                        <path
                                            d="M15 0C11.0218 0 7.20644 1.58035 4.3934 4.3934C1.58035 7.20644 0 11.0218 0 15C0 18.9782 1.58035 22.7936 4.3934 25.6066C7.20644 28.4196 11.0218 30 15 30C18.9782 30 22.7936 28.4196 25.6066 25.6066C28.4196 22.7936 30 18.9782 30 15C30 11.0218 28.4196 7.20644 25.6066 4.3934C22.7936 1.58035 18.9782 0 15 0ZM8.8725 24.4388C9.63469 22.3376 9.53206 20.0199 8.58714 17.9944C7.64222 15.9689 5.93222 14.401 3.8325 13.635C4.13099 11.1394 5.26341 8.81779 7.04625 7.04625C9.17062 4.92188 11.9963 3.75187 15.0019 3.75187C18.0075 3.75187 20.8313 4.92188 22.9575 7.04625C24.7391 8.81866 25.8713 11.1399 26.1712 13.635C24.0715 14.401 22.3615 15.9689 21.4166 17.9944C20.4717 20.0199 20.3691 22.3376 21.1313 24.4388C19.3238 25.6181 17.2125 26.25 15.0037 26.25C12.795 26.25 10.6838 25.6163 8.87625 24.4388H8.8725ZM16.1644 18.78C16.367 18.8305 16.5469 18.9472 16.6756 19.1116C16.8044 19.276 16.8745 19.4787 16.875 19.6875V21.5625C16.875 22.0781 16.4531 22.5 15.9375 22.5H14.0625C13.8139 22.5 13.5754 22.4012 13.3996 22.2254C13.2238 22.0496 13.125 21.8111 13.125 21.5625V19.6875C13.1255 19.4787 13.1956 19.276 13.3244 19.1116C13.4531 18.9472 13.633 18.8305 13.8356 18.78L14.5312 5.625H15.4688L16.1644 18.78Z"
                                            fill="#1BAB6E" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_27051_74589">
                                            <rect width="30" height="30" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                            <div>
                                <div class="car-specs-heading">Mileage:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['mileage'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="28"
                                    viewBox="0 0 25 28" fill="none">
                                    <path
                                        d="M22.2222 25.2H2.77778V9.8H22.2222M18.0556 0V2.8H6.94444V0H4.16667V2.8H2.77778C1.23611 2.8 0 4.046 0 5.6V25.2C0 25.9426 0.292658 26.6548 0.813592 27.1799C1.33453 27.705 2.04107 28 2.77778 28H22.2222C22.9589 28 23.6655 27.705 24.1864 27.1799C24.7073 26.6548 25 25.9426 25 25.2V5.6C25 4.85739 24.7073 4.1452 24.1864 3.6201C23.6655 3.095 22.9589 2.8 22.2222 2.8H20.8333V0M19.4444 15.4H12.5V22.4H19.4444V15.4Z"
                                        fill="#1BAB6E" />
                                </svg>
                            </div>
                            <div>
                                <div class="car-specs-heading">Model Year:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['model_year'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg width="29" height="30" viewBox="0 0 29 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M25.374 4.16706C25.223 3.67164 24.9445 3.27148 24.5386 2.96661C24.1327 2.66173 23.6654 2.50929 23.1367 2.50929H5.86133C5.33268 2.50929 4.87012 2.66173 4.47363 2.96661C4.07715 3.27148 3.79395 3.67164 3.62402 4.16706L0.367188 13.9422V27.0329C0.367188 27.4712 0.518229 27.8523 0.820312 28.1762C1.1224 28.5001 1.49056 28.6621 1.9248 28.6621H3.51074C3.94499 28.6621 4.31315 28.5001 4.61523 28.1762C4.91732 27.8523 5.06836 27.4712 5.06836 27.0329V25.4037H23.9297V27.0329C23.9297 27.4712 24.0807 27.8523 24.3828 28.1762C24.6849 28.5001 25.0531 28.6621 25.4873 28.6621H27.0732C27.5075 28.6621 27.8757 28.5001 28.1777 28.1762C28.4798 27.8523 28.6309 27.4712 28.6309 27.0329V13.9422L25.374 4.16706ZM5.86133 20.4876C5.20052 20.4876 4.64355 20.2494 4.19043 19.773C3.7373 19.2966 3.51074 18.7155 3.51074 18.0295C3.51074 17.3626 3.7373 16.7862 4.19043 16.3003C4.64355 15.8144 5.20052 15.5714 5.86133 15.5714C6.50326 15.5714 7.0555 15.8144 7.51807 16.3003C7.98063 16.7862 8.21191 17.3626 8.21191 18.0295C8.21191 18.7155 7.98063 19.2966 7.51807 19.773C7.0555 20.2494 6.50326 20.4876 5.86133 20.4876ZM23.1367 20.4876C22.4948 20.4876 21.9425 20.2494 21.48 19.773C21.0174 19.2966 20.7861 18.7155 20.7861 18.0295C20.7861 17.3626 21.0174 16.7862 21.48 16.3003C21.9425 15.8144 22.4948 15.5714 23.1367 15.5714C23.7975 15.5714 24.3545 15.8144 24.8076 16.3003C25.2607 16.7862 25.4873 17.3626 25.4873 18.0295C25.4873 18.7155 25.2607 19.2966 24.8076 19.773C24.3545 20.2494 23.7975 20.4876 23.1367 20.4876ZM3.51074 12.313L5.86133 4.96737H23.1367L25.4873 12.313H3.51074Z"
                                        fill="#1BAB6E" />
                                </svg>

                            </div>
                            <div>
                                <div class="car-specs-heading">Variant:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['trim_variant'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                    viewBox="0 0 30 30" fill="none">
                                    <path
                                        d="M5 26.25C3.95833 26.25 3.07292 25.8854 2.34375 25.1562C1.61458 24.4271 1.25 23.5417 1.25 22.5C1.25 21.6875 1.48458 20.9583 1.95375 20.3125C2.42292 19.6667 3.02167 19.2188 3.75 18.9688V11.0312C3.02083 10.7812 2.42208 10.3333 1.95375 9.6875C1.48542 9.04167 1.25083 8.3125 1.25 7.5C1.25 6.45833 1.61458 5.57292 2.34375 4.84375C3.07292 4.11458 3.95833 3.75 5 3.75C6.04167 3.75 6.92708 4.11458 7.65625 4.84375C8.38542 5.57292 8.75 6.45833 8.75 7.5C8.75 8.3125 8.51583 9.04167 8.0475 9.6875C7.57917 10.3333 6.98 10.7812 6.25 11.0312V13.75H13.75V11.0312C13.0208 10.7812 12.4221 10.3333 11.9537 9.6875C11.4854 9.04167 11.2508 8.3125 11.25 7.5C11.25 6.45833 11.6146 5.57292 12.3438 4.84375C13.0729 4.11458 13.9583 3.75 15 3.75C16.0417 3.75 16.9271 4.11458 17.6562 4.84375C18.3854 5.57292 18.75 6.45833 18.75 7.5C18.75 8.3125 18.5158 9.04167 18.0475 9.6875C17.5792 10.3333 16.98 10.7812 16.25 11.0312V13.75H22.5C22.8542 13.75 23.1512 13.6304 23.3912 13.3913C23.6312 13.1521 23.7508 12.855 23.75 12.5V11.0312C23.0208 10.7812 22.4221 10.3333 21.9538 9.6875C21.4854 9.04167 21.2508 8.3125 21.25 7.5C21.25 6.45833 21.6146 5.57292 22.3438 4.84375C23.0729 4.11458 23.9583 3.75 25 3.75C26.0417 3.75 26.9271 4.11458 27.6562 4.84375C28.3854 5.57292 28.75 6.45833 28.75 7.5C28.75 8.3125 28.5158 9.04167 28.0475 9.6875C27.5792 10.3333 26.98 10.7812 26.25 11.0312V12.5C26.25 13.5417 25.8854 14.4271 25.1562 15.1562C24.4271 15.8854 23.5417 16.25 22.5 16.25H16.25V18.9688C16.9792 19.2188 17.5783 19.6667 18.0475 20.3125C18.5167 20.9583 18.7508 21.6875 18.75 22.5C18.75 23.5417 18.3854 24.4271 17.6562 25.1562C16.9271 25.8854 16.0417 26.25 15 26.25C13.9583 26.25 13.0729 25.8854 12.3438 25.1562C11.6146 24.4271 11.25 23.5417 11.25 22.5C11.25 21.6875 11.4846 20.9583 11.9537 20.3125C12.4229 19.6667 13.0217 19.2188 13.75 18.9688V16.25H6.25V18.9688C6.97917 19.2188 7.57833 19.6667 8.0475 20.3125C8.51667 20.9583 8.75083 21.6875 8.75 22.5C8.75 23.5417 8.38542 24.4271 7.65625 25.1562C6.92708 25.8854 6.04167 26.25 5 26.25Z"
                                        fill="#1BAB6E" />
                                </svg>
                            </div>
                            <div>
                                <div class="car-specs-heading">Transmission Type:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['transmission_type'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xl-3">
                        <div class="car-heading-section">
                            <div>
                                <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M25.2222 26.2H5.77778V10.8H25.2222M21.0556 1V3.8H9.94444V1H7.16667V3.8H5.77778C4.23611 3.8 3 5.046 3 6.6V26.2C3 26.9426 3.29266 27.6548 3.81359 28.1799C4.33453 28.705 5.04107 29 5.77778 29H25.2222C25.9589 29 26.6655 28.705 27.1864 28.1799C27.7073 27.6548 28 26.9426 28 26.2V6.6C28 5.85739 27.7073 5.1452 27.1864 4.6201C26.6655 4.095 25.9589 3.8 25.2222 3.8H23.8333V1M22.4444 16.4H15.5V23.4H22.4444V16.4Z"
                                        fill="#1BAB6E" />
                                </svg>

                            </div>
                            <div>
                                <div class="car-specs-heading">Transmission:</div>
                                <div class="car-specs">
                                    {{ $data['inspection_details']['vehicle_details']['transmission'] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Car Basic Details -->

                </div>
            </div>

            <!-- Auction Sheet Start -->
            <div class="main-title mt-4 mb-2">Auction Sheet</div>

            <section class="customBg">

                <div class='goodtoknowsection mb-5'>

                    <div>
                        <svg width="20" height="16" viewBox="0 0 20 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.59904 5.11651C10.4357 5.13352 17.6635 5.18454 17.9356 5.18454C20.1125 5.23556 20.0955 8.02463 18.0547 8.05865C17.7996 8.05865 13.803 8.24572 12.5786 8.27973C13.4629 8.61986 13.8541 10.3035 12.0514 10.8137C12.9017 11.2559 13.1398 13.0076 11.3371 13.3137C11.9833 13.7388 12.0684 15.1674 10.3167 15.7286C8.88815 16.1878 5.52085 16.0687 3.46305 15.3375C1.91545 14.7762 2.0345 14.3511 0.622955 14.3851C0.384863 14.3851 0.265817 14.198 0.214797 13.9769C-0.00628845 12.9735 -0.108328 9.50421 0.163777 8.22871C0.231804 7.95661 0.452889 7.92259 0.537922 7.90559C0.89506 7.83756 1.2522 7.48042 1.38825 7.1743C1.93246 6.08588 3.56509 4.99746 5.36779 4.07911C6.30315 3.60292 6.93239 2.58253 7.13647 0.966905C7.27253 -0.104509 8.59904 -0.342601 9.14325 0.541741C9.51739 1.15398 9.63644 1.7322 9.63644 2.31042C9.67045 3.36483 9.36434 4.02809 8.59904 5.11651Z"
                                fill="#FFCA28" />
                            <mask id="mask0_27412_5422" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0"
                                y="0" width="20" height="16">
                                <path
                                    d="M8.59904 5.11651C10.4357 5.13352 17.6635 5.18454 17.9356 5.18454C20.1125 5.23556 20.0955 8.02463 18.0547 8.05865C17.7996 8.05865 13.803 8.24572 12.5786 8.27973C13.4629 8.61986 13.8541 10.3035 12.0514 10.8137C12.9017 11.2559 13.1398 13.0076 11.3371 13.3137C11.9833 13.7388 12.0684 15.1674 10.3167 15.7286C8.88815 16.1878 5.52085 16.0687 3.46305 15.3375C1.91545 14.7762 2.0345 14.3511 0.622955 14.3851C0.384863 14.3851 0.265817 14.198 0.214797 13.9769C-0.00628845 12.9735 -0.108328 9.50421 0.163777 8.22871C0.231804 7.95661 0.452889 7.92259 0.537922 7.90559C0.89506 7.83756 1.2522 7.48042 1.38825 7.1743C1.93246 6.08588 3.56509 4.99746 5.36779 4.07911C6.30315 3.60292 6.93239 2.58253 7.13647 0.966905C7.27253 -0.104509 8.59904 -0.342601 9.14325 0.541741C9.51739 1.15398 9.63644 1.7322 9.63644 2.31042C9.67045 3.36483 9.36434 4.02809 8.59904 5.11651Z"
                                    fill="white" />
                            </mask>
                            <g mask="url(#mask0_27412_5422)">
                                <path
                                    d="M11.0796 8.2457C11.0966 8.51781 11.5558 8.73889 11.5558 9.33412C11.5558 9.96337 11.0456 10.1334 11.0286 10.6096C11.0115 11.0688 11.3687 11.2559 11.2836 11.9191C11.1816 12.6844 10.5864 12.5994 10.5694 13.1266C10.5694 13.5858 10.8755 13.6708 10.8755 14.249C10.8755 14.7762 10.3653 15.2354 9.94013 15.4395C9.51497 15.6436 9.73605 16.0177 9.94013 16.0177C10.1442 16.0177 11.9639 15.7966 12.4061 14.6232C12.9163 13.2626 14.2768 9.58922 13.9027 8.34774C12.6952 8.17768 11.9469 8.07564 11.5728 8.04162C11.4537 8.02462 11.0796 7.93958 11.0796 8.2457ZM8.8347 5.04847C8.8347 5.20152 8.85171 5.30356 9.00477 5.30356C9.17483 5.30356 16.4196 5.6607 17.7802 5.69472C19.3448 5.72873 19.2597 6.98721 18.7835 7.41238C18.4604 7.70149 18.8856 8.09264 19.1577 7.85455C19.4298 7.61646 19.906 7.27633 19.889 6.426C19.872 5.57567 19.1407 4.96343 18.4604 4.91241C17.8142 4.86139 8.8347 5.04847 8.8347 5.04847ZM0.00828943 8.61985C2.71233 8.61985 2.40622 6.63008 4.29395 5.4056C6.91296 3.68794 7.06602 3.51787 7.64424 1.11995C7.84832 0.286625 8.61362 0.371658 8.95375 0.762809C9.29388 1.15396 9.78707 0.541723 9.56598 0.303631C9.3449 0.0655393 8.23947 -1.00587 7.04901 0.116559C5.85855 1.23899 -0.09375 7.9736 -0.09375 7.9736L0.00828943 8.61985Z"
                                    fill="#FAA700" />
                            </g>
                        </svg>
                    </div>

                    <div class="d-flex flex-column mt-1">
                        <span class="goodtoknowtext">Good To Know!</span>
                        <span class="goodtoknowdescription">Please note that any additional charges or fees imposed by
                            your bank for processing the bank transfer are the responsibility of the customer. These
                            charges may vary depending on your bank's policies.</span>
                    </div>

                </div>

                <!-- Image -->
                <div style="margin-left: 17%; margin-right: 17%; margin-bottom: 37px">
                    <img src="/images/auctionsheetimage.png" style="width: 100%" alt="Car Inspection Image">

                </div>



                {{-- <div class="row justify-content-between">
                    <!-- First column -->
                    <div class="col-md-5 mb-3">

                        <div class="cardparent">
                            @foreach (range(1, 10) as $i)
                                <div
                                    style="display: flex; align-items: center; padding-top: 0.5rem; padding-bottom: 0.5rem; background-color: {{ $i % 2 !== 0 ? '#F5F5F5' : '#FFFFFF' }}; {{ $i < 10 ? 'border-bottom: 1px solid #E1E1E1;' : '' }}">
                                    <span class="pointname">A1</span>
                                    {{-- Horizontal bar --}}
                                    {{-- <div class="border-start mx-3" style="height: 20px;"></div>

                                    <span
                                        class="pointdescription">{{ $i % 2 == 0 ? 'Small Scratch' : 'Scratch' }}</span>
                                </div>
                            @endforeach
                        </div>

                    </div> --}}

                    <!-- Second column -->
                    {{-- <div class="col-md-5 mb-3">
                        <div class="cardparent">
                            @foreach (range(1, 10) as $i)
                                <div
                                    style="display: flex; align-items: center; padding-top: 0.5rem; padding-bottom: 0.5rem; background-color: {{ $i % 2 !== 0 ? '#F5F5F5' : '#FFFFFF' }}; {{ $i < 10 ? 'border-bottom: 1px solid #E1E1E1;' : '' }}">
                                    <span class="pointname">A1</span>
                                    {{-- Horizontal bar --}}
                                    {{-- <div class="border-start mx-3" style="height: 20px;"></div>

                                    <span
                                        class="pointdescription">{{ $i % 2 == 0 ? 'Small Scratch' : 'Scratch' }}</span>
                                </div>
                            @endforeach
                        </div>

                    </div>

                </div> --}}

            </section>
        </div>
            <!-- End Auction Sheet -->

            <!-- How To Read Auction Sheet? Start -->
            <div class="main-title mt-4 mb-2">How To Read Auction Sheet?</div>
            <section class="customBg ">

                <div class='goodtoknowsection mb-5'>

                    <div>
                        <svg width="20" height="16" viewBox="0 0 20 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.59904 5.11651C10.4357 5.13352 17.6635 5.18454 17.9356 5.18454C20.1125 5.23556 20.0955 8.02463 18.0547 8.05865C17.7996 8.05865 13.803 8.24572 12.5786 8.27973C13.4629 8.61986 13.8541 10.3035 12.0514 10.8137C12.9017 11.2559 13.1398 13.0076 11.3371 13.3137C11.9833 13.7388 12.0684 15.1674 10.3167 15.7286C8.88815 16.1878 5.52085 16.0687 3.46305 15.3375C1.91545 14.7762 2.0345 14.3511 0.622955 14.3851C0.384863 14.3851 0.265817 14.198 0.214797 13.9769C-0.00628845 12.9735 -0.108328 9.50421 0.163777 8.22871C0.231804 7.95661 0.452889 7.92259 0.537922 7.90559C0.89506 7.83756 1.2522 7.48042 1.38825 7.1743C1.93246 6.08588 3.56509 4.99746 5.36779 4.07911C6.30315 3.60292 6.93239 2.58253 7.13647 0.966905C7.27253 -0.104509 8.59904 -0.342601 9.14325 0.541741C9.51739 1.15398 9.63644 1.7322 9.63644 2.31042C9.67045 3.36483 9.36434 4.02809 8.59904 5.11651Z"
                                fill="#FFCA28" />
                            <mask id="mask0_27412_5422" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0"
                                y="0" width="20" height="16">
                                <path
                                    d="M8.59904 5.11651C10.4357 5.13352 17.6635 5.18454 17.9356 5.18454C20.1125 5.23556 20.0955 8.02463 18.0547 8.05865C17.7996 8.05865 13.803 8.24572 12.5786 8.27973C13.4629 8.61986 13.8541 10.3035 12.0514 10.8137C12.9017 11.2559 13.1398 13.0076 11.3371 13.3137C11.9833 13.7388 12.0684 15.1674 10.3167 15.7286C8.88815 16.1878 5.52085 16.0687 3.46305 15.3375C1.91545 14.7762 2.0345 14.3511 0.622955 14.3851C0.384863 14.3851 0.265817 14.198 0.214797 13.9769C-0.00628845 12.9735 -0.108328 9.50421 0.163777 8.22871C0.231804 7.95661 0.452889 7.92259 0.537922 7.90559C0.89506 7.83756 1.2522 7.48042 1.38825 7.1743C1.93246 6.08588 3.56509 4.99746 5.36779 4.07911C6.30315 3.60292 6.93239 2.58253 7.13647 0.966905C7.27253 -0.104509 8.59904 -0.342601 9.14325 0.541741C9.51739 1.15398 9.63644 1.7322 9.63644 2.31042C9.67045 3.36483 9.36434 4.02809 8.59904 5.11651Z"
                                    fill="white" />
                            </mask>
                            <g mask="url(#mask0_27412_5422)">
                                <path
                                    d="M11.0796 8.2457C11.0966 8.51781 11.5558 8.73889 11.5558 9.33412C11.5558 9.96337 11.0456 10.1334 11.0286 10.6096C11.0115 11.0688 11.3687 11.2559 11.2836 11.9191C11.1816 12.6844 10.5864 12.5994 10.5694 13.1266C10.5694 13.5858 10.8755 13.6708 10.8755 14.249C10.8755 14.7762 10.3653 15.2354 9.94013 15.4395C9.51497 15.6436 9.73605 16.0177 9.94013 16.0177C10.1442 16.0177 11.9639 15.7966 12.4061 14.6232C12.9163 13.2626 14.2768 9.58922 13.9027 8.34774C12.6952 8.17768 11.9469 8.07564 11.5728 8.04162C11.4537 8.02462 11.0796 7.93958 11.0796 8.2457ZM8.8347 5.04847C8.8347 5.20152 8.85171 5.30356 9.00477 5.30356C9.17483 5.30356 16.4196 5.6607 17.7802 5.69472C19.3448 5.72873 19.2597 6.98721 18.7835 7.41238C18.4604 7.70149 18.8856 8.09264 19.1577 7.85455C19.4298 7.61646 19.906 7.27633 19.889 6.426C19.872 5.57567 19.1407 4.96343 18.4604 4.91241C17.8142 4.86139 8.8347 5.04847 8.8347 5.04847ZM0.00828943 8.61985C2.71233 8.61985 2.40622 6.63008 4.29395 5.4056C6.91296 3.68794 7.06602 3.51787 7.64424 1.11995C7.84832 0.286625 8.61362 0.371658 8.95375 0.762809C9.29388 1.15396 9.78707 0.541723 9.56598 0.303631C9.3449 0.0655393 8.23947 -1.00587 7.04901 0.116559C5.85855 1.23899 -0.09375 7.9736 -0.09375 7.9736L0.00828943 8.61985Z"
                                    fill="#FAA700" />
                            </g>
                        </svg>
                    </div>

                    <div class="d-flex flex-column mt-1">
                        <span class="goodtoknowtext">Good To Know!</span>
                        <span class="goodtoknowdescription">Please note that any additional charges or fees imposed by
                            your bank for processing the bank transfer are the responsibility of the customer. These
                            charges may vary depending on your bank's policies.</span>
                    </div>

                </div>

                <!-- Image -->
                <div style="margin-left: 17%; margin-right: 17%; margin-bottom: 37px">
                    <img src="/images/readauctionsheet.png" style="width: 100%" alt="Read Inspection Image">

                </div>
            </section>

        </div>
    </div>


    <div id="imageModal">
        <span onclick="closePreviewModal()"
            style="position: absolute; top: 15px; right: 25px; font-size: 30px; color: white; cursor: pointer;">&times;</span>
        <img id="modalImg">
    </div>
    <script>

        // Extract the ID from the URL path
    var path = window.location.pathname;  // e.g., "/auctionsheet/view/98"
    var segments = path.split('/');  // Split the path by "/"

    var auctionPathId = segments[segments.length - 1];  // Extract as the ID

      // Set up the button click handler dynamically
      document.querySelector('.print-btn').addEventListener('click', function() {
        window.location.href = '/auctionsheet/download/' + auctionPathId;
    });
    
        function openModal(src) {
            const modal = document.getElementById("imageModal");
            const modalImg = document.getElementById("modalImg");
            modal.style.display = "flex";
            modalImg.src = src;
        }

        function closePreviewModal() {
            document.getElementById("imageModal").style.display = "none";
        }

        function changeSlide(index) {
            const carousel = document.querySelector('#carouselExample');
            const previews = document.querySelectorAll('.image-previews img');

            const bsCarousel = bootstrap.Carousel.getInstance(carousel);
            bsCarousel.to(index);

            previews.forEach((preview, i) => {
                preview.classList.toggle('active', i === index);
            });
        }

        function toggleTooltip(point) {
            document.querySelectorAll('.point.active').forEach(activePoint => {
                if (activePoint !== point) {
                    activePoint.classList.remove('active');
                }
            });

            point.classList.toggle('active');
        }

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.point')) {
                document.querySelectorAll('.point.active').forEach(activePoint => {
                    activePoint.classList.remove('active');
                });
            }
        });

        function toggleAccordion(header) {
            const content = header.nextElementSibling;
            const icon = header.querySelector('.icon');

            if (!content.classList.contains('display')) {
                content.style.display = 'none';
                content.classList.add('display');
                icon.style.transform = 'rotate(180deg)';
            } else if (content.style.display === 'table') {
                content.style.display = 'none';
                icon.style.transform = 'rotate(180deg)';
            } else if (content.style.display === 'none') {
                content.style.display = 'table';
                icon.style.transform = 'rotate(90deg)';
            }
        }
    </script>




    <script>
        var mechanicalPercentage = <?php echo json_encode($MechanicalScore ?? 0); ?>;
        var overallPercentage = <?php echo json_encode($overallRating ?? 0); ?>;
        var overallinteriorPercentage = <?php echo json_encode($InteriorScore ?? 0); ?>;
        var overallexteriorPercentage = <?php echo json_encode($ExteriorScore ?? 0); ?>;

        function createCircle(selector, percentage, color) {
            var element = document.querySelector(selector);
            if (element) {
                var circle = new ProgressBar.Circle(selector, {
                    color: color,
                    trailColor: '#ddd',
                    trailWidth: 6,
                    duration: 1400,
                    easing: 'easeInOut',
                    strokeWidth: 6,
                    from: {
                        color: color
                    },
                    to: {
                        color: color
                    },
                    step: function(state, circle) {
                        circle.path.setAttribute('stroke', state.color);
                    }
                });
                circle.animate(percentage / 100);
            }
        }

        function getColor(percentage) {
            if (percentage > 90) return '#1bab6e';
            if (percentage > 70) return '#04A1CB';
            if (percentage > 50) return '#E89202';
            return '#D9534F';
        }

        createCircle('#circle', overallPercentage, getColor(overallPercentage));
        createCircle('#smallcircle1', mechanicalPercentage, getColor(mechanicalPercentage));
        createCircle('#smallcircle2', overallinteriorPercentage, getColor(overallinteriorPercentage));
        createCircle('#smallcircle3', overallexteriorPercentage, getColor(overallexteriorPercentage));
    </script>
</body>

</html>
