import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:mobischo/components/screens/principal_encadreur/principal_shell.dart';

void main() {
  testWidgets('dashboard activity card fits a 322 by 130 constraint',
      (tester) async {
    await tester.pumpWidget(
      const MaterialApp(
        home: Scaffold(
          body: SizedBox(
            width: 322,
            height: 130,
            child: DashboardActivityCard(
              assetPath: 'assets/images/landing3.png',
              title: 'Biology',
              subtitle: 'Form 4\nTeacher Name\n2026-10-11 • 08:00',
              titleTrailing: '75%',
            ),
          ),
        ),
      ),
    );
    await tester.pump();

    expect(tester.takeException(), isNull);
  });
}
