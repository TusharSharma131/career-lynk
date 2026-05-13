<div style="font-family: Arial; background:#f4f4f4; padding:20px;">
  <div style="max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:8px;">

    <h2 style="color:green;">Application Submitted 🎉</h2>

    <p>Hi {{ $user->name }},</p>

    <p>You have successfully applied for:</p>

    <p><strong>{{ $job->title }}</strong></p>

    <p>We will notify you once there is an update.</p>

    <a href="{{ url('/jobs') }}"
       style="padding:10px 15px; background:green; color:#fff; text-decoration:none;">
       Browse Jobs
    </a>

    <hr>
    <p style="font-size:12px; color:#777;">This is an automated email.</p>
  </div>
</div>
