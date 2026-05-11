<?php
namespace App\Http\Controllers;
use App\Models\{Buyer, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BuyerController extends Controller {
    public function index(Request $req) {
        $buyers = Buyer::withCount(['vehicles','selections'])
            ->when($req->search, fn($q,$v)=>$q->where('company_name','like',"%$v%")->orWhere('buyer_code','like',"%$v%"))
            ->when($req->status, fn($q,$v)=>$q->where('status',$v))
            ->latest()->paginate(25)->withQueryString();
        return view('buyers.index', compact('buyers'));
    }
    public function create() { return view('buyers.form', ['buyer'=>null]); }
    public function store(Request $req) {
        $b = Buyer::create($req->validate([
            'type'=>['required','in:company,individual'],
            'company_name'=>['required_if:type,company','nullable','max:200'],
            'contact_name'=>['required'],
            'email'=>['required','email','unique:buyers,email'],
            'phone'=>['nullable'],'country'=>['nullable'],'city'=>['nullable'],
            'address'=>['nullable'],'tax_id'=>['nullable'],'notes'=>['nullable'],
        ]));
        $this->syncPortalUser($req, $b);
        return redirect()->route('buyers.show',$b)->with('success','Buyer created.');
    }
    public function show(Buyer $buyer) {
        $buyer->load(['vehicles'=>fn($q)=>$q->latest()->limit(20),'selections'=>fn($q)=>$q->latest()->limit(10)]);
        return view('buyers.show', compact('buyer'));
    }
    public function edit(Buyer $buyer) { return view('buyers.form', compact('buyer')); }
    public function update(Request $req, Buyer $buyer) {
        $buyer->update($req->validate([
            'type'=>['required','in:company,individual'],
            'company_name'=>['required_if:type,company','nullable','max:200'],
            'contact_name'=>['required'],
            'email'=>['required','email','unique:buyers,email,'.$buyer->id],
            'phone'=>['nullable'],'country'=>['nullable'],'city'=>['nullable'],
            'address'=>['nullable'],'tax_id'=>['nullable'],
            'status'=>['required','in:active,inactive'],'notes'=>['nullable'],
        ]));
        $this->syncPortalUser($req, $buyer);
        return back()->with('success','Buyer updated.');
    }
    public function destroy(Buyer $buyer) { $buyer->delete(); return redirect()->route('buyers.index')->with('success','Buyer deleted.'); }

    private function syncPortalUser(Request $req, Buyer $buyer): void {
        $email    = trim($req->input('portal_email', ''));
        $password = trim($req->input('portal_password', ''));

        if (!$email || !$password) return;

        if ($buyer->user) {
            $buyer->user->update(['password' => Hash::make($password)]);
            return;
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => $buyer->displayName(), 'password' => Hash::make($password)]
        );

        if (!$user->wasRecentlyCreated) {
            $user->update(['password' => Hash::make($password)]);
        }

        $user->assignRole('buyer');
        $buyer->update(['user_id' => $user->id]);
    }

    public function linkUser(Request $req, Buyer $buyer) {
        $req->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($buyer->user) {
            $buyer->user->update(['password' => Hash::make($req->password)]);
            return back()->with('success', 'Portal password updated.');
        }

        $user = User::firstOrCreate(
            ['email' => $req->email],
            ['name' => $buyer->displayName(), 'password' => Hash::make($req->password)]
        );

        if (!$user->wasRecentlyCreated) {
            $user->update(['password' => Hash::make($req->password)]);
        }

        $user->assignRole('buyer');
        $buyer->update(['user_id' => $user->id]);

        return back()->with('success', 'Portal login created. The buyer can now log in with their email and password.');
    }
}
