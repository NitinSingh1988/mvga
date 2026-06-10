<?php get_header(); ?>

<section class="min-h-screen flex items-center justify-center bg-green-50">

    <div class="text-center px-4">

        <h1 class="text-8xl font-bold text-green-700">
            404
        </h1>

        <h2 class="text-3xl font-bold mt-4 mb-4">
            Page Not Found
        </h2>

        <p class="text-gray-600 mb-8">
            Sorry, the page you're looking for doesn't exist.
        </p>

        <a href="<?php echo home_url(); ?>"
           class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700">
            Back to Home
        </a>

    </div>

</section>

<?php get_footer(); ?>