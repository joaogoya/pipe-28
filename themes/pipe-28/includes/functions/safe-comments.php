
<?php 
// Bloqueia comentarios no site

// Esta função desativa comentários, trackbacks e pings em todos os post types, remove o item de comentários do menu lateral e da barra de administração, fecha comentários e pings no front-end, oculta comentários já existentes e bloqueia a criação de comentários via REST API. Além disso, bloqueia o acesso direto ao arquivo wp-comments-post.php e desativa os feeds RSS de comentários.

// Para o safe-config nao ficar muito grande, coloquei as funções de comentarios em um arquivo separado (safe-comments.php) e chamei ele no functions.php


// Desativa comentários e trackbacks em todos os post types
add_action('admin_init', function () {
    global $pagenow;
    if ($pagenow === 'edit-comments.php') {
        wp_safe_redirect(admin_url());
        exit;
    }

    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});

// Fecha comentários e pings no front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Oculta comentários já existentes
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove o item Comentários do menu lateral e da Admin Bar
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});

// Bloqueia criação de comentários via REST API
add_filter('rest_endpoints', function ($endpoints) {
    if (isset($endpoints['/wp/v2/comments'])) {
        unset($endpoints['/wp/v2/comments']);
    }
    if (isset($endpoints['/wp/v2/comments/(?P<id>[\d]+)'])) {
        unset($endpoints['/wp/v2/comments/(?P<id>[\d]+)']);
    }
    return $endpoints;
});


// Barra acesso direto ao wp-comments-post.php (substitui o .htaccess)
add_action('init', function () {
    if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'wp-comments-post.php') !== false) {
        wp_die('Comentários desativados.', 'Acesso Negado', array('response' => 403));
    }
});

// Desativa os feeds RSS de comentários
add_action('do_feed_rss2_comments', 'wp_die_comments_feed', 1);
add_action('do_feed_atom_comments', 'wp_die_comments_feed', 1);
function wp_die_comments_feed() {
    wp_die('Feeds de comentários desativados.', 'Acesso Negado', array('response' => 403));
}
