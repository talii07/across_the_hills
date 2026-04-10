<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['REQUEST_URI'];
$parts = explode('/', trim($path, '/'));

// Mock Data (Fallback if DB not ready)
$mock_destinations = [
    [
        'id' => 1,
        'name' => 'Volcanoes National Park',
        'slug' => 'volcanoes-national-park',
        'description' => 'Home to the majestic Mountain Gorillas.',
        'long_description' => 'Volcanoes National Park is situated in northwestern Rwanda and borders Virunga National Park in the Democratic Republic of Congo and Mgahinga Gorilla National Park in Uganda. The national park is known as a haven for the rare and endangered mountain gorilla and golden monkeys.',
        'image_url' => 'assets/images/volcanoes.png',
        'location' => 'Musanze',
    ],
    [
        'id' => 2,
        'name' => 'Akagera National Park',
        'description' => 'A classic African savannah experience.',
        'long_description' => 'Akagera National Park is located in the east of Rwanda, bordering Tanzania. It is characterized by woodland, swamps, low mountains and savannah. The varied terrain shelters wildlife including zebras, giraffes, elephants, lions and hundreds of bird species, such as the rare shoebill stork.',
        'image_url' => 'assets/images/akagera.png',
        'location' => 'Kayonza',
    ],
    [
        'id' => 3,
        'name' => 'Nyungwe Forest',
        'description' => 'Ancient rainforest with rich biodiversity.',
        'long_description' => 'Nyungwe Forest is one of the oldest rainforests in Africa. It is a primate paradise, home to 13 species including chimpanzees and Colobus monkeys. Key highlights include the Canopy Walkway, which offers a unique perspective of the forest from above.',
        'image_url' => 'assets/images/nyungwe.png',
        'location' => 'Nyamagabe',
    ],
    [
        'id' => 4,
        'name' => 'Lake Kivu',
        'description' => 'Relaxing beaches and beautiful islands.',
        'long_description' => 'Lake Kivu is one of the African Great Lakes. It lies on the border between the Democratic Republic of the Congo and Rwanda. The lake is a popular getaway for swimming, kayaking, and sunset cruises, offering breathtaking views of the surrounding hills.',
        'image_url' => 'assets/images/kivu.png',
        'location' => 'Rubavu',
    ]
];

$mock_guides = [
    [
        'id' => 1,
        'name' => 'Jean-Paul Habimana',
        'bio' => 'An expert in wildlife conversation and gorilla trekking with over 12 years of experience.',
        'image_url' => 'assets/images/guide1.png',
        'experience_years' => 12,
        'rating' => 5,
    ],
    [
        'id' => 2,
        'name' => 'Marie Claire Uwase',
        'bio' => 'Specializes in cultural heritage and bird watching tours across Rwanda.',
        'image_url' => 'assets/images/guide2.png',
        'experience_years' => 8,
        'rating' => 4,
    ],
    [
        'id' => 3,
        'name' => 'Emmanuel Mugisha',
        'bio' => 'Lover of history and city tours, making Kigali come alive for visitors.',
        'image_url' => 'assets/images/guide3.png',
        'experience_years' => 5,
        'rating' => 5,
    ]
];

// Simple Router
if ($parts[1] === 'destinations') {
    if (isset($parts[2])) {
        $slug = $parts[2];
        foreach ($mock_destinations as $dest) {
            if ($dest['slug'] === $slug) {
                echo json_encode($dest);
                exit();
            }
        }
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    } else {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : count($mock_destinations);
        echo json_encode(['destinations' => array_slice($mock_destinations, 0, $limit)]);
    }
} elseif ($parts[1] === 'tour-guides') {
    echo json_encode(['guides' => $mock_guides]);
} elseif ($parts[1] === 'bookings' && $method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (isset($input['name'], $input['email'])) {
        // Save to file
        $file = 'submissions.json';
        $current = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
        $input['timestamp'] = date('Y-m-d H:i:s');
        $current[] = $input;
        file_put_contents($file, json_encode($current, JSON_PRETTY_PRINT));
        
        echo json_encode(['message' => 'Booking request submitted successfully', 'booking' => $input]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid data']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found']);
}
