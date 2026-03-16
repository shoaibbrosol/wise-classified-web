@extends('front.layouts.master')

@section('before_styles')
    {{-- Bootstrap CSS CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endsection

@section('content')

    <!-- Popup Modal -->
    @if ($popup)
        <div class="modal fade" style="background:white;" id="popupErrorModal" tabindex="-1"
            aria-labelledby="popupErrorModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-center p-4 border-0">
                    <div class="modal-body">
                        <img src="{{ asset('images/rafiki.png') }}" alt="Oops" class="mb-3" style="max-width: 120px;">
                        <h1 class="fw-bold text-dark" style="font-size: 40px !important;">Currently unavailable!</h1>
                        <p class="mb-4">
                            Service is currently unavailable. Please contact our helpline at <a
                                href="tel:+9242111109473">042 1111 09473</a> to get your auction sheet report.
                        </p>
                        <a href="{{ url('/') }}" class="btn btn-success px-4">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (session()->has('flash_notification'))
        @include('front.common.spacer')
        @php
            $paddingTopExists = true;
        @endphp
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @include('flash::message')
                </div>
            </div>
        </div>
        @php
            session()->forget('flash_notification.message');
        @endphp
    @endif

    <div class="main-container">
        <div class="container">
            <section>

                @if (isset($error) && !empty($error) && !$popup)
                    <div class="alert alert-danger">
                        {{ implode(', ', $error) }}
                    </div>
                @elseif(empty($chassis_list) && !$popup)
                    <div class="alert alert-warning" style="margin-top:20px;">
                        No auction sheet found for the given chassis number.
                    </div>
                @else
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">Chassis number</th>
                                <th scope="col">Maker</th>
                                <th scope="col">Model</th>
                                <th scope="col">Color</th>
                                <th scope="col">Year</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($chassis_list as $list)
                                @php
                                    $parsedUrl = parse_url(@$list['info']);
                                    parse_str($parsedUrl['query'], $queryParams);
                                    $id = $queryParams['id'] ?? null;
                                @endphp
                                <tr onclick="window.location.href='{{ url('/auctionreport?chassis=' . request()->chassis . '&auction_id=' . $id) }}'"
                                    style="cursor: pointer;">
                                    <th scope="row">
                                        <img style="max-width: 200px; max-height: 100px"
                                            src="{{ url('/auction-sheet-proxy-image?url=' . urlencode($list['chassis_image'])) }}"
                                            alt="Chassis Image" width="100" height="100" />
                                    </th>
                                    <td>
                                        <a
                                            href="{{ '/auctionreport?chassis=' . request()->chassis . '&auction_id=' . $id }}">
                                            {{ @$list['details']['maker'] }}
                                        </a>
                                    </td>
                                    <td>
                                        <a
                                            href="{{ '/auctionreport?chassis=' . request()->chassis . '&auction_id=' . $id }}">
                                            {{ @$list['details']['model'] }}
                                        </a>
                                    </td>
                                    <td>
                                        <a
                                            href="{{ '/auctionreport?chassis=' . request()->chassis . '&auction_id=' . $id }}">
                                            {{ @$list['details']['color'] }}
                                        </a>
                                    </td>
                                    <td>
                                        <a
                                            href="{{ '/auctionreport?chassis=' . request()->chassis . '&auction_id=' . $id }}">
                                            {{ @$list['details']['year'] }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>
        </div>
    </div>

@endsection


@section('after_scripts')
    {{-- Bootstrap JS CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if ($popup)
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var errorModal = new bootstrap.Modal(document.getElementById('popupErrorModal'));
                errorModal.show();
            });
        </script>
    @endif
@endsection
