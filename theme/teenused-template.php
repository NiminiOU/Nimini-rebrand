<?php
/*
Template Name: Teenused Template
*/

defined( 'ABSPATH' ) || exit;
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
                <h2 class="text-secondary font-bold text-xl"><?php echo esc_html($teenusenimi); ?></h2>
                <p class="text-must text-lg font-light text-justify dark:text-background"><?php echo esc_html($teenusekirjeldus); ?></p>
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
            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Officia sapiente cum rem! Excepturi optio vitae fugit atque distinctio ex ullam quia? Sunt, dolorem iusto. Labore numquam unde at, odit impedit, asperiores amet ipsa facere officia rerum in, distinctio voluptatum voluptas repudiandae rem eos tempora vero vitae aliquid. Laboriosam alias exercitationem obcaecati perspiciatis maxime dignissimos porro et? Minima, reiciendis magni beatae aliquam veritatis odit dolorem adipisci necessitatibus commodi deserunt saepe soluta, ex corrupti quibusdam, quo itaque eveniet. Quia in ipsum, pariatur inventore excepturi soluta hic necessitatibus officia similique error debitis fuga. Labore aut sapiente nam esse ea eos enim! Provident temporibus facilis fugit autem deleniti. Debitis, quis. Commodi laboriosam quisquam officia provident consequuntur. Deserunt at reprehenderit aperiam quam qui ducimus, ratione dolores modi aut fuga distinctio tenetur illo minus quibusdam molestias. Quaerat, dicta provident enim velit odit eaque minus. Quis quisquam ullam sed, veniam, numquam nam iste necessitatibus corrupti dolores, porro magni minima tenetur iusto quae! Delectus commodi sint aliquam facere blanditiis eligendi quisquam porro repellendus dolorum officiis, provident perspiciatis ad sunt cupiditate error pariatur quibusdam, eaque a unde, alias dicta! At exercitationem veritatis qui voluptatem consequuntur, dicta maxime sunt doloremque dolor! Culpa est doloribus earum tempora nobis repellendus amet veniam!
            <!-- Add your content here -->
        </div>
        <div class="tabs-main-content">
            <div class="text-content text-background prose font-thin">Tailwind CSS on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
            Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!</div>
            <div class="icon-content"><img src="<?php echo get_template_directory_uri(); ?>/images/initial-icon.png" /></div>
        </div>

        <ul class="icon-list">
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon1.png" data-text="PHP on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon2.png" data-text="React on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon3.png" data-text="Wordpress on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon4.png" data-text="Laravel on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon5.png" data-text="Three.js on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon6.png" data-text="Adobe on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon7.png" data-text="Smaily on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon8.png" data-text="Canva on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon9.png" data-text="Meta ehk Facebook on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon10.png" data-text="Figma on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            <li><img src="<?php echo get_template_directory_uri(); ?>/images/icon11.png" data-text="Elementor on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid.
                Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriptrosessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!" /></li>
            
        </ul>

            <script>
            document.addEventListener('DOMContentLoaded', function () {
                const icons = document.querySelectorAll('.icon-list li img');
                const textContent = document.querySelector('.text-content');
                const iconContent = document.querySelector('.icon-content img');

                icons.forEach(icon => {
                    icon.addEventListener('click', function () {
                        // Change the text content
                        textContent.innerHTML = this.getAttribute('data-text');

                        // Change the icon image
                        iconContent.src = this.src;
                    });
                });
            });
            </script>
                </div>
</section>

<?php get_footer(); ?>