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
                'phone' => '(214) 555-2802',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vesperlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(214) 555-2802',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@vesperlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(214) 555-2802',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vesperlane Mission Travel',
            'company_phone' => '(214) 555-2802',
            'company_email' => 'hello@vesperlane.example',
            'whatsapp' => '12145552802',
            'service_area' => 'Dallas, North Texas & U.S. faith-based mission travel corridors',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Congregation Brief', 'sku' => 'VL-BRIEF', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 295, 'stock_qty' => 999],
            ['name' => 'Lodging Match Desk', 'sku' => 'VL-LODGE', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Host Stack', 'sku' => 'VL-HOST', 'category' => 'service', 'unit_cost' => 36, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'VL-KIT', 'category' => 'service', 'unit_cost' => 44, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'VL-XFER', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Mission Credit Pack', 'sku' => 'VL-MISS', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Private Planner Add-On', 'sku' => 'VL-PRIV', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'VL-SUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ruth Hale', 'email' => 'ruth@example.com', 'phone' => '(214) 555-3801', 'company' => null, 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75201', 'address' => '2101 Cedar Springs Rd'],
            ['name' => 'Mark Benton', 'email' => 'mark@northtexaschurch.example', 'phone' => '(214) 555-3810', 'company' => 'North Texas Church Network', 'city' => 'Plano', 'state' => 'TX', 'zip' => '75024', 'address' => '100 Legacy Dr'],
            ['name' => 'Elena Vargas', 'email' => 'ops@trinityserve.example', 'phone' => '(214) 555-3899', 'company' => 'Trinity Serve Collective', 'city' => 'Fort Worth', 'state' => 'TX', 'zip' => '76102', 'address' => '200 Main St'],
            ['name' => 'Daniel Cho', 'email' => 'daniel.cho@example.com', 'phone' => '(214) 555-3188', 'company' => null, 'city' => 'Irving', 'state' => 'TX', 'zip' => '75039', 'address' => '222 Las Colinas Blvd'],
            ['name' => 'Grace Winters', 'email' => 'grace@vesperlanenet.example', 'phone' => '(214) 555-3177', 'company' => 'Vesperlane Network', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75204', 'address' => '300 Greenville Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 295],
            ['customer' => 1, 'title' => 'Lodge - North Texas', 'service_type' => 'lodge', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Host - Trinity Serve', 'service_type' => 'host', 'status' => 'quoted', 'sq_ft' => 7, 'quoted_amount' => 185],
            ['customer' => 3, 'title' => 'Kit - Cho', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 75, 'final_amount' => 75],
            ['customer' => 4, 'title' => 'Transfer - Vesperlane Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 140, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Vesperlane ERP.',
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
            ['title' => 'Lodge - North Texas'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lodge',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Congregation Briefs Need Lodging Windows on Day One',
                'excerpt' => 'A vague roster creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80',
                'body' => "Vesperlane keeps host holds and kit counts on one Dallas board.",
            ],
            [
                'title' => 'Host Stacks Fail Without Backup Lodging',
                'excerpt' => 'A pin alone is not a mission plan.',
                'cover' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Host jobs attach partner notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose supply counts.',
                'cover' => 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per trip.",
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
            ['category' => 'issues', 'title' => 'Lodging cancelled after hosts locked', 'body' => "Open the lodging desk, hold hosts, then update the trip with alternate rooms."],
            ['category' => 'issues', 'title' => 'Mission kit short mid-week', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First mission brief checklist', 'body' => "1. List teams and passports.
2. Note host contacts.
3. Share lodging windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last send-off', 'body' => "Brief.
Lodging match.
Host stack.
Kit routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add congregations.
2. Create mission trips.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and congregation updates."],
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
