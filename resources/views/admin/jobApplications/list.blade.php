@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Job Application</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
              @include('admin.sidebar')
            </div>
            <div class="col-lg-9">
                @include('front.message')
                <div class="card border-0 shadow mb-4">
                   <div class="card-body dashboard text-center">
                       <p class="h2">Job applications</p>
                   </div>
                </div>

                 <div class="card-body card-form shadow mb-4">
                     <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">Title</th>
                                        <th scope="col">User</th>
                                        <th scope="col">Employer</th>
                                        <th scope="col">Applied Date</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                  @if($applications->isNotEmpty())
                                   @foreach($applications as $application)
                                    <tr class="active">
                                       <td>
                                        <p>{{ $application->job->title }}</p>
                                       </td>
                                       <td>
                                          <div class="application-name fw-500">
                                             {{ $application->user->name }}
                                          </div>
                                       </td>
                                       <td>{{ $application->employer->name }}</td>
                                       <td>
                                        {{ \Carbon\Carbon::parse($application->applied_date)->format('d M,Y') }}
                                       </td>
                                        <td>
                                            <div class="action-dots  text-center">
                                                <a href="#" class="" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" onclick="deleteJobApplication({{ $application->id }})"><i class="fa fa-trash" aria-hidden="true"></i>
                                                        Delete
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                   @endforeach
                                  @endif
                                </tbody>
                            </table>
                     </div>
                 </div>
                 <div>
                    {{ $applications->links() }}
                 </div>

            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
 <script type="text/javascript">
    function deleteJobApplication(id){
       if(confirm("Are you sure you want to delete this job Application?")){

           $.ajax({
             url : "{{ route('admin.jobApplications.deleteJobApplication') }}",
             type : 'delete',
             data : {id : id},
             dataType : 'json',
             success : function(response){
                window.location.href = "{{ route('admin.jobApplications.list') }}";
             }
           });
       }
    }
 </script>
@endsection

