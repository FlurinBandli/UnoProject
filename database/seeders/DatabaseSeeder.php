<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Action;
use App\Models\Card;
use App\Models\Color;
use App\Models\Picture;
use App\Models\HouseRule;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::factory(10)->create();

        $actionNames = [
            '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'reverse', 'skip', '+2', '+4', 'wild',
        ];

        foreach ($actionNames as $name) {
            Action::factory()->create(['action_name' => $name]);
        }

        $colorNames = [
            'blue', 'red', 'yellow', 'green', 'black',
        ];

        foreach ($colorNames as $name) {
            Color::factory()->create(['color' => $name]);
        }

        $imagePaths = [ 'path1', 'path2', 'path3', 'path4', 'path5', 'path6', 'path7', 'path8', 'path9',
                    'path10', 'path11', 'path12', 'path13', 'path14', 'path15', 'path16', 'path17', 'path18', 'path19',
                    'path20', 'path21', 'path22', 'path23', 'path24', 'path25', 'path26', 'path27', 'path28', 'path29',
                    'path30', 'path31', 'path32', 'path33', 'path34', 'path35', 'path36', 'path37', 'path38', 'path39',
                    'path40', 'path41', 'path42', 'path43', 'path44', 'path45', 'path46', 'path47', 'path48', 'path49',
                    'path50', 'path51', 'path52', 'path53', 'path54', 'path55', 'path56', 'path57', 'path58', 'path59',
                    'path60', 'path61', 'path62',];

        foreach ($imagePaths as $imagePath) {
            Picture::factory()->create(['bild_value' => $imagePath]);
        }

        $cardsArray = [
            [['0'], 'blue', 'path1'],
            [['1'], 'blue', 'path2'],
            [['2'], 'blue', 'path3'],
            [['3'], 'blue', 'path4'],
            [['4'], 'blue', 'path5'],
            [['5'], 'blue', 'path6'],
            [['6'], 'blue', 'path7'],
            [['7'], 'blue', 'path8'],
            [['8'], 'blue', 'path9'],
            [['9'], 'blue', 'path10'],
            [['reverse'], 'blue', 'path11'],
            [['skip'], 'blue', 'path12'],
            [['+2'], 'blue', 'path13'],
            [['+4', 'wild'], 'blue', 'path14'],
            [['wild'], 'blue', 'path15'],
            [['0'], 'red', 'path16'],
            [['1'], 'red', 'path17'],
            [['2'], 'red', 'path18'],
            [['3'], 'red', 'path19'],
            [['4'], 'red', 'path20'],
            [['5'], 'red', 'path21'],
            [['6'], 'red', 'path22'],
            [['7'], 'red', 'path23'],
            [['8'], 'red', 'path24'],
            [['9'], 'red', 'path25'],
            [['reverse'], 'red', 'path26'],
            [['skip'], 'red', 'path27'],
            [['+2'], 'red', 'path28'],
            [['+4', 'wild'], 'red', 'path29'],
            [['wild'], 'red', 'path30'],
            [['0'], 'yellow', 'path31'],
            [['1'], 'yellow', 'path32'],
            [['2'], 'yellow', 'path33'],
            [['3'], 'yellow', 'path34'],
            [['4'], 'yellow', 'path35'],
            [['5'], 'yellow', 'path36'],
            [['6'], 'yellow', 'path37'],
            [['7'], 'yellow', 'path38'],
            [['8'], 'yellow', 'path39'],
            [['9'], 'yellow', 'path40'],
            [['reverse'], 'yellow', 'path41'],
            [['skip'], 'yellow', 'path42'],
            [['+2'], 'yellow', 'path43'],
            [['+4', 'wild'], 'yellow', 'path44'],
            [['wild'], 'yellow', 'path45'],
            [['0'], 'green', 'path46'],
            [['1'], 'green', 'path47'],
            [['2'], 'green', 'path48'],
            [['3'], 'green', 'path49'],
            [['4'], 'green', 'path50'],
            [['5'], 'green', 'path51'],
            [['6'], 'green', 'path52'],
            [['7'], 'green', 'path53'],
            [['8'], 'green', 'path54'],
            [['9'], 'green', 'path55'],
            [['reverse'], 'green', 'path56'],
            [['skip'], 'green', 'path57'],
            [['+2'], 'green', 'path58'],
            [['+4', 'wild'], 'green', 'path59'],
            [['wild'], 'green', 'path60'],
            [['+4', 'wild'], 'black', 'path61'],
            [['wild'], 'black', 'path62'],
        ];

        foreach ($cardsArray as $card) {
            $actionNames = $card[0];
            $color = Color::where('color', $card[1])->first();
            $picture = Picture::where('bild_value', $card[2])->first();

            $cardModel = Card::factory()->create([
                'color_id' => $color->id,
                'image_id' => $picture->id,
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
                'description_en' => 'If there are only two players, you have to draw until you can play a card.',
                'description_de' => 'Bei nur zwei Spielern musst man ziehen, bis eine Karte gespielt werden kann.',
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
