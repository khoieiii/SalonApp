<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Salon - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 p-6 md:p-10">
    <div class="max-w-7xl mx-auto">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-black text-slate-800 tracking-tighter italic uppercase">Smart Salon <span class="text-blue-600">Manager</span></h1>
                <p class="text-slate-400 font-medium">Hệ thống quản lý vận hành chuyên nghiệp</p>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Tổng Khách Hàng</p>
                <p class="text-3xl font-black text-slate-800">{{ $totalCustomers ?? 0 }}</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition border-l-4 border-l-amber-400">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Khách hàng VIP</p>
                <p class="text-3xl font-black text-slate-800">{{ $totalVip ?? 0 }}</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Nhân viên</p>
                <p class="text-3xl font-black text-indigo-600">{{ $totalEmployees ?? 0 }}</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Hoa hồng TB</p>
                <p class="text-3xl font-black text-emerald-500">{{ number_format($avgCommission ?? 0, 1) }}%</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <a href="/customers" class="group bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 hover:bg-blue-600 transition-all duration-300">
                <div class="mb-4 text-4xl group-hover:scale-110 transition">👥</div>
                <h3 class="text-2xl font-black text-slate-800 group-hover:text-white mb-2 uppercase">Quản lý Khách hàng</h3>
                <p class="text-slate-400 group-hover:text-blue-100">Lưu trữ hồ sơ CRM, phân hạng VIP và ghi chú sở thích làm đẹp của khách hàng.</p>
            </a>

            <a href="/employees" class="group bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 hover:bg-indigo-600 transition-all duration-300">
                <div class="mb-4 text-4xl group-hover:scale-110 transition">✂️</div>
                <h3 class="text-2xl font-black text-slate-800 group-hover:text-white mb-2 uppercase">Quản lý Nhân viên</h3>
                <p class="text-slate-400 group-hover:text-indigo-100">Thiết lập ca làm việc, tỷ lệ hoa hồng và danh sách đội ngũ kỹ thuật viên.</p>
            </a>
        </div>
    </div>
</body>
</html>
