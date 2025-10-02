<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Action;
use App\Models\Card;
use App\Models\Color;
use App\Models\Image;
use App\Models\HouseRule;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::factory()
            ->count(10)
            ->sequence(fn($sequence) => [
                'name' => 'player' . ($sequence->index + 1),
                'email' => 'player' . ($sequence->index + 1) . '@gmail.com',
                'password' => Hash::make('password' . ($sequence->index + 1)),
            ])
            ->create();

        $actionNames = [
            '0',
            '1',
            '2',
            '3',
            '4',
            '5',
            '6',
            '7',
            '8',
            '9',
            'reverse',
            'skip',
            '+2',
            '+4',
            'wild',
        ];

        foreach ($actionNames as $name) {
            Action::factory()->create(['action_name' => $name]);
        }

        $colorNames = [
            'blue',
            'red',
            'yellow',
            'green',
        ];

        foreach ($colorNames as $name) {
            Color::factory()->create(['color' => $name]);
        }
        $imagePaths = [
            'blue_0',
            'blue_1',
            'blue_2',
            'blue_3',
            'blue_4',
            'blue_5',
            'blue_6',
            'blue_7',
            'blue_8',
            'blue_9',
            'blue_reverse',
            'blue_skip',
            'blue_plus2',
            'wild_plus4',
            'wild',
            'red_0',
            'red_1',
            'red_2',
            'red_3',
            'red_4',
            'red_5',
            'red_6',
            'red_7',
            'red_8',
            'red_9',
            'red_reverse',
            'red_skip',
            'red_plus2',
            'wild_plus4',
            'wild',
            'yellow_0',
            'yellow_1',
            'yellow_2',
            'yellow_3',
            'yellow_4',
            'yellow_5',
            'yellow_6',
            'yellow_7',
            'yellow_8',
            'yellow_9',
            'yellow_reverse',
            'yellow_skip',
            'yellow_plus2',
            'wild_plus4',
            'wild',
            'green_0',
            'green_1',
            'green_2',
            'green_3',
            'green_4',
            'green_5',
            'green_6',
            'green_7',
            'green_8',
            'green_9',
            'green_reverse',
            'green_skip',
            'green_plus2',
            'wild_plus4',
            'wild',
            'wild_plus4',
            'wild',
        ];

        foreach ($imagePaths as $imagePath) {
            Image::factory()->create(['bild_value' => $imagePath]);
        }

        $cardsArray = [
            [['0'], 'blue', 'blue_0'],
            [['1'], 'blue', 'blue_1'],
            [['1'], 'blue', 'blue_1'],
            [['2'], 'blue', 'blue_2'],
            [['2'], 'blue', 'blue_2'],
            [['3'], 'blue', 'blue_3'],
            [['3'], 'blue', 'blue_3'],
            [['4'], 'blue', 'blue_4'],
            [['4'], 'blue', 'blue_4'],
            [['5'], 'blue', 'blue_5'],
            [['5'], 'blue', 'blue_5'],
            [['6'], 'blue', 'blue_6'],
            [['6'], 'blue', 'blue_6'],
            [['7'], 'blue', 'blue_7'],
            [['7'], 'blue', 'blue_7'],
            [['8'], 'blue', 'blue_8'],
            [['8'], 'blue', 'blue_8'],
            [['9'], 'blue', 'blue_9'],
            [['9'], 'blue', 'blue_9'],
            [['reverse'], 'blue', 'blue_reverse'],
            [['reverse'], 'blue', 'blue_reverse'],
            [['skip'], 'blue', 'blue_skip'],
            [['skip'], 'blue', 'blue_skip'],
            [['+2'], 'blue', 'blue_plus2'],
            [['+2'], 'blue', 'blue_plus2'],
            [['wild'], 'blue', 'wild'],
            [['+4', 'wild'], 'blue', 'wild_plus4'],
            [['0'], 'red', 'red_0'],
            [['1'], 'red', 'red_1'],
            [['1'], 'red', 'red_1'],
            [['2'], 'red', 'red_2'],
            [['2'], 'red', 'red_2'],
            [['3'], 'red', 'red_3'],
            [['3'], 'red', 'red_3'],
            [['4'], 'red', 'red_4'],
            [['4'], 'red', 'red_4'],
            [['5'], 'red', 'red_5'],
            [['5'], 'red', 'red_5'],
            [['6'], 'red', 'red_6'],
            [['6'], 'red', 'red_6'],
            [['7'], 'red', 'red_7'],
            [['7'], 'red', 'red_7'],
            [['8'], 'red', 'red_8'],
            [['8'], 'red', 'red_8'],
            [['9'], 'red', 'red_9'],
            [['9'], 'red', 'red_9'],
            [['reverse'], 'red', 'red_reverse'],
            [['reverse'], 'red', 'red_reverse'],
            [['skip'], 'red', 'red_skip'],
            [['skip'], 'red', 'red_skip'],
            [['+2'], 'red', 'red_plus2'],
            [['+2'], 'red', 'red_plus2'],
            [['+4', 'wild'], 'red', 'wild_plus4'],
            [['wild'], 'red', 'wild'],
            [['0'], 'yellow', 'yellow_0'],
            [['1'], 'yellow', 'yellow_1'],
            [['1'], 'yellow', 'yellow_1'],
            [['2'], 'yellow', 'yellow_2'],
            [['2'], 'yellow', 'yellow_2'],
            [['3'], 'yellow', 'yellow_3'],
            [['3'], 'yellow', 'yellow_3'],
            [['4'], 'yellow', 'yellow_4'],
            [['4'], 'yellow', 'yellow_4'],
            [['5'], 'yellow', 'yellow_5'],
            [['5'], 'yellow', 'yellow_5'],
            [['6'], 'yellow', 'yellow_6'],
            [['6'], 'yellow', 'yellow_6'],
            [['7'], 'yellow', 'yellow_7'],
            [['7'], 'yellow', 'yellow_7'],
            [['8'], 'yellow', 'yellow_8'],
            [['8'], 'yellow', 'yellow_8'],
            [['9'], 'yellow', 'yellow_9'],
            [['9'], 'yellow', 'yellow_9'],
            [['reverse'], 'yellow', 'yellow_reverse'],
            [['reverse'], 'yellow', 'yellow_reverse'],
            [['skip'], 'yellow', 'yellow_skip'],
            [['skip'], 'yellow', 'yellow_skip'],
            [['+2'], 'yellow', 'yellow_plus2'],
            [['+2'], 'yellow', 'yellow_plus2'],
            [['wild'], 'yellow', 'wild'],
            [['+4', 'wild'], 'yellow', 'wild_plus4'],
            [['0'], 'green', 'green_0'],
            [['1'], 'green', 'green_1'],
            [['1'], 'green', 'green_1'],
            [['2'], 'green', 'green_2'],
            [['2'], 'green', 'green_2'],
            [['3'], 'green', 'green_3'],
            [['3'], 'green', 'green_3'],
            [['4'], 'green', 'green_4'],
            [['4'], 'green', 'green_4'],
            [['5'], 'green', 'green_5'],
            [['5'], 'green', 'green_5'],
            [['6'], 'green', 'green_6'],
            [['6'], 'green', 'green_6'],
            [['7'], 'green', 'green_7'],
            [['7'], 'green', 'green_7'],
            [['8'], 'green', 'green_8'],
            [['8'], 'green', 'green_8'],
            [['9'], 'green', 'green_9'],
            [['9'], 'green', 'green_9'],
            [['reverse'], 'green', 'green_reverse'],
            [['reverse'], 'green', 'green_reverse'],
            [['skip'], 'green', 'green_skip'],
            [['skip'], 'green', 'green_skip'],
            [['+2'], 'green', 'green_plus2'],
            [['+2'], 'green', 'green_plus2'],
            [['wild'], 'green', 'wild'],
            [['+4', 'wild'], 'green', 'wild_plus4'],
        ];

        foreach ($cardsArray as $card) {
            $actionNames = $card[0];
            $color = Color::where('color', $card[1])->first();
            $image = Image::where('bild_value', $card[2])->first();

            $cardModel = Card::factory()->create([
                'color_id' => $color->id,
                'image_id' => $image->id,
            ]);

            if ($actionNames) {
                $actions = Action::whereIn('action_name', $actionNames)->pluck('id'); // Get all matching action IDs
                $cardModel->action()->attach($actions);
            }
        };

        $houseRules = [
            [
                'identifier' => 'throwIn',
                'name_en' => 'Throw in',
                'name_de' => 'Reinwerfen',
                'description_en' => 'If both the color and action of the top card match a card in your hand, you can play that card even if it is not your turn.',
                'description_de' => 'Wenn sowohl die Farbe als auch die Aktion der obersten Karte mit einer Karte in deiner Hand übereinstimmen, kannst du diese Karte spielen, auch wenn es nicht dein Zug ist.',
            ],
            [
                'identifier' => 'drawUntilPlayable',
                'name_en' => 'Draw until you can play',
                'name_de' => 'Karten ziehen bis man spielen kann',
                'description_en' => 'You have to draw until you can play a card.',
                'description_de' => 'Man muss Karten ziehen, bis eine Karte gespielt werden kann.',
            ],
            [
                'identifier' => 'stackPlusTwo',
                'name_en' => 'Stack +2 cards',
                'name_de' => '+2 Karten stapelbar',
                'description_en' => 'If a player plays a +2 card, the next player can also play a +2 card, stacking the penalty. The next player must draw the total number of cards.',
                'description_de' => 'Wenn ein Spieler eine +2 Karte spielt, kann der nächste Spieler auch eine +2 Karte spielen, um die Strafe zu stapeln. Der nächste Spieler muss die Gesamtzahl der Karten ziehen.',
            ],
            [
                'identifier' => 'stackPlusFour',
                'name_en' => 'Stack +4 cards',
                'name_de' => '+4 Karten stapelbar',
                'description_en' => 'If a player plays a +4 card, the next player can also play a +4 card, stacking the penalty. The next player must draw the total number of cards.',
                'description_de' => 'Wenn ein Spieler eine +4 Karte spielt, kann der nächste Spieler auch eine +4 Karte spielen, um die Strafe zu stapeln. Der nächste Spieler muss die Gesamtzahl der Karten ziehen.',
            ],
            [
                'identifier' => 'stackTwoOnFourSameColor',
                'name_en' => 'Stack +2 on +4 of same color',
                'name_de' => '+2 auf +4 derselben Farbe stapelbar',
                'description_en' => 'If a player plays a +4 card, the next player can play a +2 card of the same color, stacking the penalty. The next player must draw the total number of cards.',
                'description_de' => 'Wenn ein Spieler eine +4 Karte spielt, kann der nächste Spieler eine +2 Karte derselben Farbe spielen, um die Strafe zu stapeln. Der nächste Spieler muss die Gesamtzahl der Karten ziehen.',
            ],
        ];

        foreach ($houseRules as $rule) {
            HouseRule::factory()->create($rule);
        }
    }
}
