# 🎓 Encore Mobile

A Flutter mobile application for Encore educational platform with integrated class enrollment, payment processing, and student management features.

## 📋 Requirements

### System Requirements

- **Flutter SDK**: `^3.8.1`
- **Dart SDK**: `^3.8.1`
- **Android Studio** / **VS Code** with Flutter extensions
- **Git** for version control

### Platform Support

- **Android**: API level 21+ (Android 5.0+)
- **iOS**: iOS 12.0+

### Backend Dependencies

- **Encore API Server**: Running on `127.0.0.1:8000` for chrome and `10.0.0.2:8000` for android emulator
- **Stripe Account**: For payment processing
- **Firebase**: For push notifications
- **WebSocket Server**: For real-time chat features

## 💫 Flutter Installation

### 1. Install Flutter SDK

#### Windows

1. Download Flutter SDK from [https://docs.flutter.dev/get-started/install/windows](https://docs.flutter.dev/get-started/install/windows)
2. Extract to `C:\flutter` (avoid paths with spaces)
3. Add Flutter to PATH:
   - Open **System Properties** → **Environment Variables**
   - Add `C:\flutter\bin` to **Path** variable
4. Restart command prompt/PowerShell

#### macOS

```bash
# Method 1: Using Homebrew (recommended)
brew install flutter

# Method 2: Manual installation
# Download from https://docs.flutter.dev/get-started/install/macos
# Extract and add to PATH in ~/.zshrc or ~/.bash_profile
export PATH="$PATH:/path/to/flutter/bin"
```

#### Linux

```bash
# Download Flutter SDK
wget https://storage.googleapis.com/flutter_infra_release/releases/stable/linux/flutter_linux_3.24.3-stable.tar.xz

# Extract to desired location
tar xf flutter_linux_3.24.3-stable.tar.xz

# Add to PATH in ~/.bashrc or ~/.zshrc
export PATH="$PATH:/path/to/flutter/bin"

# Reload shell
source ~/.bashrc
```

### 2. Verify Flutter Installation

```bash
# Check Flutter installation
flutter --version

# Run Flutter doctor to check setup
flutter doctor

# Accept Android licenses (if using Android)
flutter doctor --android-licenses
```

### 3. IDE Setup

```bash
# Configure VS Code (optional)
# Install Flutter and Dart extensions from VS Code marketplace

# Configure Android Studio (see detailed section below)
# Install Flutter and Dart plugins
```

## 🛠️ Setup

### 1. Clone Repository

```bash
git clone https://github.com/encoredevteam/encore-mobile.git
cd encore_mobile
```

### 2. Install Dependencies

```bash
flutter pub get
```

### 3. Environment Configuration (it's already configured)

#### API Configuration

Update `lib/src/core/config/app_config.dart`:

```dart
static const String baseUrl = 'https://seaculinary.com';
static const String stripePublishableKey = 'pk_test_your_actual_key_here';
```

#### Firebase Setup

1. Add your `google-services.json` to `android/app/`
2. Add your `GoogleService-Info.plist` to `ios/Runner/`
3. Configure Firebase project with FCM tokens

#### Stripe Configuration

1. Replace `stripePublishableKey` in `app_config.dart`
2. Ensure backend has matching Stripe secret key
3. Configure webhook endpoints in Stripe dashboard

### 4. Code Generation

```bash
flutter packages pub run build_runner build
```

**Note**: If you see this message during code generation:

```
Doing initial build cleanup.
Found 15 declared outputs which already exist on disk. This is likely because the
`.dart_tool/build` folder was deleted, or you are submitting generated files to your source repository.

Delete these files?
1 - Delete
2 - Cancel build
3 - List conflicts
```

**Choose `1 - Delete`** to proceed with code generation.

## 📱 Android Studio Configuration

### 1. Install Android Studio

1. Download Android Studio from [https://developer.android.com/studio](https://developer.android.com/studio)
2. Run the installer and follow setup wizard
3. Choose **Standard** installation type
4. Wait for Android SDK, Android SDK Platform-Tools, and Android SDK Build-Tools to download

### 2. Configure Flutter Plugin

1. Open Android Studio
2. Go to **File** → **Settings** (Windows) or **Android Studio** → **Preferences** (macOS)
3. Navigate to **Plugins**
4. Search for "**Flutter**" and click **Install**
5. Also install "**Dart**" plugin (usually installed automatically with Flutter)
6. Restart Android Studio

### 3. Configure Android SDK

1. Go to **File** → **Settings** → **Appearance & Behavior** → **System Settings** → **Android SDK**
2. In **SDK Platforms** tab, ensure these are checked:
   - ✅ **Android 14.0 (API 34)** - Latest
   - ✅ **Android 13.0 (API 33)**
   - ✅ **Android 12.0 (API 31)**
   - ✅ **Android 11.0 (API 30)**
3. In **SDK Tools** tab, ensure these are checked:
   - ✅ **Android SDK Build-Tools**
   - ✅ **Android SDK Command-line Tools**
   - ✅ **Android SDK Platform-Tools**
   - ✅ **Android Emulator**
   - ✅ **Intel x86 Emulator Accelerator (HAXM installer)**
4. Click **Apply** and wait for download

### 4. Create Android Virtual Device (AVD)

1. In Android Studio, click **Tools** → **AVD Manager**
2. Click **+ Create Virtual Device**
3. Choose device definition:
   - **Recommended**: **Pixel 7** or **Pixel 6**
   - Click **Next**
4. Select system image:
   - Choose **API 34** (Android 14) or **API 33** (Android 13)
   - Download if not available
   - Click **Next**
5. Configure AVD:
   - **AVD Name**: `Pixel_7_API_34` (or similar)
   - **Startup Orientation**: Portrait
   - Click **Show Advanced Settings** (optional):
     - **RAM**: 4096 MB or higher
     - **VM heap**: 512 MB
     - **Internal Storage**: 6144 MB
6. Click **Finish**

### 5. Start Android Emulator

```bash
# Method 1: From Android Studio
# - Open AVD Manager (Tools → AVD Manager)
# - Click ▶️ play button next to your AVD

# Method 2: From Command Line
flutter emulators --launch Pixel_7_API_34

# Method 3: List available emulators
flutter emulators
```

### 6. Verify Setup

```bash
# Check Flutter and Android setup
flutter doctor

# Should show ✓ for:
# - Flutter (Channel stable)
# - Android toolchain - develop for Android devices
# - Android Studio (version xxx)
# - Connected device (your emulator)
```

## 🍎 Xcode & iOS Simulator Configuration (macOS only)

### 1. Install Xcode

1. Open **App Store** on macOS
2. Search for "**Xcode**" and click **Get/Install**
3. Wait for download (several GB, may take time)
4. Alternatively, download from [Apple Developer](https://developer.apple.com/xcode/)

### 2. Install Xcode Command Line Tools

```bash
# Install command line tools
sudo xcode-select --install

# Verify installation
xcode-select -p
# Should output: /Applications/Xcode.app/Contents/Developer
```

### 3. Accept Xcode License

```bash
# Accept license agreement
sudo xcodebuild -license accept

# Verify Xcode installation
xcodebuild -version
```

### 4. Configure iOS Simulator

1. Open **Xcode**
2. Go to **Xcode** → **Preferences** → **Components**
3. Download additional iOS simulators if needed:
   - **iOS 17.0 Simulator**
   - **iOS 16.4 Simulator**
   - **iOS 15.5 Simulator**

### 5. Create iOS Simulators

```bash
# List available device types
xcrun simctl list devicetypes

# List available iOS runtimes
xcrun simctl list runtimes

# Create iPhone 15 Pro simulator
xcrun simctl create "iPhone 15 Pro" "iPhone 15 Pro" "iOS-17-0"

# Create iPhone 14 simulator
xcrun simctl create "iPhone 14" "iPhone 14" "iOS-16-4"
```

### 6. Start iOS Simulator

```bash
# Method 1: From Flutter command
flutter emulators --launch apple_ios_simulator

# Method 2: Open Simulator app directly
open -a Simulator

# Method 3: From Xcode
# - Open Xcode → Window → Devices and Simulators
# - Select simulator and click "Boot"

# Method 4: Launch specific simulator
xcrun simctl boot "iPhone 15 Pro"
```

### 7. Verify iOS Setup

```bash
# Check Flutter iOS setup
flutter doctor

# Should show ✓ for:
# - Flutter (Channel stable)
# - Xcode - develop for iOS and macOS
# - iOS (iOS Simulator is running)

# List available emulators
flutter emulators
```

### 8. Additional iOS Configuration

```bash
# Install CocoaPods (required for iOS dependencies)
sudo gem install cocoapods

# Navigate to iOS folder and install pods
cd ios
pod install
cd ..

# Update CocoaPods repo (if needed)
pod repo update
```

## 🚀 Running the Application

### 1. Start Development Server

#### Open android emulator or IOS emulator first

```bash

# Run on any available device
flutter run

# Run on specific platform
flutter run -d android     # Android emulator/device
flutter run -d ios         # iOS simulator/device
flutter run -d windows     # Windows desktop
flutter run -d chrome      # Web browser
```

### 2. Hot Reload & Development

- Press `r` in terminal for **hot reload** (fast refresh)
- Press `R` for **hot restart** (full restart)
- Press `q` to **quit** development server
- Press `o` to **toggle platform** (Android/iOS)
- Press `h` for **help** with available commands

### 3. Debug & Analysis

```bash
# Check for issues and lint warnings
flutter analyze

# Check Flutter setup and dependencies
flutter doctor

# Check for outdated packages
flutter pub outdated

# Clean build cache (if needed)
flutter clean && flutter pub get
```

### 4. Testing

```bash
# Run all tests
flutter test

# Run specific test file
flutter test test/widget_test.dart

# Run tests with coverage
flutter test --coverage

# Run integration tests
flutter test integration_test/
```

### 5. Building for Production

#### Android Release

```bash
# Build APK (for testing/sideloading)
flutter build apk --release

# Build App Bundle (recommended for Google Play Store)
flutter build appbundle --release

# Build with specific flavor
flutter build apk --release --flavor production
```

#### iOS Release

```bash
# Build for iOS device
flutter build ios --release

# Build IPA for App Store
flutter build ipa --release

# Build with specific scheme
flutter build ios --release --flavor production
```

### 6. Performance Testing

```bash
# Run in profile mode (performance analysis)
flutter run --profile

# Run in release mode (production simulation)
flutter run --release

# Generate performance traces
flutter run --profile --trace-startup --verbose
```

## ✨ Features

### Application Architecture & User Flow

#### Complete User Journey Flow

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                            🎓 ENCORE MOBILE ECOSYSTEM                           │
└─────────────────────────────────────────────────────────────────────────────────┘

┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│  ONBOARDING     │───▶│  AUTHENTICATION  │───▶│   REGISTRATION  │───▶│   VERIFICATION  │
│                 │     │                 │     │                 │     │                 │
│ • Splash Screen │     │ • Login System  │     │ • Multi-step    │     │ • Email Link    │
│ • App Launch    │     │ • JWT Tokens    │     │ • Family Info   │     │ • Deep Links    │
│ • Auto-login    │     │ • Remember Me   │     │ • Plan Select   │     │ • Auto-verify   │
└─────────────────┘     └─────────────────┘     └─────────────────┘     └─────────────────┘
         │                       │                       │                       │
         │                       │                       │                       │
         ▼                       ▼                       ▼                       ▼
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│   HOME DASHBOARD│◀────│   REGISTRATION |───▶│  STUDENT MGMT   │────▶│  CLASS DISCOVERY│
│                 │     │   FEE PAYMENT   │     │                 │     │                 │
│ • Next Classes  │     │ • $95 Fee       │     │ • Add Students  │     │ • Browse All    │
│ • Recommendations│    │ • Stripe Sheet  │     │ • Multiple Kids │     │ • Search Filter │
│ • Quick Access  │     │ • Multiple Types│     │ • Age Groups    │     │ • Categories    │
│ • Notifications │     │ • Financial Aid │     │ • Individual    │     │ • Instructors   │
└─────────────────┘     └─────────────────┘     └─────────────────┘     └─────────────────┘
         │                       │                       │                       │
         │                       │                       │                       │
         ▼                       ▼                       ▼                       ▼
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│  CLASS DETAILS  │────▶│   ENROLLMENT    │────▶│    PAYMENT      │────▶│   CONFIRMATION  │
│                 │     │   SHOPPING CART │     │   PROCESSING    │     │   & ENROLLMENT  │
│ • Full Details  │     │ • Multiple Items│     │ • Stripe Sheet  │     │ • Auto Enroll   │
│ • Instructor Bio│     │ • Student Assign│     │ • Card/Cash/etc │     │ • Calendar Add  │
│ • Schedule Info │     │ • Cost Calc     │     │ • Secure Process│     │ • Receipt Gen   │
│ • Prerequisites │     │ • Conflict Check│     │ • Error Handle  │     │ • Email Confirm │
└─────────────────┘     └─────────────────┘     └─────────────────┘     └─────────────────┘
         │                       │                       │                       │
         │                       │                       │                       │
         ▼                       ▼                       ▼                       ▼
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│ ACTIVE LEARNING │◀────│   SCHEDULING    │────▶│   MESSAGING     │────▶│   TRACKING &    │
│   ECOSYSTEM     │     │   & CALENDAR    │     │   SYSTEM        │     │   PROGRESS      │
│                 │     │                 │     │                 │     │                 │
│ • Class Sessions│     │ • Visual Cal    │     │ • Real-time Chat│     │ • Attendance    │
│ • Assignments   │     │ • Next Class    │     │ • WebSocket     │     │ • Assignments   │
│ • Materials     │     │ • Reminders     │     │ • Per Student   │     │ • Progress      │
│ • Activities    │     │ • Conflicts     │     │ • Instructors   │     │ • Reports       │
└─────────────────┘     └─────────────────┘     └─────────────────┘     └─────────────────┘
```

#### Core Feature Integration Map

```
┌────────────────────────────────────────────────────────────────────────────┐
│                          FEATURE INTERCONNECTIONS                          │
└────────────────────────────────────────────────────────────────────────────┘

    Authentication          Student Management       Class Management
         │                         │                       │
    ┌────▼────┐               ┌────▼────┐             ┌────▼────┐
    │ JWT     │◀─────────────▶│Multiple │◀───────────▶│Calendar │
    │ Tokens  │               │Students │             │Schedule │
    │ Refresh │               │Per Fam  │             │Booking  │
    └────┬────┘               └────┬────┘             └────┬────┘
         │                         │                       │
         ▼                         ▼                       ▼
    ┌─────────────────────┐   ┌─────────────────────┐   ┌─────────────────────┐
    │   PAYMENT SYSTEM    │◀─▶│   MESSAGING HUB     │◀─▶│  NOTIFICATION       │
    │                     │   │                     │   │  SYSTEM             │
    │ • Stripe Integration│   │ • WebSocket Real-time│   │ • Firebase FCM     │
    │ • Multiple Methods  │   │ • Per-Student Chats │   │ • Push Notifications│
    │ • Financial Aid     │   │ • Instructor Connect│   │ • Email Alerts      │
    │ • Auto-enrollment   │   │ • Message History   │   │ • In-app Badges     │
    │ • Receipt Generation│   │ • File Attachments  │   │ • Schedule Reminders│
    └─────────────────────┘   └─────────────────────┘   └─────────────────────┘
             │                         │                         │
             │                         │                         │
             ▼                         ▼                         ▼
    ┌─────────────────────────────────────────────────────────────────────────┐
    │                    PROFILE & SETTINGS MANAGEMENT                        │
    │                                                                         │
    │ • Family Account Management    • Student Information Updates            │
    │ • Contact & Emergency Info     • Notification Preferences               │
    │ • Payment Method Storage       • Privacy & Security Settings            │
    │ • Communication Preferences    • Academic Progress Tracking             │
    └─────────────────────────────────────────────────────────────────────────┘
```

#### Main Navigation Structure

```
┌─────────────────────────────────────────────────────────────────┐
│                    📱 BOTTOM NAVIGATION                          │
└─────────────────────────────────────────────────────────────────┘

🏠 HOME TAB          📚 MY CLASSES        💳 BILLING          👤 PROFILE
┌─────────────┐     ┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│ • Dashboard │     │ • Calendar  │     │ • Reg Fee   │     │ • Account   │
│ • Next Class│     │ • Schedule  │     │ • Payments  │     │ • Students  │
│ • Search    │     │ • Students  │     │ • History   │     │ • Settings  │
│ • Popular   │     │ • Assignments│    │ • Methods   │     │ • Logout    │
│ • Cart      │     │ • Materials │     │ • Receipts  │     │ • Support   │
└─────────────┘     └─────────────┘     └─────────────┘     └─────────────┘
       │                   │                   │                   │
       └───────────────────┼───────────────────┼───────────────────┘
                           │                   │
                    ┌─────────────┐     ┌─────────────┐
                    │ 💬 MESSAGES │     │ 🔔 ALERTS   │
                    │             │     │             │
                    │ • Live Chat │     │ • Push      │
                    │ • Per Student│     │ • In-App    │
                    │ • Instructors│     │ • Email     │
                    │ • History   │     │ • SMS       │
                    └─────────────┘     └─────────────┘
```

### Core Features by Module
❯ 
G43n1Gema
#### 🔐 Authentication & Onboarding

- **Multi-step Registration**: Family information, plan selection, address details
- **Email Verification**: Deep-link based email verification system
- **JWT Token Management**: Secure authentication with auto-refresh
- **Auto-login**: Remember user credentials for seamless access
- **Profile Management**: Complete family and student profile system

#### 👥 Student & Family Management

- **Multi-student Support**: Manage multiple children under one family account
- **Student Profiles**: Individual profiles with age groups and preferences
- **Family Account**: Central account holder with emergency contact information
- **Student Assignment**: Assign specific students to classes and conversations
- **Individual Tracking**: Per-student progress, assignments, and communications

#### 📚 Class Discovery & Management

- **Advanced Search**: Filter by location, category, type, instructor, and time
- **Calendar Integration**: Visual calendar with class schedules and conflicts
- **Class Details**: Comprehensive information including prerequisites and materials
- **Instructor Profiles**: Detailed instructor bios and teaching specialties
- **Enrollment Tracking**: Real-time class availability and waitlist management
- **Assignment System**: Class-specific homework and activity management

#### 💳 Payment & Billing System

- **Registration Fee**: $95 initial registration with multiple payment options
- **Stripe Integration**: Secure native payment sheets with card processing
- **Multiple Payment Methods**: Credit card, cash, check, trade, scholarship options
- **Financial Assistance**: Application process for reduced fees and scholarships
- **Payment History**: Complete transaction records with digital receipts
- **Auto-enrollment**: Automatic class enrollment after successful payment

#### 💬 Real-time Communication

- **WebSocket Chat**: Real-time messaging with automatic reconnection
- **Per-student Channels**: Individual conversation channels for each student
- **Instructor Communication**: Direct messaging with class instructors
- **Message History**: Persistent conversation storage and retrieval
- **Unread Indicators**: Message counters and notification badges
- **Connection Management**: Fallback to API when WebSocket unavailable

#### 🔔 Notification System

- **Firebase FCM**: Push notifications for mobile devices
- **In-app Notifications**: Real-time notification center with badges
- **Email Alerts**: Important updates sent via email
- **Schedule Reminders**: Automatic class reminders and schedule changes
- **Message Notifications**: Real-time chat message alerts

#### 🏠 Dashboard & Navigation

- **Smart Dashboard**: Next class display with personalized recommendations
- **Popular Classes**: Most enrolled and favorited classes
- **Quick Actions**: Fast access to cart, search, and notifications
- **Bottom Navigation**: Four-tab structure (Home, Classes, Billing, Profile)
- **Search Integration**: Global search with advanced filtering options

#### 📊 Analytics & Tracking

- **Attendance Tracking**: Class attendance monitoring and reports
- **Progress Monitoring**: Student academic progress and achievements
- **Payment Analytics**: Billing history and financial tracking
- **Usage Statistics**: App usage and engagement metrics
- **Performance Reports**: Student and class performance analytics

### Technical Features

#### 🔧 Architecture & Performance

- **Riverpod State Management**: Reactive state management with dependency injection
- **Modular Architecture**: Feature-based modular code organization
- **Offline Support**: Local data caching and offline-first approach
- **Error Handling**: Comprehensive API error management and user feedback
- **Auto-refresh**: Automatic data synchronization and updates

#### 🛡️ Security & Privacy

- **JWT Security**: Token-based authentication with secure storage
- **PCI Compliance**: Secure payment processing following PCI standards
- **Data Encryption**: Encrypted local storage and API communications
- **Privacy Controls**: User privacy settings and data management
- **Session Management**: Automatic session timeout and renewal

#### 🌐 Integration & APIs

- **RESTful APIs**: Comprehensive API integration with error handling
- **WebSocket Protocol**: Real-time bidirectional communication
- **Firebase Services**: FCM notifications and analytics integration
- **Stripe Payment APIs**: Native payment processing with webhooks
- **Deep Link Support**: Email verification and navigation deep links

## 📱 Key Screens

- **🏠 Home**: Class discovery and navigation
- **📚 Classes**: Browse available classes and instructors
- **🛒 Cart**: Manage class enrollments before payment
- **💳 Billing**: Registration fee payment and history
- **💬 Messages**: Real-time chat with instructors
- **👤 Profile**: User profile and settings

## 🔧 Development

### Project Structure

```
lib/
├── src/
│   ├── core/                 # Core utilities and configurations
│   │   ├── config/          # App configuration
│   │   ├── network/         # HTTP client and API services
│   │   ├── router/          # Navigation routing
│   │   └── utils/           # Utility functions
│   ├── features/            # Feature-based modules
│   │   ├── auth/           # Authentication
│   │   ├── student/        # Student-related features
│   │   ├── chat/           # Real-time messaging
│   │   └── profile/        # User profile management
│   ├── services/           # Business logic services
│   └── shared/             # Shared models and components
└── main.dart               # Application entry point
```

### State Management

- **Riverpod**: Primary state management solution
- **StateNotifier**: For complex state logic
- **Provider**: For dependency injection

### API Integration

- **Dio**: HTTP client with interceptors
- **Bearer Token**: Automatic authentication
- **Error Handling**: Comprehensive API error management

## 🎯 Troubleshooting

### Common Issues

#### Build Errors

```bash
# Clean and rebuild
flutter clean
flutter pub get
flutter pub run build_runner build --delete-conflicting-outputs
```

#### Network Issues

- Check `app_config.dart` base URL
- Verify API server is running
- Test network connectivity

#### Stripe Payment Issues

- Verify publishable key configuration
- Check Stripe dashboard for test mode
- Ensure backend webhook endpoints are configured

#### Firebase Notifications

- Verify `google-services.json` / `GoogleService-Info.plist`
- Check Firebase project configuration
- Test FCM token generation

### Performance Optimization

- Use `flutter run --profile` for performance testing
- Analyze with `flutter analyze`
- Monitor memory usage in debug mode

## 📄 License

This project is private and proprietary to Encore Creative Center.
