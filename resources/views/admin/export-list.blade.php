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
    @php
        $user = auth('sanctum')->user();
    @endphp
    <style>
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-btn {
            padding: 8px 16px;
            cursor: pointer;
            background-color: #3490dc;
            color: white;
            border: none;
            border-radius: 4px;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 160px;
            box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 10px 14px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown.show .dropdown-content {
            display: block;
        }
    </style>
    {{-- Default box --}}
    <div class="row">
        <div class="col-12">

            <div class="card rounded">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Export List</h3>
                    <div class="dropdown" id="simpleDropdown">
                        <button class="dropdown-btn">Export</button>
                        <div class="dropdown-content">
                            <a href="#" id="exportPdf">Export as PDF</a>
                            <a href="#" id="exportJson">Export as JSON</a>
                            <a href="#" id="exportTxt">Export as Txt</a>
                            <a href="#" id="exportDoc">Export as Docx</a>
                        </div>
                    </div>

                </div>

                <div class="card-body table-responsive">
                    <table class="table table-hover table-condensed">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Category / Body Type</th>
                            <th>Make / Brand</th>
                            <th>Model</th>
                            <th>Variant</th>
                            <th>Year</th>
                            <th>Engine Capacity</th>
                            <th>Province</th>
                            <th>City</th>
                            <th>Area</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($ads as $key => $ad)

                            <tr>
                                <th scope="row">{{$key+1 }}</th>
                                <td>{{ $ad->title ?? 'Not Found / Not Available' }}</td>
                                <td>{{ !empty($ad->category_name) ? $ad->category_name : 'Not Found / Not Available' }}</td>
                                <td>
                                    {{ !empty($ad->make) ? $ad->make : 'Not Found / Not Available' }}
                                </td>
                                <td>{{ !empty($ad->model) ? $ad->model : 'Not Found / Not Available' }}</td>
                                <td>{{ $ad->title ?? 'Not Found / Not Available' }}</td>
                                <td>{{ !empty($ad->year) ? $ad->year : 'Not Found / Not Available' }}</td>
                                <td>
                                    {{ !empty($ad->engine_capacity) ? $ad->engine_capacity . 'CC' : 'Not Found / Not Available' }}
                                </td>
                                <td>{{ !empty($ad->province) ? $ad->province : 'Not Found / Not Available'}}</td>
                                <td>{{ !empty($ad->city_name) ? $ad->city_name : 'Not Found / Not Available'}}</td>
                                <td>{{ !empty($ad->area_name) ? $ad->area_name : 'Not Found / Not Available'}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {!! $ads->links() !!}
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Email Input Modal -->
    <div id="emailModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999;">
        <div style="background:#fff; width:300px; margin:100px auto; padding:20px; border-radius:8px; position:relative;">
            <h3>Enter your email</h3>
            <input type="email" id="userEmail" value="{{$user->email}}" placeholder="example@email.com" style="width:100%; padding:8px; margin-top:10px;">
            <div style="margin-top:15px; text-align:right;">
                <button onclick="closeModal()" style="margin-right:10px;">Cancel</button>
                <button id="submitExport">Export</button>
            </div>
        </div>
    </div>

@endsection

@section('after_scripts')

    <script>
        let selectedExportType = null;

        // Dropdown toggle
        document.querySelector('.dropdown-btn').addEventListener('click', function () {
            document.getElementById('simpleDropdown').classList.toggle('show');
        });

        window.addEventListener('click', function (e) {
            if (!e.target.matches('.dropdown-btn')) {
                let dropdowns = document.getElementsByClassName("dropdown");
                for (let i = 0; i < dropdowns.length; i++) {
                    dropdowns[i].classList.remove('show');
                }
            }
        });

        // Add click handlers for export buttons
        ['pdf', 'json', 'txt', 'doc'].forEach(function (type) {
            document.getElementById('export' + capitalize(type)).addEventListener('click', function (e) {
                e.preventDefault();
                selectedExportType = type;
                openModal();
            });
        });

        // Capitalize helper
        function capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        // Modal handlers
        function openModal() {
            document.getElementById('emailModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('emailModal').style.display = 'none';
        }

        // Submit export with email
        document.getElementById('submitExport').addEventListener('click', function () {
            const email = document.getElementById('userEmail').value.trim();
            if (!validateEmail(email)) {
                alert("Please enter a valid email address.");
                return;
            }

            closeModal();

            fetch("{{ route('posts.export') }}", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    type: selectedExportType,
                    email: email
                })
            })
                .then(response => response.json())
                .then(data => {
                    alert(`Your request is in process. You will receive the file via email shortly.`);
                    console.log(data);
                })
                .catch(error => {
                    alert("Something went wrong.");
                    console.error(error);
                });
        });

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
    </script>

@endsection
