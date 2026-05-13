@extends('front.layouts.app')

@section('main')
 <section class="section-4 bg-2">
    <div class="container pt-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('front.jobs') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Back to Jobs</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container job_details_area">
        <div class="row pb-5">
            <div class="col-md-8">
                 @include('front.message')
                <div class="card shadow border-0">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">

                                <div class="jobs_conetent">
                                    <a href="#">
                                        <h4>{{ $job->title }}</h4>
                                    </a>
                                    <div class="links_locat d-flex align-items-center">
                                        <div class="location">
                                            <p> <i class="fa fa-map-marker"></i> {{ $job->location }}</p>
                                        </div>
                                        <div class="location">
                                            <p> <i class="fa fa-clock-o"></i> {{ $job->jobType->name }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="jobs_right">
                                <div class="apply_now {{ ($count == 1) ? 'saved-job' : '' }}">
                                    <a class="heart_mark" href="javascript:void(0)" onclick="saveJob({{ $job->id }})"> <i class="fa {{ $count ? 'fa-heart' : 'fa-heart-o' }}" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="descript_wrap white-bg">
                        <div class="single_wrap">
                            <h4>Job description</h4>
                            <p>{{ strip_tags($job->description) }}</p>
                        </div>
                        @if(!empty($job->responsibility))
                           <div class="single_wrap">
                               <h4>Responsibility</h4>
                               <ul>
                                   {!! nl2br($job->responsibility) !!}
                               </ul>
                           </div>
                        @endif

                        @if(!empty($job->qualifications))
                          <div class="single_wrap">
                              <h4>Qualifications</h4>
                              <ul>
                                  {!! nl2br($job->qualifications) !!}
                              </ul>
                          </div>
                        @endif

                        @if(!empty($job->benefits))
                          <div class="single_wrap">
                              <h4>Benefits</h4>
                              <p>{!! nl2br($job->benefits) !!}</p>
                          </div>
                        @endif
                        <div class="border-bottom"></div>
                        <div class="pt-3 text-end">
                            @if(Auth::check())
                            <a href="" class="btn btn-secondary" onclick="saveJob({{ $job->id }})">
                                {{ $count ? 'Unsave' : 'Save' }}
                            </a>
                            @else
                            <a href="javascript:void(0);" class="btn btn-secondary disabled">
                             Login to save
                            </a>
                            @endif
                            @if(Auth::check())
                               @if($applied)
                                <a class="btn btn-primary disabled">
                                    Applied
                                </a>
                               @else
                                <a onclick="applyJob({{ $job->id }})" class="btn btn-primary">Apply</a>
                               @endif
                            @else
                            <a href="javascript:void(0);" class="btn btn-primary disabled">
                              Login to apply
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card shadow border-0 mt-5">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">

                                <div class="jobs_conetent">
                                    <a href="#">
                                        <h4>Applicants</h4>
                                    </a>

                                </div>
                            </div>
                            <div class="jobs_right"></div>
                        </div>
                    </div>
                    <div class="descript_wrap white-bg">
                      <table class="table table-striped">
                         <tr>
                           <th>Name</th>
                           <th>Email</th>
                           <th>Mobile</th>
                           <th>Applied Date</th>
                         </tr>

                        @auth
                          @if(Auth::user()->role === 'admin')

                              @if($applications->isNotEmpty())
                                  @foreach($applications as $application)
                                  <tr>
                                      <td>{{ $application->user->name }}</td>
                                      <td>{{ $application->user->email }}</td>
                                      <td>{{ $application->user->mobile }}</td>
                                      <td>
                                          {{ \Carbon\Carbon::parse($application->applied_date)->format('d M,Y') }}
                                      </td>
                                  </tr>
                                  @endforeach
                              @else
                                  <tr class="text-center">
                                      <td colspan='4'>Applicants not found</td>
                                  </tr>
                              @endif

                          @else
                              <tr class="text-center">
                                  <td colspan="4">You are not allowed to see applicants</td>
                              </tr>
                          @endif
                        @endauth

                        @guest
                        <tr class="text-center">
                            <td colspan="4">Please login to continue</td>
                        </tr>
                        @endguest
                      </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Job Summery</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Published on: <span>{{ \Carbon\Carbon::parse($job->created_at)->format('d M, Y') }}</span></li>
                                <li>Vacancy: <span>{{ $job->vacancy }}</span></li>
                                <li>Salary: <span>{{ $job->salary }}</span></li>
                                <li>Location: <span>{{ $job->location }}</span></li>
                                <li>Job Nature: <span>{{ $job->jobType->name }}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card shadow border-0 my-4">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Company Details</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Name: <span>{{ $job->company_name }}</span></li>
                                <li>Location: <span>{{ $job->company_location }}</span></li>
                                <li>Website: <span>{{ $job->company_website }}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script type="text/javascript">
    function applyJob(id){
       if(confirm("Are you sure you want to apply for this job?")){

           $.ajax({
             url : "{{ route('front.applyJob') }}",
             type : 'post',
             data : {id : id},
             dataType : 'json',
             success : function(response){
                window.location.href = '{{ url()->current() }}';
             }
           });
       }
    }

    function saveJob($id){
    $.ajax({
      url : "{{ route('saveJob') }}",
      type : 'post',
      data : {id : $id},
      dataType : 'json',
      success : function(response){
        window.location.href = '{{ url()->current() }}';
      }
    });
  }
 </script>
@endsection

