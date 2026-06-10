<?php get_header(); ?>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">

        <h1 class="text-5xl font-bold text-green-800 mb-4">
            <?php single_cat_title(); ?>
        </h1>

        <?php if(category_description()) : ?>
            <div class="mb-10 text-gray-600">
                <?php echo category_description(); ?>
            </div>
        <?php endif; ?>

        <?php get_template_part('template-parts/post-grid'); ?>

    </div>
</section>

<?php get_footer(); ?>