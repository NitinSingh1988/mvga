<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Make Village Great Again">
	
    <title>Make Village Great Again - Sustainable Rural Development</title>

    <!-- ========== Page Title ========== -->
    <title><?php echo get_bloginfo( 'name' ); ?></title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri();?>/assets/img/favicon.png" type="image/x-icon">
    
    <!-- ========== Start Stylesheet ========== -->

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {}
            }
        }
    </script>
    <style>
        .animate-bounce {
            animation: bounce 1s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 53%, 80%, 100% {
                transform: translate3d(0,0,0);
            }
            40%, 43% {
                transform: translate3d(0,-30px,0);
            }
            70% {
                transform: translate3d(0,-15px,0);
            }
            90% {
                transform: translate3d(0,-4px,0);
            }
        }
        
        .group:hover .group-hover\:bg-green-200 {
            background-color: rgb(187 247 208);
        }
        
        .hover\:scale-105:hover {
            transform: scale(1.05);
        }
        
        .backdrop-blur-md {
            backdrop-filter: blur(12px);
        }
        
        html {
            scroll-behavior: smooth;
        }
    </style>
       
    <link href="<?php echo get_template_directory_uri();?>/style.css" rel="stylesheet">
    <link href="<?php echo get_template_directory_uri();?>/digi-custom-style.css" rel="stylesheet">
   
    <!-- ========== End Stylesheet ========== -->


    <?php wp_head();?>
</head>

<body <?php body_class(); ?> class="min-h-screen bg-white">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-green-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <!-- Logo -->
                    <div class="flex items-center space-x-2 bg-green-600 px-3 py-2 rounded-lg">
                        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-bold text-green-800">Make Village</span>
                        <span class="block text-sm font-semibold text-green-600 -mt-1">Great Again</span>
                    </div>
                </div>
                <div class="hidden md:flex">
					<?php
					wp_nav_menu(array(
						'menu'            => 'Header Menu',
						'container'       => false,
						'menu_class'      => 'flex space-x-8',
						'link_class'      => 'text-green-700 hover:text-green-600 transition-colors',
						'fallback_cb'     => false,
					));
					?>
				</div>
                <button class="bg-green-600 text-white px-4 py-2 rounded-full hover:bg-green-700 transition-colors">
                    Join Us
                </button>
                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" class="md:hidden text-green-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
            <!-- Mobile menu -->
			<div id="mobile-menu" class="hidden md:hidden pb-4">
				<?php
				wp_nav_menu(array(
					'menu'            => 'Header Menu',
					'container'       => false,
					'menu_class'      => 'flex flex-col space-y-2',
					'link_class'      => 'text-green-700 hover:text-green-600 transition-colors py-2',
					'fallback_cb'     => false,
				));
				?>
			</div>
        </div>
    </nav>

