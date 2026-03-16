<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;
class DataScraperController extends Controller
{
    public function get(){
        $url = 'https://www.olx.com.pk/item/toyota-sienta-g-pack-2016-2018-iid-1098132779';
        $response = Http::get($url);
        $data = $response->body();
        // Load the HTML content into Symfony's Crawler
        $crawler = new Crawler($response->body());

        // Extract Title
        $title = $crawler->filter('h1')->first()->text() ?? 'N/A';
dd($title);
        // Extract Price
        $price = $crawler->filter('span[data-aut-id="itemPrice"]')->first()->text() ?? 'N/A';

        // Extract Description
        $description = $crawler->filter('div[data-aut-id="itemDescription"]')->first()->text() ?? 'N/A';

        // Extract Images
        $images = $crawler->filter('img')->each(function (Crawler $node) {
            return $node->attr('src');
        });
        dd($title);
    }
}
