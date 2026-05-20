<?php
/**
 * Template part for displaying single Teenused
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<article class="mx-10 md:mx-14 lg:mx-38 xl:mx-56 2xl:mx-76" id="post-<?php the_ID(); ?>" <?php post_class( 'flex flex-col justify-center items-center'); ?>>
            

            <?php the_title( '<h1 class="text-center pt-20 text-xl text-secondary font-bold pb-4 md:text-2xl lg:text-5xl dark:text-secondary">', '</h1>' ); ?>
            
            <?php
                $teenusenimi = get_field('teenuse_nimi'); // ACF field for position
                $teenusekirjeldus = get_field('teenuse_kirjeldus'); // ACF field for email
                $teenushind = get_field('teenuse_hind'); // ACF field for image
                $punktid = get_field('kodulehe_tegemise_punktid'); // ACF field for data

            ?>

            <div class="flex flex-col content-start justify-start md:flex-row items-start mb-36 mt-12">    
                <?php if (has_post_thumbnail()) : ?>
                    <div class="md:w-1/2 relative mb-4 md:mb-0 h-[300px] w-[300px] group">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/Vector.svg'); ?>" class="absolute inset-0 w-[350px] h-[350px] z-10 transform group-hover:rotate-[20deg] transition-transform duration-300">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/Vector-2.svg'); ?>" class="absolute ml-16 w-[350px] h-[350px] z-20 transform group-hover:rotate-[20deg] transition-transform duration-300">
                        <?php the_post_thumbnail('full', ['class' => 'absolute inset-0 mt-16 ml-20 w-[250px] h-[250px] rounded-3xl z-30']); ?>
                    </div>
                <?php endif; ?>

                <div class="md:w-1/2 p-4 pt-12">
                <p class="text-must text-lg font-light text-justify mb-8 dark:text-background"><span class="text-secondary font-bold text-xl"><?php echo esc_html($teenusenimi);?></span> <?php echo esc_html($teenusekirjeldus); ?></p>
                    <?php
                    if ($punktid) {
                        echo '<div class="kodulehe-punktid">';
                        echo $punktid; // Output the content, which includes HTML
                        echo '</div>';
                    }
                    ?>

                <p class="text-secondary font-bold text-2xl py-6"><?php echo esc_html($teenushind); ?></p>
                    
                </div>

            </div>

        <?php            
		wp_link_pages(
			array(
				'before' => '<div>' . __( 'Pages:', 'nimini-custom' ),
				'after'  => '</div>',
			)
		);
		?>
	</div><!-- .entry-content -->
	

</article><!-- #post-${ID} -->

<section class="mx-10 lg:mx-16">
    <h1 class="font-bold text-secondary text-xl text-center md:text-2xl lg:text-5xl pb-12"><?php esc_html_e( 'Meie tehtud tööd', 'nimini-custom' ); ?></h1>
    <div>
    <?php 
// Fetch the current service post ID (teenused post type)
$post_id = get_the_ID(); 

// Get the current service post (teenused) slug to match with project categories
$service_slug = get_post_field('post_name', $post_id); // Slug of the current service post

// Get the teenuse_projekt custom field (Post Object type)
$projects = get_field('teenuse_projekt', $post_id);

if ($projects):
    echo '<div class="projects-wrapper">';

    foreach ($projects as $project):
        // Get the project ID
        $project_id = nimini_custom_translate_post_id( $project->ID );

        // Get the categories of the project
        $project_categories = get_the_terms($project_id, 'category'); // Assuming the taxonomy is 'category'

        if ($project_categories && !is_wp_error($project_categories)):
            // Check if any project category's slug matches the service slug
            $category_match = false;
            foreach ($project_categories as $project_category) {
                if ($project_category->slug === $service_slug) {
                    $category_match = true;
                    break; // Exit loop if a match is found
                }
            }

            // Get the project description ACF field for the current project
            $projektikirjeldus = get_field('projekti_kirjeldus', $project_id); // ACF field for project description

            // If there's a category match, display the project
            if ($category_match):
                echo '<div class="project-block mb-8 p-4 gap-8 rounded-lg flex">';

                // Left Column: Project Title, Description, and Categories
                echo '<div class="project-details w-full lg:w-1/2 mb-4 lg:mb-0">';

                // Display project title
                echo '<h2 class="font-medium text-2xl text-black mb-4">' . get_the_title($project_id) . '</h2>';

                // Display project description (if available)
                if ($projektikirjeldus) {
                    echo '<div class="project-description text-gray-700 mb-4">';
                    echo $projektikirjeldus; // Display the ACF project description field
                    echo '</div>';
                } else {
                    echo '<div class="project-description text-gray-700 mb-4">';
                    echo '<p>' . esc_html__( 'No description available.', 'nimini-custom' ) . '</p>';
                    echo '</div>';
                }

                // Display categories of the project
                echo '<div class="project-categories mb-4"><strong>' . esc_html__( 'Meie tegime:', 'nimini-custom' ) . '</strong>';
                echo '<ul class="list-disc pl-5">';
                foreach ($project_categories as $category) {
                    echo '<li>' . esc_html($category->name) . '</li>';
                }
                echo '</ul></div>';

                echo '</div>'; // Close the left column div

                // Right Column: Featured Image
                echo '<div class="project-image w-full lg:w-1/2 text-center">';
                if (has_post_thumbnail($project_id)) {
                    echo get_the_post_thumbnail($project_id, 'large', array('class' => 'rounded-lg'));
                } else {
                    echo '<p>' . esc_html__( 'No image available.', 'nimini-custom' ) . '</p>';
                }
                echo '</div>'; // Close the right column div

                // Close the project block div
                echo '</div>';
            endif;

        endif;

    endforeach;

    echo '</div>';
else:
    echo '<p>' . esc_html__( 'No projects associated with this service yet.', 'nimini-custom' ) . '</p>';
endif;
?>
    </div>
</section>



<?php get_template_part( 'template-parts/sections/services-stack' ); ?>
