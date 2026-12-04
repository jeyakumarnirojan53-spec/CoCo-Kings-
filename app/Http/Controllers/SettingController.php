<?php
namespace App\Http\Controllers;
use App\Models\{Setting,User};
use Illuminate\Http\Request;
class SettingController extends Controller
{
    public const KEYS = ['shop_name', 'address', 'phone', 'email', 'currency', 'tax_pct', 'receipt_footer'];
    public function index() { return view('settings.index', ['users' => User::orderBy('name')->get()]); }
    public function update(Request $r)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $r->validate(['shop_name' => 'required|max:100', 'tax_pct' => 'nullable|numeric|min:0|max:100']);
        foreach (self::KEYS as $k) Setting::updateOrCreate(['key' => $k], ['value' => $r->input($k)]);
        return back()->with('ok', 'Settings saved');
    }
}
