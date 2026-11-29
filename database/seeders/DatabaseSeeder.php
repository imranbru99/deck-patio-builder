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
                'phone' => '(503) 555-0222',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@timberbay.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0222',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@timberbay.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timberbay Decks',
            'company_phone' => '(503) 555-0222',
            'company_email' => 'hello@timberbay.example',
            'whatsapp' => '15035550222',
            'service_area' => 'Portland, Beaverton, Lake Oswego & Willamette Valley suburbs',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Composite Board Bundle', 'sku' => 'DECK-COMP-B', 'category' => 'decking', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Cedar 2x6 Deck Board', 'sku' => 'DECK-CED-26', 'category' => 'decking', 'unit_cost' => 200, 'unit_price' => 0, 'stock_qty' => 180],
            ['name' => 'Hidden Fastener Box', 'sku' => 'DECK-FAST-H', 'category' => 'hardware', 'unit_cost' => 40, 'unit_price' => 65, 'stock_qty' => 25],
            ['name' => 'Post Anchor Hardware', 'sku' => 'DECK-ANCH-1', 'category' => 'hardware', 'unit_cost' => 60, 'unit_price' => 18, 'stock_qty' => 40],
            ['name' => 'Cable Railing Kit 6ft', 'sku' => 'DECK-RAIL-C6', 'category' => 'railing', 'unit_cost' => 18, 'unit_price' => 240, 'stock_qty' => 12],
            ['name' => 'Paver Base Rock (ton)', 'sku' => 'PAT-BASE-T', 'category' => 'patio', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Flashing Coil Ledger', 'sku' => 'DECK-FLASH-L', 'category' => 'weather', 'unit_cost' => 25, 'unit_price' => 48, 'stock_qty' => 15],
            ['name' => 'Labor Day (crew)', 'sku' => 'SVC-CREW-DAY', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 1200, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Park', 'email' => 'nina@sellwood.example', 'phone' => '(503) 555-4402', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1400 SE Spokane St'],
            ['name' => 'Chris Alvarez', 'email' => 'chris@beavertonyards.example', 'phone' => '(503) 555-4411', 'company' => 'Beaverton Yards Co', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4700 SW Griffith Dr'],
            ['name' => 'Elena Moss', 'email' => 'elena@lakeoswego.example', 'phone' => '(503) 555-4498', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 N State St'],
            ['name' => 'Jordan Pike', 'email' => 'jordan@multnomah.example', 'phone' => '(503) 555-4189', 'company' => 'Multnomah Village HOA', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97219', 'address' => '7800 SW 35th Ave'],
            ['name' => 'Priya Das', 'email' => 'priya@hillsboro.example', 'phone' => '(503) 555-4178', 'company' => null, 'city' => 'Hillsboro', 'state' => 'OR', 'zip' => '97123', 'address' => '2100 NE Cornell Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Composite rear deck — Sellwood', 'service_type' => 'composite', 'status' => 'scheduled', 'sq_ft' => 420, 'quoted_amount' => 31200],
            ['customer' => 1, 'title' => 'Patio pavers + steps', 'service_type' => 'patio', 'status' => 'in_progress', 'sq_ft' => 380, 'quoted_amount' => 18600],
            ['customer' => 2, 'title' => 'Covered outdoor room', 'service_type' => 'covered', 'status' => 'quoted', 'sq_ft' => 280, 'quoted_amount' => 44500],
            ['customer' => 3, 'title' => 'Cedar deck rebuild', 'service_type' => 'cedar', 'status' => 'completed', 'sq_ft' => 360, 'quoted_amount' => 24800, 'final_amount' => 24800],
            ['customer' => 4, 'title' => 'Cable railing upgrade', 'service_type' => 'railing', 'status' => 'invoiced', 'sq_ft' => 80, 'quoted_amount' => 6400, 'final_amount' => 6400],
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
                    'notes' => 'Seeded demo job for Timberbay ERP.',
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
            ['title' => 'Ledger inspection — Sellwood'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Paver layout — Beaverton'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'layout',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Ledger Flashing Matters in Portland Rain',
                'excerpt' => 'Pretty boards fail without water control.',
                'cover' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Timberbay details flashing before framing so joists stay dry.",
            ],
            [
                'title' => 'Composite Span Charts We Actually Follow',
                'excerpt' => 'Brand rules beat guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We pull fastener kits and joist spacing from inventory notes.",
            ],
            [
                'title' => 'Patio Drainage Toward the Yard, Not the Door',
                'excerpt' => 'Slopes are not optional.',
                'cover' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1200&q=80',
                'body' => "Paver bases get edge restraints and documented fall away from sills.",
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
            ['category' => 'issues', 'title' => 'Soft spots on existing deck', 'body' => "1. Probe joists.
2. Check ledger fasteners.
3. Sister or replace.
4. Upgrade flashing if missing."],
            ['category' => 'issues', 'title' => 'Patio puddling at door', 'body' => "Regrade edge, reset pavers, and confirm weep paths."],
            ['category' => 'guides', 'title' => 'Homeowner prep before build week', 'body' => "Clear furniture. Mark utilities. Confirm rail style. Secure pets."],
            ['category' => 'guides', 'title' => 'Deck build milestones', 'body' => "Permit.
Demo.
Ledger.
Frame.
Boards.
Rail.
Inspect.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a deck/patio job.
3. Schedule crews.
4. Track boards and hardware.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Composite stock shows zero', 'body' => "Recount yard packs. Check open jobs holding board bundles."],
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
