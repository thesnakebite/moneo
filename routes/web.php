<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\BudgetChatController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TicketScanController;
use App\Http\Controllers\UpdatePasswordController;
use App\Http\Controllers\UpdateProfileController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return Inertia::render('Home');
})->name('home');

// Auth and Register
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LogoutController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Email verification
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    Inertia::flash('success', '¡Cuenta verificada con éxito! Ya puedes gestionar tus proyectos.');
    
    return redirect()->route('dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::get('/email/verify', function () {
    return Inertia::render('Auth/VerifyEmail');
})->middleware('auth')->name('verification.notice');

Route::post('/email/verification-notification', function (Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return redirect()->route('dashboard');
    }
    $request->user()->sendEmailVerificationNotification();

    return Inertia::flash('success', 'Se ha reenviado el correo de verificación.')->back();
})->middleware(['auth', 'throttle:6,1'])->name('verification-send');

Route::get('/auth/forgot-password', [ForgotPasswordController::class, 'index'])->name('forgot.password');
Route::post('/auth/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');

Route::get('/auth/reset-password/{token}', [ResetPasswordController::class, 'index'])->name('password.reset');
Route::post('/auth/reset-password', [ResetPasswordController::class, 'store'])->name('password.reset.update');

Route::get('/dashboard', [BudgetController::class, 'index'] )->name('dashboard');

Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/profile', [UpdateProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [UpdateProfileController::class, 'update'])->name('profile.update');
    Route::post('/avatar', [UpdateProfileController::class, 'updateAvatar'])->name('avatar.update');
    Route::get('/verify-email', [UpdateProfileController::class, 'verifyEmailNotice'])->name('verify-email');
    Route::delete('/account', [UpdateProfileController::class, 'destroy'])->name('account.destroy');
    Route::get('/account/delete', [UpdateProfileController::class, 'confirmDelete'])->name('account.delete');
    Route::get('/password', [UpdatePasswordController::class, 'edit'])->name('password');
    Route::put('/password', [UpdatePasswordController::class, 'update'])->name('password.update');
});

Route::prefix('budgets')->name('budgets.')->group(function () {
    Route::get('/create', [BudgetController::class, 'create'])->name('create');
    Route::post('/store', [BudgetController::class, 'store'])->name('store');
    Route::get('/{budget}/edit', [BudgetController::class, 'edit'])->name('edit');
    Route::get('/{budget}', [BudgetController::class, 'show'])->name('show');
    Route::put('/{budget}', [BudgetController::class, 'update'])->name('update');
    Route::delete('/{budget}', [BudgetController::class, 'destroy'])->name('destroy');
    Route::post('/{budget}/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::put('/{budget}/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/{budget}/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::patch('/{budget}/expenses/{expense}/restore', [ExpenseController::class, 'restore'])->name('expenses.restore')->withTrashed();
    Route::patch('/{budget}/restore', [BudgetController::class, 'restore'])->name('restore')->withTrashed();
    Route::delete('/{budget}/force', [BudgetController::class, 'forceDelete'])->name('force-delete')->withTrashed();

    Route::post('/{budget}/chat', [BudgetChatController::class, 'store'])->name('chat');
    Route::post('/{budget}/scan-ticket', [TicketScanController::class, 'store'])->name('scan-ticket');
});

Route::get('/billing', [BillingController::class, 'index'])->name('billing');
Route::post('/billing/checkout/{plan}', [BillingController::class, 'checkout'])
    ->name('subscription.checkout')
    ->whereIn('plan', ['monthly', 'yearly']);
Route::get('/billing/success', [BillingController::class, 'success'])->name('billing.success');
Route::get('/billing/cancel', [BillingController::class, 'cancel'])->name('billing.cancel');

Route::get('/subscription', [SubscriptionController::class, 'show'])->name('subscription.manage');
Route::get('/subscription/preview-swap/{plan}', [SubscriptionController::class, 'previewSwap'])
    ->name('subscription.preview-swap');
Route::post('/subscription/swap/{plan}', [SubscriptionController::class, 'swap'])->name('subscription.swap');
Route::post('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
Route::post('/subscription/resume', [SubscriptionController::class, 'resume'])->name('subscription.resume');
Route::get('/subscription/invoices', [SubscriptionController::class, 'invoices'])->name('subscription.invoices');
// Footer
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/about', fn () => Inertia::render('About'))->name('about');
Route::get('/privacy', fn () => Inertia::render('Legal/Privacy'))->name('legal.privacy');
