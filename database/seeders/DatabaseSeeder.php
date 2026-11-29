<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(614) 555-0241',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ironrift.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coach@ironrift.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0241',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ironrift CrossFit',
            'company_phone' => '(614) 555-0241',
            'company_email' => 'hello@ironrift.example',
            'whatsapp' => '16145550241',
            'service_area' => 'Columbus, Grandview, Dublin & Short North',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Barbell 20kg', 'sku' => 'CF-BAR-20', 'category' => 'equipment', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Bumper Pair 25lb', 'sku' => 'CF-BUMP-25', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Jump Rope Retail', 'sku' => 'RETAIL-ROPE-1', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 60],
            ['name' => 'Wrist Wrap Pair', 'sku' => 'RETAIL-WRAP-1', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 45],
            ['name' => 'Drop-In Day Pass', 'sku' => 'SVC-DROP-1', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 30, 'stock_qty' => 999],
            ['name' => 'Fundamentals Seat', 'sku' => 'SVC-FUND-1', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 149, 'stock_qty' => 999],
            ['name' => 'Personal Prog Month', 'sku' => 'SVC-PROG-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Chalk Bucket Refill', 'sku' => 'OPS-CHALK-1', 'category' => 'ops', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Alex Rivera', 'email' => 'alex@grandviewrun.example', 'phone' => '(614) 555-4801', 'company' => 'Grandview Run Club', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43212', 'address' => '1200 W 5th Ave'],
            ['name' => 'Morgan Ellis', 'email' => 'morgan@dublincorp.example', 'phone' => '(614) 555-4810', 'company' => 'Dublin Corp Wellness', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5555 Perimeter Dr'],
            ['name' => 'Jamie Brooks', 'email' => 'jamie.shortnorth@example.com', 'phone' => '(614) 555-4899', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '850 N High St'],
            ['name' => 'Casey Nguyen', 'email' => 'casey@osuclub.example', 'phone' => '(614) 555-4588', 'company' => 'OSU Rec Partners', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43210', 'address' => '337 W 17th Ave'],
            ['name' => 'Taylor Moss', 'email' => 'taylor@hilltopfamilies.example', 'phone' => '(614) 555-4577', 'company' => 'Hilltop Families', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43204', 'address' => '2200 W Broad St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Run club fundamentals series', 'service_type' => 'fundamentals', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 1788],
            ['customer' => 1, 'title' => 'Dublin corp drop-in week', 'service_type' => 'drop_in', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 1200],
            ['customer' => 2, 'title' => 'Personal prog — competition', 'service_type' => 'personal', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 175],
            ['customer' => 3, 'title' => 'Class WOD March pack', 'service_type' => 'wod', 'status' => 'completed', 'sq_ft' => 160, 'quoted_amount' => 4800, 'final_amount' => 4700],
            ['customer' => 4, 'title' => 'Youth strength block', 'service_type' => 'youth', 'status' => 'invoiced', 'sq_ft' => 10, 'quoted_amount' => 650, 'final_amount' => 650],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Ironrift ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Fundamentals — Grandview Run Club'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corp orientation — Dublin Wellness'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'orientation',
                'starts_at' => now()->addDays(2)->setTime(12, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why We Cap Class WODs',
                'excerpt' => 'Space is coaching time.',
                'cover' => 'https://images.unsplash.com/photo-1517963879433-6ad2b056d944?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ironrift closes classes when barbells and floor lanes are full.",
            ],
            [
                'title' => 'Fundamentals Before the Whiteboard',
                'excerpt' => 'Skills unlock classes.',
                'cover' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80',
                'body' => "New athletes finish fundamentals before joining peak WODs.",
            ],
            [
                'title' => 'Barbell Counts That Match the WOD',
                'excerpt' => 'Inventory beats scramble.',
                'cover' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bars and bumpers are scanned against the class plan.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Class over capacity at 5am', 'body' => "1. Close online signup.
2. Offer next class.
3. Do not exceed floor lanes.
4. Log the overflow."],
            ['category' => 'issues', 'title' => 'Missing bumper plates', 'body' => "Check open gym racks, scan last class, adjust inventory."],
            ['category' => 'guides', 'title' => 'Class open checklist', 'body' => "1. Count bars.
2. Stage bumpers.
3. Post WOD.
4. Confirm capacity."],
            ['category' => 'guides', 'title' => 'From fundamentals to membership', 'body' => "Intro.
Skills.
Unlock WODs.
Invoice membership.
Assign coach notes."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add athletes.
2. Create classes.
3. Schedule fundamentals.
4. Track bars and retail.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: classes, inventory, invoices, scheduling.
Staff: check-in notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero jump ropes', 'body' => "Restock retail. Adjust after count. Check open fundamentals kits."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
