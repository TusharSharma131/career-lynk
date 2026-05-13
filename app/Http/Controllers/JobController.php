<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobType;
use App\Models\User;
use App\Models\savedJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmployerJobNotification;
use App\Mail\UserJobNotification;
 use Illuminate\Support\Facades\Log;

class JobController extends Controller
{
    public function index(Request $request){
      $categories = Category::where('status', 1)->orderBy('name', 'ASC')->get();
      $jobTypes = JobType::where('status', 1)->orderBy('name', 'ASC')->get();
      $jobs = Job::where('status', 1);

      //search using keyword
      if(!empty($request->keyword)){
        $jobs = $jobs->where(function($query) use($request){
        $query->orWhere('title', 'like', '%'.$request->keyword.'%');
        $query->orWhere('keywords', 'like', '%'.$request->keyword.'%'); // DB column
       });
      }
       //search using location
       if(!empty($request->location)){
        $jobs = $jobs->where('location', $request->location);
       }

       //search using category
       if(!empty($request->category)){
        $jobs = $jobs->where('category_id', $request->category);
       }

       //search using jobType
       $jobTypeArray = [];
       if(!empty($request->jobType)){
        $jobTypeArray = explode(',' , $request->jobType);
        $jobs = $jobs->whereIn('job_type_id', $jobTypeArray);
       }

       //search using experience
       if(!empty($request->experience)){
         $jobs = $jobs->where('experience', $request->experience);
       }

       $jobs = $jobs->with(['jobType', 'category']);

       //sort the jobs
       if($request->sort == '0'){
         $jobs = $jobs->orderBy('created_at', 'ASC');
       }else{
         $jobs = $jobs->orderBy('created_at', 'DESC');
       }
       $jobs = $jobs->paginate(9);

      return view('front.jobs', [
        'categories' => $categories,
        'jobTypes' => $jobTypes,
        'jobs' => $jobs,
        'jobTypeArray' => $jobTypeArray
      ]);
    }

    public function jobDetail(Request $request){
     $id = $request->id;
     $job = Job::find($id);

     // Only admin gets data, others get empty COLLECTION (not array)
      $applications = collect();

      if(Auth::check() && Auth::user()->role === 'admin'){
          $applications = JobApplication::where('job_id', $id)->with('user')->get();
      }

      $count = 0;
      $applied = 0;

     if(Auth::check()){
        $count = SavedJob::where([
            'user_id' => Auth::user()->id,
            'job_id' => $id
        ])->count();

        $applied = JobApplication::where([
            'user_id' => Auth::user()->id,
            'job_id' => $id
        ])->count();
     }

      return view('front.jobDetail', [
        'job' => $job,
        'count' => $count,
        'applied' => $applied,
        'applications' => $applications
      ]);
    }

    public function applyJob(Request $request){
      $id = $request->id;
      $job = Job::find($id);

      if($job == null){

        $message = 'Job does not exist';
        session()->flash('error', $message);

        return response()->json([
            'status' => false,
            'message' => $message
        ]);
      }

      $employer_id = $job->user_id;
      if($employer_id == Auth::user()->id){
        $message = 'You cannot apply on your own job';

        session()->flash('error', $message);

        return response()->json([
            'status' => false,
            'message' => $message
        ]);
      }

      $jobApplicationCount = JobApplication::where([
        'user_id' => Auth::user()->id,
        'job_id' => $id
      ])->count();

      if($jobApplicationCount > 0){
        $message = 'You already applied on this job';
        session()->flash('error', $message);

        return response()->json([
          'status' => false,
          'message' => $message
        ]);
      }

      $jobApplication = new JobApplication();
      $jobApplication->job_id = $id;
      $jobApplication->user_id = Auth::user()->id;
      $jobApplication->employer_id = $employer_id;
      $jobApplication->save();

      // Mail logic starts here
       $user = Auth::user();
       $employer = User::find($employer_id);

       // Send to Employer
       try {
           if ($employer && $employer->email) {
               Mail::to($employer->email)
                   ->send(new EmployerJobNotification($job, $user));
           }
       } catch (\Exception $e) {
           Log::error('Employer Mail Error: ' . $e->getMessage());
       }

        //  // Send to Applicant
        //  try {
        //      if ($user && $user->email) {
        //          Mail::to($user->email)
        //              ->send(new UserJobNotification($job, $user));
        //      }
        //  } catch (\Exception $e) {
        //      Log::error('User Mail Error: ' . $e->getMessage());
        //  }

      $message = 'You have successfully applied on the job';
      session()->flash('success', $message);

      return response()->json([
        'status' => true,
        'message' => $message
      ]);
    }

    public function myJobApplication(){

      $jobApplications = JobApplication::where('user_id', Auth::user()->id)
      ->with('job', 'job.jobType', 'job.applications')->paginate(10);
      return view('front.account.job.myJobApplication',[
        'jobApplications' => $jobApplications
      ]);
    }

    public function removeJobApplication(Request $request){
      $jobApplication = JobApplication::where([
        'user_id' => Auth::user()->id,
        'id' => $request->id
      ])->first();

      if($jobApplication == null){
        $message = 'JobApplication not found!';

        session()->flash('error', $message);
        return response()->json([
         'status' => false,
         'message' => $message
        ]);
      }

      $jobApplication->delete();

      $message = 'JobApplication deleted successfully!';
      session()->flash('success', $message);
      return response()->json([
        'status' => true,
        'message' => $message
      ]);
    }

    public function saveJob(Request $request){
      $id = $request->id;
      $job = Job::find($id);

      if($job == null){
        $message = 'Job not found!';
        session()->flash('error', $message);
        return response()->json([
          'status' => false,
          'message' => $message
        ]);
      }

      //firstly check job is saved or not
      $savedJob = savedJob::where([
        'user_id' => Auth::user()->id,
        'job_id' => $request->id
      ])->first();

      //if saved then unsave on user click
       if($savedJob){
         $savedJob->delete();

         session()->flash('success', 'Job unsave successfully!');
         return response()->json([
          'status' => true
         ]);
       }
       $savedJob = new savedJob();
       $savedJob->job_id = $request->id;
       $savedJob->user_id = Auth::user()->id;
       $savedJob->save();

       $message = 'You have successfully saved this job!';
       session()->flash('success', $message);
       return response()->json([
        'status' => true,
        'message' => $message
       ]);
    }

}

