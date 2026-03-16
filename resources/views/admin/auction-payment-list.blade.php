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
                    <h3 class="mb-0">Auction Payments</h3>
                    <form method="GET" action="{{ route('auction.payments') }}" class="mb-0">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search by Name, Email, Transaction ID, etc." value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">Search</button>
                            <a href="{{ route('auction.payments') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-hover table-condensed">
                        <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-end">Phone Number</th>
                            <th>Chassis Number</th>
                            <th>Payment Method</th>
                            <th>Payment Status</th>
                            <th>Order Date</th>
                            <th>ASV Quota</th>
                            <th>Transaction Number</th>
                            <th>First Image</th>
                            <th>Second Image</th>
                            <th>Email Receipt</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($auctionPayment as $key => $auction)
                            @php
                                $statusColor = [
                                    'paid' => 'green',
                                    'pending' => 'orange',
                                ];
                            @endphp
                            <tr>
                                <th scope="row">{{ $auction['transaction_id'] }}</th>
                                <td>{{ $auction['name'] }}</td>
                                <td>{{ $auction['email'] }}</td>
                                <td>{{ $auction['phone_number'] }}</td>
                                <td>
                                <a href="{{ url('/auction-sheet-pdf/' . $auction['chassis_number'] . '/' . $auction['auction_id']) }}"
                                download target="_blank"
                                    style="color: green; text-decoration: none; font-weight: bold;">
                                        {{ $auction['chassis_number'] }}
                                    </a>
                                </td>
                                <td>{{ $auction['payment_method'] }}</td>
                                <td>
                                    @if ($auction['payment_status'] === 'pending' && $auction['payment_method'] === 'bank_transfer')
                                        <span style="color: {{ $statusColor[$auction['payment_status']] ?? 'black' }}; font-weight: bold;">
                                            {{ $auction['payment_status'] }}
                                        </span>
                                    @else
                                        <span style="color: {{ $statusColor[$auction['payment_status']] ?? 'black' }}; font-weight: bold;">
                                            {{ $auction['payment_status'] }}
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $auction['created_at'] }}</td>
                                <td>
                                    @if($auction['auction_sheet_quota_id'])
                                    Yes
                                    @else
                                     No
                                    @endif
                                </td>
                                <td>{{ $auction['transaction_number'] }}</td>
                                <td>
                                    @if (!empty($auction['image1']))
                                        <img src="{{ asset($auction['image1']) }}" width="100" height="100" onclick="openImage('{{ asset($auction['image1']) }}')" style="cursor: pointer;" alt="First Image">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td>
                                    @if (!empty($auction['image2']))
                                        <img src="{{ asset($auction['image2']) }}" width="100" height="100" onclick="openImage('{{ asset($auction['image2']) }}')" style="cursor: pointer;" alt="Second Image">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $emailButtonLabel = ($auction['email_count'] ?? 0) >= 1 ? 'Send Email Again' : 'Send Email';
                                        $isPaid = $auction['payment_status'] === 'paid';
                                    @endphp
                                    <button
                                        class="btn btn-sm btn-primary"
                                        onclick="sendEmail('{{ $auction['id'] }}')"
                                        {{ !$isPaid ? 'disabled' : '' }}>
                                        {{ $emailButtonLabel }}
                                    </button>
                                </td>
                                <td>
                                    @if ($auction['payment_status'] === 'pending' && $auction['payment_method'] === 'bank_transfer')
{{--                                        <a href="javascript:void(0);"--}}
{{--                                           onclick="confirmPayment({{ $auction['id'] }})"--}}
{{--                                           class="badge bg-warning text-dark">--}}
{{--                                             (Click to Confirm)--}}
{{--                                        </a>--}}
                                        <button class="btn btn-sm btn-warning"
                                                onclick="confirmPayment('{{ $auction['id'] }}')">
                                            Acept
                                        </button>
                                        <button class="btn btn-sm btn-danger"
                                                onclick="rejectPayment('{{ $auction['id'] }}')">
                                            Reject
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $auctionPayment->appends(request()->input())->links() }}
                    </div>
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
        function confirmPayment(auctionId) {
            if (confirm("Are you sure you want to mark this payment as 'Paid'?")) {
                fetch("{{ route('confirm.payment') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ id: auctionId })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        location.reload(); 
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("An unexpected error occurred. Please try again.");
                });
            }
        }


        function sendEmail(auctionId) {
            if (confirm("Send email receipt for this transaction?")) {
                fetch("{{ route('send.email.receipt') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ id: auctionId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => console.error("Error:", error));
            }
        }
        function rejectPayment(auctionId) {
            if (confirm("Are you sure you want to mark this payment as 'Rejected'?")) {
                fetch("{{ route('reject.payment') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ id: auctionId })
                })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        if (data.success) {
                            location.reload();
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        alert("An unexpected error occurred. Please try again.");
                    });
            }
        }

    </script>
@endsection
