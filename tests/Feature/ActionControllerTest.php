<?php

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use App\Models\User;
use App\Http\Controllers\GameController;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(RefreshDatabase::class);

beforeEach(function () {
    User::factory(4)->create();
});

test('Skip action', function () {
   $action = Action::factory()->create(['action_name' => 'skip']);

   $card = Card::factory()->create();
   $card->action()->attach($action->id);

   $response = $this->postJson('/api/action/skip', [
       'card_id' => $card->id,
       'action_id' => $action->id,
   ]);

   $response->assertStatus(200);
   $response->assertJson([
        'success' => true,
        'message' => "Aktion '{$action->action_name}' erfolgreich validiert.",
   ]);
});

test('reverse action', function () {
    $action = Action::factory()->create(['action_name' => 'reverse']);

    $card = Card::factory()->create();
    $card->action()->attach($action->id);

    $response = $this->postJson('/api/action/reverse', [
        'card_id' => $card->id,
        'action_id' => $action->id,
    ]);

    $response->assertStatus(200);
    $response->assertJson([
         'success' => true,
         'message' => "Aktion '{$action->action_name}' erfolgreich validiert.",
    ]);
 });

 test('plusTwo action', function () {
    $action = Action::factory()->create(['action_name' => 'plusTwo']);

    $card = Card::factory()->create();
    $card->action()->attach($action->id);

    $response = $this->postJson('/api/action/plusTwo', [
        'card_id' => $card->id,
        'action_id' => $action->id,
    ]);

    $response->assertStatus(200);
    $response->assertJson([
         'success' => true,
         'message' => "Aktion '{$action->action_name}' erfolgreich validiert.",
    ]);
 });

 test('plusFour action', function () {
    $action = Action::factory()->create(['action_name' => 'plusFour']);
    $color = Color::factory()->create();
    $card = Card::factory()->create();
    $card->action()->attach($action->id);

    $response = $this->postJson('/api/action/plusFour', [
        'card_id' => $card->id,
        'action_id' => $action->id,
        'color_id' => $color->id,
    ]);

    $response->assertStatus(200);
    $response->assertJson([
         'success' => true,
         'message' => "Aktion '{$action->action_name}' erfolgreich validiert. Farbe auf {$color->color} geändert.",
         'color' => $color->color,
    ]);
 });

 test('wild action', function () {
    $action = Action::factory()->create(['action_name' => 'wild']);
    $color = Color::factory()->create();
    $card = Card::factory()->create();
    $card->action()->attach($action->id);


    $response = $this->postJson('/api/action/wild', [
        'card_id' => $card->id,
        'action_id' => $action->id,
        'color_id' => $color->id,
    ]);

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
        'color' => $color->color,
        'message' => "Aktion '{$action->action_name}' erfolgreich validiert. Farbe auf {$color->color} geändert.",
    ]);
 });

 test('numberedCard action', function () {
    $action = Action::factory()->create(['action_name' => 'numberedCard']);

    $card = Card::factory()->create();
    $card->action()->attach($action->id);

    $response = $this->postJson('/api/action/numberedCard', [
        'card_id' => $card->id,
        'action_id' => $action->id,
    ]);

    $response->assertStatus(200);
    $response->assertJson([
         'success' => true,
         'message' => "Aktion '{$action->action_name}' erfolgreich validiert.",
    ]);
 });
