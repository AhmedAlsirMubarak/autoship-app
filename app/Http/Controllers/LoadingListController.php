<?php
namespace App\Http\Controllers;
use App\Models\{LoadingList, Container};
use Illuminate\Http\Request;

class LoadingListController extends Controller {
    public function index(Request $req) {
        $loadingLists = LoadingList::with('container')->when($req->status,fn($q,$v)=>$q->where('status',$v))->latest()->paginate(25)->withQueryString();
        return view('loading-lists.index', compact('loadingLists'));
    }
    public function create() {
        $containers  = Container::whereIn('status',['open','loading'])->get();
        $loadingList = null;
        return view('loading-lists.form', compact('containers','loadingList'));
    }
    public function store(Request $req) {
        $ll = LoadingList::create($req->validate([
            'container_id'=>['required','exists:containers,id'],
            'scheduled_date'=>['nullable','date'],'instructions'=>['nullable'],
        ]) + ['created_by'=>auth()->id(),'status'=>'pending']);
        return redirect()->route('loading-lists.show',$ll)->with('success','Loading list created.');
    }
    public function show(LoadingList $loadingList) {
        $loadingList->load('container.vehicles.buyer');
        return view('loading-lists.show', compact('loadingList'));
    }
    public function edit(LoadingList $loadingList) {
        $containers = Container::whereIn('status',['open','loading'])->get();
        return view('loading-lists.form', compact('loadingList','containers'));
    }
    public function update(Request $req, LoadingList $loadingList) {
        $loadingList->update($req->validate(['status'=>['required','in:pending,in_progress,completed'],'scheduled_date'=>['nullable','date'],'instructions'=>['nullable']]));
        return back()->with('success','Updated.');
    }
    public function destroy(LoadingList $loadingList) { $loadingList->delete(); return redirect()->route('loading-lists.index')->with('success','Deleted.'); }
}
