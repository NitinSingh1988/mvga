<?php
get_header();

if (have_posts()) :
while (have_posts()) : the_post();
?>

<!-- Hero Section -->
<section class="pt-16 bg-gradient-to-br from-green-50 to-emerald-50">
    <div class="max-w-4xl mx-auto px-4 py-20 text-center">

        <?php
        $categories = get_the_category();
        if (!empty($categories)) :
        ?>
            <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                <?php echo esc_html($categories[0]->name); ?>
            </span>
        <?php endif; ?>

        <h1 class="text-4xl md:text-6xl font-bold text-green-800 mb-6">
            <?php the_title(); ?>
        </h1>

        <div class="flex justify-center gap-4 text-gray-600">
            <span><?php the_author(); ?></span>
            <span>•</span>
            <span><?php echo get_the_date(); ?></span>
        </div>

    </div>
</section>

<!-- Featured Image -->
<?php if (has_post_thumbnail()) : ?>
<section class="bg-white py-12">
    <div class="max-w-5xl mx-auto px-4">
        <?php the_post_thumbnail('full', [
            'class' => 'w-full rounded-2xl shadow-lg'
        ]); ?>
    </div>
</section>
<?php endif; ?>

<!-- Content -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">

        <article class="prose prose-lg max-w-none prose-green">
            <?php the_content(); ?>
        </article>

        <!-- Tags -->
        <?php
        $tags = get_the_tags();
        if ($tags) :
        ?>
        <div class="mt-10">
            <h4 class="font-semibold mb-3">Tags</h4>

            <div class="flex flex-wrap gap-2">
                <?php foreach ($tags as $tag) : ?>
                    <a href="<?php echo get_tag_link($tag->term_id); ?>"
                       class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                        <?php echo esc_html($tag->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- Author Box -->
<section class="bg-green-50 py-12">
    <div class="max-w-4xl mx-auto px-4">

        <div class="bg-white p-8 rounded-xl shadow">
            <h3 class="text-2xl font-bold text-green-800 mb-4">
                About the Author
            </h3>

            <h4 class="font-semibold">
                <?php the_author(); ?>
            </h4>

            <p class="text-gray-600 mt-2">
                <?php the_author_meta('description'); ?>
            </p>
        </div>

    </div>
</section>

<!-- Previous / Next Post -->
<section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4">

        <div class="grid md:grid-cols-2 gap-6">

            <div>
                <?php previous_post_link(
                    '%link',
                    '← Previous Post'
                ); ?>
            </div>

            <div class="text-right">
                <?php next_post_link(
                    '%link',
                    'Next Post →'
                ); ?>
            </div>

        </div>

    </div>
</section>

<!-- Related Posts -->
<section class="py-16 bg-green-50">
    <div class="max-w-7xl mx-auto px-4">

        <h2 class="text-3xl font-bold text-green-800 mb-10 text-center">
            Related Articles
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <?php

            $categories = wp_get_post_categories(get_the_ID());

            $related = new WP_Query([
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'post__not_in'   => [get_the_ID()],
                'category__in'   => $categories
            ]);

            while ($related->have_posts()) :
                $related->the_post();
            ?>

                <article class="bg-white rounded-xl overflow-hidden shadow">

                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium_large', [
                                'class' => 'w-full h-48 object-cover'
                            ]); ?>
                        </a>
                    <?php endif; ?>

                    <div class="p-6">

                        <h3 class="font-bold text-xl text-green-800 mb-3">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <p class="text-gray-600">
                            <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                        </p>

                    </div>

                </article>

            <?php
            endwhile;
            wp_reset_postdata();
            ?>

        </div>

    </div>
</section>

<?php
endwhile;
endif;

get_footer();
?>