<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentAddRequest;
use App\Models\Students;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class StudentsController extends Controller
{
    public function index(Request $request) {
        //$students = Students::all();
        $students = Students::when($request->search, function($query) use ($request){
            return $query->whereAny([
                'name',
                'age',
                'email',
                'date_of_birth',
                'score',
                'gender'
            ], 'like' , '% ' .  $request->search . '%');
        })->paginate(10);
        return view('home.student', compact('students'));
    }

    public function create(StudentAddRequest $request) {

        /* $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|unique:students,email',
            'age' => 'required|integer|min:1|max:100',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:m,f',
            'score' => 'required|integer|min:0|max:30'
        ], [
            'name.required' => "Please input the student name ..."
        ]); */

        $imagePath = null;

        if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('photos', 'public');
        }

        $student = new Students();

        $student->name = $request->name;
        $student->email = $request->email;
        $student->age = $request->age;
        $student->date_of_birth = $request->date_of_birth;
        $student->gender = $request->gender;
        $student->score = $request->score;
        $student->image = $imagePath;

        $student->save();

        return redirect('student');
    }

    public function update(Request $request, $id) {
        $student = Students::findOrFail($id);

        Gate::authorize('edit-student', $student);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->age = $request->age;
        $student->date_of_birth = $request->date_of_birth;
        $student->gender = $request->gender;
        $student->score = $request->score;

        $student->update();

        return redirect('student');
    }

    public function destroy(Request $request, $id) {
        $student = Students::findOrFail($id);


        if($student->image) {
            Storage::disk('public')->delete($student->image);
        }

        $student->delete();

        return redirect('student');
    }

    public function edit($id) {
        $student = Students::findOrFail($id);

        //Gate::authorize('edit-student', $student);
        Gate::authorize('update', $student);

        return view('home.editStudent', compact('student'));
    }

    //Query builder
    // public function addData() {
    //     DB::table('students')->insert([
    //         "name" => "tester",
    //         "email" => "tester@gmail.com",
    //         "age" => 15,
    //         "date_of_birth" => "2010-05-10",
    //         "gender" => "m"
    //     ]);

    //     return response()->json([
    //         "message" => "Added successfully"
    //     ]);
    // }

    // public function getData() {
    //     $items = DB::table('students')
    //     ->select('id', 'name')
    //     ->where('id' , 5)
    //     ->first();

    //   onlyTrashed()
    //   withTrashed()->get()
    //   withTrashed()->find(1)->restore()

    //     return $items;
    // }

    // public function updateData() {
    //     DB::table('students')->where('id', 5)->update([
    //         "name" => "Updated Name"
    //     ]);

    //     return "Name updated successfully";
    // }

    public function deleteData() {
        Students::findOrFail(1)->delete();
        //Students::find(1)->forceDelete();

        return response()->json([
            "message" => "Deleted successfully"
        ]);
    }

    public function whereConditions() {
        $items = Students::where('age', '>', 18)
                            ->where(function($query) {
                                $query->where('age', '<', 20)
                                        ->orWhere('age', '>', 30);
                            })
                            ->get();

        //$items = Students::whereBetween('age', [18,25])->get();
        //$items = Students::whereNotBetween('age', [18,25])->get();

        //$items = Students::whereIn('id', [1,2,3,4,5])->get();

        //$items = Students::whereAny(['age','score'], '=', 25)->get();
        //$items = Students::whereAll(['age','score','id'], 25)->get();

        return $items;
    }

    public function queryScope() {
        $items = Students::male()->get();

        return $items;
    }



}
