@php
	$isPriceFilterCanBeDisplayed = ((isset($cat) && !empty($cat)) && !in_array(data_get($cat, 'type'), ['not-salable']));

	// Clear Filter Button
	$clearFilterBtn = urlGen()->getPriceFilterClearLink($cat ?? null, $city ?? null);
@endphp
@if ($isPriceFilterCanBeDisplayed)
	{{-- Price --}}
	<div class="block-title sidebar-header">
		<h5>
			<span class="fw-bold">
				<a href="javascript:void(0);" id="togglePriceFilter" class="text-dark">
					{{ (!in_array(data_get($cat, 'type'), ['job-offer', 'job-search'])) ? t('price_range') : t('salary_range') }}
					<i id="priceToggleIcon" class="fa-solid fa-chevron-down"></i>
				</a>
			</span> {!! $clearFilterBtn !!}
		</h5>
	</div>

	<div id="priceDropdown" class="block-content list-filter number-range-slider-wrapper" style="display: none;">
		<form role="form" class="form-inline" action="{{ request()->url() }}" method="GET">
			@foreach(request()->except(['page', 'minPrice', 'maxPrice', '_token']) as $key => $value)
				@if (is_array($value))
					@foreach($value as $k => $v)
						@if (is_array($v))
							@foreach($v as $ik => $iv)
								@continue(is_array($iv))
								<input type="hidden" name="{{ $key.'['.$k.']['.$ik.']' }}" value="{{ $iv }}">
							@endforeach
						@else
							<input type="hidden" name="{{ $key.'['.$k.']' }}" value="{{ $v }}">
						@endif
					@endforeach
				@else
					<input type="hidden" name="{{ $key }}" value="{{ $value }}">
				@endif
			@endforeach
			<div class="row px-1 gx-1 gy-1">
				<div class="col-12 mb-3 number-range-slider" id="priceRangeSlider"></div>
				<div class="col-lg-4 col-md-12 col-sm-12">
					<input type="number"
					       min="0"
					       id="minPrice"
					       name="minPrice"
					       class="form-control"
					       placeholder="{{ t('Min') }}"
					       value="{{ request()->query('minPrice') }}"
					>
				</div>
				<div class="col-lg-4 col-md-12 col-sm-12">
					<input type="number"
					       min="0"
					       id="maxPrice"
					       name="maxPrice"
					       class="form-control"
					       placeholder="{{ t('Max') }}"
					       value="{{ request()->query('maxPrice') }}"
					>
				</div>
				<div class="col-lg-4 col-md-12 col-sm-12">
					<button class="btn btn-default btn-block" type="submit">{{ t('go') }}</button>
				</div>
			</div>
		</form>
	</div>

	<div style="clear:both"></div>
@endif

@section('after_scripts')
	@parent
	
	@if ($isPriceFilterCanBeDisplayed)
		<link href="{{ url('assets/plugins/noUiSlider/15.5.0/nouislider.css') }}" rel="stylesheet">
		<style>
			/* Hide Arrows From Input Number */
			.number-range-slider-wrapper input::-webkit-outer-spin-button,
			.number-range-slider-wrapper input::-webkit-inner-spin-button {
				-webkit-appearance: none;
				margin: 0;
			}
			.number-range-slider-wrapper input[type=number] {
				-moz-appearance: textfield;
			}
		</style>
		<script src="{{ url('assets/plugins/noUiSlider/15.5.0/nouislider.js') }}"></script>
		@php
			$minPrice = (int)config('settings.listings_list.min_price', 0);
			$maxPrice = (int)config('settings.listings_list.max_price', 10000);
			$priceSliderStep = (int)config('settings.listings_list.price_slider_step', 50);
			
			$startPrice = (int)request()->query('minPrice', $minPrice);
			$endPrice = (int)request()->query('maxPrice', $maxPrice);
		@endphp
		<script>
			document.addEventListener("DOMContentLoaded", function () {
				// Toggle dropdown visibility
				const togglePriceFilter = document.getElementById("togglePriceFilter");
				const priceDropdown = document.getElementById("priceDropdown");
				const priceToggleIcon = document.getElementById("priceToggleIcon");

				togglePriceFilter.addEventListener("click", function () {
					if (priceDropdown.style.display === "none") {
						priceDropdown.style.display = "block";
						priceToggleIcon.classList.remove("fa-chevron-down");
						priceToggleIcon.classList.add("fa-chevron-up");
					} else {
						priceDropdown.style.display = "none";
						priceToggleIcon.classList.remove("fa-chevron-up");
						priceToggleIcon.classList.add("fa-chevron-down");
					}
				});

				// Price Range Slider Setup
				let minPrice = {{ $minPrice }};
				let maxPrice = {{ $maxPrice }};
				let priceSliderStep = {{ $priceSliderStep }};
				let startPrice = {{ $startPrice }};
				let endPrice = {{ $endPrice }};
				
				let priceRangeSliderEl = document.getElementById('priceRangeSlider');
				noUiSlider.create(priceRangeSliderEl, {
					connect: true,
					start: [startPrice, endPrice],
					step: priceSliderStep,
					range: {
						'min': minPrice,
						'max': maxPrice
					}
				});

				let minPriceEl = document.getElementById('minPrice');
				let maxPriceEl = document.getElementById('maxPrice');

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
	@endif
@endsection
