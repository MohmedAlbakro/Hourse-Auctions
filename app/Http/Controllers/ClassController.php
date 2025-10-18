<?php

namespace App\Http\Controllers;

use App\Events\Clubs;
use App\Models\CLUB\Clas;
use App\Models\CLUB\Course;
use App\Models\CLUB\Equestrian_club;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Stmt\Echo_;

class ClassController extends Controller
{

    public function createClass(Request $request){

        $validate = Validator::make($request->all(), [

            'start' => 'required',
            'end' => 'required',
            'price' => 'required',
            'class' => 'required',
            'capacity' => 'required',
            'course_id' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json([
                'message' => 'Validation Error!',
                'data' => $validate->errors(),
                'status' => false
            ]);
        }
        $start = Carbon::parse($request->start);
        $end = Carbon::parse($request->end);

        $inclusionS = Clas::where('course_id',$request->course_id)
            ->get(['start','end','course_id']);

        foreach ($inclusionS as $id){
            $id->course_id = Course::where('id',$id->course_id)->first()->description;
            $id->start = Carbon::parse($id->start)->format("H:i");
            $id->end = Carbon::parse($id->end)->format("H:i");
            $start = Carbon::parse($start)->format("H:i");
            $end = Carbon::parse($end)->format("H:i");

            if($start <= $id->start && $id->start < $end){
                return response()->json(["التضارب : ",
                     "course : "=>$id->course_id,
                     "start : "=>$id->start,
                     "end : "=>$id->end]);
            }
            if($start < $id->end && $id->end <= $end){
                return response()->json(["التضارب : ",
                    "course : "=>$id->course_id,
                    "start : "=>$id->start,
                    "end : "=>$id->end]);
            }
        }
        $clas = Clas::create([
            'class' => $request->class,
            'capacity' => $request->capacity,
            'price' => $request->price,
            'start' => $start,
            'end' => $end,
            'course_id' => $request->course_id,
            'counter' => 0,
            'status' => 0,
        ]);

        $response = [
            'message' => '$class is created successfully.',
            'course' => $clas,
            'status' => true
        ];
        $message = 'one class have been added';
        broadcast(new \App\Events\Clas($message));
        return response()->json($response);

    }



    public function editClass($class_id,Request $request){

        $clas = Clas::where('id',$class_id)->first();
        $attributes = array_filter($request->all(),function ($value){
            return !is_null($value);
        });
        $clas -> update($attributes);
        $clas = Clas::where('id',$class_id)->first();
        $response = [
            'message' => '$class is updated successfully.',
            'course' => $clas,
            'status' => true
        ];
        $message = 'one class have been updated';
        broadcast(new \App\Events\Clas($message));
        return response()->json($response);

    }


    public function getCourseClasses ($course_id){

        $classes = Clas::where('course_id',$course_id)->get();
        if($classes){
              forEach($classes as $cla){
                  if($cla->status == 0){
                      $cla->status = 'شغال';
                  }else{
                      $cla->status = 'مليان';
                  }
              }
            $response = [
                'message' => 'classes found : ',
                'classes' => $classes,
                'status' => true
            ];
            return $response;
        } else{
            $response = [
                'message' => 'no classes for you.',
                'status' => false
            ];
            return $response;
        }

    }
    public function getCourse_NONavailable_time ($course_id){

        $classes = Clas::where('course_id',$course_id)->get(['start','end']);
        if($classes){

            $response = [
                'message' => 'classes found : ',
                'classes' => $classes,
                'status' => true
            ];
            return $response;
        } else{
            $response = [
                'message' => 'no classes for you.',
                'status' => false
            ];
            return $response;
        }

    }

    public function deleteClass ($id){

        $clas = Clas::where('id',$id)->first();
        if($clas) {
            $clas->delete();
            $response = [
                'message' => 'the class was removed successfully.',
                'status' => true
            ];
            $message = 'one class have been deleted';
            broadcast(new \App\Events\Clas($message));
            return $response;}
        else {
            $response = [
                'message' => 'class does not exist.',
                'status' => false
            ];
            return $response;
        }

    }

}
