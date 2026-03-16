


@php

$instructions = [
        ['id' => '01', 'text' => 'For salaried individuals: Application form filled and signed'],
        ['id' => '02', 'text' => 'SBP undertaking filled and signed'],
        ['id' => '03', 'text' => '6 month’s bank statement (salary credits original/stamped and signed by bank)'],
        ['id' => '04', 'text' => 'Current salary slip'],
        ['id' => '05', 'text' => 'Copy of CNIC'],
        ['id' => '06', 'text' => 'Processing cheque (Rs. 1200/-) drawn on the bank of which the statement is provided'],
		['id' => '07', 'text' => 'For businessmen/self-employed professionals (SEPs): Application form filled and signed'],
		['id' => '08', 'text' => 'SBP undertaking filled and signed'],
		['id' => '09', 'text' => '1-year bank statement'],
		['id' => '010', 'text' => 'Proprietorship letter from bank/ partnership contract/shareholding proof'],
		['id' => '11', 'text' => 'Copy of NTN and Income Tax Returns'],
		['id' => '12', 'text' => 'NOC from partners or shareholders'],
    ];
	$instructionsFirst = [
        ['id' => '01', 'text' => 'You should be a Pakistani Identity Card Holder'],
        ['id' => '02', 'text' => 'No minimum income requirement'],
        ['id' => '03', 'text' => '6 month’s bank statement (salary credits original/stamped and signed by bank)'],
        ['id' => '04', 'text' => 'Minimum 18 years of age limit for salaried/businessmen/self-employed professionals (SEPs)'],
        ['id' => '05', 'text' => 'Maximum 70 years of age limit (at maturity)'],
    ];

	$accordionItems = [
        ['title' => 'What is the eligibility criteria required for financing a car in Pakistan?', 'content' => 'The eligibility criteria for financing a car in Pakistan varies. For a salaried person, the applicants age should be 22 years old or a maximum of 65 or less at the time of maturity. The maximum income of the salaried person should be RS 80,000. The salary of a self-employed individual should be RS 1,00,000. However, in the case of pensioner/remittance income, the minimum age should be 65 or less, with a salary of RS 1,00,000.'],
        ['title' => 'What is Islamic car finance?', 'content' => 'Islamic car finance is a type of financing that follows Shariah-compliant principles. It operates on the concept of Musharakah, where the bank and the borrower share the cost and profit of the car purchase.'],
        ['title' => 'What are the documents required for car financing in Pakistan?', 'content' => 'The documents for car financing vary on the type of employment in Pakistan. The general documents that we need are 2 passport-size pictures, a CNIC copy, an appointment letter, a bank account maintenance letter, and a letter with 6 months to 1 year of job experience. In addition, both bank letters and bank statements should be signed and stamped.'],
        ['title' => 'Is car financing halal or haram?', 'content' => 'The permissibility of car financing, also known as auto loans, in Islamic finance depends on the specific structure and compliance with Shariah principles. Islamic banks offer halal car financing options that adhere to Shariah guidelines, such as avoiding interest-based transactions and promoting profit-sharing models. It is important for individuals to seek guidance from Islamic scholars or experts to ensure compliance with Islamic principles in car financing.'],
        ['title' => 'What is the minimum amount required for car finance?', 'content' => 'The minimum amount required for car finance is 35% as a down payment. Our user-friendly auto loan calculator helps you to take a car on installments in Pakistan. You can compare the interest rate, insurance rates, markup, and varying Kibor rates of changing banks. It will help you to take a bank loan for car at a reliable price according to your budget.'],
		['title' => 'How can I pay the minimum amount of money in each installment?', 'content' => 'The loan tenure and EMI (equated monthly installment) are inversely related. This means the longer you take to pay off the loans, the lower the amount in installments you will have to pay and vice versa.']
];

@endphp
@extends('front.layouts.master')
@section('content')
<style>
	.eligilibity-car-bg {
        background: url('/images/home/eligilibity-car-bg.png') no-repeat center center;
        background-size: cover;
        padding: 0px;
    }
	.list-unstyled-style {
		background-color: #FFFFFF80;
		color: black;
		border-radius: 8px;
	}

	 /* Arrow rotation using Bootstrap collapse state */
	 .accordion-header[aria-expanded="true"] .arrow-icon {
        transform: rotate(180deg);
        transition: transform 0.3s ease-in-out;
    }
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

    .form-group {
        margin-bottom: 16px;
        position: relative;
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

	@media (min-width: 992px) {

		.hide-on-desktop {
			display: none !important;
		}

		.show-on-desktop {
			display: block !important;
		}
		.auction-usps{
			gap: 12%;
		}
	}

	@media (max-width: 575px) {
		div.f-category {
			width: 33.33% !important;
		}
	}

	.payment-options {
            display: flex;
            gap: 9px;
        }

        .payment-option {
            border: 1px solid #F5F5F5;
            border-radius: 8px;
            width: 20%;
            background-color: white;
			padding: 12px;
            cursor: pointer;
			width: 124px;
			height: 82px;
            transition: all 0.3s ease;
        }

        .payment-option input[type="radio"] {
            accent-color: #1BAB6E; /* Brand Primary Color */
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .payment-option.active {
            border-color: #1BAB6E;
            background-color: #D3F9E9;
        }

        .card-input-group {
			margin-top: 18px;
            border: 1px solid #1BAB6E;
            border-radius: 5px;
            padding: 26px;
            padding-bottom: 0px;
        }

        .save-card-checkbox {
			display: flex;
			gap: 12px;
            margin-top: 16px;
        }

        .save-card-checkbox input[type="checkbox"] {
            appearance: none;
            width: 16px;
            height: 16px;
            border: 1px solid #C3C2C9;
            border-radius: 2px;
            cursor: pointer;
            position: relative;
        }

        .save-card-checkbox input[type="checkbox"]:checked {
            background-color: #1BAB6E; /* Active background */
			border: 1px solid #1BAB6E;
        }

        .save-card-checkbox input[type="checkbox"]:checked::after {
            content: '✔';
            color: white;
            font-size: 12px;
            position: absolute;
            top: -2.5px;
            left: 2px;
        }

        .save-card-text {
            font-size: 14px;
			font-weight: 400;
            color: #666666;
        }


			/* car inspection */

			.hero-section {
			background: url('https://wisemarket.com.pk/assets/images/hero-wisewheels.png') no-repeat;
			background-size: cover;
			background-color: rgba(0, 0, 0, .9);
		}

		.form-container-budget {
			background-color: white;
			padding: 40px;
			width: 65%;
			border-radius: 24px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
			position: relative;
			z-index: 999;
		}
	
		 .car_btn1 {
			padding: 22px;
			border-radius: 25px 0px 0px 25px;
		}

		 .car_btn2 {
			padding: 22px;
			border-radius: 0px 25px 25px 0px;
		}

		.svg_active input[type="radio"]:checked+label svg path {
			fill: white;
		}

		.bg_image_budget img {
			position: relative;
			left: 75%;
		}

		@media screen and (max-width:576px) {
			.drive_dream {
				font-size: 18px !important;
				line-height: 1.5rem!important;
			}
			.bg_image_budget img {
				display: none;
			}

			.form-container-budget {
				width: 100%;
			}

			.form-container-budget {
				padding: 20px;
			}
		}

		.drive_dream {
				font-size: 56px;
				line-height: 3.5rem;
			}
		@media screen and (min-width: 576px) and (max-width: 768px) {
			.flexible_finance .drive_dream {
				font-size: 34px !important;
			}

			.bg_image_budget img {
				position: relative;
				left: 60%;
			}

			.car-form {
				display: block;
			}
		}

		.custom-z-index {
			z-index: 1000;
		}

		.bank-logo {
			width: 50px !important;
		}

		/* Left Section Styling */
		.text-section-1 {
			padding: 20px;
		}

		.section-title {
			font-size: 28px;
			font-weight: bold;
		}

		.section-description {
			font-size: 16px;
			color: #666;
		}

		.section-list {
			list-style-type: disc;
			padding-left: 20px;
		}

		/* Right Section Styling */
		.finance-box {
			background: #f0efe7;
			padding: 30px;
			border-radius: 0 200px 0px 0;
		}

		.finance-title {
			font-size: 24px;
			font-weight: bold;
			color: #004d00;
			margin-bottom: 20px;
		}

		.finance-step {
			display: flex;
			align-items-start;
			margin-bottom: 15px;
		}

		.finance-icon {
			font-size: 24px;
			margin-right: 15px;
		}

		.step-title {
			font-size: 18px;
			font-weight: bold;
			color: #004d00;
		}

		.step-description {
			font-size: 14px;
			color: #666;
		}

		/* Responsive */
		@media (min-width: 769px) {
			.hero-detail-section-style{
	         margin-bottom:16rem;
			}
		
		}

		@media (max-width: 768px) {
			.hero-detail-section-style{
	         margin-bottom:36rem;
			}
			.row {
				flex-direction: column;
			}

			.finance-box {
				border-radius: 20px;
				padding: 20px;
			}
		}

		/* Car Financing Section */
		.financing-container {
			background: #f8f8f8;
			padding: 40px;
			border-radius: 20px;
		}

		.financing-title {
			font-size: 24px;
			font-weight: bold;
			margin-bottom: 20px;
		}

		.financing-table {
			background: white;
			border-radius: 10px;
			overflow: hidden;
		}

		.financing-table th {
			background: #f8f8f8;
			font-weight: bold;
			padding: 15px;
		}

		.financing-table th:nth-child(n+2) {
			border: 1px solid #eee;
			background-color: #fff;
		}

		.financing-table td {
			padding: 12px;
			vertical-align: middle;
			border: 1px solid #eee;
		}

		.financing-table .bank-logo {
			width: 60px;
			height: auto;
		}

		/* Responsive */
		@media (max-width: 768px) {
			.financing-container {
				padding: 20px;
			}

			.financing-title {
				font-size: 20px;
			}

			.financing-table th,
			.financing-table td {
				font-size: 14px;
				padding: 10px;
			}

			.bank-logo {
				width: 50px;
			}
		}

		@media (max-width: 576px) {
			.table-responsive {
				overflow-x: auto;
			}

			.financing-title {
				font-size: 18px;
			}

			.financing-table th,
			.financing-table td {
				font-size: 12px;
				padding: 8px;
			}

			.bank-logo {
				width: 40px;
			}
		}

		.faq-section {
			background-color: #f8f8f8;
			padding: 50px;
			border-radius: 20px;
		}

		/* Arrow rotation using Bootstrap collapse state */
		.accordion-header[aria-expanded="true"] .arrow-icon {
			transform: rotate(180deg);
			transition: transform 0.3s ease-in-out;
		}

		.man-with-car-image {
			position: absolute;
			float: right;
			text-align: right;
			right: 12%;
			margin-top: 5rem;
		}

		.finance-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    margin-bottom: 20px;
}
.finance-search-card {
    border-radius: 12px;
    padding: 15px;
    text-align: center;
	border: 1px solid #ECECEC;
}


.bank-logo-box {
    background: #f8f8f8;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.bank-logo {
    width: 120px;
}

.finance-details {
    font-size: 16px;
    text-align: left;
    margin-top: 10px;
}

.finance-details p {
    margin-bottom: 8px;
    display: flex;
    align-items: center;
}

.detail-icon {
    width: 18px;
    margin-right: 8px;
}

.apply-btn {
    background: #1BAB6E;
    color: white;
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: none;
    font-weight: bold;
}

.apply-btn:hover {
    background: #169b5a;
}
.hero-detail-section-style{
	 padding: 16px 50px; position: relative; align-items: center; text-align: center; background-image: url('images/auctionsheetbg.jpg'); height: 280px
}
/* General Section Styling */
.eligibility-section {
    padding: 0;
}

/* Left Content Styling */
.eligibility-content {
    background: url('{{ asset('images/home/eligibility-car-left.png') }}') no-repeat center center;
    background-size: cover;
    border-radius: 16px 0 0 16px;
    position: relative;
}

/* Image Integration */
.eligibility-image {
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 2;
}

.eligibility-image img {
    max-width: 100%;
    border-radius: 0 16px 16px 0;
}

/* Remove gap between columns */
.row.g-0 > [class*="col-"] {
    padding: 0;
}

/* Title Styling */
.eligibility-title {
    font-size: 29px;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 1rem;
}

/* List Styling */
.eligibility-list {
    font-size: 14px;
    font-weight: 400;
    list-style: none;
    padding: 0;
    margin: 0;
}

.eligibility-list-item {
    display: flex;
    align-items: center;
    gap: 8px;
    line-height: 21px;
	font-weight: 400!important;
    margin-bottom: 0.5rem;
	font-size: 17px;
}

.eligibility-icon {
    width: 16px;
    height: 16px;
	min-width: 16px;
    background-color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.eligibility-icon span {
    color: #007AFF;
    font-size: 10px;
    font-weight: bold;
}

/* Responsive Adjustments */
@media (max-width: 991px) {
    .eligibility-content {
        border-radius: 16px 16px 0 0;
        padding: 2rem;
    }

    .eligibility-image img {
        border-radius: 0 0 16px 16px;
    }
}



</style>
<div>

<section class="hero-detail-section-style">
         
    <h1 class="text-xs mt-5 mb-3" style="font-size: 29px; font-weight: 700; color: white; line-height: 35.1px;">Apply For Car Loan - <span id="bankName"></span></h1>

    <!-- Form Section -->
    <div class="container">
        <div class="row justify-content-center p-1 p-md-3 p-xl-5 custom-padding"
             style="transform: translateY(20px); box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                    background: white; border-radius: 8px;">			
			 <div class="col-12">
			 <div class="">
                    <img src="https://media.wisemarket.com.pk/bank/faysal-bank-limited-20.webp" alt="Bank Logo" style="max-width: 120px !important;" class="w-100">
                </div>
               <p style="font-weight:500;font-size:17px"><span id="bankName2"></span><span style="font-weight:500;font-size:17px"> Auto Finance offers the convinience to get any car of your choice with following features and benefits.</span></p>
			 </div>
            <div class="col-12 col-lg-4 mb-2">
                <div class="">
				<div class="finance-search-card">
                <div class="finance-details">
                    <p><img src="{{ asset('images/icon/finance-card-icon-1.svg') }}" class="detail-icon"> <span class="font-size-14">Monthly Instalment: </span> <span class="px-1 fw-500" style="font-size: 17px;"> PKR150,750</span></p>
                </div>
              </div>
                </div>
            </div>

            <!-- Deposit Select Field -->
            <div class="col-12 col-lg-4 mb-2">
			<div class="">
				<div class="finance-search-card">
                <div class="finance-details">
                    <p><img src="{{ asset('images/icon/finance-card-icon-2.svg') }}" class="detail-icon"> <span class="font-size-14">Deposit Amount: </span> <span class="px-1 fw-500" style="font-size: 17px;"> PKR150,750</span></p>
                </div>
              </div>
                </div>
            </div>

            <!-- Tenure Select Field -->
            <div class="col-12 col-lg-4 mb-2">
			<div class="">
				<div class="finance-search-card">
                <div class="finance-details">
                    <p><img src="{{ asset('images/icon/finance-card-icon-3.svg') }}" class="detail-icon"> <span class="font-size-14">Processing Fee: </span> <span class="px-1 fw-500" style="font-size: 17px;"> PKR150,750</span></p>
                </div>
              </div>
                </div>
            </div>
			<div class="col-12 col-lg-4 mb-2">
                <div class="">
				<div class="finance-search-card">
                <div class="finance-details">
                    <p><img src="{{ asset('images/icon/finance-card-icon-1.svg') }}" class="detail-icon"> <span class="font-size-14">Kibor:  </span> <span class="px-1 fw-500 kibor" style="font-size: 17px;"> </span></p>
                </div>
              </div>
                </div>
            </div>

            <!-- Deposit Select Field -->
            <div class="col-12 col-lg-4 mb-2">
			<div class="">
				<div class="finance-search-card">
                <div class="finance-details">
				<p><img src="{{ asset('images/icon/finance-card-icon-1.svg') }}" class="detail-icon"> <span class="font-size-14">Finance: </span> <span class="px-1 fw-500 finance" style="font-size: 17px;"> </span></p>
                </div>
              </div>
                </div>
            </div>

            <!-- Tenure Select Field -->
            <div class="col-12 col-lg-4 mb-2">
			<div class="">
				<div class="finance-search-card">
                <div class="finance-details">
				<p><img src="{{ asset('images/icon/finance-card-icon-1.svg') }}" class="detail-icon"> <span class="font-size-14">Insurance: </span> <span class="px-1 fw-500 insurance" style="font-size: 17px;"> </span></p>
                </div>
              </div>
                </div>
            </div>

        </div>
    </div>
</section>

@include('front.custom-listing.index', ['heading' => 'Popular Financed Cars In Pakistan','subheading' => '','viewMore' => ''])
<section class="container eligibility-section ">
    <div class="row g-0">
        <!-- Left Content Section -->
        <div class="col-12 col-lg-6 eligibility-content text-white p-4 p-lg-5">
            <p class="eligibility-title">
                Eligibility to apply for <span id="bankName3"></span> car finance
            </p>
            <ul class="eligibility-list">
                @foreach($instructionsFirst as $instruction)
                    <li class="eligibility-list-item">
                        <div class="eligibility-icon">
                            <span>✔</span>
                        </div>
                        {{ $instruction['text'] }}
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Right Image Section -->
        <div class="col-12 col-lg-6 eligibility-image d-flex align-items-center justify-content-center">
            <img src="{{ asset('images/home/eligibility-car-image.png') }}" alt="Eligibility Icon" class="img-fluid">
        </div>
    </div>
</section>


<section class="container mt-5 pt-5">

 <div style="display: flex; flex-wrap: wrap; gap: 85px;">

        <div style="flex: 2; min-width: 300px;">
        <p style="
        color: #000000;
        font-size: 29px;
        font-weight: 700;
        line-height: 24.2px;
        ">What documents required for <span id="bankName4"></span> car finance</p>
            <ul style="font-size: 14px; font-weight: 400;">
                @foreach($instructions as $instruction)
                    <li style="display: flex; align-items: center; gap: 4px; line-height: 17px;">
                    <span style="font-size: 28px;">•</span> 
                        {{ $instruction['text'] }}
                    </li>
                @endforeach
            </ul>
        </div>
		<div style="flex: 1.3; min-width: 300px;">
        <img src="{{ asset('images/car-keys.png') }}" alt="Payday Icon" width="100%" height="350px">
        </div>

    </div>
</section>

<section class="container mt-5 mb-5">
		<div class="mt-5 pt-3">
			<h5 class="text-success font-bols fw-bold pb-0 text-center mt-5"><span class="fw-bold">FAQS</span></h5>
			<h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">Find what you want to know about Car Financing</h2>

			<div class="accordion mt-4 faq-section" id="accordionExample">
				@foreach($accordionItems as $index => $item)
					<div class="accordion-item border-0">
						<div class="accordion-header d-flex align-items-center justify-content-between p-3 shadow-sm"
							data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}"
							aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}"
							style="cursor: pointer; background: white; border-radius: 8px; margin-bottom: 12px;">

							<div class="d-flex flex-column w-100">
								<span
									style="font-size: 14px; font-weight: 600; line-height: 17px;">{{ $item['title'] }}</span>

								<!-- Content is inside the same div -->
								<div id="collapse{{ $index }}"
									class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}">
									<p class="mt-2 mb-0" style="font-size: 14px; font-weight: 400; color: #222;">
										{{ $item['content'] }}</p>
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
		</div>
	</section>

</div>
@endsection
@section('before_scripts')
@parent
@section('before_scripts')

@parent
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);

        // Get the values from URL parameters
        const monthlyInstalment = urlParams.get('monthlyInstalment');
        const depositAmount = urlParams.get('depositAmount');
        const processingFee = urlParams.get('processingFee');
		const bankName = urlParams.get('bank_name');
		const bankName2 = urlParams.get('bank_name');
		const bankName3 = urlParams.get('bank_name');
		const bankName4 = urlParams.get('bank_name');
        const bankLogo = urlParams.get('bankLogo');

        // Pre-fill the relevant fields
        if (monthlyInstalment) {
            document.querySelector(".finance-details span.px-1").textContent = `PKR ${monthlyInstalment}`;
        }
        if (depositAmount) {
            document.querySelectorAll(".finance-details span.px-1")[1].textContent = `PKR ${depositAmount}`;
        }
        if (processingFee) {
            document.querySelectorAll(".finance-details span.px-1")[2].textContent = `PKR ${processingFee}`;
        }
        if (bankLogo) {
            const logoElement = document.querySelector('img[alt="Bank Logo"]');
            if (logoElement) {
                logoElement.src = bankLogo;
            }
        }
		if (bankName) {
            const bankNameElement = document.getElementById("bankName"); 
            if (bankNameElement) {
                bankNameElement.textContent = bankName;
            }
        }
		if (bankName2) {
            const bankNameElement = document.getElementById("bankName2"); 
            if (bankNameElement) {
                bankNameElement.textContent = bankName2;
            }
        }
		if (bankName3) {
            const bankNameElement = document.getElementById("bankName3"); 
            if (bankNameElement) {
                bankNameElement.textContent = bankName3;
            }
        }
		if (bankName4) {
            const bankNameElement = document.getElementById("bankName4"); 
            if (bankNameElement) {
                bankNameElement.textContent = bankName4;
            }
        }


	  // Fetch bank details from API
	  fetch('https://api.wisemarket.com.pk/api/v3/banks')
        .then(response => response.json())
        .then(data => {
            if (data.data && Array.isArray(data.data)) {
                const selectedBank = data.data.find(bank => bank.title == bankName);
                if (selectedBank) {
                    document.getElementById("bankName").textContent = selectedBank.title;
					document.querySelector(".kibor").textContent = `${selectedBank.kibor}` + '%';
					document.querySelector(".finance").textContent = `${selectedBank.finance}`+ '%';
					document.querySelector(".insurance").textContent = `${selectedBank.insurance}`+ '%';
                }
            }
        })
        .catch(error => console.error('Error fetching bank data:', error));

    });

</script>

@endsection


@endsection

@section('after_scripts')
@endsection