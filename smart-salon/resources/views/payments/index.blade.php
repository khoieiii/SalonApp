<script src="https://cdn.tailwindcss.com"></script>
<body class="bg-slate-50 p-4 md:p-8">
    <div class="max-w-6xl mx-auto">

        <div class="bg-white p-6 rounded-3xl shadow-sm mb-6 border border-slate-200">
            <h2 class="font-black text-slate-800 uppercase mb-4">1. Xác nhận khách hàng</h2>
            <form action="/payments" method="GET" class="flex gap-2">
                <input type="text" name="phone" value="{{ request('phone') }}" placeholder="Nhập số điện thoại khách..." class="flex-1 px-5 py-3 bg-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-slate-800 text-white px-6 py-3 rounded-2xl font-bold">Kiểm tra</button>
            </form>

            @if($customer)
                <div class="mt-4 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex justify-between items-center">
                    <div>
                        <p class="text-emerald-800 font-black text-lg"> {{ $customer->name }}</p>
                        <p class="text-emerald-600 text-xs uppercase font-bold">Hạng: {{ $customer->rank }} | SĐT: {{ $customer->phone }}</p>
                    </div>
                    <a href="/payments" class="text-slate-400 text-xs underline">Chọn khách khác</a>
                </div>
            @elseif(request('phone'))
                <div class="mt-4 p-4 bg-red-50 border border-red-100 rounded-2xl">
                    <p class="text-red-600 font-bold">Chưa có khách này! <a href="/customers" class="underline ml-2">Tạo mới ngay →</a></p>
                </div>
            @endif
        </div>

        @if($customer)
        <form action="/payments/store" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @csrf
            <input type="hidden" name="customer_id" value="{{ $customer->id }}">

            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200">
                <h3 class="font-black text-slate-800 mb-6 uppercase italic">2. Chọn dịch vụ ✂️</h3>
                <div class="grid grid-cols-2 gap-3 mb-6">
                    @foreach($services as $s)
                    <label class="cursor-pointer">
                        <input type="checkbox" class="hidden peer service-item" data-price="{{ $s->price }}">
                        <div class="p-4 border-2 border-slate-100 rounded-2xl peer-checked:border-blue-500 peer-checked:bg-blue-50 transition">
                            <p class="font-bold text-slate-700">{{ $s->name }}</p>
                            <p class="text-blue-600 font-black">{{ number_format($s->price) }}đ</p>
                        </div>
                    </label>
                    @endforeach
                </div>

                <div class="space-y-4">
                    <select name="employee_id" required class="w-full px-4 py-3 bg-slate-50 rounded-xl border-none outline-none">
                        <option value="">-- Chọn thợ thực hiện --</option>
                        @foreach($employees as $e) <option value="{{ $e->id }}">{{ $e->name }}</option> @endforeach
                    </select>

                    <div class="border-2 border-dashed border-slate-200 p-6 rounded-2xl text-center">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-2">Ảnh sản phẩm hoàn thiện</p>
                        <input type="file" name="image" accept="image/*" class="text-sm">
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white flex flex-col justify-between shadow-2xl">
                <div>
                    <p class="text-slate-400 font-bold uppercase text-xs tracking-widest mb-2">Tổng thanh toán</p>
                    <h2 class="text-5xl font-black text-emerald-400 mb-8" id="display-total">0đ</h2>
                    <input type="hidden" name="total_amount" id="input-total" value="0">
                </div>

                <div class="space-y-4">
                    <button type="button" onclick="generateQR()" class="w-full bg-white text-slate-900 py-4 rounded-2xl font-black hover:bg-slate-100 transition">TẠO MÃ VIETQR</button>
                    <button type="submit" class="w-full bg-emerald-500 py-4 rounded-2xl font-black hover:bg-emerald-600 transition">HOÀN TẤT & LƯU LỊCH SỬ</button>
                </div>

                <div id="qr-area" class="mt-6 hidden bg-white p-4 rounded-2xl flex flex-col items-center">
                    <img id="qr-image" src="" class="w-48 h-48">
                    <p class="text-slate-800 text-[10px] font-bold mt-2 italic">Quét để trả tiền cho {{ $customer->name }}</p>
                </div>
            </div>
        </form>
        @endif
    </div>

    <script>
        const boxes = document.querySelectorAll('.service-item');
        boxes.forEach(b => b.addEventListener('change', () => {
            let total = 0;
            boxes.forEach(c => { if(c.checked) total += parseInt(c.dataset.price); });
            document.getElementById('display-total').innerText = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
            document.getElementById('input-total').value = total;
        }));

        function generateQR() {
            const amount = document.getElementById('input-total').value;
            if(amount <= 0) return alert('Vui lòng chọn dịch vụ!');
            const qrUrl = `https://img.vietqr.io/image/MB-0901234567-compact2.png?amount=${amount}&addInfo=Salon-Thanh-Toan`;
            document.getElementById('qr-image').src = qrUrl;
            document.getElementById('qr-area').classList.remove('hidden');
        }
    </script>
</body>
