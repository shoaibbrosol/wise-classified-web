@php
	$isAreaFilterCanBeDisplayed = ((isset($city) && !empty($city)));
    // Clear Filter Button
    $clearFilterBtn = urlGen()->getAreaFilterClearLink($cat ?? null, $area ?? null);

    /*
     * Check if the Area Model exists in the Areas eloquent collection
     * If it doesn't exist in the collection,
     * Then, add it into the Areas eloquent collection
     */
    if (isset($areas, $area) && !collect($areas)->contains($area)) {
        collect($areas)->push($area)->toArray();
    }
@endphp
@if($isAreaFilterCanBeDisplayed)
	{{-- Area --}}
	<div class="block-title has-arrow sidebar-header">
		<h5>
        <span class="fw-bold">
            {{ t('areas') }}
        </span> {!! $clearFilterBtn !!}
		</h5>
	</div>
	<div class="block-content list-filter locations-list">
		<ul class="browse-list list-unstyled long-list">
			@if (isset($areas) && !empty($areas))
				@foreach ($areas as $iArea)
					<li>
						@if (
                            (
                                isset($area)
                                && data_get($area, 'id') == data_get($iArea, 'id')
                            )
                            || request()->input('l') == data_get($iArea, 'id')
                            )
							<strong>
								<a href="{!! urlGen()->area($iArea, null, $city ?? null) !!}" title="{{ data_get($iArea, 'name') }}">
									{{ data_get($iArea, 'name') }}
									@if (config('settings.listings_list.count_areas_listings'))
										<span class="count">&nbsp;{{ data_get($iArea, 'posts_count') ?? 0 }}</span>
									@endif
								</a>
							</strong>
						@else
							<a href="{!! urlGen()->area($iArea, null, $city ?? null) !!}" title="{{ data_get($iArea, 'name') }}">
								{{ data_get($iArea, 'name') }}
								@if (config('settings.listings_list.count_areas_listings'))
									<span class="count">&nbsp;{{ data_get($iArea, 'posts_count') ?? 0 }}</span>
								@endif
							</a>
						@endif
					</li>
				@endforeach
			@endif
		</ul>
	</div>
	<div style="clear:both"></div>
@endif
