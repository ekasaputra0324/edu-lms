# 🎯 Trial Class Indicator - Complete Guide

**Feature:** Class Trial Availability Indicator System

**Purpose:** Menandai class mana yang bisa trial dan mana yang tidak

**Last Updated:** 2025-10-16

---

## 📋 Table of Contents

1. [Database Structure](#database-structure)
2. [Trial Logic Rules](#trial-logic-rules)
3. [API Response Format](#api-response-format)
4. [Mobile App Integration](#mobile-app-integration)
5. [UI/UX Recommendations](#uiux-recommendations)
6. [Admin Panel Settings](#admin-panel-settings)
7. [Code Examples](#code-examples)

---

## 🗄️ Database Structure

### **Classes Table Fields:**

```sql
classes table:
├── id (bigint)
├── name (varchar)
├── description (text)
├── monthly_price (decimal)
├── allows_trial (boolean, default: true)  ← PENANDA TRIAL
└── trial_price (decimal, nullable)        ← HARGA TRIAL
```

### **Field Details:**

| Field | Type | Default | Description |
|-------|------|---------|-------------|
| `allows_trial` | `boolean` | `true` (1) | Apakah class ini mengizinkan trial |
| `trial_price` | `decimal(10,2)` | `NULL` | Harga trial (NULL = gratis) |

---

## 🎯 Trial Logic Rules

### **✅ Class BISA Trial jika:**

```
allows_trial = true (atau 1)
```

### **❌ Class TIDAK BISA Trial jika:**

```
allows_trial = false (atau 0)
```

### **💰 Trial Price:**

```
trial_price = NULL   → Trial GRATIS 💸
trial_price = 25.00  → Trial BAYAR $25 💰
trial_price = 0.00   → Trial GRATIS (sama dengan NULL)
```

---

## 📡 API Response Format

### **1. GET /api/classes** - List Semua Class

**Request:**
```http
GET /api/classes
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Piano Beginner",
      "description": "Learn piano from scratch",
      "monthly_price": 150.00,
      "allows_trial": true,
      "trial_price": 25.00,
      "instructor": {
        "id": 10,
        "name": "John Smith"
      },
      "category": {
        "id": 1,
        "name": "Music"
      }
    },
    {
      "id": 2,
      "name": "Guitar Advanced",
      "description": "Advanced guitar techniques",
      "monthly_price": 200.00,
      "allows_trial": true,
      "trial_price": null,
      "instructor": {
        "id": 11,
        "name": "Sarah Johnson"
      }
    },
    {
      "id": 3,
      "name": "Drums Professional",
      "description": "Professional drumming",
      "monthly_price": 250.00,
      "allows_trial": false,
      "trial_price": null,
      "instructor": {
        "id": 12,
        "name": "Mike Davis"
      }
    }
  ]
}
```

**Penjelasan:**
- **Class 1 (Piano):** Bisa trial, bayar $25
- **Class 2 (Guitar):** Bisa trial, GRATIS
- **Class 3 (Drums):** TIDAK bisa trial

---

### **2. GET /api/classes/{id}** - Detail Single Class

**Request:**
```http
GET /api/classes/1
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Piano Beginner",
    "description": "Learn piano from scratch",
    "monthly_price": 150.00,
    "allows_trial": true,
    "trial_price": 25.00,
    "trial_info": {
      "is_available": true,
      "is_free": false,
      "price": 25.00,
      "formatted_price": "$25.00"
    },
    "instructor": { ... },
    "category": { ... },
    "schedules": [ ... ]
  }
}
```

---

### **3. GET /api/family/classes/{class_id}/trial-schedules**

#### **Jika Class TIDAK BISA Trial:**

**Request:**
```http
GET /api/family/classes/3/trial-schedules
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": false,
  "message": "This class does not allow trial enrollment",
  "error_code": "TRIAL_NOT_ALLOWED"
}
```

**HTTP Status:** `400 Bad Request`

---

#### **Jika Class BISA Trial:**

**Request:**
```http
GET /api/family/classes/1/trial-schedules
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "class": {
      "id": 1,
      "name": "Piano Beginner",
      "allows_trial": true,
      "trial_price": 25.00,
      "monthly_price": 150.00,
      "description": "Learn piano from scratch"
    },
    "trial_info": {
      "is_available": true,
      "is_free": false,
      "price": 25.00,
      "formatted_price": "$25.00"
    },
    "schedules": [
      {
        "schedule_id": 201,
        "date": "2025-10-20",
        "day_of_week": "Monday",
        "start_time": "10:00",
        "end_time": "11:00",
        "formatted_date": "Mon, Oct 20, 2025",
        "formatted_time": "10:00 AM - 11:00 AM"
      },
      {
        "schedule_id": 202,
        "date": "2025-10-22",
        "day_of_week": "Wednesday",
        "start_time": "14:00",
        "end_time": "15:00",
        "formatted_date": "Wed, Oct 22, 2025",
        "formatted_time": "02:00 PM - 03:00 PM"
      }
    ]
  }
}
```

---

## 📱 Mobile App Integration

### **Flutter/Dart Code Examples**

#### **1. Class Model**

```dart
class ClassModel {
  final int id;
  final String name;
  final String description;
  final double monthlyPrice;
  final bool allowsTrial;
  final double? trialPrice;  // nullable

  ClassModel({
    required this.id,
    required this.name,
    required this.description,
    required this.monthlyPrice,
    required this.allowsTrial,
    this.trialPrice,
  });

  factory ClassModel.fromJson(Map<String, dynamic> json) {
    return ClassModel(
      id: json['id'],
      name: json['name'],
      description: json['description'],
      monthlyPrice: double.parse(json['monthly_price'].toString()),
      allowsTrial: json['allows_trial'] == true || json['allows_trial'] == 1,
      trialPrice: json['trial_price'] != null
        ? double.parse(json['trial_price'].toString())
        : null,
    );
  }

  // Helper methods
  bool get canTrial => allowsTrial;
  bool get isTrialFree => allowsTrial && (trialPrice == null || trialPrice == 0);
  bool get isTrialPaid => allowsTrial && trialPrice != null && trialPrice! > 0;
  String get trialDisplayText {
    if (!allowsTrial) return 'No Trial';
    if (isTrialFree) return 'Free Trial';
    return 'Trial: \$${trialPrice!.toStringAsFixed(2)}';
  }
}
```

---

#### **2. Class List Widget**

```dart
class ClassListScreen extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return ListView.builder(
      itemCount: classes.length,
      itemBuilder: (context, index) {
        final classData = classes[index];
        return ClassCard(classData: classData);
      },
    );
  }
}

class ClassCard extends StatelessWidget {
  final ClassModel classData;

  const ClassCard({Key? key, required this.classData}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: EdgeInsets.all(8),
      child: Padding(
        padding: EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Class Name
            Text(
              classData.name,
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            SizedBox(height: 8),

            // Class Description
            Text(
              classData.description,
              style: TextStyle(
                fontSize: 14,
                color: Colors.grey[600],
              ),
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
            ),
            SizedBox(height: 12),

            // Monthly Price
            Text(
              '\$${classData.monthlyPrice.toStringAsFixed(2)}/month',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.w600,
              ),
            ),
            SizedBox(height: 12),

            // TRIAL BADGE
            _buildTrialBadge(),
            SizedBox(height: 16),

            // Action Buttons
            Row(
              children: [
                if (classData.canTrial) ...[
                  Expanded(
                    child: ElevatedButton.icon(
                      onPressed: () => _navigateToTrialSchedules(context),
                      icon: Icon(Icons.access_time),
                      label: Text(_getTrialButtonText()),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.orange,
                      ),
                    ),
                  ),
                  SizedBox(width: 8),
                ],
                Expanded(
                  child: OutlinedButton(
                    onPressed: () => _navigateToDirectEnroll(context),
                    child: Text('Enroll Now'),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTrialBadge() {
    if (!classData.allowsTrial) {
      return Container(
        padding: EdgeInsets.symmetric(horizontal: 12, vertical: 6),
        decoration: BoxDecoration(
          color: Colors.grey[200],
          borderRadius: BorderRadius.circular(12),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(Icons.block, size: 16, color: Colors.grey[600]),
            SizedBox(width: 4),
            Text(
              'No Trial',
              style: TextStyle(
                fontSize: 12,
                color: Colors.grey[600],
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
        ),
      );
    }

    if (classData.isTrialFree) {
      return Container(
        padding: EdgeInsets.symmetric(horizontal: 12, vertical: 6),
        decoration: BoxDecoration(
          color: Colors.green[50],
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: Colors.green[300]!),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(Icons.star, size: 16, color: Colors.green[700]),
            SizedBox(width: 4),
            Text(
              'FREE TRIAL',
              style: TextStyle(
                fontSize: 12,
                color: Colors.green[700],
                fontWeight: FontWeight.bold,
              ),
            ),
          ],
        ),
      );
    }

    // Trial paid
    return Container(
      padding: EdgeInsets.symmetric(horizontal: 12, vertical: 6),
      decoration: BoxDecoration(
        color: Colors.orange[50],
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: Colors.orange[300]!),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(Icons.access_time, size: 16, color: Colors.orange[700]),
          SizedBox(width: 4),
          Text(
            'TRIAL: \$${classData.trialPrice!.toStringAsFixed(2)}',
            style: TextStyle(
              fontSize: 12,
              color: Colors.orange[700],
              fontWeight: FontWeight.bold,
            ),
          ),
        ],
      ),
    );
  }

  String _getTrialButtonText() {
    if (classData.isTrialFree) {
      return 'Start Free Trial';
    }
    return 'Try for \$${classData.trialPrice!.toStringAsFixed(0)}';
  }

  void _navigateToTrialSchedules(BuildContext context) {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => TrialSchedulesScreen(classId: classData.id),
      ),
    );
  }

  void _navigateToDirectEnroll(BuildContext context) {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => DirectEnrollScreen(classId: classData.id),
      ),
    );
  }
}
```

---

#### **3. Helper Functions**

```dart
class TrialHelper {
  /// Check if class allows trial
  static bool canTryClass(ClassModel classData) {
    return classData.allowsTrial == true;
  }

  /// Check if trial is free
  static bool isTrialFree(ClassModel classData) {
    return classData.allowsTrial &&
           (classData.trialPrice == null || classData.trialPrice == 0);
  }

  /// Check if trial requires payment
  static bool isTrialPaid(ClassModel classData) {
    return classData.allowsTrial &&
           classData.trialPrice != null &&
           classData.trialPrice! > 0;
  }

  /// Get trial button text
  static String getTrialButtonText(ClassModel classData) {
    if (!classData.allowsTrial) {
      return 'Enroll Now';
    }

    if (isTrialFree(classData)) {
      return 'Start Free Trial';
    }

    return 'Try for \$${classData.trialPrice!.toStringAsFixed(0)}';
  }

  /// Get trial badge color
  static Color getTrialBadgeColor(ClassModel classData) {
    if (!classData.allowsTrial) {
      return Colors.grey;
    }

    if (isTrialFree(classData)) {
      return Colors.green;
    }

    return Colors.orange;
  }

  /// Get trial display text
  static String getTrialDisplayText(ClassModel classData) {
    if (!classData.allowsTrial) {
      return 'No Trial';
    }

    if (isTrialFree(classData)) {
      return 'FREE TRIAL';
    }

    return 'TRIAL: \$${classData.trialPrice!.toStringAsFixed(2)}';
  }
}
```

---

#### **4. Filter by Trial Availability**

```dart
class ClassFilterScreen extends StatefulWidget {
  @override
  _ClassFilterScreenState createState() => _ClassFilterScreenState();
}

class _ClassFilterScreenState extends State<ClassFilterScreen> {
  String selectedFilter = 'all'; // 'all', 'with_trial', 'no_trial'

  List<ClassModel> get filteredClasses {
    switch (selectedFilter) {
      case 'with_trial':
        return allClasses.where((c) => c.allowsTrial).toList();
      case 'no_trial':
        return allClasses.where((c) => !c.allowsTrial).toList();
      default:
        return allClasses;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        // Filter Chips
        SingleChildScrollView(
          scrollDirection: Axis.horizontal,
          padding: EdgeInsets.all(16),
          child: Row(
            children: [
              FilterChip(
                label: Text('All Classes'),
                selected: selectedFilter == 'all',
                onSelected: (selected) {
                  setState(() => selectedFilter = 'all');
                },
              ),
              SizedBox(width: 8),
              FilterChip(
                label: Text('With Trial'),
                selected: selectedFilter == 'with_trial',
                onSelected: (selected) {
                  setState(() => selectedFilter = 'with_trial');
                },
              ),
              SizedBox(width: 8),
              FilterChip(
                label: Text('No Trial'),
                selected: selectedFilter == 'no_trial',
                onSelected: (selected) {
                  setState(() => selectedFilter = 'no_trial');
                },
              ),
            ],
          ),
        ),

        // Filtered List
        Expanded(
          child: ListView.builder(
            itemCount: filteredClasses.length,
            itemBuilder: (context, index) {
              return ClassCard(classData: filteredClasses[index]);
            },
          ),
        ),
      ],
    );
  }
}
```

---

## 🎨 UI/UX Recommendations

### **Visual Design Examples**

#### **1. Badge Styles**

```
✅ FREE TRIAL (Green)
┌──────────────────┐
│ ⭐ FREE TRIAL   │  ← allows_trial=true, trial_price=null
└──────────────────┘

💰 TRIAL $25 (Orange)
┌──────────────────┐
│ 🕐 TRIAL: $25   │  ← allows_trial=true, trial_price=25.00
└──────────────────┘

❌ NO TRIAL (Grey)
┌──────────────────┐
│ 🚫 No Trial     │  ← allows_trial=false
└──────────────────┘
```

---

#### **2. Class Card Layout**

```
┌────────────────────────────────────────┐
│  Piano Beginner                        │
│  Learn piano from scratch              │
│                                        │
│  $150/month                            │
│                                        │
│  🕐 TRIAL: $25        ← BADGE         │
│                                        │
│  [Try for $25]  [Enroll Now]          │
└────────────────────────────────────────┘

┌────────────────────────────────────────┐
│  Guitar Advanced                       │
│  Advanced guitar techniques            │
│                                        │
│  $200/month                            │
│                                        │
│  ⭐ FREE TRIAL        ← BADGE         │
│                                        │
│  [Start Free Trial]  [Enroll Now]     │
└────────────────────────────────────────┘

┌────────────────────────────────────────┐
│  Drums Professional                    │
│  Professional drumming                 │
│                                        │
│  $250/month                            │
│                                        │
│  🚫 No Trial          ← BADGE         │
│                                        │
│  [Enroll Now]                          │
└────────────────────────────────────────┘
```

---

#### **3. Filter Bar**

```
┌────────────────────────────────────────┐
│  [ All Classes ]  [ With Trial ]       │
│  [ No Trial ]     [ Free Trial Only ]  │
└────────────────────────────────────────┘
```

---

### **Color Scheme Recommendations**

| Trial Type | Background | Border | Text | Icon |
|------------|------------|--------|------|------|
| Free Trial | `#E8F5E9` | `#81C784` | `#2E7D32` | ⭐ Green |
| Paid Trial | `#FFF3E0` | `#FFB74D` | `#E65100` | 🕐 Orange |
| No Trial | `#F5F5F5` | `#BDBDBD` | `#616161` | 🚫 Grey |

---

## 🛠️ Admin Panel Settings

### **Update Class Trial Settings**

**Request:**
```http
PUT /admin/classes/{id}
Authorization: Bearer {admin_token}
Content-Type: application/json

{
  "allows_trial": true,
  "trial_price": 25.00
}
```

**Response:**
```json
{
  "success": true,
  "message": "Class trial settings updated successfully",
  "data": {
    "id": 1,
    "name": "Piano Beginner",
    "allows_trial": true,
    "trial_price": 25.00
  }
}
```

---

### **Common Settings Examples:**

#### **Enable Paid Trial ($25):**
```json
{
  "allows_trial": true,
  "trial_price": 25.00
}
```

#### **Enable Free Trial:**
```json
{
  "allows_trial": true,
  "trial_price": null
}
```

#### **Disable Trial:**
```json
{
  "allows_trial": false,
  "trial_price": null
}
```

---

## 📊 Decision Flow Chart

```
User melihat class list
        ↓
Cek field: allows_trial
        ↓
┌───────────────────────────┐
│   allows_trial = true?    │
└───────────────────────────┘
        ↓               ↓
       YES             NO
        ↓               ↓
Cek trial_price    Show badge:
        ↓          "No Trial"
┌───────────┐           ↓
│ NULL or 0?│      Button:
└───────────┘      "Enroll Now"
   ↓       ↓
  YES     NO
   ↓       ↓
Badge:   Badge:
"FREE    "TRIAL
TRIAL"   $25"
   ↓       ↓
Button:  Button:
"Start   "Try for
Free     $25"
Trial"
```

---

## 🧪 Testing Checklist

### **Frontend Testing:**

- [ ] Badge "FREE TRIAL" muncul untuk `allows_trial=true, trial_price=null`
- [ ] Badge "TRIAL $XX" muncul untuk `allows_trial=true, trial_price=25.00`
- [ ] Badge "No Trial" muncul untuk `allows_trial=false`
- [ ] Button text sesuai dengan trial type
- [ ] Filter "With Trial" menampilkan hanya class dengan `allows_trial=true`
- [ ] Filter "No Trial" menampilkan hanya class dengan `allows_trial=false`
- [ ] Navigation ke trial schedules hanya muncul jika `allows_trial=true`
- [ ] API error handling untuk class yang tidak bisa trial

### **Backend Testing:**

- [ ] GET /api/classes returns `allows_trial` and `trial_price` fields
- [ ] GET /api/family/classes/{id}/trial-schedules returns error if `allows_trial=false`
- [ ] POST /api/payments/create-payment-intent validates trial_price
- [ ] Admin dapat update `allows_trial` dan `trial_price`

---

## 📝 Summary Table

| Scenario | `allows_trial` | `trial_price` | Badge Display | Button Text |
|----------|----------------|---------------|---------------|-------------|
| Free Trial | `true` | `null` | ⭐ FREE TRIAL | Start Free Trial |
| Paid Trial | `true` | `25.00` | 🕐 TRIAL: $25 | Try for $25 |
| No Trial | `false` | `null` | 🚫 No Trial | Enroll Now |

---

## 🚀 Quick Reference

### **Check if Class Can Trial:**
```dart
if (classData.allowsTrial) {
  // Show trial option
} else {
  // Show direct enroll only
}
```

### **Check if Trial is Free:**
```dart
if (classData.allowsTrial && classData.trialPrice == null) {
  // Free trial
} else if (classData.allowsTrial && classData.trialPrice > 0) {
  // Paid trial
}
```

### **Get Badge Text:**
```dart
String badgeText = classData.allowsTrial
  ? (classData.trialPrice == null ? 'FREE TRIAL' : 'TRIAL: \$${classData.trialPrice}')
  : 'No Trial';
```

---

## 📞 Support

**Questions?** Contact:
- **Backend Team:** backend@encore.com
- **Mobile Team:** mobile@encore.com
- **Product Team:** product@encore.com

---

**Last Updated:** 2025-10-16

**Version:** 1.0.0

**Status:** ✅ Production Ready
