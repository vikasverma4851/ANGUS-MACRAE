<?php

// Read only by WordPress - Do Not Edit/Remove!


// Load dev source from config.php

$source = include __DIR__ . '/functions/config/config.env.php';


// Route templates dynamically

add_filter('template_include', function ($template) use ($source) {

    if (is_page() && !is_front_page()) {
        $custom = __DIR__ . "/{$source}/page.php";
    } elseif (is_single()) {
        $custom = __DIR__ . "/{$source}/single.php";
    } elseif (is_archive()) {
        $custom = __DIR__ . "/{$source}/archive.php";
    } elseif (is_404()) {
        $custom = __DIR__ . "/{$source}/404.php";
    } else {
        $basename = basename($template);
        $custom = __DIR__ . "/{$source}/{$basename}";
    }

    return file_exists($custom) ? $custom : $template;

});


// Load actual functions.php

require_once __DIR__ . '/functions/functions.php';
