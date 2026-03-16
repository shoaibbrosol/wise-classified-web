@extends('front.layouts.master')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .container-narrow{max-width:1024px}
        .cm-input{ border-radius:10px; }
        .cm-lbl{ font-size:.92rem; color:#38424d; }

        /* Type radio cards — two columns aligned */
        .cm-type-wrap .col-lg-6 { display:flex; }
        .cm-type-card{ position:relative; width:100%; }
        .cm-type{
            display:flex; align-items:center; gap:.8rem; width:100%;
            min-height:86px; padding:0 18px;
            border-radius:14px; cursor:pointer; user-select:none;
            border:1px solid #e6e6e6; background:#fff;
            transition: box-shadow .2s, background .2s, color .2s;
        }
        .cm-type__icon{ display:grid; place-items:center; width:44px; height:44px; border-radius:12px; background:#f2f5ff; color:#1a73e8; flex:0 0 44px; }
        .cm-type__text{ font-weight:600; white-space:nowrap }
        .cm-type__tick{ position:absolute; top:10px; right:12px; width:18px; height:18px; border-radius:50%; background:#fff; border:2px solid rgba(0,0,0,.15) }

        .cm-type-card.sell input:checked + .cm-type{
            background:linear-gradient(180deg,#16b45c,#0f9a4b); color:#fff; border-color:transparent; box-shadow:0 6px 24px rgba(23,155,79,.25);
        }
        .cm-type-card.sell input:checked + .cm-type .cm-type__icon{ background:rgba(255,255,255,.18); color:#fff }
        .cm-type-card.sell input:checked + .cm-type .cm-type__tick{ background:#29d17a; border-color:#fff }

        .cm-type-card.display input:checked + .cm-type{
            background:linear-gradient(180deg,#3182f6,#2769d9); color:#fff; border-color:transparent; box-shadow:0 6px 24px rgba(39,105,217,.25);
        }
        .cm-type-card.display input:checked + .cm-type .cm-type__icon{ background:rgba(255,255,255,.18); color:#fff }
        .cm-type-card.display input:checked + .cm-type .cm-type__tick{ background:#5aa0ff; border-color:#fff }

        /* Center “or” on lg+ */
        .cm-or{ display:none; }
        @media (min-width:992px){
            .cm-or{ display:block; text-align:center; font-size:.85rem; color:#9aa6b2; line-height:86px; }
        }

        /* Upload boxes with preview */
        .upload-box{
            border:1px dashed #e1e5eb; border-radius:12px; height:120px;
            display:flex; align-items:center; justify-content:center;
            background:#fafbfc; position:relative; cursor:pointer; overflow:hidden;
        }
        .upload-box .plus{ font-size:28px; line-height:1; color:#6c757d; }
        .upload-box input[type="file"]{ position:absolute; inset:0; opacity:0; cursor:pointer; }
        .upload-box img.preview{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; border-radius:12px; }

        /* Optional services */
        .opt-card{ border:1px solid #e6e6e6; border-radius:14px; background:#fff; padding:18px; height:100%; }
        .opt-title{ font-size:.95rem; font-weight:600; }
        .opt-sub{ font-size:.82rem; color:#6c757d }
        .opt-link{ font-size:.78rem }

        /* Grid guarantees same width; aspect-ratio guarantees same height */
        .upload-grid{
            display:grid;
            grid-template-columns: repeat(4, 1fr);
            gap:12px;
        }
        @media (max-width: 992px){
            .upload-grid{ grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 480px){
            .upload-grid{ grid-template-columns: 1fr 1fr; } /* still two across on very small phones */
        }

        /* The box itself */
        .upload-box{
            position:relative;
            width:100%;
            height: 180%;
            aspect-ratio: 16/6;              /* <- uniform height; tweak to taste (e.g., 16/7) */
            border:1px dashed #e1e5eb;
            border-radius:12px;
            background:#fafbfc;
            display:flex; align-items:center; justify-content:center;
            overflow:hidden; cursor:pointer;
        }
        .upload-box .plus{ font-size:28px; line-height:1; color:#6c757d; }
        .upload-box input[type="file"]{ position:absolute; inset:0; opacity:0; cursor:pointer; }
        .upload-box img.preview{
            position:absolute; inset:0; width:100%; height:100%;
            object-fit:cover; border-radius:12px;
        }


        /* page loader */
        #pageLoader{position:fixed; inset:0; background:rgba(255,255,255,.6); backdrop-filter:blur(2px); display:none; z-index:1050}
    </style>

    <div class="container container-narrow py-4">
        <h2 class="mb-3" style="text-align: center">Enrol for Car Mela</h2>

        <!-- Alerts -->
        <div id="cm-alert" class="d-none"></div>

        <!-- Type selector (two columns) -->
        <div class="row align-items-center g-3 cm-type-wrap mb-3">
            <div class="col-12 col-lg-6">
                <div class="cm-type-card sell">
                    <input class="visually-hidden" type="radio" name="enrol_type" id="typeSell" value="sell" checked>
                    <label class="cm-type" for="typeSell">
          <span class="cm-type__icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
              <path d="M1 1h4l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 6H6"/>
            </svg>
          </span>
                        <span class="cm-type__text">Sell my used car</span>
                        <span class="cm-type__tick"></span>
                    </label>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="cm-type-card display">
                    <input class="visually-hidden" type="radio" name="enrol_type" id="typeDisplay" value="display">
                    <label class="cm-type" for="typeDisplay">
          <span class="cm-type__icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <rect x="2" y="3" width="20" height="14" rx="2"></rect>
              <path d="M8 21h8m-4-4v4"></path>
            </svg>
          </span>
                        <span class="cm-type__text">Just Display my car</span>
                        <span class="cm-type__tick"></span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form id="carMelaForm" class="needs-validation" novalidate enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" id="typeHidden" value="sell">

            @php
                $user=auth()->user();
            @endphp
            <input type="hidden" name="email" value="{{@$user->email}}">
            <div class="row g-4">
                {{-- LEFT COLUMN (one field per row) --}}
                <div class="col-12 col-lg-6">
                    <div class="mb-3">
                        <label class="form-label cm-lbl">Name</label>
                        <input type="text" class="form-control cm-input" name="name" value="{{@$user->name}}" placeholder="Add al Rahman" required>
                        <div class="invalid-feedback name_err">Name is required.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label cm-lbl">Make</label>
                        <input type="text" class="form-control cm-input" name="make" placeholder="Enter Make" required>
                        <div class="invalid-feedback make_err"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label cm-lbl">Model</label>
                        <input type="text" class="form-control cm-input" name="model" placeholder="Enter Model" required>
                        <div class="invalid-feedback model_err"></div>
                    </div>

                    <div class="sell-only mb-3">
                        <label class="form-label cm-lbl">Engine Capacity</label>
                        <input type="number" class="form-control cm-input" name="engine_capacity" min="600" max="8000" placeholder="Enter engine capacity">
                    </div>
                    <div class="sell-only mb-3">
                        <label class="form-label cm-lbl">Year of Manufacture</label>
                        <input type="text" class="form-control cm-input" name="year_of_manufacture"  placeholder="Enter Year of Manufacture">
                    </div>
                    <div class="sell-only mb-3">
                        <label class="form-label cm-lbl">Mileage</label>
                        <input type="number" class="form-control cm-input" name="mileage" min="0" placeholder="Enter mileage">
                    </div>

                    <div class="display-only mt-3 d-none">
                        <label class="form-label cm-lbl">Horsepower</label>
                        <input type="text" class="form-control cm-input" name="horsepower" placeholder="Enter Horsepower as Numeric 0-2000">
                    </div>
                    <div class="display-only mt-3 d-none">
                        <label class="form-label cm-lbl">Top Speed</label>
                        <input type="text" class="form-control cm-input" name="top_speed"  placeholder="Enter Top Speed as Numeric 0-500">
                    </div>
                </div>

                {{-- RIGHT COLUMN (one field per row) --}}
                <div class="col-12 col-lg-6">
                    <div class="mb-3">
                        <label class="form-label cm-lbl">Contact Number</label>
                        <div class="input-group">
                            <input type="tel" class="form-control cm-input" name="contact_number" value="{{@$user->phone_national}}" placeholder="3XXXXXXXXX" required>
                        </div>
                        <div class="invalid-feedback contact_number_err">Use 3XXXXXXXXX format.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label cm-lbl">Variant</label>
                        <input type="text" class="form-control cm-input" name="variant" placeholder="Enter variant">
                        <div class="invalid-feedback variant_err"></div>
                    </div>

                    <div class="sell-only mb-3">
                        <label class="form-label cm-lbl">Transmission</label>
                        <input type="text" class="form-control cm-input" name="transmission" placeholder="Enter Transmission">
                    </div>

                    <div class="mb-0">
                        <label class="form-label cm-lbl">Ride/Chassis Number</label>
                        <input type="text" class="form-control cm-input" name="chassis_number" maxlength="30" pattern="^[A-Za-z0-9\-]+$" placeholder="Enter ride/chassis number" required>
                        <div class="invalid-feedback chassis_err"></div>
                    </div>
                    <div class="sell-only mt-3">
                        <label class="form-label cm-lbl">Asking Price</label>
                        <input type="number" class="form-control cm-input" name="price" min="0" placeholder="Enter price">
                    </div>
                    <div class="display-only mt-3 d-none">
                        <label class="form-label cm-lbl">0–100 km/h (seconds)</label>
                        <input type="text" class="form-control cm-input" name="zero_to_hundred" placeholder="0–100 km/h (seconds)">
                    </div>
                    <div class="display-only mt-3 d-none">
                        <label class="form-label cm-lbl">What’s Cool About My Ride</label>
                        <textarea class="form-control cm-input" name="whats_cool" rows="3" placeholder="Write what’s cool"></textarea>
                    </div>
                </div>

                {{-- ALL IMAGE BOXES IN ONE ROW --}}
                <div class="col-12">
                    <label class="form-label cm-lbl">Upload Images</label>

                    {{-- Equal-size boxes using CSS Grid --}}
                    <div class="upload-grid">
                        <label class="upload-box">
                            <span class="plus">+</span>
                            <img class="preview d-none" alt="Preview">
                            <input type="file" name="pictures[]" accept="image/*">
                        </label>

                        <label class="upload-box">
                            <span class="plus">+</span>
                            <img class="preview d-none" alt="Preview">
                            <input type="file" name="pictures[]" accept="image/*">
                        </label>

                        <label class="upload-box">
                            <span class="plus">+</span>
                            <img class="preview d-none" alt="Preview">
                            <input type="file" name="pictures[]" accept="image/*">
                        </label>

                        <label class="upload-box">
                            <span class="plus">+</span>
                            <img class="preview d-none" alt="Preview">
                            <input type="file" name="pictures[]" accept="image/*">
                        </label>
                    </div>

                    <div class="form-text mt-2">You can choose up to 4 images.</div>
                </div>


                {{-- OPTIONAL SERVICES --}}
                <div class="col-12">
                    <h6 class="fw-semibold">Optional services</h6>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="opt-card">
                        <div class="opt-title">Upload Car Inspection</div>
                        <div class="opt-sub mb-3">Report (if available)</div>
                        <input type="file" class="form-control cm-input mb-3" name="inspection_report" accept=".pdf,.jpg,.jpeg,.png">
                        <a href="/car-inspection" target="_blank" class="opt-link">If not available Click here</a>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="opt-card">
                        <div class="opt-title">Upload Auction Sheet</div>
                        <div class="opt-sub mb-3">Verification Report (if available)</div>
                        <input type="file" class="form-control cm-input mb-3" name="auction_sheet_report" accept=".pdf,.jpg,.jpeg,.png">
                        <a href="/auctionsheet" target="_blank" class="opt-link">If not available Click here</a>
                    </div>
                </div>
            </div>

            <!-- Submit centered -->
            <div class="d-flex justify-content-center mt-4">
                <button id="submitBtn" type="submit" class="btn btn-success px-5">
                    <span class="spinner-border spinner-border-sm me-2 d-none" role="status"></span>
                    Submit
                </button>
            </div>
        </form>
    </div>

    <!-- Page loader -->
    <div id="pageLoader">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="spinner-border" role="status" aria-label="Loading"></div>
        </div>
    </div>
@endsection

@section('before_scripts')
    <script>
        (function(){
            var api_header_token = "{{ config('larapen.core.api.token') }}";
            const form = document.getElementById('carMelaForm');
            const typeSell = document.getElementById('typeSell');
            const typeDisplay = document.getElementById('typeDisplay');
            const typeHidden = document.getElementById('typeHidden');
            const sellOnly = [...document.querySelectorAll('.sell-only')];
            const displayOnly = [...document.querySelectorAll('.display-only')];
            const submitBtn = document.getElementById('submitBtn');
            const btnSpin = submitBtn.querySelector('.spinner-border');
            const alertBox = document.getElementById('cm-alert');
            const pageLoader = document.getElementById('pageLoader');

            // Toggle sections based on type
            function setMode(mode){
                const isSell = mode === 'sell';
                sellOnly.forEach(el => el.classList.toggle('d-none', !isSell));
                displayOnly.forEach(el => el.classList.toggle('d-none', isSell));
                ['price','mileage','engine_cc','transmission'].forEach(n=>{
                    if (form[n]) form[n].toggleAttribute('required', isSell);
                    if (!isSell && form[n]) form[n].value='';
                });
                if (isSell && form['whats_cool']) form['whats_cool'].value='';
            }
            setMode('sell');
            typeSell.addEventListener('change', ()=>{ typeHidden.value='sell'; setMode('sell'); });
            typeDisplay.addEventListener('change', ()=>{ typeHidden.value='display'; setMode('display'); });

            // Alerts + loader helpers
            function showAlert(kind, msg){ alertBox.className='alert alert-'+kind; alertBox.textContent=msg; }
            function clearAlert(){ alertBox.className='d-none'; alertBox.textContent=''; }
            function startLoading(){ submitBtn.disabled=true; btnSpin.classList.remove('d-none'); pageLoader.style.display='block'; }
            function stopLoading(){ submitBtn.disabled=false; btnSpin.classList.add('d-none'); pageLoader.style.display='none'; }

            // Image preview for each dashed box
            document.querySelectorAll('.upload-box input[type="file"]').forEach(inp=>{
                inp.addEventListener('change', ()=>{
                    const file = inp.files?.[0];
                    const box = inp.closest('.upload-box');
                    const plus = box.querySelector('.plus');
                    const img = box.querySelector('.preview');
                    if (!file){ img.src=''; img.classList.add('d-none'); plus.classList.remove('d-none'); return; }
                    if (!file.type.startsWith('image/')){ inp.value=''; showAlert('warning','Please select an image.'); return; }
                    const reader = new FileReader();
                    reader.onload = e => { img.src=e.target.result; img.classList.remove('d-none'); plus.classList.add('d-none'); };
                    reader.readAsDataURL(file);
                });
            });

            // Submit via AJAX
            form.addEventListener('submit', async (e)=>{
                e.preventDefault(); clearAlert();
                if (!form.checkValidity()){
                    form.classList.add('was-validated');
                    showAlert('danger','Please fill all required fields correctly.');
                    return;
                }
                const fd = new FormData(form);
                fd.set('type', typeHidden.value);
                const url = "{{ route('store_car_mela_data') }}";
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (token) fd.append('_token', token);

                try{
                    startLoading();
                    const res = await fetch(url, { method:'POST', body:fd, headers:{'Accept':'application/json','X-AppApiToken': api_header_token} });

                    if (res.status === 422){
                        const {errors={}} = await res.json();
                        Object.entries(errors).forEach(([name,msg])=>{
                            const field = form.querySelector(`[name="${name}"]`);
                            if (field) field.classList.add('is-invalid');
                            const fb = field?.parentElement.querySelector('.invalid-feedback');
                            if (fb) fb.textContent = Array.isArray(msg)?msg[0]:msg;
                        });
                        showAlert('danger','Please fix highlighted errors.');
                        return;
                    }

                    if (!res.ok){ showAlert('danger','Server error. Try again.'); return; }

                    const data = await res.json();
                    if (data.success ?? true){
                        showAlert('success', data.message ?? 'Submitted successfully.');
                        // Reset previews
                        document.querySelectorAll('.upload-box').forEach(b=>{
                            b.querySelector('input').value='';
                            b.querySelector('.preview').src='';
                            b.querySelector('.preview').classList.add('d-none');
                            b.querySelector('.plus').classList.remove('d-none');
                        });
                        form.reset(); form.classList.remove('was-validated');
                        typeSell.checked = true; typeHidden.value='sell'; setMode('sell');
                        window.scrollTo({top:0, behavior:'smooth'});
                    }else{
                        showAlert('danger', data.message ?? 'Submission failed.');
                    }
                }catch(err){
                    console.error(err);
                    showAlert('danger','Network error. Please try again.');
                }finally{
                    stopLoading();
                }
            });
        })();
    </script>
@endsection
