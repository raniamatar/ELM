<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\LeaveRequest;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

     protected $fillable = [
        'name',
        'email',
        'password',
        'type',
        'department_id',
        'leave_balance',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class); // User belongs to a Department
    }



    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }



    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function scopeSearchByName($query, $search)
    {
        return $query->where('name', 'like', '%' . $search . '%');
    }

    public function sendMessages(){
        return $this->hasMany(Message::class,'sender_id');
    }

    public function receivedMessages(){
        return $this->hasMany(Message::class,'receiver_id');
    }



}
