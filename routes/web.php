<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AbstractController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TopicCongressController;
use App\Http\Controllers\MembershipController;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\DashboardController;
use Mews\Captcha\CaptchaController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ModeController;
use App\Http\Controllers\ReminderLogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\InternalDataController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\UnsubscribedController;
use App\Http\Controllers\YesNoFromController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\Auth\SetPasswordController;
use App\Mail\TestMail;

Route::get('/', function () {
    return view('auth.register');
});

Route::get('captcha', 'Mews\Captcha\CaptchaController@getCaptcha')->name('captcha');


Route::get('/', [RegisterController::class, 'showRegistrationForm'])->name('register');


// Route::get('/dashboard', function () {
//     //return view('dashboard');
//     Route::resource('dashboard',DashboardController::class);
// })->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::resource('users', UserController::class)
->middleware(['auth', 'verified', 'role:admin'])
->names([
    'index' => 'users.index',
    'create' => 'users.create',
    'store' => 'users.store',
    'show' => 'users.show',
    'edit' => 'users.edit',
    'update' => 'users.update',
    'destroy' => 'users.destroy',
]);


// Manually define the export route
Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
Route::resource('events', EventController::class)
    ->middleware(['auth', 'verified', 'role:admin']);

Route::resource('topic_congress', TopicCongressController::class)
->middleware(['auth', 'verified', 'role:admin']);

Route::get('/registrations', [RegistrationController::class, 'index'])
->middleware(['auth', 'verified', 'role:admin'])
->name('registrations.index');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

//     Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
// Route::post('register', [RegisterController::class, 'register']);
});



Route::get('/test-email', function () {
    Mail::to('recipient@example.com')->send(new TestMail());
    return 'Email sent';
});

Route::get('/unsubscribed', [UnsubscribedController::class, 'index'])->middleware(['auth', 'verified', 'role:admin']);
Route::get('/unsubscribed/export', [UnsubscribedController::class, 'export'])->middleware(['auth', 'verified', 'role:admin'])->name('unsubscribed.export');
Route::get('/yes-no-form', [YesNoFromController::class, 'index'])->middleware(['auth', 'verified', 'role:admin']);
Route::get('/yes-no-form/export', [YesNoFromController::class, 'export'])->middleware(['auth', 'verified', 'role:admin'])->name('yes-no-form.export');

Route::resource('email-templates', EmailTemplateController::class)->middleware(['auth', 'verified', 'role:admin']);
Route::get('/reminder-logs', [ReminderLogController::class, 'index'])->middleware(['auth', 'verified', 'role:admin']);
//Route::get('registrations/{id}/invoice', [RegistrationController::class, 'generateInvoice'])->name('registrations.invoice');

Route::get('/sendinvoice/{id}', [RegistrationController::class, 'sendinvoice'])->middleware(['auth', 'verified', 'role:admin'])->name('sendinvoice');
Route::get('/sendreceipt/{id}', [RegistrationController::class, 'sendreceipt'])->middleware(['auth', 'verified', 'role:admin'])->name('sendreceipt');
Route::post('/registrations/update-status-invoice', [RegistrationController::class, 'updateStatusInvoice'])->name('registrations.updateStatusInvoice');

Route::post('/registrations/update-status-receipt', [RegistrationController::class, 'updateStatusReceipt'])->name('registrations.updateStatusReceipt');

Route::post('/update-status', [RegistrationController::class, 'paymentStatus'])->name('paymentStatus');


Route::get('registration/{id}/invoice', [RegistrationController::class, 'generateInvoice'])->middleware(['auth', 'verified', 'role:admin|user'])->name('registration.invoice');

Route::get('registration/{id}/receipt', [RegistrationController::class, 'generateReceipt'])->middleware(['auth', 'verified'])->name('registration.receipt');

Route::get('membership/{id}/invoice', [MembershipController::class, 'membergenerateInvoice'])->middleware(['auth', 'verified', 'role:admin'])->name('membership.invoice');

Route::get('membership/{id}/receipt', [MembershipController::class, 'membergeneratereceipt'])->middleware(['auth', 'verified', 'role:admin'])->name('membership.receipt');


Route::get('membership/{id}/certificate', [MembershipController::class, 'membergenerateCertificate'])->middleware(['auth', 'verified'])->name('membership.certificate');

Route::post('/registrations/save', [RegistrationController::class, 'save'])->name('registrations.save');
Route::get('/registration/{id}', [RegistrationController::class, 'create'])->name('registration');
Route::get('/setstatus/{id}', [AbstractController::class, 'setstatus'])->name('setstatus');
Route::post('/abstracts/update-status', [AbstractController::class, 'updateStatus'])->name('abstracts.updateStatus');


Route::resource('modes', ModeController::class);
Route::post('/registration', [RegistrationController::class, 'store'])->name('registration.store');

Route::get('abstracts', [AbstractController::class,'index'])->middleware(['auth', 'verified', 'role:admin'])->name('abstracts.index');
Route::get('/abstracts/export', [AbstractController::class, 'export'])->middleware(['auth', 'verified', 'role:admin'])->name('abstracts.export');
Route::get('/registrations/export', [RegistrationController::class, 'export'])->middleware(['auth', 'verified', 'role:admin'])->name('registrations.export');
Route::get('/events/{event}/download-email-banner', [EventController::class, 'downloadEmailBanner'])->middleware(['auth', 'verified', 'role:admin'])->name('events.downloadEmailBanner');
Route::get('/events/{event}/download-invitation-banner', [EventController::class, 'downloadInvitationBanner'])->middleware(['auth', 'verified', 'role:admin'])->name('events.downloadInvitationBanner');
Route::get('/events/{id}/edit', [EventController::class, 'edit'])->middleware(['auth', 'verified', 'role:admin'])->name('events.edit');
Route::put('/events/{id}', [EventController::class, 'update'])->middleware(['auth', 'verified', 'role:admin'])->name('events.update');
Route::resource('themes', ThemeController::class)->middleware(['auth', 'verified', 'role:admin']);
Route::get('captcha', [CaptchaController::class, 'getCaptcha']);
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);
Route::get('/abstract/submit/{token}', [AbstractController::class, 'showSubmissionForm'])->name('abstract.submit');
Route::get('/abstract/resubmit/{token}', [AbstractController::class, 'resubmit'])->name('abstract.resubmit');
Route::get('abstract/thankyou/{registernumber}/{event_id}', [AbstractController::class, 'thankYou'])->name('abstract.thankyou');
Route::get('abstract/resubmitconfirmation/{registernumber}/{event_id}/{token}', [AbstractController::class, 'resubmitconfirmation'])->name('abstract.resubmitconfirmation');
Route::post('/abstract/submit', [AbstractController::class, 'store'])->name('abstract.store');
Route::post('/abstract/resubmit', [AbstractController::class, 'storere'])->name('abstract.storere');
Route::get('/download/{type}/{id}', [AbstractController::class, 'downloadFile'])->name('download.file');
Route::get('/invitation/{id}', [AbstractController::class, 'generateInvitationLetter'])->name('invitation.generate');
Route::post('/get-topics', [AbstractController::class, 'getTopics'])->name('get.topics');
Route::post('/get-events', [AbstractController::class, 'getEvents'])->name('get.events');
Route::post('/get-themes', [AbstractController::class, 'getThemes'])->name('get.themes');
Route::get('/page/{slug}', [PageController::class, 'show']);

// Route::get('/check-php-config', function () {
//     echo 'upload_max_filesize: ' . ini_get('upload_max_filesize') . '<br>';
//     echo 'post_max_size: ' . ini_get('post_max_size') . '<br>';
//     echo 'max_execution_time: ' . ini_get('max_execution_time') . '<br>';
//     echo 'memory_limit: ' . ini_get('memory_limit') . '<br>';
// });

Route::get('/membership', [MembershipController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('membership.index');

Route::view('/test', 'test');

Route::get('/nomination', [MembershipController::class, 'nomination'])->middleware(['auth', 'verified', 'role:admin'])->name('membership.nomination');
Route::post('/update-due-date', [RegistrationController::class, 'updateDueDate'])->middleware(['auth', 'verified', 'role:admin'])->name('updateDueDate');
Route::get('/membership/export', [MembershipController::class, 'export'])->middleware(['auth', 'verified', 'role:admin'])->name('membership.export');
Route::get('/membership/exportnomination', [MembershipController::class, 'exportnomination'])->name('membership.exportnomination');
Route::get('/membership-form', [MembershipController::class, 'membershipForm'])->name('membership.form');
Route::get('/nomination-form', [MembershipController::class, 'nominationForm'])->name('nomination.form');
Route::post('/membership-form', [MembershipController::class, 'storeMembershipForm'])->name('membership.form.store');
Route::post('/nomination-form', [MembershipController::class, 'storeNominationForm'])->name('nomination.form.store');
Route::delete('/membership/{id}', [MembershipController::class, 'destroy'])->middleware(['auth', 'verified'])->name('membership.destroy');
Route::delete('/nomination/{id}', [MembershipController::class, 'destroynomination'])->middleware(['auth', 'verified'])->name('membership.destroynomination');
Route::get('/membership/setstatusmembership/{id}', [MembershipController::class, 'setstatusmembership'])->middleware(['auth', 'verified'])->name('membership.setstatusmembership');
Route::post('/membership/update-status', [MembershipController::class, 'updateStatus'])->middleware(['auth', 'verified'])->name('membership.updateStatus');
Route::get('/membership/sendcertificate/{id}', [MembershipController::class, 'sendcertificate'])->middleware(['auth', 'verified'])->name('membership.sendcertificate');
Route::post('/membership/updatecertificate', [MembershipController::class, 'updatecertificate'])->middleware(['auth', 'verified'])->name('membership.updatecertificate');
Route::get('/membership/sendReceipt/{id}', [MembershipController::class, 'sendReceipt'])->middleware(['auth', 'verified'])->name('membership.sendReceipt');
Route::post('/membership/update-receipt', [MembershipController::class, 'updateReceipt'])->middleware(['auth', 'verified'])->name('membership.updateReceipt');

// routes/api.phpRoute::get('/user/{id}', [UserController::class, 'show']);

Route::get('/proposals', [ProposalController::class, 'index'])->name('proposals.index');
Route::get('/proposal', [ProposalController::class, 'create'])->name('proposals.create');
Route::post('/proposal', [ProposalController::class, 'store'])->name('proposals.store');

Route::get('/internal-data', [InternalDataController::class, 'index'])->middleware(['auth', 'verified', 'role:admin'])->name('internal.index');
Route::get('/internal-data/{Email}', [InternalDataController::class, 'edit'])->middleware(['auth', 'verified', 'role:admin'])->name('internal.edit');
Route::put('/internal-data/{Email}', [InternalDataController::class, 'update'])->middleware(['auth', 'verified', 'role:admin'])->name('internal.update');
Route::get('/internal-data-search', [InternalDataController::class, 'search'])->middleware(['auth', 'verified', 'role:admin'])->name('internal.search');
Route::get('/internal-data-export', [InternalDataController::class, 'export'])->middleware(['auth', 'verified', 'role:admin'])->name('internal.export');

// Invoice routes
Route::get('/invoices', [StripeController::class, 'invoices'])->name('stripe.invoices');
Route::get('/invoice/{register}', [StripeController::class, 'viewInvoice'])->name('stripe.invoices.view');
Route::get('/invoices-search', [StripeController::class, 'searchInvoice'])->name('stripe.invoices.search');

// Payment processing
Route::post('/create-checkout-session/{register}', [StripeController::class, 'createCheckoutSession'])
     ->name('stripe.create-checkout-session');
Route::post('/stripe/checkout/{register}',[StripeController::class, 'createCheckoutSession'])->name('stripe.create-checkout-session');

Route::get('/payment-success/{register}', [StripeController::class, 'paymentSuccess'])
     ->name('payment.success');
Route::get('/payment-cancel/{register}', [StripeController::class, 'paymentCancel'])
     ->name('payment.cancel');

// Webhook
// Route::post('/stripe/webhook', [StripeController::class, 'handleWebhook']);
Route::get('/user-abstracts-index', [AbstractController::class,'userAbstractIndex'])->middleware(['auth', 'verified'])->name('user.abstract.index');
Route::get('/user-abstract', [AbstractController::class, 'userAbstract'])->middleware(['auth', 'verified'])->name('user.abstract.submission');
Route::post('/user-abstract-store', [AbstractController::class, 'userAbstractStore'])->middleware(['auth', 'verified'])->name('user.abstract.store');


Route::get('/abstract/edit/{id}', [AbstractController::class, 'userAbstractEdit'])->name('abstract.edit');

Route::post('/abstract/{id}/update', [AbstractController::class, 'userAbstractUpdate'])->name('abstract.update');

Route::get('/congress-registration', [RegistrationController::class, 'congressRagistration'])->middleware(['auth', 'verified'])->name('user.congress.index');
Route::post('/congress-registration-store', [RegistrationController::class, 'congressRegistrationStore'])->middleware(['auth', 'verified'])->name('user.congress.store');
Route::get('/registrations/{id}/details', [RegistrationController::class, 'details'])->name('registrations.details');
Route::get('/research-fields/{subjectAreaId}', [AbstractController::class, 'getResearchFields']);
Route::get('/research-directions/{fieldId}', [AbstractController::class, 'getResearchDirections']);
Route::get('/certificate/download/{id}', [CertificateController::class, 'download'])->name('certificate.download');

Route::get('/certificate', [CertificateController::class, 'index'])->name('certificate.index');
Route::get('/certificate-search', [CertificateController::class, 'searchCertificate'])->name('certificate.search');

//Route::get('/abstracts/{id}/export', [AbstractController::class, 'exportWord']);

Route::get('/abstracts/{id}/export', [AbstractController::class, 'exportWord'])->name('abstracts.exportfile');

Route::get('/set-password', [SetPasswordController::class, 'showSetPasswordForm'])->name('password.set');
Route::post('/set-password', [SetPasswordController::class, 'setPassword'])->name('password.set.post');
Route::put('/abstracts/{id}/revoke', [AbstractController::class, 'revoke'])->name('abstract.revoke');
Route::post('/membership/submit', [MembershipFormController::class, 'store'])->name('membership.store');
Route::get('/membership/confirmation/{reference_id}', [MembershipFormController::class, 'confirmation'])->name('membership.confirmation');
Route::post('/bank-transfer', [StripeController::class, 'storeBankTransfer'])->name('bank-transfer.store');
Route::get('/bank-receipt/{id}',[RegistrationController::class, 'bankReceipt'])->name('registration.bankReceipt');

require __DIR__.'/auth.php';