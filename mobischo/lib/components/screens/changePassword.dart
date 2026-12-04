// ignore_for_file: avoid_unnecessary_containers, unused_field, prefer_final_fields, import_of_legacy_library_into_null_safe, use_build_context_synchronously, unused_local_variable, avoid_print, no_leading_underscores_for_local_identifiers, file_names, non_constant_identifier_names

import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:google_mobile_ads/google_mobile_ads.dart';
import 'package:mobischo/components/screens/changePasswordSuccess.dart';
import 'package:mobischo/utils/custom_button.dart';
import 'package:mobischo/models/user.dart';

import 'package:mobischo/utils/custom_input.dart';
import 'package:mobischo/utils/custom_theme.dart';
import 'package:mobischo/utils/password_validation.dart';
import 'package:mobischo/services/mobile_api_service.dart';
import 'package:http/http.dart' as http;
import 'package:mobischo/l10n/app_localizations.dart';
import 'package:mobischo/l10n/ui_text.dart';

class ChangePassword extends StatefulWidget {
  final User user;
  final Widget? postChangeDestination;
  final http.Client? client;
  const ChangePassword({
    Key? key,
    required this.user,
    this.postChangeDestination,
    this.client,
  }) : super(key: key);

  @override
  State<ChangePassword> createState() => _ChangePasswordState();
}

class _ChangePasswordState extends State<ChangePassword> {
  InterstitialAd? _interstitialAd;
  int _numInterstitialLoadAttempts = 0;
  int maxFailedLoadAttempts = 3;

  bool isLoaded = false;

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    _createInterstitialAd();
  }

  void _createInterstitialAd() {
    InterstitialAd.load(
        adUnitId: 'ca-app-pub-2496623977736610/2133664237',
        // adUnitId: 'ca-app-pub-2496623977736610/2133664237',
        request: const AdRequest(),
        adLoadCallback: InterstitialAdLoadCallback(
          onAdLoaded: (InterstitialAd ad) {
            if (!mounted) {
              ad.dispose();
              return;
            }
            _interstitialAd = ad;
            _numInterstitialLoadAttempts = 0;
            _interstitialAd!.setImmersiveMode(true);

            setState(() {
              isLoaded = true;
            });
          },
          onAdFailedToLoad: (LoadAdError error) {
            _numInterstitialLoadAttempts += 1;
            _interstitialAd = null;
            if (mounted &&
                _numInterstitialLoadAttempts < maxFailedLoadAttempts) {
              _createInterstitialAd();
            }
          },
        ));
  }

  final TextEditingController _new_password = TextEditingController();
  final TextEditingController _confirm_new_password = TextEditingController();
  final TextEditingController _password = TextEditingController();
  String? _currentPasswordError;
  String? _newPasswordError;
  String? _confirmationPasswordError;
  String? _requestError;
  bool _isSubmitting = false;
  bool _hasSubmitted = false;

  @override
  void initState() {
    super.initState();
    _password.addListener(_onCurrentPasswordChanged);
    _new_password.addListener(_onNewPasswordChanged);
    _confirm_new_password.addListener(_onConfirmationPasswordChanged);
  }

  @override
  void dispose() {
    _password
      ..removeListener(_onCurrentPasswordChanged)
      ..dispose();
    _new_password
      ..removeListener(_onNewPasswordChanged)
      ..dispose();
    _confirm_new_password
      ..removeListener(_onConfirmationPasswordChanged)
      ..dispose();
    _interstitialAd?.dispose();
    super.dispose();
  }

  void _onCurrentPasswordChanged() {
    if (!_hasSubmitted && _requestError == null) return;
    setState(() {
      _requestError = null;
      _currentPasswordError = _password.text.trim().isEmpty
          ? AppLocalizations.of(context).currentPasswordRequired
          : null;
    });
  }

  void _onNewPasswordChanged() {
    if (!_hasSubmitted && _requestError == null) return;
    final l10n = AppLocalizations.of(context);
    setState(() {
      _requestError = null;
      _newPasswordError = _newPasswordValidationMessage(l10n);
      _confirmationPasswordError = _confirmationValidationMessage(l10n);
    });
  }

  void _onConfirmationPasswordChanged() {
    if (!_hasSubmitted && _requestError == null) return;
    setState(() {
      _requestError = null;
      _confirmationPasswordError =
          _confirmationValidationMessage(AppLocalizations.of(context));
    });
  }

  String? _newPasswordValidationMessage(AppLocalizations l10n) {
    if (_new_password.text.isEmpty) return l10n.newPasswordRequired;

    final messages = validateStrongPassword(_new_password.text)
        .map((error) => _passwordErrorMessage(l10n, error))
        .toList();
    return messages.isEmpty ? null : messages.join('\n');
  }

  String? _confirmationValidationMessage(AppLocalizations l10n) {
    if (_confirm_new_password.text.isEmpty) {
      return l10n.confirmPasswordRequired;
    }
    if (_new_password.text != _confirm_new_password.text) {
      return l10n.passwordMismatch;
    }
    return null;
  }

  String _passwordErrorMessage(
    AppLocalizations l10n,
    PasswordValidationError error,
  ) {
    switch (error) {
      case PasswordValidationError.minimumLength:
        return l10n.passwordMinimumLength;
      case PasswordValidationError.uppercaseLetter:
        return l10n.passwordUppercaseRequired;
      case PasswordValidationError.lowercaseLetter:
        return l10n.passwordLowercaseRequired;
      case PasswordValidationError.number:
        return l10n.passwordNumberRequired;
      case PasswordValidationError.specialCharacter:
        return l10n.passwordSpecialCharacterRequired;
      case PasswordValidationError.spaces:
        return l10n.passwordSpacesNotAllowed;
      case PasswordValidationError.defaultPassword:
        return l10n.passwordDefaultNotAllowed;
    }
  }

  bool _validateFields() {
    final l10n = AppLocalizations.of(context);
    setState(() {
      _hasSubmitted = true;
      _requestError = null;
      _currentPasswordError =
          _password.text.trim().isEmpty ? l10n.currentPasswordRequired : null;
      _newPasswordError = _newPasswordValidationMessage(l10n);
      _confirmationPasswordError = _confirmationValidationMessage(l10n);
    });

    return _currentPasswordError == null &&
        _newPasswordError == null &&
        _confirmationPasswordError == null;
  }

  Widget _inlineError(String? message) {
    if (message == null) return const SizedBox.shrink();

    return Padding(
      padding: const EdgeInsets.only(top: 6, left: 12, right: 12),
      child: Align(
        alignment: Alignment.centerLeft,
        child: Text(
          message,
          style: TextStyle(
            color: Theme.of(context).colorScheme.error,
            fontSize: 13,
          ),
        ),
      ),
    );
  }

  String _safeServerMessage(String message) {
    final trimmed = message
        .replaceAll(RegExp(r'<[^>]*>'), '')
        .replaceAll(RegExp(r'[\r\n\t]+'), ' ')
        .trim();
    return trimmed.length > 240 ? trimmed.substring(0, 240) : trimmed;
  }

  String _serverErrorMessage(http.Response response, AppLocalizations l10n) {
    if (response.statusCode == 422 && response.body.trim().isNotEmpty) {
      try {
        final decoded = json.decode(response.body);
        if (decoded is Map<String, dynamic>) {
          final errors = decoded['errors'];
          if (errors is Map<String, dynamic>) {
            for (final value in errors.values) {
              if (value is List && value.isNotEmpty && value.first is String) {
                return _safeServerMessage(value.first as String);
              }
              if (value is String && value.trim().isNotEmpty) {
                return _safeServerMessage(value);
              }
            }
          }
        }
      } on FormatException {
        return l10n.passwordChangeError;
      }
    }
    return l10n.passwordChangeError;
  }

  Future<void> changepassword(BuildContext cont) async {
    if (_isSubmitting) return;

    if (!_validateFields()) return;

    setState(() {
      _isSubmitting = true;
      _requestError = null;
    });

    const url = "https://mobischo.com/login.php";
    final map = <String, dynamic>{
      'action': 'CHANGE PASSWORD',
      'login': widget.user.login.toString(),
      'current_password': _password.text,
      'new_password': _new_password.text,
      'new_password_confirmation': _confirm_new_password.text,
    };

    try {
      final response = await (widget.client?.post(Uri.parse(url), body: map) ??
              http.post(Uri.parse(url), body: map))
          .timeout(const Duration(seconds: 20));
      dynamic decodedResponse;

      if (response.statusCode == 200 && response.body.trim().isNotEmpty) {
        try {
          decodedResponse = json.decode(response.body);
        } on FormatException {
          decodedResponse = null;
        }
      }

      if (!mounted) return;

      if (response.statusCode != 200 || decodedResponse != 'Success') {
        setState(() {
          _requestError =
              _serverErrorMessage(response, AppLocalizations.of(context));
        });
      } else {
        widget.user.text_password = '';
        final currentToken = MobileApiService.currentToken;
        if (currentToken != null && currentToken.isNotEmpty) {
          await MobileApiService.saveSession(widget.user, currentToken);
        }
        if (!mounted) return;

        _password.clear();
        _new_password.clear();
        _confirm_new_password.clear();

        if (widget.postChangeDestination != null) {
          ScaffoldMessenger.of(context)
            ..hideCurrentSnackBar()
            ..showSnackBar(
              SnackBar(
                content: Text(uiText(context, 'passwordUpdatedSuccess')),
              ),
            );
          await Navigator.of(context).pushReplacement(
            MaterialPageRoute(
              builder: (_) => widget.postChangeDestination!,
            ),
          );
        } else {
          Navigator.push(
            context,
            MaterialPageRoute(
                builder: (context) => ChangePasswordSuccess(
                      user: widget.user,
                    )),
          );
        }
      }
    } on Exception catch (error) {
      debugPrint('Password change request failed (${error.runtimeType}).');
      if (mounted) {
        setState(() {
          _requestError = AppLocalizations.of(context).connectionError;
        });
      }
    } finally {
      if (mounted) {
        setState(() => _isSubmitting = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);

    return WillPopScope(
      onWillPop: () async => true,
      child: Scaffold(
        appBar: AppBar(
          leading: IconButton(
            tooltip: l10n.backButton,
            onPressed: () => Navigator.of(context).pop(),
            icon: const Icon(
              Icons.arrow_back_ios,
              color: CustomTheme.blue,
            ),
          ),
          title: Text(
            uiText(context, 'myAccount'),
            style: Theme.of(context).textTheme.headlineMedium,
          ),
          centerTitle: true,
          actions: const [
            Padding(
              padding: EdgeInsets.only(right: 12.0),
              child: Image(
                image: AssetImage('assets/images/icon.png'),
                width: 40,
                height: 40,
              ),
            ),
          ],
        ),
        body: SingleChildScrollView(
          child: Center(
            child: Wrap(
              children: [
                Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Padding(
                      padding: const EdgeInsets.all(10),
                      child: Container(
                        padding: const EdgeInsets.all(20),
                        decoration: CustomTheme.getCardDecoration(),
                        child: Column(
                          children: [
                            // Padding(
                            //   padding: const EdgeInsets.only(bottom: 20.0),
                            //   child: Text(
                            //     'Modifiez votre mot de passe',
                            //     style:
                            //         Theme.of(context).textTheme.bodyMedium,
                            //     textAlign: TextAlign.center,
                            //   ),
                            // ),
                            CustomInput(
                                controller: _password,
                                hintText: 'username1234',
                                labelText: uiText(context, 'password'),
                                isPassword: true,
                                prefixIcon: Icons.lock,
                                surfixIcon: Icons.lock_outline_rounded,
                                readOnly: false,
                                borderColor: Colors.grey,
                                helperText: "",
                                enablePasswordToggle: true),
                            _inlineError(_currentPasswordError),
                            const SizedBox(
                              height: 2,
                            ),
                            CustomInput(
                                controller: _new_password,
                                hintText: '********',
                                labelText: uiText(context, 'newPassword'),
                                isPassword: true,
                                prefixIcon: Icons.lock,
                                surfixIcon: Icons.lock_outline_rounded,
                                readOnly: false,
                                borderColor: Colors.grey,
                                helperText: l10n.passwordRequirementsHint,
                                enablePasswordToggle: true),
                            _inlineError(_newPasswordError),
                            const SizedBox(
                              height: 2,
                            ),
                            CustomInput(
                                controller: _confirm_new_password,
                                hintText: '********',
                                labelText: uiText(context, 'confirmPassword'),
                                isPassword: true,
                                prefixIcon: Icons.lock,
                                surfixIcon: Icons.lock_outline_rounded,
                                readOnly: false,
                                borderColor: Colors.grey,
                                helperText: "",
                                enablePasswordToggle: true),
                            _inlineError(_confirmationPasswordError),
                            _inlineError(_requestError),
                            const SizedBox(
                              height: 20,
                            ),
                            CustomButton(
                                text: "Sauvegarder",
                                loading: _isSubmitting,
                                onPress: () => changepassword(context)),
                            const SizedBox(
                              height: 20,
                            ),
                          ],
                        ),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
