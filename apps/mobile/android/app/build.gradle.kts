plugins {
    id("com.android.application")
    id("dev.flutter.flutter-gradle-plugin")
}

val releaseStore = providers.environmentVariable("AVENZIA_ANDROID_STORE_FILE")
val releaseStorePassword = providers.environmentVariable("AVENZIA_ANDROID_STORE_PASSWORD")
val releaseAlias = providers.environmentVariable("AVENZIA_ANDROID_KEY_ALIAS")
val releaseKeyPassword = providers.environmentVariable("AVENZIA_ANDROID_KEY_PASSWORD")
val releaseCredentialsPresent = listOf(releaseStore, releaseStorePassword, releaseAlias, releaseKeyPassword)
    .all { it.isPresent }

android {
    namespace = "com.avenzia.socials"
    compileSdk = flutter.compileSdkVersion
    ndkVersion = flutter.ndkVersion

    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_17
        targetCompatibility = JavaVersion.VERSION_17
    }

    defaultConfig {
        applicationId = "com.avenzia.socials"
        minSdk = flutter.minSdkVersion
        targetSdk = flutter.targetSdkVersion
        versionCode = flutter.versionCode
        versionName = flutter.versionName
    }

    if (releaseCredentialsPresent) {
        signingConfigs.create("avenziaRelease") {
            storeFile = file(releaseStore.get())
            storePassword = releaseStorePassword.get()
            keyAlias = releaseAlias.get()
            keyPassword = releaseKeyPassword.get()
        }
        buildTypes.getByName("release").signingConfig = signingConfigs.getByName("avenziaRelease")
    }
}

gradle.taskGraph.whenReady {
    if (!releaseCredentialsPresent && allTasks.any {
        it.project == project && (it.name.startsWith("packageRelease") || it.name == "bundleRelease")
    }) {
        throw GradleException("Configurez les quatre variables AVENZIA_ANDROID de signature avant un build release.")
    }
}

kotlin {
    compilerOptions {
        jvmTarget = org.jetbrains.kotlin.gradle.dsl.JvmTarget.JVM_17
    }
}

flutter {
    source = "../.."
}
