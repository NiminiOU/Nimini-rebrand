<?php
/*
Template Name: Meist template page
*/

defined( 'ABSPATH' ) || exit;
get_header();

$tootaja_query = new WP_Query( array(
    'post_type'      => 'tootaja',
    'posts_per_page' => 6,
) );

$tootaja_index = 0;

$render_tootaja_card = function () {
    $position    = get_field_object( 'ametinimetus' );
    $email       = get_field_object( 'meiliaadress' );
    $image       = get_field_object( 'pilt' );
    $description = get_field_object( 'kirjeldus' );
    ?>
    <div>
        <div class="relative md:w-[550px] h-[600px] rounded-3xl overflow-hidden pildikene-n">
            <?php if ( $image && ! empty( $image['value'] ) ) : ?>
                <img src="<?php echo esc_url( $image['value'] ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover rounded-3xl">
            <?php endif; ?>
            <?php if ( $description && ! empty( $description['value'] ) ) : ?>
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300">
                    <span class="text-white text-sm px-8 rounded-3xl md:text-md md:px-24"><?php echo wp_kses_post( $description['value'] ); ?></span>
                </div>
            <?php endif; ?>
        </div>
        <h3 class="pt-3 text-xl font-semibold text-must uppercase dark:text-background"><?php the_title(); ?></h3>
        <?php if ( $position && ! empty( $position['value'] ) ) : ?>
            <p class="text-secondary font-normal text-lg"><?php echo esc_html( $position['value'] ); ?></p>
        <?php endif; ?>
        <?php if ( $email && ! empty( $email['value'] ) ) : ?>
            <p class="text-must font-normal text-md hover:text-secondary dark:text-background"><a href="mailto:<?php echo esc_attr( $email['value'] ); ?>"><?php echo esc_html( $email['value'] ); ?></a></p>
        <?php endif; ?>
    </div>
    <?php
};
?>

<section class="mx-auto max-w-[1800px] px-6 py-16 sm:px-10 lg:px-16 xl:px-24">
    <h1 class="text-secondary text-4xl font-bold pt-10 pb-24 text-center md:text-5xl"><?php esc_html_e( 'Meie lugu', 'nimini-custom' ); ?></h1>
    <div class="grid lg:grid-cols-2 gap-16 justify-items-center">
        <div class="md:w-[550px]">
            <p class="text-justify text-must dark:text-background">
                <?php echo esc_html__( 'Ettevõtlus on nagu eksperiment, mis pakub rõõmu siis, kui too toimib. Ühtlasi on toimiv eksperiment ka tõestus meisterlikkuse olemasolust. Iga katse ja teostus sünnivad ideedest, mille äratavad ellu julgus ja teadmised. Sellest tulenevalt oleme keskendunud just kliendi vajadustele ning eripäradele ja seeläbi turu muutmisele. Nimini sündis 2013. aastal julgest pealehakkamisest, nutikast ideest ja loovusest. Pereettevõttena on meie rõhk olnud loomisest saati intensiivsel suhtlusel ja klientide vajadusi arvestaval turundus-, äri- ja juhtimisalaste konsultatsioonide pakkumisel. Tänu üha enam digitaalsemale maailmale oleme paaril viimasel aastal oma teenuseportfelli täiendanud internetiturunduse, kodulehtede ning e-poodide valmistamisega. Lisaks pakume ka e-poe või kodulehe haldust. Me töötame väikeses tiimis, mis võimaldab kohest tagasisidet, uuenduslikke ideid, impulsse erinevatest valdkondadest ning kvaliteetseid tulemusi. Meie silma paneb särama võimalus inimesi aidata. Me jagame sinuga meeleldi enda teadmisi ja oskusi ning aitame sul luua sinu unistuste e-poe või kodulehe!', 'nimini-custom' ); ?>
            </p>
        </div>

        <?php if ( $tootaja_query->have_posts() ) : ?>
            <?php
            // First team member fills the placeholder spot.
            $tootaja_query->the_post();
            $render_tootaja_card();
            $tootaja_index++;

            // Remaining team members continue in the grid.
            while ( $tootaja_query->have_posts() ) :
                $tootaja_query->the_post();
                $render_tootaja_card();
                $tootaja_index++;
            endwhile;

            wp_reset_postdata();
            ?>
        <?php else : ?>
            <div class="md:w-[550px]">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/vaike-pilt.png' ); ?>" alt="">
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
