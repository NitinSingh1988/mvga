<?php
/**
 * Template Name: Blog
 *
  */
?>

<?php get_header();?>
 <!-- Hero Section -->
    <section class="pt-16 bg-gradient-to-br from-green-50 to-emerald-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center fade-in">
                <h1 class="text-4xl md:text-6xl font-bold text-green-800 mb-6">Our Blog</h1>
                <p class="text-xl text-green-700 max-w-3xl mx-auto">
                    Stories, insights, and updates from the field. Discover how we're making villages great again through sustainable development and community empowerment.
                </p>
            </div>
        </div>
    </section>

    <!-- Featured Article -->
 <?php
$featured = new WP_Query([
    'post_type'      => 'post',
    'posts_per_page' => 1,
    'post_status'    => 'publish'
]);

if ($featured->have_posts()) :
    while ($featured->have_posts()) : $featured->the_post();
?>
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                Featured Story
            </span>
        </div>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h2 class="text-4xl font-bold text-green-800">
                    <?php the_title(); ?>
                </h2>

                <p class="text-lg text-gray-600 leading-relaxed">
                    <?php echo wp_trim_words(get_the_excerpt(), 40); ?>
                </p>

                <div class="flex items-center space-x-4 text-sm text-gray-500">
                    <span><?php the_author(); ?></span>
                    <span>•</span>
                    <span><?php echo get_the_date(); ?></span>
                </div>

                <a href="<?php the_permalink(); ?>"
                   class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors">
                    Read Full Story
                </a>
            </div>

            <div>
                <?php if(has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('large', [
                        'class' => 'w-full h-80 object-cover rounded-2xl shadow-xl'
                    ]); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php
    endwhile;
endif;
wp_reset_postdata();
?>

    <!-- Blog Categories -->
    <section class="py-12 bg-green-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center gap-4">

            <button
                class="blog-filter active bg-green-600 text-white px-6 py-2 rounded-full"
                data-category="all">
                All Posts
            </button>

            <?php
            $categories = get_categories();

            foreach($categories as $category):
            ?>
                <button
                    class="blog-filter bg-white text-green-600 px-6 py-2 rounded-full border border-green-200 hover:bg-green-50"
                    data-category="<?php echo $category->slug; ?>">
                    <?php echo $category->name; ?>
                </button>
            <?php endforeach; ?>

        </div>
    </div>
</section>

    <!-- Blog Posts Grid -->
    <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div id="blog-results" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php get_template_part('template-parts/blog-grid'); ?>
			</div>

           
        </div>
    </section>

    <!-- Newsletter Signup -->
    <section class="py-20 bg-green-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h2 class="text-3xl font-bold text-green-800 mb-4">Stay Updated</h2>
                <p class="text-lg text-gray-600 mb-6">
                    Subscribe to our newsletter for the latest stories, updates, and village transformation tips delivered to your inbox.
                </p>
                <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input 
                        type="email" 
                        placeholder="Enter your email address" 
                        class="flex-1 px-4 py-3 border border-green-200 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        required
                    />
                    <button 
                        type="submit" 
                        class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors whitespace-nowrap"
                    >
                        Subscribe
                    </button>
                </form>
                <p class="text-sm text-gray-500 mt-4">
                    We respect your privacy. Unsubscribe at any time.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-green-600 to-emerald-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-white mb-4">
                Be Part of the Story
            </h2>
            <p class="text-xl text-green-100 mb-8">
                Join our mission and help create positive environmental impact in villages around the world.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="bg-white text-green-600 px-8 py-3 rounded-full font-semibold hover:bg-green-50 transition-colors">
                    Get Involved
                </button>
                <button class="border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-green-600 transition-colors">
                    Share Your Story
                </button>
            </div>
        </div>
    </section>
<?php  get_footer();?>