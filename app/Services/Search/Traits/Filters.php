<?php
/*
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
 */

namespace App\Services\Search\Traits;

use App\Services\Search\Traits\Filters\AuthorFilter;
use App\Services\Search\Traits\Filters\CategoryFilter;
use App\Services\Search\Traits\Filters\CustomFieldsFilter;
use App\Services\Search\Traits\Filters\DateFilter;
use App\Services\Search\Traits\Filters\DynamicFieldsFilter;
use App\Services\Search\Traits\Filters\KeywordFilter;
use App\Services\Search\Traits\Filters\LocationFilter;
use App\Services\Search\Traits\Filters\PostTypeFilter;
use App\Services\Search\Traits\Filters\PriceFilter;
use App\Services\Search\Traits\Filters\TagFilter;
use App\Services\Search\Traits\Filters\MileageFilter;
use App\Services\Search\Traits\Filters\RegistrationYearFilter;
use App\Services\Search\Traits\Filters\EngineCapacityFilter;


trait Filters
{
	use AuthorFilter, CategoryFilter, KeywordFilter, LocationFilter, TagFilter,MileageFilter,
		DateFilter, PostTypeFilter, PriceFilter, DynamicFieldsFilter, CustomFieldsFilter,
        RegistrationYearFilter,EngineCapacityFilter;
	
	protected function applyFilters(): void
	{
		if (!(isset($this->posts))) {
			return;
		}
		
		// Default Filters
		$this->posts->inCountry()->verified()->unarchived();
		if (config('settings.listing_form.listings_review_activation')) {
			$this->posts->reviewed();
		}
		
		// Author
		$this->applyAuthorFilter();
		//Mileage
        $this->applyMileageFilter();
        //Registration Year
        $this->applyRegistrationYearFilter();
        //Mileage
        $this->applyEngineCapacityFilter();

        // Category
		$this->applyCategoryFilter();
		
		// Keyword
		$this->applyKeywordFilter();
		
		// Location
		$this->applyLocationFilter();
		
		// Tag
		$this->applyTagFilter();
		
		// Date
		$this->applyDateFilter();
		
		// Listing Type
		$this->applyPostTypeFilter();
		
		// Price
		$this->applyPriceFilter();
		
		// Dynamic Fields
		$this->applyDynamicFieldsFilters();
		
		// Custom Fields
		$this->applyCustomFieldsFilter();
	}
}
