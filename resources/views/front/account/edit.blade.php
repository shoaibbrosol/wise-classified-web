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
	$authUserIsAdmin ??= false;
	$userStats ??= [];
	$countThreads = data_get($userStats, 'threads.all') ?? 0;
	$postsVisits = data_get($userStats, 'posts.visits') ?? 0;
	$countPosts = (data_get($userStats, 'posts.published') ?? 0)
		+ (data_get($userStats, 'posts.archived') ?? 0)
		+ (data_get($userStats, 'posts.pendingApproval') ?? 0);
	$countFavoritePosts = data_get($userStats, 'posts.favourite') ?? 0;
	
	$fiTheme = config('larapen.core.fileinput.theme', 'bs5');
	$serverAllowedImageFormatsJson = collect(getServerAllowedImageFormats())->toJson();
@endphp

@section('content')
	@include('front.common.spacer')
	<div class="main-container">
		<div class="container">
			<div class="row">
				<div class="col-md-3 page-sidebar">
					@include('front.account.inc.sidebar')
				</div>
				
				<div class="col-md-9 page-content">

					@include('flash::message')
					
					@if (isset($errors) && $errors->any())
						<div class="alert alert-danger alert-dismissible">
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ t('Close') }}"></button>
							<h5><strong>{{ t('validation_errors_title') }}</strong></h5>
							<ul class="list list-check">
								@foreach ($errors->all() as $error)
									<li>{!! $error !!}</li>
								@endforeach
							</ul>
						</div>
					@endif
					
					<div id="avatarUploadError" class="center-block" style="width:100%; display:none"></div>
					<div id="avatarUploadSuccess" class="alert alert-success fade show" style="display:none;"></div>
					
					<div class="inner-box default-inner-box">
						<div class="row">
							<div class="col-md-5 col-sm-4 col-12">
								<h3 class="no-padding text-center-480 useradmin">
									<a href="">
										<img id="userImg" class="userImg" src="{{ $authUser->photo_url ?: asset('images/icon/dummy-avatar.svg') }}" onerror="this.onerror=null; this.src='{{ asset('images/icon/dummy-avatar.svh') }}';" alt="user">&nbsp;
										{{ $authUser->name }}
									</a>
								</h3>
							</div>
							<div class="col-md-7 col-sm-8 col-12">
								<div class="header-data text-center-xs">
									{{-- Threads Stats --}}
									<div class="hdata">
										<div class="mcol-left">
											<i class="fa-solid fa-envelope ln-shadow"></i>
										</div>
										<div class="mcol-right">
											{{-- Number of messages --}}
											<p>
												<a href="{{ url('account/messages') }}">
													{{ \App\Helpers\Num::short($countThreads ?? 0) }}
													<em>{{ trans_choice('global.count_mails', getPlural($countThreads ?? 0), [], config('app.locale')) }}</em>
												</a>
											</p>
										</div>
										<div class="clearfix"></div>
									</div>
									
									{{-- Traffic Stats --}}
									<div class="hdata">
										<div class="mcol-left">
											<i class="fa-regular fa-eye ln-shadow"></i>
										</div>
										<div class="mcol-right">
											{{-- Number of visitors --}}
											<p>
												<a href="{{ url('account/posts/list') }}">
													{{ \App\Helpers\Num::short($postsVisits ?? 0) }}
													<em>{{ trans_choice('global.count_visits', getPlural($postsVisits ?? 0), [], config('app.locale')) }}</em>
												</a>
											</p>
										</div>
										<div class="clearfix"></div>
									</div>
									
									{{-- Listings Stats --}}
									<div class="hdata">
										<div class="mcol-left">
											<i class="fa-solid fa-bullhorn ln-shadow"></i>
										</div>
										<div class="mcol-right">
											{{-- Number of listings --}}
											<p>
												<a href="{{ url('account/posts/list') }}">
													{{ \App\Helpers\Num::short($countPosts ?? 0) }}
													<em>
														{{ trans_choice(
																'global.count_listings',
																getPlural($countPosts ?? 0),
																[],
																config('app.locale')
														) }}
													</em>
												</a>
											</p>
										</div>
										<div class="clearfix"></div>
									</div>
									
									{{-- Favorites Stats --}}
									<div class="hdata">
										<div class="mcol-left">
											<i class="fa-regular fa-user ln-shadow"></i>
										</div>
										<div class="mcol-right">
											{{-- Number of favorites --}}
											<p>
												<a href="{{ url('account/posts/favourite') }}">
													{{ \App\Helpers\Num::short($countFavoritePosts ?? 0) }}
													<em>
														{{ trans_choice(
																'global.count_favorites',
																getPlural($countFavoritePosts ?? 0),
																[],
																config('app.locale')
														) }}
													</em>
												</a>
											</p>
										</div>
										<div class="clearfix"></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="inner-box default-inner-box" style="overflow: visible;">
						<div class="row">
							<div class="col-8">
								<div class="welcome-msg">
									<h3 class="page-sub-header2 clearfix no-padding">{{ t('Hello') }} {{ $authUser->name }} ! </h3>
									<span class="page-sub-header-sub small">
		                                {{ t('You last logged in at') }}: {{ \App\Helpers\Date::format($authUser->last_login_at, 'datetime') }}
		                            </span>
								</div>
							</div>
							<div class="col-4 d-flex align-items-center justify-content-end">
								@if (config('settings.app.dark_mode') == '1')
									@php
										$themeSwitcherActive = isDarkModeEnabledForCurrentUser() ? ' active' : '';
									@endphp
									<label class="theme-switcher theme-switcher-left-right{{ $themeSwitcherActive }}"
									       data-csrf-token="{{ csrf_token() }}"
									       data-user-id="{{ $authUser->id }}"
									>
										<span class="theme-switcher-label"
										      data-on="{{ t('dark_mode_on') }}"
										      data-off="{{ t('dark_mode_off') }}"
										></span>
										<span class="theme-switcher-handle"></span>
									</label>
								@endif
							</div>
						</div>
						
						<div id="accordion" class="panel-group">
							{{-- PHOTO --}}
							<div class="card card-default">
								<div class="card-header">
									<h4 class="card-title">
										<a href="#photoPanel" data-bs-toggle="collapse" data-parent="#accordion">{{ t('Photo or Avatar') }}</a>
									</h4>
								</div>
								@php
									$photoPanelClass = '';
									$photoPanelClass = request()->filled('panel')
										? (request()->query('panel') == 'photo' ? 'show' : $photoPanelClass)
										: ((old('panel')=='' || old('panel') =='photo') ? 'show' : $photoPanelClass);
								@endphp
								<div class="panel-collapse collapse {{ $photoPanelClass }}" id="photoPanel">
									<div class="card-body">
										<form name="photoUpdate" class="form-horizontal" role="form" method="POST" action="{{ url('account/photo') }}">
											<div class="row">
												<div class="col-xl-12 text-center">
													
													@php
														$photoPathError = (isset($errors) && $errors->has('photo_path')) ? ' is-invalid' : '';
													@endphp
													<div class="photo-field">
														<div class="file-loading">
															<input id="photoField" name="photo_path" type="file" class="file {{ $photoPathError }}">
														</div>
													</div>
												
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
							
							{{-- USER --}}
							<div class="card card-default">
								<div class="card-header">
									<h4 class="card-title">
										<a href="#userPanel" aria-expanded="true" data-bs-toggle="collapse" data-parent="#accordion">
											{{ t('Account Details') }}
										</a>
									</h4>
								</div>
								@php
									$userPanelClass = '';
									$userPanelClass = request()->filled('panel')
										? (request()->query('panel') == 'user' ? 'show' : $userPanelClass)
										: ((old('panel') == '' || old('panel') == 'user') ? 'show' : $userPanelClass);
								@endphp
								<div class="panel-collapse collapse {{ $userPanelClass }}" id="userPanel">
									<div class="card-body">
										<form name="details"
										      class="form-horizontal"
										      role="form"
										      method="POST"
										      action="{{ url('account') }}"
										      enctype="multipart/form-data"
										>
											{!! csrf_field() !!}
											<input name="_method" type="hidden" value="PUT">
											<input name="panel" type="hidden" value="user">
											
											{{-- gender_id --}}
											@php
												$genderIdError = (isset($errors) && $errors->has('gender_id')) ? ' is-invalid' : '';
											@endphp
											<div class="row mb-3 required">
												<label class="col-md-3 col-form-label" for="gender_id">{{ t('gender') }}</label>
												<div class="col-md-9 col-lg-8 col-xl-6">
													<select name="gender_id" id="genderId" class="form-control selecter{{ $genderIdError }}">
														<option value="0" @selected(empty(old('gender_id')))>
															{{ t('Select') }}
														</option>
														@if (!empty($genders))
															@foreach ($genders as $gender)
																<option value="{{ data_get($gender, 'id') }}"
																		@selected(old('gender_id', $authUser->gender_id) == data_get($gender, 'id'))
																>
																	{{ data_get($gender, 'title') }}
																</option>
															@endforeach
														@endif
													</select>
												</div>
											</div>
											
											{{-- name --}}
											@php
												$nameError = (isset($errors) && $errors->has('name')) ? ' is-invalid' : '';
											@endphp
											<div class="row mb-3 required">
												<label class="col-md-3 col-form-label{{ $nameError }}" for="name">{{ t('Name') }} <sup>*</sup></label>
												<div class="col-md-9 col-lg-8 col-xl-6">
													<input name="name"
													       type="text"
													       class="form-control{{ $nameError }}"
													       placeholder=""
													       value="{{ old('name', $authUser->name) }}"
													>
												</div>
											</div>
											
											{{-- username --}}
											@php
												$usernameError = (isset($errors) && $errors->has('username')) ? ' is-invalid' : '';
											@endphp
											<div class="row mb-3 required">
												<label class="col-md-3 col-form-label{{ $usernameError }}" for="username">{{ t('Username') }}</label>
												<div class="col-md-9 col-lg-8 col-xl-6">
													<div class="input-group{{ $usernameError }}">
														<span class="input-group-text"><i class="fa-regular fa-user"></i></span>
														<input id="username" name="username"
														       type="text"
														       class="form-control{{ $usernameError }}"
														       placeholder="{{ t('Username') }}"
														       value="{{ old('username', $authUser->username) }}"
														>
													</div>
												</div>
											</div>
											
											{{-- auth_field (as notification channel) --}}
											@php
												$authFields = getAuthFields(true);
												$authFieldError = (isset($errors) && $errors->has('auth_field')) ? ' is-invalid' : '';
												$usersCanChooseNotifyChannel = isUsersCanChooseNotifyChannel(true);
												$authFieldValue = $authUser->auth_field ?? getAuthField();
												$authFieldValue = ($usersCanChooseNotifyChannel) ? old('auth_field', $authFieldValue) : $authFieldValue;
											@endphp
											@if ($usersCanChooseNotifyChannel)
												<div class="row mb-3 required">
													<label class="col-md-3 col-form-label" for="auth_field">
														{{ t('notifications_channel') }} <sup>*</sup>
													</label>
													<div class="col-md-9">
														@foreach ($authFields as $iAuthField => $notificationType)
															<div class="form-check form-check-inline pt-2">
																<input name="auth_field"
																       id="{{ $iAuthField }}AuthField"
																       value="{{ $iAuthField }}"
																       class="form-check-input auth-field-input{{ $authFieldError }}"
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
											<div class="row mb-3 auth-field-item required{{ $forceToDisplay }}">
												<label class="col-md-3 col-form-label{{ $emailError }}" for="email">{{ t('email') }}
													@if (getAuthField() == 'email')
														<sup>*</sup>
													@endif
												</label>
												<div class="col-md-9 col-lg-8 col-xl-6">
													<div class="input-group{{ $emailError }}">
														<span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
														<input id="email" name="email"
														       type="email"
														       class="form-control{{ $emailError }}"
														       placeholder="{{ t('email_address') }}"
														       value="{{ old('email', $authUser->email) }}"
														>
													</div>
												</div>
											</div>
											
											{{-- phone --}}
											@php
												$phoneError = (isset($errors) && $errors->has('phone')) ? ' is-invalid' : '';
												$phoneValue = $authUser->phone ?? null;
												$phoneCountryValue = $authUser->phone_country ?? config('country.code');
												$phoneValue = phoneE164($phoneValue, $phoneCountryValue);
												$phoneValueOld = phoneE164(old('phone', $phoneValue), old('phone_country', $phoneCountryValue));
											@endphp
											<div class="row mb-3 auth-field-item required{{ $forceToDisplay }}">
												<label class="col-md-3 col-form-label{{ $phoneError }}" for="phone">{{ t('phone') }}
													@if (getAuthField() == 'phone')
														<sup>*</sup>
													@endif
												</label>
												<div class="col-md-9 col-lg-8 col-xl-6">
													<div class="input-group{{ $phoneError }}">
														<input id="phone" name="phone"
														       type="tel"
														       class="form-control{{ $phoneError }}"
														       value="{{ $phoneValueOld }}"
														>
														<span class="input-group-text iti-group-text">
															<input name="phone_hidden" id="phoneHidden" type="checkbox"
															       value="1" @checked(old('phone_hidden', $authUser->phone_hidden) == '1')>&nbsp;
															<label class="form-check-label mb-0" for="phoneHidden" style="font-weight: normal;"><small>{{ t('Hide') }}</small></label>
														</span>
													</div>
													<input name="phone_country" type="hidden" value="{{ old('phone_country', $phoneCountryValue) }}">
												</div>
											</div>
											
											{{-- country_code --}}
											<input name="country_code" type="hidden" value="{{ $authUser->country_code }}">
											
											<div class="row mb-3">
												<div class="offset-md-3 col-md-9"></div>
											</div>
											
											{{-- button --}}
											<div class="row">
												<div class="offset-md-3 col-md-9">
													<button type="submit" class="btn btn-primary">{{ t('Update') }}</button>
													<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updatePasswordModal">Update Password</button>
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
							
							{{-- SETTINGS --}}
{{--							<div class="card card-default">--}}
{{--								<div class="card-header">--}}
{{--									<h4 class="card-title"><a href="#settingsPanel" data-bs-toggle="collapse" data-parent="#accordion">{{ t('Settings') }}</a>--}}
{{--									</h4>--}}
{{--								</div>--}}
{{--								@php--}}
{{--									$settingsPanelClass = '';--}}
{{--									$settingsPanelClass = request()->filled('panel')--}}
{{--										? (request()->query('panel') == 'settings' ? 'show' : $settingsPanelClass)--}}
{{--										: ((old('panel') == 'settings') ? 'show' : $settingsPanelClass);--}}
{{--								@endphp--}}
{{--								<div class="panel-collapse collapse {{ $settingsPanelClass }}" id="settingsPanel">--}}
{{--									<div class="card-body">--}}
{{--										<form name="settings"--}}
{{--										      class="form-horizontal"--}}
{{--										      role="form"--}}
{{--										      method="POST"--}}
{{--										      action="{{ url('account/settings') }}"--}}
{{--										      enctype="multipart/form-data"--}}
{{--										>--}}
{{--											{!! csrf_field() !!}--}}
{{--											<input name="_method" type="hidden" value="PUT">--}}
{{--											<input name="panel" type="hidden" value="settings">--}}
{{--											--}}
{{--											<input name="user_id" type="hidden" value="{{ $authUser->getAuthIdentifier() }}">--}}
{{--											--}}
{{--											@if (config('settings.listing_page.activation_facebook_comments') && config('services.facebook.client_id'))--}}
{{--												--}}{{-- disable_comments --}}
{{--												<div class="row mb-3">--}}
{{--													<label class="col-md-3 col-form-label"></label>--}}
{{--													<div class="col-md-9">--}}
{{--														<div class="form-check pt-2">--}}
{{--															<input id="disableComments" name="disable_comments"--}}
{{--															       class="form-check-input"--}}
{{--															       value="1"--}}
{{--															       type="checkbox" @checked($authUser->disable_comments == 1)--}}
{{--															>--}}
{{--															<label class="form-check-label" for="disable_comments" style="font-weight: normal;">--}}
{{--																{{ t('Disable comments on my listings') }}--}}
{{--															</label>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--												</div>--}}
{{--											@endif--}}
{{--											--}}
{{--											--}}{{-- password --}}
{{--											@php--}}
{{--												$passwordError = (isset($errors) && $errors->has('password')) ? ' is-invalid' : '';--}}
{{--											@endphp--}}
{{--											<div class="row mb-2">--}}
{{--												<label class="col-md-3 col-form-label{{ $passwordError }}">{{ t('New Password') }}</label>--}}
{{--												<div class="position-relative col-md-9 col-lg-8 col-xl-6">--}}
{{--													<input id="password" name="password"--}}
{{--													       type="password"--}}
{{--													       class="form-control{{ $passwordError }} pe-10"--}}
{{--													       placeholder="{{ t('password') }}"--}}
{{--													       autocomplete="new-password"--}}
{{--													>--}}
{{--													 <span class="position-absolute top-50 end-0 translate-middle-y me-4"--}}
{{--          data-toggle="password" style="cursor:pointer;">--}}
{{--        <i class="bi bi-eye-slash"></i>--}}
{{--    </span>--}}
{{--												</div>--}}
{{--											</div>--}}
{{--											--}}
{{--											--}}{{-- password_confirmation --}}
{{--											@php--}}
{{--												$passwordError = (isset($errors) && $errors->has('password')) ? ' is-invalid' : '';--}}
{{--											@endphp--}}
{{--											<div class="row mb-3">--}}
{{--												<label class="col-md-3 text-nowrap col-form-label{{ $passwordError }}">{{ t('Confirm Password') }}</label>--}}
{{--												<div class="col-md-9 col-lg-8 col-xl-6 position-relative">--}}
{{--													<input id="password_confirmation" name="password_confirmation"--}}
{{--													       type="password"--}}
{{--													       class="form-control{{ $passwordError }} pe-10"--}}
{{--													       placeholder="{{ t('Confirm Password') }}"--}}
{{--													>--}}
{{--													<span class="position-absolute top-50 end-0 translate-middle-y me-4"--}}
{{--          data-toggle="password" style="cursor:pointer;">--}}
{{--        <i class="bi bi-eye-slash"></i>--}}
{{--    </span>--}}
{{--												</div>--}}
{{--											</div>--}}
{{--											--}}
{{--											@if ($authUser->accept_terms != 1)--}}
{{--												--}}{{-- accept_terms --}}
{{--												@php--}}
{{--													$acceptTermsError = (isset($errors) && $errors->has('accept_terms')) ? ' is-invalid' : '';--}}
{{--												@endphp--}}
{{--												<div class="row mb-1 required">--}}
{{--													<label class="col-md-3 col-form-label"></label>--}}
{{--													<div class="col-md-9">--}}
{{--														<div class="form-check">--}}
{{--															<input name="accept_terms" id="acceptTerms"--}}
{{--															       class="form-check-input{{ $acceptTermsError }}"--}}
{{--															       value="1"--}}
{{--															       type="checkbox" @checked(old('accept_terms', $authUser->accept_terms) == '1')--}}
{{--															>--}}
{{--															<label class="form-check-label" for="acceptTerms" style="font-weight: normal;">--}}
{{--																{!! t('accept_terms_label', ['attributes' => getUrlPageByType('terms')]) !!}--}}
{{--															</label>--}}
{{--														</div>--}}
{{--														<div style="clear:both"></div>--}}
{{--													</div>--}}
{{--												</div>--}}
{{--												--}}
{{--												<input type="hidden" name="user_accept_terms" value="{{ (int)$authUser->accept_terms }}">--}}
{{--											@endif--}}
{{--											--}}
{{--											--}}{{-- accept_marketing_offers --}}
{{--											@php--}}
{{--												$acceptMarketingOffersError = (isset($errors) && $errors->has('accept_marketing_offers'))--}}
{{--													? ' is-invalid' : '';--}}
{{--											@endphp--}}
{{--											<div class="row mb-3 required">--}}
{{--												<label class="col-md-3 col-form-label"></label>--}}
{{--												<div class="col-md-9">--}}
{{--													<div class="form-check">--}}
{{--														<input name="accept_marketing_offers" id="acceptMarketingOffers"--}}
{{--														       class="form-check-input{{ $acceptMarketingOffersError }}"--}}
{{--														       value="1"--}}
{{--														       type="checkbox"--}}
{{--																@checked(old('accept_marketing_offers', $authUser->accept_marketing_offers) == '1')--}}
{{--														>--}}
{{--														<label class="form-check-label" for="acceptMarketingOffers" style="font-weight: normal;">--}}
{{--															{!! t('accept_marketing_offers_label') !!}--}}
{{--														</label>--}}
{{--													</div>--}}
{{--													<div style="clear:both"></div>--}}
{{--												</div>--}}
{{--											</div>--}}
{{--											--}}
{{--											--}}{{-- time_zone --}}
{{--											@php--}}
{{--												$timeZoneError = (isset($errors) && $errors->has('time_zone')) ? ' is-invalid' : '';--}}
{{--											@endphp--}}
{{--											<div class="row mb-4 required">--}}
{{--												<label class="col-md-3 col-form-label{{ $timeZoneError }}" for="time_zone">--}}
{{--													{{ t('preferred_time_zone_label') }}--}}
{{--												</label>--}}
{{--												<div class="col-md-9 col-lg-8 col-xl-6">--}}
{{--													<select name="time_zone" class="form-control large-data-selecter{{ $timeZoneError }}">--}}
{{--														<option value="" @selected(empty(old('time_zone')))>--}}
{{--															{{ t('select_a_time_zone') }}--}}
{{--														</option>--}}
{{--														@php--}}
{{--															$tz = !empty($authUser->time_zone) ? $authUser->time_zone : '';--}}
{{--														@endphp--}}
{{--														@foreach (\App\Helpers\Date::getTimeZones() as $key => $item)--}}
{{--															<option value="{{ $key }}" @selected(old('time_zone', $tz) == $key)>--}}
{{--																{{ $item }}--}}
{{--															</option>--}}
{{--														@endforeach--}}
{{--													</select>--}}
{{--													<div class="form-text text-muted">--}}
{{--														@if ($authUserIsAdmin)--}}
{{--															{!! t('admin_preferred_time_zone_info', [--}}
{{--																	'frontTz' => config('country.time_zone'),--}}
{{--																	'country' => config('country.name'),--}}
{{--																	'adminTz' => config('app.timezone'),--}}
{{--																]) !!}--}}
{{--														@else--}}
{{--															{!! t('preferred_time_zone_info', [--}}
{{--																'frontTz' => config('country.time_zone'),--}}
{{--																'country' => config('country.name'),--}}
{{--															]) !!}--}}
{{--														@endif--}}
{{--													</div>--}}
{{--												</div>--}}
{{--											</div>--}}
{{--											--}}
{{--											--}}{{-- button --}}
{{--											<div class="row">--}}
{{--												<div class="offset-md-3 col-md-9">--}}
{{--													<button type="submit" class="btn btn-primary">{{ t('Update') }}</button>--}}
{{--												</div>--}}
{{--											</div>--}}
{{--										</form>--}}
{{--									</div>--}}
{{--								</div>--}}
{{--							</div>--}}
						
						</div>
					
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="updatePasswordModal" tabindex="-1" aria-labelledby="updatePasswordModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-sm modal-md">
			<div class="modal-content">
				<div class="modal-header">
					<h5 id="updatePasswordModalLabel" class="modal-title">Update Password</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>

				<form id="passwordUpdateForm" novalidate>
					<div class="modal-body">
						<input type="hidden"  name="user_id_password" value="{{$authUser->getAuthIdentifier() }}">
						<!-- New password -->
						<div class="mb-3">
							<label class="form-label">New Password</label>
							<div class="input-group">
								<input id="password" type="password" class="form-control" name="password" autocomplete="new-password" required>
								<button class="btn btn-outline-secondary toggle-visibility" type="button">Show</button>
								<button class="btn btn-outline-secondary copy-password" type="button" data-copy="#password">Copy</button>
							</div>
							<div class="invalid-feedback" data-field="password"></div>
						</div>

						<!-- Confirm -->
						<div class="mb-2">
							<label class="form-label">Confirm Password</label>
							<div class="input-group">
								<input id="password_confirmation" type="password" class="form-control" name="password_confirmation" autocomplete="new-password" required>
								<button class="btn btn-outline-secondary toggle-visibility" type="button">Show</button>
								<button class="btn btn-outline-secondary copy-password" type="button" data-copy="#password_confirmation">Copy</button>
							</div>
							<div class="invalid-feedback" data-field="password_confirmation"></div>
						</div>
						<!-- Bootstrap Toast Container (top-right) -->
						<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1080;"></div>
						<!-- General error (non-field) -->
						<div class="alert alert-danger d-none" id="passwordGeneralError"></div>
						<div class="alert alert-success d-none" id="passwordSuccess"></div>

					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
						<button type="submit" class="btn btn-primary" id="passwordSubmitBtn">
							<span class="submit-text">Update</span>
							<span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
						</button>
					</div>
				</form>

			</div>
		</div>
	</div>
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
	<style>
		/* Avatar Upload */
		.photo-field {
			display: inline-block;
			vertical-align: middle;
		}
		
		.photo-field .krajee-default.file-preview-frame,
		.photo-field .krajee-default.file-preview-frame:hover {
			margin: 0;
			padding: 0;
			border: none;
			box-shadow: none;
			text-align: center;
		}
		
		.photo-field .file-input {
			display: table-cell;
			width: 150px;
		}
		
		.photo-field .krajee-default.file-preview-frame .kv-file-content {
			width: 150px;
			height: 160px;
		}
		
		.kv-reqd {
			color: red;
			font-family: monospace;
			font-weight: normal;
		}
		
		.file-preview {
			padding: 2px;
		}
		
		.file-drop-zone {
			margin: 2px;
			min-height: 100px;
		}
		
		.file-drop-zone .file-preview-thumbnails {
			cursor: pointer;
		}
		
		.krajee-default.file-preview-frame .file-thumbnail-footer {
			height: 30px;
		}
		
		/* Allow clickable uploaded photos (Not possible) */
		.file-drop-zone {
			padding: 20px;
		}
		
		.file-drop-zone .kv-file-content {
			padding: 0
		}
	</style>
@endsection

@section('after_scripts')
	<script src="{{ url('assets/plugins/bootstrap-fileinput/js/plugins/sortable.min.js') }}" type="text/javascript"></script>
	<script src="{{ url('assets/plugins/bootstrap-fileinput/js/fileinput.min.js') }}" type="text/javascript"></script>
	<script src="{{ url('assets/plugins/bootstrap-fileinput/themes/' . $fiTheme . '/theme.min.js') }}" type="text/javascript"></script>
	<script src="{{ url('common/js/fileinput/locales/' . config('app.locale') . '.js') }}" type="text/javascript"></script>
	<script>
		document.querySelectorAll('[data-toggle="password"]').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = btn.previousElementSibling;
        const icon = btn.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        }
    });
});
		phoneCountry = '{{ old('phone_country', ($phoneCountryValue ?? '')) }}';
		
		@php
        $avatarUrl = thumbParam(config('larapen.media.avatar'))->url();
    	@endphp
    	let defaultAvatarUrl = '{{ $avatarUrl ? $avatarUrl : asset('images/dummy-upload.jpg') }}';

		// let defaultAvatarUrl = '{{ thumbParam(config('larapen.media.avatar'))->url() }}';
		let defaultAvatarAlt = '{{ t('Your Photo or Avatar') }}';
		let uploadHint = '<h6 class="text-muted pb-0">{{ t('Click to select') }}</h6>';
		
		let options = {};
		options.theme = '{{ $fiTheme }}';
		options.language = '{{ config('app.locale') }}';
		options.rtl = {{ (config('lang.direction') == 'rtl') ? 'true' : 'false' }};
		options.overwriteInitial = true;
		options.showCaption = false;
		options.showPreview = true;
		options.allowedFileExtensions = {!! $serverAllowedImageFormatsJson !!};
		options.uploadUrl = '{{ url('account/photo') }}';
		options.uploadExtraData = {
			_token: '{{ csrf_token() }}',
			_method: 'PUT'
		};
		options.showClose = false;
		options.showBrowse = true;
		options.browseClass = 'btn btn-primary';
		options.minFileSize = {{ (int)config('settings.upload.min_image_size', 0) }};
		options.maxFileSize = {{ (int)config('settings.upload.max_image_size', 1000) }};
		options.uploadAsync = false;
		options.browseOnZoneClick = true;
		options.minFileCount = 0;
		options.maxFileCount = 1;
		options.validateInitialCount = true;
		options.defaultPreviewContent = '<img src="' + defaultAvatarUrl + '" alt="' + defaultAvatarAlt + '">' + uploadHint;
		options.initialPreview = [];
		options.initialPreviewAsData = true;
		options.initialPreviewFileType = 'image';
		options.initialPreviewConfig = [];
		options.fileActionSettings = {
			showDrag: false,
			showRemove: true,
			removeClass: 'btn btn-outline-danger btn-sm',
			showZoom: true,
			zoomClass: 'btn btn-outline-secondary btn-sm'
		};
		options.elErrorContainer = '#avatarUploadError';
		options.msgErrorClass = 'alert alert-block alert-danger';
		options.layoutTemplates = {
			main2: '{preview}\n<div class="kv-upload-progress hide"></div>\n{browse}',
			footer: '<div class="file-thumbnail-footer pt-2">\n{actions}\n</div>',
			actions: '<div class="file-actions">\n'
				+ '<div class="file-footer-buttons">\n{delete} {zoom}</div>\n'
				+ '<div class="clearfix"></div>\n'
				+ '</div>'
		};
		
		@if (!empty($authUser->photo_path) && isset($disk) && !empty($authUser->photo_url))
			@php
				$photoUrl = $authUser->photo_url;
				$deleteUrl = url('account/photo/delete');
				
				try {
					$fileSize = $disk->exists($authUser->photo_path) ? (int)$disk->size($authUser->photo_path) : 0;
				} catch (\Throwable $e) {
					$fileSize = 0;
				}
			@endphp
			options.initialPreview[0] = '{{ $photoUrl }}';
			options.initialPreviewConfig[0] = {};
			options.initialPreviewConfig[0].key = {{ (int)$authUser->id }};
			options.initialPreviewConfig[0].caption = '{{ basename($authUser->photo_path) }}';
			options.initialPreviewConfig[0].size = {{ $fileSize }};
			options.initialPreviewConfig[0].url = '{{ $deleteUrl }}';
			options.initialPreviewConfig[0].extra = options.uploadExtraData;
		@endif
		
		onDocumentReady((event) => {
			{{-- fileinput --}}
			let photoFieldEl = $('#photoField');
			photoFieldEl.fileinput(options);
			
			/* Auto-upload added file */
			photoFieldEl.on('filebatchselected', function (event, files) {
				$(this).fileinput('upload');
			});
			
			/* Show the upload status message */
			photoFieldEl.on('filebatchpreupload', function (event, data) {
				$('#avatarUploadSuccess').html('<ul></ul>').hide();
			});
			
			/* Show the success upload message */
			photoFieldEl.on('filebatchuploadsuccess', function (event, data) {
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
				let avatarUploadSuccessEl = $('#avatarUploadSuccess');
				avatarUploadSuccessEl.find('ul').append(out);
				avatarUploadSuccessEl.fadeIn('slow');
				
				$('#userImg').attr({'src': $('.photo-field .kv-file-content .file-preview-image').attr('src')});
			});
			
			/* Delete picture */
			photoFieldEl.on('filepredelete', function (event, key, jqXHR, data) {
				let abort = true;
				if (confirm("{{ t('Are you sure you want to delete this picture') }}")) {
					abort = false;
				}
				
				return abort;
			});
			
			photoFieldEl.on('filedeleted', function (event, key, jqXHR, data) {
				$('#userImg').attr({'src': defaultAvatarUrl});
				
				let out = "{{ t('Your photo or avatar has been deleted') }}";
				let avatarUploadSuccessEl = $('#avatarUploadSuccess');
				avatarUploadSuccessEl.html('<ul><li></li></ul>').hide();
				avatarUploadSuccessEl.find('ul li').append(out);
				avatarUploadSuccessEl.fadeIn('slow');
			});
		});

		(function() {
			const $form = $('#passwordUpdateForm');
			const $btn = $('#passwordSubmitBtn');
			const $spinner = $btn.find('.spinner-border');
			const $submitText = $btn.find('.submit-text');
			const generalError = $('#passwordGeneralError');
			const successAlert = $('#passwordSuccess');

			// Toggle show/hide password
			$(document).on('click', '.toggle-visibility', function(){
				const input = $(this).closest('.input-group').find('input');
				input.attr('type', input.attr('type') === 'password' ? 'text' : 'password');
				$(this).text($(this).text() === 'Show' ? 'Hide' : 'Show');
			});

			// Basic client-side checks
			function strongPassword(pwd) {
				if (!pwd || pwd.length < 8) return false;
				return /[A-Z]/.test(pwd) && /[a-z]/.test(pwd) && /[0-9]/.test(pwd) && /[\W_]/.test(pwd);
			}

			function setFieldError(field, message) {
				const $feedback = $form.find(`.invalid-feedback[data-field="${field}"]`);
				const $input = $form.find(`[name="${field}"]`);
				if (message) {
					$input.addClass('is-invalid');
					$feedback.text(message).show();
				} else {
					$input.removeClass('is-invalid');
					$feedback.text('').hide();
				}
			}

			function clearAllErrors() {
				generalError.addClass('d-none').text('');
				successAlert.addClass('d-none').text('');
				$form.find('.is-invalid').removeClass('is-invalid');
				$form.find('.invalid-feedback').text('').hide();
			}

			function loading(state) {
				if (state) {
					$btn.prop('disabled', true);
					$spinner.removeClass('d-none');
					$submitText.addClass('d-none');
				} else {
					$btn.prop('disabled', false);
					$spinner.addClass('d-none');
					$submitText.removeClass('d-none');
				}
			}

			$form.on('submit', function(e){
				e.preventDefault();
				clearAllErrors();

				const payload = {
					// current_password: $form.find('[name="current_password"]').val().trim(),
					user_id: $form.find('[name="user_id_password"]').val(),
					password: $form.find('[name="password"]').val(),
					password_confirmation: $form.find('[name="password_confirmation"]').val(),
				};

				// Client-side validation
				let hasError = false;

				// if (!payload.current_password) {
				// 	setFieldError('current_password', 'Current password is required.');
				// 	hasError = true;
				// }

				if (!payload.password) {
					setFieldError('password', 'New password is required.');
					hasError = true;
				}
				// else if (!strongPassword(payload.password)) {
				// 	setFieldError('password', 'Use at least 8 chars with upper, lower, number and symbol.');
				// 	hasError = true;
				// }

				if (!payload.password_confirmation) {
					setFieldError('password_confirmation', 'Please confirm your new password.');
					hasError = true;
				} else if (payload.password !== payload.password_confirmation) {
					setFieldError('password_confirmation', 'Password confirmation does not match.');
					hasError = true;
				}

				if (hasError) return;

				loading(true);

				$.ajax({
					url: "{{ route('user_password') }}",
					method: "POST",
					data: payload,
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
						'Accept': 'application/json'
					},
					success: function(res){
						successAlert.removeClass('d-none').text(res.message || 'Password updated.');
						// Optional: close after a moment
						setTimeout(function(){
							const modalEl = document.getElementById('updatePasswordModal');
							const modal = bootstrap.Modal.getInstance(modalEl);
							modal.hide();
							$form.trigger('reset');
							clearAllErrors();
						}, 800);
					},
					error: function(xhr){
						// Laravel validation errors (422)
						if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
							const errs = xhr.responseJSON.errors;
							Object.keys(errs).forEach(function(field){
								setFieldError(field, errs[field][0]);
							});
						} else if (xhr.status === 403 || xhr.status === 401) {
							generalError.removeClass('d-none').text('You are not authorized. Please login again.');
						} else {
							const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong.';
							generalError.removeClass('d-none').text(msg);
						}
					},
					complete: function(){
						loading(false);
					}
				});
			});
		})();

		// simple Bootstrap toast helper
		function showToast(message) {
			const $wrap = $('#toastContainer');
			const id = 't' + Date.now();
			const html = `
      <div id="${id}" class="toast align-items-center text-bg-dark border-0" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="1500">
        <div class="d-flex">
          <div class="toast-body">${message}</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>`;
			$wrap.append(html);
			const el = document.getElementById(id);
			const t = new bootstrap.Toast(el);
			el.addEventListener('hidden.bs.toast', () => el.remove());
			t.show();
		}

		async function copyTextToClipboard(text) {
			try {
				if (navigator.clipboard && window.isSecureContext) {
					await navigator.clipboard.writeText(text);
					return true;
				}
				// Fallback for non-HTTPS or older browsers
				const ta = document.createElement('textarea');
				ta.value = text;
				ta.style.position = 'fixed';
				ta.style.top = '-1000px';
				document.body.appendChild(ta);
				ta.focus();
				ta.select();
				const ok = document.execCommand('copy');
				document.body.removeChild(ta);
				return ok;
			} catch (e) {
				return false;
			}
		}

		// Delegate click for any .copy-password button
		$(document).on('click', '.copy-password', async function () {
			const selector = $(this).data('copy');              // e.g., "#password"
			const $input = $(selector);
			const val = $input.val() || '';

			if (!val.length) {
				showToast('Nothing to copy.');
				return;
			}

			const ok = await copyTextToClipboard(val);
			showToast(ok ? 'Copied!' : 'Copy failed.');
		});
	</script>

@endsection
