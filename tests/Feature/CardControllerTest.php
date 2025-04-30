<?php

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use App\Models\Picture;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->color = Color::factory()->create();
    $this->image = Picture::factory()->create();
    $this->action1 = Action::factory()->create();
    $this->action2 = Action::factory()->create();

});

test('get all cards', function () {
    $card = Card::factory()->create();
    $card->action()->attach(Action::factory()->create());

    $response = $this->getJson('/api/cards');

    $response->assertStatus(200)
        ->assertJsonFragment([
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name')->toArray(),
        ]);
});

test('get a card by id', function () {
    $card = Card::factory()->create();
    $card->action()->attach(Action::factory()->create());

    $response = $this->getJson('/api/cards/' . $card->id);

    $response->assertStatus(200)
        ->assertJson([
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name')->toArray(),
        ]);
});

test('create a new card', function () {
    $cardData = [
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
        'action_id' => [$this->action1->id, $this->action2->id],
    ];

    $response = $this->postJson('/api/cards', $cardData);

    $response->assertStatus(200)
        ->assertJsonFragment(['message' => 'Card created successfully']);

    $createdCard = Card::where('color_id', $cardData['color_id'])
        ->where('image_id', $cardData['image_id'])
        ->latest('id')
        ->first();

    $this->assertNotNull($createdCard, 'Card was not found in database after creation.');

    $this->assertDatabaseHas('card_action', [
        'card_id' => $createdCard->id,
        'action_id' => $this->action1->id,
    ]);
});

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
            'message' => 'Card updated successfully',
        ]);
    $this->assertDatabaseHas('cards', [
        'id' => $card->id,
        'color_id' => $updatedCardData['color_id'],
        'image_id' => $updatedCardData['image_id'],
    ]);
});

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
            'message' => 'Card deleted successfully',
        ]);

    $this->assertDatabaseMissing('cards', [
        'id' => $card->id,
    ]);
});

test('delete a card that does not exist', function(){
    $response = $this->deleteJson('/api/cards/9999');

    $response->assertStatus(404)
        ->assertJsonFragment([
            'message' => 'Card not found',
        ]);
});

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
            'message' => 'Card not found',
        ]);
});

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

test('get a card that does not exist', function(){
    $response = $this->getJson('/api/cards/9999');

    $response->assertStatus(404)
        ->assertJsonFragment([
            'message' => 'Card not found',
        ]);
    });
