<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;
class CustomerController extends Controller
{
    private array $rules = ['name' => 'required|max:150', 'phone' => 'nullable|max:30', 'nic' => 'nullable|max:30', 'address' => 'nullable|max:255', 'status' => 'required|in:active,inactive'];
    public function index(Request $r)
    {
        $q = Customer::withSum('sales', 'total')->latest('id');
        if ($s = $r->q) $q->where(fn($x) => $x->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")->orWhere('nic', 'like', "%$s%"));
        if ($r->status) $q->where('status', $r->status);
        return view('customers.index', ['customers' => $q->paginate(10)->withQueryString()]);
    }
    // public function store(Request $r) { Customer::create($r->validate($this->rules)); return back()->with('ok', 'Customer added'); }
    public function store(Request $r)
{
    $validated = $r->validate($this->rules);

    $customer = Customer::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Customer added successfully',
        'customer' => [
            'id' => $customer->id,
            'name' => $customer->name,
            'phone' => $customer->phone,
            'status' => $customer->status
        ]
    ]);
}
    public function update(Request $r, Customer $customer) { $customer->update($r->validate($this->rules)); return back()->with('ok', 'Customer updated'); }
    public function destroy(Customer $customer) { $customer->delete(); return back()->with('ok', 'Customer deleted'); }
}
