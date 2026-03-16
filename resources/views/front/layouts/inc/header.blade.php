@php
$countries ??= collect();

// Search parameters
$queryString = request()->getQueryString();
$queryString = !empty($queryString) ? '?' . $queryString : '';

$showCountryFlagNextLogo = (config('settings.localization.show_country_flag') == 'in_next_logo');

// Check if the Multi-Countries selection is enabled
$multiCountryIsEnabled = false;
$multiCountryLabel = '';
if ($showCountryFlagNextLogo) {
if (!empty(config('country.code'))) {
if ($countries->count() > 1) {
$multiCountryIsEnabled = true;
$multiCountryLabel = 'title="' . t('select_country') . '"';
}
}
}

// Country
$countryName = config('country.name');
$countryFlag24Url = config('country.flag24_url');
$countryFlag32Url = config('country.flag32_url');

// Logo
$logoFactoryUrl = config('larapen.media.logo-factory');
$logoDarkUrl = config('settings.app.logo_dark_url', $logoFactoryUrl);
$logoLightUrl = config('settings.app.logo_light_url', $logoFactoryUrl);
$logoAlt = strtolower(config('settings.app.name'));
$logoWidth = (int) config('settings.upload.img_resize_logo_width', 454);
$logoHeight = (int) config('settings.upload.img_resize_logo_height', 80);

// Logo Label
$logoLabel = '';
if ($multiCountryIsEnabled) {
$logoLabel = config('settings.app.name') . (!empty($countryName) ? ' ' . $countryName : '');
}

// User Menu
$authUser = auth()->check() ? auth()->user() : null;
$userMenu ??= collect();

// Menu Items List
$menus = [
['label' => 'Cars', 'url' => urlGen()->searchWithoutQuery()],
['label' => 'Buy', 'url' => urlGen()->searchWithoutQuery()],
['label' => 'News', 'url' => urlGen()->searchWithoutQuery()],
];

@endphp
<div class="{{ request()->path() == '/' ? 'header header-block header-block-desktop' : 'header header-block header-block-others take-it-to-top' }}">

	<nav class="navbar fixed-top navbar-site navbar-light bg-light navbar-expand-md navbar-parallel" role="navigation">
		<div class="container">

			<div class="navbar-identity p-sm-0">
				{{-- Logo --}}
				<a href="{{ url('/') }}" class="navbar-brand logo logo-title hide-on-mobile">
					<img src="{{ $logoDarkUrl }}" alt="{{ $logoAlt }}" class="main-logo light-logo"
						data-bs-placement="bottom" data-bs-toggle="tooltip" title="{!! $logoLabel !!}"
						style="max-width: {{ $logoWidth }}px; max-height: {{ $logoHeight }}px; width:auto;" />
					<img src="{{ $logoLightUrl }}" alt="{{ $logoAlt }}" class="main-logo dark-logo"
						data-bs-placement="bottom" data-bs-toggle="tooltip" title="{!! $logoLabel !!}"
						style="max-width: {{ $logoWidth }}px; max-height: {{ $logoHeight }}px; width:auto;" />
				</a>
				{{-- Toggle Nav (Mobile) --}}
				<button class="hide-on-mobile navbar-toggler -toggler float-end" type="button" data-bs-toggle="collapse"
					data-bs-target="#navbarsDefault" aria-controls="navbarsDefault" aria-expanded="false"
					aria-label="Toggle navigation">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="30" height="30"
						focusable="false">
						<title>{{ t('Menu') }}</title>
						<path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-miterlimit="10"
							d="M4 7h22M4 15h22M4 23h22"></path>
					</svg>
				</button>
				{{-- Country Flag (Mobile) --}}
				@if ($showCountryFlagNextLogo)
				@if ($multiCountryIsEnabled)
				@if (!empty($countryFlag24Url))
				<button class="flag-menu country-flag d-md-none d-sm-block d-none btn btn-default float-end"
					href="#selectCountry" data-bs-toggle="modal">
					<img src="{{ $countryFlag24Url }}" alt="{{ $countryName }}" style="float: left;">
					<span class="caret d-none"></span>
				</button>
				@endif
				@endif
				@endif
			</div>


			<div class="navbar-collapse collapse" id="navbarsDefault">
				<ul class="nav navbar-nav me-md-auto navbar-left">
					{{-- Country Flag --}}
					@if ($showCountryFlagNextLogo)
					@if (!empty($countryFlag32Url))
					<li class="flag-menu country-flag d-md-block d-sm-none d-none nav-item" data-bs-toggle="tooltip"
						data-bs-placement="{{ (config('lang.direction') == 'rtl') ? 'bottom' : 'right' }}" {!! $multiCountryLabel !!}>
						@if ($multiCountryIsEnabled)
						<a class="nav-link p-0" data-bs-toggle="modal" data-bs-target="#selectCountry">
							<img class="flag-icon mt-1" src="{{ $countryFlag32Url }}" alt="{{ $countryName }}">
							<span class="caret d-lg-block d-md-none d-sm-none d-none float-end mt-3 mx-1"></span>
						</a>
						@else
						<a class="p-0" style="cursor: default;">
							<img class="flag-icon" src="{{ $countryFlag32Url }}" alt="{{ $countryName }}">
						</a>
						@endif
					</li>
					@endif
					@endif
				</ul>

				<ul class="nav navbar-nav ms-auto navbar-right">
					@foreach ($menus as $menu)
					<li class="nav-item d-lg-block d-md-none d-sm-block d-block dropdown no-arrow open-on-hover">
						<a href="{{ ($menu['label'] == 'Used Cars' || $menu['label'] == 'Cars') ? '#' : ($menu['label'] == 'News' ? (request()->is('/') ? '#blogs' : url('/#blogs')) : $menu['url'])  }}"
							class="nav-link fw-normal font-size-16">
							{{ $menu['label'] }}
							<!-- @if ($menu['label'] == 'Used Cars' || $menu['label'] == 'New Cars')
									<i class="bi bi-chevron-down"></i>
									@endif -->
						</a>

						@if ($menu['label'] == 'Used Cars')
						<ul id="userMenuDropdown" class="dropdown-menu user-menu shadow-sm to-left">
							<div class="d-flex flex-col small-screen">
								<ul class="car-dropdown-list" style="padding-inline: 1rem; width:230px">
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Find Used Cars for Sale</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Find Used Cars for Sale</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Sell Your Car</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Used Car Dealers</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<a href="/car-finance">
										<li
											class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">

											<div class="list-item-head">Price Calculator</div>
											<div class="list-item-des">Calculate the market price of cars</div>

										</li>
									</a>
								</ul>
								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style="padding-inline: 1rem; width:230px">
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">WiseWheels Certified Cars</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">WiseWheels Car Inspection</div>
										<div class="list-item-des">Coming Soon</div>
									</li>

									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										@if (!doesGuestHaveAbilityToCreateListings())
											<a class="list-item-head" href="{!! urlGen()->loginModal() !!}" style="padding: 0; color: black; font-weight: 500; font-size: 14px;">
												Auction Sheet Verification
											</a>
										@else
											<a href="{{ url('auctionsheet') }}" style="padding: 0 !important;">
												<div class="list-item-head">Auction Sheet Verification</div>
											</a>										
										@endif
									</li>
								</ul>
								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style="width:150px">
									<p style="margin: 0;font-size: 14px;font-weight: 500; padding-left:1rem;">Popular
										Cities</p>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Lahore</div>

									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Karachi</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Islamabad </div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Peshawar</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Faislabad</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Multan</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Gujranwala</div>
									</li>
								</ul>
								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style=" width:150px">
									<p style="margin: 0;font-size: 14px;font-weight: 500;padding-left: 1rem;">Popular
										Modals</p>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Honda Civic</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Suzuki Alto</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Suzuki Cultus</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Honda City</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Toyota Corolla</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Toyota Yaris</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Changan Alsvin</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Suzuki Wagon R</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">KIA Sportage</div>
									</li>
								</ul>
							</div>
						</ul>
						@endif
						@if ($menu['label'] == 'Cars')
						<ul id="userMenuDropdown" class="dropdown-menu user-menu shadow-sm to-left ">
							<div class="d-flex flex-col small-screen">
								<ul class="car-dropdown-list" style="padding-inline: 1rem; width:230px">
									<a href="/search">
										<li
											class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
											<div class="list-item-head">Find New Cars</div>
											<div class="list-item-des">explore</div>
										</li>
									</a>

									<a href="/search">
										<li
											class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
											<div class="list-item-head">Find Used Cars</div>
											<div class="list-item-des">explore</div>
										</li>
									</a>
									<a href="/car-finance">
										<li
											class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
											<div class="list-item-head">Car Finance Calculator</div>
										</li>
									</a>
									<a href="/car-inspection">
										<li
												class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
											<div class="list-item-head">Car Inspection</div>
										</li>
									</a>
{{--									<a href="/car-mela-event">--}}
{{--										<li--}}
{{--												class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">--}}
{{--											<div class="list-item-head">Car Mela</div>--}}
{{--										</li>--}}
{{--									</a>--}}
{{--									<li--}}
{{--										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">--}}
{{--										@if (!doesGuestHaveAbilityToCreateListings())--}}
{{--										<a class="list-item-head" href="{!! urlGen()->loginModal() !!}" style="padding: 0; color: black; font-weight: 500; font-size: 14px;">--}}
{{--											Car Inspection--}}
{{--										</a>--}}
{{--										@else--}}
{{--										<div class="list-item-head" id="book-now" data-bs-toggle="modal" data-bs-target="#exampleModal">--}}
{{--											Car Inspection--}}
{{--										</div>--}}
{{--										@endif--}}
{{--										<!-- <div class="list-item-des">Coming Soon</div> -->--}}
{{--									</li>--}}
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Car Comparison</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										@if (!doesGuestHaveAbilityToCreateListings())
											<a class="list-item-head" href="{!! urlGen()->loginModal() !!}" style="padding: 0; color: black; font-weight: 500; font-size: 14px;">
												Auction Sheet Verification
											</a>
										@else
											<a href="{{ url('auctionsheet') }}" style="padding: 0 !important;">
												<div class="list-item-head">Auction Sheet Verification</div>
											</a>										
										@endif
									</li>
								</ul>
								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style="width:200px">
									<p style="margin: 0;font-size: 14px;font-weight: 500; padding-left:1rem">Popular Brands</p>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Suzuki Cars') }}" style="padding: 0;">
											<div class="list-item-des">Suzuki Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Toyota Cars') }}" style="padding: 0;">
											<div class="list-item-des">Toyota Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Honda Cars') }}" style="padding: 0;">
											<div class="list-item-des">Honda Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Kia Cars') }}" style="padding: 0;">
											<div class="list-item-des">Kia Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Hyundai Cars') }}" style="padding: 0;">
											<div class="list-item-des">Hyundai Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('BMW Cars') }}" style="padding: 0;">
											<div class="list-item-des">BMW Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Audi Cars') }}" style="padding: 0;">
											<div class="list-item-des">Audi Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('MG Cars') }}" style="padding: 0;">
											<div class="list-item-des">MG Cars</div>
										</a>
									</li>
								</ul>

								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style=" width:250px">
									<p style="margin: 0;font-size: 14px;font-weight: 500;padding-left: 1rem;">Popular New Cars</p>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Honda Civic') }}" style="padding: 0;">
											<div class="list-item-des">Honda Civic</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Suzuki Alto') }}" style="padding: 0;">
											<div class="list-item-des">Suzuki Alto</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Suzuki Cultus') }}" style="padding: 0;">
											<div class="list-item-des">Suzuki Cultus</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Honda City') }}" style="padding: 0;">
											<div class="list-item-des">Honda City</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Toyota Corolla') }}" style="padding: 0;">
											<div class="list-item-des">Toyota Corolla</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Toyota Yaris') }}" style="padding: 0;">
											<div class="list-item-des">Toyota Yaris</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Changan Alsvin') }}" style="padding: 0;">
											<div class="list-item-des">Changan Alsvin</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Suzuki Wagon R') }}" style="padding: 0;">
											<div class="list-item-des">Suzuki Wagon R</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('KIA Sportage') }}" style="padding: 0;">
											<div class="list-item-des">KIA Sportage</div>
										</a>
									</li>
								</ul>

							</div>
						</ul>
						@endif
					</li>
					@endforeach

					@if (config('settings.listings_list.display_browse_listings_link'))
					<li class="nav-item d-lg-block d-md-none d-sm-block d-block">
						@php
						$currDisplay = config('settings.listings_list.display_mode');
						$browseListingsIconClass = 'bi bi-grid-fill';
						if ($currDisplay == 'make-list') {
						$browseListingsIconClass = 'fa-solid fa-list';
						}
						if ($currDisplay == 'make-compact') {
						$browseListingsIconClass = 'fa-solid fa-bars';
						}
						@endphp
						<a href="{{ urlGen()->searchWithoutQuery() }}" class="nav-link">
							<i class="{{ $browseListingsIconClass }}"></i> {{ t('Browse Listings') }}
						</a>
					</li>
					@endif
					@if (empty($authUser))
					<li class="nav-item dropdown no-arrow open-on-hover d-md-block d-sm-none d-none">
						<a href="#" class="dropdown-toggle nav-link fw-normal font-size-16" data-bs-toggle="dropdown">
							<!-- <i class="fa-solid fa-user"></i> -->
							<span>{{ t('log_in') }}</span>
							<i class="bi bi-chevron-down"></i>
						</a>
						<ul id="authDropdownMenu" class="dropdown-menu user-menu shadow-sm">
							<li class="dropdown-item">
								<a href="{!! urlGen()->loginModal() !!}" class="nav-link">
									<i class="fa-solid fa-user"></i>
									{{ t('log_in') }}</a>
							</li>
							<li class="dropdown-item">
								<a href="{{ urlGen()->register() }}" class="nav-link">
									<i class="fa-regular fa-user"></i>
									{{ t('sign_up') }}</a>
							</li>
						</ul>
					</li>

					<li class="nav-item d-md-none d-sm-block d-block">
						<a href="{!! urlGen()->loginModal() !!}" class="nav-link"><i class="fa-solid fa-user"></i>
							{{ t('log_in') }}</a>
					</li>
					<li class="nav-item d-md-none d-sm-block d-block">
						<a href="{{ urlGen()->register() }}" class="nav-link"><i class="fa-regular fa-user"></i>
							{{ t('sign_up') }}</a>
					</li>
					@else
					<li class="nav-item dropdown no-arrow open-on-hover">
						<a href="#" class="dropdown-toggle nav-link fw-normal font-size-16" data-bs-toggle="dropdown">
							<i class="fa-solid fa-circle-user"></i>
							<span>{{ $authUser->name }}</span>
							<span
								class="badge badge-pill badge-important count-threads-with-new-messages d-lg-inline-block d-md-none">0</span>
							<i class="bi bi-chevron-down"></i>
						</a>
						<ul id="userMenuDropdown" class="dropdown-menu user-menu shadow-sm">
							@if ($userMenu->count() > 0)
							@php
							$menuGroup = '';
							$dividerNeeded = false;
							@endphp
							@foreach($userMenu as $key => $value)
							@continue(!$value['inDropdown'])
							@php
							if ($menuGroup != $value['group']) {
							$menuGroup = $value['group'];
							if (!empty($menuGroup) && !$loop->first) {
							$dividerNeeded = true;
							}
							} else {
							$dividerNeeded = false;
							}
							@endphp
							@if ($dividerNeeded)
							<li class="dropdown-divider"></li>
							@endif
							<li
								class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
								<a href="{{ $value['url'] }}">
									<i class="{{ $value['icon'] }}"></i> {{ $value['name'] }}
									@if (!empty($value['countVar']) && !empty($value['countCustomClass']))
									<span
										class="badge badge-pill badge-important{{ $value['countCustomClass'] }}">0</span>
									@endif
								</a>
							</li>
							@endforeach
							@endif
						</ul>
					</li>
					@endif

					@if (config('plugins.currencyexchange.installed'))
					@include('currencyexchange::select-currency')
					@endif

					@if (config('settings.listing_form.pricing_page_enabled') == '2')
					<li class="nav-item pricing">
						<a href="{{ urlGen()->pricing() }}" class="nav-link">
							<i class="fa-solid fa-tags"></i> {{ t('pricing_label') }}
						</a>
					</li>
					@endif

					@php
					[$createListingLinkUrl, $createListingLinkAttr] = getCreateListingLinkInfo();
					@endphp
					<li class="nav-item postadd">
						<a class="btn btn-block btn-border btn-listing" href="{{ $createListingLinkUrl }}" {!! $createListingLinkAttr !!}>
							<!-- <i class="fa-regular fa-pen-to-square"></i>  -->
							<!-- {{ t('Post Your Ad') }} -->
							{{ ('Post Your Ad') }}
						</a>
					</li>

					@include('front.layouts.inc.menu.languages')

				</ul>
			</div>


		</div>
	</nav>
	<!-- <div class="sticky-logo">
	<img src="{{ asset('images/icon/apcra-logo.svg') }}" class="card-img img-fluid rounded"
                        alt="apcra">
</div> -->

	<nav
		class="{{ request()->path() == '/' ? 'navbar bg-white shadow-lg d-flex justify-content-around py-3 flex hide-on-desktop mobile-top-menu-box' : 'navbar bg-white shadow-lg d-flex justify-content-around py-3 flex hide-on-desktop mobile-top-menu-box mobile-top-menu-box-others' }} ">
		<!-- <div  class="{{ request()->path() == '/' ? 'container' : 'show-on-desktop hide-on-mobile' }}"> -->
		<div class="{{ request()->path() == '/' ? 'container' : 'container' }}">

			<div class="navbar-identity p-sm-0">
				{{-- Logo --}}
				<a href="{{ url('/') }}" class="navbar-brand logo logo-title hide-on-mobile">
					<img src="{{ $logoDarkUrl }}" alt="{{ $logoAlt }}" class="main-logo light-logo"
						data-bs-placement="bottom" data-bs-toggle="tooltip" title="{!! $logoLabel !!}"
						style="max-width: {{ $logoWidth }}px; max-height: {{ $logoHeight }}px; width:auto;" />
					<img src="{{ $logoLightUrl }}" alt="{{ $logoAlt }}" class="main-logo dark-logo"
						data-bs-placement="bottom" data-bs-toggle="tooltip" title="{!! $logoLabel !!}"
						style="max-width: {{ $logoWidth }}px; max-height: {{ $logoHeight }}px; width:auto;" />
				</a>
				{{-- Toggle Nav (Mobile) --}}
				<button class="hide-on-mobile navbar-toggler -toggler float-end" type="button" data-bs-toggle="collapse"
					data-bs-target="#navbarsDefault" aria-controls="navbarsDefault" aria-expanded="false"
					aria-label="Toggle navigation">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="30" height="30"
						focusable="false">
						<title>{{ t('Menu') }}</title>
						<path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-miterlimit="10"
							d="M4 7h22M4 15h22M4 23h22"></path>
					</svg>
				</button>
				{{-- Country Flag (Mobile) --}}
				@if ($showCountryFlagNextLogo)
				@if ($multiCountryIsEnabled)
				@if (!empty($countryFlag24Url))
				<button class="flag-menu country-flag d-md-none d-sm-block d-none btn btn-default float-end"
					href="#selectCountry" data-bs-toggle="modal">
					<img src="{{ $countryFlag24Url }}" alt="{{ $countryName }}" style="float: left;">
					<span class="caret d-none"></span>
				</button>
				@endif
				@endif
				@endif
			</div>


			<div class="navbar-collapse collapse" id="navbarsDefault" style="margin-top:30px">
				<ul class="nav navbar-nav me-md-auto navbar-left">
					{{-- Country Flag --}}
					@if ($showCountryFlagNextLogo)
					@if (!empty($countryFlag32Url))
					<li class="flag-menu country-flag d-md-block d-sm-none d-none nav-item" data-bs-toggle="tooltip"
						data-bs-placement="{{ (config('lang.direction') == 'rtl') ? 'bottom' : 'right' }}" {!! $multiCountryLabel !!}>
						@if ($multiCountryIsEnabled)
						<a class="nav-link p-0" data-bs-toggle="modal" data-bs-target="#selectCountry">
							<img class="flag-icon mt-1" src="{{ $countryFlag32Url }}" alt="{{ $countryName }}">
							<span class="caret d-lg-block d-md-none d-sm-none d-none float-end mt-3 mx-1"></span>
						</a>
						@else
						<a class="p-0" style="cursor: default;">
							<img class="flag-icon" src="{{ $countryFlag32Url }}" alt="{{ $countryName }}">
						</a>
						@endif
					</li>
					@endif
					@endif
				</ul>

				<ul class="nav navbar-nav ms-auto navbar-right">
					@foreach ($menus as $menu)
					<li class="nav-item d-lg-block d-md-none d-sm-block d-block dropdown no-arrow open-on-hover">
						<a href="{{ ($menu['label'] == 'Used Cars' || $menu['label'] == 'Cars') ? '#' : $menu['url'] }}"
							class="nav-link fw-normal font-size-16">
							{{ $menu['label'] }}
							<!-- @if ($menu['label'] == 'Used Cars' || $menu['label'] == 'New Cars')
						<i class="bi bi-chevron-down"></i>
						@endif -->
						</a>

						@if ($menu['label'] == 'Used Cars')
						<ul id="userMenuDropdown" class="dropdown-menu user-menu shadow-sm to-left">
							<div class="d-flex flex-col small-screen">
								<ul class="car-dropdown-list" style="padding-inline: 1rem; width:230px">
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Find Used Cars for Sale</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Find Used Cars for Sale</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Sell Your Car</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Used Car Dealers</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<a href="/car-finance">
										<li
											class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">

											<div class="list-item-head">Price Calculator</div>
											<div class="list-item-des">Calculate the market price of cars</div>

										</li>
									</a>
								</ul>
								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style="padding-inline: 1rem; width:230px">
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">WiseWheels Certified Cars</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">WiseWheels Car Inspection</div>
										<div class="list-item-des">Coming Soon</div>
									</li>

									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										@if (!doesGuestHaveAbilityToCreateListings())
											<a class="list-item-head" href="{!! urlGen()->loginModal() !!}" style="padding: 0; color: black; font-weight: 500; font-size: 14px;">
												Auction Sheet Verification
											</a>
										@else
											<a href="{{ url('auctionsheet') }}" style="padding: 0 !important;">
												<div class="list-item-head">Auction Sheet Verification</div>
											</a>										
										@endif
									</li>
								</ul>
								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style="width:150px">
									<p style="margin: 0;font-size: 14px;font-weight: 500; padding-left:1rem;">Popular
										Cities</p>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Lahore</div>

									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Karachi</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Islamabad </div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Peshawar</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Faislabad</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Multan</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Gujranwala</div>
									</li>
								</ul>
								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style=" width:150px">
									<p style="margin: 0;font-size: 14px;font-weight: 500;padding-left: 1rem;">Popular
										Modals</p>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Honda Civic</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Suzuki Alto</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Suzuki Cultus</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Honda City</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Toyota Corolla</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Toyota Yaris</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Changan Alsvin</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">Suzuki Wagon R</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-des">KIA Sportage</div>
									</li>
								</ul>
							</div>
						</ul>
						@endif
						@if ($menu['label'] == 'Cars')
						<ul id="userMenuDropdown" class="dropdown-menu user-menu shadow-sm to-left " style="height: 320px;
    overflow: auto;">
							<div class="d-flex flex-col small-screen">
								<ul class="car-dropdown-list" style="padding-inline: 1rem; width:230px">
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Find New Cars</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Car Comparisons</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Reviews</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">Prices</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">On Road Price</div>
										<div class="list-item-des">Coming Soon</div>
									</li>
									<li
										class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<div class="list-item-head">New Car Dealers</div>
										<div class="list-item-des">Coming Soon</div>
									</li>

									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										@if (!doesGuestHaveAbilityToCreateListings())
											<a class="list-item-head" href="{!! urlGen()->loginModal() !!}" style="padding: 0; color: black; font-weight: 500; font-size: 14px;">
												Auction Sheet Verification
											</a>
										@else
											<a href="{{ url('auctionsheet') }}" style="padding: 0 !important;">
												<div class="list-item-head">Auction Sheet Verification</div>
											</a>										
										@endif
									</li>

									<a href="/car-finance">
										<li
												class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
											<div class="list-item-head">Car Finance Calculator</div>
										</li>
									</a>

									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										{{-- @if (!doesGuestHaveAbilityToCreateListings())
										<a class="list-item-head" href="{!! urlGen()->loginModal() !!}" style="padding: 0; color: black; font-weight: 500; font-size: 14px;">
											Car Inspection
										</a>
										@else
										<div class="list-item-head" id="book-now" data-bs-toggle="modal" data-bs-target="#exampleModal">
											Car Inspection
										</div>
										@endif --}}
										<a href="/car-inspection">
											<div class="list-item-head">Car Inspection</div>
										</a>
										<!-- <div class="list-item-des">Coming Soon</div> -->
									</li>
{{--									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">--}}

{{--										<a href="/car-mela-event">--}}
{{--											<div class="list-item-head">Car Mela</div>--}}
{{--										</a>--}}

{{--									</li>--}}

								</ul>
								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style="width:200px">
									<p style="margin: 0;font-size: 14px;font-weight: 500; padding-left:1rem">Popular Brands</p>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Suzuki Cars') }}" style="padding: 0;">
											<div class="list-item-des">Suzuki Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Toyota Cars') }}" style="padding: 0;">
											<div class="list-item-des">Toyota Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Honda Cars') }}" style="padding: 0;">
											<div class="list-item-des">Honda Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Kia Cars') }}" style="padding: 0;">
											<div class="list-item-des">Kia Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Hyundai Cars') }}" style="padding: 0;">
											<div class="list-item-des">Hyundai Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('BMW Cars') }}" style="padding: 0;">
											<div class="list-item-des">BMW Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('Audi Cars') }}" style="padding: 0;">
											<div class="list-item-des">Audi Cars</div>
										</a>
									</li>
									<li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
										<a href="{{ url('/search') }}?q={{ urlencode('MG Cars') }}" style="padding: 0;">
											<div class="list-item-des">MG Cars</div>
										</a>
									</li>
								</ul>

								<div class="custom-divider"></div>
								<ul class="car-dropdown-list" style="width:250px">
    <p style="margin: 0;font-size: 14px;font-weight: 500;padding-left: 1rem;">Popular New Cars</p>
    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('Honda Civic') }}" style="padding: 0;">
            <div class="list-item-des">Honda Civic</div>
        </a>
    </li>
    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('Suzuki Alto') }}" style="padding: 0;">
            <div class="list-item-des">Suzuki Alto</div>
        </a>
    </li>
    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('Suzuki Cultus') }}" style="padding: 0;">
            <div class="list-item-des">Suzuki Cultus</div>
        </a>
    </li>
    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('Honda City') }}" style="padding: 0;">
            <div class="list-item-des">Honda City</div>
        </a>
    </li>
    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('Toyota Corolla') }}" style="padding: 0;">
            <div class="list-item-des">Toyota Corolla</div>
        </a>
    </li>
    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('Toyota Yaris') }}" style="padding: 0;">
            <div class="list-item-des">Toyota Yaris</div>
        </a>
    </li>
    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('Changan Alsvin') }}" style="padding: 0;">
            <div class="list-item-des">Changan Alsvin</div>
        </a>
    </li>

    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('Suzuki Wagon R') }}" style="padding: 0;">
            <div class="list-item-des">Suzuki Wagon R</div>
        </a>
    </li>
    <li class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
        <a href="{{ url('/search') }}?q={{ urlencode('KIA Sportage') }}" style="padding: 0;">
            <div class="list-item-des">KIA Sportage</div>
        </a>
    </li>
</ul>

							</div>
						</ul>
						@endif
					</li>
					@endforeach

					@if (config('settings.listings_list.display_browse_listings_link'))
					<li class="nav-item d-lg-block d-md-none d-sm-block d-block">
						@php
						$currDisplay = config('settings.listings_list.display_mode');
						$browseListingsIconClass = 'bi bi-grid-fill';
						if ($currDisplay == 'make-list') {
						$browseListingsIconClass = 'fa-solid fa-list';
						}
						if ($currDisplay == 'make-compact') {
						$browseListingsIconClass = 'fa-solid fa-bars';
						}
						@endphp
						<a href="{{ urlGen()->searchWithoutQuery() }}" class="nav-link">
							<i class="{{ $browseListingsIconClass }}"></i> {{ t('Browse Listings') }}
						</a>
					</li>
					@endif
					@if (empty($authUser))
					<li class="nav-item dropdown no-arrow open-on-hover d-md-block d-sm-none d-none">
						<a href="#" class="dropdown-toggle nav-link fw-normal font-size-16" data-bs-toggle="dropdown">
							<!-- <i class="fa-solid fa-user"></i> -->
							<span>{{ t('log_in') }}</span>
							<i class="bi bi-chevron-down"></i>
						</a>
						<ul id="authDropdownMenu" class="dropdown-menu user-menu shadow-sm">
							<li class="dropdown-item">
								<a href="{!! urlGen()->loginModal() !!}" class="nav-link">
									<i class="fa-solid fa-user"></i>
									{{ t('log_in') }}</a>
							</li>
							<li class="dropdown-item">
								<a href="{{ urlGen()->register() }}" class="nav-link">
									<i class="fa-regular fa-user"></i>
									{{ t('sign_up') }}</a>
							</li>
						</ul>
					</li>

					<li class="nav-item d-md-none d-sm-block d-block">
						<a href="{!! urlGen()->loginModal() !!}" class="nav-link"><i class="fa-solid fa-user"></i>
							{{ t('log_in') }}</a>
					</li>
					<li class="nav-item d-md-none d-sm-block d-block">
						<a href="{{ urlGen()->register() }}" class="nav-link"><i class="fa-regular fa-user"></i>
							{{ t('sign_up') }}</a>
					</li>
					@else
					<li class="nav-item dropdown no-arrow open-on-hover">
						<a href="#" class="dropdown-toggle nav-link fw-normal font-size-16" data-bs-toggle="dropdown">
							<i class="fa-solid fa-circle-user"></i>
							<span>{{ $authUser->name }}</span>
							<span
								class="badge badge-pill badge-important count-threads-with-new-messages d-lg-inline-block d-md-none">0</span>
							<i class="bi bi-chevron-down"></i>
						</a>
						<ul id="userMenuDropdown" class="dropdown-menu user-menu shadow-sm">
							@if ($userMenu->count() > 0)
							@php
							$menuGroup = '';
							$dividerNeeded = false;
							@endphp
							@foreach($userMenu as $key => $value)
							@continue(!$value['inDropdown'])
							@php
							if ($menuGroup != $value['group']) {
							$menuGroup = $value['group'];
							if (!empty($menuGroup) && !$loop->first) {
							$dividerNeeded = true;
							}
							} else {
							$dividerNeeded = false;
							}
							@endphp
							@if ($dividerNeeded)
							<li class="dropdown-divider"></li>
							@endif
							<li
								class="dropdown-item{{ (isset($value['isActive']) && $value['isActive']) ? ' active' : '' }}">
								<a href="{{ $value['url'] }}">
									<i class="{{ $value['icon'] }}"></i> {{ $value['name'] }}
									@if (!empty($value['countVar']) && !empty($value['countCustomClass']))
									<span
										class="badge badge-pill badge-important{{ $value['countCustomClass'] }}">0</span>
									@endif
								</a>
							</li>
							@endforeach
							@endif
						</ul>
					</li>
					@endif

					@if (config('plugins.currencyexchange.installed'))
					@include('currencyexchange::select-currency')
					@endif

					@if (config('settings.listing_form.pricing_page_enabled') == '2')
					<li class="nav-item pricing">
						<a href="{{ urlGen()->pricing() }}" class="nav-link">
							<i class="fa-solid fa-tags"></i> {{ t('pricing_label') }}
						</a>
					</li>
					@endif

					@php
					[$createListingLinkUrl, $createListingLinkAttr] = getCreateListingLinkInfo();
					@endphp
					<li class="nav-item postadd">
						<a class="btn btn-block btn-border btn-listing" href="{{ $createListingLinkUrl }}" {!! $createListingLinkAttr !!}>
							<!-- <i class="fa-regular fa-pen-to-square"></i>  -->
							<!-- {{ t('Post Your Ad') }} -->
							{{ ('Post Your Ad') }}
						</a>
					</li>

					@include('front.layouts.inc.menu.languages')

				</ul>
			</div>


		</div>
		<div class="navbar fixed-bottom bg-white shadow-lg d-flex justify-content-around py-3 flex hide-on-desktop ">
			<div class="mobile-menu-bar">
				<a href="{{ url('/') }}" class="text-center">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<g clip-path="url(#clip0_628_809)">
							<path
								d="M23.121 9.06887L15.536 1.48287C14.5973 0.546856 13.3257 0.0212402 12 0.0212402C10.6744 0.0212402 9.40277 0.546856 8.46401 1.48287L0.879012 9.06887C0.599438 9.34665 0.377782 9.67717 0.226895 10.0413C0.0760072 10.4053 -0.0011104 10.7958 1.20795e-05 11.1899V21.0069C1.20795e-05 21.8025 0.316083 22.5656 0.878692 23.1282C1.4413 23.6908 2.20436 24.0069 3.00001 24.0069H21C21.7957 24.0069 22.5587 23.6908 23.1213 23.1282C23.6839 22.5656 24 21.8025 24 21.0069V11.1899C24.0011 10.7958 23.924 10.4053 23.7731 10.0413C23.6222 9.67717 23.4006 9.34665 23.121 9.06887ZM15 22.0069H9.00001V18.0729C9.00001 17.2772 9.31608 16.5142 9.87869 15.9515C10.4413 15.3889 11.2044 15.0729 12 15.0729C12.7957 15.0729 13.5587 15.3889 14.1213 15.9515C14.6839 16.5142 15 17.2772 15 18.0729V22.0069ZM22 21.0069C22 21.2721 21.8947 21.5264 21.7071 21.714C21.5196 21.9015 21.2652 22.0069 21 22.0069H17V18.0729C17 16.7468 16.4732 15.475 15.5355 14.5373C14.5979 13.5997 13.3261 13.0729 12 13.0729C10.6739 13.0729 9.40216 13.5997 8.46448 14.5373C7.5268 15.475 7.00001 16.7468 7.00001 18.0729V22.0069H3.00001C2.7348 22.0069 2.48044 21.9015 2.29291 21.714C2.10537 21.5264 2.00001 21.2721 2.00001 21.0069V11.1899C2.00094 10.9248 2.1062 10.6709 2.29301 10.4829L9.87801 2.89987C10.4417 2.3388 11.2047 2.02381 12 2.02381C12.7953 2.02381 13.5583 2.3388 14.122 2.89987L21.707 10.4859C21.8931 10.6731 21.9983 10.9259 22 11.1899V21.0069Z"
								fill="#1BAB6E" />
						</g>
						<defs>
							<clipPath id="clip0_628_809">
								<rect width="24" height="24" fill="white" />
							</clipPath>
						</defs>
					</svg>

				</a>
			</div>
			<div class="mobile-menu-bar">
				<a href="{{ urlGen()->searchWithoutQuery() }}" class="text-center">
					<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path
							d="M13 11.6667V18.3333M13 25C11.4241 25 9.86371 24.6896 8.4078 24.0866C6.95189 23.4835 5.62902 22.5996 4.51472 21.4853C3.40042 20.371 2.5165 19.0481 1.91345 17.5922C1.31039 16.1363 1 14.5759 1 13C1 11.4241 1.31039 9.86371 1.91345 8.4078C2.5165 6.95189 3.40042 5.62902 4.51472 4.51472C5.62902 3.40042 6.95189 2.5165 8.4078 1.91345C9.86371 1.31039 11.4241 1 13 1C16.1826 1 19.2348 2.26428 21.4853 4.51472C23.7357 6.76516 25 9.8174 25 13C25 16.1826 23.7357 19.2348 21.4853 21.4853C19.2348 23.7357 16.1826 25 13 25ZM13.0667 7.66667V7.8H12.9333V7.66667H13.0667Z"
							stroke="#222222" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</a>
			</div>
			<div class="mobile-menu-bar">
				<a href="{{ urlGen()->searchWithoutQuery() }}" class="text-center">
					<svg width="19" height="24" viewBox="0 0 19 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path
							d="M7.02846 15.7398L7.01818 15.7158C6.86369 15.6735 6.7105 15.6267 6.55883 15.5752L6.5474 15.5706C4.96889 15.0306 3.59877 14.0104 2.62881 12.653C1.65886 11.2956 1.13763 9.66891 1.13808 8.00057C1.13757 5.95306 1.92229 3.98332 3.33059 2.49705C4.7389 1.01079 6.66355 0.121195 8.70812 0.0114972C10.7527 -0.0982007 12.7615 0.580354 14.3207 1.9074C15.88 3.23444 16.8709 5.10891 17.0895 7.14472C17.1398 7.6155 16.7513 8.00057 16.2782 8.00057C15.8052 8.00057 15.427 7.61435 15.3641 7.14586C15.2121 6.04008 14.7684 4.99472 14.0786 4.1172C13.3889 3.23969 12.4778 2.56167 11.4392 2.15284C10.4006 1.74402 9.27188 1.61912 8.16902 1.79099C7.06616 1.96287 6.02895 2.42531 5.164 3.13079C4.29905 3.83628 3.63755 4.75936 3.24749 5.80516C2.85743 6.85096 2.75289 7.98177 2.94459 9.08136C3.1363 10.1809 3.61735 11.2097 4.33829 12.0618C5.05924 12.9139 5.99408 13.5586 7.04674 13.9298C7.25879 13.4505 7.62916 13.0586 8.09577 12.8199C8.56237 12.5812 9.09685 12.5101 9.60963 12.6186C10.1224 12.727 10.5823 13.0085 10.9123 13.4157C11.2422 13.8229 11.4222 14.3312 11.422 14.8553C11.422 15.5387 11.1226 16.1511 10.6484 16.5693C10.231 16.9379 9.69348 17.1415 9.13665 17.1418C8.68585 17.1434 8.24475 17.011 7.86938 16.7613C7.494 16.5117 7.2013 16.1561 7.02846 15.7398ZM4.56261 16.5705C3.72044 16.1204 2.94923 15.5487 2.27388 14.8736C1.64787 14.9465 1.07041 15.2467 0.651205 15.7173C0.232002 16.1879 0.000259745 16.7961 0 17.4263V18.0868C0 19.106 0.363363 20.0933 1.0261 20.8691C2.8155 22.9648 5.54187 24 9.13665 24C12.7314 24 15.459 22.9648 17.2518 20.8691C17.9161 20.093 18.2812 19.105 18.2813 18.0833V17.4263C18.2813 16.7448 18.0108 16.0913 17.5291 15.6092C17.0474 15.1271 16.3941 14.856 15.7126 14.8553H13.1359C13.1359 15.4701 12.9988 16.0506 12.7509 16.5693H15.7126C15.9395 16.5699 16.1569 16.6605 16.3171 16.8211C16.4774 16.9818 16.5673 17.1994 16.5673 17.4263V18.0833C16.5675 18.6963 16.3487 19.2892 15.9503 19.755C14.514 21.4325 12.2664 22.2849 9.13665 22.2849C6.00693 22.2849 3.76161 21.4325 2.32987 19.7562C1.93174 19.2906 1.71293 18.6982 1.71284 18.0856V17.4263C1.71284 17.199 1.80313 16.981 1.96384 16.8203C2.12456 16.6596 2.34254 16.5693 2.56983 16.5693L4.56261 16.5705ZM4.56604 8.00057C4.56625 7.2122 4.77038 6.43728 5.15859 5.75112C5.5468 5.06495 6.1059 4.49086 6.78155 4.08464C7.45721 3.67841 8.22645 3.45386 9.01455 3.4328C9.80264 3.41174 10.5828 3.59488 11.2792 3.96444C11.9756 4.33399 12.5645 4.8774 12.9888 5.54185C13.4131 6.2063 13.6584 6.96921 13.7007 7.75644C13.743 8.54368 13.581 9.32847 13.2303 10.0346C12.8797 10.7407 12.3524 11.3441 11.6996 11.7862C10.9805 11.1859 10.0734 10.8571 9.13665 10.8572C9.89428 10.8572 10.6209 10.5562 11.1566 10.0205C11.6923 9.48479 11.9933 8.7582 11.9933 8.00057C11.9933 7.24294 11.6923 6.51635 11.1566 5.98063C10.6209 5.4449 9.89428 5.14394 9.13665 5.14394C8.37903 5.14394 7.65243 5.4449 7.11671 5.98063C6.58099 6.51635 6.28002 7.24294 6.28002 8.00057C6.28002 8.7582 6.58099 9.48479 7.11671 10.0205C7.65243 10.5562 8.37903 10.8572 9.13665 10.8572C8.16083 10.8572 7.26727 11.2069 6.57483 11.7862C5.95538 11.3681 5.4482 10.8042 5.09791 10.1441C4.74762 9.48399 4.56498 8.74788 4.56604 8.00057Z"
							fill="black" />
					</svg>
				</a>
			</div>
			<div class="mobile-menu-bar">
				<button style="border: none; outline: none; box-shadow: none;" class="navbar-toggler float-end"
					type="button" data-bs-toggle="collapse" data-bs-target="#navbarsDefault" aria-controls="navbarsDefault"
					aria-expanded="false" aria-label="Toggle navigation">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="30" height="30" focusable="false">
						<title>{{ t('Menu') }}</title>
						<path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-miterlimit="10"
							d="M4 7h22M4 15h22M4 23h22"></path>
					</svg>
				</button>



			</div>
		</div>
	</nav>

</div>
@include('front.booking-form.index')

<style>
	#chatbase-bubble-button {
  		bottom: 1rem !important;
	}
	/* For small screens (max 768px) */
	@media (max-width: 768px) {
	#chatbase-bubble-button {
		bottom: 5rem !important;
	}
	}
	.header-block-others .navbar-parallel {
		background: linear-gradient(282.82deg, #332AB7 9.27%, #3C64B0 36.82%, #2FC389 90.73%);
	}

	.header-block-others .hide-on-all-pages {
		display: none !important;
	}

	.mobile-top-menu-box-others {
		margin-top: -7rem !important;
	}

	.mobile-top-menu-box {
		position: fixed;
		width: 100%;
		z-index: 11;
		margin-top: -30px !important;
	}

	.navbar-toggler {
		border: none;
		outline: none;
		box-shadow: none !important;
	}

	.navbar-toggler:focus,
	.navbar-toggler:active {
		outline: none !important;
		box-shadow: none !important;
	}

	.navbar-parallel {
		margin-top: 0rem !important;
		background-color: transparent !important;
		border-bottom-color: transparent !important;
		;
	}

	.header-block-desktop {
		margin-top: 0rem !important;
	}

	.car-dropdown-list>li {
		padding-block: .5rem;
	}

	@media screen and (min-width:991px) {
		.to-left {
			margin-left: -22rem;
		}

		.header-block-desktop {
			margin-top: -5rem !important;
		}


	}

	@media screen and (max-width:767px) {
		.small-screen {
			flex-direction: column;
		}
	}

	@media screen and (max-width:991px) {
		.take-it-to-top {
			margin-top: -5.5rem !important;
		}

		.small-screen {
			flex-direction: column;
		}

		.header-block-desktop {
			margin-top: -5.4rem !important;
		}

		.navbar-parallel {
			display: none !important;
		}
	}

	.custom-divider {
		min-height: 100%;
		width: 1px;
		background-color: #e5e5e5;
		border-radius: 10px;
	}

	.list-item-des {
		color: black;
		font-weight: 400;
		font-size: 10px;
		white-space: break-spaces;

	}

	.list-item-head {
		color: black;
		font-weight: 500;
		font-size: 14px;
	}

	.dropdown-item:hover {
		cursor: pointer;
		background: #F5F5F5;
		border-radius: 4px;
		border-bottom: 2px solid #1BAB6E;
	}

	.dropdown-item:hover .list-item-des {
		color: #d23636;
	}

	.dropdown-item:hover .list-item-head {
		color: #1bab6e;
	}
</style>