<?php

use App\Models\User;
use App\Models\Idea;
use App\Models\Categoria;
use App\Filament\Resources\Ideas\Pages\EditIdea;
use App\Filament\Resources\Ideas\Pages\ListIdeas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Filament\Actions\Testing\TestAction;


uses(RefreshDatabase::class);

beforeEach(function (){

    $this -> usuario = User::factory()->create([
        'rol' => 'admin'
    ]);

    $this->actingAs($this->usuario);

    $this -> categoria = Categoria::create([
        'nombre' => 'Ciencia',
        'descripcion' => 'Ideas de ciencias',
    ]);

    $this -> idea = Idea::create([
        'titulo' => 'Aplicación de transporte',
        'descripcion' => 'Aplicación para compartir viajes.',
        'estado' => 'registrada',
        'autor' => 'Ana',
        'categoria_id' => $this->categoria->id,
    ]);
});

test('editar una idea', function () {
    Livewire::test(EditIdea::class, [
        'record'=>$this->idea->id
    ])
    ->assertSuccessful()
    ->assertSchemaStateSet([
        'titulo' => 'Aplicación de transporte',
        'descripcion' => 'Aplicación para compartir viajes.',
    ])
    ->fillForm([
        'titulo' => 'Aplicación de transporte escolar',
        'descripcion' => 'Aplicación para compartir viajes escolares.',    
    ])
    ->call('save')
    ->assertHasNoFormErrors()
    ->assertNotified();
});

test('editar una idea sin descripción', function () {
    Livewire::test(EditIdea::class, [
        'record'=>$this->idea->id
    ])

    ->fillForm([
        'titulo' => 'Aplicación de transporte escolar',
        'descripcion' => '',    
    ])
    ->call('save')
    ->assertHasFormErrors([
        'descripcion' => 'required'
    ]);

    $this->assertDatabaseHas('ideas', [
        'id' => 1,
        'titulo' => 'Aplicación de transporte',
        'descripcion' => 'Aplicación para compartir viajes.',
    ]);
    });

test('probar una idea', function() {
    Livewire::test(ListIdeas::class)
    ->assertSuccessful()
    ->assertCanSeeTableRecords([$this->idea])
    ->assertActionVisible(TestAction::make('aprobar')->table($this->idea))
    ->callAction(TestAction::make('aprobar')->table($this->idea));

    $this->assertDatabaseHas('ideas', [
        'id' => 1,
        'estado' => 'aprobada',
    ]); 
});

test('rechazar una idea', function() {
    Livewire::test(ListIdeas::class)
    ->assertSuccessful()
    ->assertCanSeeTableRecords([$this->idea])
    ->assertActionVisible(TestAction::make('rechazar')->table($this->idea))
    ->callAction(TestAction::make('rechazar')->table($this->idea),
    data:[
        'observacion' => 'La idea necesita más información'
    ])

    ->assertHasNoFormErrors();

    $this->assertDatabaseHas('ideas', [
        'id' => 1,
        'estado' => 'rechazada',
    ]); 
});