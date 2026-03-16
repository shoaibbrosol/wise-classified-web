@extends('front.layouts.master')

@section('content')

 <div style="display: flex; flex-direction: column; justify-content: center; align-items: center">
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

@endsection