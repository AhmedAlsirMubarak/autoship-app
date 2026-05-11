<?php
namespace Database\Seeders;
use App\Models\{SiteSetting, Testimonial};
use Illuminate\Database\Seeder;
class WebsiteSeeder extends Seeder {
    public function run(): void {
        $settings = [
            ['key'=>'company_name',    'group'=>'general','label'=>'Company Name',    'type'=>'text',  'value'=>'AutoShip Pro'],
            ['key'=>'company_tagline', 'group'=>'general','label'=>'Tagline',         'type'=>'text',  'value'=>'International Vehicle Logistics'],
            ['key'=>'contact_email',   'group'=>'contact','label'=>'Email',           'type'=>'email', 'value'=>'info@autoshipro.com'],
            ['key'=>'contact_phone',   'group'=>'contact','label'=>'Phone',           'type'=>'phone', 'value'=>'+1 (555) 000-0000'],
            ['key'=>'contact_address', 'group'=>'contact','label'=>'Address',         'type'=>'text',  'value'=>'Houston, TX, USA'],
            ['key'=>'contact_hours',   'group'=>'contact','label'=>'Business Hours',  'type'=>'text',  'value'=>'Mon–Fri 8:00 AM – 6:00 PM CST'],
            ['key'=>'social_facebook', 'group'=>'social', 'label'=>'Facebook URL',    'type'=>'url',   'value'=>''],
            ['key'=>'social_instagram','group'=>'social', 'label'=>'Instagram URL',   'type'=>'url',   'value'=>''],
            ['key'=>'social_twitter',  'group'=>'social', 'label'=>'Twitter / X URL', 'type'=>'url',   'value'=>''],
            ['key'=>'social_linkedin', 'group'=>'social', 'label'=>'LinkedIn URL',    'type'=>'url',   'value'=>''],
            ['key'=>'social_youtube',  'group'=>'social', 'label'=>'YouTube URL',     'type'=>'url',   'value'=>''],
            ['key'=>'social_whatsapp', 'group'=>'social', 'label'=>'WhatsApp Number', 'type'=>'phone', 'value'=>''],
        ];
        foreach ($settings as $s) SiteSetting::firstOrCreate(['key'=>$s['key']],$s);

        $testimonials = [
            ['client_name'=>'Ahmed Al-Rashid','client_title'=>'Import Manager','client_company'=>'Gulf Motors LLC','client_country'=>'UAE','quote'=>'AutoShip Pro transformed how we track our shipments. Real-time updates and excellent support.','rating'=>5,'sort_order'=>1],
            ['client_name'=>'Kwame Asante','client_title'=>'CEO','client_company'=>'West Africa Auto Ltd','client_country'=>'Ghana','quote'=>'Finally a system built for auto exporters. The container tracking feature alone saves us hours every week.','rating'=>5,'sort_order'=>2],
            ['client_name'=>'Ivan Petrov','client_title'=>'Operations Director','client_company'=>'Euro Trade Motors','client_country'=>'Bulgaria','quote'=>'Professional platform, great team. The condition reports and loading lists are exactly what we needed.','rating'=>5,'sort_order'=>3],
        ];
        foreach ($testimonials as $t) Testimonial::firstOrCreate(['client_name'=>$t['client_name']],$t+['is_published'=>true]);
    }
}
