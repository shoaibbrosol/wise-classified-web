@php
    $authUser = auth()->check() ? auth()->user() : null;
    $authUserId = !empty($authUser) ? $authUser->getAuthIdentifier() : 0;
    
    $post ??= [];
@endphp
@php
    $details_items_list = [
        ['name' => data_get($post, 'registration_year'), 'icon' => 'calender.svg'],
        ['name' => data_get($post, 'mileage') ? data_get($post, 'mileage') . ' KMs' : 'N/A', 'icon' => 'meter.svg'],
        // ['name' => data_get($post, 'engine_type'), 'icon' => 'pump.svg'],
        ['name' => data_get($post, 'engine_capacity') ? data_get($post, 'engine_capacity') . ' cc' : 'N/A', 'icon' => 'engine.svg'],
        // ['name' => data_get($post, 'transmission'), 'icon' => 'transmission.svg'],
        ['name' => data_get($post, 'city.name'), 'icon' => 'location.svg'],
        // ['name' => data_get($post, 'color'), 'icon' => 'color.svg'],
        ['name' => data_get($post, 'category.parent.name'), 'icon' => 'car.svg'],
        // ['name' => data_get($post, 'tools'), 'icon' => 'tools.svg'],
        ['name' => data_get($post, 'updated_at_formatted') ? 'Last update: ' . data_get($post, 'updated_at_formatted') : 'N/A' , 'icon' => 'timer.svg'],
        ['name' => data_get($post, 'reference') ? 'Ad Reference: ' . data_get($post, 'reference') : 'N/A', 'icon' => 'reference.svg'],
    ];
@endphp

<style>
    .details_item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 32px;
        border: 1px solid #F5F5F5;
        border-radius: 8px;
    }
</style>
<div class="items-details">
    <ul class="nav nav-tabs" id="itemsDetailsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="item-details-tab" data-bs-toggle="tab" data-bs-target="#item-details"
                role="tab" aria-controls="item-details" aria-selected="true">
                <span class="title-3 lh-base">{{ t('listing_details') }}</span>
            </button>
        </li>
        @if (config('plugins.reviews.installed'))
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="item-{{ config('plugins.reviews.name') }}-tab" data-bs-toggle="tab"
                    data-bs-target="#item-{{ config('plugins.reviews.name') }}" role="tab"
                    aria-controls="item-{{ config('plugins.reviews.name') }}" aria-selected="false">
                    <span class="title-3 lh-base">
                        {{ trans('reviews::messages.Reviews') }} ({{ data_get($post, 'rating_count', 0) }})
                    </span>
                </button>
            </li>
        @endif
    </ul>

    {{-- Tab panes --}}
    <div class="tab-content p-3 mb-3" id="itemsDetailsTabsContent">
        <div class="tab-pane show active" id="item-details" role="tabpanel" aria-labelledby="item-details-tab">
            <div class="row pb-3">
                <div class="items-details-info col-md-12 col-sm-12 col-12 enable-long-words from-wysiwyg">

                    {{-- Title --}}
                    <div class="row">
                        <div style="font-size: 32px; font-weight:700; color: #1F2026;"
                            class="col-12 detail-line-content fw-bold">
                            {!! data_get($post, 'title') !!}
                        </div>
                    </div>

                    <div class="row">
                        {{-- Location --}}
                        <div class="col-md-9 col-sm-9 col-9">
                            <h4 class="d-flex gap-4 fw-normal p-0">
                                <span class="fw-bold"><i class="bi bi-geo-alt"></i> {{ t('location') }}:
                                    <span>
                                        <a href="{!! urlGen()->city(data_get($post, 'city')) !!}">
                                            {{ data_get($post, 'city.name') }}
                                        </a>
                                    </span>
                                    <span>,</span>
                                    <span>
                                        {{ data_get($post, 'area.name') }}
                                    </span>
                                </span>

                                {{-- <div style="height: 22px; width: 1px; background: #BFC0C2;"></div>

								<div class="d-flex gap-2 align-items-center">
									<svg width="22" height="23" viewBox="0 0 22 23" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M9.58597 1.1C9.93996 0.746476 10.4136 0.538456 10.9134 0.516981C11.4132 0.495507 11.903 0.662139 12.286 0.984002L12.414 1.101L14.314 3H17C17.5044 3.00009 17.9901 3.19077 18.3599 3.53384C18.7297 3.8769 18.9561 4.34702 18.994 4.85L19 5V7.686L20.9 9.586C21.2538 9.94004 21.462 10.4139 21.4834 10.9139C21.5049 11.414 21.3381 11.9039 21.016 12.287L20.899 12.414L18.999 14.314V17C18.9991 17.5046 18.8086 17.9906 18.4655 18.3605C18.1224 18.7305 17.6521 18.9572 17.149 18.995L17 19H14.315L12.415 20.9C12.0609 21.2538 11.5871 21.462 11.087 21.4835C10.587 21.505 10.097 21.3382 9.71397 21.016L9.58697 20.9L7.68697 19H4.99997C4.49539 19.0002 4.0094 18.8096 3.63942 18.4665C3.26944 18.1234 3.04281 17.6532 3.00497 17.15L2.99997 17V14.314L1.09997 12.414C0.746165 12.06 0.537968 11.5861 0.516492 11.0861C0.495016 10.586 0.661821 10.0961 0.98397 9.713L1.09997 9.586L2.99997 7.686V5C3.00006 4.4956 3.19074 4.00986 3.53381 3.64009C3.87687 3.27032 4.34699 3.04383 4.84997 3.006L4.99997 3H7.68597L9.58597 1.1ZM11 2.516L9.09997 4.416C8.7678 4.74765 8.32956 4.95191 7.86197 4.993L7.68597 5H4.99997V7.686C5.00009 8.1559 4.83476 8.61083 4.53297 8.971L4.41397 9.101L2.51397 11.001L4.41397 12.9C4.74599 13.232 4.9506 13.6703 4.99197 14.138L4.99997 14.314V17H7.68597C8.15586 16.9999 8.6108 17.1652 8.97097 17.467L9.10097 17.586L11 19.486L12.9 17.586C13.232 17.254 13.6702 17.0494 14.138 17.008L14.314 17H17V14.314C16.9998 13.8441 17.1652 13.3892 17.467 13.029L17.586 12.899L19.486 11L17.586 9.1C17.254 8.76798 17.0493 8.32972 17.008 7.862L17 7.686V5H14.314C13.8441 5.00012 13.3891 4.83479 13.029 4.533L12.899 4.414L10.999 2.514L11 2.516ZM14.08 7.984C14.2599 7.80465 14.5014 7.70053 14.7554 7.69277C15.0093 7.68502 15.2567 7.77422 15.4472 7.94225C15.6378 8.11028 15.7573 8.34455 15.7814 8.59748C15.8055 8.8504 15.7324 9.10301 15.577 9.304L15.493 9.398L10.613 14.278C10.4224 14.4688 10.1685 14.5829 9.89933 14.5988C9.63018 14.6146 9.36458 14.5311 9.15297 14.364L9.05697 14.279L6.65297 11.875C6.47172 11.6955 6.36594 11.4534 6.35729 11.1985C6.34864 10.9435 6.43777 10.6948 6.60644 10.5034C6.7751 10.312 7.01055 10.1923 7.26459 10.1688C7.51863 10.1453 7.77205 10.2198 7.97297 10.377L8.06697 10.46L9.83497 12.228L14.08 7.984Z" fill="#64D74C"/>
										</svg>
										
										
									<div>{{ data_get($post, 'visits') }} Wise Wheels Certified</div>
								</div> --}}

                                <div style="height: 22px; width: 1px; background: #BFC0C2;"></div>


                                <div class="d-flex gap-2 align-items-center">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12 9C12.7956 9 13.5587 9.31607 14.1213 9.87868C14.6839 10.4413 15 11.2044 15 12C15 12.7956 14.6839 13.5587 14.1213 14.1213C13.5587 14.6839 12.7956 15 12 15C11.2044 15 10.4413 14.6839 9.87868 14.1213C9.31607 13.5587 9 12.7956 9 12C9 11.2044 9.31607 10.4413 9.87868 9.87868C10.4413 9.31607 11.2044 9 12 9ZM12 4.5C17 4.5 21.27 7.61 23 12C21.27 16.39 17 19.5 12 19.5C7 19.5 2.73 16.39 1 12C2.73 7.61 7 4.5 12 4.5ZM3.18 12C3.98825 13.6503 5.24331 15.0407 6.80248 16.0133C8.36165 16.9858 10.1624 17.5013 12 17.5013C13.8376 17.5013 15.6383 16.9858 17.1975 16.0133C18.7567 15.0407 20.0117 13.6503 20.82 12C20.0117 10.3497 18.7567 8.95925 17.1975 7.98675C15.6383 7.01424 13.8376 6.49868 12 6.49868C10.1624 6.49868 8.36165 7.01424 6.80248 7.98675C5.24331 8.95925 3.98825 10.3497 3.18 12Z"
                                            fill="#222222" />
                                    </svg>

                                    <div>{{ data_get($post, 'visits') ?: 'N/A' }} Views</div>
                                </div>
                            </h4>
                        </div>

                        {{-- Price / Salary --}}
                        <div class="col-md-3 col-sm-3 col-3 text-end">
                            <h4 class="fw-normal p-0">
                                <span class="fw-bold">
                                    {{ data_get($post, 'price_label') }}
                                </span>
                                <span>
                                    {!! data_get($post, 'price_formatted') !!}
                                    @if (data_get($post, 'negotiable') == 1)
                                        <small class="label bg-success"> {{ t('negotiable') }}</small>
                                    @endif
                                </span>
                            </h4>
                        </div>
                    </div>
                    <hr class="border-0 bg-secondary">

                    {{-- Description --}}
                    <div class="row">
                        <div class="col-12 detail-line-content">
                            {!! data_get($post, 'description') !!}
                        </div>
                    </div>

                    {{-- Details Info --}}
                    <div class="d-flex flex-wrap gap-4">
                        @foreach ($details_items_list as $item)
                        @if($item['name'])
                            <div class="details_item">
                                <img src="{{ asset('images/icon/' . $item['icon']) }}" alt="{{ $item['name'] }}"
                                    width="16" height="16">
                                <div>{{ $item['name'] ?: 'N/A' }}</div>
                            </div>
                        @endif
                        @endforeach
                    </div>

                    {{-- Custom Fields --}}
                    @include('front.post.show.inc.details.fields-values')
                    {{-- @if (!empty(data_get($post, 'mileage')))
                        <div class="row mt-3">
                            <div class="col-12">
                                <h4 class="p-0 my-3"> Milege:</h4>
                                <span
                                    class="d-inline-block border border-inverse bg-light rounded-1 py-1 px-2 my-1 me-1">
                                    {{ data_get($post, 'mileage') }}
                                </span>

                            </div>
                        </div>
                    @endif
                    @if (!empty(data_get($post, 'engine_capacity')))
                        <div class="row mt-3">
                            <div class="col-12">
                                <h4 class="p-0 my-3"> Engine Capacity:</h4>
                                <span
                                    class="d-inline-block border border-inverse bg-light rounded-1 py-1 px-2 my-1 me-1">
                                    {{ data_get($post, 'engine_capacity') }}
                                </span>

                            </div>
                        </div>
                    @endif
                    @if (!empty(data_get($post, 'registration_year')))
                        <div class="row mt-3">
                            <div class="col-12">
                                <h4 class="p-0 my-3"> Registration Year:</h4>
                                <span
                                    class="d-inline-block border border-inverse bg-light rounded-1 py-1 px-2 my-1 me-1">
                                    {{ data_get($post, 'registration_year') }}
                                </span>

                            </div>
                        </div>
                    @endif --}}
                    {{-- Tags --}}
                    @if (!empty(data_get($post, 'tags')))
                        <div class="row mt-3">
                            <div class="col-12">
                                <h4 class="p-0 my-3"><i class="bi bi-tags"></i> {{ t('Tags') }}:</h4>
                                @foreach (data_get($post, 'tags') as $iTag)
                                    <span
                                        class="d-inline-block border border-inverse bg-light rounded-1 py-1 px-2 my-1 me-1">
                                        <a href="{{ urlGen()->tag($iTag) }}">
                                            {{ $iTag }}
                                        </a>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Actions --}}
                    @if (empty($authUserId) || $authUserId != data_get($post, 'user_id'))
                        <div class="row text-center h2 mt-4">
                            <div class="col-4">
                                @if (!empty($authUser))
                                    @if ($authUserId == data_get($post, 'user_id'))
                                        <a href="{{ urlGen()->editPost($post) }}">
                                            <i class="fa-regular fa-pen-to-square" data-bs-toggle="tooltip"
                                                title="{{ t('Edit') }}"></i>
                                        </a>
                                    @else
                                        {!! genEmailContactBtn($post, false, true) !!}
                                    @endif
                                @else
                                    {!! genEmailContactBtn($post, false, true) !!}
                                @endif
                            </div>
                            @if (isVerifiedPost($post))
                                <div class="col-4">
                                    <a class="make-favorite" id="{{ data_get($post, 'id') }}"
                                        href="javascript:void(0)">
                                        @if (!empty($authUser))
                                            @if (!empty(data_get($post, 'savedByLoggedUser')))
                                                <i class="fa-solid fa-bookmark" data-bs-toggle="tooltip"
                                                    title="{{ t('Remove favorite') }}"></i>
                                            @else
                                                <i class="fa-regular fa-bookmark" data-bs-toggle="tooltip"
                                                    title="{{ t('Save listing') }}"></i>
                                            @endif
                                        @else
                                            <i class="fa-regular fa-bookmark" data-bs-toggle="tooltip"
                                                title="{{ t('Save listing') }}"></i>
                                        @endif
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="{{ urlGen()->reportPost($post) }}">
                                        <i class="fa-regular fa-flag" data-bs-toggle="tooltip"
                                            title="{{ t('Report abuse') }}"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

            </div>
        </div>

        @if (config('plugins.reviews.installed'))
            @if (view()->exists('reviews::comments'))
                @include('reviews::comments')
            @endif
        @endif
    </div>

    <div class="content-footer text-start">
        @if (!empty($authUser))
            @if ($authUserId == data_get($post, 'user_id'))
                <a class="btn btn-default" href="{{ urlGen()->editPost($post) }}">
                    <i class="fa-regular fa-pen-to-square"></i> {{ t('Edit') }}
                </a>
            @else
                {!! genPhoneNumberBtn($post) !!}
                {!! genEmailContactBtn($post) !!}
            @endif
        @else
            {!! genPhoneNumberBtn($post) !!}
            {!! genEmailContactBtn($post) !!}
        @endif
    </div>
</div>
