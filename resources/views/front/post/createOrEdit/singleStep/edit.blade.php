{{--
 * LaraClassifier - Classified Ads Web Application
 * Copyright (c) BeDigit. All Rights Reserved
 *
 * Website: https://laraclassifier.com
 * Author: Mayeul Akpovi (BeDigit - https://bedigit.com)
 *
 * LICENSE
 * -------
 * This software is provided under a license agreement and may only be used or copied
 * in accordance with its terms, including the inclusion of the above copyright notice.
 * As this software is sold exclusively on CodeCanyon,
 * please review the full license details here: https://codecanyon.net/licenses/standard
--}}
@extends('front.layouts.master')

@php
	$post ??= [];

	$postTypes ??= [];
	$countries ??= [];
	$pictures = data_get($post, 'pictures', []);
	$pictures = collect($pictures)->slice(0, $picturesLimit)->all();

	$fiTheme = config('larapen.core.fileinput.theme', 'bs5');
	$serverAllowedImageFormatsJson = collect(getServerAllowedImageFormats())->toJson();

	$postCatParentId = data_get($post, 'category.parent_id');
	$postCatParentId = (empty($postCatParentId)) ? data_get($post, 'category.id', 0) : $postCatParentId;
@endphp
@section('after_styles')
	<style>
		.area-dropdown .select2-container {
			width: 100% !important;
		}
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

		.alert_remove .alert-dismissible {
			display: none !important;
		}

		.krajee-default.file-preview-frame .kv-file-content {
			width: 100% !important;
			height: auto;
		}
		.krajee-default.file-preview-frame{
			width: 96% !important;
		}
		.krajee-default.file-preview-frame .kv-file-content .file-preview-image {
			width: 100% !important;
			height: auto;
		}

		.input-group .btn{
			background: #1BA16E !important;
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
			width: 150px;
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

		.custom_cfContainer_style .row .col-md-12 {
			width: 100% !important;
			display: flex;
			flex-wrap: wrap
		}

		.custom_cfContainer_style .row .col-md-12 .form-control {
			height: 48px !important;
			border: 1px solid #d3d3d3 !important;
			display: flex !important;
			justify-content: space-between !important;
			align-items: center !important;
			cursor: pointer !important;
		}

		.custom_cfContainer_style .row .col-md-12 .select2-container--default .select2-selection--single,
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

		#payableFormSubmitButton {
			background-color: #1BA16E;
			width: 100%;
		}
	</style>
@endsection
@section('content')
	@include('front.common.spacer')
	<div class="main-container">
		<div class="container">
			<div class="row">
				@include('front.post.inc.notification')
				<h3 style="font-size: 18px; font-weight:700;">{{t('update_my_listing')}} - {{str(data_get($post, 'title'))->limit(45)}}</h3>
				<div class="col-md-12 page-content">
					<div class="inner-box category-content" style="overflow: visible; background:white;">

{{--						<h2 class="title-2">--}}
{{--							<strong><i class="fa-solid fa-pen-to-square"></i> {{ t('update_my_listing') }}</strong> -&nbsp;--}}
{{--							<a href="{{ urlGen()->post($post) }}" class="" data-bs-placement="top"--}}
{{--							   data-bs-toggle="tooltip"--}}
{{--							   title="{!! data_get($post, 'title') !!}">--}}
{{--								{!! str(data_get($post, 'title'))->limit(45) !!}--}}
{{--							</a>--}}
{{--						</h2>--}}

						<div class="row">
							<div class="col-xl-12">
								<form class="form-horizontal"
									  id="payableForm"
									  method="POST"
									  action="{{ url()->current() }}"
									  enctype="multipart/form-data"
								>
									{!! csrf_field() !!}
									<input name="_method" type="hidden" value="PUT">
									<input type="hidden" name="post_id" value="{{ data_get($post, 'id') }}">
									<input type="hidden" name="payable_id" value="{{ data_get($post, 'id') }}">
									<fieldset>
										<div class="row">
											<div class="col-lg-7 col-md-12 scrollable-column">
											<div class="row">
												<div class="col-6">
														
												{{-- category_id --}}
												@php
													$categoryIdError = (isset($errors) && $errors->has('category_id')) ? ' is-invalid' : '';
												@endphp
												<div class="row  required">
													<label class="col-md-12 col-form-label{{ $categoryIdError }}">
														{{ t('category') }} <sup>*</sup>
													</label>
													<div class="col-md-12">
														<div id="catsContainer" class="rounded{{ $categoryIdError }} custom_input_title">
															<a href="#browseCategories" data-bs-toggle="modal" class="cat-link" data-id="0">
																{{ t('select_a_category') }}
															</a>
														</div>
													</div>
													<input type="hidden"
														   name="category_id"
														   id="categoryId"
														   value="{{ old('category_id', data_get($post, 'category.id')) }}"
													>
													<input type="hidden"
														   name="category_type"
														   id="categoryType"
														   value="{{ old('category_type', data_get($post, 'category.type')) }}"
													>
												</div>

												@if (config('settings.listing_form.show_listing_type'))
													{{-- post_type_id --}}
													@php
														$postTypeIdError = (isset($errors) && $errors->has('post_type_id')) ? ' is-invalid' : '';
                                                        $postTypeId = old('post_type_id', data_get($post, 'post_type_id'));
													@endphp
													<div id="postTypeBloc" class="row required">
														<label class="col-md-3 col-form-label{{ $postTypeIdError }}">{{ t('type') }} <sup>*</sup></label>
														<div class="col-md-12">
															@foreach ($postTypes as $postType)
																<div class="form-check form-check-inline">
																	<input name="post_type_id"
																		   id="postTypeId-{{ data_get($postType, 'id') }}"
																		   value="{{ data_get($postType, 'id') }}"
																		   type="radio"
																		   class="form-check-input{{ $postTypeIdError }}"
																		   @checked($postTypeId == data_get($postType, 'id'))
																	>
																	<label class="form-check-label mb-0" for="postTypeId-{{ data_get($postType, 'id') }}">
																		{{ data_get($postType, 'label') }}
																	</label>
																</div>
															@endforeach
															<div class="form-text text-muted">{{ t('post_type_hint') }}</div>
														</div>
													</div>
												@endif

												</div>
												<div class="col-6">


												{{-- title --}}
												@php
													$titleError = (isset($errors) && $errors->has('title')) ? ' is-invalid' : '';
												@endphp
												<div class="row required">
													<label class="col-md-6 col-form-label{{ $titleError }}" for="title">{{ t('title') }} <sup>*</sup></label>
													<div class="col-md-12">
														<input id="title"
															   name="title"
															   placeholder="{{ t('listing_title') }}"
															   class="form-control input-md{{ $titleError }}"
															   type="text"
															   value="{{ old('title', data_get($post, 'title')) }}"
														>
														<div class="form-text text-muted">{{ t('a_great_title_needs_at_least_60_characters') }}</div>
													</div>
												</div>

												</div>
												</div>


												{{-- description --}}
												@php
													$descriptionError = (isset($errors) && $errors->has('description')) ? ' is-invalid' : '';
                                                    $postDescription = data_get($post, 'description');
                                                    $descriptionErrorLabel = '';
                                                    $descriptionColClass = 'col-md-12';
                                                    if (isWysiwygEnabled()) {
                                                        $descriptionColClass = 'col-md-12';
                                                        $descriptionErrorLabel = $descriptionError;
                                                    } else {
                                                        $postDescription = strip_tags($postDescription);
                                                    }
												@endphp
												<div class="row required">
													<label class="col-md-3 col-form-label{{ $descriptionErrorLabel }}" for="description">
														{{ t('Description') }} <sup>*</sup>
													</label>
													<div class="{{ $descriptionColClass }}">
												<textarea
														class="form-control{{ $descriptionError }}"
														id="description"
														name="description"
														rows="15"
														style="height: 300px"
												>{{ old('description', $postDescription) }}</textarea>
														<div class="form-text text-muted">{{ t('describe_what_makes_your_listing_unique') }}</div>
													</div>
												</div>

												{{-- mileage --}}
												@php
													$mileageError = (isset($errors) && $errors->has('mileage')) ? ' is-invalid' : '';
												@endphp
												<div class="row required">
													<label class="col-md-6 col-form-label{{ $mileageError }}" for="mileage">
														Mileage(KM) <sup>*</sup>
													</label>
													<div class="col-md-12">
														<input id="title"
															   name="mileage"
															   placeholder="Mileage"
															   class="form-control input-md{{ $mileageError }}"
															   type="number"
															   value="{{ old('mileage', data_get($post, 'mileage')) }}"
														>
													</div>
												</div>
												{{-- engine_capacity --}}
												@php
													$engineError = (isset($errors) && $errors->has('engine_capacity')) ? ' is-invalid' : '';
												@endphp
												<div class="row required">
													<label class="col-md-6 col-form-label{{ $engineError }}" for="mileage">
														Engine Capacity(cc) <sup>*</sup>
													</label>
													<div class="col-md-12">
														<input id="title"
															   name="engine_capacity"
															   placeholder="Engine Capacity(cc)"
															   class="form-control input-md{{ $engineError }}"
															   type="number"
															   value="{{ old('engine_capacity', data_get($post, 'engine_capacity')) }}"
														>
													</div>
												</div>
												{{-- registration_year --}}
												{{-- @php
													$yearError = (isset($errors) && $errors->has('registration_year')) ? ' is-invalid' : '';
												@endphp
												<div class="row required">
													<label class="col-md-6 col-form-label{{ $yearError }}" for="mileage">
														Registration Year
														<sup>*</sup>
													</label>
													<div class="col-md-12">
														<select name="registration_year" class="form-control input-md{{ $yearError }}">
															<option value="">Select Year</option>
															<option value="non" {{ (old('registration_year', data_get($post, 'registration_year')) == "non") ? 'selected' : '' }}>Non Register</option>
															@for ($year = date('Y'); $year >= 1970; $year--)
																<option value="{{ $year }}" {{ (old('registration_year', data_get($post, 'registration_year')) == $year) ? 'selected' : '' }}>
																	{{ $year }}
																</option>
															@endfor
														</select> --}}
{{--														<input id="title"--}}
{{--															   name="registration_year"--}}
{{--															   placeholder="Registration Year"--}}
{{--															   class="form-control input-md{{ $yearError }}"--}}
{{--															   type="number"--}}
{{--															   value="{{ old('registration_year', data_get($post, 'registration_year')) }}"--}}
{{--														>--}}
													{{-- </div>
												</div> --}}



												{{-- cfContainer --}}
												<div id="cfContainer" class="row"></div>

												{{-- price --}}
												@php
													$priceError = (isset($errors) && $errors->has('price')) ? ' is-invalid' : '';
                                                    $currencySymbol = config('currency.symbol', 'X');
                                                    $price = old('price', data_get($post, 'price'));
                                                    $price = \App\Helpers\Num::format($price, 2, '.', '');
                                                    $isPriceMandatory = (config('settings.listing_form.price_mandatory') == '1');
												@endphp
												<div id="priceBloc" class="row required">
													<label class="col-md-6 col-form-label{{ $priceError }}" for="price">
														{{ t('price') }}{!! $isPriceMandatory ? ' <sup>*</sup>' : '' !!}
													</label>
													<div class="col-md-12">
														<div class="input-group">
															<span class="input-group-text">{!! $currencySymbol !!}</span>
															<input id="price"
																   name="price"
																   class="form-control{{ $priceError }}"
																   placeholder="{{ t('ei_price') }}"
																   type="number"
																   min="0"
																   step="{{ getInputNumberStep((int)config('currency.decimal_places', 2)) }}"
																   value="{!! $price !!}"
															>
															<span class="input-group-text">
														<input id="negotiable"
															   name="negotiable"
															   type="checkbox"
															   value="1" @checked(old('negotiable', data_get($post, 'negotiable')) == '1')
														>
														&nbsp;<label class="form-check-label mb-0" for="negotiable"><small>{{ t('negotiable') }}</small></label>
													</span>
														</div>
														@if (config('settings.listing_form.price_mandatory') != '1')
															<div class="form-text text-muted">{{ t('price_hint') }}</div>
														@endif
													</div>
												</div>

												{{-- country_code --}}
												<input id="countryCode" name="country_code"
													   type="hidden"
													   value="{{ data_get($post, 'country_code') ?? config('country.code') }}"
												>

												@php
													$adminType = config('country.admin_type', 0);
												@endphp
												@if (config('settings.listing_form.city_selection') == 'select')
													@if (in_array($adminType, ['1', '2']))
														{{-- admin_code --}}
														@php
															$adminCodeError = (isset($errors) && $errors->has('admin_code')) ? ' is-invalid' : '';
														@endphp
														<div id="locationBox" class="row required">
															<label class="col-md-6 col-form-label{{ $adminCodeError }}" for="admin_code">
																{{ t('location') }} <sup>*</sup>
															</label>
															<div class="col-md-12">
																<select id="adminCode"
																		name="admin_code"
																		class="form-control large-data-selecter{{ $adminCodeError }}"
																>
																	<option value="0" @selected(empty(old('admin_code')))>
																	{{ t('select_your_location') }}
																	</option>
																</select>
															</div>
														</div>
													@endif
												@else
													@php
														$adminType = (in_array($adminType, ['0', '1', '2'])) ? $adminType : 0;
                                                        $relAdminType = (in_array($adminType, ['1', '2'])) ? $adminType : 1;
                                                        $adminCode = data_get($post, 'city.subadmin' . $relAdminType . '_code', 0);
                                                        $adminCode = data_get($post, 'city.subAdmin' . $relAdminType . '.code', $adminCode);
                                                        $adminName = data_get($post, 'city.subAdmin' . $relAdminType . '.name');
                                                        $cityId = data_get($post, 'city.id', 0);
                                                        $cityName = data_get($post, 'city.name');
                                                        $fullCityName = !empty($adminName) ? $cityName . ', ' . $adminName : $cityName;
													@endphp
													<input type="hidden"
														   id="selectedAdminType"
														   name="selected_admin_type"
														   value="{{ old('selected_admin_type', $adminType) }}"
													>
													<input type="hidden"
														   id="selectedAdminCode"
														   name="selected_admin_code"
														   value="{{ old('selected_admin_code', $adminCode) }}"
													>
													<input type="hidden"
														   id="selectedCityId"
														   name="selected_city_id"
														   value="{{ old('selected_city_id', $cityId) }}"
													>
													<input type="hidden"
														   id="selectedCityName"
														   name="selected_city_name"
														   value="{{ old('selected_city_name', $fullCityName) }}"
													>
												@endif

												{{-- city_id --}}
												@php
													$cityIdError = (isset($errors) && $errors->has('city_id')) ? ' is-invalid' : '';
                                                    $areaIdError = (isset($errors) && $errors->has('area_id')) ? ' is-invalid' : '';
												@endphp
												<div id="cityBox" class="row required">
													<label class="col-md-6 col-form-label{{ $cityIdError }}" for="city_id">
														{{ t('city') }} <sup>*</sup>
													</label>
													<div class="col-md-12">
														<select id="cityId" name="city_id" class="form-control large-data-selecter{{ $cityIdError }}">
															<option value="0" @selected(empty(old('city_id')))>
															{{ t('select_a_city') }}
															</option>
														</select>
													</div>
												</div>
												<div id="areaBox" class="row required d-none">
													<label class="col-md-6 col-form-label{{ $areaIdError }}" for="area_id">
														{{ t('area') }} <sup>*</sup>
													</label>
													<div class="col-md-12 area-dropdown">
														<select id="areaId" name="area_id"
																class="form-control large-data-selecter{{ $areaIdError }}">
															<option class="w-100" value="0"
																	@selected(empty(old('area_id',$post['area_id'])))>
															{{ t('select_a_area') }}
															</option>
														</select>
													</div>
												</div>

												{{-- tags --}}
												@php
													$tagsError = (isset($errors) && $errors->has('tags.*')) ? ' is-invalid' : '';
                                                    $tags = old('tags', data_get($post, 'tags'));
												@endphp
												<div class="row">
													<label class="col-md-6 col-form-label{{ $tagsError }}" for="tags">{{ t('Tags') }}</label>
													<div class="col-md-12">
														<select id="tags" name="tags[]" class="form-control tags-selecter" multiple="multiple">
															@if (!empty($tags))
																@foreach($tags as $iTag)
																	<option selected="selected">{{ $iTag }}</option>
																@endforeach
															@endif
														</select>
														<div class="form-text text-muted">
															{!! t('tags_hint', [
                                                                    'limit' => (int)config('settings.listing_form.tags_limit', 15),
                                                                    'min'   => (int)config('settings.listing_form.tags_min_length', 2),
                                                                    'max'   => (int)config('settings.listing_form.tags_max_length', 30)
                                                                ]) !!}
														</div>
													</div>
												</div>

												{{-- is_permanent --}}
												@if (config('settings.listing_form.permanent_listings_enabled') == '3')
													<input id="isPermanent"
														   name="is_permanent"
														   type="hidden"
														   value="{{ old('is_permanent', data_get($post, 'is_permanent')) }}"
													>
												@else
													@php
														$isPermanentError = (isset($errors) && $errors->has('is_permanent')) ? ' is-invalid' : '';
													@endphp
													<div id="isPermanentBox" class="row required hide">
														<label class="col-md-6 col-form-label"></label>
														<div class="col-md-12">
															<div class="form-check">
																<input id="isPermanent"
																	   name="is_permanent"
																	   class="form-check-input mt-1{{ $isPermanentError }}"
																	   value="1"
																	   type="checkbox" @checked(old('is_permanent', data_get($post, 'is_permanent')) == '1')
																>
																<label class="form-check-label mt-0" for="is_permanent">
																	{!! t('is_permanent_label') !!}
																</label>
															</div>
															<div class="form-text text-muted">{{ t('is_permanent_hint') }}</div>
															<div style="clear:both"></div>
														</div>
													</div>
												@endif


											</div>
											<div class="col-lg-5 col-md-12 fixed-column">
												@if (isset($picturesLimit) && is_numeric($picturesLimit) && $picturesLimit > 0)
													{{-- pictures --}}
													@php
														$picturesError = (isset($errors) && $errors->has('pictures')) ? ' is-invalid' : '';
													@endphp
													<div id="picturesBloc" class="input-group row">
														<div class="col-md-3 form-label{{ $picturesError }}"> {{ t('pictures') }} </div>
														<div class="col-md-8"></div>
														<div class="col-md-12 text-center pt-2" style="position: relative; float: {!! (config('lang.direction')=='rtl') ? 'left' : 'right' !!};">
															<div {!! (config('lang.direction')=='rtl') ? 'dir="rtl"' : '' !!} class="file-loading">
																<input id="pictureField"
																	   name="pictures[]"
																	   type="file"
																	   multiple
																	   accept="image/*"
																	   class="file picimg{{ $picturesError }}"
																>
															</div>
															<div class="form-text text-muted">
																@php
																	$pictureHint = t('add_up_to_x_pictures_text', ['pictures_number' => $picturesLimit])
                                                                        . '<br>' . t('file_types', ['file_types' => getAllowedFileFormatsHint('image')]);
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
													$contactNameError = (isset($errors) && $errors->has('contact_name')) ? ' is-invalid' : '';
												@endphp
												<div class="row required">
													<label class="col-md-6 col-form-label{{ $contactNameError }}" for="contact_name">
														{{ t('your_name') }} <sup>*</sup>
													</label>
													<div class="col-md-12 col-lg-12 col-xl-12">
														<div class="input-group">
															<span class="input-group-text"><i class="fa-regular fa-user"></i></span>
															<input id="contactName"
																   name="contact_name"
																   type="text"
																   placeholder="{{ t('your_name') }}"
																   class="form-control input-md{{ $contactNameError }} custom_input_height"
																   value="{{ old('contact_name', data_get($post, 'contact_name')) }}"
															>
														</div>
													</div>
												</div>

												{{-- auth_field (as notification channel) --}}
												@php
													$authFields = getAuthFields(true);
                                                    $authFieldError = (isset($errors) && $errors->has('auth_field')) ? ' is-invalid' : '';
                                                    $usersCanChooseNotifyChannel = isUsersCanChooseNotifyChannel();
                                                    $authFieldValue = data_get($post, 'auth_field') ?? getAuthField();
                                                    $authFieldValue = ($usersCanChooseNotifyChannel) ? (old('auth_field', $authFieldValue)) : $authFieldValue;
												@endphp
												@if ($usersCanChooseNotifyChannel)
													<div class="row required">
														<label class="col-md-6 col-form-label" for="auth_field">{{ t('notifications_channel') }} <sup>*</sup></label>
														<div class="col-md-9">
															@foreach ($authFields as $iAuthField => $notificationType)
																<div class="form-check form-check-inline pt-2">
																	<input name="auth_field"
																		   id="{{ $iAuthField }}AuthField"
																		   value="{{ $iAuthField }}"
																		   class="form-check-input auth-field-input{{ $authFieldError }} custom_input_height"
																		   type="radio" @checked($authFieldValue == $iAuthField)
																	>
																	<label class="form-check-label mb-0" for="{{ $iAuthField }}AuthField">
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
													<input id="{{ $authFieldValue }}AuthField" name="auth_field" type="hidden" value="{{ $authFieldValue }}">
												@endif

												@php
													$forceToDisplay = isBothAuthFieldsCanBeDisplayed() ? ' force-to-display' : '';
												@endphp

												{{-- email --}}
												@php
													$emailError = (isset($errors) && $errors->has('email')) ? ' is-invalid' : '';
												@endphp
												<div class="row auth-field-item required{{ $forceToDisplay }}">
													<label class="col-md-6 col-form-label{{ $emailError }}" for="email">{{ t('email') }}
														@if (getAuthField() == 'email')
															<sup>*</sup>
														@endif
													</label>
													<div class="col-md-12 col-lg-12 col-xl-12">
														<div class="input-group">
															<span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
															<input id="email"
																   name="email"
																   type="text"
																   class="form-control{{ $emailError }} custom_input_height"
																   placeholder="{{ t('email_address') }}"
																   value="{{ old('email', data_get($post, 'email')) }}"
															>
														</div>
													</div>
												</div>

												{{-- phone --}}
												@php
													$phoneError = (isset($errors) && $errors->has('phone')) ? ' is-invalid' : '';
                                                    $phoneValue = data_get($post, 'phone');
                                                    $phoneCountryValue = data_get($post, 'phone_country') ?? config('country.code');
                                                    $phoneValue = phoneE164($phoneValue, $phoneCountryValue);
                                                    $phoneValueOld = phoneE164(old('phone', $phoneValue), old('phone_country', $phoneCountryValue));
												@endphp
												<div class="row auth-field-item required{{ $forceToDisplay }}">
													<label class="col-md-12 col-form-label{{ $phoneError }}" for="phone">{{ t('phone_number') }}
														@if (getAuthField() == 'phone')
															<sup>*</sup>
														@endif
													</label>
													<div class="col-md-12 col-lg-12 col-xl-12">
														<div class="input-group">
															<input id="phone"
																   name="phone"
																   type="text"
																   class="form-control input-md{{ $phoneError }} custom_input_height"
																   value="{{ $phoneValueOld }}"
															>
															<span class="input-group-text iti-group-text">
														<input id="phoneHidden" name="phone_hidden" type="checkbox"
															   value="1" @checked(old('phone_hidden', data_get($post, 'phone_hidden')) == '1')>
														&nbsp;<label class="form-check-label mb-0" for="negotiable"><small>{{ t('Hide') }}</small></label>
													</span>
														</div>
														<input name="phone_country" type="hidden" value="{{ old('phone_country', $phoneCountryValue) }}">
													</div>
												</div>

												@include('front.post.createOrEdit.singleStep.inc.packages')

												{{-- button --}}
												<div class="row pt-3">
													<div class="col-md-12 text-center d-flex ">
														<button id="payableFormSubmitButton" class="btn btn-primary btn-lg mx-1">{{ t('Update') }}</button>
														<a href="{{ urlGen()->post($post) }}" class="btn btn-default btn-lg">{{ t('Back') }}</a>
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

				<div class="col-md-6 reg-sidebar">
					{{--					@include('front.post.createOrEdit.inc.right-sidebar')--}}
				</div>

			</div>
		</div>
	</div>
	@include('front.post.createOrEdit.inc.category-modal')
@endsection

@section('after_styles')
	<link href="{{ url('assets/plugins/bootstrap-fileinput/css/fileinput.min.css') }}" rel="stylesheet">
	@if (config('lang.direction') == 'rtl')
		<link href="{{ url('assets/plugins/bootstrap-fileinput/css/fileinput-rtl.min.css') }}" rel="stylesheet">
	@endif
	@if (str_starts_with($fiTheme, 'explorer'))
		<link href="{{ url('assets/plugins/bootstrap-fileinput/themes/' . $fiTheme . '/theme.min.css') }}" rel="stylesheet">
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
@php
	$postId = data_get($post, 'id');

@endphp
@section('after_scripts')
{{--	<script>--}}
{{--		defaultAuthField = '{{ old('auth_field', $authFieldValue ?? getAuthField()) }}';--}}
{{--		phoneCountry = '{{ old('phone_country', ($phoneCountryValue ?? '')) }}';--}}
{{--	</script>--}}
<script src="{{ url('assets/plugins/bootstrap-fileinput/js/plugins/sortable.min.js') }}" type="text/javascript"></script>
<script src="{{ url('assets/plugins/bootstrap-fileinput/js/fileinput.min.js') }}" type="text/javascript"></script>
<script src="{{ url('assets/plugins/bootstrap-fileinput/themes/' . $fiTheme . '/theme.js') }}" type="text/javascript"></script>
<script src="{{ url('common/js/fileinput/locales/' . config('app.locale') . '.js') }}" type="text/javascript"></script>

@include('front.post.createOrEdit.multiSteps.inc.photos-alert-js')

<script>
	let options = {};
	options.theme = '{{ $fiTheme }}';
	options.language = '{{ config('app.locale') }}';
	options.rtl = {{ (config('lang.direction') == 'rtl') ? 'true' : 'false' }};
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
	options.minFileSize = {{ (int)config('settings.upload.min_image_size', 0) }};
	options.maxFileSize = {{ (int)config('settings.upload.max_image_size', 1000) }};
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

	@if (!empty($pictures))
			@foreach($pictures as $idx => $picture)
			@php
				$pictureId = data_get($picture, 'id');
                $pictureUrl = data_get($picture, 'url.medium');
                $deleteUrl = url('posts/' . $postId . '/photos/' . $pictureId . '/delete');
                $filePath = data_get($picture, 'file_path');
                try {
                    $fileExists = (isset($disk) && !empty($filePath) && $disk->exists($filePath));
                    $fileSize = $fileExists ? (int)$disk->size($filePath) : 0;
                } catch (\Throwable $e) {
                    $fileSize = 0;
                }
			@endphp
			options.initialPreview[{{ $idx }}] = '{{ $pictureUrl }}';
	options.initialPreviewConfig[{{ $idx }}] = {};
	options.initialPreviewConfig[{{ $idx }}].key = {{ (int)($pictureId ?? $idx) }};
	options.initialPreviewConfig[{{ $idx }}].caption = '{{ basename($filePath) }}';
	options.initialPreviewConfig[{{ $idx }}].size = {{ $fileSize }};
	options.initialPreviewConfig[{{ $idx }}].url = '{{ $deleteUrl }}';
	@endforeach
	@endif

	onDocumentReady((event) => {
				{{-- fileinput --}}
		let pictureFieldEl = $('#pictureField');
		pictureFieldEl.fileinput(options);

		/* Reset the upload status message */
		pictureFieldEl.on('filebatchpreupload', function (event, data) {
			$('#uploadSuccess').html('<ul></ul>').hide();
		});

		// /* Auto-upload files */
		pictureFieldEl.on('filebatchselected', function (event, files) {
			$(this).fileinput('upload');
		});

		/* Show the upload success message */
		pictureFieldEl.on('filebatchuploadsuccess', function (event, data) {
			/* Show uploads success messages */
			let out = '';
			$.each(data.files, function (key, file) {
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

		// /* Show upload error message */
		// pictureFieldEl.on('filebatchuploaderror', function (event, data, msg) {
		// 	showErrorMessage(msg);
		// });

		/* Before deletion */
		pictureFieldEl.on('filepredelete', function (event, key, jqXHR, data) {
			let abort = true;
			if (confirm("{{ t('Are you sure you want to delete this picture') }}")) {
				abort = false;
			}

			return abort;
		});

		/* Show the deletion success message */
		pictureFieldEl.on('filedeleted', function (event, key, jqXHR, data) {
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
		pictureFieldEl.on('filedeleteerror', function (event, data, msg) {
			showErrorMessage(msg);
		});

		/* Reorder (Sort) files */
		pictureFieldEl.on('filesorted', function (event, params) {
			reorderPictures(params);
		});
	});

	/**
	 * Reorder (Sort) pictures
	 * @param params
	 * @returns {boolean}
	 */
	function reorderPictures(params)
	{
		if (typeof params.stack === 'undefined') {
			return false;
		}

		waitingDialog.show('{{ t('Processing') }}...');

		let postId = '{{ request()->segment(2) }}';

		let ajax = $.ajax({
			method: 'POST',
			url: siteUrl + '/posts/' + postId + '/photos/reorder',
			data: {
				'params': params,
				'_token': $('input[name=_token]').val()
			}
		});
		ajax.done(function(data) {

			setTimeout(function() {
				waitingDialog.hide();
			}, 250);

			if (typeof data.status === 'undefined') {
				return false;
			}

			/* Reorder Notification */
			if (parseInt(data.status) === 1) {
				showSuccessMessage(data.message);
			} else {
				showErrorMessage(data.message);
			}

			return false;
		});
		ajax.fail(function (xhr, textStatus, errorThrown) {
			let message = getErrorMessageFromXhr(xhr);
			if (message !== null) {
				showErrorMessage(message);
			}
		});

		return false;
	}
</script>
@endsection

@include('front.post.createOrEdit.inc.form-assets')
