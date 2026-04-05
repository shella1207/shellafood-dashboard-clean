<?php

use App\Enums\ViewPaths\Admin\Category;
use App\Enums\ViewPaths\Admin\ProfitClass;
use App\Enums\ViewPaths\Admin\TaxClass;
use App\Domains\Zones\Http\Controllers\Admin\CategoryStoreProfitClassController;
use App\Domains\Merchants\Http\Controllers\Admin\Item\CategoryController;
use App\Domains\Zones\Http\Controllers\Admin\ProfitClassController;
use App\Domains\Zones\Http\Controllers\Admin\TaxClassController;

        Route::group(['prefix' => 'category', 'as' => 'category.'], function () {
            Route::get(Category::NAME_LIST[URI], [CategoryController::class, 'getNameList'])->name('get-all');
            // aziz: Kitchen categories page - shows all modules 6,7,8,9 together 🔥
            Route::get(Category::KITCHEN_CATEGORIES[URI], [CategoryController::class, 'kitchenCategories'])->name('kitchen-categories');
            Route::group(['middleware' => ['module:category']], function () {
                Route::get(Category::ADD[URI], [CategoryController::class, 'index'])->name('add');
                Route::get(Category::UPDATE[URI].'/{id}', [CategoryController::class, 'getUpdateView'])->name('edit');
                Route::post(Category::UPDATE[URI].'/{id}', [CategoryController::class, 'update'])->name('update');
                Route::get(Category::PRIORITY[URI].'/{category}', [CategoryController::class, 'updatePriority'])->name('priority');
                Route::post(Category::ADD[URI].'/{position?}', [CategoryController::class, 'add'])->name('store');
                Route::get(Category::STATUS[URI].'/{id}/{status}', [CategoryController::class, 'updateStatus'])->name('status');
                Route::get(Category::FEATURED[URI].'/{id}/{featured}', [CategoryController::class, 'updateFeatured'])->name('featured');
                Route::delete(Category::DELETE[URI].'/{id}', [CategoryController::class, 'delete'])->name('delete');
                Route::get(Category::EXPORT[URI], [CategoryController::class, 'exportList'])->name('export-categories');

                //Import and export
                Route::get(Category::BULK_IMPORT[URI], [CategoryController::class, 'getBulkImportView'])->name('bulk-import');
                Route::post(Category::BULK_IMPORT[URI], [CategoryController::class, 'importBulkData']);
                Route::post(Category::BULK_UPDATE[URI], [CategoryController::class, 'updateBulkData'])->name('bulk-update');
                Route::get(Category::BULK_EXPORT[URI], [CategoryController::class, 'getBulkExportView'])->name('bulk-export-index');
                Route::post(Category::BULK_EXPORT[URI], [CategoryController::class, 'exportBulkData'])->name('bulk-export');
            });
        });

        Route::resource('category-store-profit-class', CategoryStoreProfitClassController::class);

        Route::group(['prefix' => 'profit-class', 'as' => 'profit-class.'], function () {
            Route::group(['middleware' => ['module:profit_class']], function () {
                Route::get(ProfitClass::INDEX['uri'], [ProfitClassController::class, 'index'])->name('index');

                Route::get(ProfitClass::CREATE['uri'], [ProfitClassController::class, 'create'])->name('create');
                Route::post(ProfitClass::CREATE['uri'], [ProfitClassController::class, 'store'])->name('store');

                Route::get(ProfitClass::UPDATE['uri'] . '/{id}', [ProfitClassController::class, 'edit'])->name('edit');
                Route::put(ProfitClass::UPDATE['uri'] . '/{id}', [ProfitClassController::class, 'update'])->name('update');

                Route::delete(ProfitClass::DELETE['uri'] . '/{id}', [ProfitClassController::class, 'delete'])->name('delete');
            });
        });

        Route::group(['prefix' => 'tax-class', 'as' => 'tax-class.'], function () {
            Route::group(['middleware' => ['module:tax-class']], function () {
                Route::get(TaxClass::INDEX['uri'], [TaxClassController::class, 'index'])->name('index');

                Route::get(TaxClass::CREATE['uri'], [TaxClassController::class, 'create'])->name('create');
                Route::post(TaxClass::CREATE['uri'], [TaxClassController::class, 'store'])->name('store');

                Route::get(TaxClass::UPDATE['uri'] . '/{id}', [TaxClassController::class, 'edit'])->name('edit');
                Route::put(TaxClass::UPDATE['uri'] . '/{id}', [TaxClassController::class, 'update'])->name('update');

                Route::delete(TaxClass::DELETE['uri'] . '/{id}', [TaxClassController::class, 'delete'])->name('delete');
            });
        });
