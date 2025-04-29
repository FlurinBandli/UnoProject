<?php

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use App\Models\Picture;
use App\Http\Controllers\CardController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->color = Color::factory()->create();
    $this->image = Picture::factory()->create();
    $this->action1 = Action::factory()->create();
    $this->action2 = Action::factory()->create();

});

test('list all cards', function () {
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
    $this->card = Card::factory()->create([
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
    ]);
    $this->card->action()->attach($this->action1);
    $this->card->action()->attach($this->action2);


    $cardData = [
        'color_id' => $this->color->id,
        'image_id' => $this->image->id,
        'action_id' => [$this->action1->id, $this->action2->id],
    ];

    $response = $this->postJson('/api/cards', $cardData);

    $response->assertStatus(200)
        ->assertJsonFragment([
            'message' => 'Card created successfully',
        ]);

    $this->assertDatabaseHas('cards', [
        'color_id' => $cardData['color_id'],
        'image_id' => $cardData['image_id'],
    ]);

    $this->assertDatabaseHas('card_action', [
        'card_id' => $this->card->id,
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
