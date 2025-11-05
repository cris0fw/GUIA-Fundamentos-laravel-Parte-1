<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

//Para rutas publicas
Route::get("/", [NoteController::class, 'PrimeraFuncion'])->name("home");
Route::get("/create", [NoteController::class, "addNote"])->name("create");
Route::view("/about", "public.about")->name("about");
Route::view("/contact", "public.contacts")->name("contact");

//Para rutas privadas
Route::view("/dashboard", "private.dashboard")->name("dashboard");
Route::view("/profile", "private.profileuser")->name("profile");

//Para rutas de autetncacion
Route::view("/register", "auth.register")->name("register");
Route::view("/login", "auth.login")->name("login");