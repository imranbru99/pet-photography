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
                'phone' => '(503) 555-0148',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lenspawstudio.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0148',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shoots@lenspawstudio.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0148',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lenspaw Studio',
            'company_phone' => '(503) 555-0148',
            'company_email' => 'hello@lenspawstudio.example',
            'whatsapp' => '15035550148',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Vancouver WA & Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Outdoor Session Deposit', 'sku' => 'PHO-OUT-DEP', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Studio Session Hour', 'sku' => 'PHO-STU-HR', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Litter Shoot Package', 'sku' => 'PHO-LIT', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Backdrop Roll Kit', 'sku' => 'EQ-BACK', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 10],
            ['name' => 'Treat Pacing Pack', 'sku' => 'SUP-TRT', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 120],
            ['name' => 'Archival Print 11x14', 'sku' => 'PRT-1114', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 80],
            ['name' => 'Framed Print Add-On', 'sku' => 'PRT-FRM', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Event Coverage Half-Day', 'sku' => 'PHO-EVT', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Ellis', 'email' => 'nora@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '120 NW 10th Ave'],
            ['name' => 'Kai Mendoza', 'email' => 'kai@willamettebreeders.com', 'phone' => '(503) 555-3310', 'company' => 'Willamette Breeders', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '400 SW Hall Blvd'],
            ['name' => 'Priya Shah', 'email' => 'ops@lakefrontpets.org', 'phone' => '(503) 555-3399', 'company' => 'Lakefront Pets', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(360) 555-3188', 'company' => null, 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '210 W Evergreen Blvd'],
            ['name' => 'Ava Brooks', 'email' => 'ava@pearlrescue.org', 'phone' => '(503) 555-3177', 'company' => 'Pearl Rescue', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97210', 'address' => '2200 NW Thurman St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Outdoor session — Ellis golden', 'service_type' => 'outdoor', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Litter shoot — Willamette pups', 'service_type' => 'litter', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Studio portraits — two cats', 'service_type' => 'studio', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 380],
            ['customer' => 3, 'title' => 'Adoption day coverage', 'service_type' => 'event', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 520, 'final_amount' => 510],
            ['customer' => 4, 'title' => 'Print package — Pearl Rescue', 'service_type' => 'prints', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 640, 'final_amount' => 620],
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
                    'notes' => 'Seeded demo job for Lenspaw ERP.',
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
            ['title' => 'Outdoor — Ellis golden'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'outdoor',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Litter gallery review'],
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
                'title' => 'How We Pace a Nervous Dog Session',
                'excerpt' => 'Treat timing and short resets beat forced smiles.',
                'cover' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lenspaw builds breaks into the shot list so anxious dogs still deliver usable portraits.",
            ],
            [
                'title' => 'What Breeders Need From Litter Photos',
                'excerpt' => 'Consistent lighting and file names save placement weeks.',
                'cover' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=1200&q=80',
                'body' => "We shoot litters with naming boards and individual selects ready for websites.",
            ],
            [
                'title' => 'Choosing Outdoor Locations in Portland',
                'excerpt' => 'Shade, footing, and leash laws matter as much as scenery.',
                'cover' => 'https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lenspaw scouts parks that keep pets comfortable while backgrounds stay clean.",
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
            ['category' => 'issues', 'title' => 'Pet will not settle for portraits', 'body' => "1. Shorten posing blocks.
2. Use higher-value treats.
3. Move to quieter backdrop.
4. Reschedule if overstimulated."],
            ['category' => 'issues', 'title' => 'Gallery link expired before selects', 'body' => "Ask Lenspaw to reissue the gallery from the session job — selects stay tied to the booking."],
            ['category' => 'guides', 'title' => 'Prep checklist before your session', 'body' => "1. Walk or play lightly.
2. Bring favorite treats.
3. Groom as usual.
4. Arrive early for settle time."],
            ['category' => 'guides', 'title' => 'From booking to print delivery', 'body' => "Deposit.
Session.
Gallery.
Selects.
Retouch.
Prints shipped."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a session job.
3. Schedule shoots.
4. Track props and prints.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: sessions, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Print stock low before holiday rush', 'body' => "Check open print packages holding archival paper. Reorder 11x14 stock. Adjust inventory after delivery."],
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
