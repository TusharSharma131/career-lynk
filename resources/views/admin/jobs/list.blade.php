@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Jobs</li>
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
                       <p class="h2">Jobs</p>
                   </div>
                </div>

                 <div class="card-body card-form shadow mb-4">
                     <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Created By</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                  @if($jobs->isNotEmpty())
                                   @foreach($jobs as $job)
                                    <tr class="active">
                                       <td>{{ $job->id }}</td>
                                       <td>
                                        <p>{{ $job->title }}</p>
                                        <p>{{ $job->applications->count() }}</p>
                                       </td>
                                       <td>
                                          <div class="job-name fw-500">
                                             {{ $job->user->name }}
                                          </div>
                                       </td>
                                       <td>
                                         @if($job->status == 1)
                                          <p class="text-success">Active</p>
                                          @else
                                          <p class="text-danger">Block</p>
                                          @endif
                                       </td>
                                       <td>
                                        {{ \Carbon\Carbon::parse($job->created_at)->format('d M,Y') }}
                                       </td>
                                        <td>
                                            <div class="action-dots  text-center">
                                                <a href="#" class="" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="{{ route('admin.jobs.editJob', $job->id) }}"><i class="fa fa-edit" aria-hidden="true"></i>
                                                         Edit
                                                    </a></li>

                                                    <li><a class="dropdown-item" onclick="deleteJob({{ $job->id }})"><i class="fa fa-trash" aria-hidden="true"></i>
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
                    {{ $jobs->links() }}
                 </div>

            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
 <script type="text/javascript">
    function deleteJob(id){
       if(confirm("Are you sure you want to delete this job?")){

           $.ajax({
             url : "{{ route('admin.jobs.deleteJob') }}",
             type : 'delete',
             data : {id : id},
             dataType : 'json',
             success : function(response){
                window.location.href = "{{ route('admin.jobs.list') }}";
             }
           });
       }
    }
 </script>
@endsection
