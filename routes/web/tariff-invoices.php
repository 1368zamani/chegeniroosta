<?php

use App\Http\Controllers\LegacyLevyController;
use App\Http\Controllers\Public\PublicLevyController;
use Illuminate\Support\Facades\Route;

// ═══════════════════════════════════════════════════════════
// فاز ۱۰: RSS و Sitemap اختصاصی روستا
// ═══════════════════════════════════════════════════════════
Route::get('/villages/sitemap.xml',       [\App\Http\Controllers\SitemapController::class, 'villagesIndex'])->name('villages.sitemap.index');
Route::get('/{slug}/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'villageSitemap'])->where('slug', '[a-zA-Z0-9\-]+')->name('village.sitemap');
Route::get('/{slug}/feed.xml',    [\App\Http\Controllers\SitemapController::class, 'villageRss'])->where('slug', '[a-zA-Z0-9\-]+')->name('village.rss');

// ═══════════════════════════════════════════════════════════
// محاسبه / ثبت توسط کارشناس (مسیر قدیمی → کنترلر جدید)
// ═══════════════════════════════════════════════════════════
Route::middleware(['web', 'auth'])->prefix('{slug}/tariff')->where(['slug' => '[a-zA-Z0-9\-]+'])->group(function () {
    Route::post('/calculate',  [PublicLevyController::class, 'calculate'])->name('tariff.edit.calculate')->middleware('throttle:20,1');
    Route::post('/save',       [PublicLevyController::class, 'store'])->name('tariff.edit.update')->middleware('throttle:20,1');
    Route::get('/history/{item}', [LegacyLevyController::class, 'index'])->name('tariff.edit.history');
});

// ═══════════════════════════════════════════════════════════
// صفحهٔ عمومی عوارض روستا — جایگزین صفحهٔ بایگانی‌شده
// ═══════════════════════════════════════════════════════════
// نکته: هر نام مسیر باید URI منحصربهفردی داشتهباشد؛ لاراول نامهای تکراری
// روی یک URI را هنگام ساخت جدول مسیرها حذف میکند. aliasها URI جداگانه دارند.
Route::prefix('{slug}/tariff')->where(['slug' => '[a-zA-Z0-9\-]+'])->group(function () {
    Route::get('/',                 [PublicLevyController::class, 'index'])->name('village.tariff.index');
    Route::post('/invoice',         [PublicLevyController::class, 'store'])->name('village.tariff.invoice.issue')->middleware('throttle:20,1');
    Route::post('/track',           [PublicLevyController::class, 'track'])->name('village.tariff.track')->middleware('throttle:20,1');
    Route::get('/track',            [PublicLevyController::class, 'trackForm'])->name('tariff.invoice.track.form');

    // نامهای قدیمی که هنوز در برخی لینکها استفاده میشوند (URI مستقل)
    Route::get('/public',           [PublicLevyController::class, 'index'])->name('tariff.public');
    Route::get('/create',           [PublicLevyController::class, 'index'])->name('tariff.invoice.create');
    Route::post('/create',          [PublicLevyController::class, 'store'])->name('tariff.invoice.store')->middleware('throttle:20,1');
    Route::post('/invoice/track',   [PublicLevyController::class, 'track'])->name('tariff.invoice.track')->middleware('throttle:20,1');
});

Route::get('/tariff/invoice/{token}', [PublicLevyController::class, 'show'])->name('village.tariff.invoice.show');
Route::get('/tariff/invoice/{token}/receipt-pdf', [PublicLevyController::class, 'receiptPdf'])->name('village.tariff.invoice.receipt.pdf');
Route::post('/tariff/invoice/{token}/receipt', [PublicLevyController::class, 'receipt'])->name('village.tariff.invoice.receipt')->middleware('throttle:20,1');

// نامهای قدیمی فیش / رسید (URI مستقل)
Route::get('/tariff/levy/request/{token}', [PublicLevyController::class, 'show'])->name('tariff.invoice.show');
Route::get('/tariff/levy/request/{token}/receipt-pdf', [PublicLevyController::class, 'receiptPdf'])->name('tariff.invoice.receipt.pdf');
Route::post('/tariff/levy/request/{token}/receipt', [PublicLevyController::class, 'receipt'])->name('tariff.invoice.receipt')->middleware('throttle:20,1');

// ═══════════════════════════════════════════════════════════
// پنل ادمین فیشهای قدیم — بایگانی شده (بدون تغییر رفتار)
// ═══════════════════════════════════════════════════════════
Route::middleware(['web', 'auth'])->prefix('admin/tariff-invoices')->name('admin.tariff-invoices.')->group(function () {
    Route::get('/', [LegacyLevyController::class, 'index'])->name('index');
    Route::get('/account', [LegacyLevyController::class, 'index'])->name('account');
    Route::post('/account', [LegacyLevyController::class, 'index'])->name('account.save')->middleware('throttle:20,1');
    Route::get('/{id}', [LegacyLevyController::class, 'index'])->where('id', '[0-9]+')->name('show');
    Route::post('/receipts/{receiptId}/approve', [LegacyLevyController::class, 'index'])->where('receiptId', '[0-9]+')->name('receipts.approve')->middleware('throttle:20,1');
    Route::post('/receipts/{receiptId}/reject', [LegacyLevyController::class, 'index'])->where('receiptId', '[0-9]+')->name('receipts.reject')->middleware('throttle:20,1');
    Route::post('/{id}/cancel', [LegacyLevyController::class, 'index'])->where('id', '[0-9]+')->name('cancel')->middleware('throttle:20,1');
    Route::post('/{id}/restore', [LegacyLevyController::class, 'index'])->where('id', '[0-9]+')->name('restore')->middleware('throttle:20,1');
    Route::delete('/{id}', [LegacyLevyController::class, 'index'])->where('id', '[0-9]+')->name('destroy');
    Route::post('/{id}/status', [LegacyLevyController::class, 'index'])->where('id', '[0-9]+')->name('status')->middleware('throttle:20,1');
});

Route::middleware(['web', 'auth'])->prefix('admin/village/{village}/tariff-reports')->name('admin.village.tariff-reports.')->group(function () {
    Route::get('/', [LegacyLevyController::class, 'index'])->name('index');
    Route::get('/summary', [LegacyLevyController::class, 'index'])->name('summary');
    Route::get('/{id}', [LegacyLevyController::class, 'index'])->where('id', '[0-9]+')->name('show');
});
