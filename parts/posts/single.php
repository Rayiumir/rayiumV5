<!-- Section Blog -->
<section class="mt-5">
    <h1 class="fs-2 font-bold mb-3">وبلاگ</h1>
    <div class="row">
        
        <div class="col-lg-8">
            <article class="card rounded-3 mb-2">
                <div class="card-body">
                    <figure>
                        <?php 
                            echo the_post_thumbnail('large', [
                                'class' => 'img-100 rounded-3 ', 
                                'loading' => 'lazy', 
                                'alt' => esc_attr(get_the_title()),
                                'decoding' => 'async',
                                'sizes' => '(max-width: 991px) 100vw, 66vw'
                            ]) 
                        ?>
                    </figure>
                    <div class="mt-2">
                        <a href="https://www.google.com/preferences/source?q=rayium.ir" class="btn btn-light btn-sm rounded-5 float-left"><i class="fa-brands fa-google google-icon"></i> راییوم رو به منابع منتخبت در گوگل اضافه کن</a>
                    </div>
                    <div class="duration">
                        <i class="fa-duotone fa-clock"></i> <?php echo estimate_study_duration();?>
                    </div>
                    <h2 class="font-bold mt-3 mb-3"><?php the_title();?></h2>
                    
                    <?php the_content(); ?>

                    <div class="text-center mt-4 mb-4">
                        <?php
                            $wordpress = get_post_meta($post->ID, 'wordpress', true);
                            $github = get_post_meta($post->ID, 'github', true);
                            $download = get_post_meta($post->ID, 'download', true);
                            $eyes = get_post_meta($post->ID, 'eyes', true);
                            $links = get_post_meta($post->ID, 'links', true);
                        ?>

                        <?php if(!empty($wordpress)){ ?>
                            <a href="<?php echo $wordpress; ?>" class="btn btn-outline-info rounded-5"><i class="fa-brands fa-wordpress"></i> مخزن وردپرس </a>
                        <?php
                            } 
                        ?>

                        <?php if(!empty($github)){ ?>
                            <a href="<?php echo $github; ?>" class="btn btn-outline-dark rounded-5"><i class="fa-brands fa-github"></i> گیت هاب </a>
                        <?php
                            } 
                        ?>

                        <?php if(!empty($download)){ ?>
                            <a href="<?php echo $download; ?>" class="btn btn-outline-primary rounded-5"><i class="fa-duotone fa-download"></i> دانلود فایل </a>
                        <?php
                            } 
                        ?>

                        <?php if(!empty($eyes)){ ?>
                            <a href="<?php echo $eyes; ?>" class="btn btn-outline-success rounded-5"><i class="fa-duotone fa-eye"></i> پیش نمایش </a>
                        <?php
                            } 
                        ?>
                    </div>
                    <?php if(!empty($links)){ ?>
                        <a href="<?php echo $links; ?>">
                            <span class="badge bg-secondary text-white mb-2"><i class="fa-duotone fa-link"></i> پیوند منابع</span>
                        </a>
                    <?php
                        } 
                    ?>
                    <div class="mt-3">
						<div class="row">
							<div class="col-md-7">
								<i class="fa-duotone fa-solid fa-list-tree"></i> <?php the_category(',') ?>
								<i class="fa-duotone fa-solid fa-calendar"></i> <?php the_time('M/d/Y') ?>
								<i class="fa-duotone fa-eye"></i> 
								<?php
									if(function_exists('get_post_view_count')){
										echo get_post_view_count(get_the_ID());
									}
								?>
								<i class="fa-duotone fa-comment"></i> <?php echo comments_number(); ?>
							</div>
							<div class="col-md-3 text-center">
								<span class="ms-3">
                                <a target="_blank" href="tg://msg_url?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>" title="تلگرام" class="share-link text-decoration-none ms-2"><i class="fa-brands fa-telegram "></i></a>
                                <a target="_blank" href="https://x.com/intent/tweet?text=<?php the_title(); ?>&url=<?php the_permalink(); ?>" title="ایکس (توییتر سابق)" class="share-link text-decoration-none ms-2"><i class="fa-brands fa-square-x-twitter"></i></a>
                                <a target="_blank" href="whatsapp://send?text=<?php the_permalink(); ?>" title="واتس آپ" class="share-link text-decoration-none ms-2"><i class="fa-brands fa-whatsapp "></i></a>
                                <a target="_blank" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php the_permalink(); ?>" title="لینکدین" class="share-link text-decoration-none ms-2"><i class="fa-brands fa-linkedin "></i></a>

                                <?php $short_link = wp_get_shortlink(); ?>
                                <button type="button"
                                        class="btn btn-light btn-sm rounded-5 copy-url-btn"
                                        data-link="<?php echo esc_attr($short_link); ?>">

                                    <i class="fa-duotone fa-link"></i>
                                    <span class="copied-text" style="display:none;">لینک کپی شد!</span>
                                </button>

                            </span>
							</div>
							<div class="col-md-2 text-center">
								<span class="likeSingle">
								<?php echo getPostLikeLink( get_the_ID() ); ?>
							</span>
							</div>
						</div>
                    </div>
                </div>
            </article>
            <section class="card rounded-3 mb-2">
                <div class="card-body">
                    <i class="fa-duotone fa-tags"></i> <?php the_tags('برچسب ها : ', ', ', ''); ?>
                </div>
            </section>
            <section class="card rounded-4 border-0 mb-3">
                <div class="card-body">
                    <div class="fs-2 mb-3 font-bold">
                        <i class="fa-duotone fa-list-radio"></i> <span class="font-bold">نوشته های مرتبط</span>
                    </div>
                    <ul class="lists">
                        <?php
                            $custom_terms = wp_get_post_terms($post->ID, 'category');

                            if( $custom_terms ){
                                $tax_query = array();
                                foreach( $custom_terms as $custom_term ) {

                                    $tax_query[] = array(
                                        'taxonomy' => 'category',
                                        'field' => 'slug',
                                        'terms' => $custom_term->slug,
                                    );

                                }
                                $args = array(
                                    'post_type' => 'post',
                                    'posts_per_page' => 10,
                                    'tax_query' => $tax_query
                                );
                                $loop = new WP_Query($args);
                                if( $loop->have_posts() ) {
                                    while( $loop->have_posts() ) : $loop->the_post(); 
                        ?>
                        <li class="mb-2">
                            <a href="<?php the_permalink() ?>" class="text-decoration-none" title="<?php the_title() ?>">
                                <?php the_title() ?> 
                                <span class="float-left">
                                    <i class="fa-duotone fa-eye"></i> 
                                    <?php
                                        if ( function_exists( 'get_post_view_count' ) ) {
                                            echo get_post_view_count( get_the_ID() );
                                        }
                                    ?>
                                </span>
                            </a>
                        </li>
                        <hr class="mb-2">
                        <?php
                        endwhile;
                                }
                                wp_reset_query();
                            }
                        ?>
                    </ul>
                </div>
            </section>
            <section class="card rounded-4 border-0 mb-3">
                <div class="card-body">
                    <div class="fs-2 mb-3 font-bold">
                        <i class="fa-duotone fa-comments"></i> <span class="font-bold"> نظرات </span>
                    </div>
                    <?php comments_template();?>
                </div>
            </section>
        </div>
        <aside class="col-lg-4">
            <?php if ( ot_get_option('c10') != "off" ) {  ?>
            <div class="card rounded-4 border-0 mb-3">
                <div class="card-body">
                    <div class="text-center">
                        <figure class="avatar">
                            <?php echo get_avatar( get_the_author_meta('user_email'), '80', '' ); ?>
                        </figure>
                        <?php 
                            $url = get_author_posts_url(get_the_author_meta('ID'));
                            $author = the_author();
                            echo '<h1 class="fs-2 font-bold mb-3"><a href="'. $url . '">'. $author .'</a></h1>'; 
                        ?>
                    </div>
                    <?php the_author_meta('description'); ?>
                </div>
            </div>
            <?php } ?>
            <?php get_sidebar();?>
        </aside>
    </div>
</section>