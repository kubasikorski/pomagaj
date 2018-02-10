<?php

Route::group([
    'middleware' => ['web', 'auth:backend'],
    'prefix'     => 'crm',
    'as'         => 'backend.crm.',
    'namespace'  => 'Modules\CRM\Http\Controllers\Backend',
    'domain'     => config('app.frontend') ? 'admin.'.config('app.domain') : null,
], function() {
    Route::resource('kids', 'KidsController')->except([]);
    Route::put('kids/{id}/password', 'KidsController@resetPassword')->name('kids.password');
    //
    Route::post('kids/{id}/certificates/store', 'KidsCertificatesController@store')->name('kids.certificates.store');
    Route::delete('kids/{kidid}/certificates/destroy/{id}', 'KidsCertificatesController@destroy')->name('kids.certificates.destroy');
    //
    Route::post('kids/{id}/photo/store', 'KidsPhotoController@store')->name('kids.photo.store');
    Route::get('kids/{id}/photo/delete', 'KidsPhotoController@delete')->name('kids.photo.delete');
    //
    Route::get('transactions/import/index', 'Transactions\ImportController@index')->name('transactions.import.index');
    Route::post('transactions/import/upload', 'Transactions\ImportController@upload')->name('transactions.import.upload');
});