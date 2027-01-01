<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OperationsController extends Controller
{
    public const PAGES = ['laporan' => 'Laporan penjualan', 'pelanggan' => 'Pelanggan', 'stok' => 'Stok & katalog', 'ulasan' => 'Ulasan', 'langganan' => 'Newsletter', 'aktivitas' => 'Log aktivitas', 'pengaturan' => 'Pengaturan'];

    public function index(Request $request, string $page): View|StreamedResponse
    {
        abort_unless(isset(self::PAGES[$page]), 404);
        $request->validate(['q' => 'nullable|string|max:100', 'from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d']);
        $q = '%'.$request->input('q').'%';
        $data = ['page' => $page, 'title' => self::PAGES[$page]];
        if ($page === 'laporan') {
            $from = $request->input('from') ?: today()->startOfMonth()->toDateString();
            $to = $request->input('to') ?: today()->toDateString();
            if ($from > $to) {
                return redirect()->route('admin.ops', $page)->withErrors(['from' => 'Tanggal awal melebihi tanggal akhir.']);
            }
            $query = Order::where('status', 'completed')->where('payment_status', 'paid')->whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])->latest();
            if ($request->boolean('csv')) {
                return response()->streamDownload(function () use ($query) {
                    $file = fopen('php://output', 'w');
                    fwrite($file, "\xEF\xBB\xBF");
                    fputcsv($file, ['Tanggal', 'Pesanan', 'Subtotal', 'Diskon', 'Ongkir', 'Retur', 'Total bersih'], ';', '"', '');
                    foreach ($query->cursor() as $o) {
                        fputcsv($file, [$o->created_at, $o->order_number, $o->subtotal, $o->discount_amount, $o->shipping_cost, $o->return_status === 'Selesai' ? $o->return_amount : 0, $o->netTotal()], ';', '"', '');
                    }
                    fclose($file);
                }, "bumalo-$from-$to.csv", ['Content-Type' => 'text/csv']);
            }
            $data += compact('from', 'to') + ['total' => $query->sum(DB::raw('total - '.Order::REFUND_SQL)), 'discount' => $query->sum('discount_amount'), 'shipping' => $query->sum('shipping_cost'), 'rows' => $query->get()];
        } elseif ($page === 'pengaturan') {
            $data['settings'] = Store::settings();
        } else {
            $query = match ($page) {
                'pelanggan' => User::where('role', 'customer')->where(fn ($b) => $b->where('name', 'like', $q)->orWhere('email', 'like', $q))->withCount('orders')->latest(),
                'stok' => Product::where('name', 'like', $q)->orderBy('stock')->with('sizeStocks'),
                'ulasan' => Review::with(['product', 'user'])->where(fn ($b) => $b->where('comment', 'like', $q)->orWhereHas('product', fn ($p) => $p->where('name', 'like', $q)))->latest(),
                'langganan' => DB::table('newsletter_subscribers')->where('email', 'like', $q)->latest(),
                'aktivitas' => DB::table('store_events')->where('message', 'like', $q)->latest('id'),
            };
            if ($page === 'stok') {
                $data['low'] = Product::where('stock', '<=', 5)->count();
                $data['lists'] = ['brand' => Product::distinct()->orderBy('brand')->pluck('brand'), 'category' => Product::distinct()->orderBy('category')->pluck('category')];
            }
            $data['rows'] = $query->paginate(20)->withQueryString();
        }

        return view('admin.operations', $data);
    }

    public function rename(Request $request): RedirectResponse
    {
        $data = $request->validate(['field' => 'required|in:category,brand', 'old' => 'required|string|max:100', 'new' => 'required|string|max:80']);
        $n = Product::where($data['field'], $data['old'])->update([$data['field'] => $data['new']]);
        Store::log($data['old'].' → '.$data['new']." ($n produk)");

        return back()->with('status', "$n produk diperbarui.");
    }

    public function settings(Request $request): RedirectResponse
    {
        $data = $request->validate(['bank' => 'required|string|max:150', 'local' => 'required|integer|between:0,1000000', 'regular' => 'required|integer|between:0,1000000', 'hours' => 'required|integer|between:1,168']);
        if ($request->has('shipping_zones')) {
            $request->validate(['shipping_zones' => 'nullable|string|max:4000']);
            $zones = [];
            foreach (preg_split('/\R/', trim((string) $request->input('shipping_zones')), -1, PREG_SPLIT_NO_EMPTY) as $line) {
                if (! preg_match('/^([1-9]\d{0,4})\s*=\s*(\d{1,7})$/', trim($line), $matches) || (int) $matches[2] > 1000000) {
                    return back()->withInput()->withErrors(['shipping_zones' => 'Gunakan satu awalan kode pos dan tarif per baris, misalnya 28=25000.']);
                }
                $zones[$matches[1]] = (int) $matches[2];
            }
            krsort($zones, SORT_NUMERIC);
            $data['shipping_zones'] = json_encode($zones);
        }
        DB::table('store_settings')->updateOrInsert(['id' => 1], $data);
        Store::log('Pengaturan toko diperbarui.');

        return back()->with('status', 'Pengaturan disimpan.');
    }

    public function block(User $user): RedirectResponse
    {
        abort_unless($user->role === 'customer', 403);
        $user->blocked = ! $user->blocked;
        $user->save();
        Store::log(($user->blocked ? 'Nonaktifkan ' : 'Aktifkan ').$user->name);

        return back()->with('status', 'Status akun diperbarui.');
    }

    public function moderate(Review $review): RedirectResponse
    {
        Store::log('Menghapus ulasan #'.$review->id);
        $review->delete();

        return back()->with('status', 'Ulasan dihapus.');
    }

    public function resolve(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['action' => 'required|in:reject,refund,accept,deny', 'note' => 'required_if:action,reject,deny|nullable|string|max:200']);
        DB::transaction(function () use ($order, $data) {
            $o = Order::lockForUpdate()->findOrFail($order->id);
            switch ($data['action']) {
                case 'reject':
                    abort_unless($o->payment_proof && $o->payment_status === 'pending' && $o->status === 'pending', 422);
                    $oldProof = $o->payment_proof;
                    if (str_starts_with($oldProof, 'payment-proofs/')) {
                        DB::afterCommit(fn () => Storage::disk('local')->delete($oldProof));
                    }
                    $o->update(['payment_proof' => null, 'proof_note' => $data['note'], 'due_at' => now()->addHours(Store::settings()->hours)]);
                    $message = 'Bukti ditolak. '.$data['note'];
                    break;
                case 'refund':
                    abort_unless($o->status === 'cancelled' && $o->payment_status === 'paid', 422);
                    $o->update(['payment_status' => 'refunded']);
                    $message = 'Refund dikonfirmasi admin.';
                    break;
                default:
                    abort_unless($o->return_status === 'Diajukan' && $o->status === 'completed' && $o->payment_status === 'paid', 422);
                    if ($data['action'] === 'accept') {
                        Store::release($o, true);
                        $count = $o->items->sum('return_qty');
                        $full = ! $count || $count === $o->items->sum('quantity');
                        $o->update(['return_status' => 'Selesai', 'payment_status' => $full ? 'refunded' : 'paid', 'return_amount' => $full ? $o->grandTotal() : $o->return_amount]);
                        $message = 'Barang kembali dan refund dikonfirmasi admin.';
                    } else {
                        $o->update(['return_status' => 'Ditolak']);
                        $message = 'Retur ditolak. '.$data['note'];
                    }
            }
            Store::log($o->order_number.' • '.$message, $o);
        });

        return back()->with('status', 'Keputusan tersimpan.');
    }
}
