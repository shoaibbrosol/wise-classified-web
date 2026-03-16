@php
    $isYearFilterCanBeDisplayed = ((isset($cat) && !empty($cat)) && !in_array(data_get($cat, 'type'), ['not-salable']));
// Clear Filter Button
        $clearFilterBtn = urlGen()->getRegistrationFilterClearLink($cat ?? null, $city ?? null);
@endphp

<div class="block-title has-arrow sidebar-header">
    <h5>
			<span class="fw-bold">
				Registration Year
			</span>{!! $clearFilterBtn !!}
    </h5>
</div>
<div class="block-content list-filter number-range-slider-wrapper">
    <form role="form" class="form-inline" action="{{ request()->url() }}" method="GET">
        <div class="row px-1 gx-1 gy-1">
            <div class="col-lg-4 col-md-12 col-sm-12">
                <input type="number"
                       id="year_from"
                       name="year_from"
                       class="form-control"
                       placeholder="From"
                       value="{{ request()->query('year_from') }}"
                >
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12">
                <input type="number"
                       id="year_to"
                       name="year_to"
                       class="form-control"
                       placeholder="To"
                       value="{{ request()->query('year_to') }}"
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

@endsection
@section('after_scripts')
    @parent

@endsection
