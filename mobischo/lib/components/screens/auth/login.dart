// ignore_for_file: avoid_unnecessary_containers, unused_field, prefer_final_fields, import_of_legacy_library_into_null_safe, use_build_context_synchronously, unused_local_variable, avoid_print, no_leading_underscores_for_local_identifiers

import 'dart:async';
import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:mobischo/l10n/app_localizations.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:http/http.dart' as http;
import 'package:mobischo/services/mobile_api_service.dart';
import 'package:mobischo/services/notification_service.dart';

import '../../../home.dart';
import '../../../models/user.dart';
import '../../../utils/custom_button.dart';
import '../../../utils/custom_input.dart';
import '../../../utils/custom_theme.dart';
import '../changePassword.dart';
import '../principal_encadreur/principal_shell.dart';

class LoginScreen extends StatefulWidget {
  final http.Client? client;
  final Future<void> Function(User user, String token)? sessionSaver;
  final Widget Function(User user)? dashboardBuilder;

  const LoginScreen({
    Key? key,
    this.client,
    this.sessionSaver,
    this.dashboardBuilder,
  }) : super(key: key);

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final TextEditingController _login = TextEditingController();
  final TextEditingController _password = TextEditingController();
  bool _isSubmitting = false;
  bool _defaultPasswordDialogVisible = false;

  void _showLoginMessage(String message) {
    if (!mounted) return;
    final messenger = ScaffoldMessenger.of(context);
    messenger
      ..hideCurrentSnackBar()
      ..showSnackBar(SnackBar(content: Text(message)));
  }

  Future<void> _showDefaultPasswordSecurityDialog({
    required User user,
    required Widget destination,
  }) async {
    if (!mounted || _defaultPasswordDialogVisible) {
      return;
    }

    _defaultPasswordDialogVisible = true;
    final l10n = AppLocalizations.of(context);
    final shouldUsePrincipalShell =
        PrincipalShell.usesPrincipalShellFor(user.account_type);

    try {
      final result = await showDialog<bool>(
        context: context,
        barrierDismissible: false,
        builder: (dialogContext) {
          final dialogTheme = Theme.of(dialogContext);
          return AlertDialog(
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(18),
            ),
            title: Row(
              children: [
                Container(
                  width: 36,
                  height: 36,
                  decoration: BoxDecoration(
                    color: dialogTheme.colorScheme.errorContainer,
                    shape: BoxShape.circle,
                  ),
                  alignment: Alignment.center,
                  child: Icon(
                    Icons.shield_outlined,
                    color: dialogTheme.colorScheme.onErrorContainer,
                    size: 24,
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: Text(
                    l10n.defaultPasswordSecurityTitle,
                    style: dialogTheme.textTheme.titleLarge?.copyWith(
                      color: dialogTheme.colorScheme.onSurface,
                    ),
                  ),
                ),
              ],
            ),
            content: ConstrainedBox(
              constraints: const BoxConstraints(maxWidth: 420),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    l10n.defaultPasswordSecurityMessage,
                    style: dialogTheme.textTheme.bodyMedium?.copyWith(
                      color: dialogTheme.colorScheme.onSurface,
                    ),
                  ),
                  const SizedBox(height: 12),
                  Text(
                    l10n.defaultPasswordSecurityPrompt,
                    style: dialogTheme.textTheme.bodyMedium?.copyWith(
                      color: dialogTheme.colorScheme.onSurfaceVariant,
                    ),
                  ),
                ],
              ),
            ),
            actionsPadding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
            actions: [
              OutlinedButton(
                onPressed: () => Navigator.of(dialogContext).pop(false),
                child: Text(l10n.continueToDashboard),
              ),
              FilledButton(
                onPressed: () => Navigator.of(dialogContext).pop(true),
                child: Text(l10n.changePasswordNow),
              ),
            ],
            actionsAlignment: MainAxisAlignment.spaceBetween,
          );
        },
      );

      if (!mounted) return;

      if (result == true) {
        await Navigator.of(context).pushReplacement(
          MaterialPageRoute(
            builder: (_) => ChangePassword(
              user: user,
              postChangeDestination: destination,
            ),
          ),
        );
        return;
      }

      if (result == false) {
        final activeDestination =
            shouldUsePrincipalShell ? PrincipalShell(user: user) : destination;

        Navigator.push(
          context,
          MaterialPageRoute(builder: (_) => activeDestination),
        );
      }
    } finally {
      if (mounted) {
        _defaultPasswordDialogVisible = false;
      }
    }
  }

  Future<void> login() async {
    if (_isSubmitting) return;

    final l10n = AppLocalizations.of(context);
    if (_login.text == '' || _password.text == '') {
      Fluttertoast.showToast(
          msg: l10n.emptyFields,
          toastLength: Toast.LENGTH_LONG,
          gravity: ToastGravity.CENTER,
          fontSize: 16.0);
      return;
    }

    setState(() => _isSubmitting = true);
    try {
      const url = 'https://mobischo.com/api/mobile/login';
      final requestBody = <String, String>{
        'action': 'LOGIN',
        'login': _login.text,
        'text_password': _password.text,
      };

      http.Response response;
      try {
        response =
            await (widget.client?.post(Uri.parse(url), body: requestBody) ??
                    http.post(Uri.parse(url), body: requestBody))
                .timeout(const Duration(seconds: 20));
      } on Exception catch (error) {
        debugPrint('Mobile login transport failed (${error.runtimeType}).');
        _showLoginMessage(l10n.connectionError);
        return;
      }

      if (!mounted) return;
      if (response.statusCode < 200 || response.statusCode >= 300) {
        debugPrint(
          'Mobile login rejected with HTTP ${response.statusCode}.',
        );
        _showLoginMessage(
          response.statusCode >= 500
              ? l10n.loginServerError
              : l10n.connectionError,
        );
        return;
      }

      dynamic data;
      try {
        data = json.decode(response.body);
      } on FormatException catch (error) {
        debugPrint(
          'Mobile login response parsing failed (${error.runtimeType}).',
        );
        _showLoginMessage(l10n.connectionError);
        return;
      }

      if (data == 'Error') {
        _showLoginMessage(l10n.incorrectLogin);
        return;
      }

      if (data is! List ||
          data.length != 1 ||
          data.first is! Map<String, dynamic>) {
        debugPrint('Mobile login response had an unexpected structure.');
        _showLoginMessage(l10n.connectionError);
        return;
      }

      final loginData = data.first as Map<String, dynamic>;
      late final User user;
      try {
        user = User.fromJson(loginData);
        if (user.token.trim().isEmpty) {
          throw const FormatException('Missing authentication token.');
        }
      } on FormatException catch (error) {
        debugPrint(
          'Mobile login user parsing failed (${error.runtimeType}).',
        );
        _showLoginMessage(l10n.connectionError);
        return;
      } on TypeError catch (error) {
        debugPrint(
          'Mobile login user parsing failed (${error.runtimeType}).',
        );
        _showLoginMessage(l10n.connectionError);
        return;
      }

      final mustChangePassword = loginData['must_change_password'] == true;
      try {
        final saveSession = widget.sessionSaver ?? MobileApiService.saveSession;
        await saveSession(user, user.token);
      } on Object catch (error) {
        debugPrint(
          'Mobile login session persistence failed (${error.runtimeType}).',
        );
        _showLoginMessage(l10n.loginSessionError);
        return;
      }

      if (!mounted) return;
      unawaited(_registerDeviceAfterLogin());

      final shouldUsePrincipalShell =
          PrincipalShell.usesPrincipalShellFor(user.account_type);
      final destination = shouldUsePrincipalShell
          ? PrincipalShell(user: user)
          : widget.dashboardBuilder?.call(user) ??
              Home(user: user, selectedPage: 0);

      if (mustChangePassword) {
        await _showDefaultPasswordSecurityDialog(
          user: user,
          destination: destination,
        );
        return;
      }

      if (shouldUsePrincipalShell) {
        debugPrint(
          '[MobischoAI] Principal login token present='
          '${user.aiToken.trim().isNotEmpty}',
        );
        Navigator.push(
          context,
          MaterialPageRoute(builder: (_) => PrincipalShell(user: user)),
        );
      } else {
        Navigator.push(
          context,
          MaterialPageRoute(builder: (_) => destination),
        );
      }
    } on Exception catch (error) {
      debugPrint('Mobile login failed (${error.runtimeType}).');
      _showLoginMessage(l10n.connectionError);
    } finally {
      if (mounted) {
        setState(() => _isSubmitting = false);
      }
    }
  }

  Future<void> _registerDeviceAfterLogin() async {
    try {
      final fcmToken = await NotificationService.instance.getCurrentToken();
      if (fcmToken == null || fcmToken.isEmpty) return;

      await MobileApiService.registerDevice(
        fcmToken,
        MobileApiService.devicePlatform,
      );
    } on Exception catch (error) {
      debugPrint('Login device registration skipped (${error.runtimeType}).');
    }
  }

  @override
  Widget build(BuildContext context) {
    final _formKey = GlobalKey<FormState>();
    final l10n = AppLocalizations.of(context);

    return Scaffold(
      body: Center(
        child: Form(
            key: _formKey,
            child: Wrap(
              children: [
                Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Image(
                      image: AssetImage('assets/images/icon.png'),
                      width: 80,
                      height: 80,
                    ),
                    Text(
                      'MOBISCHO',
                      style: Theme.of(context).textTheme.headlineLarge,
                      textAlign: TextAlign.center,
                    ),
                    Text(
                      l10n.loginTitle,
                      style: Theme.of(context).textTheme.bodySmall,
                      textAlign: TextAlign.center,
                    ),
                    const SizedBox(
                      height: 20,
                    ),
                    Padding(
                      padding: const EdgeInsets.all(10),
                      child: Container(
                        padding: const EdgeInsets.all(20),
                        decoration: CustomTheme.getCardDecoration(),
                        child: Column(
                          children: [
                            CustomInput(
                                controller: _login,
                                hintText: 'username1234',
                                labelText: l10n.login,
                                isPassword: false,
                                prefixIcon: Icons.person,
                                surfixIcon: Icons.lock_outline_rounded,
                                readOnly: false,
                                borderColor: Colors.grey,
                                helperText: ""),
                            const SizedBox(
                              height: 2,
                            ),
                            CustomInput(
                                controller: _password,
                                hintText: '********',
                                labelText: l10n.password,
                                isPassword: true,
                                prefixIcon: Icons.lock,
                                surfixIcon: Icons.lock_outline_rounded,
                                enablePasswordToggle: true,
                                readOnly: false,
                                borderColor: Colors.grey,
                                helperText: ""),
                            const SizedBox(
                              height: 20,
                            ),
                            CustomButton(
                                text: l10n.signIn,
                                loading: _isSubmitting,
                                onPress: login),
                            const SizedBox(
                              height: 20,
                            ),
                            Center(
                              child: Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Text(
                                    l10n.forgotPassword,
                                    style:
                                        Theme.of(context).textTheme.bodySmall,
                                    textAlign: TextAlign.center,
                                  ),
                                  InkWell(
                                      child: Text(
                                        l10n.reset,
                                        style: const TextStyle(
                                            color: CustomTheme.blue),
                                      ),
                                      onTap: () => () {}),
                                ],
                              ),
                            )
                          ],
                        ),
                      ),
                    ),
                  ],
                ),
              ],
            )),
      ),
    );
  }
}
