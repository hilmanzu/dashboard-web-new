<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UserMicrosoftOAuth extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'user_microsoft_oauth';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'access_token',
        'refresh_token',
        'scope'
    ];

    public function getAccessToken()
    {
       return $this->access_token;
    }

    public function getRefreshToken()
    {
       return $this->refresh_token;
    }

    public function getAuthScope()
    {
       return $this->scope;
    }

    public static function saveTokenInfo($tokenInfo)
    {
        $model = UserMicrosoftOAuth::where('user_id', Auth::user()->id)->first();

        if ($model == null) {
            $model = new UserMicrosoftOAuth();
        }

        $model->user_id = Auth::user()->id;
        $model->access_token = $tokenInfo['access_token'];
        $model->refresh_token = $tokenInfo['refresh_token'];
        $model->scope = $tokenInfo['scope'];

        return $model->save();
    }

    /**
     * Get the user model
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
