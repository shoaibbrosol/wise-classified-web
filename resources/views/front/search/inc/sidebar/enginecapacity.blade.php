@php
    $isCapacityFilterCanBeDisplayed = ((isset($cat) && !empty($cat)) && !in_array(data_get($cat, 'type'), ['not-salable']));
// Clear Filter Button
        $clearFilterBtn = urlGen()->getEngineCapacityFilterClearLink($cat ?? null, $city ?? null);
@endphp

<div class="block-title has-arrow sidebar-header">
    <h5>
			<span class="fw-bold">
				Engine Capacity(cc)
			</span>{!! $clearFilterBtn !!}
    </h5>
</div>
<div class="block-content list-filter number-range-slider-wrapper">
    <form role="form" class="form-inline" action="{{ request()->url() }}" method="GET">
        <div class="row px-1 gx-1 gy-1">
            <div class="col-12 mb-3 number-range-slider" id="capacityRangeSlider"></div>
            <div class="col-lg-4 col-md-12 col-sm-12">
                <input type="number"
                       min="0"
                       id="cc_from"
                       name="cc_from"
                       class="form-control"
                       placeholder="From"
                       value="{{ request()->query('cc_from') }}"
                >
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12">
                <input type="number"
                       min="0"
                       id="cc_to"
                       name="cc_to"
                       class="form-control"
                       placeholder="To"
                       value="{{ request()->query('cc_to') }}"
                >
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12">
                <button class="btn btn-default btn-block" type="submit">{{ t('go') }}</button>
            </div>
        </div>
    </form>
</div>
<div style="clear:both"></div>

@section('after_scripts')
    @parent

        <link href="{{ url('assets/plugins/noUiSlider/15.5.0/nouislider.css') }}" rel="stylesheet">
        <style>
            /* Hide Arrows From Input Number */
            /* Chrome, Safari, Edge, Opera */
            .number-range-slider-wrapper input::-webkit-outer-spin-button,
            .number-range-slider-wrapper input::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }
            /* Firefox */
            .number-range-slider-wrapper input[type=number] {
                -moz-appearance: textfield;
            }
        </style>

@endsection
@section('after_scripts')
    @parent

        <script src="{{ url('assets/plugins/noUiSlider/15.5.0/nouislider.js') }}"></script>
        @php
            $from = (int)0;
            $to = (int)27000;
            $mileageSliderStep = (int)100;

            $startFrom = (int)request()->query('cc_from', $from);
            $endTo = (int)request()->query('cc_to', $to);
        @endphp
        <script>
            onDocumentReady((event) => {

                let minPrice = {{ $from }};
                let maxPrice = {{ $to }};
                let priceSliderStep = {{ $mileageSliderStep }};

                        {{-- Price --}}
                let startPrice = {{ $startFrom }};
                let endPrice = {{ $endTo }};

                let priceRangeSliderEl = document.getElementById('capacityRangeSlider');
                noUiSlider.create(priceRangeSliderEl, {
                    connect: true,
                    start: [startPrice, endPrice],
                    step: priceSliderStep,
                    keyboardSupport: true,     			 /* Default true */
                    keyboardDefaultStep: 5,    			 /* Default 10 */
                    keyboardPageMultiplier: 5, 			 /* Default 5 */
                    keyboardMultiplier: priceSliderStep, /* Default 1 */
                    range: {
                        'min': minPrice,
                        'max': maxPrice
                    }
                });

                let minPriceEl = document.getElementById('cc_from');
                let maxPriceEl = document.getElementById('cc_to');

                priceRangeSliderEl.noUiSlider.on('update', (values, handle) => {
                    let value = values[handle];

                    if (handle) {
                        maxPriceEl.value = Math.round(value);
                    } else {
                        minPriceEl.value = Math.round(value);
                    }
                });
                minPriceEl.addEventListener('change', (e) => {
                    priceRangeSliderEl.noUiSlider.set([e.target.value, null]);
                });
                maxPriceEl.addEventListener('change', (e) => {
                    if (e.target.value <= maxPrice) {
                        priceRangeSliderEl.noUiSlider.set([null, e.target.value]);
                    }
                });

            });
        </script>

@endsection
