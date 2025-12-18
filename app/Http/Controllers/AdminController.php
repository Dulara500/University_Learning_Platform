<?php

namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function studetails(){
        return view('admin.student');
    }
    public function addcourse(){
        return view('admin.addcourses');
    }
    public function viewcourse(){
        $course = Course::all();
        return view('admin.viewcourse',compact('course'));
    }
    public function postaddcourse(REQUEST $request){
        $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'image'=>'required|image|mimes:png,jpg,jpeg,gif|max:2048',
        ]);
        $course = new Course();
        $course->title = $request->title;
        $course->description = $request->description;
        $image = $request->image;
        if($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $course->image=$imagename;
        }
        $course->save();
        if($image && $course->save()){
            $request->image->move('images',$imagename);
        }
        return redirect()->route('viewcourse')->with('course_message','Course added successfully!');
    }
}
