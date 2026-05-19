<?php
namespace App\Http\Controllers;
use App\Models\{Vehicle, Buyer, VehicleImage, VehicleDocument};
use App\Services\VehicleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VehicleController extends Controller {
    public function __construct(private VehicleService $svc) {}

    public function index(Request $req) {
        $vehicles = Vehicle::with(['buyer','activeContainer','images' => fn($q) => $q->orderBy('sort_order')])
            ->when($req->status,   fn($q,$v)=>$q->where('status',$v))
            ->when($req->buyer_id, fn($q,$v)=>$q->where('buyer_id',$v))
            ->when($req->search,   fn($q,$v)=>$q->where(fn($qq)=>
                $qq->where('vin','like',"%$v%")->orWhere('stock_number','like',"%$v%")
                   ->orWhere('make','like',"%$v%")->orWhere('model','like',"%$v%")))
            ->latest()->paginate(25)->withQueryString();
        $buyers   = Buyer::where('status','active')->orderBy('company_name')->get();
        $statuses = Vehicle::STATUSES;
        return view('vehicles.index', compact('vehicles','buyers','statuses','req'));
    }

    public function create() {
        $buyers  = Buyer::where('status','active')->orderBy('company_name')->get();
        $vehicle = null;
        return view('vehicles.form', compact('buyers','vehicle'));
    }

    public function store(Request $req) {
        $data = $req->validate([
            'vin'         => ['required','string','size:17','unique:vehicles,vin'],
            'year'        => ['required','digits:4'],
            'make'        => ['required','string'],
            'model'       => ['required','string'],
            'trim'        => ['nullable'],
            'buyer_id'    => ['nullable','exists:buyers,id'],
            'color'       => ['nullable'],
            'fuel_type'   => ['nullable'],
            'transmission'=> ['nullable'],
            'mileage'     => ['nullable','integer','min:0'],
            'weight_lbs'  => ['nullable','numeric'],
            'title_status'=> ['nullable'],
            'title_number'=> ['nullable'],
            'auction_name'=> ['nullable'],
            'auction_lot' => ['nullable'],
            'purchase_price'=> ['nullable','numeric'],
            'purchase_date' => ['nullable','date'],
            'origin_location'  => ['nullable'],
            'destination_port' => ['nullable'],
            'has_keys'     => ['boolean'],
            'has_title'    => ['boolean'],
            'is_running'   => ['boolean'],
            'catalytic_converter_present' => ['boolean'],
            'notes'        => ['nullable','string'],
            'images.*'     => ['nullable','image','max:4096'],
        ]);
        $v = $this->svc->create($data);
        $this->storeImages($req, $v);
        return redirect()->route('vehicles.show',$v)->with('success','Vehicle added successfully.');
    }

    public function show(Vehicle $vehicle) {
        $vehicle->load(['buyer','images','conditionReport.inspector','activeContainer','statusLogs.changedBy','documents.uploader']);
        $allowed = \App\Services\VehicleService::TRANSITIONS[$vehicle->status] ?? [];
        return view('vehicles.show', compact('vehicle','allowed'));
    }

    public function edit(Vehicle $vehicle) {
        $vehicle->load('images');
        $buyers = Buyer::where('status','active')->orderBy('company_name')->get();
        return view('vehicles.form', compact('vehicle','buyers'));
    }

    public function update(Request $req, Vehicle $vehicle) {
        $data = $req->validate([
            'year'=>['required'],'make'=>['required'],'model'=>['required'],'trim'=>['nullable'],
            'buyer_id'=>['nullable','exists:buyers,id'],'color'=>['nullable'],
            'fuel_type'=>['nullable'],'transmission'=>['nullable'],
            'mileage'=>['nullable','integer'],'weight_lbs'=>['nullable','numeric'],
            'title_status'=>['nullable'],'title_number'=>['nullable'],
            'auction_name'=>['nullable'],'auction_lot'=>['nullable'],
            'purchase_price'=>['nullable','numeric'],'purchase_date'=>['nullable','date'],
            'origin_location'=>['nullable'],'destination_port'=>['nullable'],
            'has_keys'=>['boolean'],'has_title'=>['boolean'],
            'is_running'=>['boolean'],'catalytic_converter_present'=>['boolean'],
            'notes'=>['nullable'],
            'images.*'=>['nullable','image','max:4096'],
        ]);
        $this->svc->update($vehicle, $data);
        $this->storeImages($req, $vehicle);
        return redirect()->route('vehicles.show',$vehicle)->with('success','Vehicle updated.');
    }

    public function destroy(Vehicle $vehicle) {
        $vehicle->load('images');
        $vehicle->images->each(fn($img) => Storage::disk('public')->delete($img->path));
        $vehicle->images()->delete();
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success','Vehicle removed.');
    }

    public function imagesPage(Vehicle $vehicle) {
        $vehicle->load('images');
        return view('vehicles.images', compact('vehicle'));
    }

    public function uploadImages(Request $req, Vehicle $vehicle) {
        $req->validate(['images.*' => ['required','image','max:4096']]);
        $this->storeImages($req, $vehicle);
        return back()->with('success', count($req->file('images', [])) . ' image(s) uploaded.');
    }

    public function destroyImage(Vehicle $vehicle, VehicleImage $image) {
        abort_if($image->vehicle_id !== $vehicle->id, 404);
        Storage::disk('public')->delete($image->path);
        $image->delete();
        return back()->with('success','Image deleted.');
    }

    public function uploadDocument(Request $req, Vehicle $vehicle) {
        $req->validate([
            'document_type' => ['required', 'in:invoice,title,bill_of_sale,customs,other'],
            'label'         => ['nullable', 'string', 'max:100'],
            'file'          => ['required', 'file', 'max:4096', 'extensions:pdf,jpg,jpeg,png,webp,doc,docx'],
        ]);
        $file = $req->file('file');
        $path = 'vehicles/documents/' . $file->hashName();
        Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
        $vehicle->documents()->create([
            'document_type'     => $req->document_type,
            'label'             => $req->label ?: null,
            'path'              => $path,
            'original_filename' => $file->getClientOriginalName(),
            'uploaded_by'       => auth()->id(),
        ]);
        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Document uploaded.');
    }

    public function destroyDocument(Vehicle $vehicle, VehicleDocument $document) {
        abort_if($document->vehicle_id !== $vehicle->id, 404);
        Storage::disk('public')->delete($document->path);
        $document->delete();
        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Document deleted.');
    }

    public function updateImageCaption(Request $req, Vehicle $vehicle, VehicleImage $image) {
        abort_if($image->vehicle_id !== $vehicle->id, 404);
        $image->update($req->validate(['caption' => ['nullable','string','max:255']]));
        return back()->with('success','Caption saved.');
    }

    private function storeImages(Request $req, Vehicle $vehicle): void {
        if (!$req->hasFile('images')) return;
        $next = $vehicle->images()->max('sort_order') + 1;
        foreach ($req->file('images') as $file) {
            if (!$file || !$file->isValid()) continue;
            $path = 'vehicles/' . $file->hashName();
            Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
            $vehicle->images()->create(['path' => $path, 'sort_order' => $next++]);
        }
    }

    public function updateStatus(Request $req, Vehicle $vehicle) {
        $d = $req->validate(['status'=>['required',Rule::in(Vehicle::STATUSES)],'note'=>['nullable','string','max:500']]);
        $this->svc->transition($vehicle,$d['status'],auth()->user(),$d['note']??'');
        return back()->with('success','Status updated to '.str_replace('_',' ',$d['status']).'.');
    }

    public function setStatus(Request $req, Vehicle $vehicle) {
        $d = $req->validate(['status' => ['required', Rule::in(Vehicle::STATUSES)]]);
        $from = $vehicle->status;
        $vehicle->update(['status' => $d['status']]);
        \App\Models\VehicleStatusLog::create([
            'vehicle_id'  => $vehicle->id,
            'changed_by'  => auth()->id(),
            'from_status' => $from,
            'to_status'   => $d['status'],
            'note'        => 'Status set via admin table.',
        ]);
        return redirect()->route('vehicles.index', request()->query())->with('success', 'Status updated.');
    }

    public function label(Vehicle $vehicle) {
        $vehicle->load('buyer','activeContainer');
        return view('vehicles.label', compact('vehicle'));
    }

    public function conditionReportForm(Vehicle $vehicle) {
        $vehicle->load('buyer','conditionReport');
        return view('vehicles.condition-report', compact('vehicle'));
    }

    public function deliveryReceipt(Vehicle $vehicle) {
        $vehicle->load('buyer','containers');
        return view('vehicles.delivery-receipt', compact('vehicle'));
    }
}
