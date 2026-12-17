<?php

namespace Tests\Feature;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Enseignement;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\SequenceEvaluation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StudentSequenceMarksApiTest extends TestCase
{
    use RefreshDatabase;

    private function createClass(string $code, string $school): Classe
    {
        return Classe::create([
            'CodeClasse' => $code,
            'CodeTypeClasse' => 'TYPE',
            'LibelleClasse' => $code,
            'CodeCycle' => 'CYCLE',
            'CodeSpecialite' => 'SPEC',
            'codetypeinscrip' => 'INS',
            'CodeEtablissement' => $school,
        ]);
    }

    private function createStudent(
        string $code,
        string $class,
        ?string $parent,
        string $year = 'YEAR-1'
    ): Eleve {
        return Eleve::create([
            'CodeEleve' => $code,
            'CodeAnnee' => $year,
            'CodeClasse' => $class,
            'dateinscription' => '2024-09-01',
            'Nom' => $code,
            'Prenom' => 'Student',
            'code' => $parent,
        ]);
    }

    private function createMarkSet(string $class, string $school): void
    {
        SequenceEvaluation::create([
            'CodeEvaluation' => 'SEQ-1',
            'LibelleEvaluation' => 'Sequence 1',
        ]);

        foreach ([
            ['TEACH-MATH', 'MAT-MATH', 'Mathematics', '14'],
            ['TEACH-ENG', 'MAT-ENG', 'English', '16'],
        ] as [$teachingCode, $subjectCode, $subjectName, $value]) {
            Matiere::create([
                'CodeMatiere' => $subjectCode,
                'LibelleMatiere' => $subjectName,
                'ordre' => '1',
                'CodeEtablissement' => $school,
            ]);

            Enseignement::create([
                'CodeEnseignement' => $teachingCode,
                'CodeMatiere' => $subjectCode,
                'code' => 'TEACHER-1',
                'CodeClasse' => $class,
                'CodeEtablissement' => $school,
            ]);

            Note::create([
                'CodeEnseignement' => $teachingCode,
                'CodeEleve' => 'STUDENT-1',
                'CodeEvaluation' => 'SEQ-1',
                'CodeAppreciation' => null,
                'valeur' => $value,
                'coef' => '2',
                'Total' => $value,
                'Dateeng' => '2024-10-01',
                'CodeAnnee' => 'YEAR-1',
            ]);
        }
    }

    private function requestMarks(string $studentCode = 'STUDENT-1', string $sequenceCode = 'SEQ-1')
    {
        return $this->postJson('/api/notes/student-sequence', [
            'action' => 'GET_STUDENT_SEQUENCE_MARKS',
            'codeEleve' => $studentCode,
            'codeEvaluation' => $sequenceCode,
        ]);
    }

    private function requestSequenceAvailability(string $studentCode = 'STUDENT-1')
    {
        return $this->postJson('/api/notes/student-sequence', [
            'action' => 'GET_STUDENT_SEQUENCE_AVAILABILITY',
            'codeEleve' => $studentCode,
        ]);
    }

    public function test_parent_can_fetch_all_sequence_marks_without_sending_a_year(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('STUDENT-1', $class->CodeClasse, $parent->code);
        $this->createMarkSet($class->CodeClasse, 'SCHOOL-1');
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $response = $this->requestMarks();

        $response->assertOk()->assertJsonCount(2);
        $subjects = collect($response->json())->pluck('LibelleMatiere')->all();
        $this->assertSame(['English', 'Mathematics'], $subjects);
        $response->assertJsonFragment(['valeur' => '14']);
        $response->assertJsonFragment(['valeur' => '16']);
        $this->assertArrayNotHasKey('CodeAnnee', $response->json()[0]);
    }

    public function test_parent_sequence_marks_deduplicate_teacher_assignments_by_subject_and_evaluation(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('STUDENT-1', $class->CodeClasse, $parent->code);
        $this->createStudent('STUDENT-2', $class->CodeClasse, $parent->code);
        foreach ([
            ['SEQ-1', 'Sequence 1'],
            ['SEQ-2', 'Sequence 2'],
        ] as [$code, $label]) {
            SequenceEvaluation::create([
                'CodeEvaluation' => $code,
                'LibelleEvaluation' => $label,
            ]);
        }
        foreach ([
            ['MAT-MATH', 'Mathematics'],
            ['MAT-PHY', 'Physics'],
        ] as [$subjectCode, $subjectName]) {
            Matiere::create([
                'CodeMatiere' => $subjectCode,
                'LibelleMatiere' => $subjectName,
                'ordre' => '1',
                'CodeEtablissement' => 'SCHOOL-1',
            ]);
        }

        $assignments = [
            ['TEACH-MATH-1', 'MAT-MATH', 'TEACHER-1', null],
            ['TEACH-MATH-2', 'MAT-MATH', 'TEACHER-2', null],
            ['TEACH-MATH-3', 'MAT-MATH', 'TEACHER-3', null],
            ['TEACH-PHY', 'MAT-PHY', 'TEACHER-4', null],
        ];
        foreach ($assignments as [$teachingCode, $subjectCode, $teacherCode, $secondTeacherCode]) {
            Enseignement::create([
                'CodeEnseignement' => $teachingCode,
                'CodeMatiere' => $subjectCode,
                'code' => $teacherCode,
                'CodeEnseignant2' => $secondTeacherCode,
                'CodeClasse' => $class->CodeClasse,
                'CodeEtablissement' => 'SCHOOL-1',
            ]);
        }

        foreach ([
            ['TEACH-MATH-1', 'STUDENT-1', 'SEQ-1', '12'],
            ['TEACH-MATH-2', 'STUDENT-1', 'SEQ-1', '12'],
            ['TEACH-MATH-3', 'STUDENT-1', 'SEQ-1', '12'],
            ['TEACH-PHY', 'STUDENT-1', 'SEQ-1', '9'],
            ['TEACH-MATH-1', 'STUDENT-1', 'SEQ-2', '14'],
            ['TEACH-MATH-1', 'STUDENT-2', 'SEQ-1', '18'],
        ] as [$teachingCode, $studentCode, $evaluationCode, $value]) {
            Note::create([
                'CodeEnseignement' => $teachingCode,
                'CodeEleve' => $studentCode,
                'CodeEvaluation' => $evaluationCode,
                'CodeAppreciation' => null,
                'valeur' => $value,
                'coef' => '2',
                'Total' => $value,
                'Dateeng' => '2024-10-01',
                'CodeAnnee' => 'YEAR-1',
            ]);
        }
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $sequenceOne = $this->requestMarks('STUDENT-1', 'SEQ-1');
        $sequenceOne->assertOk()->assertJsonCount(2);
        $this->assertSame(
            ['MAT-MATH', 'MAT-PHY'],
            array_column($sequenceOne->json(), 'CodeMatiere')
        );
        $mathGrade = collect($sequenceOne->json())->firstWhere('CodeMatiere', 'MAT-MATH');
        $this->assertSame('12', $mathGrade['valeur']);
        $this->assertFalse($mathGrade['grade_conflict']);
        $this->assertSame(
            ['TEACH-MATH-1', 'TEACH-MATH-2', 'TEACH-MATH-3'],
            $mathGrade['source_teaching_codes']
        );

        $this->requestMarks('STUDENT-1', 'SEQ-2')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['CodeMatiere' => 'MAT-MATH', 'valeur' => '14']);
        $this->requestMarks('STUDENT-2', 'SEQ-1')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['CodeMatiere' => 'MAT-MATH', 'valeur' => '18']);

        $this->assertSame(4, Enseignement::count());
    }

    public function test_parent_sequence_marks_preserve_conflicting_grade_values(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('STUDENT-1', $class->CodeClasse, $parent->code);
        SequenceEvaluation::create([
            'CodeEvaluation' => 'SEQ-1',
            'LibelleEvaluation' => 'Sequence 1',
        ]);
        Matiere::create([
            'CodeMatiere' => 'MAT-MATH',
            'LibelleMatiere' => 'Mathematics',
            'ordre' => '1',
            'CodeEtablissement' => 'SCHOOL-1',
        ]);
        Enseignement::create([
            'CodeEnseignement' => 'TEACH-MATH',
            'CodeMatiere' => 'MAT-MATH',
            'code' => 'TEACHER-1',
            'CodeClasse' => $class->CodeClasse,
            'CodeEtablissement' => 'SCHOOL-1',
        ]);
        foreach (['10', '14'] as $value) {
            Note::create([
                'CodeEnseignement' => 'TEACH-MATH',
                'CodeEleve' => 'STUDENT-1',
                'CodeEvaluation' => 'SEQ-1',
                'CodeAppreciation' => null,
                'valeur' => $value,
                'coef' => '2',
                'Total' => $value,
                'Dateeng' => '2024-10-01',
                'CodeAnnee' => 'YEAR-1',
            ]);
        }
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $response = $this->requestMarks();

        $response->assertOk()->assertJsonCount(2);
        $this->assertSame(['10', '14'], array_column($response->json(), 'valeur'));
        $this->assertSame([true, true], array_column($response->json(), 'grade_conflict'));
    }

    public function test_parent_cannot_fetch_another_parents_child_or_arbitrary_student(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('STUDENT-1', $class->CodeClasse, 'PARENT-2');
        $this->createMarkSet($class->CodeClasse, 'SCHOOL-1');
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $this->requestMarks()->assertForbidden();
        $this->requestMarks('DOES-NOT-EXIST')->assertNotFound();
    }

    public function test_principal_can_fetch_marks_only_for_students_in_their_school(): void
    {
        $schoolClass = $this->createClass('CLASS-1', 'SCHOOL-1');
        $otherClass = $this->createClass('CLASS-2', 'SCHOOL-2');
        $principal = User::create([
            'code' => 'PRINCIPAL-1',
            'nom' => 'Principal',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'principal-one',
            'contacts' => '222',
            'password' => bcrypt('secret'),
            'account_type' => 'principal',
            'CodeEtablissement' => 'SCHOOL-1',
        ]);
        $this->createStudent('STUDENT-1', $schoolClass->CodeClasse, null);
        $this->createStudent('STUDENT-2', $otherClass->CodeClasse, null);
        $this->createMarkSet($schoolClass->CodeClasse, 'SCHOOL-1');
        Enseignement::create([
            'CodeEnseignement' => 'TEACH-MATH-2',
            'CodeMatiere' => 'MAT-MATH',
            'code' => 'TEACHER-2',
            'CodeClasse' => $schoolClass->CodeClasse,
            'CodeEtablissement' => 'SCHOOL-1',
        ]);
        Note::create([
            'CodeEnseignement' => 'TEACH-MATH-2',
            'CodeEleve' => 'STUDENT-1',
            'CodeEvaluation' => 'SEQ-1',
            'CodeAppreciation' => null,
            'valeur' => '14',
            'coef' => '2',
            'Total' => '14',
            'Dateeng' => '2024-10-01',
            'CodeAnnee' => 'YEAR-1',
        ]);
        Sanctum::actingAs($principal, ['mobischo:mobile']);

        $this->requestMarks()->assertOk()->assertJsonCount(3);
        $this->requestMarks('STUDENT-2')->assertForbidden();
    }

    public function test_valid_sequence_with_no_marks_returns_an_empty_list(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('STUDENT-1', $class->CodeClasse, $parent->code);
        SequenceEvaluation::create([
            'CodeEvaluation' => 'SEQ-1',
            'LibelleEvaluation' => 'Sequence 1',
        ]);
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $this->requestMarks()->assertOk()->assertExactJson([]);
    }

    public function test_parent_sequence_availability_comes_from_the_childs_actual_marks(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('STUDENT-1', $class->CodeClasse, $parent->code);
        $this->createStudent('STUDENT-2', $class->CodeClasse, 'PARENT-2');
        $this->createMarkSet($class->CodeClasse, 'SCHOOL-1');
        SequenceEvaluation::create([
            'CodeEvaluation' => 'SEQ-2',
            'LibelleEvaluation' => 'Sequence 2',
        ]);
        Note::create([
            'CodeEnseignement' => 'TEACH-MATH',
            'CodeEleve' => 'STUDENT-1',
            'CodeEvaluation' => 'SEQ-2',
            'CodeAppreciation' => null,
            'valeur' => null,
            'coef' => null,
            'Total' => null,
            'Dateeng' => '2024-10-01',
            'CodeAnnee' => 'YEAR-1',
        ]);
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $response = $this->requestSequenceAvailability();

        $response->assertOk()->assertJsonCount(2)->assertJson([
            ['CodeEvaluation' => 'SEQ-1', 'hasMarks' => true],
            ['CodeEvaluation' => 'SEQ-2', 'hasMarks' => false],
        ]);
        $this->assertArrayNotHasKey('CodeAnnee', $response->json()[0]);
        $this->requestSequenceAvailability('STUDENT-2')->assertForbidden();
    }

    public function test_sequence_one_availability_counts_a_zero_mark_for_the_authorized_child_and_year(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('S20240027', $class->CodeClasse, $parent->code, '17');
        SequenceEvaluation::create([
            'CodeEvaluation' => '1',
            'LibelleEvaluation' => 'Sequence 1',
        ]);
        SequenceEvaluation::create([
            'CodeEvaluation' => '2',
            'LibelleEvaluation' => 'Sequence 2',
        ]);
        Note::create([
            'CodeEnseignement' => 'TEACH-MATH',
            'CodeEleve' => 'S20240027',
            'CodeEvaluation' => '1',
            'CodeAppreciation' => null,
            'valeur' => '0',
            'coef' => '2',
            'Total' => '0',
            'Dateeng' => '2026-11-23',
            'CodeAnnee' => '17',
        ]);
        Note::create([
            'CodeEnseignement' => 'TEACH-MATH',
            'CodeEleve' => 'S20240027',
            'CodeEvaluation' => '1',
            'CodeAppreciation' => null,
            'valeur' => '18',
            'coef' => '2',
            'Total' => '18',
            'Dateeng' => '2025-11-23',
            'CodeAnnee' => '16',
        ]);
        Note::create([
            'CodeEnseignement' => 'TEACH-MATH',
            'CodeEleve' => 'S20240027',
            'CodeEvaluation' => '2',
            'CodeAppreciation' => null,
            'valeur' => '18',
            'coef' => '2',
            'Total' => '18',
            'Dateeng' => '2025-11-23',
            'CodeAnnee' => '16',
        ]);
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $this->requestSequenceAvailability('S20240027')
            ->assertOk()
            ->assertJson([
                ['CodeEvaluation' => '1', 'hasMarks' => true],
                ['CodeEvaluation' => '2', 'hasMarks' => false],
            ]);

        $this->requestMarks('S20240027', '1')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['valeur' => '0', 'grade_conflict' => true])
            ->assertJsonFragment(['valeur' => '18', 'grade_conflict' => true]);
    }

    public function test_sequence_notes_ignore_stale_student_year(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('S20240027', $class->CodeClasse, $parent->code, '17');
        SequenceEvaluation::create([
            'CodeEvaluation' => '1',
            'LibelleEvaluation' => 'Sequence 1',
        ]);
        Note::create([
            'CodeEnseignement' => 'TEACH-MATH',
            'CodeEleve' => 'S20240027',
            'CodeEvaluation' => '1',
            'CodeAppreciation' => null,
            'valeur' => '14',
            'coef' => '2',
            'Total' => '14',
            'Dateeng' => '2026-11-23',
            'CodeAnnee' => '16',
        ]);
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $this->requestSequenceAvailability('S20240027')
            ->assertOk()
            ->assertJson([
                ['CodeEvaluation' => '1', 'hasMarks' => true],
            ]);

        $this->requestMarks('S20240027', '1')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['valeur' => '14']);
    }

    public function test_sequence_availability_is_ordered_by_numeric_sequence_code(): void
    {
        $class = $this->createClass('CLASS-1', 'SCHOOL-1');
        $parent = User::create([
            'code' => 'PARENT-1',
            'nom' => 'Parent',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'parent-one',
            'contacts' => '111',
            'password' => bcrypt('secret'),
            'account_type' => 'parent',
        ]);
        $this->createStudent('STUDENT-1', $class->CodeClasse, $parent->code);
        foreach (['2', '10', '1'] as $code) {
            SequenceEvaluation::create([
                'CodeEvaluation' => $code,
                'LibelleEvaluation' => "Sequence {$code}",
            ]);
        }
        Sanctum::actingAs($parent, ['mobischo:mobile']);

        $response = $this->requestSequenceAvailability();

        $response->assertOk();
        $this->assertSame(
            ['1', '2', '10'],
            array_column($response->json(), 'CodeEvaluation')
        );
    }

    public function test_sequence_availability_keeps_parent_and_principal_authorization(): void
    {
        $schoolClass = $this->createClass('CLASS-1', 'SCHOOL-1');
        $otherClass = $this->createClass('CLASS-2', 'SCHOOL-2');
        $principal = User::create([
            'code' => 'PRINCIPAL-1',
            'nom' => 'Principal',
            'prenom' => 'One',
            'sex' => 'F',
            'login' => 'principal-one',
            'contacts' => '222',
            'password' => bcrypt('secret'),
            'account_type' => 'principal',
            'CodeEtablissement' => 'SCHOOL-1',
        ]);
        $this->createStudent('STUDENT-1', $schoolClass->CodeClasse, null);
        $this->createStudent('STUDENT-2', $otherClass->CodeClasse, null);
        $this->createMarkSet($schoolClass->CodeClasse, 'SCHOOL-1');
        Sanctum::actingAs($principal, ['mobischo:mobile']);

        $this->requestSequenceAvailability()->assertOk();
        $this->requestSequenceAvailability('STUDENT-2')->assertForbidden();
    }

    public function test_school_manager_cannot_bypass_notes_authentication(): void
    {
        $this->postJson('/api/school_manager', [
            'action' => 'GET_STUDENT_SEQUENCE_MARKS',
            'codeEleve' => 'STUDENT-1',
            'codeEvaluation' => 'SEQ-1',
        ])->assertUnauthorized();
        $this->postJson('/api/school_manager', [
            'action' => 'GET_STUDENT_SEQUENCE_AVAILABILITY',
            'codeEleve' => 'STUDENT-1',
        ])->assertUnauthorized();
    }
}
