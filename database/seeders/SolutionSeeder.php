<?php

namespace Database\Seeders;

use App\Models\Solution;
use Illuminate\Database\Seeder;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $solutions = [
            [
                'slug' => 'ppe',
                'number' => '01',
                'title' => 'Personal Protective Equipment',
                'eyebrow' => 'Personal protective equipment',
                'heading' => 'The right protection starts with the risk.',
                'body' => 'A construction worker, healthcare professional and factory operator face different conditions. We help you select PPE around your people, environment and operational needs.',
                'card_body' => 'Protection selected around your workplace hazards, not a one-size-fits-all catalogue.',
                'card_tags' => ['Head-to-toe protection • Hazard-led selection'],
                'card_cta' => 'Explore PPE solutions',
                'items' => ['Head protection', 'Eye & face protection', 'Hearing protection', 'Respiratory protection', 'Hand protection', 'Protective clothing', 'Safety footwear', 'High-visibility workwear', 'General workwear'],
                'cta_label' => 'Browse the product range',
                'cta_url' => 'products',
                'image' => 'capability-ppe.jpg',
            ],
            [
                'slug' => 'workwear',
                'number' => '02',
                'title' => 'Industrial & Corporate Workwear',
                'eyebrow' => 'Industrial & corporate workwear',
                'heading' => 'Practical clothing for the way your teams work.',
                'body' => 'From industrial sites to corporate offices, we supply clothing shaped around the job and the people doing it. The same care covers field teams, hospitality, healthcare and schools.',
                'card_body' => 'Practical, professional clothing designed for the way your teams work.',
                'card_tags' => ['Industrial • Corporate • Executive • Field', 'Hospitality • Healthcare • School uniforms'],
                'card_cta' => 'Discover our workwear',
                'items' => ['Industrial and field workwear', 'Corporate and executive clothing', 'Hospitality, healthcare and school uniforms'],
                'cta_label' => 'Discuss a workwear programme',
                'cta_url' => 'contact',
                'image' => 'capability-workwear.jpg',
            ],
            [
                'slug' => 'tailoring',
                'number' => '03',
                'title' => 'Tailoring & Custom Uniforms',
                'eyebrow' => 'Tailoring & custom uniforms',
                'heading' => 'Made around your work. Shaped around your team.',
                'body' => 'Our local tailoring capability connects fit, function and identity. We work with your measurements, work environment and job-specific details to develop practical uniforms and workwear.',
                'card_body' => 'Custom garments that bring operational requirements and brand identity together.',
                'card_tags' => ['Design • Production • Branding', 'Size customization • Bulk uniform production'],
                'card_cta' => "Create your team's uniform",
                'items' => ['Design & fit: custom garment design, size customization and uniform production.', 'Brand application: embroidery, screen printing and logo application.', 'Team-wide consistency: corporate branding, customized workwear and bulk production.'],
                'cta_label' => 'Plan your custom uniforms',
                'cta_url' => 'contact',
                'image' => 'capability-tailoring.jpg',
            ],
        ];

        foreach ($solutions as $index => $solution) {
            Solution::updateOrCreate(['slug' => $solution['slug']], $solution + ['sort_order' => $index]);
        }
    }
}
