<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = [1, 2, 3, 4, 6];

        $posts = [
            [
                'title' => 'The Future of Artificial Intelligence',
                'body' => 'Artificial Intelligence is transforming industries across the globe. From healthcare to finance, AI-powered systems are helping businesses automate tasks, improve decision-making, and increase productivity.',
            ],
            [
                'title' => 'Top Travel Destinations for 2026',
                'body' => 'Travel enthusiasts are already planning their vacations for 2026. Popular destinations include Japan, Switzerland, Iceland, and Bali for unforgettable experiences.',
            ],
            [
                'title' => 'Why Regular Exercise Improves Mental Health',
                'body' => 'Exercise helps reduce stress, improve mood, and increase energy levels. Even a short daily walk can positively impact mental well-being.',
            ],
            [
                'title' => 'Remote Work vs Office Work',
                'body' => 'Remote work offers flexibility while office work encourages collaboration. Many companies are now adopting hybrid work models.',
            ],
            [
                'title' => 'How Technology Changed Education',
                'body' => 'Online learning platforms and digital classrooms have made education more accessible for students around the world.',
            ],
            [
                'title' => 'The Importance of Financial Planning',
                'body' => 'Managing savings, investments, and expenses properly helps individuals achieve long-term financial security.',
            ],
            [
                'title' => 'Healthy Eating Habits for Busy People',
                'body' => 'Meal preparation and balanced nutrition can help maintain good health despite a busy lifestyle.',
            ],
            [
                'title' => 'Understanding Cyber Security Basics',
                'body' => 'Strong passwords, two-factor authentication, and awareness of phishing scams are essential for online safety.',
            ],
            [
                'title' => 'Benefits of Reading Books Daily',
                'body' => 'Daily reading improves concentration, vocabulary, and creativity while reducing stress levels.',
            ],
            [
                'title' => 'The Rise of Electric Vehicles',
                'body' => 'Electric vehicles are becoming more popular due to environmental concerns and improvements in battery technology.',
            ],
            [
                'title' => 'How Social Media Impacts Society',
                'body' => 'Social media has changed communication, marketing, and entertainment, but it also raises concerns about privacy and mental health.',
            ],
            [
                'title' => 'Simple Productivity Tips for Students',
                'body' => 'Creating schedules, avoiding distractions, and maintaining consistency are key to improving productivity.',
            ],
            [
                'title' => 'Why Sleep Is Important for Health',
                'body' => 'Proper sleep improves memory, concentration, and overall physical health. Lack of sleep can lead to serious health problems.',
            ],
            [
                'title' => 'The Basics of Investing for Beginners',
                'body' => 'Investing early in stocks, mutual funds, or index funds can help build wealth over time through compound growth.',
            ],
            [
                'title' => 'How Smartphones Changed Daily Life',
                'body' => 'Smartphones have made communication, entertainment, shopping, and navigation more convenient than ever before.',
            ],
            [
                'title' => 'The Growing Popularity of Online Shopping',
                'body' => 'E-commerce platforms continue to grow as consumers prefer convenience, fast delivery, and a wide range of products.',
            ],
            [
                'title' => 'Climate Change and Global Responsibility',
                'body' => 'Reducing pollution, conserving energy, and adopting sustainable practices are important steps in fighting climate change.',
            ],
            [
                'title' => 'Learning New Skills in the Digital Age',
                'body' => 'Online courses and educational platforms allow people to learn programming, design, marketing, and many other skills.',
            ],
            [
                'title' => 'Advantages of Teamwork in Organizations',
                'body' => 'Strong teamwork improves communication, creativity, and efficiency while helping organizations achieve better results.',
            ],
            [
                'title' => 'How Music Influences Human Emotions',
                'body' => 'Music can improve mood, reduce stress, and create emotional connections through rhythm and melody.',
            ],
            [
                'title' => 'The Future of Artificial Intelligence',
                'body' => 'Artificial Intelligence is transforming industries across the globe. From healthcare to finance, AI-powered systems are helping businesses automate tasks, improve decision-making, and increase productivity. Experts believe the next decade will bring even more innovation in machine learning and robotics.',
            ],
            [
                'title' => 'Top Travel Destinations for 2026',
                'body' => 'Travel enthusiasts are already planning their vacations for 2026. Popular destinations include Japan, Switzerland, Iceland, and Bali. Travelers are increasingly seeking experiences focused on nature, local culture, and sustainable tourism.',
            ],
            [
                'title' => 'Why Regular Exercise Improves Mental Health',
                'body' => 'Exercise is not only beneficial for physical fitness but also for mental well-being. Regular workouts reduce stress, improve mood, and increase energy levels. Even a short daily walk can positively impact mental health.',
            ],
            [
                'title' => 'Remote Work vs Office Work',
                'body' => 'The debate between remote work and office work continues in modern companies. While remote work offers flexibility and reduced commuting time, office environments encourage collaboration and stronger team communication.',
            ],
            [
                'title' => 'How Technology Changed Education',
                'body' => 'Technology has revolutionized education through online classes, digital resources, and interactive learning platforms. Students now have access to information from anywhere in the world, making education more accessible than ever.',
            ],
            [
                'title' => 'The Importance of Financial Planning',
                'body' => 'Financial planning helps individuals manage income, savings, and investments effectively. Building emergency funds and maintaining a proper budget are key steps toward financial stability and long-term success.',
            ],
            [
                'title' => 'Healthy Eating Habits for Busy People',
                'body' => 'Maintaining healthy eating habits can be difficult with a busy lifestyle. Meal preparation, balanced nutrition, and reducing processed foods can help improve overall health and energy throughout the day.',
            ],
            [
                'title' => 'Understanding Cyber Security Basics',
                'body' => 'Cyber security is becoming increasingly important in the digital world. Using strong passwords, enabling two-factor authentication, and staying alert against phishing attacks are essential practices for online safety.',
            ],
            [
                'title' => 'Benefits of Reading Books Daily',
                'body' => 'Reading books daily improves concentration, vocabulary, and critical thinking skills. It also helps reduce stress and expands knowledge across various topics, making it a valuable lifelong habit.',
            ],
            [
                'title' => 'The Rise of Electric Vehicles',
                'body' => 'Electric vehicles are rapidly gaining popularity due to environmental concerns and advancements in battery technology. Governments worldwide are encouraging the adoption of EVs through incentives and infrastructure development.',
            ],
        ];

        Post::truncate();

        foreach ($posts as $post) {
            Post::create([
                'user_id' => $userIds[array_rand($userIds)],
                'title' => $post['title'],
                'body' => $post['body'],
            ]);
        }
    }
}
