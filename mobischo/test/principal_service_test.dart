import 'package:flutter_test/flutter_test.dart';
import 'package:mobischo/services/principal_service.dart';

void main() {
  group('PrincipalDashboardSession', () {
    test('normalizes missing teacher and subject labels for today calls', () {
      final session = PrincipalDashboardSession.fromJson({
        'date': '2026-09-24',
        'time': '08:05',
        'class': '.',
        'CodeClasse': '6A',
        'subject': '',
        'CodeMatiere': 'MAH',
        'teacher': '.',
        'present': 7,
        'absent': 1,
        'late': 0,
        'student_count': 8,
        'attendance_percentage': 88,
      });

      expect(session.className, '6A');
      expect(session.subject, 'Mathématiques');
      expect(session.teacher, 'Enseignant');
    });

    test('keeps each attendance session class and subject from its own payload',
        () {
      final sessions = [
        PrincipalDashboardSession.fromJson({
          'date': '2026-09-24',
          'time': '08:05',
          'class': 'Form 4',
          'subject': 'Biology',
        }),
        PrincipalDashboardSession.fromJson({
          'date': '2026-09-24',
          'time': '09:00',
          'class': 'Form 5',
          'subject': 'Chemistry',
        }),
      ];

      expect(
        sessions.map((session) => session.className).toList(),
        ['Form 4', 'Form 5'],
      );
      expect(
        sessions.map((session) => session.subject).toList(),
        ['Biology', 'Chemistry'],
      );
    });

    test('uses a neutral fallback when class or subject data is missing', () {
      final session = PrincipalDashboardSession.fromJson({});

      expect(session.className, '—');
      expect(session.subject, '—');
    });

    test('uses actual labels when primary class and subject fields are dashes',
        () {
      final session = PrincipalDashboardSession.fromJson({
        'class': '-',
        'LibelleClasse': 'Form 3',
        'subject': '-',
        'libelle_matiere': 'Biology',
      });

      expect(session.className, 'Form 3');
      expect(session.subject, 'Biology');
    });

    test('does not use a dash-only subject code as the subject label', () {
      for (final subjectCode in ['-', '–', '—']) {
        final session = PrincipalDashboardSession.fromJson({
          'subject': '',
          'libelle_matiere': '',
          'CodeMatiere': subjectCode,
        });

        expect(session.subject, '—');
        expect(session.subject, isNot('-'));
      }
    });
  });

  group('PrincipalAttendanceData', () {
    test('normalizes blank and dotted values to readable labels', () {
      final session = PrincipalAttendanceData.fromJson({
        'date': '2026-09-24',
        'time': '08:05',
        'CodeClasse': '6A',
        'CodeMatiere': 'MAH',
        'CodeEnseignement': 'ENS-1',
        'class': '6e A',
        'subject': '.',
        'teacher': '.',
        'present': 7,
        'absent': 1,
        'late': 0,
        'student_count': 8,
        'attendance_percentage': 88,
        'records': [
          {'CodeEleve': 'E-1', 'student_name': 'Aminata Diallo', 'status': 'P'},
          {'CodeEleve': 'E-2', 'student_name': 'Moussa Traore', 'status': 'A'},
        ],
      });

      expect(session.className, '6e A');
      expect(session.subject, 'Mathématiques');
      expect(session.teacher, 'Enseignant');
      expect(session.calculatedAttendancePercentage, 88);
    });

    test('preserves backend labels when they are populated', () {
      final session = PrincipalAttendanceData.fromJson({
        'date': '2026-09-24',
        'time': '08:05',
        'CodeClasse': '6A',
        'CodeMatiere': 'MAH',
        'CodeEnseignement': 'ENS-1',
        'class': '6e A',
        'subject': 'Mathématiques',
        'teacher': 'M. Kouame',
        'present': 6,
        'absent': 1,
        'late': 1,
        'student_count': 8,
        'attendance_percentage': 75,
        'records': [
          {'CodeEleve': 'E-1', 'student_name': 'Aminata Diallo', 'status': 'P'},
        ],
      });

      expect(session.subject, 'Mathématiques');
      expect(session.teacher, 'M. Kouame');
    });
  });
}
