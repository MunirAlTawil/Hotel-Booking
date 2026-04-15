<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HotelAndRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a hotel owner user
        $hotelOwner = User::firstOrCreate(
            ['email' => 'hotelowner@hotelbooking.com'],
            [
                'name' => 'Hotel Owner',
                'password' => Hash::make('password123'),
                'role' => 'hotel',
                'email_verified_at' => now(),
            ]
        );

        // Define 5 hotels with different locations
        $hotels = [
            [
                'name' => 'Grand Plaza Hotel',
                'description' => 'A luxurious 5-star hotel located in the heart of New York City. Experience world-class amenities, elegant rooms, and exceptional service. Perfect for business travelers and tourists alike.',
                'address' => '123 Broadway Avenue',
                'city' => 'New York',
                'country' => 'United States',
                'phone' => '+1-212-555-0100',
                'email' => 'info@grandplazany.com',
                'star_rating' => 5,
                'amenities' => ['WiFi', 'Swimming Pool', 'Spa', 'Fitness Center', 'Restaurant', 'Room Service', 'Parking', 'Business Center'],
            ],
            [
                'name' => 'Royal Garden Resort',
                'description' => 'A beautiful beachfront resort in London offering stunning views of the Thames River. Features modern facilities, comfortable accommodations, and excellent dining options.',
                'address' => '456 Thames Street',
                'city' => 'London',
                'country' => 'United Kingdom',
                'phone' => '+44-20-7946-0958',
                'email' => 'contact@royalgardenlondon.co.uk',
                'star_rating' => 4,
                'amenities' => ['WiFi', 'Beach Access', 'Restaurant', 'Bar', 'Room Service', 'Concierge', 'Laundry Service'],
            ],
            [
                'name' => 'Parisian Elegance Hotel',
                'description' => 'An elegant boutique hotel in the romantic city of Paris. Located near the Eiffel Tower, this hotel offers charming rooms with French decor and exceptional hospitality.',
                'address' => '789 Champs-Élysées',
                'city' => 'Paris',
                'country' => 'France',
                'phone' => '+33-1-42-86-83-26',
                'email' => 'reservations@parisianelegance.fr',
                'star_rating' => 4,
                'amenities' => ['WiFi', 'Restaurant', 'Bar', 'Room Service', 'Concierge', 'Valet Parking', 'Tour Desk'],
            ],
            [
                'name' => 'Tokyo Skyline Hotel',
                'description' => 'A modern high-rise hotel in Tokyo featuring contemporary design and cutting-edge technology. Enjoy panoramic city views, excellent service, and convenient access to major attractions.',
                'address' => '321 Shibuya Crossing',
                'city' => 'Tokyo',
                'country' => 'Japan',
                'phone' => '+81-3-1234-5678',
                'email' => 'info@tokyoskyline.jp',
                'star_rating' => 5,
                'amenities' => ['WiFi', 'Fitness Center', 'Spa', 'Restaurant', 'Bar', 'Business Center', 'Concierge', 'Laundry Service'],
            ],
            [
                'name' => 'Dubai Marina Luxury',
                'description' => 'A stunning luxury hotel overlooking the Dubai Marina. Features opulent rooms, world-class dining, and access to pristine beaches. Perfect for a memorable stay in Dubai.',
                'address' => '654 Marina Walk',
                'city' => 'Dubai',
                'country' => 'United Arab Emirates',
                'phone' => '+971-4-123-4567',
                'email' => 'bookings@dubaimarinaluxury.ae',
                'star_rating' => 5,
                'amenities' => ['WiFi', 'Swimming Pool', 'Private Beach', 'Spa', 'Fitness Center', 'Restaurant', 'Bar', 'Room Service', 'Valet Parking'],
            ],
        ];

        // Room types and configurations
        $roomTypes = [
            [
                'name' => 'Standard Room',
                'description' => 'Comfortable and well-appointed room with modern amenities. Perfect for solo travelers or couples.',
                'max_guests' => 2,
                'price_per_night' => 150.00,
                'features' => ['Queen Bed', 'City View', 'Air Conditioning', 'TV', 'Mini Bar'],
                'amenities' => ['WiFi', 'TV', 'Air Conditioning', 'Mini Bar', 'Safe', 'Hair Dryer'],
            ],
            [
                'name' => 'Deluxe Room',
                'description' => 'Spacious room with premium furnishings and enhanced amenities. Ideal for a more luxurious stay.',
                'max_guests' => 3,
                'price_per_night' => 250.00,
                'features' => ['King Bed', 'Balcony', 'City View', 'Work Desk', 'Sofa'],
                'amenities' => ['WiFi', 'TV', 'Air Conditioning', 'Mini Bar', 'Safe', 'Hair Dryer', 'Coffee Maker', 'Balcony'],
            ],
            [
                'name' => 'Suite',
                'description' => 'Luxurious suite with separate living area, premium amenities, and stunning views. The ultimate in comfort and elegance.',
                'max_guests' => 4,
                'price_per_night' => 450.00,
                'features' => ['King Bed', 'Living Room', 'Dining Area', 'Premium View', 'Jacuzzi'],
                'amenities' => ['WiFi', 'TV', 'Air Conditioning', 'Mini Bar', 'Safe', 'Hair Dryer', 'Coffee Maker', 'Jacuzzi', 'Living Room', 'Dining Area'],
            ],
        ];

        // Create hotels and rooms
        foreach ($hotels as $index => $hotelData) {
            $hotel = Hotel::create([
                'user_id' => $hotelOwner->id,
                'name' => $hotelData['name'],
                'description' => $hotelData['description'],
                'address' => $hotelData['address'],
                'city' => $hotelData['city'],
                'country' => $hotelData['country'],
                'phone' => $hotelData['phone'],
                'email' => $hotelData['email'],
                'star_rating' => $hotelData['star_rating'],
                'amenities' => $hotelData['amenities'],
                'is_banned' => false,
            ]);

            // Create 3 rooms for each hotel
            foreach ($roomTypes as $roomIndex => $roomData) {
                Room::create([
                    'hotel_id' => $hotel->id,
                    'name' => $roomData['name'],
                    'description' => $roomData['description'],
                    'max_guests' => $roomData['max_guests'],
                    'price_per_night' => $roomData['price_per_night'],
                    'features' => $roomData['features'],
                    'amenities' => $roomData['amenities'],
                    'status' => 'available',
                    'room_number' => ($roomIndex + 1) * 100 + ($index + 1), // e.g., 101, 201, 301, etc.
                ]);
            }

            $this->command->info("Created hotel: {$hotel->name} in {$hotel->city}, {$hotel->country} with 3 rooms");
        }

        $this->command->info('Successfully created 5 hotels with 3 available rooms each!');
    }
}


