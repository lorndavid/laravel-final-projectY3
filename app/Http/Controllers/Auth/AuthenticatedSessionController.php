<?php

// after Auth::login(...)
$user = $request->user();

if (method_exists($user, 'hasRole')) {
    return $user->hasRole('admin')
        ? redirect()->route('admin.dashboard')
        : redirect()->route('cashier.pos.index');
}

// fallback
return ((bool)($user->is_admin ?? false))
    ? redirect()->route('admin.dashboard')
    : redirect()->route('cashier.pos.index');



Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::get('/pos/{id}', [PosController::class, 'show'])->name('pos.show');

    Route::get('/cashier/pos', [CashierPosController::class, 'index'])->name('cashier.pos.index');
    Route::get('/cashier/pos/{id}', [CashierPosController::class, 'show'])->name('cashier.pos.show');

    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('promotions', PromotionController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('members', MemberController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('positions', PositionController::class);
    Route::resource('attendances', AttendanceController::class);

    Route::get('/sales', [SaleController::class, 'index'])->name('sales