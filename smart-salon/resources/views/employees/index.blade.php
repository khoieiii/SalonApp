<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Nhân viên</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-6 md:p-10">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <a href="/" class="text-slate-400 hover:text-slate-800 font-bold transition">← Dashboard</a>
            <h1 class="text-3xl font-black text-slate-800 uppercase italic">Đội ngũ kỹ thuật ✂️</h1>
        </div>

        <form action="/employees/store" method="POST" class="bg-white p-8 rounded-[2rem] shadow-sm mb-12 flex flex-wrap gap-6 items-end border border-slate-100">
            @csrf
            <div class="flex-1 min-w-[200px]">
                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 mb-1 block tracking-widest">Tên nhân viên</label>
                <input type="text" name="name" required class="w-full px-5 py-3 bg-slate-50 rounded-xl border-none outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="Ví dụ: Anh Tuấn (Thợ chính)">
            </div>
            <div class="w-32">
                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 mb-1 block tracking-widest">Hoa hồng (%)</label>
                <input type="number" name="commission_rate" value="10" class="w-full px-5 py-3 bg-slate-50 rounded-xl border-none outline-none focus:ring-2 focus:ring-indigo-500 transition">
            </div>
            <div class="w-40">
                <label class="text-[10px] font-black text-slate-400 uppercase ml-2 mb-1 block tracking-widest">Ca làm việc</label>
                <select name="shift" class="w-full px-5 py-3 bg-slate-50 rounded-xl border-none outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    <option value="Sáng">Ca Sáng</option>
                    <option value="Chiều">Ca Chiều</option>
                    <option value="Full-time">Cả Ngày</option>
                </select>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-10 py-3 rounded-xl font-black shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition uppercase text-sm">THÊM MỚI</button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($employees as $e)
            <div class="group bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 relative hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-indigo-50 text-indigo-500 w-12 h-12 rounded-2xl flex items-center justify-center text-xl font-black">
                        {{ substr($e->name, 0, 1) }}
                    </div>
                    <a href="/employees/delete/{{ $e->id }}" onclick="return confirm('Xóa nhân viên này?')" class="text-slate-300 hover:text-red-500 transition">🗑️</a>
                </div>
                <h3 class="text-xl font-black text-slate-800 mb-1 group-hover:text-indigo-600 transition">{{ $e->name }}</h3>
                <div class="flex gap-2 mb-4">
                    <span class="text-[10px] font-black uppercase bg-slate-100 px-2 py-0.5 rounded text-slate-500">{{ $e->shift }}</span>
                </div>
                <div class="pt-4 border-t border-slate-50 flex justify-between items-center">
                    <span class="text-xs font-bold text-slate-400 uppercase">Mức hoa hồng</span>
                    <span class="text-2xl font-black text-slate-700">{{ $e->commission_rate }}%</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
