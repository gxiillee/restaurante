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


// ===== NIVEL 2: Query Builder =====

Route::get('/nivel2/platos', function () {
    $platos = DB::table('platos')->get();
    return response()->json($platos);
});

// Rutas fijas ANTES que /{id}
Route::get('/nivel2/platos/stats', function () {
    return response()->json([
        'count' => DB::table('platos')->count(),
        'avg'   => DB::table('platos')->avg('precio'),
        'max'   => DB::table('platos')->max('precio'),
        'min'   => DB::table('platos')->min('precio'),
    ]);
});

Route::get('/nivel2/platos/insertar', function () {
    DB::table('platos')->insert([
        'nombre' => 'Flan casero',
        'categoria' => 'Postres',
        'precio' => 4.80,
        'disponible' => true,
        'calorias' => 320,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return response()->json(['mensaje' => 'Plato insertado']);
});

Route::get('/nivel2/platos/filtro/{valor}', function ($valor) {
    $platos = DB::table('platos')->where('categoria', $valor)->get();
    return response()->json($platos);
});

Route::get('/nivel2/platos/buscar/{texto}', function ($texto) {
    $platos = DB::table('platos')->where('nombre', 'LIKE', "%{$texto}%")->get();
    return response()->json($platos);
});

Route::get('/nivel2/platos/actualizar/{id}/{valor}', function ($id, $valor) {
    $filas = DB::table('platos')
        ->where('id', $id)
        ->update(['precio' => $valor, 'updated_at' => now()]);
    return response()->json(['filas_afectadas' => $filas]);
});

Route::get('/nivel2/platos/eliminar/{id}', function ($id) {
    $filas = DB::table('platos')->where('id', $id)->delete();
    return response()->json(['filas_afectadas' => $filas]);
});

Route::get('/nivel2/platos/{id}', function ($id) {
    $plato = DB::table('platos')->where('id', $id)->first();
    return response()->json($plato ?? ['error' => 'Plato no encontrado']);
});
