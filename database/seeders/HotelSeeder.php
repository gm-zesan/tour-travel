<?php

namespace Database\Seeders;

use App\Models\Hotel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hotels = array(
            array('id' => '1','name' => 'M4 Hotel','type' => '7','location_id' => '1','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is available.</p>','facilities' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is available.</p>','policy' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is available.</p>','thumbnail' => 'upload/hotel/20240129095047.jpg','created_at' => '2024-01-29 09:26:36','updated_at' => '2024-01-29 09:50:47'),
            array('id' => '2','name' => 'Awesome Hotel','type' => '4','location_id' => '1','description' => '<p>The right hotel facilities can make or break a business. Hotel trends may change, but there are some essential facilities that each hotel must offer its guests. Well-chosen and well-managed hotel facilities are vital to your revenue and your hotel&rsquo;s reputation. In this article, you&rsquo;ll learn about the facilities and their essentiality to your operation.</p>
          
          <h2>What Is the Hotel Industry?</h2>
          
          <p>The hotel industry is more broadly related to the hospitality industry but has a specific focus. This industry is concerned with meeting the needs of consumers who need accommodation overnight or longer.</p>
          
          <p>It&rsquo;s a huge industry, covering everything from cozy bed-and-breakfasts to the biggest and most extravagant luxury resorts. Hotels, motels, hostels, spas, holiday villas, and short-term apartment rentals form part of the hotel industry. The industry is global in scale and generates enormous amounts of economic activity, not just within the hotel industry itself but for many other related sectors.</p>','facilities' => '<h2>Hotel Facilities</h2>
          
          <p>Hotel facilities refer to the various amenities and services a hotel provides to enhance guest comfort and convenience. These can include rooms, restaurants, fitness centers, spas, conference rooms, and pools. They are important as they significantly impact the guest experience, influencing satisfaction, repeat business, and the hotel&rsquo;s overall reputation.</p>
          
          <h2>Key Takeaways</h2>
          
          <ul>
              <li><strong>Variety of Amenities:</strong>&nbsp;Covers diverse facilities like pools, spas, fitness centers, and dining areas, which are vital for guest satisfaction.</li>
              <li><strong>Business and Event Spaces:</strong>&nbsp;Importance of conference rooms and banquet halls for hosting events and business meetings.</li>
              <li><strong>Accessibility and Inclusivity:</strong>&nbsp;Stresses the need for accessible facilities for all guests, including those with disabilities.</li>
              <li><strong>Eco-Friendly Facilities:</strong>&nbsp;Focus on sustainable and environmentally friendly facilities as part of green initiatives.</li>
              <li><strong>Wellness and Recreation:</strong>&nbsp;Highlights the importance of wellness facilities like spas and gyms in enhancing guest experiences.</li>
          </ul>','policy' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is available.</p>','thumbnail' => 'upload/hotel/20240129094352.jpg','created_at' => '2024-01-29 09:43:52','updated_at' => '2024-01-29 09:51:15'),
            array('id' => '3','name' => 'Nice Hotel','type' => '5','location_id' => '2','description' => '<p>The right hotel facilities can make or break a business. Hotel trends may change, but there are some essential facilities that each hotel must offer its guests. Well-chosen and well-managed hotel facilities are vital to your revenue and your hotel&rsquo;s reputation. In this article, you&rsquo;ll learn about the facilities and their essentiality to your operation.</p>
          
          <p>The hotel industry is more broadly related to the hospitality industry but has a specific focus. This industry is concerned with meeting the needs of consumers who need accommodation overnight or longer.</p>
          
          <p>It&rsquo;s a huge industry, covering everything from cozy bed-and-breakfasts to the biggest and most extravagant luxury resorts. Hotels, motels, hostels, spas, holiday villas, and short-term apartment rentals form part of the hotel industry. The industry is global in scale and generates enormous amounts of economic activity, not just within the hotel industry itself but for many other related sectors.</p>
          
          <ul>
          </ul>','facilities' => '<p>Hotel facilities refer to the various amenities and services a hotel provides to enhance guest comfort and convenience. These can include rooms, restaurants, fitness centers, spas, conference rooms, and pools. They are important as they significantly impact the guest experience, influencing satisfaction, repeat business, and the hotel&rsquo;s overall reputation.</p>
          
          <h2>Key Takeaways</h2>
          
          <ul>
              <li><strong>Variety of Amenities:</strong>&nbsp;Covers diverse facilities like pools, spas, fitness centers, and dining areas, which are vital for guest satisfaction.</li>
              <li><strong>Business and Event Spaces:</strong>&nbsp;Importance of conference rooms and banquet halls for hosting events and business meetings.</li>
              <li><strong>Accessibility and Inclusivity:</strong>&nbsp;Stresses the need for accessible facilities for all guests, including those with disabilities.</li>
              <li><strong>Eco-Friendly Facilities:</strong>&nbsp;Focus on sustainable and environmentally friendly facilities as part of green initiatives.</li>
              <li><strong>Wellness and Recreation:</strong>&nbsp;Highlights the importance of wellness facilities like spas and gyms in enhancing guest experiences.</li>
          </ul>','policy' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is available.</p>','thumbnail' => 'upload/hotel/20240129095013.jpg','created_at' => '2024-01-29 09:50:13','updated_at' => '2024-01-29 09:50:13'),
            array('id' => '4','name' => 'Rigs Inn Hotel','type' => '3','location_id' => '2','description' => NULL,'facilities' => NULL,'policy' => NULL,'thumbnail' => NULL,'created_at' => '2024-07-25 09:02:04','updated_at' => '2024-07-25 09:02:04'),


            array('id' => 5,'name' => 'Grand Plaza Hotel','type' => '5','location_id' => 2,'description' => 'A five-star hotel located in the heart of the city, offering luxurious rooms with stunning city views.','facilities' => 'Free Wi-Fi, Swimming Pool, Gym, Spa, Restaurant, Conference Rooms','policy' => 'Check-in after 2 PM, Check-out before 12 PM, No pets allowed','thumbnail' => NULL,'created_at' => now(),'updated_at' => now()),
            array('id' => 6,'name' => 'Sunset Beach Resort','type' => '4','location_id' => 5,'description' => 'A beachfront resort offering an unforgettable stay with oceanfront rooms and private beach access.','facilities' => 'Beach Access, Water Sports, Spa, Multiple Dining Options, Kids Club','policy' => 'Check-in after 3 PM, Check-out before 11 AM, Pets allowed with additional fee','thumbnail' => NULL,'created_at' => now(),'updated_at' => now()),
            array('id' => 7,'name' => 'Mountain View Inn','type' => '6','location_id' => 2,'description' => 'A cozy inn nestled in the mountains, offering a comfortable stay at affordable prices.','facilities' => 'Free Wi-Fi, Complimentary Breakfast, Parking, Hiking Trails, Fireplace in Rooms','policy' => 'Check-in after 1 PM, Check-out before 10 AM, No smoking in rooms','thumbnail' => NULL,'created_at' => now(),'updated_at' => now()),
            array('id' => 8,'name' => 'City Center Hotel','type' => '7','location_id' => 2,'description' => 'A business hotel offering modern amenities, perfect for corporate travelers.','facilities' => 'Free Wi-Fi, Business Center, Meeting Rooms, Gym, On-site Restaurant','policy' => 'Check-in after 2 PM, Check-out before 11 AM, No pets allowed','thumbnail' => NULL,'created_at' => now(),'updated_at' => now()),
            array('id' => 9,'name' => 'Eco Lodge','type' => '3','location_id' => 5,'description' => 'An eco-friendly lodge promoting sustainable tourism, set in a serene natural environment.','facilities' => 'Solar Power, Organic Meals, Nature Walks, Yoga, Recycling Programs','policy' => 'Check-in after 4 PM, Check-out before 10 AM, Pets allowed, No plastic usage on-site','thumbnail' => NULL,'created_at' => now(),'updated_at' => now()),
            array('id' => 10,'name' => 'Heritage Palace','type' => '4','location_id' => 1,'description' => 'A boutique hotel housed in a historic palace, offering a blend of traditional and modern luxury.','facilities' => 'Heritage Rooms, Fine Dining, Art Gallery, Garden, Concierge Services','policy' => 'Check-in after 3 PM, Check-out before 12 PM, No pets allowed, Children under 12 not allowed','thumbnail' => NULL,'created_at' => now(),'updated_at' => now()),
        );

        foreach ($hotels as $hotel) {
            Hotel::create($hotel);
        }
    }
}
