<script src="https://cdn.tailwindcss.com"></script>
<body class="bg-slate-50 p-4 md:p-10">
    <div class="max-w-5xl mx-auto">
        <a href="/customers" class="text-slate-400 hover:text-slate-800 font-bold mb-6 block">← Quay lại danh sách</a>

        <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 flex flex-wrap justify-between items-center mb-10">
            <div>
                <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-[10px] font-black uppercase">{{ $customer->rank }}</span>
                <h1 class="text-4xl font-black text-slate-800 mt-2">{{ $customer->name }}</h1>
                <p class="text-slate-400 font-bold italic">{{ $customer->phone }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold text-slate-300 uppercase">Sở thích cá nhân</p>
                <p class="text-slate-600 italic">"{{ $customer->preferences ?? 'Chưa có ghi chú' }}"</p>
            </div>
        </div>

        <h2 class="text-2xl font-black text-slate-800 mb-6 uppercase italic">Lịch sử làm đẹp 📸</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($customer->serviceHistories as $history)
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition">
                <div class="h-64 bg-slate-200 overflow-hidden">
                    @if($history->image_path)
                        <img src="{{ asset('storage/' . $history->image_path) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm italic">
                            Không có ảnh minh họa
                        </div>
                    @endif
                </div>

                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase leading-none">{{ $history->created_at->format('d/m/Y - H:i') }}</p>
                            <h3 class="font-black text-xl text-slate-800 mt-1">Tổng bill: {{ number_format($history->total_amount) }}đ</h3>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-xs text-slate-500 font-medium">
                            <span class="font-bold text-indigo-600">Ghi chú:</span>
                            {{ $history->notes ?? 'Lần này khách làm rất ưng ý.' }}
                        </p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-2 py-20 text-center bg-white rounded-3xl border-2 border-dashed border-slate-200">
                <p class="text-slate-400 italic">Khách hàng này chưa có lịch sử giao dịch.</p>
            </div>
            @endforelse
        </div>
    </div>
</body>
