<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->items() as $index => $item) {
            Product::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                $item + ['sort_order' => $index, 'is_active' => true],
            );
        }
    }

    private function items(): array
    {
        return [
            [
                'name' => 'Ultra HD Safety Boots — Tan',
                'sku' => 'UHB-TAN-01',
                'category' => 'footwear',
                'label' => 'Footwear',
                'price' => 95000,
                'image' => 'tan-boots.jpg',
                'blurb' => 'Leather safety boot for site and yard work.',
                'summary' => 'A leather safety boot for teams that spend the day on site and in the yard. The tan finish is a straightforward option for everyday wear.',
                'details' => ['Leather upper for site and yard work', 'A sturdy boot for construction and industrial sites', 'Supplied as part of a wider footwear range'],
                'ratings' => 36, 'reviews' => 14, 'recommend' => 97,
            ],
            [
                'name' => 'Chelsea Safety Boots',
                'sku' => 'UHB-CHS-01',
                'category' => 'footwear',
                'label' => 'Footwear',
                'price' => 110000,
                'image' => 'chelsea-boots.jpg',
                'blurb' => 'Slip-on safety boot with a protective toe.',
                'summary' => 'A slip-on safety boot with a protective toe. A lower profile when the team needs boots that go on and off through the day.',
                'details' => ['Slip-on style with a protective toe', 'Suited to sites where boots come on and off often', 'Available for team supply and repeat orders'],
                'ratings' => 28, 'reviews' => 11, 'recommend' => 96,
            ],
            [
                'name' => 'Ultra Rain Boots',
                'sku' => 'UHB-RNB-01',
                'category' => 'footwear',
                'label' => 'Footwear',
                'price' => 35000,
                'image' => 'rain-boots.jpg',
                'blurb' => 'Waterproof boot for wet and muddy ground.',
                'summary' => 'A waterproof boot for wet and muddy ground. For yards, wash-down areas and any job that stays wet.',
                'details' => ['Waterproof boot for wet and muddy ground', 'For yards, wash-down areas and outdoor work', 'A practical option alongside the safety boot range'],
                'ratings' => 22, 'reviews' => 9, 'recommend' => 95,
            ],
            [
                'name' => 'Ultra Hard Helmet',
                'sku' => 'UHH-001',
                'category' => 'head-eye',
                'label' => 'Head & eye protection',
                'price' => 18000,
                'image' => 'blue-helmet.jpg',
                'blurb' => 'Adjustable suspension. Yellow, blue and white options; logo customization available.',
                'summary' => 'A hard helmet with an adjustable suspension, supplied in yellow, blue and white. Logo customization is available when the team needs a consistent look on site.',
                'details' => ['Adjustable suspension for a secure fit', 'Yellow, blue and white options', 'Logo customization available'],
                'varieties' => ['Yellow', 'Blue', 'White'],
                'ratings' => 41, 'reviews' => 20, 'recommend' => 100,
            ],
            [
                'name' => 'Safety Spectacles',
                'sku' => 'UEP-SPC-01',
                'category' => 'head-eye',
                'label' => 'Eye protection',
                'price' => 8000,
                'image' => 'safety-glasses.jpg',
                'blurb' => 'Clear eye protection for dust and impact.',
                'summary' => 'Clear eye protection for dust and impact. A light option for workshop, site and plant tasks.',
                'details' => ['Clear lens for dust and impact', 'Light enough for a full shift', 'For workshop, site and plant work'],
                'ratings' => 33, 'reviews' => 15, 'recommend' => 98,
            ],
            [
                'name' => 'Ultra Safety Glove',
                'sku' => 'UHG-SFT-01',
                'category' => 'hand',
                'label' => 'Hand protection',
                'price' => 12000,
                'image' => 'safety-glove.jpg',
                'blurb' => 'Cut-resistant glove for handling work.',
                'summary' => 'A cut-resistant glove for handling work. For teams that work with sharp edges, sheet material and abrasive surfaces.',
                'details' => ['Cut-resistant glove for handling work', 'For sharp edges and abrasive materials', 'Supplied for individual roles or a full team'],
                'ratings' => 27, 'reviews' => 12, 'recommend' => 96,
            ],
            [
                'name' => 'Leather Gloves',
                'sku' => 'UHG-LTH-01',
                'category' => 'hand',
                'label' => 'Hand protection',
                'price' => 15000,
                'image' => 'leather-gloves.jpg',
                'blurb' => 'Leather palm glove for grip and abrasion.',
                'summary' => 'A leather palm glove for grip and abrasion. A durable choice for general handling on site and in the workshop.',
                'details' => ['Leather palm for grip and abrasion', 'For general handling on site and in the workshop', 'Available alongside the cut-resistant glove'],
                'ratings' => 19, 'reviews' => 8, 'recommend' => 94,
            ],
            [
                'name' => 'Ultra KN95 Mask',
                'sku' => 'URP-KN95-01',
                'category' => 'respiratory-hearing',
                'label' => 'Respiratory protection',
                'price' => 3500,
                'image' => 'respirator-masks.jpg',
                'blurb' => 'Disposable respirator for dust and particles.',
                'summary' => 'A disposable respirator for dust and particles. A simple option when the task needs respiratory protection without a reusable mask.',
                'details' => ['Disposable respirator for dust and particles', 'For short tasks and day-to-day dusty work', 'Supplied in the quantities a team actually uses'],
                'ratings' => 44, 'reviews' => 18, 'recommend' => 97,
            ],
            [
                'name' => 'Ear Muffs',
                'sku' => 'UHP-EMF-01',
                'category' => 'respiratory-hearing',
                'label' => 'Hearing protection',
                'price' => 28000,
                'image' => 'ear-muffs.jpg',
                'blurb' => 'Over-ear hearing protection for noisy tasks.',
                'summary' => 'Over-ear hearing protection for noisy tasks. For workshops, plant rooms and other work where the noise stays high.',
                'details' => ['Over-ear hearing protection for noisy tasks', 'For workshops, plant rooms and loud sites', 'A reusable option for the people who need it most'],
                'ratings' => 16, 'reviews' => 7, 'recommend' => 95,
            ],
            [
                'name' => 'High-Visibility Waistcoat',
                'sku' => 'UWW-HVW-01',
                'category' => 'workwear',
                'label' => 'High-visibility',
                'price' => 15000,
                'image' => 'hi-vis-vest.jpg',
                'blurb' => 'Reflective vest for sites and yards.',
                'summary' => 'A reflective vest for sites and yards. It keeps a team visible around vehicles, plant and moving equipment.',
                'details' => ['Reflective vest for sites and yards', 'For work around vehicles and moving equipment', 'Logo customization can be discussed with the team'],
                'ratings' => 31, 'reviews' => 13, 'recommend' => 98,
            ],
            [
                'name' => 'Two-Piece Rain Suit',
                'sku' => 'UWW-RNS-01',
                'category' => 'workwear',
                'label' => 'Workwear',
                'price' => 45000,
                'image' => 'rain-suit.jpg',
                'blurb' => 'Jacket and trouser set for wet work.',
                'summary' => 'A jacket and trouser set for wet work. For teams that stay outdoors when the weather does not.',
                'details' => ['Jacket and trouser set for wet work', 'For outdoor teams working through the rain', 'Supplied as a set, with sizing confirmed on the quotation'],
                'ratings' => 24, 'reviews' => 10, 'recommend' => 96,
            ],
            [
                'name' => 'Industrial Workwear Set',
                'sku' => 'UWW-CVR-01',
                'category' => 'workwear',
                'label' => 'Workwear',
                'price' => 75000,
                'image' => 'coverall.jpg',
                'blurb' => 'Coverall for workshop and plant work.',
                'summary' => 'A coverall for workshop and plant work. A full garment when the job needs the body covered from shoulder to ankle.',
                'details' => ['Coverall for workshop and plant work', 'For roles that need the body covered', 'Branding and sizing are confirmed with the quotation'],
                'ratings' => 21, 'reviews' => 9, 'recommend' => 97,
            ],
        ];
    }
}
