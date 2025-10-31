<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Drug;
use App\Models\Supplier;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

// If your model is App\Models\Medicine, use this line instead:
// use App\Models\Medicine as Item;
use App\Models\Drug as Item;

class AdminController extends Controller
{
    // GET admin/login
    public function showLoginForm()
    {
        return view('layouts.admin-login');
    }

    // POST admin/login
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = strtolower(trim($request->input('username')));
        $password = trim($request->input('password'));

        if ($username === 'admin' && $password === 'admin123') {
            session(['is_admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid admin credentials. Use admin / admin123 for demo.');
    }

    /** Simple guard for all admin pages */
    private function guard()
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please log in first.');
        }
        return null;
    }

    // GET admin/dashboard (now computes data and passes to Blade)
    public function dashboard()
    {
        if ($r = $this->guard()) return $r;

        $now  = Carbon::now();
        $soon = $now->copy()->addMonth();

        // Cards
        $cards = [
            'total_medicines' => Item::count(),
            // total stock value = sum(selling_price * stock_quantity)
            'stock_value'     => (float) (Item::select(DB::raw('SUM(selling_price * stock_quantity) v'))->value('v') ?? 0),
            'expiring_soon'   => Item::whereBetween('expiry_date', [$now, $soon])->count(),
            'out_of_stock'    => Item::where('stock_quantity', '<', 10)->count(),
        ];

        // Stock overview (top 4 by quantity)
        $stock = Item::select('drug_name', DB::raw('SUM(stock_quantity) AS qty'))
            ->groupBy('drug_name')->orderByDesc('qty')->limit(4)->get();
        $stockLabels = $stock->pluck('drug_name');
        $stockData   = $stock->pluck('qty')->map(fn($n) => (int)$n);

        // Category distribution (top categories)
        $cats = Item::select('category', DB::raw('SUM(stock_quantity) AS qty'))
            ->groupBy('category')->orderByDesc('qty')->limit(6)->get();
        $catLabels = $cats->pluck('category');
        $catData   = $cats->pluck('qty')->map(fn($n) => (int)$n);

        // Simple demo lines (swap with real tables later if you have them)
        $salesLabels     = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $salesData       = [1200, 1500, 900, 1700, 2000, 1800, 2200];
        $purchaseLabels  = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        $purchaseData    = [5000, 7000, 6000, 8000];

        // Top products (demo rows – replace later with your sales_items if you have it)
        $topProducts = [
            ['drug' => 'Paracetamol', 'category' => 'Pain Relief',       'sold' => 500],
            ['drug' => 'Vitamin C',   'category' => 'Supplement',        'sold' => 300],
            ['drug' => 'Ibuprofen',   'category' => 'Anti-inflammatory', 'sold' => 250],
        ];

        // Notifications
        $notifications = [
            'low_stock'          => Item::where('stock_quantity', '>', 0)->where('stock_quantity', '<', 10)->count(),
            'out_of_stock'       => Item::where('stock_quantity', '<=', 0)->count(),
            'pending_deliveries' => 1,
            'backup_ok'          => true,
        ];

        return view('layouts.admin-dashboard', compact(
            'cards',
            'stockLabels',
            'stockData',
            'catLabels',
            'catData',
            'salesLabels',
            'salesData',
            'purchaseLabels',
            'purchaseData',
            'topProducts',
            'notifications'
        ));
    }

    // GET admin/logout
    public function logout()
    {
        session()->forget('is_admin_logged_in');
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    // GET admin/users
    public function users()
    {
        if ($r = $this->guard()) return $r;
        $users = User::all();
        return view('layouts.admin-users', ['users' => $users]);
    }

    // POST admin/users/store
    public function storeUser(Request $request)
    {
        if ($r = $this->guard()) return $r;

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|string',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => $request->role,
        ]);



        return redirect()->route('admin.users')->with('success', 'User added successfully!');
    }

    public function editUserView($id)
    {
        $user = User::find($id);
        return view('layouts.admin-edituser', compact('user'));
    }

    public function editUserStore(Request $request)
    {

        $user = User::find($request->userId);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->save();

        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }
    // GET admin/inventory
    public function inventory()
    {
        if ($r = $this->guard()) return $r;
        $drugs = Drug::all();
        return view('layouts.admin-inventory', ['drugs' => $drugs]);
    }
    //post admin/inventoty
    public function storeInventory(Request $request)

    {
        if ($r = $this->guard()) return $r;

        $request->validate([
            'drug_name'          => ['required', 'string', 'max:255'],
            'category'           => ['required', 'string', 'max:255'],
            'supplier'           => ['required', 'string', 'max:255'],
            'manufacturing_date' => ['required', 'date'],
            'expiry_date'        => ['required', 'date', 'after:manufacturing_date'],
            'cost_price'         => ['required', 'numeric', 'min:0'],
            'selling_price'      => ['required', 'numeric', 'gte:cost_price'],
            'stock_quantity'     => ['required', 'integer', 'min:0'],
        ]);
        Drug::insert([
            'drug_name'          => $request->drug_name,
            'category'           => $request->category,
            'supplier'           => $request->supplier,
            'manufacturing_date' => $request->manufactoring_date,
            'expiry_date'        => $request->expiry_date,
            'cost_price'         => $request->cost_price,
            'selling_price'      => $request->selling_price,
            'stock_quantity'     => $request->stock_quantity,

        ]);


        return redirect('/admin/inventory')->with('success', 'drug created successfully');
    }
    // GET admin/sales
    public function sales()
    {
        if ($r = $this->guard()) return $r;
        return view('layouts.admin-sales');
    }

    // GET admin/suppliers  -> show suppliers page
    public function suppliers()
    {
        if ($r = $this->guard()) return $r;

        $suppliers = Supplier::latest()->get();
        return view('layouts.admin-suppliers', compact('suppliers'));
    }

    // POST admin/suppliers  -> create/store supplier
    public function storeSupplier(Request $request)
    {
        if ($r = $this->guard()) return $r;

        $data = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'contact'       => 'required|string|max:50',
            'email'         => 'required|email|unique:suppliers,email',
        ]);

        Supplier::create([
            'name'  => $data['supplier_name'],  // adjust to your actual columns
            'phone' => $data['contact'],
            'email' => $data['email'],
        ]);

        return redirect()->route('admin.suppliers')->with('success', 'Supplier added successfully!');
    }

    // GET admin/settings (loads current values)
    public function settings()
    {
        if ($r = $this->guard()) return $r;

        $settings = [
            'admin_name'  => Setting::get('admin_name', 'Admin User'),
            'admin_email' => Setting::get('admin_email', 'admin@pharmacy.com'),
        ];

        return view('layouts.admin-settings', compact('settings'));
    }

    // POST admin/settings (saves values)
    public function updateSettings(Request $request)
    {
        if ($r = $this->guard()) return $r;

        $data = $request->validate([
            'admin_name'  => 'required|string|max:255',
            'admin_email' => 'required|email',
            'password'    => 'nullable|string|min:8',
        ]);

        Setting::set('admin_name',  $data['admin_name']);
        Setting::set('admin_email', $data['admin_email']);

        if (!empty($data['password'])) {
            // Use either Hash::make(...) or bcrypt(...)
            Setting::set('admin_password_hash', Hash::make($data['password']));
            // Setting::set('admin_password_hash', bcrypt($data['password']));
        }

        return back()->with('success', 'Settings saved!');
    }

    // GET admin/users/{id}  -> delete a user
    public function destroyUser($id)
    {
        if ($r = $this->guard()) return $r;

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }
    public function destroyInventory($id)
    {
        if ($r = $this->guard()) return $r;

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.inventory')->with('success', 'User deleted successfully!');
    }

    // GET admin/reports
    public function reports()
    {
        if ($r = $this->guard()) return $r;

        $drugs = Drug::all();
        return view('layouts.admin-reports', compact('drugs'));
    }
}
