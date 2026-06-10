<?php
/*
 * Template Name: About 
 */
get_header();
?>
  
    <!-- Hero Section -->
    <section class="pt-16 bg-gradient-to-br from-green-50 to-emerald-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center fade-in">
                <h1 class="text-4xl md:text-6xl font-bold text-green-800 mb-6">About Make Village Great Again</h1>
                <p class="text-xl text-green-700 max-w-3xl mx-auto">
                    We are passionate advocates for rural revitalization, working tirelessly to restore village heritage while building sustainable, prosperous communities for the future.
                </p>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <h2 class="text-4xl font-bold text-green-800">Our Story</h2>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Founded in 2018, Make Village Great Again emerged from a powerful vision: that rural communities hold the key to sustainable development and environmental stewardship. We believe villages can lead the way in creating a better future.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Our journey began when our founders witnessed the decline of traditional villages and realized that with the right support, these communities could become models of sustainability, prosperity, and environmental harmony.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Today, we work with over 50 villages across the region, implementing innovative solutions that honor traditional wisdom while embracing modern sustainable technologies and practices.
                    </p>
                </div>
                <div class="relative">
                    <img 
                        src="https://images.pexels.com/photos/1108701/pexels-photo-1108701.jpeg?auto=compress&cs=tinysrgb&w=600" 
                        alt="Village community" 
                        class="w-full h-96 object-cover rounded-2xl shadow-xl"
                    />
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-xl shadow-lg">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-600">2018</div>
                            <div class="text-sm text-gray-600">Founded</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-green-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-green-800 mb-4">Our Values</h2>
                <p class="text-xl text-gray-600">The principles that guide our mission to make villages great again</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                    <div class="bg-green-100 p-4 rounded-full w-16 h-16 mx-auto mb-6">
                        <svg class="h-8 w-8 text-green-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-3">Heritage</h3>
                    <p class="text-gray-600">Honoring traditional village wisdom and cultural practices while building for the future.</p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                    <div class="bg-blue-100 p-4 rounded-full w-16 h-16 mx-auto mb-6">
                        <svg class="h-8 w-8 text-blue-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-3">Excellence</h3>
                    <p class="text-gray-600">Maintaining the highest standards in all our village development and environmental initiatives.</p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                    <div class="bg-yellow-100 p-4 rounded-full w-16 h-16 mx-auto mb-6">
                        <svg class="h-8 w-8 text-yellow-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-3">Innovation</h3>
                    <p class="text-gray-600">Finding creative solutions that blend traditional knowledge with cutting-edge sustainability practices.</p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                    <div class="bg-emerald-100 p-4 rounded-full w-16 h-16 mx-auto mb-6">
                        <svg class="h-8 w-8 text-emerald-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-3">Empowerment</h3>
                    <p class="text-gray-600">Working with communities to build local capacity and create lasting, self-sustaining change.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-green-800 mb-4">Our Team</h2>
                <p class="text-xl text-gray-600">Meet the passionate individuals driving our mission to make villages great again</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden">
                        <img 
                            src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=300" 
                            alt="Sarah Johnson" 
                            class="w-full h-full object-cover"
                        />
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-2">Sarah Johnson</h3>
                    <p class="text-green-600 mb-3">Founder & Executive Director</p>
                    <p class="text-gray-600">Rural development specialist with 15+ years of experience in sustainable community transformation and environmental stewardship.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden">
                        <img 
                            src="https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg?auto=compress&cs=tinysrgb&w=300" 
                            alt="Michael Chen" 
                            class="w-full h-full object-cover"
                        />
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-2">Michael Chen</h3>
                    <p class="text-green-600 mb-3">Program Director</p>
                    <p class="text-gray-600">Environmental engineer focused on implementing sustainable technologies and renewable energy solutions in rural communities.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden">
                        <img 
                            src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=300" 
                            alt="Priya Patel" 
                            class="w-full h-full object-cover"
                        />
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-2">Priya Patel</h3>
                    <p class="text-green-600 mb-3">Community Engagement Manager</p>
                    <p class="text-gray-600">Social development expert dedicated to preserving cultural heritage while promoting sustainable village transformation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-green-600 to-emerald-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-white mb-4">
                Join Our Mission
            </h2>
            <p class="text-xl text-green-100 mb-8">
                Be part of the movement to make villages great again and create sustainable rural communities for future generations.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="bg-white text-green-600 px-8 py-3 rounded-full font-semibold hover:bg-green-50 transition-colors">
                    Become a Champion
                </button>
                <button class="border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-green-600 transition-colors">
                    Support Our Work
                </button>
            </div>
        </div>
    </section>
<?php get_footer();?>