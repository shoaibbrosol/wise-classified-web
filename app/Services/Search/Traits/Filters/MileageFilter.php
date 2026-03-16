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

namespace App\Services\Search\Traits\Filters;


trait MileageFilter
{
    protected function applyMileageFilter(): void
    {
        if (!isset($this->posts)) {
            return;
        }

        $from = request()->filled('mileage_from') ? request()->input('mileage_from') : null;
        $to = request()->filled('mileage_to') ? request()->input('mileage_to') : null;

        if (!is_null($from) && !is_null($to)) {
            $this->posts = $this->posts->whereBetween('mileage', [$from, $to]);
        }
    }

}
