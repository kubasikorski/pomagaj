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
    Route::post('kids/{id}/certificates/store', 'KidsCertificatesController@store')->name('kids.certificates.store');
    Route::delete('kids/{kidid}/certificates/destroy/{id}', 'KidsCertificatesController@destroy')->name('kids.certificates.destroy');
});