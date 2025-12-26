<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Premium Widget',
                'price' => 19.99,
                'description' => 'Our top-of-the-line widget with advanced features.',
                'image' => 'https://image.pollinations.ai/prompt/premium%20widget%20product%20photography%20professional%20commercial%20lifestyle%20clean%20minimalist/800/600'
            ],
            [
                'id' => 2,
                'name' => 'Standard Gadget',
                'price' => 9.99,
                'description' => 'A reliable gadget for everyday use.',
                'image' => 'https://image.pollinations.ai/prompt/standard%20gadget%20product%20photography%20professional%20commercial%20lifestyle%20clean%20minimalist/800/600'
            ],
            [
                'id' => 3,
                'name' => 'Deluxe Toolkit',
                'price' => 49.99,
                'description' => 'Complete toolkit for professionals.',
                'image' => 'https://image.pollinations.ai/prompt/deluxe%20toolkit%20product%20photography%20professional%20commercial%20lifestyle%20clean%20minimalist/800/600'
            ]
        ];

        $features = [
            [
                'title' => 'Advanced Analytics',
                'description' => 'Get deep insights into your business performance with real-time analytics.',
                'icon' => 'chart-line',
                'color' => 'blue'
            ],
            [
                'title' => 'Enterprise Security',
                'description' => 'Comprehensive security solution with encryption and threat detection.',
                'icon' => 'shield-check',
                'color' => 'green'
            ],
            [
                'title' => '24/7 Support',
                'description' => 'Round-the-clock support team ready to assist you anytime.',
                'icon' => 'headset',
                'color' => 'purple'
            ]
        ];

        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'position' => 'CEO, TechCorp',
                'quote' => 'This product has completely transformed our business operations.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20business%20woman%20headshot%20business%20portrait%20corporate%20clean%20modern/400/400'
            ],
            [
                'name' => 'Michael Chen',
                'position' => 'CTO, InnovateTech',
                'quote' => 'The customer support is unparalleled in the industry.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20business%20man%20headshot%20business%20portrait%20corporate%20clean%20modern/400/400'
            ]
        ];

        return view('welcome', compact('products', 'features', 'testimonials'));
    }
}