# Add project specific ProGuard rules here.

# Keep Flutter plugin classes
-keep class io.flutter.plugin.** { *; }
-keep class io.flutter.plugins.** { *; }
-keep class io.flutter.embedding.** { *; }

# Keep Flutter engine classes
-keep class io.flutter.embedding.engine.FlutterEngine { *; }
-keep class io.flutter.embedding.engine.FlutterEngineCache { *; }
-keep class io.flutter.embedding.engine.FlutterJNI { *; }

# Keep Flutter method channel classes
-keep class io.flutter.plugin.common.** { *; }
-keep class io.flutter.plugin.platform.** { *; }

# Keep FlutterApplication and FlutterActivity
-keep class io.flutter.app.FlutterApplication { *; }
-keep class io.flutter.embedding.android.FlutterActivity { *; }
-keep class io.flutter.embedding.android.FlutterFragmentActivity { *; }

# Keep multidex classes
-keep class androidx.multidex.** { *; }

# Keep all native methods (JNI)
-keepclasseswithmembernames,includedescriptorclasses class * {
    native <methods>;
}

# Keep Flutter entry points
-keep class io.flutter.FlutterMain { *; }
-keep class io.flutter.view.FlutterMain { *; }
-keep class io.flutter.view.FlutterCallbackInformation { *; }
-keep class io.flutter.plugin.common.PluginRegistry$PluginRegistrantCallback { *; }

# Keep annotations
-keepattributes RuntimeVisibleAnnotations
-keep @interface io.flutter.embedding.engine.dart.DartExecutor$DartEntrypoint

# Google Play Core (Flutter deferred components)
-dontwarn com.google.android.play.core.**
-dontwarn io.flutter.embedding.android.FlutterPlayStoreSplitApplication
-dontwarn io.flutter.embedding.engine.deferredcomponents.**
