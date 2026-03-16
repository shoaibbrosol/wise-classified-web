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
                <div class="card-header">
                    <h3>Activity Log</h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-hover table-condensed">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Event</th>
                            <th>message</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($activities as $key => $activity)

                            <tr>
                                <th scope="row">{{ $activity['id'] }}</th>
                                <td>{{ $activity['log_name'] }}</td>
                                <td>{{ $activity['event'] }}</td>
                                <td>
                                    <span data-toggle="tooltip" title="{{ $activity->properties['message'] }}">
                                        {{ Str::limit($activity->properties['message'], 50) }}
                                    </span>
                                </td>
                                <td>{{ $activity['created_at'] }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {!! $activities->links() !!}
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
