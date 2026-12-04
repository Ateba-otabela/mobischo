import 'package:firebase_core/firebase_core.dart';
import 'package:flutter/foundation.dart';

FirebaseOptions? firebaseOptionsForCurrentPlatform() {
  if (kIsWeb || defaultTargetPlatform != TargetPlatform.android) return null;

  return const FirebaseOptions(
    apiKey: 'AIzaSyCO28JKLtXmMK3aIu6AD8Bv3CxMymXf3IU',
    appId: '1:453135274280:android:d746041d974851ef50c01d',
    messagingSenderId: '453135274280',
    projectId: 'mobischo-8f908',
    storageBucket: 'mobischo-8f908.firebasestorage.app',
  );
}