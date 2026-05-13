<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
  public function index(){
   $applications = JobApplication::orderBy('created_at', 'DESC')
   ->with('job', 'user', 'employer')
   ->paginate(10);
   return view('admin.jobApplications.list',[
    'applications' => $applications
   ]);
  }

  public function deleteJobApplication(Request $request){
    $id = $request->id;
    $jobApplication = JobApplication::find($id);

    if($jobApplication == null){
     session('error', 'Either job application deleted or not found');
     return response()->json([
       'status' => false
     ]);
    }

    $jobApplication->delete();
    session()->flash('success', 'Job application deleted successfully!');
    return response()->json([
     'status' => true
    ]);
  }
}
