<?php
namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use Illuminate\Database\Seeder;

class CmsPagesSeeder extends Seeder {
    public function run(): void {
        $pages = [
            'home' => [
                'meta_title' => 'AutoShip Pro — International Vehicle Logistics',
                'sections'   => [
                    ['section_key'=>'hero',              'label'=>'Hero Banner',         'sort_order'=>1,
                        'title'=>"Ship Your Vehicle\nAnywhere in the World",
                        'subtitle'=>'Trusted vehicle export specialists. From auction to destination, we handle every step of the journey.',
                        'button_label'=>'Get a Free Quote', 'button_url'=>'/request',
                        'extra'=>['secondary_label'=>'Track Your Vehicle','secondary_url'=>'/app/dashboard',
                            'stats'=>[
                                ['value'=>'5,000+','label'=>'Vehicles Exported'],
                                ['value'=>'50+',   'label'=>'Destination Countries'],
                                ['value'=>'15+',   'label'=>'Years Experience'],
                                ['value'=>'99%',   'label'=>'On-Time Delivery'],
                            ]]],
                    ['section_key'=>'stats',             'label'=>'Stats Block',          'sort_order'=>2, 'extra'=>null],
                    ['section_key'=>'services_overview', 'label'=>'Services Overview',    'sort_order'=>3,
                        'title'=>'Complete Vehicle Export Solutions',
                        'subtitle'=>'Everything you need to move vehicles internationally, handled by experts.',
                        'extra'=>['services'=>[
                            ['icon'=>'auction',  'title'=>'Auction Buying',        'desc'=>'We purchase vehicles at IAAI, Copart, and Manheim on your behalf.'],
                            ['icon'=>'inspect',  'title'=>'Pre-Ship Inspection',   'desc'=>'Full condition reports and photo documentation before loading.'],
                            ['icon'=>'container','title'=>'Container Shipping',    'desc'=>'20ft and 40ft containers to all major global ports.'],
                            ['icon'=>'ship',     'title'=>'RoRo Shipping',         'desc'=>'Roll-on/Roll-off service for running vehicles.'],
                            ['icon'=>'docs',     'title'=>'Title & Customs Docs',  'desc'=>'We handle all title processing and export documentation.'],
                            ['icon'=>'track',    'title'=>'Real-Time Tracking',    'desc'=>'Track your shipment from yard to destination port.'],
                        ]]],
                    ['section_key'=>'cta', 'label'=>'Call to Action', 'sort_order'=>4,
                        'title'=>'Ready to Ship Your Vehicle?',
                        'subtitle'=>'Get a free quote in minutes. Our team responds within 24 hours.',
                        'button_label'=>'Request a Quote', 'button_url'=>'/request'],
                ],
            ],
            'about' => [
                'meta_title' => 'About Us — AutoShip Pro',
                'sections'   => [
                    ['section_key'=>'hero',         'label'=>'Page Header',   'sort_order'=>1,
                        'title'=>'About AutoShip Pro',
                        'subtitle'=>'Over a decade of trusted vehicle export experience.'],
                    ['section_key'=>'story',        'label'=>'Our Story',     'sort_order'=>2,
                        'title'=>'Built on Trust & Transparency',
                        'body'=>'<p>AutoShip Pro was founded to bring transparency and reliability to the international vehicle export industry. We work directly with buyers across the Middle East, Africa, and Europe, providing end-to-end logistics from US auctions to destination ports.</p><p class="mt-4">Our team combines deep auction expertise with international shipping knowledge to deliver vehicles safely, on time, and with full documentation.</p>'],
                    ['section_key'=>'mission',      'label'=>'Mission & Values', 'sort_order'=>3,
                        'title'=>'Why Buyers Choose Us',
                        'extra'=>['values'=>[
                            ['title'=>'Transparency',  'desc'=>'Clear pricing, real-time updates, and honest condition reports on every vehicle.'],
                            ['title'=>'Speed',         'desc'=>'Fast turnaround from purchase to port. Most vehicles ship within 2–3 weeks.'],
                            ['title'=>'Expertise',     'desc'=>'15+ years in US auto auctions and international logistics.'],
                            ['title'=>'Reliability',   'desc'=>'99% on-time delivery rate with dedicated customer support.'],
                        ]]],
                    ['section_key'=>'certifications','label'=>'Certifications', 'sort_order'=>4,
                        'title'=>'Licensed & Certified',
                        'extra'=>['items'=>[
                            'Licensed US Vehicle Exporter',
                            'IAAI & Copart Approved Buyer',
                            'CBP AES Filing Certified',
                            'Member — NAAA (National Auto Auction Association)',
                        ]]],
                ],
            ],
            'services' => [
                'meta_title' => 'Our Services — AutoShip Pro',
                'sections'   => [
                    ['section_key'=>'hero',             'label'=>'Page Header',       'sort_order'=>1,
                        'title'=>'What We Do',
                        'subtitle'=>'Full-service vehicle export from US auctions to global destinations.'],
                    ['section_key'=>'process',          'label'=>'Process Steps',     'sort_order'=>2,
                        'title'=>'How It Works',
                        'subtitle'=>'Six simple steps from bid to delivery.',
                        'extra'=>['steps'=>[
                            ['step'=>'1','title'=>'You Choose',    'desc'=>'Browse auction listings or send us your target vehicles.'],
                            ['step'=>'2','title'=>'We Buy',        'desc'=>'We bid and purchase at IAAI, Copart, or Manheim.'],
                            ['step'=>'3','title'=>'Inspection',    'desc'=>'Full condition report with photos before loading.'],
                            ['step'=>'4','title'=>'Loading',       'desc'=>'Vehicle loaded into container or onto RoRo vessel.'],
                            ['step'=>'5','title'=>'Shipping',      'desc'=>'Real-time tracking from port of origin to destination.'],
                            ['step'=>'6','title'=>'Delivery',      'desc'=>'Customs clearance support and final delivery coordination.'],
                        ]]],
                    ['section_key'=>'shipping_options', 'label'=>'Shipping Options',  'sort_order'=>3,
                        'title'=>'Shipping Methods',
                        'extra'=>['options'=>[
                            ['title'=>'Container','capacity'=>'Up to 4 cars / 40ft','best_for'=>'Non-running, classic, or high-value vehicles','notes'=>'Maximum protection. Vehicles secured inside steel container. Best for sensitive or non-running cars.'],
                            ['title'=>'RoRo',     'capacity'=>'Any running vehicle',  'best_for'=>'Running vehicles, motorcycles, SUVs',         'notes'=>'Drive on, drive off. Cost-effective for running vehicles. Widely available to major ports.'],
                            ['title'=>'Air Freight','capacity'=>'Single vehicle',     'best_for'=>'Urgent shipments, luxury/exotic cars',         'notes'=>'Fastest option. Premium pricing. Available to most international airports.'],
                        ]]],
                    ['section_key'=>'destinations',     'label'=>'Destinations',      'sort_order'=>4,
                        'title'=>'Where We Ship',
                        'subtitle'=>'We serve buyers in over 50 countries across 4 continents.',
                        'extra'=>['regions'=>[
                            ['region'=>'Middle East', 'ports'=>['Dubai, UAE','Jeddah, Saudi Arabia','Kuwait City','Muscat, Oman','Doha, Qatar']],
                            ['region'=>'West Africa', 'ports'=>['Lagos, Nigeria','Accra, Ghana','Lomé, Togo','Cotonou, Benin','Tema, Ghana']],
                            ['region'=>'East Africa', 'ports'=>['Mombasa, Kenya','Dar es Salaam, Tanzania','Djibouti']],
                            ['region'=>'Europe',      'ports'=>['Bremerhaven, Germany','Antwerp, Belgium','Rotterdam, Netherlands','Liverpool, UK']],
                        ]]],
                    ['section_key'=>'cta',              'label'=>'Call to Action',    'sort_order'=>5,
                        'title'=>'Ready to Get Started?',
                        'subtitle'=>'Contact our team for a custom quote tailored to your needs.',
                        'button_label'=>'Contact Us', 'button_url'=>'/contact'],
                ],
            ],
            'gallery' => [
                'meta_title' => 'Gallery — AutoShip Pro',
                'sections'   => [
                    ['section_key'=>'hero', 'label'=>'Page Header', 'sort_order'=>1,
                        'title'=>'Our Gallery',
                        'subtitle'=>'Vehicles we have exported, our facilities, and our team at work.'],
                ],
            ],
            'request' => [
                'meta_title' => 'Request a Quote — AutoShip Pro',
                'sections'   => [
                    ['section_key'=>'hero', 'label'=>'Page Header', 'sort_order'=>1,
                        'title'=>'Request a Quote',
                        'subtitle'=>'Fill out the form below and our team will respond within 24 hours.'],
                ],
            ],
            'contact' => [
                'meta_title' => 'Contact Us — AutoShip Pro',
                'sections'   => [
                    ['section_key'=>'hero', 'label'=>'Page Header', 'sort_order'=>1,
                        'title'=>'Get in Touch',
                        'subtitle'=>'Have a question? Our team is ready to help.'],
                ],
            ],
        ];

        foreach ($pages as $slug => $data) {
            $page = CmsPage::firstOrCreate(
                ['slug' => $slug],
                ['meta_title' => $data['meta_title'], 'is_published' => true]
            );

            foreach ($data['sections'] as $s) {
                CmsPageSection::firstOrCreate(
                    ['page_id' => $page->id, 'section_key' => $s['section_key']],
                    array_merge(['is_visible' => true], $s)
                );
            }
        }
    }
}
