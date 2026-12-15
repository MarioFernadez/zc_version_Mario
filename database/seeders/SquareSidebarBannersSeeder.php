<?php

namespace Database\Seeders;

use App\Models\SidebarBanner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SquareSidebarBannersSeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('banners');

        $slots = [
            [
                'image_path' => 'banners/square_publique_1.svg',
                'title' => 'Publique aquí',
                'link' => null,
                'order_index' => 1,
                'svg' => $this->buildSquareAdSvg(
                    '#111827',
                    '#B51D04',
                    '#D9381E',
                    'ESPACIO 01',
                    // Megaphone / Promotion icon
                    '<path d="M250 175 L350 130 L350 250 L250 205 Z" fill="#ffffff" fill-opacity="0.92"/>
                     <rect x="215" y="175" width="38" height="30" rx="4" fill="#ffffff" fill-opacity="0.82"/>
                     <path d="M235 205 L248 242 C250 248 244 252 238 250 L224 244 L218 205 Z" fill="#ffffff" fill-opacity="0.65"/>
                     <path d="M368 158 C386 172 386 208 368 222" fill="none" stroke="#ffffff" stroke-width="10" stroke-linecap="round" stroke-opacity="0.85"/>
                     <path d="M392 138 C420 164 420 216 392 242" fill="none" stroke="#ffffff" stroke-width="8" stroke-linecap="round" stroke-opacity="0.45"/>'
                ),
            ],
            [
                'image_path' => 'banners/square_publique_2.svg',
                'title' => 'Publique aquí',
                'link' => null,
                'order_index' => 2,
                'svg' => $this->buildSquareAdSvg(
                    '#111827',
                    '#004D47',
                    '#006A63',
                    'ESPACIO 02',
                    // Storefront icon
                    '<path d="M210 170 L228 125 L372 125 L390 170 Z" fill="#ffffff" fill-opacity="0.92"/>
                     <rect x="222" y="176" width="156" height="82" rx="4" fill="#ffffff" fill-opacity="0.22" stroke="#ffffff" stroke-width="6"/>
                     <rect x="242" y="196" width="48" height="40" rx="2" fill="#ffffff" fill-opacity="0.85"/>
                     <rect x="308" y="196" width="48" height="62" rx="2" fill="#ffffff" fill-opacity="0.95"/>'
                ),
            ],
            [
                'image_path' => 'banners/square_publique_3.svg',
                'title' => 'Publique aquí',
                'link' => null,
                'order_index' => 3,
                'svg' => $this->buildSquareAdSvg(
                    '#090D16',
                    '#111827',
                    '#374151',
                    'ESPACIO 03',
                    // Promo Tag / Starburst icon
                    '<path d="M235 128 L315 128 L382 195 L302 275 L235 208 Z" fill="#ffffff" fill-opacity="0.92"/>
                     <circle cx="268" cy="162" r="14" fill="#B51D04"/>
                     <circle cx="385" cy="135" r="10" fill="#99EFE5" fill-opacity="0.85"/>
                     <circle cx="212" cy="242" r="8" fill="#ffffff" fill-opacity="0.55"/>'
                ),
            ],
        ];

        foreach ($slots as $slot) {
            $disk->put($slot['image_path'], $slot['svg']);

            SidebarBanner::updateOrCreate(
                ['image_path' => $slot['image_path']],
                [
                    'title' => $slot['title'],
                    'link' => $slot['link'],
                    'type' => 'square',
                    'order_index' => $slot['order_index'],
                    'is_active' => true,
                ]
            );
        }
    }

    private function buildSquareAdSvg(string $c0, string $c1, string $c2, string $badge, string $iconMarkup): string
    {
        $safeBadge = htmlspecialchars($badge, ENT_XML1, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600" width="600" height="600">
  <defs>
    <linearGradient id="sqbg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$c0}"/>
      <stop offset="55%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
    <radialGradient id="sqglow" cx="75%" cy="20%" r="55%">
      <stop offset="0%" stop-color="#ffffff" stop-opacity="0.28"/>
      <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="600" height="600" fill="url(#sqbg)"/>
  <rect width="600" height="600" fill="url(#sqglow)"/>
  <circle cx="510" cy="95" r="160" fill="none" stroke="#ffffff" stroke-opacity="0.12" stroke-width="3"/>
  <circle cx="510" cy="95" r="105" fill="none" stroke="#ffffff" stroke-opacity="0.09" stroke-width="2"/>
  <circle cx="90" cy="480" r="180" fill="#000000" fill-opacity="0.12"/>
  <rect x="34" y="34" width="150" height="38" rx="19" fill="#ffffff" fill-opacity="0.18"/>
  <text x="109" y="59" text-anchor="middle" font-family="Inter, Segoe UI, Arial, sans-serif" font-size="16" font-weight="900" letter-spacing="2.5" fill="#ffffff">{$safeBadge}</text>
  <g>{$iconMarkup}</g>
</svg>
SVG;
    }
}
