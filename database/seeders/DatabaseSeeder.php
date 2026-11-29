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
                'phone' => '(503) 555-0611',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearledge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@clearledge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0611',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearledge Window Co',
            'company_phone' => '(503) 555-0611',
            'company_email' => 'hello@clearledge.example',
            'whatsapp' => '15035550611',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Vancouver WA & metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Residential Pane Package', 'sku' => 'WC-RES', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Storefront Route Stop', 'sku' => 'WC-SF', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Skylight Clean Visit', 'sku' => 'WC-SKY', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Solar Rinse Visit', 'sku' => 'WC-SOL', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Post-Con Detail Day', 'sku' => 'WC-PC', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Squeegee Blade Pack', 'sku' => 'SUP-SQ', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Pure-Water Filter Cart', 'sku' => 'SUP-PW', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Screen Wash Add-On', 'sku' => 'WC-SCR', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Blake', 'email' => 'nora@pearlpm.example', 'phone' => '(503) 555-7101', 'company' => 'Pearl District PM', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1100 NW Glisan'],
            ['name' => 'Marcus Cole', 'email' => 'marcus.cole@example.com', 'phone' => '(503) 555-7110', 'company' => null, 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4500 SW Hall'],
            ['name' => 'Priya Shah', 'email' => 'ops@lakeoswegoretail.example', 'phone' => '(503) 555-7199', 'company' => 'Lake Oswego Retail', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '300 A Ave'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(360) 555-7188', 'company' => null, 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '400 Main St'],
            ['name' => 'Ava Ortega', 'email' => 'ava@hawthornerenos.example', 'phone' => '(503) 555-7177', 'company' => 'Hawthorne Renos', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1800 SE Hawthorne'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Quarterly home windows — Cole', 'service_type' => 'residential', 'status' => 'scheduled', 'sq_ft' => 42, 'quoted_amount' => 280],
            ['customer' => 1, 'title' => 'Storefront route — Lake Oswego Retail', 'service_type' => 'storefront', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Post-con panes — Hawthorne Renos', 'service_type' => 'post_con', 'status' => 'quoted', 'sq_ft' => 64, 'quoted_amount' => 890],
            ['customer' => 3, 'title' => 'Skylights — Blake loft', 'service_type' => 'skylight', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 210, 'final_amount' => 205],
            ['customer' => 4, 'title' => 'Mid-reach offices — Pearl PM', 'service_type' => 'midrise', 'status' => 'invoiced', 'sq_ft' => 120, 'quoted_amount' => 1600, 'final_amount' => 1580],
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
                    'notes' => 'Seeded demo job for Clearledge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Residential — Cole Beaverton'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'residential',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Storefront — Lake Oswego'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'storefront',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Soft Water Matters on Portland Windows',
                'excerpt' => 'Hard minerals leave rings after rain.',
                'cover' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearledge uses pure-water systems on exteriors when mineral spotting is the complaint.",
            ],
            [
                'title' => 'Storefront Glass Before Foot Traffic',
                'excerpt' => 'Early routes beat noon glare.',
                'cover' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule retail stops before doors open so streaks are caught in soft light.",
            ],
            [
                'title' => 'Post-Construction Panes Need Scrape Discipline',
                'excerpt' => 'Paint flecks are not dust.',
                'cover' => 'https://images.unsplash.com/photo-1600607687644-c7171b42498b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Razor-safe scrape steps stay on the job card so punch lists stay short.",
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
            ['category' => 'issues', 'title' => 'Streaks visible in afternoon sun', 'body' => "1. Re-check edges in raking light.
2. Swap blades.
3. Rinse mineral residue.
4. Photograph fix."],
            ['category' => 'issues', 'title' => 'Screens still dusty after wash', 'body' => "Re-wash both sides, wipe frames, note mesh condition."],
            ['category' => 'guides', 'title' => 'Homeowner prep for window day', 'body' => "1. Clear sills.
2. Unlock screens.
3. Secure pets.
4. Note hard-water panes."],
            ['category' => 'guides', 'title' => 'From quote to recurring route', 'body' => "Measure panes.
Quote.
Clean.
Log notes.
Set cadence.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a window job.
3. Schedule routes.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Squeegee blades inventory low', 'body' => "Reorder packs. Adjust after delivery. Hold stock against open routes."],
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
