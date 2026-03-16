@php
	$socialLinksAreEnabled = (
		config('settings.social_link.facebook_page_url')
		|| config('settings.social_link.twitter_url')
		|| config('settings.social_link.tiktok_url')
		|| config('settings.social_link.linkedin_url')
		|| config('settings.social_link.pinterest_url')
		|| config('settings.social_link.instagram_url')
		|| config('settings.social_link.youtube_url')
		|| config('settings.social_link.vimeo_url')
		|| config('settings.social_link.vk_url')
		|| config('settings.social_link.tumblr_url')
		|| config('settings.social_link.flickr_url')
	);
	$appsLinksAreEnabled = (
		config('settings.other.ios_app_url')
		|| config('settings.other.android_app_url')
	);
	$socialAndAppsLinksAreEnabled = ($socialLinksAreEnabled || $appsLinksAreEnabled);
@endphp
<style>
	.footer-social-icons{
		font-size: 1.5rem!important;
	}
</style>
<footer class="main-footer">
	@php
		$rowColsLg = $socialAndAppsLinksAreEnabled ? 'row-cols-lg-4' : 'row-cols-lg-3';
		$rowColsMd = 'row-cols-md-3';
		
		$ptFooterContent = '';
		$mbCopy = ' mb-3';
		if (config('settings.footer.hide_links')) {
			$ptFooterContent = ' pt-sm-5 pt-5';
			$mbCopy = ' mb-4';
		}
	@endphp
	<div class="footer-content{{ $ptFooterContent }}">
		<div class="container">
			<div class="row {{ $rowColsLg }} {{ $rowColsMd }} row-cols-sm-2 row-cols-2 g-3">
				@if (!config('settings.footer.hide_links'))
					
				@if ($socialAndAppsLinksAreEnabled)
						<div class="col">
							<div class="footer-col row">
								@php
									$footerSocialClass = '';
									$footerSocialTitleClass = '';
								@endphp
								@if ($appsLinksAreEnabled)
									<div class="col-sm-12 col-12 p-lg-0">
										<div class="mobile-app-content">
											<h4 class="footer-title">{{ t('Mobile Apps') }}</h4>
											<div class="row">
												@if (config('settings.other.ios_app_url'))
												<div class="col-12 col-sm-6">
													<a class="app-icon" target="_blank" href="{{ config('settings.other.ios_app_url') }}">
														<span class="hide-visually">{{ t('iOS app') }}</span>
														<img src="{{ url('images/site/app-store-badge.svg') }}" alt="{{ t('Available on the App Store') }}">
													</a>
												</div>
												@endif
												@if (config('settings.other.android_app_url'))
												<div class="col-12 col-sm-6">
													<a class="app-icon" target="_blank" href="{{ config('settings.other.android_app_url') }}">
														<span class="hide-visually">{{ t('Android App') }}</span>
														<img src="{{ url('images/site/google-play-badge.svg') }}" alt="{{ t('Available on Google Play') }}">
													</a>
												</div>
												@endif
											</div>
										</div>
									</div>
									@php
										$footerSocialClass = 'hero-subscribe';
										$footerSocialTitleClass = 'm-0';
									@endphp
								@endif

								<h5 class="fw-bold mt-3 mt-md-0 fw-600 font-size-13"> 
          <img src="https://media.wisemarket.com.pk/auction/wise_wheels_logo__2.png" alt="Wise Wheels Logo" class="me-2">
           
        </h5>
        <p class="font-size-13 fw-600"> {{ t('footer_details.footer_heading') }}</p>
        <p class="font-size-12 fw-normal">
          <i class="bi bi-geo-alt"></i> {{ t('footer_details.address') }}
        </p>
		<p class="font-size-12 fw-normal">
    <i class="bi bi-telephone"></i> 
    <a href="tel:{{ t('footer_details.phone') }}" class="text-decoration-none text-white"> {{ t('footer_details.phone') }}</a>
</p>
								<p class="font-size-12 fw-normal">
									<i class="bi bi-whatsapp"></i>
									<a
											href="https://wa.me/{{ preg_replace('/\D+/', '', '03200006959') }}?text={{ urlencode('Hello! I’d like to know more.') }}"
											class="text-decoration-none text-white"
											target="_blank" rel="noopener"
									>
										03200006959
									</a>
								</p>
<p class="font-size-12 fw-normal">
    <i class="bi bi-envelope"></i> 
    <a href="mailto:{{ t('footer_details.email') }}" class="text-decoration-none text-white"> {{ t('footer_details.email') }}
    </a>
</p>

		@if ($socialLinksAreEnabled)
		<div class="col-sm-12 col-12 p-lg-0">
										<div class="{!! $footerSocialClass !!} ml-2" style="padding-left:0.7rem">
											<h4 class="footer-title {!! $footerSocialTitleClass !!} text-capitalize mb-0">{{ t('Follow us on') }}</h4>
											<ul class="list-unstyled list-inline mx-0 footer-nav footer-nav-inline social-media social-links">
												@if (config('settings.social_link.facebook_page_url'))
												<li class="px-1">
													<a class="facebook"
													   href="{{ config('settings.social_link.facebook_page_url') }}"
													   title="Facebook"
													>
														<i class="footer-social-icons fa-brands  fbi bi-facebook"></i>
													</a>
												</li>

												@if (config('settings.social_link.instagram_url'))
													<li class="px-1">
														<a class="instagram"
														   href="{{ config('settings.social_link.instagram_url') }}"
														   title="Instagram"
														>
															<i class="footer-social-icons fa-brands  bi bi-instagram"></i>
														</a>
													</li>
												@endif

												@endif
												@if (config('settings.social_link.twitter_url'))
												<li class="px-1">
													<a class="x-twitter"
													   href="{{ config('settings.social_link.twitter_url') }}"
													   title="X (Twitter)"
													>
														<i class="footer-social-icons fa-brands  bi bi-twitter"></i>
													</a>
												</li>
												@endif
												
												@if (config('settings.social_link.linkedin_url'))
												<li class="px-1">
													<a class="linkedin"
													   href="{{ config('settings.social_link.linkedin_url') }}"
													   title="LinkedIn"
													>
														<i class="footer-social-icons fa-brands  fa-linkedin"></i>
													</a>
												</li>
												@endif
												@if (config('settings.social_link.pinterest_url'))
												<li class="px-1">
													<a class="pinterest"
													   href="{{ config('settings.social_link.pinterest_url') }}"
													   title="Pinterest"
													>
														<i class="footer-social-icons fa-brands  fa-square-pinterest"></i>
													</a>
												</li>
												@endif
												@if (config('settings.social_link.tiktok_url'))
													<li class="px-1">
														<a class="tiktok"
														   href="{{ config('settings.social_link.tiktok_url') }}"
														   title="Tiktok"
														>
															<i class="footer-social-icons fa-brands  fa-tiktok"></i>
														</a>
													</li>
												@endif
												@if (config('settings.social_link.youtube_url'))
													<li class="px-1">
														<a class="youtube"
														   href="{{ config('settings.social_link.youtube_url') }}"
														   title="YouTube"
														>
															<i class="footer-social-icons fa-brands  fa-youtube"></i>
														</a>
													</li>
												@endif
												@if (config('settings.social_link.vimeo_url'))
													<li class="px-1">
														<a class="vimeo"
														   href="{{ config('settings.social_link.vimeo_url') }}"
														   title="Vimeo"
														>
															<i class="footer-social-icons fa-brands  fa-vimeo"></i>
														</a>
													</li>
												@endif
												@if (config('settings.social_link.vk_url'))
													<li class="px-1">
														<a class="vk"
														   href="{{ config('settings.social_link.vk_url') }}"
														   title="VK (VKontakte)"
														>
															<i class="footer-social-icons fa-brands  fa-vk"></i>
														</a>
													</li>
												@endif
												@if (config('settings.social_link.tumblr_url'))
													<li class="px-1">
														<a class="tumblr"
														   href="{{ config('settings.social_link.tumblr_url') }}"
														   title="Tumblr"
														>
															<i class="footer-social-icons fa-brands  fa-square-tumblr"></i>
														</a>
													</li>
												@endif
												@if (config('settings.social_link.flickr_url'))
													<li class="px-1">
														<a class="flickr"
														   href="{{ config('settings.social_link.flickr_url') }}"
														   title="Flickr"
														>
															<i class="footer-social-icons fa-brands  fa-flickr"></i>
														</a>
													</li>
												@endif
											</ul>
										</div>
									</div>
		@endif
							
							</div>
						</div>
					@endif
					
					
					<!-- <div class="col">
						<div class="footer-col">
							<h4 class="footer-title">{{ t('My Account') }}</h4>
							<ul class="list-unstyled footer-nav">
								@if (!auth()->user())
									<li>
										<a href="{!! urlGen()->loginModal() !!}"> {{ t('log_in') }} </a>
									</li>
									<li><a href="{{ urlGen()->register() }}"> {{ t('register') }} </a></li>
								@else
									<li><a href="{{ url('account') }}"> {{ t('My Account') }} </a></li>
									<li><a href="{{ url('account/posts/list') }}"> {{ t('my_listings') }} </a></li>
									<li><a href="{{ url('account/posts/favourite') }}"> {{ t('favourite_listings') }} </a></li>
								@endif
							</ul>
						</div>
					</div> -->

					<div class="col text-md-center">
						<div class="footer-col">
							<div class="footer-title  pb-2 " style="font-size: 15px;font-family: Roboto, Helvetica, Arial, sans-serif;">{{ t('about_us') }}</div>
							<ul class="list-unstyled footer-nav">
								@if (isset($pages) && $pages->count() > 0)
									@foreach($pages as $page)
										<li>
											@php
												$linkTarget = '';
												if ($page->target_blank == 1) {
													$linkTarget = 'target="_blank"';
												}
											@endphp
											@if (!empty($page->external_link))
												<a href="{!! $page->external_link !!}" rel="nofollow" {!! $linkTarget !!}> {{ $page->name }} </a>
											@else
												<a href="{{ urlGen()->page($page) }}" {!! $linkTarget !!}> {{ $page->name }} </a>
											@endif
										</li>
									@endforeach
								@endif
							</ul>
						</div>
					</div>
					{{-- <div class="col text-center">
					<div class="footer-title  pb-2" style="font-size: 15px;font-family: Roboto, Helvetica, Arial, sans-serif;">Verified by APCDA</div>
						<div class="footer-col text-center">
						<img src="{{ asset('images/icon/collab-apcda-mobile-logo.svg') }}" alt="apcra">

						</div>
					</div> --}}
					<div class="col text-center">
						<div class="footer-title text-white pb-2" style="font-size: 15px;font-family: Roboto, Helvetica, Arial, sans-serif;">Verified by LCCI</div>
						<div class="footer-col text-center">
						<img src="{{ asset('images/icon/lcci-logo-white.png') }}" alt="apcra">

						</div>
					</div>



					<div style="clear: both">
						<div class="footer-title text-white pb-2" style="font-size: 15px;font-family: Roboto, Helvetica, Arial, sans-serif;">
							Choose a city
						</div>
						<div id="city-list" style="color: white; font-size: 14px;"></div>
					</div>
				@endif
			
			</div>
			<div class="row">
				@php
					$mtPay = '';
					$mtCopy = ' mt-md-4 mt-3 pt-2';
				@endphp
				<div class="col-12">
					@if (!config('settings.footer.hide_payment_plugins_logos') && isset($paymentMethods) && $paymentMethods->count() > 0)
						@php
							if (config('settings.footer.hide_links')) {
								$mtPay = ' mt-0';
							}
						@endphp
						<div class="text-center payment-method-logo{{ $mtPay }}">
							{{-- Payment Plugins --}}
							@foreach($paymentMethods as $paymentMethod)
								@if (file_exists(plugin_path($paymentMethod->name, 'public/images/payment.png')))
									<img src="{{ url('plugins/' . $paymentMethod->name . '/images/payment.png') }}"
									     alt="{{ $paymentMethod->display_name }}"
									     title="{{ $paymentMethod->display_name }}"
									>
								@endif
							@endforeach
						</div>
					@else
						@php
							$mtCopy = ' mt-0';
						@endphp
						@if (!config('settings.footer.hide_links'))
							@php
								$mtCopy = ' mt-md-4 mt-3 pt-2';
							@endphp
							<hr class="bg-secondary border-0">
						@endif
					@endif
					
					<div class="copy-info mb-md-0{{ $mbCopy }}{{ $mtCopy }} font-size-13 fw-normal">
						© {{ date('Y') }} {{ config('settings.app.name') }}. {{ t('all_rights_reserved') }}.
						@if (!config('settings.footer.hide_powered_by'))
							@if (config('settings.footer.powered_by_info'))
								{{ t('Powered by') }} {!! config('settings.footer.powered_by_info') !!}
							@else
								{{ t('Powered by') }} <a href="https://laraclassifier.com" title="LaraClassifier">LaraClassifier</a>.
							@endif
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>
<script>
	const apiUrl = `/ajax/countries/pk/admins/0/0/cities`;

	fetch(apiUrl)
			.then(response => response.json())
			.then(responseData => {
				const cities = responseData.items;

				if (!Array.isArray(cities)) {
					throw new Error("Unexpected response format: items not an array");
				}

				const cityLinks = cities.map(city => {
					const fullName = city.text.split(',')[0].trim(); // e.g. "Hyderabad"
					const slug = fullName.toLowerCase().replace(/\s+/g, '-'); // hyderabad, rawalpindi, etc.
					const cityUrl = `/location/${slug}/${city.id}`;

					return `<a href="${cityUrl}" style="color: white; font-size:14px;font-family: Roboto, Helvetica, Arial, sans-serif;">${fullName}</a>`;
				});

				document.getElementById('city-list').innerHTML = cityLinks.join(' | ');
			})
			.catch(error => {
				console.error('Error fetching cities:', error);
				document.getElementById('city-list').textContent = 'Failed to load cities.';
			});
</script>