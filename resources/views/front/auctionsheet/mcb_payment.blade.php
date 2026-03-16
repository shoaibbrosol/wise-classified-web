<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MCB Secure Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            width: 100%;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header img {
            max-width: 100px;
        }

        #mcb-checkout-container {
            min-height: 400px;
        }

        #mcb-error {
            color: red;
            margin-top: 10px;
            text-align: center;
            display: none;
        }

        .spinner {
            display: none;
            text-align: center;
            margin: 20px 0;
        }

        .spinner img {
            width: 40px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('images/icon/mcb-logo.png') }}" alt="MCB Logo">
            <h2>MCB Secure Payment</h2>
        </div>
        <div id="mcb-checkout-container"></div>
        <div id="mcb-error"></div>
        <div class="spinner" id="spinner">
            <img src="{{ asset('images/spinner.gif') }}" alt="Loading...">
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script
        src="{{ config('mcb.mode') === 'sandbox' ? 'https://test-mcbpk.mtf.gateway.mastercard.com/static/checkout/checkout.min.js' : 'https://mcbpk.gateway.mastercard.com/static/checkout/checkout.min.js' }}"
        data-error="errorCallback" data-cancel="cancelCallback"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            sessionStorage.clear();
            const sessionId = '{{ $sessionId }}';
            const transactionId = '{{ $transactionId }}';
            const merchantId = '{{ $merchantId }}';
            const successIndicator = '{{ $successIndicator }}';
            const mcbError = document.getElementById('mcb-error');
            const spinner = document.getElementById('spinner');

            sessionStorage.setItem('mcbSessionId', sessionId);
            sessionStorage.setItem('mcbTransactionId', transactionId);
            sessionStorage.setItem('mcbSuccessIndicator', successIndicator);

            const showSpinner = () => { spinner.style.display = 'block'; mcbError.style.display = 'none'; };
            const hideSpinner = () => { spinner.style.display = 'none'; };

            const errorCallback = () => {
                hideSpinner();
                sessionStorage.clear();
                mcbError.style.display = 'block';
                mcbError.textContent = 'Payment error';
                setTimeout(() => {
                    window.location.href = '{{ route('auctionsheet.failed', ['message' => 'false', 'chassis' => 'N/A', 'transactionId' => $transactionId]) }}';
                }, 2000);
            };

            const cancelCallback = () => {
                hideSpinner();
                sessionStorage.clear();
                mcbError.style.display = 'block';
                mcbError.textContent = 'Payment cancelled';
                setTimeout(() => {
                    window.location.href = '{{ route('auctionsheet.failed', ['message' => 'false', 'chassis' => 'N/A', 'transactionId' => $transactionId]) }}';
                }, 2000);
            };

            const initCheckout = () => {
                showSpinner();
                Checkout.configure({
                    session: { id: sessionId },
                    merchant: merchantId,
                    interaction: {
                        merchant: {
                            name: "{{ config('app.name', 'WiseWheels') }}",
                            url: "{{ config('app.url', 'https://yourdomain.com') }}"
                        }
                    }
                });
                Checkout.showEmbeddedPage('#mcb-checkout-container');
                hideSpinner();
            };

            const urlParams = new URLSearchParams(window.location.search);
            const resultIndicator = urlParams.get('resultIndicator');
            const sessionVersion = urlParams.get('sessionVersion');
            const checkoutVersion = urlParams.get('checkoutVersion');

            if (resultIndicator && sessionVersion && checkoutVersion) {
                showSpinner();
                fetch('{{ route('mcb.update-payment-status') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ transactionId, resultIndicator, sessionVersion, checkoutVersion }),
                })
                    .then(res => res.json())
                    .then(data => {
                        hideSpinner();
                        sessionStorage.clear();
                        window.location.href = data.redirect;
                    })
                    .catch(error => {
                        hideSpinner();
                        sessionStorage.clear();
                        mcbError.style.display = 'block';
                        mcbError.textContent = 'Failed to update payment status';
                        console.error('Error:', error);
                    });
            } else {
                initCheckout();
            }
        });
    </script>
</body>

</html>