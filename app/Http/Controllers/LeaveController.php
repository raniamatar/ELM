<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Notifications\LeaveRequestStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function dashboard(Request $request){
        $leaveTypes=LeaveType::all();
        $user=User::find(Auth::user()->id);
        $department=$user->department ? $user->department->name: 'No department assigned';
        $leaveRequests=LeaveRequest::where('user_id',auth()->id())->get();
        $stats=[
            'pending' => LeaveRequest::pending()->count(),
            'approved' => LeaveRequest::approved()->count(),
            'declined' => LeaveRequest::rejected()->count(),

        ];
       // auth()->user()->unreadNotifications->where('id',$request->input('notification_id'))->markAsRead();
        $users=User::all();

        return view('dashboard',compact('leaveTypes','users','leaveRequests','stats','user','department'));

    }
    public function storeLeaveRequest(Request $request){
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',

        ]);

        LeaveRequest::create([
            'user_id' => auth()->id(),
            'leave_type_id' => $request->input('leave_type_id'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
        ]);
        return redirect()->route('dashboard')->with('success','leave request submitted successfully.');

    }

 

    /*public function updateStatus(Request $request){
        $user=User::find(Auth::user()->id);
        $status='approved';
        $message=$status === 'approved'
        ?'Congratulation! Your leave request has been approved.'
        :'Unofortunately, Your leave request has been declined.';

        $user->notify(new LeaveRequestStatus($status,$message));

    }*/
    

}
