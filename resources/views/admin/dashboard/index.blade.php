@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Site overview and analytics')

@section('content')


{{-- ─── Analytics Intelligence Header ───────────────────────────────────────── --}}
<div class="relative mb-12 p-10 bg-[#0a0a16] rounded-[3rem] overflow-hidden group shadow-2xl shadow-indigo-900/20"
     x-data="{ range: '30' }">
    <!-- Background Accents -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-600/10 blur-[100px] rounded-full -mr-48 -mt-48 transition-all group-hover:bg-indigo-600/20 duration-1000"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-600/5 blur-[80px] rounded-full -ml-32 -mb-32"></div>

    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
        <div class="text-center md:text-left">
            <span class="inline-block px-3 py-1 bg-blue-500/10 border border-blue-500/20 rounded-full text-[10px] font-black text-blue-400 uppercase tracking-[0.3em] mb-4">Elite Control Center</span>
            <h1 class="text-4xl lg:text-5xl font-black text-white tracking-tighter leading-none mb-3">Analytics Intelligence</h1>
            <p class="text-slate-400 text-sm font-medium tracking-tight">Harnessing real-time data to drive your marketplace growth.</p>
        </div>

        <div class="flex items-center gap-4 bg-white/5 backdrop-blur-xl p-2 rounded-2xl border border-white/10 shadow-2xl"
             x-data="{ 
                init() {
                    flatpickr($refs.datePicker, {
                        mode: 'range',
                        dateFormat: 'Y-m-d',
                        defaultDate: [new Date().setDate(new Date().getDate() - 30), new Date()],
                        theme: 'dark'
                    });
                }
             }">
            <div class="relative">
                <input x-ref="datePicker" type="text" readonly 
                       class="bg-transparent text-white text-xs font-black px-10 py-3 focus:outline-none uppercase tracking-wider cursor-pointer w-64">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"/></svg>
            </div>
            <button class="bg-blue-600 hover:bg-blue-500 text-white p-3 rounded-xl shadow-lg shadow-blue-600/20 transition-all hover:scale-105 active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </button>
        </div>
    </div>
</div>

{{-- ─── Stats Cards (Mesh Gradient Style) ─────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 mb-12">
    @foreach([
        ['label' => 'Gross Revenue', 'value' => '₹' . number_format($totalRevenue, 0), 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 9v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'grad' => 'from-indigo-600 to-blue-700', 'trend' => '+12.5%'],
        ['label' => 'Total Transactions', 'value' => number_format($totalOrders), 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'grad' => 'from-blue-500 to-cyan-600', 'trend' => '+8.2%'],
        ['label' => 'Inventory Count', 'value' => number_format($totalProducts), 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'grad' => 'from-violet-600 to-purple-700', 'trend' => '+3 new'],
        ['label' => 'Customer Base', 'value' => number_format($totalUsers), 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'grad' => 'from-emerald-500 to-teal-600', 'trend' => '+24 today'],
    ] as $card)
    <div class="relative group h-48 rounded-[2.5rem] overflow-hidden bg-white border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
        <!-- Inner Gradient Mesh -->
        <div class="absolute inset-0 bg-gradient-to-br {{ $card['grad'] }} opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
        <div class="absolute top-0 right-0 w-32 h-32 bg-gray-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-white/20 duration-700"></div>

        <div class="relative h-full p-8 flex flex-col justify-between z-10">
            <div class="flex items-start justify-between">
                <div class="p-3 bg-gray-50 rounded-xl group-hover:bg-white/20 transition-colors">
                    <svg class="w-6 h-6 text-gray-800 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $card['icon'] }}"/></svg>
                </div>
                <span class="text-[10px] font-black px-2 py-1 bg-emerald-50 text-emerald-600 rounded-lg group-hover:bg-white/20 group-hover:text-white transition-colors uppercase tracking-widest">{{ $card['trend'] }}</span>
            </div>
            
            <div>
                <p class="text-[10px] font-black text-gray-400 group-hover:text-white/70 uppercase tracking-[0.2em] mb-1">{{ $card['label'] }}</p>
                <h3 class="text-3xl font-black text-gray-900 group-hover:text-white tracking-tighter">{{ $card['value'] }}</h3>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-12 mb-12">
    {{-- Revenue Stream Visualization --}}
    <div class="lg:col-span-2 bg-white rounded-[3rem] p-10 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Revenue Stream</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Live financial performance</p>
                </div>
            </div>
            <div class="flex gap-2">
                @foreach(['1D', '1W', '1M', '1Y'] as $period)
                <button class="px-4 py-2 text-[10px] font-black rounded-xl transition-all {{ $period === '1M' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:bg-gray-50' }}">{{ $period }}</button>
                @endforeach
            </div>
        </div>
        <div id="revenueApexChart" class="min-h-[350px]"></div>
    </div>

    {{-- Order Status Analysis --}}
    <div class="bg-white rounded-[3rem] p-10 border border-gray-100 shadow-sm flex flex-col">
        <h2 class="text-2xl font-black text-gray-900 tracking-tight mb-2">Fulfillment</h2>
        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-10">Logistics Distribution</p>
        
        <div class="flex-1 flex flex-col justify-center relative">
            <div id="statusApexChart"></div>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-3">
            @foreach($orderStats as $status => $count)
            <div class="p-4 bg-gray-50 rounded-2xl border border-transparent hover:border-gray-200 transition-all group">
                <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1 block">{{ $status }}</span>
                <span class="text-xl font-black text-gray-900 group-hover:text-blue-600 transition-colors">{{ $count }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-12">
    {{-- Recent Logistics Queue --}}
    <div class="bg-white rounded-[3rem] border border-gray-100 shadow-sm overflow-hidden flex flex-col">
        <div class="p-10 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Recent Logistics</h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Real-time order flow</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="px-6 py-2.5 bg-white border border-gray-200 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-900 hover:text-white transition-all shadow-sm">View All</a>
        </div>
        <div class="flex-1 overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest text-left border-b border-gray-50">
                        <th class="px-10 py-5">Order ID</th>
                        <th class="px-10 py-5">Client</th>
                        <th class="px-10 py-5">Status</th>
                        <th class="px-10 py-5 text-right">Value</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($recentOrders as $order)
                    <tr class="group hover:bg-blue-50/30 transition-colors">
                        <td class="px-10 py-6">
                            <span class="text-sm font-black text-gray-900">#{{ $order->order_number }}</span>
                        </td>
                        <td class="px-10 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-black text-xs">{{ substr($order->user->name, 0, 1) }}</div>
                                <span class="text-sm font-bold text-gray-700 tracking-tight">{{ $order->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-10 py-6">
                            <span class="px-3 py-1 text-[9px] font-black uppercase tracking-[0.2em] rounded-lg
                                {{ match($order->status) {
                                    'pending' => 'bg-amber-100 text-amber-700',
                                    'processing' => 'bg-blue-100 text-blue-700',
                                    'shipped' => 'bg-violet-100 text-violet-700',
                                    'delivered' => 'bg-emerald-100 text-emerald-700 border border-emerald-200',
                                    'cancelled' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-gray-100 text-gray-700',
                                } }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-10 py-6 text-right font-black text-gray-900 text-sm">₹{{ number_format($order->total, 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Elite SKU Performance --}}
    <div class="bg-white rounded-[3rem] border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-10 border-b border-gray-50 bg-gray-50/30">
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Elite SKUs</h2>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">High-performance products</p>
        </div>
        <div class="p-10 space-y-8">
            @foreach($topProducts as $i => $product)
            <div class="flex items-center gap-6 group cursor-pointer">
                <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-2xl font-black text-gray-200 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 shadow-inner">
                    0{{ $i + 1 }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-black text-gray-800 text-sm truncate uppercase tracking-tight group-hover:text-blue-600 transition-colors">{{ $product->product_name }}</p>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest shrink-0">{{ $product->total_sold }} Sold</span>
                        <div class="flex-1 h-1.5 bg-gray-50 rounded-full overflow-hidden border border-gray-100 shadow-inner">
                            <div class="h-full bg-gradient-to-r from-blue-400 to-blue-600 rounded-full transition-all duration-1000 delay-300" style="width: {{ 100 - ($i * 15) }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-black text-gray-900 text-sm">₹{{ number_format($product->revenue, 0) }}</p>
                    <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest">Active</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Revenue Area Chart Refined
    const revenueOptions = {
        series: [{
            name: 'Revenue',
            data: @json(array_values($chartData))
        }],
        chart: {
            type: 'area',
            height: 350,
            toolbar: { show: false },
            zoom: { enabled: false },
            fontFamily: 'Inter, sans-serif',
            background: 'transparent'
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 4, colors: ['#2563EB'] },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.35,
                opacityTo: 0.05,
                stops: [0, 90, 100]
            }
        },
        xaxis: {
            categories: @json($chartLabels),
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: '#94A3B8', fontWeight: 700, fontSize: '10px' } }
        },
        yaxis: {
            labels: {
                style: { colors: '#94A3B8', fontWeight: 700, fontSize: '10px' },
                formatter: function (val) { return '₹' + (val/1000).toFixed(0) + 'K' }
            }
        },
        grid: { borderColor: '#F1F5F9', strokeDashArray: 6 },
        tooltip: {
            theme: 'dark',
            x: { show: true },
            y: { formatter: function (val) { return '₹' + val.toLocaleString() } }
        },
        colors: ['#2563EB']
    };

    new ApexCharts(document.querySelector("#revenueApexChart"), revenueOptions).render();

    // Status Donut Chart Refined
    const statusData = @json($orderStats);
    const statusOptions = {
        series: Object.values(statusData),
        chart: { type: 'donut', height: 320, fontFamily: 'Inter, sans-serif' },
        labels: Object.keys(statusData).map(s => s.toUpperCase()),
        colors: ['#F59E0B', '#2563EB', '#8B5CF6', '#10B981', '#F43F5E', '#94A3B8'],
        legend: { show: false },
        dataLabels: { enabled: false },
        plotOptions: {
            pie: {
                donut: {
                    size: '85%',
                    labels: {
                        show: true,
                        name: { show: true, fontSize: '10px', fontWeight: 900, color: '#94A3B8', offsetY: -10 },
                        value: { show: true, fontSize: '28px', fontWeight: 900, color: '#0F172A', offsetY: 10 },
                        total: {
                            show: true,
                            label: 'TOTAL LOGISTICS',
                            color: '#94A3B8',
                            formatter: function (w) { return w.globals.seriesTotals.reduce((a, b) => a + b, 0) }
                        }
                    }
                }
            }
        },
        stroke: { width: 0 }
    };

    new ApexCharts(document.querySelector("#statusApexChart"), statusOptions).render();
</script>
@endpush
@endsection
