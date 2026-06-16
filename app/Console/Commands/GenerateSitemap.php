<?php

namespace App\Console\Commands;

use App\Models\Formation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\URL;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate the sitemap.xml file';

    public function handle()
    {
        $entries = [];

        $entries[] = $this->entry(URL::to('/'), '1.0', 'daily', now());
        $entries[] = $this->entry(URL::to('/formations'), '0.9', 'daily', now());
        $entries[] = $this->entry(URL::to('/vip'), '0.6', 'weekly', now());
        $entries[] = $this->entry(URL::to('/contact'), '0.5', 'monthly', now());

        Formation::all()->each(function ($formation) use (&$entries) {
            $entries[] = $this->entry(
                URL::to('/formations/' . $formation->slug),
                '0.8',
                'daily',
                $formation->updated_at ?? $formation->created_at
            );
        });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
        foreach ($entries as $entry) {
            $xml .= $entry;
        }
        $xml .= '</urlset>' . PHP_EOL;

        file_put_contents(public_path('sitemap.xml'), $xml);

        $this->info('Sitemap generated successfully with ' . count($entries) . ' entries.');
    }

    private function entry(string $loc, string $priority, string $changefreq, $lastmod): string
    {
        $lastmod = $lastmod instanceof \Carbon\Carbon ? $lastmod->toDateString() : now()->toDateString();

        return '  <url>' . PHP_EOL .
            '    <loc>' . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . '</loc>' . PHP_EOL .
            '    <lastmod>' . $lastmod . '</lastmod>' . PHP_EOL .
            '    <changefreq>' . $changefreq . '</changefreq>' . PHP_EOL .
            '    <priority>' . $priority . '</priority>' . PHP_EOL .
            '  </url>' . PHP_EOL;
    }
}
