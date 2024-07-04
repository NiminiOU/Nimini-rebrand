<?php
/*
Template Name: Teenused Template
*/

defined('ABSPATH') || exit;
get_header(); ?>

<section class="mx-16 md:mx-32 py-16">
    <h1 class="text-secondary text-4xl font-bold py-12 text-center">Meie teenused</h1>
    <div class="grid justify-items-center">
        <p>.</p>
    </div>

    <?php
    // Custom query for 'teenused' post type
    $args = array(
        'post_type' => 'teenus',
        'posts_per_page' => 6
    );
    $teenus_query = new WP_Query($args);

    if ($teenus_query->have_posts()) :
        $count = 0;
        while ($teenus_query->have_posts()) : $teenus_query->the_post();
            $count++;
            $teenusenimi = get_field('teenuse_nimi'); // ACF field for position
            $teenusekirjeldus = get_field('teenuse_kirjeldus'); // ACF field for email
            $teenushind = get_field('teenuse_hind'); // ACF field for image
    ?>

            <div class="flex flex-col md:flex-row <?php echo ($count % 2 == 0) ? 'md:flex-row-reverse' : ''; ?> items-center mb-36 mt-12">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="md:w-1/2 relative mb-4 md:mb-0 h-[300px] w-[300px] group <?php echo ($count % 2 == 0) ? 'ml-28' : 'ml-12'; ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/Vector.svg'); ?>" class="absolute inset-0 w-[350px] h-[350px] z-10 transform group-hover:rotate-[20deg] transition-transform duration-300">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/Vector-2.svg'); ?>" class="absolute ml-16 w-[350px] h-[350px] z-20 transform group-hover:rotate-[20deg] transition-transform duration-300">
                        <?php the_post_thumbnail('full', ['class' => 'absolute inset-0 mt-16 ml-20 w-[250px] h-[250px] rounded-3xl z-30']); ?>
                    </div>
                <?php endif; ?>

                <div class="md:w-1/2 p-4">
                <p class="text-must text-lg font-light text-justify dark:text-background"><span class="text-secondary font-bold text-xl"><?php echo esc_html($teenusenimi);?></span> <?php echo esc_html($teenusekirjeldus); ?></p>
                    <p class="text-secondary font-bold text-2xl py-6"><?php echo esc_html($teenushind); ?></p>
                    <a href="<?php the_permalink(); ?>" class="text-secondary hover:text-primary mt-4">Vaata lähemalt →</a>
                </div>

            </div>

    <?php
        endwhile;
        wp_reset_postdata();
    else :
        echo '<p>No services found.</p>';
    endif;
    ?>
</section>

<section class="bg-no-repeat bg-cover bg-top z-10 pt-[300px] pb-12 px-16 md:px-32" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/svg/laine-teenused.svg');">
    <div class="container">
        <h2 class="font-extrabold text-background text-6xl text-center mb-8">Mida me kasutame oma töös igapäevaselt?</h2>
        <div class="prose font-light text-justify text-background py-16">
            <!-- Add your content here -->
        </div>
        <div class="tabs-main-content">
            <div class="text-content text-background prose font-thin pb-20">Tailwind CSS on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
            Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!</div>
            <div class="icon-content"><img id="main-icon" src="<?php echo get_template_directory_uri(); ?>/images/stackday/tailwindw.svg" /></div>
        </div>

        <ul class="icon-list">
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/phpw.svg" 
                     data-text="PHP on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/phpcol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/phpw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/reactw.svg" 
                     data-text="React on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/reactcol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/reactw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/wordpressw.svg" 
                     data-text="Wordpress on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/wordpresscol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/wordpressw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/adobew.svg" 
                     data-text="Adobe on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/adobecol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/adobew.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/canvaw.svg" 
                     data-text="Canva on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/canvacol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/canvaw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/tailwindw.svg" 
                     data-text="Tailwind on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/tailcol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/tailwindw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/elementorw.svg" 
                     data-text="Elementor on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/elementorcol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/elementorw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/mailchimpw.svg" 
                     data-text="Mailchimp on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/mailchimpcol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/mailchimpw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/metaw.svg" 
                     data-text="Meta ehk Facebook on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/metacol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/metaw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/threejsw.svg" 
                     data-text="Three.js on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/threejscol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/threejsw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/smailyw.svg" 
                     data-text="Smaily on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/smailcol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/smailyw.svg" />
            </li>
            <li class="py-8">
                <img src="<?php echo get_template_directory_uri(); ?>/images/stackday/figmaw.svg" 
                     data-text="Figma on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                     Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" 
                     data-hover="<?php echo get_template_directory_uri(); ?>/images/stackcolor/figcol.svg" 
                     data-original="<?php echo get_template_directory_uri(); ?>/images/stackday/figmaw.svg" />
            </li>
            <!-- Add more icons as needed following the same pattern -->
        </ul>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const icons = document.querySelectorAll('.icon-list li img');
            const textContent = document.querySelector('.text-content');
            const mainIcon = document.getElementById('main-icon');

            icons.forEach(icon => {
                icon.addEventListener('click', function () {
                    // Change the text content
                    textContent.innerHTML = this.getAttribute('data-text');

                    // Change the main icon image
                    mainIcon.src = this.getAttribute('data-original');
                });

                // Add hover effect to change icon image
                icon.addEventListener('mouseover', function () {
                    this.src = this.getAttribute('data-hover');
                });

                icon.addEventListener('mouseout', function () {
                    this.src = this.getAttribute('data-original');
                });
            });
        });
        </script>
    </div>
</section>

<?php get_footer(); ?>