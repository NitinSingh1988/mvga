<?php get_header(); ?>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">

        <h1 class="text-5xl font-bold text-green-800 mb-10">
            Tag: <?php single_tag_title(); ?>
        </h1>

        <?php get_template_part('template-parts/post-grid'); ?>

    </div>
</section>

<?php get_footer(); ?>