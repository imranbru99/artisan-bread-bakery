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
                'phone' => '(503) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hearthlanebakery.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ovens@hearthlanebakery.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthlane Bakery',
            'company_phone' => '(503) 555-0191',
            'company_email' => 'hello@hearthlanebakery.example',
            'whatsapp' => '15035550191',
            'service_area' => 'Portland, Sellwood, Hawthorne, Beaverton cafe wholesale & SE neighborhoods',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Country Loaf', 'sku' => 'BRD-CTY', 'category' => 'product', 'unit_cost' => 2.4, 'unit_price' => 9.0, 'stock_qty' => 180],
            ['name' => 'Baguette', 'sku' => 'BRD-BAG', 'category' => 'product', 'unit_cost' => 1.1, 'unit_price' => 4.5, 'stock_qty' => 220],
            ['name' => 'Seeded Batard', 'sku' => 'BRD-SEED', 'category' => 'product', 'unit_cost' => 2.6, 'unit_price' => 10.0, 'stock_qty' => 120],
            ['name' => 'Focaccia Tray', 'sku' => 'BRD-FOC', 'category' => 'product', 'unit_cost' => 6.0, 'unit_price' => 22.0, 'stock_qty' => 40],
            ['name' => 'Cafe Wholesale Pack (10)', 'sku' => 'BRD-WH-10', 'category' => 'service', 'unit_cost' => 28.0, 'unit_price' => 75.0, 'stock_qty' => 999],
            ['name' => 'Bread Club Week', 'sku' => 'BRD-CLUB', 'category' => 'service', 'unit_cost' => 8.0, 'unit_price' => 18.0, 'stock_qty' => 999],
            ['name' => 'Bread Flour Sack', 'sku' => 'SUP-FLR', 'category' => 'supplies', 'unit_cost' => 28.0, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Levain Starter Kit', 'sku' => 'SUP-LEV', 'category' => 'supplies', 'unit_cost' => 5.0, 'unit_price' => 0, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Morse', 'email' => 'ava@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '2200 SE Division St'],
            ['name' => 'Jonah Reed', 'email' => 'jonah@hawthornecafe.co', 'phone' => '(503) 555-3310', 'company' => 'Hawthorne Cafe Co', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '3400 SE Hawthorne Blvd'],
            ['name' => 'Priya Shah', 'email' => 'ops@sellwoodkitchen.com', 'phone' => '(503) 555-3399', 'company' => 'Sellwood Kitchen', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1600 SE 13th Ave'],
            ['name' => 'Leo Grant', 'email' => 'leo.grant@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4800 SW Griffith Dr'],
            ['name' => 'Mina Ortiz', 'email' => 'mina@eastsidecafes.org', 'phone' => '(503) 555-3177', 'company' => 'Eastside Cafes Group', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97215', 'address' => '4500 SE Belmont St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Country loaf club — Morse', 'service_type' => 'club', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 72],
            ['customer' => 1, 'title' => 'Cafe wholesale — Hawthorne', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 300],
            ['customer' => 2, 'title' => 'Focaccia trays — Sellwood', 'service_type' => 'focaccia', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 132],
            ['customer' => 3, 'title' => 'Baguette run — Eastside Cafes', 'service_type' => 'baguette', 'status' => 'completed', 'sq_ft' => 60, 'quoted_amount' => 270, 'final_amount' => 270],
            ['customer' => 4, 'title' => 'Seeded batards — Grant pickup', 'service_type' => 'seeded', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 80, 'final_amount' => 80],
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
                    'notes' => 'Seeded demo job for Hearthlane ERP.',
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
            ['title' => 'Wholesale load — Hawthorne'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(1)->setTime(6, 0),
                'ends_at' => now()->addDays(1)->setTime(7, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Club pickup — Morse'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'club',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Preferment Timing Beats Shortcuts',
                'excerpt' => 'Flavor lives in the schedule, not the slogan.',
                'cover' => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hearthlane logs levain feeds so country loaves stay consistent across busy bake days.",
            ],
            [
                'title' => 'Cafe Wholesale Before the City Wakes',
                'excerpt' => 'Dock times matter more than Instagram crusts.',
                'cover' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1200&q=80',
                'body' => "We stage bag counts and loaf mixes before 8am so cafes open ready.",
            ],
            [
                'title' => 'Joining the Weekly Bread Club',
                'excerpt' => 'Subscriptions keep the deck oven honest.',
                'cover' => 'https://images.unsplash.com/photo-1608198399988-341f712c3711?auto=format&fit=crop&w=1200&q=80',
                'body' => "Club members get rotating loaves with reserved Division Street pickup windows.",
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
            ['category' => 'issues', 'title' => 'Cafe short on baguettes at open', 'body' => "1. Check overnight bake ticket.
2. Offer country loaf swap if available.
3. Adjust next load count.
4. Note shortage on job."],
            ['category' => 'issues', 'title' => 'Loaf crust pale after steam change', 'body' => "Review steam window and deck temp logs; retrain bake slot if needed."],
            ['category' => 'guides', 'title' => 'Starting cafe wholesale with Hearthlane', 'body' => "1. Share weekly loaf mix.
2. Confirm dock contact.
3. Lock load window.
4. Set invoice cadence."],
            ['category' => 'guides', 'title' => 'From mix to counter', 'body' => "Preferment.
Mix.
Shape.
Proof.
Bake.
Cool.
Bag.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create bake orders.
3. Schedule loads and pickups.
4. Track flour and loaves.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: bakery and load updates."],
            ['category' => 'troubleshoot', 'title' => 'Flour sack stock shows zero', 'body' => "Return unused sacks from completed bakes. Adjust after delivery. Check open jobs holding supplies."],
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
