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
                'phone' => '(480) 555-2901',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@palmspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-2901',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@palmspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-2901',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Palmspan Snowbird Travel',
            'company_phone' => '(480) 555-2901',
            'company_email' => 'hello@palmspan.example',
            'whatsapp' => '14805552901',
            'service_area' => 'Phoenix, Valley of the Sun & U.S. snowbird winter corridors',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Seasonal Brief', 'sku' => 'PS-BRIEF', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Lodging Match Desk', 'sku' => 'PS-LODGE', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 540, 'stock_qty' => 999],
            ['name' => 'Sunbelt Stack', 'sku' => 'PS-SUN', 'category' => 'service', 'unit_cost' => 42, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Comfort Routing', 'sku' => 'PS-COMF', 'category' => 'service', 'unit_cost' => 46, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'PS-XFER', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Snowbird Credit Pack', 'sku' => 'PS-SNOW', 'category' => 'supplies', 'unit_cost' => 92, 'unit_price' => 0, 'stock_qty' => 58],
            ['name' => 'Private Planner Add-On', 'sku' => 'PS-PRIV', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 245, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'PS-SUP', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 110, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Vargas', 'email' => 'helen@example.com', 'phone' => '(480) 555-3901', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2425 E Camelback Rd'],
            ['name' => 'Robert Hale', 'email' => 'robert@valleysunclub.example', 'phone' => '(480) 555-3910', 'company' => 'Valley Sun Club Snowbirds', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '100 Scottsdale Rd'],
            ['name' => 'Patricia Chen', 'email' => 'ops@camelbackserve.example', 'phone' => '(480) 555-3999', 'company' => 'Camelback Serve Collective', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 Main St'],
            ['name' => 'James Ortiz', 'email' => 'james.ortiz@example.com', 'phone' => '(480) 555-3188', 'company' => null, 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '222 Mill Ave'],
            ['name' => 'Margaret Brooks', 'email' => 'margaret@palmspannet.example', 'phone' => '(480) 555-3177', 'company' => 'Palmspan Network', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '300 N Central Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Vargas', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 320],
            ['customer' => 1, 'title' => 'Lodge - Valley Sun', 'service_type' => 'lodge', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 540],
            ['customer' => 2, 'title' => 'Sunbelt - Camelback Serve', 'service_type' => 'sunbelt', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 210],
            ['customer' => 3, 'title' => 'Comfort - Ortiz', 'service_type' => 'comfort', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Transfer - Palmspan Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 155, 'final_amount' => 155],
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
                    'notes' => 'Seeded demo job for Palmspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Brief - Vargas'],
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
            ['title' => 'Lodge - Valley Sun'],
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
                'title' => 'Why Seasonal Briefs Need Lodging Windows on Day One',
                'excerpt' => 'A vague arrival list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Palmspan keeps return holds and comfort counts on one Phoenix board.",
            ],
            [
                'title' => 'Sunbelt Stacks Fail Without Quieter Backups',
                'excerpt' => 'A pin alone is not a snowbird plan.',
                'cover' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sunbelt jobs attach amenity notes before tickets lock.",
            ],
            [
                'title' => 'Comfort Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose kit sizes.',
                'cover' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80',
                'body' => "Comfort jobs publish credits per season.",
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
            ['category' => 'issues', 'title' => 'Lodging cancelled after sunbelt months locked', 'body' => "Open the lodging desk, hold sunbelt days, then update the trip with alternate condos."],
            ['category' => 'issues', 'title' => 'Comfort kit short mid-season', 'body' => "Pull the comfort board, reissue comfort notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First snowbird brief checklist', 'body' => "1. List arrival and return dates.
2. Note climate preferences.
3. Share lodging windows.
4. Flag comfort budget band."],
            ['category' => 'guides', 'title' => 'From brief to last warm return', 'body' => "Brief.
Lodging match.
Sunbelt stack.
Comfort routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create snowbird seasons.
3. Schedule briefs.
4. Track comfort packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Comfort inventory shows zero mid-season', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
