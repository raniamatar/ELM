<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <section id="Personal-information"  >
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <h3>Welcome,{{ Auth::user()->name }}</h3>
                <br>
            <div class="col-md-3 ">
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="p-1"  style="border: 1px solid #ccc; width:100px;">
                    </div>

                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <p class="font-medium text-sm text-gray-500">Department:{{$department}}</p>
                <div class="font-medium text-sm text-gray-500">Email: {{ Auth::user()->email }}</div> 
            </div>       

            </div>
            </div>
        </div>
    </div>
    </section>
    
    <section id="leave-type">
         <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <p>Here you can view your leave status and leave balance.</p>
                <br>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-center bg-warning">
                            <div class="card-body">
                                <h5 class="card-title">Pending Requests</h5>
                                <p class="card-text">{{$stats['pending']}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Approved Leaves</h5>
                                <p class="card-text">{{$stats['approved']}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-danger">
                            <div class="card-body">
                                <h5 class="card-title">Declined Requests</h5>
                                <p class="card-text">{{$stats['declined']}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
            <div class="card text-center bg-info">
                <div class="card-body">
                    <h4 class="card-title">Leave Balance</h4>
                    <p class="card-text">You have <strong>{{Auth::user()->leave_balance}}</strong> days remaining</p>
                </div>
            </div>
        </div>
                </div>
            </div>
            
            
            </div>
            </div>
        </div>
    </div>
    </section>
    <section id="leave-history">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <h3 class="mt-5"><strong>Leave History</strong></h3>
                <br>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaveRequests as $request)
                        <tr>
                            <td>{{$request->leaveType->title}}</td>
                            <td>{{$request->start_date}}</td>
                            <td>{{$request->end_date}}</td>
                            @if($request->status == "pending")
                            <td><span class="badge bg-warning">{{ucfirst($request->status)}}</span></td>
                            @elseif($request->status == "rejected")
                            <td><span class="badge bg-danger">{{ucfirst($request->status)}}</span></td>

                            @else
                            <td><span class="badge bg-success">{{ucfirst($request->status)}}</span></td>

                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </section>
               

            </div>
            </div>
        </div>
    </div>
    </section>
    <section id="contact">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <h3 class="mt-5"><strong>Contact</strong></h3>
                <br>
                @if(session('success'))
                <div class="alert alert-success">{{session('success')}}</div>
                @endif
                <form action="{{route('messages.send')}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="receiver_id" class="form-label">Send to</label>
                        <select class="form-control" name="receiver_id" id="receiver_id" required>
                            <option value="">Select Admin</option>
                            @foreach($users as $user)
                            @if($user->type === 'admin')
                             <option value="{{$user->id}}">{{$user->name}}</option>
                             @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" name="message" id="message" cols="30" rows="10" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
                
                
                   
                </section>
    
   



            </div>
        </div>
    </div>
</x-app-layout>
