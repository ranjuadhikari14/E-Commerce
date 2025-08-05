@extends('layouts.app')
@section('title','Dashboard')
@section ('content')
<div class="grid grid-cols-3 gap-4">
    <div class="bg-blue-100 p-4 shadow-md rounded-ig">

        <h3 class="font-bold text-xl">
            <i class="ri-user-line"></i>
            Total Users
        </h3>
        <p class="text-4xl text-right font-bold">55</p>
    </div>
    
    <div class="bg-blue-200 p-4 shadow-md rounded-ig">

        <h3 class="font-bold text-xl">
            <i class="ri-list-ordered"></i>
            Total Order
        </h3>
        <p class="text-4xl text-right font-bold">55</p>
    </div>
   
    <div class="bg-blue-300 p-4 shadow-md rounded-ig">

        <h3 class="fpnt-bold text-xl">
           <i class="ri-cash-line"></i>
            Total Revenue
        </h3>
        <p class="text-4xl text-right font-bold">55</p>
    </div>
    
    <div class="bg-blue-400 p-4 shadow-md rounded-ig">

        <h3 class="font-bold text-xl">
            <i class="ri-shopping-cart-line"></i>
           Total Cart
        </h3>
        <p class="text-4xl text-right font-bold">55</p>
    </div>
    
    <div class="bg-blue-200 p-4 shadow-md rounded-ig">

        <h3 class="font-bold text-xl">
            <i class="ri-cash-line"></i>
            Total Categories
        </h3>
        <p class="text-4xl text-right font-bold">55</p>
    </div>
    
    <div class="bg-blue-300 p-4 shadow-md rounded-ig">

        <h3 class="font-bold text-xl">
            <i class="ri-shopping-cart-fill"></i>
           Total Products
        </h3>
        <p class="text-4xl text-right font-bold">55</p>
    </div>
</div>


@endsection