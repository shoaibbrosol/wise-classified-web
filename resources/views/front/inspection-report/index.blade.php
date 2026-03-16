<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="icon" href="assets/img/favicon.png"> -->
    <title>Car Inspection</title>
    <link rel="shortcut icon" href="{{ config('settings.app.favicon_url') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/progressbar.js/1.0.1/progressbar.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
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
            padding: 2rem 2rem;
            border-radius: 8px;
        }

        .header {
            background-image: url('/images/image-77.jpg');
            height: 300px;
        }

        .image-previews {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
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

        .skeleton-image {
            position: relative;
            display: block;
            width: 65%;
            margin: auto;
        }

        .image-container {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .modal-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        .modal-content {
            border-radius: 0.5rem;
            max-width: 90vw;
            max-height: 90vh;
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
            width: 15px;
            height: 15px;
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
            width: 400px;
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
            /* box-shadow: 0 0 5px #1BAB6E; */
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
            font-size: 28px;
            color: black;
            font-weight: 700;
            line-height: 100%;
        }

        .main-image-section>img {
            border-radius: 20px;
            margin-block: 1rem;
            max-width: 784px;
            height: 600px;
        }

        .rating-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .score-section {
            /* border-radius: 8px;
            display: flex;
            flex-direction: column;
            padding-inline: .6rem;
            padding-top: .8rem;
            width: fit-content; */
        }

        .excellent-text {
            font-size: 36px;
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
            font-size: 20px;
            font-weight: 600;
            color: #222;
            margin-bottom: .2rem;
            text-align: center;
            margin: 0;
        }

        .score-text {
            font-size: 12px;
            font-weight: 400;
            text-align: center;
            color: #222;
            margin: 0;
        }

        .multiple-car-section {
            row-gap: 1.5rem;
            padding: 1rem;
            margin: 1.5rem auto;
            width: 100%;
            box-shadow: 0px 4px 8.7px 0px rgba(146, 146, 146, 0.25);
            border-radius: 8px;
        }

        .score-container {
            /* display: grid; */
            margin-block: 1rem;
            gap: 1rem;
            /* grid-template-columns: repeat(12, 1fr); */
        }

        /* .score-container > div {
    grid-column: span 2;
    display: flex;
    justify-content: center;
} */

        @media screen and (min-width:375px) and (max-width:767px) {
            .score-container {
                grid-template-columns: auto auto;
            }

            .score-container>div {
                grid-column: span 1;
            }

            .main-image-section>img {
                height: fit-content !important;
            }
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
            padding: 1rem .5rem;
            row-gap: 1rem;
            width: 98%;
            margin: auto;
            border-radius: 25px;
        }

        .multiple-car-images>img {
            border-radius: 20px;
        }

        .chart-container {
            width: 136px;
            height: 131px;
            margin: 0 0 0 auto;
            position: relative;
        }

        .chart-container-small {
            width: 68px !important;
            height: 68px !important;
            position: relative;
            margin: auto;
            margin-bottom: .2rem;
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
            font-size: 33px;
            font-weight: 700;
            color: #1BAB6E;
        }

        .value-small {
            font-size: 24px;
            font-weight: 700;
        }

        .chart-text .label {
            font-size: 11px;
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

        @media screen and (max-width:767px) {
            .point {
                position: absolute;
                width: 10px;
                height: 10px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 1px solid #222;
                cursor: pointer;
                transition: transform 0.2s ease, background-color 0.2s ease;
            }

            .image-container {
                width: 80%;
            }

            #multiModalImg {
                height: 25vh;
            }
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

        @media screen and (max-width: 767px) {
            .mechanical-table {
                /* display: block; */
                overflow-x: auto;
                display: table
            }

            td>ul>li {
                word-wrap: break-word;
            }
        }

        #multiImageModal {
            width: 100%;
            height: 100%;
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



        @media screen and (min-width:768px) {
            #inside-multi-modal {
                width: 40%;
                padding: 1.5rem;
                background-color: white;
                border-radius: 25px;
            }

            .tooltip-text {
                width: 14rem;
            }

            #singlePicModal {
                width: 700px;
                margin: auto;
            }

            #multiModalImg {
                height: 65vh;
            }
        }

        @media screen and (max-width:767px) {
            #inside-multi-modal {
                width: 80%;
                padding: 1rem;
                /* min-height: 95vh; */
                background-color: white;
                border-radius: 25px;
            }

            /* .tooltip-text > div:nth-child(1){
            display: none;
        } */
            .tooltip-text {
                width: fit-content;
            }

        }

        @media screen and (max-width:424px) {
            .imgModalbtn {
                font-size: 12px;
            }
        }

        @media screen and (max-width:576px) {
            .headers-btn {
                display: flex;
                flex-direction: column;
                gap: .8rem;
            }
        }



        /* @media print {
            .no-print {
                display: none !important;
            }

            .print-only {
                display: inline-block !important;
            }

            img.print-only {
                max-width: 100px;
                max-height: 100px;
                margin: 5px;
            }

            .mechanical-section .imgModalbtn {
                display: none !important;
            }
        }
        @media screen {
            .print-only {
                display: none !important;
            }
        } */

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                /* For Chrome/Safari */
                print-color-adjust: exact !important;
                /* For Firefox/modern browsers */
            }

            @page {
                margin: 0;
            }

            .main-image-section>img {
                height: fit-content !important;
            }

            .photos-container {
                height: fit-content !important;
            }


            .car-photos-title {
                max-width: 100px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            .post-btn,
            .print-btn {
                display: none !important;
            }

            .point {
                position: absolute;
                width: 9px;
                height: 9px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 1px solid #222;
                cursor: pointer;
                transition: transform 0.2s ease, background-color 0.2s ease;
            }

            /* .colour-grading {
                display: block;
                position: absolute;
                right: 10px !important;
                top: 300px !important;

            }

            .colour-grading>img {
                width: 55px;
            } */

            .imgModalbtn {
                display: none;
            }

            .image-table-section {
                display: none;
            }

            .image-table-head {
                display: none;
            }

            .resize-img-pic {
                height: 20px;
                width: 100px;
            }

            .multiple-car-images {
                width: 32% !important;
                /* 3 per row approx */
                display: flex !important;
                align-items: end !important;
                justify-content: space-around !important;
                gap: 1rem;
            }



            .first-sec-charts {
                /* justify-content: space-between !important;
                column-gap: .5rem !important; */
            }

            .second-sec-charts {
                justify-content: flex-start !important;
                column-gap: 3.09rem !important;
            }

            .good-know>h3,
            .good-know>p {
                font-size: 10px;
                margin-bottom: .3rem;
            }

            .issues-container {
                padding-top: 1rem;
            }

            .car-specs {
                max-width: 100px;
                white-space: nowrap;
                text-overflow: ellipsis;
                overflow: hidden;
            }

            .main-heading-section {
                flex-direction: column;
            }

            .main-title {
                font-size: 20px;
            }

            .make-model>span {
                font-size: 20px;
                display: block;
                text-align: center;
            }

            .chart-container {
                width: 120px;
                height: 118px;
            }

            .value>span:nth-child(1) {
                font-size: 26px !important;
            }

            .value>span:nth-child(2) {
                font-size: 22px !important;
            }

            .value {
                justify-content: center;
            }

            .label {
                white-space: nowrap;
            }

            .rating-section {
                margin-block: 1rem;
            }

            .chart-text-content {
                font-size: 19px;
                text-align: center;
            }

            .score-heading {
                font-size: 16px;

            }

            .value-small {
                font-size: 19px;
            }

            .chart-container-small {
                width: 68px !important;
                height: 68px !important;
            }

            .rounded-charts-section {
                padding-inline: 0;
            }

            .specs-heading {
                padding: 1rem .2rem;
            }

            .car-specs {
                font-size: 11px;

            }

            .car-specs-heading {
                font-size: 14px;
            }


            .section-hide {
                display: block !important;

            }

            .section-show {
                display: none !important;
            }

        }

        .section-hide {
            display: none;
        }



        .point-wrapper {
            position: absolute;
            cursor: pointer;
        }



        .tooltip-box {
            display: none;
            position: absolute;
            top: -60px;
            z-index: 3;
            cursor: pointer;
        }

        .tooltip-box .line {
            width: 2px;
            height: 40px;
            background-color: #000;
            margin-left: 6px;
        }

        .tooltip-box .tooltip-text {
            background-color: #ffff;
            color: black;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.3);
        }

        .tooltip-text {
            /* display: flex; */
            border-radius: 10px;
            border: 1px solid #e1e1e1;
            /* justify-content: space-between; */

        }

        @media screen and (min-width:1024px) {

            .tooltip-text>div:nth-child(1)>div {
                max-width: 190px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        }

        @media screen and (max-width:1023px) {
            .tooltip-text>div:nth-child(1)>div {
                max-width: 60px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .photos-container {
                overflow-y: auto;
            }
        }

        /* @media screen and (max-width: 1023px) {
            .colour-grading {
                display: none;
            }
        } */

        @media screen and (max-width:992px) {
            .issue-li-list>li {
                font-size: 12px;
                font-weight: 500;
                padding-inline: 10px;
            }

            .main-multi {
                height: 180px !important;
            }
        }

        .issue-li-list>li {
            white-space: normal;
        }

        /* .point-wrapper:hover .tooltip-box {
        display: block;
        } */

        @media screen and (max-width:767px) {
            .multi-image-carousel-diff {
                width: 80%;
                margin: auto;
            }

            #singlePicModal {
                width: 80%;
                margin: auto;
            }

            .first-sec-charts {
                /* justify-content: center !important;
                column-gap: .1rem !important; */
            }

            /* .first-sec-charts>div {
                width: 7rem;
                display: flex;
                justify-content: center;
            } */

            .second-sec-charts {
                display: none !important;
            }

            .good-know>h3,
            .good-know>p {
                font-size: 10px;
                margin-bottom: .3rem;
            }

            .issues-container {
                padding-top: 1rem;
            }

            .car-specs {
                max-width: 100px;
                white-space: nowrap;
                text-overflow: ellipsis;
                overflow: hidden;
            }

            .main-heading-section {
                flex-direction: column;
            }

            .main-title {
                font-size: 20px;
            }

            .make-model>span {
                font-size: 20px;
                display: block;
                text-align: center;
            }

            .chart-container {
                width: 120px;
                height: 118px;
            }

            .value>span:nth-child(1) {
                font-size: 26px !important;
            }

            .value>span:nth-child(2) {
                font-size: 22px !important;
            }

            .value {
                justify-content: center;
            }

            .label {
                white-space: nowrap;
            }

            .rating-section {
                margin-block: 1rem;
            }

            .chart-text-content {
                font-size: 19px;
                text-align: center;
            }

            .score-heading {
                font-size: 16px;

            }

            .value-small {
                font-size: 19px;
            }

            .chart-container-small {
                width: 68px !important;
                height: 68px !important;
            }

            .rounded-charts-section {
                padding-inline: 0;
            }

            .specs-heading {
                padding: 1rem .2rem;
            }

            .car-specs {
                font-size: 11px;

            }

            .car-specs-heading {
                font-size: 14px;
            }

            .section-hide {
                display: block;
            }

        }

        .resize-img-pic {
            height: 150px
        }

        .make-model {
            font-size: 34px;
            font-weight: 500;
            color: #000;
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
        $DocumentScore = $ExteriorScore = $InteriorScore = $BodyEvalScore = $MechanicalScore = 0;
        $ElectronicScore = $BrakesScore = $AccessoriesScore = $SuspensionScore = $TyresScore = $TestDriveScore = 0;

        $interiorrpercentage = $mechanicallpercentage = $exteriorrpercentage = $bodyyevalpercentage = $suspensionnpercentage = $acessoriessspercentage = $electronicsspercentage = $brakesspercentage = $tyresspercentage = 0;

        $conditions = [
            'A1' => 'Minor Scratch',
            'A2' => 'Scratch',
            'A3' => 'Major Scratch',
            'C1' => 'Minor Corrosion',
            'C2' => 'Major Corrosion',
            'F1' => 'Minor Paint Fade',
            'F2' => 'Major Paint Fade',
            'Y' => 'Hole & Cracks',
            'E1' => 'Minor Dent',
            'E2' => 'Dent',
            'E3' => 'Major Dent',
            'W1' => 'Minor Repair with Dent and Scratch',
            'W2' => 'Repair with Dent and Scratch',
            'W3' => 'Major Repair with Dent and Scratch',
            'P' => 'Paint Marked',
            'P1' => 'Paint Patch',
        ];

        foreach ($data['report'] as $item) {
            $sectionKey = $item['key'] ?? '';
            $score = $item['section_scores'] ?? 0;
            $percentagee = $item['section_percentage'] ?? 0;

            switch ($sectionKey) {
                case 'document_data':
                    $DocumentScore = $score;
                    break;
                case 'exterior_body_data':
                    $ExteriorScore = $score;
                    $exteriorrpercentage = $percentagee;
                    break;
                case 'interior_data':
                    $InteriorScore = $score;
                    $interiorrpercentage = $percentagee;
                    break;
                case 'body_eval_data':
                    $BodyEvalScore = $score;
                    $bodyyevalpercentage = $percentagee;
                    break;
                case 'mechanical_data':
                    $MechanicalScore = $score;
                    $mechanicallpercentage = $percentagee;
                    break;
                case 'electrical_electronics_data':
                    $ElectronicScore = $score;
                    $electronicsspercentage = $percentagee;
                    break;
                case 'accessories_data':
                    $AccessoriesScore = $score;
                    $acessoriessspercentage = $percentagee;
                    break;
                case 'suspension_steering_data':
                    $SuspensionScore = $score;
                    $suspensionnpercentage = $percentagee;
                    break;
                case 'new_tyres_data':
                    $TyresScore = $score;
                    $tyresspercentage = $percentagee;
                    break;
                case 'test_drive':
                    $TestDriveScore = $score;

                    break;
                case 'new_breakes_data':
                    $BrakesScore = $score;
                    $brakesspercentage = $percentagee;
                    break;
            }
        }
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
        // dd($data);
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
                if ($percentage > 79) {
                    return ['text' => 'Excellent', 'color' => '#1BAB6E', 'bgColor' => '#B2FFB3'];
                } elseif ($percentage > 59) {
                    return ['text' => 'Good', 'color' => '#0077FF', 'bgColor' => '#99C9FF'];
                } elseif ($percentage > 29) {
                    return ['text' => 'Average', 'color' => '#A79401', 'bgColor' => '#FFF28F'];
                } elseif ($percentage > 9) {
                    return ['text' => 'Average', 'color' => '#E89202', 'bgColor' => '#FFE4B3'];
                } else {
                    return ['text' => 'Bad', 'color' => '#D9534F', 'bgColor' => '#FFB3B2'];
                }
            }
        }

        $overallRating =
            $InteriorScore +
            $ElectronicScore +
            $ExteriorScore +
            $SuspensionScore +
            $MechanicalScore +
            $TyresScore +
            $BodyEvalScore +
            $AccessoriesScore +
            $BrakesScore;

        $interiorScore = getScoreDetails($interiorrpercentage);
        $mechanicalScore = getScoreDetails($mechanicallpercentage);
        $exteriorScore = getScoreDetails($exteriorrpercentage);
        $tyrescoree = getScoreDetails($tyresspercentage);
        $suspensionscoree = getScoreDetails($suspensionnpercentage);
        $accessoriesscoree = getScoreDetails($acessoriessspercentage);
        $brakesscoree = getScoreDetails($brakesspercentage);
        $bodyevalscoree = getScoreDetails($bodyyevalpercentage);
        $electronicsscoree = getScoreDetails($electronicsspercentage);
        $overallRatingScore = getScoreDetails($overallRating);
    @endphp



    <div class="header">
        <div class="container d-flex justify-content-between align-items-center p-3">
            <a href="{{ url('/') }}">
                <img width="150" height="70" src="{{ asset('images/Logo-new.png') }}" alt="Inspection">
            </a>

            <div class="headers-btn" style="text-align: end;">
                <button class="post-btn" onclick="window.location.href=window.location.origin + '/create'">Post Your
                    Ad</button>
                <button class="print-btn" id="report-pdf">Report Summary</button>
                <button class="print-btn" onclick="printPage()">Print Report</button>
            </div>
        </div>

        <div class="container main-section">
            <div class="main-heading-section mb-2 d-flex justify-content-between align-items-center">
                <div>
                    <div class="main-title">Wisewheels Car Inspection Report</div>
                    <div class="make-model">
                        @foreach ($data['report'] as $item)
                            @if ($item['key'] === 'vehicle_details' && !empty($item['inspection_details']) && is_array($item['inspection_details']))
                                <span>
                                    @foreach ($item['inspection_details'] as $key)
                                        @if ($key['title'] === 'Make')
                                            {{ $key['value'][0] ?? '-' }}
                                        @endif
                                    @endforeach
                                    @foreach ($item['inspection_details'] as $key)
                                        @if ($key['title'] === 'Model')
                                            {{ $key['value'][0] ?? '-' }}
                                        @endif
                                    @endforeach -
                                    @foreach ($item['inspection_details'] as $key)
                                        @if ($key['title'] === 'Model Year')
                                            {{ $key['value'][0] ?? '-' }}
                                        @endif
                                    @endforeach
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div id="score-rating-pdf" style="margin-bottom: 12px" class="rating-section">
                    <div style="width: 125px; height: 125px;" class="chart-container">
                        <div id="circle"></div>
                        <div class="chart-text">
                            <div class="value"
                                style="color: {{ $overallRatingScore['color'] }};display:flex;align-items:center;">
                                @php
                                    $value = floor(($overallRating / 10) * 10) / 10;
                                @endphp

                                <span style="font-size: 36px; font-weight: 800;">
                                    {{ $overallRating / 10 == 10 ? '10' : number_format($value, 1) }}
                                </span><span style="font-size: 24px;font-weight:600;margin-top: 13px;">/10</span>
                            </div>
                            <div class="label">Overall Rating</div>
                        </div>
                        {{-- <div class="chart-text-content text-center"
                            style="font-size:24px;font-weight:600;color:{{ $overallRatingScore['color'] }}">
                            {{ $overallRatingScore['text'] }}
                        </div> --}}
                    </div>
                </div>
            </div>
            <div class="row g-sm-4 ">
                <div class="col-lg-12 col-xl-12  col-sm-12 d-flex align-items-center justify-content-center">
                    <div class="main-image-section">
                        <?php
                        $mainImage = 'images/default.png';
                        
                        // Check if we have a report with additional_image key
                        if (isset($data['report']) && is_array($data['report'])) {
                            // Find the entry where key is 'additional_image'
                            $additionalImageEntry = collect($data['report'])->firstWhere('key', 'additional_images');
                        
                            if ($additionalImageEntry && isset($additionalImageEntry['media']) && is_array($additionalImageEntry['media'])) {
                                $mediaItems = $additionalImageEntry['media'];
                        
                                if (!empty($mediaItems)) {
                                    // Find featured image or use first image
                                    $featured = collect($mediaItems)->firstWhere('is_featured', 1);
                                    $mainImage = $featured['large_path'] ?? ($mediaItems[0]['large_path'] ?? $mainImage);
                                }
                            }
                        }
                        ?>
                        <img title="Click to see preview"
                            style="width:100%; object-fit: contain; height:520px; border-radius:20px;"
                            src="<?= htmlspecialchars((string) $mainImage) ?>" alt="Main Image" data-bs-toggle="modal"
                            data-bs-target="#imageCarousel">
                    </div>
                </div>


                <div class="modal fade" id="imageCarousel" tabindex="-1" aria-labelledby="carouselModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content" style="background-color: transparent; position: relative;">

                            <!-- Close Button Outside Modal Body -->
                            <button type="button"
                                class="btn-close position-absolute top-0 end-0 m-3 p-2 bg-white rounded-circle shadow"
                                style="z-index: 1055;" data-bs-dismiss="modal" aria-label="Close"></button>

                            <div class="modal-body">

                                <!-- Carousel -->
                                <div id="carouselExample" class="carousel slide">
                                    <div class="carousel-inner">
                                        <?php
                                        if (!empty($mediaItems)) {
                                            foreach ($mediaItems as $index => $image) {
                                                $active = $index === 0 ? 'active' : '';
                                                echo '<div class="carousel-item ' . $active . '">';
                                                echo '<img src="' . htmlspecialchars($image['image']) . '" class="d-block w-100 img-fluid" alt="Slide ' . ($index + 1) . '" style="max-height: 80vh; object-fit: contain;">';
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="carousel-item active">';
                                            echo '<img src="images/default.png" class="d-block w-100 img-fluid" alt="No Image Available" style="max-height: 80vh; object-fit: contain;">';
                                            echo '</div>';
                                        }
                                        ?>
                                    </div>

                                    <!-- Carousel Controls -->
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carouselExample" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carouselExample" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>

                                <!-- Preview Thumbnails -->
                                <div class="image-previews mt-3 d-flex flex-wrap justify-content-center gap-2">
                                    <?php
                                    if (!empty($images)) {
                                        foreach ($images as $index => $image) {
                                            echo '<img src="' . htmlspecialchars($image['image']) . '" class="preview-img img-thumbnail" style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;" onclick="changeSlide(' . $index . ')">';
                                        }
                                    }
                                    ?>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>





                <div class="rounded-charts-section col-xl-12 col-sm-12">

                    <div class="score-container " style="display: flex; justify-content: center">

                        <div id="section-scores-pdf" class='first-sec-charts row gy-2 gy-md-3'
                            {{-- style="display: flex;column-gap:1rem;justify-content: space-evenly; flex-wrap:wrap;" --}}
                            >
                            {{-- <div> --}}
                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >

                                    <div class="chart-container-small">
                                        <div id="smallcircle3"></div>
                                        <div class="chart-text">
                                            <div class="value-small" style="color: {{ $exteriorScore['color'] }};">
                                                {{ $exteriorrpercentage / 10 == 10 ? '10' : number_format($exteriorrpercentage / 10, 1) }}
                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Exterior </p>
                                        {{-- <p class="score-text" style="color: {{ $exteriorScore['color'] }};">
                                            {{ $exteriorScore['text'] }}
                                        </p> --}}
                                    </div>
                                </div>
                            {{-- </div> --}}
                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >


                                    <div class="chart-container-small">
                                        <div id="smallcircle2"></div>
                                        <div class="chart-text">
                                            <div class="value-small" style="color: {{ $interiorScore['color'] }};">
                                                {{ $interiorrpercentage / 10 == 10 ? '10' : number_format($interiorrpercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Interior </p>
                                        {{-- <p class="score-text" style="color: {{ $interiorScore['color'] }};">
                                            {{ $interiorScore['text'] }}
                                        </p> --}}
                                    </div>
                                </div>

                            
                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >

                                    <div class="chart-container-small">
                                        <div id="smallcircle9"></div>
                                        <div class="chart-text">
                                            <div class="value-small" style="color: {{ $bodyevalscoree['color'] }};">
                                                {{ $bodyyevalpercentage / 10 == 10 ? '10' : number_format($bodyyevalpercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Body Eval</p>
                                        {{-- <p class="score-text" style="color: {{ $bodyevalscoree['color'] }};">
                                            {{ $bodyevalscoree['text'] }}
                                        </p> --}}
                                    </div>
                                </div>

                      
                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >

                                    <div class="chart-container-small">
                                        <div id="smallcircle1"></div>
                                        <div class="chart-text">
                                            <div class="value-small" style="color: {{ $mechanicalScore['color'] }};">
                                                {{ $mechanicallpercentage / 10 == 10 ? '10' : number_format($mechanicallpercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Mechanical </p>
                                        {{-- <p class="score-text" style="color: {{ $mechanicalScore['color'] }};">
                                            {{ $mechanicalScore['text'] }}
                                        </p> --}}
                                    </div>
                                </div>

                           
                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >


                                    <div class="chart-container-small">
                                        <div id="smallcircle5"></div>
                                        <div class="chart-text">
                                            <div class="value-small"
                                                style="color: {{ $electronicsscoree['color'] }};">
                                                {{ $electronicsspercentage / 10 == 10 ? '10' : number_format($electronicsspercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Electrical </p>
                                        {{-- <p class="score-text" style="color: {{ $electronicsscoree['color'] }};">
                                            {{ $electronicsscoree['text'] }}
                                        </p> --}}
                                    </div>
                                </div>

                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >

                                    <div class="chart-container-small">
                                        <div id="smallcircle6"></div>
                                        <div class="chart-text">
                                            <div class="value-small"
                                                style="color: {{ $accessoriesscoree['color'] }};">
                                                {{ $acessoriessspercentage / 10 == 10 ? '10' : number_format($acessoriessspercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Accessories </p>
                                        {{-- <p class="score-text" style="color: {{ $accessoriesscoree['color'] }};">
                                            {{ $accessoriesscoree['text'] }}
                                        </p> --}}
                                    </div>
                                </div>
                            {{-- <div  --}}
                            {{-- class="section-hide" --}}
                            {{-- > --}}
                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >

                                    <div class="chart-container-small">
                                        <div id="smallcircle8"></div>
                                        <div class="chart-text">
                                            <div class="value-small"
                                                style="color: {{ $suspensionscoree['color'] }};">
                                                {{ $suspensionnpercentage / 10 == 10 ? '10' : number_format($suspensionnpercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Suspension </p>
                                        {{-- <p class="score-text" style="color: {{ $suspensionscoree['color'] }};">
                                            {{ $suspensionscoree['text'] }}
                                        </p> --}}
                                    </div>
                                </div>
                            {{-- </div> --}}
                            {{-- <div  --}}
                            {{-- class="section-hide" --}}
                            {{-- > --}}
                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >

                                    <div class="chart-container-small">
                                        <div id="smallcircle7"></div>
                                        <div class="chart-text">
                                            <div class="value-small" style="color: {{ $brakesscoree['color'] }};">
                                                {{ $brakesspercentage / 10 == 10 ? '10' : number_format($brakesspercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Brakes </p>
                                        {{-- <p class="score-text" style="color: {{ $brakesscoree['color'] }};">
                                            {{ $brakesscoree['text'] }}
                                        </p> --}}
                                    </div>
                                </div>
                            {{-- </div>
                            <div 
                            {{-- class="section-hide" --}}
                            {{-- > --}}
                                <div 
                                class="col-3"
                                {{-- class="score-section" --}}
                                >

                                    <div class="chart-container-small">
                                        <div id="smallcircle4"></div>
                                        <div class="chart-text">
                                            <div class="value-small" style="color: {{ $tyrescoree['color'] }};">
                                                {{ $tyresspercentage / 10 == 10 ? '10' : number_format($tyresspercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Tyres </p>
                                        {{-- <p class="score-text" style="color: {{ $tyrescoree['color'] }};">
                                            {{ $tyrescoree['text'] }}
                                        </p> --}}
                                    </div>
                                </div>
                            {{-- </div> --}}
                        </div>

                        {{-- <div class='second-sec-charts'
                            style="display: flex;column-gap:6rem;flex-wrap:wrap;justify-content:center;">
                            <div class="section-show">
                                <div class="score-section">

                                    <div class="chart-container-small">
                                        <div id="smallcircle10"></div>
                                        <div class="chart-text">
                                            <div class="value-small"
                                                style="color: {{ $suspensionscoree['color'] }};">
                                                {{ $suspensionnpercentage / 10 == 10 ? '10' : number_format($suspensionnpercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Suspension </p>
                                        <p class="score-text" style="color: {{ $suspensionscoree['color'] }};">
                                            {{ $suspensionscoree['text'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="section-show">
                                <div class="score-section">

                                    <div class="chart-container-small">
                                        <div id="smallcircle11"></div>
                                        <div class="chart-text">
                                            <div class="value-small" style="color: {{ $brakesscoree['color'] }};">
                                                {{ $brakesspercentage / 10 == 10 ? '10' : number_format($brakesspercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Brakes </p>
                                        <p class="score-text" style="color: {{ $brakesscoree['color'] }};">
                                            {{ $brakesscoree['text'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="section-show">
                                <div class="score-section">

                                    <div class="chart-container-small">
                                        <div id="smallcircle12"></div>
                                        <div class="chart-text">
                                            <div class="value-small" style="color: {{ $tyrescoree['color'] }};">
                                                {{ $tyresspercentage / 10 == 10 ? '10' : number_format($tyresspercentage / 10, 1) }}

                                            </div>
                                        </div>
                                    </div>
                                    <div>

                                        <p class="score-heading">Tyres </p>
                                        <p class="score-text" style="color: {{ $tyrescoree['color'] }};">
                                            {{ $tyrescoree['text'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div> --}}


                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Car Basic Details -->
                @foreach ($data['report'] as $item)
                    @if ($item['key'] === 'vehicle_details' && !empty($item['inspection_details']) && is_array($item['inspection_details']))
                    <div id="basic-details-pdf" class="specs-heading row">
                        <div class="main-title ">Car Details</div>
                            <div class="col-6 col-sm-6 col-md-4">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                            viewBox="0 0 24 24" fill="#1bab6e">
                                            <path
                                                d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Customer/Dealer Name</div>
                                        <div class="car-specs" title="{{ $data['full_name'] ?? 'N/A' }}">
                                            {{-- @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Customer Name')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach --}}
                                            {{ $data['full_name'] ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-4">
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
                                        <div class="car-specs-heading">Inspection Date:</div>
                                        <div class="car-specs" title="{{ $data['date_time'] ?? 'N/A' }}">
                                            {{-- @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Inspection Type')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach --}}
                                            {{ $data['date_time'] ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26"
                                            fill="none">
                                            <path
                                                d="M21.0383 5.77422L16.3508 1.08672C16.2637 0.999687 16.1602 0.930674 16.0464 0.883622C15.9326 0.836571 15.8107 0.812403 15.6875 0.8125H6.3125C5.81522 0.8125 5.33831 1.01004 4.98668 1.36167C4.63504 1.71331 4.4375 2.19022 4.4375 2.6875V4.5625H2.5625C2.06522 4.5625 1.58831 4.76004 1.23667 5.11168C0.885044 5.46331 0.6875 5.94022 0.6875 6.4375V23.3125C0.6875 23.8098 0.885044 24.2867 1.23667 24.6383C1.58831 24.99 2.06522 25.1875 2.5625 25.1875H15.6875C16.1848 25.1875 16.6617 24.99 17.0133 24.6383C17.365 24.2867 17.5625 23.8098 17.5625 23.3125V21.4375H19.4375C19.9348 21.4375 20.4117 21.24 20.7633 20.8883C21.115 20.5367 21.3125 20.0598 21.3125 19.5625V6.4375C21.3126 6.31435 21.2884 6.19239 21.2414 6.07858C21.1943 5.96477 21.1253 5.86135 21.0383 5.77422ZM11.9375 20.5H6.3125C6.06386 20.5 5.8254 20.4012 5.64959 20.2254C5.47377 20.0496 5.375 19.8111 5.375 19.5625C5.375 19.3139 5.47377 19.0754 5.64959 18.8996C5.8254 18.7238 6.06386 18.625 6.3125 18.625H11.9375C12.1861 18.625 12.4246 18.7238 12.6004 18.8996C12.7762 19.0754 12.875 19.3139 12.875 19.5625C12.875 19.8111 12.7762 20.0496 12.6004 20.2254C12.4246 20.4012 12.1861 20.5 11.9375 20.5ZM11.9375 16.75H6.3125C6.06386 16.75 5.8254 16.6512 5.64959 16.4754C5.47377 16.2996 5.375 16.0611 5.375 15.8125C5.375 15.5639 5.47377 15.3254 5.64959 15.1496C5.8254 14.9738 6.06386 14.875 6.3125 14.875H11.9375C12.1861 14.875 12.4246 14.9738 12.6004 15.1496C12.7762 15.3254 12.875 15.5639 12.875 15.8125C12.875 16.0611 12.7762 16.2996 12.6004 16.4754C12.4246 16.6512 12.1861 16.75 11.9375 16.75ZM19.4375 19.5625H17.5625V10.1875C17.5626 10.0643 17.5384 9.94239 17.4914 9.82858C17.4443 9.71477 17.3753 9.61135 17.2883 9.52422L12.6008 4.83672C12.5137 4.74969 12.4102 4.68067 12.2964 4.63362C12.1826 4.58657 12.0607 4.5624 11.9375 4.5625H6.3125V2.6875H15.2996L19.4375 6.82539V19.5625Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Registration Type:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Registration Type')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div> --}}


                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30"
                                            fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M5.2725 5.115C5 5.65 5 6.35 5 7.75V8.5175L27.4875 6.4725C27.4637 5.8625 27.4 5.455 27.2275 5.115C26.9878 4.64462 26.6054 4.26218 26.135 4.0225C25.6 3.75 24.9 3.75 23.5 3.75H9C7.6 3.75 6.9 3.75 6.365 4.0225C5.89462 4.26218 5.51218 4.64462 5.2725 5.115ZM27.5 8.9825L21.4188 9.535L24.5513 26.2438C25.2913 26.2275 25.755 26.1712 26.135 25.9775C26.6054 25.7378 26.9878 25.3554 27.2275 24.885C27.5 24.35 27.5 23.65 27.5 22.25V8.9825ZM22.01 26.25L18.9175 9.7625L5 11.0275V22.25C5 23.65 5 24.35 5.2725 24.885C5.51218 25.3554 5.89462 25.7378 6.365 25.9775C6.9 26.25 7.6 26.25 9 26.25H22.01ZM16.875 18.7875C16.875 21.485 14.2 23.38 13.0338 24.0788C12.8725 24.1755 12.688 24.2266 12.5 24.2266C12.312 24.2266 12.1275 24.1755 11.9662 24.0788C10.8 23.38 8.125 21.485 8.125 18.7863C8.125 16.14 10.245 14.375 12.5 14.375C14.8337 14.375 16.875 16.14 16.875 18.7875Z"
                                                fill="#1BAB6E" />
                                            <path
                                                d="M12.5 20C13.1904 20 13.75 19.4404 13.75 18.75C13.75 18.0596 13.1904 17.5 12.5 17.5C11.8096 17.5 11.25 18.0596 11.25 18.75C11.25 19.4404 11.8096 20 12.5 20Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Registration Region:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Registration Region')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-6 col-sm-6 col-md-4">
                                <div class="car-heading-section">
                                    <div>
                                        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                            viewBox="-288 379 35 35" enable-background="new -288 379 35 35"
                                            xml:space="preserve" fill="#1bab6e" width="35" height="35">
                                            <path
                                                d="M-267.3,408.3h-12.9c-0.4,0-0.8-0.3-0.8-0.8v-27.7c0-0.4,0.4-0.8,0.8-0.8c0.1,0,0.2,0,0.3,0l12.9,4.4
                                                        c0.3,0.1,0.5,0.4,0.5,0.8v23.2C-266.5,407.9-266.8,408.3-267.3,408.3z M-279.3,406.7h11.3v-21.9l-11.3-3.9V406.7z" />
                                            <path
                                                d="M-257.6,408.3h-9.7c-0.4,0-0.8-0.3-0.8-0.8v-16c0-0.4,0.3-0.8,0.8-0.8h9.7c0.4,0,0.8,0.3,0.8,0.8v16
                                                        C-256.8,407.9-257.2,408.3-257.6,408.3z M-266.5,406.7h8v-14.4h-8V406.7z" />
                                            <path
                                                d="M-270.5,407.2h-6.4c-0.4,0-0.8-0.3-0.8-0.8v-6.4c0-0.4,0.3-0.8,0.8-0.8h6.4c0.4,0,0.8,0.3,0.8,0.8v6.4
                                                        C-269.7,406.8-270,407.2-270.5,407.2z M-276.1,405.6h4.8v-4.8h-4.8V405.6z" />
                                            <path
                                                d="M-260.8,407.2h-3.2c-0.4,0-0.8-0.3-0.8-0.8v-6.4c0-0.4,0.3-0.8,0.8-0.8h3.2c0.4,0,0.8,0.3,0.8,0.8v6.4
                                                        C-260,406.8-260.4,407.2-260.8,407.2z M-263.2,405.6h1.6v-4.8h-1.6V405.6z" />
                                            <path d="M-273.7,407.2c-0.4,0-0.8-0.3-0.8-0.8v-6.4c0-0.4,0.3-0.8,0.8-0.8c0.4,0,0.8,0.3,0.8,0.8v6.4
                                                        C-272.9,406.8-273.3,407.2-273.7,407.2z" />
                                            <path
                                                d="M-260.8,392.5h-6.4c-0.4,0-0.8-0.3-0.8-0.8v-3.2c0-0.4,0.3-0.8,0.8-0.8h6.4c0.4,0,0.8,0.3,0.8,0.8v3.2
                                                        C-260,392.1-260.4,392.5-260.8,392.5z M-266.5,390.9h4.8v-1.6h-4.8V390.9z" />
                                            <path d="M-253.8,408.3H-284c-0.4,0-0.8-0.3-0.8-0.8c0-0.4,0.3-0.8,0.8-0.8h30.1c0.4,0,0.8,0.3,0.8,0.8
                                                        C-253,407.9-253.4,408.3-253.8,408.3z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Registration City:</div>
                                        <div class="car-specs" title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Registration City')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach" >
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Registration City')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="26" viewBox="0 0 20 26"
                                            fill="none">
                                            <path
                                                d="M2.5 0.5C1.83696 0.5 1.20107 0.763392 0.732233 1.23223C0.263392 1.70107 0 2.33696 0 3V23C0 23.663 0.263392 24.2989 0.732233 24.7678C1.20107 25.2366 1.83696 25.5 2.5 25.5H17.5C18.163 25.5 18.7989 25.2366 19.2678 24.7678C19.7366 24.2989 20 23.663 20 23V8L12.5 0.5M11.25 2.375L18.125 9.25H11.25M7.5625 12.025L11.1 15.5625L13.75 12.9125V21.75H4.9125L7.5625 19.1L4.025 15.5625"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Import Status:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Import Status')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30"
                                            fill="none">
                                            <path
                                                d="M25.2222 26.2H5.77778V10.8H25.2222M21.0556 1V3.8H9.94444V1H7.16667V3.8H5.77778C4.23611 3.8 3 5.046 3 6.6V26.2C3 26.9426 3.29266 27.6548 3.81359 28.1799C4.33453 28.705 5.04107 29 5.77778 29H25.2222C25.9589 29 26.6655 28.705 27.1864 28.1799C27.7073 27.6548 28 26.9426 28 26.2V6.6C28 5.85739 27.7073 5.1452 27.1864 4.6201C26.6655 4.095 25.9589 3.8 25.2222 3.8H23.8333V1M22.4444 16.4H15.5V23.4H22.4444V16.4Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Import Year:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Import Year')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-6 col-sm-6 col-md-4">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                            viewBox="0 0 30 30" fill="none">
                                            <path
                                                d="M8.75 3.75V5C8.75 5.66304 9.01339 6.29893 9.48223 6.76777C9.95107 7.23661 10.587 7.5 11.25 7.5H18.75C19.413 7.5 20.0489 7.23661 20.5178 6.76777C20.9866 6.29893 21.25 5.66304 21.25 5V3.75H22.5C23.163 3.75 23.7989 4.01339 24.2678 4.48223C24.7366 4.95107 25 5.58696 25 6.25V20C25 21.9891 24.2098 23.8968 22.8033 25.3033C21.3968 26.7098 19.4891 27.5 17.5 27.5H7.5C6.83696 27.5 6.20107 27.2366 5.73223 26.7678C5.26339 26.2989 5 25.663 5 25V6.25C5 5.58696 5.26339 4.95107 5.73223 4.48223C6.20107 4.01339 6.83696 3.75 7.5 3.75H8.75ZM15 17.5H11.25C10.9185 17.5 10.6005 17.6317 10.3661 17.8661C10.1317 18.1005 10 18.4185 10 18.75C10 19.0815 10.1317 19.3995 10.3661 19.6339C10.6005 19.8683 10.9185 20 11.25 20H15C15.3315 20 15.6495 19.8683 15.8839 19.6339C16.1183 19.3995 16.25 19.0815 16.25 18.75C16.25 18.4185 16.1183 18.1005 15.8839 17.8661C15.6495 17.6317 15.3315 17.5 15 17.5ZM18.75 12.5H11.25C10.9314 12.5004 10.625 12.6223 10.3933 12.8411C10.1616 13.0598 10.0222 13.3587 10.0035 13.6767C9.98486 13.9948 10.0883 14.308 10.2928 14.5523C10.4973 14.7966 10.7874 14.9536 11.1038 14.9913L11.25 15H18.75C19.0815 15 19.3995 14.8683 19.6339 14.6339C19.8683 14.3995 20 14.0815 20 13.75C20 13.4185 19.8683 13.1005 19.6339 12.8661C19.3995 12.6317 19.0815 12.5 18.75 12.5ZM17.5 2.5C17.8186 2.50035 18.125 2.62235 18.3567 2.84106C18.5884 3.05977 18.7278 3.35869 18.7465 3.67674C18.7651 3.9948 18.6617 4.30797 18.4572 4.55229C18.2527 4.79661 17.9626 4.95362 17.6462 4.99125L17.5 5H12.5C12.1814 4.99965 11.875 4.87765 11.6433 4.65894C11.4116 4.44023 11.2722 4.14131 11.2535 3.82326C11.2349 3.5052 11.3383 3.19203 11.5428 2.94771C11.7473 2.70339 12.0374 2.54638 12.3538 2.50875L12.5 2.5H17.5Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Registration Number:</div>
                                        <div class="car-specs" title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Registration Number')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach">
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Registration Number')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="28" viewBox="0 0 25 28"
                                            fill="none">
                                            <path
                                                d="M22.2222 25.2H2.77778V9.8H22.2222M18.0556 0V2.8H6.94444V0H4.16667V2.8H2.77778C1.23611 2.8 0 4.046 0 5.6V25.2C0 25.9426 0.292658 26.6548 0.813592 27.1799C1.33453 27.705 2.04107 28 2.77778 28H22.2222C22.9589 28 23.6655 27.705 24.1864 27.1799C24.7073 26.6548 25 25.9426 25 25.2V5.6C25 4.85739 24.7073 4.1452 24.1864 3.6201C23.6655 3.095 22.9589 2.8 22.2222 2.8H20.8333V0M19.4444 15.4H12.5V22.4H19.4444V15.4Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Registration Year:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Registration Year')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-6 col-sm-6 col-md-4">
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
                                        <div class="car-specs" title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Chassis Number')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach">
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Chassis Number')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                            viewBox="0 0 30 30" fill="none">
                                            <path
                                                d="M13.75 11.25H21.25V23.75H13.125L10.625 21.25H7.5V13.125L9.375 11.25H13.75Z"
                                                fill="#1BAB6E" stroke="#1BAB6E" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M21.25 16.25H26.25V12.5H27.5V22.5H26.25V18.75H21.25V16.25Z"
                                                fill="#1BAB6E" stroke="#1BAB6E" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M7.5 17.5H2.5M2.5 13.75V21.25" stroke="#1BAB6E" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M13.75 11.25V6.25M10 6.25H17.5" stroke="#1BAB6E" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Engine Number:</div>
                                        <div class="car-specs" title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Engine Number')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach">
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Engine Number')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="28" viewBox="0 0 30 28"
                                            fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0.771484 10.7093H2.59766V0H7.30469V10.7093H9.04053V2.54879H12.6587V10.7093H17.3535V7.25708L22.7637 10.7093H23.7476V7.25708L29.1577 10.7093H29.2285C29.6533 10.7093 30.0024 11.0595 30.0024 11.4855V27.2263C30.0024 27.6523 29.6533 28.0024 29.2285 28.0024H0.771484C0.34668 28.0024 0 27.6523 0 27.2263V11.4855C0 11.0595 0.34668 10.7093 0.771484 10.7093ZM18.5156 18.3043H15.8008C15.6787 18.3043 15.5786 18.4047 15.5786 18.5271V21.2497C15.5786 21.3722 15.6787 21.4725 15.8008 21.4725H18.5156C18.6377 21.4725 18.7378 21.3722 18.7378 21.2497V18.5271C18.7378 18.4047 18.6377 18.3043 18.5156 18.3043ZM18.7378 14.2253H16.0229C15.9009 14.2253 15.8008 14.3256 15.8008 14.4481V17.1707C15.8008 17.2931 15.9009 17.3935 16.0229 17.3935H18.7378C18.8599 17.3935 18.96 17.2931 18.96 17.1707V14.4481C18.96 14.3256 18.8599 14.2253 18.7378 14.2253ZM20.7935 14.4481H23.5083C23.6304 14.4481 23.7305 14.5484 23.7305 14.6709V17.3935C23.7305 17.5159 23.6304 17.6163 23.5083 17.6163H20.7935C20.6714 17.6163 20.5713 17.5159 20.5713 17.3935V14.6709C20.5713 14.5484 20.6714 14.4481 20.7935 14.4481ZM25.1196 14.6709H27.8345C27.9565 14.6709 28.0566 14.7712 28.0566 14.8937V17.6163C28.0566 17.7387 27.9565 17.8391 27.8345 17.8391H25.1196C24.9976 17.8391 24.8975 17.7387 24.8975 17.6163V14.8937C24.8975 14.7712 24.9976 14.6709 25.1196 14.6709ZM24.8975 19.198H27.6123C27.7344 19.198 27.8345 19.2984 27.8345 19.4208V22.1434C27.8345 22.2658 27.7344 22.3662 27.6123 22.3662H24.8975C24.7754 22.3662 24.6753 22.2658 24.6753 22.1434V19.4208C24.6753 19.2959 24.7729 19.198 24.8975 19.198ZM20.1245 19.4208H22.8394C22.9614 19.4208 23.0615 19.5212 23.0615 19.6436V22.3662C23.0615 22.4886 22.9614 22.589 22.8394 22.589H20.1245C20.0024 22.589 19.9023 22.4886 19.9023 22.3662V19.6436C19.9023 19.5187 20.0024 19.4208 20.1245 19.4208Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Make:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Make')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30"
                                            fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M22.8106 0.527201H25.9844C26.961 0.527201 27.5225 2.42849 27.7593 4.6046L28.3209 9.88222L28.648 8.45765C30.3448 8.23331 30.4961 10.4992 28.7017 12.4509L28.9996 13.4605C30.1812 16.2647 30.0689 19.0297 29.8858 25.917V28.1604C29.8858 28.3276 29.8715 28.4931 29.8436 28.6476C29.8158 28.8021 29.7749 28.9424 29.7235 29.0606C29.672 29.1789 29.6109 29.2726 29.5437 29.3366C29.4764 29.4006 29.4044 29.4335 29.3316 29.4335H26.961C26.8882 29.4335 26.8161 29.4006 26.7489 29.3366C26.6817 29.2726 26.6206 29.1789 26.5691 29.0606C26.5177 28.9424 26.4768 28.8021 26.449 28.6476C26.4211 28.4931 26.4068 28.3276 26.4068 28.1604V27.1733H25.5279V26.3601V26.0067C25.5718 24.369 25.6109 22.9277 25.6304 21.6377L27.0294 21.6096C27.195 21.6069 27.3575 21.5044 27.5005 21.3124C27.6226 21.1328 27.7212 20.8809 27.7862 20.5833L28.0132 19.3158C28.1817 18.3287 28.0474 17.8519 27.5518 17.9753L25.6353 18.5081C25.616 16.645 25.3935 14.8227 24.9883 13.2081C25.1179 12.8787 25.2324 12.5198 25.3301 12.1368C25.3999 11.855 25.4596 11.5605 25.5084 11.2563H27.4957L26.9219 5.78239C26.7657 4.09983 26.314 2.66966 25.5669 2.66966H23.1939C23.096 1.92923 22.9676 1.21185 22.8106 0.527201ZM7.63482 12.1929C5.92584 10.2075 6.12847 7.99215 7.83746 8.2221L8.22076 9.871L9.00933 4.26248C9.31939 2.01346 9.83697 0 10.8502 0H19.7759C20.7891 0 21.3702 1.9742 21.6168 4.22883L22.2173 9.69714L22.5591 8.2221C24.3169 7.98654 24.4756 10.3365 22.6128 12.3612L22.9156 13.4268C24.1363 16.3152 24.024 19.198 23.8336 26.3264V28.6708C23.8336 29.0209 23.7732 29.3567 23.6657 29.6047C23.5581 29.8528 23.4122 29.9929 23.2598 29.9944H20.794C20.6416 29.9929 20.4957 29.8528 20.3882 29.6047C20.2806 29.3567 20.2203 29.0209 20.2203 28.6708V27.6164H9.7857V28.6764C9.7857 29.0274 9.725 29.3641 9.61694 29.6123C9.50889 29.8605 9.36234 30 9.20953 30H6.76812C6.61531 30 6.46876 29.8605 6.36071 29.6123C6.25265 29.3641 6.19195 29.0274 6.19195 28.6764V25.631C6.19195 25.5637 6.19195 25.4964 6.19195 25.4234C6.0064 19.9495 5.74273 15.014 7.6397 12.1929H7.63482ZM10.7696 18.6876L8.58941 18.0538C8.07427 17.9248 7.93511 18.424 8.10113 19.4391L8.34527 20.7571C8.41138 21.0642 8.51266 21.324 8.63824 21.5087C8.78652 21.7082 8.95471 21.8163 9.12652 21.8228L11.0796 21.8564C11.5484 21.8564 11.751 21.4246 11.6045 20.4319C11.5525 19.9902 11.4468 19.5916 11.2998 19.2827C11.1528 18.9739 10.9706 18.7675 10.7745 18.6876H10.7696ZM19.2339 18.6876L21.4141 18.0538C21.9268 17.9248 22.066 18.424 21.9024 19.4391L21.6558 20.7515C21.5888 21.059 21.4867 21.3187 21.3604 21.5031C21.2123 21.7033 21.044 21.8115 20.8721 21.8172L18.919 21.8508C18.4478 21.8508 18.2452 21.419 18.3917 20.4262C18.4442 19.9841 18.5503 19.5854 18.6977 19.2766C18.8451 18.9677 19.0277 18.7615 19.2242 18.682L19.2339 18.6876ZM9.03375 11.1161H21.3335L20.7525 5.44027C20.5767 3.71284 20.108 2.24341 19.3365 2.24341H11.1846C10.4131 2.24341 10.0103 3.7521 9.78082 5.44027L9.03375 11.1161ZM7.84966 0.527201H4.02154C3.04498 0.527201 2.48345 2.42849 2.24664 4.6046L1.67291 9.88222L1.34576 8.45765C-0.35102 8.23331 -0.502387 10.4992 1.29205 12.4509L1.00152 13.4605C-0.180122 16.2647 -0.0702582 19.069 0.115289 25.9394V28.1828C0.115289 28.35 0.129623 28.5156 0.157475 28.67C0.185326 28.8245 0.226148 28.9649 0.27761 29.0831C0.329072 29.2013 0.390166 29.2951 0.457405 29.3591C0.524644 29.423 0.596709 29.456 0.669488 29.456H3.04009C3.11287 29.456 3.18494 29.423 3.25218 29.3591C3.31941 29.2951 3.38051 29.2013 3.43197 29.0831C3.48343 28.9649 3.52426 28.8245 3.55211 28.67C3.57996 28.5156 3.59429 28.35 3.59429 28.1828V27.1733H4.47808V25.4403L4.46343 25.0252C4.42437 23.8587 4.38287 22.7201 4.36089 21.6096L2.96197 21.5816C2.79822 21.5865 2.63671 21.4937 2.49322 21.3124C2.36591 21.1283 2.26358 20.866 2.19781 20.5552L1.97076 19.2877C1.81207 18.3006 1.95367 17.8239 2.44195 17.9473L4.36578 18.5081C4.38933 16.3582 4.65786 14.26 5.14459 12.4229C5.10308 12.2827 5.0689 12.1425 5.03472 12.0079C4.97712 11.7633 4.92656 11.5104 4.88336 11.2507H2.51519L3.08892 5.77678C3.24517 4.09422 3.69683 2.66405 4.4439 2.66405H7.44683C7.55673 1.9288 7.69142 1.21435 7.84966 0.527201Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Model:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Model')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="23" viewBox="0 0 30 23"
                                            fill="none">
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
                                        <div class="car-specs-heading">Trim/Variant:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Trim/Variant')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="28" viewBox="0 0 25 28"
                                            fill="none">
                                            <path
                                                d="M22.2222 25.2H2.77778V9.8H22.2222M18.0556 0V2.8H6.94444V0H4.16667V2.8H2.77778C1.23611 2.8 0 4.046 0 5.6V25.2C0 25.9426 0.292658 26.6548 0.813592 27.1799C1.33453 27.705 2.04107 28 2.77778 28H22.2222C22.9589 28 23.6655 27.705 24.1864 27.1799C24.7073 26.6548 25 25.9426 25 25.2V5.6C25 4.85739 24.7073 4.1452 24.1864 3.6201C23.6655 3.095 22.9589 2.8 22.2222 2.8H20.8333V0M19.4444 15.4H12.5V22.4H19.4444V15.4Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Model Year:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Model Year')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-6 col-sm-6 col-md-4">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                            viewBox="0 0 17 16" fill="none">
                                            <path
                                                d="M15.2659 10.2039C15.1867 10.2599 13.5444 11.9969 13.5444 13.2166C13.5444 14.5026 14.3613 15.3238 15.2659 15.3685C16.0458 15.4064 16.9874 14.6016 16.9874 13.2166C16.9874 11.9255 15.3451 10.2599 15.2659 10.2039ZM0.989258 9.34317C0.989258 9.80282 1.1683 10.2349 1.49367 10.5603L6.3019 15.3685C6.62727 15.6939 7.05938 15.8729 7.51903 15.8729C7.97868 15.8729 8.41078 15.6939 8.73615 15.3685L14.7615 9.34317L14.1529 8.73461L7.51903 2.10069L5.54529 0.126953L4.32817 1.34408L6.3019 3.31781L1.49367 8.12605C1.1683 8.45142 0.989258 8.88352 0.989258 9.34317ZM7.51903 4.53493L12.3273 9.34317L7.51903 14.1514H7.51989L7.51903 15.0122V14.1514L2.71079 9.34317L7.51903 4.53493Z"
                                                fill="#1bab6e" fill-opacity="1" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Color:</div>
                                        <div class="car-specs" title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Color')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach">
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Color')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26"
                                            fill="none">
                                            <path
                                                d="M6.85 12.0625C6.99798 11.0643 7.39332 10.1189 8 9.3125L3.5375 4.8625C1.77237 6.87046 0.706491 9.39699 0.5 12.0625H6.85ZM9.3125 8C10.1202 7.39778 11.0654 7.00678 12.0625 6.8625V0.5C9.39699 0.706491 6.87046 1.77237 4.8625 3.5375L9.3125 8ZM13.9375 0.5V6.75C14.9671 6.91725 15.9359 7.34785 16.75 8L21.2 3.55C19.177 1.76788 16.6264 0.696702 13.9375 0.5ZM8 16.75C7.39778 15.9423 7.00678 14.9971 6.8625 14H0.5C0.692429 16.6596 1.74049 19.1855 3.4875 21.2L8 16.75ZM12.0625 19.15C11.0643 19.002 10.1189 18.6067 9.3125 18L4.8625 22.4625C6.87046 24.2276 9.39699 25.2935 12.0625 25.5V19.15ZM18 9.3125C18.6022 10.1202 18.9932 11.0654 19.1375 12.0625H25.3875C25.1951 9.40291 24.147 6.87704 22.4 4.8625L18 9.3125ZM16.75 18C15.9423 18.6022 14.9971 18.9932 14 19.1375V25.3875C16.6596 25.1951 19.1855 24.147 21.2 22.4L16.75 18ZM19.15 13.9375C19.0122 14.9576 18.6163 15.9256 18 16.75L22.45 21.2C24.2321 19.177 25.3033 16.6264 25.5 13.9375H19.15Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Color Description:</div>
                                        <div class="car-specs">
                                            {{ $item['inspection_details']['vehicle_details']['color_description'] ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30"
                                            fill="none">
                                            <path
                                                d="M8.76484 2.40234L2.51172 14.9062C3.90625 16.3301 5.64883 18.3516 7.10664 20.6133C8.54219 22.8457 9.69062 25.2832 9.86641 27.5977H25.7043L24.802 2.40234H8.76484ZM9.60859 3.75H23.0852L23.5539 15H4.33516L9.60859 3.75ZM14.6945 4.8041L6.43281 13.875L19.8801 4.8041H14.6945ZM19.6867 16.3477H23.4367V17.4023H19.6867V16.3477Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Number of Doors:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Number of Doors')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="23" viewBox="0 0 30 23"
                                            fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0 16.5149C0.146484 15.6787 0.556641 15.166 1.36963 15.1337C1.28038 14.3639 1.44439 13.5857 1.83594 12.9213C2.01741 12.6368 2.24339 12.3846 2.50488 12.1747C3.44727 11.3932 4.51416 11.3086 5.67871 11.0946C6.8042 10.8856 7.93213 10.7089 9.06006 10.572C10.4224 10.4077 11.7847 10.3007 13.147 10.2609C13.7793 10.241 13.6353 10.2758 14.1235 9.88264L14.1406 9.8702L8.12012 3.94475C7.34619 3.1235 6.7334 3.04884 5.70068 3.0588H5.15137C4.90102 2.98496 4.67055 2.85374 4.47759 2.67516C4.28463 2.49659 4.1343 2.27539 4.03809 2.0285L3.88184 1.49344C3.77197 1.12263 3.72803 0.96585 3.98926 0.617441C4.39453 0.0649631 5.19531 0.0400767 5.82275 0.000258505C7.09229 -0.0669347 8.11768 0.27152 9.08447 1.54073L15.6885 8.71049C17.7079 7.29744 19.8336 6.04923 22.0459 4.97754C23.0225 4.47981 24.2676 4.23094 25.7349 4.20108H30V20.9048H14.3286C15.4346 15.7185 12.146 13.6081 9.12598 13.9093C5.23926 14.2975 4.21631 17.4755 4.88281 20.967H1.51855C0.559082 21.0069 0.112305 20.2254 0 18.9139V16.5149ZM10.0928 17.1843V18.6028H11.4746C11.3923 18.2596 11.2193 17.9459 10.9744 17.6958C10.7295 17.4457 10.422 17.2688 10.0854 17.1843H10.0928ZM11.4746 19.5261H10.0928V20.9446C10.4278 20.8585 10.7334 20.6809 10.9769 20.4309C11.2203 20.181 11.3924 19.8682 11.4746 19.5261ZM9.17969 20.9446V19.5261H7.78809C7.87133 19.8693 8.04494 20.1828 8.29018 20.4328C8.53543 20.6828 8.84299 20.8598 9.17969 20.9446ZM7.78809 18.6028H9.17969V17.1843C8.84288 17.2689 8.53518 17.4458 8.28989 17.6958C8.04461 17.9459 7.87108 18.2595 7.78809 18.6028ZM9.63135 15.1187C10.3952 15.1173 11.1424 15.3467 11.7784 15.7781C12.4143 16.2095 12.9105 16.8234 13.2042 17.5422C13.4978 18.2611 13.5758 19.0525 13.4282 19.8165C13.2806 20.5805 12.914 21.2827 12.3749 21.8344C11.8358 22.386 11.1483 22.7623 10.3993 22.9157C9.65042 23.069 8.87369 22.9926 8.1674 22.6959C7.4611 22.3993 6.85695 21.8959 6.43135 21.2493C6.00575 20.6026 5.77782 19.8419 5.77637 19.0632C5.77637 18.0191 6.18329 17.0177 6.90761 16.2793C7.63193 15.541 8.61432 15.1262 9.63867 15.1262L9.63135 15.1187ZM16.6553 9.45709V11.1518H27.4219L28.208 5.25378H25.2563C23.4204 5.47278 23.1226 5.53499 21.4526 6.43837C20.0781 7.18496 18.8257 7.99874 17.4878 8.88968C17.2095 9.07384 16.9312 9.26546 16.6553 9.45709Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Inspection Type:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Inspection Type')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-6 col-sm-6 col-md-4">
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
                                        <div class="car-specs" title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Mileage')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach">
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Mileage')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4">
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
                                        <div class="car-specs-heading">Transmission</div>
                                        <div class="car-specs" title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Transmission')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach">
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Transmission')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-6 col-sm-6 col-md-4">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                            viewBox="0 0 30 30" fill="none">
                                            <g clip-path="url(#clip0_27051_74530)">
                                                <path
                                                    d="M1.875 3.75C1.875 2.75544 2.27009 1.80161 2.97335 1.09835C3.67661 0.395088 4.63044 0 5.625 0L16.875 0C17.8696 0 18.8234 0.395088 19.5266 1.09835C20.2299 1.80161 20.625 2.75544 20.625 3.75V18.75C21.6196 18.75 22.5734 19.1451 23.2766 19.8484C23.9799 20.5516 24.375 21.5054 24.375 22.5V23.4375C24.375 23.6861 24.4738 23.9246 24.6496 24.1004C24.8254 24.2762 25.0639 24.375 25.3125 24.375C25.5611 24.375 25.7996 24.2762 25.9754 24.1004C26.1512 23.9246 26.25 23.6861 26.25 23.4375V15H25.3125C25.0639 15 24.8254 14.9012 24.6496 14.7254C24.4738 14.5496 24.375 14.3111 24.375 14.0625V8.20312C24.375 7.95448 24.4738 7.71603 24.6496 7.54021C24.8254 7.3644 25.0639 7.26562 25.3125 7.26562H28.1156C28.095 6.37313 28.0162 5.58938 27.7387 4.97438C27.5902 4.61678 27.3314 4.31593 27 4.11562C26.655 3.90937 26.13 3.75 25.3125 3.75C25.0639 3.75 24.8254 3.65123 24.6496 3.47541C24.4738 3.2996 24.375 3.06114 24.375 2.8125C24.375 2.56386 24.4738 2.3254 24.6496 2.14959C24.8254 1.97377 25.0639 1.875 25.3125 1.875C26.37 1.8725 27.2525 2.0825 27.96 2.505C28.6781 2.9325 29.1488 3.53813 29.4488 4.20563C30.0019 5.43375 30 6.9525 30 8.1075V14.0625C30 14.3111 29.9012 14.5496 29.7254 14.7254C29.5496 14.9012 29.3111 15 29.0625 15H28.125V23.4375C28.125 24.1834 27.8287 24.8988 27.3012 25.4262C26.7738 25.9537 26.0584 26.25 25.3125 26.25C24.5666 26.25 23.8512 25.9537 23.3238 25.4262C22.7963 24.8988 22.5 24.1834 22.5 23.4375V22.5C22.5 22.0027 22.3025 21.5258 21.9508 21.1742C21.5992 20.8225 21.1223 20.625 20.625 20.625V28.125H21.5625C21.8111 28.125 22.0496 28.2238 22.2254 28.3996C22.4012 28.5754 22.5 28.8139 22.5 29.0625C22.5 29.3111 22.4012 29.5496 22.2254 29.7254C22.0496 29.9012 21.8111 30 21.5625 30H0.9375C0.68886 30 0.450403 29.9012 0.274587 29.7254C0.0987721 29.5496 0 29.3111 0 29.0625C0 28.8139 0.0987721 28.5754 0.274587 28.3996C0.450403 28.2238 0.68886 28.125 0.9375 28.125H1.875V3.75ZM6.5625 3.75C6.31386 3.75 6.0754 3.84877 5.89959 4.02459C5.72377 4.2004 5.625 4.43886 5.625 4.6875V14.0625C5.625 14.3111 5.72377 14.5496 5.89959 14.7254C6.0754 14.9012 6.31386 15 6.5625 15H15.9375C16.1861 15 16.4246 14.9012 16.6004 14.7254C16.7762 14.5496 16.875 14.3111 16.875 14.0625V4.6875C16.875 4.43886 16.7762 4.2004 16.6004 4.02459C16.4246 3.84877 16.1861 3.75 15.9375 3.75H6.5625Z"
                                                    fill="#1BAB6E" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_27051_74530">
                                                    <rect width="30" height="30" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Fuel Type:</div>
                                        <div class="car-specs" title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Fuel Type')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach">
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Fuel Type')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30"
                                            fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M15 0C23.2837 0 30 6.71631 30 15C30 23.2837 23.2837 30 15 30C6.71631 30 0 23.2837 0 15C0 6.71631 6.71631 0 15 0ZM14.9341 15.0391C15.3638 15.0391 15.7104 15.3857 15.7104 15.8154C15.7104 16.2451 15.3638 16.5918 14.9341 16.5918C14.5044 16.5918 14.1577 16.2451 14.1577 15.8154C14.1577 15.3882 14.5068 15.0391 14.9341 15.0391ZM14.9414 13.0078C16.4893 13.0078 17.7417 14.2627 17.7417 15.8081C17.7417 17.356 16.4868 18.6084 14.9414 18.6084C13.396 18.6084 12.1411 17.3535 12.1411 15.8081C12.1411 14.2603 13.396 13.0078 14.9414 13.0078ZM3.6084 10.8813C4.69482 7.87598 6.90918 5.33936 9.6875 4.04297C13.5034 2.26318 18.1372 2.15088 22.063 5.05615C24.3774 6.76758 25.2222 8.17139 26.377 10.6592C27.251 12.8638 26.5332 13.5815 23.7231 12.3438C17.915 9.47021 12.0435 9.59961 6.11572 12.3438C3.92822 13.772 2.7002 12.5806 3.6084 10.8813ZM18.5303 26.6235C22.5879 25.3467 24.9561 22.7637 26.4087 19.4702C27.3535 16.9238 24.3921 16.0596 23.3521 17.7368C22.7295 18.9722 21.9873 20.0317 21.0205 20.8545C19.5068 22.1411 17.3145 22.3755 16.9727 24.7998C16.7944 26.0596 17.0825 27.1924 18.5303 26.6235ZM11.5381 26.6235C7.48047 25.3467 5.1123 22.7637 3.65967 19.4702C2.71484 16.9238 5.67627 16.0596 6.71631 17.7368C7.33887 18.9722 8.08105 20.0317 9.04785 20.8545C10.5615 22.1411 12.7539 22.3755 13.0957 24.7998C13.2739 26.0596 12.9858 27.1924 11.5381 26.6235Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Drive Type:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Drive Type')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="30" viewBox="0 0 25 30"
                                            fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M16.2425 -2H8.65123C8.45211 -2 8.25853 -1.96126 8.07877 -1.88379C7.89625 -1.80908 7.73032 -1.69564 7.59204 -1.56006L7.58651 -1.55452C7.451 -1.41618 7.34038 -1.25293 7.26572 -1.07308C7.19381 -0.898763 7.14957 -0.705078 7.14957 -0.500325V2.82275C7.14957 3.23226 7.31826 3.60856 7.58928 3.87972L7.59481 3.88802C7.86306 4.15641 8.23917 4.32243 8.64569 4.32243H16.237C16.6462 4.32243 17.0224 4.15365 17.2934 3.88249L17.2989 3.87695C17.5672 3.60579 17.7331 3.23226 17.7331 2.82552V-0.503092C17.7331 -0.702311 17.6944 -0.898763 17.6169 -1.07585C17.5423 -1.25846 17.4289 -1.42448 17.2878 -1.56283C17.1496 -1.70117 16.9836 -1.81185 16.8011 -1.88656C16.638 -1.96126 16.4471 -2 16.2425 -2ZM21.2508 22.5482V10.1496C21.2508 9.58789 21.1374 9.05387 20.9355 8.56413C20.7253 8.05501 20.4156 7.59847 20.0312 7.21387C19.6468 6.82926 19.1905 6.51937 18.6816 6.30908C18.1922 6.1071 17.6584 5.99365 17.097 5.99365H7.61693C7.05554 5.99365 6.5218 6.1071 6.03231 6.30908C5.52346 6.52214 5.06715 6.82926 4.68275 7.21387C4.29835 7.59847 3.98861 8.05501 3.77844 8.56413C3.57656 9.05387 3.46317 9.58789 3.46317 10.1496V22.5094C3.84204 22.8304 4.21815 23.251 4.57213 23.7795C4.89569 24.2637 5.1999 24.8392 5.47645 25.506C6.50521 24.9858 7.56992 24.6012 8.66505 24.3467C9.79337 24.0838 10.9549 23.9593 12.1523 23.9648C13.3443 23.9704 14.5666 24.1115 15.8194 24.3771C17.0389 24.6372 18.2889 25.0163 19.5638 25.5143C19.6938 24.9139 19.904 24.366 20.175 23.8901C20.4681 23.3534 20.8415 22.9023 21.2508 22.5482ZM7.04724 12.0062L7.03618 11.9896C6.94492 11.8429 6.9145 11.6714 6.95045 11.5137C6.98364 11.356 7.0749 11.2065 7.2187 11.1097L7.2353 11.0986C7.38187 11.0073 7.55333 10.9769 7.71096 11.0129C7.87412 11.0488 8.02346 11.1429 8.12025 11.2896C8.58485 11.9979 9.00797 12.7394 9.37855 13.5169C9.74912 14.2972 10.0699 15.1162 10.3326 15.9823C10.5954 16.8455 10.7972 17.7531 10.9383 18.7077C11.0766 19.6623 11.1512 20.6667 11.154 21.7292C11.154 21.909 11.0821 22.0695 10.9632 22.1857C10.847 22.3047 10.6811 22.3766 10.5069 22.3766C10.3271 22.3766 10.1667 22.3047 10.0506 22.1857C9.93165 22.0667 9.85974 21.9062 9.85974 21.7264C9.85698 20.7331 9.78784 19.7951 9.65786 18.8986C9.52788 18.0049 9.33707 17.161 9.0937 16.3558C8.85034 15.5534 8.55167 14.7925 8.20875 14.0675C7.86859 13.3454 7.47866 12.6592 7.04724 12.0062ZM16.7983 11.2868C16.8979 11.1374 17.0472 11.0405 17.2104 11.0101C17.3736 10.9741 17.545 11.0046 17.6944 11.0986L17.7027 11.1042C17.8492 11.2038 17.946 11.3504 17.9764 11.5109C18.0069 11.6742 17.982 11.8457 17.888 11.9951L17.8824 12.0007C17.451 12.6536 17.0611 13.3426 16.7182 14.0703C16.3752 14.7952 16.0766 15.5562 15.8332 16.3586C15.5898 17.1637 15.399 18.0077 15.269 18.9014C15.1391 19.7951 15.0699 20.7358 15.0644 21.7292C15.0644 21.909 14.9925 22.0695 14.8736 22.1857C14.7547 22.3047 14.5943 22.3766 14.4145 22.3766C14.2347 22.3766 14.0743 22.3047 13.9554 22.1857L13.9499 22.1802C13.8365 22.064 13.7646 21.9035 13.7646 21.7264C13.7674 20.6667 13.842 19.6623 13.9831 18.7049C14.1214 17.7503 14.326 16.8428 14.586 15.9795C14.8487 15.1134 15.1667 14.2917 15.5373 13.5142C15.9134 12.7339 16.3337 11.9951 16.7983 11.2868ZM2.58375 23.7739C2.52844 23.7546 2.47866 23.7241 2.43441 23.6937C2.3874 23.6577 2.34592 23.619 2.3072 23.5747C2.20764 23.5138 2.11361 23.4613 2.01682 23.4225C1.91726 23.3783 1.82047 23.3478 1.72368 23.3229C1.6103 23.298 1.50244 23.2869 1.39735 23.2925C1.29226 23.2952 1.19271 23.3146 1.09592 23.3478C0.990827 23.3838 0.894035 23.4364 0.797243 23.5111C0.703216 23.583 0.614721 23.6688 0.531756 23.7767C0.0726851 24.3688 -0.0406999 25.1159 0.0118444 25.9017C0.0643886 26.7013 0.291159 27.5452 0.493039 28.3145L0.501336 28.3532C0.55388 28.5552 0.606424 28.7489 0.63961 28.8817L1.14293 30.8739C1.21483 31.1672 1.27291 31.4355 1.31992 31.6541L1.32269 31.6624C1.35034 31.8091 1.3697 31.9142 1.38076 31.9806C1.38076 31.9889 1.38076 31.9917 1.37799 31.9972C1.38353 31.9945 1.39459 31.9917 1.40842 31.9917C1.49415 31.9862 1.64348 31.9751 1.87025 31.9723L2.27954 31.9668H22.8465L22.8686 31.9696H23.0207C23.2696 31.9696 23.4272 31.9779 23.5212 31.9834C23.5351 31.9834 23.5461 31.9862 23.56 31.9917V31.9806C23.571 31.9253 23.5876 31.8368 23.618 31.7122L23.6208 31.7067C23.6706 31.502 23.7342 31.2446 23.8199 30.9569L24.4228 28.937C24.81 27.6449 24.9842 26.5907 24.9953 25.7523C25.0091 24.8115 24.8266 24.1475 24.5251 23.7214C24.42 23.5775 24.3011 23.464 24.1711 23.381C24.0356 23.2952 23.8918 23.2399 23.737 23.215C23.5738 23.1901 23.3968 23.1956 23.2198 23.2316C23.0373 23.2703 22.8492 23.3368 22.6612 23.4336C22.1606 23.6909 21.6877 24.1447 21.331 24.759C21.0102 25.3096 20.7889 25.9875 20.7309 26.7733L20.7281 26.7899C20.7253 26.8175 20.7198 26.848 20.7143 26.8757V26.8784C20.706 26.9116 20.6977 26.9421 20.6839 26.9725C20.6147 27.1385 20.4847 27.2575 20.3299 27.3211C20.1778 27.3848 20.0008 27.3875 19.8349 27.3184C18.4798 26.7456 17.1579 26.3084 15.8747 26.0124C14.5943 25.7163 13.3498 25.5641 12.1468 25.5558C10.9549 25.5503 9.7989 25.6859 8.68441 25.9736C7.56715 26.2586 6.48861 26.6958 5.45156 27.2852L5.39901 27.3101C5.38242 27.3184 5.3603 27.3267 5.3437 27.3322L5.33817 27.335C5.16948 27.3903 4.99802 27.3765 4.84868 27.3045C4.69934 27.2326 4.57766 27.1025 4.51959 26.9338C4.2541 26.1701 3.95543 25.5365 3.6374 25.019C3.29724 24.4823 2.9405 24.0645 2.58375 23.7739Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Number of Seats:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Number of Seats')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30"
                                            fill="none">
                                            <path
                                                d="M17.6525 3.82755C17.6525 3.37108 18.1051 3 18.6644 3C19.2239 3 19.6764 3.37108 19.6764 3.82755V7.67639C19.6764 8.13281 19.2239 8.50389 18.6644 8.50389C18.1051 8.50389 17.6525 8.13281 17.6525 7.67639V3.82755ZM25.3 16.9479C25.0549 16.7803 24.7379 16.8293 24.5675 17.075L24.1001 17.7328C23.7844 17.5918 23.3813 17.4998 23.0392 17.4505L22.8926 16.5911C22.8371 16.3028 22.5819 16.1162 22.2889 16.1715L21.2089 16.3631C20.926 16.4198 20.7252 16.677 20.7783 16.9666L20.916 17.7517C20.5836 17.8904 20.2542 18.092 19.9736 18.3176L19.2411 17.8147C18.9962 17.6458 18.6878 17.6988 18.5185 17.9433L17.8958 18.8291C17.7268 19.0734 17.7772 19.3897 18.0248 19.5586L18.6829 20.0248C18.5439 20.3374 18.4491 20.7443 18.3999 21.0832L17.5397 21.2295C17.2481 21.2848 17.0647 21.5368 17.1179 21.8317L17.3099 22.9091C17.3667 23.19 17.6256 23.394 17.9149 23.3387L18.7019 23.2014C18.8469 23.5453 19.0453 23.8539 19.2688 24.1515L18.765 24.8723C18.5957 25.1165 18.6501 25.4241 18.8937 25.5928L19.7906 26.2229C20.0291 26.3906 20.3578 26.3199 20.5318 26.0956L20.9981 25.4291C21.3188 25.5701 21.713 25.6597 22.0602 25.7124L22.2068 26.5706C22.2599 26.8604 22.5187 27.0457 22.8104 26.9901L23.8904 26.7988C24.172 26.7421 24.3741 26.4849 24.32 26.1963L24.1833 25.4115C24.5308 25.2652 24.834 25.0686 25.1344 24.8443L25.8583 25.3471C26.1045 25.5171 26.4191 25.4668 26.5895 25.2185L27.2212 24.3241C27.3866 24.0858 27.3184 23.7596 27.0936 23.5843L26.4254 23.1284C26.5644 22.8158 26.659 22.4089 26.7084 22.0697L27.5686 21.9237C27.8576 21.8684 28.0459 21.6151 27.9902 21.3215L27.7984 20.2441C27.7416 19.9632 27.4825 19.7589 27.1935 19.8143L26.4064 19.9518C26.2548 19.6103 26.0744 19.3027 25.8393 19.0118L26.3433 18.2809C26.5126 18.0364 26.4583 17.7291 26.2144 17.5588L25.3265 16.939L25.3 16.9479ZM22.5555 19.2787C23.8299 19.2787 24.8631 20.3095 24.8631 21.5808C24.8631 22.8524 23.8299 23.8829 22.5555 23.8829C21.2811 23.8829 20.2479 22.8524 20.2479 21.5808C20.2479 20.3095 21.2811 19.2787 22.5555 19.2787ZM16.0817 25.8532H5.09551C4.5209 25.8532 3.99731 25.6178 3.61714 25.2391C3.23594 24.8583 3 24.336 3 23.7627V7.19406C3 6.04579 3.94443 5.10363 5.09551 5.10363H7.02852V7.67639C7.02852 8.39161 7.36191 9.02359 7.90005 9.46345C8.35469 9.83536 8.95942 10.066 9.6061 10.066C10.2523 10.066 10.8578 9.83536 11.3125 9.46345C11.8506 9.02359 12.184 8.39161 12.184 7.67639V5.10363H16.0868V7.67639C16.0868 8.39161 16.4202 9.02359 16.9583 9.46345C17.4129 9.83536 18.0176 10.066 18.6644 10.066C19.3105 10.066 19.9161 9.83536 20.3707 9.46345C20.9088 9.02359 21.2422 8.39161 21.2422 7.67639V5.10363H23.2601C24.4111 5.10363 25.3558 6.04579 25.3558 7.19435V14.3588C25.0635 14.2459 24.7646 14.1509 24.4607 14.0742V11.1562H3.89507V23.3163C3.89507 24.22 4.63662 24.9603 5.54302 24.9603H15.5703C15.7208 25.2689 15.8917 25.5671 16.0817 25.8532ZM12.1283 18.8573H15.2881C14.969 19.7046 14.7936 20.6223 14.7936 21.5808C14.7936 21.999 14.8274 22.4094 14.8913 22.8097H12.1283C11.9193 22.8097 11.7457 22.6382 11.7457 22.4284V19.2387C11.7457 19.0289 11.918 18.8573 12.1283 18.8573ZM18.1835 12.8603H21.8855C22.0961 12.8603 22.2681 13.0335 22.2681 13.2417V13.8444C20.5879 13.9051 19.0438 14.4988 17.801 15.4607V13.2417C17.801 13.0319 17.9732 12.8603 18.1835 12.8603ZM12.1283 12.8603H15.83C16.0405 12.8603 16.2125 13.0335 16.2125 13.2417V16.4314C16.2125 16.6396 16.0389 16.8128 15.83 16.8128H12.1283C11.9193 16.8128 11.7457 16.6411 11.7457 16.4314V13.2417C11.7457 13.0319 11.918 12.8603 12.1283 12.8603ZM6.07271 12.8603H9.77441C9.98496 12.8603 10.1569 13.0335 10.1569 13.2417V16.4314C10.1569 16.6396 9.98335 16.8128 9.77441 16.8128H6.07271C5.86372 16.8128 5.69014 16.6411 5.69014 16.4314V13.2417C5.69014 13.0319 5.8624 12.8603 6.07271 12.8603ZM6.07271 18.8573H9.77441C9.98496 18.8573 10.1569 19.0305 10.1569 19.2387V22.4284C10.1569 22.6366 9.98335 22.8097 9.77441 22.8097H6.07271C5.86372 22.8097 5.69014 22.6382 5.69014 22.4284V19.2387C5.69014 19.0289 5.8624 18.8573 6.07271 18.8573ZM8.59429 3.82755C8.59429 3.37108 9.04688 3 9.6061 3C10.1656 3 10.6182 3.37108 10.6182 3.82755V7.67639C10.6182 8.13281 10.1656 8.50389 9.6061 8.50389C9.04688 8.50389 8.59429 8.13281 8.59429 7.67639V3.82755Z"
                                                fill="#1BAB6E" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Manufacturing Year:</div>
                                        <div class="car-specs">
                                            @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Manufacturing Year')
                                            {{ $key['value'][0] ?? 'N/A' }}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>





















                            <div class="col-sm-6 col-md-4 col-xl-3">
                                <div class="car-heading-section">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 16 20"
                                            fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M7.99031 0.306152C10.1118 0.306152 12.1464 1.14891 13.6465 2.64904C15.1466 4.14916 15.9894 6.18377 15.9894 8.30526C15.9894 11.0374 14.4998 13.2736 12.9302 14.8779C12.146 15.6707 11.2903 16.3895 10.374 17.0252L9.99541 17.2829L9.81766 17.4011L9.48258 17.6144L9.18395 17.7966L8.81421 18.0117C8.56325 18.155 8.27927 18.2303 7.99031 18.2303C7.70134 18.2303 7.41736 18.155 7.1664 18.0117L6.79666 17.7966L6.33449 17.5122L6.16385 17.4011L5.79944 17.1585C4.81096 16.4897 3.89024 15.7259 3.05042 14.8779C1.48082 13.2727 -0.00878906 11.0374 -0.00878906 8.30526C-0.00878906 6.18377 0.83397 4.14916 2.33409 2.64904C3.83421 1.14891 5.86881 0.306152 7.99031 0.306152ZM7.99031 2.08373C6.34026 2.08373 4.75779 2.73921 3.59103 3.90598C2.42427 5.07274 1.76879 6.65521 1.76879 8.30526C1.76879 10.369 2.89933 12.1804 4.3205 13.6344C4.93157 14.253 5.59205 14.8208 6.29539 15.332L6.70245 15.6218C6.83399 15.7136 6.9605 15.7989 7.08196 15.8778L7.42859 16.0999L7.73345 16.2857L7.99031 16.4359L8.39471 16.1968L8.72089 15.9924C8.8945 15.8822 9.08026 15.7587 9.27816 15.6218L9.68523 15.332C10.3886 14.8208 11.049 14.253 11.6601 13.6344C13.0813 12.1813 14.2118 10.369 14.2118 8.30526C14.2118 6.65521 13.5563 5.07274 12.3896 3.90598C11.2228 2.73921 9.64036 2.08373 7.99031 2.08373ZM7.99031 4.7501C8.93319 4.7501 9.83746 5.12466 10.5042 5.79138C11.1709 6.45811 11.5455 7.36237 11.5455 8.30526C11.5455 9.24815 11.1709 10.1524 10.5042 10.8191C9.83746 11.4859 8.93319 11.8604 7.99031 11.8604C7.04742 11.8604 6.14315 11.4859 5.47643 10.8191C4.80971 10.1524 4.43515 9.24815 4.43515 8.30526C4.43515 7.36237 4.80971 6.45811 5.47643 5.79138C6.14315 5.12466 7.04742 4.7501 7.99031 4.7501ZM7.99031 6.52768C7.51886 6.52768 7.06673 6.71496 6.73337 7.04832C6.40001 7.38168 6.21273 7.83382 6.21273 8.30526C6.21273 8.7767 6.40001 9.22884 6.73337 9.5622C7.06673 9.89556 7.51886 10.0828 7.99031 10.0828C8.46175 10.0828 8.91388 9.89556 9.24724 9.5622C9.5806 9.22884 9.76788 8.7767 9.76788 8.30526C9.76788 7.83382 9.5806 7.38168 9.24724 7.04832C8.91388 6.71496 8.46175 6.52768 7.99031 6.52768Z"
                                                fill="#1bab6e" fill-opacity="0.7" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="car-specs-heading">Location:</div>
                                        <div class="car-specs">
                                            {{ $data['area'] ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-6 col-sm-6 col-md-4">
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
                                        <div class="car-specs"  title="@foreach ($item['inspection_details'] as $key)
                @if ($key['title'] === 'Engine Capacity')
                    {{ $key['value'][0] ?? 'N/A' }}
                @endif
            @endforeach">
                                            @foreach ($item['inspection_details'] as $key)
                                                @if ($key['title'] === 'Engine Capacity')
                                                    {{ $key['value'][0] ?? 'N/A' }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>










                        </div>
                    @endif
                @endforeach
            </div>

            <div class="main-title my-2">Exterior Condition</div>
            <div class="issues-container" style="position: relative">
                {{-- <div class="colour-grading" style="position:absolute;top:36%;right:56px;"><img width="85"
                        src="{{ asset('images/colour-grading.png') }}"></div> --}}
                <div class="good-to-know-section">
                    <div style="margin-top:10px">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16"
                            fill="none">
                            <path
                                d="M8.59904 5.11651C10.4357 5.13352 17.6635 5.18454 17.9356 5.18454C20.1125 5.23556 20.0955 8.02463 18.0547 8.05865C17.7996 8.05865 13.803 8.24572 12.5786 8.27973C13.4629 8.61986 13.8541 10.3035 12.0514 10.8137C12.9017 11.2559 13.1398 13.0076 11.3371 13.3137C11.9833 13.7388 12.0684 15.1674 10.3167 15.7286C8.88815 16.1878 5.52085 16.0687 3.46305 15.3375C1.91545 14.7762 2.0345 14.3511 0.622955 14.3851C0.384863 14.3851 0.265817 14.198 0.214797 13.9769C-0.00628845 12.9735 -0.108328 9.50421 0.163777 8.22871C0.231804 7.95661 0.452889 7.92259 0.537922 7.90559C0.89506 7.83756 1.2522 7.48042 1.38825 7.1743C1.93246 6.08588 3.56509 4.99746 5.36779 4.07911C6.30315 3.60292 6.93239 2.58253 7.13647 0.966905C7.27253 -0.104509 8.59904 -0.342601 9.14325 0.541741C9.51739 1.15398 9.63644 1.7322 9.63644 2.31042C9.67045 3.36483 9.36434 4.02809 8.59904 5.11651Z"
                                fill="#FFCA28" />
                            <mask id="mask0_25521_23595" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0"
                                y="0" width="20" height="16">
                                <path
                                    d="M8.59904 5.11651C10.4357 5.13352 17.6635 5.18454 17.9356 5.18454C20.1125 5.23556 20.0955 8.02463 18.0547 8.05865C17.7996 8.05865 13.803 8.24572 12.5786 8.27973C13.4629 8.61986 13.8541 10.3035 12.0514 10.8137C12.9017 11.2559 13.1398 13.0076 11.3371 13.3137C11.9833 13.7388 12.0684 15.1674 10.3167 15.7286C8.88815 16.1878 5.52085 16.0687 3.46305 15.3375C1.91545 14.7762 2.0345 14.3511 0.622955 14.3851C0.384863 14.3851 0.265817 14.198 0.214797 13.9769C-0.00628845 12.9735 -0.108328 9.50421 0.163777 8.22871C0.231804 7.95661 0.452889 7.92259 0.537922 7.90559C0.89506 7.83756 1.2522 7.48042 1.38825 7.1743C1.93246 6.08588 3.56509 4.99746 5.36779 4.07911C6.30315 3.60292 6.93239 2.58253 7.13647 0.966905C7.27253 -0.104509 8.59904 -0.342601 9.14325 0.541741C9.51739 1.15398 9.63644 1.7322 9.63644 2.31042C9.67045 3.36483 9.36434 4.02809 8.59904 5.11651Z"
                                    fill="white" />
                            </mask>
                            <g mask="url(#mask0_25521_23595)">
                                <path
                                    d="M11.0757 8.2457C11.0927 8.51781 11.5518 8.73889 11.5518 9.33412C11.5518 9.96337 11.0417 10.1334 11.0246 10.6096C11.0076 11.0688 11.3648 11.2559 11.2797 11.9191C11.1777 12.6844 10.5825 12.5994 10.5655 13.1266C10.5655 13.5858 10.8716 13.6708 10.8716 14.249C10.8716 14.7762 10.3614 15.2354 9.93622 15.4395C9.51106 15.6436 9.73214 16.0177 9.93622 16.0177C10.1403 16.0177 11.96 15.7966 12.4022 14.6232C12.9124 13.2626 14.2729 9.58922 13.8988 8.34774C12.6913 8.17768 11.943 8.07564 11.5689 8.04162C11.4498 8.02462 11.0757 7.93958 11.0757 8.2457ZM8.8308 5.04847C8.8308 5.20152 8.8478 5.30356 9.00086 5.30356C9.17093 5.30356 16.4157 5.6607 17.7763 5.69472C19.3409 5.72873 19.2558 6.98721 18.7796 7.41238C18.4565 7.70149 18.8817 8.09264 19.1538 7.85455C19.4259 7.61646 19.9021 7.27633 19.8851 6.426C19.8681 5.57567 19.1368 4.96343 18.4565 4.91241C17.8103 4.86139 8.8308 5.04847 8.8308 5.04847ZM0.00438318 8.61985C2.70843 8.61985 2.40231 6.63008 4.29004 5.4056C6.90905 3.68794 7.06211 3.51787 7.64034 1.11995C7.84441 0.286625 8.60971 0.371658 8.94984 0.762809C9.28997 1.15396 9.78316 0.541723 9.56208 0.303631C9.34099 0.0655393 8.23557 -1.00587 7.0451 0.116559C5.85464 1.23899 -0.0976562 7.9736 -0.0976562 7.9736L0.00438318 8.61985Z"
                                    fill="#FAA700" />
                            </g>
                        </svg>
                    </div>
                    <div class="good-know">
                        <h3>Good to know!</h3>
                        <p>Please note that any additional charges or fees imposed by your bank for processing
                            the bank transfer are the responsibility of the customer. These charges may vary
                            depending on your bank’s policies.</p>
                    </div>
                </div>
                @php
                    $mediaByTitle = [];

                    // Step 1: Find the matching report entry with key = 'body_eval_data'
                    $reports = $data['report'] ?? [];

                    foreach ($reports as $reportItem) {
                        if (($reportItem['key'] ?? null) === 'body_eval_data') {
                            $bodyEvalMedia = $reportItem['media'] ?? [];
                            $bodyEvalDataScore = $reportItem['inspection_details'];

                            $bodyEvalColorScoreByTitle = [];
                            if (!empty($bodyEvalDataScore) && is_array($bodyEvalDataScore)) {
                                foreach ($bodyEvalDataScore as $mediaItem1) {
                                    $title = $mediaItem1['title'] ?? '';
                                    $color = $mediaItem1['color'] ?? null;
                                    $totalScore = $mediaItem1['total_score'] ?? null;
                                    $issues = $mediaItem1['value'] ?? [];

                                    if (!empty($title) && !isset($bodyEvalColorScoreByTitle[$title])) {
                                        $bodyEvalColorScoreByTitle[$title] = [
                                            'color' => $color,
                                            'total_score' => $totalScore,
                                            'issues' => $issues,
                                        ];
                                    }
                                }
                            }
                            if (!empty($bodyEvalMedia) && is_array($bodyEvalMedia)) {
                                foreach ($bodyEvalMedia as $mediaItem) {
                                    $title = $mediaItem['title'] ?? 'Untitled';
                                    $image = $mediaItem['image'] ?? 'images/default-image.png';

                                    // Grouping images by title
                                    $existingIndex = collect($mediaByTitle)->search(function ($item) use ($title) {
                                        return $item['title'] === $title;
                                    });

                                    if ($existingIndex !== false) {
                                        $mediaByTitle[$existingIndex]['images'][] = $image;
                                    } else {
                                        $mediaByTitle[] = [
                                            'title' => $title,
                                            'images' => [$image],
                                        ];
                                    }
                                }
                            }
                            // Break after finding the right one (if only one is expected)
                            break;
                        }
                    }

                @endphp
                {{-- <div class="image-container"> --}}
                <div id="skeleton-pdf" class="skeleton-image">

                    <img src="{{ asset('images/image-129.jpg') }}" alt="Car Inspection Image"
                        class="inspection-image">


                    @php
                        $targetTitle1 = 'Rear Bumper';
                        $targetMedia1 = collect($mediaByTitle)->firstWhere('title', $targetTitle1) ?? [
                            'title' => $targetTitle1,
                            'images' => [],
                        ];
                        $metarear = $bodyEvalColorScoreByTitle[$targetTitle1] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];

                        $issuesrear = (array) ($metarear['issues'] ?? []);
                        $labelRe = '';

                        foreach ($issuesrear as $issuer) {
                            $s = mb_strtolower((string) $issuer);
                            if (strpos($s, 'p1-paint patch') !== false) {
                                $labelRe = 'P1';
                                break;
                            }
                            if (strpos($s, 'p-paint marked') !== false) {
                                $labelRe = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 50%; left: 4%;">{{ $labelRe }}
                        <div class="point" style="background-color: {{ $metarear['color'] }}"
                            onclick="toggleTooltip(this)">
                        </div>
                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia1['images']), @json($targetMedia1['title']), @json($metarear['total_score']), @json($metarear['color']))'>
                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem;background-color:{{ $metarear['color'] }}">
                                    <div style="">{{ $targetTitle1 }}</div>
                                </div>
                                {{-- <div style="padding:.5rem; display:flex;align-items:center; "> {{
                                        $meta['total_score'] ?? 'N/A' }}</div> --}}
                                <div>
                                    @if (!empty($metarear['issues']) && is_array($metarear['issues']))
                                        @foreach ($metarear['issues'] as $issue)
                                            <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0; ">

                                                <li>{{ $issue }}</li>

                                            </ul>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                    @php
                        $targetTitle8 = 'Rear Left Fender';
                        $targetMedia8 = collect($mediaByTitle)->firstWhere('title', $targetTitle8) ?? [
                            'title' => $targetTitle8,
                            'images' => [],
                        ];
                        $meta7 = $bodyEvalColorScoreByTitle[$targetTitle8] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues7 = (array) ($meta7['issues'] ?? []);
                        $label7 = '';

                        foreach ($issues7 as $issue7) {
                            $s7 = mb_strtolower((string) $issue7);
                            if (strpos($s7, 'p1-paint patch') !== false) {
                                $label7 = 'P1';
                                break;
                            }
                            if (strpos($s7, 'p-paint marked') !== false) {
                                $label7 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 21%; left: 25%;">{{ $label7 }}
                        <div class="point" style="background-color: {{ $meta7['color'] }}" data-label="a8"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia8['images']), @json($targetMedia8['title']), @json($meta7['total_score']), @json($meta7['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta7['color'] }}">
                                    <div>{{ $targetTitle8 }}</div>
                                </div>

                                @if (!empty($meta7['issues']) && is_array($meta7['issues']))
                                    @foreach ($meta7['issues'] as $issue)
                                        <ul style="padding-left: 1.5rem; margin: 0; " class="issue-li-list">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{-- <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta7['color'] }}">
                                        {{ $meta7['total_score'] ?? 'N/A' }}
                                    </div> --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle12 = 'Left Tail Light Condition And Working';
                        $targetMedia12 = collect($mediaByTitle)->firstWhere('title', $targetTitle12) ?? [
                            'title' => $targetTitle12,
                            'images' => [],
                        ];
                        $meta11 = $bodyEvalColorScoreByTitle[$targetTitle12] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues11 = (array) ($meta11['issues'] ?? []);
                        $label11 = '';

                        foreach ($issues11 as $issue11) {
                            $s11 = mb_strtolower((string) $issue11);
                            if (strpos($s11, 'p1-paint patch') !== false) {
                                $label11 = 'P1';
                                break;
                            }
                            if (strpos($s11, 'p-paint marked') !== false) {
                                $label11 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 20%; left: 13%;">{{ $label11 }}
                        <div class="point" style="background-color: {{ $meta11['color'] ?: 'white' }}"
                            data-label="a12" onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia12['images']), @json($targetMedia12['title']), @json($meta11['total_score']), @json($meta11['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta11['color'] }}">
                                    <div>{{ $targetTitle12 }}</div>
                                </div>

                                @if (!empty($meta11['issues']) && is_array($meta11['issues']))
                                    @foreach ($meta11['issues'] as $issue)
                                        <ul style="padding-left: 1.5rem; margin: 0; " class="issue-li-list">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{-- <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta11['color'] }}">
                                        {{ $meta11['total_score'] ?? 'N/A' }}
                                    </div> --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle2 = 'Front Left Door';
                        $targetMedia2 = collect($mediaByTitle)->firstWhere('title', $targetTitle2) ?? [
                            'title' => $targetTitle2,
                            'images' => [],
                        ];
                        $meta1 = $bodyEvalColorScoreByTitle[$targetTitle2] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues1 = (array) ($meta1['issues'] ?? []);
                        $label1 = '';

                        foreach ($issues1 as $issue1) {
                            $s1 = mb_strtolower((string) $issue1);
                            if (strpos($s1, 'p1-paint patch') !== false) {
                                $label1 = 'P1';
                                break;
                            }
                            if (strpos($s1, 'p-paint marked') !== false) {
                                $label1 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 15%; left: 63%;">{{ $label1 }}
                        <div class="point" style="background-color: {{ $meta1['color'] }}" data-label="A2"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia2['images']), @json($targetMedia2['title']), @json($meta1['total_score']), @json($meta1['color']))'>

                            <div class="tooltip-text">
                                {{-- <div style="padding: .5rem;">{{ $targetMedia2['title'] ?? 'N/A' }}</div> --}}
                                <div style="width: 100%; padding: .5rem; background-color: {{ $meta1['color'] }}">
                                    <div>{{ $targetMedia2['title'] ?? 'N/A' }}</div>
                                </div>

                                @if (!empty($meta1['issues']) && is_array($meta1['issues']))
                                    <ul style="padding-left: 1.5rem; margin: 0; " class="issue-li-list">
                                        @foreach ($meta1['issues'] as $issue)
                                            <li>{{ $issue }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                {{-- <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta1['color'] }}">
                                        {{ $meta1['total_score'] ?? 'N/A' }}
                                    </div> --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle10 = 'Front Left Fender';
                        $targetMedia10 = collect($mediaByTitle)->firstWhere('title', $targetTitle10) ?? [
                            'title' => $targetTitle10,
                            'images' => [],
                        ];
                        $meta9 = $bodyEvalColorScoreByTitle[$targetTitle10] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues9 = (array) ($meta9['issues'] ?? []);
                        $label9 = '';

                        foreach ($issues9 as $issue9) {
                            $s9 = mb_strtolower((string) $issue9);
                            if (strpos($s9, 'p1-paint patch') !== false) {
                                $label9 = 'P1';
                                break;
                            }
                            if (strpos($s9, 'p-paint marked') !== false) {
                                $label9 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 18%; left: 77%;">{{ $label9 }}
                        <div class="point" style="background-color: {{ $meta9['color'] }}" data-label="A10"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia10['images']), @json($targetMedia10['title']), @json($meta9['total_score']), @json($meta9['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta9['color'] }}">
                                    <div>{{ $targetTitle10 }}</div>
                                </div>

                                @if (!empty($meta9['issues']) && is_array($meta9['issues']))
                                    @foreach ($meta9['issues'] as $issue)
                                        <ul style="padding-left: 1.5rem; margin: 0; " class="issue-li-list">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{-- <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta9['color'] }}">
                                        {{ $meta9['total_score'] ?? 'N/A' }}
                                    </div> --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle9 = 'Back Left Door';
                        $targetMedia9 = collect($mediaByTitle)->firstWhere('title', $targetTitle9) ?? [
                            'title' => $targetTitle9,
                            'images' => [],
                        ];
                        $meta8 = $bodyEvalColorScoreByTitle[$targetTitle9] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues8 = (array) ($meta8['issues'] ?? []);
                        $label8 = '';

                        foreach ($issues8 as $issue8) {
                            $s8 = mb_strtolower((string) $issue8);
                            if (strpos($s8, 'p1-paint patch') !== false) {
                                $label8 = 'P1';
                                break;
                            }
                            if (strpos($s8, 'p-paint marked') !== false) {
                                $label8 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 15%; left: 43%;">{{ $label8 }}
                        <div class="point" style="background-color: {{ $meta8['color'] }}" data-label="A9"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia9['images']), @json($targetMedia9['title']), @json($meta8['total_score']), @json($meta8['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta8['color'] }}">
                                    <div>{{ $targetTitle9 }}</div>
                                </div>

                                @if (!empty($meta8['issues']) && is_array($meta8['issues']))
                                    @foreach ($meta8['issues'] as $issue)
                                        <ul style="padding-left: 1.5rem; margin: 0; " class="issue-li-list">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta8['color'] }}">
                                        {{ $meta8['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle3 = 'Roof';
                        $targetMedia3 = collect($mediaByTitle)->firstWhere('title', $targetTitle3) ?? [
                            'title' => $targetTitle3,
                            'images' => [],
                        ];
                        $meta2 = $bodyEvalColorScoreByTitle[$targetTitle3] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues2 = (array) ($meta2['issues'] ?? []);
                        $label2 = '';

                        foreach ($issues2 as $issue2) {
                            $s2 = mb_strtolower((string) $issue2);
                            if (strpos($s2, 'p1-paint patch') !== false) {
                                $label2 = 'P1';
                                break;
                            }
                            if (strpos($s2, 'p-paint marked') !== false) {
                                $label2 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 53%; left: 34%;">{{ $label2 }}
                        <div class="point" style="background-color: {{ $meta2['color'] }}" data-label="A3"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia3['images']), @json($targetMedia3['title']), @json($meta2['total_score']), @json($meta2['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta2['color'] }}">
                                    <div>{{ $targetTitle3 }}</div>
                                </div>

                                @if (!empty($meta2['issues']) && is_array($meta2['issues']))
                                    @foreach ($meta2['issues'] as $issue)
                                        <ul style="padding-left: 1.5rem; margin: 0; " class="issue-li-list">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta2['color'] }}">
                                        {{ $meta2['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle4 = 'Front Right Door';
                        $targetMedia4 = collect($mediaByTitle)->firstWhere('title', $targetTitle4) ?? [
                            'title' => $targetTitle4,
                            'images' => [],
                        ];
                        $meta3 = $bodyEvalColorScoreByTitle[$targetTitle4] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues3 = (array) ($meta3['issues'] ?? []);
                        $label3 = '';

                        foreach ($issues3 as $issue3) {
                            $s3 = mb_strtolower((string) $issue3);
                            if (strpos($s3, 'p1-paint patch') !== false) {
                                $label3 = 'P1';
                                break;
                            }
                            if (strpos($s3, 'p-paint marked') !== false) {
                                $label3 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="bottom: 15%; left: 58%;">{{ $label3 }}
                        <div class="point" style="background-color: {{ $meta3['color'] }}" data-label="A4"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia4['images']), @json($targetMedia4['title']), @json($meta3['total_score']), @json($meta3['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta3['color'] }}">
                                    <div>{{ $targetTitle4 }}</div>
                                </div>

                                @if (!empty($meta3['issues']) && is_array($meta3['issues']))
                                    @foreach ($meta3['issues'] as $issue)
                                        <ul style="padding-left: 1.5rem; margin: 0; " class="issue-li-list">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta3['color'] }}">
                                        {{ $meta3['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle18 = 'Back Right Door';
                        $targetMedia18 = collect($mediaByTitle)->firstWhere('title', $targetTitle18) ?? [
                            'title' => $targetTitle18,
                            'images' => [],
                        ];
                        $meta17 = $bodyEvalColorScoreByTitle[$targetTitle18] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues17 = (array) ($meta17['issues'] ?? []);
                        $label17 = '';

                        foreach ($issues17 as $issue17) {
                            $s17 = mb_strtolower((string) $issue17);
                            if (strpos($s17, 'p1-paint patch') !== false) {
                                $label17 = 'P1';
                                break;
                            }
                            if (strpos($s17, 'p-paint marked') !== false) {
                                $label17 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="bottom: 15%; left: 42%;">{{ $label17 }}
                        <div class="point" style="background-color: {{ $meta17['color'] }}" data-label="a18"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia18['images']), @json($targetMedia18['title']), @json($meta17['total_score']), @json($meta17['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta17['color'] }}">
                                    <div>{{ $targetTitle18 }}</div>
                                </div>

                                @if (!empty($meta17['issues']) && is_array($meta17['issues']))
                                    @foreach ($meta17['issues'] as $issue)
                                        <ul style="padding-left: 1.5rem; margin: 0; " class="issue-li-list">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta17['color'] }}">
                                        {{ $meta17['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle19 = 'Rear Right Fender';
                        $targetMedia19 = collect($mediaByTitle)->firstWhere('title', $targetTitle19) ?? [
                            'title' => $targetTitle19,
                            'images' => [],
                        ];
                        $meta18 = $bodyEvalColorScoreByTitle[$targetTitle19] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues18 = (array) ($meta18['issues'] ?? []);
                        $label18 = '';

                        foreach ($issues18 as $issue18) {
                            $s18 = mb_strtolower((string) $issue18);
                            if (strpos($s18, 'p1-paint patch') !== false) {
                                $label18 = 'P1';
                                break;
                            }
                            if (strpos($s18, 'p-paint marked') !== false) {
                                $label18 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="bottom: 22%; left: 24%;">{{ $label18 }}
                        <div class="point" style="background-color: {{ $meta18['color'] }}" data-label="a19"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia19['images']), @json($targetMedia19['title']), @json($meta18['total_score']), @json($meta18['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta18['color'] }}">
                                    <div>{{ $targetTitle19 }}</div>
                                </div>

                                @if (!empty($meta18['issues']) && is_array($meta18['issues']))
                                    @foreach ($meta18['issues'] as $issue)
                                        <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta18['color'] }}">
                                        {{ $meta18['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle5 = 'Trunk';
                        $targetMedia5 = collect($mediaByTitle)->firstWhere('title', $targetTitle5) ?? [
                            'title' => $targetTitle5,
                            'images' => [],
                        ];
                        $meta4 = $bodyEvalColorScoreByTitle[$targetTitle5] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues4 = (array) ($meta4['issues'] ?? []);
                        $label4 = '';

                        foreach ($issues4 as $issue4) {
                            $s4 = mb_strtolower((string) $issue4);
                            if (strpos($s4, 'p1-paint patch') !== false) {
                                $label4 = 'P1';
                                break;
                            }
                            if (strpos($s4, 'p-paint marked') !== false) {
                                $label4 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 34%; left: 14%;">{{ $label4 }}
                        <div class="point" style="background-color: {{ $meta4['color'] }}" data-label="A5"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia5['images']), @json($targetMedia5['title']), @json($meta4['total_score']), @json($meta4['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta4['color'] }}">
                                    <div>{{ $targetTitle5 }}</div>
                                </div>

                                @if (!empty($meta4['issues']) && is_array($meta4['issues']))
                                    @foreach ($meta4['issues'] as $issue)
                                        <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta4['color'] }}">
                                        {{ $meta4['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle6 = 'Bonnet';
                        $targetMedia6 = collect($mediaByTitle)->firstWhere('title', $targetTitle6) ?? [
                            'title' => $targetTitle6,
                            'images' => [],
                        ];
                        $meta5 = $bodyEvalColorScoreByTitle[$targetTitle6] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues5 = (array) ($meta5['issues'] ?? []);
                        $label5 = '';

                        foreach ($issues5 as $issue5) {
                            $s5 = mb_strtolower((string) $issue5);
                            if (strpos($s5, 'p1-paint patch') !== false) {
                                $label5 = 'P1';
                                break;
                            }
                            if (strpos($s5, 'p-paint marked') !== false) {
                                $label5 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 57%; right: 21%;">{{ $label5 }}
                        <div class="point" style="background-color: {{ $meta5['color'] }}" data-label="A6"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia6['images']), @json($targetMedia6['title']), @json($meta5['total_score']), @json($meta5['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta5['color'] }}">
                                    <div>{{ $targetTitle6 }}</div>
                                </div>

                                @if (!empty($meta5['issues']) && is_array($meta5['issues']))
                                    @foreach ($meta5['issues'] as $issue)
                                        <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta5['color'] }}">
                                        {{ $meta5['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>


                    @php
                        $targetTitle7 = 'Front Right Fender';
                        $targetMedia7 = collect($mediaByTitle)->firstWhere('title', $targetTitle7) ?? [
                            'title' => $targetTitle7,
                            'images' => [],
                        ];
                        $meta6 = $bodyEvalColorScoreByTitle[$targetTitle7] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues6 = (array) ($meta6['issues'] ?? []);
                        $label6 = '';

                        foreach ($issues6 as $issue6) {
                            $s6 = mb_strtolower((string) $issue6);
                            if (strpos($s6, 'p1-paint patch') !== false) {
                                $label6 = 'P1';
                                break;
                            }
                            if (strpos($s6, 'p-paint marked') !== false) {
                                $label6 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="bottom: 21%; right: 22%;">{{ $label6 }}
                        <div class="point" style="background-color: {{ $meta6['color'] }}" data-label="A7"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia7['images']), @json($targetMedia7['title']), @json($meta6['total_score']), @json($meta6['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta6['color'] }}">
                                    <div>{{ $targetTitle7 }}</div>
                                </div>

                                @if (!empty($meta6['issues']) && is_array($meta6['issues']))
                                    @foreach ($meta6['issues'] as $issue)
                                        <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta6['color'] }}">
                                        {{ $meta6['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle11 = 'Front Bumper';
                        $targetMedia11 = collect($mediaByTitle)->firstWhere('title', $targetTitle11) ?? [
                            'title' => $targetTitle11,
                            'images' => [],
                        ];
                        $meta10 = $bodyEvalColorScoreByTitle[$targetTitle11] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues10 = (array) ($meta10['issues'] ?? []);
                        $label10 = '';

                        foreach ($issues10 as $issue10) {
                            $s10 = mb_strtolower((string) $issue10);
                            if (strpos($s10, 'p1-paint patch') !== false) {
                                $label10 = 'P1';
                                break;
                            }
                            if (strpos($s10, 'p-paint marked') !== false) {
                                $label10 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="bottom: 55%; right: 5%;">{{ $label10 }}
                        <div class="point" style="background-color: {{ $meta10['color'] }}" data-label="A11"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia11['images']), @json($targetMedia11['title']), @json($meta10['total_score']), @json($meta10['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta10['color'] }}">
                                    <div>{{ $targetTitle11 }}</div>
                                </div>

                                @if (!empty($meta10['issues']) && is_array($meta10['issues']))
                                    @foreach ($meta10['issues'] as $issue)
                                        <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta10['color'] }}">
                                        {{ $meta10['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle13 = 'Left Head Light Condition And Working';
                        $targetMedia13 = collect($mediaByTitle)->firstWhere('title', $targetTitle13) ?? [
                            'title' => $targetTitle13,
                            'images' => [],
                        ];
                        $meta12 = $bodyEvalColorScoreByTitle[$targetTitle13] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues12 = (array) ($meta12['issues'] ?? []);
                        $label12 = '';

                        foreach ($issues12 as $issue12) {
                            $s12 = mb_strtolower((string) $issue12);
                            if (strpos($s12, 'p1-paint patch') !== false) {
                                $label12 = 'P1';
                                break;
                            }
                            if (strpos($s12, 'p-paint marked') !== false) {
                                $label12 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 16%; right: 11%;">{{ $label12 }}
                        <div class="point" style="background-color: {{ $meta12['color'] ?: 'white' }}"
                            data-label="a13" onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia13['images']), @json($targetMedia13['title']), @json($meta12['total_score']), @json($meta12['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta12['color'] }}">
                                    <div>{{ $targetTitle13 }}</div>
                                </div>

                                @if (!empty($meta12['issues']) && is_array($meta12['issues']))
                                    @foreach ($meta12['issues'] as $issue)
                                        <ul class='issue-li-list' style="padding-left: 1.5rem; margin: 0;">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta12['color'] }}">
                                        {{ $meta12['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle14 = 'Rear Windscreen';
                        $targetMedia14 = collect($mediaByTitle)->firstWhere('title', $targetTitle14) ?? [
                            'title' => $targetTitle14,
                            'images' => [],
                        ];
                        $meta13 = $bodyEvalColorScoreByTitle[$targetTitle14] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues13 = (array) ($meta13['issues'] ?? []);
                        $label13 = '';

                        foreach ($issues13 as $issue13) {
                            $s13 = mb_strtolower((string) $issue13);
                            if (strpos($s13, 'p1-paint patch') !== false) {
                                $label13 = 'P1';
                                break;
                            }
                            if (strpos($s13, 'p-paint marked') !== false) {
                                $label13 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 45%; left: 26%;">{{ $label13 }}
                        <div class="point" style="background-color: {{ $meta13['color'] }}" data-label="a14"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia14['images']), @json($targetMedia14['title']), @json($meta13['total_score']), @json($meta13['color']))'>

                            <div class="tooltip-text">
                                <div style="width:100%; padding: .5rem; background-color:{{ $meta13['color'] }}">
                                    <div>{{ $targetTitle14 }}</div>
                                </div>

                                @if (!empty($meta13['issues']) && is_array($meta13['issues']))
                                    @foreach ($meta13['issues'] as $issue)
                                        <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                            <li>{{ $issue }}</li>
                                        </ul>
                                    @endforeach
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta13['color'] }}">
                                        {{ $meta13['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle15 = 'Front Windscreen';
                        $targetMedia15 = collect($mediaByTitle)->firstWhere('title', $targetTitle15) ?? [
                            'title' => $targetTitle15,
                            'images' => [],
                        ];
                        $meta14 = $bodyEvalColorScoreByTitle[$targetTitle15] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues14 = (array) ($meta14['issues'] ?? []);
                        $label14 = '';

                        foreach ($issues14 as $issue14) {
                            $s14 = mb_strtolower((string) $issue14);
                            if (strpos($s14, 'p1-paint patch') !== false) {
                                $label14 = 'P1';
                                break;
                            }
                            if (strpos($s14, 'p-paint marked') !== false) {
                                $label14 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 45%; left: 63%;">{{ $label14 }}
                        <div class="point" style="background-color: {{ $meta14['color'] }}" data-label="a15"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia15['images']), @json($targetMedia15['title']), @json($meta14['total_score']), @json($meta14['color']))'>

                            <div class="tooltip-text">
                                <div style="width: 100%; padding: .5rem; background-color: {{ $meta14['color'] }}">
                                    <div>{{ $targetMedia15['title'] ?? 'N/A' }}</div>
                                </div>


                                @if (!empty($meta14['issues']) && is_array($meta14['issues']))
                                    <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                        @foreach ($meta14['issues'] as $issue)
                                            <li>{{ $issue }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta14['color'] }}">
                                        {{ $meta14['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle16 = 'Right Tail Light Condition And Working';
                        $targetMedia16 = collect($mediaByTitle)->firstWhere('title', $targetTitle16) ?? [
                            'title' => $targetTitle16,
                            'images' => [],
                        ];
                        $meta15 = $bodyEvalColorScoreByTitle[$targetTitle16] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues15 = (array) ($meta15['issues'] ?? []);
                        $label15 = '';

                        foreach ($issues15 as $issue15) {
                            $s15 = mb_strtolower((string) $issue15);
                            if (strpos($s15, 'p1-paint patch') !== false) {
                                $label15 = 'P1';
                                break;
                            }
                            if (strpos($s15, 'p-paint marked') !== false) {
                                $label15 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="bottom: 23%; left: 14%;">{{ $label15 }}
                        <div class="point" style="background-color: {{ $meta15['color'] ?: 'white' }}"
                            data-label="a16" onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia16['images']), @json($targetMedia16['title']), @json($meta15['total_score']), @json($meta15['color']))'>

                            <div class="tooltip-text">
                                <div
                                    style="width: 100%; padding: .5rem; background-color: {{ $meta15['color'] ?: '#999' }}">
                                    <div>{{ $targetMedia16['title'] ?? 'N/A' }}</div>
                                </div>

                                @if (!empty($meta15['issues']) && is_array($meta15['issues']))
                                    <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                        @foreach ($meta15['issues'] as $issue)
                                            <li>{{ $issue }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta15['color'] }}">
                                        {{ $meta15['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle17 = 'Right Head Light Condition And Working';
                        $targetMedia17 = collect($mediaByTitle)->firstWhere('title', $targetTitle17) ?? [
                            'title' => $targetTitle17,
                            'images' => [],
                        ];
                        $meta16 = $bodyEvalColorScoreByTitle[$targetTitle17] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues16 = (array) ($meta16['issues'] ?? []);
                        $label16 = '';

                        foreach ($issues16 as $issue16) {
                            $s16 = mb_strtolower((string) $issue16);
                            if (strpos($s16, 'p1-paint patch') !== false) {
                                $label16 = 'P1';
                                break;
                            }
                            if (strpos($s16, 'p-paint marked') !== false) {
                                $label16 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="bottom: 19%; right: 10%;">{{ $label16 }}
                        <div class="point" style="background-color: {{ $meta16['color'] ?: 'white' }}"
                            data-label="a17" onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia17['images']), @json($targetMedia17['title']), @json($meta16['total_score']), @json($meta16['color']))'>

                            <div class="tooltip-text">
                                <div style="width: 100%; padding: .5rem; background-color: {{ $meta16['color'] }}">
                                    <div>{{ $targetMedia17['title'] ?? 'N/A' }}</div>
                                </div>

                                @if (!empty($meta16['issues']) && is_array($meta16['issues']))
                                    <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                        @foreach ($meta16['issues'] as $issue)
                                            <li>{{ $issue }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta16['color'] }}">
                                        {{ $meta16['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle20 = 'Left Foot Panel';
                        $targetMedia20 = collect($mediaByTitle)->firstWhere('title', $targetTitle20) ?? [
                            'title' => $targetTitle20,
                            'images' => [],
                        ];
                        $meta19 = $bodyEvalColorScoreByTitle[$targetTitle20] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues19 = (array) ($meta19['issues'] ?? []);
                        $label19 = '';

                        foreach ($issues19 as $issue19) {
                            $s19 = mb_strtolower((string) $issue19);
                            if (strpos($s19, 'p1-paint patch') !== false) {
                                $label19 = 'P1';
                                break;
                            }
                            if (strpos($s19, 'p-paint marked') !== false) {
                                $label19 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="top: 1%; left: 50%;">{{ $label19 }}
                        <div class="point" style="background-color: {{ $meta19['color'] }}" data-label="a20"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia20['images']), @json($targetMedia20['title']), @json($meta19['total_score']), @json($meta19['color']))'>

                            <div class="tooltip-text">
                                <div
                                    style="width: 100%; padding: .5rem; background-color: {{ $meta19['color'] ?: '#999' }}">
                                    <div>{{ $targetMedia20['title'] ?? 'N/A' }}</div>
                                </div>

                                @if (!empty($meta19['issues']) && is_array($meta19['issues']))
                                    <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                        @foreach ($meta19['issues'] as $issue)
                                            <li>{{ $issue }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                {{--
                                    <div
                                        style="padding: .5rem; display: flex; align-items: center; background-color: {{ $meta19['color'] }}">
                                        {{ $meta19['total_score'] ?? 'N/A' }}
                                    </div>
                                    --}}
                            </div>
                        </div>
                    </div>



                    @php
                        $targetTitle21 = 'Right Foot Panel';
                        $targetMedia21 = collect($mediaByTitle)->firstWhere('title', $targetTitle21) ?? [
                            'title' => $targetTitle21,
                            'images' => [],
                        ];
                        $meta20 = $bodyEvalColorScoreByTitle[$targetTitle21] ?? [
                            'color' => '',
                            'total_score' => '',
                            'issues' => [],
                        ];
                    @endphp
                    @php
                        $issues20 = (array) ($meta20['issues'] ?? []);
                        $label20 = '';

                        foreach ($issues20 as $issue20) {
                            $s20 = mb_strtolower((string) $issue20);
                            if (strpos($s20, 'p1-paint patch') !== false) {
                                $label20 = 'P1';
                                break;
                            }
                            if (strpos($s20, 'p-paint marked') !== false) {
                                $label20 = 'P'; /* keep looking in case p1 exists later? */
                            }
                        }
                    @endphp
                    <div class="point-wrapper" style="bottom: 4%; left: 50%;">{{ $label20 }}
                        <div class="point" style="background-color: {{ $meta20['color'] }}" data-label="a21"
                            onclick="toggleTooltip(this)">
                        </div>

                        <div class="tooltip-box"
                            onclick='openMultiImageModal(@json($targetMedia21['images']), @json($targetMedia21['title']), @json($meta20['total_score']), @json($meta20['color']))'>

                            <div class="tooltip-text">
                                <div
                                    style="width: 100%; padding: .5rem; background-color: {{ $meta20['color'] ?: '#999' }}">
                                    <div>{{ $targetMedia21['title'] ?? 'N/A' }}</div>
                                </div>

                                @if (!empty($meta20['issues']) && is_array($meta20['issues']))
                                    <ul class="issue-li-list" style="padding-left: 1.5rem; margin: 0;">
                                        @foreach ($meta20['issues'] as $issue)
                                            <li>{{ $issue }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row p-2 p-md-4 mt-4 mb-2 border rounded bg-light mx-auto col-8 col-sm-6 col-md-8">
                    @foreach ($conditions as $code => $desc)
                        <div class="col-12 col-md-6 mb-2">
                            <strong>{{ $code }}</strong> - {{ $desc }}
                        </div>
                    @endforeach
                </div>

            </div>

            @php
                $documentData = [];
                $documentScore = 0;
                $documentColor = '';
                $documentShow = false;
                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'document_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $documentColor = $reportItem['section_color'];
                        $documentData = $reportItem['inspection_details'];
                        $documentScore = $reportItem['section_percentage'] ?? 0;
                        foreach ($documentData as $det) {
                            if (
                                $det['title'] == 'Documents Checked' &&
                                is_array($det['value']) &&
                                in_array('yes', array_map('strtolower', $det['value']))
                            ) {
                                $documentShow = true;
                            }
                        }
                        break;
                    }
                }

            @endphp
            @if ($documentShow)
                <section class="mechanical-section">
                    <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $documentColor }};"
                        onclick="toggleAccordion(this)">
                        <h3>Documents</h3>
                        <span class="icon" style="color:{{ $documentColor }}">&#11208;</span>
                    </div>
                    <table class="mechanical-table">
                        <thead>
                            <tr>
                                <th>Field</th>
                                <th>Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($documentData))
                                @foreach ($documentData as $item)
                                    <tr>
                                        <td>{{ $item['title'] ?? '--' }}</td>
                                        <td>
                                            @php
                                                $value = $item['value'] ?? '--';
                                            @endphp

                                            @if (is_array($value))
                                                <ul style="padding-left: 1rem; margin: 0;">
                                                    @foreach ($value as $val)
                                                        <li>{{ $val }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3">No Data Available</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </section>
            @endif
            {{-- Document Data now iterated --}}

            @php
                $exteriorData = [];
                $exteriorScore = 0;
                $exteriorMedia = [];
                $exteriorColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'exterior_body_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $exteriorData = $reportItem['inspection_details'];
                        $exteriorScore = $reportItem['section_percentage'] ?? 0;
                        $exteriorColor = $reportItem['section_color'];
                        $exteriorMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                // Group media by title for quick access
                $mediaGroupedByTitle = [];
                foreach ($exteriorMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $mediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp

            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $exteriorColor }};"
                    onclick="toggleAccordion(this)">

                    <h3>Exterior</h3>

                    <span class="score" style="background-color: {{ $exteriorColor }};color:white">
                        {{ $exteriorScore }}%
                    </span>
                    <span class="icon" style="color:{{ $exteriorColor }}">&#11208;</span>

                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th class='image-table-head'>Image</th>
                            <th>Value</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($exteriorData))
                            @foreach ($exteriorData as $item)
                                <tr>
                                    <td>{{ $item['title'] ?? '--' }}</td>
                                    <td class="image-table-section">
                                        @php
                                            $images = $mediaGroupedByTitle[$item['title']] ?? [];
                                        @endphp

                                        @if (!empty($images))
                                            <button class="imgModalbtn no-print"
                                                onclick='openCustomImageModal(@json(array_column($images, 'image')))'>
                                                View Images
                                            </button>
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul style="padding-left: 1rem; margin: 0;list-style-type:none;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? '' }};min-width:5rem;max-width:fit-content;padding:5px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </section>
            {{-- Exterior now iterated --}}
            @php
                $interiorData = [];
                $interiorScore = 0;
                $interiorMedia = [];
                $interiorColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'interior_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $interiorData = $reportItem['inspection_details'];
                        $interiorScore = $reportItem['section_percentage'] ?? 0;
                        $interiorColor = $reportItem['section_color'];
                        $interiorMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                // Group interior media by title
                $interiorMediaGroupedByTitle = [];
                foreach ($interiorMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $interiorMediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp
            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $interiorColor }}"
                    onclick="toggleAccordion(this)">

                    <h3>Interior</h3>

                    <span class="score"
                        style="background-color:{{ $interiorColor }};color:white;">{{ $interiorScore }}%</span>
                    <span class="icon" style="color:{{ $interiorColor }}">&#11208;</span>

                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th class='image-table-head'>Image</th>
                            <th>Value</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($interiorData))
                            @foreach ($interiorData as $item)
                                <tr>
                                    <td>{{ $item['title'] ?? '--' }}</td>
                                    <td class="image-table-section">
                                        @php
                                            $images = $interiorMediaGroupedByTitle[$item['title']] ?? [];
                                        @endphp
                                        @if (!empty($images))
                                            <button class="imgModalbtn no-print"
                                                onclick='openCustomImageModal(@json(array_column($images, 'image')))'>
                                                View Images
                                            </button>
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul style="padding-left: 0; margin: 0;list-style-type:none;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </section>

            @php
                $bodyEvalData = [];
                $bodyEvalScore = 0;
                $bodyEvalMedia = [];
                $bodyEvalColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'body_eval_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $bodyEvalData = $reportItem['inspection_details'];
                        $bodyEvalScore = $reportItem['section_percentage'] ?? 0;
                        $bodyEvalColor = $reportItem['section_color'];
                        $bodyEvalMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                // Group media by title
                $bodyEvalMediaGroupedByTitle = [];
                foreach ($bodyEvalMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $bodyEvalMediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp
            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $bodyEvalColor }}"
                    onclick="toggleAccordion(this)">

                    <h3>Body Eval</h3>

                    <span class="score"
                        style="background-color: {{ $bodyEvalColor }};color:white;">{{ $bodyEvalScore }}%</span>
                    <span class="icon" style="color:{{ $bodyEvalColor }}">&#11208;</span>

                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th class='image-table-head'>Image</th>
                            <th>Value</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($bodyEvalData))
                            @foreach ($bodyEvalData as $item)
                                <tr>
                                    <td>{{ $item['title'] ?? '--' }}</td>
                                    <td class="image-table-section">
                                        @php
                                            $images = $bodyEvalMediaGroupedByTitle[$item['title']] ?? [];
                                        @endphp
                                        @if (!empty($images))
                                            <button class="imgModalbtn no-print"
                                                onclick='openCustomImageModal(@json(array_column($images, 'image')))'>
                                                View Images
                                            </button>
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul
                                                style="padding-left: 0; margin: 0;list-style-type:none;display:flex;flex-wrap:wrap;gap:1rem;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </section>

            @php
                $mechanicalData = [];
                $mechanicalScore = 0;
                $mechanicalMedia = [];
                $mechanicalColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'mechanical_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $mechanicalData = $reportItem['inspection_details'];
                        $mechanicalScore = $reportItem['section_percentage'] ?? 0;
                        $mechanicalColor = $reportItem['section_color'] ?? '#ccc';
                        $mechanicalMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                $mechanicalMediaGroupedByTitle = [];
                foreach ($mechanicalMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $mechanicalMediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp
            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $mechanicalColor }};"
                    onclick="toggleAccordion(this)">
                    <h3>Mechanical</h3>

                    <span class="score"
                        style="background-color: {{ $mechanicalColor }}; color:white;">{{ $mechanicalScore }}%</span>
                    <span class="icon" style="color: {{ $mechanicalColor }};">&#11208;</span>
                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th class='image-table-head'>Image</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($mechanicalData))
                            @foreach ($mechanicalData as $item)
                                <tr>
                                    <td>{{ $item['title'] ?? '--' }}</td>
                                    <td class="image-table-section">
                                        @php
                                            $images = $mechanicalMediaGroupedByTitle[$item['title']] ?? [];
                                        @endphp
                                        @if (!empty($images))
                                            <button class="imgModalbtn no-print"
                                                onclick='openCustomImageModal(@json(array_column($images, 'image')))'>
                                                View Images
                                            </button>
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul style="padding-left: 0; margin: 0;list-style-type:none;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

            </section>

            @php
                $electricalElectronicsData = [];
                $electricalElectronicsScore = 0;
                $electricalElectronicsMedia = [];
                $electricalElectronicsColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'electrical_electronics_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $electricalElectronicsData = $reportItem['inspection_details'];
                        $electricalElectronicsScore = $reportItem['section_percentage'] ?? 0;
                        $electricalElectronicsColor = $reportItem['section_color'] ?? '#ccc';
                        $electricalElectronicsMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                $electricalElectronicsMediaGroupedByTitle = [];
                foreach ($electricalElectronicsMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $electricalElectronicsMediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp
            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $electricalElectronicsColor }};"
                    onclick="toggleAccordion(this)">


                    <h3>Electrical</h3>

                    <span class="score" style="background-color: {{ $electricalElectronicsColor }}; color: white;">
                        {{ $electricalElectronicsScore }}%
                    </span>
                    {{-- <span class="icon" style="color:{{ $electricalElectronicsColor }}">&#11208;</span> --}}

                    <span class="icon" style="color:{{ $electricalElectronicsColor }}">&#11208;</span>

                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th class='image-table-head'>Image</th>
                            <th>Value</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($electricalElectronicsData))
                            @foreach ($electricalElectronicsData as $item)
                                <tr>
                                    <td>{{ $item['title'] }}</td>
                                    <td class="image-table-section">
                                        @php
                                            $images = $electricalElectronicsMediaGroupedByTitle[$item['title']] ?? [];
                                        @endphp
                                        @if (!empty($images))
                                            <button class="imgModalbtn no-print"
                                                onclick='openCustomImageModal(@json(array_column($images, 'image')))'>
                                                View Images
                                            </button>
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul style="padding-left: 0; margin: 0;list-style-type:none;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </section>
            {{-- electronics now iterated --}}

            <!-- electrical done -->
            @php
                $accessoriesData = [];
                $accessoriesScore = 0;
                $accessoriesMedia = [];
                $accessoriesColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'accessories_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $accessoriesData = $reportItem['inspection_details'];
                        $accessoriesScore = $reportItem['section_percentage'] ?? 0;
                        $accessoriesColor = $reportItem['section_color'] ?? '';
                        $accessoriesMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                $accessoriesMediaGroupedByTitle = [];
                foreach ($accessoriesMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $accessoriesMediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp

            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $accessoriesColor }};"
                    onclick="toggleAccordion(this)">

                    <h3>Accessories</h3>
                    <span class="score" style="background-color: {{ $accessoriesColor }}; color: white;">
                        {{ $accessoriesScore }}%
                    </span>
                    <span class="icon" style="color: {{ $accessoriesColor }};">&#11208;</span>
                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($accessoriesData))
                            @foreach ($accessoriesData as $item)
                                <tr>
                                    <td>{{ $item['title'] ?? '--' }}</td>

                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul style="padding-left: 0; margin: 0;list-style-type:none;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif
                    </tbody>

                </table>

            </section>
            {{-- accessories now iterated --}}

            <!-- accessories done -->
            @php
                $suspensionSteeringData = [];
                $suspensionSteeringScore = 0;
                $suspensionSteeringMedia = [];
                $suspensionSteeringColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'suspension_steering_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $suspensionSteeringData = $reportItem['inspection_details'];
                        $suspensionSteeringScore = $reportItem['section_percentage'] ?? 0;
                        $suspensionSteeringColor = $reportItem['section_color'] ?? '';
                        $suspensionSteeringMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                $suspensionSteeringMediaGroupedByTitle = [];
                foreach ($suspensionSteeringMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $suspensionSteeringMediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp

            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $suspensionSteeringColor }};"
                    onclick="toggleAccordion(this)">

                    <h3>Suspension</h3>
                    <span class="score" style="background-color: {{ $suspensionSteeringColor }}; color: white;">
                        {{ $suspensionSteeringScore }}%
                    </span>
                    <span class="icon" style="color: {{ $suspensionSteeringColor }};">&#11208;</span>
                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th class='image-table-head'>Image</th>
                            <th>Value</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($suspensionSteeringData))
                            @foreach ($suspensionSteeringData as $item)
                                <tr>
                                    <td>{{ $item['title'] }}</td>
                                    <td class="image-table-section">
                                        @php
                                            $images = $suspensionSteeringMediaGroupedByTitle[$item['title']] ?? [];
                                        @endphp
                                        @if (!empty($images))
                                            <button class="imgModalbtn no-print"
                                                onclick='openCustomImageModal(@json(array_column($images, 'image')))'>
                                                View Images
                                            </button>
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul style="padding-left: 0; margin: 0;list-style-type:none;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </section>


            {{-- Brakes Section Start --}}
            @php
                $brakesData = [];
                $brakesScore = 0;
                $brakesMedia = [];
                $brakesColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'new_breakes_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $brakesData = $reportItem['inspection_details'];
                        $brakesScore = $reportItem['section_percentage'] ?? 0;
                        $brakesColor = $reportItem['section_color'] ?? '';
                        $brakesMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                $brakesMediaGroupedByTitle = [];
                foreach ($brakesMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $brakesMediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp

            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $brakesColor }};"
                    onclick="toggleAccordion(this)">

                    <h3>Brakes</h3>
                    <span class="score" style="background-color: {{ $brakesColor }}; color: white;">
                        {{ $brakesScore }}%
                    </span>
                    <span class="icon" style="color: {{ $brakesColor }};">&#11208;</span>
                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th class='image-table-head'>Image</th>
                            <th>Value</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($brakesData))
                            @foreach ($brakesData as $item)
                                <tr>
                                    <td>{{ $item['title'] }}</td>
                                    <td class="image-table-section">
                                        @php
                                            $images = $brakesMediaGroupedByTitle[$item['title']] ?? [];
                                        @endphp
                                        @if (!empty($images))
                                            <button class="imgModalbtn no-print"
                                                onclick='openCustomImageModal(@json(array_column($images, 'image')))'>
                                                View Images
                                            </button>
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul style="padding-left: 0; margin: 0;list-style-type:none;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </section>

            {{-- Brakes section ending --}}


            @php
                $newTyresData = [];
                $newTyresScore = 0;
                $newTyresMedia = [];
                $newTyresColor = '';

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'new_tyres_data' &&
                        !empty($reportItem['inspection_details'])
                    ) {
                        $newTyresData = $reportItem['inspection_details'];
                        $newTyresScore = $reportItem['section_percentage'] ?? 0;
                        $newTyresColor = $reportItem['section_color'] ?? '';
                        $newTyresMedia = $reportItem['media'] ?? [];
                        break;
                    }
                }

                $newTyresMediaGroupedByTitle = [];
                foreach ($newTyresMedia as $mediaItem) {
                    $title = $mediaItem['title'] ?? '';
                    if (!empty($title)) {
                        $newTyresMediaGroupedByTitle[$title][] = $mediaItem;
                    }
                }
            @endphp

            <section class="mechanical-section">
                <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $newTyresColor }};"
                    onclick="toggleAccordion(this)">

                    <h3>Tyres</h3>
                    <span class="score" style="background-color: {{ $newTyresColor }}; color: white;">
                        {{ $newTyresScore }}%
                    </span>
                    <span class="icon" style="color: {{ $newTyresColor }};">&#11208;</span>
                </div>
                <table class="mechanical-table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th class='image-table-head'>Image</th>
                            <th>Value</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($newTyresData))
                            @foreach ($newTyresData as $item)
                                <tr>
                                    <td>{{ $item['title'] ?? '--' }}</td>
                                    <td class="image-table-section">
                                        @php
                                            $images = $newTyresMediaGroupedByTitle[$item['title']] ?? [];
                                        @endphp
                                        @if (!empty($images))
                                            <button class="imgModalbtn no-print"
                                                onclick='openCustomImageModal(@json(array_column($images, 'image')))'>
                                                View Images
                                            </button>
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $value = $item['value'] ?? '--';
                                        @endphp
                                        @if (is_array($value))
                                            <ul style="padding-left: 0; margin: 0;list-style-type:none;">
                                                @foreach ($value as $val)
                                                    <li
                                                        style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                        {{ $val }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>No Data Available</td>
                            </tr>
                        @endif

                    </tbody>
                </table>

            </section>
            {{-- tyres now iterated --}}

            <!-- tyres done -->
            @php
                $testDriveConditions = [];
                $testDriveScore = 0;
                $testDriveColor = '';
                $showTestDriveSection = false;

                foreach ($data['report'] as $reportItem) {
                    if (
                        isset($reportItem['key']) &&
                        $reportItem['key'] === 'test_drive' &&
                        !empty($reportItem['inspection_details']) &&
                        is_array($reportItem['inspection_details'])
                    ) {
                        foreach ($reportItem['inspection_details'] as $detail) {
                            if (
                                isset($detail['title'], $detail['value']) &&
                                strtolower($detail['title']) === 'test drive' &&
                                is_array($detail['value']) &&
                                in_array('yes', array_map('strtolower', $detail['value']))
                            ) {
                                $testDriveConditions = $reportItem['inspection_details'];
                                $testDriveScore = $reportItem['section_percentage'] ?? 0;
                                $testDriveColor = $reportItem['section_color'] ?? '';
                                $showTestDriveSection = true;
                                break 2; // Break both loops
                            }
                        }
                    }
                }
            @endphp
            @if ($showTestDriveSection)
                <section class="mechanical-section">
                    <div class="mechanical-header" style="box-shadow: 0 0 5px {{ $testDriveColor }};"
                        onclick="toggleAccordion(this)">
                        <h3>Test Drive</h3>
                        <span class="icon" style="color: {{ $testDriveColor }};">&#11208;</span>
                    </div>
                    <table class="mechanical-table">
                        <thead>
                            <tr>
                                <th>Field</th>
                                <th>Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($testDriveConditions))
                                @foreach ($testDriveConditions as $item)
                                    <tr>
                                        <td>{{ ucfirst(str_replace('_', ' ', $item['title'])) }}</td>
                                        {{-- <td>{{ $item['title'] ?? '--' }}</td> --}}
                                        <td>
                                            @php
                                                $value = $item['value'] ?? '--';
                                            @endphp
                                            @if (is_array($value))
                                                <ul style="padding-left: 0; margin: 0;list-style-type:none;">
                                                    @foreach ($value as $val)
                                                        <li
                                                            style="background-color:{{ $item['color'] ?? 'transparent' }};min-width:5rem;max-width:fit-content;padding:5px 10px;border-radius:999px;text-align:center;">
                                                            {{ $val }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3">No Data Available</td>
                                </tr>
                            @endif
                        </tbody>

                    </table>

                </section>
            @endif
            <div class="additional-comment-container">
                <div class="row multiple-car-section">
                    <div class="main-title" style='font-size:30px;'>Images
                        @foreach ($data['report'] as $item)
                            @if ($item['key'] === 'vehicle_details' && !empty($item['inspection_details']) && is_array($item['inspection_details']))
                                <span>
                                    @foreach ($item['inspection_details'] as $key)
                                        @if ($key['title'] === 'Make')
                                            {{ $key['value'][0] ?? '-' }}
                                        @endif
                                    @endforeach
                                    @foreach ($item['inspection_details'] as $key)
                                        @if ($key['title'] === 'Model')
                                            {{ $key['value'][0] ?? '-' }}
                                        @endif
                                    @endforeach -
                                    @foreach ($item['inspection_details'] as $key)
                                        @if ($key['title'] === 'Model Year')
                                            {{ $key['value'][0] ?? '-' }}
                                        @endif
                                    @endforeach
                                </span>
                            @endif
                        @endforeach
                    </div>

                    <?php
$reports = $data['report'] ?? [];

foreach ($reports as $report) {
    if (isset($report['key']) && $report['key'] === 'photos_data') {
        $images = $report['media'] ?? [];

         if (count($images) > 0 && !empty($images[0]['image'])) {
            ?>
                    <div class="row mb-4 photos-container " style="row-gap:1rem;height: 583px">
                        <div class="col-lg-8 col-sm-12 main-multi" style="height: 100%;position:relative;">
                            <img data-bs-toggle="modal" data-bs-target="#images-multiple-modal"
                                onclick="goToSlideMultiple(0)" style="height:100%;object-fit:cover;"
                                src="<?php echo htmlspecialchars($images[0]['large_path']); ?>" class="img-fluid w-100" alt="Main Car Image">
                            <div
                                style="position: absolute;background-color:black;background-color: rgba(0, 0, 0, 0.7);bottom:0px;left:0px;right:0px;width:97%;margin:auto;">
                                <?php if (!empty($images[0]['title'])): ?>
                                <p class="car-photos-title fw-semibold text-center mb-0 p-2" style="color:white;">
                                    <?php echo htmlspecialchars($images[0]['title']); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div
                            class="col-lg-4 col-sm-12 d-flex flex-wrap justify-content-start align-items-start gap-2 h-100">
                            <div class="row" style="row-gap: 1.5rem;">
                                <?php
        $thumbLimit = 5;
       foreach (array_slice($images, 1, $thumbLimit) as $index => $thumb) {
    $actualIndex = $index + 1;
            if (!empty($thumb['small_path'])) {
        ?>
                                <div class="col-sm-6" style="height: 180px; position:relative;">
                                    <img data-bs-toggle="modal" data-bs-target="#images-multiple-modal"
                                        onclick="goToSlideMultiple(<?php echo $actualIndex; ?>)" style="object-fit: cover;"
                                        src="<?php echo htmlspecialchars($thumb['small_path']); ?>" class=" img-fluid mx-auto w-100 h-100"
                                        alt="Thumbnail">
                                    <div
                                        style="position: absolute;background-color:black;background-color: rgba(0, 0, 0, 0.7);bottom:0px;left:0px;right:0px;width:87%;margin:auto;">
                                        <?php if (!empty($thumb['title'])): ?>
                                        <p class="mb-0 car-photos-title fw-semibold text-center p-2"
                                            style="color:white;"><?php echo htmlspecialchars($thumb['title']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php
            }
        }

        if (count($images) > ($thumbLimit + 1)) {
        ?>
                                <div class='col-sm-6'>
                                    <div data-bs-toggle="modal" data-bs-target="#images-multiple-modal"
                                        onclick="goToSlideMultiple(0)"
                                        style="height:180px;width:100%;background-color:#f1f1f1;border:0.5px solid rgba(0, 0, 0, 0.25);display:flex;justify-content:center;align-items:center;flex-direction:column;">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="55" height="55"
                                                viewBox="0 0 55 55" fill="none">
                                                <path
                                                    d="M11.4609 6.875H41.2526C43.076 6.875 44.8247 7.59933 46.114 8.88864C47.4033 10.178 48.1276 11.9266 48.1276 13.75V43.5417C48.1276 45.365 47.4033 47.1137 46.114 48.403C44.8247 49.6923 43.076 50.4167 41.2526 50.4167H11.4609C9.63757 50.4167 7.88889 49.6923 6.59958 48.403C5.31027 47.1137 4.58594 45.365 4.58594 43.5417V13.75C4.58594 11.9266 5.31027 10.178 6.59958 8.88864C7.88889 7.59933 9.63757 6.875 11.4609 6.875ZM11.4609 9.16667C10.2454 9.16667 9.07957 9.64955 8.22003 10.5091C7.36049 11.3686 6.8776 12.5344 6.8776 13.75V40.3104L16.7089 30.4563L22.438 36.1854L33.8964 24.7271L45.8359 36.6667V13.75C45.8359 12.5344 45.3531 11.3686 44.4935 10.5091C43.634 9.64955 42.4682 9.16667 41.2526 9.16667H11.4609ZM22.438 39.4396L16.7089 33.7104L6.8776 43.5417C6.8776 44.7572 7.36049 45.923 8.22003 46.7826C9.07957 47.6421 10.2454 48.125 11.4609 48.125H41.2526C42.4682 48.125 43.634 47.6421 44.4935 46.7826C45.3531 45.923 45.8359 44.7572 45.8359 43.5417V39.8979L33.8964 27.9813L22.438 39.4396ZM17.1901 13.75C18.7096 13.75 20.1668 14.3536 21.2412 15.428C22.3157 16.5025 22.9193 17.9597 22.9193 19.4792C22.9193 20.9986 22.3157 22.4559 21.2412 23.5303C20.1668 24.6047 18.7096 25.2083 17.1901 25.2083C15.6706 25.2083 14.2134 24.6047 13.139 23.5303C12.0645 22.4559 11.4609 20.9986 11.4609 19.4792C11.4609 17.9597 12.0645 16.5025 13.139 15.428C14.2134 14.3536 15.6706 13.75 17.1901 13.75ZM17.1901 16.0417C16.2784 16.0417 15.4041 16.4038 14.7594 17.0485C14.1148 17.6931 13.7526 18.5675 13.7526 19.4792C13.7526 20.3908 14.1148 21.2652 14.7594 21.9098C15.4041 22.5545 16.2784 22.9167 17.1901 22.9167C18.1018 22.9167 18.9761 22.5545 19.6208 21.9098C20.2654 21.2652 20.6276 20.3908 20.6276 19.4792C20.6276 18.5675 20.2654 17.6931 19.6208 17.0485C18.9761 16.4038 18.1018 16.0417 17.1901 16.0417Z"
                                                    fill="black" fill-opacity="0.2" />
                                            </svg>
                                        </div>
                                        <div style="font-size:22px;font-weight:500;color:#222;">
                                            + 10 More
                                        </div>
                                    </div>
                                </div>
                                <?php
        }
        ?>
                            </div>
                        </div>
                    </div>
                    <?php
        }

        // foreach ($images as $img) {
        //     if (!empty($img['image'])) {
        // ?>
                    {{--                 <div>
        //                     <div class="row">
        //                         <div class="col-sm-8">
        //                             <img src="<?php echo htmlspecialchars($images[0]['image']); ?>"
        //                                 class="img-fluid mb-2 resize-img-pic" alt="Car Image">
        //                         </div>
        //                         <div class="col-sm-4">

        //                         </div>
        //                     </div>
        //                 </div>
        //                 <div
        //                     class="col-sm-12 col-xl-4 multiple-car-images text-center mb-4 d-flex justify-content-center align-items-end">
        //                     <div onclick='openSinglePicModal("<?php echo htmlspecialchars($img[' image']); ?>")'>
        //                         <img src="<?php echo htmlspecialchars($img['image']); ?>"
        //                             class="img-fluid mb-2 resize-img-pic" alt="Car Image">
        //                         <?php                if (!empty($img['title'])) { ?>
        //                         <p class="car-photos-title" style="font-weight: semibold; color: black;">
        //                             <?php echo htmlspecialchars($img['title']); ?>
        //                         </p>
        //                     </div>
        //                     <?php                } ?>
        //                 </div> --}}
                    <?php
        //     }
        // }
    }
}

if (empty($images) || !is_array($images)) {
    echo "<p>No images available</p>";
}
        ?>
                </div>
                <div class="main-title">Comments:</div>
                <ul class="additional-comment-section">
                    @foreach ($data['report'] as $item)
                        @if (
                            $item['key'] === 'additional_comments' &&
                                !empty($item['inspection_details']) &&
                                is_array($item['inspection_details']))
                            @foreach ($item['inspection_details'] as $detail)
                                @if (isset($detail['title']) && strtolower($detail['title']) === 'comment')
                                    <p style="width: 100%;word-wrap:break-word;">
                                        {{ $detail['value'][0] ?? 'No comments available.' }}</p>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </ul>
            </div>

            <div class="disclaimer-container">
                <div class="main-title">Disclaimer</div>
                <div class="disclaimer-content">
                    @foreach ($data['report'] as $item)
                        @if (
                            $item['key'] === 'additional_comments' &&
                                !empty($item['inspection_details']) &&
                                is_array($item['inspection_details']))
                            @foreach ($item['inspection_details'] as $detail)
                                @if (isset($detail['title']) && strtolower($detail['title']) === 'disclaimer')
                                    <p style="width: 100%;word-wrap:break-word;">
                                        {!! $detail['value'][0] ?? 'No disclaimer available.' !!}</p>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    <div id="imageModal">
        <span onclick="closePreviewModal()"
            style="position: absolute; top: 15px; right: 25px; font-size: 30px; color: white; cursor: pointer;">&times;</span>
        <img id="modalImg">
    </div>
    {{-- Multi image modal starts from here --}}
    <div id="multiImageModal"
        style="display:none; position:fixed;top: 50%;
       left: 50%;
       transform: translate(-50%, -50%);  background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
        <div id='inside-multi-modal'>
            <div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:.7rem;'>


                <div style="display: flex;gap:1rem;align-items:center;">
                    <h2 id="multiModalTitle"
                        style="text-align: left; color: #222;font-size:17px;font-weight:600;margin-bottom:0px "></h2>
                </div>
                <span onclick="closeMultiImageModal()"
                    style=" font-size: 30px; color: black; cursor: pointer;">&times;</span>
            </div>

            <div id="multiModalWrapper"
                style="width: 100%; height: 62%; position: relative;margin:auto;display:flex;align-items:center;justify-content:center;">
                <div style="">
                    <img id="multiModalImg" src="" width="200" height="200" style="width:100%" />
                </div>
                <button id="multiPrevBtn" onclick="prevMultiImage()"
                    style="border:1px solid black; position: absolute; top: 50%; left: 0; transform: translateY(-50%); font-size: 30px; background: none; border: none; color: black; cursor: pointer;">❮</button>
                <button id="multiNextBtn" onclick="nextMultiImage()"
                    style="border:1px solid black; position: absolute; top: 50%; right: 0; transform: translateY(-50%); font-size: 30px; background: none; border: none; color: black; cursor: pointer;">❯</button>
            </div>
        </div>
    </div>






    <div id="customImageModal"
        style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%);
            width:100%; height:100%; z-index:9999; background:transparent;">

        <span
            style="position:absolute; top:20px; right:30px; font-size:40px; color:white; cursor:pointer; z-index:10000;"
            onclick="closeCustomImageModal()">&times;</span>

        <div class="multi-image-carousel-diff"
            style="display:flex; align-items:center; justify-content:center; height:100%;">
            <button id="custommodalimageprev" onclick="prevImage()"
                style="background:none; border:none; font-size:50px; color:white; cursor:pointer; z-index:10000;">&#10094;</button>

            <img id="carouselImage" src=""
                style="max-height:90%; max-width:90%; border-radius:10px; box-shadow:0 0 20px rgba(0,0,0,0.5);" />

            <button id="custommodalimagenext" onclick="nextImage()"
                style="background:none; border:none; font-size:50px; color:white; cursor:pointer; z-index:10000;">&#10095;</button>
        </div>
    </div>

    <div id="customImageOverlay"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,0.7); z-index:9998;"
        onclick="closeCustomImageModal()">
    </div>



    <div id="singlePicModal"
        style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%);
          height:300px; background:#fff; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.5); z-index:9999;">
        <span style="position:absolute; top:10px; right:15px; cursor:pointer; font-size: 20px;"
            onclick="closeSinglePicModal()">&times;</span>
        <img id="modalImagePreview" src="" alt="Preview"
            style="width:100%; height:100%; object-fit:contain; border-radius:10px;">
    </div>




    <!-- Bootstrap Modal for Images -->
    <div class="modal fade" id="images-multiple-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered justify-content-center">
            <div style="background-color: transparent;border:none;" class="modal-content position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2" data-bs-dismiss="modal"
                    aria-label="Close"></button>
                <div class="modal-body p-0">
                    <div id="carousel-images-multiple" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach ($images as $index => $img): ?>
                            <?php if (!empty($img['image'])): ?>
                            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <img src="<?php echo htmlspecialchars($img['image']); ?>" class="d-block w-100"
                                    style="max-height: 500px; object-fit: contain;" alt="Slide <?php echo $index; ?>">
                                <?php if (!empty($img['title'])): ?>
                                <div class="carousel-caption d-none d-md-block">
                                    <h5><?php echo htmlspecialchars($img['title']); ?></h5>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button"
                            data-bs-target="#carousel-images-multiple" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button"
                            data-bs-target="#carousel-images-multiple" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>






    <script>
        let multiModalImages = [];
        let multiModalIndex = 0;

        function openMultiImageModal(images = [], title = '', score = '', color = '') {
            // alert('hello');
            const modal = document.getElementById("multiImageModal");
            const modalImg = document.getElementById("multiModalImg");
            const modalTitle = document.getElementById("multiModalTitle");
            const prevBtn = document.getElementById("multiPrevBtn");
            const nextBtn = document.getElementById("multiNextBtn");
            document.body.style.overflow = "hidden";

            multiModalImages = images;
            multiModalIndex = 0;

            modalTitle.textContent = title || '';


            if (!images.length) {
                modalImg.style.display = "none"; // Hide the <img> tag
                prevBtn.style.display = "none";
                nextBtn.style.display = "none";

                // Show fallback message in a separate div
                let fallback = document.getElementById("noImagesMessage");
                if (!fallback) {
                    fallback = document.createElement("div");
                    fallback.id = "noImagesMessage";
                    fallback.style.color = "black";
                    fallback.style.textAlign = "center";
                    fallback.style.fontSize = "14px";
                    fallback.textContent = "No images.";
                    modalImg.parentElement.appendChild(fallback);
                }

            } else {
                const fallbackDiv = document.getElementById("noImagesMessage");
                if (fallbackDiv) fallbackDiv.remove(); // Remove the "No images" message if it exists

                modalImg.style.display = "block"; // Show the image element
                showMultiImage(multiModalIndex);
                prevBtn.style.display = "block";
                nextBtn.style.display = "block";
            }

            modal.style.display = "flex";
        }

        function showMultiImage(index) {
            const modalImg = document.getElementById("multiModalImg");
            modalImg.src = multiModalImages[index];
        }


        function nextMultiImage() {
            multiModalIndex = (multiModalIndex + 1) % multiModalImages.length;
            showMultiImage(multiModalIndex);
        }

        function prevMultiImage() {
            multiModalIndex = (multiModalIndex - 1 + multiModalImages.length) % multiModalImages.length;
            showMultiImage(multiModalIndex);
        }

        function closeMultiImageModal() {
            document.getElementById("multiImageModal").style.display = "none";
            multiModalImages = [];
            document.body.style.overflow = "";
        }



        function goToSlideMultiple(index) {
            const carousel = bootstrap.Carousel.getOrCreateInstance(document.querySelector('#carousel-images-multiple'));
            carousel.to(index);
        }





        function openModal(src) {
            const modal = document.getElementById("imageModal");
            const modalImg = document.getElementById("modalImg");
            document.body.style.overflow = "hidden";
            modal.style.display = "flex";
            modalImg.src = src;

        }

        function closePreviewModal() {
            document.getElementById("imageModal").style.display = "none";
            document.body.style.overflow = "hidden";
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


        function printPage() {
            window.print();
        }



        let currentImages = [];
        let currentIndex = 0;

        function openCustomImageModal(images) {
            currentImages = images || [];
            currentIndex = 0;
            document.body.style.overflow = "hidden";
            if (currentImages.length === 0) return;

            document.getElementById('customImageModal').style.display = 'block';
            document.getElementById('customImageOverlay').style.display = 'block';
            if (currentImages.length < 2) {
                document.getElementById('custommodalimageprev').style.display = 'none';
                document.getElementById('custommodalimagenext').style.display = 'none';
            } else {
                document.getElementById('custommodalimageprev').style.display = 'block';
                document.getElementById('custommodalimagenext').style.display = 'block';
            }

            showImage(currentIndex);
        }

        function showImage(index) {
            const imgElement = document.getElementById('carouselImage');
            imgElement.src = currentImages[index];
        }

        function closeCustomImageModal() {
            document.getElementById('customImageModal').style.display = 'none';
            document.getElementById('customImageOverlay').style.display = 'none';
            document.body.style.overflow = "";
        }

        function nextImage() {
            if (currentImages.length === 0) return;
            currentIndex = (currentIndex + 1) % currentImages.length;
            showImage(currentIndex);
        }

        function prevImage() {
            if (currentImages.length === 0) return;
            currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
            showImage(currentIndex);
        }





        function toggleTooltip(pointEl) {
            // Close all others
            document.querySelectorAll('.tooltip-box').forEach(el => el.style.display = 'none');

            // Show the one next to this point
            const tooltip = pointEl.nextElementSibling;
            if (tooltip && tooltip.classList.contains('tooltip-box')) {
                tooltip.style.display = 'flex';
            }
        }

        // Optional: click outside to close
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.point-wrapper')) {
                document.querySelectorAll('.tooltip-box').forEach(el => el.style.display = 'none');
            }
        });




        function openSinglePicModal(imageUrl) {
            const modal = document.getElementById("singlePicModal");
            const imgEl = document.getElementById("modalImagePreview");
            imgEl.src = imageUrl;
            modal.style.display = "block";
            document.body.style.overflow = "hidden";
        }

        function closeSinglePicModal() {
            document.getElementById("singlePicModal").style.display = "none";
            document.body.style.overflow = "";
        }
    </script>




    <script>
        var mechanicalPercentage = <?php echo json_encode($mechanicallpercentage ?? 0); ?>;
        var overallPercentage = <?php echo json_encode($overallRating ?? 0); ?>;
        var overallinteriorPercentage = <?php echo json_encode($interiorrpercentage ?? 0); ?>;
        var overallexteriorPercentage = <?php echo json_encode($exteriorrpercentage ?? 0); ?>;
        var brakesPercentage = <?php echo json_encode($brakesspercentage ?? 0); ?>;
        var suspensionPercentage = <?php echo json_encode($suspensionnpercentage ?? 0); ?>;
        var acessoriesPercentage = <?php echo json_encode($acessoriessspercentage ?? 0); ?>;
        var electronicsPercentage = <?php echo json_encode($electronicsspercentage ?? 0); ?>;
        var bodyevalPercentage = <?php echo json_encode($bodyyevalpercentage ?? 0); ?>;
        var tyresPercentage = <?php echo json_encode($tyresspercentage ?? 0); ?>;

        // function createCircle(selector, percentage, color) {
        //     var element = document.querySelector(selector);
        //     if (element) {
        //         var circle = new ProgressBar.Circle(selector, {
        //             color: color,
        //             trailColor: '#ddd',
        //             trailWidth: 6,
        //             duration: 300,
        //             easing: 'easeInOut',
        //             strokeWidth: 6,
        //             from: {
        //                 color: color
        //             },
        //             to: {
        //                 color: color
        //             },
        //             step: function(state, circle) {
        //                 circle.path.setAttribute('stroke', state.color);
        //             }
        //         });
        //         circle.animate(percentage / 100);
        //     }
        // }

        function createCircle(selector, percentage, color) {
            const element = document.querySelector(selector);
            if (!element) return;

            const strokeWidth = 6;
            const svgNS = "http://www.w3.org/2000/svg";

            // Create SVG only once
            const svg = document.createElementNS(svgNS, "svg");
            svg.setAttribute("xmlns", svgNS);
            svg.setAttribute("preserveAspectRatio", "xMidYMid meet");
            element.appendChild(svg);

            const bgCircle = document.createElementNS(svgNS, "circle");
            bgCircle.setAttribute("stroke", "#ddd");
            bgCircle.setAttribute("fill", "none");
            bgCircle.setAttribute("stroke-width", strokeWidth);
            svg.appendChild(bgCircle);

            const progressCircle = document.createElementNS(svgNS, "circle");
            progressCircle.setAttribute("stroke", color);
            progressCircle.setAttribute("fill", "none");
            progressCircle.setAttribute("stroke-width", strokeWidth);
            progressCircle.setAttribute("stroke-linecap", "round");
            progressCircle.setAttribute("transform", "rotate(-90 0 0)");
            svg.appendChild(progressCircle);

            function update() {
                // If element is removed from DOM, stop observing automatically
                if (!document.body.contains(element)) {
                    resizeObserver.disconnect();
                    return;
                }

                const size = element.offsetWidth || 68;
                const radius = (size / 2) - strokeWidth;
                const circumference = 2 * Math.PI * radius;
                const offset = circumference - (percentage / 100) * circumference;

                svg.setAttribute("width", size);
                svg.setAttribute("height", size);
                svg.setAttribute("viewBox", `0 0 ${size} ${size}`);

                bgCircle.setAttribute("cx", size / 2);
                bgCircle.setAttribute("cy", size / 2);
                bgCircle.setAttribute("r", radius);

                progressCircle.setAttribute("cx", size / 2);
                progressCircle.setAttribute("cy", size / 2);
                progressCircle.setAttribute("r", radius);
                progressCircle.setAttribute("stroke-dasharray", circumference);
                progressCircle.setAttribute("stroke-dashoffset", offset);
                progressCircle.setAttribute("transform", `rotate(-90 ${size/2} ${size/2})`);
            }

            update();

            // Observe element size changes
            const resizeObserver = new ResizeObserver(update);
            resizeObserver.observe(element);
        }

        function getColor(percentage) {
            if (percentage > 79) return '#1BAB6E';
            if (percentage > 59) return '#0077FF';
            if (percentage > 29) return '#B89300';
            if (percentage > 9) return '#E89202';
            return '#D9534F';
        }

        createCircle('#circle', overallPercentage, getColor(overallPercentage));
        createCircle('#smallcircle1', mechanicalPercentage, getColor(mechanicalPercentage));
        createCircle('#smallcircle2', overallinteriorPercentage, getColor(overallinteriorPercentage));
        createCircle('#smallcircle3', overallexteriorPercentage, getColor(overallexteriorPercentage));
        createCircle('#smallcircle4', tyresPercentage, getColor(tyresPercentage));
        // createCircle('#smallcircle12', tyresPercentage, getColor(tyresPercentage));
        createCircle('#smallcircle5', electronicsPercentage, getColor(electronicsPercentage));
        createCircle('#smallcircle6', acessoriesPercentage, getColor(acessoriesPercentage));
        createCircle('#smallcircle7', brakesPercentage, getColor(brakesPercentage));
        // createCircle('#smallcircle11', brakesPercentage, getColor(brakesPercentage));
        createCircle('#smallcircle8', suspensionPercentage, getColor(suspensionPercentage));
        // createCircle('#smallcircle10', suspensionPercentage, getColor(suspensionPercentage));
        createCircle('#smallcircle9', bodyevalPercentage, getColor(bodyevalPercentage));
    </script>

    <!-- Summary Report PDF -->
    <div id="pdf-report-content" style="display: none">
        <div class="d-flex" style="gap: 10px; align-items: stretch;">
            <!-- Left column (38%) -->
            <div style="width: 38%; display: flex; flex-direction: column;">
                <div style="display: flex; align-items: center; gap: 11px; ">
                    <div id="score-circle-placeholder"></div>
                    <div
                        style="color: #222222;
                        font-family: Inter, sans-serif;
                        font-weight: 800;
                        font-size: 20px;
                        line-height: 24px;
                        ">
                        Wisewheels Car Inspection Report
                        <span style="font-weight: 400">
                            @foreach ($data['report'] as $item)
                                @if ($item['key'] === 'vehicle_details' && !empty($item['inspection_details']) && is_array($item['inspection_details']))
                                    <span>
                                        @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Make')
                                                {{ $key['value'][0] ?? '-' }}
                                            @endif
                                        @endforeach
                                        @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Model')
                                                {{ $key['value'][0] ?? '-' }}
                                            @endif
                                        @endforeach -
                                        @foreach ($item['inspection_details'] as $key)
                                            @if ($key['title'] === 'Model Year')
                                                {{ $key['value'][0] ?? '-' }}
                                            @endif
                                        @endforeach
                                    </span>
                                @endif
                            @endforeach
                        </span>
                    </div>
                </div>
                <div style="margin-top: 36px; display: flex; align-items: center; flex: 1;">
                    <?php
                    function imageToBase64($path, $default = 'images/default.png')
                    {
                        try {
                            // If already a valid URL
                            if (filter_var($path, FILTER_VALIDATE_URL)) {
                                $data = @file_get_contents($path);
                                if ($data !== false) {
                                    $ext = pathinfo(parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'png';
                                    return 'data:image/' . $ext . ';base64,' . base64_encode($data);
                                }
                            }
                            // Otherwise assume relative to /public
                            $fullPath = public_path($path);
                            if (file_exists($fullPath)) {
                                $ext = pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'png';
                                $data = file_get_contents($fullPath);
                                return 'data:image/' . $ext . ';base64,' . base64_encode($data);
                            }
                        } catch (\Throwable $e) {
                            // fail silently, fallback below
                        }
                    
                        // Fallback → default image as absolute URL
                        return asset($default);
                    }
                    // Default image path
                    $mainImage = 'images/default.png';
                    
                    // Check if we have a report with additional_image key
                    if (isset($data['report']) && is_array($data['report'])) {
                        $additionalImageEntry = collect($data['report'])->firstWhere('key', 'additional_images');
                    
                        if ($additionalImageEntry && isset($additionalImageEntry['media']) && is_array($additionalImageEntry['media'])) {
                            $mediaItems = $additionalImageEntry['media'];
                    
                            if (!empty($mediaItems)) {
                                $featured = collect($mediaItems)->firstWhere('is_featured', 1);
                                $mainImage = $featured['large_path'] ?? ($mediaItems[0]['large_path'] ?? $mainImage);
                            }
                        }
                    }
                    
                    // ✅ Convert to base64 (with fallback safety)
                    $mainImageBase64 = imageToBase64($mainImage);
                    ?>

    <img title="Main Image"
         src="<?= $mainImageBase64 ?>"
         alt="Main Pdf Image"
         style="width: 100%; max-height: 560px; height: auto; object-fit: contain;">

                </div>

            </div>

            <!-- Right column (62%) -->
            <div style="width: 62%; display: flex; flex-direction: column; gap: 10px;">
                <div id="basic-details-placeholder"></div>
                <div style="padding: 0 60px">
                    <div id="section-scores-placeholder"></div>
                    </div>
            </div>
        </div>


        <div style="padding-top:10%; page-break-before: always">
            <div style="display: flex; flex-direction: column; gap:52px;">
                <div id="skeleton-placeholder"></div>
                <div
                    style="
                    font-family: Inter, sans-serif;
                    color: #000000;
                    font-size: 16px;
                    font-weight: 400;
                    display:flex; justify-content: space-around;">
                    <div><span style="font-weight: 700">P</span> - Paint Marked</div>
                    <div><span style="font-weight: 700">P1</span> - Paint Patch</div>
                </div>
            </div>
        </div>


    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        document.querySelector("#report-pdf").addEventListener("click", async () => {

            const reportContent = document.querySelector("#pdf-report-content");

            const sections = [{
                    source: "#score-rating-pdf",
                    target: "#score-circle-placeholder"
                },
                {
                    source: "#basic-details-pdf",
                    target: "#basic-details-placeholder"
                },
                {
                    source: "#section-scores-pdf",
                    target: "#section-scores-placeholder"
                },
                {
                    source: "#skeleton-pdf",
                    target: "#skeleton-placeholder"
                }
            ];

            sections.forEach(({
                source,
                target
            }) => {
                const sourceEl = document.querySelector(source)?.cloneNode(true);
                const targetEl = reportContent.querySelector(target);

                if (sourceEl && targetEl) {
                    targetEl.replaceWith(sourceEl);
                }
            });

            const opt = {
                margin: [5, 3],
                filename: 'report-summary.pdf',
                image: {
                    type: 'jpeg',
                    quality: 1
                },
                html2canvas: {
                    scale: 2,
                    backgroundColor: "#fff",
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'landscape'
                }
            };

            const worker = html2pdf().set(opt).from(reportContent.innerHTML).toPdf();

            worker.get('pdf').then(async (pdf) => {
                const totalPages = pdf.internal.getNumberOfPages();
                const pageWidth = pdf.internal.pageSize.getWidth();
                const pageHeight = pdf.internal.pageSize.getHeight();

                // ✅ load watermark image
                const img = await loadImageBase64(
                    "{{ asset('images/inspection-watermark.png') }}");

                for (let i = 1; i <= totalPages; i++) {
                    pdf.setPage(i);
                    const wmSize = pageWidth * 0.65;
                    // relies on PNG transparency
                    pdf.addImage(
                        img,
                        "PNG",
                        (pageWidth - wmSize) / 2,
                        (pageHeight - wmSize) / 2,
                        wmSize,
                        wmSize,
                        "",
                        "FAST"
                    );
                }

                pdf.save("report-summary.pdf");
            });
        });

        // Helper: convert image URL → base64
        function loadImageBase64(url) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.onload = function() {
                    const reader = new FileReader();
                    reader.onloadend = () => resolve(reader.result);
                    reader.readAsDataURL(xhr.response);
                };
                xhr.onerror = reject;
                xhr.open("GET", url);
                xhr.responseType = "blob";
                xhr.send();
            });
        }
    </script>

</body>

</html>