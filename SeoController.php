<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Services\PublicRead;
use App\Services\PublicData;

final class SeoController
{
    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $urls = [
            '/', '/about', '/ceo', '/aarnik-technology-ceo', '/service-list', '/services', '/internship-list', '/internship',
            '/apply-for-internship', '/internship-in-ahmedabad', '/training', '/training-in-ahmedabad',
            '/products-list', '/portfolio-list', '/blogs', '/infrastructure', '/engagement-model',
            '/our-clients', '/tool-technologies', '/testimonials', '/team',
            '/life-at-aarnik-technology', '/our-apps', '/hiring', '/apply-for-job', '/contact',
            '/faq', '/workshops', '/privacy-policy', '/terms-and-conditions',
        ];
        foreach (PublicData::services(true) as $s) {
            $urls[] = '/services/' . $s['slug'];
        }
        foreach (PublicData::internships() as $i) {
            $urls[] = '/internship/' . $i['slug'];
        }
        if (PublicRead::isAvailable()) {
            foreach (PublicRead::fetchAll('SELECT slug FROM products WHERE status = "active"') as $p) {
                $urls[] = '/products/' . $p['slug'];
            }
            foreach (PublicRead::fetchAll('SELECT slug FROM portfolio_projects WHERE status = "active"') as $p) {
                $urls[] = '/portfolio/' . $p['slug'];
            }
            foreach (PublicRead::fetchAll('SELECT slug FROM blogs WHERE status = "published"') as $b) {
                $urls[] = '/blogs/' . $b['slug'];
            }
            foreach (PublicRead::fetchAll('SELECT slug FROM jobs WHERE status = "active"') as $j) {
                $urls[] = '/careers/' . $j['slug'];
            }
        }

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (array_unique($urls) as $path) {
            echo '  <url><loc>' . htmlspecialchars(url($path), ENT_XML1, 'UTF-8') . '</loc><changefreq>weekly</changefreq></url>' . "\n";
        }
        echo '</urlset>';
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        echo "User-agent: *\n";
        echo "Disallow: /admin\n";
        echo "Disallow: /install\n";
        echo "Disallow: /storage\n";
        echo "Sitemap: " . url('sitemap.xml') . "\n";
    }
}
