<?php

namespace App\Http\Controllers;

use App\Models\Hosting;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HostingController extends Controller
{
    public function index()
    {
        $hostings = Hosting::with('customer')->get();

        foreach ($hostings as $h) {

            // ✅ Correct renew date
            $expiry = Carbon::parse($h->buy_date)
                        ->addYears((int)$h->year_of_buy);

            // ✅ Days left (integer, no decimal bug)
            $h->days_left = (int) now()->startOfDay()->diffInDays($expiry->startOfDay(), false);

            // ✅ Status
            if ($h->days_left < 0) {
                $h->status = 'Expired';
            } elseif ($h->days_left <= 7) {
                $h->status = 'Expiring Soon';
            } else {
                $h->status = 'Active';
            }

            // ✅ Optional (for blade use)
            $h->calculated_renew = $expiry;
        }

        return view('pages.domain.hosting', compact('hostings'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('pages.domain.hosting_form', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hosting_name' => 'required',
            'provider' => 'required',
            'buy_date' => 'required|date',
            'year_of_buy' => 'required|integer',
        ]);

        $years = (int) $request->year_of_buy;

        $renew_date = Carbon::parse($request->buy_date)
                        ->addYears($years);

        Hosting::create([
            'customer_id' => $request->customer_id,
            'hosting_name' => $request->hosting_name,
            'provider' => $request->provider,
            'buy_date' => $request->buy_date,
            'year_of_buy' => $years,
            'renew_date' => $renew_date,
        ]);

        return redirect()->route('hostings.index')
            ->with('success', 'Hosting Added Successfully');
    }

    /*public function edit($id)
    {
        $hosting = Hosting::findOrFail($id);
        $customers = Customer::all();

        return view('pages.hosting_form', compact('hosting', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $hosting = Hosting::findOrFail($id);

        $request->validate([
            'hosting_name' => 'required',
            'domain' => 'required',
            'buy_date' => 'required|date',
            'year_of_buy' => 'required|integer',
        ]);

        $years = (int) $request->year_of_buy;

        $renew_date = Carbon::parse($request->buy_date)
                        ->addYears($years);

        $hosting->update([
            'customer_id' => $request->customer_id,
            'hosting_name' => $request->hosting_name,
            'provider' => $request->domain,
            'buy_date' => $request->buy_date,
            'year_of_buy' => $years,
            'renew_date' => $renew_date,
        ]);

        return redirect()->route('hostings.index')
            ->with('success', 'Hosting Updated Successfully');
    }
*/
// SHOW EDIT FORM
public function edit($id)
{
    $hosting = Hosting::findOrFail($id);
    $customers = Customer::all();

    return view('pages.domain.edit_hosting', compact('hosting', 'customers'));
}

// UPDATE DOMAIN
public function update(Request $request, $id)
{
    $request->validate([
        'customer_id' => 'required',
        'hosting' => 'required',
        'provider' => 'required',
        'buy_date' => 'required|date',
        'year_of_buy' => 'required|integer|min:1|max:10'
    ]);

    $years = (int) $request->year_of_buy;

    $renew_date = \Carbon\Carbon::parse($request->buy_date)
                    ->addYears($years);

    $hosting = Hosting::findOrFail($id);

    $hosting->update([
        'customer_id' => $request->customer_id,
        'hosting' => $request->hosting,
        'provider' => $request->provider,
        'buy_date' => $request->buy_date,
        'year_of_buy' => $years,
        'renew_date' => $renew_date,
    ]);

    return redirect()->route('hostings.index')->with('success', 'Hosting Updated');
}
    public function destroy($id)
    {
        $hosting = Hosting::findOrFail($id);
        $hosting->delete();

        return redirect()->route('hostings.index')
            ->with('success', 'Hosting Deleted Successfully');
    }
}