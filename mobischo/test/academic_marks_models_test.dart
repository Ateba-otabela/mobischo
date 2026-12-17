import 'package:flutter_test/flutter_test.dart';
import 'package:mobischo/models/mark.dart';
import 'package:mobischo/models/sequence_evaluation.dart';
import 'package:mobischo/models/year.dart';

void main() {
  group('Year', () {
    test('parses string year codes returned by Laravel', () {
      final year = Year.fromJson({
        'CodeAnnee': '17',
        'Libelle': '2026/2027',
      });

      expect(year.CodeAnnee, 17);
      expect(year.Libelle, '2026/2027');
    });

    test('orders school years newest-first by their labels', () {
      final years = Year.newestFirst([
        Year(CodeAnnee: 10, Libelle: '2016/2017'),
        Year(CodeAnnee: 17, Libelle: '2026/2027'),
        Year(CodeAnnee: 13, Libelle: '2022/2023'),
      ]);

      expect(years.map((year) => year.CodeAnnee), [17, 13, 10]);
    });

    test('rejects invalid year codes instead of defaulting', () {
      expect(
        () => Year.fromJson({
          'CodeAnnee': 'not-a-year',
          'Libelle': '2026/2027',
        }),
        throwsFormatException,
      );
    });
  });

  test('normalizes padded evaluation codes when parsing marks', () {
    final mark = Mark.fromJson({
      'CodeEnseignement': 'COURSE-1',
      'CodeEleve': 'STUDENT-1',
      'CodeEvaluation': ' 1 ',
      'CodeAppreciation': null,
      'valeur': '14',
      'coef': '1',
      'Total': '14',
      'Dateeng': null,
      'CodeAnnee': '17',
    });

    expect(mark.CodeEvaluation, '1');
  });

  test('parses padded evaluation identifiers from the API', () {
    final sequence = SequenceEvaluation.fromJson({
      'CodeEvaluation': ' 2 ',
      'LibelleEvaluation': 'SEQUENCE 2',
    });

    expect(sequence.CodeEvaluation, 2);
  });
}
