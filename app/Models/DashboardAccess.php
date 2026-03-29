<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DashboardAccess extends Model
{
    use HasFactory;
    protected $table = "dashboard_access";
    public $timestamps = false;
}
