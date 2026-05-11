<?php
namespace App\Http\Controllers;
use App\Models\{Container, Vehicle, ContainerImage, ContainerDocument};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContainerController extends Controller {
    public function index(Request $req) {
        $containers = Container::withCount('vehicles')
            ->with(['images' => fn($q) => $q->orderBy('sort_order')])
            ->when($req->status, fn($q,$v)=>$q->where('status',$v))
            ->when($req->search, fn($q,$v)=>$q->where('container_number','like',"%$v%"))
            ->latest()->paginate(20)->withQueryString();
        return view('containers.index', compact('containers'));
    }
    public function create() { return view('containers.form', ['container'=>null]); }
    public function store(Request $req) {
        $data = $req->validate([
            'container_number'=>['required','unique:containers,container_number'],
            'container_type'=>['required','in:20ft,40ft,40ft_hq,45ft'],
            'origin_port'=>['required'],'destination_port'=>['required'],
            'destination_country'=>['nullable'],'shipping_line'=>['nullable'],
            'vessel_name'=>['nullable'],'voyage_number'=>['nullable'],
            'booking_number'=>['nullable'],'etd'=>['nullable','date'],
            'eta'=>['nullable','date'],'gate_cutoff'=>['nullable','date'],
            'tracking_url'=>['nullable','url'],
            'max_capacity'=>['required','integer','min:1','max:12'],'notes'=>['nullable'],
        ]);
        $c = Container::create($data);
        return redirect()->route('containers.show',$c)->with('success','Container created.');
    }
    public function show(Container $container) {
        $container->load(['vehicles.buyer','vehicles.conditionReport','loadingLists','images','documents.uploader']);
        $availableVehicles = Vehicle::where('status','inspected')
            ->whereDoesntHave('containers',fn($q)=>$q->whereIn('containers.status',['open','loading','sealed']))
            ->with('buyer')->get();
        return view('containers.show', compact('container','availableVehicles'));
    }
    public function edit(Container $container) { return view('containers.form', compact('container')); }
    public function update(Request $req, Container $container) {
        $container->update($req->validate([
            'vessel_name'=>['nullable'],'voyage_number'=>['nullable'],
            'shipping_line'=>['nullable'],'booking_number'=>['nullable'],
            'etd'=>['nullable','date'],'eta'=>['nullable','date'],
            'gate_cutoff'=>['nullable','date'],
            'status'=>['required','in:open,loading,sealed,in_transit,arrived,cleared,delivered'],
            'bl_number'=>['nullable'],'tracking_url'=>['nullable','url'],'notes'=>['nullable'],
        ]));
        return back()->with('success','Container updated.');
    }
    public function destroy(Container $container) {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $container->delete();
        return redirect()->route('containers.index')->with('success','Container deleted.');
    }
    public function updateStatus(Request $req, Container $container) {
        $req->validate(['status'=>['required','in:open,loading,sealed,in_transit,arrived,cleared,delivered']]);
        $container->update(['status' => $req->status]);
        return redirect()->route('containers.index', request()->query())->with('success','Status updated.');
    }
    public function addVehicle(Request $req, Container $container) {
        if ($container->is_full) return redirect()->route('containers.show', $container)->withErrors(['vehicle_id'=>'Container is at full capacity.']);
        $req->validate(['vehicle_id'=>['required','exists:vehicles,id']]);
        $container->vehicles()->attach($req->vehicle_id,['added_by'=>auth()->user()->id,'loaded_at'=>now()]);
        Vehicle::find($req->vehicle_id)->update(['status'=>'loading']);
        return redirect()->route('containers.show', $container)->with('success','Vehicle added to container.');
    }
    public function removeVehicle(Container $container, Vehicle $vehicle) {
        $container->vehicles()->detach($vehicle->id);
        $vehicle->update(['status'=>'inspected']);
        return redirect()->route('containers.show', $container)->with('success','Vehicle removed from container.');
    }

    public function uploadImages(Request $req, Container $container) {
        $req->validate(['images.*' => ['required','image','max:4096']]);
        $next = $container->images()->max('sort_order') + 1;
        foreach ($req->file('images', []) as $file) {
            if (!$file || !$file->isValid()) continue;
            $path = 'containers/' . $file->hashName();
            Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
            $container->images()->create(['path' => $path, 'sort_order' => $next++]);
        }
        return redirect()->route('containers.show', $container)->with('success', 'Photos uploaded.');
    }

    public function destroyImage(Container $container, ContainerImage $image) {
        abort_if($image->container_id !== $container->id, 404);
        Storage::disk('public')->delete($image->path);
        $image->delete();
        return redirect()->route('containers.show', $container)->with('success', 'Photo deleted.');
    }

    public function uploadDocument(Request $req, Container $container) {
        $req->validate([
            'document_type' => ['required', 'in:export_declaration,release_of_cargo,bill_of_lading,other'],
            'label'         => ['nullable', 'string', 'max:100'],
            'file'          => ['required', 'file', 'max:4096', 'extensions:pdf,jpg,jpeg,png,webp,doc,docx'],
        ]);
        $file = $req->file('file');
        $path = 'containers/documents/' . $file->hashName();
        Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
        $container->documents()->create([
            'document_type'     => $req->document_type,
            'label'             => $req->label ?: null,
            'path'              => $path,
            'original_filename' => $file->getClientOriginalName(),
            'uploaded_by'       => auth()->id(),
        ]);
        return redirect()->route('containers.show', $container)->with('success', 'Document uploaded.');
    }

    public function destroyDocument(Container $container, ContainerDocument $document) {
        abort_if($document->container_id !== $container->id, 404);
        Storage::disk('public')->delete($document->path);
        $document->delete();
        return redirect()->route('containers.show', $container)->with('success', 'Document deleted.');
    }
}
