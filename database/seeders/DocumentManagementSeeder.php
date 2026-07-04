<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Document;
use App\Models\Project;
use App\Models\Audit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DocumentManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create users with different roles
        $users = [
            [
                'name' => 'Master Admin',
                'email' => 'master@ptdi.com',
                'password' => Hash::make('password123'),
                'role' => 'master',
                'is_doa_admin' => false,
            ],
            [
                'name' => 'Regular User',
                'email' => 'user@ptdi.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'is_doa_admin' => false,
            ],
            [
                'name' => 'DOA Regular User',
                'email' => 'doa-user@ptdi.com',
                'password' => Hash::make('password123'),
                'role' => 'doa',
                'is_doa_admin' => false,
            ],
            [
                'name' => 'DOA Admin',
                'email' => 'doa-admin@ptdi.com',
                'password' => Hash::make('password123'),
                'role' => 'doa',
                'is_doa_admin' => true,
            ],
            [
                'name' => 'UMUM Manager',
                'email' => 'umum@ptdi.com',
                'password' => Hash::make('password123'),
                'role' => 'umum',
                'is_doa_admin' => false,
            ],
            [
                'name' => 'SK Manager',
                'email' => 'sk@ptdi.com',
                'password' => Hash::make('password123'),
                'role' => 'sk',
                'is_doa_admin' => false,
            ],
            [
                'name' => 'QMS Manager',
                'email' => 'qms@ptdi.com',
                'password' => Hash::make('password123'),
                'role' => 'qms',
                'is_doa_admin' => false,
            ],
            [
                'name' => 'ACS Manager',
                'email' => 'acs@ptdi.com',
                'password' => Hash::make('password123'),
                'role' => 'acs',
                'is_doa_admin' => false,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']], // Find by email
                $userData // Update or create with this data
            );
        }

        // Get master user for document creation
        $master = User::where('role', 'master')->first();

        // Create sample documents for each category
        $documents = [
            // KEBIJAKAN (UMUM)
            [
                'title' => 'Kebijakan K3L PT. Dirgantara Indonesia',
                'category' => 'kebijakan',
                'section' => 'UMUM',
                'document_number' => 'KBJ-001/2025',
                'version' => '1.0',
                'content' => 'Dokumen kebijakan keselamatan, kesehatan kerja, dan lingkungan perusahaan.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            [
                'title' => 'Kebijakan Anti Korupsi',
                'category' => 'kebijakan',
                'section' => 'UMUM',
                'document_number' => 'KBJ-002/2025',
                'version' => '1.0',
                'content' => 'Kebijakan perusahaan dalam pencegahan korupsi dan gratifikasi.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            // CMU (UMUM)
            [
                'title' => 'Panduan Media Sosial Perusahaan',
                'category' => 'cmu',
                'section' => 'UMUM',
                'document_number' => 'CMU-001/2025',
                'version' => '1.0',
                'content' => 'Panduan penggunaan media sosial dan komunikasi eksternal perusahaan.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            // MANUAL (MANUAL)
            [
                'title' => 'Manual Prosedur Audit Internal',
                'category' => 'manual',
                'section' => 'MANUAL',
                'document_number' => 'MNL-001/2025',
                'version' => '2.0',
                'content' => 'Manual prosedur pelaksanaan audit internal perusahaan.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            [
                'title' => 'Manual Sistem Manajemen Mutu',
                'category' => 'manual',
                'section' => 'MANUAL',
                'document_number' => 'MNL-002/2025',
                'version' => '1.5',
                'content' => 'Manual sistem manajemen mutu berdasarkan ISO 9001:2015.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            // QMS (MUTU)
            [
                'title' => 'Prosedur Pengendalian Dokumen QMS',
                'category' => 'qms',
                'section' => 'MUTU',
                'document_number' => 'QMS-001/2025',
                'version' => '3.0',
                'content' => 'Prosedur pengendalian dokumen dalam sistem manajemen mutu.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            [
                'title' => 'Prosedur Audit Mutu Internal',
                'category' => 'qms',
                'section' => 'MUTU',
                'document_number' => 'QMS-002/2025',
                'version' => '2.0',
                'content' => 'Prosedur pelaksanaan audit mutu internal.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            // ACS (MUTU)
            [
                'title' => 'Prosedur Airworthiness Compliance',
                'category' => 'acs',
                'section' => 'MUTU',
                'document_number' => 'ACS-001/2025',
                'version' => '1.0',
                'content' => 'Prosedur kepatuhan kelayakan udara pesawat.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            [
                'title' => 'Standar Sertifikasi Komponen',
                'category' => 'acs',
                'section' => 'MUTU',
                'document_number' => 'ACS-002/2025',
                'version' => '1.0',
                'content' => 'Standar sertifikasi komponen pesawat terbang.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            // DOA (MUTU)
            [
                'title' => 'Design Organization Approval Manual',
                'category' => 'doa',
                'section' => 'MUTU',
                'document_number' => 'DOA-001/2025',
                'version' => '4.0',
                'content' => 'Manual organisasi desain dan persetujuan.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
            [
                'title' => 'Prosedur Perubahan Desain',
                'category' => 'doa',
                'section' => 'MUTU',
                'document_number' => 'DOA-002/2025',
                'version' => '2.0',
                'content' => 'Prosedur perubahan desain pesawat dan komponen.',
                'status' => 'active',
                'effective_date' => '2025-01-01',
                'created_by' => $master->id,
                'updated_by' => $master->id,
            ],
        ];

        foreach ($documents as $docData) {
            Document::updateOrCreate(
                ['document_number' => $docData['document_number']], // Find by document_number
                $docData // Update or create with this data
            );
        }

        // Create sample projects
        $projects = [
            [
                'name' => 'Pengembangan Pesawat N219 Gen-2',
                'description' => 'Proyek pengembangan pesawat N219 generasi kedua dengan peningkatan performa dan efisiensi bahan bakar.',
                'status' => 'active',
                'progress' => 65,
                'deadline' => now()->addMonths(6),
                'created_by' => $master->id,
            ],
            [
                'name' => 'Sertifikasi DOA untuk CN235-MPA',
                'description' => 'Proses sertifikasi Design Organization Approval untuk modifikasi CN235 Maritime Patrol Aircraft.',
                'status' => 'active',
                'progress' => 45,
                'deadline' => now()->addMonths(4),
                'created_by' => $master->id,
            ],
            [
                'name' => 'Implementasi ISO 9001:2015',
                'description' => 'Proyek implementasi sistem manajemen mutu ISO 9001:2015 untuk seluruh divisi engineering.',
                'status' => 'active',
                'progress' => 80,
                'deadline' => now()->addMonths(2),
                'created_by' => $master->id,
            ],
            [
                'name' => 'Upgrade Workshop Maintenance',
                'description' => 'Peningkatan fasilitas workshop untuk mendukung maintenance pesawat generasi terbaru.',
                'status' => 'planning',
                'progress' => 15,
                'deadline' => now()->addMonths(12),
                'created_by' => $master->id,
            ],
            [
                'name' => 'Pelatihan Airworthiness Engineer',
                'description' => 'Program pelatihan dan sertifikasi untuk engineer airworthiness compliance.',
                'status' => 'active',
                'progress' => 55,
                'deadline' => now()->addMonths(3),
                'created_by' => $master->id,
            ],
        ];

        foreach ($projects as $projectData) {
            Project::updateOrCreate(
                ['name' => $projectData['name']], // Find by name
                $projectData // Update or create with this data
            );
        }

        // Create sample audits
        $audits = [
            [
                'title' => 'Audit Internal ISO 9001:2015',
                'description' => 'Audit internal sistem manajemen mutu untuk divisi production dan engineering.',
                'type' => 'internal',
                'status' => 'scheduled',
                'audit_date' => now()->addWeeks(2),
                'auditor' => 'Tim QMS Internal',
                'findings' => null,
                'created_by' => $master->id,
            ],
            [
                'title' => 'Audit Eksternal DOA oleh DGCA',
                'description' => 'Audit surveillance tahunan Design Organization Approval oleh Direktorat Jenderal Perhubungan Udara.',
                'type' => 'external',
                'status' => 'scheduled',
                'audit_date' => now()->addMonths(1),
                'auditor' => 'DGCA Audit Team',
                'findings' => null,
                'created_by' => $master->id,
            ],
            [
                'title' => 'Audit Keselamatan K3L',
                'description' => 'Audit keselamatan kerja dan lingkungan untuk area workshop dan hangar.',
                'type' => 'internal',
                'status' => 'scheduled',
                'audit_date' => now()->addWeeks(3),
                'auditor' => 'Tim K3L PTDI',
                'findings' => null,
                'created_by' => $master->id,
            ],
            [
                'title' => 'Audit Compliance ACS',
                'description' => 'Audit kepatuhan airworthiness compliance system untuk produk CN235.',
                'type' => 'internal',
                'status' => 'completed',
                'audit_date' => now()->subMonths(1),
                'auditor' => 'Lead Auditor ACS',
                'findings' => 'Minor non-conformity: Dokumentasi perlu update. Corrective action: Update dokumen ACS-005 dan ACS-007.',
                'created_by' => $master->id,
            ],
        ];

        foreach ($audits as $auditData) {
            Audit::updateOrCreate(
                ['title' => $auditData['title']], // Find by title
                $auditData // Update or create with this data
            );
        }

        $this->command->info('✅ Users, documents, projects, and audits seeded successfully!');
        $this->command->info('');
        $this->command->info('Login credentials:');
        $this->command->info('Master Admin: master@ptdi.com / password123');
        $this->command->info('Regular User: user@ptdi.com / password123');
        $this->command->info('DOA Admin: doa-admin@ptdi.com / password123');
        $this->command->info('UMUM: umum@ptdi.com / password123');
        $this->command->info('SK: sk@ptdi.com / password123');
        $this->command->info('QMS: qms@ptdi.com / password123');
        $this->command->info('ACS: acs@ptdi.com / password123');
    }
}
