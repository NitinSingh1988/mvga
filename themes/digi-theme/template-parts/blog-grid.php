        

            <?php
            $paged = get_query_var('paged') ? get_query_var('paged') : 1;

            $blogs = new WP_Query([
                'post_type'      => 'post',
                'posts_per_page' => 6,
                'paged'          => $paged,
                'offset'         => 1 // skip featured post
            ]);

            if($blogs->have_posts()) :
                while($blogs->have_posts()) :
                    $blogs->the_post();
            ?>

                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">

                    <?php if(has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium_large', [
                                'class' => 'w-full h-48 object-cover'
                            ]); ?>
                        </a>
                    <?php endif; ?>

                    <div class="p-6">

                        <?php
                        $categories = get_the_category();
                        if(!empty($categories)):
                        ?>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                <?php echo esc_html($categories[0]->name); ?>
                            </span>
                        <?php endif; ?>

                        <h3 class="text-xl font-bold text-green-800 mt-4 mb-3">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <p class="text-gray-600 mb-4">
                            <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                        </p>

                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <span><?php the_author(); ?></span>
                            <span><?php echo get_the_date('M d, Y'); ?></span>
                        </div>

                        <a href="<?php the_permalink(); ?>"
                           class="text-green-600 hover:text-green-700 font-semibold">
                            Read More →
                        </a>

                    </div>
                </article>

            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>

        

         <!-- Load More Button -->
            <div class="mt-12 flex justify-center">
				<?php
				echo paginate_links([
					'total'     => $blogs->max_num_pages,
					'current'   => $paged,
					'prev_text' => '&laquo;',
					'next_text' => '&raquo;',
				]);
				?>
			</div>