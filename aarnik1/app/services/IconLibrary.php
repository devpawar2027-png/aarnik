<?php
declare(strict_types=1);

namespace App\Services;

final class IconLibrary
{
    public static function catalog(): array
    {
        return [
            'nodejs.svg' => ['label' => 'Node.js', 'category' => 'Web'],
            'angular.svg' => ['label' => 'AngularJS', 'category' => 'Web'],
            'react.svg' => ['label' => 'React.js', 'category' => 'Web'],
            'laravel.svg' => ['label' => 'Laravel', 'category' => 'Web'],
            'python.svg' => ['label' => 'Python', 'category' => 'Web'],
            'php.svg' => ['label' => 'PHP', 'category' => 'Web'],
            'django.svg' => ['label' => 'Django', 'category' => 'Web'],
            'custom-dev.svg' => ['label' => 'Custom Development', 'category' => 'Web'],
            'ai-ml.svg' => ['label' => 'AI & ML', 'category' => 'AI & Data'],
            'maintenance.svg' => ['label' => 'Website Maintenance', 'category' => 'Web'],
            'ecommerce.svg' => ['label' => 'E-Commerce', 'category' => 'Web'],
            'mern.svg' => ['label' => 'MERN Stack', 'category' => 'Web'],
            'cross-platform.svg' => ['label' => 'Cross Platform', 'category' => 'Mobile'],
            'flutter.svg' => ['label' => 'Flutter', 'category' => 'Mobile'],
            'android.svg' => ['label' => 'Android', 'category' => 'Mobile'],
            'ios.svg' => ['label' => 'iOS / Apple', 'category' => 'Mobile'],
            'seo.svg' => ['label' => 'SEO Services', 'category' => 'Marketing'],
            'social-media.svg' => ['label' => 'Social Media Marketing', 'category' => 'Marketing'],
            'digital-marketing.svg' => ['label' => 'Digital Marketing', 'category' => 'Marketing'],
            'mongodb.svg' => ['label' => 'MongoDB', 'category' => 'Database'],
            'mysql.svg' => ['label' => 'MySQL', 'category' => 'Database'],
            'data-science.svg' => ['label' => 'Data Science & Analytics', 'category' => 'AI & Data'],
            'cybersecurity.svg' => ['label' => 'Cybersecurity', 'category' => 'Security'],
            'fallback.svg' => ['label' => 'Default Tech Icon', 'category' => 'General'],
        ];
    }

    public static function defaultForSlug(string $slug): string
    {
        $map = [
            'node-js-development' => 'nodejs.svg',
            'angular-js-development' => 'angular.svg',
            'react-js-development' => 'react.svg',
            'laravel-development' => 'laravel.svg',
            'python-development' => 'python.svg',
            'custom-development' => 'custom-dev.svg',
            'ai-ml-development' => 'ai-ml.svg',
            'website-maintenance-development' => 'maintenance.svg',
            'ecommerce-development' => 'ecommerce.svg',
            'mern-stack-development' => 'mern.svg',
            'cross-platform-app-development' => 'cross-platform.svg',
            'flutter-app-development' => 'flutter.svg',
            'android-app-development' => 'android.svg',
            'ios-app-development' => 'ios.svg',
            'seo-services' => 'seo.svg',
            'social-media-marketing' => 'social-media.svg',
            'digital-marketing-services' => 'digital-marketing.svg',
            // Training / Technologies
            'python' => 'python.svg',
            'django' => 'django.svg',
            'php' => 'php.svg',
            'php-8' => 'php.svg',
            'laravel' => 'laravel.svg',
            'react-js' => 'react.svg',
            'node-js' => 'nodejs.svg',
            'angular' => 'angular.svg',
            'mern-stack' => 'mern.svg',
            'ai-ml' => 'ai-ml.svg',
            'ai-and-ml' => 'ai-ml.svg',
            'machine-learning' => 'ai-ml.svg',
            'flutter' => 'flutter.svg',
            'android-kotlin' => 'android.svg',
            'ios-swift' => 'ios.svg',
            'mysql' => 'mysql.svg',
            'mongodb' => 'mongodb.svg',
            'data-science' => 'data-science.svg',
            'data-analytics' => 'data-science.svg',
            'cybersecurity' => 'cybersecurity.svg',
        ];
        return $map[$slug] ?? 'fallback.svg';
    }

    public static function resolveUrl(?string $iconRef, string $slug = '', ?string $iconType = null): string
    {
        $ref = trim((string) ($iconRef ?? ''));
        if ($ref !== '' && $iconType === 'upload' && str_starts_with($ref, 'uploads/')) {
            $full = PUBLIC_PATH . '/' . $ref;
            if (is_file($full)) {
                return base_url() . '/public/' . ltrim($ref, '/');
            }
        }
        if ($ref !== '' && !str_contains($ref, '..') && !str_contains($ref, '/')) {
            $svgPath = PUBLIC_PATH . '/assets/icons/tech/' . $ref;
            if (is_file($svgPath)) {
                return asset('icons/tech/' . $ref);
            }
        }
        $fallback = self::defaultForSlug($slug);
        if (is_file(PUBLIC_PATH . '/assets/icons/tech/' . $fallback)) {
            return asset('icons/tech/' . $fallback);
        }
        return asset('icons/tech/fallback.svg');
    }

    public static function render(?string $iconRef, string $alt = 'Technology icon', int $size = 48, string $slug = '', ?string $iconType = null, string $extraClass = ''): string
    {
        $src = self::resolveUrl($iconRef, $slug, $iconType);
        $safeAlt = htmlspecialchars($alt, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $cls = trim('tech-svg-icon ' . $extraClass);
        return '<img src="' . htmlspecialchars($src, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            . '" alt="' . $safeAlt
            . '" width="' . $size
            . '" height="' . $size
            . '" class="' . htmlspecialchars($cls, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            . '" loading="lazy" decoding="async" style="width:' . $size . 'px;height:' . $size . 'px;object-fit:contain;flex-shrink:0;">';
    }
}
