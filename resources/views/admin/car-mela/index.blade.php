@extends('admin.layouts.master')

@section('after_styles')
    <style>
        #mImages img { aspect-ratio: 4/3; object-fit: cover; }
        #mSellFields .badge { display: inline-block; padding-inline: .6rem; }
    </style>
@endsection

@section('header')
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card rounded">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Car Mela Event List</h3>
                    <form method="GET" action="{{ route('dashboard-car-mela') }}" class="mb-0">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search by Name, Contact Number, Ride/Chassis Number" value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">Search</button>
                            <a href="{{ route('dashboard-car-mela') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-hover table-condensed">
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Ride/Chassis Number</th>
                            <th>Contact Number</th>
                            <th>Type</th>
                            <th>Make/Model/Variant</th>
                            <th>Inspection Report</th>
                            <th>Auction Report</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($enrolments as $enrol)
                            <tr>
                                <td>
                                    @php
                                        // Build [{small: url, large: url}, ...] from relation
                                        $imgs = $enrol->carPicture
                                            ? $enrol->carPicture->map(function ($p) {
                                                $small = $p->small_path ?? $p->path ?? '';
                                                $large = $p->large_path ?? $p->path ?? $small;
                                                return [
                                                    'small' => url('/').'/'.ltrim($small, '/'),
                                                    'large' => url('/').'/'.ltrim($large, '/'),
                                                ];
                                            })->values()
                                            : collect();
                                    @endphp

                                    <a href="javascript:void(0)" class="open-enrol-modal"
                                       data-customer-name="{{ $enrol->name }}"
                                       data-email="{{ $enrol->email }}"
                                       data-contact-number="{{ $enrol->contact_number }}"
                                       data-type="{{ $enrol->type }}"
                                       data-mmv="{{ trim(($enrol->make ? $enrol->make : '') .' / '.($enrol->model ? $enrol->model : '') .' / '.($enrol->variant ? $enrol->variant : ''), ' /') }}"
                                       data-notes="{{ $enrol->whats_cool ?? '' }}"
                                       data-booking-id="BK-{{ $enrol->id }}"
                                       data-booking-date="{{ optional($enrol->created_at)->format('n/j/Y, g:i:s A') }}"

                                       {{-- Display-only fields --}}
                                       data-chassis="{{ $enrol->chassis_number }}{{ $enrol->ride_number ? ' / '.$enrol->ride_number : '' }}"
                                       data-zero-to-hundred="{{ $enrol->zero_to_hundred ?? '' }}"
                                       data-horsepower="{{ $enrol->horsepower ?? '' }}"
                                       data-top-speed="{{ $enrol->top_speed ?? '' }}"

                                       {{-- Sell-only fields --}}
                                       data-year="{{ $enrol->year_of_manufacture ?? $enrol->year ?? '' }}"
                                       data-engine="{{ $enrol->engine_capacity ?? '' }}"
                                       data-transmission="{{ $enrol->transmission ?? '' }}"
                                       data-mileage="{{ $enrol->mileage ?? '' }}"
                                       data-price="{{ $enrol->price ?? '' }}"

                                       data-images='@json($imgs)'
                                    >{{ $enrol->name }}</a>
                                </td>

                                <td>{{ $enrol->chassis_number }}</td>
                                <td>{{ $enrol->contact_number }}</td>
                                <td>{{ $enrol->type }}</td>
                                <td>{{ $enrol->make }} / {{ $enrol->model }} / {{ $enrol->variant }}</td>
                                <td>
                                    @if($enrol->inspection_report_path)
                                        <a href="{{ asset($enrol->inspection_report_path) }}" target="_blank">
                                            <i class="fa-solid fa-file fa-lg" aria-hidden="true"></i>
                                            <span class="visually-hidden">Open inspection report</span>
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @if($enrol->auction_sheet_report_path)
                                        <a href="{{ asset($enrol->auction_sheet_report_path) }}" target="_blank">
                                            <i class="fa-solid fa-file fa-lg" aria-hidden="true"></i>
                                            <span class="visually-hidden">Open auction report</span>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $enrolments->appends(request()->input())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Details Modal -->
    <div class="modal fade" id="enrolDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-3">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold">Booking Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-4">
                        <!-- LEFT: all textual details -->
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Customer Name</small>
                                    <div class="fw-semibold" id="mCustomerName">—</div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Email</small>
                                    <div class="fw-semibold" id="mEmail">—</div>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-muted d-block">Contact Number</small>
                                    <div class="fw-semibold" id="mContactNumber">—</div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Type</small>
                                    <span class="badge rounded-pill text-success bg-success-subtle border border-success-subtle" id="mType">—</span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Year of Manufacture</small>
                                    <div id="mYear" class="text-body">—</div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Ride/Chassis Number</small>
                                    <span class="badge rounded-pill text-primary bg-primary-subtle border border-primary-subtle" id="mChassis">—</span>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted d-block">Make / Model / Variant</small>
                                    <span class="badge rounded-pill text-primary bg-primary-subtle border border-primary-subtle" id="mMMV">—</span>
                                </div>

                                <!-- DISPLAY-ONLY fields -->
                                <div id="mDisplayFields" class="d-none">
                                    <div class="row g-3">
{{--                                        <div class="col-sm-6">--}}
{{--                                            <small class="text-muted d-block">Ride/Chassis Number</small>--}}
{{--                                            <span class="badge rounded-pill text-primary bg-primary-subtle border border-primary-subtle" id="mChassis">—</span>--}}
{{--                                        </div>--}}
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">0–100 km/h (seconds)</small>
                                            <div id="mZeroToHundred" class="text-body">—</div>
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Horsepower</small>
                                            <div id="mHorsepower" class="text-body">—</div>
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Top Speed</small>
                                            <div id="mTopSpeed" class="text-body">—</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SELL-ONLY fields -->
                                <div id="mSellFields" class="d-none">
{{--                                    <div class="col-sm-6">--}}
{{--                                        <small class="text-muted d-block">Ride/Chassis Number</small>--}}
{{--                                        <span class="badge rounded-pill text-primary bg-primary-subtle border border-primary-subtle" id="mChassis">—</span>--}}
{{--                                    </div>--}}
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Engine Capacity</small>
                                            <span class="badge rounded-pill bg-body-secondary text-body" id="mEngine">—</span>
                                        </div>

                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Mileage</small>
                                            <span class="badge rounded-pill bg-body-secondary text-body" id="mMileage">—</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Transmission</small>
                                            <div id="mTransmission" class="text-body">—</div>
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Asking Price</small>
                                            <span class="badge rounded-pill bg-primary-subtle border border-primary-subtle text-primary fw-semibold" id="mPrice">—</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notes (Display only) -->
                                <div class="col-12 mt-2" id="mNotesWrap">
                                    <h6 class="mb-1">What’s about my ride</h6>
                                    <div id="mNotes" class="text-body">—</div>
                                </div>

                                <hr class="mt-2 mb-2">

                                <div class="col-md-6">
                                    <small class="text-muted d-block">Booking ID</small>
                                    <div class="fw-semibold" id="mBookingId">—</div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Booking Date</small>
                                    <div class="fw-semibold" id="mBookingDate">—</div>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT: thumbnails only (each opens LARGE in a new tab) -->
                        <div class="col-md-4">
                            <small class="text-muted d-block">Upload Product Image</small>
                            <div class="row row-cols-2 g-2 mt-1" id="mImages"><!-- injected by JS --></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('after_scripts')
    <script>
        function formatNumber(n, {suffix='', decimals=null} = {}) {
            if (n === undefined || n === null || n === '') return '—';
            const num = Number(String(n).replace(/[^0-9.]/g, ''));
            if (Number.isNaN(num)) return String(n);
            const opts = {};
            if (decimals !== null) { opts.minimumFractionDigits = decimals; opts.maximumFractionDigits = decimals; }
            return num.toLocaleString('en-PK', opts) + (suffix ? ' ' + suffix : '');
        }

        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('.open-enrol-modal');
            if (!trigger) return;

            // type logic
            const typeRaw = (trigger.dataset.type || '').trim();
            const type = typeRaw.toLowerCase();
            const isSell = (type === 'sell' || type.includes('sell my'));

            // common fields
            mCustomerName.textContent = trigger.dataset.customerName || '—';
            mEmail.textContent        = trigger.dataset.email || '—';
            mContactNumber.textContent = trigger.dataset.contactNumber || '—';
            mType.textContent         = typeRaw || '—';
            mMMV.textContent          = trigger.dataset.mmv || '—';
            mNotes.textContent        = trigger.dataset.notes || '—';
            mBookingId.textContent    = trigger.dataset.bookingId || '—';
            mBookingDate.textContent  = trigger.dataset.bookingDate || '—';
            mChassis.textContent      = trigger.dataset.chassis || '—';
            mYear.textContent      = trigger.dataset.year || '—';

            // toggle groups
            const sellWrap    = document.getElementById('mSellFields');
            const displayWrap = document.getElementById('mDisplayFields');
            const notesWrap   = document.getElementById('mNotesWrap');

            if (isSell) {
                sellWrap.classList.remove('d-none');
                displayWrap.classList.add('d-none');
                notesWrap.classList.add('d-none');

                // fill sell-only
                // document.getElementById('mChassis').textContent       = trigger.dataset.chassis || '—';
                //document.getElementById('mYear').textContent         = trigger.dataset.year || '—';
                document.getElementById('mEngine').textContent       = trigger.dataset.engine ? `${formatNumber(trigger.dataset.engine, {suffix:'cc'})}` : '—';
                document.getElementById('mTransmission').textContent = trigger.dataset.transmission || '—';
                document.getElementById('mMileage').textContent      = trigger.dataset.mileage ? `${formatNumber(trigger.dataset.mileage, {suffix:'km'})}` : '—';
                document.getElementById('mPrice').textContent        = trigger.dataset.price ? `${formatNumber(trigger.dataset.price, {decimals:2})}` : '—';
            } else {
                sellWrap.classList.add('d-none');
                displayWrap.classList.remove('d-none');
                notesWrap.classList.remove('d-none');

                // fill display-only
                // document.getElementById('mChassis').textContent       = trigger.dataset.chassis || '—';
                document.getElementById('mZeroToHundred').textContent = trigger.dataset.zeroToHundred || trigger.dataset.zeroTohundred || trigger.dataset['zero-to-hundred'] || '—';
                document.getElementById('mHorsepower').textContent    = trigger.dataset.horsepower ? `${formatNumber(trigger.dataset.horsepower)}` : '—';
                document.getElementById('mTopSpeed').textContent      = trigger.dataset.topSpeed ? `${formatNumber(trigger.dataset.topSpeed, {suffix:'km/h'})}` : (trigger.dataset.topspeed ? `${formatNumber(trigger.dataset.topspeed, {suffix:'km/h'})}` : '—');
            }

            // images: thumbnails open LARGE in new tab
            const container = document.getElementById('mImages');
            container.innerHTML = '';
            let imgs = [];
            try { imgs = JSON.parse(trigger.dataset.images || '[]'); } catch (_) {}

            imgs.slice(0, 4).forEach(obj => {
                const small = typeof obj === 'string' ? obj : (obj.small || obj.large || '');
                const large = typeof obj === 'string' ? obj : (obj.large || obj.small || '');

                const col = document.createElement('div');
                col.className = 'col';

                const link = document.createElement('a');
                link.href   = large || small;
                link.target = '_blank';
                link.rel    = 'noopener';
                link.title  = 'Open large image in new tab';

                const img = document.createElement('img');
                img.src = small || large;
                img.alt = 'Car photo';
                img.className = 'img-fluid rounded border';
                img.style.aspectRatio = '4 / 3';
                img.style.objectFit   = 'cover';
                img.loading = 'lazy';

                link.appendChild(img);
                col.appendChild(link);
                container.appendChild(col);
            });

            // show modal
            const modalEl = document.getElementById('enrolDetailModal');
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }, false);
    </script>
@endsection
