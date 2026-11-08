<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Fit-for-purpose PPE starts with the task',
                'category' => 'Article',
                'excerpt' => 'A construction crew, a clinic and a packing line do not share one kit. The useful starting point is the work itself.',
                'body' => "A hard hat, a glove or a pair of boots is only useful when it matches the hazard in front of the person wearing it. That is why a catalogue is a poor place to begin a PPE conversation.\n\nWe start with the task, the site and the people on it. Head, eye, hand and foot protection are then chosen around those conditions, not around a one-size list. The same conversation covers how the kit will be worn through a shift, and what has to be replaced when it wears out.\n\nTeams in Dar es Salaam and across Tanzania can use this as the brief for a first quotation: the job, the hazards, the sizes and the quantity.",
                'image' => 'images/home/capability-ppe.jpg',
                'published_at' => '2026-09-12',
            ],
            [
                'title' => 'A workwear programme that stays with the team',
                'category' => 'News',
                'excerpt' => 'Supply is the first delivery. The programme is what happens when a new starter joins and a garment needs replacing.',
                'body' => "Industrial and corporate clothing fails when it is treated as a single order. Sizes change, people join, and a high-visibility vest fades long before the next tender.\n\nA workwear programme keeps one specification for the organisation and a simple way to reorder. Field teams, offices, hospitality and schools can share that discipline without wearing the same garment.\n\nUltra Solutions is speaking with organisations that want the clothing, the branding and the replacements handled by one partner.",
                'image' => 'images/home/capability-workwear.jpg',
                'published_at' => '2026-10-03',
            ],
            [
                'title' => 'Local tailoring keeps uniforms in daily use',
                'category' => 'Article',
                'excerpt' => 'Fit, pockets and a logo that survives the wash matter more than a sketch that looks right on a screen.',
                'body' => "Custom uniforms earn their place when they survive the work. That means measurements taken from the team, reinforcement where a garment wears, and branding that stays put.\n\nOur tailoring in Dar es Salaam covers industrial and corporate programmes, with embroidery, screen printing and heat transfer done alongside the garment rather than added as an afterthought.\n\nIf you are planning a uniform, bring the job description and the logo. The pattern follows from those, not the other way around.",
                'image' => 'images/home/workwear-tailor.jpg',
                'published_at' => '2026-10-21',
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [...$article, 'is_published' => true],
            );
        }
    }
}
