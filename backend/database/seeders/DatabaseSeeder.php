<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\TourGuide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Destinations
        $destinations = [
            [
                'name' => 'Volcanoes National Park',
                'description' => 'Home to the majestic Mountain Gorillas.',
                'long_description' => 'Volcanoes National Park is situated in northwestern Rwanda and borders Virunga National Park in the Democratic Republic of Congo and Mgahinga Gorilla National Park in Uganda. The national park is known as a haven for the rare and endangered mountain gorilla and golden monkeys.',
                'image_url' => 'assets/images/volcanoes.png',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Akagera National Park',
                'description' => 'A classic African savannah experience.',
                'long_description' => 'Akagera National Park is located in the east of Rwanda, bordering Tanzania. It is characterized by woodland, swamps, low mountains and savannah. The varied terrain shelters wildlife including zebras, giraffes, elephants, lions and hundreds of bird species, such as the rare shoebill stork.',
                'image_url' => 'assets/images/akagera.png',
                'location' => 'Kayonza',
            ],
            [
                'name' => 'Nyungwe Forest',
                'description' => 'Ancient rainforest with rich biodiversity.',
                'long_description' => 'Nyungwe Forest is one of the oldest rainforests in Africa. It is a primate paradise, home to 13 species including chimpanzees and Colobus monkeys. Key highlights include the Canopy Walkway, which offers a unique perspective of the forest from above.',
                'image_url' => 'assets/images/nyungwe.png',
                'location' => 'Nyamagabe',
            ],
            [
                'name' => 'Lake Kivu',
                'description' => 'Relaxing beaches and beautiful islands.',
                'long_description' => 'Lake Kivu is one of the African Great Lakes. It lies on the border between the Democratic Republic of the Congo and Rwanda. The lake is a popular getaway for swimming, kayaking, and sunset cruises, offering breathtaking views of the surrounding hills.',
                'image_url' => 'assets/images/kivu.png',
                'location' => 'Rubavu',
            ],
        ];

        foreach ($destinations as $dest) {
            Destination::create(array_merge($dest, ['slug' => Str::slug($dest['name'])]));
        }

        // Tour Guides
        $guides = [
            [
                'name' => 'Jean-Paul Habimana',
                'bio' => 'An expert in wildlife conversation and gorilla trekking with over 12 years of experience.',
                'image_url' => 'assets/images/guide1.png',
                'experience_years' => 12,
                'rating' => 5,
            ],
            [
                'name' => 'Marie Claire Uwase',
                'bio' => 'Specializes in cultural heritage and bird watching tours across Rwanda.',
                'image_url' => 'assets/images/guide2.png',
                'experience_years' => 8,
                'rating' => 4,
            ],
            [
                'name' => 'Emmanuel Mugisha',
                'bio' => 'Lover of history and city tours, making Kigali come alive for visitors.',
                'image_url' => 'assets/images/guide3.png',
                'experience_years' => 5,
                'rating' => 5,
            ],
        ];

        foreach ($guides as $guide) {
            TourGuide::create($guide);
        }
    }
}
