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


trait EngineCapacityFilter
{
    protected function applyEngineCapacityFilter(): void
    {
        if (!isset($this->posts)) {
            return;
        }

        $from = request()->filled('cc_from') ? request()->input('cc_from') : null;
        $to = request()->filled('cc_to') ? request()->input('cc_to') : null;

        if (!is_null($from) && !is_null($to)) {
            $this->posts = $this->posts->whereBetween('engine_capacity', [$from, $to]);
        }
    }

}
