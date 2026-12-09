<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

// ===== NIVEL 1: SQL directo =====

Route::get('/nivel1/platos', function () {
    $platos = DB::select('SELECT * FROM platos');
    return response()->json($platos);
});

// Importante: las rutas fijas (stats, insertar...) van ANTES que /{id}
Route::get('/nivel1/platos/stats', function () {
    $stats = DB::select('SELECT COUNT(*) AS total, AVG(precio) AS media_precio FROM platos');
    return response()->json($stats[0]);
});

Route::get('/nivel1/platos/insertar', function () {
    DB::insert(
        'INSERT INTO platos (nombre, categoria, precio, disponible, calorias, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
        ['Gazpacho andaluz', 'Entrantes', 6.50, 1, 180]
    );
    return response()->json(['mensaje' => 'Plato insertado']);
});

Route::get('/nivel1/platos/filtro/{valor}', function ($valor) {
    $platos = DB::select('SELECT * FROM platos WHERE categoria = ?', [$valor]);
    return response()->json($platos);
});

Route::get('/nivel1/platos/baratos/{precio}', function ($precio) {
    $platos = DB::select('SELECT * FROM platos WHERE precio <= ? ORDER BY precio ASC', [$precio]);
    return response()->json($platos);
});

Route::get('/nivel1/platos/actualizar/{id}/{valor}', function ($id, $valor) {
    $filas = DB::update('UPDATE platos SET precio = ?, updated_at = NOW() WHERE id = ?', [$valor, $id]);
    return response()->json(['filas_afectadas' => $filas]);
});

Route::get('/nivel1/platos/eliminar/{id}', function ($id) {
    $filas = DB::delete('DELETE FROM platos WHERE id = ?', [$id]);
    return response()->json(['filas_afectadas' => $filas]);
});

Route::get('/nivel1/platos/{id}', function ($id) {
    $plato = DB::select('SELECT * FROM platos WHERE id = ?', [$id]);
    return response()->json($plato[0] ?? ['error' => 'Plato no encontrado']);
});
