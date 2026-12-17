<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherHomeworkAttachmentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table): void {
            $table->string('code')->primary();
            $table->string('account_type');
            $table->boolean('admin')->default(false);
            $table->string('CodeEtablissement')->nullable();
        });

        Schema::create('eleves', function (Blueprint $table): void {
            $table->string('CodeEleve')->primary();
            $table->string('code')->nullable();
            $table->string('CodeClasse');
        });

        Schema::create('matieres', function (Blueprint $table): void {
            $table->string('CodeMatiere')->primary();
            $table->string('LibelleMatiere')->nullable();
        });

        Schema::create('enseignements', function (Blueprint $table): void {
            $table->string('CodeEnseignement')->primary();
            $table->string('CodeClasse');
            $table->string('CodeEtablissement');
            $table->string('CodeMatiere');
            $table->string('code')->nullable();
            $table->string('CodeEnseignant2')->nullable();
        });

        Schema::create('devoirs', function (Blueprint $table): void {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->date('dateDuDevoir');
            $table->string('code');
            $table->string('CodeClasse');
            $table->string('CodeMatiere');
            $table->string('CodeEnseignement');
            $table->string('CodeEtablissement');
            $table->string('document_path')->nullable();
            $table->string('document_name')->nullable();
            $table->timestamps();
        });

        DB::table('matieres')->insert([
            'CodeMatiere' => 'MATH',
            'LibelleMatiere' => 'Mathematics',
        ]);
        DB::table('enseignements')->insert([
            'CodeEnseignement' => 'COURSE-1',
            'CodeClasse' => 'CLASS-1',
            'CodeEtablissement' => 'SCHOOL-1',
            'CodeMatiere' => 'MATH',
            'code' => 'TEACHER-1',
        ]);
        DB::table('eleves')->insert([
            'CodeEleve' => 'STUDENT-1',
            'code' => 'PARENT-1',
            'CodeClasse' => 'CLASS-1',
        ]);

        Storage::fake('public');
    }

    public function test_teacher_can_create_homework_with_a_document_and_parent_can_open_it(): void
    {
        $response = $this->post('/api/school_manager', [
            'action' => 'CREATE_TEACHER_DEVOIR',
            'teacher_code' => 'TEACHER-1',
            'CodeEnseignement' => 'COURSE-1',
            'titre' => 'Complete worksheet',
            'description' => 'Answer all questions.',
            'dateDuDevoir' => '2026-12-20',
            'document' => UploadedFile::fake()->create('worksheet.pdf', 32, 'application/pdf'),
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('document_name', 'worksheet.pdf');

        $devoir = DB::table('devoirs')->first();
        $this->assertNotNull($devoir->document_path);
        $this->assertStringStartsWith('teacher-devoirs/', $devoir->document_path);
        Storage::disk('public')->assertExists($devoir->document_path);

        $response->assertJsonPath(
            'document_url',
            url(Storage::disk('public')->url($devoir->document_path))
        );

        $this->post('/api/school_manager', [
            'action' => 'GET_PARENT_DEVOIRS',
            'code' => 'PARENT-1',
        ])
            ->assertOk()
            ->assertJsonPath('0.document_name', 'worksheet.pdf')
            ->assertJsonPath('0.document_url', $response->json('document_url'));

        $this->post('/api/school_manager', [
            'action' => 'GET_TEACHER_DEVOIRS',
            'teacher_code' => 'TEACHER-1',
            'CodeEnseignement' => 'COURSE-1',
            'CodeClasse' => 'CLASS-1',
            'CodeMatiere' => 'MATH',
        ])
            ->assertOk()
            ->assertJsonPath('0.document_url', $response->json('document_url'));
    }

    public function test_teacher_can_create_homework_without_a_document(): void
    {
        $this->post('/api/school_manager', [
            'action' => 'CREATE_TEACHER_DEVOIR',
            'teacher_code' => 'TEACHER-1',
            'CodeEnseignement' => 'COURSE-1',
            'titre' => 'Written exercise',
            'description' => '',
            'dateDuDevoir' => '2026-12-20',
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('document_path', null)
            ->assertJsonPath('document_url', null);

        $this->assertDatabaseCount('devoirs', 1);
        $this->assertSame([], Storage::disk('public')->allFiles('teacher-devoirs'));
    }

    public function test_unsupported_homework_document_is_rejected(): void
    {
        $this->post('/api/school_manager', [
            'action' => 'CREATE_TEACHER_DEVOIR',
            'teacher_code' => 'TEACHER-1',
            'CodeEnseignement' => 'COURSE-1',
            'titre' => 'Unsupported attachment',
            'description' => '',
            'dateDuDevoir' => '2026-12-20',
            'document' => UploadedFile::fake()->create('script.php', 1, 'text/plain'),
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('document');

        $this->assertDatabaseCount('devoirs', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('teacher-devoirs'));
    }

    public function test_teacher_cannot_attach_a_document_to_an_unassigned_course(): void
    {
        $this->post('/api/school_manager', [
            'action' => 'CREATE_TEACHER_DEVOIR',
            'teacher_code' => 'TEACHER-2',
            'CodeEnseignement' => 'COURSE-1',
            'titre' => 'Unauthorized homework',
            'description' => '',
            'dateDuDevoir' => '2026-12-20',
            'document' => UploadedFile::fake()->create('worksheet.pdf', 32, 'application/pdf'),
        ], ['Accept' => 'application/json'])
            ->assertForbidden();

        $this->assertDatabaseCount('devoirs', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('teacher-devoirs'));
    }
}
