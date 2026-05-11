<?php
namespace App\Http\Controllers;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller {
    public function index() {
        $announcements = Announcement::with('creator')->latest()->paginate(20);
        return view('announcements.index', compact('announcements'));
    }
    public function create() { return view('announcements.form', ['announcement'=>null]); }
    public function store(Request $req) {
        Announcement::create($req->validate([
            'title'=>['required'],'body'=>['required'],
            'audience'=>['required','in:all,buyers,staff'],
            'priority'=>['required','in:normal,important,urgent'],
            'expires_at'=>['nullable','date'],
        ]) + ['created_by'=>auth()->id(),'published_at'=>now(),'is_published'=>true]);
        return redirect()->route('announcements.index')->with('success','Announcement published.');
    }
    public function show(Announcement $announcement) { return view('announcements.show', compact('announcement')); }
    public function edit(Announcement $announcement) { return view('announcements.form', compact('announcement')); }
    public function update(Request $req, Announcement $announcement) {
        $announcement->update($req->validate(['title'=>['required'],'body'=>['required'],'audience'=>['required'],'priority'=>['required'],'is_published'=>['boolean'],'expires_at'=>['nullable','date']]));
        return back()->with('success','Updated.');
    }
    public function destroy(Announcement $announcement) { $announcement->delete(); return redirect()->route('announcements.index')->with('success','Deleted.'); }
}
