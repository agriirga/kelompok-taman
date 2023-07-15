<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laratrust\Traits\LaratrustUserTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

use OwenIt\Auditing\Contracts\UserResolver;
use Illuminate\Support\Facades\Auth;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

use Lunaweb\EmailVerification\Traits\CanVerifyEmail;
use Lunaweb\EmailVerification\Contracts\CanVerifyEmail as CanVerifyEmailContract;




class User extends Authenticatable implements UserResolver,AuditableContract,CanVerifyEmailContract
{
    use CanVerifyEmail;
    use LaratrustUserTrait;
    use Notifiable;
    use SoftDeletes;

    
    // for auditable
    use \OwenIt\Auditing\Auditable;
    /**
     * {@inheritdoc}
     */
    public static function resolveId()
    {
        return Auth::check() ? Auth::user()->getAuthIdentifier() : null;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','no_telp','user_type_id','identity_number','address','verified','user_type_id',
        'nip','nik','tempat_lahir','tgl_lahir','jenis_kelamin','status_nikah','agama','alamat','kode_pos','is_verified',
        'bank_id','no_rek','name_rek','npwp','username'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function user_type(){
        return $this->belongsTo('App\mUserType','user_type_id','id');
    }

    public function divisi(){
        return $this->belongsTo('App\mUserDivisi','div_id','id');
    }

    public function bank(){
        return $this->belongsTo('App\mBank','bank_id','id');
    }
}
