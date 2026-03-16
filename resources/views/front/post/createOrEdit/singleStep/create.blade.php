@extends('front.layouts.master')

@php
    $postTypes ??= [];
    $countries ??= [];
    $picturesLimit ??= 0;
    $picturesLimit = is_numeric($picturesLimit) ? $picturesLimit : 0;
    $picturesLimit = $picturesLimit > 0 ? $picturesLimit : 1;

    // Get the listing pictures (by applying the picture limit)
    $pictures = $picturesInput ?? [];
    $pictures = collect($pictures)->slice(0, $picturesLimit)->all();

    $fiTheme = config('larapen.core.fileinput.theme', 'bs5');
    $serverAllowedImageFormatsJson = collect(getServerAllowedImageFormats())->toJson();
    $authuser = auth()->user();
@endphp
@section('after_styles')
    <style>
        .f_category_icon {
            border: none !important;
        }

        .f_category_icon a {
            border: 1px solid #EDECEC !important;
            border-radius: 4px !important;
            padding: 15px !important;
        }

        .f_category_icon i {
            font-size: 24px !important;
        }

        .f_category_icon .fa-car {
            color: #8282d3 !important;
        }

        .f_category_icon .fa-car-side {
            color: #B9E847 !important;
        }

        .f_category_icon .fa-car-rear {
            color: #E7A52E !important;
        }

        .f_category_icon .fa-car-on {
            color: #E62E6B !important;
        }

        .f_category_icon .bi-car-front {
            color: #fa7722 !important;
        }

        .f_category_icon .fa-car-tunnel {
            color: #14ad14 !important;
        }

        .f_category_icon .fa-truck-moving {
            color: #FF5050 !important;
        }

        .f_category_icon .fa-truck-pickup {
            color: #D82E3D !important;
        }

        .area-dropdown .select2-container {
            width: 100% !important;
        }




        @media screen and (min-width: 992px) {
            .inner-box.category-content {
                height: 95vh;
                display: flex;
                flex-direction: column;
            }

            .scrollable-column {
                position: relative;
                overflow-y: auto;
                height: calc(100vh - 100px);
                padding-right: 15px;
                overflow-x: hidden;

                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            .scrollable-column::-webkit-scrollbar {
                display: none;
            }

            .fixed-column {
                overflow-y: auto;
                height: calc(100vh - 100px);
                padding-right: 15px;
                border-left: 1px solid #cacaca;

                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            .fixed-column::-webkit-scrollbar {
                display: none;
            }


            .form-horizontal {
                display: flex;
                flex-direction: column;
                height: 100%;
            }

            fieldset {
                flex: 1;
                display: flex;
                flex-direction: column;
            }

        }

        .input-group .btn {
            background: #1BA16E !important;
        }

        .alert_remove .alert-dismissible {
            display: none !important;
        }

        .krajee-default.file-preview-frame .kv-file-content {
            width: 100% !important;
            height: auto;
        }

        .krajee-default.file-preview-frame {
            width: 96% !important;
        }

        .krajee-default.file-preview-frame .kv-file-content .file-preview-image {
            width: 100% !important;
            height: auto;
        }

        .form-horizontal .col-form-label {
            text-align: left;
            font-weight: 700;
            font-size: 16px;
        }

        .form-check-input[type=radio] {
            border-radius: 25% !important;
        }

        .custom_radio_box:has(.form-check-input.is-invalid) {
            border: 1px solid red;
        }


        .custom_radio_box {
            width: 48%;
            height: 48px;
            border-radius: 8px;
            border: 1px solid #d3d3d3;
            justify-content: space-between;
            white-space: nowrap;
            display: flex;
            padding: 10px 5px;
            cursor: pointer;
            margin-right: 10px;
            margin-bottom: 8px;
            min-width: fit-content;
            max-width: 100%;
            flex: 1 1 auto;
        }

        .custom_radio_box label {
            font-size: 14px;
            font-weight: 400;
        }

        .custom_input_title {
            height: 48px;
            border: 1px solid #d3d3d3;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .custom_cfContainer_style .row {
            display: block !important;
        }

        .custom_cfContainer_style .row .col-md-8 {
            width: 100% !important;
            display: flex;
            flex-wrap: wrap
        }

        .custom_cfContainer_style .row .col-md-8 .form-control {
            height: 48px !important;
            border: 1px solid #d3d3d3 !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            cursor: pointer !important;
        }

        .custom_cfContainer_style .row .col-md-8 .select2-container--default .select2-selection--single,
        .select2-container--default .select2-selection--single {
            height: 48px !important;
            border: 1px solid #d3d3d3 !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            cursor: pointer !important;
        }

        .custom_input_height {
            height: 48px !important;
        }

        .custom_modal_cat_figma {
            text-align: center;
            padding: 15px;
            border: 1px solid #ddd !important;
            border-radius: 10px;
            background: #fff;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px !important;
        }

        .custom_modal_cat_figma li {
            font-size: 36px;
        }

        .content-box {
            border: none !important;
        }

        #payableFormSubmitButton {
            background-color: #1BA16E;
            width: 100%;
        }

        .select2-container--default .select2-selection--single .select2-selection__clear {
            position: absolute !important;
            right: 5% !important;
            font-size: 25px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 45px !important;
        }
    </style>
@endsection

@section('content')
    @include('front.common.spacer')
    <div class="main-container">
        <div class="container">
            <div class="row">
                @include('front.post.inc.notification')
                <h3 style="font-size: 18px; font-weight:700;">Vehicle Information <a id="lookup-change"><sup
                                class="color-danger">change</sup></a></h3>
                <div class="col-md-12 page-content">

                    <div class="inner-box category-content" style="overflow: visible; background:white;">

                        <div class="row">
                            <div class="col-xl-12">

                                <form class="form-horizontal" id="payableForm" method="POST"
                                      action="{{ request()->fullUrl() }}" enctype="multipart/form-data">
                                    {!! csrf_field() !!}
                                    @honeypot
                                    <fieldset>

                                        {{-- category_id --}}
                                        @php
                                            $categoryIdError =
                                                isset($errors) && $errors->has('category_id') ? ' is-invalid' : '';

                                            $userIdError =
                                                isset($errors) && $errors->has('user_id') ? ' is-invalid' : '';
                                        @endphp
                                        <div class="row">
                                            <div class="col-lg-7 col-md-12 scrollable-column">

                                                @if ($authuser->hasRole('Customer Support'))
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label class="col-md-12 col-form-label{{ $userIdError }}">
                                                                Select User
                                                            </label>
                                                            <div class="col-md-12">
                                                                <select id="user_id" name="user_id"
                                                                        class="form-control input-md{{ $userIdError }}"
                                                                        style="width: 100%">
                                                                    <option value="">-- Select a user --</option>
                                                                </select>

                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="row">
                                                    <div class="col-6">

                                                        <div class="row required">
                                                        <!-- <label
                                      class="col-md-12 col-form-label{{ $categoryIdError }}">{{ t('category') }}
                                                                <sup>*</sup></label> -->
                                                            <label
                                                                    class="col-md-12 col-form-label{{ $categoryIdError }}">Vehicle
                                                                Category
                                                            </label>
                                                            <div class="col-md-12">
                                                                <div id="catsContainer"
                                                                     class="rounded{{ $categoryIdError }} custom_input_title">
                                                                    <a href="#browseCategories" data-bs-toggle="modal"
                                                                       class="cat-link" data-id="0">
                                                                        {{ t('select_a_category') }}
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="category_id" id="categoryId"
                                                                   value="{{ old('category_id', 0) }}">
                                                            <input type="hidden" name="category_type" id="categoryType"
                                                                   value="{{ old('category_type') }}">
                                                        </div>

                                                        @if (config('settings.listing_form.show_listing_type'))
                                                            {{-- post_type_id --}}
                                                            @php
                                                                $postTypeIdError =
                                                                    isset($errors) && $errors->has('post_type_id')
                                                                        ? ' is-invalid'
                                                                        : '';
                                                                $postTypeId = old('post_type_id');
                                                            @endphp
                                                            <div id="postTypeBloc" class="row  required">
                                                                <label
                                                                        class="col-md-12 lol col-form-label{{ $postTypeIdError }}">{{ t('type') }}
                                                                    <sup>*</sup></label>
                                                                <div class="col-md-12 d-flex flex-wrap">
                                                                    @foreach ($postTypes as $postType)
                                                                        <div
                                                                                class="form-check form-check-inline pt-2 custom_radio_box">
                                                                            <label class="form-check-label mb-0"
                                                                                   for="postTypeId-{{ data_get($postType, 'id') }}">
                                                                                {{ data_get($postType, 'label') }}
                                                                            </label>
                                                                            <input name="post_type_id"
                                                                                   id="postTypeId-{{ data_get($postType, 'id') }}"
                                                                                   value="{{ data_get($postType, 'id') }}"
                                                                                   type="radio"
                                                                                   class="form-check-input{{ $postTypeIdError }}"
                                                                                   @checked($postTypeId == data_get($postType, 'id'))>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                                <div class="form-text text-muted">{{ t('post_type_hint') }}
                                                                </div>
                                                            </div>
                                                        @endif

                                                    </div>
                                                    <div class="col-6">


                                                        {{-- title --}}
                                                        @php
                                                            $titleError =
                                                                isset($errors) && $errors->has('title')
                                                                    ? ' is-invalid'
                                                                    : '';
                                                        @endphp
                                                        <label class="col-md-6 col-form-label{{ $titleError }}"
                                                               for="title">{{ t('title') }} <sup>*</sup></label>
                                                        <div class="row  required ">
                                                            <div class="col-md-12">
                                                                <input id="title" name="title"
                                                                       placeholder="{{ t('listing_title') }}"
                                                                       class="form-control input-md{{ $titleError }} custom_input_title"
                                                                       type="text" value="{{ old('title') }}" required>
                                                            <!-- <div class="form-text text-muted">
                    {{ t('a_great_title_needs_at_least_60_characters') }}
                                                                    </div> -->
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>



                                                {{-- description --}}
                                                @php
                                                    $descriptionError =
                                                        isset($errors) && $errors->has('description')
                                                            ? ' is-invalid'
                                                            : '';
                                                    $descriptionErrorLabel = '';
                                                    $descriptionColClass = 'col-md-8';
                                                    if (isWysiwygEnabled()) {
                                                        $descriptionColClass = 'col-md-12';
                                                        $descriptionErrorLabel = $descriptionError;
                                                    }
                                                @endphp
                                                <div class="row  required">
                                                    <label class="col-md-3 col-form-label{{ $descriptionErrorLabel }}"
                                                           for="description">
                                                        {{ t('Description') }} <sup>*</sup>
                                                    </label>
                                                    <div class="{{ $descriptionColClass }}">
                                                        <textarea placeholder="Describe what makes your listing unique..." class="form-control{{ $descriptionError }}"
                                                                  id="description" name="description" rows="15" style="height: 300px">{{ old('description') }}</textarea>
                                                    <!-- <div class="form-text text-muted">
                                 {{ t('describe_what_makes_your_listing_unique') }}...
                                </div> -->
                                                    </div>
                                                </div>
                                                {{-- mileage --}}
                                                @php
                                                    $mileageError =
                                                        isset($errors) && $errors->has('mileage') ? ' is-invalid' : '';
                                                @endphp
                                                <label class="col-md-6 col-form-label{{ $mileageError }}" for="mileage">
                                                    Mileage(KM) <sup>*</sup>
                                                </label>
                                                <div class="row  required">
                                                    <div class="col-md-12">
                                                        <input id="title" name="mileage" placeholder="Mileage"
                                                               class="form-control input-md{{ $mileageError }} custom_input_title"
                                                               type="number" value="{{ old('mileage') }}">
                                                    </div>
                                                </div>
                                                {{-- engine_capacity --}}
                                                @php
                                                    $engineError =
                                                        isset($errors) && $errors->has('engine_capacity')
                                                            ? ' is-invalid'
                                                            : '';
                                                @endphp
                                                <div class="row  required">
                                                    <label class="col-md-6 col-form-label{{ $engineError }}"
                                                           for="mileage">
                                                        Engine Capacity(cc) <sup>*</sup>
                                                    </label>
                                                    <div class="col-md-12">
                                                        <input id="title" name="engine_capacity"
                                                               placeholder="Engine Capacity(cc)"
                                                               class="form-control input-md{{ $engineError }} custom_input_title"
                                                               type="number" value="{{ old('engine_capacity') }}">
                                                    </div>
                                                </div>
                                                {{-- registration_year --}}
                                                {{-- @php
                                                    $yearError =
                                                        isset($errors) && $errors->has('registration_year')
                                                            ? ' is-invalid'
                                                            : '';
                                                @endphp
                                                <div class="row  required">
                                                    <label class="col-md-12 col-form-label{{ $yearError }}"
                                                           for="mileage">
                                                        Registration Year
                                                        <sup>*</sup>
                                                    </label>
                                                    <div class="col-md-12">
                                                        <select name="registration_year"
                                                                class="form-control input-md{{ $yearError }}">
                                                            <option value="">Select Year</option>
                                                            <option value="non"
                                                                    {{ old('registration_year') == 'non' ? 'selected' : '' }}>
                                                                Non Register</option>
                                                            @for ($year = date('Y'); $year >= 1970; $year--)
                                                                <option value="{{ $year }}"
                                                                        {{ old('registration_year') == $year ? 'selected' : '' }}>
                                                                    {{ $year }}</option>
                                                            @endfor
                                                        </select> --}}
                                                        {{--														<input id="title" name="registration_year" --}}
                                                        {{--															   placeholder="Registration Year" --}}
                                                        {{--															   class="form-control input-md{{ $yearError }} custom_input_title" --}}
                                                        {{--															   type="number" value="{{ old('registration_year') }}"> --}}
                                                    {{-- </div>
                                                </div> --}}




                                                {{-- cfContainer --}}
                                                <div id="cfContainer" class="custom_cfContainer_style row"></div>
                                                {{-- price --}}
                                                @php
                                                    $priceError =
                                                        isset($errors) && $errors->has('price') ? ' is-invalid' : '';
                                                    $currencySymbol = config('currency.symbol', 'X');
                                                    $price = old('price');
                                                    $price = \App\Helpers\Num::format($price, 2, '.', '');
                                                    $isPriceMandatory =
                                                        config('settings.listing_form.price_mandatory') == '1';
                                                @endphp
                                                <div id="priceBloc" class="row ">
                                                    <label class="col-md-12 col-form-label{{ $priceError }}"
                                                           for="price">
                                                        {{ t('price') }}{!! $isPriceMandatory ? ' <sup>*</sup>' : '' !!}
                                                    </label>
                                                    <div class="col-md-12">
                                                        <div class="input-group">
                                                            <span class="input-group-text">{!! $currencySymbol !!}</span>
                                                            <input id="price" name="price"
                                                                   class="form-control{{ $priceError }} custom_input_title"
                                                                   placeholder="{{ t('ei_price') }}" type="number"
                                                                   min="0"
                                                                   step="{{ getInputNumberStep((int) config('currency.decimal_places', 2)) }}"
                                                                   value="{!! $price !!}">
                                                            <span class="input-group-text">
                                                                <input id="negotiable" name="negotiable" type="checkbox"
                                                                       value="1"
                                                                       @checked(old('negotiable') == '1')>&nbsp;<label class="form-check-label mb-0" for="negotiable"><small>{{ t('negotiable') }}</small></label>
                                                            </span>
                                                        </div>
                                                        @if (config('settings.listing_form.price_mandatory') != '1')
                                                            <div class="form-text text-muted">{{ t('price_hint') }}</div>
                                                        @endif
                                                    </div>
                                                </div>

                                                {{-- country_code --}}
                                                @php
                                                    $countryCodeError =
                                                        isset($errors) && $errors->has('country_code')
                                                            ? ' is-invalid'
                                                            : '';
                                                    $countryCodeValue = !empty(config('ipCountry.code'))
                                                        ? config('ipCountry.code')
                                                        : 0;
                                                    $countryCodeValue = old('country_code', $countryCodeValue);
                                                @endphp
                                                @if (empty(config('country.code')))
                                                    <div class="row  required">
                                                        <label class="col-md-3 col-form-label{{ $countryCodeError }}"
                                                               for="country_code">
                                                            {{ t('your_country') }} <sup>*</sup>
                                                        </label>
                                                        <div class="col-md-8">
                                                            <select id="countryCode" name="country_code"
                                                                    class="form-control large-data-selecter{{ $countryCodeError }}">
                                                                <option value="0" data-admin-type="0"
                                                                        @selected(empty(old('country_code')))>
                                                                {{ t('select_a_country') }}
                                                                </option>
                                                                @foreach ($countries as $item)
                                                                    <option value="{{ data_get($item, 'code') }}"
                                                                            data-admin-type="{{ data_get($item, 'admin_type') }}"
                                                                            @selected($countryCodeValue == data_get($item, 'code'))>
                                                                    {{ data_get($item, 'name') }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                @else
                                                    <input id="countryCode" name="country_code" type="hidden"
                                                           value="{{ config('country.code') }}">
                                                @endif

                                                @php
                                                    $adminType = config('country.admin_type', 0);
                                                @endphp
                                                @if (config('settings.listing_form.city_selection') == 'select')
                                                    @if (in_array($adminType, ['1', '2']))
                                                        {{-- admin_code --}}
                                                        @php
                                                            $adminCodeError =
                                                                isset($errors) && $errors->has('admin_code')
                                                                    ? ' is-invalid'
                                                                    : '';
                                                        @endphp
                                                        <div id="locationBox" class="row  required">
                                                            <label class="col-md-3 col-form-label{{ $adminCodeError }}"
                                                                   for="admin_code">
                                                                {{ t('location') }} <sup>*</sup>
                                                            </label>
                                                            <div class="col-md-8">
                                                                <select id="adminCode" name="admin_code"
                                                                        class="form-control large-data-selecter{{ $adminCodeError }}">
                                                                    <option value="0" @selected(empty(old('admin_code')))>
                                                                    {{ t('select_your_location') }}
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @else
                                                    <input type="hidden" id="selectedAdminType"
                                                           name="selected_admin_type"
                                                           value="{{ old('selected_admin_type', $adminType) }}">
                                                    <input type="hidden" id="selectedAdminCode"
                                                           name="selected_admin_code"
                                                           value="{{ old('selected_admin_code', 0) }}">
                                                    <input type="hidden" id="selectedCityId" name="selected_city_id"
                                                           value="{{ old('selected_city_id', 0) }}">
                                                    <input type="hidden" id="selectedCityName" name="selected_city_name"
                                                           value="{{ old('selected_city_name') }}">
                                                @endif

                                                {{-- city_id --}}
                                                @php
                                                    $cityIdError =
                                                        isset($errors) && $errors->has('city_id') ? ' is-invalid' : '';
                                                    $areaIdError =
                                                        isset($errors) && $errors->has('area_id') ? ' is-invalid' : '';
                                                @endphp
                                                <label class="col-md-12 col-form-label{{ $cityIdError }}"
                                                       for="city_id">
                                                    {{ t('city') }} <sup>*</sup>
                                                </label>
                                                <div id="cityBox" class="row required">
                                                    <div class="col-md-12">
                                                        <select id="cityId" name="city_id"
                                                                class="form-control large-data-selecter{{ $cityIdError }}">
                                                            <option value="0" @selected(empty(old('city_id')))>
                                                            {{ t('select_a_city') }}
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div id="areaBox" class="row mb-3 required d-none">
                                                    <label class="col-md-12 col-form-label{{ $areaIdError }}"
                                                           for="area_id">
                                                        {{ t('area') }} <sup>*</sup>
                                                    </label>
                                                    <div class="col-md-12 area-dropdown">
                                                        <select id="areaId" name="area_id"
                                                                class="form-control large-data-selecter{{ $areaIdError }}">
                                                            <option class="w-100" value="0"
                                                                    @selected(empty(old('area_id')))>
                                                            {{ t('select_a_area') }}
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- tags --}}
                                                @php
                                                    $tagsError =
                                                        isset($errors) && $errors->has('tags.*') ? ' is-invalid' : '';
                                                    $tags = old('tags');
                                                @endphp
                                                <label class="col-md-12 col-form-label{{ $tagsError }}"
                                                       for="tags">{{ t('Tags') }}</label>
                                                <div class="row ">
                                                    <div class="col-md-12">
                                                        <select id="tags" name="tags[]"
                                                                class="form-control tags-selecter" multiple="multiple">
                                                            @if (!empty($tags))
                                                                @foreach ($tags as $iTag)
                                                                    <option selected="selected">{{ $iTag }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        <div class="form-text text-muted">
                                                            {!! t('tags_hint', [
                                                                'limit' => (int) config('settings.listing_form.tags_limit', 15),
                                                                'min' => (int) config('settings.listing_form.tags_min_length', 2),
                                                                'max' => (int) config('settings.listing_form.tags_max_length', 30),
                                                            ]) !!}
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- is_permanent --}}
                                                @if (config('settings.listing_form.permanent_listings_enabled') == '3')
                                                    <input type="hidden" name="is_permanent" id="isPermanent"
                                                           value="0">
                                                @else
                                                    @php
                                                        $isPermanentError =
                                                            isset($errors) && $errors->has('is_permanent')
                                                                ? ' is-invalid'
                                                                : '';
                                                    @endphp
                                                    <div id="isPermanentBox" class="row  required hide">
                                                        <label class="col-md-3 col-form-label"></label>
                                                        <div class="col-md-8">
                                                            <div class="form-check">
                                                                <input id="isPermanent" name="is_permanent"
                                                                       class="form-check-input mt-1{{ $isPermanentError }}"
                                                                       value="1" type="checkbox"
                                                                       @checked(old('is_permanent') == '1')>
                                                                <label class="form-check-label mt-0" for="is_permanent">
                                                                    {!! t('is_permanent_label') !!}
                                                                </label>
                                                            </div>
                                                            <div class="form-text text-muted">{{ t('is_permanent_hint') }}
                                                            </div>
                                                            <div style="clear:both"></div>
                                                        </div>
                                                        <v>
                                                        @endif
                                                    </div>

                                            </div>
                                            <div class="col-lg-5 col-md-12 fixed-column">

                                                @php
                                                    // Get old pictures from the session if validation fails
                                                    $oldPictures = old('pictures', []);
                                                    $pictures = !empty($oldPictures) ? $oldPictures : ($picturesInput ?? []);
                                                    $pictures = collect($pictures)->slice(0, $picturesLimit)->all();
                                                @endphp
                                                @if (isset($picturesLimit) && is_numeric($picturesLimit) && $picturesLimit > 0)
                                                    {{-- pictures --}}
                                                    @php
                                                        $picturesError =
                                                            isset($errors) && $errors->has('pictures') ? ' is-invalid' : '';
                                                    @endphp
                                                    <div id="picturesBloc" class="input-group row">
                                                        <div class="col-md-3 form-label{{ $picturesError }}">
                                                            {{ t('pictures') }} </div>
                                                        <div class="col-md-8"></div>
                                                        <div class="col-md-12 text-center pt-2"
                                                             style="position: relative; float: {!! config('lang.direction') == 'rtl' ? 'left' : 'right' !!};">
                                                            <div {!! config('lang.direction') == 'rtl' ? 'dir="rtl"' : '' !!} class="file-loading">
                                                                <input id="pictureField" name="pictures[]" type="file"
                                                                       multiple accept="image/*"
                                                                       class="file picimg{{ $picturesError }}">
                                                            </div>
                                                            <div class="form-text text-muted">
                                                                @php
                                                                    $pictureHint =
                                                                        t('add_up_to_x_pictures_text', [
                                                                            'pictures_number' => $picturesLimit,
                                                                        ]) .
                                                                        '<br>' .
                                                                        t('file_types', [
                                                                            'file_types' => getAllowedFileFormatsHint(
                                                                                'image',
                                                                            ),
                                                                        ]);
                                                                @endphp
                                                                {!! $pictureHint !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div id="uploadError" class="mt-2" style="display: none;"></div>
                                                <div class="content-subheading">
                                                    <i class="fa-solid fa-user"></i>
                                                    <strong>{{ t('seller_information') }}</strong>
                                                </div>

                                                {{-- contact_name --}}
                                                @php
                                                    $contactNameError =
                                                        isset($errors) && $errors->has('contact_name') ? ' is-invalid' : '';
                                                @endphp
                                                @if (auth()->check())
                                                    <input id="contactName" name="contact_name" type="hidden"
                                                           value="{{ auth()->user()->name }}">
                                                @else
                                                    <div class="row  required">
                                                        <label class="col-md-12 col-form-label{{ $contactNameError }}"
                                                               for="contact_name">
                                                            {{ t('your_name') }} <sup>*</sup>
                                                        </label>
                                                        <div class="col-md-12 col-lg-12 col-xl-12">
                                                            <div class="input-group">
                                                            <span class="input-group-text"><i
                                                                        class="fa-regular fa-user"></i></span>
                                                                <input id="contactName" name="contact_name"
                                                                       placeholder="{{ t('your_name') }}"
                                                                       class="form-control input-md{{ $contactNameError }} custom_input_height"
                                                                       type="text" value="{{ old('contact_name') }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                {{-- auth_field (as notification channel) --}}
                                                @php
                                                    $authFields = getAuthFields(true);
                                                    $authFieldError =
                                                        isset($errors) && $errors->has('auth_field') ? ' is-invalid' : '';
                                                    $usersCanChooseNotifyChannel = isUsersCanChooseNotifyChannel();
                                                    $authFieldValue = $usersCanChooseNotifyChannel
                                                        ? old('auth_field', getAuthField())
                                                        : getAuthField();
                                                @endphp
                                                @if ($usersCanChooseNotifyChannel)
                                                    <div class="row  required">
                                                        <label class="col-md-12 col-form-label"
                                                               for="auth_field">{{ t('notifications_channel') }}
                                                            <sup>*</sup></label>
                                                        <div class="col-md-12">
                                                            @foreach ($authFields as $iAuthField => $notificationType)
                                                                <div class="form-check form-check-inline pt-2">
                                                                    <input name="auth_field"
                                                                           id="{{ $iAuthField }}AuthField"
                                                                           value="{{ $iAuthField }}"
                                                                           class="form-check-input auth-field-input{{ $authFieldError }} custom_input_height"
                                                                           type="radio" @checked($authFieldValue == $iAuthField) }}>
                                                                    <label class="form-check-label mb-0"
                                                                           for="{{ $iAuthField }}AuthField">
                                                                        {{ $notificationType }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                            <div class="form-text text-muted">
                                                                {{ t('notifications_channel_hint') }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <input id="{{ $authFieldValue }}AuthField" name="auth_field"
                                                           type="hidden" value="{{ $authFieldValue }}">
                                                @endif

                                                @php
                                                    $forceToDisplay = isBothAuthFieldsCanBeDisplayed()
                                                        ? ' force-to-display'
                                                        : '';
                                                @endphp

                                                {{-- email --}}
                                                @php
                                                    $emailError =
                                                        isset($errors) && $errors->has('email') ? ' is-invalid' : '';
                                                    $emailValue =
                                                        auth()->check() && isset(auth()->user()->email)
                                                            ? auth()->user()->email
                                                            : '';
                                                @endphp
                                                <div class="row  auth-field-item required{{ $forceToDisplay }}">
                                                    <label class="col-md-12 col-form-label{{ $emailError }}"
                                                           for="email">{{ t('email') }}
                                                        @if (getAuthField() == 'email')
                                                            <sup>*</sup>
                                                        @endif
                                                    </label>
                                                    <div class="col-md-12 col-lg-12 col-xl-12">
                                                        <div class="input-group">
                                                        <span class="input-group-text"><i
                                                                    class="fa-regular fa-envelope"></i></span>
                                                            <input id="email" name="email"
                                                                   class="form-control{{ $emailError }} custom_input_height"
                                                                   placeholder="{{ t('email_address') }}" type="text"
                                                                   value="{{ old('email', $emailValue) }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- phone --}}
                                                @php
                                                    $phoneError =
                                                        isset($errors) && $errors->has('phone') ? ' is-invalid' : '';
                                                    $phoneValue = null;
                                                    $phoneCountryValue = config('country.code');
                                                    if (
                                                        auth()->check() &&
                                                        isset(auth()->user()->country_code) &&
                                                        !empty(auth()->user()->phone) &&
                                                        isset(auth()->user()->phone_country)
                                                        // && auth()->user()->country_code == config('country.code')
                                                    ) {
                                                        $phoneValue = auth()->user()->phone;
                                                        $phoneCountryValue = auth()->user()->phone_country;
                                                    }
                                                    $phoneValue = phoneE164($phoneValue, $phoneCountryValue);
                                                    $phoneValueOld = phoneE164(
                                                        old('phone', $phoneValue),
                                                        old('phone_country', $phoneCountryValue),
                                                    );
                                                @endphp
                                                <div class="row  auth-field-item required{{ $forceToDisplay }}">
                                                    <label class="col-md-12 col-form-label{{ $phoneError }}"
                                                           for="phone">{{ t('phone_number') }}
                                                        @if (getAuthField() == 'phone')
                                                            <sup>*</sup>
                                                        @endif
                                                    </label>
                                                    <div class="col-md-12 col-lg-12 col-xl-12 custom_input_height">
                                                        <div class="input-group">
                                                            <input id="phone" name="phone"
                                                                   class="form-control input-md{{ $phoneError }} custom_input_height"
                                                                   type="tel" value="{{ $phoneValueOld }}">
                                                            <span class="input-group-text iti-group-text">
                                                            <input id="phoneHidden" name="phone_hidden" type="checkbox"
                                                                   value="1"
                                                                   @checked(old('phone_hidden') == '1')>&nbsp;<label for="phoneHidden" class="mb-0"><small>{{ t('Hide') }}</small></label>
                                                        </span>
                                                        </div>
                                                        <input name="phone_country" type="hidden"
                                                               value="{{ old('phone_country', $phoneCountryValue) }}">
                                                    </div>
                                                </div>

                                                @if (!auth()->check())
                                                    @if (in_array(config('settings.listing_form.auto_registration'), [1, 2]))
                                                        {{-- auto_registration --}}
                                                        @if (config('settings.listing_form.auto_registration') == 1)
                                                            @php
                                                                $autoRegistrationError =
                                                                    isset($errors) && $errors->has('auto_registration')
                                                                        ? ' is-invalid'
                                                                        : '';
                                                            @endphp
                                                            <div class="row  required">
                                                                <label class="col-md-12 col-form-label"></label>
                                                                <div class="col-md-12">
                                                                    <div class="form-check">
                                                                        <input name="auto_registration" id="auto_registration"
                                                                               class="form-check-input{{ $autoRegistrationError }}"
                                                                               value="1" type="checkbox" checked="checked">
                                                                        <label class="form-check-label"
                                                                               for="auto_registration">
                                                                            {!! t('I want to register by submitting this listing') !!}
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-text text-muted">
                                                                        {{ t('You will receive your authentication information by email') }}
                                                                    </div>
                                                                    <div style="clear:both"></div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <input type="hidden" name="auto_registration"
                                                                   id="auto_registration" value="1">
                                                        @endif
                                                    @endif
                                                @endif

                                                @include('front.post.createOrEdit.singleStep.inc.packages')

                                                @include('front.layouts.inc.tools.captcha', [
                                                    'colLeft' => 'col-md-3',
                                                    'colRight' => 'col-md-8',
                                                ])

                                                @if (!auth()->check())
                                                    {{-- accept_terms --}}
                                                    @php
                                                        $acceptTermsError =
                                                            isset($errors) && $errors->has('accept_terms')
                                                                ? ' is-invalid'
                                                                : '';
                                                    @endphp
                                                    <div class="row  required">
                                                        <label class="col-md-12 col-form-label"></label>
                                                        <div class="col-md-12">
                                                            <div class="form-check">
                                                                <input name="accept_terms" id="acceptTerms"
                                                                       class="form-check-input{{ $acceptTermsError }}"
                                                                       value="1" type="checkbox"
                                                                       @checked(old('accept_terms') == '1')>
                                                                <label class="form-check-label" for="acceptTerms"
                                                                       style="font-weight: normal;">
                                                                    {!! t('accept_terms_label', ['attributes' => getUrlPageByType('terms')]) !!}
                                                                </label>
                                                            </div>
                                                            <div style="clear:both"></div>
                                                        </div>
                                                    </div>

                                                    {{-- accept_marketing_offers --}}
                                                    @php
                                                        $acceptMarketingOffersError =
                                                            isset($errors) && $errors->has('accept_marketing_offers')
                                                                ? ' is-invalid'
                                                                : '';
                                                    @endphp
                                                    <div class="row  required">
                                                        <label class="col-md-12 col-form-label"></label>
                                                        <div class="col-md-12">
                                                            <div class="form-check">
                                                                <input name="accept_marketing_offers"
                                                                       id="acceptMarketingOffers"
                                                                       class="form-check-input{{ $acceptMarketingOffersError }}"
                                                                       value="1" type="checkbox"
                                                                       @checked(old('accept_marketing_offers') == '1')>
                                                                <label class="form-check-label" for="acceptMarketingOffers"
                                                                       style="font-weight: normal;">
                                                                    {!! t('accept_marketing_offers_label') !!}
                                                                </label>
                                                            </div>
                                                            <div style="clear:both"></div>
                                                        </div>
                                                    </div>
                                                @endif
                                                {{-- Button --}}
                                                <div class="row  pt-3">
                                                    <div class="col-md-12 text-center">
                                                        <button id="payableFormSubmitButton"
                                                                class="btn btn-primary btn-lg">{{ t('submit') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </fieldset>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>

            <!-- <div class="col-md-3 reg-sidebar">
                              @include('front.post.createOrEdit.inc.right-sidebar')
                    </div> -->

            </div>
        </div>
    </div>
    @include('front.post.createOrEdit.inc.category-modal')
    @include('front.post.createOrEdit.inc.lookup')
@endsection

@section('after_styles')
    <link href="{{ url('assets/plugins/bootstrap-fileinput/css/fileinput.min.css') }}" rel="stylesheet">
    @if (config('lang.direction') == 'rtl')
        <link href="{{ url('assets/plugins/bootstrap-fileinput/css/fileinput-rtl.min.css') }}" rel="stylesheet">
    @endif
    @if (str_starts_with($fiTheme, 'explorer'))
        <link href="{{ url('assets/plugins/bootstrap-fileinput/themes/' . $fiTheme . '/theme.min.css') }}"
              rel="stylesheet">
    @endif
    <style>
        .krajee-default.file-preview-frame:hover:not(.file-preview-error) {
            box-shadow: 0 0 5px 0 #666666;
        }

        .file-loading:before {
            content: " {{ t('loading_wd') }}";
        }
    </style>
@endsection

@section('after_scripts')
    <script src="{{ url('assets/plugins/bootstrap-fileinput/js/plugins/sortable.min.js') }}" type="text/javascript">
    </script>
    <script src="{{ url('assets/plugins/bootstrap-fileinput/js/fileinput.min.js') }}" type="text/javascript"></script>
    <script src="{{ url('assets/plugins/bootstrap-fileinput/themes/' . $fiTheme . '/theme.js') }}" type="text/javascript">
    </script>
    <script src="{{ url('common/js/fileinput/locales/' . config('app.locale') . '.js') }}" type="text/javascript">
    </script>

    @include('front.post.createOrEdit.multiSteps.inc.photos-alert-js')

    <script>
        $("#payableForm").on("submit", function() {
            $("#payableFormSubmitButton").prop("disabled", true); // Disable button
        });
        $("#payableFormSubmitButton").click(function() {
            $(this).closest("form").submit();
        });

        let options = {};
        options.theme = '{{ $fiTheme }}';
        options.language = '{{ config('app.locale') }}';
        options.rtl = {{ config('lang.direction') == 'rtl' ? 'true' : 'false' }};
        options.overwriteInitial = false;
        options.showCaption = false;
        options.showPreview = true;
        options.allowedFileExtensions = {!! $serverAllowedImageFormatsJson !!};
        options.uploadUrl = null;
        options.uploadAsync = false;
        options.showCancel = false;
        options.showUpload = false;
        options.showRemove = false;
        options.showBrowse = true;
        options.browseClass = 'btn btn-primary';
        options.minFileSize = {{ (int) config('settings.upload.min_image_size', 0) }};
        options.maxFileSize = {{ (int) config('settings.upload.max_image_size', 1000) }};
        options.browseOnZoneClick = true;
        options.minFileCount = 0;
        options.maxFileCount = {{ $picturesLimit }};
        options.validateInitialCount = true;
        options.initialPreview = [];
        options.initialPreviewAsData = true;
        options.initialPreviewFileType = 'image';
        options.initialPreviewConfig = [];
        options.fileActionSettings = {
            showRotate: false,
            showUpload: false,
            showDrag: true,
            showRemove: true,
            removeClass: 'btn btn-outline-danger btn-sm',
            showZoom: true,
            zoomClass: 'btn btn-outline-secondary btn-sm',
        };
        options.elErrorContainer = '#uploadError';
        options.msgErrorClass = 'alert alert-block alert-danger';
        @if (session()->has('temp_base64_pictures'))
                @foreach (session('temp_base64_pictures') as $idx => $file)
            options.initialPreview[{{ $idx }}] = '{{ $file['data'] }}';
        options.initialPreviewConfig[{{ $idx }}] = {
            key: {{ $idx }},
            caption: '{{ $file['name'] }}',
            size: {{ $file['size'] }},
        };
        @endforeach
                @endif
{{--        @if (!empty($pictures) && isset($disk))--}}
{{--                @foreach ($pictures as $idx => $filePath)--}}
{{--                @continue(empty($filePath))--}}
{{--                @php--}}
{{--                    // $pictureUrl = thumbParam($filePath)->setOption('picture-md')->url();--}}
{{--                    // $pictureUrl = hasTemporaryPath($filePath) ? $disk->url($filePath) : $pictureUrl;--}}
{{--                    $pictureUrl = thumbService($filePath)->resize('picture-md')->url();--}}
{{--                    $deleteUrl = url('posts/create/photos/' . $idx . '/delete');--}}

{{--                    try {--}}
{{--                        $fileSize = $disk->exists($filePath) ? (int) $disk->size($filePath) : 0;--}}
{{--                    } catch (\Throwable $e) {--}}
{{--                        $fileSize = 0;--}}
{{--                    }--}}
{{--                @endphp--}}
{{--            options.initialPreview[{{ $idx }}] = '{{ $pictureUrl }}';--}}
{{--        options.initialPreviewConfig[{{ $idx }}] = {};--}}
{{--        options.initialPreviewConfig[{{ $idx }}].key = {{ (int) $idx }};--}}
{{--        options.initialPreviewConfig[{{ $idx }}].caption = '{{ basename($filePath) }}';--}}
{{--        options.initialPreviewConfig[{{ $idx }}].size = {{ $fileSize }};--}}
{{--        options.initialPreviewConfig[{{ $idx }}].url = '{{ $deleteUrl }}';--}}
{{--        @endforeach--}}
{{--        @endif--}}

        onDocumentReady((event) => {
                    {{-- fileinput --}}
            let pictureFieldEl = $('#pictureField');
            pictureFieldEl.fileinput(options);

            /* Show the upload status message */
            pictureFieldEl.on('filebatchpreupload', function(event, data) {
                $('#uploadSuccess').html('<ul></ul>').hide();
            });

            /* Auto-upload files */
            pictureFieldEl.on('filebatchselected', function(event, files) {
                $(this).fileinput('upload');
            });

            /* Show the upload success message */
            pictureFieldEl.on('filebatchuploadsuccess', function(event, data) {
                /* Show uploads success messages */
                let out = '';
                $.each(data.files, function(key, file) {
                    if (typeof file !== 'undefined') {
                        let fileName = file.name;
                        fileName = '<strong>' + fileName + '</strong>';

                        let message = '<li>{!! escapeStringForJs(t('fileinput_file_uploaded_successfully')) !!}</li>';
                        message = message.replace('{fileName}', fileName);

                        out = out + message;
                    }
                });
                let uploadSuccessEl = $('#uploadSuccess');
                uploadSuccessEl.find('ul').append(out);
                uploadSuccessEl.fadeIn('slow');

                /* Change button label */

            });

            /* Show upload error message */
            // pictureFieldEl.on('filebatchuploaderror', function (event, data, msg) {
            // 	showErrorMessage(msg);
            // });

            /* Before deletion */
            pictureFieldEl.on('filepredelete', function(jqXHR) {
                let abort = true;
                if (confirm("{{ t('Are you sure you want to delete this picture') }}")) {
                    abort = false;
                }
                return abort;
            });

            /* Show the deletion success message */
            pictureFieldEl.on('filedeleted', function(event, key, jqXHR, data) {
                /* Check local vars */
                if (typeof jqXHR.responseJSON === 'undefined') {
                    return false;
                }

                let obj = jqXHR.responseJSON;
                if (typeof obj.status === 'undefined' || typeof obj.message === 'undefined') {
                    return false;
                }

                /* Deletion Notification */
                if (parseInt(obj.status) === 1) {
                    showSuccessMessage(obj.message);
                } else {
                    showErrorMessage(obj.message);
                }
            });

            /* Show deletion error message */
            pictureFieldEl.on('filedeleteerror', function(event, data, msg) {
                showErrorMessage(msg);
            });

            /* Reorder (Sort) files */
            pictureFieldEl.on('filesorted', function(event, params) {
                reorderPictures(params);
            });
        });

        /**
         * Reorder (Sort) pictures
         * @param params
         * @returns {boolean}
         */
        async function reorderPictures(params) {
            if (typeof params.stack === 'undefined') {
                return false;
            }

            waitingDialog.show('{{ t('Processing') }}...');

            let url = siteUrl + '/posts/create/photos/reorder';
            const _tokenEl = document.querySelector('input[name=_token]');
            let data = {
                'params': params,
                '_token': _tokenEl.value ?? null
            };

            try {
                const json = await httpRequest('POST', url, data);

                setTimeout(function() {
                    waitingDialog.hide();
                }, 250);

                if (typeof response.status === 'undefined') {
                    return false;
                }

                /* Reorder Notification */
                if (parseInt(json.status) === 1) {
                    showSuccessMessage(json.message);
                } else {
                    showErrorMessage(json.message);
                }
            } catch (error) {
                let message = getErrorMessage(error);
                if (message !== null) {
                    showErrorMessage(message);
                }
            }
            return false;
        }
    </script>

    <script>
        var haveErrors = {{ isset($errors) && count($errors) > 0 ? 'true' : 'false' }};
var api_header_token = "{{ config('larapen.core.api.token') }}";

let lookupYear = [],
    lookupMake = [],
    lookupModel = [],
    lookupVariant = [];
let lookupSelectedYear = null,
    lookupSelectedMake = null,
    lookupSelectedModel = null,
    lookupSelectedVariant = null;

$(function() {
    $('#lookup-change').on('click', function() {
        $('#lookupmodal').modal('show');
        fetchYears();
    });

    const hasInteracted = sessionStorage.getItem('formInteracted');

    if (!haveErrors && !hasInteracted) {
        $('#lookupmodal').modal('show');
        fetchYears();
    }
});

function showLoader(targetSelector) {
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

function fetchYears() {
    showLoader('#lookupmodal .modal-content');
    $.ajax({
        url: '/api/postAddLookup',
        type: 'GET',
        dataType: 'json',
        headers: {
            'X-AppApiToken': api_header_token
        },
        success: function(response) {
            lookupYear = response.data.year || [];
            activeHeader('year');
            renderYear();
            hideLoader('#lookupmodal .modal-content');
        },
        error: function(xhr) {
            console.error('Failed to fetch years:', xhr);
            hideLoader('#lookupmodal .modal-content');
        }
    });
}

function renderYear() {
    const container = $('#lookup-year').empty();
    lookupYear.forEach((year, index) => {
        container.append(`
            <button class="btn variant-button text-start position-relative" data-index="${year}">
                ${year}
            </button>
        `);
    });

    function resetHeaders() {
    $('#year-header, #make-header, #model-header, #variant-header').removeClass('column-header-active').addClass('column-header');
}


    $('#lookup-year .variant-button').on('click', function() {
        $('#lookup-year .variant-button').removeClass('active');
        $(this).addClass('active');
        lookupSelectedYear = $(this).data('index');

 // 🔄 Reset all dependent selections
    lookupSelectedMake = null;
    lookupSelectedModel = null;
    lookupSelectedVariant = null;

    lookupMake = [];
    lookupModel = [];
    lookupVariant = [];

    // 🔄 Clear UI sections for Make, Model, Variant
    $('#lookup-make').empty();
    $('#lookup-model').empty();
    $('#lookup-variant').empty();

    // 🔄 Reset headers
    resetHeaders();
    activeHeader('make');

        fetchMakes();
    });
}

function fetchMakes() {
    showLoader('#lookup-make');
    $.ajax({
        url: '/api/postAddLookup',
        type: 'GET',
        dataType: 'json',
        data: {
            year: lookupSelectedYear
        },
        headers: {
            'X-AppApiToken': api_header_token
        },
        success: function(response) {
            lookupMake = response.data.makes || [];
            activeHeader('make');
            renderMake();
            hideLoader('#lookup-make');
        },
        error: function(xhr) {
            console.error('Failed to fetch makes:', xhr);
            hideLoader('#lookup-make');
        }
    });
}

function renderMake() {
    const container = $('#lookup-make').empty();
    lookupMake.forEach((make, index) => {
        container.append(`
            <button class="btn variant-button text-start position-relative" data-index="${make}">
                ${make}
            </button>
        `);
    });

    $('#lookup-make .variant-button').on('click', function() {
        $('#lookup-make .variant-button').removeClass('active');
        $(this).addClass('active');
        lookupSelectedMake = $(this).data('index');
        fetchModels(lookupSelectedMake);
    });
}

function fetchModels(makeId) {
    showLoader('#lookup-model');
    $.ajax({
        url: '/api/postAddLookup',
        type: 'GET',
        dataType: 'json',
        data: {
            year: lookupSelectedYear,
            make: makeId
        },
        headers: {
            'X-AppApiToken': api_header_token
        },
        success: function(response) {
            activeHeader('model');
            lookupModel = response.data.models || [];
            renderModel();
            hideLoader('#lookup-model');
        },
        error: function(xhr) {
            console.error('Failed to fetch models:', xhr);
            hideLoader('#lookup-model');
        }
    });
}

function renderModel() {
    lookupSelectedVariant = null;
    $('#lookup-variant').empty();
    const container = $('#lookup-model').empty();
    lookupModel.forEach((model, index) => {
        container.append(`
            <button class="btn variant-button text-start position-relative" data-index="${model}">
                ${model}
            </button>
        `);
    });

    $('#lookup-model .variant-button').on('click', function() {
        $('#lookup-model .variant-button').removeClass('active');
        $(this).addClass('active');
        lookupSelectedModel = $(this).data('index');
        fetchVariants(lookupSelectedMake, lookupSelectedModel);
    });
}

function fetchVariants(makeId, modelId) {
    showLoader('#lookup-variant');
    $.ajax({
        url: '/api/postAddLookup',
        type: 'GET',
        dataType: 'json',
        data: {
            year: lookupSelectedYear,
            make: makeId,
            model: modelId
        },
        headers: {
            'X-AppApiToken': api_header_token
        },
        success: function(response) {
            activeHeader('variant');
            lookupVariant = response.data.variants || [];
            renderVariant();
            hideLoader('#lookup-variant');
        },
        error: function(xhr) {
            console.error('Failed to fetch variants:', xhr);
            hideLoader('#lookup-variant');
        }
    });
}

function renderVariant() {
    const container = $('#lookup-variant').empty();
    lookupVariant.forEach((variant, index) => {
        container.append(`
            <button class="btn variant-button text-start position-relative" data-index="${variant}">
                ${variant} <br>
                <small class="text-muted">${variant.details || ''}</small>
            </button>
        `);
    });

    $('#lookup-variant .variant-button').on('click', function() {
        $('#lookup-variant .variant-button').removeClass('active');
        $(this).addClass('active');
        lookupSelectedVariant = $(this).data('index');
    });
}

$('.confirm-btn button').on('click', function() {
    if (!lookupSelectedYear || !lookupSelectedMake || !lookupSelectedModel || !lookupSelectedVariant) {
        alert('Please select year, make, model, and variant.');
        return;
    }

    $.ajax({
        url: '/api/postAddLookup',
        type: 'GET',
        dataType: 'json',
        data: {
            year: lookupSelectedYear,
            make: lookupSelectedMake,
            model: lookupSelectedModel,
            variant: lookupSelectedVariant
        },
        headers: {
            'X-AppApiToken': api_header_token
        },
        success: function(response) {
            if (response.data.fields) {
                fillFormFieldsCategory({
                    'category_id': response.data.category_id,
                    'category_type': response.data.category_type,
                }, response.data.fields);
                $('#lookupmodal').modal('hide');
            } else {
                alert('No fields returned.');
            }
        },
        error: function(xhr) {
            console.error('Failed to submit selection:', xhr);
        }
    });
});

// Back Navigation
function goBackToYear() {
    lookupSelectedMake = null;
    lookupSelectedModel = null;
    lookupSelectedVariant = null;
    $('#lookup-make').empty();
    $('#lookup-model').empty();
    $('#lookup-variant').empty();
    activeHeader('year');
}

function goBackToMake() {
    lookupSelectedModel = null;
    lookupSelectedVariant = null;
    $('#lookup-model').empty();
    $('#lookup-variant').empty();
    activeHeader('make');
}

function goBackToModel() {
    lookupSelectedVariant = null;
    $('#lookup-variant').empty();
    activeHeader('model');
}

function fillFormFields(data, observer = null, targetNode = null) {
    console.log('fillFormFields', data);

    $.each(data, function(key, value) {
        const formattedLabel = key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());

        const $label = $('#payableForm label').filter(function() {
            let fLabel = formattedLabel.toLowerCase();
            let tLabel = $(this).text().replace('*', '').trim().toLowerCase();
            return tLabel.includes(fLabel);
        });

        let $field = $('#payableForm [name="' + key + '"]');

        if (!$field.length && $label.attr('for')) {
            $field = $('#payableForm #' + $label.attr('for'));
            console.log(key, value, $label, $label.attr('for'));
        }

        let values = [];
        if (Array.isArray(value)) {
            values = value;
        } else {
            try {
                values = JSON.parse(value);
                if (!Array.isArray(values)) values = [value];
            } catch {
                values = [value];
            }
        }

        if (values.length && !$field.length && $label.length && Array.isArray(value)) {
            const $checkboxes = $label.closest('.row').find('input[type="checkbox"]');
            if ($checkboxes.length > 0) {
                $checkboxes.each(function() {
                    const $cb = $(this);
                    const $cbLabel = $cb.siblings('label, .form-check-label');
                    const labelText = $cbLabel.text().trim().toLowerCase();
                    const matchFound = values.some(v => v.toLowerCase().trim() === labelText);
                    $cb.prop('checked', matchFound);
                });
                return;
            }
        }
        if (!$field.length && $label.length) {
            $field = $label.closest('.row, .form-group, div').find('input, textarea, select').first();
        }

        if ($field.length) {
            const type = $field.attr('type');

            if ($field.is('textarea')) {
                const editor = tinymce.get(key);
                if (editor) {
                    editor.setContent(value);
                } else {
                    $field.val(value);
                }
            } else if (type === 'radio') {
                $('#payableForm input[type="radio"][name="' + key + '"]').each(function() {
                    $(this).prop('checked', $(this).val() == value);
                });
            } else if (type === 'checkbox') {
                $field.prop('checked', !!value);
            } else if ($field.hasClass('select2-hidden-accessible')) {
                const matchingOptions = [];

                $field.find('option').each(function() {
                    let optionText = $(this).text().toLowerCase().trim();
                    if (values.map(v => v.toLowerCase().trim()).includes(optionText)) {
                        matchingOptions.push($(this).val());
                    }
                });

                if (matchingOptions.length) {
                    observer?.disconnect?.();
                    if ($field.prop('multiple')) {
                        $field.val(matchingOptions).trigger('change');
                    } else {
                        $field.val(matchingOptions[0]).trigger('change');
                    }
                    observer?.observe?.(targetNode, {
                        childList: true,
                        subtree: true,
                        characterData: true
                    });
                }
            } else {
                if (type === 'number') {
                    const numericValue = parseFloat(value);
                    if (!isNaN(numericValue)) {
                        $field.val(numericValue);
                    }
                } else {
                    $field.val(value);
                }
            }
        }
    });

    observer?.disconnect?.();
}

function fillCfFormFields(data) {
    console.log(data);
    const targetNode = document.getElementById('cfContainer');
    if (targetNode) {
        const observer = new MutationObserver((mutationsList, observer) => {
            let shouldLog = false;
            for (const mutation of mutationsList) {
                const isInputChange = Array.from(mutation.addedNodes).some(node =>
                    node.nodeType === 1 && (
                        node.matches('input, textarea, select') ||
                        node.querySelector?.('input, textarea, select')
                    )
                );
                if (!isInputChange) {
                    shouldLog = true;
                    break;
                }
            }
            if (shouldLog && targetNode.children.length > 1) {
                fillFormFields(data, observer, targetNode);
            }
        });

        observer.observe(targetNode, {
            childList: true,
            subtree: true,
            characterData: true
        });
    }
}

function fillFormFieldsCategory(category, data = null) {
    $.each(category, function(key, value) {
        const $field = $('[name="' + key + '"]');
        if ($field.length) {
            $field.val(value);
        }
    });
    getCategories(siteUrl, languageCode);
    fillCfFormFields(data);
}

function activeHeader(header) {
    const headers = ['year', 'make', 'model', 'variant'];
    headers.forEach(h => {
        const isActive = h === header;
        $(`#${h}-header`)
            .toggleClass('column-header-active', isActive)
            .toggleClass('column-header', !isActive);
    });
}
    </script>

    <script>
        $(document).ready(function() {
            var api_header_token = "{{ config('larapen.core.api.token') }}";
            $('#user_id').select2({
                placeholder: '-- Select a user --',
                minimumInputLength: 2,
                allowClear: true,
                ajax: {
                    url: '{{ route('user.search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },
                    headers: {
                        'X-AppApiToken': api_header_token
                    },
                    processResults: function(data) {
                        return {
                            results: data.map(function(user) {
                                return {
                                    id: user.id,
                                    text: user.name + ' (' + user.email + (user.phone ? ' | ' +
                                        user.phone : '') + ')'
                                };
                            })
                        };
                    },
                    cache: true
                }
            });

                    @if (old('user_id') || isset($selectedUser))
            var selectedId = '{{ old('user_id', $selectedUser->id ?? '') }}';
            var selectedText = '{{ old('user_name', $selectedUser->name ?? '') }}';
            if (selectedId && selectedText) {
                $('#user_id').append(new Option(selectedText, selectedId, true, true)).trigger('change');
            }
            @endif
        });
$(document).ready(function() {
    const hasInteracted = sessionStorage.getItem('formInteracted');
    const hasErrors = {{ isset($errors) && $errors->any() ? 'true' : 'false' }};

    if (!hasInteracted && !hasErrors) {
        defaultcityselection();
    }
    function defaultcityselection(cityId = null) {
        const countryCode = 'pk';
        const adminType = '0';
        const adminCode = '0';

        return new Promise((resolve) => {
            const apiUrl = `/ajax/countries/${countryCode}/admins/${adminType}/${adminCode}/cities`;

            $.get(apiUrl, function(response) {
                if (response.items && response.items.length > 0) {
                    let $citySelect = $('#cityId');
                    $citySelect.empty();
                    $citySelect.append(`<option value="0">${"{{ t('select_a_city') }}"}</option>`);

                    response.items.forEach(function(city) {
                        const isSelected = cityId ?
                            (city.id == cityId ? 'selected' : '') :
                            (city.text.includes('Lahore') ? 'selected' : '');

                        $citySelect.append(`<option value="${city.id}" ${isSelected}>${city.text}</option>`);
                    });

                    $citySelect.trigger('change');
                }
                resolve();
            });
        });
    }
    // Update your cityselection and areaSelection functions:
    function cityselection(cityId = null) {
        const countryCode = 'pk';
        const adminType = '0';
        const adminCode = '0';

        return new Promise((resolve) => {
            const apiUrl = `/ajax/countries/${countryCode}/cities/${cityId}`;

            $.get(apiUrl, function(response) {
                //if (response.items && response.items.length > 0) {
                    let $citySelect = $('#cityId');
                    $citySelect.empty();
                    $citySelect.append(`<option value="0">${"{{ t('select_a_city') }}"}</option>`);

                   // response.items.forEach(function(city) {
                        const isSelected =  'selected';

                        $citySelect.append(`<option value="${response.id}" ${isSelected}>${response.text}</option>`);
                    //});

                    $citySelect.trigger('change');
                //}
                resolve();
            });
        });
    }

    function areaSelection(cityId, areaId = null) {
        const countryCode = 'pk';
        const adminType = '0';
        const adminCode = '0';

        return new Promise((resolve) => {
            const apiUrl = `/ajax/countries/${countryCode}/cities/${cityId}/areas/${areaId}`;

            $.get(apiUrl, function(response) {
                //if (response.items && response.items.length > 0) {
                    let $areaSelect = $('#areaId');
                    $areaSelect.empty();
                    $areaSelect.append(`<option value="0">${"{{ t('select_a_area') }}"}</option>`);

                   // response.items.forEach(function(area) {
                        const isSelected = 'selected';
                        $areaSelect.append(`<option value="${response.id}" ${isSelected}>${response.text}</option>`);
                   // });

                    $areaSelect.trigger('change');
                    $('#areaBox').removeClass('d-none');
               // }
                resolve();
            });
        });
    }
    // Restore files if available
        @if (session()->has('temp_base64_pictures'))
        const fileInput = $('#pictureField')[0];
        const dataTransfer = new DataTransfer();

        @foreach (session('temp_base64_pictures') as  $file)
            try {
                const file = base64ToFile('{{ $file['data'] }}', {
                    name: '{{ $file['name'] }}',
                    type: '{{ $file['type'] }}'
                });
                dataTransfer.items.add(file);
            } catch (e) {
                console.error('Error restoring file:', fileData.name, e);
            }
        @endforeach

        if (dataTransfer.files.length > 0) {
            fileInput.files = dataTransfer.files;

            // Trigger file input update if using a plugin like fileinput
            if ($.fn.fileinput) {
                $('#pictureField').fileinput('refresh');
            }
        }
    @endif
    // Convert Base64 back to File
    function base64ToFile(base64, originalFile) {
        const arr = base64.split(',');
        const mime = arr[0].match(/:(.*?);/)[1];
        const bstr = atob(arr[1]);
        let n = bstr.length;
        const u8arr = new Uint8Array(n);

        while (n--) {
            u8arr[n] = bstr.charCodeAt(n);
        }

        return new File([u8arr], originalFile.name, { type: originalFile.type });
    }

    const form = $('#payableForm');
    const formFields = form.find('input, textarea, select');
    const storageKey = 'wiseWheelsAdDraft';
    const dbName = 'WiseWheelsDraftsDB';
    const dbVersion = 1;
    const storeName = 'drafts';
    const saveInterval = 500; // 0.5 seconds
    const apiHeaderToken = "{{ config('larapen.core.api.token') }}";
    
    let db;
    let locationData = {};
    function getCurrentFormFields() {
        return form.find('input, textarea, select');
    }
    function setupFieldObserver() {
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.addedNodes.length) {
                    // New nodes added - trigger a save
                    saveFormData();
                }
            });
        });

        observer.observe(form[0], {
            childList: true,
            subtree: true
        });
    }
    
    // Initialize IndexedDB
    async function initDB() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(dbName, dbVersion);
            
            request.onerror = (event) => {
                console.error('IndexedDB error:', event.target.error);
                reject('IndexedDB not available');
            };
            
            request.onsuccess = (event) => {
                db = event.target.result;
                resolve(db);
            };
            
            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                if (!db.objectStoreNames.contains(storeName)) {
                    db.createObjectStore(storeName, { keyPath: 'id' });
                }
            };
        });
    }
    
    // Save data to IndexedDB
    async function saveToIndexedDB(data) {
        if (!db) {
            try {
                await initDB();
            } catch (e) {
                console.error('Failed to initialize IndexedDB:', e);
                return false;
            }
        }
        
        return new Promise((resolve) => {
            const transaction = db.transaction([storeName], 'readwrite');
            const store = transaction.objectStore(storeName);
            
            const request = store.put({
                id: storageKey,
                data: data,
                timestamp: new Date().getTime()
            });
            
            request.onsuccess = () => resolve(true);
            request.onerror = (event) => {
                console.error('Error saving to IndexedDB:', event.target.error);
                resolve(false);
            };
        });
    }
    
    // Load data from IndexedDB
    async function loadFromIndexedDB() {
        if (!db) {
            try {
                await initDB();
            } catch (e) {
                console.error('Failed to initialize IndexedDB:', e);
                return null;
            }
        }
        
        return new Promise((resolve) => {
            const transaction = db.transaction([storeName], 'readonly');
            const store = transaction.objectStore(storeName);
            
            const request = store.get(storageKey);
            
            request.onsuccess = () => resolve(request.result ? request.result.data : null);
            request.onerror = (event) => {
                console.error('Error loading from IndexedDB:', event.target.error);
                resolve(null);
            };
        });
    }
    
    // Delete data from IndexedDB
    async function deleteFromIndexedDB() {
        if (!db) return;
        
        return new Promise((resolve) => {
            const transaction = db.transaction([storeName], 'readwrite');
            const store = transaction.objectStore(storeName);
            
            const request = store.delete(storageKey);
            
            request.onsuccess = () => resolve(true);
            request.onerror = (event) => {
                console.error('Error deleting from IndexedDB:', event.target.error);
                resolve(false);
            };
        });
    }
    
    // Convert File to Base64 for storage
    function fileToBase64(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = () => resolve(reader.result);
            reader.onerror = error => reject(error);
        });
    }
    
    // Fetch user data from API
    async function fetchUserData(userId) {
        try {
            const response = await $.ajax({
                url: '{{ route('users.search') }}',
                dataType: 'json',
                data: {
                    search: userId,
                },
                headers: {
                    'X-AppApiToken': apiHeaderToken
                }
            });
            
            if (response.data && response.data.length > 0) {
                return response.data[0];
            }
            return null;
        } catch (error) {
            console.error('Error fetching user data:', error);
            return null;
        }
    }

    // Restore Select2 field (user, city, or area)
    async function restoreSelect2Field(fieldId, value, fetchDataFn, formatOptionFn) {
        const $field = $(`#${fieldId}`);
        if (!$field.length) return;
        
        // Check if option already exists
        if ($field.find(`option[value="${value}"]`).length > 0) {
            $field.val(value).trigger('change');
            return;
        }
        
        // Fetch data if needed
        const data = await fetchDataFn(value);
        if (!data) return;
        
        // Create and append new option
        const optionData = formatOptionFn(data);
        const newOption = new Option(optionData.text, optionData.id, true, true);
        $field.append(newOption).trigger('change');
    }
    
    // Restore special fields (user, city, area)
    async function restoreSpecialFields(data) {
        // Restore user field if exists
        if (data.formData.user_id) {
            await restoreSelect2Field(
                'user_id',
                data.formData.user_id,
                fetchUserData,
                (user) => ({
                    id: user.id,
                    text: `${user.name} (${user.email}${user.phone ? ' | ' + user.phone : ''})`
                })
            );
        }
        // Restore city field if exists
        if (data.formData.city_id) {
            await restoreCityField(data.formData.city_id);

            // Restore area field if exists (after city is restored)
            if (data.formData.area_id) {
                // Wait for city change to complete
                await new Promise(resolve => setTimeout(resolve, 1000));
                await restoreAreaField(data.formData.city_id, data.formData.area_id);
            }
        }
        
    }
    // Add these new helper functions:
    async function restoreCityField(cityId) {
        const $citySelect = $('#cityId');

        // First load the cities if not already loaded
        if ($citySelect.find('option').length <= 1) { // Only has the default option
            await cityselection(cityId);
        } else {
            // City options already exist, just select the right one
            $citySelect.val(cityId).trigger('change');
        }

        // Show area box in case it's hidden
        $('#areaBox').removeClass('d-none');
    }

    async function restoreAreaField(cityId, areaId) {
        const $areaSelect = $('#areaId');

        // First load the areas if not already loaded
        if ($areaSelect.find('option').length <= 1) { // Only has the default option
            await areaSelection(cityId, areaId);
        } else {
            // Area options already exist, just select the right one
            $areaSelect.val(areaId).trigger('change');
        }

        // Ensure area box is visible
        $('#areaBox').removeClass('d-none');
    }
    // Show storage warning
    function showStorageWarning() {
        const warningElement = $('#storageWarning');
        if (warningElement.length === 0) {
            $('<div id="storageWarning" class="alert alert-warning mt-3">' +
              'Your browser storage is almost full. Please complete and submit your form soon.</div>')
              .insertBefore(form);
        }
    }
    
    // Show notification
    function showNotification(message, type = 'success') {
        const notificationId = 'saveNotification';
        const existing = $('#' + notificationId);
        
        if (existing.length) {
            existing.remove();
        }
        
        $(`<div id="${notificationId}" class="alert alert-${type} mt-3" style="display:none;">${message}</div>`)
            .insertBefore('#manualSaveBtn')
            .fadeIn()
            .delay(2000)
            .fadeOut();
    }
    
    // Clear saved data
    async function clearSavedData() {
        await deleteFromIndexedDB();
        localStorage.removeItem(storageKey);
    }
    
    // Load saved data if available
    async function loadSavedData() {
        try {
            // First try IndexedDB
            const savedData = await loadFromIndexedDB();
            
            if (!savedData) {
                // Fallback to localStorage
                const localStorageData = localStorage.getItem(storageKey);
                if (localStorageData) {
                    if (confirm('You have an older saved draft. Would you like to continue where you left off?')) {
                        await restoreForm(JSON.parse(localStorageData));
                        localStorage.removeItem(storageKey);
                    } else {
                        localStorage.removeItem(storageKey);
                    }
                }else{

                }
                return;
            }
           // const hasInteracted = sessionStorage.getItem('formInteracted');

            // Only show draft message if:
            // 1. There's saved data AND
            // 2. User has previously interacted with the form OR
            // 3. They're returning after leaving the page
            if (hasInteracted || performance.navigation.type === performance.navigation.TYPE_BACK_FORWARD) {
                if (confirm('You have a saved draft. Would you like to continue where you left off?')) {
                    await restoreForm(savedData);
                    console.log('Draft restored successfully');
                } else {
                    await clearSavedData();
                }
            }
        } catch (e) {
            console.error('Error loading saved data:', e);
            await clearSavedData();
        }
    }
    
    // Restore form from saved data
    async function restoreForm(data) {

        // Special handling for tags array
        if (data.formData.tags && Array.isArray(data.formData.tags)) {
            await restoreTagsField(data.formData.tags);
        }
        // Then restore other form fields
        $.each(data.formData, function(name, value) {
            // Skip fields we've already handled
            if (['user_id', 'city_id', 'area_id'].includes(name)) return;
            
            const field = form.find('[name="' + name + '"]');
            
            if (!field.length) return;
            
            if (field.is(':checkbox') || field.is(':radio')) {
                field.prop('checked', value);
            } else if (field.hasClass('select2-hidden-accessible')) {
                field.val(value).trigger('change');
            } else {
                field.val(value);
            }
            
            // Handle TinyMCE editor if available
            if (name === 'description' && typeof tinymce !== 'undefined') {
                const editor = tinymce.get('description');
                if (editor) {
                    editor.setContent(value);
                }
            }
        });
        getCategories(siteUrl, languageCode);
        // Restore files if available
        await fillCfFormFieldsLocal(data.formData)
        // First restore special fields (user, city, area)
        await restoreSpecialFields(data);
        if (data.files && data.files.length > 0) {
            const fileInput = $('#pictureField')[0];
            const dataTransfer = new DataTransfer();
            
            for (const fileData of data.files) {
                try {
                    const file = await base64ToFile(fileData.content, {
                        name: fileData.name,
                        type: fileData.type
                    });
                    dataTransfer.items.add(file);
                } catch (e) {
                    console.error('Error restoring file:', fileData.name, e);
                }
            }
            
            if (dataTransfer.files.length > 0) {
                fileInput.files = dataTransfer.files;
                
                // Trigger file input update if using a plugin like fileinput
                if ($.fn.fileinput) {
                    $('#pictureField').fileinput('refresh');
                }
                
                showNotification(`Restored ${dataTransfer.files.length} file(s)`);
            }
        }
    }
    // Add this new function to handle tags restoration
    async function restoreTagsField(tagsArray) {
        const $tagsSelect = $('#tags');
        const $tagsContainer = $tagsSelect.closest('.row').parent();

        if (!$tagsSelect.length || !tagsArray?.length) return;

        // Clear any existing error states
        $tagsContainer.find('.is-invalid').removeClass('is-invalid');
        $tagsContainer.find('.invalid-feedback').remove();

        // Initialize Select2 if not already initialized
        if (!$tagsSelect.hasClass('select2-hidden-accessible')) {
            $tagsSelect.select2({
                tags: true,
                tokenSeparators: [','],
                // Match your existing configuration
                placeholder: 'Add tags',
                maximumSelectionLength: {{ config('settings.listing_form.tags_limit', 15) }},
                minimumInputLength: {{ config('settings.listing_form.tags_min_length', 2) }},
                maximumInputLength: {{ config('settings.listing_form.tags_max_length', 30) }},
                language: {
                    maximumSelected: function (e) {
                        return t('max_tags_selected', { n: e.maximum });
                    },
                    inputTooShort: function (e) {
                        return t('min_tags_length', { n: e.minimum });
                    },
                    inputTooLong: function (e) {
                        return t('max_tags_length', { n: e.maximum });
                    }
                }
            });
        }

        // Clear existing tags
        $tagsSelect.val(null).trigger('change');

        // Add each tag from the saved data
        tagsArray.forEach(tag => {
            if (tag && typeof tag === 'string') {
                const option = new Option(tag, tag, true, true);
                $tagsSelect.append(option);
            }
        });

        // Trigger change to update Select2 UI
        $tagsSelect.trigger('change');
    }
    // Save form data
    async function saveFormData() {
        const formData = {};
        const files = [];
        
        // Collect regular form data
        getCurrentFormFields().each(function() {
            const field = $(this);
            const name = field.attr('name');
            
            if (!name) return;
            
            if (field.is(':checkbox') || field.is(':radio')) {
                if (field.is(':checked')) {
                    formData[name] = field.val(); // Store the actual value if checked
                }
            } else if (field.hasClass('file')) {
                // Skip file inputs as they need special handling
            }else if (name === 'tags[]') {
                const tags = $('#tags').select2('data').map(item => item.text);
                formData['tags'] = tags;
            } else {
                formData[name] = field.val();
            }
        });
        
        // Handle TinyMCE editor if available
        if (typeof tinymce !== 'undefined') {
            const editor = tinymce.get('description');
            if (editor) {
                formData['description'] = editor.getContent();
            }
        }
        
        // Process files
        const fileInput = $('#pictureField')[0];
        if (fileInput && fileInput.files && fileInput.files.length > 0) {
            for (let i = 0; i < fileInput.files.length; i++) {
                try {
                    const file = fileInput.files[i];
                    const base64 = await fileToBase64(file);
                    files.push({
                        name: file.name,
                        type: file.type,
                        size: file.size,
                        content: base64
                    });
                } catch (e) {
                    console.error('Error processing file:', e);
                }
            }
        }
        
        // Save to IndexedDB
        const dataToSave = {
            formData: formData,
            files: files
        };
        
        try {
            const success = await saveToIndexedDB(dataToSave);
            if (!success) {
                // Fallback to localStorage (without files)
                try {
                    localStorage.setItem(storageKey, JSON.stringify(formData));
                    console.warn('Saved to localStorage as fallback');
                } catch (e) {
                    console.error('Error saving to localStorage:', e);
                    showStorageWarning();
                }
            }
        } catch (e) {
            console.error('Error saving form data:', e);
            showStorageWarning();
        }
    }
    // Set up auto-save
    let saveTimer;
    function setupAutoSave() {
        // Save on change
        form.on('change input', 'input, textarea, select', function() {
            sessionStorage.setItem('formInteracted', 'true');
            saveFormData();
        });
        
        // Handle file input changes separately
        $('#pictureField').on('change', function() {
            saveFormData();
        });
        
        // Periodic save
        saveTimer = setInterval(saveFormData, saveInterval);
        setupFieldObserver();
    }
    
    // Clear saved data on successful form submission
    form.on('submit', function() {
        sessionStorage.removeItem('formInteracted');
        clearSavedData();
        clearInterval(saveTimer);
    });
    
    // Initialize the auto-save system
    initDB().then(() => {
        loadSavedData();
        setupAutoSave();
    }).catch(e => {
        console.error('Failed to initialize DB:', e);
        loadSavedData();
        setupAutoSave();
    });
    // Add manual save button
    // $('<button type="button" class="btn btn-secondary mb-3" id="manualSaveBtn">Save Draft</button>')
    //     .insertBefore('#payableFormSubmitButton')
    //     .on('click', function() {
    //         saveFormData().then(() => {
    //             showNotification('Draft saved successfully!');
    //         });
    //     });
    
    // Add a "Clear Draft" button
    // $('<button type="button" class="btn btn-outline-danger mb-3 ms-2" id="clearDraftBtn">Clear Draft</button>')
    //     .insertAfter('#manualSaveBtn')
    //     .on('click', function() {
    //         if (confirm('Are you sure you want to clear your saved draft? This cannot be undone.')) {
    //             clearSavedData().then(() => {
    //                 form[0].reset();
    //                 if (typeof tinymce !== 'undefined') {
    //                     const editor = tinymce.get('description');
    //                     if (editor) {
    //                         editor.setContent('');
    //                     }
    //                 }
    //                 $('#pictureField').fileinput('clear');
    //                 showNotification('Draft cleared successfully!');
    //             });
    //         }
    //     });
    $(document).on('click', 'a[href*="/logout"], [data-logout]', function(e) {

        sessionStorage.removeItem('formInteracted');
        clearSavedData();
        clearInterval(saveTimer);
    });
    // Handle beforeunload to warn about unsaved changes
    window.addEventListener('beforeunload', async function(e) {
        const hasData = await loadFromIndexedDB();
        if (hasData) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        }
    });

});
        function fillFormFieldsLocal(data, observer = null, targetNode = null) {
            //console.log('fillFormFields', data);
            $.each(data, function(key, value) {
                if(key != 'area_id') {
                    let $field = $('#payableForm [name="' + key + '"]');
                    //console.log($field)
                    // Convert stringified JSON arrays to actual arrays
                    let values = [];
                    if (Array.isArray(value)) {
                        values = value;
                    } else {
                        try {
                            values = JSON.parse(value);
                            if (!Array.isArray(values)) values = [value];
                        } catch {
                            values = [value];
                        }
                    }
                    if ($field.length) {
                        const type = $field.attr('type');

                        // Handle TinyMCE editors
                        if ($field.is('textarea')) {
                            const editor = tinymce.get(key);
                            if (editor) {
                                editor.setContent(value);
                            } else {
                                $field.val(value);
                            }
                        } else if (type === 'radio') {
                            $('#payableForm input[type="radio"][name="' + key + '"]').each(function () {
                                $(this).prop('checked', $(this).val() == value);
                            });
                        } else if (type === 'checkbox') {
                            $field.prop('checked', !!value);
                        } else if ($field.hasClass('select2-hidden-accessible')) {
                            observer?.disconnect?.();
                            if ($field.prop('multiple')) {
                                $field.val(values[0]).trigger('change');
                            } else {
                                $field.val(values).trigger('change');
                            }

                            observer?.observe?.(targetNode, {
                                childList: true,
                                subtree: true,
                                characterData: true
                            });

                        } else {
                            if (type === 'number') {
                                const numericValue = parseFloat(value);
                                if (!isNaN(numericValue)) {
                                    $field.val(numericValue);
                                }
                            } else {
                                $field.val(value);
                            }
                        }
                    }
                }
            });

            observer?.disconnect?.();
        }

        function fillCfFormFieldsLocal(data) {
            //console.log(data)
            const targetNode = document.getElementById('cfContainer');
            if (targetNode) {
                const observer = new MutationObserver((mutationsList, observer) => {
                    let shouldLog = false;
                    for (const mutation of mutationsList) {
                        // Ignore changes that happen inside input, textarea, or select elements
                        const isInputChange = Array.from(mutation.addedNodes).some(node =>
                            node.nodeType === 1 && (
                                node.matches('input, textarea, select') ||
                                node.querySelector?.('input, textarea, select')
                            )
                        );
                        if (!isInputChange) {
                            shouldLog = true;
                            break;
                        }
                    }
                    if (shouldLog && targetNode.children.length > 1) {
                        fillFormFieldsLocal(data, observer, targetNode)
                    }
                });

                observer.observe(targetNode, {
                    childList: true,
                    subtree: true,
                    characterData: true
                });
            }


        }
    </script>
@endsection

@include('front.post.createOrEdit.inc.form-assets')
