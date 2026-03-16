<?php

namespace App\Http\Controllers\Web\Front;

use App\Http\Controllers\Controller;
use Larapen\LaravelMetaTags\Facades\MetaTag;
use Illuminate\Http\Request;

class CarFinanceController extends FrontController
{
    public function index()
    {
       // Meta Tags
		[$title, $description, $keywords] = getMetaTag('inspection');
		MetaTag::set('title', $title);
		MetaTag::set('description', strip_tags($description));
		MetaTag::set('keywords', $keywords);
		
		// Open Graph
		$this->og->title($title)->description($description)->type('website');
		view()->share('og', $this->og);
        return view('front.car-finance.index');
    }

	public function findFinance()
    {
       // Meta Tags
		[$title, $description, $keywords] = getMetaTag('find inspection');
		MetaTag::set('title', $title);
		MetaTag::set('description', strip_tags($description));
		MetaTag::set('keywords', $keywords);
		
		// Open Graph
		$this->og->title($title)->description($description)->type('website');
		view()->share('og', $this->og);
        return view('front.car-finance.find');
    }

	public function financeDetail()
    {
       // Meta Tags
		[$title, $description, $keywords] = getMetaTag('inspection detail');
		MetaTag::set('title', $title);
		MetaTag::set('description', strip_tags($description));
		MetaTag::set('keywords', $keywords);
		
		// Open Graph
		$this->og->title($title)->description($description)->type('website');
		view()->share('og', $this->og);
        return view('front.car-finance.detail');
    }
	
	
}
