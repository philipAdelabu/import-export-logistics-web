<?php
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/admin', function (){
   return "hello";
});

Route::get('/dashboard', function (){
   return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::controller(AdminController::class)->group(function (){
    Route::get('/admin/dashboard', 'index')->name('admin.dashboard');
    Route::get('/admin/settings', 'settings')->name('admin.settings');
    Route::post('/admin/update-profile', 'updateProfile')->name('admin.updateProfile');
    Route::post('/admin/change-password', 'changePassword')->name('admin.changePassword');
    Route::get('/admin/logout', 'logout')->name('admin.logout');
    Route::get('/admin/users', 'listUsers')->name('admin.users');
    Route::get('/admin/users/{id}', 'viewUser')->name('admin.viewUser');
    Route::get('/admin/reports', 'generateReports')->name('admin.reports');
    Route::get('/admin/analytics', 'viewAnalytics')->name('admin.analytics');
    Route::get('/admin/add-user', 'addUserForm')->name('admin.addUserForm');
    Route::post('/admin/add-user', 'addUser')->name('admin.addUser');
    Route::get('/admin/add-item', 'addItemForm')->name('admin.addItemForm');
    Route::post('/admin/add-item', 'addItem')->name('admin.addItem');
    Route::post('admin/add-tracker', 'addTracker')->name('admin.addTracker');
    Route::get('/admin/trackers', 'listTrackers')->name('admin.listTrackers');
    Route::get('/admin/trackers/{id}', 'viewTracker')->name('admin.viewTracker');
    Route::post('/admin/trackers/{id}/update', 'updateTracker')->name('admin.updateTracker');
    Route::post('/admin/trackers/{id}/delete', 'deleteTracker')->name('admin.deleteTracker');   
});