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
                'phone' => '(719) 555-7405',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@arenapeak.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(719) 555-7405',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'office@arenapeak.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(719) 555-7405',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Arenapeak Sports Academy',
            'company_phone' => '(719) 555-7405',
            'company_email' => 'hello@arenapeak.example',
            'whatsapp' => '17195557405',
            'service_area' => 'Colorado Springs, Monument, Fountain, Manitou Springs & Pikes Peak Region',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Arena & Training Tour', 'sku' => 'APK-TOUR', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Academy Annual Enrollment', 'sku' => 'APK-ENR', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 38500, 'stock_qty' => 999],
            ['name' => 'Strength & Conditioning Block (term)', 'sku' => 'APK-CND', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Parent Coach Conference', 'sku' => 'APK-CON', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Recovery & Sports Science Lab (month)', 'sku' => 'APK-REC', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Summer Elite Camp (week)', 'sku' => 'APK-SUM', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 1250, 'stock_qty' => 999],
            ['name' => 'Performance Gear & Uniform Kit', 'sku' => 'APK-GEA', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 185],
            ['name' => 'Hydration & Nutrition Pack', 'sku' => 'APK-NUT', 'category' => 'supplies', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 58],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Morgan Ellis', 'email' => 'morgan.ellis@example.com', 'phone' => '(719)55-4911', 'company' => null, 'city' => 'Colorado Springs', 'state' => 'CO', 'zip' => '00001', 'address' => '100 Campus Lane'],
            ['name' => 'Arenapeak Family Council', 'email' => 'families@arenapeak.example', 'phone' => '(719)55-4921', 'company' => 'Arenapeak Family Council', 'city' => 'Colorado Springs', 'state' => 'CO', 'zip' => '00002', 'address' => '200 School Plaza'],
            ['name' => 'Riley Santos', 'email' => 'riley.santos@example.com', 'phone' => '(719)55-4931', 'company' => null, 'city' => 'Nearby', 'state' => 'CO', 'zip' => '00003', 'address' => '44 Learner Way'],
            ['name' => 'Regional Employer Partners', 'email' => 'partners@regionalcohort.example', 'phone' => '(719)55-4941', 'company' => 'Regional Employer Partners', 'city' => 'Metro', 'state' => 'CO', 'zip' => '00004', 'address' => '90 Community Blvd'],
            ['name' => 'Parent Co-op Board', 'email' => 'coop@parentboard.example', 'phone' => '(719)55-4951', 'company' => 'Parent Co-op Board', 'city' => 'County', 'state' => 'CO', 'zip' => '00005', 'address' => '500 Volunteer Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Enrollment packet — Ellis', 'service_type' => 'enrollment', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 7800],
            ['customer' => 1, 'title' => 'Program cohort — Family Council', 'service_type' => 'conditioning', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 4320],
            ['customer' => 2, 'title' => 'Specialty block — Santos', 'service_type' => 'conditioning', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 865],
            ['customer' => 3, 'title' => 'Care add-on — Employer Partners', 'service_type' => 'recovery', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 310, 'final_amount' => 310],
            ['customer' => 4, 'title' => 'Summer program — Co-op Board', 'service_type' => 'summer', 'status' => 'invoiced', 'sq_ft' => 28, 'quoted_amount' => 5460, 'final_amount' => 5460],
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
                    'notes' => 'Seeded demo job for Arenapeak ERP.',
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
            ['title' => 'Admissions meeting — Morgan Ellis'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Conference — Riley Santos'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'conference',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Sports Academy Admissions Should Answer Placement, Not Politics',
                'excerpt' => 'Families need classroom context during tours.',
                'cover' => 'https://images.unsplash.com/photo-1546519633-9e8836e25f98?auto=format&fit=crop&w=1200&q=80',
                'body' => "Arenapeak tours include homeroom time and a written enrollment checklist guardians can keep.",
            ],
            [
                'title' => 'Conference Notes Beat Surprise Report Cards',
                'excerpt' => 'Progress belongs on the record before grades post.',
                'cover' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our ERP logs conference goals teachers and families review on the same screen.",
            ],
            [
                'title' => 'Tuition Lines Parents Can Reconcile',
                'excerpt' => 'Transparent billing reduces front-desk friction.',
                'cover' => 'https://images.unsplash.com/photo-1576678927486-64227a78a0cb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Monthly statements show tuition, care, and supply fees without mystery charges.",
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
            ['category' => 'issues', 'title' => 'Pupil anxious after homeroom change', 'body' => "1. Review placement notes with teacher.
2. Schedule brief guardian check-in.
3. Offer buddy week.
4. Log update on enrollment."],
            ['category' => 'issues', 'title' => 'Missed extended-care pickup window', 'body' => "Call authorized pickup list; document late pickup and fee policy on pupil record."],
            ['category' => 'guides', 'title' => 'First month after sports academy enrollment', 'body' => "1. Confirm supply delivery.
2. Set conference date.
3. Review specialty schedule.
4. Verify tuition autopay."],
            ['category' => 'guides', 'title' => 'From tour to first day', 'body' => "Tour.
Apply.
Placement review.
Deposit.
Orientation.
First bell."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add pupils and guardians.
2. Open admissions cohorts.
3. Schedule tours and conferences.
4. Track supply inventory.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, cohorts, inventory, invoices.
Staff: classroom notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Supply bundle shows zero stock', 'body' => "Recount bundles. Check pending enrollment holds. Adjust stock and re-link SKUs."],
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
    }
}
