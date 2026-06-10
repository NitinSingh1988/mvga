<?php

if ( ! function_exists( 'vmdtheme_setup' ) ) :

function vmdtheme_setup() {

/**
 * Make theme available for translation.
 * Translations can be placed in the /languages/ directory.
 */
load_theme_textdomain( 'vmdtheme_setup', get_template_directory() . '/languages' );

/**
 * Add default posts and comments RSS feed links to <head>.
 */
add_theme_support( 'automatic-feed-links' );

/**
 * Add support for two custom navigation menus.
 */
register_nav_menus( array(
    'primary'   => __( 'Primary Menu', 'vmdtheme' ),
    'secondary' => __( 'Secondary Menu', 'vmdtheme' )
) );

/**
 * Enable support for post thumbnails and featured images.
 */
add_theme_support( 'post-thumbnails' );

/**
 * Enable support for the following post formats:
 * aside, gallery, quote, image, and video
 */
add_theme_support( 'post-thumbnails' );
add_theme_support( 'responsive-embeds' );
add_theme_support( 'editor-styles' );
add_theme_support( 'html5', array( 'style','script' ) );
add_theme_support( 'automatic-feed-links' ); 
add_theme_support( 'post-formats',  array( 'aside', 'gallery', 'quote', 'image', 'video' ) );
}
endif;

add_action( 'after_setup_theme', 'vmdtheme_setup' );



function my_submenu_class($menu) {

$menu = preg_replace('/ class="sub-menu"/','/ class="dropdown-menu" /',$menu);  

return $menu;  

}

add_filter('wp_nav_menu','my_submenu_class');

function add_additional_class_on_li($classes, $item, $args) {
    if(isset($args->add_li_class) ) {
        $classes[] = $args->add_li_class;
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'add_additional_class_on_li', 1, 3);

function add_additional_class_on_a($classes, $item, $args)
{
    $menu_items = array(42);
	if (in_array($item->ID, $menu_items)) {
        
        if (isset($args->add_a_class ) ) {
            $classes['class'] = $args->add_a_class;
        }
    }

    return $classes;
}

add_filter('nav_menu_link_attributes', 'add_additional_class_on_a', 1, 3);   

add_filter( 'wpcf7_ajax_loader', '__return_false' );

if ( !class_exists( 'RationalOptionPages' ) ) {
	require_once('RationalOptionPages.php');
}
//require_once('RationalOptionPages.php');

$pages = array(
	'sample-page'	=> array(
		'page_title'	=> __( 'Option Page', 'sample-domain' ),
		'sections'		=> array(
			'section-one'	=> array(
				'title'			=> __( 'Standard Inputs', 'sample-domain' ),
				'fields'		=> array(
					'default'		=> array(
						'title'			=> __( 'Default (text)', 'sample-domain' ),
						'text'			=> __( 'Text attributes are used as help text for most input types.' ),
					),
                    'fb'		=> array(
						'title'			=> __( 'FaceBook', 'sample-domain' ),
						'placeholder'			=> __( 'Enter FB link' ),
					),
                    'tw'		=> array(
						'title'			=> __( 'X link', 'sample-domain' ),
						'placeholder'			=> __( 'Enter X link' ),
					),
                    'ins'		=> array(
						'title'			=> __( 'Instagram', 'sample-domain' ),
						'placeholder'			=> __( 'Enter Insta link' ),
					),
                    'ln'		=> array(
						'title'			=> __( 'LinkedIn', 'sample-domain' ),
						'placeholder'			=> __( 'Enter LinkedIn link' ),
					),
                    'copy'		=> array(
						'title'			=> __( 'Copy Rights', 'sample-domain' ),
						'placeholder'			=> __( 'Copy Rights text goes here' ),
					),/*
					'date'			=> array(
						'title'			=> __( 'Date', 'sample-domain' ),
						'type'			=> 'date',
						'value'			=> 'now',
					),
					'datetime'		=> array(
						'title'			=> __( 'Datetime-Local', 'sample-domain' ),
						'type'			=> 'datetime-local',
						'value'			=> 'now',
					),
					'datetime-local' => array(
						'title'			=> __( 'Datetime-Local', 'sample-domain' ),
						'type'			=> 'datetime-local',
						'value'			=> 'now',
					),*/
					'email'			=> array(
						'title'			=> __( 'Email', 'sample-domain' ),
						'type'			=> 'email',
						'placeholder'	=> 'email.address@domain.com',
					),/*
					'month'			=> array(
						'title'			=> __( 'Month', 'sample-domain' ),
						'type'			=> 'month',
						'value'			=> 'now',
					),
					'number'		=> array(
						'title'			=> __( 'Number', 'sample-domain' ),
						'type'			=> 'number',
						'value'			=> 42,
					),
					'password'		=> array(
						'title'			=> __( 'Password', 'sample-domain' ),
						'type'			=> 'password',
					),
					'search'		=> array(
						'title'			=> __( 'Search', 'sample-domain' ),
						'type'			=> 'search',
						'placeholder'	=> __( 'Keywords or terms&hellip;', 'sample-domain' ),
					),*/
					'tele'			=> array(
						'title'			=> __( 'Telephone', 'sample-domain' ),
						'type'			=> 'tel',
						'placeholder'	=> '(555) 555-5555',
					),/*
					'time'			=> array(
						'title'			=> __( 'Time', 'sample-domain' ),
						'type'			=> 'time',
						'value'			=> 'now',
					),
					'url'			=> array(
						'title'			=> __( 'URL', 'sample-domain' ),
						'type'			=> 'url',
						'placeholder'	=> 'http://jeremyhixon.com',
					),
					'week'			=> array(
						'title'			=> __( 'Week', 'sample-domain' ),
						'type'			=> 'week',
						'value'			=> 'now',
					),*/
				),
			),
			'section-two'	=> array(
				'title'			=> __( 'Non-standard Input', 'sample-domain' ),
				'fields'		=> array(
					'checkbox'		=> array(
						'title'			=> __( 'Checkbox', 'sample-domain' ),
						'type'			=> 'checkbox',
						'text'			=> __( 'Text attributes are used as labels for checkboxes' ),
					),
					'color'			=> array(
						'title'			=> __( 'Color', 'sample-domain' ),
						'type'			=> 'color',
						'value'			=> '#cc0000',
					),
					'media'			=> array(
						'title'			=> __( 'Media', 'sample-domain' ),
						'type'			=> 'media',
						'value'			=> 'http://your-domain.com/wp-content/uploads/2016/01/sample.jpg',
					),
					'radio'			=> array(
						'title'			=> __( 'Radio', 'sample-domain' ),
						'type'			=> 'radio',
						'value'			=> 'option-two',
						'choices'		=> array(
							'option-one'	=> __( 'Option One', 'sample-domain' ),
							'option-two'	=> __( 'Option Two', 'sample-domain' ),
						),
					),
					'range'			=> array(
						'title'			=> __( 'Range', 'sample-domain' ),
						'type'			=> 'range',
						'value'			=> 75,
					),
					'select'		=> array(
						'title'			=> __( 'Select', 'sample-domain' ),
						'type'			=> 'select',
						'value'			=> 'option-two',
						'choices'		=> array(
							'option-one'	=> __( 'Option One', 'sample-domain' ),
							'option-two'	=> __( 'Option Two', 'sample-domain' ),
						),
					),
					'select-multiple'		=> array(
						'title'			=> __( 'Select multiple', 'sample-domain' ),
						'type'			=> 'select',
						'value' => array(
							'option-two'
						),
						'choices' => array(
							'option-one' => __( 'Option One', 'sample-domain' ),
							'option-two' => __( 'Option Two', 'sample-domain' ),
							'option-three' => __( 'Option Three', 'sample-domain' ),
						),
						'attributes' => array(
							'multiple' => 'multiple'
						),
						'sanitize' => true
					),
					'textarea'		=> array(
						'title'			=> __( 'Textarea', 'sample-domain' ),
						'type'			=> 'textarea',
						'value'			=> 'Pellentesque consectetur volutpat lectus, ac molestie lorem molestie nec. Vestibulum in auctor massa. Vivamus convallis nunc quis lacus maximus, non ultricies risus gravida. Praesent ac diam imperdiet, volutpat nisi sed, semper eros. In nec orci hendrerit, laoreet nunc eu, semper magna. Curabitur eu lorem a enim sodales consequat. Vestibulum eros nunc, congue sed blandit in, maximus eu tellus.',
					),
					'wp_editor'		=> array(
						'title'			=> __( 'WP Editor', 'sample-domain' ),
						'type'			=> 'wp_editor',
						'value'			=> 'Pellentesque consectetur volutpat lectus, ac molestie lorem molestie nec. Vestibulum in auctor massa. Vivamus convallis nunc quis lacus maximus, non ultricies risus gravida. Praesent ac diam imperdiet, volutpat nisi sed, semper eros. In nec orci hendrerit, laoreet nunc eu, semper magna. Curabitur eu lorem a enim sodales consequat. Vestibulum eros nunc, congue sed blandit in, maximus eu tellus.',
					),
				),
			),
		),
	),
);

/***Retrieving Data**/

// Get all options for the page
//$options = get_option( 'sample-page', array() );

// Each field id is a key in the options array
//$date = $options['date'];
//$tel = $options['telephone'];

$option_page = new RationalOptionPages( $pages );

function add_menu_link_class($atts, $item, $args) {
    if (isset($args->link_class)) {
        $atts['class'] = $args->link_class;
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'add_menu_link_class', 10, 3);

add_theme_support('post-thumbnails');
add_theme_support('title-tag');

add_action('wp_ajax_filter_blogs', 'filter_blogs');
add_action('wp_ajax_nopriv_filter_blogs', 'filter_blogs');

function filter_blogs() {

    $category = sanitize_text_field($_POST['category']);

    $args = [
        'post_type' => 'post',
        'posts_per_page' => 9
    ];

    if($category != 'all') {
        $args['category_name'] = $category;
    }

    $query = new WP_Query($args);

    if($query->have_posts()) :

        while($query->have_posts()) :
            $query->the_post();
            ?>

            <article class="bg-white rounded-xl shadow-lg overflow-hidden">

                <?php if(has_post_thumbnail()): ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium_large', [
                            'class' => 'w-full h-48 object-cover'
                        ]); ?>
                    </a>
                <?php endif; ?>

                <div class="p-6">
                    <h3 class="text-xl font-bold text-green-800 mb-3">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h3>

                    <p class="text-gray-600 mb-4">
                        <?php echo wp_trim_words(get_the_excerpt(),20); ?>
                    </p>

                    <a href="<?php the_permalink(); ?>" class="text-green-600 font-semibold">
                        Read More →
                    </a>
                </div>

            </article>

            <?php

        endwhile;

    else:

        echo '<div class="col-span-3 text-center">No posts found.</div>';

    endif;

    wp_die();
}

function blog_filter_scripts() {

    wp_enqueue_script(
        'blog-filter',
        get_template_directory_uri() . '/js/blog-filter.js',
        ['jquery'],
        null,
        true
    );

    wp_localize_script(
        'blog-filter',
        'blog_ajax',
        [
            'ajax_url' => admin_url('admin-ajax.php')
        ]
    );
}
add_action('wp_enqueue_scripts', 'blog_filter_scripts');
?>