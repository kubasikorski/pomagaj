<?php
Route::group([
    'middleware' => ['web', 'frontend.domain'],
    'prefix'     => '{lang}/parent-area',
    'as'         => 'frontend.parent-area.',
], function() {
    Route::middleware(['auth:frontend', 'frontend.import-maintenance'])->group(function () {
        Route::get('index', 'Modules\CRM\Http\Controllers\Frontend\KidController@index')->name('index');
        Route::get('transactions', 'Modules\CRM\Http\Controllers\Frontend\KidController@transactions')->name('transactions');
        Route::get('documents', 'Modules\CRM\Http\Controllers\Frontend\KidController@documents')->name('documents');
        Route::get('opinions', 'Modules\CRM\Http\Controllers\Frontend\KidController@opinions')->name('opinions');
        Route::get('rodo-acceptation', 'Modules\CRM\Http\Controllers\Frontend\KidController@rodoAcceptation')->name('rodo-acceptation');
        Route::get('rodo-acceptation/submit', 'Modules\CRM\Http\Controllers\Frontend\KidController@rodoSubmit')->name('rodo-submit');
        Route::get('transactions.filter', 'Modules\CRM\Http\Controllers\Frontend\KidController@filterReset')->name('transactions.filter');
        Route::post('transactions.filter', 'Modules\CRM\Http\Controllers\Frontend\KidController@filterSet')->name('transactions.filter');
        Route::get('elearning', 'Modules\CRM\Http\Controllers\Frontend\ElearningController@index')->name('elearning.index');
        Route::get('elearning/node/{node}', 'Modules\CRM\Http\Controllers\Frontend\ElearningController@getNode')->name('elearning.getNode');

        Route::get('new-regulations', 'Modules\CRM\Http\Controllers\Frontend\NewRegulationsController@showRegulations')->name('new-regulations');
        Route::get('new-regulations/accept', 'Modules\CRM\Http\Controllers\Frontend\NewRegulationsController@acceptRegulations')->name('new-regulations-accept');
        Route::get('statement', 'Modules\CRM\Http\Controllers\Frontend\NewRegulationsController@showStatement')->name('new-regulations-statement');

    });
});

Route::group([
    'middleware' => ['web', 'auth:backend'],
    'prefix'     => 'crm',
    'as'         => 'backend.crm.',
    'namespace'  => 'Modules\CRM\Http\Controllers\Backend',
    'domain'     => config('app.frontend') ? 'admin.'.config('app.admindomain') : null,
], function() {
    Route::get('kids/import', 'KidsImportController@import')->name('kids.import');
    Route::get('kids/export', 'KidsExportController@index')->name('kids.export.index');
    Route::post('kids/export/make', 'KidsExportController@makeExport')->name('kids.export.make');
    //
    Route::resource('kids', 'KidsController')->except([]);
    Route::put('kids/{id}/password', 'KidsController@resetPassword')->name('kids.password');
    Route::put('kids/{id}/elearning', 'KidsElearningController@updateKid')->name('kids.elearning.update');
    //
    Route::post('kids/{id}/certificates/store', 'KidsCertificatesController@store')->name('kids.certificates.store');
    Route::delete('kids/{kidid}/certificates/destroy/{id}', 'KidsCertificatesController@destroy')->name('kids.certificates.destroy');
    //
    Route::get('kids/documents/download/{id}', 'KidsDocumentsController@download')->name('kids.documents.download');
    Route::post('kids/{id}/documents/store', 'KidsDocumentsController@store')->name('kids.documents.store');
    Route::delete('kids/{kidid}/documents/destroy/{id}', 'KidsDocumentsController@destroy')->name('kids.documents.destroy');
    //
    Route::post('kids/{id}/photo/store', 'KidsPhotoController@store')->name('kids.photo.store');
    Route::get('kids/{id}/photo/delete', 'KidsPhotoController@delete')->name('kids.photo.delete');
    //
    Route::get('transactions/import/index', 'Transactions\ImportController@index')->name('transactions.import.index');
    Route::get('transactions/import/sql', 'Transactions\SqlImportController@import')->name('transactions.import.sql');
    Route::get('transactions/import/confirm/{file}', 'Transactions\ImportController@confirm')->name('transactions.import.confirm');
    Route::get('transactions/import/remove/{file}', 'Transactions\ImportController@remove')->name('transactions.import.remove');
    Route::get('transactions/import/revert/{file}', 'Transactions\ImportController@revert')->name('transactions.import.revert');
    Route::post('transactions/import/upload', 'Transactions\ImportController@upload')->name('transactions.import.upload');
    Route::post('transactions/import/make/{file}', 'Transactions\ImportController@make')->name('transactions.import.make');
    Route::post('transactions/import/confirmation/{file}', 'Transactions\ImportController@setConfirmation')->name('transactions.import.confirmation');
    //
    Route::get('transactions/list/index', 'Transactions\ListController@index')->name('transactions.list.index');
    Route::get('transactions/list/xls', 'Transactions\ListController@xlsExport')->name('transactions.list.xls');
    Route::get('transactions/list/filter', 'Transactions\ListController@filterReset')->name('transactions.list.filter');
    Route::post('transactions/list/filter', 'Transactions\ListController@filterSet')->name('transactions.list.filter');

    Route::get('reports/kids-balance/index', 'Reports\KidsBalanceController@index')->name('reports.kids-balance.index');
    Route::get('reports/kids-balance/xls', 'Reports\KidsBalanceController@xlsExport')->name('reports.kids-balance.xls');
    Route::get('reports/kids-balance/filter', 'Reports\KidsBalanceController@filterReset')->name('reports.kids-balance.filter');
    Route::post('reports/kids-balance/filter', 'Reports\KidsBalanceController@filterSet')->name('reports.kids-balance.filter');

    Route::get('reports/disability/index', 'Reports\DisabilityController@index')->name('reports.disability.index');
    Route::get('reports/disability/xls', 'Reports\DisabilityController@xlsExport')->name('reports.disability.xls');
    Route::get('reports/disability/filter', 'Reports\DisabilityController@filterReset')->name('reports.disability.filter');
    Route::post('reports/disability/filter', 'Reports\DisabilityController@filterSet')->name('reports.disability.filter');

    Route::get('reports/rodo-acceptance/index', 'Reports\RODOController@index')->name('reports.rodo-acceptance.index');
    Route::get('reports/rodo-acceptance/xls', 'Reports\RODOController@xlsExport')->name('reports.rodo-acceptance.xls');

    Route::get('reports/regulations-acceptance/index', 'Reports\RegulationsController@index')->name('reports.regulations-acceptance.index');
    Route::get('reports/regulations-acceptance/xls', 'Reports\RegulationsController@xlsExport')->name('reports.regulations-acceptance.xls');

    Route::get('reports/kids-log/index/{logid?}', 'Reports\KidsLogController@index')->name('reports.kids-log.index');
});