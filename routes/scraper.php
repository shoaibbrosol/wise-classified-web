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

use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\Auth\SocialController;
use App\Http\Controllers\Api\CaptchaController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\GenderController;
use App\Http\Controllers\Api\PostAddLookupController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PictureController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PostTypeController;
use App\Http\Controllers\Api\ReportTypeController;
use App\Http\Controllers\Api\SavedPostController;
use App\Http\Controllers\Api\SavedSearchController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\SubAdmin1Controller;
use App\Http\Controllers\Api\SubAdmin2Controller;
use App\Http\Controllers\Api\ThreadController;
use App\Http\Controllers\Api\ThreadMessageController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserTypeController;
use App\Http\Controllers\Api\AuctionSheetController;
use App\Http\Controllers\Api\JazzCashController;
use App\Http\Controllers\Api\directBankTransferController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InspectionReportController;
use App\Http\Controllers\Api\DeviceTokenController;
use App\Services\FirebaseNotificationService;
use App\Http\Controllers\Web\Front\AuctionReportController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::middleware(['throttle:30,1'])->group(function(){
    // auth
    Route::namespace('Auth')
        ->group(function ($router) {
            Route::prefix('auth')
                ->group(function ($router) {
                    $router->pattern('userId', '[0-9]+');
                    Route::controller(LoginController::class)
                        ->group(function ($router) {
                            Route::post('login', 'login')->name('scraper.auth.login');
                        });
                });
        });

// categories
    Route::prefix('categories')
        ->group(function ($router) {
            $router->pattern('id', '[0-9]+');

            Route::controller(CategoryController::class)
                ->group(function ($router) {
                    $router->pattern('slugOrId', '[^/]+');
                    Route::get('/', 'index')->name('scraper.categories.index');
                    Route::get('{slugOrId}', 'show')->name('scraper.categories.show');

                    // Get custom fields (to complete form fields)
                    Route::get('{id}/fields', 'getCustomFields')->name('scraper.categories.fields'); // Not used due to big JSON data sending
                    Route::post('{id}/fields', 'getCustomFields')->name('scraper.categories.fields.post');
                });

            Route::controller(PostController::class)
                ->group(function ($router) {
                    // Get custom fields values related to a listing (to display fields data in the listing details)
                    $router->pattern('postId', '[0-9]+');
                    Route::get('{id}/fields/post/{postId}', 'getFieldsValues')->name('scraper.categories.fields.values');
                });
        });

// countries
    Route::prefix('countries')
        ->group(function ($router) {
            Route::controller(CountryController::class)
                ->group(function ($router) {
                    $router->pattern('code', '[a-zA-Z]{2}');
                    Route::get('/', 'index')->name('scraper.countries.index');
                    Route::get('{code}', 'show')->name('scraper.countries.show');
                });

            $router->pattern('countryCode', '[a-zA-Z]{2}');
            Route::get('{countryCode}/subAdmins1', [SubAdmin1Controller::class, 'index'])->name('scraper.subAdmins1.index');
            Route::get('{countryCode}/subAdmins2', [SubAdmin2Controller::class, 'index'])->name('scraper.subAdmins2.index');
            Route::get('{countryCode}/cities', [CityController::class, 'index'])->name('scraper.cities.index');
            Route::get('{countryCode}/cities/{cityId}/areas', [AreaController::class, 'index'])->name('scraper.areas.index');
        });

// subAdmins1
    Route::prefix('subAdmins1')
        ->controller(SubAdmin1Controller::class)
        ->group(function ($router) {
            $router->pattern('code', '[^/]+');
            Route::get('{code}', 'show')->name('scraper.subAdmins1.show');
        });

// subAdmins2
    Route::prefix('subAdmins2')
        ->controller(SubAdmin2Controller::class)
        ->group(function ($router) {
            $router->pattern('code', '[^/]+');
            Route::get('{code}', 'show')->name('scraper.subAdmins2.show');
        });

// cities
    Route::prefix('cities')
        ->controller(CityController::class)
        ->group(function ($router) {
            $router->pattern('id', '[0-9]+');
            Route::get('{id}', 'show')->name('scraper.cities.show');
        });
//Areas
    Route::prefix('areas')
        ->controller(AreaController::class)
        ->group(function ($router) {
            $router->pattern('id', '[0-9]+');
            Route::get('{id}', 'show')->name('scraper.areas.show');
        });
// users
    Route::prefix('users')
        ->controller(UserController::class)
        ->group(function ($router) {
            $router->pattern('id', '[0-9]+');

            Route::get('/', 'index')->name('scraper.users.index');
            Route::get('{id}', 'show')->name('scraper.users.show');
            Route::post('/', 'store')->name('scraper.users.store');
            Route::get('/search-users', 'search')->name('scraper.users.search');
            Route::middleware(['auth:sanctum'])
                ->group(function ($router) {
                    Route::get('{id}/stats', 'stats')->name('scraper.users.stats');

                    // Removal (fake deletion) of the user's photo
                    // Note: The user's photo is stored as a file path in a column instead of entry row.
                    // So the HTTP's GET method can be used to empty the photo column and its file.
                    Route::get('{id}/photo/delete', 'removePhoto')->name('scraper.users.photo.delete');
                    Route::put('{id}/photo', 'updatePhoto')->name('scraper.users.photo.update');
                    Route::put('{id}/settings', 'updateSettings')->name('scraper.users.settings.update');
                    Route::put('{id}/dark-mode', 'setDarkMode')->name('scraper.users.darkMode.update');

                    // Update User (with its photo)
                    Route::put('{id}', 'update')->name('scraper.users.update');
                });
            Route::delete('{id}', 'destroy')->name('scraper.users.destroy');

            // users - Email Address or Phone Number verification
            $router->pattern('field', 'email|phone');
            $router->pattern('token', '.*');
            Route::get('{id}/verify/resend/email', 'reSendEmailVerification');
            Route::get('{id}/verify/resend/sms', 'reSendPhoneVerification');
            Route::get('verify/{field}/{token?}', 'verification');
        });

// posts
    Route::prefix('posts')
        ->controller(PostController::class)
        ->group(function ($router) {
            $router->pattern('id', '[0-9]+');

            Route::get('/', 'index')->name('scraper.posts.index');
            Route::get('{id}', 'show')->name('scraper.posts.show');
            Route::post('/', 'store')->name('scraper.posts.store');
            Route::post('/count', 'counter')->name('scraper.posts.counter');
            Route::middleware(['auth:sanctum'])
                ->group(function ($router) {
                    $router->pattern('ids', '[0-9,]+');
                    Route::put('{id}/offline', 'offline')->name('scraper.posts.offline');
                    Route::put('{id}/repost', 'repost')->name('scraper.posts.repost');
                    Route::put('{id}', 'update')->name('scraper.posts.update');
                    //Route::post('new/{id}', 'update')->name('scraper.posts.update');
                    Route::delete('{ids}', 'destroy')->name('scraper.posts.destroy');
                });

            // listings - Email Address or Phone Number verification
            $router->pattern('field', 'email|phone');
            $router->pattern('token', '.*');
            Route::get('{id}/verify/resend/email', 'reSendEmailVerification');
            Route::get('{id}/verify/resend/sms', 'reSendPhoneVerification');
            Route::get('verify/{field}/{token?}', 'verification');
        });

// pictures
    Route::prefix('pictures')
        ->controller(PictureController::class)
        ->group(function ($router) {
            $router->pattern('id', '[0-9]+');

            Route::get('{id}', 'show')->name('scraper.pictures.show');
            Route::post('/', 'store')->name('scraper.pictures.store');
            Route::delete('{id}', 'destroy')->name('scraper.pictures.destroy');
            Route::post('reorder', 'reorder')->name('scraper.pictures.reorder'); // Bulk Update
        });
    Route::prefix('posts')
        ->controller(PictureController::class)
        ->group(function ($router) {
            $router->pattern('postId', '[0-9]+');
            Route::get('{postId}/pictures', 'index')->name('scraper.posts.pictures');
        });

// packages (promotion|subscription)
    Route::prefix('packages')
        ->controller(PackageController::class)
        ->group(function ($router) {
            $router->pattern('id', '[0-9]+');
            Route::get('promotion', 'index')->name('scraper.packages.promotion.index');
            Route::get('subscription', 'index')->name('scraper.packages.subscription.index');
            Route::get('{id}', 'show')->name('scraper.packages.show');
        });

// paymentMethods
    Route::prefix('paymentMethods')
        ->controller(PaymentMethodController::class)
        ->group(function ($router) {
            $router->pattern('id', '[0-9a-z]+');
            Route::get('/', 'index')->name('scraper.paymentMethods.index');
            Route::get('{id}', 'show')->name('scraper.paymentMethod.show');
        });

// payments (promotion|subscription)
    Route::prefix('payments')
        ->controller(PaymentController::class)
        ->group(function ($router) {
            Route::middleware(['auth:sanctum'])
                ->group(function ($router) {
                    // promotion
                    Route::prefix('promotion')
                        ->group(function ($router) {
                            Route::get('/', 'index')->name('scraper.payments.promotion.index');

                            Route::prefix('posts')
                                ->group(function ($router) {
                                    $router->pattern('postId', '[0-9]+');
                                    Route::get('{postId}/payments', 'index')->name('scraper.posts.payments');
                                });
                        });

                    // subscription
                    Route::prefix('subscription')
                        ->group(function ($router) {
                            Route::get('/', 'index')->name('scraper.payments.subscription.index');

                            Route::prefix('users')
                                ->group(function ($router) {
                                    $router->pattern('userId', '[0-9]+');
                                    Route::get('{userId}/payments', 'index')->name('scraper.users.payments');
                                });
                        });

                    // show
                    $router->pattern('id', '[0-9]+');
                    Route::get('{id}', 'show')->name('scraper.payments.show');
                });

            Route::post('/', 'store')->name('scraper.payments.store');
            Route::post('/auction-payment', 'storeAuctionPayment');
            Route::get('/check-quota', 'checkQuota');
        });

    Route::prefix('posts')
        ->controller(ContactController::class)
        ->group(function ($router) {
            $router->pattern('id', '[0-9]+');
            Route::post('{id}/report', 'sendReport')->name('scraper.posts.report');
        });

// languages
    Route::prefix('languages')
        ->controller(LanguageController::class)
        ->group(function ($router) {
            $router->pattern('code', '[^/]+');
            Route::get('/', 'index')->name('scraper.languages.index');
            Route::get('{code}', 'show')->name('scraper.languages.show');
        });

// settings
    Route::prefix('settings')
        ->controller(SettingController::class)
        ->group(function ($router) {
            $router->pattern('key', '[^/]+');
            Route::get('/', 'index')->name('scraper.settings.index');
            Route::get('{key}', 'show')->name('scraper.settings.show');
        });

// sections
    Route::prefix('sections')
        ->controller(SectionController::class)
        ->group(function ($router) {
            $router->pattern('method', '[^/]+');
            Route::get('/', 'index')->name('scraper.sections.index');
            Route::get('{method}', 'show')->name('scraper.sections.show');
        });



    Route::prefix('postAddLookup')
        ->controller(PostAddLookupController::class)
        ->group(function ($router) {
            Route::get('/', 'getFields');
        });
    Route::get('/download/inspection-report/{id}', [InspectionReportController::class, 'download']);
    Route::get('/inspection-report/status/{id}', [InspectionReportController::class, 'checkStatus']);

    Route::middleware('auth:sanctum')->post('/device-tokens', [DeviceTokenController::class, 'store']);
//Route::middleware('auth:sanctum')->get('/check-quota', [AuctionReportController::class, 'checkQuota']);
    Route::middleware('auth:sanctum')->post('/profile-email', [UserController::class, 'updateEmail']);

// fallback
// catch all routes where the path does not start with 'plugins'
// regex: ^(?!plugins).*$
    Route::any('{any}', function () {
        return response()->json([
            'success' => false,
            'message' => 'API endpoint not found.',
        ], 404);
    })->where('any', '^(?!plugins).*$')->name('scraper.any.other');

});
