


@php

    $items = [
        ['text' => 'Original Auction Sheet Paper'],
        ['text' => 'Verified Report'],
        ['text' => 'Keeping Fraud at Buy'],
        ['text' => 'Car’s History'],
    ];
	$Auctionitems = [
			['text' => 'Up to 50% cheaper than other providers'],
			['text' => 'Up to 50% cheaper than other providers'],
			['text' => 'Up to 50% cheaper than other providers'],
			['text' => 'Up to 50% cheaper than other providers'],
		];

	$steps = [
    ['id' => '01', 'text' => 'Enter the car’s chassis number'],
    ['id' => '02', 'text' => 'Pay a one-time fee'],
    ['id' => '03', 'text' => 'Provide the required information'],
    ['id' => '04', 'text' => 'Receive verified car auction sheet via SMS or Email'],
];

$instructions = [
        ['id' => '01', 'text' => 'Get verified in minutes by Wisewheels'],
        ['id' => '02', 'text' => 'Purchase any Japanese Car without hassle'],
        ['id' => '03', 'text' => 'Avail online auction sheet verification via chassis ID'],
        ['id' => '04', 'text' => '100% authentic vehicle inspection report'],
        ['id' => '05', 'text' => 'Saves money and your precious time'],
        ['id' => '06', 'text' => 'Send confirmation prior completion of the deal'],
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
			font-size: 12px!important;
			font-weight: 600!important;
			padding: 22px;
			border-radius: 25px 0px 0px 25px;
		}

		 .car_btn2 {
			font-size: 12px!important;
			font-weight: 600!important;
			padding: 22px;
			border-radius: 0px 25px 25px 0px;
		}


	.car_btn1, .car_btn2 {
    background-color: white; /* Default background */
    color: black; /* Default text color */
    transition: background-color 0.3s ease-in-out, color 0.3s ease-in-out, filter 0.3s ease-in-out;
	}

	/* Apply background & text color changes only when selected */

	input[type="radio"]:checked + label.car_btn1,
	input[type="radio"]:checked + label.car_btn2 {
		background-color: #1BAB6E;
		color: white;
	}
	input[type="radio"]:checked + label.car_btn1 img,
	input[type="radio"]:checked + label.car_btn2 img {
		filter: brightness(0) invert(1);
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
			max-width: 90px !important;
			width: 100%!important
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
			font-size: 14px;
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
			color: #004d00!important;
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
			font-size: 17px;
			font-weight: bold;
			color: #004d00!important;
		}

		.step-description {
			font-size: 14px;
			color: #666;
		}

		/* Responsive */
		@media (max-width: 768px) {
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
		@media (min-width: 769px) {
			.hero-section-style{
	         margin-bottom:12rem;
			}
			.svg_active{
max-width: 40%;
			}
		}
		@media (max-width: 768px) {
			.hero-section-style{
	         margin-bottom:20rem;
			}
			.svg_active{
max-width: 100%;
			}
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
	font-size: 17px!important
}

.apply-btn:hover {
    background: #169b5a;
}


.hero-section-style{
	padding: 16px 50px; position: relative; align-items: center; text-align: center; background-image: url('images/auctionbg.jpg'); height: 280px
}
</style>
<div class="main-container" id="homepage">

<section class="hero-section-style">
    <h1 class="text-xs mt-5" style="font-size: 29px; font-weight: 700; color: white; line-height: 35.1px;">Financing Packages for you</h1>

    <!-- Form Section -->
    <form class="container">
        <div class="row justify-content-center p-4 p-md-5 custom-padding"
             style="transform: translateY(20px); box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                    background: white; border-radius: 8px;">
            
			<div class="col-12">
    <div class="btn-group w-100 mb-4 svg_active pb-1" role="group">
        <!-- New Car Button -->
        <input type="radio" class="btn-check" name="carType" id="newCar" checked>
        <label class="btn btn-outline-success w-50 car_btn1 d-flex align-items-center justify-content-center gap-2" for="newCar">
            <img src="{{ asset('images/icon/car-icon.svg') }}" alt="car">
            New Car
        </label>

        <!-- Used Car Button -->
        <input type="radio" class="btn-check" name="carType" id="usedCar">
        <label class="btn btn-outline-success w-50 car_btn2 d-flex align-items-center justify-content-center gap-2" for="usedCar">
            <img src="{{ asset('images/icon/car-icon.svg') }}" alt="car">
            Used Car
        </label>
    </div>
</div>

			
							
			
            <div class="col-12 col-lg-4">
                <div class="mb-3">
                    <div class="form-group">
                        <input placeholder="Car Price" id="amount" class="form-control" 
                               style="max-height: 56px; height: auto; padding: 15px;" type="text" required>
                        <label for="amount">Car Price<span class="gl-form-asterisk"></span></label>
                    </div>
                </div>
            </div>

            <!-- Deposit Select Field -->
            <div class="col-12 col-lg-4">
                <div class="mb-3">
                    <div class="form-group">
                        <select id="deposit" class="form-control" 
                                style="max-height: 56px; height: auto; padding: 15px;" required>
                            <option value="" disabled selected>Select Down Payment</option>
                            <option value="30">30%</option>
                            <option value="35">35%</option>
							<option value="40">40%</option>
                            <option value="45">45%</option>
							<option value="50">50%</option>
                            <option value="55">55%</option>
							<option value="60">60%</option>
                            <option value="65">55%</option>
							<option value="70">70%</option>
                        </select>
                        <label for="deposit">Down Payment<span class="gl-form-asterisk"></span></label>
                    </div>
                </div>
            </div>

            <!-- Tenure Select Field -->
            <div class="col-12 col-lg-4">
                <div class="mb-3">
                    <div class="form-group">
                        <select id="tenure" class="form-control" 
                                style="max-height: 56px; height: auto; padding: 15px;" required>
                            <option value="" disabled selected>Select Loan Tenure</option>
                            <option value="1">1 Year</option>
                            <option value="2">2 Years</option>
							<option value="3">3 Years</option>
                        </select>
                        <label for="tenure">Loan Tenure<span class="gl-form-asterisk"></span></label>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-12 text-center mt-3">
                <button class="fw-bold" style="padding: 14px 48px; font-size: 17px; font-weight: 700; background: #1BAB6E; border-radius: 8px;
                               color: white; border: none; height: 56px;">
                    Calculate
                </button>
            </div>

        </div>
    </form>
</section>

<section class="container my-5" id="financingSection" style="display: none;">
    <div class="row" id="financingContainer">
        <!-- Dynamic Content will be inserted here -->
    </div>
</section>
@include('front.custom-listing.index', ['heading' => 'Popular Financed Cars In Pakistan','subheading' => 'Featured','viewMore' => 'View all featured'])

<section class="container mt-5 mb-5">
		<div class="">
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
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);

        // Get the values from URL parameters
        const amount = urlParams.get('amount');
        const deposit = urlParams.get('deposit');
        const tenure = urlParams.get('tenure');

        // Pre-fill the form with the retrieved values
        if (amount) document.getElementById('amount').value = amount;
        if (deposit) document.getElementById('deposit').value = deposit;
        if (tenure) document.getElementById('tenure').value = tenure;

        // Function to call the API
        const callAPI = () => {
            const amountValue = document.getElementById('amount').value;
            const depositValue = document.getElementById('deposit').value;
            const tenureValue = document.getElementById('tenure').value;

            // Validate form values
            if (!amountValue || !depositValue || !tenureValue) {
                alert("Please fill in all fields before submitting.");
                return;
            }

            const apiUrl = `https://api.wisemarket.com.pk/api/v3/banks/${amountValue}/${depositValue}/${tenureValue}`;
            
            // Fetch the API
            fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);

                const financingSection = document.getElementById('financingSection');
                const financingContainer = document.getElementById('financingContainer');

                if (data.success && data.data.length > 0) {
                    financingContainer.innerHTML = '';
                    data.data.forEach(bank => {
                        const card = `
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="finance-card">
                                    <div class="bank-logo-box">
                                        <img src="https://media.wisemarket.com.pk${bank.image}" alt="${bank.bank_name}" class="bank-logo">
                                    </div>
                                    <div class="finance-details">
                                        <p><img src="{{ asset('images/icon/finance-card-icon-1.svg') }}" class="detail-icon"> 
                                            <span class="font-size-14">Monthly Instalment: </span> 
                                            <span class="px-1 fw-500 monthly-instalment" style="font-size: 17px;">PKR${bank.monthly_instalment}</span>
                                        </p>
                                        <p><img src="{{ asset('images/icon/finance-card-icon-2.svg') }}" class="detail-icon"> 
                                            <span class="font-size-14">Deposit Amount: </span>
                                            <span class="px-1 fw-500 deposit-amount" style="font-size: 17px;">PKR${bank.down_payment}</span>
                                        </p>
                                        <p><img src="{{ asset('images/icon/finance-card-icon-3.svg') }}" class="detail-icon"> 
                                            <span class="font-size-14">Processing Fee: </span> 
                                            <span class="px-1 fw-500 processing-fee" style="font-size: 17px;">PKR${bank.processing_fee}</span>
                                        </p>
                                    </div>
                                    <button class="apply-btn" 
                                            data-monthly-instalment="${bank.monthly_instalment}" 
                                            data-deposit-amount="${bank.down_payment}" 
                                            data-processing-fee="${bank.processing_fee}" 
                                            data-bank-logo="https://media.wisemarket.com.pk${bank.image}">
                                        View Details
                                    </button>
                                </div>
                            </div>
                        `;
                        financingContainer.innerHTML += card;
                    });

                    financingSection.style.display = 'block';

                    document.querySelectorAll('.apply-btn').forEach(button => {
					button.addEventListener('click', function () {
						const monthlyInstalment = this.getAttribute('data-monthly-instalment');
						const depositAmount = this.getAttribute('data-deposit-amount');
						const processingFee = this.getAttribute('data-processing-fee');
						const bankLogo = this.getAttribute('data-bank-logo');
						const bankName = this.closest('.finance-card').querySelector('.bank-logo').alt;
						const newUrl = `/finance-detail?monthlyInstalment=${encodeURIComponent(monthlyInstalment)}&depositAmount=${encodeURIComponent(depositAmount)}&processingFee=${encodeURIComponent(processingFee)}&bankLogo=${encodeURIComponent(bankLogo)}&bank_name=${encodeURIComponent(bankName)}`;
						window.location.href = newUrl;
					});
				});


                } else {
                    financingSection.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing your request.');
                document.getElementById('financingSection').style.display = 'none';
            });
        };

        // Call the API on page load
        callAPI();

        // Allow form resubmission with updated values
        document.querySelector('form.container').addEventListener('submit', function (e) {
            e.preventDefault();
            callAPI();
        });
    });
</script>

@endsection


@section('after_scripts')
@endsection