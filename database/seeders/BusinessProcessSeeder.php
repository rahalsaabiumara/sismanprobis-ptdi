<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BusinessProcess;
use App\Models\BusinessProcessConnection;
use Illuminate\Support\Facades\DB;

class BusinessProcessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::beginTransaction();
        
        try {
            // Clear existing data
            BusinessProcessConnection::truncate();
            BusinessProcess::truncate();
            
            // Get or create a system user for seeding
            $systemUser = \App\Models\User::where('role', 'master')->first();
            if (!$systemUser) {
                // If no master user exists, use the first user or create one
                $systemUser = \App\Models\User::first();
                if (!$systemUser) {
                    $this->command->error('❌ No users found in database. Please create a user first.');
                    return;
                }
            }
            
            $userId = $systemUser->id;
            
            // ========================================
            // LEVEL 0: Main Process Categories
            // ========================================
            
            $managementProcess = BusinessProcess::create([
                'name' => 'Management Process (Steering Committee)',
                'description' => 'Strategic planning, policy making, and management oversight',
                'department' => 'Umum',
                'level' => 0,
                'parent_id' => null,
                'position_x' => 100,
                'position_y' => 50,
                'order' => 1,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#93C47D',
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
            
            $assessmentProcess = BusinessProcess::create([
                'name' => 'Assessment Process (Steering Committee)',
                'description' => 'Monitoring, evaluation, and continuous improvement activities',
                'department' => 'Umum',
                'level' => 0,
                'parent_id' => null,
                'position_x' => 500,
                'position_y' => 50,
                'order' => 2,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#6FA8DC',
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
            
            $coreProcess = BusinessProcess::create([
                'name' => 'Incoming Inspection, Handling & Storage (Supply Chain Management)',
                'description' => 'Core manufacturing and delivery processes',
                'department' => 'DOA',
                'level' => 0,
                'parent_id' => null,
                'position_x' => 300,
                'position_y' => 250,
                'order' => 3,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#E06666',
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
            
            $supportingProcess = BusinessProcess::create([
                'name' => 'Supporting Process / Enabler',
                'description' => 'Supporting functions and resources',
                'department' => 'Umum',
                'level' => 0,
                'parent_id' => null,
                'position_x' => 300,
                'position_y' => 450,
                'order' => 4,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
            
            // ========================================
            // LEVEL 1: Management Process Sub-processes
            // ========================================
            
            $vision = BusinessProcess::create([
                'name' => 'VISION, MISSION',
                'description' => 'Define organization vision and mission statements',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $managementProcess->id,
                'position_x' => 50,
                'position_y' => 100,
                'order' => 1,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#93C47D',
            ]);
            
            $integratedMgmt = BusinessProcess::create([
                'name' => 'Integrated Management System',
                'description' => 'Integrated management system implementation',
                'department' => 'SK',
                'level' => 1,
                'parent_id' => $managementProcess->id,
                'position_x' => 150,
                'position_y' => 100,
                'order' => 2,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#93C47D',
            ]);
            
            $legalRequirements = BusinessProcess::create([
                'name' => 'Legal & Other Requirements / Compliances',
                'description' => 'Ensure compliance with legal and regulatory requirements',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $managementProcess->id,
                'position_x' => 250,
                'position_y' => 100,
                'order' => 3,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#93C47D',
            ]);
            
            $orgDesign = BusinessProcess::create([
                'name' => 'Organization Design & Responsibilities',
                'description' => 'Define organizational structure and roles',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $managementProcess->id,
                'position_x' => 350,
                'position_y' => 100,
                'order' => 4,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#93C47D',
            ]);
            
            $objectives = BusinessProcess::create([
                'name' => 'Set Objective & Target',
                'description' => 'Establish organizational objectives and targets',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $managementProcess->id,
                'position_x' => 450,
                'position_y' => 100,
                'order' => 5,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#93C47D',
            ]);
            
            $riskMgmt = BusinessProcess::create([
                'name' => 'Risk Management & Opportunities / Infrastructure',
                'description' => 'Identify and manage risks and opportunities',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $managementProcess->id,
                'position_x' => 550,
                'position_y' => 100,
                'order' => 6,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#93C47D',
            ]);
            
            $mgmtReview = BusinessProcess::create([
                'name' => 'Management Review',
                'description' => 'Regular management review of system effectiveness',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $managementProcess->id,
                'position_x' => 650,
                'position_y' => 100,
                'order' => 7,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#93C47D',
            ]);
            
            // ========================================
            // LEVEL 1: Assessment Process Sub-processes
            // ========================================
            
            $productMonitoring = BusinessProcess::create([
                'name' => 'Product & Process Monitoring',
                'description' => 'Monitor product and process performance',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $assessmentProcess->id,
                'position_x' => 750,
                'position_y' => 100,
                'order' => 1,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#6FA8DC',
            ]);
            
            $evaluateRisks = BusinessProcess::create([
                'name' => 'Evaluate Risks & Opportunities',
                'description' => 'Continuous risk and opportunity evaluation',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $assessmentProcess->id,
                'position_x' => 850,
                'position_y' => 100,
                'order' => 2,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#6FA8DC',
            ]);
            
            $evalConformance = BusinessProcess::create([
                'name' => 'Evaluation of Conformance',
                'description' => 'Evaluate conformance to requirements',
                'department' => 'SK',
                'level' => 1,
                'parent_id' => $assessmentProcess->id,
                'position_x' => 950,
                'position_y' => 100,
                'order' => 3,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#6FA8DC',
            ]);
            
            $auditing = BusinessProcess::create([
                'name' => 'Internal & External Auditing',
                'description' => 'Conduct internal and external audits',
                'department' => 'SK',
                'level' => 1,
                'parent_id' => $assessmentProcess->id,
                'position_x' => 1050,
                'position_y' => 100,
                'order' => 4,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#6FA8DC',
            ]);
            
            $correctiveAction = BusinessProcess::create([
                'name' => 'Corrective Action',
                'description' => 'Implement corrective actions for non-conformances',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $assessmentProcess->id,
                'position_x' => 1150,
                'position_y' => 100,
                'order' => 5,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#6FA8DC',
            ]);
            
            $continualImprovement = BusinessProcess::create([
                'name' => 'Continual Improvement',
                'description' => 'Drive continuous improvement initiatives',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $assessmentProcess->id,
                'position_x' => 1250,
                'position_y' => 100,
                'order' => 6,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#6FA8DC',
            ]);
            
            // ========================================
            // LEVEL 1: Core Process Sub-processes (Supply Chain)
            // ========================================
            
            $salesMarketing = BusinessProcess::create([
                'name' => 'Sales Marketing',
                'description' => 'Customer relationship and sales activities',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 50,
                'position_y' => 300,
                'order' => 1,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#F4B084',
            ]);
            
            $contractReview = BusinessProcess::create([
                'name' => 'Contract Review',
                'description' => 'Review and validate customer contracts',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 150,
                'position_y' => 300,
                'order' => 2,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#E06666',
            ]);
            
            $projectMgmt = BusinessProcess::create([
                'name' => 'Project Management',
                'description' => 'Manage project execution and delivery',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 250,
                'position_y' => 300,
                'order' => 3,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#E06666',
            ]);
            
            $tcHolder = BusinessProcess::create([
                'name' => 'TC HOLDER',
                'description' => 'Type Certificate holder responsibilities',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 350,
                'position_y' => 200,
                'order' => 4,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFFFFF',
            ]);
            
            $ptiDoa = BusinessProcess::create([
                'name' => 'PTI DOA',
                'description' => 'Production Type Inspection - Design Organization Approval',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 450,
                'position_y' => 200,
                'order' => 5,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFFFFF',
            ]);
            
            $designDev = BusinessProcess::create([
                'name' => 'DESIGN & DEVELOPMENT',
                'description' => 'Product and process design and development',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 350,
                'position_y' => 250,
                'order' => 6,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFFFFF',
            ]);
            
            $manufacture = BusinessProcess::create([
                'name' => 'MANUFACTURE',
                'description' => 'Manufacturing operations',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 500,
                'position_y' => 300,
                'order' => 7,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#E06666',
            ]);
            
            $testAcceptance = BusinessProcess::create([
                'name' => 'TEST & ACCEPTANCE',
                'description' => 'Product testing and customer acceptance',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 750,
                'position_y' => 300,
                'order' => 8,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#E06666',
            ]);
            
            $deliveryCustomer = BusinessProcess::create([
                'name' => 'Delivery to Customer',
                'description' => 'Product delivery and customer handover',
                'department' => 'DOA',
                'level' => 1,
                'parent_id' => $coreProcess->id,
                'position_x' => 900,
                'position_y' => 300,
                'order' => 9,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#E06666',
            ]);
            
            // ========================================
            // LEVEL 2: Manufacture Sub-processes
            // ========================================
            
            $maintenanceEng = BusinessProcess::create([
                'name' => 'MAINTENANCE ENG',
                'description' => 'Maintenance engineering support',
                'department' => 'DOA',
                'level' => 2,
                'parent_id' => $manufacture->id,
                'position_x' => 450,
                'position_y' => 350,
                'order' => 1,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFFFFF',
            ]);
            
            $aerostructure = BusinessProcess::create([
                'name' => 'AEROSTRUCTURE',
                'description' => 'Aerostructure manufacturing',
                'department' => 'DOA',
                'level' => 2,
                'parent_id' => $manufacture->id,
                'position_x' => 550,
                'position_y' => 250,
                'order' => 2,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFFFFF',
            ]);
            
            $aircraftHelicopter = BusinessProcess::create([
                'name' => 'AIRCRAFT HELICOPTER',
                'description' => 'Aircraft and helicopter assembly',
                'department' => 'DOA',
                'level' => 2,
                'parent_id' => $manufacture->id,
                'position_x' => 650,
                'position_y' => 280,
                'order' => 3,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFFFFF',
            ]);
            
            $engServices = BusinessProcess::create([
                'name' => 'ENG SERVICES & WEAPON',
                'description' => 'Engineering services and weapon systems',
                'department' => 'DOA',
                'level' => 2,
                'parent_id' => $manufacture->id,
                'position_x' => 550,
                'position_y' => 350,
                'order' => 4,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFFFFF',
            ]);
            
            $aircraftServices = BusinessProcess::create([
                'name' => 'AIRCRAFT SERVICES',
                'description' => 'Aircraft maintenance and services',
                'department' => 'DOA',
                'level' => 2,
                'parent_id' => $manufacture->id,
                'position_x' => 650,
                'position_y' => 350,
                'order' => 5,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFFFFF',
            ]);
            
            // ========================================
            // LEVEL 1: Supporting Process Sub-processes
            // ========================================
            
            $finance = BusinessProcess::create([
                'name' => 'Finance',
                'description' => 'Financial management and accounting',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 50,
                'position_y' => 500,
                'order' => 1,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            $competence = BusinessProcess::create([
                'name' => 'Competence & Awareness',
                'description' => 'Training and competency development',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 150,
                'position_y' => 500,
                'order' => 2,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            $maintainFacilities = BusinessProcess::create([
                'name' => 'Maintain Facilities & Equipment',
                'description' => 'Facility and equipment maintenance',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 250,
                'position_y' => 500,
                'order' => 3,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            $calibrate = BusinessProcess::create([
                'name' => 'Calibrate Equipment',
                'description' => 'Equipment calibration and verification',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 350,
                'position_y' => 500,
                'order' => 4,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            $documentControl = BusinessProcess::create([
                'name' => 'Document & Record Control (IT)',
                'description' => 'Document and record management system',
                'department' => 'SK',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 450,
                'position_y' => 500,
                'order' => 5,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            $communication = BusinessProcess::create([
                'name' => 'Internal & External Communication',
                'description' => 'Internal and external communication channels',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 550,
                'position_y' => 500,
                'order' => 6,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            $mitigateRisks = BusinessProcess::create([
                'name' => 'Mitigate Risks & Impacts',
                'description' => 'Risk mitigation and impact management',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 650,
                'position_y' => 500,
                'order' => 7,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            $knowledge = BusinessProcess::create([
                'name' => 'Knowledge Management',
                'description' => 'Knowledge capture and sharing',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 750,
                'position_y' => 500,
                'order' => 8,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            $security = BusinessProcess::create([
                'name' => 'SECURITY',
                'description' => 'Security management and compliance',
                'department' => 'Umum',
                'level' => 1,
                'parent_id' => $supportingProcess->id,
                'position_x' => 850,
                'position_y' => 500,
                'order' => 9,
                'shape' => 'rectangle',
                'created_by' => $userId,
                'updated_by' => $userId,
                'color' => '#FFD966',
            ]);
            
            // ========================================
            // PROCESS CONNECTIONS (Arrows)
            // ========================================
            
            // Main flow: Sales -> Contract -> Project -> Design -> Manufacture -> Test -> Delivery
            BusinessProcessConnection::create([
                'from_process_id' => $salesMarketing->id,
                'to_process_id' => $contractReview->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $contractReview->id,
                'to_process_id' => $projectMgmt->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $projectMgmt->id,
                'to_process_id' => $designDev->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $designDev->id,
                'to_process_id' => $manufacture->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $manufacture->id,
                'to_process_id' => $testAcceptance->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $testAcceptance->id,
                'to_process_id' => $deliveryCustomer->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            // TC Holder and PTI DOA connections
            BusinessProcessConnection::create([
                'from_process_id' => $tcHolder->id,
                'to_process_id' => $designDev->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $ptiDoa->id,
                'to_process_id' => $designDev->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            // Manufacture to sub-processes
            BusinessProcessConnection::create([
                'from_process_id' => $manufacture->id,
                'to_process_id' => $aerostructure->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $aerostructure->id,
                'to_process_id' => $aircraftHelicopter->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $engServices->id,
                'to_process_id' => $aircraftHelicopter->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $aircraftServices->id,
                'to_process_id' => $testAcceptance->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            BusinessProcessConnection::create([
                'from_process_id' => $aircraftHelicopter->id,
                'to_process_id' => $testAcceptance->id,
                'label' => null,
                'line_type' => 'solid',
            ]);
            
            // Test to Customer (with feedback loop)
            BusinessProcessConnection::create([
                'from_process_id' => $deliveryCustomer->id,
                'to_process_id' => $testAcceptance->id,
                'label' => 'Customer Feedback',
                'line_type' => 'dashed',
            ]);
            
            DB::commit();
            
            $this->command->info('✅ Business processes seeded successfully!');
            $this->command->info('📊 Created:');
            $this->command->info('   - 4 Level 0 processes');
            $this->command->info('   - 38 Level 1 processes');
            $this->command->info('   - 5 Level 2 processes');
            $this->command->info('   - 15+ process connections');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error seeding business processes: ' . $e->getMessage());
            throw $e;
        }
    }
}
