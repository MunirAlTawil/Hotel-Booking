<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a hotel owner user
        $hotelOwner = User::firstOrCreate(
            ['email' => 'hotel@hotelbooking.com'],
            [
                'name' => 'Hotel Manager',
                'password' => Hash::make('hotel123'),
                'role' => 'hotel',
                'email_verified_at' => now(),
            ]
        );

        // Check if hotel already exists
        $existingHotel = Hotel::where('user_id', $hotelOwner->id)->first();

        if ($existingHotel) {
            $this->command->info('Hotel already exists for this user!');
            return;
        }

        // Create hotel
        $hotel = Hotel::create([
            'user_id' => $hotelOwner->id,
            'name' => 'Grand Plaza Hotel',
            'description' => 'A luxurious 5-star hotel located in the heart of the city. Experience world-class amenities, elegant rooms, and exceptional service. Perfect for business travelers and tourists alike.',
            'address' => '123 Main Street',
            'city' => 'New York',
            'country' => 'United States',
            'phone' => '+1-212-555-0100',
            'email' => 'info@grandplazahotel.com',
            'star_rating' => 5,
            'amenities' => ['WiFi', 'Swimming Pool', 'Spa', 'Fitness Center', 'Restaurant', 'Room Service', 'Parking', 'Business Center'],
            'is_banned' => false,
        ]);

        // Create 3 rooms
        $rooms = [
            [
                'name' => 'Standard Room',
                'description' => 'Comfortable and well-appointed room with modern amenities. Perfect for solo travelers or couples. Features a queen-size bed, city view, and all essential facilities.',
                'max_guests' => 2,
                'price_per_night' => 150.00,
                'features' => ['Queen Bed', 'City View', 'Air Conditioning', 'TV', 'Mini Bar'],
                'amenities' => ['WiFi', 'TV', 'Air Conditioning', 'Mini Bar', 'Safe', 'Hair Dryer'],
                'room_number' => 101,
                'status' => 'available',
            ],
            [
                'name' => 'Deluxe Room',
                'description' => 'Spacious room with premium furnishings and enhanced amenities. Ideal for a more luxurious stay. Includes a king-size bed, private balcony, and work desk.',
                'max_guests' => 3,
                'price_per_night' => 250.00,
                'features' => ['King Bed', 'Balcony', 'City View', 'Work Desk', 'Sofa'],
                'amenities' => ['WiFi', 'TV', 'Air Conditioning', 'Mini Bar', 'Safe', 'Hair Dryer', 'Coffee Maker', 'Balcony'],
                'room_number' => 201,
                'status' => 'available',
            ],
            [
                'name' => 'Executive Suite',
                'description' => 'Luxurious suite with separate living area, premium amenities, and stunning views. The ultimate in comfort and elegance. Perfect for families or extended stays.',
                'max_guests' => 4,
                'price_per_night' => 450.00,
                'features' => ['King Bed', 'Living Room', 'Dining Area', 'Premium View', 'Jacuzzi'],
                'amenities' => ['WiFi', 'TV', 'Air Conditioning', 'Mini Bar', 'Safe', 'Hair Dryer', 'Coffee Maker', 'Jacuzzi', 'Living Room', 'Dining Area'],
                'room_number' => 301,
                'status' => 'available',
            ],
        ];

        foreach ($rooms as $roomData) {
            Room::create([
                'hotel_id' => $hotel->id,
                'name' => $roomData['name'],
                'description' => $roomData['description'],
                'max_guests' => $roomData['max_guests'],
                'price_per_night' => $roomData['price_per_night'],
                'features' => $roomData['features'],
                'amenities' => $roomData['amenities'],
                'room_number' => $roomData['room_number'],
                'status' => $roomData['status'],
            ]);
        }

        $this->command->info('Hotel created successfully!');
        $this->command->info('Hotel Name: ' . $hotel->name);
        $this->command->info('Location: ' . $hotel->city . ', ' . $hotel->country);
        $this->command->info('Total Rooms: 3');
        $this->command->info('Hotel Owner Email: hotel@hotelbooking.com');
        $this->command->info('Hotel Owner Password: hotel123');
    }
}

