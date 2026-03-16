<?php

use App\Helpers\Files\Thumbnail;
use App\Helpers\Response\Ajax;
use App\Helpers\Response\Api;
use App\Helpers\SystemLocale;
use App\Helpers\UrlQuery;
use App\Models\DeviceToken;
use App\Models\User;
use App\Services\ThumbnailParams;
use App\Services\ThumbnailService;
use App\Services\UrlGen;
use Illuminate\Support\ViewErrorBag;
/**
 * SystemLocale Object
 * Note: This is different to the app()->setLocale() and app()->getLocale() that are related to the app's locale
 *
 * @return \App\Helpers\SystemLocale
 */
function systemLocale(): SystemLocale
{
	return new SystemLocale();
}

/**
 * API Response Object
 *
 * @return \App\Helpers\Response\Api
 */
function apiResponse(): Api
{
	return new Api();
}

/**
 * AJAX Response Object
 *
 * @return \App\Helpers\Response\Ajax
 */
function ajaxResponse(): Ajax
{
	return new Ajax();
}

/**
 * Build a thumbnail params & URL
 *
 * @param string|null $filePath
 * @param string|bool|null $filePathFallback
 * @return \App\Services\ThumbnailParams
 */
function thumbParam(?string $filePath, string|null|bool $filePathFallback = null): ThumbnailParams
{
	return new ThumbnailParams($filePath, $filePathFallback);
}

/**
 * Create a thumbnail image & URL
 *
 * @param string|null $filePath
 * @param string|bool|null $filePathFallback
 * @return \App\Services\ThumbnailService
 */
function thumbService(?string $filePath, string|null|bool $filePathFallback = null): ThumbnailService
{
	return new ThumbnailService($filePath, $filePathFallback);
}

/**
 * Create a thumbnail image
 *
 * @param string|null $filePath
 * @param string|bool|null $filePathFallback
 * @return \App\Helpers\Files\Thumbnail
 */
function thumbImage(?string $filePath, string|null|bool $filePathFallback = null): Thumbnail
{
	return new Thumbnail($filePath, $filePathFallback);
}

/**
 * @param string|null $url
 * @return \App\Helpers\UrlQuery
 */
function urlQuery(?string $url = null): UrlQuery
{
	return new UrlQuery($url);
}

/**
 * @return \App\Services\UrlGen
 */
function urlGen(): UrlGen
{
	return new UrlGen();
}

/**
 * Get empty Laravel view errors collection
 *
 * @return \Illuminate\Support\ViewErrorBag
 */
function getEmptyViewErrors(): ViewErrorBag
{
	return new ViewErrorBag;
}

function calculatePercentage($points)
{
	$totalScore = 0;
	$count = 0;

	foreach ($points as $point) {
		if (isset($point['score'])) {
			$score = is_numeric($point['score']) ? (float) $point['score'] : 0;
			$totalScore += $score;
			$count++;
		}
	}

	return $count > 0 ? round($totalScore / ($count * 100) * 100, 2) : 0;
}

// format price
if (!function_exists('formatPrice')) {
	function formatPrice($price)
	{
		preg_match('/[^\d]*(\d+[\d,]*)/', $price, $matches);
		$numericPrice = isset($matches[1]) ? str_replace(',', '', $matches[1]) : null;

		if (!is_numeric($numericPrice)) {
			return $price;
		}

		$numericPrice = (float) $numericPrice;

		if ($numericPrice < 100000) {
			return '₨' . number_format($numericPrice);
		} elseif ($numericPrice < 10000000) {
			return '₨' . round($numericPrice / 100000, 1) . ' lac';
		} else {
			return '₨' . round($numericPrice / 10000000, 1) . ' crore';
		}
	}
}

if (!function_exists('generateAdDescription')) {
    function generateAdDescription($ad)
    {
        $engine = (int) $ad->engine_capacity;
        $category = strtolower($ad->category_name);
        $fuel = strtolower($ad->engine_type);
        $transmission = strtolower($ad->transmision);
        $city = $ad->city_name ?? $ad->city ?? 'your city';

        $templates = [];

        // SUV / Crossover
        if (str_contains($category, 'suv') || str_contains($ad->title, 'suv')) {
            $templates = [
                "Rugged and versatile — this {$ad->title} is a reliable SUV built for both city roads and adventures. Equipped with a {$ad->engine_capacity}cc {$ad->engine_type} engine and {$ad->transmision} transmission.",
                "This SUV delivers performance and comfort. The {$ad->year} {$ad->title} offers a spacious interior, smooth {$ad->transmision} transmission, and dependable drive in all conditions."
            ];
        }

        // Hatchback or compact engine (≤ 1000cc)
        elseif ($engine <= 1000) {
            $templates = [
                "A fuel-saving champion, the {$ad->title} is ideal for city driving with its {$engine}cc {$fuel} engine and {$transmission} transmission. Simple, efficient, and affordable.",
                "Compact yet comfortable — this {$ad->title} brings practical commuting to life. Great mileage, easy handling, and low maintenance make it a smart urban choice."
            ];
        }

        // Sedan or family cars
        elseif (str_contains($category, 'sedan')) {
            $templates = [
                "A balanced blend of style and practicality — this {$ad->title} is perfect for families and professionals. Powered by a {$engine}cc engine and {$transmission} transmission.",
                "Smooth, spacious, and built for comfort. The {$ad->year} {$ad->title} offers great city and highway performance with a refined drive experience."
            ];
        }

        // Diesel-powered
        elseif ($fuel === 'diesel') {
            $templates = [
                "Reliable and economical — this diesel-powered {$ad->title} is perfect for long-distance commuters. Enjoy torque-rich performance and fuel savings.",
                "Diesel efficiency meets strong build — the {$ad->year} {$ad->title} is built to go the distance, with comfort and durability in every mile."
            ];
        }

        // Default/fallback
        else {
            $templates = [
                "Discover this well-maintained {$ad->title}, model {$ad->year}, powered by a {$engine}cc {$fuel} engine and {$transmission} transmission. Located in {$city}, it's perfect for daily drives with comfort and style.",
                "Great value in {$city} — this {$ad->year} {$ad->title} is clean, smooth, and built for reliability. A perfect choice for daily commuters and small families."
            ];
        }
        return $templates[array_rand($templates)];
    }
}


function exception_handler(\Exception $e,bool $trace=false):string
{
    return "Exception in file ".$e->getFile()." on line ".$e->getLine()." with message ".$e->getMessage() .($trace? "\n{{".$e->getTraceAsString()."}}":"");
}
function sendFirebaseNotification($email,$title,$body, $data=[])
{
    $data = [
    'screen' => 'Home',
    'test' => true,
    'timestamp' => now()->timestamp
    ];
    //$user = User::where('email', $email)->first();
    $user = DB::table('users')->where('email', $email)->first();

    if (!empty($user)){
        //$userDeviceTokens = DeviceToken::where('user_id', $user->id)->pluck('device_token');
        $userDeviceTokens = DB::table('device_tokens')->where('user_id', $user->id)->pluck('device_token');

        if (!$userDeviceTokens->isEmpty()){
            
           // $title = 'Test Notification';
            $body = $body . config('app.name');
            try{
                $results = [];
                foreach ($userDeviceTokens as $token) {
                    $result = app(\App\Services\FirebaseNotificationService::class)->sendToDevice(
                        $token,
                        $title,
                        $body,
                        $data
                    );
                    $results[] = $result;
                }
                return $results;
            }catch (\Exception $e)
            {
                 throw new \Exception($e->getMessage());
            }

        }
        return 'No device tokens found for this user';
    }
    return 'User not found with this email';
}


