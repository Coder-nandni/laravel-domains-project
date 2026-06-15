<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HostingController;
use App\Http\Controllers\RoleController;

/* Guest Admin Routes */
Route::middleware('guest:admin')->group(function () {

    Route::get('/login', fn() => view('pages.auth.login'))->name('login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login');

    Route::get('/register', fn() => view('pages.auth.register'))->name('register');

    Route::post('/adminregister', [AuthController::class, 'register'])
        ->name('admin.register');
});


/* Authenticated Admin Routes */

Route::middleware('auth:admin')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'index'])
        ->name('dashboard');

    // CUSTOMERS//

// CUSTOMERS

Route::get('/customers', [AuthController::class, 'customers'])
    ->name('customers.index')
    ->middleware('permission:view customer');

Route::get('/customers/create', [AuthController::class, 'createCustomer'])
    ->name('customers.create')
    ->middleware('permission:create customer');

Route::post('/customers/store', [AuthController::class, 'storeCustomer'])
    ->name('customers.store')
    ->middleware('permission:create customer');

Route::get('/customers/edit/{id}', [AuthController::class, 'editCustomer'])
    ->name('customers.edit')
    ->middleware('permission:edit customer');

Route::put('/customers/update/{id}', [AuthController::class, 'updateCustomer'])
    ->name('customers.update')
    ->middleware('permission:edit customer');

Route::delete('/customers/{id}', [AuthController::class, 'deleteCustomer'])
    ->name('customers.destroy')
    ->middleware('permission:delete customer');

 // DOMAINS

Route::get('/domain', [AuthController::class, 'domains'])
    ->name('domains.index')
    ->middleware('permission:view domain');

Route::get('/domains/create', [AuthController::class, 'createDomain'])
    ->name('domains.create')
    ->middleware('permission:create domain');

Route::post('/domains/store', [AuthController::class, 'storeDomain'])
    ->name('domain.store')
    ->middleware('permission:create domain');

Route::get('/domains/edit/{id}', [AuthController::class, 'edit'])
    ->name('domains.edit')
    ->middleware('permission:edit domain');

Route::post('/domains/update/{id}', [AuthController::class, 'update'])
    ->name('domains.update')
    ->middleware('permission:edit domain');

Route::delete('/domains/delete/{id}', [AuthController::class, 'deleteDomain'])
    ->name('domains.delete')
    ->middleware('permission:delete domain');

//HOSTING //

Route::get('/hostings', [HostingController::class, 'index'])
    ->name('hostings.index')
    ->middleware('permission:view hosting');

Route::get('/hosting/create', [HostingController::class, 'create'])
    ->name('hostings.create')
    ->middleware('permission:view hosting');

Route::post('/hosting/store', [HostingController::class, 'store'])
    ->name('hosting.store')
    ->middleware('permission:view hosting');

Route::get('/hosting/edit/{id}', [HostingController::class, 'edit'])
    ->name('hostings.edit')
    ->middleware('permission:view hosting');

Route::post('/hosting/update/{id}', [HostingController::class, 'update'])
    ->name('hosting.update')
    ->middleware('permission:view hosting');

Route::delete('/hosting/delete/{id}', [HostingController::class, 'destroy'])
    ->name('hostings.delete')
    ->middleware('permission:view hosting');

        // ROLES & PERMISSIONS //

    Route::middleware('auth:admin')->group(function () {

    // ROLES & PERMISSIONS //

Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store');

// ✅ FIXED DELETE
Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

// Permissions
Route::get('/roles/{id}/permissions', [RoleController::class, 'permissions'])->name('roles.permissions');
Route::post('/roles/{id}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');


    Route::get('/admins', [AuthController::class, 'adminList'])->name('admins.index');
    Route::get('/admins/edit/{id}', [AuthController::class, 'editAdmin'])->name('admins.edit');
    Route::post('/admins/update/{id}', [AuthController::class, 'updateAdmin'])->name('admins.update');
    Route::get('/roles/{id}/permissions', [RoleController::class, 'permissions'])->name('roles.permissions');
    Route::post('/roles/{id}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');

    Route::get('/users', [AuthController::class, 'userList'])->name('users.index');
    Route::get('/users/create', [AuthController::class, 'createUser'])->name('users.create');
    Route::post('/users/store', [AuthController::class, 'storeUser'])->name('users.store');

    Route::get('/roles/{id}/assign', [RoleController::class, 'assignForm'])->name('roles.assign.form');
Route::post('/roles/{id}/assign', [RoleController::class, 'assign'])->name('roles.assign');
    });

//LOGOUT//


    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});