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

use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\InspectionReportController;
use App\Http\Controllers\Web\Front\AuctionReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/
Route::view('/catalogue', 'front.catalogue.index');
Route::get('/catalogue/{slug}', function ($slug) {
    return view('front.catalogue.specs-feature', ['slug' => $slug]);
});
Route::get('/inspection-report/{string}', [InspectionReportController::class, 'show']);
Route::get('/auctionsheet/view/{id}', [AuctionReportController::class, 'viewAuctionSheet']);
Route::get('/auctionsheet/download/{id}', [AuctionReportController::class, 'downloadAuctionSheet']);

// setup
Route::
		namespace('Setup')->group(__DIR__ . '/web/setup.php');

Route::middleware(['installed'])
	->group(function () {
		// admin
		$prefix = config('larapen.admin.route', 'admin');
		Route::namespace('Admin')->prefix($prefix)->group(__DIR__ . '/web/admin.php');

		// front
		Route::namespace('Front')->group(__DIR__ . '/web/front.php');

	});


// mcb mobile
Route::get('/auctionsheet/mcb_mobile_success', function () {
    return view('front.auctionsheet.mcb_mobile_success');
})->name('auctionsheet.mcb_mobile_success');
Route::match(['get', 'post'], '/mcb/update-payment-status', [AuctionReportController::class, 'updateMcbPaymentStatus'])->name('mcb.update-payment-status');

Route::prefix('mcb/mobile')->group(function () {
    Route::get('payment/{transactionId}', [PaymentController::class, 'showMobilePaymentForm'])->name('mcb.mobile.payment');
});
