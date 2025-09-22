

<!-- Theme Name: My Vanilla One-File Theme
Theme URI: https://github.com/yourusername/my-vanilla-onefile-theme
Author: Your Name
Version: 1.0
Description: Minimal WordPress theme where most code lives in index.php (inline CSS/JS).
Text Domain: my-vanilla-onefile-theme
 -->



<?php

function onefile_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'onefile' ),
    ) );
}
add_action( 'after_setup_theme', 'onefile_theme_setup' );

/* -------------------------
   Serve a tiny inline stylesheet and a small script in head
   ------------------------- */
function onefile_inline_head() {
    ?>
    <!-- Inline styles (keeps theme single-file) -->
    <style>
      :root{--accent:#0b79d0;--muted:#666}
      *{box-sizing:border-box}
      body{font-family:system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;padding:0;margin:0;color:#222;line-height:1.5;background:#fafafa}
      header.site-header{background:#fff;border-bottom:1px solid #eee;padding:18px 20px;display:flex;align-items:center;justify-content:space-between}
      .site-title a{color:var(--accent);text-decoration:none;font-weight:700;font-size:1.1rem}
      nav.primary-nav ul{list-style:none;margin:0;padding:0;display:flex;gap:12px}
      nav.primary-nav a{color:var(--muted);text-decoration:none;font-weight:600;font-size:.95rem}
      main.container{max-width:920px;margin:28px auto;padding:0 20px}
      article.post{background:#fff;padding:18px;border:1px solid #eee;border-radius:8px;margin-bottom:16px}
      article.post h2{margin:0 0 8px;font-size:1.2rem}
      .post-meta{font-size:.85rem;color:var(--muted);margin-bottom:12px}
      .no-posts{color:var(--muted);padding:12px;background:#fff;border:1px solid #eee;border-radius:8px}
      footer.site-footer{background:#fff;border-top:1px solid #eee;padding:14px 20px;text-align:center;color:var(--muted);font-size:.9rem;margin-top:30px}
      .menu-toggle{display:none}
      @media (max-width:720px){
        nav.primary-nav{position:absolute;left:0;right:0;top:64px;background:#fff;padding:12px;border-bottom:1px solid #eee;display:none;flex-direction:column}
        .menu-toggle{display:inline-block;background:transparent;border:1px solid #eee;padding:8px;border-radius:6px}
        nav.primary-nav.active{display:flex}
      }
    </style>

    <!-- Small inline script for menu toggle -->
    <script>
      document.addEventListener('DOMContentLoaded', function(){
        var btn = document.getElementById('menu-toggle');
        if(btn){
          btn.addEventListener('click', function(){
            var nav = document.getElementById('primary-nav');
            nav.classList.toggle('active');
          });
        }
      });
    </script>
    <?php
}
add_action( 'wp_head', 'onefile_inline_head' );

/* -------------------------
   Helper: Simple fallback menu HTML when no WP menu assigned
   ------------------------- */
function onefile_fallback_menu() {
    echo '<nav class="primary-nav" id="primary-nav"><ul>';
    echo '<li><a href="' . esc_url( home_url('/') ) . '">Home</a></li>';
    if ( is_user_logged_in() ) {
        echo '<li><a href="' . esc_url( admin_url() ) . '">Dashboard</a></li>';
    }
    echo '</ul></nav>';
}

/* -------------------------
   Output the header (HTML)
   ------------------------- */
function onefile_get_header_part() {
    ?>
    <!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
      <meta charset="<?php bloginfo('charset'); ?>">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
      <header class="site-header">
        <div class="site-title"><a href="<?php echo esc_url( home_url('/') ); ?>"><?php bloginfo('name'); ?></a></div>

        <div>
          <button id="menu-toggle" class="menu-toggle" aria-expanded="false">Menu</button>

          <?php
          if ( has_nav_menu('primary') ) {
              wp_nav_menu( array(
                  'theme_location' => 'primary',
                  'container' => 'nav',
                  'container_class' => 'primary-nav',
                  'container_id' => 'primary-nav',
                  'items_wrap' => '<ul id="%1$s">%3$s</ul>',
              ) );
          } else {
              onefile_fallback_menu();
          }
          ?>
        </div>
      </header>
    <?php
}

/* -------------------------
   Output the footer (HTML)
   ------------------------- */
function onefile_get_footer_part() {
    ?>
      <footer class="site-footer">
        <div>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> — Built with ♥</div>
      </footer>
      <?php wp_footer(); ?>
    </body>
    </html>
    <?php
}

/* -------------------------
   Main template output (index)
   ------------------------- */
onefile_get_header_part();
?>

<main class="container">
  <?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('post'); ?>>
        <?php if ( has_post_thumbnail() ) : ?>
          <div class="post-thumb"><?php the_post_thumbnail('medium'); ?></div>
        <?php endif; ?>

        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="post-meta">
          <span><?php echo get_the_date(); ?></span>
          <?php if ( get_the_author_meta('display_name') ) : ?>
            <span> • by <?php the_author(); ?></span>
          <?php endif; ?>
        </div>

        <div class="post-content"><?php the_excerpt(); ?></div>

        <p><a href="<?php the_permalink(); ?>">Read more →</a></p>
      </article>
    <?php endwhile; ?>

    <div class="pagination">
      <?php
        echo paginate_links( array(
          'prev_text' => '« Prev',
          'next_text' => 'Next »'
        ) );
      ?>
    </div>

  <?php else : ?>
    <div class="no-posts">No posts found. Create a post in the WP admin to see content here.</div>
  <?php endif; ?>
</main>

<?php
onefile_get_footer_part();
