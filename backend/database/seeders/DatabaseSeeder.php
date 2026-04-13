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
            [
                'name' => 'Kigali Genocide Memorial',
                'description' => 'A place of remembrance and learning.',
                'long_description' => 'The Kigali Genocide Memorial serves as a place of remembrance for the 1994 Genocide against the Tutsi. It provides visitors with a comprehensive and sobering understanding of the historical events.',
                'image_url' => 'https://picsum.photos/seed/kigali-memorial/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'Inema Arts Centre',
                'description' => 'A vibrant hub for contemporary African art.',
                'long_description' => 'Founded by brothers and self-taught artists, Inema Arts Centre provides space for artists in residence to explore their creative talent, featuring colorful contemporary African paintings and sculptures.',
                'image_url' => 'https://picsum.photos/seed/inema/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'King\'s Palace Museum',
                'description' => 'A reconstruction of the traditional royal residence.',
                'long_description' => 'Located in Nyanza, this museum offers a detailed look into the traditional seat of Rwanda\'s monarchy. The beautifully crafted thatched dwelling is accompanied by long-horned Inyambo cattle.',
                'image_url' => 'https://picsum.photos/seed/kings-palace/800/600',
                'location' => 'Nyanza',
            ],
            [
                'name' => 'Mount Bisoke',
                'description' => 'An active volcano with a stunning crater lake.',
                'long_description' => 'Part of the Virunga Mountains, hiking Mount Bisoke is a popular activity. The summit reveals a pristine crater lake, and the trek offers chances to see diverse flora and fauna.',
                'image_url' => 'https://picsum.photos/seed/bisoke/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Mount Karisimbi',
                'description' => 'The highest peak in Rwanda.',
                'long_description' => 'Standing at 4,507 meters, it is the highest of the eight major mountains of the mountain range. Climbing Karisimbi is a two-day expedition offering exceptional views.',
                'image_url' => 'https://picsum.photos/seed/karisimbi/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Ndaba Rock',
                'description' => 'A legendary rock with cascading waterfalls.',
                'long_description' => 'Located near Karongi, Ndaba Rock is famous for its cultural myth and the beautiful waterfalls flowing over it, making it a perfect scenic stop.',
                'image_url' => 'https://picsum.photos/seed/ndaba/800/600',
                'location' => 'Karongi',
            ],
            [
                'name' => 'Rugezi Swamp',
                'description' => 'A high-altitude wetland hosting diverse birdlife.',
                'long_description' => 'This significant wetland is an Important Bird Area, hosting the endangered Grauer\'s swamp warbler. It offers excellent eco-tourism and bird watching opportunities.',
                'image_url' => 'https://picsum.photos/seed/rugezi/800/600',
                'location' => 'Burera',
            ],
            [
                'name' => 'Fazenda Sengha',
                'description' => 'Outdoor adventure and horseback riding.',
                'long_description' => 'Located on Mount Kigali, Fazenda Sengha offers recreational activities including horseback riding, zip-lining, and archery with a great view of the city.',
                'image_url' => 'https://picsum.photos/seed/fazenda/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'Nyamata Church Memorial',
                'description' => 'A powerful memorial site.',
                'long_description' => 'Nyamata Church is a genocide memorial where artifacts and remains are preserved to honor the victims who sought refuge there during the 1994 genocide.',
                'image_url' => 'https://picsum.photos/seed/nyamata/800/600',
                'location' => 'Bugesera',
            ],
            [
                'name' => 'Ntarama Memorial',
                'description' => 'A preserved historical church site.',
                'long_description' => 'Another profound memorial site in the Bugesera district, preserved to remember the lives lost and educate visitors about the history of the 1994 genocide.',
                'image_url' => 'https://picsum.photos/seed/ntarama/800/600',
                'location' => 'Bugesera',
            ],
            [
                'name' => 'Iby\'iwacu Cultural Village',
                'description' => 'Experience traditional Rwandan culture face-to-face.',
                'long_description' => 'Located near Volcanoes National Park, this village allows visitors to experience traditional Rwandan lifestyle, including drumming, dancing, and local brewing.',
                'image_url' => 'https://picsum.photos/seed/ibyiwacu/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Musanze Caves',
                'description' => 'Ancient volcanic formation exploring.',
                'long_description' => 'Formed millions of years ago by ancient volcanic activity, these caves span over two kilometers and provide a fascinating underground adventure.',
                'image_url' => 'https://picsum.photos/seed/caves/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Lake Burera',
                'description' => 'A breathtaking twin lake nestled in the hills.',
                'long_description' => 'One of the twin lakes, Lake Burera offers stunning deep blue waters surrounded by steep hills and a perfect backdrop of the Virunga volcanoes.',
                'image_url' => 'https://picsum.photos/seed/burera/800/600',
                'location' => 'Burera',
            ],
            [
                'name' => 'Lake Ruhondo',
                'description' => 'The serene twin to Lake Burera.',
                'long_description' => 'Located close to Lake Burera, Lake Ruhondo provides peaceful boat rides, exceptional bird watching, and a quiet retreat into nature.',
                'image_url' => 'https://picsum.photos/seed/ruhondo/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Mount Kigali',
                'description' => 'The highest point in the capital.',
                'long_description' => 'Not entirely a mountain but a large hill making up a major part of the city. It provides panoramic views of Kigali and multiple hiking trails.',
                'image_url' => 'https://picsum.photos/seed/mountkigali/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'Kimironko Market',
                'description' => 'The busiest and most vibrant market in Kigali.',
                'long_description' => 'A sprawling, covered market where you can find fresh produce, local crafts, vibrant fabrics (kitenge), and experience the true hustle and bustle of local life.',
                'image_url' => 'https://picsum.photos/seed/kimironko/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'Camp Kigali Memorial',
                'description' => 'A tribute to the ten Belgian peacekeepers.',
                'long_description' => 'This small memorial features ten stone pillars, representing the ten Belgian UN soldiers who lost their lives on the first day of the 1994 genocide.',
                'image_url' => 'https://picsum.photos/seed/campkigali/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'Kandt House Museum',
                'description' => 'Dedicated to natural history.',
                'long_description' => 'The former home of Richard Kandt, this museum covers Rwanda\'s flora, fauna, geology and the biological history of the country.',
                'image_url' => 'https://picsum.photos/seed/kandt/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'Kigali City Tower',
                'description' => 'A modern symbol of development.',
                'long_description' => 'The tallest building in Kigali, featuring offices, retail shops, and a cinema, representing the rapid modernization of the city.',
                'image_url' => 'https://picsum.photos/seed/kigalitower/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'Ethnographic Museum',
                'description' => 'The finest ethnographic collection in Africa.',
                'long_description' => 'Located in Huye, the museum provides a comprehensive look into pre-colonial Rwandan lifestyle, tools, architecture, and social structures.',
                'image_url' => 'https://picsum.photos/seed/ethnographic/800/600',
                'location' => 'Huye',
            ],
            [
                'name' => 'Rubavu Beach',
                'description' => 'Sandy shores on the edge of Lake Kivu.',
                'long_description' => 'Rubavu provides tropical-feeling beaches alongside Lake Kivu, with palm trees, waterfront dining, and relaxing atmospheres.',
                'image_url' => 'https://picsum.photos/seed/rubavubeach/800/600',
                'location' => 'Rubavu',
            ],
            [
                'name' => 'Gishwati-Mukura National Park',
                'description' => 'A recently rehabilitated forest reserve.',
                'long_description' => 'Rwanda\'s newest national park composed of two separate forests. It is being restored to protect its unique biodiversity and primate populations.',
                'image_url' => 'https://picsum.photos/seed/gishwati/800/600',
                'location' => 'Rutsiro',
            ],
            [
                'name' => 'Mount Sabinyo',
                'description' => 'The oldest volcano in the Virunga range.',
                'long_description' => 'Nicknamed "Old Man\'s Teeth" due to its jagged summit. Hiking it takes you to the tri-border point of Rwanda, Uganda, and the DRC.',
                'image_url' => 'https://picsum.photos/seed/sabinyo/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Mount Gahinga',
                'description' => 'A dormant volcano with a swampy caldera.',
                'long_description' => 'A relatively easier hike among the Virungas. The top features a swampy caldera, and the slopes are home to various unique bird species.',
                'image_url' => 'https://picsum.photos/seed/gahinga/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Mount Muhabura',
                'description' => 'A steep and challenging climb.',
                'long_description' => 'Known as "The Guide", this steep volcano offers incredible panoramic views spanning traditional farming areas and twin lakes from its summit.',
                'image_url' => 'https://picsum.photos/seed/muhabura/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Karisoke Research Center',
                'description' => 'The foundation of Dian Fossey\'s work.',
                'long_description' => 'Famous for the studies of mountain gorillas by Dian Fossey, the center continues vital conservation efforts to this day.',
                'image_url' => 'https://picsum.photos/seed/karisoke/800/600',
                'location' => 'Musanze',
            ],
            [
                'name' => 'Bisesero Genocide Memorial',
                'description' => 'The Memorial of Resistance.',
                'long_description' => 'A unique memorial recognizing the fierce resistance put up by the local population in the hills of Bisesero during the 1994 genocide.',
                'image_url' => 'https://picsum.photos/seed/bisesero/800/600',
                'location' => 'Karongi',
            ],
            [
                'name' => 'Murambi Memorial',
                'description' => 'A profound historical site.',
                'long_description' => 'One of the most graphic memorials in the country, illustrating the tragic events of the 1994 genocide in a former technical school.',
                'image_url' => 'https://picsum.photos/seed/murambi/800/600',
                'location' => 'Nyamagabe',
            ],
            [
                'name' => 'Kigali Cultural Village',
                'description' => 'Music, art, and food gathering space.',
                'long_description' => 'An ongoing project meant to showcase Rwanda\'s traditional and contemporary arts, music, and food in a vibrant setting.',
                'image_url' => 'https://picsum.photos/seed/culturalvillage/800/600',
                'location' => 'Kigali',
            ],
            [
                'name' => 'Congo Nile Trail',
                'description' => 'A premier hiking and biking trail.',
                'long_description' => 'Stretching along the shores of Lake Kivu, this multi-day trail immerses travelers in diverse landscapes, rural villages, and coffee plantations.',
                'image_url' => 'https://picsum.photos/seed/congotrail/800/600',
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
            [
                'name' => 'James Nkurunziza',
                'bio' => 'A nature enthusiast who loves leading adventurous hikes through the Akagera plains.',
                'image_url' => 'assets/images/guide4.jpg',
                'experience_years' => 10,
                'rating' => 5,
            ],
            [
                'name' => 'Alice Mutamuliza',
                'bio' => 'Passionate about the vibrant culture and scenic beauty of Lake Kivu.',
                'image_url' => 'assets/images/guide5.jpg',
                'experience_years' => 7,
                'rating' => 4,
            ],
            [
                'name' => 'David Nzamwita',
                'bio' => 'Experienced in navigating the dense trails of Nyungwe Forest.',
                'image_url' => 'assets/images/guide6.jpg',
                'experience_years' => 15,
                'rating' => 5,
            ],
            [
                'name' => 'Grace Iradukunda',
                'bio' => 'Expert in organizing seamless and engaging group tours all over the country.',
                'image_url' => 'assets/images/guide7.jpg',
                'experience_years' => 9,
                'rating' => 5,
            ],
            [
                'name' => 'Eric Ndayisaba',
                'bio' => 'Specialized in community-led initiatives and village tours.',
                'image_url' => null,
                'experience_years' => 4,
                'rating' => 4,
            ],
            [
                'name' => 'Clementine Uwimana',
                'bio' => 'An expert in traditional weaving and local crafts tours.',
                'image_url' => null,
                'experience_years' => 6,
                'rating' => 5,
            ],
            [
                'name' => 'Fabrice Twahirwa',
                'bio' => 'Loves off-the-beaten-path trails and adventure cycling.',
                'image_url' => null,
                'experience_years' => 3,
                'rating' => 4,
            ],
            [
                'name' => 'Chantal Mukamana',
                'bio' => 'Deep knowledge of Rwandan history and museum tours.',
                'image_url' => null,
                'experience_years' => 8,
                'rating' => 5,
            ],
            [
                'name' => 'Patrick Niyonzima',
                'bio' => 'Expert tracker and wildlife photographer.',
                'image_url' => null,
                'experience_years' => 11,
                'rating' => 5,
            ],
            [
                'name' => 'Divine Uwamahoro',
                'bio' => 'Creates beautiful culinary and coffee tasting experiences.',
                'image_url' => null,
                'experience_years' => 5,
                'rating' => 5,
            ],
            [
                'name' => 'Olivier Bizimana',
                'bio' => 'A versatile guide for all kinds of national parks.',
                'image_url' => null,
                'experience_years' => 7,
                'rating' => 4,
            ],
            [
                'name' => 'Josiane Kakuze',
                'bio' => 'Focused on eco-tourism and sustainable travel practices.',
                'image_url' => null,
                'experience_years' => 9,
                'rating' => 5,
            ],
        ];

        foreach ($guides as $guide) {
            TourGuide::create($guide);
        }
    }
}
