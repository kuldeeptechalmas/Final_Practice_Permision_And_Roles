<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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

Route::get('/', function () {
    // Role::create(['name' => 'admin']);
    // Role::create(['name' => 'superadmin']);
    // Role::create(['name' => 'staff']);
    // Role::create(['name' => 'catercaptain']);
    // Role::create(['name' => 'manager']);

    // Permission::create(['name' => 'add']);
    // Permission::create(['name' => 'edit']);
    // Permission::create(['name' => 'delete']);
    // Permission::create(['name' => 'remove']);
    // Permission::create(['name' => 'show']);

    // $user = new User();
    // $user->name = 'abc2';
    // $user->email = 'abc2';
    // $user->password = 'abc2';
    // $user->save();

    // $role = Role::findByName('superadmin');
    // $role->syncPermissions(['add', 'show', 'edit', 'remove']);
    // $role->givePermissionTo('')

    $user = User::find(1);
    Auth::login($user);
    // $user->assignRole('superadmin');
    dd($user->toArray());

    return view('welcome');
})->name('boom');

Route::middleware(['toCheck'])->group(function () {
    Route::get('/demo', function () {
        return view('welcome');
    });
});
