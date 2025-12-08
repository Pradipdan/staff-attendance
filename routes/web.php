<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\pages\HomePage;
use App\Http\Controllers\pages\Page2;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\RoleManagementController;
use App\Http\Controllers\Admin\BranchManagementController;
use App\Http\Controllers\Admin\StaffAttendanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Debug Route - Check environment and permissions
Route::get('/debug-check', function () {
  $output = [
    'authenticated' => auth()->check(),
    'user' => auth()->check() ? auth()->user()->email : 'Not authenticated',
    'permissions' => auth()->check() ? auth()->user()->getAllPermissions()->pluck('name') : [],
    'roles' => auth()->check() ? auth()->user()->getRoleNames() : [],
    'has_staff_permission' => auth()->check() ? auth()->user()->can('staff-attendance-list') : false,
    'app_env' => config('app.env'),
    'app_debug' => config('app.debug'),
    'session_driver' => config('session.driver'),
    'permission_count' => \Spatie\Permission\Models\Permission::count(),
    'staff_permissions' => \Spatie\Permission\Models\Permission::where('name', 'like', 'staff-attendance%')->pluck('name'),
  ];
  return response()->json($output, 200, [], JSON_PRETTY_PRINT);
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {
  // Dashboard
  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('/', function () {
    return redirect()->route('dashboard');
  });

  // User Management Routes
  Route::resource('users', UserManagementController::class);

  // Role Management Routes
  Route::resource('roles', RoleManagementController::class);

  // Branch Management Routes (Admin Only)
  Route::resource('branches', BranchManagementController::class);

  // Staff Attendance Routes (All users can add, Admin/Super Admin/Manager can edit/delete)
  // Using custom route name to avoid Apache mod_security blocking
  Route::resource('attendance', StaffAttendanceController::class)->names([
    'index' => 'staff-attendance.index',
    'create' => 'staff-attendance.create',
    'store' => 'staff-attendance.store',
    'show' => 'staff-attendance.show',
    'edit' => 'staff-attendance.edit',
    'update' => 'staff-attendance.update',
    'destroy' => 'staff-attendance.destroy',
  ]);
});

// Main Page Route
Route::get('/home', [HomePage::class, 'myHome'])->name('page-home');
Route::get('/page-2', [Page2::class, 'index'])->name('pages-page-2');

// locale
Route::get('lang/{locale}', [LanguageController::class, 'swap']);

// pages
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');

// authentication (old templates - keeping for reference)
Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
