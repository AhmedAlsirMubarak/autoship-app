<?php
namespace App\Http\Controllers\Admin\CMS;
use App\Http\Controllers\Controller;
use App\Models\{SiteSetting, GalleryImage, Testimonial, ContactSubmission, QuoteRequest, CmsPage, CmsPageSection};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CmsPageController extends Controller {
    public function dashboard() {
        $stats = [
            'pages'              => 6,
            'gallery_images'     => GalleryImage::where('is_published',true)->count(),
            'testimonials'       => Testimonial::where('is_published',true)->count(),
            'new_contacts'       => ContactSubmission::where('status','new')->count(),
            'new_quote_requests' => QuoteRequest::where('status','new')->count(),
        ];
        $recentContacts = ContactSubmission::latest()->limit(5)->get();
        $recentQuotes   = QuoteRequest::latest()->limit(5)->get();
        return view('admin.cms.dashboard', compact('stats','recentContacts','recentQuotes'));
    }
    public function editPage(string $slug) {
        $page = CmsPage::with('sections')->firstOrCreate(
            ['slug' => $slug],
            ['meta_title' => ucfirst($slug), 'is_published' => true]
        );
        return view('admin.cms.page-editor', compact('page'));
    }

    public function updatePage(Request $req, string $slug) {
        $page = CmsPage::where('slug', $slug)->firstOrFail();
        $page->update($req->validate([
            'meta_title'       => ['nullable','string','max:255'],
            'meta_description' => ['nullable','string','max:500'],
            'is_published'     => ['boolean'],
        ]));
        return back()->with('success', 'SEO settings saved.');
    }

    public function updateSection(Request $req, CmsPageSection $section) {
        $data = $req->validate([
            'title'        => ['nullable','string'],
            'subtitle'     => ['nullable','string'],
            'body'         => ['nullable','string'],
            'button_label' => ['nullable','string','max:100'],
            'button_url'   => ['nullable','string','max:500'],
            'extra'        => ['nullable','string'],
            'is_visible'   => ['nullable','boolean'],
            'image'        => ['nullable','image','max:4096'],
        ]);

        if ($req->hasFile('image')) {
            if ($section->image) Storage::disk('public')->delete($section->image);
            $file = $req->file('image');
            $data['image'] = 'cms/sections/' . $file->hashName();
            Storage::disk('public')->put($data['image'], file_get_contents($file->getPathname()));
        } else {
            unset($data['image']);
        }

        if (isset($data['extra'])) {
            $decoded = json_decode($data['extra'], true);
            $data['extra'] = json_last_error() === JSON_ERROR_NONE ? $decoded : $section->extra;
        }

        $section->update($data);
        return back()->with('success', 'Section saved.');
    }

    public function destroySection(CmsPageSection $section) {
        if ($section->image) Storage::disk('public')->delete($section->image);
        $section->delete();
        return back()->with('success', 'Section deleted.');
    }

    public function destroySectionImage(CmsPageSection $section) {
        if ($section->image) {
            Storage::disk('public')->delete($section->image);
            $section->update(['image' => null]);
        }
        return back()->with('success', 'Image removed.');
    }

    public function settings() { return view('admin.cms.settings', ['settingsGrouped'=>SiteSetting::allGrouped()]); }
    public function updateSettings(Request $req) {
        foreach ($req->input('settings',[]) as $key => $value) { SiteSetting::set($key,$value); }
        return back()->with('success','Settings saved.');
    }
    public function gallery() { return view('admin.cms.gallery', ['images'=>GalleryImage::latest()->paginate(30)]); }
    public function uploadGalleryImages(Request $req) {
        $req->validate(['images'=>['required','array'],'images.*'=>['image','max:4096'],'category'=>['required']]);
        foreach ($req->file('images') as $file) {
            if (!$file || !$file->isValid()) continue;
            $path = 'cms/gallery/' . $file->hashName();
            Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
            GalleryImage::create(['path'=>$path,'category'=>$req->category,'uploaded_by'=>auth()->id(),'sort_order'=>GalleryImage::max('sort_order')+1,'is_published'=>true]);
        }
        return back()->with('success',count($req->file('images')).' image(s) uploaded.');
    }
    public function updateGalleryImage(Request $req, GalleryImage $image) { $image->update($req->validate(['title'=>['nullable'],'caption'=>['nullable'],'category'=>['required'],'is_published'=>['boolean'],'sort_order'=>['integer']])); return back()->with('success','Updated.'); }
    public function deleteGalleryImage(GalleryImage $image) { Storage::disk('public')->delete($image->path); $image->delete(); return back()->with('success','Deleted.'); }
    public function testimonials() { return view('admin.cms.testimonials', ['testimonials'=>Testimonial::orderBy('sort_order')->get()]); }
    public function storeTestimonial(Request $req) { Testimonial::create($req->validate(['client_name'=>['required'],'client_title'=>['nullable'],'client_company'=>['nullable'],'client_country'=>['nullable'],'quote'=>['required'],'rating'=>['required','integer','min:1','max:5'],'is_published'=>['boolean']])); return back()->with('success','Added.'); }
    public function updateTestimonial(Request $req, Testimonial $t) { $t->update($req->validate(['client_name'=>['required'],'quote'=>['required'],'rating'=>['required','integer','min:1','max:5'],'is_published'=>['boolean'],'sort_order'=>['integer']])); return back()->with('success','Updated.'); }
    public function deleteTestimonial(Testimonial $t) { $t->delete(); return back()->with('success','Deleted.'); }
    public function contacts(Request $req) { return view('admin.cms.contacts', ['contacts'=>ContactSubmission::latest()->when($req->status,fn($q,$v)=>$q->where('status',$v))->paginate(25)->withQueryString()]); }
    public function updateContactStatus(Request $req, ContactSubmission $contact) { $contact->update($req->validate(['status'=>['required','in:new,read,replied,archived'],'admin_notes'=>['nullable']])); return back()->with('success','Updated.'); }
    public function quoteRequests(Request $req) { return view('admin.cms.quote-requests', ['quotes'=>QuoteRequest::latest()->when($req->status,fn($q,$v)=>$q->where('status',$v))->paginate(25)->withQueryString()]); }
    public function updateQuoteStatus(Request $req, QuoteRequest $quote) { $quote->update($req->validate(['status'=>['required','in:new,reviewing,quoted,converted,declined'],'admin_notes'=>['nullable']])); return back()->with('success','Updated.'); }
}
