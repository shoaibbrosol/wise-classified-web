{{-- Category --}}
@if (!empty($cats))
    @php
        $countPostsPerCat ??= [];
    @endphp
    <div id="catsList">
        <div class="block-title sidebar-header">
            <h5>
                <span class="fw-bold">
                    <a href="javascript:void(0);" id="toggleCategories" class="text-dark">
                        {{ t('all_categories') }}
                        <i id="toggleIcon" class="fa-solid fa-chevron-down"></i>
                    </a>
                </span> {!! $clearFilterBtn ?? '' !!}
            </h5>
        </div>
        <div id="categoryDropdown" class="block-content list-filter categories-list" style="display: none;">
            <ul class="list-unstyled">
                @foreach ($cats as $iCat)
                    <li>
                        @if (isset($cat) && data_get($iCat, 'id') == data_get($cat, 'id'))
                            <strong>
                                <a href="{{ urlGen()->category($iCat, null, $city ?? null) }}" title="{{ data_get($iCat, 'name') }}">
                                    <span class="title">
                                        @if (in_array(config('settings.listings_list.show_category_icon'), [4, 5, 6, 8]))
                                            <i class="{{ data_get($iCat, 'icon_class') ?? 'fa-solid fa-folder' }}"></i>
                                        @endif
                                        {{ data_get($iCat, 'name') }}
                                    </span>
                                    @if (config('settings.listings_list.count_categories_listings'))
                                        <span class="count">&nbsp;{{ $countPostsPerCat[data_get($iCat, 'id')]['total'] ?? 0 }}</span>
                                    @endif
                                </a>
                            </strong>
                        @else
                            <a href="{{ urlGen()->category($iCat, null, $city ?? null) }}" title="{{ data_get($iCat, 'name') }}">
                                <span class="title">
                                    @if (in_array(config('settings.listings_list.show_category_icon'), [4, 5, 6, 8]))
                                        <i class="{{ data_get($iCat, 'icon_class') ?? 'fa-solid fa-folder' }}"></i>
                                    @endif
                                    {{ data_get($iCat, 'name') }}
                                </span>
                                @if (config('settings.listings_list.count_categories_listings'))
                                    <span class="count">&nbsp;{{ $countPostsPerCat[data_get($iCat, 'id')]['total'] ?? 0 }}</span>
                                @endif
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif


<script>
	document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.getElementById("toggleCategories");
    const categoryDropdown = document.getElementById("categoryDropdown");
    const toggleIcon = document.getElementById("toggleIcon");

    toggleBtn.addEventListener("click", function () {
        if (categoryDropdown.style.display === "none") {
            categoryDropdown.style.display = "block";
            toggleIcon.classList.remove("fa-chevron-down");
            toggleIcon.classList.add("fa-chevron-up");
        } else {
            categoryDropdown.style.display = "none";
            toggleIcon.classList.remove("fa-chevron-up");
            toggleIcon.classList.add("fa-chevron-down");
        }
    });
});
</script>