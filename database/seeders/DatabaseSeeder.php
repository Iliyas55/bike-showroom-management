<?php

namespace Database\Seeders;

use App\Models\Bike;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ShowroomSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ========== 1. Users ==========

        User::create([
            'name' => 'Dawood Mujawar',
            'email' => 'dawood@mujawarautomobiles.com',
            'password' => 'dawoodAdmin@123',
            'phone' => '7276740102',
            'address' => 'Near D Mart, Ratnagiri',
            'is_admin' => true,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => 'customer123',
            'phone' => '8888888888',
            'address' => 'Customer Address, Delhi',
            'is_admin' => false,
            'is_active' => true,
        ]);

        // ========== 2. Brands ==========

        $brands = [
            'Honda',
            'Bajaj',
            'Royal Enfield',
            'TVS',
            'Hero',
        ];

        foreach ($brands as $brandName) {
            Brand::create(['name' => $brandName]);
        }

        // ========== 3. Categories ==========

        $categories = [
            'Sports',
            'Commuter',
            'Cruiser',
            'Scooter',
        ];

        foreach ($categories as $categoryName) {
            Category::create(['name' => $categoryName]);
        }

        // ========== 4. Bikes ==========

        $honda = Brand::where('name', 'Honda')->first();
        $bajaj = Brand::where('name', 'Bajaj')->first();
        $royalEnfield = Brand::where('name', 'Royal Enfield')->first();
        $tvs = Brand::where('name', 'TVS')->first();
        $hero = Brand::where('name', 'Hero')->first();

        $sports = Category::where('name', 'Sports')->first();
        $commuter = Category::where('name', 'Commuter')->first();
        $cruiser = Category::where('name', 'Cruiser')->first();
        $scooter = Category::where('name', 'Scooter')->first();

        $bikes = [
            [
                'brand_id' => $honda->id,
                'category_id' => $sports->id,
                'name' => 'CBR 250R',
                'model' => 'CBR',
                'year' => 2020,
                'registration_year' => 2020,
                'km_driven' => 15000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 250,
                'condition' => 'Good',
                'price' => 125000,
                'description' => 'Well maintained Honda CBR 250R. Single owner, all papers clear.',
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'brand_id' => $honda->id,
                'category_id' => $commuter->id,
                'name' => 'Shine',
                'model' => 'Shine',
                'year' => 2019,
                'registration_year' => 2019,
                'km_driven' => 25000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 125,
                'condition' => 'Fair',
                'price' => 45000,
                'description' => 'Good commuter bike for daily use. Excellent mileage.',
                'status' => 'available',
                'is_featured' => false,
            ],
            [
                'brand_id' => $bajaj->id,
                'category_id' => $sports->id,
                'name' => 'Pulsar NS200',
                'model' => 'Pulsar NS200',
                'year' => 2021,
                'registration_year' => 2021,
                'km_driven' => 8000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 200,
                'condition' => 'Excellent',
                'price' => 95000,
                'description' => 'Like new Pulsar NS200. Very less driven, showroom condition.',
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'brand_id' => $bajaj->id,
                'category_id' => $commuter->id,
                'name' => 'Pulsar 150',
                'model' => 'Pulsar 150',
                'year' => 2018,
                'registration_year' => 2018,
                'km_driven' => 35000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 150,
                'condition' => 'Fair',
                'price' => 40000,
                'description' => 'Reliable Pulsar 150. Regular servicing done.',
                'status' => 'available',
                'is_featured' => false,
            ],
            [
                'brand_id' => $royalEnfield->id,
                'category_id' => $cruiser->id,
                'name' => 'Classic 350',
                'model' => 'Classic 350',
                'year' => 2020,
                'registration_year' => 2020,
                'km_driven' => 12000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 350,
                'condition' => 'Excellent',
                'price' => 145000,
                'description' => 'Iconic Royal Enfield Classic 350. Well maintained, thump lovers delight.',
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'brand_id' => $royalEnfield->id,
                'category_id' => $cruiser->id,
                'name' => 'Bullet 350',
                'model' => 'Bullet 350',
                'year' => 2017,
                'registration_year' => 2017,
                'km_driven' => 45000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 350,
                'condition' => 'Good',
                'price' => 85000,
                'description' => 'Classic Bullet 350. Old is gold. Recently serviced.',
                'status' => 'available',
                'is_featured' => false,
            ],
            [
                'brand_id' => $tvs->id,
                'category_id' => $scooter->id,
                'name' => 'Jupiter',
                'model' => 'Jupiter',
                'year' => 2021,
                'registration_year' => 2021,
                'km_driven' => 5000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 110,
                'condition' => 'Excellent',
                'price' => 55000,
                'description' => 'TVS Jupiter in top condition. Perfect for family use.',
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'brand_id' => $tvs->id,
                'category_id' => $sports->id,
                'name' => 'Apache RTR 160',
                'model' => 'Apache RTR 160',
                'year' => 2019,
                'registration_year' => 2019,
                'km_driven' => 18000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 160,
                'condition' => 'Good',
                'price' => 70000,
                'description' => 'Sporty Apache RTR 160. Smooth engine, good pickup.',
                'status' => 'available',
                'is_featured' => false,
            ],
            [
                'brand_id' => $hero->id,
                'category_id' => $commuter->id,
                'name' => 'Splendor Plus',
                'model' => 'Splendor Plus',
                'year' => 2018,
                'registration_year' => 2018,
                'km_driven' => 30000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 100,
                'condition' => 'Good',
                'price' => 35000,
                'description' => 'India\'s most trusted commuter bike. Great mileage.',
                'status' => 'available',
                'is_featured' => false,
            ],
            [
                'brand_id' => $hero->id,
                'category_id' => $scooter->id,
                'name' => 'Pleasure Plus',
                'model' => 'Pleasure Plus',
                'year' => 2020,
                'registration_year' => 2020,
                'km_driven' => 10000,
                'fuel_type' => 'Petrol',
                'engine_cc' => 110,
                'condition' => 'Good',
                'price' => 42000,
                'description' => 'Elegant scooter for daily city rides. Well maintained.',
                'status' => 'available',
                'is_featured' => false,
            ],
        ];

        foreach ($bikes as $bikeData) {
            Bike::create($bikeData);
        }

        // ========== 5. Showroom Settings ==========

        ShowroomSetting::create([
            'showroom_name' => 'Mujawar Automobiles',
            'logo' => null,
            'contact_number' => '7276740102',
            'alternate_contact' => '7276740104',
            'whatsapp_number' => '7276740102',
            'email' => 'testdawood@gmail.com',
            'business_hours' => 'Mon-Sat: 10:00 AM - 8:00 PM',
            'address' => 'Near D Mart, Ratnagiri, Maharashtra',
            'google_maps_link' => null,
            'instagram_link' => 'https://www.instagram.com/mujawar_automobiles_',
            'facebook_link' => null,
            'about_us' => 'Trusted second-hand bike showroom since 2015. Quality checked bikes with complete documentation.',
        ]);

        // ========== 6. Confirmation Message ==========

        $this->command->info('✅ Seeding complete!');
        $this->command->info('Admin: dawood@mujawarautomobiles.com / dawoodAdmin@123');
        $this->command->info('Customer: customer@example.com / customer123');
        $this->command->info('Showroom: Mujawar Automobiles');
        $this->command->info('Brands: 5 | Categories: 4 | Bikes: 10 | Users: 2 | Showroom Setting: 1');
    }
}