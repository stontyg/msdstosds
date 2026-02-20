<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => '/', 'priority' => '1.0'],
        ['loc' => '/features', 'priority' => '0.8'],
        ['loc' => '/pricing', 'priority' => '0.8'],
        ['loc' => '/blog', 'priority' => '0.7'],
        ['loc' => '/msds-vs-sds', 'priority' => '0.9'],
        ['loc' => '/ghs-compliance', 'priority' => '0.9'],
        ['loc' => '/register', 'priority' => '0.6'],
        ['loc' => '/about', 'priority' => '0.4'],
        ['loc' => '/contact', 'priority' => '0.4'],
    ];

    $posts = Post::published()->get();
    foreach ($posts as $post) {
        $urls[] = ['loc' => '/blog/' . $post->slug, 'priority' => '0.6', 'lastmod' => $post->updated_at->toW3cString()];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $url) {
        $xml .= '<url>';
        $xml .= '<loc>https://msdstosds.com' . $url['loc'] . '</loc>';
        $xml .= '<priority>' . $url['priority'] . '</priority>';
        if (isset($url['lastmod'])) $xml .= '<lastmod>' . $url['lastmod'] . '</lastmod>';
        $xml .= '</url>';
    }
    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
});
