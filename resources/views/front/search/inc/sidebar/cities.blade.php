@php
	// Clear Filter Button
	$clearFilterBtn = urlGen()->getCityFilterClearLink($cat ?? null, $city ?? null);
	
	/*
	 * Check if the City Model exists in the Cities eloquent collection
	 * If it doesn't exist in the collection,
	 * Then, add it into the Cities eloquent collection
	 */
	if (isset($cities, $city) && !collect($cities)->contains($city)) {
		collect($cities)->push($city)->toArray();
	}
@endphp

{{-- City --}}
<div class="block-title  sidebar-header">
	<h5>
		<span class="fw-bold">
			<a href="javascript:void(0);" id="toggleLocations" class="text-dark">
				{{ t('locations') }}
				<i id="locationToggleIcon" class="fa-solid fa-chevron-down"></i>
			</a>
		</span> {!! $clearFilterBtn !!}
	</h5>
</div>

<div id="locationDropdown" class="block-content list-filter locations-list" style="display: none;">
	<ul class="browse-list list-unstyled long-list">
		@if (isset($cities) && !empty($cities))
			@foreach ($cities as $iCity)
				<li>
					@if (
						(
							isset($city)
							&& data_get($city, 'id') == data_get($iCity, 'id')
						)
						|| request()->input('l') == data_get($iCity, 'id')
						)
						<strong>
							<a href="{!! urlGen()->city($iCity, null, $cat ?? null) !!}" title="{{ data_get($iCity, 'name') }}">
								{{ data_get($iCity, 'name') }}
								@if (config('settings.listings_list.count_cities_listings'))
									<span class="count">&nbsp;{{ data_get($iCity, 'posts_count') ?? 0 }}</span>
								@endif
							</a>
						</strong>
					@else
						<a href="{!! urlGen()->city($iCity, null, $cat ?? null) !!}" title="{{ data_get($iCity, 'name') }}">
							{{ data_get($iCity, 'name') }}
							@if (config('settings.listings_list.count_cities_listings'))
								<span class="count">&nbsp;{{ data_get($iCity, 'posts_count') ?? 0 }}</span>
							@endif
						</a>
					@endif
				</li>
			@endforeach
		@endif
	</ul>
</div>

<div style="clear:both"></div>


<script>
	document.addEventListener("DOMContentLoaded", function () {
    const toggleLocations = document.getElementById("toggleLocations");
    const locationDropdown = document.getElementById("locationDropdown");
    const locationToggleIcon = document.getElementById("locationToggleIcon");

    toggleLocations.addEventListener("click", function () {
        if (locationDropdown.style.display === "none") {
            locationDropdown.style.display = "block";
            locationToggleIcon.classList.remove("fa-chevron-down");
            locationToggleIcon.classList.add("fa-chevron-up");
        } else {
            locationDropdown.style.display = "none";
            locationToggleIcon.classList.remove("fa-chevron-up");
            locationToggleIcon.classList.add("fa-chevron-down");
        }
    });
});

</script>