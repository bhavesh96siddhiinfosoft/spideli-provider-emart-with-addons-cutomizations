<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('lang/change', [App\Http\Controllers\LangController::class, 'change'])->name('changeLang');

Route::post('setToken', [App\Http\Controllers\Auth\AjaxController::class, 'setToken'])->name('setToken');
Route::get('register', function () {
    return view('auth.register');
})->name('register');
Route::get('register/phone', function () {
    return view('auth.phone_register');
})->name('register.phone');

Route::post('setSubcriptionFlag', [App\Http\Controllers\Auth\AjaxController::class, 'setSubcriptionFlag'])->name('setSubcriptionFlag');

Route::get('subscription-plan', [App\Http\Controllers\SubscriptionController::class, 'show'])->name('subscription-plan.show');
Route::get('subscription-plan/checkout/{id}/{sectionId}', [App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('subscription-plans.checkout');
Route::post('payment-proccessing', [App\Http\Controllers\SubscriptionController::class, 'orderProccessing'])->name('payment-proccessing');

Route::get('pay-subscription', [App\Http\Controllers\SubscriptionController::class, 'proccesstopay'])->name('pay-subscription');
Route::post('order-complete', [App\Http\Controllers\SubscriptionController::class, 'orderComplete'])->name('order-complete');
Route::post('process-stripe', [App\Http\Controllers\SubscriptionController::class, 'processStripePayment'])->name('process-stripe');
Route::post('process-paypal', [App\Http\Controllers\SubscriptionController::class, 'processPaypalPayment'])->name('process-paypal');
Route::post('razorpaypayment', [App\Http\Controllers\SubscriptionController::class, 'razorpaypayment'])->name('razorpaypayment');
Route::post('process-mercadopago', [App\Http\Controllers\SubscriptionController::class, 'processMercadoPagoPayment'])->name('process-mercadopago');

Route::get('success', [App\Http\Controllers\SubscriptionController::class, 'success'])->name('success');
// #92 MyCoolPay: the customer comes back here (forwarded by the website's MyCoolPay return page).
Route::get('mycoolpay/return/{result}', [App\Http\Controllers\MyCoolPayController::class, 'back'])->where('result', 'success|cancel|failure')->name('mycoolpay.return');
// #92 MyPVIT: the customer comes back here (forwarded by the website's /mypvit/return, after its /mypvit/handoff).
Route::get('mypvit/return/{result}', [App\Http\Controllers\MyPVitController::class, 'back'])->where('result', 'success|failure')->name('mypvit.return');
// #92 Sebpay: this panel's return page, sent to Sebpay with each payment.
Route::get('sebpay/{country}/return', [App\Http\Controllers\SebpayController::class, 'back'])->where('country', 'cm|gn')->name('sebpay.return');
// F78 Wave: this panel's return page, sent to Wave with each plan payment (Wave's webhook goes to the website).
Route::get('wave/return', [App\Http\Controllers\WaveController::class, 'back'])->name('wave.return');
// F78 Kratos Pay: the owner chooses a card or Mobile Money on this panel's page; the return page (the webhook goes to the website).
Route::get('kratos/pay', [App\Http\Controllers\KratosPayController::class, 'choose'])->name('kratos.pay');
Route::post('kratos/pay', [App\Http\Controllers\KratosPayController::class, 'pay'])->middleware('throttle:20,1')->name('kratos.pay.submit');
Route::get('kratos/return', [App\Http\Controllers\KratosPayController::class, 'back'])->name('kratos.return');
Route::get('kratos/cancel', [App\Http\Controllers\KratosPayController::class, 'cancel'])->name('kratos.cancel');
// #92 PI-SPI: this panel's page for the owner's alias, then the status check.
Route::get('pispi/pay', [App\Http\Controllers\PiSpiController::class, 'pay'])->name('pispi.pay');
Route::post('pispi/request', [App\Http\Controllers\PiSpiController::class, 'request'])->middleware('throttle:20,1')->name('pispi.request');
Route::get('pispi/status', [App\Http\Controllers\PiSpiController::class, 'status'])->middleware('throttle:60,1')->name('pispi.status');
Route::get('pispi/cancel', [App\Http\Controllers\PiSpiController::class, 'cancel'])->name('pispi.cancel');
Route::get('failed', [App\Http\Controllers\SubscriptionController::class, 'failed'])->name('failed');
Route::get('notify', [App\Http\Controllers\SubscriptionController::class, 'notify'])->name('notify');

Auth::routes();

Route::middleware(['check.subscription'])->group(function () {

Route::get('my-subscriptions', [App\Http\Controllers\MySubscriptionsController::class, 'index'])->name('my-subscriptions');
Route::get('my-subscription/show/{id}', [App\Http\Controllers\MySubscriptionsController::class, 'show'])->name('my-subscription.show');

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');

Route::get('/users', [App\Http\Controllers\HomeController::class, 'users'])->name('users');

Route::get('/services', [App\Http\Controllers\ServiceController::class, 'index'])->name('services');
Route::get('/services/create', [App\Http\Controllers\ServiceController::class, 'create'])->name('services.create');
Route::get('/services/edit/{id}', [App\Http\Controllers\ServiceController::class, 'edit'])->name('services.edit');

Route::get('/bookings', [App\Http\Controllers\BookingController::class, 'index'])->name('bookings');
Route::get('/bookings/edit/{id}', [App\Http\Controllers\BookingController::class, 'edit'])->name('bookings.edit');
Route::get('/bookings/print/{id}', [App\Http\Controllers\BookingController::class, 'print'])->name('bookings.print');
Route::post('order-status-notification', [App\Http\Controllers\BookingController::class, 'sendNotification'])->name('order-status-notification');

Route::get('/workers', [App\Http\Controllers\WorkersController::class, 'index'])->name('workers');
Route::get('/workers/create', [App\Http\Controllers\WorkersController::class, 'create'])->name('workers.create');
Route::get('/workers/edit/{id}', [App\Http\Controllers\WorkersController::class, 'edit'])->name('workers.edit');
Route::get('/workers/documents/{id}', [App\Http\Controllers\WorkersController::class, 'documents'])->name('workers.documents');

Route::get('/coupons', [App\Http\Controllers\CouponController::class, 'index'])->name('coupons');
Route::get('/coupons/create', [App\Http\Controllers\CouponController::class, 'create'])->name('coupons.create');
Route::get('/coupons/edit/{id}', [App\Http\Controllers\CouponController::class, 'edit'])->name('coupons.edit');

// #114: subscriptions the provider sells to their clients (plans; subscribers and payments read-only)
// The provider's own documents (user, 23 Dec), reviewed in the admin
Route::get('/documents', [App\Http\Controllers\ProviderDocumentController::class, 'index'])->name('documents');
Route::get('/client-subscriptions', [App\Http\Controllers\ClientSubscriptionController::class, 'index'])->name('client-subscriptions');
Route::get('/client-subscriptions/create', [App\Http\Controllers\ClientSubscriptionController::class, 'create'])->name('client-subscriptions.create');
Route::get('/client-subscriptions/edit/{id}', [App\Http\Controllers\ClientSubscriptionController::class, 'edit'])->name('client-subscriptions.edit');
Route::get('/client-subscriptions/subscribers', [App\Http\Controllers\ClientSubscriptionController::class, 'subscribers'])->name('client-subscriptions.subscribers');
Route::get('/client-subscriptions/payments', [App\Http\Controllers\ClientSubscriptionController::class, 'payments'])->name('client-subscriptions.payments');

Route::get('/wallettransaction', [App\Http\Controllers\TransactionController::class, 'index'])->name('wallettransaction');

Route::get('/users/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('user.profile');

Route::get('forgot-password', [App\Http\Controllers\Auth\LoginController::class, 'forgotPassword'])->name('forgot-password');

Route::get('/payouts', [App\Http\Controllers\PayoutsController::class, 'index'])->name('payouts');

Route::get('/payouts/create', [App\Http\Controllers\PayoutsController::class, 'create'])->name('payouts.create');

Route::post('send-email', [App\Http\Controllers\SendEmailController::class, 'sendMail'])->name('sendMail');

Route::get('withdraw-method', [App\Http\Controllers\WithdrawMethodController::class, 'index'])->name('withdraw-method');
Route::get('withdraw-method/add', [App\Http\Controllers\WithdrawMethodController::class, 'create'])->name('withdraw-method.create');

Route::post('store-firebase-service', [App\Http\Controllers\HomeController::class,'storeServiceFile'])->name('storeServiceFile');
});
