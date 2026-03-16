@php
	$categories ??= [];
	$isCountPostsEnabled = (config('settings.listings_list.count_categories_listings') == '1');
@endphp
@if (!empty($categories))
	<div class="row row-cols-lg-4 row-cols-md-4 row-cols-sm-3 row-cols-2 p-2">
		@foreach($categories as $cat)
			@php
				$catId = data_get($cat, 'id', 0);
				$catImgUrl = data_get($cat, 'image_url', '');
				$catName = data_get($cat, 'name', '--');
				
				$catCountPosts = $isCountPostsEnabled
					? '(' . ($countPostsPerCat[$catId]['total'] ?? 0) . ')'
					: '';
				$catDisplayName = !empty($catCountPosts) ? $catName . ' ' . $catCountPosts : $catName;
			@endphp
			<div class="col f-category border-0 p-2">
				<a href="{{ urlGen()->category($cat) }}" class="border rounded p-1">
					<img src="{{ $catImgUrl }}" class="lazyload img-fluid" alt="{{ $catName }}" style="height:39px;width:64px">
					<div class="fw-normal" style="font-size: 14px;font-family: Roboto, Helvetica, Arial, sans-serif;">{{ $catDisplayName }}</div>
				</a>
			</div>
		@endforeach
	</div>
@endif
