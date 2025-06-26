<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = array(
            array('id' => '1', 'category_id' => '1', 'title' => 'The Spiritual Journey of Umrah: A Guide for First-Time Pilgrims', 'slug' => 'the-spiritual-journey-of-umrah-a-guide-for-first-time-pilgrims', 'subtitle' => 'Understanding the Significance and Steps of Umrah', 'description' => '<p>Umrah is a spiritual journey that brings Muslims closer to their faith, offering an opportunity to cleanse the soul and seek blessings from Allah. Unlike Hajj, Umrah can be performed at any time of the year, making it a flexible option for those seeking spiritual rejuvenation.</p>

            <p>In this guide, we explore the essential steps of performing Umrah, from Ihram to Tawaf, and Sa&rsquo;i to shaving the head (for men). Whether you are a first-time pilgrim or planning your next Umrah, understanding the rituals will ensure a fulfilling experience.</p>

            <p>Additionally, we&rsquo;ll discuss the importance of preparing mentally and physically for Umrah. Spiritual readiness and proper planning are key components that contribute to a successful pilgrimage.</p>', 'image' => 'upload/blog/20240121052222.jpg', 'created_by' => '3', 'created_at' => '2024-01-21 05:08:11', 'updated_at' => '2024-08-25 08:40:18'),
            array('id' => '2', 'category_id' => '2', 'title' => 'Preparing for Hajj: What Every Pilgrim Should Know', 'slug' => 'preparing-for-hajj-what-every-pilgrim-should-know', 'subtitle' => 'Essential Tips for a Safe and Spiritual Hajj Journey', 'description' => '<p>Hajj, one of the five pillars of Islam, is an obligation for every Muslim who has the means to undertake the journey. The pilgrimage to the holy city of Mecca is a deeply spiritual experience that requires extensive preparation.</p>

            <p>This blog provides essential tips for pilgrims, covering topics like securing your Hajj visa, choosing the right travel package, and understanding the key rituals. We also delve into health and safety tips, especially for those traveling with families or elders. Preparing ahead of time can help ensure a smoother, safer pilgrimage.</p>

            <p>Lastly, we touch on the emotional and spiritual aspects of Hajj. The journey is not just physical but a transformative experience that requires inner reflection and devotion.</p>', 'image' => 'upload/blog/20240121052238.jpg', 'created_by' => '3', 'created_at' => '2024-01-21 05:08:11', 'updated_at' => '2024-08-25 08:41:21'),
            array('id' => '3', 'category_id' => '4', 'title' => 'Understanding the Different Types of Visas: Which One Do You Need?', 'slug' => 'understanding-the-different-types-of-visas-which-one-do-you-need', 'subtitle' => 'A Comprehensive Guide to Student, Work, and Permanent Resident Visas', 'description' => '<p>Navigating the visa process can be overwhelming, especially with various types available, each serving a different purpose. Whether you&#39;re planning to study abroad, work in a foreign country, or settle permanently, choosing the right visa is crucial.</p>

            <p>In this comprehensive guide, we explore the different types of visas, including Student Visas, Work Visas, and Permanent Resident (PR) Visas. We discuss the requirements, processing times, and how to increase your chances of approval. Understanding the nuances of each visa type will help you make informed decisions for your future abroad.</p>

            <p>Moreover, we&rsquo;ll share some personal experiences and tips from individuals who have successfully navigated the visa process, providing valuable insights for first-time applicants.</p>', 'image' => 'upload/blog/20240121052248.jpg', 'created_by' => '3', 'created_at' => '2024-01-21 05:08:11', 'updated_at' => '2024-08-25 08:42:00'),
            array('id' => '4', 'category_id' => '3', 'title' => 'The Best Time to Book Your Air Tickets: Insider Tips for Affordable Travel', 'slug' => 'the-best-time-to-book-your-air-tickets-insider-tips-for-affordable-travel', 'subtitle' => 'How to Find the Best Deals and Save on Airfare', 'description' => '<p>Booking air tickets can be a daunting task, especially with fluctuating prices and limited availability. However, knowing when and how to book can make a significant difference in your travel budget.</p>

            <p>This blog offers insider tips on finding the best deals for air tickets, whether you&rsquo;re traveling domestically or internationally. We cover everything from the best times to book to using comparison tools and taking advantage of promotional deals. With a little strategy, you can save hundreds of dollars on your next flight.</p>

            <p>Additionally, we discuss the importance of flexibility with travel dates and destinations. Sometimes, a small adjustment can result in significant savings, making your dream trip more affordable than you might think.</p>', 'image' => 'upload/blog/20240121052343.jpg', 'created_by' => '3', 'created_at' => '2024-01-21 05:08:11', 'updated_at' => '2024-08-25 08:44:13'),
            array('id' => '5', 'category_id' => '1', 'title' => 'Visa Requirements for Umrah Pilgrims: A Complete Guide', 'slug' => 'visa-requirements-for-umrah-pilgrims-a-complete-guide', 'subtitle' => 'Everything You Need to Know About Obtaining Your Umrah Visa', 'description' => '<p>Obtaining a visa is the first step in planning your Umrah pilgrimage. The process can vary depending on your nationality and the country you&rsquo;re applying from, but with proper preparation, it can be smooth and stress-free.</p>

            <p>In this complete guide, we cover everything you need to know about obtaining your Umrah visa. From required documents to the application process, we break it down step by step. We also provide tips on choosing the right travel agency to ensure that your visa is processed efficiently.</p>

            <p>Furthermore, we address some common concerns and frequently asked questions about the Umrah visa process. With the right guidance, you&rsquo;ll be ready to embark on your spiritual journey with peace of mind.</p>', 'image' => NULL, 'created_by' => '3', 'created_at' => '2024-08-25 08:47:17', 'updated_at' => '2024-08-25 08:47:17'),
            array('id' => '6', 'category_id' => '4', 'title' => 'The Benefits of a Work Visa: Unlocking Opportunities Abroad', 'slug' => 'the-benefits-of-a-work-visa-unlocking-opportunities-abroad', 'subtitle' => 'How a Work Visa Can Open Doors to New Career Possibilities', 'description' => '<p>A work visa is more than just a permit to work in another country; it&rsquo;s a gateway to new opportunities, cultural experiences, and career growth. Whether you&rsquo;re looking to gain international experience or start a new chapter in your professional life, a work visa can be your key to success.</p>

            <p>This blog explores the benefits of obtaining a work visa, from financial growth to personal development. We also provide insights into the most sought-after countries for work visas and how to increase your chances of approval.</p>

            <p>Moreover, we&rsquo;ll discuss the impact of working abroad on your long-term career prospects. Whether it&rsquo;s expanding your network or gaining valuable skills, the opportunities are limitless.</p>', 'image' => NULL, 'created_by' => '3', 'created_at' => '2024-08-25 09:16:08', 'updated_at' => '2024-08-25 09:16:08'),
            array('id' => '7', 'category_id' => '3', 'title' => 'Planning Your Hajj: Air Ticket Tips and Tricks', 'slug' => 'planning-your-hajj-air-ticket-tips-and-tricks', 'subtitle' => 'How to Secure the Best Flights for Your Hajj Journey', 'description' => '<p>Planning your Hajj journey requires careful attention to detail, and securing your air tickets is one of the most important steps. With thousands of pilgrims traveling to Saudi Arabia during the Hajj season, finding the right flights can be a challenge.</p>

            <p>In this blog, we provide tips and tricks for booking your Hajj air tickets, including the best times to book and how to find the most convenient routes. We also discuss the importance of considering factors like layovers, baggage allowances, and in-flight services, which can significantly impact your travel experience.</p>

            <p>Additionally, we&rsquo;ll explore the options for Hajj packages that include flights, accommodation, and other services, helping you make an informed decision for your pilgrimage.</p>', 'image' => NULL, 'created_by' => '3', 'created_at' => '2024-08-25 09:17:16', 'updated_at' => '2024-08-25 09:17:16')
        );

        foreach ($blogs as $blog) {
            Blog::create($blog);
        }

    }
}
