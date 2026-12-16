# Ejercicio 10: Comparación de los 3 niveles

| Aspecto | Nivel 1 (SQL directo) | Nivel 2 (Query Builder) | Nivel 3 (Eloquent) |
|---|---|---|---|
| ¿Cuántas líneas necesitas para listar todos? | 2 líneas (`DB::select` + `return`) | 2 líneas (`DB::table()->get()` + `return`) | 1 línea (`return Plato::all()`) |
| ¿Necesitas escribir SQL? | Sí, todo a mano (`SELECT * FROM platos`) | No, se encadenan métodos (`where`, `get`, `first`) | No, el modelo ya sabe su tabla |
| ¿Qué devuelve: arrays u objetos? | Un array de objetos simples (por eso `[0]` para uno solo) | Una Collection de objetos simples (`first()` devuelve un objeto) | Una Collection de modelos `Plato`, con métodos como `save()` y `delete()` |
| ¿Cuál te parece más legible? | El menos legible: SQL dentro de strings y parámetros con `?` | Bastante legible, se lee casi como una frase | El más legible y corto |
| ¿Cuál usarías en un proyecto real? ¿Por qué? | Solo para consultas muy raras o muy optimizadas | Para consultas complejas, informes o estadísticas | Eloquent para el día a día: menos código, protege con `$fillable` y permite relaciones entre tablas |
