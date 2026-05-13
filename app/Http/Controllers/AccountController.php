<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Job;
use App\Models\JobType;
use App\Models\User;
use App\Models\savedJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordEmail;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function registration(){
      return view('front.account.registration');
    }

    public function processRegistration(Request $request){
       $validator = Validator::make($request->all(), [
         'name' => 'required|min:3',
         'email' => 'required|email|unique:users,email',
         'password' => 'required|min:5|same:confirm_password',
         'confirm_password' => 'required'
       ]);

       if($validator->passes()){
         $user = new User();
         $user->name = $request->name;
         $user->email = $request->email;
         $user->password = Hash::make($request->password);
         $user->save();

         session()->flash('success', 'You have registered successfully!');

         return response()->json([
            'status' => true,
            'errors' => []
         ]);
       }else{
         return response()->json([
            'status' => false,
            'errors' => $validator->errors()
         ]);
       }
    }

    public function login(){
      return view('front.account.login');
    }

    public function authenticate(Request $request){
        $validator = Validator::make($request->all(), [
          'email' => 'required|email',
          'password' => 'required'
        ]);

        if($validator->passes()){
           if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
             return redirect()->route('front.account.profile')->with('success', 'You have logged in successfully!');
           }else{
            return redirect()->route('front.account.login')->with('error', 'Either email/password is incorrect');
           }
        }else{
          return redirect()->route('front.account.login')
          ->withErrors($validator)
          ->withInput($request->only('email'));
        }
    }

    public function profile(){
      $id = Auth::user()->id;
      $user = User::where('id', $id)->first();
      return view('front.account.profile', [
        'user' => $user
      ]);
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('front.account.login');
    }

    public function updateProfile(Request $request){
       $id = Auth::user()->id;
       $validator = Validator::make($request->all(), [
        'name' => 'required|min:5|max:20',
        'email' => 'required|unique:users,email,'.$id.',id'
       ]);

       if($validator->passes()){
          $user =  User::find($id);
          $user->name = $request->name;
          $user->email = $request->email;
          $user->designation = $request->designation;
          $user->mobile = $request->mobile;
          $user->save();

          session()->flash('success', 'Profile updated successfully!');

          return response()->json([
            'status' => true,
            'errors' => []
          ]);
       }else{
         return response()->json([
            'status' => false,
            'errors' => $validator->errors(),
         ]);
       }
    }

    public function updateProfilePic(Request $request){
      $id = Auth::user()->id;
      $validator = Validator::make($request->all(), [
        'image' => 'required|image'
      ]);

      if($validator->passes()){
        $image = $request->image;
        $ext = $image->getClientOriginalExtension();
        $imageName = $id.'-'.time().'.'.$ext;
        $image->move(public_path('/profile_pic/'), $imageName);

        $sourcePath = public_path('/profile_pic/'. $imageName);

         // Create thumbnail
        if(!file_exists(public_path('profile_pic/thumb/'))){
            mkdir(public_path('profile_pic/thumb/'), 0777, true);
        }

        Image::make($sourcePath)
               ->fit(150, 150)
               ->save(public_path('profile_pic/thumb/'.$imageName));

        File::delete(public_path('/profile_pic/thumb/'.Auth::user()->image));
        File::delete(public_path('/profile_pic/'.Auth::user()->image));

        User::where('id', $id)->update(['image' => $imageName]);

        session()->flash('success', 'Profile pic updated!');

        return response()->json([
          'status' => true,
          'errors' => []
        ]);
      }else{
        return response()->json([
          'status' => false,
          'errors' => $validator->errors(),
        ]);
      }
    }

    public function createJob(){
      $categories = Category::orderBy('name', 'ASC')->where('status', 1)->get();
      $jobTypes = JobType::orderBy('name', 'ASC')->where('status', 1)->get();

      return view('front.account.job.create', [
        'categories' => $categories,
        'jobTypes' => $jobTypes
      ]);
    }

    public function myJobs(){
      $jobs = Job::orderBy('title', 'ASC')->where('user_id', Auth::user()->id)->with('jobType')->paginate(10);
      return view('front.account.job.myJobs', [
        'jobs' => $jobs
      ]);
    }

    public function saveJob(Request $request){

      $rules = [
         'title' => 'required|min:5|max:200',
         'category' => 'required',
         'job_type' => 'required',
         'vacancy' => 'required|integer',
         'location' => 'required',
         'description' => 'required',
         'experience' => 'required',
         'company_name' => 'required|min:3|max:50'
      ];

      $validator = Validator::make($request->all(), $rules);

      if($validator->passes()){
        $job = new Job();
        $job->title = $request->title;
        $job->category_id = $request->category;
        $job->job_type_id = $request->job_type;
        $job->user_id = Auth::user()->id;
        $job->vacancy = $request->vacancy;
        $job->salary = $request->salary;
        $job->location = $request->location;
        $job->description = $request->description;
        $job->benefits = $request->benefits;
        $job->responsibility = $request->responsibility;
        $job->qualifications = $request->qualifications;
        $job->keywords = $request->keywords;
        $job->experience = $request->experience;
        $job->company_name = $request->company_name;
        $job->company_location = $request->company_location;
        $job->company_website = $request->company_website;
        $job->save();

        session()->flash('success', 'Job created successfully!');
        return response()->json([
          'status' => true,
          'errors' => []
        ]);
      }else{
        return response()->json([
          'status' => false,
          'errors' => $validator->errors()
        ]);
      }
    }

    public function editJob(Request $request, $id){
        $categories = Category::orderBy('name', 'ASC')->where('status', 1)->get();
        $jobTypes = JobType::orderBy('name', 'ASC')->where('status', 1)->get();
        $job = Job::where([
            'user_id' => Auth::user()->id,
            'id' => $id,
            ])->first();

        if($job == null){
          abort(404);
        }
        return view('front.account.job.edit',[
         'categories' => $categories,
         'jobTypes' => $jobTypes,
         'job' => $job
        ]);
    }

    public function updateJob(Request $request, $id){
      $job = Job::find($id);

      $rules = [
         'title' => 'required|min:5|max:200',
         'category' => 'required',
         'job_type' => 'required',
         'vacancy' => 'required|integer',
         'location' => 'required',
         'description' => 'required',
         'experience' => 'required',
         'company_name' => 'required|min:3|max:50'
      ];

      $validator = Validator::make($request->all(), $rules);

      if($validator->passes()){
        $job->title = $request->title;
        $job->category_id = $request->category;
        $job->job_type_id = $request->job_type;
        $job->user_id = Auth::user()->id;
        $job->vacancy = $request->vacancy;
        $job->salary = $request->salary;
        $job->location = $request->location;
        $job->description = $request->description;
        $job->benefits = $request->benefits;
        $job->responsibility = $request->responsibility;
        $job->qualifications = $request->qualifications;
        $job->keywords = $request->keywords;
        $job->experience = $request->experience;
        $job->company_name = $request->company_name;
        $job->company_location = $request->company_location;
        $job->company_website = $request->company_website;
        $job->save();

        session()->flash('success', 'Job updated successfully!');
        return response()->json([
          'status' => true,
          'errors' => []
        ]);
      }else{
        return response()->json([
          'status' => false,
          'errors' => $validator->errors()
        ]);
      }
    }

    public function deleteJob(Request $request){
       $job = Job::where([
        'user_id' => Auth::user()->id,
        'id' => $request->id
       ])->first();

       if($job == null){
         session()->flash('error', 'Either job deleted or not found');

         return response()->json([
            'status' => true
         ]);
        }
         $job->delete();

         session()->flash('success', 'Job deleted successfully!');

         return response()->json([
            'status' => true
         ]);
    }

    public function savedJobs(){
      $savedJobs = savedJob::where([
        'user_id' => Auth::user()->id
      ])->with(['job', 'job.jobType', 'job.applications'])
      ->orderBy('created_at', 'DESC')->paginate(10);

      return view('front.account.job.savedJobs', [
        'savedJobs' => $savedJobs
      ]);
    }

    public function removeSavedJobs(Request $request){
      $savedJob = savedJob::where([
        'user_id' => Auth::user()->id,
        'id' => $request->id
      ])->first();

      if($savedJob == null){
        $message = 'Saved job not found!';

        session()->flash('error', $message);
        return response()->json([
         'status' => false,
         'message' => $message
        ]);
      }

      $savedJob->delete();

      $message = 'Saved Job deleted successfully!';
      session()->flash('success', $message);
      return response()->json([
        'status' => true,
        'message' => $message
      ]);
    }

    public function updatePassword(Request $request){
    $id = Auth::user()->id;

    $validator = Validator::make($request->all(),[
        'old_password' => 'required',
        'new_password' => 'required|min:5|max:15',
        'confirm_password' => 'required|same:new_password'
    ]);

    if($validator->fails()){
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Fix: check old password and return proper error
    if(!Hash::check($request->old_password, Auth::user()->password)){
        session()->flash('error', 'Your old password is incorrect');
        return response()->json([
            'status' => false,
            'errors' => ['old_password' => 'Your old password is incorrect']
        ]);
    }

    $user = User::find($id);
    $user->password = Hash::make($request->new_password);
    $user->save();

      session()->flash('success', 'Password updated successfully!');
      return response()->json([
          'status' => true,
          'errors' => []
      ]);
    }

    public function forgotPassword(){
      return view('front.account.forgot-password');
    }

   public function processForgotPassword(Request $request)
    {
       $validator = Validator::make($request->all(), [
           'email' => 'required|email|exists:users,email'
       ]);

       if ($validator->fails()) {
           return redirect()->route('front.account.forgotPassword')
               ->withInput()
               ->withErrors($validator);
       }

       // Generate token
       $token = Str::random(60);

       // Save token (replace old one)
       DB::table('password_reset_tokens')->updateOrInsert(
           ['email' => $request->email],
           [
               'token' => $token,
               'created_at' => now()
           ]
       );

       // Get user
       $user = User::where('email', $request->email)->first();

       // Reset link
       $resetLink = route('front.account.resetPassword', $token);

       // Send mail
       Mail::to($request->email)->send(
           new ResetPasswordEmail([
               'user' => $user,
               'resetLink' => $resetLink,
               'subject' => 'Password Reset Request'
           ])
       );

       return redirect()->route('front.account.forgotPassword')
        ->with('success', 'Reset password email has been sent to your inbox');
   }

    public function resetPassword($tokenString){

       $token = DB::table('password_reset_tokens')
           ->where('token', $tokenString)
           ->first();

       if($token == null){
           return redirect()->route('front.account.forgotPassword')
               ->with('error', 'Invalid token');
       }

       return view('front.account.reset-password', [
           'tokenString' => $tokenString
       ]);
    }

   public function processResetPassword(Request $request){

      $tokenData = DB::table('password_reset_tokens')
          ->where('token', $request->token)
          ->first();

      if($tokenData == null){
          return redirect()->route('front.account.forgotPassword')
              ->with('error', 'Invalid Token');
      }

      $validator = Validator::make($request->all(), [
          'new_password' => 'required|min:5',
          'confirm_password' => 'required|same:new_password'
      ]);

      if($validator->fails()){
          return redirect()
              ->route('front.account.resetPassword', $request->token)
              ->withErrors($validator);
      }

      User::where('email', $tokenData->email)->update([
          'password' => Hash::make($request->new_password)
      ]);

      // IMPORTANT: delete token after use
      DB::table('password_reset_tokens')
          ->where('email', $tokenData->email)
          ->delete();

      return redirect()->route('front.account.login')
        ->with('success', 'You have successfully changed your password');
    }
}
