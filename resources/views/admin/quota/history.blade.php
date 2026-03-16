@extends('admin.layouts.master')

@section('after_styles')
    {{-- Ladda Buttons (loading buttons) --}}
    <link href="{{ asset('assets/plugins/ladda/ladda-themeless.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        td, th {
            white-space: nowrap; /* Prevent text from wrapping */
            max-width: 150px; /* Adjust width */
            overflow: hidden;
        }
    </style>
@endsection

@section('header')

@endsection

@section('content')
    {{-- Default box --}}
    <div class="row">
        <div class="col-12">

            <div class="card rounded">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="m-0">Auction Sheet Quota History of {{ $quota->user_snapshot['name'] ?? '-' }}</h3>
                    <a href="{{ route('quota.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-hover table-condensed">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Old Quota</th>
                            <th>Quota</th>
                            <th>Valid Date</th>
                            <th>created Date</th>
                            <th>Payment Method</th>
                            <th>Transaction Number</th>
                            <th>First Image</th>
                            <th>Second Image</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($quota->quotaHistory as $key=> $history)
                            <tr>
                                <th scope="row">{{ $key+1 }}</th>
                                <td>{{$history->old_quota }}</td>
                                <td>{{ $history->quota }}</td>
                                <td>{{$history->valid_date }}</td>
                                <td>{{$history->created_at }}</td>
                                <td>{{ $history->payment_method }}</td>
                                <td>{{ $history->transaction_number }}</td>
                                <td>
                                    @if (!empty($history->image1))
                                        <img src="{{ asset($history->image1) }}" width="100" height="100" onclick="openImage('{{ asset($history->image1) }}')" style="cursor: pointer;" alt="First Image">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td>
                                    @if (!empty($history->image2))
                                        <img src="{{ asset($history->image2) }}" width="100" height="100" onclick="openImage('{{ asset($history->image2) }}')" style="cursor: pointer;" alt="Second Image">
                                    @else
                                        No Image
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('after_scripts')
    {{-- Ladda Buttons (loading buttons) --}}
    <script src="{{ asset('assets/plugins/ladda/spin.js') }}"></script>
    <script src="{{ asset('assets/plugins/ladda/ladda.js') }}"></script>

    <script>
        function openImage(src) {
            let imgWindow = window.open("", "_blank");
            imgWindow.document.write('<img src="' + src + '" style="width:100%; height:auto;">');
        }
    </script>
@endsection
