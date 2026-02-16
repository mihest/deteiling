<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManagerProfileController;
use App\Http\Controllers\MasterProfileController;
use App\Http\Controllers\ContentManagerProfileController;
use App\Http\Controllers\AdminProfileController;

// Публичные страницы - Vue SPA
Route::get('/', function () {
    return view('spa');
})->name('home');

// Личные кабинеты - Blade шаблоны (требуют авторизации)
Route::get('/profile', "App\Http\Controllers\ProfileController@index")->middleware('auth')->name('profile');
Route::get('/profile/cars', "App\Http\Controllers\ProfileController@cars")->middleware('auth')->name('profile.cars');
Route::get('/profile/bonuses', "App\Http\Controllers\ProfileController@bonuses")->middleware('auth')->name('profile.bonuses');
Route::get('/profile/bonus_program', "App\Http\Controllers\ProfileController@bonus_program")->middleware('auth')->name('profile.bonus_program');
Route::get('/profile/reviews', "App\Http\Controllers\ProfileController@reviews")->middleware('auth')->name('profile.reviews');
Route::post('/profile/reviews', "App\Http\Controllers\ProfileController@storeReview")->middleware('auth')->name('profile.reviews.store');
Route::get('/profile/documents', "App\Http\Controllers\ProfileController@documents")->middleware('auth')->name('profile.documents');
Route::get('/profile/settings', "App\Http\Controllers\ProfileController@settings")->middleware('auth')->name('profile.settings');

// Обновление настроек профиля
Route::post('/profile/settings/profile', "App\Http\Controllers\ProfileController@updateProfile")
    ->middleware('auth')
    ->name('profile.settings.profile');

// Смена пароля
Route::post('/profile/settings/password', "App\Http\Controllers\ProfileController@updatePassword")
    ->middleware('auth')
    ->name('profile.settings.password');

// Обновление аватара
Route::post('/profile/settings/avatar', "App\Http\Controllers\ProfileController@updateAvatar")
    ->middleware('auth')
    ->name('profile.settings.avatar');

// Личный кабинет менеджера по заявкам
Route::middleware('auth')
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {
        Route::get('/', [ManagerProfileController::class, 'overview'])->name('overview');
        Route::get('/schedule', [ManagerProfileController::class, 'schedule'])->name('schedule');
        Route::get('/orders', [ManagerProfileController::class, 'orders'])->name('orders');
        Route::get('/documents', [ManagerProfileController::class, 'documents'])->name('documents');
        Route::get('/reports', [ManagerProfileController::class, 'reports'])->name('reports');
        Route::get('/settings', [ManagerProfileController::class, 'settings'])->name('settings');
        Route::post('/orders/{order}/assign-master', [ManagerProfileController::class, 'assignMaster'])->name('orders.assignMaster');
        Route::post('/orders/{order}/reject', [ManagerProfileController::class, 'rejectOrder'])->name('orders.reject');
        Route::post('/orders/{order}/reschedule', [ManagerProfileController::class, 'reschedule'])->name('orders.reschedule');
    });

// Личный кабинет мастера
Route::middleware('auth')
    ->prefix('master')
    ->name('master.')
    ->group(function () {
        Route::get('/', [MasterProfileController::class, 'overview'])->name('overview');
        Route::get('/schedule', [MasterProfileController::class, 'schedule'])->name('schedule');
        Route::get('/orders', [MasterProfileController::class, 'orders'])->name('orders');
        Route::get('/documents', [MasterProfileController::class, 'documents'])->name('documents');
        Route::get('/settings', [MasterProfileController::class, 'settings'])->name('settings');
        Route::get('/orders/{order}/comments', [MasterProfileController::class, 'comments'])->name('orders.comments');
        Route::post('/orders/{order}/comments', [MasterProfileController::class, 'storeComment'])->name('orders.comments.store');
        Route::post('/orders/{order}/complete', [MasterProfileController::class, 'completeOrder'])->name('orders.complete');
    });

// Личный кабинет менеджера по контенту
Route::middleware('auth')
    ->prefix('content-manager')
    ->name('contentmanager.')
    ->group(function () {
        Route::get('/', [ContentManagerProfileController::class, 'overview'])->name('overview');
        Route::get('/news', [ContentManagerProfileController::class, 'news'])->name('news');
        Route::get('/portfolio', [ContentManagerProfileController::class, 'portfolio'])->name('portfolio');
        Route::get('/reviews', [ContentManagerProfileController::class, 'reviews'])->name('reviews');
        Route::post('/reviews/{feedback}/approve', [ContentManagerProfileController::class, 'approveReview'])->name('reviews.approve');
        Route::post('/reviews/{feedback}/reject', [ContentManagerProfileController::class, 'rejectReview'])->name('reviews.reject');
        Route::get('/services', [ContentManagerProfileController::class, 'services'])->name('services');
        Route::get('/contacts', [ContentManagerProfileController::class, 'contacts'])->name('contacts');
        Route::get('/advantages', [ContentManagerProfileController::class, 'advantages'])->name('advantages');
        Route::get('/settings', [ContentManagerProfileController::class, 'settings'])->name('settings');
    });

// Личный кабинет системного администратора
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminProfileController::class, 'overview'])->name('overview');
        Route::get('/employees', [AdminProfileController::class, 'employees'])->name('employees');
        Route::get('/access', [AdminProfileController::class, 'access'])->name('access');
        Route::get('/backup', [AdminProfileController::class, 'backup'])->name('backup');
        Route::get('/logs', [AdminProfileController::class, 'logs'])->name('logs');
        Route::post('/employees', [AdminProfileController::class, 'storeEmployee'])->name('employees.store');
        Route::put('/employees/{user}', [AdminProfileController::class, 'updateEmployee'])->name('employees.update');
    });

// Работа с автомобилями (AJAX: добавить / обновить / удалить)
Route::post('/profile/cars', "App\Http\Controllers\ProfileController@storeCar")
    ->middleware('auth')
    ->name('profile.cars.store');
Route::put('/profile/cars/{auto}', "App\Http\Controllers\ProfileController@updateCar")
    ->middleware('auth')
    ->name('profile.cars.update');
Route::delete('/profile/cars/{auto}', "App\Http\Controllers\ProfileController@destroyCar")
    ->middleware('auth')
    ->name('profile.cars.destroy');

// Запись на услуги (новый заказ) и занятые слоты
Route::get('/profile/orders/occupied', "App\Http\Controllers\ProfileController@getOccupiedSlots")
    ->middleware('auth')
    ->name('orders.occupied');
Route::post('/profile/orders', "App\Http\Controllers\ProfileController@storeOrder")
    ->middleware('auth')
    ->name('orders.store');

Auth::routes();

// Vue-страницы логина/регистрации должны открываться внутри SPA,
// но POST-обработчики остаются стандартными из Auth::routes().
Route::view('/login', 'spa')->name('login');
Route::view('/register', 'spa')->name('register');

Route::get('/hash', function () {
    return Hash::make('asdasd');
});

// Catch-all для публичных страниц Vue SPA (должен быть в конце)
// Исключаем API роуты, статические файлы и роуты личных кабинетов
Route::get('/{any}', function () {
    return view('spa');
})->where('any', '^(?!api|admin|manager|master|content-manager|profile|hash).*$');
