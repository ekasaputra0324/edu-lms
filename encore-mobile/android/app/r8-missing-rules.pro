# R8 Missing Rules Handler
# This file contains rules to handle classes that R8 cannot find but are referenced

# Google Play Core - Missing Classes Handler
-dontwarn com.google.android.play.core.**
-ignorewarnings

# Handle all missing Google Play Core classes specifically mentioned in error
-dontwarn com.google.android.play.core.splitcompat.SplitCompatApplication
-dontwarn com.google.android.play.core.splitinstall.SplitInstallException
-dontwarn com.google.android.play.core.splitinstall.SplitInstallManager
-dontwarn com.google.android.play.core.splitinstall.SplitInstallManagerFactory
-dontwarn com.google.android.play.core.splitinstall.SplitInstallRequest$Builder
-dontwarn com.google.android.play.core.splitinstall.SplitInstallRequest
-dontwarn com.google.android.play.core.splitinstall.SplitInstallSessionState
-dontwarn com.google.android.play.core.splitinstall.SplitInstallStateUpdatedListener
-dontwarn com.google.android.play.core.tasks.OnFailureListener
-dontwarn com.google.android.play.core.tasks.OnSuccessListener
-dontwarn com.google.android.play.core.tasks.Task

# Flutter deferred components - handle missing references
-dontwarn io.flutter.embedding.android.FlutterPlayStoreSplitApplication
-dontwarn io.flutter.embedding.engine.deferredcomponents.PlayStoreDeferredComponentManager
-dontwarn io.flutter.embedding.engine.deferredcomponents.**

# If the above classes are still needed, provide empty implementations
-keep class io.flutter.embedding.android.FlutterPlayStoreSplitApplication {
    public <init>();
}

# Fallback: Keep everything related to play core with empty stubs
-keep,allowobfuscation class com.google.android.play.core.** {
    *;
}
