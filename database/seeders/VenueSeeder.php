<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venue;
use App\Models\Ground;
use App\Models\Sport;

class VenueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $venues = [
            [
                'name' => 'City Sports Complex',
                'description' => 'Premier sports facility with multiple courts and fields',
                'address' => '123 Sports Avenue',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'postal_code' => '400001',
                'latitude' => 19.0760,
                'longitude' => 72.8777,
                'phone' => '+91 9876543210',
                'email' => 'info@citysports.com',
                'amenities' => ['Parking', 'WiFi', 'Cafeteria', 'Locker Rooms', 'First Aid'],
                'opening_time' => '06:00',
                'closing_time' => '22:00',
                'is_active' => true
            ],
            [
                'name' => 'Elite Sports Arena',
                'description' => 'Modern sports arena with world-class facilities',
                'address' => '456 Elite Road',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'postal_code' => '110001',
                'latitude' => 28.7041,
                'longitude' => 77.1025,
                'phone' => '+91 9876543211',
                'email' => 'contact@elitearena.com',
                'amenities' => ['Parking', 'WiFi', 'Restaurant', 'Pro Shop', 'Physiotherapy'],
                'opening_time' => '05:30',
                'closing_time' => '23:00',
                'is_active' => true
            ],
            [
                'name' => 'Riverside Sports Club',
                'description' => 'Scenic sports club by the river with outdoor facilities',
                'address' => '789 River View',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'postal_code' => '411001',
                'latitude' => 18.5204,
                'longitude' => 73.8567,
                'phone' => '+91 9876543212',
                'email' => 'info@riversideclub.com',
                'amenities' => ['Parking', 'Swimming Pool', 'Garden', 'Clubhouse'],
                'opening_time' => '06:00',
                'closing_time' => '21:00',
                'is_active' => true
            ]
        ];

        $sports = Sport::all();
        $footballId = $sports->where('name', 'Football')->first()->id;
        $basketballId = $sports->where('name', 'Basketball')->first()->id;
        $tennisId = $sports->where('name', 'Tennis')->first()->id;
        $cricketId = $sports->where('name', 'Cricket')->first()->id;
        $badmintonId = $sports->where('name', 'Badminton')->first()->id;
        $volleyballId = $sports->where('name', 'Volleyball')->first()->id;

        foreach ($venues as $venueData) {
            $venue = Venue::create($venueData);

            // Create grounds for each venue
            if ($venue->name === 'City Sports Complex') {
                Ground::create([
                    'venue_id' => $venue->id,
                    'name' => 'Football Field A',
                    'description' => 'Full-size football field with natural grass',
                    'surface_type' => 'Natural Grass',
                    'length' => 100,
                    'width' => 64,
                    'hourly_rate' => 2000.00,
                    'available_sports' => [$footballId],
                    'facilities' => ['Floodlights', 'Scoreboard', 'Dugouts'],
                    'is_active' => true
                ]);

                Ground::create([
                    'venue_id' => $venue->id,
                    'name' => 'Basketball Court 1',
                    'description' => 'Indoor basketball court with wooden flooring',
                    'surface_type' => 'Wooden',
                    'length' => 28,
                    'width' => 15,
                    'hourly_rate' => 800.00,
                    'available_sports' => [$basketballId],
                    'facilities' => ['Air Conditioning', 'Sound System'],
                    'is_active' => true
                ]);

                Ground::create([
                    'venue_id' => $venue->id,
                    'name' => 'Tennis Court 1',
                    'description' => 'Hard court tennis facility',
                    'surface_type' => 'Hard Court',
                    'length' => 23.77,
                    'width' => 10.97,
                    'hourly_rate' => 600.00,
                    'available_sports' => [$tennisId],
                    'facilities' => ['Net', 'Seating'],
                    'is_active' => true
                ]);
            }

            if ($venue->name === 'Elite Sports Arena') {
                Ground::create([
                    'venue_id' => $venue->id,
                    'name' => 'Multi-Purpose Court A',
                    'description' => 'Versatile court for multiple sports',
                    'surface_type' => 'Synthetic',
                    'length' => 40,
                    'width' => 20,
                    'hourly_rate' => 1200.00,
                    'available_sports' => [$basketballId, $badmintonId, $volleyballId],
                    'facilities' => ['Adjustable Nets', 'Lighting', 'Seating'],
                    'is_active' => true
                ]);

                Ground::create([
                    'venue_id' => $venue->id,
                    'name' => 'Cricket Ground',
                    'description' => 'Professional cricket ground with pavilion',
                    'surface_type' => 'Turf',
                    'length' => 137,
                    'width' => 125,
                    'hourly_rate' => 3000.00,
                    'available_sports' => [$cricketId],
                    'facilities' => ['Pavilion', 'Scoreboard', 'Practice Nets'],
                    'is_active' => true
                ]);
            }

            if ($venue->name === 'Riverside Sports Club') {
                Ground::create([
                    'venue_id' => $venue->id,
                    'name' => 'Badminton Hall',
                    'description' => 'Indoor badminton facility with 4 courts',
                    'surface_type' => 'PVC',
                    'length' => 13.4,
                    'width' => 6.1,
                    'hourly_rate' => 400.00,
                    'available_sports' => [$badmintonId],
                    'facilities' => ['Air Conditioning', 'Equipment Rental'],
                    'is_active' => true
                ]);

                Ground::create([
                    'venue_id' => $venue->id,
                    'name' => 'Outdoor Football Field',
                    'description' => 'Scenic football field with river view',
                    'surface_type' => 'Natural Grass',
                    'length' => 90,
                    'width' => 55,
                    'hourly_rate' => 1500.00,
                    'available_sports' => [$footballId],
                    'facilities' => ['Natural Setting', 'Basic Lighting'],
                    'is_active' => true
                ]);
            }
        }
    }
}
