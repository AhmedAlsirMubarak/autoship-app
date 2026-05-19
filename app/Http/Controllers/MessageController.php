<?php
namespace App\Http\Controllers;
use App\Models\{Message, User};
use Illuminate\Http\Request;

class MessageController extends Controller {
    public function index() {
        $messages = Message::with('sender')->where('to_user_id',auth()->id())->latest()->paginate(25);
        $unread   = Message::where('to_user_id',auth()->id())->where('is_read',false)->count();
        return view('messages.index', compact('messages','unread'));
    }
    public function create() {
        $users = User::where('id','!=',auth()->id())->get();
        return view('messages.create', compact('users'));
    }
    public function store(Request $req) {
        Message::create($req->validate([
            'to_user_id'=>['required','exists:users,id'],
            'subject'=>['required','string'],
            'body'=>['required','string'],
            'vehicle_id'=>['nullable','exists:vehicles,id'],
        ]) + ['from_user_id'=>auth()->id()]);
        return redirect()->route('messages.index')->with('success','Message sent.');
    }
    public function show(Message $message) {
        if ($message->to_user_id === auth()->id() && !$message->is_read) {
            $message->update(['is_read'=>true,'read_at'=>now()]);
        }
        return view('messages.show', ['message'=>$message->load('sender','vehicle')]);
    }
    public function destroy(Message $message) {
        abort_unless($message->to_user_id === auth()->id() || $message->from_user_id === auth()->id(), 403);
        $message->delete();
        return redirect()->route('messages.index')->with('success','Deleted.');
    }
    public function markRead(Message $message) { $message->update(['is_read'=>true,'read_at'=>now()]); return back(); }
}
