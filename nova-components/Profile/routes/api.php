<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Tool API Routes
|--------------------------------------------------------------------------
|
| Here is where you may register API routes for your tool. These routes
| are loaded by the ServiceProvider of your tool. They are protected
| by your tool's "Authorize" middleware by default. Now, go build!
|
*/

// Route::get('/endpoint', function (Request $request) {
//     //
// });

Route::get('/', function () {
    return response()->json([

        [
            "acceptedTypes" => "image/*",
            "component" => "file-field",
            "prefixComponent" => true,
            "indexName" => __('label.image'),
            "name" => __('label.image'),
            "attribute" => "profile_photo_path",
            "value" => auth()->user()->profile_photo_path,
            "panel" => null,
            "sortable" => false,
            "textAlign" => "left",
            "deletable" => true,
            "downloadable" => true,
            "previewUrl" => Storage::url(auth()->user()->profile_photo_path),
        ],
        [
            "component" => "text-field",
            "prefixComponent" => true,
            "indexName" => __("Name"),
            "name" => __("Name"),
            "attribute" => "name",
            "value" => auth()->user()->name,
            "panel" => null,
            "sortable" => false,
            "textAlign" => "left"
        ],
        [
            "component" => "text-field",
            "prefixComponent" => true,
            "indexName" => __("E-mail address"),
            "name" => __("E-mail address"),
            "attribute" => "email",
            "value" => auth()->user()->email,
            "panel" => null,
            "sortable" => false,
            "textAlign" => "left"
        ],
        [
            "component" => "text-field",
            "prefixComponent" => true,
            "indexName" => __("label.phone"),
            "name" => __("label.phone"),
            "attribute" => "phone",
            "value" => auth()->user()->phone,
            "panel" => null,
            "sortable" => false,
            "textAlign" => "left"
        ],
        [
            "component" => "password-field",
            "prefixComponent" => true,
            "indexName" => __("Password"),
            "name" => __("Password"),
            "attribute" => "password",
            "value" => null,
            "panel" => null,
            "sortable" => false,
            "textAlign" => "left"
        ],
        [
            "component" => "password-field",
            "prefixComponent" => true,
            "indexName" => __("Password Confirmation"),
            "name" => __("Password Confirmation"),
            "attribute" => "password_confirmation",
            "value" => null,
            "panel" => null,
            "sortable" => false,
            "textAlign" => "left"
        ]
    ]);
});
Route::post('/', function (Request $request) {
    request()->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'password' => 'nullable|string|confirmed',
        'profile_photo_path' => 'nullable',
        'phone' => 'nullable'
    ]);

    if (request()->has('password')) {
        auth()->user()->update([
            'name' => request('name'),
            'email' => request('email'),
            'profile_photo_path' => $request->file('profile_photo_path') ? $request->file('profile_photo_path')->store('/') : auth()->user()->profile_photo_path,
            'password' => bcrypt(request('password')),
            'phone' => $request->input('phone')
        ]);
    } else {
        auth()->user()->update([
            'name' => request('name'),
            'email' => request('email'),
            'profile_photo_path' => $request->file('profile_photo_path')->store('/'),
            'phone' => $request->input('phone')
        ]);
    }

    return response()->json(__("Your profile has been updated!"));
});
