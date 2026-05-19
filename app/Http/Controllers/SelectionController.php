<?php
namespace App\Http\Controllers;
use App\Models\{Selection, Buyer, Vehicle};
use Illuminate\Http\Request;

class SelectionController extends Controller {
    public function index(Request $req) {
        $selections = Selection::with(['buyer','creator'])->withCount('vehicles')
            ->when($req->status,   fn($q,$v)=>$q->where('status',$v))
            ->when($req->buyer_id, fn($q,$v)=>$q->where('buyer_id',$v))
            ->latest()->paginate(20)->withQueryString();
        $buyers = Buyer::where('status','active')->get();
        return view('selections.index', compact('selections','buyers'));
    }
    public function create() {
        $buyers    = Buyer::where('status','active')->orderBy('company_name')->get(['id','type','company_name','contact_name','buyer_code']);
        $vehicles  = Vehicle::whereIn('status',['inspected'])->with('buyer:id,type,company_name,contact_name')->get(['id','stock_number','year','make','model','buyer_id']);
        $selection = null;
        return view('selections.form', compact('buyers','vehicles','selection'));
    }
    public function store(Request $req) {
        $req->validate(['buyer_id'=>['required','exists:buyers,id']]);
        $sel = Selection::create(['buyer_id'=>$req->buyer_id,'created_by'=>auth()->id(),'status'=>'draft','buyer_notes'=>$req->buyer_notes]);
        if ($req->vehicle_ids) $sel->vehicles()->attach($req->vehicle_ids);
        return redirect()->route('selections.show',$sel)->with('success','Selection created.');
    }
    public function show(Selection $selection) {
        $selection->load(['buyer','vehicles.buyer','vehicles.conditionReport','creator']);
        return view('selections.show', compact('selection'));
    }
    public function edit(Selection $selection) {
        $buyers   = Buyer::where('status','active')->orderBy('company_name')->get(['id','type','company_name','contact_name','buyer_code']);
        $vehicles = Vehicle::whereIn('status',['inspected','selected'])->with('buyer:id,type,company_name,contact_name')->get(['id','stock_number','year','make','model','buyer_id']);
        return view('selections.form', compact('selection','buyers','vehicles'));
    }
    public function update(Request $req, Selection $selection) {
        $selection->update($req->validate(['status'=>['required'],'admin_notes'=>['nullable'],'buyer_notes'=>['nullable']]));
        return back()->with('success','Selection updated.');
    }
    public function destroy(Selection $selection) { $selection->delete(); return redirect()->route('selections.index')->with('success','Deleted.'); }
    public function approve(Selection $selection) {
        $selection->update(['status'=>'approved','approved_by'=>auth()->id(),'approved_at'=>now()]);
        $selection->vehicles()->update(['status'=>'selected']);
        return back()->with('success','Selection approved.');
    }
}
