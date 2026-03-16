<section>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="btn-close  custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                </div>
                <div class="modal-body p-0">

                    <div class="d-flex flex-column flex-lg-row rounded-xl">
                        <!-- Left Side: Image -->
                        <div class=" text-white d-flex modal-image relative rounded-xl">
                            <img src="{{ asset('images/Frame_427321916.png') }}" alt="Car Inspection" class="img-fluid">
                            <img class='person-image' width='160' height='160' src="{{ asset('images/image_126.png') }}"
                                alt="Car Inspection" class="img-fluid rounded">
                        </div>

                        @php
                            $user = auth()->user();
                            $formattedPhone = isset($user->phone) ? preg_replace('/^\+92/', '0', $user->phone) : '';

                            $make = '';
                            $variant = '';
                            $year = '';
                            $modelTitle = isset($post['title']) ? $post['title'] : '';

                            if (!empty($customFields)) {
                                foreach ($customFields as $field) {
                                    if ($field['name'] == 'MAKE') {
                                        $make = $field['value'] ?? '';
                                    }
                                    if ($field['name'] == 'Variant') {
                                        $variant = $field['value'] ?? '';
                                    }
                                    if ($field['name'] == 'YEAR') {
                                        $year = $field['value'] ?? '';
                                    }
                                }
                            }
                        @endphp

                        <!-- Right Side: Form -->
                        <div class="form-section p-4 d-flex flex-column justify-content-center rounded-xl">
                            <h4 class="text-center book_form_heading mb-4">Schedule Your Car Inspection</h4>
                            <form id="car-inspection-form">
                                <div class="row">
                                    {{-- <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <input list="model-years" id="model-year" name="model_year"
                                            class="booking-form-selects" placeholder="Type or select model year" />

                                        <datalist id="model-years">

                                        </datalist>
                                        <label for="model-year">Model Year<span class="gl-form-asterisk"></span></label>
                                    </div> --}}

                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <select id="model-year" name="model_year" class="booking-form-selects">
                                            <option value="">Select model year</option>
                                        </select>
                                        <label for="model-year">Model Year<span class="gl-form-asterisk"></span></label>
                                    </div>

                                    {{-- <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input list="make-list" id="make-name" name="make" class="booking-form-selects"
                                            placeholder="Type or select make">
                                        <datalist id="make-list"></datalist>

                                        <label for="make">Make<span class="gl-form-asterisk"></span></label>
                                    </div> --}}

                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <select id="make-name" name="make" class="booking-form-selects">
                                            <option value="">Select make</option>
                                        </select>
                                        <label for="make-name">Make<span class="gl-form-asterisk"></span></label>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        {{-- <input list="model-list" id="model-name" name="model"
                                            class="booking-form-selects" placeholder="Type or select model">
                                        <datalist id="model-list"></datalist> --}}
                                        <select id="model-name" name="model" class="booking-form-selects">
                                            <option value="">Select Model</option>
                                        </select>
                                        <label for="model-name">Model<span class="gl-form-asterisk"></span></label>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        {{-- <input list="variant-list" id="variant-name" name="variant"
                                            class="booking-form-selects" placeholder="Type or select variant">
                                        <datalist id="variant-list"></datalist> --}}
                                        <select id="variant-name" name="variant" class="booking-form-selects">
                                            <option value="">Select Variant</option>
                                        </select>
                                        <label for="variant">Variant<span class="gl-form-asterisk"></span></label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <input id="date-time" class="form-control custom_date booking-form-inputs"
                                            type="datetime-local">
                                        <label for="date-time">Date & Time<span class="gl-form-asterisk"></span></label>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <input placeholder='Write full name' id="full-name"
                                            class="form-control booking-form-inputs" type="text"
                                            value="{{ auth()->user()->name ?? '' }}">
                                        <label for="full-name">Full Name<span class="gl-form-asterisk"></span></label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input id="phone_number" placeholder="0300_________"
                                                class="form-control booking-form-inputs" type="tel" inputmode="numeric"
                                                maxlength="11" value="{{ $formattedPhone }}">
                                            <label for="phone_number">Phone<span
                                                    class="gl-form-asterisk"></span></label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input id="email" placeholder='name@gmail.com'
                                                class="form-control booking-form-inputs" type="text"
                                                value="{{ auth()->user()->email ?? '' }}">
                                            <label for="email">Email<span class="gl-form-asterisk"></span></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col">

                                        <div class="form-group">
                                            <div id="searchable-select" class="searchable-select select2">
                                                <input type="text" id="city-input" class="booking-form-inputs"
                                                    placeholder="Search city...">
                                                <ul id="city-dropdown" class="dropdown-list"></ul>
                                                {{-- <select id="city" class="booking-form-selects">--}}
                                                    {{-- <option selected value="" disabled>Select a city...</option>
                                                    --}}
                                                    {{-- </select>--}}
                                            </div>
                                            <label for="city">City<span class="gl-form-asterisk"></span></label>
                                        </div>

                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <input type="text" id="area-input" class="booking-form-inputs"
                                                placeholder="Search area..." disabled>
                                            <ul id="area-dropdown" class="dropdown-list"></ul>
                                            {{-- <select id="area" class="booking-form-selects">--}}
                                                {{-- <option selected disabled value="">Select an area...</option>--}}
                                                {{-- </select>--}}

                                            <label for="area">Area<span class="gl-form-asterisk"></span></label>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="post-id-book" name="post_id" value=""
                                    class="booking-form-inputs">
                                <input type="hidden" id="post-url" name="post_url" value="" class="booking-form-inputs">
                                <input type="hidden" id="user-id" name="user_id" value="{{ auth()->id() ?? '' }}">
                                <input type="hidden" id="engine_capacity" name="engine_capacity" value=""
                                    class="booking-form-inputs">
                                <input type="hidden" id="number_of_doors" name="number_of_doors" value=""
                                    class="booking-form-inputs">
                                <input type="hidden" id="transmission" name="transmission" value=""
                                    class="booking-form-inputs">
                                <input type="hidden" id="engine_type" name="engine_type" value=""
                                    class="booking-form-inputs">
                                <input type="hidden" id="seating_capacity" name="seating_capacity" value=""
                                    class="booking-form-inputs">
                                <input type="hidden" id="mileage" name="mileage" value="" class="booking-form-inputs">
                                <div id="error-container" style="color: red; font-size: 14px; margin-top: 10px;">
                                </div>
                                <button type="submit" class="submit-button w-50 mt-4 m-auto">
                                    <span class="button-text">Confirm</span>
                                    <span class="loader" style="display: none; margin-left: 10px;">
                                        <i class="fa fa-spinner fa-spin"></i>
                                    </span>
                                </button>

                            </form>
                        </div>
                    </div>
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div> -->
            </div>
        </div>
    </div>

    <!-- Thanku Modal -->
    <div class="modal fade" id="userdetails" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="filter-section">
                        <div class="text-section text-center">
                            <div class="main-heading mb-3">
                                Thank you!
                            </div>
                            <div class="text-content">
                                <div class="success-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="135" height="146"
                                        viewBox="0 0 135 146" fill="none">
                                        <path
                                            d="M53.7278 38.5062C55.9837 37.79 57.2351 35.3704 56.5227 33.1019C55.8104 30.8334 53.4042 29.5751 51.1482 30.2914C48.8923 31.0077 47.641 33.4273 48.3533 35.6957C49.0656 37.9642 51.4718 39.2225 53.7278 38.5062Z"
                                            fill="#FF5073" />
                                        <path
                                            d="M56.5227 33.1019C55.8104 30.8334 53.4042 29.5751 51.1482 30.2914C51.0487 30.3231 50.9515 30.3592 50.8559 30.3974C52.0087 30.8597 52.9535 31.8191 53.3563 33.1021C54.0372 35.2704 52.9233 37.5755 50.8536 38.4005C51.7391 38.7557 52.7475 38.8174 53.7278 38.5062C55.9837 37.79 57.2351 35.3704 56.5227 33.1019Z"
                                            fill="#EB3D60" />
                                        <path
                                            d="M39.1509 98.4237C39.5961 96.0874 38.0736 93.8306 35.7502 93.3829C33.4268 92.9352 31.1825 94.4662 30.7372 96.8024C30.292 99.1387 31.8145 101.396 34.1379 101.843C36.4612 102.291 38.7056 100.76 39.1509 98.4237Z"
                                            fill="#FF5073" />
                                        <path
                                            d="M35.7523 93.383C34.9193 93.2225 34.097 93.3174 33.3636 93.6115C35.2373 94.359 36.3801 96.36 35.9868 98.424C35.7011 99.9227 34.6747 101.089 33.3624 101.615C33.6097 101.714 33.8692 101.792 34.1399 101.844C36.4633 102.291 38.7077 100.76 39.153 98.424C39.5983 96.0876 38.0758 93.8306 35.7523 93.383Z"
                                            fill="#EB3D60" />
                                        <path
                                            d="M95.5888 28.9092L94.9897 34.6864L99.3829 38.4579L93.7337 39.6702L91.5241 45.037L88.6319 40.009L82.8732 39.5543L86.7349 35.2347L85.3853 29.5869L90.6643 31.9451L95.5888 28.9092Z"
                                            fill="#FFB429" />
                                        <path
                                            d="M92.0434 31.095L91.5358 35.9888L95.4059 39.3113L99.3829 38.4579L94.9897 34.6864L95.5888 28.9092L92.0434 31.095Z"
                                            fill="#F5A40C" />
                                        <path
                                            d="M101.613 86.5503C102.705 84.4398 101.888 81.8391 99.7891 80.7415C97.6902 79.6439 95.1039 80.4651 94.0124 82.5756C92.9208 84.6861 93.7374 87.2868 95.8363 88.3844C97.9351 89.482 100.521 88.6608 101.613 86.5503Z"
                                            fill="#FF5073" />
                                        <path
                                            d="M99.7879 80.7408C98.6396 80.1404 97.3458 80.1154 96.2302 80.5605C96.3622 80.6136 96.4929 80.6735 96.6217 80.7408C98.7206 81.8384 99.5372 84.4391 98.4458 86.5496C97.9514 87.5053 97.1502 88.1956 96.2268 88.5641C98.246 89.3755 100.587 88.5306 101.612 86.5496C102.703 84.439 101.887 81.8384 99.7879 80.7408Z"
                                            fill="#EB3D60" />
                                        <path
                                            d="M75.5929 93.0938L69.3403 93.9023C68.7491 93.9787 68.3314 94.5225 68.4074 95.1172C68.4775 95.6648 68.9418 96.0644 69.4767 96.0644C69.5225 96.0644 69.569 96.0613 69.6158 96.0552L75.8684 95.2468C76.4596 95.1704 76.8772 94.6266 76.8013 94.0319C76.7251 93.4374 76.1853 93.0161 75.5929 93.0938Z"
                                            fill="#1371EF" />
                                        <path
                                            d="M98.1647 101.009L92.8632 97.5785C92.3623 97.2544 91.694 97.4 91.3715 97.904C91.049 98.4081 91.1939 99.0799 91.6952 99.4042L96.9966 102.834C97.1772 102.951 97.3796 103.007 97.5796 103.007C97.9344 103.007 98.2821 102.831 98.4883 102.509C98.8109 102.005 98.6659 101.333 98.1647 101.009Z"
                                            fill="#ABEEFF" />
                                        <path
                                            d="M42.6512 81.5405C42.2554 81.0921 41.573 81.0516 41.1273 81.4497C40.6816 81.8477 40.6412 82.5337 41.0369 82.982L45.223 87.7219C45.4363 87.9634 45.7328 88.0866 46.0305 88.0866C46.2854 88.0866 46.5413 87.9963 46.7468 87.8126C47.1925 87.4146 47.233 86.7287 46.8372 86.2803L42.6512 81.5405Z"
                                            fill="#ABEEFF" />
                                        <path
                                            d="M110.215 44.6447C111.306 42.5342 110.49 39.9335 108.391 38.8359C106.292 37.7383 103.706 38.5594 102.614 40.67C101.523 42.7805 102.339 45.3812 104.438 46.4788C106.537 47.5763 109.123 46.7552 110.215 44.6447Z"
                                            fill="#FF5073" />
                                        <path
                                            d="M108.39 38.8343C107.242 38.2339 105.948 38.2089 104.833 38.654C104.965 38.7071 105.095 38.7671 105.224 38.8343C107.323 39.9319 108.14 42.5326 107.048 44.6431C106.554 45.5988 105.752 46.2891 104.829 46.6576C106.848 47.469 109.19 46.6241 110.214 44.6431C111.306 42.5325 110.489 39.9319 108.39 38.8343Z"
                                            fill="#EB3D60" />
                                        <path
                                            d="M82.9026 95.1172C82.3332 94.9411 81.729 95.2628 81.5538 95.8359C81.3001 96.6662 80.7886 96.9351 79.831 97.376C78.7896 97.8555 77.4934 98.4524 76.9435 100.252C76.3934 102.051 77.1325 103.277 77.7264 104.262C78.2725 105.168 78.5455 105.679 78.2919 106.509C78.0382 107.339 77.5267 107.608 76.5692 108.049C75.5278 108.528 74.2316 109.125 73.6817 110.924C73.1318 112.724 73.8708 113.949 74.4648 114.934C75.0108 115.84 75.2838 116.351 75.0302 117.181C74.7766 118.011 74.2651 118.279 73.3076 118.72C72.2662 119.2 70.9701 119.796 70.4202 121.595C70.245 122.168 70.565 122.776 71.1349 122.952C71.2405 122.985 71.3473 123 71.4524 123C71.9139 123 72.3411 122.7 72.4839 122.233C72.7374 121.403 73.2489 121.135 74.2064 120.694C75.2478 120.214 76.544 119.618 77.0939 117.818C77.6438 116.019 76.9048 114.794 76.3108 113.809C75.7648 112.903 75.4918 112.392 75.7454 111.562C75.9991 110.732 76.5106 110.463 77.4681 110.022C78.5095 109.543 79.8056 108.946 80.3556 107.147C80.9055 105.347 80.1664 104.122 79.5726 103.137C79.0266 102.231 78.7536 101.72 79.0072 100.89C79.2609 100.059 79.7724 99.7905 80.73 99.3495C81.7714 98.8699 83.0676 98.2731 83.6175 96.4735C83.7925 95.9006 83.4724 95.2934 82.9026 95.1172Z"
                                            fill="#86DF75" />
                                        <path
                                            d="M31.1474 69.883C30.1816 69.4612 29.6649 69.2026 29.3952 68.3778C29.1254 67.5529 29.3886 67.0363 29.9169 66.1201C30.4916 65.1237 31.2066 63.8837 30.6219 62.0954C30.0371 60.3071 28.7296 59.7358 27.679 59.2767C26.7131 58.8547 26.1965 58.5961 25.9266 57.7712C25.6568 56.9462 25.92 56.4295 26.4483 55.5133C27.023 54.5168 27.738 53.2768 27.1531 51.4884C26.9669 50.9189 26.3568 50.6091 25.7906 50.7963C25.2243 50.9836 24.9161 51.597 25.1024 52.1665C25.3722 52.9916 25.109 53.5082 24.5807 54.4244C24.006 55.421 23.291 56.6609 23.8759 58.4494C24.4606 60.2375 25.7682 60.8089 26.8186 61.2679C27.7846 61.6899 28.3013 61.9485 28.5711 62.7736C28.841 63.5985 28.5778 64.1151 28.0494 65.0312C27.4749 66.0277 26.7598 67.2677 27.3446 69.056C27.9294 70.844 29.2368 71.4153 30.2874 71.8742C31.2532 72.2962 31.7698 72.5547 32.0396 73.3795C32.3093 74.2042 32.0461 74.7206 31.5179 75.6367C30.9432 76.633 30.2281 77.8728 30.8128 79.661C30.9622 80.1179 31.3845 80.4076 31.838 80.4076C31.9498 80.4076 32.0634 80.3901 32.1753 80.353C32.7416 80.1658 33.0498 79.5523 32.8635 78.9828C32.5938 78.1581 32.8571 77.6417 33.3853 76.7257C33.9599 75.7293 34.6751 74.4895 34.0903 72.7013C33.5056 70.9132 32.1981 70.3419 31.1474 69.883Z"
                                            fill="#86DF75" />
                                        <path
                                            d="M32.7819 36.5511C32.3861 36.1029 31.7038 36.0622 31.258 36.4604C30.8123 36.8583 30.7719 37.5443 31.1677 37.9927L35.3537 42.7325C35.567 42.974 35.8635 43.0972 36.1612 43.0972C36.4161 43.0972 36.672 43.0069 36.8775 42.8232C37.3233 42.4253 37.3637 41.7393 36.9679 41.291L32.7819 36.5511Z"
                                            fill="#1371EF" />
                                        <path
                                            d="M29.6001 22.6575C29.2044 22.2092 28.522 22.1687 28.0763 22.5668L23.3627 26.7761C22.9169 27.1741 22.8765 27.86 23.2723 28.3084C23.4856 28.5499 23.782 28.6731 24.0798 28.6731C24.3347 28.6731 24.5906 28.5828 24.7961 28.3991L29.5096 24.1898C29.9555 23.7918 29.9959 23.1059 29.6001 22.6575Z"
                                            fill="#ABEEFF" />
                                        <path
                                            d="M53.4246 94.4074L57.0635 98.9186L62.822 98.4617L59.6798 103.336L61.8914 108.702L56.3106 107.203L51.9189 110.976L51.6119 105.176L46.6861 102.142L52.0772 100.056L53.4246 94.4074Z"
                                            fill="#FFB429" />
                                        <path
                                            d="M62.822 98.461L59.4851 98.7257L56.5136 103.335L58.3312 107.745L61.8914 108.701L59.6798 103.335L62.822 98.461Z"
                                            fill="#F5A40C" />
                                        <path
                                            d="M101.866 64.3384C101.471 63.8901 100.788 63.8496 100.343 64.2477C99.8969 64.6457 99.8564 65.3316 100.252 65.78L104.438 70.5198C104.652 70.7614 104.948 70.8845 105.246 70.8845C105.501 70.8845 105.757 70.7942 105.962 70.6106C106.408 70.2126 106.448 69.5266 106.052 69.0783L101.866 64.3384Z"
                                            fill="#1371EF" />
                                        <path
                                            d="M110.546 49.486L104.633 51.684C104.074 51.8919 103.788 52.5161 103.995 53.0785C104.156 53.5166 104.569 53.7878 105.007 53.7878C105.132 53.7878 105.258 53.7661 105.382 53.7202L111.295 51.5222C111.854 51.3142 112.139 50.69 111.933 50.1277C111.726 49.5656 111.105 49.2785 110.546 49.486Z"
                                            fill="#ABEEFF" />
                                        <path
                                            d="M107.658 28.8828L105.354 22.982C105.136 22.4241 104.51 22.149 103.955 22.3682C103.4 22.5873 103.127 23.2172 103.345 23.7752L105.648 29.676C105.815 30.1038 106.222 30.3651 106.653 30.3651C106.784 30.3651 106.918 30.341 107.047 30.2897C107.602 30.0706 107.875 29.4408 107.658 28.8828Z"
                                            fill="#1371EF" />
                                        <path
                                            d="M81.7331 17.3565C81.1531 18.0001 80.5761 18.0243 79.5232 18.0162C78.3783 18.0063 76.9524 17.994 75.6951 19.3885C74.438 20.7833 74.5899 22.2085 74.7121 23.3538C74.8244 24.4067 74.856 24.9863 74.276 25.6298C73.696 26.2733 73.1181 26.2984 72.0663 26.2893C70.9201 26.2796 69.4955 26.2667 68.2383 27.6616C66.9812 29.0562 67.1334 30.4814 67.2556 31.6266C67.368 32.6794 67.3997 33.2587 66.8198 33.9021C66.2401 34.5454 65.6633 34.5704 64.6105 34.5613C63.4648 34.5519 62.0397 34.5386 60.7827 35.9331C60.3823 36.3773 60.4158 37.0638 60.8577 37.4664C61.0643 37.6547 61.3237 37.7475 61.5822 37.7475C61.8762 37.7475 62.1692 37.6274 62.3824 37.391C62.9622 36.7477 63.5382 36.7231 64.5917 36.7318C65.7373 36.7411 67.1625 36.7546 68.4195 35.3599C69.6767 33.9652 69.5244 32.54 69.4022 31.3949C69.2898 30.342 69.2581 29.7627 69.838 29.1193C70.4178 28.4757 70.9935 28.4506 72.0477 28.4598C73.192 28.4689 74.6186 28.4823 75.8759 27.0876C77.1331 25.6929 76.981 24.2676 76.8588 23.1223C76.7466 22.0695 76.7149 21.4899 77.2949 20.8464C77.8751 20.203 78.4523 20.177 79.5048 20.1868C80.6501 20.1972 82.0758 20.2089 83.3329 18.8144C83.7333 18.3703 83.6998 17.6837 83.2579 17.2813C82.8161 16.8785 82.1334 16.9124 81.7331 17.3565Z"
                                            fill="#86DF75" />
                                        <path
                                            d="M66.4246 38.8329C51.9124 38.8329 40.1066 50.7048 40.1066 65.2969C40.1066 79.8891 51.9124 91.761 66.4246 91.761C80.9367 91.761 92.7425 79.8891 92.7425 65.2969C92.7425 50.7048 80.9367 38.8329 66.4246 38.8329ZM78.7857 62.3509L66.5631 74.6411C65.2223 75.9895 63.0499 75.9896 61.7089 74.6411L54.6356 67.5285C53.2946 66.1807 53.2946 63.9952 54.6356 62.6473C55.9766 61.2989 58.1488 61.2989 59.4898 62.6473L64.136 67.3189L73.9314 57.4695C75.2724 56.121 77.4447 56.121 78.7857 57.4695C80.1266 58.8175 80.1266 61.0029 78.7857 62.3509Z"
                                            fill="white" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-paragraph">We have received your inspection request for your car.
                                        For
                                        booking confirmation, our representative will call you during the official
                                        hours
                                        (09:00 AM to 06:00 PM)</p>
                                </div>
                            </div>
                        </div>
                        <button id="bookanother" class="submit-button">Book Another Inspection</button>
                    </div>
                </div>
            </div>
            <a href="{{ urlGen()->searchWithoutQuery() }}" class="color-gray-1">
                {{ t('View more') }} <i class="bi bi-chevron-right"></i>
                <!-- <i class="fa-solid fa-bars"></i> -->
            </a>
        </div>
    </div>
</section>

<style>
    .dropdown-list {
        position: absolute;
        width: 100%;
        max-height: 200px;
        overflow-y: auto;
        background-color: white;
        border: 1px solid #ccc;
        z-index: 9999;
        display: none;
        list-style: none;
        margin: 0;
        padding: 0;
        top: 100%;
        /* Position right under the input */
        left: 0;
    }

    .dropdown-list.loading::before {
        content: '🔄 Searching...';
        display: block;
        padding: 10px;
        font-style: italic;
        color: #888;
    }

    form input,
    form select {
        color: black !important;
    }

    form select option {
        color: black;
    }


    .custom_date {
        position: relative;
        display: block;
        width: 100%;
        border-radius: 8px;
        border: 1px solid #EDECEC;
        background-color: transparent;
        margin: 0px auto;
        padding: 14px 16px 16px 14px;
        font-weight: 400;
        height: 60px;
        outline: none !important;
        font-size: 14px;
        color: #888;
        transition: all .2s ease-in-out;
    }

    .book_form_heading {
        font-size: 24px;
        font-weight: 600;
    }

    .custom-btn-close {
        background-color: transparent;
        color: black;
        font-size: 14px;
        border: none;
        outline: none;
        z-index: 999;
        position: absolute;
        top: 10px;
        right: 10px;
        cursor: pointer;
    }

    * {
        box-sizing: border-box;
    }

    #inspection-container {
        background-color: #f5f5f5;
        padding: 3rem 2rem;
        border-radius: 25px;
    }

    .modal-content {
        border-radius: 10px !important;
        min-width: 100%;
        overflow: hidden;
    }

    .book-now-btn {
        background-color: #1dab6e;
        padding: .5rem 4rem;
        border-radius: 5px;
        color: white;
        font-weight: 600;
        outline: none;
        border: 0;
        margin-block: 1rem;

    }

    .text-main-heading {
        font-size: 29px;
        font-weight: 700;
        color: #222;
    }

    .text-paragraph-inspection {
        font-size: 14px;
        font-weight: 400;
        color: #222;
        text-align: left
    }

    .points {
        font-size: 14px;
        font-weight: 600;
        color: #222;
        margin-left: 15px !important;
    }

    .points>li {
        list-style-type: disc !important;
    }



    @media(max-width: 992px) {
        .modal-image {
            width: 100%;
            /* padding: 2rem; */
        }

        .form-section {
            width: 100%
        }

        .modal-image>img {
            margin: auto;
        }

        .person-image {
            position: absolute;
            bottom: 0px;
            left: 30px;
        }

        /* .filter-section {
            min-width: 23rem !important;
        } */
    }

    @media(min-width: 992px) {
        .modal-image {
            width: 48%;
        }

        .form-section {
            width: 52%
        }

        .person-image {
            position: absolute;
            bottom: 0;
            left: 20px;
        }
    }

    .form-md .form-group {
        margin-left: auto;
        margin-right: auto;
        max-width: 320px;
    }

    .form-group {
        margin-bottom: 16px;
        position: relative;
    }

    .booking-form-inputs,
    .booking-form-selects {
        position: relative;
        display: block;
        width: 100%;
        border-radius: 8px;
        border: 1px solid #EDECEC;
        background-color: transparent;
        margin: 0px auto;
        padding: 14px 16px 16px 14px;
        font-weight: 400;
        height: 60px;
        outline: none !important;
        font-size: 14px;
        color: #888;
        transition: all .2s ease-in-out;
    }

    div:not(.input-group)>.form-control:focus {
        border: 0;
        border-color: 'black';
        box-shadow: 0;
    }

    option:disabled {
        color: '#888'
    }

    #car-inspection-form label {
        position: absolute;
        top: -6px;

        left: 12px;
        text-align: left;
        display: inline-block;
        padding: 0 4px;
        /* height: 14px; */
        line-height: 14px;
        font-size: 14px;
        font-weight: 400;
        background: #fff;
        color: #444;
        /* margin: 0px auto; */
        cursor: text;
        transition: all .15s ease-in-out;
    }

    /* input:valid + label, input:focus + label {
  top: -6px;
  color: black;
  font-weight: 400;
  font-weight:14px;
} */

    /* .form-control {
        padding-block: 1.5rem;
        color: black
    } */

    .gl-form-asterisk {
        background-color: inherit;
        color: #e32b2b;
        padding: 0;
        padding-left: 3px;

    }

    .submit-button {
        background-color: #1bab6e;
        color: white;
        padding: 0.7rem;
    }

    .form-section {
        background-color: white;
    }



    .searchable-select {
        position: relative;
        width: 100%;
    }

    #city {
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 100%;
    }

    .dropdown-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        max-height: 80px;
        overflow-y: auto;
        border: 1px solid #ccc;
        background: white;
        list-style: none;
        margin: 0;
        padding: 0;
        z-index: 1000;
        display: none;
    }

    .dropdown-list li {
        padding: 10px;
        font-size: 14px;
        cursor: pointer;
    }

    .dropdown-list li:hover {
        background: #f0f0f0;
    }

    .dropdown-list li[style*="display: none"] {
        display: none !important;
        /* Ensure hidden items are not interactable */
    }

    /* Thanku Modal */
    .modal-body1 {
        background-image: url("{{ asset('images/image-125.png') }}");
        height: 630px !important;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        padding: 5%;
        justify-content: center;
        background-size: cover;
    }

    .filter-section {
        /* width: 80%; */
        margin: auto;
        backdrop-filter: blur(10px);
        height: max-content;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0.35), rgba(255, 255, 255, 0.35));
        border-radius: 21px;
        padding: 1.2rem;
        position: relative;
    }

    .text-section {
        background-color: #1bab6e;
        width: fit-content;
        /* height: 70%; */
        margin: auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding-block: 3rem;
        border-radius: 10px;

    }

    .main-heading {
        font-size: 56px;
        color: #f0ff6e;
        font-weight: 800;
        margin-top: 1rem;
        text-align: center;
        padding: 0;
    }

    .success-icon>svg {
        margin: auto;
        display: block;
    }

    .text-paragraph {
        font-size: 14px;
        font-weight: 500;
        color: #fff;
        text-align: center;
    }

    .submit-button {
        font-size: 17px;
        font-weight: 700;
        color: white;
        text-align: center;
        background-color: #1bab6e;
        margin: 3rem auto 0;
        /* position: absolute; */
        display: block;
        border: 0;
        outline: none;
        border-radius: 8px;
        padding: 1rem;
        /* bottom: 0%; */
        /* left: 50%; */
        /* transform: translate(-50%,-50%); */

    }

    .text-content {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0 .7rem;

    }

    .close-button {
        font-size: 20px;
        top: 10px;
        right: 10px;
        position: absolute;
        z-index: 999;
        cursor: pointer;
    }
</style>

<script>
    document.getElementById('bookanother').addEventListener('click', function () {
        //const thankyouModal =

        const inspectionModal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));
        const thankyouModal = bootstrap.Modal.getInstance(document.getElementById('userdetails'));
        thankyouModal.hide();
        inspectionModal.show();

    });

    document.addEventListener("DOMContentLoaded", function () {
        const modalElement = document.getElementById('exampleModal');
        const modalInstance = new bootstrap.Modal(modalElement);
    });

    document.getElementById('book-now').addEventListener('click', function () {
        const modalInstance = document.getElementById('exampleModal');
        modalInstance.show();
    });

    document.getElementById('close-inspection-modal').addEventListener('click', function () {
        const inspectionModal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));
        inspectionModal.hide();
    });

    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("city");
        const dropdownList = document.getElementById("dropdown-list");
        const dropdownItems = Array.from(dropdownList.querySelectorAll("li"));

        searchInput.addEventListener("input", function () {
            const filter = searchInput.value.toLowerCase();

            dropdownItems.forEach((item) => {
                const text = item.textContent.toLowerCase();
                if (text.includes(filter)) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });
        });

        dropdownList.addEventListener("click", function (e) {
            if (e.target.tagName === "LI") {
                searchInput.value = e.target.textContent;
                dropdownList.style.display = "none";
            }
        });

        searchInput.addEventListener("focus", function () {
            dropdownList.style.display = "block";
        });

        document.addEventListener("click", function (e) {
            if (!dropdownList.contains(e.target) && e.target !== searchInput) {
                dropdownList.style.display = "none";
            }
        });
    });
</script>

<script>
    let formSubmitting = false;

    const currentUrl = window.location.href;

    const parts = currentUrl.split('/');
    const lastPart = parts[parts.length - 1];

    // Check if last part is a valid numeric ID
    const GpostId = /^\d+$/.test(lastPart) ? lastPart : '';

    // Set values based on postId
    if (GpostId) {
        document.getElementById('post-id-book').value = GpostId;
        document.getElementById('post-url').value = currentUrl;
    } else {
        document.getElementById('post-id-book').value = '';
        document.getElementById('post-url').value = '';
    }
    // const urlSegments = currentUrl.split('/');
    // const postId = urlSegments[urlSegments.length - 1];
    // document.getElementById('post-id').value = postId;
    document.getElementById('car-inspection-form').addEventListener('submit', async function (e) {
        e.preventDefault();

        if (formSubmitting) return;

        const submitButton = document.querySelector('.submit-button');
        const loader = submitButton.querySelector('.loader');
        const buttonText = submitButton.querySelector('.button-text');

        submitButton.disabled = true;
        loader.style.display = 'inline-block';
        buttonText.style.display = 'none';

        document.querySelectorAll('.error-message').forEach(error => error.remove());
        let isValid = true;
        const errorContainer = document.getElementById('error-container');
        errorContainer.innerHTML = '';

        function showError(input, message) {
            const error = document.createElement('div');
            error.className = 'error-message';
            error.style.color = 'red';
            error.style.fontSize = '14px';
            error.style.marginTop = '5px';
            input.parentNode.appendChild(error);
            error.textContent = message;
        }

        const fields = [
            {
                id: 'make-name',
                message: 'Make is required',
                type: 'text',
                invalidMessage: 'Make must contain only letters and spaces'
            },
            {
                id: 'model-name',
                message: 'Model is required',
                type: 'variant',
                invalidMessage: 'Model must contain only letters and spaces'
            },
            {
                id: 'variant-name',
                message: 'Variant is required',
                type: 'variant',
                invalidMessage: 'Variant must contain valid characters (letters, numbers, symbols)'
            },
            {
                id: 'model-year',
                message: 'Model Year is required',
                type: 'year',
                invalidMessage: 'Model Year must be a 4-digit number'
            },
            {
                id: 'date-time',
                message: 'Date & Time is required'
            },
            {
                id: 'full-name',
                message: 'Full Name is required'
            },
            {
                id: 'city-input',
                message: 'City is required'
            },
            {
                id: 'area-input',
                message: 'Area is required'
            }
        ];

        fields.forEach(field => {
            const input = document.getElementById(field.id);
            const value = input.value.trim();

            if (!value) {
                showError(input, field.message);
                isValid = false;
            } else if (field.type === 'text' && !/^[A-Za-z]+(?:\s[A-Za-z]+)*$/.test(value)) {
                showError(input, field.invalidMessage || 'Only letters and spaces allowed');
                isValid = false;
            } else if (field.type === 'variant' && !/^[\w\s\-\/\\().,]+$/.test(value)) {
                showError(input, field.invalidMessage || 'Invalid variant format');
                isValid = false;
            } else if (field.type === 'year' && !/^\d{4}$/.test(value)) {
                showError(input, field.invalidMessage || 'Year must be 4 digits');
                isValid = false;
            }
        });


        fields.forEach(field => {
            const input = document.getElementById(field.id);

            // Remove error message on input/change
            input.addEventListener('input', () => {
                const error = input.parentNode.querySelector('.error-message');
                if (error) {
                    error.remove();
                }
            });
        });

        const phoneInput = document.getElementById('phone_number');
        const phonePattern = /^03\d{9}$/;
        const phoneValue = phoneInput.value.trim();

        if (!phoneValue) {
            showError(phoneInput, 'Phone number is required');
            isValid = false;
        } else if (!phonePattern.test(phoneValue)) {
            showError(phoneInput, 'Phone number must be in the format (starting with 03, 11 digits).');
            isValid = false;
        }

        const emailInput = document.getElementById('email');
        const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        const emailValue = emailInput.value.trim();

        if (!emailValue) {
            showError(emailInput, 'Email is required');
            isValid = false;
        } else if (!emailPattern.test(emailValue)) {
            showError(emailInput, 'Enter a valid email.');
            isValid = false;
        }

        if (!isValid) {
            submitButton.disabled = false;
            loader.style.display = 'none';
            buttonText.style.display = 'inline';
            return;
        }

        formSubmitted = true;

        const data = {
            model_year: document.getElementById('model-year').value,
            model: document.getElementById('model-name').value,
            full_name: document.getElementById('full-name').value,
            make: document.getElementById('make-name').value,
            variant: document.getElementById('variant-name').value,
            engine_capacity: document.getElementById('engine_capacity').value,
            number_of_doors: document.getElementById('number_of_doors').value,
            transmission: document.getElementById('transmission').value,
            fuel_type: document.getElementById('engine_type').value,
            number_of_seats: document.getElementById('seating_capacity').value,
            mileage: document.getElementById('mileage').value,
            phone: phoneValue,
            email: emailValue,
            date_time: document.getElementById('date-time').value,
            city: document.getElementById('city-input').value,
            area: document.getElementById('area-input').value,
            post_id: document.getElementById('post-id-book').value,
            post_url: document.getElementById('post-url').value,
            user_id: document.getElementById('user-id').value
        };

        const wisemarketUrl = @json(config('app.wisemarket_url'));

        try {
            const response = await fetch(wisemarketUrl + "/api/car-inspection", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data),
            });

            const result = await response.json();

            if (result.errors) {
                Object.values(result.errors).forEach(errorMsg => {
                    const errorDiv = document.createElement('div');
                    errorDiv.style.color = 'red';
                    errorDiv.style.fontSize = '14px';
                    errorDiv.style.marginTop = '5px';
                    errorDiv.textContent = errorMsg;
                    errorContainer.appendChild(errorDiv);
                });
                formSubmitted = false;
            } else {
                $("#exampleModal").modal('hide');
                $("#exampleModal form")[0].reset();
                const thankYouModal = new bootstrap.Modal(document.getElementById('userdetails'));
                thankYouModal.show();
            }
        } catch (error) {
            console.error('Error:', error);
            formSubmitted = false;
        } finally {
            submitButton.disabled = false;
            loader.style.display = 'none';
            buttonText.style.display = 'inline';
        }
    });


    document.getElementById('closebutton').addEventListener('click', function () {
        const modalElement = document.getElementById('userdetails');
        const modalInstance1 = bootstrap.Modal.getOrCreateInstance(modalElement);
        modalInstance1.hide();
    });



    document.querySelector('#userdetails .submit-button').addEventListener('click', function () {
        const thankYouModal = bootstrap.Modal.getInstance(document.getElementById('userdetails'));
        thankYouModal.hide();
        const formModal = new bootstrap.Modal(document.getElementById('exampleModal'));
        formModal.show();
    });


    document.getElementById('booking_form').addEventListener('click', function () {
        const formModal = new bootstrap.Modal(document.getElementById('exampleModal'));
        formModal.show();
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let dateTimeInput = document.getElementById("date-time");
        let now = new Date();
        let year = now.getFullYear();
        let month = String(now.getMonth() + 1).padStart(2, '0');
        let day = String(now.getDate()).padStart(2, '0');
        let hours = String(now.getHours()).padStart(2, '0');
        let minutes = String(now.getMinutes()).padStart(2, '0');

        let minDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
        dateTimeInput.min = minDateTime;
    });
</script>
<script>
    var api_header_token = "{{ config('larapen.core.api.token') }}";
    function showLoader(targetSelector) {
        $(targetSelector).css('position', 'relative'); // Ensure relative for absolute overlay

        $(targetSelector).append(`
        <div class="loader-overlay">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `);
    }

    function hideLoader(targetSelector) {
        $(targetSelector + ' .loader-overlay').remove();
    }
    let yearsFetched = false;
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById('exampleModal');
        let yearsFetched = false;

        modal.addEventListener('show.bs.modal', function () {
            if (!yearsFetched) {
                fetchYears();
                yearsFetched = true;
            }
        });

        document.addEventListener('change', function (e) {
            const year = document.getElementById('model-year')?.value;
            const make = document.getElementById('make-name')?.value;
            const model = document.getElementById('model-name')?.value;
            const variant = document.getElementById('variant-name')?.value;

            const resetVehicleInfoFields = () => {
                $('#engine_capacity').val('');
                $('#number_of_doors').val('');
                $('#transmission').val('');
                $('#engine_type').val('');
                $('#seating_capacity').val('');
                $('#mileage').val('');
                hideLoader('#exampleModal .modal-content');
            };

            // Model Year Changed
            if (e.target.id === 'model-year') {
                if (year) {
                    fetchMakesByYear(year);
                    $('#make-name').html('<option value="">Select Make</option>').val('');
                    $('#model-name').html('<option value="">Select Model</option>').val('');
                    $('#variant-name').html('<option value="">Select Variant</option>').val('');
                    resetVehicleInfoFields();
                }
            }

            // Make Changed
            if (e.target.id === 'make-name') {
                if (year && make) {
                    fetchModelsByYearAndMake(year, make);
                    $('#model-name').html('<option value="">Select Model</option>').val('');
                    $('#variant-name').html('<option value="">Select Variant</option>').val('');
                    resetVehicleInfoFields();
                }
            }

            // Model Changed
            if (e.target.id === 'model-name') {
                if (year && make && model) {
                    fetchVariants(year, make, model);
                    $('#variant-name').html('<option value="">Select Variant</option>').val('');
                    resetVehicleInfoFields();
                }
            }

            // Variant Changed
            if (e.target.id === 'variant-name') {
                if (year && make && model && variant) {
                    fetchFullCarData(year, make, model, variant);
                }
            }
        });
    });



    // document.addEventListener("DOMContentLoaded", function () {
    //     const modal = document.getElementById('exampleModal');

    //     modal.addEventListener('show.bs.modal', function () {
    //         if (!yearsFetched) {
    //             fetchYears();
    //             yearsFetched = true;
    //         }
    //         //fetchCities(); // Fetch cities when modal is shown
    //     });

    //     document.addEventListener('change', function (e) {
    //         const year   = document.getElementById('model-year')?.value;
    //         const make   = document.getElementById('make-name')?.value;
    //         const model  = document.getElementById('model-name')?.value;
    //         const variant = document.getElementById('variant-name')?.value;

    //         if (e.target.id === 'model-year') {
    //             if (year) {
    //                 fetchMakesByYear(year);
    //                 $('#model-name').html('<option selected disabled>Select Model</option>');
    //                 $('#variant-name').html('<option selected disabled>Select Variant</option>');
    //                 $('#engine_capacity').val('');
    //                 $('#number_of_doors').val('');
    //                 $('#transmission').val('');
    //                 $('#engine_type').val('');
    //                 $('#seating_capacity').val('');
    //                 $('#mileage').val('');
    //             }
    //         }

    //         if (e.target.id === 'make-name') {
    //             if (year && make) {
    //                 fetchModelsByYearAndMake(year, make);
    //                 $('#variant-name').html('<option selected disabled>Select Variant</option>');
    //                 $('#model-name').html('<option selected disabled>Select Variant</option>');
    //                 $('#engine_capacity').val('');
    //                 $('#number_of_doors').val('');
    //                 $('#transmission').val('');
    //                 $('#engine_type').val('');
    //                 $('#seating_capacity').val('');
    //                 $('#mileage').val('');
    //             }
    //         }

    //         if (e.target.id === 'model-name') {
    //             if (year && make && model) {
    //                 fetchVariants(year, make, model);
    //                 $('#engine_capacity').val('');
    //                 $('#number_of_doors').val('');
    //                 $('#transmission').val('');
    //                 $('#engine_type').val('');
    //                 $('#seating_capacity').val('');
    //                 $('#mileage').val('');
    //             }
    //         }

    //         if (e.target.id === 'variant-name') {
    //             if (year && make && model && variant) {
    //                 fetchFullCarData(year, make, model, variant);
    //             }
    //         }
    //     });
    // });




    // function fetchYears() {
    //     console.log("Fetching years..."); // <-- Make sure this logs
    //     showLoader('#exampleModal .modal-content');

    //     $.ajax({
    //         url: '/api/postAddLookup',
    //         type: 'GET',
    //         dataType: 'json',
    //         headers: {
    //             'X-AppApiToken': api_header_token
    //         },
    //         success: function (response) {
    //             const years = response.data.year || [];
    //             const datalist = document.getElementById("model-years");
    //             datalist.innerHTML = ""; // Clear previous
    //             years.forEach(year => {
    //                 const option = document.createElement("option");
    //                 option.value = year;
    //                 datalist.appendChild(option);
    //             });

    //             hideLoader('#exampleModal .modal-content');
    //         },
    //         error: function (xhr) {
    //             console.error('Failed to fetch years:', xhr);
    //             hideLoader('#exampleModal .modal-content');
    //         }
    //     });
    // }


    function fetchYears() {
        showLoader('#exampleModal .modal-content');

        $.ajax({
            url: '/api/postAddLookup',
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-AppApiToken': api_header_token
            },
            success: function (response) {
                const years = response.data.year || [];
                const select = document.getElementById("model-year");

                years.forEach(year => {
                    const option = document.createElement("option");
                    option.value = year;
                    option.textContent = year;
                    select.appendChild(option);
                });

                hideLoader('#exampleModal .modal-content');
            },
            error: function (xhr) {
                console.error('Failed to fetch years:', xhr);
                hideLoader('#exampleModal .modal-content');
            }
        });
    }

    // function fetchMakesByYear(year) {
    //     showLoader('#exampleModal .modal-content');

    //     $.ajax({
    //         url: '/api/postAddLookup',
    //         type: 'GET',
    //         data: { year: year },
    //         headers: { 'X-AppApiToken': api_header_token },
    //         success: function (response) {
    //             const makes = response.data.makes || [];
    //             const datalist = document.getElementById('make-list');
    //             datalist.innerHTML = '';
    //             makes.forEach(make => {
    //                 const option = document.createElement('option');
    //                 option.value = make;
    //                 datalist.appendChild(option);
    //             });
    //             hideLoader('#exampleModal .modal-content');
    //         },
    //         error: function (xhr) {
    //             hideLoader('#exampleModal .modal-content');
    //         }
    //     });
    // }

    function fetchMakesByYear(year) {
        showLoader('#exampleModal .modal-content');

        $.ajax({
            url: '/api/postAddLookup',
            type: 'GET',
            data: { year: year },
            headers: { 'X-AppApiToken': api_header_token },
            success: function (response) {
                const makes = response.data.makes || [];
                const select = document.getElementById('make-name');
                select.innerHTML = '';

                // Add default placeholder option
                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = 'Select make';
                select.appendChild(defaultOption);
                makes.forEach(make => {
                    const option = document.createElement('option');
                    option.value = make;
                    option.textContent = make;
                    select.appendChild(option);
                });

                hideLoader('#exampleModal .modal-content');
            },
            error: function (xhr) {
                console.error('Failed to fetch makes:', xhr);
                hideLoader('#exampleModal .modal-content');
            }
        });
    }


    function fetchModelsByYearAndMake(year, make) {
        showLoader('#exampleModal .modal-content');
        $.ajax({
            url: '/api/postAddLookup',
            type: 'GET',
            data: { year, make },
            headers: { 'X-AppApiToken': api_header_token },
            success: function (response) {
                const models = response.data.models || [];
                const datalist = document.getElementById('model-name');
                datalist.innerHTML = '';
                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = 'Select model';
                datalist.appendChild(defaultOption);
                models.forEach(model => {
                    const option = document.createElement('option');
                    option.value = model;
                    option.textContent = model;
                    datalist.appendChild(option);
                });
                hideLoader('#exampleModal .modal-content');
            },
            error: function (xhr) {
                hideLoader('#exampleModal .modal-content');
            }
        });
    }

    function fetchVariants(year, make, model) {
        showLoader('#exampleModal .modal-content');

        $.ajax({
            url: '/api/postAddLookup',
            type: 'GET',
            data: { year, make, model },
            headers: { 'X-AppApiToken': api_header_token },
            success: function (response) {
                const variants = response.data.variants || [];
                const datalist = document.getElementById('variant-name');
                datalist.innerHTML = '';
                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = 'Select variant';
                datalist.appendChild(defaultOption);
                variants.forEach(variant => {
                    const option = document.createElement('option');
                    option.value = variant;
                    option.textContent = variant;
                    datalist.appendChild(option);
                });
                hideLoader('#exampleModal .modal-content');
            },
            error: function (xhr) {
                hideLoader('#exampleModal .modal-content');
            }
        });
    }

    function fetchFullCarData(year, make, model, variant) {
        showLoader('#exampleModal .modal-content');

        $.ajax({
            url: '/api/postAddLookup',
            type: 'GET',
            data: {
                year: year,
                make: make,
                model: model,
                variant: variant
            },
            headers: {
                'X-AppApiToken': api_header_token
            },
            success: function (response) {
                hideLoader('#exampleModal .modal-content');

                const carData = response.data.fields || response.data || {};

                if ($.isEmptyObject(carData)) {
                    $('#engine_capacity').val('');
                    $('#number_of_doors').val('');
                    $('#transmission').val('');
                    $('#engine_type').val('');
                    $('#seating_capacity').val('');
                    $('#mileage').val('');
                } else {
                    $('#engine_capacity').val(carData.engine_capacity);
                    $('#number_of_doors').val(carData.number_of_doors);
                    $('#transmission').val(carData.transmission);
                    $('#engine_type').val(carData.engine_type);
                    $('#seating_capacity').val(carData.seating_capacity);
                    $('#mileage').val(carData.mileage);
                }

            },
            error: function (xhr) {
                hideLoader('#exampleModal .modal-content');
            }
        });
    }
    // function fetchCities() {
    //     const citySelect = document.getElementById("city");
    //
    //     // Optional: show loader
    //    // showLoader('#exampleModal .modal-content');
    //
    //     fetch('/ajax/countries/pk/admins/0/0/cities')
    //         .then(response => response.json())
    //         .then(data => {
    //             citySelect.innerHTML = '<option selected disabled value="">Select a city...</option>';
    //
    //             data.items.forEach(city => {
    //                 const option = document.createElement('option');
    //                 option.value = city.text;
    //                 option.setAttribute('data-id', city.id); // Store ID
    //                 option.textContent = city.text;
    //                 citySelect.appendChild(option);
    //             });
    //         })
    //         .catch(error => {
    //             console.error("Failed to load cities:", error);
    //             citySelect.innerHTML = '<option disabled selected>Error loading cities</option>';
    //         })
    //         .finally(() => {
    //             hideLoader('#exampleModal .modal-content');
    //         });
    // }
    // let listenersAttached = false;
    //
    // document.addEventListener("DOMContentLoaded", function () {
    //     const citySelect = document.getElementById("city");
    //
    //     if (!listenersAttached) {
    //         citySelect.addEventListener("change", function () {
    //             const selectedOption = citySelect.options[citySelect.selectedIndex];
    //             const cityId = selectedOption.getAttribute("data-id");
    //             if (cityId) {
    //                 fetchAreas(cityId);
    //             }
    //         });
    //
    //         listenersAttached = true; // ✅ Prevent attaching again
    //     }
    // });
    //
    //
    // function fetchAreas(cityId) {
    //     const areaSelect = document.getElementById("area");
    //     areaSelect.innerHTML = '<option selected disabled>Loading areas...</option>';
    //     showLoader('#exampleModal .modal-content');
    //
    //     fetch(`/ajax/countries/pk/admins/0/0/cities/${cityId}/areas`)
    //         .then(response => response.json())
    //         .then(data => {
    //             areaSelect.innerHTML = '<option selected disabled value="">Select an area...</option>';
    //
    //             data.items.forEach(area => {
    //                 const option = document.createElement('option');
    //                 option.value = area.text;
    //                 option.textContent = area.text;
    //                 areaSelect.appendChild(option);
    //             });
    //         })
    //         .catch(error => {
    //             console.error("Failed to load areas:", error);
    //             areaSelect.innerHTML = '<option disabled selected>Error loading areas</option>';
    //         })
    //         .finally(() => {
    //             hideLoader('#exampleModal .modal-content');
    //         });
    // }

</script>
<script>
    let selectedCityId = null;
    let cityInitialized = false;

    function debounce(func, delay) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), delay);
        };
    }

    // Load all cities (no query)
    async function loadInitialCities() {
        const dropdown = document.getElementById('city-dropdown');
        //dropdown.classList.remove('loading');
        try {
            const res = await fetch(`/ajax/countries/pk/admins/0/0/cities`);
            const data = await res.json();
            renderDropdown(data.items, 'city');
            cityInitialized = true;
        } catch (err) {
            console.error('Error loading cities:', err);
        }
    }

    // Fetch cities with query
    async function searchCities(query) {
        const dropdown = document.getElementById('city-dropdown');
        dropdown.classList.add('loading');
        dropdown.innerHTML = '';
        try {
            const res = await fetch(`/ajax/countries/pk/admins/0/0/cities?q=${encodeURIComponent(query)}`);
            const data = await res.json();
            //dropdown.classList.remove('loading');
            renderDropdown(data.items, 'city');
        } catch (err) {
            dropdown.classList.remove('loading');
            console.error('Error searching cities:', err);
        }
    }

    // Fetch areas by city ID and query
    async function searchAreas(cityId, query) {
        const dropdown = document.getElementById('area-dropdown');
        dropdown.classList.add('loading');
        dropdown.innerHTML = '';
        try {
            const res = await fetch(`/ajax/countries/pk/admins/0/0/cities/${cityId}/areas?q=${encodeURIComponent(query)}`);
            const data = await res.json();

            renderDropdown(data.items, 'area');
        } catch (err) {
            dropdown.classList.remove('loading');
            console.error('Error searching areas:', err);
        }
    }

    // Render cities or areas in dropdown
    function renderDropdown(items, type) {
        const dropdown = document.getElementById(`${type}-dropdown`);
        dropdown.innerHTML = '';
        dropdown.style.display = items.length ? 'block' : 'none';
        dropdown.classList.remove('loading');
        if (!Array.isArray(items) || items.length === 0) {
            const li = document.createElement('li');
            li.textContent = 'No results found';
            li.style.fontStyle = 'italic';
            li.style.color = '#888';
            dropdown.appendChild(li);
            return;
        }
        items.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item.text;
            li.dataset.id = item.id;
            dropdown.appendChild(li);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const cityInput = document.getElementById('city-input');
        const cityDropdown = document.getElementById('city-dropdown');
        const areaInput = document.getElementById('area-input');
        const areaDropdown = document.getElementById('area-dropdown');

        // Load cities when modal is opened
        const modal = document.getElementById('exampleModal');
        modal.addEventListener('show.bs.modal', function () {
            if (!cityInitialized) loadInitialCities();
        });

        // City search
        cityInput.addEventListener('input', debounce((e) => {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                searchCities(query);
            } else {
                loadInitialCities();
            }
        }, 400));

        // City selection
        cityDropdown.addEventListener('click', (e) => {
            if (e.target.tagName === 'LI') {
                cityInput.value = e.target.textContent;
                selectedCityId = e.target.dataset.id;
                areaInput.disabled = false;
                areaInput.value = '';
                areaDropdown.innerHTML = '';
                cityDropdown.style.display = 'none';
            }
        });

        // Area search
        areaInput.addEventListener('input', debounce((e) => {
            const query = e.target.value.trim();
            if (selectedCityId && query.length >= 2) {
                searchAreas(selectedCityId, query);
            } else {
                areaDropdown.innerHTML = '';
            }
        }, 400));

        // Area selection
        areaDropdown.addEventListener('click', (e) => {
            if (e.target.tagName === 'LI') {
                areaInput.value = e.target.textContent;
                areaDropdown.style.display = 'none';
            }
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (!cityDropdown.contains(e.target) && e.target !== cityInput) {
                cityDropdown.style.display = 'none';
            }
            if (!areaDropdown.contains(e.target) && e.target !== areaInput) {
                areaDropdown.style.display = 'none';
            }
        });
    });
</script>


<style>
    .loader-overlay {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1055;
        /* Higher than modal content */
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.6);
        /* faded white overlay */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .loader-overlay .spinner-border {
        width: 3rem;
        height: 3rem;
    }
</style>