<?php

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use App\Models\Picture;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(RefreshDatabase::class);

// Setzt Standarddaten für jeden Test: eine Farbe, ein Bild und zwei Aktionen

beforeEach(function () {
    $this->color = Color::factory()->create();
    $this->image = Picture::factory()->create();
    $this->action1 = Action::factory()->create();
    $this->action2 = Action::factory()->create();
});

// Testet, ob alle Karten korrekt abgerufen werden können
// Erwartet wird ein 200-Status und dass die Karte im JSON enthalten ist
test('get all cards', function () {
    $card = Card::factory()->create();
    $card->action()->attach(Action::factory()->create());

    $response = $this->getJson('/api/cards');

    $response->assertStatus(200)
        ->assertJsonFragment([
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'action_id' => $card->action->pluck('id')->toArray(),
        ]);
});

// Testet, ob eine spezifische Karte über ihre ID korrekt abgerufen wird
// Erwartet wird ein exakter Match der Kartendaten im JSON-Response
test('get a card by id', function () {
    $card = Card::factory()->create();
    $card->action()->attach(Action::factory()->create());

    $response = $this->getJson('/api/cards/' . $card->id);

    $response->assertStatus(200)
        ->assertJson([
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'action_id' => $card->action->pluck('id')->toArray(),
        ]);
});

// Testet das Erstellen einer neuen Karte mit mehreren Actions
// Überprüft zusätzlich, ob die Karte und die Action-Verknüpfung in der Datenbank existieren
test('create a new card', function () {
    $cardData = [
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
        'action_id' => [$this->action1->id, $this->action2->id],
    ];

    $response = $this->postJson('/api/cards', $cardData);

    $response->assertStatus(200)
        ->assertJsonFragment(['message' => 'Karte erfolgreich erstellt']);

    $createdCard = Card::where('color_id', $cardData['color_id'])
        ->where('image_id', $cardData['image_id'])
        ->latest('id')
        ->first();

    $this->assertNotNull($createdCard, 'Karte nicht in der Datenbank gefunden.');

    $this->assertDatabaseHas('card_action', [
        'card_id' => $createdCard->id,
        'action_id' => $this->action1->id,
    ]);
});

// Testet das Aktualisieren einer bestehenden Karte inkl. Actions
// Überprüft, ob die aktualisierten Daten korrekt in der Datenbank gespeichert wurden
test('update a card', function () {
    $card = Card::factory()->create([
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
    ]);
    $card->action()->attach($this->action1);
    $card->action()->attach($this->action2);

    $updatedCardData = [
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
        'action_id' => [$this->action1->id, $this->action2->id],
    ];

    $response = $this->putJson('/api/cards/' . $card->id, $updatedCardData);
    $response->assertStatus(200)
        ->assertJsonFragment([
            'message' => 'Karte erfolgreich aktualisiert',
        ]);
    $this->assertDatabaseHas('cards', [
        'id' => $card->id,
        'color_id' => $updatedCardData['color_id'],
        'image_id' => $updatedCardData['image_id'],
    ]);
});

// Testet das Löschen einer Karte inkl. ihrer Action-Zuweisungen
// Erwartet, dass die Karte danach nicht mehr in der Datenbank existiert
test('delete a card', function () {
    $card = Card::factory()->create([
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
    ]);
    $card->action()->attach($this->action1);
    $card->action()->attach($this->action2);

    $response = $this->deleteJson('/api/cards/' . $card->id);

    $response->assertStatus(200)
        ->assertJsonFragment([
            'message' => 'Karte erfolgreich gelöscht',
        ]);

    $this->assertDatabaseMissing('cards', [
        'id' => $card->id,
    ]);
});

// Testet das Löschen einer nicht vorhandenen Karte
// Erwartet wird ein 404-Status mit entsprechender Fehlermeldung
test('delete a card that does not exist', function(){
    $response = $this->deleteJson('/api/cards/9999');

    $response->assertStatus(404)
        ->assertJsonFragment([
            'message' => 'Karte nicht gefunden',
        ]);
});

// Testet das Aktualisieren einer nicht existierenden Karte
// Erwartet wird ein 404-Status mit Fehlernachricht
test('update a card that does not exist', function(){
    $card = Card::factory()->create([
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
    ]);
    $card->action()->attach($this->action1);
    $card->action()->attach($this->action2);

    $updatedCardData = [
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
        'action_id' => [$this->action1->id, $this->action2->id],
    ];

    $response = $this->putJson('/api/cards/9999', $updatedCardData);
    $response->assertStatus(404)
        ->assertJsonFragment([
            'message' => 'Karte nicht gefunden',
        ]);
});

// Testet das Erstellen einer Karte mit ungültigen bzw. fehlenden Daten
// Erwartet wird ein 422-Status und eine Validierungsfehlermeldung
test('create a card with invalid data', function(){
    $cardData = [
        'color_id' => null,
        'image_id' => null,
        'action_id' => [],
    ];

    $response = $this->postJson('/api/cards', $cardData);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['color_id', 'image_id', 'action_id']);
});

// Testet das Abrufen einer nicht existierenden Karte
// Erwartet wird ein 404-Status und eine passende Fehlermeldung
test('get a card that does not exist', function(){
    $response = $this->getJson('/api/cards/9999');

    $response->assertStatus(404)
        ->assertJsonFragment([
            'message' => 'Karte nicht gefunden',
        ]);
    });


// Führt eine frische Migration und ein Seeding der Datenbank durch
// Erwartet wird, dass genau 5 Farben in der Datenbank existieren
test('refill the db', function () {
    Artisan::call('migrate:fresh');
    Artisan::call('db:seed');

    $this->assertDatabaseCount('colors', 5);
});
