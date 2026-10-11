import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:http/http.dart' as http;
import 'package:http/testing.dart';
import 'package:mobischo/components/screens/changePassword.dart';
import 'package:mobischo/components/screens/changePasswordSuccess.dart';
import 'package:mobischo/components/screens/principal_encadreur/principal_shell.dart';
import 'package:mobischo/l10n/app_localizations.dart';
import 'package:mobischo/models/user.dart';

void main() {
  final user = User(
    nom: 'Test',
    prenom: 'User',
    contacts: '123',
    sex: 'F',
    email: '',
    login: 'password-test',
    code: 'PASSWORD-TEST',
    account_type: 'enseignant',
    text_password: 'CurrentPass1!',
    address: '',
    admin: '0',
    CodeEtablissement: '',
  );

  Future<void> openChangePassword(
    WidgetTester tester, {
    required http.Client client,
    Locale locale = const Locale('en'),
    bool forcedChange = false,
  }) async {
    await tester.pumpWidget(
      MaterialApp(
        locale: locale,
        theme: ThemeData(splashFactory: NoSplash.splashFactory),
        supportedLocales: AppLocalizations.supportedLocales,
        localizationsDelegates: AppLocalizations.localizationsDelegates,
        home: Scaffold(
          body: Builder(
            builder: (context) => TextButton(
              onPressed: () => Navigator.of(context).push(
                MaterialPageRoute(
                  builder: (_) => ChangePassword(
                    user: user,
                    client: client,
                    postChangeDestination: forcedChange
                        ? const Scaffold(body: Text('Role dashboard'))
                        : null,
                  ),
                ),
              ),
              child: const Text('Open password screen'),
            ),
          ),
        ),
      ),
    );
    await tester.tap(find.text('Open password screen'));
    await tester.pumpAndSettle();
  }

  Future<void> fillPasswordFields(
    WidgetTester tester, {
    String current = 'CurrentPass1!',
    String newPassword = 'Aa1!bcde',
    String confirmation = 'Aa1!bcde',
  }) async {
    final fields = find.byType(TextFormField);
    await tester.enterText(fields.at(0), current);
    await tester.enterText(fields.at(1), newPassword);
    await tester.enterText(fields.at(2), confirmation);
  }

  Future<void> submit(WidgetTester tester) async {
    await tester.ensureVisible(find.text('Sauvegarder'));
    await tester.tap(find.text('Sauvegarder'));
    await tester.pumpAndSettle();
  }

  testWidgets('shows red errors for empty fields', (tester) async {
    final client = MockClient((_) async => http.Response('"Success"', 200));
    addTearDown(client.close);

    await openChangePassword(tester, client: client);
    await submit(tester);

    expect(find.text('Enter your current password.'), findsOneWidget);
    expect(find.text('Enter a new password.'), findsOneWidget);
    expect(find.text('Confirm your new password.'), findsOneWidget);
    for (final error in [
      'Enter your current password.',
      'Enter a new password.',
      'Confirm your new password.',
    ]) {
      final text = tester.widget<Text>(find.text(error));
      expect(text.style?.color,
          Theme.of(tester.element(find.text(error))).colorScheme.error);
    }
  });

  testWidgets('shows a red confirmation mismatch error', (tester) async {
    final client = MockClient((_) async => http.Response('"Success"', 200));
    addTearDown(client.close);

    await openChangePassword(tester, client: client);
    await fillPasswordFields(tester, confirmation: 'Aa1!bcdf');
    await submit(tester);

    final mismatch = find.text('The new passwords do not match.');
    expect(mismatch, findsOneWidget);
    expect(
      tester.widget<Text>(mismatch).style?.color,
      Theme.of(tester.element(mismatch)).colorScheme.error,
    );
  });

  testWidgets('password fields have independent visibility toggles',
      (tester) async {
    final client = MockClient((_) async => http.Response('"Success"', 200));
    addTearDown(client.close);

    await openChangePassword(tester, client: client);
    final fields = find.byType(TextFormField);
    bool isObscured(int index) {
      final editableText = find.descendant(
        of: fields.at(index),
        matching: find.byType(EditableText),
      );
      return tester.widget<EditableText>(editableText).obscureText;
    }

    expect(
      List.generate(3, isObscured),
      [true, true, true],
    );

    await tester.tap(find.byIcon(Icons.visibility_off).first);
    await tester.pump();
    expect(
      List.generate(3, isObscured),
      [false, true, true],
    );

    await tester.tap(find.byIcon(Icons.visibility_off).first);
    await tester.pump();
    expect(
      List.generate(3, isObscured),
      [false, false, true],
    );
  });

  testWidgets('keeps server rejection errors visible in the screen',
      (tester) async {
    final client = MockClient((_) async => http.Response('"Error"', 200));
    addTearDown(client.close);

    await openChangePassword(tester, client: client);
    await fillPasswordFields(tester);
    await submit(tester);

    expect(find.text('Could not change the password.'), findsOneWidget);
    expect(find.byType(ChangePasswordSuccess), findsNothing);
  });

  testWidgets('shows Laravel validation errors inside the form',
      (tester) async {
    final client = MockClient(
      (_) async => http.Response(
        jsonEncode({
          'message': 'The given data was invalid.',
          'errors': {
            'current_password': ['The current password is incorrect.'],
          },
        }),
        422,
      ),
    );
    addTearDown(client.close);

    await openChangePassword(tester, client: client);
    await fillPasswordFields(tester);
    await submit(tester);

    expect(find.text('The current password is incorrect.'), findsOneWidget);
    expect(find.byType(ChangePasswordSuccess), findsNothing);
  });

  testWidgets('keeps network errors visible without reporting success',
      (tester) async {
    final client = MockClient(
      (_) async => throw http.ClientException('offline'),
    );
    addTearDown(client.close);

    await openChangePassword(tester, client: client);
    await fillPasswordFields(tester);
    await submit(tester);

    expect(find.text('Connection error. Please try again.'), findsOneWidget);
    expect(find.byType(ChangePasswordSuccess), findsNothing);
  });

  testWidgets('returns to the previous page from the Back button',
      (tester) async {
    final client = MockClient((_) async => http.Response('"Success"', 200));
    addTearDown(client.close);

    await openChangePassword(tester, client: client);
    await tester.tap(find.byTooltip('Back'));
    await tester.pumpAndSettle();

    expect(find.text('Open password screen'), findsOneWidget);
  });

  testWidgets(
      'forced password-change Back button returns without opening dashboard',
      (tester) async {
    final client = MockClient((_) async => http.Response('"Success"', 200));
    addTearDown(client.close);

    await openChangePassword(
      tester,
      client: client,
      forcedChange: true,
    );
    await tester.tap(find.byTooltip('Back'));
    await tester.pumpAndSettle();

    expect(find.text('Open password screen'), findsOneWidget);
    expect(find.text('Role dashboard'), findsNothing);
  });

  testWidgets('navigates to success only after backend confirmation',
      (tester) async {
    Map<String, String>? requestBody;
    final client = MockClient((request) async {
      requestBody = request.bodyFields;
      return http.Response(jsonEncode('Success'), 200);
    });
    addTearDown(client.close);

    await openChangePassword(tester, client: client);
    await fillPasswordFields(tester);
    await submit(tester);

    expect(requestBody?['action'], 'CHANGE PASSWORD');
    expect(requestBody?['current_password'], 'CurrentPass1!');
    expect(requestBody?['new_password'], 'Aa1!bcde');
    expect(requestBody?['new_password_confirmation'], 'Aa1!bcde');
    expect(find.byType(ChangePasswordSuccess), findsOneWidget);
  });

  test('success Home routing recognizes Principal-shell account types', () {
    for (final accountType in [
      'principal',
      'encadreur',
      'principal_encadreur',
      'administrateur',
    ]) {
      expect(PrincipalShell.usesPrincipalShellFor(accountType), isTrue);
    }
    expect(PrincipalShell.usesPrincipalShellFor('enseignant'), isFalse);
  });

  testWidgets('shows success before returning from forced password change',
      (tester) async {
    final client =
        MockClient((_) async => http.Response(jsonEncode('Success'), 200));
    addTearDown(client.close);

    await openChangePassword(
      tester,
      client: client,
      forcedChange: true,
    );
    await fillPasswordFields(tester);
    await submit(tester);

    expect(find.text('Role dashboard'), findsOneWidget);
    expect(find.text('Password changed successfully'), findsOneWidget);
  });

  testWidgets('localizes inline password validation errors to French',
      (tester) async {
    final client = MockClient((_) async => http.Response('"Success"', 200));
    addTearDown(client.close);

    await openChangePassword(
      tester,
      client: client,
      locale: const Locale('fr'),
    );
    await fillPasswordFields(
      tester,
      newPassword: 'Aa1!bcd',
      confirmation: 'Aa1!bcd',
    );
    await submit(tester);

    expect(
      find.text('Le mot de passe doit contenir au moins 8 caractères.'),
      findsOneWidget,
    );
  });
}
