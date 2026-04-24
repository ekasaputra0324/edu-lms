<?php
// routes/channels.php (UPDATE existing file)

use Illuminate\Support\Facades\Broadcast;
use App\Models\Classes;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Chat Channels
Broadcast::channel('class-chat.{classId}', function ($user, $classId) {
    \Log::info('Broadcasting Auth Attempt', [
        'user_id' => $user->id,
        'class_id' => $classId,
        'has_instructor' => $user->instructor ? true : false,
        'has_family' => $user->family ? true : false,
        'has_student' => $user->student ? true : false,
    ]);

    // Check if user (instructor, family, or student) has access to this class
    if ($user->instructor) {
        $hasAccess = Classes::where('id', $classId)
            ->where('instructor_id', $user->instructor->id)
            ->where('is_approved', true)
            ->exists();

        \Log::info('Instructor Check', [
            'instructor_id' => $user->instructor->id,
            'has_access' => $hasAccess
        ]);

        return $hasAccess;
    } elseif ($user->family) {
        // Family has access if any of their students are enrolled in this class
        $hasAccess = Classes::where('id', $classId)
            ->whereHas('students', function ($query) use ($user) {
                $query->where('family_id', $user->family->id)
                    ->whereHas('enrolls', function ($q) {
                        $q->where('status', 'active');
                    });
            })
            ->exists();

        \Log::info('Family Check', [
            'family_id' => $user->family->id,
            'has_access' => $hasAccess
        ]);

        return $hasAccess;
    } elseif ($user->student) {
        $hasAccess = Classes::where('id', $classId)
            ->whereHas('students', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->whereHas('enrolls', function ($q) {
                        $q->where('status', 'active');
                    });
            })
            ->exists();

        \Log::info('Student Check', [
            'student_id' => $user->student->id,
            'has_access' => $hasAccess
        ]);

        return $hasAccess;
    }

    \Log::warning('Broadcasting Auth Failed - No role found');
    return false;
});

// Conversation Updates Channels
Broadcast::channel('student-conversations.{studentId}', function ($user, $studentId) {
    // Check if user is the student or family member of the student
    if ($user->student && $user->student->id == $studentId) {
        return true;
    }
    
    if ($user->family) {
        return $user->family->students()->where('id', $studentId)->exists();
    }
    
    return false;
});

Broadcast::channel('instructor-conversations.{instructorId}', function ($user, $instructorId) {
    // Check if user is the instructor
    return $user->instructor && $user->instructor->id == $instructorId;
});

Broadcast::channel('family-conversations.{familyId}', function ($user, $familyId) {
    // Check if user is part of the family
    return $user->family && $user->family->id == $familyId;
});

// Substitute Notifications Channel
Broadcast::channel('instructor.{instructorId}', function ($user, $instructorId) {
    // Check if user is the instructor
    return $user->instructor && $user->instructor->id == (int) $instructorId;
});

// Instructor Chat Notifications Channel (PRIVATE)
Broadcast::channel('instructor-notifications.{instructorId}', function ($user, $instructorId) {
    // Only the instructor themselves can listen to their notifications
    return $user->instructor && $user->instructor->id == (int) $instructorId;
});

// Instructor General Notifications Channel (PRIVATE) - for announcements, system notifications, etc
Broadcast::channel('instructor-general-notifications.{userId}', function ($user, $userId) {
    // Only the instructor themselves can listen to their general notifications
    return $user->id == $userId && $user->role == 2;
});

// Note: Announcements now use the notifications system
// They are broadcasted through NotificationCreated event
