import 'package:flutter_test/flutter_test.dart';
import 'package:mobischo/models/course.dart';
import 'package:mobischo/models/matiere.dart';
import 'package:mobischo/models/student.dart';

void main() {
  test('Course parses subject and class names from the API response', () {
    final course = Course.fromJson({
      'CodeMatiere': '1012',
      'NomMatiere': 'BIBLE',
      'CodeClasse': 'CLS-1',
      'NomClasse': 'Class 1',
    });

    expect(course.CodeMatiere, '1012');
    expect(course.NomMatiere, 'BIBLE');
    expect(course.CodeClasse, 'CLS-1');
    expect(course.NomClasse, 'Class 1');
  });

  test('Matiere accepts nullable optional response fields', () {
    final subject = Matiere.fromJson({
      'CodeMatiere': '1037',
      'LibelleMatiere': 'EDUCATION ARTISTIQUE',
      'ordre': null,
      'CodeEtablissement': '17802',
    });

    expect(subject.CodeMatiere, '1037');
    expect(subject.LibelleMatiere, 'EDUCATION ARTISTIQUE');
    expect(subject.ordre, '');
    expect(subject.CodeEtablissement, '17802');
  });

  test('Student accepts alternate establishment key spelling', () {
    final student = Student.fromJson({'CodeEtablisement': '17802'});

    expect(student.CodeEtablissement, '17802');
  });
}
