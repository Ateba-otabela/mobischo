import 'dart:async';
import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:http/http.dart' as http;
import 'package:http/testing.dart';
import 'package:mobischo/components/screens/auth/login.dart';
import 'package:mobischo/components/screens/changePassword.dart';
import 'package:mobischo/l10n/app_localizations.dart';
import 'package:mobischo/models/user.dart';
import 'package:mobischo/utils/custom_theme.dart';

void main() {
  Future<void> pumpLogin(
    WidgetTester tester,
    http.Client client, {
    Locale locale = const Locale('en'),
    ThemeData? theme,
    Future<void> Function(User user, String token)? sessionSaver,
    Widget Function(User user)? dashboardBuilder,
  }) async {
    await tester.pumpWidget(
      MaterialApp(
        locale: locale,
        theme: theme ?? ThemeData.light(),
        supportedLocales: AppLocalizations.supportedLocales,
        localizationsDelegates: AppLocalizations.localizationsDelegates,
        home: LoginScreen(
          client: client,
          sessionSaver: sessionSaver,
          dashboardBuilder: dashboardBuilder,
        ),
      ),
    );
    final fields = find.byType(TextFormField);
    await tester.enterText(fields.at(0), 'test-login');
    await tester.enterText(fields.at(1), 'test-password');
  }

  Future<void> submit(WidgetTester tester) async {
    await tester.tap(find.text('Sign in'));
    await tester.pump();
    await tester.pump(const Duration(milliseconds: 400));
  }

  Future<void> pumpTransition(WidgetTester tester) async {
    await tester.pump();
    await tester.pump(const Duration(milliseconds: 400));
  }

  testWidgets('shows the dedicated message for HTTP 500', (tester) async {
    final client = MockClient((_) async => http.Response(
          '<html>internal error</html>',
          500,
          headers: {'content-type': 'text/html'},
        ));
    addTearDown(client.close);

    await pumpLogin(tester, client);
    await submit(tester);

    expect(
      find.text(
        'The server encountered an error. Login could not be completed. Please try again later.',
      ),
      findsOneWidget,
    );
    expect(find.text('Incorrect login details.'), findsNothing);
  });

  testWidgets('preserves the invalid-credentials response', (tester) async {
    final client = MockClient((_) async => http.Response(
          jsonEncode('Error'),
          200,
          headers: {'content-type': 'application/json'},
        ));
    addTearDown(client.close);

    await pumpLogin(tester, client);
    await submit(tester);

    expect(find.text('Incorrect login details.'), findsOneWidget);
  });

  testWidgets(
      'shows the default-password security dialog instead of redirecting automatically',
      (tester) async {
    final client = MockClient((_) async => http.Response(
          jsonEncode([
            {
              'login': 'test-login',
              'code': 'TEST-USER',
              'account_type': 'enseignant',
              'token': 'test-token',
              'must_change_password': true,
            }
          ]),
          200,
          headers: {'content-type': 'application/json'},
        ));
    addTearDown(client.close);

    await pumpLogin(
      tester,
      client,
      dashboardBuilder: (_) => const Text('Teacher dashboard'),
    );
    await submit(tester);

    expect(
      find.text('Security Alert: Default Password Detected'),
      findsOneWidget,
    );
    expect(find.text('Change Password'), findsOneWidget);
    expect(find.text('Continue to Dashboard'), findsNothing);
    expect(find.text('Teacher dashboard'), findsNothing);
  });

  testWidgets('security dialog text and icon contrast in light and dark themes',
      (tester) async {
    final client = MockClient((_) async => http.Response(
          jsonEncode([
            {
              'login': 'test-login',
              'code': 'TEST-USER',
              'account_type': 'enseignant',
              'token': 'test-token',
              'must_change_password': true,
            }
          ]),
          200,
          headers: {'content-type': 'application/json'},
        ));
    addTearDown(client.close);

    for (final theme in [CustomTheme.getTheme(), ThemeData.dark()]) {
      await pumpLogin(
        tester,
        client,
        theme: theme,
        dashboardBuilder: (_) => const Text('Teacher dashboard'),
      );
      await submit(tester);

      final scheme = theme.colorScheme;
      final title = tester.widget<Text>(
        find.text('Security Alert: Default Password Detected'),
      );
      final titleColor = title.style!.color!;
      expect(titleColor, scheme.onSurface);
      expect(_contrastRatio(titleColor, scheme.surface),
          greaterThanOrEqualTo(4.5));

      final icon = tester.widget<Icon>(find.byIcon(Icons.shield_outlined));
      final iconContainer = tester.widget<Container>(
        find
            .ancestor(
              of: find.byIcon(Icons.shield_outlined),
              matching: find.byType(Container),
            )
            .first,
      );
      final iconBackground =
          (iconContainer.decoration! as BoxDecoration).color!;
      expect(icon.color, scheme.onErrorContainer);
      expect(iconBackground, scheme.errorContainer);
      expect(
        _contrastRatio(icon.color!, iconBackground),
        greaterThanOrEqualTo(3),
      );

      expect(find.text('Change Password'), findsOneWidget);
      expect(find.text('Continue to Dashboard'), findsNothing);
      await tester.tap(find.text('Change Password'));
      await pumpTransition(tester);
      expect(find.byType(ChangePassword), findsOneWidget);
    }
  });

  testWidgets(
      'opens the existing change-password screen from the default-password dialog',
      (tester) async {
    final client = MockClient((_) async => http.Response(
          jsonEncode([
            {
              'login': 'test-login',
              'code': 'TEST-USER',
              'account_type': 'enseignant',
              'token': 'test-token',
              'must_change_password': true,
            }
          ]),
          200,
          headers: {'content-type': 'application/json'},
        ));
    addTearDown(client.close);

    await pumpLogin(
      tester,
      client,
      dashboardBuilder: (_) => const Text('Teacher dashboard'),
    );
    await tester.tap(find.text('Sign in'));
    await tester.pump();
    await tester.pump(const Duration(milliseconds: 400));
    await tester.tap(find.text('Change Password'));
    await pumpTransition(tester);

    expect(find.byType(ChangePassword), findsOneWidget);
  });

  testWidgets(
      'mandatory password-change popup persists and prevents navigation to the dashboard',
      (tester) async {
    final client = MockClient((_) async => http.Response(
          jsonEncode([
            {
              'login': 'test-login',
              'code': 'TEST-USER',
              'account_type': 'enseignant',
              'token': 'test-token',
              'must_change_password': true,
            }
          ]),
          200,
          headers: {'content-type': 'application/json'},
        ));
    addTearDown(client.close);

    await pumpLogin(
      tester,
      client,
      dashboardBuilder: (_) => const Text('Teacher dashboard'),
    );
    await tester.tap(find.text('Sign in'));
    await tester.pump();
    await tester.pump(const Duration(milliseconds: 400));

    expect(
      find.text('Security Alert: Default Password Detected'),
      findsOneWidget,
    );
    expect(find.text('Teacher dashboard'), findsNothing);
    expect(find.text('Continue to Dashboard'), findsNothing);

    // Dialog persists across time without auto-dismissing
    await tester.pump(const Duration(seconds: 5));
    expect(
      find.text('Security Alert: Default Password Detected'),
      findsOneWidget,
    );
    expect(find.text('Teacher dashboard'), findsNothing);

    // Tapping the barrier does not dismiss the dialog
    await tester.tapAt(const Offset(10, 10));
    await tester.pump();
    await tester.pump(const Duration(milliseconds: 400));
    expect(
      find.text('Security Alert: Default Password Detected'),
      findsOneWidget,
    );
    expect(find.text('Teacher dashboard'), findsNothing);
  });

  testWidgets(
      'renders the French default-password copy when the locale is French',
      (tester) async {
    final client = MockClient((_) async => http.Response(
          jsonEncode([
            {
              'login': 'test-login',
              'code': 'TEST-USER',
              'account_type': 'enseignant',
              'token': 'test-token',
              'must_change_password': true,
            }
          ]),
          200,
          headers: {'content-type': 'application/json'},
        ));
    addTearDown(client.close);

    await pumpLogin(
      tester,
      client,
      locale: const Locale('fr'),
      dashboardBuilder: (_) => const Text('Tableau de bord enseignant'),
    );
    await tester.tap(find.text('Se connecter'));
    await tester.pumpAndSettle();

    expect(
      find.text('Alerte de sécurité : mot de passe par défaut détecté'),
      findsOneWidget,
    );
    expect(find.text('Changer le mot de passe'), findsOneWidget);
    expect(find.text('Continuer vers le tableau de bord'), findsNothing);
  });

  testWidgets('saves a valid user session and opens the teacher dashboard',
      (tester) async {
    final client = MockClient((_) async => http.Response(
          jsonEncode([
            {
              'login': 'test-login',
              'code': 'TEST-USER',
              'account_type': 'enseignant',
              'token': 'test-token',
            }
          ]),
          200,
          headers: {'content-type': 'application/json'},
        ));
    addTearDown(client.close);

    User? savedUser;
    String? savedToken;
    await pumpLogin(
      tester,
      client,
      dashboardBuilder: (_) => const Text('Teacher dashboard'),
      sessionSaver: (user, token) async {
        savedUser = user;
        savedToken = token;
      },
    );
    await tester.tap(find.text('Sign in'));
    await tester.pump();
    await tester.pump(const Duration(milliseconds: 400));

    expect(savedUser?.code, 'TEST-USER');
    expect(savedToken, 'test-token');
    expect(find.text('Teacher dashboard'), findsOneWidget);
  });

  testWidgets('handles malformed JSON without exposing its body',
      (tester) async {
    const privateResponse = '<html>private server detail</html>';
    final client = MockClient((_) async => http.Response(
          privateResponse,
          200,
          headers: {'content-type': 'text/html'},
        ));
    addTearDown(client.close);

    await pumpLogin(tester, client);
    await submit(tester);

    expect(find.text('Connection error. Please try again.'), findsOneWidget);
    expect(find.text(privateResponse), findsNothing);
    expect(find.textContaining('private server detail'), findsNothing);
  });

  testWidgets('handles transport exceptions and restores the submit button',
      (tester) async {
    final client = MockClient(
        (_) async => throw http.ClientException('private transport details'));
    addTearDown(client.close);

    await pumpLogin(tester, client);
    await submit(tester);

    expect(find.text('Connection error. Please try again.'), findsOneWidget);
    expect(find.text('Sign in'), findsOneWidget);
    expect(find.textContaining('private transport details'), findsNothing);
  });

  testWidgets('handles session persistence failure without navigating',
      (tester) async {
    final client = MockClient((_) async => http.Response(
          jsonEncode([
            {
              'login': 'test-login',
              'code': 'TEST-USER',
              'account_type': 'enseignant',
              'token': 'test-token',
            }
          ]),
          200,
          headers: {'content-type': 'application/json'},
        ));
    addTearDown(client.close);

    await pumpLogin(
      tester,
      client,
      sessionSaver: (_, __) async => throw StateError('private storage detail'),
    );
    await submit(tester);

    expect(
      find.text(
        "Your session couldn't be saved on this device. Please try again.",
      ),
      findsOneWidget,
    );
    expect(find.text('MOBISCHO'), findsOneWidget);
    expect(find.text('private storage detail'), findsNothing);
    expect(find.text('test-token'), findsNothing);
  });

  testWidgets('disables repeated submissions while the request is pending',
      (tester) async {
    final responseCompleter = Completer<http.Response>();
    var requestCount = 0;
    final client = MockClient((_) {
      requestCount++;
      return responseCompleter.future;
    });
    addTearDown(client.close);

    await pumpLogin(tester, client);
    await tester.tap(find.text('Sign in'));
    await tester.pump();

    final button = tester.widget<MaterialButton>(find.byType(MaterialButton));
    expect(button.onPressed, isNull);
    expect(requestCount, 1);

    responseCompleter.complete(http.Response('Error', 500));
    await tester.pumpAndSettle();
    expect(
        find.text(
            'The server encountered an error. Login could not be completed. Please try again later.'),
        findsOneWidget);
  });
}

double _contrastRatio(Color first, Color second) {
  final firstLuminance = first.computeLuminance();
  final secondLuminance = second.computeLuminance();
  final lighter =
      firstLuminance > secondLuminance ? firstLuminance : secondLuminance;
  final darker =
      firstLuminance > secondLuminance ? secondLuminance : firstLuminance;
  return (lighter + 0.05) / (darker + 0.05);
}
