<?php

Route::group([
    'middleware' => ['web', 'auth:backend'],
    'prefix'     => 'file-manager',
    'as'         => 'file-manager.',
    'namespace'  => 'Modules\FileManager\Http\Controllers',
    'domain'     => config('app.frontend') ? 'admin.'.config('app.admindomain') : null,
], function() {
    Route::get('/', 'FileManagerController@show')->name('show');
    Route::get('/load', 'FileManagerController@load')->name('load');
    Route::post('/dir', 'FileManagerController@dirStore')->name('dir.store');
    Route::post('/dir/{id}', 'FileManagerController@dirUpdate')->name('dir.update');
    Route::delete('/dir/{id}', 'FileManagerController@dirDestroy')->name('dir.destroy');
    Route::get('/dir/tree', 'FileManagerController@dirTree')->name('dir.tree');
    Route::post('/file/upload', 'FileManagerController@fileUpload')->name('file.upload');
    Route::post('/file/move/{id}', 'FileManagerController@fileMove')->name('file.move');
    Route::post('/file/delete', 'FileManagerController@fileDelete')->name('file.delete');
    Route::post('/file/replace', 'FileManagerController@fileReplace')->name('file.replace');
    Route::post('/file/crop', 'FileManagerController@fileCrop')->name('file.crop');
});


Route::group([
    'middleware' => ['web'],
    'prefix'     => 'file-manager',
    'as'         => 'file-manager.',
    'namespace'  => 'Modules\FileManager\Http\Controllers',
    'domain'     => config('app.frontend') ? 'admin.'.config('app.admindomain') : null,
], function() {
    Route::get('/file/download/{hash}', 'FileManagerController@fileDownload')->name('file.download');
});
