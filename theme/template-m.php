<?php
/*
Template Name: Meist template page
*/

defined( 'ABSPATH' ) || exit;
get_header(); ?>

<section class="mx-16 md:mx-32 py-16">
    <h1 class="text-secondary font-serif text-2xl font-bold pt-10 pb-24 text-center md:text-5xl">Meie lugu</h1>
    <div class="grid lg:grid-cols-2 gap-16 justify-items-center">
        <div class="md:w-[550px]">
            <p class="text-justify text-must dark:text-background">
                Ettevõtlus on nagu eksperiment, mis pakub rõõmu siis, kui too toimib. Ühtlasi on toimiv eksperiment ka tõestus meisterlikkuse olemasolust. Iga katse ja teostus sünnivad ideedest, mille äratavad ellu julgus ja teadmised. Sellest tulenevalt oleme keskendunud just kliendi vajadustele ning eripäradele ja seeläbi turu muutmisele.
                Nimini sündis 2013. aastal julgest pealehakkamisest, nutikast ideest ja loovusest. Pereettevõttena on meie rõhk olnud loomisest saati intensiivsel suhtlusel ja klientide vajadusi arvestaval turundus-, äri- ja juhtimisalaste konsultatsioonide pakkumisel.
                Tänu üha enam digitaalsemale maailmale oleme paaril viimasel aastal oma teenuseportfelli täiendanud internetiturunduse, kodulehtede ning e-poodide valmistamisega. Lisaks pakume ka e-poe või kodulehe haldust.
                Me töötame väikeses tiimis, mis võimaldab kohest tagasisidet, uuenduslikke ideid, impulsse erinevatest valdkondadest ning kvaliteetseid tulemusi. Meie silma paneb särama võimalus inimesi aidata. Me jagame sinuga meeleldi enda teadmisi ja oskusi ning aitame sul luua sinu unistuste e-poe või kodulehe!
            </p>
        </div>
        <div class="md:w-[550px]">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/images/vaike-pilt.png' ); ?>" alt="">
        </div>
        
        <?php 
        // Custom query for 'tootaja' post type
        $args = array(
            'post_type' => 'tootaja',
            'posts_per_page' => 6
        );
        $tootaja_query = new WP_Query($args);

        if ($tootaja_query->have_posts()) :
            while ($tootaja_query->have_posts()) : $tootaja_query->the_post();
                
        ?>
        
        <div>
            <?php
            $position = get_field_object('ametinimetus'); // ACF field for position
            $email = get_field_object('meiliaadress'); // ACF field for email
            $image = get_field_object('pilt'); // ACF field for image
            $description = get_field_object('kirjeldus'); // ACF field for description  
            ?>
            <div class="relative md:w-[550px] h-[600px] rounded-3xl overflow-hidden pildikene-n">
                <?php if ($image) : ?>
                    <img src="<?php echo esc_url($image['value']); ?>" alt="<?php the_title(); ?>" class="w-full h-full object-cover rounded-3xl">
                <?php endif; ?>
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300">
                    <span class="text-white text-sm px-8 rounded-3xl md:text-md md:px-24"><?php echo $description['value']; ?></span>
                </div>
            </div>
            <h3 class="pt-3 text-xl font-semibold text-must uppercase dark:text-background"><?php the_title(); ?></h3>
            <p class="text-secondary font-normal text-lg"><?php echo esc_html($position['value']); ?></p>
            <p class="text-must font-normal text-md hover:text-secondary dark:text-background"><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email['value']); ?></a></p>
        </div>
        
        <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p>No employees found.</p>';
        endif;
        ?>
    </div>
</section>

<?php get_footer(); ?>