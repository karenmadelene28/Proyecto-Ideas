<?php

use App\Models\Categoria;
use App\Models\Idea;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;

uses(RefreshDatabase::class);

test('CP07. Modificar el estado de una idea', function () {
    $categoria = Categoria::create([
        'nombre' => 'Ciencia',
        'descripcion' => 'Ideas de ciencias',
    ]);

    $idea = Idea::create([
        'titulo' => 'Simulador de reacciones químicas',
        'descripcion' => 'Herramienta interactiva para balancear ecuaciones y visualizar enlaces moleculares.',
        'estado' => 'registrada',
        'autor' => 'Karen',
        'categoria_id' => $categoria->id,
    ]);

    $idea->update([
        'estado' => 'en revisión',
    ]);

    $this->assertDatabaseHas('ideas', [
        'id' => $idea->id,
        'titulo' => 'Simulador de reacciones químicas',
        'descripcion' => 'Herramienta interactiva para balancear ecuaciones y visualizar enlaces moleculares.',
        'estado' => 'en revisión',
        'autor' => 'Karen',
        'categoria_id' => $categoria->id,
    ]);
});

test('CP08. Cambiar la categoría de una idea', function () {
    $categoriaInicial = Categoria::create([
        'nombre' => 'Ciencia',
        'descripcion' => 'Ideas de ciencias',
    ]);

    $categoriaNueva = Categoria::create([
        'nombre' => 'Tecnología',
        'descripcion' => 'Ideas de tecnología',
    ]);

    $idea = Idea::create([
        'titulo' => 'Simulador de reacciones químicas',
        'descripcion' => 'Herramienta interactiva para balancear ecuaciones y visualizar enlaces moleculares.',
        'estado' => 'registrada',
        'autor' => 'Karen',
        'categoria_id' => $categoriaInicial->id,
    ]);

    $idea->update([
        'categoria_id' => $categoriaNueva->id,
    ]);

    $ideaActualizada = Idea::find($idea->id);

    expect($ideaActualizada->categoria_id)->toBe($categoriaNueva->id);
    expect($ideaActualizada->categoria_id)->not()->toBe($categoriaInicial->id);

    $this->assertDatabaseHas('ideas', [
        'id' => $idea->id,
        'categoria_id' => $categoriaNueva->id,
    ]);

    $this->assertDatabaseMissing('ideas', [
        'id' => $idea->id,
        'categoria_id' => $categoriaInicial->id,
    ]);
});

test('CP09. Eliminar logicamente una idea', function () {
    $categoria = Categoria::create([
        'nombre' => 'Ciencia',
        'descripcion' => 'Ideas de ciencias',
    ]);

    $idea = Idea::create([
        'titulo' => 'Simulador de reacciones químicas',
        'descripcion' => 'Herramienta interactiva para balancear ecuaciones y visualizar enlaces moleculares.',
        'estado' => 'registrada',
        'autor' => 'Karen',
        'categoria_id' => $categoria->id,
    ]);

    $idea->delete();

    expect(Idea::find($idea->id))->toBeNull();

    $this->assertSoftDeleted('ideas', [
        'id' => $idea->id,
    ]);

    $ideaEliminada = Idea::withTrashed()->find($idea->id);
    expect($ideaEliminada)->not()->toBeNull();
    expect($ideaEliminada->deleted_at)->not()->toBeNull();
});

test('CP10. Registrar una idea con una categoría inexistente', function () {
    $seRechazo = false;

    try {
        Idea::create([
            'titulo' => 'Simulador de reacciones químicas',
            'descripcion' => 'Herramienta interactiva para balancear ecuaciones y visualizar enlaces moleculares.',
            'estado' => 'registrada',
            'autor' => 'Karen',
            'categoria_id' => 9999, // ID de categoría inexistente
        ]);
    } catch (QueryException $e) {
        $seRechazo = true;
    }
    expect($seRechazo)->toBe(true);

    $this->assertDatabaseMissing('ideas', [
        'titulo' => 'Simulador de reacciones químicas',
        'categoria_id' => 9999,
    ]);
});