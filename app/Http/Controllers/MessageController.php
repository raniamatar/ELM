<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function send(Request $request){
        $request->validate([
            'receiver_id'=>'required|exists:users,id',
            'message'=>'required|string',
        ]);

        $senderId=auth()->id();
        $receiverId=$request->receiver_id;
        $messageContent=$request->message;
        $users=User::all();
        $leaveTypes=LeaveType::all();
        $user=User::find(Auth::user()->id);
        $department=$user->department ? $user->department->name: 'No department assigned';
        $leaveRequests=LeaveRequest::where('user_id',auth()->id())->get();
        $stats=[
            'pending' => LeaveRequest::pending()->count(),
            'approved' => LeaveRequest::approved()->count(),
            'declined' => LeaveRequest::rejected()->count(),

        ];
        $message=Message::create([
            'sender_id'=>$senderId,
            'receiver_id'=>$receiverId,
            'message'=>$messageContent,
            'status'=>'unread',
        ]);
        return redirect('dashboard')->with('success','message sent successully');

    }

    public function getMessages(){
        $messages=auth()->user()->receivedMessages;
        $messages = Message::paginate(6);
        
        return view('LEMS.admin.contact.index',compact('messages'));
    }

    public function markAsRead($id){
        $message=Message::findOrFail($id);
        $message->status='read';
        $message->save();

        return redirect()->back()->with('success','Message marked as read');

    }
    public function markAsUnread($id){
        $message=Message::findOrFail($id);
        $message->status='unread';
        $message->save();

        return redirect()->back()->with('success','Message marked as unread');

    }
}
