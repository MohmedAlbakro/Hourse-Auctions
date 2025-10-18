<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{

    public function sendNotification($deviceKey, $message, $title)
    {
        $serverApiKey = '-----BEGIN PRIVATE KEY-----\nMIIEvAIBADANBgkqhkiG9w0BAQEFAASCBKYwggSiAgEAAoIBAQCzWWDBrox6yFek\ndLe1SYMTXiZxltdmSlrqtJ8Wat/1zYlwNgcMR81nrV7A83CfeaGuNUBDHNDPMexB\ntpR23JJfuU0H9QVv2XLCf3IocbPjzquXg9c5xet/K1Szjpcxb9/bRr6cve8Jyxuk\n2UrrfearQfGp+vviEXaWLOr2ccuGLBUhYoS2ojh8t9m7Ju6cAilCD3N9iu31qNzT\nRJasnDkeB12XH0omLuPKyBdLdj+hQl7U8QykenbvGDKCHHxKsURFGfW0v5vO7N7O\n0Xxsic3Z8zJhujh5oAoeyHVRfLPTBl3/DDSCEWCod7h/zjWwVx9gSLMTrqxRNxRF\nfGrz5zCbAgMBAAECggEARnHFQN37/KAjWIulurWwn9Nbu0L5wQpUkpq2X/pDlIsS\nQDpgY1Dym5XrwVL9Og5u1HvDDXlMhQ2BVEBQKS2y6plgac8yPwAEhOPFJaCffUuo\nd19IEr+sI6uT3eEUfs0H+ttbNDqgINMfvQzCUiQGDd9dehwEgoPEdfEXqwwAWmbd\n8Oed7TAgw9EdPdwnnB9gLvtX9agqnUhHDUbZFHuH9/MtXrwTpnW8cF3HVBzptcOw\nGJtZY4iV63CRErWPRwJiWR6eyQXDkxUTqMUemTUnJe2Mwg3uMD+sMZNYyI+unnuy\nQ3edv6U5JEXAc0/HdLv76nrAsegJNPs6b4xSAgAeZQKBgQDuSKSsgzA+wV3Mvl7Q\n8NzontA/Qa8aNo8vmJ1mhwzWC4SHAPI3UVsAO9NqU9doQ8Ydols0h1re6iVi7YdM\n6ZE9fUjkjQ4VzuIbkKUe9XkzJNI3bWlK31hXJh0w1QNle6RxXDpGGeZCYkxJMSIN\nZ98DBKLldZHP/gwth0ETOtNpNQKBgQDArwG2Cq4UKpF4BWUnN82eam+FxetZP8Pk\nemqouNHt/+XDY3yddGv0UyEX24dA4A4AH9RdGZF9YFfr/t5zQ3PW8yrYwqV/ufPz\nityT0kXw4qkBrl7wMk+mlltlOeb0Aky1izyR10eRcUwfNFX0xc1RfBYwtA8ip+y8\nXA6Qims8jwKBgHVwQBj2H1UOoFhEix6XV4kenKxQhyh4M2HV6d2aOe1Uh+Cxyq8Q\n3bTjx3LkF4o/vOjmF+VvwI2VARAc2U5C315a3Q4npwWAjVfglkEH4tAeGa1Ps1E/\nep6ZHlHu6lmd8pIcTmw2X5HgOJDqMkpBI1ytcEt/AnpsTzwxKRV9LKzxAoGAWtkp\nAV//u9pmRCSnENqqxCqC8pvi323FOxDNAUhDEug4uOtLciHWVJhtXgZPuzLo5v4a\n7tqDUo3+ZnMBB2+iSpLUfOcpiRNwBkBOyBO4jl8QOI6yjKXsECuMZCnsztfWuzIv\nGMRcJiM5NO1EKeipaeYLwGLlT/3FDPqKk3PwI9kCgYB+sgLn1jmLDsVcRaDPQSMK\njDojzPh6kDrvgMANyWGxg6ZTFSVL9mpT0v3DEdVo3fik+Ny/knlKIeob6iDuv2po\nPX0qqDplSWz4mRluoNUhQrvtm+bkMI6sR78IrSpbLd9jbGrYvOEVK/0nVePxBbAd\nEGAt1xAzq/4xE86qKUDUTg==\n-----END PRIVATE KEY-----\n';


        $url = 'https://fcm.googleapis.com/v1/projects/flutterfirebase-65380/messages:send';

        $postData = [
            "to" => $deviceKey,
            "notification" => [
                "body" => $message,
                "title" => $title
            ]
        ];

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer=' . $serverApiKey
        ];

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }


    public function send(Request $request){
        return response()->json
        ($this->sendNotification (
            $request->device_key,$request->message,$request->title
        ));
    }
}
