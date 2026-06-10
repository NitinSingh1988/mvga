<?php get_header(); ?>

<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-4">

        <h1 class="text-4xl font-bold text-green-800 mb-10">
            Search Results for:
            "<?php echo get_search_query(); ?>"
        </h1>

        <?php if(have_posts()) : ?>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <?php while(have_posts()) : the_post(); ?>

                    <article class="bg-white shadow-lg rounded-xl overflow-hidden">

                        <?php if(has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium_large', [
                                    'class' => 'w-full h-56 object-cover'
                                ]); ?>
                            </a>
                        <?php endif; ?>

                        <div class="p-6">

                            <h2 class="text-xl font-bold mb-3">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <p><?php echo wp_trim_words(get_the_excerpt(),20); ?></p>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

            <div class="mt-10">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else : ?>

            <div class="text-center py-20">
                <h2 class="text-3xl font-bold mb-4">
                    No Results Found
                </h2>

                <p class="text-gray-600">
                    Try another search term.
                </p>
            </div>

        <?php endif; ?>

    </div>

</section>

<?php get_footer(); ?>