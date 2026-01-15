<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;
use App\Notifications\LeaveRequestStatus;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LeaveRequestAdminController extends Controller
{
    public function index()
    {
        $leaveRequests = LeaveRequest::with('user', 'leaveType')->orderBy('id', 'DESC')->paginate(6);
        return view('LEMS.admin.leaveRequests.index', compact('leaveRequests'));
    }


    public function deny($id,$user_id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        return view('LEMS.admin.leaveRequests.deny', compact('leaveRequest'));
    }

    public function sendCustomNotification($status,$message,$userId){

        DatabaseNotification::create([
            'id'=>Str::uuid()->toString(),
            'type'=>'App\Notification\LeaveRequestStatus',
            'notifiable_id'=>$userId,
            'notifiable_type'=>'App\Models\User',
            'data'=>[
                'message'=>$message,
                'status'=>$status,
                'icon'=>'fas fa-file',
                'link'=>url('dashboard')

            ],
            'read_at'=>null,
        ]);

    }

    public function storeApproval(Request $request,$id)
    {
        $user=User::find(Auth::user()->id);
        $status='approved';
        $message=$status === 'approved'
        ?'Congratulation! Your leave request has been approved.'
        :'Unofortunately, Your leave request has been declined.';

       // dd($request->user_id);
        $this->sendCustomNotification($status,$message,$request->user_id);

        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveRequest->update(['status' => 'approved']);
        return redirect()->route('admin.leave-requests.index')->with('success', 'Leave request approved.');
    }

    public function storeDenial(Request $request, $id,$user_id)
    {
        $user=User::find(Auth::user()->id);
        $status='rejected';
        $message=$status === 'rejected'
        ?'Congratulation! Your leave request has been approved.'
        :'Unofortunately, Your leave request has been declined.';

        $this->sendCustomNotification($status,$message,$user_id);
        
        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveRequest->update([
            'status' => 'rejected',
            'reason' => $request->input('reason'),
        ]);

        return redirect()->route('admin.leave-requests.index')->with('success', 'Leave request denied.');
    }
}
