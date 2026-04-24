# 🗳️ Class Voting System

Real-time polling system terintegrasi dengan class chat. Instructor buat voting, student vote via mobile, vote counts auto-update dengan database triggers.

---

## Quick Overview

**Instructor (Web):** Buat polling di chat → Students vote → See real-time results
**Student (Mobile API):** Load chat → See voting → Submit vote → Refresh = updated!

**Key Feature:** Database triggers = NO manual command, always accurate! 🎯

---

## Database Structure

```sql
class_votings (voting utama)
├── question, description, deadline
├── allow_multiple_votes, max_votes_per_student
├── total_votes, total_voters (auto-updated by trigger)
└── status (open/closed)

class_voting_options (pilihan)
├── option_text, option_icon (emoji)
└── vote_count (auto-updated by trigger)

class_voting_responses (jawaban siswa)
├── student_id, voting_option_id
└── comment (optional)
```

**Database Triggers:**
- `increment_vote_count` - After INSERT
- `decrement_vote_count` - After DELETE

**Benefits:**
✅ Works with Eloquent, raw SQL, ANY insert method
✅ No manual command needed in production
✅ Always accurate & real-time

---

## API Endpoints

### Instructor (Web)

```bash
POST   /instructor/voting                          # Create voting
GET    /instructor/voting/class/{classId}          # List all votings
GET    /instructor/voting/{voting}/results         # Get results
PUT    /instructor/voting/{voting}/settings        # Update settings
POST   /instructor/voting/{voting}/close           # Close manually
DELETE /instructor/voting/{voting}                 # Delete
```

### Student (Mobile API)

```bash
GET  /api/student/{studentId}/voting                      # List votings
GET  /api/student/{studentId}/voting/{voting}             # Get details + options
POST /api/student/{studentId}/voting/{voting}/vote        # Submit vote
GET  /api/student/{studentId}/voting/{voting}/results     # Get results
GET  /api/student/{studentId}/voting/{voting}/my-vote-status  # Check status
```

---

## Integration dengan Chat

**Voting otomatis muncul di chat!** Tidak perlu API terpisah.

```bash
# Load chat messages
GET /api/chat/class/{classId}/messages?student_id={studentId}

# Response (voting auto-included):
{
  "messages": [
    {
      "id": 45,
      "message": "Which time is better?",
      "voting": {  // ← Auto-included!
        "id": 1,
        "question": "Which time is better?",
        "status": "open",
        "options": [
          {"id": 1, "text": "Monday 3PM", "icon": "⏰", "vote_count": 5, "percentage": 41.67},
          {"id": 2, "text": "Wed 4PM", "icon": "📅", "vote_count": 7, "percentage": 58.33}
        ],
        "total_votes": 12,
        "total_voters": 8
      }
    }
  ]
}
```

---

## Student Voting Flow

```bash
# 1. Load chat (voting already included)
GET /api/chat/class/10/messages?student_id=5

# 2. Submit vote
POST /api/student/5/voting/1/vote
Body: {
  "option_id": 2,
  "comment": "This time works better"
}

# 3. Refresh chat → Vote count auto-updated!
GET /api/chat/class/10/messages?student_id=5
```

**That's it!** Database triggers handle everything automatically.

---

## Instructor Create Voting

```bash
POST /instructor/voting
Body: {
  "class_id": 10,
  "question": "Which time is better for next week?",
  "description": "Please vote",
  "allow_multiple_votes": false,
  "max_votes_per_student": 1,
  "voting_deadline": "2025-10-20 23:59:59",
  "options": [
    {"text": "Monday 3:00 PM", "icon": "⏰"},
    {"text": "Wednesday 4:00 PM", "icon": "📅"}
  ]
}
```

**Note:** Voting otomatis jadi message di chat dengan `voting_id`!

---

## Auto-Close Command

```bash
# Manual
php artisan voting:close-expired

# Auto (runs every 30 minutes via cron)
* * * * * cd /path && php artisan schedule:run
```

---

## Security

**Instructor:**
- ✅ Only class owner can create/manage voting

**Student:**
- ✅ Only enrolled students can view/vote
- ✅ Student must belong to authenticated family
- ✅ Voting must be open
- ✅ Can't vote more than max_votes_per_student

---

## Files Created

```
Controllers: 2 files
├── Instructor/ClassVotingController.php
└── Api/Student/ClassVotingController.php

Models: 3 files
├── ClassVoting.php
├── ClassVotingOption.php
└── ClassVotingResponse.php

Service: 1 file
└── ClassVotingService.php

Command: 1 file
└── CloseExpiredVotings.php

Migrations: 6 files
├── create_class_votings_table.php
├── create_class_voting_options_table.php
├── create_class_voting_responses_table.php
├── add_voting_id_to_requests.php
├── add_voting_id_to_message_classes_table.php
└── add_triggers_for_voting_counts.php (IMPORTANT!)
```

**Modified:** MessageClass model, MessageClassController, routes (api.php, web.php)

---

## Why Database Triggers?

| Feature | Manual Code | Observer | **Database Trigger** |
|---------|-------------|----------|----------------------|
| Eloquent Insert | ✓ | ✓ | ✓ |
| Raw SQL Insert | ✗ | ✗ | **✓** |
| Manual Command | Yes | No | **No** |
| Production Ready | ✗ | ✗ | **✓** |

**Winner:** Database Triggers! 🏆

---

## Quick Start

**Instructor:**
1. Login → Class chat → Click poll icon
2. Fill form → Submit
3. See real-time votes!

**Student (API):**
1. `GET /api/chat/class/{id}/messages` (voting already there!)
2. `POST /api/student/{id}/voting/{id}/vote`
3. Refresh → Updated! ✓

---

**Related Docs:**
- [API Documentation](API_DOCUMENTATION.md)
- [Family → Student Flow](FAMILY_STUDENT_FLOW.md)

**Last Updated:** October 13, 2025
