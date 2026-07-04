<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BusinessProcess;
use App\Models\BusinessProcessConnection;

class AdditionalConnectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add connections for Management Process children
        $managementParent = BusinessProcess::where('name', 'LIKE', '%Management Process%')->where('level', 0)->first();
        
        if ($managementParent) {
            $children = BusinessProcess::where('parent_id', $managementParent->id)->orderBy('order')->get();
            
            // Create linear flow: Vision → IMS → Legal → Org Design → Objectives → Risk Mgmt → Mgmt Review
            for ($i = 0; $i < count($children) - 1; $i++) {
                BusinessProcessConnection::create([
                    'from_process_id' => $children[$i]->id,
                    'to_process_id' => $children[$i + 1]->id,
                    'label' => null,
                    'line_type' => 'solid',
                ]);
            }
            
            $this->command->info('✓ Added ' . (count($children) - 1) . ' connections for Management Process');
        }
        
        // Add connections for Assessment Process children
        $assessmentParent = BusinessProcess::where('name', 'LIKE', '%Assessment Process%')->where('level', 0)->first();
        
        if ($assessmentParent) {
            $children = BusinessProcess::where('parent_id', $assessmentParent->id)->orderBy('order')->get();
            
            // Create linear flow
            for ($i = 0; $i < count($children) - 1; $i++) {
                BusinessProcessConnection::create([
                    'from_process_id' => $children[$i]->id,
                    'to_process_id' => $children[$i + 1]->id,
                    'label' => null,
                    'line_type' => 'solid',
                ]);
            }
            
            $this->command->info('✓ Added ' . (count($children) - 1) . ' connections for Assessment Process');
        }
        
        // Add connections for Supporting Process children
        $supportingParent = BusinessProcess::where('name', 'LIKE', '%Supporting Process%')->where('level', 0)->first();
        
        if ($supportingParent) {
            $children = BusinessProcess::where('parent_id', $supportingParent->id)->orderBy('order')->get();
            
            // Create linear flow
            for ($i = 0; $i < count($children) - 1; $i++) {
                BusinessProcessConnection::create([
                    'from_process_id' => $children[$i]->id,
                    'to_process_id' => $children[$i + 1]->id,
                    'label' => null,
                    'line_type' => 'solid',
                ]);
            }
            
            $this->command->info('✓ Added ' . (count($children) - 1) . ' connections for Supporting Process');
        }
        
        $this->command->info('✅ Additional connections seeded successfully!');
    }
}
