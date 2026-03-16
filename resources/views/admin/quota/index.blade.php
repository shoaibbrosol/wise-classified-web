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
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h3 class="m-0">Auction Sheet Quota</h3>
                    <div class="d-flex align-items-center gap-2">
                        <form method="GET" action="{{ route('quota.index') }}" class="d-flex">
                            <input type="text" name="search" class="form-control me-2" placeholder="Search name, email, phone" value="{{ request('search') }}">
                            <button class="btn btn-primary me-2" type="submit">Search</button>
                            <a href="{{ route('quota.index') }}" class="btn btn-secondary me-2">Reset</a>
                        </form>
                        <a href="{{ route('quota.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Create
                        </a>
                    </div>
                </div>



                <div class="card-body table-responsive">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <table class="table table-hover table-condensed">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>email</th>
                            <th>phone</th>
                            <th>Remaining Quota</th>
                            <th>Allocated Quota</th>
                            <th>Valid Date</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($quotas as $key => $quota)
                            <tr>
                                <th scope="row">{{ $key+1 }}</th>
                                <td>{{ $quota->user_snapshot['name'] ?? '-' }}</td>
                                <td>{{ $quota->user_snapshot['email'] ?? '-' }}</td>
                                <td>{{ $quota->user_snapshot['phone'] ?? '-' }}</td>
                                <td>{{ $quota->quota }}</td>
                                <td>{{ $quota->total_quota }}</td>
                                <td>{{ $quota['valid_date'] }}</td>
                                <td>
                                    <a href="{{ route('quota.edit',$quota->id) }}" class="btn btn-primary">
                                        Update
                                    </a>
                                    <a href="{{ route('quota.history',$quota->id) }}" class="btn btn-primary">
                                        History
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {!! $quotas->appends(request()->input())->links() !!}
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('after_scripts')
    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endsection