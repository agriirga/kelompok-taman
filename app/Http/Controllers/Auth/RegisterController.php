<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\mUserType;
use App\Model\tAttachment;
use App\Role;
use Carbon\Carbon;

use Lunaweb\EmailVerification\Traits\VerifiesEmail;


class RegisterController extends Controller
{
    use RegistersUsers, VerifiesEmail;

    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('guest');
        $this->middleware('guest', ['except' => ['verify', 'showResendVerificationEmailForm', 'resendVerificationEmail']]);
        $this->middleware('auth', ['only' => ['showResendVerificationEmailForm', 'resendVerificationEmail']]);
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {


        return Validator::make($data, [

            'name' => 'required|string|max:255',
            'nik' => 'required|min:16',
            // 'nip' => 'required|min:9',
            // 'id_card' => 'required|mimes:jpg,jpeg,pdf',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'keberatan' => 'accepted',
            // 'keberatan' => 'accepted'
            
        ]);


    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        // dd($data);
        $freelanceRole = Role::where('name','freelance')->first();
        
        $freelance_user_type = mUserType::where('types_description','FREELANCE')->first();
        
        $user = User::create([
            'name' => $data['name'],
            'nik' => $data['nik'],
            // 'nip' => $data['nip'],
            // 'tempat_lahir' => $data['tempat_lahir'],
            // 'tgl_lahir' => $data['tgl_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            // 'status_nikah' => $data['status_nikah'],
            // 'agama' => $data['agama'],
            // 'alamat' => $data['alamat'],
            // 'kode_pos' => $data['kode_pos'],
            'email' => $data['email'],
            'user_type_id' => $freelance_user_type->id,
            'password' => bcrypt($data['password'])
        ]);

        // $attachment = $this->saveAttachment($data['id_card'], $user);

        $user->attachRole($freelanceRole);
        
        // $user->sendEmailVerificationNotification();

        return $user;
    }

    protected function saveAttachment($file, $user){
        $folder = 'file_upload/user/';
        $folder = $folder . $user->id;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = bcrypt($filename. 
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $document_code);


                $attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => 2,
                    'file_location' => $upload_path
                ]);

                return $attachment;


            }catch(Exception $e){
                return null;
            }
            // }
        }
    }
}
