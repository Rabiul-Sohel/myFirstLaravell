<?php

namespace App\Http\Controllers;

use App\Models\Teachers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    //
    public function create()
    {
        return view('create');
    }
    public function ourFileStore(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required  ',
            'description' => 'required | max: 255',
            'image' => 'nullable | mimes: jpeg,jpg,png,PNG '
        ]);
        // $name = $request->input('name');
        // upload photo
        $imageName = null;
        if (isset($request->image)) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }


        // post teacher
        $teacher = new Teachers;
        $teacher->name = $request->name;
        $teacher->email = $request->email;
        $teacher->description = $request->description;
        $teacher->image = $imageName;
        $teacher->save();

        return redirect()->route('Home')->with('success', 'Item successfully created!');
    }

    public function editData($id)
    {
        $teacher = Teachers::find($id);



        return view('editTeacher', ['singleTeacher' => $teacher]);
    }


    // teacher data update 
    public function updateTeacheerData($id, Request $request)
    {
        $teacher = Teachers::find($id);
        $request->validate([
            'name' => 'required',
            'email' => 'required  ',
            'description' => 'required | max: 255',
            'image' => 'nullable | mimes: jpeg,jpg,png,PNG '
        ]);

        // $imageName = null;


        $teacher->name = $request->name;
        $teacher->email = $request->email;
        $teacher->description = $request->description;

        if (isset($request->image)) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $teacher->image = $imageName;
        }

        $teacher->save();



        return redirect()->route('Home')->with('success', 'Teacher update successfully');
    }

    // delet teacher data
    public function deleteTeacherData($id){
        $teacher = Teachers::find($id);
        $teacher->delete();
        flash()->success('Teacher deleted successfully');
        return redirect()-> route('Home');
    }
}
