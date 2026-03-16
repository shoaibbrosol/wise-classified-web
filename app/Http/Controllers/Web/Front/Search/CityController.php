<?php


namespace App\Http\Controllers\Web\Front\Search;

use Larapen\LaravelMetaTags\Facades\MetaTag;

class CityController extends BaseController
{
	/**
	 * City URL
	 * Pattern: (countryCode/)free-ads/city-slug/ID
	 *
	 * @param $countryCode
	 * @param $citySlug
	 * @param $cityId
	 * @return \Illuminate\Contracts\View\View
	 * @throws \Exception
	 */
	public function index($countryCode, $citySlug, $cityId = null)
	{
		// Check if the multi-country site option is enabled
		if (!config('settings.seo.multi_country_urls')) {
			$cityId = $citySlug;
		}
		// Call API endpoint
		$endpoint = '/posts';
		$queryParams = [
			'op' => 'search',
			'l'  => $cityId,
		];
		$queryParams = array_merge(request()->all(), $queryParams);
		$headers = [
			'X-WEB-CONTROLLER' => class_basename(get_class($this)),
		];
		$data = makeApiRequest(method: 'get', uri: $endpoint, data: $queryParams, headers: $headers);
		
		$apiMessage = $this->handleHttpError($data);
		$apiResult = data_get($data, 'result');
		$apiExtra = data_get($data, 'extra');
		$preSearch = data_get($apiExtra, 'preSearch');
		
		// Sidebar
		$this->bindSidebarVariables((array)data_get($apiExtra, 'sidebar'));
		
		// Get Titles
		$this->getBreadcrumb($preSearch);
		$this->getHtmlTitle($preSearch);

		// Meta Tags
		[$title, $description, $keywords] = $this->getMetaTag($preSearch);

        $cityPages = [
    [
        'title' => 'Buy & Sell Cars in Karachi, Pakistan | Wise Wheels',
        'keyword' => 'Karachi',
        'description' => 'Buy & sell new and used cars in Karachi, Pakistan. Latest car models, prices, pictures & verified listings. Car inspection service. Your ride & Wise Wheels',
        'slug' => 'karachi'
    ],
    [
        'title' => 'Buy & Sell Cars in Lahore | Prices & Pictures | Wise Wheels',
        'keyword' => 'Lahore',
        'description' => 'Explore used & new cars for sale in Lahore, Pakistan. Compare car prices, models & pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'lahore'
    ],
    [
        'title' => 'Buy & Sell Cars in Faisalabad, Pakistan | Wise Wheels',
        'keyword' => 'Faisalabad',
        'description' => 'Buy and sell cars in Faisalabad, Pakistan with updated prices, pictures & trusted listings. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'faisalabad'
    ],
    [
        'title' => 'Buy & Sell Cars in Rawalpindi, Pakistan | Wise Wheels',
        'keyword' => 'Rawalpindi',
        'description' => 'Discover new & used cars for sale in Rawalpindi, Pakistan. View car prices, models & pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'rawalpindi'
    ],
    [
        'title' => 'Buy & Sell Cars in Islamabad, Pakistan | Wise Wheels',
        'keyword' => 'Islamabad',
        'description' => 'Buy and sell cars in Islamabad with verified listings. Latest car prices, pictures & models. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'islamabad'
    ],
    [
        'title' => 'Buy & Sell Cars in Multan | Prices & Pictures | Wise Wheels',
        'keyword' => 'Multan',
        'description' => 'Find used & new cars for sale in Multan, Pakistan. Compare car prices, pictures & models. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'multan'
    ],
    [
        'title' => 'Buy & Sell Cars in Hyderabad, Pakistan | Wise Wheels',
        'keyword' => 'Hyderabad',
        'description' => 'Buy and sell cars in Hyderabad, Pakistan. Browse car models, prices & pictures with ease. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'hyderabad'
    ],
    [
        'title' => 'Buy & Sell Cars in Gujranwala, Pakistan | Wise Wheels',
        'keyword' => 'Gujranwala',
        'description' => 'Explore and sell cars for sale in Gujranwala. Get updated prices, pictures & trusted listings. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'gujranwala'
    ],
    [
        'title' => 'Buy & Sell Cars in Peshawar, Pakistan | Wise Wheels',
        'keyword' => 'Peshawar',
        'description' => 'Buy & sell used and new cars in Peshawar, Pakistan. List & View car prices, models & pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'peshawar'
    ],
    [
        'title' => 'Buy & Sell Cars in Rahim Yar Khan, Pakistan | Wise Wheels',
        'keyword' => 'Rahim Yar Khan',
        'description' => 'Find & list cars for sale in Rahim Yar Khan with updated prices, pictures & verified listings. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'rahim-yar-khan'
    ],
    [
        'title' => 'Buy & Sell Cars in Quetta | Prices & Pictures | Wise Wheels',
        'keyword' => 'Quetta',
        'description' => 'Buy & sell cars in Quetta, Pakistan. Explore new & used car prices, models & pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'quetta'
    ],
    [
        'title' => 'Buy & Sell Cars in Muzaffarabad, Pakistan | Wise Wheels',
        'keyword' => 'Muzaffarābād',
        'description' => 'Browse cars for sale in Muzaffarabad, Pakistan. Compare prices, pictures & models. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'muzaffarabad'
    ],
    [
        'title' => 'Buy & Sell Cars in Battagram, Pakistan | Wise Wheels',
        'keyword' => 'Battagram',
        'description' => 'Buy & sell used cars in Battagram with updated prices and pictures. Find and update listings. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'battagram'
    ],
    [
        'title' => 'Buy & Sell Cars in Kotli | Prices & Pictures | Wise Wheels',
        'keyword' => 'Kotli',
        'description' => 'Discover cars for sale in Kotli, Pakistan. Update and View prices, models & pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'kotli'
    ],
    [
        'title' => 'Buy & Sell Cars in Bahawalpur, Pakistan | Wise Wheels',
        'keyword' => 'Bahawalpur',
        'description' => 'Buy & sell cars in Bahawalpur. Check and list updated car prices, pictures & models. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'bahawalpur'
    ],
    [
        'title' => 'Buy & Sell Cars in Sargodha, Pakistan | Wise Wheels',
        'keyword' => 'Sargodha',
        'description' => 'Find new & used cars for sale in Sargodha, Pakistan with latest prices and pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'sargodha'
    ],
    [
        'title' => 'Buy & Sell Cars in Sialkot, Pakistan | Wise Wheels',
        'keyword' => 'Sialkot',
        'description' => 'Buy and sell cars in Sialkot, Pakistan. Explore and update car prices, models & pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'sialkot'
    ],
    [
        'title' => 'Buy & Sell Cars in Sukkur | Prices & Pictures | Wise Wheels',
        'keyword' => 'Sukkur',
        'description' => 'Explore and List cars for sale in Sukkur with updated prices, pictures & verified listings. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'sukkur'
    ],
    [
        'title' => 'Buy & Sell Cars in Larkana | Prices & Pictures | Wise Wheels',
        'keyword' => 'Larkana',
        'description' => 'Buy & sell used cars in Larkana. Compare car prices, pictures & models and list your car. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'larkana'
    ],
    [
        'title' => 'Buy & Sell Cars in Sheikhupura, Pakistan | Wise Wheels',
        'keyword' => 'Sheikhupura',
        'description' => 'List and Find cars for sale in Sheikhupura, Pakistan with updated prices and pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'sheikhupura'
    ],
    [
        'title' => 'Buy & Sell Cars in Bhimber | Prices & Pictures | Wise Wheels',
        'keyword' => 'Bhimber',
        'description' => 'Buy and sell cars in Bhimber, Pakistan. Browse and list car prices, pictures & models. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'bhimber'
    ],
    [
        'title' => 'Buy & Sell Cars in Jhang | Prices & Pictures | Wise Wheels',
        'keyword' => 'Jhang Sadr',
        'description' => 'Explore cars for sale in Jhang. List and find updated prices, pictures & verified listings. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'jhang'
    ],
    [
        'title' => 'Buy & Sell Cars in Gujrat | Prices & Pictures | Wise Wheels',
        'keyword' => 'Gujrat',
        'description' => 'Buy & sell new and used cars in Gujrat. View and Update car prices, models & pictures. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'gujrat'
    ],
    [
        'title' => 'Buy & Sell Cars in Mardan | Prices & Pictures | Wise Wheels',
        'keyword' => 'Mardan',
        'description' => 'Find cars for sale in Mardan, Pakistan. List and compare prices, pictures & models. Book inspection service for safety. Your ride & Wise Wheels',
        'slug' => 'mardan'
    ],
];
        $slug = data_get($preSearch, 'city.slug');
        $seoData = array_filter($cityPages, function($item) use ($slug) {
            return $item['slug'] === $slug;
        });

        $title = @$seoData[0]['title'];
        $keywords = @$seoData[0]['keyword'];
        $description = @$seoData[0]['description'];

		MetaTag::set('title', $title);
		MetaTag::set('description', $description);
		MetaTag::set('keywords', $keywords);

		// Open Graph
		$this->og->title($title)->description($description)->type('website');
		view()->share('og', $this->og);
		
		// SEO: noindex
		$noIndexCitiesPermalinkPages = (
			config('settings.seo.no_index_cities')
			&& currentRouteActionContains('Search\CityController')
		);
		// Filters (and Orders) on Listings Pages (Except Pagination)
		$noIndexFiltersOnEntriesPages = (
			config('settings.seo.no_index_filters_orders')
			&& currentRouteActionContains('Search\\')
			&& !empty(request()->except(['page']))
		);
		// "No result" Pages (Empty Searches Results Pages)
		$noIndexNoResultPages = (
			config('settings.seo.no_index_no_result')
			&& currentRouteActionContains('Search\\')
			&& empty(data_get($apiResult, 'data'))
		);
		
		return view(
			'front.search.results',
			compact(
				'apiMessage',
				'apiResult',
				'apiExtra',
				'noIndexCitiesPermalinkPages',
				'noIndexFiltersOnEntriesPages',
				'noIndexNoResultPages'
			)
		);
	}
}
