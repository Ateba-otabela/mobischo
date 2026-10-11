<?php

namespace Tests\Feature;

use App\Models\Classe;
use App\Models\Conduite;
use App\Models\EncadreurClasse;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrincipalDashboardAttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function createAttendance(
        string $classCode,
        string $className,
        string $subjectCode,
        string $subjectName,
        string $studentCode,
        string $courseCode
    ): void {
        Classe::create([
            'CodeClasse' => $classCode,
            'CodeTypeClasse' => 'TYPE',
            'LibelleClasse' => $className,
            'CodeCycle' => 'CYCLE',
            'CodeSpecialite' => 'SPEC',
            'codetypeinscrip' => 'INS',
            'CodeEtablissement' => 'SCHOOL-1',
        ]);

        Matiere::create([
            'CodeMatiere' => $subjectCode,
            'LibelleMatiere' => $subjectName,
            'ordre' => '1',
            'CodeEtablissement' => 'SCHOOL-1',
        ]);

        Conduite::create([
            'DateEnreg' => date('Y-m-d'),
            'CodeEleve' => $studentCode,
            'CodeEtatCond' => 'P',
            'CodeClasse' => $classCode,
            'CodeMatiere' => $subjectCode,
            'CodeEnseignement' => $courseCode,
            'HeureMatiere' => '08:05',
        ]);
    }

    private function createUser(string $code, string $accountType): User
    {
        return User::create([
            'code' => $code,
            'nom' => $accountType,
            'prenom' => 'Test',
            'sex' => 'M',
            'login' => strtolower($code),
            'contacts' => '123',
            'password' => bcrypt('secret'),
            'account_type' => $accountType,
            'CodeEtablissement' => 'SCHOOL-1',
        ]);
    }

    public function test_today_sessions_use_attendance_class_and_subject_labels(): void
    {
        $principal = $this->createUser('PR-DASHBOARD', 'principal');
        $this->createAttendance(
            'CLASS-F4',
            'Form 4',
            'SUB-BIO',
            'Biology',
            'STUDENT-1',
            'COURSE-LEGACY-1'
        );
        $this->createAttendance(
            'CLASS-F5',
            'Form 5',
            'SUB-CHEM',
            'Chemistry',
            'STUDENT-2',
            'COURSE-LEGACY-2'
        );

        $response = $this->postJson('/api/school_manager', [
            'action' => 'GET_PRINCIPAL_DASHBOARD',
            'code' => $principal->code,
        ]);

        $response->assertOk();
        $sessions = collect($response->json('today_sessions'))
            ->map(fn (array $session) => [
                'CodeClasse' => $session['CodeClasse'],
                'CodeMatiere' => $session['CodeMatiere'],
                'class' => $session['class'],
                'subject' => $session['subject'],
            ])
            ->sortBy('CodeClasse')
            ->values()
            ->all();

        $this->assertSame([
            [
                'CodeClasse' => 'CLASS-F4',
                'CodeMatiere' => 'SUB-BIO',
                'class' => 'Form 4',
                'subject' => 'Biology',
            ],
            [
                'CodeClasse' => 'CLASS-F5',
                'CodeMatiere' => 'SUB-CHEM',
                'class' => 'Form 5',
                'subject' => 'Chemistry',
            ],
        ], $sessions);
    }

    public function test_encadreur_dashboard_attendance_remains_limited_to_assigned_classes(): void
    {
        $encadreur = $this->createUser('ENC-DASHBOARD', 'encadreur');
        $this->createAttendance(
            'CLASS-ASSIGNED',
            'Assigned Form',
            'SUB-ASSIGNED',
            'Assigned Subject',
            'STUDENT-ASSIGNED',
            'COURSE-ASSIGNED'
        );
        $this->createAttendance(
            'CLASS-OTHER',
            'Other Form',
            'SUB-OTHER',
            'Other Subject',
            'STUDENT-OTHER',
            'COURSE-OTHER'
        );
        EncadreurClasse::create([
            'code' => $encadreur->code,
            'CodeClasse' => 'CLASS-ASSIGNED',
            'CodeEtablissement' => 'SCHOOL-1',
        ]);

        $response = $this->postJson('/api/school_manager', [
            'action' => 'GET_PRINCIPAL_DASHBOARD',
            'code' => $encadreur->code,
        ]);

        $response->assertOk()
            ->assertJsonPath('today_sessions.0.class', 'Assigned Form')
            ->assertJsonPath('today_sessions.0.subject', 'Assigned Subject')
            ->assertJsonCount(1, 'today_sessions');
    }
}
