@php

    $accordionItems = [
        [
            'title' => 'What is a Japanese Auction Sheet?',
            'content' =>
                'The Auction Sheet is a document that includes either an autopsy report or an x-ray of the car. It is given to the buyer together with the vehicle. The car that was discovered at the time of the auction is mentioned in this document, which contains any and all information on the automobile.',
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
                                                        </ul>',
        ],
        [
            'title' => 'How do I pay for this Online Auction Sheet Verification service?',
            'content' =>
                'WiseWheels accepts a number of online payment options such as Easy Paisa, Jazz Cash, bank transfer, Gpay, PayPal, and VISA/Master Credit/Debit Card.',
        ],
        [
            'title' => 'Does WiseWheels Modify the Auction Sheet?',
            'content' =>
                'A big NO! WiseWheels provides the auction sheet as it is, without making any kind of changes or tampering with the official details.',
        ],
        [
            'title' => 'How does WiseWheels facilitate me to get an authentic Japanese Auction Sheet?',
            'content' =>
                'You just have to provide the chassis ID of your Japanese vehicle. Upon verification, you will have to provide the required information and pay a one-time fee to receive the link to the authentic Japanese Auction Sheet via SMS and email.',
        ],
        [
            'title' => 'Do I need to provide any documents for the Auction Sheet?',
            'content' =>
                'No, you don’t have to provide any kind of documents. You just need to share the chassis ID to get access to the Auction Sheet.',
        ],
        [
            'title' => 'What\'s the oldest car I can get an auction sheet for?',
            'content' => 'You can get a verified auction sheet of an imported car from 14 years ago.',
        ],
    ];

@endphp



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

    .form-group {
        margin-bottom: 16px;
        position: relative;
    }

    /* Arrow rotation using Bootstrap collapse state */
    .accordion-header[aria-expanded="true"] .arrow-icon {
        transform: rotate(180deg);
        transition: transform 0.3s ease-in-out;
    }

    .form-file {
        padding: 4px;
        border: 1px solid #dddddd;
        width: 100%;
        border-radius: 5px;
        height: 40px;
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
        accent-color: #1BAB6E;
        /* Brand Primary Color */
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
        background-color: #1BAB6E;
        /* Active background */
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

    .auction-report {
        text-align: center;
        background-color: #f9f9f9;
        padding: 84px 20px 35px 20px;
    }

    .auction-report h2 {
        font-size: 29px;
        font-weight: 700;
        color: #222222;
        line-height: 35.1px;
        margin-bottom: 35px;
    }

    .report-table {
        width: 95%;
        margin: 0 auto;
        overflow: auto;
    }

    .report-row {
        display: grid;
        grid-template-columns: 15% 85%;
        border-bottom: 1px solid #CFCFCF;
        padding: 8px 0;
    }

    .report-cell {
        font-size: 14px;
        font-weight: 400px;
        color: #000000;
        padding: 22px 32px 22px 32px;
        text-align: left;
    }

    .report-cell.heading {
        font-size: 14px;
        font-weight: 700px;
        padding: 22px;
        text-align: left;
        display: flex;
        align-items: center;
        background-color: transparent;
        color: #000000;
        border-right: 2px solid #CFCFCF;
    }

    .report-row:nth-child(odd) {
        background-color: #F8F8F8;
        /* Light grey for odd rows */
    }

    .report-row:nth-child(even) {
        background-color: #FFFFFF;
        /* White for even rows */
    }
</style>

@extends('front.layouts.master')

@section('content')
    <div style="background: #F5F5F5">

        <section
            style="padding: 16px 50px; display: flex; flex-direction: column; align-items: center; justify-content: center; background-image: url('images/auctionbg.jpg'); height: 280px">
            <p style="color: #FFFFFF; font-size: 29px; font-weight: 700; line-height: 35.1px;">Auction Report</p>
            <p style="color: #1BAB6E; font-size: 17px; font-weight: 400; line-height: 20.5px;">How To Read An Auction
                Report</p>
        </section>

        <div class="col-12 col-lg-6" style="margin: auto;">

            <h1
                style="color: #222222; padding-left: 50px; padding-right: 50px; margin-top: 50px; margin-bottom: 34px; font-size: 24px; font-weight: 600; text-align: center; line-height: 29.05px;">
                @if (!$checkQuota)
                    Limited-Time Offer!<br>
                    Get your Auction Report for just <span style="color: #1BAB6E">999 PKR</span> instead of <span
                        style="color: #1BAB6E">1999 PKR!</span><br>
                    Chassis Number: <span style="color: #1BAB6E">{{ $chassis }}</span>
                @else
                    You have allocated {{ $checkQuota->total_quota }} auction verifications.<br>
                    Remaining: {{ $checkQuota->quota }} verifications<br>
                    Expiry Date: {{ $checkQuota->valid_date }}
                @endif
                <br><br> Please fill out the form below:
            </h1>
            <form id="payment-form" method="post" action="{{ url('report-detail') }}" enctype="multipart/form-data">
                @csrf
                <div
                    style="background: white; display: flex; flex-direction: column; align-items: center; padding: 22px; border-radius: 16px;">
                    <h1
                        style="color: #000000; font-size: 17px; font-weight: 600; margin-bottom: 17px; line-height: 20.57px;">
                        Your details
                    </h1>
                    <div class="col-12 col-lg-8">
                        <input type="hidden" name="auction_id" value="{{ request('auction_id') }}">
                        <input type="hidden" name="chassis" value="{{ $chassis }}">
                        <input type="hidden" name="amount" value="999">
                        <div class="form-group">
                            <input name="name" placeholder="Write full name" value="{{ old('name', @$detail->name) }}"
                                id="full-name" class="form-control" type="text" maxlength="25">
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                            <label for="full-name">Full Name<span class="gl-form-asterisk"></span></label>
                        </div>
                        <div class="form-group">
                            <input id="email" name="email" placeholder="name@gmail.com"
                                value="{{ old('email', @$detail->email) }}" class="form-control" type="email">
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                            <label for="email">Email<span class="gl-form-asterisk"></span></label>
                        </div>
                        <div class="form-group">
                            <input id="phone-number" name="number"
                                value="{{ old('number', isset($detail->phone_national) ? str_replace(' ', '', $detail->phone_national) : '') }}"
                                placeholder="0300_______" class="form-control" type="tel" inputmode="numeric"
                                pattern="[0-9]*" minlength="11" maxlength="11">
                            @error('number')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                            <label for="phone-number">Phone<span class="gl-form-asterisk"></span></label>
                        </div>
                    </div>
                </div>
                @if (!$checkQuota)
                    <div
                        style="background: white; display: flex; flex-direction: column; align-items: center; margin-top: 24px; padding: 22px; border-radius: 16px;">
                        <h1
                            style="color: #000000; font-size: 17px; font-weight: 600; margin-bottom: 17px; line-height: 20.57px;">
                            Please select payment method
                        </h1>
                        <div class="col-12 col-lg-8">
                            <div class="payment-options">
                                <div style="position: relative" class="payment-option">
                                    <img src="{{ asset('images/icon/direct-bank.svg') }}" alt="Direct Bank"
                                        style="width: 100%; height: 100%;">
                                    <input style="position: absolute; right: 6px; top: 6px" type="radio" name="payment_method"
                                        value="direct-bank">
                                </div>
{{--                               <div style="position: relative" class="payment-option">--}}
{{--                                   <img src="{{ asset('images/icon/jazzcash.svg') }}" alt="Jazzcash"--}}
{{--                                       style="width: 100%; height: 100%;">--}}
{{--                                   <input style="position: absolute; right: 6px; top: 6px" type="radio" name="payment_method"--}}
{{--                                       value="jazzcash">--}}
{{--                               </div>--}}
                                <div style="position: relative; display: flex; justify-content: center;" class="payment-option">
                                    <img src="{{ asset('images/icon/mcb-logo.png') }}" alt="MCB" style="height: 100%;">
                                    <input style="position: absolute; right: 6px; top: 6px" type="radio" name="payment_method"
                                        value="mcb">
                                </div>
                            </div>
                            <div class="modal fade" id="mcbPaymentModal" tabindex="-1" aria-labelledby="mcbPaymentModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="mcbPaymentModalLabel">MCB Secure Payment</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div id="mcb-checkout-container"></div>
                                            <div id="mcb-error" class="text-danger" style="display: none;"></div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="card-input-section" style="display: none;" class="mt-2">
                                <div id="jazzcash-fields" style="display: none;">
                                    <div class="form-group">
                                        <input placeholder="Enter last 6 digits of CNIC" value="{{ old('cnic') }}" name="cnic"
                                            id="cnic" class="form-control" type="text" minlength="6" maxlength="6">
                                        <label for="cnic">CNIC<span class="gl-form-asterisk"></span></label>
                                    </div>
                                    <div class="form-group">
                                        <input id="jazzcash-number" name="phone_number" value="{{ old('phone_number') }}"
                                            placeholder="0300_______" class="form-control" type="tel" inputmode="numeric"
                                            pattern="[0-9]*" minlength="11" maxlength="11">
                                        <label for="jazzcash-number">Jazzcash Number<span
                                                class="gl-form-asterisk"></span></label>
                                    </div>
                                </div>
                                <div id="direct-bank-fields" style="display: none;">
                                    <div class="card p-3 mb-3"
                                        style="background-color: #D3F9E9; border-left: 5px solid #1BAB6E;">
                                        <h5 class="mb-2"><strong>Bank: UBL</strong></h5>
                                        <p class="mb-1">Account Title: <strong>OZ TECHWORK (PRIVATE) LIMITED</strong></p>
                                        <p class="mb-1">Branch Code: <strong>1937</strong></p>
                                        <p class="mb-0">Account#: <strong>PK38 UNIL 0109 0003 1607 4799</strong></p>
                                    </div>
                                    <div class="form-group">
                                        <input placeholder="Upload Image" id="first-image" name="first_image" class="form-file"
                                            type="file" accept="image/*">
                                        @error('first_image')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input placeholder="Upload Image" id="second-image" name="second_image"
                                            class="form-file" type="file" accept="image/*">
                                        @error('second_image')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input id="transaction-number" name="transaction_number"
                                            value="{{ old('transaction_number') }}" placeholder="Enter Transaction Number"
                                            class="form-control" type="text">
                                        <label for="transaction-number">Transaction Number<span
                                                class="gl-form-asterisk"></span></label>
                                    </div>
                                </div>
                                <div id="mcb-message" style="display: none;">
                                    <div class="card p-3 mb-3"
                                        style="background-color: #D3F9E9; border-left: 5px solid #1BAB6E;">
                                        <p class="mb-1"><strong>Please click Proceed to continue</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <input type="hidden" name="quota_id" value="{{ $checkQuota->id }}">
                @endif
                <button class="ladda-button" data-style="expand-middle" type="submit"
                    style="background: #1BAB6E; border-radius: 8px; color: white; border: none; padding: 17px 99px; display: flex; margin: 33px auto 0 auto;">
                    Submit
                </button>
            </form>
        </div>
        <section class="container mt-5 mb-5">
            <h2 style="
                                                        color: #00B67A;
                                                        font-size: 14px;
                                                        font-weight: 700;
                                                        line-height: 17px;
                                                        text-align: center;
                                                        ">
                FAQS</h2>
            <p style="
                                                        color: #000000;
                                                        font-size: 29px;
                                                        font-weight: 700;
                                                        line-height: 35.1px;
                                                        text-align: center;
                                                        ">
                Find what you want to know about Auction Sheet Verification</p>

            <div class="accordion mt-4" id="accordionExample">
                @foreach ($accordionItems as $index => $item)
                    <div class="accordion-item border-0">
                        <div class="accordion-header d-flex align-items-center justify-content-between p-3 shadow-sm"
                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}"
                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}"
                            style="cursor: pointer; background: white; border-radius: 8px; margin-bottom: 12px;">

                            <div class="d-flex flex-column w-100">
                                <span style="font-size: 14px; font-weight: 600; line-height: 17px;">{{ $item['title'] }}</span>

                                <!-- Content is inside the same div -->
                                <div id="collapse{{ $index }}"
                                    class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}">
                                    <p class="mt-2 mb-0" style="font-size: 14px; font-weight: 400; color: #222;">
                                        {!! $item['content'] !!}
                                    </p>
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
    @section('after_scripts')
        <script src="{{ asset('assets/plugins/ladda/spin.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/ladda/ladda.min.js') }}"></script>
        <script
            src="{{ config('mcb.mode') === 'sandbox' ? 'https://test-mcbpk.mtf.gateway.mastercard.com/static/checkout/checkout.min.js' : 'https://mcbpk.gateway.mastercard.com/static/checkout/checkout.min.js' }}"
            data-error="errorCallback" data-cancel="cancelCallback"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const paymentOptions = document.querySelectorAll(".payment-option");
                const directBankFields = document.getElementById("direct-bank-fields");
                const mcbBankFields = document.getElementById("mcb-message");
                const jazzcashFields = document.getElementById("jazzcash-fields");
                const cardInputSection = document.getElementById("card-input-section");
                const form = document.getElementById("payment-form");
                const mcbModal = new bootstrap.Modal(document.getElementById('mcbPaymentModal'));
                const mcbError = document.getElementById('mcb-error');
                const mcbCheckoutContainer = document.getElementById('mcb-checkout-container');
                const submitBtn = document.querySelector('.ladda-button');

                // Handle query parameters for callback
                const urlParams = new URLSearchParams(window.location.search);
                const resultIndicator = urlParams.get('resultIndicator');
                const sessionVersion = urlParams.get('sessionVersion');
                const checkoutVersion = urlParams.get('checkoutVersion');
                const transactionId = sessionStorage.getItem('mcbTransactionId') || urlParams.get('transactionId');

                if (resultIndicator && sessionVersion && checkoutVersion && transactionId) {
                    const data = {
                        transactionId: transactionId,
                        resultIndicator: resultIndicator,
                        sessionVersion: sessionVersion,
                        checkoutVersion: checkoutVersion,
                    };

                    fetch('{{ route('mcb.update-payment-status') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(data),
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success' || data.message === 'true') {
                                sessionStorage.clear();
                                window.location.href = data.redirect;
                            } else {
                                mcbError.style.display = "block";
                                mcbError.textContent = data.message || 'Payment verification failed.';
                                setTimeout(() => {
                                    window.location.href = '{{ route('auctionsheet.failed') }}';
                                }, 2000);
                            }
                        })
                        .catch(error => {
                            mcbError.style.display = "block";
                            mcbError.textContent = 'Error verifying payment: ' + error.message;
                            console.error('MCB Verification Error:', error);
                            setTimeout(() => {
                                window.location.href = '{{ route('auctionsheet.failed') }}';
                            }, 2000);
                        });
                }

                function clearSession() {
                    sessionStorage.clear();
                    sessionStorage.removeItem('mcbSessionId');
                    sessionStorage.removeItem('mcbTransactionId');
                    sessionStorage.removeItem('mcbSuccessIndicator');
                    mcbCheckoutContainer.innerHTML = '';
                    console.log('Session cleared selectively');
                }
                console.log('PIM-SESSION-ID before configure:', sessionStorage.getItem('mcbSessionId'));

                function errorCallback(error) {
                    mcbError.style.display = "block";
                    mcbError.textContent = 'Payment error: ' + (error.message || JSON.stringify(error));
                    console.error('Checkout.js Error:', error);
                    clearSession();
                }

                function cancelCallback() {
                    mcbModal.hide();
                    mcbError.style.display = "block";
                    mcbError.textContent = 'Payment was cancelled.';
                    console.log('Payment cancelled');
                    clearSession();
                }

                mcbModal._element.addEventListener('hidden.bs.modal', clearSession);

                // Set default payment option
                const defaultRadio = document.querySelector("input[value='direct-bank']");
                if (defaultRadio) {
                    defaultRadio.checked = true;
                    directBankFields.style.display = "block";
                    cardInputSection.style.display = "block";
                    defaultRadio.closest(".payment-option").classList.add("active");
                    submitBtn.textContent = "Submit"; // Default button text
                }

                function handlePaymentOptionChange(selectedRadio) {
                    paymentOptions.forEach(option => option.classList.remove("active"));
                    jazzcashFields.style.display = "none";
                    directBankFields.style.display = "none";
                    mcbBankFields.style.display = "none";
                    cardInputSection.style.display = "none";

                    selectedRadio.closest(".payment-option").classList.add("active");

                    // Update button text based on payment method
                    if (selectedRadio.value === "mcb") {
                        submitBtn.textContent = "Proceed";
                        mcbBankFields.style.display = "block";
                        cardInputSection.style.display = "block";
                    } else {
                        submitBtn.textContent = "Submit";
                        if (selectedRadio.value === "jazzcash") {
                            jazzcashFields.style.display = "block";
                            cardInputSection.style.display = "block";
                        } else if (selectedRadio.value === "direct-bank") {
                            directBankFields.style.display = "block";
                            cardInputSection.style.display = "block";
                        }
                    }
                }

                function showError(inputId, message) {
                    const inputField = document.getElementById(inputId);
                    let errorSpan = document.getElementById(inputId + "-error");
                    if (!errorSpan) {
                        errorSpan = document.createElement("small");
                        errorSpan.id = inputId + "-error";
                        errorSpan.style.color = "red";
                        errorSpan.style.display = "block";
                        inputField.parentNode.appendChild(errorSpan);
                    }
                    errorSpan.textContent = message;
                }

                function clearErrors() {
                    document.querySelectorAll("small[id$='-error']").forEach(error => error.remove());
                    mcbError.style.display = "none";
                    mcbError.textContent = "";
                }

                function validateForm() {
                    const selectedPayment = document.querySelector("input[name='payment_method']:checked");
                    if (!selectedPayment) return true;

                    let isValid = true;
                    clearErrors();

                    const phoneNumber = document.getElementById("phone-number");
                    if (!phoneNumber.value.trim()) {
                        showError("phone-number", "Phone number is required.");
                        isValid = false;
                    } else if (phoneNumber.value.trim().length !== 11) {
                        showError("phone-number", "Phone number must be exactly 11 digits.");
                        isValid = false;
                    }

                    if (selectedPayment.value === "direct-bank") {
                        const firstImage = document.getElementById("first-image");
                        const secondImage = document.getElementById("second-image");
                        const transactionNumber = document.getElementById("transaction-number");
                        const validTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];

                        if (firstImage.files.length === 0) {
                            showError("first-image", "First image is required.");
                            isValid = false;
                        } else if (!validTypes.includes(firstImage.files[0].type)) {
                            showError("first-image", "Only image files (JPEG, PNG, GIF, WebP) are allowed.");
                            firstImage.value = "";
                            isValid = false;
                        }

                        if (secondImage.files.length === 0) {
                            showError("second-image", "Second image is required.");
                            isValid = false;
                        } else if (!validTypes.includes(secondImage.files[0].type)) {
                            showError("second-image", "Only image files (JPEG, PNG, GIF, WebP) are allowed.");
                            secondImage.value = "";
                            isValid = false;
                        }

                        if (!transactionNumber.value.trim()) {
                            showError("transaction-number", "Transaction number is required.");
                            isValid = false;
                        }
                    }

                    if (selectedPayment.value === "jazzcash") {
                        const cnic = document.getElementById("cnic");
                        const phoneNumber = document.getElementById("jazzcash-number");

                        if (!/^\d{6}$/.test(cnic.value.trim())) {
                            showError("cnic", "CNIC must be exactly 6 digits.");
                            isValid = false;
                        }

                        if (!phoneNumber.value.trim()) {
                            showError("jazzcash-number", "JazzCash number is required.");
                            isValid = false;
                        } else if (phoneNumber.value.trim().length !== 11) {
                            showError("jazzcash-number", "JazzCash number must be exactly 11 digits.");
                            isValid = false;
                        }
                    }

                    return isValid;
                }

                function addInputListeners(inputId) {
                    const inputField = document.getElementById(inputId);
                    if (inputField) {
                        inputField.addEventListener("input", () => clearError(inputId));
                        inputField.addEventListener("change", () => clearError(inputId));
                    }
                }

                ["first-image", "second-image", "transaction-number", "cnic", "jazzcash-number", "phone-number"].forEach(addInputListeners);

                paymentOptions.forEach(option => {
                    option.addEventListener("click", function () {
                        const radioInput = this.querySelector("input[type='radio']");
                        radioInput.checked = true;
                        handlePaymentOptionChange(radioInput);
                    });
                });

                function initiateMcbCheckout() {
                    sessionStorage.clear();
                    console.log('Init clear');

                    clearErrors();
                    const formData = new FormData(form);
                    const data = {
                        name: formData.get('name'),
                        email: formData.get('email'),
                        number: formData.get('number'),
                        chassis: formData.get('chassis'),
                        amount: formData.get('amount'),
                        auction_id: formData.get('auction_id'),
                    };

                    if (!data.name || !data.email || !/^\d{11}$/.test(data.number) || !data.chassis || !data.amount) {
                        mcbError.style.display = "block";
                        mcbError.textContent = "Please fill out all required fields correctly.";
                        return;
                    }

                    fetch('{{ route('mcb.process') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(data),
                    })
                        .then(response => {
                            console.log('MCB Process Response Status:', response.status);
                            return response.json();
                        })
                        .then(data => {
                            console.log('MCB Process Response Data:', data);
                            if (data.status === 'success') {
                                sessionStorage.setItem('mcbSessionId', data.sessionId);
                                sessionStorage.setItem('mcbTransactionId', data.transactionId);
                                sessionStorage.setItem('mcbSuccessIndicator', data.successIndicator);
                                initMcbCheckout(data.sessionId, data.transactionId, data.merchantId);
                                mcbModal.show();
                            } else {
                                mcbError.style.display = "block";
                                mcbError.textContent = data.message || 'Failed to initiate payment.';
                                clearSession();
                            }
                        })
                        .catch(error => {
                            console.error('MCB Process Fetch Error:', error);
                            mcbError.style.display = "block";
                            mcbError.textContent = 'Error initiating payment: ' + error.message;
                            clearSession();
                        });
                }

                function initMcbCheckout(sessionId, transactionId, merchantId) {
                    if (!window.Checkout) {
                        mcbError.style.display = "block";
                        mcbError.textContent = 'Checkout.js script not loaded. Please try again later.';
                        console.error('Checkout.js not loaded');
                        clearSession();
                        return;
                    }

                    try {
                        Checkout.configure({
                            session: {
                                id: sessionId
                            }
                        });
                        mcbModal._element.addEventListener('shown.bs.modal', function () {
                            mcbCheckoutContainer.innerHTML = '';
                            Checkout.showEmbeddedPage('#mcb-checkout-container');
                        }, {
                            once: true
                        });
                    } catch (error) {
                        mcbError.style.display = "block";
                        mcbError.textContent = 'Error loading payment form: ' + error.message;
                        console.error('MCB Checkout.js Error:', error);
                        clearSession();
                    }
                }

                form.addEventListener("submit", function (event) {
                    event.preventDefault();
                    submitBtn.disabled = true;
                    const laddaBtn = Ladda.create(submitBtn);
                    laddaBtn.start();

                    setTimeout(() => {
                        submitBtn.disabled = false;
                        laddaBtn.stop();
                    }, 5000);

                    const selectedPayment = document.querySelector("input[name='payment_method']:checked");
                    if (selectedPayment && selectedPayment.value === 'mcb') {
                        if (validateForm()) {
                            initiateMcbCheckout();
                        } else {
                            laddaBtn.stop();
                            submitBtn.disabled = false;
                        }
                    } else {
                        if (validateForm()) {
                            form.submit();
                        } else {
                            laddaBtn.stop();
                            submitBtn.disabled = false;
                        }
                    }
                });


                const checkedRadio = document.querySelector("input[name='payment_method']:checked") || defaultRadio;
                if (checkedRadio) {
                    checkedRadio.checked = true;
                    handlePaymentOptionChange(checkedRadio);
                }
            });
        </script>
    @endsection