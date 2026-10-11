enum PasswordValidationError {
  minimumLength,
  uppercaseLetter,
  lowercaseLetter,
  number,
  specialCharacter,
  spaces,
  defaultPassword,
}

List<PasswordValidationError> validateStrongPassword(String password) {
  final failures = <PasswordValidationError>[];

  if (password.length < 8) {
    failures.add(PasswordValidationError.minimumLength);
  }
  if (!RegExp(r'[A-Z]').hasMatch(password)) {
    failures.add(PasswordValidationError.uppercaseLetter);
  }
  if (!RegExp(r'[a-z]').hasMatch(password)) {
    failures.add(PasswordValidationError.lowercaseLetter);
  }
  if (!RegExp(r'[0-9]').hasMatch(password)) {
    failures.add(PasswordValidationError.number);
  }
  if (!RegExp(r'[^A-Za-z0-9]').hasMatch(password)) {
    failures.add(PasswordValidationError.specialCharacter);
  }
  if (password.contains(RegExp(r'\s'))) {
    failures.add(PasswordValidationError.spaces);
  }
  if (password == '00000000') {
    failures.add(PasswordValidationError.defaultPassword);
  }

  return failures;
}
