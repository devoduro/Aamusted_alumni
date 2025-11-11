<?php

namespace Database\Seeders;

use App\Models\SmsTemplate;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SmsTemplateSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get the first admin user
        $adminUser = User::where('role', 'admin')->first();
        
        if (!$adminUser) {
            $this->command->error('No admin user found. Please create an admin user first.');
            return;
        }

        $templates = [
            [
                'name' => 'Birthday Wishes',
                'category' => 'birthday',
                'message' => 'Happy Birthday {{first_name}}! 🎉 Wishing you many more years of joy, health, and prosperity. The AAMUSTED Alumni family celebrates you today!',
                'description' => 'Default birthday message for alumni members',
                'is_active' => true,
                'variables' => ['first_name'],
                'created_by' => $adminUser->id,
            ],
            [
                'name' => 'Welcome New Alumni',
                'category' => 'welcome',
                'message' => 'Welcome to AAMUSTED Alumni Association, {{first_name}}! We are excited to have you join our alumni family. Stay connected!',
                'description' => 'Welcome message for new alumni members',
                'is_active' => true,
                'variables' => ['first_name'],
                'created_by' => $adminUser->id,
            ],
            [
                'name' => 'Event Reminder',
                'category' => 'reminder',
                'message' => 'Hi {{first_name}}! Don\'t forget our alumni event today at {{event_time}}. See you there!',
                'description' => 'Reminder for alumni event attendance',
                'is_active' => true,
                'variables' => ['first_name', 'event_time'],
                'created_by' => $adminUser->id,
            ],
            [
                'name' => 'Event Announcement',
                'category' => 'event',
                'message' => 'Hi {{first_name}}! Join us for {{event_name}} on {{event_date}} at {{event_time}}. AAMUSTED Alumni Association.',
                'description' => 'General event announcement template',
                'is_active' => true,
                'variables' => ['first_name', 'event_name', 'event_date', 'event_time'],
                'created_by' => $adminUser->id,
            ],
            [
                'name' => 'Contribution Thank You',
                'category' => 'thank_you',
                'message' => 'Thank you {{first_name}} for your generous contribution of GHS {{amount}}. Your support helps AAMUSTED Alumni Association grow!',
                'description' => 'Thank you message for contributions',
                'is_active' => true,
                'variables' => ['first_name', 'amount'],
                'created_by' => $adminUser->id,
            ],
            [
                'name' => 'Important Notice',
                'category' => 'emergency',
                'message' => 'IMPORTANT: {{message}}. Please contact the alumni office for more information. AAMUSTED Alumni Association',
                'description' => 'Important notification template',
                'is_active' => true,
                'variables' => ['message'],
                'created_by' => $adminUser->id,
            ]
        ];

        foreach ($templates as $template) {
            SmsTemplate::create($template);
        }

        $this->command->info('SMS templates created successfully!');
    }
}
