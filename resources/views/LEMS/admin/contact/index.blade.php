@extends('LEMS.master')
@section('title', 'Messages')
@section('content')
    <div class="container">
    <h2>Your Messages</h2>


        @if (session('success'))
            <div class="alert alert-success mt-3">
                {{ session('success') }}
            </div>
        @endif
<table class="table table-striped mt-4">
    <thead>
        <tr>
            <th>From</th>
            <th>Message</th>
            <th>Status</th>
            <th>Action</th>

        </tr>
    </thead>
    <tbody>
        @foreach($messages as $message)
        <tr>
            <td>{{$message->sender->name}}</td>
            <td>{{$message->message}}</td>
            <td>{{ucfirst($message->status)}}</td>
            <td>
                @if($message->status === 'unread')
                <form action="{{route('messages.markAsRead',$message->id)}}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success btn-sm">Read</button>
                </form>
                @else
                <form action="{{route('messages.markAsUnread',$message->id)}}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-warning btn-sm">Unread</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="mt-4">
{{ $messages->links() }}
</div>

@endsection
