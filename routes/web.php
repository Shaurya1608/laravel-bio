<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FrontController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\BulkEmailController;
use App\Http\Controllers\PHPMailerController;
use App\Http\Controllers\SponsorshipController;
use App\Http\Controllers\RazorpayWebhookController;
use App\Http\Controllers\CouponController;

Route::get('/clear-cache', [ServiceController::class, 'clearCache']);
$oldRoutes = ['/index.html', '/about-us', '/start'];

foreach ($oldRoutes as $route) {
    Route::get($route, fn() => redirect('/'));
}
Route::any('/package',[FrontController::class,'package'])->name('package');
Route::get('/thankyou', [FrontController::class, 'thankyou'])->name('thankyou');

Route::post('/razorpay/create-order', [SponsorshipController::class, 'createOrder']);
Route::post('/razorpay/create-order-temp', [SponsorshipController::class, 'createOrderTemp']);
Route::post('/save-sponsorship', [SponsorshipController::class, 'storeSponsor']);

Route::post('/razorpay-webhook', [RazorpayWebhookController::class, 'handle']);
Route::post('/purchase-package', [FrontController::class, 'purchasePackage'])
    ->name('purchase.package');
Route::any('/send-sample-template',[FrontController::class,'sendSampleTemplate']);
Route::any('/buy-package/{id}',[FrontController::class,'buyPackage']);
Route::any('/sample-template',[FrontController::class,'sampleTemplate']);
Route::any('/media-kit',[FrontController::class,'mediaKit']);
Route::any('/',[FrontController::class,'index']);
Route::any('/new-homepage',[FrontController::class,'new_homepage']);
Route::any('/test-page',[FrontController::class,'testPage']);
Route::any('/delegate-access',[FrontController::class,'delegate_access']);
Route::any('/sponsor-access',[FrontController::class,'sponsor_access']);
Route::any('/exhibition-access',[FrontController::class,'exhibition_access']);
Route::any('/exhibition-access-test',[FrontController::class,'exhibition_access_test']);
Route::any('/home-page-new',[FrontController::class,'indexNew']);
Route::any('/home-page-shiva',[FrontController::class,'indexShiva']);
Route::any('/home',[FrontController::class,'index']);
Route::any('/home-new',[FrontController::class,'index_new']);
Route::any('/multi',[FrontController::class,'multi']);
Route::any('/multi-new',[FrontController::class,'multi_new']);
Route::any('/contact-us',[FrontController::class,'contact_us']);

Route::any('/refund-policy',[FrontController::class,'refund_policy']);
Route::any('/privacy-policy',[FrontController::class,'privacy_policy']);
Route::any('/cookies-policy',[FrontController::class,'cookies_policy']);
Route::any('/term-and-condition',[FrontController::class,'term_and_condition']);

Route::any('/admin',[AdminController::class,'login']);
Route::any('/logout',[AdminController::class,'logout']);

Route::prefix('admin')->middleware(['authcheck'])->group(function () {
    Route::post('/business-users/delete', [SponsorshipController::class, 'deleteBusinessUser']);
    Route::any('/create-template',[AdminController::class,'create_template']);
    Route::any('/floor-check',                [AdminController::class, 'floor_check']);                  // already exists — shown for context
    Route::post('/floor-check/update-status', [AdminController::class, 'floor_check_update_status']);   // single row status change
    Route::post('/floor-check/bulk-status',   [AdminController::class, 'floor_check_bulk_status']);     // bulk status change
    Route::post('/floor-check/delete',        [AdminController::class, 'floor_check_delete']);          // delete a stall
    Route::any('/new-bulk-email',[AdminController::class,'new_bulk_email']);
    Route::post('/send-sample-email',[AdminController::class,'send_sample_email']);
    Route::any('/dashboard',[AdminController::class,'dashboard']);
    Route::any('/activity-log',[AdminController::class,'logs_activity']);
    Route::any('contact-list', [AdminController::class,'contact_us']);
    Route::any('user-management', [UserController::class,'index']);
    Route::any('role-management', [UserController::class,'role_index']);

    Route::any('/task-management',[AdminController::class,'task_management']);

    Route::any('settings', [ServiceController::class,'setting_index']);

    Route::any('bulk-email', [BulkEmailController::class,'index']);

    Route::post('/send-bulk-email', [PHPMailerController::class, 'sendBulkEmail']);
    Route::get('/sponsors', [SponsorshipController::class, 'index']);
    Route::get('/delegate-users', [SponsorshipController::class, 'showPasses']);
    Route::get('/exhibition-users', [SponsorshipController::class, 'showExhibition']);
    Route::get('/business-users', [SponsorshipController::class, 'showMeeting']);

    Route::any('/coupons-management', [CouponController::class, 'index'])->name('coupons.generate');
    Route::post('/store-coupon', [CouponController::class, 'store'])->name('admin.coupons.store');
    Route::post('/toggle', [CouponController::class, 'toggle'])->name('admin.coupons.toggle');
    Route::post('/delete', [CouponController::class, 'delete'])->name('admin.coupons.delete');
    Route::post('/pass-sponsorship/delete', [SponsorshipController::class, 'deletePassSponsorship']);
    Route::post('/sponsorship/delete', [SponsorshipController::class, 'deleteSponsorship']);

});
Route::post('/saveLeadStep1', [SponsorshipController::class, 'saveLeadStep1']);
Route::post('/validate-coupon', [CouponController::class, 'validateCoupon']);

Route::post('/store2', [SponsorshipController::class, 'store2']);
Route::post('/store2New',[SponsorshipController::class,'store2New']);
Route::any('/ckeditor-image-upload',[AdminController::class,'ckeditor_image_upload']);
Route::any('/{seg}', [FrontController::class,'comming_soon']);
