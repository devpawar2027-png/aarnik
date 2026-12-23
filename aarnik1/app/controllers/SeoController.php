<?php
declare(strict_types=1);

namespace App\Controllers;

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
        foreach (PublicData::trainingPrograms() as $t) {
            $urls[] = '/training/' . $t['slug'];
        }
        foreach (PublicData::products() as $p) {
            $urls[] = '/products/' . $p['slug'];
        }
        foreach (PublicData::portfolio() as $p) {
            $urls[] = '/portfolio/' . $p['slug'];
        }
        foreach (PublicData::blogs() as $b) {
            $urls[] = '/blogs/' . $b['slug'];
        }
        foreach (PublicData::jobs() as $j) {
            $urls[] = '/careers/' . $j['slug'];
        }
        foreach (PublicData::hireRoles() as $h) {
            $urls[] = '/hire/' . $h['slug'];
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
