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
                'phone' => '(828) 555-4501',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shutterquay.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-4501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@shutterquay.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-4501',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Shutterquay Workshop Circuits',
            'company_phone' => '(828) 555-4501',
            'company_email' => 'hello@shutterquay.example',
            'whatsapp' => '18285554501',
            'service_area' => 'Asheville, Western North Carolina & U.S. photography workshop corridors',
            'tax_rate' => '7.0',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'SQ-BRIEF', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Mentor Match Desk', 'sku' => 'SQ-MENTOR', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'Workshop Itinerary', 'sku' => 'SQ-WORK', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 290, 'stock_qty' => 999],
            ['name' => 'Gear Packet Routing', 'sku' => 'SQ-GEAR', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Critique Lodging Desk', 'sku' => 'SQ-LODGE', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Shooter Care Pack', 'sku' => 'SQ-PACK', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 32],
            ['name' => 'Private Mentor Add-On', 'sku' => 'SQ-PRIV', 'category' => 'service', 'unit_cost' => 9, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'SQ-SUP', 'category' => 'service', 'unit_cost' => 11, 'unit_price' => 155, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(828) 555-4601', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '22 Battery Park Ave'],
            ['name' => 'Evan Brooks', 'email' => 'evan@riverarts.example', 'phone' => '(828) 555-4610', 'company' => 'River Arts Collective', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '100 Riverside Dr'],
            ['name' => 'Maya Quinn', 'email' => 'ops@blackmountainserve.example', 'phone' => '(828) 555-4699', 'company' => 'Black Mountain Serve Collective', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '200 State St'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(828) 555-4588', 'company' => null, 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28792', 'address' => '222 Main St'],
            ['name' => 'Avery Ng', 'email' => 'avery@shutterquaynet.example', 'phone' => '(828) 555-4577', 'company' => 'Shutterquay Network', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '300 Biltmore Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 380],
            ['customer' => 1, 'title' => 'Mentor - River Arts', 'service_type' => 'mentor', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Workshop - Black Mountain Serve', 'service_type' => 'workshop', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 290],
            ['customer' => 3, 'title' => 'Gear - Park', 'service_type' => 'gear', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 140, 'final_amount' => 140],
            ['customer' => 4, 'title' => 'Lodging - Shutterquay Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 210, 'final_amount' => 210],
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
                    'notes' => 'Seeded demo job for Shutterquay ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.0/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.0/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.0/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Mentor - River Arts'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'mentor',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Mentor Windows on Day One',
                'excerpt' => 'A vague mentor list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shutterquay keeps critique holds and kit counts on one Asheville board.",
            ],
            [
                'title' => 'Workshop Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a photography workshop plan.',
                'cover' => 'https://images.unsplash.com/photo-1433086966358-54859d0ed716?auto=format&fit=crop&w=1200&q=80',
                'body' => "Workshop jobs attach light notes before tickets lock.",
            ],
            [
                'title' => 'Gear Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose lens counts.',
                'cover' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Gear jobs publish credits per circuit.",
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
            ['category' => 'issues', 'title' => 'Mentor cancelled after workshop days locked', 'body' => "Open the mentor desk, hold workshop days, then update the trip with alternate instructors."],
            ['category' => 'issues', 'title' => 'Gear packet short mid-circuit', 'body' => "Pull the gear board, reissue packet notes, then confirm with the lodge desk."],
            ['category' => 'guides', 'title' => 'First photography workshop intake checklist', 'body' => "1. List genres and skill band.
2. Note light preferences.
3. Share critique windows.
4. Flag gear budget band."],
            ['category' => 'guides', 'title' => 'From intake to last critique close', 'body' => "Intake.
Mentor match.
Workshop itinerary.
Gear packet.
Critique lodging.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add shooters.
2. Create workshop circuits.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
    }
}
