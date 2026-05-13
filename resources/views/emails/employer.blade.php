<div style="font-family: Arial; background:#f4f4f4; padding:20px;">
  <div style="max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:8px;">

    <h2>New Job Application</h2>

    <p>Hello,</p>

    <p>A new applicant has applied for your job:</p>

    <p><strong>Job Title:</strong> {{ $job->title }}</p>
    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>

    <p>Please login to your dashboard to review.</p>

    <a href="{{ url('/admin/jobs') }}"
       style="padding:10px 15px; background:#007bff; color:#fff; text-decoration:none;">
       View Applications
    </a>

    <hr>
    <p style="font-size:12px; color:#777;">This is an automated email.</p>
  </div>
</div>
