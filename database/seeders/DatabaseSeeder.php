<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MedicineCategory;
use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Setting;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles, Permissions & Users
        $this->call(RolesAndPermissionsSeeder::class);

        // 2. Settings
        Setting::firstOrCreate(
            ['id' => 1],
            [
                'pharmacy_name'  => 'Afzaal Pharmacy',
                'phone'          => '+92-42-1234567',
                'email'          => 'info@afzaalpharmacy.com',
                'address'        => 'Shop 12, Medical Complex, Lahore, Pakistan',
                'tax'            => 0,
                'currency'       => 'PKR',
                'currency_symbol'=> '₨',
                'invoice_prefix' => 'INV',
            ]
        );

        // 3. Medicine Categories
        $categories = [
            ['name' => 'Antibiotics',     'description' => 'Medicines used to treat bacterial infections'],
            ['name' => 'Analgesics',      'description' => 'Pain relief and fever reducers'],
            ['name' => 'Vitamins',        'description' => 'Vitamins and dietary supplements'],
            ['name' => 'Antacids',        'description' => 'Medicines for acidity and stomach issues'],
            ['name' => 'Antihistamines',  'description' => 'Allergy and cold relief medicines'],
            ['name' => 'Cardiovascular',  'description' => 'Heart and blood pressure medicines'],
            ['name' => 'Antidiabetics',   'description' => 'Diabetes management medicines'],
            ['name' => 'First Aid',       'description' => 'First aid supplies and antiseptics'],
            ['name' => 'Supplements',     'description' => 'Nutritional and health supplements'],
            ['name' => 'Dermatology',     'description' => 'Skin care and topical treatments'],
        ];

        foreach ($categories as $cat) {
            MedicineCategory::firstOrCreate(['name' => $cat['name']], $cat);
        }

        // 4. Suppliers
        $suppliers = [
            ['name' => 'GSK Pakistan',    'company' => 'GlaxoSmithKline',  'phone' => '042-111-475-000', 'email' => 'orders@gsk.com.pk',    'status' => 'active'],
            ['name' => 'Getz Pharma',     'company' => 'Getz Pharma Ltd',  'phone' => '021-111-439-800', 'email' => 'info@getzpharma.com',   'status' => 'active'],
            ['name' => 'Abbott Pakistan', 'company' => 'Abbott Labs',       'phone' => '021-111-222-111', 'email' => 'orders@abbott.pk',      'status' => 'active'],
            ['name' => 'Searle Pakistan', 'company' => 'Searle Company',   'phone' => '051-111-000-120', 'email' => 'sales@searlepk.com',    'status' => 'active'],
            ['name' => 'PharmEvo',        'company' => 'PharmEvo Pvt Ltd', 'phone' => '021-111-000-340', 'email' => 'supply@pharmevo.com',   'status' => 'active'],
        ];

        foreach ($suppliers as $sup) {
            Supplier::firstOrCreate(['name' => $sup['name']], $sup);
        }

        // 5. Customers
        $customers = [
            ['name' => 'Ahmad Khan',      'phone' => '0300-1234567', 'email' => 'ahmad@gmail.com',     'credit_limit' => 5000,  'credit_balance' => 0],
            ['name' => 'Fatima Bibi',     'phone' => '0301-2345678', 'email' => 'fatima@yahoo.com',    'credit_limit' => 3000,  'credit_balance' => 500],
            ['name' => 'Dr. Raza Hussain','phone' => '0302-3456789', 'email' => 'draza@hospital.com',  'credit_limit' => 20000, 'credit_balance' => 0],
            ['name' => 'Sara Malik',      'phone' => '0303-4567890', 'email' => 'sara@outlook.com',    'credit_limit' => 2000,  'credit_balance' => 0],
            ['name' => 'Tahir Mehmood',   'phone' => '0304-5678901', 'email' => 'tahir@gmail.com',     'credit_limit' => 10000, 'credit_balance' => 1200],
        ];

        foreach ($customers as $cust) {
            Customer::firstOrCreate(['phone' => $cust['phone']], $cust);
        }

        // 6. Sample Medicines
        $antibioticsCat  = MedicineCategory::where('name', 'Antibiotics')->first();
        $analgesicsCat   = MedicineCategory::where('name', 'Analgesics')->first();
        $vitaminsCat     = MedicineCategory::where('name', 'Vitamins')->first();
        $antacidsCat     = MedicineCategory::where('name', 'Antacids')->first();
        $antihistCat     = MedicineCategory::where('name', 'Antihistamines')->first();
        $cardioCat       = MedicineCategory::where('name', 'Cardiovascular')->first();
        $diabeticCat     = MedicineCategory::where('name', 'Antidiabetics')->first();
        $firstAidCat     = MedicineCategory::where('name', 'First Aid')->first();
        $suppCat         = MedicineCategory::where('name', 'Supplements')->first();
        $dermaCat        = MedicineCategory::where('name', 'Dermatology')->first();

        $medicines = [
            // Analgesics (Pain relief)
            [
                'category_id' => $analgesicsCat?->id,
                'name' => 'Panadol 500mg (Strip of 10)',
                'manufacturer_name' => 'GSK Pakistan',
                'barcode' => 'PAK-GSK-001',
                'unit' => 'strip',
                'purchase_price' => 18.00,
                'sale_price' => 25.00,
                'quantity' => 200,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 50,
                'status' => 'active',
            ],
            [
                'category_id' => $analgesicsCat?->id,
                'name' => 'Brufen 400mg (Strip of 10)',
                'manufacturer_name' => 'Abbott Pakistan',
                'barcode' => 'PAK-ABT-001',
                'unit' => 'strip',
                'purchase_price' => 40.00,
                'sale_price' => 55.00,
                'quantity' => 150,
                'expiry_date' => Carbon::now()->addMonths(18),
                'reorder_level' => 30,
                'status' => 'active',
            ],
            [
                'category_id' => $analgesicsCat?->id,
                'name' => 'Disprin 300mg (Strip of 10)',
                'manufacturer_name' => 'Reckitt Pakistan',
                'barcode' => 'PAK-RKT-002',
                'unit' => 'strip',
                'purchase_price' => 12.00,
                'sale_price' => 18.00,
                'quantity' => 0,    // Out of stock
                'expiry_date' => Carbon::now()->addMonths(6),
                'reorder_level' => 30,
                'status' => 'active',
            ],
            [
                'category_id' => $analgesicsCat?->id,
                'name' => 'Ponstan 500mg Tablet (Strip of 10)',
                'manufacturer_name' => 'Pfizer Pakistan',
                'barcode' => 'PAK-PFZ-002',
                'unit' => 'strip',
                'purchase_price' => 35.00,
                'sale_price' => 50.00,
                'quantity' => 120,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 25,
                'status' => 'active',
            ],
            [
                'category_id' => $analgesicsCat?->id,
                'name' => 'Febrol 500mg Tablet (Strip of 10)',
                'manufacturer_name' => 'Wyeth Pakistan',
                'barcode' => 'PAK-WYT-001',
                'unit' => 'strip',
                'purchase_price' => 15.00,
                'sale_price' => 22.00,
                'quantity' => 180,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 40,
                'status' => 'active',
            ],
            [
                'category_id' => $analgesicsCat?->id,
                'name' => 'Voltral 50mg Tablet',
                'manufacturer_name' => 'Novartis Pakistan',
                'barcode' => 'PAK-NVR-001',
                'unit' => 'tablet',
                'purchase_price' => 25.00,
                'sale_price' => 35.00,
                'quantity' => 90,
                'expiry_date' => Carbon::now()->addMonths(15),
                'reorder_level' => 20,
                'status' => 'active',
            ],
            [
                'category_id' => $analgesicsCat?->id,
                'name' => 'Synflex 550mg Tablet',
                'manufacturer_name' => 'Martin Dow',
                'barcode' => 'PAK-MDW-001',
                'unit' => 'tablet',
                'purchase_price' => 30.00,
                'sale_price' => 42.00,
                'quantity' => 85,
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 15,
                'status' => 'active',
            ],

            // Antibiotics
            [
                'category_id' => $antibioticsCat?->id,
                'name' => 'Augmentin 625mg (Box of 10)',
                'manufacturer_name' => 'GSK Pakistan',
                'barcode' => 'PAK-GSK-002',
                'unit' => 'pcs',
                'purchase_price' => 350.00,
                'sale_price' => 450.00,
                'quantity' => 80,
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 20,
                'status' => 'active',
            ],
            [
                'category_id' => $antibioticsCat?->id,
                'name' => 'Amoxil 500mg Capsule',
                'manufacturer_name' => 'GSK Pakistan',
                'barcode' => 'PAK-GSK-003',
                'unit' => 'strip',
                'purchase_price' => 120.00,
                'sale_price' => 160.00,
                'quantity' => 5,   // Low stock
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 20,
                'status' => 'active',
            ],
            [
                'category_id' => $antibioticsCat?->id,
                'name' => 'Flagyl 400mg Tablet (Strip of 10)',
                'manufacturer_name' => 'Sanofi Pakistan',
                'barcode' => 'PAK-SNF-001',
                'unit' => 'strip',
                'purchase_price' => 28.00,
                'sale_price' => 40.00,
                'quantity' => 250,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 50,
                'status' => 'active',
            ],
            [
                'category_id' => $antibioticsCat?->id,
                'name' => 'Cefspan 400mg Capsule (Box of 5)',
                'manufacturer_name' => 'Barrett Hodgson',
                'barcode' => 'PAK-BHD-001',
                'unit' => 'pcs',
                'purchase_price' => 480.00,
                'sale_price' => 600.00,
                'quantity' => 40,
                'expiry_date' => Carbon::now()->addMonths(14),
                'reorder_level' => 10,
                'status' => 'active',
            ],
            [
                'category_id' => $antibioticsCat?->id,
                'name' => 'Klaricid 250mg Tablet',
                'manufacturer_name' => 'Abbott Pakistan',
                'barcode' => 'PAK-ABT-003',
                'unit' => 'strip',
                'purchase_price' => 220.00,
                'sale_price' => 290.00,
                'quantity' => 65,
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 15,
                'status' => 'active',
            ],
            [
                'category_id' => $antibioticsCat?->id,
                'name' => 'Ciprofloxacin 500mg (Old Stock)',
                'manufacturer_name' => 'Generic',
                'barcode' => 'PAK-EXP-001',
                'unit' => 'strip',
                'purchase_price' => 80.00,
                'sale_price' => 110.00,
                'quantity' => 20,
                'expiry_date' => Carbon::now()->subMonths(2),  // Expired
                'reorder_level' => 10,
                'status' => 'active',
            ],

            // Antacids & Gastro
            [
                'category_id' => $antacidsCat?->id,
                'name' => 'Risek 20mg Capsule (Strip of 14)',
                'manufacturer_name' => 'Getz Pharma',
                'barcode' => 'PAK-GTZ-002',
                'unit' => 'strip',
                'purchase_price' => 180.00,
                'sale_price' => 240.00,
                'quantity' => 110,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 25,
                'status' => 'active',
            ],
            [
                'category_id' => $antacidsCat?->id,
                'name' => 'Gaviscon Advance Liquid 150ml',
                'manufacturer_name' => 'Reckitt Pakistan',
                'barcode' => 'PAK-RKT-001',
                'unit' => 'bottle',
                'purchase_price' => 280.00,
                'sale_price' => 380.00,
                'quantity' => 60,
                'expiry_date' => Carbon::now()->addMonths(20),
                'reorder_level' => 15,
                'status' => 'active',
            ],
            [
                'category_id' => $antacidsCat?->id,
                'name' => 'Gravinate 50mg Tablet',
                'manufacturer_name' => 'Searle Pakistan',
                'barcode' => 'PAK-SRL-002',
                'unit' => 'strip',
                'purchase_price' => 20.00,
                'sale_price' => 30.00,
                'quantity' => 140,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 30,
                'status' => 'active',
            ],
            [
                'category_id' => $antacidsCat?->id,
                'name' => 'Nospa 40mg Tablet (Strip of 10)',
                'manufacturer_name' => 'Sanofi Pakistan',
                'barcode' => 'PAK-SNF-002',
                'unit' => 'strip',
                'purchase_price' => 45.00,
                'sale_price' => 65.00,
                'quantity' => 95,
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 20,
                'status' => 'active',
            ],

            // Antihistamines & Cold/Cough
            [
                'category_id' => $antihistCat?->id,
                'name' => 'Zyrtec 10mg Tablet',
                'manufacturer_name' => 'Searle Pakistan',
                'barcode' => 'PAK-SRL-001',
                'unit' => 'tablet',
                'purchase_price' => 15.00,
                'sale_price' => 22.00,
                'quantity' => 300,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 50,
                'status' => 'active',
            ],
            [
                'category_id' => $antihistCat?->id,
                'name' => 'Rigix 10mg Tablet (Strip of 10)',
                'manufacturer_name' => 'AGP Limited',
                'barcode' => 'PAK-AGP-001',
                'unit' => 'strip',
                'purchase_price' => 50.00,
                'sale_price' => 75.00,
                'quantity' => 160,
                'expiry_date' => Carbon::now()->addMonths(22),
                'reorder_level' => 30,
                'status' => 'active',
            ],
            [
                'category_id' => $antihistCat?->id,
                'name' => 'Softin 10mg Tablet (Strip of 10)',
                'manufacturer_name' => 'CCL Pharmaceuticals',
                'barcode' => 'PAK-CCL-001',
                'unit' => 'strip',
                'purchase_price' => 60.00,
                'sale_price' => 85.00,
                'quantity' => 130,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 25,
                'status' => 'active',
            ],
            [
                'category_id' => $antihistCat?->id,
                'name' => 'Arinac Forte Tablet (Strip of 10)',
                'manufacturer_name' => 'Abbott Pakistan',
                'barcode' => 'PAK-ABT-005',
                'unit' => 'strip',
                'purchase_price' => 55.00,
                'sale_price' => 78.00,
                'quantity' => 175,
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 35,
                'status' => 'active',
            ],
            [
                'category_id' => $antihistCat?->id,
                'name' => 'Hydryllin Syrup 120ml',
                'manufacturer_name' => 'Searle Pakistan',
                'barcode' => 'PAK-SRL-003',
                'unit' => 'bottle',
                'purchase_price' => 90.00,
                'sale_price' => 125.00,
                'quantity' => 70,
                'expiry_date' => Carbon::now()->addMonths(18),
                'reorder_level' => 15,
                'status' => 'active',
            ],

            // Vitamins & Supplements
            [
                'category_id' => $vitaminsCat?->id,
                'name' => 'Centrum Adult Multivitamin',
                'manufacturer_name' => 'Pfizer',
                'barcode' => 'PAK-PFZ-001',
                'unit' => 'bottle',
                'purchase_price' => 800.00,
                'sale_price' => 1100.00,
                'quantity' => 35,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 10,
                'status' => 'active',
            ],
            [
                'category_id' => $vitaminsCat?->id,
                'name' => 'Surbex Z Tablet (Bottle of 30)',
                'manufacturer_name' => 'Abbott Pakistan',
                'barcode' => 'PAK-ABT-004',
                'unit' => 'bottle',
                'purchase_price' => 260.00,
                'sale_price' => 350.00,
                'quantity' => 95,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 20,
                'status' => 'active',
            ],
            [
                'category_id' => $vitaminsCat?->id,
                'name' => 'Evion 400mg Capsule (Strip of 10)',
                'manufacturer_name' => 'Merck Pakistan',
                'barcode' => 'PAK-MRK-001',
                'unit' => 'strip',
                'purchase_price' => 70.00,
                'sale_price' => 98.00,
                'quantity' => 140,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 30,
                'status' => 'active',
            ],
            [
                'category_id' => $vitaminsCat?->id,
                'name' => 'CAC 1000 Plus Effervescent (Pack of 10)',
                'manufacturer_name' => 'GSK Pakistan',
                'barcode' => 'PAK-GSK-004',
                'unit' => 'pcs',
                'purchase_price' => 190.00,
                'sale_price' => 250.00,
                'quantity' => 80,
                'expiry_date' => Carbon::now()->addMonths(16),
                'reorder_level' => 15,
                'status' => 'active',
            ],
            [
                'category_id' => $suppCat?->id,
                'name' => 'Ensure Original Vanilla 400g',
                'manufacturer_name' => 'Abbott Pakistan',
                'barcode' => 'PAK-ABT-002',
                'unit' => 'pcs',
                'purchase_price' => 1200.00,
                'sale_price' => 1600.00,
                'quantity' => 25,
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 5,
                'status' => 'active',
            ],

            // Cardiovascular
            [
                'category_id' => $cardioCat?->id,
                'name' => 'Tenormin 50mg Tablet (Strip of 14)',
                'manufacturer_name' => 'AstraZeneca',
                'barcode' => 'PAK-AZN-001',
                'unit' => 'strip',
                'purchase_price' => 110.00,
                'sale_price' => 150.00,
                'quantity' => 60,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 15,
                'status' => 'active',
            ],
            [
                'category_id' => $cardioCat?->id,
                'name' => 'Loprin 75mg Tablet (Strip of 10)',
                'manufacturer_name' => 'Highnoon Laboratories',
                'barcode' => 'PAK-HNL-001',
                'unit' => 'strip',
                'purchase_price' => 22.00,
                'sale_price' => 32.00,
                'quantity' => 210,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 40,
                'status' => 'active',
            ],
            [
                'category_id' => $cardioCat?->id,
                'name' => 'Softvas 5mg Tablet',
                'manufacturer_name' => 'Getz Pharma',
                'barcode' => 'PAK-GTZ-003',
                'unit' => 'strip',
                'purchase_price' => 95.00,
                'sale_price' => 130.00,
                'quantity' => 75,
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 15,
                'status' => 'active',
            ],

            // Antidiabetics
            [
                'category_id' => $diabeticCat?->id,
                'name' => 'Glucophage 500mg Tablet',
                'manufacturer_name' => 'Merck Pakistan',
                'barcode' => 'PAK-MRK-003',
                'unit' => 'strip',
                'purchase_price' => 45.00,
                'sale_price' => 65.00,
                'quantity' => 190,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 30,
                'status' => 'active',
            ],
            [
                'category_id' => $diabeticCat?->id,
                'name' => 'Getryl 2mg Tablet (Strip of 10)',
                'manufacturer_name' => 'Getz Pharma',
                'barcode' => 'PAK-GTZ-004',
                'unit' => 'strip',
                'purchase_price' => 110.00,
                'sale_price' => 155.00,
                'quantity' => 85,
                'expiry_date' => Carbon::now()->addYears(1),
                'reorder_level' => 20,
                'status' => 'active',
            ],

            // First Aid & Dermatology
            [
                'category_id' => $firstAidCat?->id,
                'name' => 'Betadine Solution 100ml',
                'manufacturer_name' => 'Getz Pharma',
                'barcode' => 'PAK-GTZ-001',
                'unit' => 'bottle',
                'purchase_price' => 150.00,
                'sale_price' => 210.00,
                'quantity' => 40,
                'expiry_date' => Carbon::now()->addYears(3),
                'reorder_level' => 10,
                'status' => 'active',
            ],
            [
                'category_id' => $dermaCat?->id,
                'name' => 'Dermovate Ointment 20g',
                'manufacturer_name' => 'GSK Pakistan',
                'barcode' => 'PAK-GSK-006',
                'unit' => 'tube',
                'purchase_price' => 85.00,
                'sale_price' => 120.00,
                'quantity' => 50,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 10,
                'status' => 'active',
            ],
            [
                'category_id' => $dermaCat?->id,
                'name' => 'Polyfax Skin Ointment 20g',
                'manufacturer_name' => 'GSK Pakistan',
                'barcode' => 'PAK-GSK-007',
                'unit' => 'tube',
                'purchase_price' => 65.00,
                'sale_price' => 95.00,
                'quantity' => 65,
                'expiry_date' => Carbon::now()->addYears(2),
                'reorder_level' => 15,
                'status' => 'active',
            ],
        ];

        foreach ($medicines as $med) {
            if ($med['category_id']) {
                Medicine::firstOrCreate(['barcode' => $med['barcode']], $med);
            }
        }

        // 7. Sample Employees
        $employees = [
            [
                'name' => 'Ali Raza',
                'designation' => 'Salesman',
                'phone' => '0300-9876543',
                'cnic' => '35202-1234567-1',
                'salary' => 50000.00,
                'joining_date' => Carbon::now()->subMonths(6),
                'status' => 'active',
            ],
            [
                'name' => 'Zubair Ahmed',
                'designation' => 'Helper',
                'phone' => '0301-8765432',
                'cnic' => '35202-7654321-3',
                'salary' => 30000.00,
                'joining_date' => Carbon::now()->subMonths(3),
                'status' => 'active',
            ],
            [
                'name' => 'Dr. Ahmed Pharmacist',
                'designation' => 'Pharmacist',
                'phone' => '0301-2345678',
                'cnic' => '35202-5554443-9',
                'salary' => 85000.00,
                'joining_date' => Carbon::now()->subYears(1),
                'status' => 'active',
            ],
        ];

        foreach ($employees as $emp) {
            \App\Models\Employee::firstOrCreate(['cnic' => $emp['cnic']], $emp);
        }

        $this->command->info('✅ Sample data seeded: Categories, Suppliers, Customers, Medicines, Employees.');
        $this->command->info('');
        $this->command->info('🔐 Demo Login Credentials:');
        $this->command->info('   Super Admin  → admin@pharmacy.com     / Afzaal@786');
        $this->command->info('   Pharmacist   → pharmacist@pharmacy.com / Afzaal@786');
        $this->command->info('   Salesman     → salesman@pharmacy.com   / Afzaal@786');
        $this->command->info('   Store Manager→ manager@pharmacy.com    / Afzaal@786');
    }
}
