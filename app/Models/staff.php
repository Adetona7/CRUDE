<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;


class Staff extends Model
{
    //
    protected $table= 'staff';
    use HasFactory, LogsActivity;
    protected $fillable = [
        'name',
        'gender',
        'phone',
        'email'
    ];

     public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logOnly(['name','gender', 'phone', 'email']);
        // Chain fluent methods for configuration options
    }
}
