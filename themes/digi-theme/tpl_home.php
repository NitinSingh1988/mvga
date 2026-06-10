<?php
/**
 * Template Name: Home
 *
  */
?>

<?php get_header();?>
    <!-- Hero Section -->
    <section id="home" class="pt-16 min-h-screen flex items-center bg-gradient-to-br from-green-50 to-emerald-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h1 class="text-4xl md:text-6xl font-bold text-green-800 leading-tight">
                    Make Village
                    <span class="block text-emerald-600">Great Again</span>
                </h1>
                <p class="text-xl text-green-700 leading-relaxed">
                    Revitalizing rural communities through sustainable development and environmental conservation. 
                    Together, we can restore the greatness of village life while protecting our planet.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <button class="bg-green-600 text-white px-8 py-3 rounded-full hover:bg-green-700 transition-all hover:scale-105 flex items-center justify-center space-x-2">
                        <span>Get Involved</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <button class="border-2 border-green-600 text-green-600 px-8 py-3 rounded-full hover:bg-green-50 transition-colors">
                        Learn More
                    </button>
                </div>
            </div>
            <div class="relative">
                <div class="w-full h-96 bg-green-200 rounded-3xl overflow-hidden">
                    <img 
                        src="https://images.pexels.com/photos/1072824/pexels-photo-1072824.jpeg?auto=compress&cs=tinysrgb&w=600" 
                        alt="Village landscape" 
                        class="w-full h-full object-cover"
                    />
                </div>
                <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-2xl shadow-xl">
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l14 9-14 9V3z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Villages Transformed</p>
                            <p class="text-2xl font-bold text-green-800">50+</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-green-800 mb-4">Our Mission</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    We believe in the power of villages to lead sustainable development. Our mission is to restore the greatness of rural communities through innovative environmental solutions and community empowerment.
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center group">
                    <div class="bg-green-100 p-6 rounded-full w-24 h-24 mx-auto mb-6 group-hover:bg-green-200 transition-colors">
                        <svg class="h-12 w-12 text-green-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-3">Restore</h3>
                    <p class="text-gray-600">
                        Bringing back the traditional greatness of villages through sustainable practices and modern innovations.
                    </p>
                </div>
                
                <div class="text-center group">
                    <div class="bg-green-100 p-6 rounded-full w-24 h-24 mx-auto mb-6 group-hover:bg-green-200 transition-colors">
                        <svg class="h-12 w-12 text-green-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-3">Empower</h3>
                    <p class="text-gray-600">
                        Strengthening village communities with the tools and knowledge needed for sustainable prosperity.
                    </p>
                </div>
                
                <div class="text-center group">
                    <div class="bg-green-100 p-6 rounded-full w-24 h-24 mx-auto mb-6 group-hover:bg-green-200 transition-colors">
                        <svg class="h-12 w-12 text-green-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-3">Sustain</h3>
                    <p class="text-gray-600">
                        Creating lasting environmental and economic solutions that ensure villages thrive for generations.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Initiatives Section -->
    <section id="initiatives" class="py-20 bg-green-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-green-800 mb-4">Our Initiatives</h2>
                <p class="text-xl text-gray-600">
                    Comprehensive programs designed to make villages great again
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                    <div class="bg-blue-100 p-4 rounded-lg mb-4">
                        <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-2">Water Security</h3>
                    <p class="text-gray-600 mb-4">
                        Ensuring every village has access to clean, sustainable water through innovative conservation methods.
                    </p>
                    <div class="flex items-center text-green-600 hover:text-green-700 cursor-pointer">
                        <span class="text-sm font-semibold">Learn More</span>
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                    <div class="bg-yellow-100 p-4 rounded-lg mb-4">
                        <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-2">Clean Energy</h3>
                    <p class="text-gray-600 mb-4">
                        Powering village greatness with renewable solar energy solutions for sustainable development.
                    </p>
                    <div class="flex items-center text-green-600 hover:text-green-700 cursor-pointer">
                        <span class="text-sm font-semibold">Learn More</span>
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                    <div class="bg-green-100 p-4 rounded-lg mb-4">
                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-2">Zero Waste</h3>
                    <p class="text-gray-600 mb-4">
                        Transforming waste into resources through innovative recycling and circular economy practices.
                    </p>
                    <div class="flex items-center text-green-600 hover:text-green-700 cursor-pointer">
                        <span class="text-sm font-semibold">Learn More</span>
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                    <div class="bg-green-100 p-4 rounded-lg mb-4">
                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-2">Green Revival</h3>
                    <p class="text-gray-600 mb-4">
                        Restoring village ecosystems through strategic reforestation and biodiversity conservation.
                    </p>
                    <div class="flex items-center text-green-600 hover:text-green-700 cursor-pointer">
                        <span class="text-sm font-semibold">Learn More</span>
                        <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section id="impact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-green-800 mb-4">Making Villages Great</h2>
                <p class="text-xl text-gray-600">
                    Measurable progress in restoring village greatness across the region
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-xl text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2">50+</div>
                        <p class="text-gray-600">Villages Transformed</p>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-xl text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2">10K+</div>
                        <p class="text-gray-600">Trees Planted</p>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-xl text-center">
                        <div class="text-3xl font-bold text-yellow-600 mb-2">500+</div>
                        <p class="text-gray-600">Solar Systems Installed</p>
                    </div>
                    <div class="bg-emerald-50 p-6 rounded-xl text-center">
                        <div class="text-3xl font-bold text-emerald-600 mb-2">25K+</div>
                        <p class="text-gray-600">Lives Improved</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 p-2 rounded-full">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 className="font-semibold text-green-800 mb-1">Sustainable Agriculture</h3>
                            <p className="text-gray-600">Helped 200+ farmers adopt eco-friendly practices, increasing yields by 30% while preserving soil health.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 p-2 rounded-full">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 className="font-semibold text-green-800 mb-1">Economic Empowerment</h3>
                            <p className="text-gray-600">Created 500+ sustainable jobs and increased average village income by 40% through green initiatives.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 p-2 rounded-full">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 className="font-semibold text-green-800 mb-1">Community Leadership</h3>
                            <p className="text-gray-600">Trained 1,000+ village leaders in sustainable development and environmental stewardship.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-green-600 to-emerald-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-white mb-4">
                Join the Village Revolution
            </h2>
            <p class="text-xl text-green-100 mb-8">
                Be part of the movement to make villages great again. Together, we can create sustainable, prosperous rural communities.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="bg-white text-green-600 px-8 py-3 rounded-full font-semibold hover:bg-green-50 transition-colors">
                    Become a Champion
                </button>
                <button class="border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-green-600 transition-colors">
                    Support Our Mission
                </button>
            </div>
        </div>
    </section>
  
<?php  get_footer();?>