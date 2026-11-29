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
                'phone' => '(512) 555-0620',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenpathcourses.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0620',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@lumenpathcourses.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0620',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenpath Course Lab',
            'company_phone' => '(512) 555-0620',
            'company_email' => 'hello@lumenpathcourses.example',
            'whatsapp' => '15125550620',
            'service_area' => 'Austin, Round Rock & remote US course creators',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Curriculum Blueprint Workshop', 'sku' => 'CRS-BLUE', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 1800, 'stock_qty' => 40],
            ['name' => 'Module Production Pack (4)', 'sku' => 'CRS-PROD4', 'category' => 'service', 'unit_cost' => 3200, 'unit_price' => 6400, 'stock_qty' => 20],
            ['name' => 'Cohort Launch Concierge', 'sku' => 'CRS-COHORT', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 3600, 'stock_qty' => 25],
            ['name' => 'Membership Funnel Build', 'sku' => 'CRS-MEM', 'category' => 'service', 'unit_cost' => 2200, 'unit_price' => 4400, 'stock_qty' => 18],
            ['name' => 'Student Success Retainer (mo)', 'sku' => 'CRS-SUCC', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 1600, 'stock_qty' => 30],
            ['name' => 'Course Audit Report', 'sku' => 'CRS-AUD', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 1200, 'stock_qty' => 45],
            ['name' => 'Creator Light Kit Rental', 'sku' => 'CRS-LIGHT', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 85, 'stock_qty' => 12],
            ['name' => 'Mic + Boom Day Kit', 'sku' => 'CRS-MIC', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 18],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Whitfield', 'email' => 'dana@riverlanelearn.example', 'phone' => '(512) 555-4401', 'company' => 'Riverlane Learn Co', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '301 Congress Ave'],
            ['name' => 'Omar Castillo', 'email' => 'omar@roundrockskills.example', 'phone' => '(512) 555-4410', 'company' => 'Round Rock Skills LLC', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main St'],
            ['name' => 'Leah Kim', 'email' => 'leah@hillcountrycreate.example', 'phone' => '(512) 555-4499', 'company' => 'Hill Country Create', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Congress'],
            ['name' => 'Ben Torres', 'email' => 'ben.torres@example.com', 'phone' => '(512) 555-4488', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78756', 'address' => '5600 N Lamar'],
            ['name' => 'Priya Nair', 'email' => 'priya@eastsidecohort.example', 'phone' => '(512) 555-4477', 'company' => 'Eastside Cohort Lab', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '2200 E 6th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Leadership cohort — Riverlane', 'service_type' => 'cohort', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 9600],
            ['customer' => 1, 'title' => 'Skills MVP course — Round Rock', 'service_type' => 'curriculum', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 8400],
            ['customer' => 2, 'title' => 'Production pack — Hill Country', 'service_type' => 'production', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 6400],
            ['customer' => 3, 'title' => 'Membership funnel — Torres', 'service_type' => 'membership', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 4400, 'final_amount' => 4300],
            ['customer' => 4, 'title' => 'Success retainer — Eastside', 'service_type' => 'success', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 1600, 'final_amount' => 1600],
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
                    'notes' => 'Seeded demo job for Lumenpath ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Curriculum workshop — Riverlane'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Cohort kickoff review — Round Rock'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Modules That Finish, Not Just Launch',
                'excerpt' => 'Completion is the product.',
                'cover' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenpath scopes modules around the workflow students abandon first — not the pretty trailer.",
            ],
            [
                'title' => 'Why Cohort Capacity Beats Evergreen Hype',
                'excerpt' => 'Seats are a system.',
                'cover' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We freeze seat caps early so support hours and office hours match what was sold.",
            ],
            [
                'title' => 'Student Tickets Without Mystery Slack',
                'excerpt' => 'Support needs a job card.',
                'cover' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80',
                'body' => "Success retainers log coaching against the course so creators see load, not fog.",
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
            ['category' => 'issues', 'title' => 'Module outline drifting mid-production', 'body' => "1. Log the rewrite as a change order.
2. Re-estimate modules.
3. Move lower lessons to next release.
4. Confirm with the creator."],
            ['category' => 'issues', 'title' => 'Cohort waitlist larger than capacity', 'body' => "Pause ads, confirm seat count, document overflow plan on the engagement, then open the next cohort date."],
            ['category' => 'guides', 'title' => 'Preparing for a Lumenpath consult', 'body' => "1. Share existing outlines.
2. Name learner outcomes.
3. Bring sample assets.
4. Confirm platform constraints."],
            ['category' => 'guides', 'title' => 'From blueprint to first cohort', 'body' => "Blueprint.
Production.
Waitlist.
Kickoff.
Office hours.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add creators/clients.
2. Create a course job.
3. Schedule workshops.
4. Track kit inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: courses, inventory, invoices, scheduling.
Staff: production notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Light kit inventory shows zero', 'body' => "Return kits on completed shoots. Adjust after count. Check open production packs holding stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
