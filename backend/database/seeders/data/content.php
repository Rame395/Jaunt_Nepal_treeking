<?php

// Initial content copied from the original React data files (src/data/*.js).
return array (
  'treks' => 
  array (
    'everest-base-camp' => 
    array (
      'name' => 'Everest Base Camp Trek',
      'region' => 'Everest',
      'days' => 14,
      'altitude' => 5364,
      'difficulty' => 'Challenging',
      'season' => 'Mar–May, Sep–Nov',
      'price' => 1450,
      'image' => 'everest.jpg',
      'summary' => 'Follow Sherpa villages and the Khumbu glacier to the foot of the world’s highest mountain.',
      'itinerary' => 
      array (
        0 => 'Fly Kathmandu to Lukla, walk to Phakding',
        1 => 'Phakding to Namche Bazaar',
        2 => 'Rest and acclimatise in Namche',
        3 => 'Namche to Tengboche',
        4 => 'Tengboche to Dingboche',
        5 => 'Rest day in Dingboche',
        6 => 'Dingboche to Lobuche',
        7 => 'Lobuche to Gorak Shep and Everest Base Camp',
        8 => 'Climb Kala Patthar, descend to Pheriche',
        9 => 'Pheriche to Namche Bazaar',
        10 => 'Namche to Lukla',
        11 => 'Fly Lukla to Kathmandu',
      ),
    ),
    'annapurna-base-camp' => 
    array (
      'name' => 'Annapurna Base Camp Trek',
      'region' => 'Annapurna',
      'days' => 10,
      'altitude' => 4130,
      'difficulty' => 'Moderate',
      'season' => 'Mar–May, Sep–Nov',
      'price' => 980,
      'image' => 'annapurna.jpg',
      'summary' => 'Rhododendron forests, Gurung villages and a sunrise inside a ring of 7,000 m peaks.',
      'itinerary' => 
      array (
        0 => 'Drive Kathmandu to Pokhara',
        1 => 'Drive to Nayapul, walk to Ghandruk',
        2 => 'Ghandruk to Chhomrong',
        3 => 'Chhomrong to Dovan',
        4 => 'Dovan to Machhapuchhre Base Camp',
        5 => 'Annapurna Base Camp, then down to Bamboo',
        6 => 'Bamboo to Jhinu Danda hot springs',
        7 => 'Jhinu to Nayapul, drive to Pokhara',
        8 => 'Return to Kathmandu',
      ),
    ),
    'langtang-valley' => 
    array (
      'name' => 'Langtang Valley Trek',
      'region' => 'Langtang',
      'days' => 8,
      'altitude' => 3870,
      'difficulty' => 'Easy–Moderate',
      'season' => 'Mar–May, Sep–Nov',
      'price' => 720,
      'image' => 'mustang.jpg',
      'summary' => 'A short trek close to Kathmandu through Tamang villages, yak pastures and glacier views.',
      'itinerary' => 
      array (
        0 => 'Drive Kathmandu to Syabrubesi',
        1 => 'Syabrubesi to Lama Hotel',
        2 => 'Lama Hotel to Langtang Village',
        3 => 'Langtang to Kyanjin Gompa',
        4 => 'Explore Kyanjin Ri',
        5 => 'Kyanjin to Lama Hotel',
        6 => 'Lama Hotel to Syabrubesi',
        7 => 'Drive to Kathmandu',
      ),
    ),
    'manaslu-circuit' => 
    array (
      'name' => 'Manaslu Circuit Trek',
      'region' => 'Manaslu',
      'days' => 16,
      'altitude' => 5160,
      'difficulty' => 'Challenging',
      'season' => 'Mar–May, Sep–Nov',
      'price' => 1890,
      'image' => 'everest.jpg',
      'summary' => 'A remote circuit around the eighth highest mountain, crossing the Larkya La pass.',
      'itinerary' => 
      array (
        0 => 'Drive Kathmandu to Soti Khola',
        1 => 'Soti Khola to Machha Khola',
        2 => 'Machha Khola to Jagat',
        3 => 'Jagat to Deng',
        4 => 'Deng to Namrung',
        5 => 'Namrung to Samagaon',
        6 => 'Rest day in Samagaon',
        7 => 'Samagaon to Samdo',
        8 => 'Samdo to Dharamsala',
        9 => 'Cross Larkya La to Bimthang',
        10 => 'Bimthang to Tilije',
        11 => 'Tilije to Dharapani, drive onward',
        12 => 'Return to Kathmandu',
      ),
    ),
  ),
  'regions' =>
  array (
    0 =>
    array (
      'name' => 'Everest',
      'slug' => 'everest',
      'description' => 'A high-altitude journey through Sherpa villages and the Khumbu beneath Mount Everest.',
      'content' => '<h2>Explore the Everest region</h2><p>The Khumbu route follows the Dudh Koshi valley through Sherpa settlements, forests and alpine landscapes to the foot of Everest. Namche Bazaar and Tengboche offer memorable stops along the way.</p><h3>Plan for altitude</h3><p>Allow time to acclimatize and follow a gradual itinerary. Conditions can change quickly at high elevations, so bring suitable layers and consult your guide about the day’s route.</p>',
    ),
    1 =>
    array (
      'name' => 'Annapurna',
      'slug' => 'annapurna',
      'description' => 'Discover varied Himalayan trails, mountain villages and the Annapurna Sanctuary.',
      'content' => '<h2>Explore the Annapurna region</h2><p>Annapurna routes pass through hillside villages, terraced fields and changing forest landscapes, with broad views of the Annapurna range. The Annapurna Base Camp trail leads into a dramatic mountain sanctuary.</p><h3>Choose your route</h3><p>There are options for different trip lengths and fitness levels. Spring and autumn are popular seasons; check local trail and weather conditions before setting out.</p>',
    ),
    2 =>
    array (
      'name' => 'Langtang',
      'slug' => 'langtang',
      'description' => 'Trek north of Kathmandu through Tamang communities, forests and open mountain valleys.',
      'content' => '<h2>Explore the Langtang region</h2><p>Langtang Valley offers a rewarding Himalayan journey within reach of Kathmandu. The trail climbs from Syabrubesi through forest and Tamang villages toward Kyanjin Gompa, with views of surrounding peaks and glaciers.</p><h3>A quieter valley journey</h3><p>Take time to acclimatize as the route gains elevation, and ask locally about trail conditions and suitable day hikes from Kyanjin Gompa.</p>',
    ),
    3 =>
    array (
      'name' => 'Manaslu',
      'slug' => 'manaslu',
      'description' => 'Follow a remote mountain circuit through the Budhi Gandaki valley and across Larkya La.',
      'content' => '<h2>Explore the Manaslu region</h2><p>The Manaslu Circuit follows the Budhi Gandaki valley through varied landscapes and traditional mountain settlements before crossing the high Larkya La pass. It is a longer, more demanding trek than many routes in Nepal.</p><h3>Prepare for a remote trek</h3><p>Plan a gradual itinerary with acclimatization days, and confirm current permit requirements and trail conditions with a qualified local operator before travel.</p>',
    ),
  ),
  'includes' => 
  array (
    0 => 'Airport pickup and drop',
    1 => 'Licensed English-speaking guide and porter',
    2 => 'Teahouse accommodation with meals during the trek',
    3 => 'Trekking permits and national park fees',
    4 => 'Guide and porter insurance',
  ),
  'excludes' => 
  array (
    0 => 'International flights and visa',
    1 => 'Travel and rescue insurance',
    2 => 'Personal gear and tips',
    3 => 'Hot showers, charging and bottled drinks',
    4 => 'Meals in Kathmandu',
  ),
  'activities' => 
  array (
    0 => 
    array (
      'id' => 'hiking',
      'icon' => 'fa-person-hiking',
      'name' => 'Hiking',
      'meta' => '1–3 days · Easy to moderate',
      'price' => 60,
      'text' => 'Day hikes and short walks around Nagarkot, Shivapuri and the Pokhara hills. Ideal if you want mountain views without a long trek.',
    ),
    1 => 
    array (
      'id' => 'rafting',
      'icon' => 'fa-water',
      'name' => 'Rafting',
      'meta' => '1–3 days · Grade II–IV',
      'price' => 85,
      'text' => 'Paddle the Trishuli or Bhote Koshi with certified river guides, safety kayakers and all gear provided.',
    ),
    2 => 
    array (
      'id' => 'safari',
      'icon' => 'fa-paw',
      'name' => 'Jungle Safari',
      'meta' => '2–4 days · Easy',
      'price' => 140,
      'text' => 'Look for one-horned rhinos, deer and birdlife in Chitwan or Bardia on jeep, canoe and guided forest walks.',
    ),
    3 => 
    array (
      'id' => 'helicopter',
      'icon' => 'fa-helicopter',
      'name' => 'Helicopter Tours',
      'meta' => '3–5 hours · All levels',
      'price' => 1100,
      'text' => 'Fly to Everest Base Camp or Annapurna for a day trip with breakfast at altitude and aerial views of the peaks.',
    ),
  ),
  'destinations' => 
  array (
    0 => 
    array (
      'id' => 'nepal',
      'name' => 'Nepal',
      'tagline' => 'The home of the Himalayas',
      'image' => 'everest.jpg',
      'text' => 'Eight of the world’s fourteen highest peaks, ancient Newar cities, jungle national parks and hospitable mountain villages. Nepal is where we live and work, so it is where we know best.',
      'highlights' => 
      array (
        0 => 'Everest, Annapurna, Langtang and Manaslu treks',
        1 => 'Kathmandu Valley heritage sites',
        2 => 'Chitwan wildlife and Pokhara lakes',
      ),
    ),
    1 => 
    array (
      'id' => 'bhutan',
      'name' => 'Bhutan',
      'tagline' => 'The land of happiness',
      'image' => 'annapurna.jpg',
      'text' => 'A quiet kingdom of dzongs, prayer flags and pristine forests. Bhutan welcomes visitors in small numbers, so journeys here feel unhurried and personal.',
      'highlights' => 
      array (
        0 => 'Paro Taktsang (Tiger’s Nest) hike',
        1 => 'Thimphu and Punakha valleys',
        2 => 'Festivals and village homestays',
      ),
    ),
    2 => 
    array (
      'id' => 'tibet',
      'name' => 'Tibet',
      'tagline' => 'The roof of the world',
      'image' => 'mustang.jpg',
      'text' => 'High plateau monasteries, turquoise lakes and the north face of Everest. Tibet rewards slow travel and an open mind.',
      'highlights' => 
      array (
        0 => 'Lhasa, Potala Palace and Jokhang Temple',
        1 => 'Everest North Base Camp views',
        2 => 'Yamdrok Lake and Gyantse',
      ),
    ),
  ),
  'posts' => 
  array (
    0 => 
    array (
      'cat' => 'Trekking',
      'date' => 'Oct 12, 2026',
      'title' => 'When is the best time to trek in Nepal?',
      'image' => 'everest.jpg',
      'text' => 'Spring and autumn offer the clearest skies and the most comfortable temperatures. Here is how each season feels on the trail.',
    ),
    1 => 
    array (
      'cat' => 'Planning',
      'date' => 'Sep 28, 2026',
      'title' => 'A first-timer’s packing list for the Himalayas',
      'image' => 'annapurna.jpg',
      'text' => 'Layers, boots and the small items people forget. A practical checklist for teahouse trekking.',
    ),
    2 => 
    array (
      'cat' => 'Health',
      'date' => 'Sep 05, 2026',
      'title' => 'Altitude basics: how to acclimatise safely',
      'image' => 'mustang.jpg',
      'text' => 'Understand the signs of altitude sickness and why rest days matter more than speed.',
    ),
    3 => 
    array (
      'cat' => 'Culture',
      'date' => 'Aug 19, 2026',
      'title' => 'Teahouse etiquette and village customs',
      'image' => 'annapurna.jpg',
      'text' => 'Small gestures that show respect for the families who host you along the trail.',
    ),
    4 => 
    array (
      'cat' => 'Trekking',
      'date' => 'Aug 02, 2026',
      'title' => 'Everest Base Camp vs Annapurna Base Camp',
      'image' => 'everest.jpg',
      'text' => 'Two classics compared by days, difficulty, scenery and crowds, to help you choose.',
    ),
    5 => 
    array (
      'cat' => 'Responsible travel',
      'date' => 'Jul 14, 2026',
      'title' => 'How to travel responsibly in the mountains',
      'image' => 'mustang.jpg',
      'text' => 'Fair wages for porters, less plastic and local spending that stays in local communities.',
    ),
  ),
  'tours' => 
  array (
    0 => 
    array (
      'name' => 'Kathmandu Valley Heritage Tour',
      'days' => 4,
      'level' => 'Easy',
      'place' => 'Kathmandu',
      'price' => 420,
      'image' => 'annapurna.jpg',
    ),
    1 => 
    array (
      'name' => 'Pokhara Lakeside Escape',
      'days' => 5,
      'level' => 'Easy',
      'place' => 'Pokhara',
      'price' => 520,
      'image' => 'mustang.jpg',
    ),
    2 => 
    array (
      'name' => 'Chitwan Wildlife Tour',
      'days' => 4,
      'level' => 'Easy',
      'place' => 'Chitwan',
      'price' => 480,
      'image' => 'everest.jpg',
    ),
    3 => 
    array (
      'name' => 'Lumbini Pilgrimage Tour',
      'days' => 3,
      'level' => 'Easy',
      'place' => 'Lumbini',
      'price' => 350,
      'image' => 'annapurna.jpg',
    ),
    4 => 
    array (
      'name' => 'Bhutan Cultural Tour',
      'days' => 7,
      'level' => 'Easy–Moderate',
      'place' => 'Bhutan',
      'price' => 1850,
      'image' => 'annapurna.jpg',
    ),
    5 => 
    array (
      'name' => 'Tibet Overland Tour',
      'days' => 8,
      'level' => 'Moderate',
      'place' => 'Tibet',
      'price' => 2100,
      'image' => 'mustang.jpg',
    ),
  ),
  'faqs' => 
  array (
    0 => 
    array (
      0 => 'When is the best time to trek in Nepal?',
      1 => 'March to May and September to November are the most popular seasons, with stable weather and clear mountain views.',
    ),
    1 => 
    array (
      0 => 'Do I need previous trekking experience?',
      1 => 'Not for easier routes such as Langtang or Annapurna Base Camp. For higher treks, good fitness and a few practice hikes help a lot.',
    ),
    2 => 
    array (
      0 => 'What is included in the price?',
      1 => 'Airport transfers, a licensed guide and porter, teahouse stays with meals on the trek, permits and park fees, and staff insurance.',
    ),
    3 => 
    array (
      0 => 'How do you handle altitude safety?',
      1 => 'Our itineraries include acclimatisation days, and guides monitor every traveler daily and will adjust the plan if anyone feels unwell.',
    ),
    4 => 
    array (
      0 => 'Can you customise a trip for my group?',
      1 => 'Yes. Share your dates, interests and budget on the Customize Trip page and we will design an itinerary for you.',
    ),
  ),
  'guides' => 
  array (
    0 => 
    array (
      'name' => 'Pasang Sherpa',
      'role' => 'Lead Trekking Guide',
      'years' => 14,
      'langs' => 'English, Nepali, Sherpa',
      'focus' => 'Everest and Khumbu region',
    ),
    1 => 
    array (
      'name' => 'Dipak Gurung',
      'role' => 'Senior Trekking Guide',
      'years' => 11,
      'langs' => 'English, Nepali, Gurung',
      'focus' => 'Annapurna and Mustang',
    ),
    2 => 
    array (
      'name' => 'Sunita Tamang',
      'role' => 'Trek Leader',
      'years' => 8,
      'langs' => 'English, Nepali, Tamang',
      'focus' => 'Langtang and Helambu',
    ),
    3 => 
    array (
      'name' => 'Anil Thapa',
      'role' => 'Cultural Tour Guide',
      'years' => 9,
      'langs' => 'English, Nepali, Hindi',
      'focus' => 'Kathmandu Valley heritage',
    ),
    4 => 
    array (
      'name' => 'Mingma Lama',
      'role' => 'Expedition Guide',
      'years' => 12,
      'langs' => 'English, Nepali, Tibetan',
      'focus' => 'Manaslu and Tibet',
    ),
    5 => 
    array (
      'name' => 'Roshan Rai',
      'role' => 'Wildlife Guide',
      'years' => 7,
      'langs' => 'English, Nepali',
      'focus' => 'Chitwan and Bardia',
    ),
  ),
  'stats' => 
  array (
    0 => 
    array (
      0 => 'fa-person-hiking',
      1 => '15+',
      2 => 'Years of local experience',
    ),
    1 => 
    array (
      0 => 'fa-people-group',
      1 => '5,000+',
      2 => 'Happy travelers',
    ),
    2 => 
    array (
      0 => 'fa-mountain',
      1 => '40+',
      2 => 'Trails and tours',
    ),
    3 => 
    array (
      0 => 'fa-user-shield',
      1 => '100%',
      2 => 'Licensed local guides',
    ),
  ),
  'testimonials' => 
  array (
    0 => 
    array (
      'name' => 'Sarah M.',
      'from' => 'United Kingdom',
      'trip' => 'Everest Base Camp Trek',
      'text' => 'Our guide made every day feel safe and unhurried. The teahouses, the pacing and the views were better than we hoped.',
    ),
    1 => 
    array (
      'name' => 'Daniel K.',
      'from' => 'Germany',
      'trip' => 'Annapurna Base Camp Trek',
      'text' => 'Well organised from airport pickup to the last dinner. You can tell the team genuinely cares about the porters and villages.',
    ),
    2 => 
    array (
      'name' => 'Aiko T.',
      'from' => 'Japan',
      'trip' => 'Langtang Valley Trek',
      'text' => 'A perfect short trek. Clear communication before the trip and a lovely group size. I would travel with them again.',
    ),
  ),
);
