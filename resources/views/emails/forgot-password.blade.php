<div style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">
  <div style="max-width:600px; margin:auto; background:#ffffff; padding:25px; border-radius:8px;">

    <h2 style="color:#333;">Reset Your Password</h2>

    <p>Hi {{ $mailData['user']->name }},</p>

    <p>We received a request to reset your password.</p>

    <p>Click the button below to reset your password:</p>

    <div style="margin:20px 0;">
      <a href="{{ $mailData['resetLink'] }}"
         style="padding:12px 20px; background:#007bff; color:#ffffff; text-decoration:none; border-radius:5px;">
         Reset Password
      </a>
    </div>

    <p>If you did not request a password reset, please ignore this email.</p>

    <p>This link will expire in <strong>60 minutes</strong>.</p>

    <hr>

    <p style="font-size:12px; color:#777;">
      If the button doesn't work, copy and paste this link into your browser:
    </p>

    <p style="font-size:12px; color:#555;">
      {{ $mailData['resetLink'] }}
    </p>

    <p style="margin-top:20px;">Thanks,<br><strong>Job Portal Team</strong></p>

  </div>
</div>
