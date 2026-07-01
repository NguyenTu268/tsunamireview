<?php 
/**
 * Social Link
 * @package WordPress
 * @subpackage Puva
*/ 

if ( ! function_exists( 'puva_social_link' ) ) :
    function puva_social_link(){ 
        global $puva_opt;

        if( isset( $puva_opt['puva_social_target'] ) ) {
            $target = $puva_opt['puva_social_target'];
        } else {
            $target = '_blank';
        } ?>
            <?php if (isset( $puva_opt['twitter_url'] ) && $puva_opt['twitter_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr( $target ); ?>" href="<?php  echo esc_url( $puva_opt['twitter_url'] );?>" class="twitter" > <i class="bx bxl-twitter"></i></a>
                </li>
            <?php  } ?>


            <?php if (isset( $puva_opt['facebook_url'] ) && $puva_opt['facebook_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr($target); ?>" href="<?php  echo esc_url( $puva_opt['facebook_url'] ); ?>" class="facebook"> <i class="bx bxl-facebook"></i></a>
                </li>
            <?php  } ?>

            <?php if (isset( $puva_opt['instagram_url'] ) && $puva_opt['instagram_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr( $target ); ?>" href="<?php  echo esc_url( $puva_opt['instagram_url'] ); ?>" class="instagram"> <i class="bx bxl-instagram"></i></a>
                </li>
            <?php  } ?>

            <?php 
            if (isset($puva_opt['linkedin_url'] ) && $puva_opt['linkedin_url'] ) { ?>
            <li>
                <a target="<?php echo esc_attr( $target ); ?>" href="<?php  echo esc_url( $puva_opt['linkedin_url'] );?>" > <i class="bx bxl-linkedin"></i></a>
            </li>
            <?php  } ?>

            <?php 
            if (isset( $puva_opt['pinterest_url'] ) && $puva_opt['pinterest_url'] ) { ?>
            <li>
                <a target="<?php echo esc_attr( $target ); ?>" href="<?php echo esc_url( $puva_opt['pinterest_url'] );?>" > <i class="bx bxl-pinterest-alt"></i></a>
            </li>
            <?php  } ?>

            <?php if (isset( $puva_opt['dribbble_url'] ) && $puva_opt['dribbble_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr( $target ); ?>" href="<?php echo esc_url( $puva_opt['dribbble_url'] );?>" > <i class="bx bxl-dribbble"></i></a>
                </li>
            <?php } ?>

            <?php if (isset( $puva_opt['tumblr_url'] ) && $puva_opt['tumblr_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr( $target ); ?>" href="<?php  echo esc_url( $puva_opt['tumblr_url'] );?>" > <i class="bx bxl-tumblr"></i></a>
                </li>
            <?php } ?>

            <?php 
            if (isset($puva_opt['youtube_url'] ) && $puva_opt['youtube_url'] ) { ?>
            <li>
                <a target="<?php echo esc_attr($target); ?>" href="<?php  echo esc_url($puva_opt['youtube_url']);?>" > <i class="bx bxl-youtube"></i></a>
            </li>
            <?php  } ?>

            <?php if (isset($puva_opt['flickr_url'] ) && $puva_opt['flickr_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr($target); ?>" href="<?php  echo esc_url($puva_opt['flickr_url']);?>" > <i class="bx bxl-flickr"></i></a>
                </li>
            <?php } ?>

            <?php if (isset($puva_opt['behance_url'] ) && $puva_opt['behance_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr($target); ?>" href="<?php  echo esc_url($puva_opt['behance_url']);?>" > <i class="bx bxl-behance"></i></a>
                </li>
            <?php } ?>

            <?php if (isset($puva_opt['github_url'] ) &&  $puva_opt['github_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr($target); ?>" href="<?php  echo esc_url($puva_opt['github_url']);?>" > <i class="bx bxl-github"></i></a>
                </li>
            <?php } ?>

            <?php if (isset($puva_opt['skype_url'] ) && $puva_opt['skype_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr($target); ?>" href="<?php  echo esc_url($puva_opt['skype_url']);?>" > <i class="bx bxl-skype"></i></a>
                </li>
            <?php } ?>

            <?php if (isset($puva_opt['rss_url'] ) && $puva_opt['rss_url'] ) { ?>
                <li>
                    <a target="<?php echo esc_attr($target); ?>" href="<?php  echo esc_url($puva_opt['rss_url']);?>" > <i class="bx bx-rss"></i></a>
                </li>
            <?php } ?>
    <?php
    }
endif; ?>