<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const CHART_METRICS = [
        'revenue' => 'Omzet terkonfirmasi',
        'orders' => 'Pesanan non-batal',
        'customers' => 'Pelanggan baru',
    ];

    private const CHART_PERIODS = ['7', '30', '90', '365', 'custom'];

    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'metric' => ['sometimes', 'required', Rule::in(array_keys(self::CHART_METRICS))],
            'period' => ['sometimes', 'required', Rule::in(self::CHART_PERIODS)],
            'start_date' => ['required_if:period,custom', 'nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'end_date' => ['required_if:period,custom', 'nullable', 'date_format:Y-m-d', 'after_or_equal:start_date', 'before_or_equal:today'],
        ], [
            'start_date.required_if' => 'Tanggal mulai wajib diisi untuk rentang khusus.',
            'end_date.required_if' => 'Tanggal akhir wajib diisi untuk rentang khusus.',
            'end_date.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
            'start_date.before_or_equal' => 'Tanggal mulai tidak boleh melewati hari ini.',
            'end_date.before_or_equal' => 'Tanggal akhir tidak boleh melewati hari ini.',
        ]);

        $metric = $filters['metric'] ?? 'revenue';
        $period = $filters['period'] ?? '30';
        $endDate = $period === 'custom'
            ? Carbon::parse($filters['end_date'])
            : today();
        $startDate = $period === 'custom'
            ? Carbon::parse($filters['start_date'])
            : $endDate->copy()->subDays((int) $period - 1);
        $days = (int) $startDate->diffInDays($endDate) + 1;
        $interval = $days <= 31 ? 'day' : ($days <= 120 ? 'week' : 'month');

        $totalRevenue = Order::query()
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', '!=', 'refunded')
            ->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere('status', 'completed'))
            ->sum(DB::raw('total - '.Order::REFUND_SQL));

        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'activeProductCount' => Product::where('is_active', true)->count(),
            'lowStockCount' => Product::whereBetween('stock', [1, 5])->count(),
            'soldOutCount' => Product::where('stock', 0)->count(),
            'proofCount' => Order::where('status', 'pending')->where('payment_status', 'pending')->whereNotNull('payment_proof')->count(),
            'returnCount' => Order::where('return_status', 'Diajukan')->count(),
            'refundCount' => Order::where('status', 'cancelled')->where('payment_status', 'paid')->count(),
            'customerCount' => User::where('role', 'customer')->count(),
            'pendingOrderCount' => Order::where('status', 'pending')->count(),
            'totalOrderCount' => Order::count(),
            'totalRevenue' => (float) $totalRevenue,
            'unreadMessageCount' => ContactMessage::where('is_read', false)->count(),
            'activeVoucherCount' => Voucher::where('is_active', true)->count(),
            'recentProducts' => Product::orderBy('stock')->orderByDesc('id')->take(5)->get(),
            'recentOrders' => Order::with('items')->latest()->orderByDesc('id')->take(5)->get(),
            'chartMetrics' => self::CHART_METRICS,
            'chartMetric' => $metric,
            'chartMetricLabel' => self::CHART_METRICS[$metric],
            'chartPeriod' => $period,
            'chartPeriodLabel' => $period === 'custom'
                ? $startDate->format('d/m/Y').' sampai '.$endDate->format('d/m/Y')
                : $period.' hari terakhir',
            'chartStartDate' => $startDate->format('Y-m-d'),
            'chartEndDate' => $endDate->format('Y-m-d'),
            'chartIntervalLabel' => match ($interval) {
                'day' => 'harian',
                'week' => 'mingguan',
                default => 'bulanan',
            },
            'chartData' => $this->buildChartData($metric, $startDate, $endDate, $interval),
        ]);
    }

    /**
     * @return list<array{label: string, value: float}>
     */
    private function buildChartData(string $metric, Carbon $startDate, Carbon $endDate, string $interval): array
    {
        $dailyData = $this->dailyBusinessData($metric, $startDate, $endDate);
        $cursor = match ($interval) {
            'week' => $startDate->copy()->startOfWeek(),
            'month' => $startDate->copy()->startOfMonth(),
            default => $startDate->copy()->startOfDay(),
        };
        $lastDate = $endDate->copy()->startOfDay();
        $buckets = [];

        while ($cursor->lessThanOrEqualTo($lastDate)) {
            $buckets[$cursor->toDateString()] = [
                'label' => match ($interval) {
                    'week' => $cursor->format('d/m'),
                    'month' => $cursor->format('m/Y'),
                    default => $cursor->format('d/m'),
                },
                'value' => 0.0,
            ];

            match ($interval) {
                'week' => $cursor->addWeek(),
                'month' => $cursor->addMonth(),
                default => $cursor->addDay(),
            };
        }

        foreach ($dailyData as $date => $value) {
            $date = Carbon::parse($date);
            $bucketDate = match ($interval) {
                'week' => $date->startOfWeek(),
                'month' => $date->startOfMonth(),
                default => $date,
            };
            $bucketKey = $bucketDate->toDateString();

            if (isset($buckets[$bucketKey])) {
                $buckets[$bucketKey]['value'] += $value;
            }
        }

        return array_values($buckets);
    }

    /**
     * @return array<string, float>
     */
    private function dailyBusinessData(string $metric, Carbon $startDate, Carbon $endDate): array
    {
        $query = match ($metric) {
            'orders' => DB::table('orders')
                ->selectRaw('DATE(created_at) as date, COUNT(*) as value')
                ->where('status', '!=', 'cancelled'),
            'customers' => DB::table('users')
                ->selectRaw('DATE(created_at) as date, COUNT(*) as value')
                ->where('role', 'customer'),
            default => DB::table('orders')
                ->selectRaw('DATE(created_at) as date, SUM(total - '.Order::REFUND_SQL.') as value')
                ->where('status', '!=', 'cancelled')
                ->where('payment_status', '!=', 'refunded')
                ->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere('status', 'completed')),
        };

        return $query
            ->where('created_at', '>=', $startDate->copy()->startOfDay())
            ->where('created_at', '<', $endDate->copy()->addDay()->startOfDay())
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->mapWithKeys(fn (object $row): array => [$row->date => (float) $row->value])
            ->all();
    }
}
