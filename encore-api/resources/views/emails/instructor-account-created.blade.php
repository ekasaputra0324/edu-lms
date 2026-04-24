<x-mail::message>
<div style="text-align: center; margin-bottom: 30px;">
    <img src="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595" 
         alt="Encore Creative Center Logo" 
         style="max-width: 200px; height: auto; border-radius: 8px;">
</div>

# Welcome to Encore Creative Center!

Hello **{{ $user->name }}**,

Your instructor account has been successfully created by the administration team. You can now access the instructor portal to manage your classes, students, and teaching activities.

## Your Account Details:
- **Email:** {{ $user->email }}
- **Temporary Password:** `{{ $password }}`

<x-mail::panel>
**⚠️ IMPORTANT SECURITY NOTICE:**

For your security, you will be **required to change this password** when you first log in. Please keep this email safe until you've changed your password.

This temporary password is only valid for your first login.
</x-mail::panel>

<x-mail::button :url="$loginUrl">
Login to Instructor Portal
</x-mail::button>

## What you can do in the portal:
- View and manage your assigned classes
- Track student progress and attendance
- Log your teaching hours
- Communicate with students and parents
- Access teaching materials and resources
- Submit timesheets and activity reports

If you have any questions or need assistance getting started, please contact the administration team.

Best regards,<br>
**Encore Creative Center Team**

---
<small>This is an automated message. Please do not reply to this email.</small>
</x-mail::message>
