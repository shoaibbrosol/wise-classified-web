@php
    $posts ??= [];
    $totalPosts ??= 0;

    $city ??= null;
    $cat ??= null;
@endphp
<style>
    @media (max-width: 576px) {
        .make-grid .item-list {
            width: 50% !important;
        }

        .item-list .item-price {
            font-size: 14px !important;
            font-weight: 800 !important;
        }

        .item-list .items-details .add-title {
            font-size: 14px !important;
        }
    }

    @media (min-width: 577px) {
        .make-grid .item-list {
            width: 33.33% !important;
        }

        .item-list .item-price {
            font-size: 17px !important;
            font-weight: 800 !important;
        }

        .item-list .items-details .add-title {
            font-size: 17px !important;
        }
    }

    @media (min-width: 769px) {
        .make-grid .item-list {
            width: 25% !important;
        }
    }

    .make-grid .item-list .thumbnail {
        border-radius: none !important
    }
</style>
@if (!empty($posts) && $totalPosts > 0)
    @foreach ($posts as $key => $post)
        <div class="item-list p-1 border-0">


            @if (data_get($post, 'featured') == 1)
                @if (!empty(data_get($post, 'payment.package')))
                    @if (data_get($post, 'payment.package.ribbon') != '')
                        <div class="ribbon-horizontal {{ data_get($post, 'payment.package.ribbon') }}">
                            <span>{{ data_get($post, 'payment.package.short_name') }}</span>
                        </div>
                    @endif
                @endif
            @endif

            @php
                $picturePath = data_get($post, 'picture.file_path');
                $pictureAttr = ['class' => 'lazyload thumbnail no-margin'];

                $postUrl = urlGen()->post($post);
                $parentCatUrl = null;
                if (!empty(data_get($post, 'category.parent'))) {
                    $parentCatUrl = urlGen()->category(data_get($post, 'category.parent'), null, $city);
                }
                $catUrl = urlGen()->category(data_get($post, 'category'), null, $city);
                $locationUrl = urlGen()->city(data_get($post, 'city'), null, $cat);
            @endphp

            <div class="row d-flex align-content-between h-100 p-2 border">
                <div class="col-sm-9 col-12 p-0 m-0">
                    <div class="row">
                        <div class="col-sm-3 col-12 no-padding photobox">
                            <div class="add-image w-100">
                                @if (auth()->check())
                                    <span class="photo-count">
                                        <i class="fa-solid fa-camera"></i> {{ data_get($post, 'count_pictures') }}
                                    </span>
                                @endif
                                <a href="{{ $postUrl }}">
                                    @php
                                        $src = data_get($post, 'picture.url.medium');
                                        $webpSrc = data_get($post, 'picture.url.webp.medium');
                                        $alt = str(data_get($post, 'title'))->slug();
                                        echo generateImageHtml($src, $alt, $webpSrc, $pictureAttr);
                                    @endphp
                                </a>
                            </div>
                        </div>

                        <div class="col-sm-9 col-12 add-desc-box pb-0 p-2">
                            <div class="items-details">
                                <div class="add-title px-0"
                                    style="font-size: 17px;font-family: Roboto, Helvetica, Arial, sans-serif; line-height: 20px; ">
                                    <a href="{{ $postUrl }}">
                                        {{ str(data_get($post, 'title'))->limit(70) }}
                                    </a>
                                </div>

                                @php
                                    $showPostInfo =
                                        (!config('settings.listings_list.hide_post_type') &&
                                            config('settings.listing_form.show_listing_type')) ||
                                        !config('settings.listings_list.hide_date') ||
                                        !config('settings.listings_list.hide_category') ||
                                        !config('settings.listings_list.hide_location');
                                @endphp
                                @if ($showPostInfo)
                                    <span class="info-row">
                                        @if (!config('settings.listings_list.hide_post_type') && config('settings.listing_form.show_listing_type'))
                                            @if (!empty(data_get($post, 'postType')))
                                                <span class="add-type business-posts" data-bs-toggle="tooltip"
                                                    data-bs-placement="bottom"
                                                    title="{{ data_get($post, 'postType.name') }}">
                                                    {{ strtoupper(mb_substr(data_get($post, 'postType.name'), 0, 1)) }}
                                                </span>&nbsp;
                                            @endif
                                        @endif
                                        <div>
                                            @if (!config('settings.listings_list.hide_date'))
                                                @if (auth()->check())
                                                    <span class="date"{!! config('lang.direction') == 'rtl' ? ' dir="rtl"' : '' !!}>
                                                        <i class="fa-regular fa-clock"></i> {!! data_get($post, 'created_at_formatted') !!}
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                        <!-- <div>
          @if (!config('settings.listings_list.hide_category'))
<span class="category"{!! config('lang.direction') == 'rtl' ? ' dir="rtl"' : '' !!}>
            <i class="bi bi-folder"></i>&nbsp;
            @if (!empty(data_get($post, 'category.parent')))
<a href="{!! $parentCatUrl !!}" class="info-link">
              {{ data_get($post, 'category.parent.name') }}
             </a>&nbsp;&raquo;&nbsp;
@endif
            <a href="{!! $catUrl !!}" class="info-link">
             {{ data_get($post, 'category.name') }}
            </a>
           </span>
@endif
          </div> -->

                                    </span>
                                @endif

                                @if (config('plugins.reviews.installed'))
                                    @if (view()->exists('reviews::ratings-list'))
                                        @include('reviews::ratings-list')
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-3 col-12 text-end price-box p-2" style="white-space: nowrap;">
                    <div class="row w-100" style="margin-top:-5px!important">
                        <div class="col-12 m-0 p-0 d-flex">

                            <div class="item-price  ww-primary-color fw-extrabold pb-0"
                                style="font-family: Roboto, Helvetica, Arial, sans-serif; font-weight:800px">
                                {!! formatPrice(data_get($post, 'price_formatted')) !!}
                            </div>
                        </div>
                        <div class="px-0 d-flex align-items-center gap-1">
                            @if (!config('settings.listings_list.hide_location'))
                                <svg width="14" height="15" viewBox="0 0 14 15" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_2433_8540)">
                                        <path
                                            d="M6.99984 5.68555C6.61702 5.68555 6.29801 5.81315 6.04281 6.06836C5.7876 6.32357 5.65999 6.64258 5.65999 7.02539C5.65999 7.4082 5.7876 7.72721 6.04281 7.98242C6.29801 8.23763 6.61702 8.36523 6.99984 8.36523C7.38265 8.36523 7.70166 8.23763 7.95687 7.98242C8.21208 7.72721 8.33968 7.4082 8.33968 7.02539C8.33968 6.64258 8.21208 6.32357 7.95687 6.06836C7.70166 5.81315 7.38265 5.68555 6.99984 5.68555ZM4.25179 7.02539C4.25179 6.66081 4.32471 6.31445 4.47054 5.98633C4.61637 5.66732 4.81234 5.38477 5.05843 5.13867C5.30452 4.89258 5.59619 4.69661 5.93343 4.55078C6.26156 4.41406 6.61702 4.3457 6.99984 4.3457C7.38265 4.3457 7.73812 4.41406 8.06624 4.55078C8.40348 4.69661 8.69515 4.89486 8.94124 5.14551C9.18734 5.39616 9.3833 5.68555 9.52913 6.01367C9.67497 6.35091 9.74788 6.70638 9.74788 7.08008C9.74788 7.46289 9.67497 7.81836 9.52913 8.14648C9.3833 8.48372 9.18734 8.77539 8.94124 9.02148C8.69515 9.26758 8.40348 9.46354 8.06624 9.60938C7.73812 9.75521 7.38265 9.82812 6.99984 9.82812C6.61702 9.8099 6.26156 9.72786 5.93343 9.58203C5.59619 9.42708 5.30452 9.22428 5.05843 8.97363C4.81234 8.72298 4.61637 8.42904 4.47054 8.0918C4.32471 7.76367 4.25179 7.4082 4.25179 7.02539ZM6.99984 2.24023C7.46468 2.24023 7.92269 2.31087 8.37386 2.45215C8.82503 2.59342 9.24203 2.79622 9.62484 3.06055C10.0077 3.32487 10.3517 3.6416 10.6571 4.01074C10.9624 4.37988 11.2017 4.7832 11.3748 5.2207C11.5754 5.6582 11.6961 6.1071 11.7371 6.56738C11.7782 7.02767 11.7531 7.49023 11.6619 7.95508C11.5799 8.41992 11.4272 8.86426 11.2039 9.28809C10.9806 9.71191 10.7049 10.0833 10.3768 10.4023L7.46468 13.3281C7.40999 13.3828 7.34163 13.4261 7.2596 13.458C7.17757 13.4899 7.09098 13.5059 6.99984 13.5059C6.90869 13.5059 6.8221 13.4899 6.74007 13.458C6.65804 13.4261 6.58968 13.3828 6.53499 13.3281L3.62288 10.4023C3.29476 10.0833 3.02588 9.70508 2.81624 9.26758C2.60661 8.83008 2.4471 8.39258 2.33773 7.95508C2.21924 7.51758 2.18506 7.06185 2.23519 6.58789C2.28532 6.11393 2.39697 5.6582 2.57015 5.2207C2.74333 4.7832 2.98258 4.37988 3.28792 4.01074C3.59326 3.6416 3.93734 3.32487 4.32015 3.06055C4.73031 2.79622 5.16325 2.59342 5.61898 2.45215C6.07471 2.31087 6.53499 2.24023 6.99984 2.24023ZM11.3748 11.4004C11.8123 10.9629 12.1746 10.4753 12.4618 9.9375C12.7489 9.39974 12.9517 8.83919 13.0702 8.25586C13.1886 7.67253 13.2183 7.07096 13.159 6.45117C13.0998 5.83138 12.9517 5.24349 12.7147 4.6875C12.4868 4.14062 12.1815 3.62793 11.7987 3.14941C11.4159 2.6709 10.9647 2.27214 10.4452 1.95312C9.9165 1.59766 9.36279 1.33333 8.78402 1.16016C8.20524 0.986979 7.61051 0.900391 6.99984 0.900391C6.38916 0.900391 5.79443 0.986979 5.21566 1.16016C4.63688 1.33333 4.08317 1.59766 3.55452 1.95312C3.03499 2.29948 2.59521 2.70508 2.23519 3.16992C1.87516 3.63477 1.57666 4.14062 1.33968 4.6875C1.11182 5.24349 0.968262 5.82227 0.909017 6.42383C0.849772 7.02539 0.879395 7.63607 0.997884 8.25586C1.10726 8.83919 1.3055 9.39974 1.59261 9.9375C1.87972 10.4753 2.24202 10.9629 2.67952 11.4004L5.60531 14.3125C5.80583 14.5221 6.03141 14.6725 6.28206 14.7637C6.53271 14.8548 6.7902 14.9004 7.05452 14.9004C7.31885 14.9004 7.57861 14.848 7.83382 14.7432C8.08903 14.6383 8.3169 14.4948 8.51742 14.3125L11.3748 11.4004Z"
                                            fill="#1F1B2D" fill-opacity="0.5" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_2433_8540">
                                            <rect width="14" height="14" fill="white"
                                                transform="matrix(1 0 0 -1 0 14.9004)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                                <div style="margin-top: 2px;"
                                    class="fw-normal font-size-12 item-location "{!! config('lang.direction') == 'rtl' ? ' dir="rtl"' : '' !!}>
                                    <!-- <i class="bi bi-geo-alt"></i>&nbsp; -->
                                    <a href="{!! $locationUrl !!}" class="info-link color-gray-1">
                                        {{ data_get($post, 'city.name') }}
                                    </a> {{ data_get($post, 'distance_info') }}
                                </div>
                            @endif
                        </div>

                        <div class="px-0 d-flex justify-content-between gap-1">
                            @include('front.post.show.inc.details.fields-values')
                            @if (!empty(data_get($post, 'mileage')))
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
                            @endif
							
                        </div>

                        <div class="col-12 m-0 p-0 d-flex justify-content-end position-absolute end-0 me-3">
                            @if (!empty(data_get($post, 'payment.package')))
                                @if (data_get($post, 'payment.package.has_badge') == 1)
                                    <a class="btn btn-danger btn-sm make-favorite mb-0 mt-1">
                                        <i class="fa-solid fa-certificate"></i>
                                        <span>{{ data_get($post, 'payment.package.short_name') }}</span>
                                    </a>&nbsp;
                                @endif
                            @endif
                            @if (!empty(data_get($post, 'savedByLoggedUser')))
                                <a class="btn btn-success btn-sm make-favorite mb-0 mt-1"
                                    id="{{ data_get($post, 'id') }}">
                                    <i class="bi bi-bookmark-fill"></i> <span>{{ t('Saved') }}</span>
                                </a>
                            @else
                                <a class="btn btn-default btn-sm make-favorite mb-0 mt-1"
                                    id="{{ data_get($post, 'id') }}">
                                    <i class="bi bi-bookmark"></i> <span>{{ t('Save') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="p-4 w-100">
        {{ t('no_result_refine_your_search') }}
    </div>
@endif

@section('after_scripts')
    @parent
    <script>
        {{-- Favorites Translation --}}
        var lang = {
            labelSavePostSave: "{!! t('Save listing') !!}",
            labelSavePostRemove: "{!! t('Remove favorite') !!}",
            loginToSavePost: "{!! t('Please log in to save the Listings') !!}",
            loginToSaveSearch: "{!! t('Please log in to save your search') !!}"
        };
    </script>
@endsection
