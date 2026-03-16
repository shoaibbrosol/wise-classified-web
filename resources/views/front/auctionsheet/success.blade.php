<style>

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


    <section>
        @if($message == "true")
        <div class="modal-body"
             style="padding: 64px 46px 39px 46px; display: flex; gap: 24px; flex-direction: column; align-items: center;">
            <img src="{{ asset('images/congrats.png') }}" alt="Success"
                 style="width: 163px; height: 89px;">
            <div style="text-align: center">
                <h1 style="font-size: 29px; font-weight: 700; color: black;">Congratulations!</h1>
                <p style="font-size: 14px; font-weight: 400; color: black;">Our Customer Support team will be sending you the auction sheet shortly.
                    If you have any questions or need clarification, please contact us at 042 1111 09473
                </p>
            </div>
            <button
                    onclick="window.location.href = '/auctionsheet'"
                    style="padding: 14px 48px;
                                    background: #1DAB6E;
                                    border-radius: 8px;
                                    color: white;
                                    border: none;
                                    height: 56px;
                                    font-size: 14px;
                                    font-weight: 600;
			"
            >
                Back To Auction Sheet
            </button>
        </div>
        @else
{{--            <div class="modal-body"--}}
{{--                 style="padding: 64px 46px 39px 46px; display: flex; gap: 24px; flex-direction: column; align-items: center;">--}}
{{--                <img src="{{ asset('images/error.webp') }}" alt="Error Image"  style="width: 163px; height: 89px;">--}}

{{--                <div style="text-align: center">--}}
{{--                    <h1 style="font-size: 29px; font-weight: 700; color: red;">Error!</h1>--}}
{{--                    <p style="font-size: 14px; font-weight: 400; color: black;">{{$message}}</p>--}}
{{--                </div>--}}
{{--                <button--}}
{{--                        onclick="window.location.href = '/auctionsheet'"--}}
{{--                        style="padding: 14px 48px;--}}
{{--                                    background: red;--}}
{{--                                    border-radius: 8px;--}}
{{--                                    color: white;--}}
{{--                                    border: none;--}}
{{--                                    height: 56px;--}}
{{--                                    font-size: 14px;--}}
{{--                                    font-weight: 600;--}}
{{--			"--}}
{{--                >--}}
{{--                    Back To Auction Sheet--}}
{{--                </button>--}}
{{--            </div>--}}
        <section
                style="border-radius: 25px; padding: 84px 0 47px 0; display: flex; flex-direction: column; align-items: center; gap: 60px">
            <div style="text-align: center;">
                <h1 style="font-size: 29px; font-weight: 700; color: black;">Payment Failed</h1>
                <p style="font-size: 17px; font-weight: 400; color: #222222;">
                    {{$message}}
                </p>
            </div>
            <img src="{{ asset('images/not-found.png') }}" alt="Success" style="width: 313px; height: 286px;">
            <button
                    onclick="window.location.href = '/auctionreport?id={{$transactionId}}'"
                    style="padding: 14px 48px;
			background: transparent;
			border-radius: 8px;
			border: 1px solid #E1E1E1;
			color: #222222;
			height: 56px;
			font-size: 14px;
			font-weight: 600;
			"
            >
                Retry Payment
            </button>
        </section>

        @endif

    </section>

@endsection

@section('before_scripts')

    @parent

@endsection