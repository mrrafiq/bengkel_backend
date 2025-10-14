<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\RoleController;
use App\Http\Controllers\User\PermissionController;
use App\Http\Controllers\GoodsAndCategories\CategoryController;
use App\Http\Controllers\GoodsAndCategories\GoodsController;
use App\Http\Controllers\ServiceList\ServiceListController;
use App\Http\Controllers\Customer\VehicleController;
use App\Http\Controllers\Customer\BookingServiceController;

Route::prefix('auth')->group(function(){
    Route::post('/register', [UserController::class, 'register'])->name('register');
    Route::post('/login', [UserController::class, 'login'])->name('login');
});

// Route with middleware AUTH
Route::middleware('auth:sanctum')->group(function(){

    Route::prefix('auth')->group(function(){
        Route::post('/logout', [UserController::class, 'logout']);

    });

    Route::controller(UserController::class)->group(function (){
        Route::prefix('user')->group(function (){
            Route::get('/', 'index')->middleware('permission:read_user');
            Route::get('/read', 'read')->middleware('permission:read_user');
            Route::post('/add', 'add')->middleware('permission:add_user');
            // Route::put('/edit', 'edit')->middleware('permission:edit-user');
            // Route::delete('/delete', 'delete')->middleware('permission:delete-user');

            // Assign role to user
            Route::post('/assign-role', 'assignRoles')->middleware('permission:add_role');
        });
    });

    Route::controller(RoleController::class)->group(function (){
        Route::prefix('role')->group(function (){
            Route::get('/', 'index')->middleware('permission:read_role');
            Route::get('/read', 'read')->middleware('permission:read_role');
            Route::post('/add', 'add')->middleware('permission:add_role');
            Route::put('/edit', 'edit')->middleware('permission:edit_role');
            Route::delete('/delete', 'delete')->middleware('permission:delete_role');

            // Assign permission to role
            Route::post('/sync-permissions', 'syncPermissions')->middleware('permission:add_permission');

            // Get users from role
            Route::get('/user-list', 'getUser')->middleware('permission:read_user');
        });
    });

    Route::controller(PermissionController::class)->group(function (){
        Route::prefix('permission')->group(function (){
            Route::get('/', 'index')->middleware('permission:read_permission');
            Route::get('/read', 'read')->middleware('permission:read_permission');
            Route::post('/add', 'add')->middleware('permission:add_permission');
            Route::put('/edit', 'edit')->middleware('permission:edit_permission');
            Route::delete('/delete', 'delete')->middleware('permission:delete_permission');

            // Assign permission to role
            Route::post('/sync-roles', 'syncRoles')->middleware('permission:add_role');
        });
    });

    Route::controller(CategoryController::class)->group(function (){
        Route::prefix('category')->group(function (){
            Route::get('/', 'index')->middleware('permission:read_category');
            Route::get('/read', 'read')->middleware('permission:read_category');
            Route::post('/add', 'add')->middleware('permission:add_category');
            Route::put('/edit', 'edit')->middleware('permission:edit_category');
            Route::delete('/delete', 'delete')->middleware('permission:delete_category');
        });
    });

    Route::controller(GoodsController::class)->group(function (){
        Route::prefix('goods')->group(function (){
            Route::get('/', 'index')->middleware('permission:read_goods');
            Route::get('/read', 'read')->middleware('permission:read_goods');
            Route::post('/add', 'add')->middleware('permission:add_goods');
            Route::put('/edit', 'edit')->middleware('permission:edit_goods');
            Route::delete('/delete', 'delete')->middleware('permission:delete_goods');
        });
    });

    Route::controller(ServiceListController::class)->group(function (){
        Route::prefix('service-list')->group(function (){
            Route::get('/', 'index')->middleware('permission:read_service_list');
            Route::get('/read', 'read')->middleware('permission:read_service_list');
            Route::post('/add', 'add')->middleware('permission:add_service_list');
            Route::put('/edit', 'edit')->middleware('permission:edit_service_list');
            Route::delete('/delete', 'delete')->middleware('permission:delete_service_list');
        });
    });

    // customer API only
    Route::prefix('customer')->group(function(){
        
        // vehicle management
        Route::controller(VehicleController::class)->group(function (){
            Route::prefix('vehicle')->group(function (){
                Route::get('/', 'index');
                Route::get('/read', 'read');
                Route::post('/add', 'add');
                Route::put('/edit', 'edit');
                Route::delete('/delete', 'delete');
            });
        });

        // service booking
        Route::controller(BookingServiceController::class)->group(function (){
            Route::prefix('service-booking')->group(function (){
                Route::get('/', 'index');
                Route::get('/read', 'read');
                Route::post('/add', 'add');
                Route::put('/edit', 'edit');
                Route::put('/cancel-booking', 'cancelBooking');
                // Route::delete('/delete', 'delete');
            });
        });
    });
});
