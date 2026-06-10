<?php get_header(); ?>

<section class="py-20 bg-green-50">
    <div class="max-w-7xl mx-auto px-4">

        <h1 class="text-4xl font-bold text-green-800 mb-10">
            <?php the_archive_title(); ?>
        </h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php if(have_posts()) : ?>
                <?php while(have_posts()) : the_post(); ?>

                    <article class="bg-white rounded-xl shadow-lg overflow-hidden">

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

                            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                        </div>

                    </article>

                <?php endwhile; ?>
            <?php endif; ?>

        </div>

        <div class="mt-10">
            <?php the_posts_pagination(); ?>
        </div>

    </div>
</section>

<?php get_footer(); ?>