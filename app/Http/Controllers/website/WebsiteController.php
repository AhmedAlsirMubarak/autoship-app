<?php
namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;
use App\Models\{SiteSetting, GalleryImage, Testimonial, ContactSubmission, QuoteRequest, CmsPage};
use Illuminate\Http\Request;

class WebsiteController extends Controller {
    private function settings(): array {
        return [
            'company_name'    => SiteSetting::get('company_name','AutoShip Pro'),
            'company_tagline' => SiteSetting::get('company_tagline','International Vehicle Logistics'),
            'contact_email'   => SiteSetting::get('contact_email','info@autoshipro.com'),
            'contact_phone'   => SiteSetting::get('contact_phone','+1 (555) 000-0000'),
            'contact_address' => SiteSetting::get('contact_address','Houston, TX'),
            'contact_hours'   => SiteSetting::get('contact_hours','Mon-Fri 8am-6pm'),
            'social_whatsapp' => SiteSetting::get('social_whatsapp',''),
            'social_instagram'=> SiteSetting::get('social_instagram',''),
            'social_linkedin' => SiteSetting::get('social_linkedin',''),
        ];
    }
    public function home() {
        $testimonials = Testimonial::where('is_published',true)->orderBy('sort_order')->get();
        $settings     = $this->settings();
        $page         = CmsPage::findBySlug('home');
        return view('website.home', compact('testimonials','settings','page'));
    }
    public function about() {
        $page = CmsPage::findBySlug('about');
        return view('website.about', ['settings'=>$this->settings(),'page'=>$page]);
    }
    public function services() {
        $page = CmsPage::findBySlug('services');
        return view('website.services', ['settings'=>$this->settings(),'page'=>$page]);
    }
    public function gallery(Request $req) {
        $images     = GalleryImage::where('is_published',true)->when($req->category,fn($q,$c)=>$q->where('category',$c))->orderBy('sort_order')->get();
        $categories = GalleryImage::where('is_published',true)->distinct()->pluck('category');
        $settings   = $this->settings();
        $page       = CmsPage::findBySlug('gallery');
        return view('website.gallery', compact('images','categories','settings','page'));
    }
    public function request() {
        $page = CmsPage::findBySlug('request');
        return view('website.request', ['settings'=>$this->settings(),'page'=>$page]);
    }
    public function submitRequest(Request $req) {
        QuoteRequest::create($req->validate([
            'name'=>['required'],'email'=>['required','email'],'phone'=>['nullable'],
            'company'=>['nullable'],'country'=>['required'],'vehicle_year'=>['nullable'],
            'vehicle_make'=>['nullable'],'vehicle_model'=>['nullable'],
            'vehicle_quantity'=>['required','integer','min:1'],
            'origin_country'=>['required'],'destination_country'=>['required'],
            'destination_port'=>['nullable'],
            'service_type'=>['required','in:container,roro,air,not_sure'],
            'additional_info'=>['nullable','string','max:2000'],
        ]));
        return back()->with('success','Your quote request has been received! We will contact you within 24 hours.');
    }
    public function contact() {
        $page = CmsPage::findBySlug('contact');
        return view('website.contact', ['settings'=>$this->settings(),'page'=>$page]);
    }
    public function submitContact(Request $req) {
        ContactSubmission::create($req->validate([
            'name'=>['required'],'email'=>['required','email'],'phone'=>['nullable'],
            'company'=>['nullable'],'country'=>['nullable'],
            'subject'=>['required'],'message'=>['required','string','max:3000'],
        ]));
        return back()->with('success','Thank you! We will be in touch shortly.');
    }
}
