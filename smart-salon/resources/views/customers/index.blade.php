<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Khách hàng - Smart Salon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 p-4 md:p-10">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <a href="/" class="text-slate-400 hover:text-slate-800 font-bold text-sm transition">← Quay lại Dashboard</a>
                <h1 class="text-4xl font-black text-slate-800 tracking-tighter italic uppercase mt-2">Danh sách <span class="text-blue-600">Khách hàng</span></h1>
            </div>
            <div class="flex gap-3">
                <a href="/payments" class="bg-slate-800 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-slate-700 transition">
                    Thanh toán (POS) 💸
                </a>
                <button onclick="toggleModal('modal-add')" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 transition">
                    + Thêm khách mới
                </button>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-[10px] font-black uppercase tracking-widest border-b border-slate-100">
                        <th class="px-8 py-5">Họ tên & Số điện thoại</th>
                        <th class="px-8 py-5 text-center">Hạng thành viên</th>
                        <th class="px-8 py-5">Sở thích / Ghi chú</th>
                        <th class="px-8 py-5 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($customers as $c)
                    <tr class="hover:bg-blue-50/30 transition group">
                        <td class="px-8 py-6">
                            <a href="/customers/{{ $c->id }}" class="block">
                                <p class="font-black text-slate-700 group-hover:text-blue-600 transition decoration-2 underline-offset-4 hover:underline">
                                    {{ $c->name }}
                                </p>
                                <span class="text-xs text-slate-400 font-medium">{{ $c->phone }}</span>
                            </a>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                {{ $c->rank == 'VIP' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $c->rank }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-sm text-slate-500 italic line-clamp-1 max-w-xs">
                                {{ $c->preferences ?? 'Chưa có ghi chú đặc biệt' }}
                            </p>
                        </td>
                        <td class="px-8 py-6 text-right flex gap-3 justify-end items-center">
                            <a href="/customers/{{ $c->id }}" class="text-blue-500 hover:bg-blue-100 p-2 rounded-xl transition" title="Xem hồ sơ">
                                👁️
                            </a>
                            <a href="/customers/delete/{{ $c->id }}"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa hồ sơ khách này? Mọi lịch sử dịch vụ liên quan cũng sẽ bị ảnh hưởng.')"
                               class="text-red-300 hover:text-red-600 transition p-2 rounded-xl" title="Xóa">
                                🗑️
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-5xl mb-4">😶‍🌫️</span>
                                <p class="text-slate-400 font-bold italic">Chưa có khách hàng nào trong hệ thống.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal-add" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black text-slate-800 uppercase italic">Tạo hồ sơ khách</h3>
                <button onclick="toggleModal('modal-add')" class="text-slate-400 hover:text-slate-800">✕</button>
            </div>

            <form action="/customers/store" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2 mb-1 block">Tên khách hàng</label>
                    <input type="text" name="name" required class="w-full px-5 py-4 bg-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition border-none" placeholder="Nguyễn Văn A">
                </div>

                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2 mb-1 block">Số điện thoại</label>
                    <input type="text" name="phone" required class="w-full px-5 py-4 bg-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition border-none" placeholder="090xxxxxxx">
                </div>

                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2 mb-1 block">Hạng thành viên</label>
                    <select name="rank" class="w-full px-5 py-4 bg-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition border-none">
                        <option value="Standard">Standard</option>
                        <option value="Silver">Silver</option>
                        <option value="Gold">Gold</option>
                        <option value="VIP">VIP</option>
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2 mb-1 block">Ghi chú sở thích</label>
                    <textarea name="preferences" rows="3" class="w-full px-5 py-4 bg-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition border-none" placeholder="Thích cắt kiểu undercut, hay nhuộm màu khói..."></textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="toggleModal('modal-add')" class="flex-1 font-bold text-slate-400">Hủy</button>
                    <button type="submit" class="flex-[2] bg-blue-600 text-white font-black py-4 rounded-2xl shadow-lg hover:bg-blue-700 transition uppercase tracking-tighter">Lưu hồ sơ</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            document.getElementById(id).classList.toggle('hidden');
        }
    </script>
</body>
</html>
