@php
	$widget ??= [];
	$posts = (array)data_get($widget, 'posts');
	$totalPosts = (int)data_get($widget, 'totalPosts', 0);
	
	$sectionOptions ??= [];
	$hideOnMobile = (data_get($sectionOptions, 'hide_on_mobile') == '1') ? ' hidden-sm' : '';
	
	$isFromHome ??= false;
@endphp
@if ($totalPosts > 0)
	@if ($isFromHome)
		@include('front.sections.spacer', ['hideOnMobile' => $hideOnMobile])
	@endif
	<div class="container{{ $isFromHome ? '' : ' my-3' }}{{ $hideOnMobile }}">
		<div class="col-xl-12 layout-section">
			<div class="row row-featured row-featured-category">

			<div class="text-2xl fw-bold mt-1 mb-2 text-center pb-0 ww-primary-color" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">{!! data_get($widget, 'title') !!}</div>
			<h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{t('big_deals_heading') }}</h2>
			<div class="text-dark mb-2 text-center">
				<a href="{{ data_get($widget, 'link') }}" class="color-gray-1">
				{{ t('View more') }} <i class="bi bi-chevron-right"></i>
							</a>
						</div>
				
				<div class="col-xl-12">
					<div class="shadow-none category-list {{ config('settings.listings_list.display_mode', 'make-grid') }} noSideBar">
					<div id="postsList" class="category-list-wrapper posts-wrapper row no-margin col-12 col-md-6 col-lg-3 gx-3">

							@if (config('settings.listings_list.display_mode') == 'make-list')
								@include('front.search.inc.posts.template.list')
							@elseif (config('settings.listings_list.display_mode') == 'make-compact')
								@include('front.search.inc.posts.template.compact')
							@else
								@include('front.search.inc.posts.template.grid')
							@endif
							
							<div style="clear: both"></div>
							
							<!-- @if (data_get($sectionOptions, 'show_view_more_btn') == '1')
								<div class="mb20 text-center">
									<a href="{{ urlGen()->searchWithoutQuery() }}" class="btn btn-default mt10">
										<i class="bi bi-box-arrow-in-right"></i> {{ t('View more') }}
									</a>
								</div>
							@endif -->
						</div>
					</div>
				</div>
				
			</div>
		</div>
	</div>

@endif

@section('after_scripts')
    @parent
@endsection
