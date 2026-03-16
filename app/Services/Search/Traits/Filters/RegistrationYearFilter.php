<?php


namespace App\Services\Search\Traits\Filters;


trait RegistrationYearFilter
{
    protected function applyRegistrationYearFilter(): void
    {
        if (!isset($this->posts)) {
            return;
        }

        $from = request()->filled('year_from') ? request()->input('year_from') : null;
        $to = request()->filled('year_to') ? request()->input('year_to') : null;

        if (!is_null($from) && !is_null($to)) {
            $this->posts = $this->posts->whereBetween('registration_year', [$from, $to]);
        }
    }

}
