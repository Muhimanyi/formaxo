<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AdminClientController;
use App\Http\Controllers\Auth\ClientAuthController;
use App\Http\Controllers\CategoryController;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\PlanController;

use App\Http\Controllers\PublicController;

Route::get('/media/{path}', function (string $path) {
    return response()->file(storage_path('app/public/' . $path));
})->where('path', '.*')->name('media.serve');

Route::get('/storage/{path}', function (string $path) {
    return response()->file(storage_path('app/public/' . $path));
})->where('path', '.*')->name('storage.serve');

Route::get('/', [PublicController::class, 'welcome'])->name('home');
Route::get('/formations', [FormationController::class, 'catalogue'])->name('formations.index');
Route::get('/formations/{formation:slug}', [FormationController::class, 'show'])->name('formations.show');

use App\Notifications\WelcomeNotification;
use App\Models\Client;

Route::get('/test-paypal', function () {
    $token = (new \App\Http\Controllers\PayPalController)->testToken();
    return '<pre>Token: ' . ($token ? 'OK ('.substr($token,0,20).'...)' : 'ECHEC') . '</pre>';
});

Route::get('/test-mail', function () {
    $client = Client::latest()->first();
    if ($client) {
        $client->notify(new WelcomeNotification());
        return "Le mail a été envoyé ! Vérifie Mailtrap.";
    }
    return "Aucun client trouvé en base de données.";
});




Route::get('/Client/register', [ClientAuthController::class, 'showRegister'])->name('client.register');
Route::post('/Client/register', [ClientAuthController::class, 'register']);
Route::get('/Client/login', [ClientAuthController::class, 'showLogin'])->name('client.login');
Route::post('/Client/login', [ClientAuthController::class, 'login']);
Route::post('/Client/logout', [ClientAuthController::class, 'logout'])->name('client.logout');

Route::get('/vip', [PublicController::class, 'vip'])->name('vip');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'contactSubmit']);

Route::get('/Admin/Messages', [\App\Http\Controllers\Admin\MessageController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('Admin.messages.index');
Route::patch('/Admin/Messages/{message}/read', [\App\Http\Controllers\Admin\MessageController::class, 'markAsRead'])
    ->middleware(['auth', 'verified'])->name('Admin.messages.read');
Route::delete('/Admin/Messages/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'destroy'])
    ->middleware(['auth', 'verified'])->name('Admin.messages.destroy');

Route::get('dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->prefix('Admin')->name('Admin.')->group(function () {
    Route::resource('Formations', FormationController::class);
    Route::resource('Categories', CategoryController::class);
    Route::resource('Plans', PlanController::class);

    // Gestion des Clients
    Route::get('/Clients', [AdminClientController::class, 'index'])->name('clients.index');
    Route::patch('/Clients/{client}/plan', [AdminClientController::class, 'updatePlan'])->name('clients.updatePlan');
    Route::post('/clients/{client}/formations', [AdminClientController::class, 'assignFormation'])->name('clients.assignFormation');
    Route::delete('/clients/{client}/formations/{formation}', [AdminClientController::class, 'removeFormation'])->name('clients.removeFormation');
});

Route::prefix('paypal')->name('paypal.')->group(function () {
    Route::get('/create-order', [\App\Http\Controllers\PayPalController::class, 'createOrder'])->name('create');
    Route::post('/capture-order', [\App\Http\Controllers\PayPalController::class, 'captureOrder'])->name('capture');
    Route::get('/create-plan-order', [\App\Http\Controllers\PayPalController::class, 'createPlanOrder'])->name('createPlan');
    Route::post('/capture-plan-order', [\App\Http\Controllers\PayPalController::class, 'capturePlanOrder'])->name('capturePlan');
});

require __DIR__ . '/settings.php';
