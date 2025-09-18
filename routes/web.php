<?php
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register',[AuthController::class,'showRegister']);
Route::post('/register',[AuthController::class,'register']);
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::get('/logout',[AuthController::class,'logout']);

Route::get('/forgot-password', function() {
    return "Forgot password page not implemented yet.";
})->name('password.request');

Route::middleware('auth')->group(function(){

    // Chat dashboard
    Route::get('/chat',[ChatController::class,'index']);

    // Send message (private or group)
    Route::post('/send',[ChatController::class,'sendMessage']);

    // Fetch private messages
    Route::get('/messages/{id}',[ChatController::class,'fetchMessages']);

    // Fetch group messages
    Route::get('/messages/{id}/group', function($id){
        return app(ChatController::class)->fetchMessages($id, 'group');


        

    });

    // Create a group

Route::post('/groups/create', [ChatController::class, 'createGroup'])->name('groups.create');
// web.php
Route::delete('/groups/{id}', [GroupController::class, 'destroy'])->name('groups.destroy');
// web.php
Route::get('/groups/{id}/edit', [ChatController::class, 'editGroup'])->name('groups.edit');
Route::put('/groups/{group}', [ChatController::class, 'updateGroup'])->name('groups.update');



        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.updatePhoto');
    // Mark messages as read
    Route::post('/messages/mark-read', [ChatController::class, 'markRead']);

    // User online status
    Route::get('/users/status', [ChatController::class, 'usersStatus'])->name('users.status');

    // Unread counts
    Route::get('/unread-counts', [ChatController::class, 'unreadCounts']);
});
