<?php

use App\Http\Controllers\web\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/productos", [ProductoController::class, 'index'])->name('productos.index');

Route::get("/productos/crear", [ProductoController::class, 'create'])->name('productos.create');

Route::post("/productos", function () {
    return ('aca se va a ejecutar la accion de crear un nuevo producto');
})->name("productos.mostrar");

Route::get("/productos/{id}/editar", function(){
    return "aca se va a mostrstar el formulario para editar un producto";
})->name("productos.editar");

Route::put("/productos/{id}", function(){
    return "aca se va a ejecutar la accion de actualizar un producto";
})->name("productos.actualizar");

Route::patch("/productos/{id}/sumar-cantidad/{cantidad}", function(){
    return "aca se va a ejecutar la accion de sumar cantidad a un producto";
})->name("productos.sumar-cantidad");

Route::delete("/productos/{id}", function(){
    return "aca se va a ejecutar la accion de eliminar un producto";
})->name("productos.eliminar");


Route::get("/productos", function(){});
Route::get("/productos/crear", function(){});
Route::post("/productos", function(){});
Route::get("/productos/{id}/editar", function(){});
Route::put("/productos/{id}", function(){});
Route::patch("/productos/{id}/sumar-cantidad/{cantidad}", function(){});
Route::delete("/productos/{id}", function(){});
