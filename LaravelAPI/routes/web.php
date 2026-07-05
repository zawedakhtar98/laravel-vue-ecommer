<?php

use App\Events\OrderPlaceEvent;
use App\Events\RegisterEvent;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\User2;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "sdfs";
        
});

Route::get('/route/{id}', function (Category $id) {
   $user =  User2::find(1);
   event(new OrderPlaceEvent($user));
    Log::info("Above log order place event");
    for($i=0;$i<100;$i++){
        RegisterEvent::dispatch($user);
    }
    return $id;
});