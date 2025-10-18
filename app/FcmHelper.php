<?php


namespace App\Helpers;
use App\Models\User;

class FcmHelper{


    public static  function sendNotification($title,$body,$conditions)
    {

        $tokens = User::where($conditions)->pluck('fcm_token')->toArray();
        $SERVER_API_KEY = 'AAAA5iGIPpA:APA91bGhoRYeujxzfysU137QtvNt04NKONc0gMDJuiSHKzVgl0yZtWkBNRjgjCyLpeJHq6lEUUP53jpE3634xW9K8Je84paD1CW49lCoAS-b6nAMbT4U20YCAiQ--vEnkhwiNA1qGSwR';

        $data = [
            "registration_ids" => $tokens,
            "notification" => [
                "title" => $title,
                "body" =>$body,
            ],

        ];
        $dataString = json_encode($data);

        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        $response = curl_exec($ch);

        // dd($response);
        return ['message'=>'push notification successfully','response'=>$response,'count'=>count($tokens)];
}
}
