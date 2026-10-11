import 'package:flutter_test/flutter_test.dart';
import 'package:mobischo/utils/password_validation.dart';

void main() {
  group('validateStrongPassword', () {
    test('accepts a strong password', () {
      expect(
        validateStrongPassword('StrongPass1!Secure'),
        isEmpty,
      );
    });

    test('rejects a seven-character password for minimum length', () {
      expect(
        validateStrongPassword('Aa1!bcd'),
        [PasswordValidationError.minimumLength],
      );
    });

    test('accepts an eight-character password when complexity rules pass', () {
      expect(
        validateStrongPassword('Aa1!bcde'),
        isEmpty,
      );
    });

    test('reports missing complexity requirements', () {
      expect(
        validateStrongPassword('abcdefghi'),
        [
          PasswordValidationError.uppercaseLetter,
          PasswordValidationError.number,
          PasswordValidationError.specialCharacter,
        ],
      );
      expect(
        validateStrongPassword('ABCDEF12345678!'),
        [PasswordValidationError.lowercaseLetter],
      );
    });

    test('rejects the default password', () {
      expect(
        validateStrongPassword('00000000'),
        [
          PasswordValidationError.uppercaseLetter,
          PasswordValidationError.lowercaseLetter,
          PasswordValidationError.specialCharacter,
          PasswordValidationError.defaultPassword,
        ],
      );
    });
  });
}
