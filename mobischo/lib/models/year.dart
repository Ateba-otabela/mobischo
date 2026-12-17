// ignore_for_file: non_constant_identifier_names

class Year {
  int CodeAnnee;
  String Libelle;

  Year({required this.CodeAnnee, required this.Libelle});

  factory Year.fromJson(Map<String, dynamic> json) {
    final rawCode = json['CodeAnnee'];
    final code = rawCode is int
        ? rawCode
        : int.tryParse(rawCode?.toString().trim() ?? '');
    final label = json['Libelle']?.toString().trim() ?? '';

    if (code == null || label.isEmpty) {
      throw const FormatException('Invalid school year');
    }

    return Year(
      CodeAnnee: code,
      Libelle: label,
    );
  }

  static List<Year> newestFirst(Iterable<Year> years) {
    final sortedYears = years.toList();
    int startYear(Year year) {
      final match = RegExp(r'\d{4}').firstMatch(year.Libelle);
      return int.tryParse(match?.group(0) ?? '') ?? year.CodeAnnee;
    }

    sortedYears.sort((first, second) {
      final yearComparison = startYear(second).compareTo(startYear(first));
      return yearComparison != 0
          ? yearComparison
          : second.CodeAnnee.compareTo(first.CodeAnnee);
    });

    return sortedYears;
  }
}
