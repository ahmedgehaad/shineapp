<?php

use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\BookingManagementController;
use App\Http\Controllers\Vendor\ClientController;
use App\Http\Controllers\Vendor\AppointmentController;
use App\Http\Controllers\Vendor\ExpenseController;
use App\Http\Controllers\Vendor\InventoryController;
use App\Http\Controllers\Vendor\ProfileController;
use App\Http\Controllers\Vendor\NoteController;
use App\Http\Controllers\Vendor\ReportsController;
use App\Http\Controllers\Vendor\SettingsController;
use App\Http\Controllers\Vendor\StaffController;
use App\Http\Controllers\Vendor\AutomationController;
use App\Http\Controllers\Vendor\ClientCrmController;
use App\Http\Controllers\Vendor\InventoryRecipeController;
use App\Http\Controllers\Vendor\NotificationController;
use App\Http\Controllers\Vendor\PackageController;
use App\Http\Controllers\Vendor\PosController;
use App\Http\Controllers\Vendor\ServiceManagementController;
use App\Http\Controllers\Vendor\TeamOpsController;
use App\Http\Controllers\Vendor\WaitlistController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'expert'])->prefix('dashboard')->name('vendor.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Shine bookings
    Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingManagementController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/accept', [BookingManagementController::class, 'accept'])->name('bookings.accept');
    Route::post('/bookings/{booking}/reject', [BookingManagementController::class, 'reject'])->name('bookings.reject');
    Route::post('/bookings/{booking}/complete', [BookingManagementController::class, 'complete'])->name('bookings.complete');
    Route::patch('/bookings/{booking}/operations', [BookingManagementController::class, 'updateOperations'])->name('bookings.operations');

    // CRM
    Route::resource('clients', ClientController::class)->except('show');
    Route::get('/clients/{client}/crm', [ClientCrmController::class, 'show'])->name('clients.crm');
    Route::patch('/clients/{client}/crm', [ClientCrmController::class, 'updateProfile'])->name('clients.crm.update');
    Route::post('/clients/{client}/media', [ClientCrmController::class, 'storeMedia'])->name('clients.media.store');

    // POS and packages
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::post('/pos/{sale}/refund', [PosController::class, 'refund'])->name('pos.refund');
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
    Route::post('/packages/sell', [PackageController::class, 'sellMembership'])->name('packages.sell');
    Route::post('/packages/memberships/{membership}/use', [PackageController::class, 'useMembership'])->name('packages.memberships.use');
    Route::get('/services', [ServiceManagementController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceManagementController::class, 'store'])->name('services.store');
    Route::patch('/services/{service}', [ServiceManagementController::class, 'update'])->name('services.update');

    // Walk-in appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
    Route::post('/appointments/{appointment}/no-show', [AppointmentController::class, 'noShow'])->name('appointments.no-show');
    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

    // Finances
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');

    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::patch('/inventory/{item}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{item}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::get('/inventory-recipes', [InventoryRecipeController::class, 'index'])->name('inventory-recipes.index');
    Route::post('/inventory-recipes', [InventoryRecipeController::class, 'store'])->name('inventory-recipes.store');

    // Profile & availability
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/availability', [ProfileController::class, 'availability'])->name('availability');
    Route::post('/availability', [ProfileController::class, 'storeSlot'])->name('availability.store');
    Route::delete('/availability/{slot}', [ProfileController::class, 'deleteSlot'])->name('availability.destroy');
    Route::get('/portfolio', [ProfileController::class, 'portfolio'])->name('portfolio');
    Route::post('/portfolio', [ProfileController::class, 'storePortfolio'])->name('portfolio.store');
    Route::patch('/portfolio/{item}', [ProfileController::class, 'updatePortfolio'])->name('portfolio.update');
    Route::delete('/portfolio/{item}', [ProfileController::class, 'deletePortfolio'])->name('portfolio.destroy');

    // Notes
    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::post('/notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');

    // Salon operations
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::patch('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');
    Route::get('/team-ops', [TeamOpsController::class, 'index'])->name('team-ops.index');
    Route::post('/team-ops/shifts', [TeamOpsController::class, 'storeShift'])->name('team-ops.shifts.store');
    Route::post('/team-ops/time-off', [TeamOpsController::class, 'storeTimeOff'])->name('team-ops.time-off.store');
    Route::get('/automations', [AutomationController::class, 'index'])->name('automations.index');
    Route::post('/automations/templates', [AutomationController::class, 'storeTemplate'])->name('automations.templates.store');
    Route::get('/waitlist', [WaitlistController::class, 'index'])->name('waitlist.index');
    Route::post('/waitlist', [WaitlistController::class, 'store'])->name('waitlist.store');
    Route::patch('/waitlist/{entry}', [WaitlistController::class, 'update'])->name('waitlist.update');
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/social-links', [SettingsController::class, 'storeSocial'])->name('settings.social.store');
    Route::delete('/settings/social-links/{socialLink}', [SettingsController::class, 'destroySocial'])->name('settings.social.destroy');
});
