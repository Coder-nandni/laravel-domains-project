<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;   // ✅ correct Auth
use Illuminate\Support\Facades\Hash;   // ✅ Hash import
use Illuminate\Support\Facades\DB;
use App\Models\Admin;                  // ✅ Model import
use App\Models\Customer;
use App\Models\Domain;
use App\Models\Hosting;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

use Illuminate\Http\Request;

class AuthController extends Controller
{

        //REGISTER//

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
        ]);

         $admin = Admin::create([
            'username'=> $request->username,
            'email' => $request->email,
            'password'=> Hash::make($request->password)
       ]);
        return redirect()->route('login');
    }

         //LOGIN//

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect('/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

   
    // DASHBOARD //

    public function index()
{
    $totalCustomers = Customer::count();
    $totalDomains = Domain::count();
    $totalHostings = Hosting::count();

    // Expiring soon (example logic)
    $expiringDomains = Domain::whereDate('renew_date', '<=', now()->addDays(10))->count();
    $expiringHostings = Hosting::whereDate('renew_date', '<=', now()->addDays(10))->count();

    // 📊 Monthly Domains (last 6 months)
    $domainData = Domain::select(
        DB::raw("MONTH(buy_date) as month"),
        DB::raw("COUNT(*) as total")
    )
    ->groupBy('month')
    ->pluck('total', 'month');

    return view('pages.auth.dashboard', compact(
        'totalCustomers',
        'totalDomains',
        'totalHostings',
        'expiringDomains',
        'expiringHostings',
        'domainData'
    ));
}
         // SHOW CUSTOMERS//

public function customers() {
    $customers = Customer::all();
    return view('pages.domain.customers', compact('customers'));
}

         //CREATE CUSTOMERS//

   public function createCustomer()
{
    return view('pages.domain.customers_form');
}

         //STORE CUSTOMERS//

public function storeCustomer(Request $request)
{
    $request->validate([
        'company_name' => 'required',
        'contact_person' => 'required',
        'mobile' => 'required',
        'state' => 'required',
        'city' => 'required',
        'pincode' => 'required',
    ]);

    Customer::create([
        'company_name' => $request->company_name,
        'contact_person' => $request->contact_person,
        'mobile' => $request->mobile,
        'state' => $request->state,
        'city' => $request->city,
        'pincode' => $request->pincode,
        'gst' => $request->gst,
    ]);

    return redirect()->route('customers.index')
        ->with('success', 'Customer Added Successfully');
}

         //EDIT CUSTOMERS//

    public function editCustomer($id)
{
    $customer = Customer::findOrFail($id);
    return view('pages.domain.edit_customer', compact('customer'));
}

         //UPDATE CUSTOMERS//

   public function updateCustomer(Request $request, $id)
{
    $request->validate([
        'company_name' => 'required',
        'contact_person' => 'required',
        'mobile' => 'required',
        'state' => 'required',
        'city' => 'required',
        'pincode' => 'required',
    ]);

    $customer = Customer::findOrFail($id);

    $customer->update([
        'company_name' => $request->company_name,
        'contact_person' => $request->contact_person,
        'mobile' => $request->mobile,
        'state' => $request->state,
        'city' => $request->city,
        'pincode' => $request->pincode,
        'gst' => $request->gst,
    ]);

    return redirect()->route('customers.index')
        ->with('success', 'Customer updated successfully');
}

         //DELETE CUSTOMERS//

public function deleteCustomer($id)
{
    Customer::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Customer deleted successfully');
}

         //LOGOUT//

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // ✅ SHOW DOMAIN LIST
public function domains()
{
    $domains = Domain::with('customer')->latest()->get();
    foreach($domains as $d)
     {
        $buy = Carbon::parse($d->buy_date);
        $renewal = $buy->copy()->addYears((int)$d->year_of_buy);
        
        $d->days_left = (int) now()->diffInDays($renewal, false);
    }
    
    return view('pages.domain.domain', compact('domains'));
}


// ✅ SHOW CREATE FORM
public function createDomain()
{
    $customers = Customer::all();
    return view('pages.domain.domain_form', compact('customers'));
}


// ✅ STORE DOMAIN
public function storeDomain(Request $request)
{
    $request->validate([
        'customer_id' => 'required',
        'domain' => 'required',
        'buy_date' => 'required|date',
        'year_of_buy' => 'required|integer|min:1|max:10'
    ]);

    $years = (int) $request->year_of_buy;

    $renew_date = Carbon::parse($request->buy_date)
                    ->addYears($years);

    Domain::create([
    'customer_id' => $request->customer_id,
    'domain_name' => $request->input('domain'), // 🔥 safe
    'buy_date' => $request->buy_date,
    'year_of_buy' => (int) $request->year_of_buy,
    'renew_date' => $renew_date,
]);
    return redirect()->route('domains.index')->with('success', 'Domain Added');
}


// SHOW EDIT FORM
public function edit($id)
{
    $domain = Domain::findOrFail($id);
    $customers = Customer::all();

    return view('pages.domain.edit_domain', compact('domain', 'customers'));
}

// UPDATE DOMAIN
public function update(Request $request, $id)
{
    $request->validate([
        'customer_id' => 'required',
        'domain' => 'required',
        'buy_date' => 'required|date',
        'year_of_buy' => 'required|integer|min:1|max:10'
    ]);

    $years = (int) $request->year_of_buy;

    $renew_date = \Carbon\Carbon::parse($request->buy_date)
                    ->addYears($years);

    $domain = Domain::findOrFail($id);

    $domain->update([
        'customer_id' => $request->customer_id,
        'domain' => $request->domain,
        'buy_date' => $request->buy_date,
        'year_of_buy' => $years,
        'renew_date' => $renew_date,
    ]);

    return redirect()->route('domains.index')->with('success', 'Domain Updated');
}

// ✅ DELETE DOMAIN
public function deleteDomain($id)
{
    Domain::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Deleted Successfully');
}
public function adminList()
{
    $admins = Admin::all();
    return view('pages.admins.index', compact('admins'));
}

public function editAdmin($id)
{
    $admin = Admin::findOrFail($id);
    $roles = Role::all();

    return view('pages.admins.edit', compact('admin', 'roles'));
}

public function updateAdmin(Request $request, $id)
{
    $admin = Admin::findOrFail($id);

    $admin->syncRoles([$request->role]); // 🔥 assign role

    return redirect()->route('admins.index')->with('success', 'Role updated');
}

// 🔹 USER LIST
public function userList()
{
    $admins = Admin::with('roles')->get();
    return view('pages.admins.index', compact('admins'));
}

// 🔹 SHOW FORM
public function createUser()
{
    $roles = Role::where('guard_name','admin')->get();
    return view('pages.admins.create', compact('roles'));
}

// 🔹 STORE USER + ROLE
public function storeUser(Request $request)
{
    $request->validate([
        'username' => 'required',
        'email' => 'required|email|unique:admins,email',
        'password' => 'required|min:6',
        'role' => 'required'
    ]);

    $admin = Admin::create([
        'username' => $request->username,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    // role assign
    $admin->assignRole($request->role);

    return redirect()->route('users.index')->with('success','User created with role');
}

}
