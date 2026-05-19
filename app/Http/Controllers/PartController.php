<?php
namespace App\Http\Controllers;
use App\Models\{Part, Buyer, Vehicle, PartImage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartController extends Controller {
    public function index(Request $req) {
        $parts = Part::with(['buyer','vehicle','images'])
            ->when($req->search, fn($q,$v)=>$q->where('name','like',"%$v%")->orWhere('part_number','like',"%$v%"))
            ->when($req->status, fn($q,$v)=>$q->where('status',$v))
            ->latest()->paginate(25)->withQueryString();
        return view('parts.index', compact('parts'));
    }
    public function create() {
        $buyers   = Buyer::where('status','active')->orderBy('company_name')->get(['id','type','company_name','contact_name','buyer_code']);
        $vehicles = Vehicle::orderBy('stock_number')->get(['id','stock_number','year','make','model']);
        $part     = null;
        return view('parts.form', compact('buyers','vehicles','part'));
    }
    public function store(Request $req) {
        $p = Part::create($req->validate([
            'name'=>['required'],'category'=>['nullable'],'condition'=>['required'],
            'quantity'=>['required','integer','min:1'],'unit_price'=>['nullable','numeric'],
            'weight_lbs'=>['nullable','numeric'],'buyer_id'=>['nullable','exists:buyers,id'],
            'vehicle_id'=>['nullable','exists:vehicles,id'],'origin_location'=>['nullable'],
            'description'=>['nullable'],
        ]));
        return redirect()->route('parts.show',$p)->with('success','Part added.');
    }
    public function show(Part $part) { return view('parts.show', ['part'=>$part->load('buyer','vehicle','images')]); }
    public function edit(Part $part) {
        $buyers   = Buyer::where('status','active')->orderBy('company_name')->get(['id','type','company_name','contact_name','buyer_code']);
        $vehicles = Vehicle::orderBy('stock_number')->get(['id','stock_number','year','make','model']);
        return view('parts.form', compact('part','buyers','vehicles'));
    }
    public function update(Request $req, Part $part) {
        $part->update($req->validate([
            'name'=>['required'],'category'=>['nullable'],'condition'=>['required'],
            'quantity'=>['required','integer'],'unit_price'=>['nullable','numeric'],
            'weight_lbs'=>['nullable','numeric'],'buyer_id'=>['nullable','exists:buyers,id'],
            'vehicle_id'=>['nullable','exists:vehicles,id'],
            'status'=>['required','in:available,reserved,shipped,delivered'],
            'origin_location'=>['nullable'],'description'=>['nullable'],
        ]));
        return back()->with('success','Part updated.');
    }
    public function destroy(Part $part) { $part->delete(); return redirect()->route('parts.index')->with('success','Part deleted.'); }

    public function uploadImages(Request $req, Part $part) {
        $req->validate(['images.*' => ['required','image','max:4096']]);
        $next = $part->images()->max('sort_order') + 1;
        foreach ($req->file('images', []) as $file) {
            if (!$file || !$file->isValid()) continue;
            $path = 'parts/' . $file->hashName();
            Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
            $part->images()->create(['path' => $path, 'sort_order' => $next++]);
        }
        return back()->with('success', 'Photos uploaded.');
    }

    public function destroyImage(Part $part, PartImage $image) {
        abort_if($image->part_id !== $part->id, 404);
        Storage::disk('public')->delete($image->path);
        $image->delete();
        return back()->with('success', 'Photo deleted.');
    }
}
