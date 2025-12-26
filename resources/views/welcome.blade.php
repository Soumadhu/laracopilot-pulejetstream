@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="gradient-bg text-white py-20">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold mb-6">Find Your Dream Property</h1>
                    <p class="text-xl mb-8">Discover the perfect home or investment property with VMK Real Estate. We offer a wide range of residential and commercial properties to suit your needs.</p>
                    <div class="flex space-x-4">
                        <a href="#properties" class="btn-primary px-6 py-3 rounded-md font-medium">View Properties</a>
                        <a href="#contact" class="bg-white text-primary px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition-colors">Contact Us</a>
                    </div>
                </div>
                <div class="md:w-1/2">
                    <img src="https://via.placeholder.com/800x500?text=Property+Image" alt="Featured Property" class="rounded-lg shadow-xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="bg-white py-12 -mt-12 relative z-10 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-semibold mb-6 text-center">Find Your Perfect Home</h2>
                <form class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <select id="location" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">All Locations</option>
                            <option value="new-york">New York</option>
                            <option value="los-angeles">Los Angeles</option>
                            <option value="chicago">Chicago</option>
                            <option value="houston">Houston</option>
                        </select>
                    </div>
                    <div>
                        <label for="property-type" class="block text-sm font-medium text-gray-700 mb-1">Property Type</label>
                        <select id="property-type" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">All Types</option>
                            <option value="house">House</option>
                            <option value="apartment">Apartment</option>
                            <option value="condo">Condo</option>
                            <option value="villa">Villa</option>
                        </select>
                    </div>
                    <div>
                        <label for="price-range" class="block text-sm font-medium text-gray-700 mb-1">Price Range</label>
                        <select id="price-range" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">Any Price</option>
                            <option value="100000-200000">$100,000 - $200,000</option>
                            <option value="200000-300000">$200,000 - $300,000</option>
                            <option value="300000-400000">$300,000 - $400,000</option>
                            <option value="400000+">$400,000+</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn-primary w-full py-3 rounded-md font-medium">Search Properties</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Featured Properties -->
    <section id="properties" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Featured Properties</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Explore our handpicked selection of premium properties available for sale or rent.</p>
            </div>

            <div class="property-filter flex justify-center space-x-4 mb-8">
                <button data-filter="all" class="bg-primary text-white px-4 py-2 rounded-md font-medium">All Properties</button>
                <button data-filter="house" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md font-medium hover:bg-primary hover:text-white transition-colors">Houses</button>
                <button data-filter="apartment" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md font-medium hover:bg-primary hover:text-white transition-colors">Apartments</button>
                <button data-filter="condo" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md font-medium hover:bg-primary hover:text-white transition-colors">Condos</button>
                <button data-filter="villa" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md font-medium hover:bg-primary hover:text-white transition-colors">Villas</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Property Card 1 -->
                <div class="property-card bg-white rounded-lg overflow-hidden" data-type="house">
                    <div class="relative">
                        <img src="https://via.placeholder.com/600x400?text=Modern+Family+Home" alt="Modern Family Home" class="w-full h-64 object-cover">
                        <div class="absolute top-0 right-0 bg-primary text-white px-3 py-1 m-2 rounded-md text-sm font-medium">For Sale</div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-semibold">Modern Family Home</h3>
                            <span class="text-primary font-bold">$450,000</span>
                        </div>
                        <div class="flex space-x-4 text-gray-600 mb-4">
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                4 Beds
                            </span>
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                3 Baths
                            </span>
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                                </svg>
                                2,500 sq ft
                            </span>
                        </div>
                        <p class="text-gray-600 mb-6">Beautiful modern family home with open-concept living, gourmet kitchen, and spacious backyard.</p>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <img src="https://via.placeholder.com/40x40?text=Agent" alt="Agent" class="w-10 h-10 rounded-full mr-3">
                                <span class="font-medium">John Smith</span>
                            </div>
                            <a href="#" class="btn-primary px-4 py-2 rounded-md text-sm font-medium">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Property Card 2 -->
                <div class="property-card bg-white rounded-lg overflow-hidden" data-type="apartment">
                    <div class="relative">
                        <img src="https://via.placeholder.com/600x400?text=Luxury+Apartment" alt="Luxury Apartment" class="w-full h-64 object-cover">
                        <div class="absolute top-0 right-0 bg-primary text-white px-3 py-1 m-2 rounded-md text-sm font-medium">For Rent</div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-semibold">Luxury Apartment</h3>
                            <span class="text-primary font-bold">$2,500/mo</span>
                        </div>
                        <div class="flex space-x-4 text-gray-600 mb-4">
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                2 Beds
                            </span>
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                2 Baths
                            </span>
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                                </svg>
                                1,200 sq ft
                            </span>
                        </div>
                        <p class="text-gray-600 mb-6">Stunning luxury apartment with city views, modern finishes, and premium amenities.</p>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <img src="https://via.placeholder.com/40x40?text=Agent" alt="Agent" class="w-10 h-10 rounded-full mr-3">
                                <span class="font-medium">Sarah Johnson</span>
                            </div>
                            <a href="#" class="btn-primary px-4 py-2 rounded-md text-sm font-medium">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Property Card 3 -->
                <div class="property-card bg-white rounded-lg overflow-hidden" data-type="condo">
                    <div class="relative">
                        <img src="https://via.placeholder.com/600x400?text=Downtown+Condo" alt="Downtown Condo" class="w-full h-64 object-cover">
                        <div class="absolute top-0 right-0 bg-primary text-white px-3 py-1 m-2 rounded-md text-sm font-medium">For Sale</div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-semibold">Downtown Condo</h3>
                            <span class="text-primary font-bold">$380,000</span>
                        </div>
                        <div class="flex space-x-4 text-gray-600 mb-4">
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                1 Bed
                            </span>
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                1 Bath
                            </span>
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                                </svg>
                                850 sq ft
                            </span>
                        </div>
                        <p class="text-gray-600 mb-6">Prime downtown condo with walkable location, modern finishes, and great views.</p>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <img src="https://via.placeholder.com/40x40?text=Agent" alt="Agent" class="w-10 h-10 rounded-full mr-3">
                                <span class="font-medium">Michael Brown</span>
                            </div>
                            <a href="#" class="btn-primary px-4 py-2 rounded-md text-sm font-medium">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#" class="btn-primary px-6 py-3 rounded-md font-medium">View All Properties</a>
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section id="about" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <img src="https://via.placeholder.com/600x400?text=Our+Team" alt="Our Team" class="rounded-lg shadow-xl">
                </div>
                <div class="md:w-1/2 md:pl-12">
                    <h2 class="text-3xl font-bold mb-6">About VMK Real Estate</h2>
                    <p class="text-gray-600 mb-6">VMK Real Estate has been serving the community for over 20 years. We are committed to providing exceptional service and helping our clients find their dream properties.</p>
                    <p class="text-gray-600 mb-6">Our team of experienced professionals combines local market expertise with a commitment to customer satisfaction. We pride ourselves on our integrity, transparency, and dedication to exceeding client expectations.</p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex items-center">
                            <div class="bg-primary text-white p-3 rounded-full mr-4">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold">Trusted Service</h3>
                                <p class="text-gray-600 text-sm">20+ years of experience</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="bg-primary text-white p-3 rounded-full mr-4">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold">Expert Team</h3>
                                <p class="text-gray-600 text-sm">Licensed professionals</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="bg-primary text-white p-3 rounded-full mr-4">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold">Fast Process</h3>
                                <p class="text-gray-600 text-sm">Efficient transactions</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="bg-primary text-white p-3 rounded-full mr-4">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold">Transparent</h3>
                                <p class="text-gray-600 text-sm">Honest pricing</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Services -->
    <section id="services" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Our Services</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">We offer a comprehensive range of real estate services to meet all your needs.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="feature-card bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="feature-icon mb-6">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Buying Properties</h3>
                    <p class="text-gray-600 mb-6">Our experienced agents will guide you through every step of the home buying process, from search to closing.</p>
                    <a href="#" class="text-primary font-medium flex items-center">Learn More
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Service 2 -->
                <div class="feature-card bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="feature-icon mb-6">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Selling Properties</h3>
                    <p class="text-gray-600 mb-6">We'll help you sell your property quickly and for the best possible price with our proven marketing strategies.</p>
                    <a href="#" class="text-primary font-medium flex items-center">Learn More
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Service 3 -->
                <div class="feature-card bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="feature-icon mb-6">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Rental Properties</h3>
                    <p class="text-gray-600 mb-6">Find the perfect rental property that fits your lifestyle and budget with our extensive rental listings.</p>
                    <a href="#" class="text-primary font-medium flex items-center">Learn More
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Service 4 -->
                <div class="feature-card bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="feature-icon mb-6">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Property Management</h3>
                    <p class="text-gray-600 mb-6">Our professional property management services ensure your investment is well-maintained and rented out efficiently.</p>
                    <a href="#" class="text-primary font-medium flex items-center">Learn More
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Service 5 -->
                <div class="feature-card bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="feature-icon mb-6">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Commercial Properties</h3>
                    <p class="text-gray-600 mb-6">We specialize in finding and managing commercial real estate opportunities that fit your business needs.</p>
                    <a href="#" class="text-primary font-medium flex items-center">Learn More
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Service 6 -->
                <div class="feature-card bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="feature-icon mb-6">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Mortgage Services</h3>
                    <p class="text-gray-600 mb-6">Our mortgage experts will help you secure the best financing options for your property purchase.</p>
                    <a href="#" class="text-primary font-medium flex items-center">Learn More
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">What Our Clients Say</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Hear from satisfied clients who have worked with VMK Real Estate.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-gray-50 p-8 rounded-lg">
                    <div class="flex items-center mb-6">
                        <img src="https://via.placeholder.com/60x60?text=Client" alt="Client" class="w-16 h-16 rounded-full mr-4">
                        <div>
                            <h3 class="font-semibold">Sarah Johnson</h3>
                            <p class="text-gray-600 text-sm">Happy Homeowner</p>
                        </div>
                    </div>
                    <p class="text-gray-700 italic mb-6">"VMK Real Estate helped me find my dream home in no time. Their team was professional, knowledgeable, and truly cared about finding the right property for me."</p>
                    <div class="flex text-primary">
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current text-gray-300" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-gray-50 p-8 rounded-lg">
                    <div class="flex items-center mb-6">
                        <img src="https://via.placeholder.com/60x60?text=Client" alt="Client" class="w-16 h-16 rounded-full mr-4">
                        <div>
                            <h3 class="font-semibold">Michael Brown</h3>
                            <p class="text-gray-600 text-sm">Satisfied Seller</p>
                        </div>
                    </div>
                    <p class="text-gray-700 italic mb-6">"Selling my property through VMK Real Estate was a breeze. They marketed my home effectively and found the perfect buyer quickly. Highly recommended!"</p>
                    <div class="flex text-primary">
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-gray-50 p-8 rounded-lg">
                    <div class="flex items-center mb-6">
                        <img src="https://via.placeholder.com/60x60?text=Client" alt="Client" class="w-16 h-16 rounded-full mr-4">
                        <div>
                            <h3 class="font-semibold">Emily Davis</h3>
                            <p class="text-gray-600 text-sm">Happy Tenant</p>
                        </div>
                    </div>
                    <p class="text-gray-700 italic mb-6">"I've been renting through VMK Real Estate for over a year now, and they've been fantastic. The properties are well-maintained, and the leasing process is smooth and professional."</p>
                    <div class="flex text-primary">
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Us -->
    <section id="contact" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Contact Us</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Have questions about our services or want to schedule a consultation? Get in touch with our friendly team.</p>
            </div>

            <div class="flex flex-col md:flex-row">
                <div class="md:w-1/2 mb-10 md:mb-0 md:pr-8">
                    <form class="bg-white p-8 rounded-lg shadow-md">
                        <div class="mb-6">
                            <label for="name" class="block text-gray-700 font-medium mb-2">Name</label>
                            <input type="text" id="name" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-6">
                            <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                            <input type="email" id="email" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-6">
                            <label for="phone" class="block text-gray-700 font-medium mb-2">Phone</label>
                            <input type="tel" id="phone" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-6">
                            <label for="message" class="block text-gray-700 font-medium mb-2">Message</label>
                            <textarea id="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full py-3 rounded-md font-medium">Send Message</button>
                    </form>
                </div>

                <div class="md:w-1/2 md:pl-8">
                    <div class="bg-white p-8 rounded-lg shadow-md h-full">
                        <h3 class="text-xl font-semibold mb-6">Contact Information</h3>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="bg-primary text-white p-3 rounded-full mr-4">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium">Our Address</h4>
                                    <p class="text-gray-600">123 Real Estate Street, City, State, ZIP</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-primary text-white p-3 rounded-full mr-4">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium">Phone Number</h4>
                                    <p class="text-gray-600">+1 (123) 456-7890</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-primary text-white p-3 rounded-full mr-4">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium">Email Address</h4>
                                    <p class="text-gray-600">info@vmkrealestate.com</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-primary text-white p-3 rounded-full mr-4">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium">Business Hours</h4>
                                    <p class="text-gray-600">Monday - Friday: 9:00 AM - 6:00 PM</p>
                                    <p class="text-gray-600">Saturday: 10:00 AM - 4:00 PM</p>
                                    <p class="text-gray-600">Sunday: Closed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Find Us</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Visit our office or explore our service areas on the map below.</p>
            </div>

            <div class="rounded-lg overflow-hidden shadow-xl">
                <div class="h-96 bg-gray-200 flex items-center justify-center">
                    <p class="text-gray-500">Interactive map would be embedded here</p>
                </div>
            </div>
        </div>
    </section>
@endsection