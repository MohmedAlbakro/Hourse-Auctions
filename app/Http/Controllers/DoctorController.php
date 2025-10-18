<?php

namespace App\Http\Controllers;

use App\Events\Doctors;
use App\Events\Trainer;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\HealthCare;
use App\Models\MessageD;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DoctorController extends Controller
{
    public function allDoctorsInHeaalthCare($healthCare_id)
    {
        $healthCare = HealthCare::find($healthCare_id);

        if (!$healthCare) {
            return response()->json([
                'message' => 'Health Care not found',
                'status' => false
            ]);
        }
        $doctors = Doctor::where('health_care_id',$healthCare_id)
            ->select('id','firstName','lastName','description','image')->get();
        return response()->json([
            'Doctors' => $doctors,
            'status' => true
        ]);
    }

    public function getDoctorByID($id){

        $doctor = Doctor::where('id',$id)->first();

        if (!$doctor) {
            return response()->json([
                'message' => 'Doctor not found!',
                'status' => false
            ]);
        }
        $doctor->user=$doctor->user;
        return response()->json([
            'Doctor' => $doctor,
            'status' => true
        ]);
    }

    public function directConsultationToDoctor(Request $request){

        $healthId = $request->healthId;
        $conID = $request->consultID;
        $doctorId = $request->doctorID;
        $consult = Consultation::where('id',$conID)
            ->where('health_care_id',$healthId)
            ->update(['doctor_id' => $doctorId]);
        $message = 'hey doctor you got a new consultation';
        broadcast(new Doctors($message,$doctorId));
        return response()->json('success');
    }

    public function getUnReadConsults(){

      return  $cons = Consultation::where('reply_content',null)->get();
    }


    public function createDoctor(Request $request){

        $validate = Validator::make($request->all(), [
            'firstName' => 'required|string|max:250',
            'mobile' => 'required|max:250',
            'description' => 'required|string|max:250',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'image' => 'required',
            'birth'=>'required',
            'gender'=>'required',
        ]);

        if ($validate->fails()) {
            return response()->json([
                'message' => 'Validation Error!',
                'data' => $validate->errors(),
                'status' => false
            ]);
        }

        $file_extension = $request->image->getClientOriginalExtension();
        $filename = time() . '.' . $file_extension;
        $path = public_path('images/Doctor/PROFILES/');
        $request->image->move($path, $filename);
        $realPath = 'images/Doctor/PROFILES/'.$filename;

        $user_id = Auth::id();
        $health_care_id = HealthCare::where('user_id',$user_id)->first()->id;
        $user = User::create([
            'mobile' => $request->input('mobile'),
            'password' => bcrypt($request->input('password')),
            'email' => $request->input('email'),
            'type' => $request->input('type'),
            'valid' => 'yes',
        ]);


        $doctor=Doctor::create([
            'user_id' => $user->id,
            'health_care_id'=>$health_care_id,
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'birth'=>$request->birth,
            'gender'=>$request->gender,
            'image'=>$realPath,
            'description' => $request->description,
            'experience'=>$request->experience,
            'specialties'=>$request->specialties
        ]);
        $data['token'] = $user->createToken($request->email)->plainTextToken;
        $data['user'] = $user;
        $data['doctor'] = $doctor;
        $user->assignRole('SB');

        return response()->json([
            'message' => 'User is created successfully.',
            'data' => $data,
            'status' => true
        ]);
    }

    public function updateDoctor(Request $request,$id){

        $doctor=Doctor::where('id',$id)->first();
        if (!$doctor) {
            return response()->json([
                'message' => 'Doctor not found!',
                'status' => false
            ]);
        }


        if($request->hasFile('image')) {
            $file_extension = $request->image->getClientOriginalExtension();
            $filename = time() . '.' . $file_extension;
            $path = public_path('images/Doctor/PROFILES/');
            $request->image->move($path, $filename);
            $realPath = 'images/Doctor/PROFILES/'.$filename;
            $doctor->update(['image'=>$realPath]);
        }

        $attributes = array_filter($request->all(),function ($value){
            return !is_null($value);
        });

        if (array_key_exists('mobile', $attributes)) {
            $user = User::find($doctor->user_id);
            $user -> update(['mobile' => $attributes['mobile']]);
        }

        $requestData = collect($attributes)->except(['profile_image','license'])->toArray();
        $doctor->update($requestData);

        $data['user']= $doctor->user;

        return response()->json([
            'message' => 'Doctor is updated successfully.',
            'Doctor'=>$doctor,
            'status' => true
        ]);
    }

    public function deleteDoctor($id){

        $doctor=Doctor::where('id',$id)->first();
        $user = User::where('id',$doctor->user_id)->first();
        if($user) {
            $user->delete();
            return response()->json([
                'message' => 'Doctor was removed successfully.',
                'status' => true
            ]);
        }
        else
            return response()->json([
                'message' => 'Doctor does not exist.',
                'status' => false
            ]);

    }


    public function getAllUsersThat_A_Doctor_chatsWith($id)
    {
        $users = MessageD::where('doctor_id', $id)->get('user_id');
        $chatList = [];
        foreach ($users as $user) {
            $userInfo = Profile::where('user_id', $user->user_id)->first();
            $lastMessage = MessageD::where('doctor_id', $id)
                ->where('user_id', $user->user_id)
                ->orderBy('time', 'desc')
                ->first();
            $read = MessageD::where('doctor_id', $id)->where('user_id', $user->user_id)
                ->where('doctor', 0)->where('read', 0)->count();
            $ids = MessageD::where('user_id', $user->user_id)->
                where('doctor_id', $id)
                ->where('doctor', 0)->where('read', 0)->pluck('id');
            if ($userInfo) {
                if ($lastMessage) {
                    $chatList[$user->user_id] = [
                        'user_id' => $user->user_id,
                        'user_name' => $userInfo->FName . ' ' . $userInfo->lName,
                        'last_message' => $lastMessage->content,
                        'last_message_time' => $lastMessage->time,
                        'sort' => $lastMessage->created_at,
                        'unread_messages' => $read,
                        'ids'=>$ids
                    ];
                }
            }else
                continue;
        }
        // ترتيب القائمة بناءً على الوقت
        usort($chatList, function ($a, $b) {
            return strtotime($b['last_message_time']) - strtotime($a['last_message_time']);
        });

        if (!empty($chatList)) {
            return response()->json([
                'chatList' => array_values($chatList), // إعادة ترتيب المفاتيح
                'status' => true,
            ]);

        } else {
            return response()->json([
                'message' => 'No messages found for this user.',
                'status' => false,
            ]);
        }
    }

}
