<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Công ty Khảo sát Xử lý Nền móng' }}</title>
    
    {{-- Đã xóa dòng link icon ở đây để bỏ logo cũ trên Tab trình duyệt --}}

    {{-- 1. FONTS & ICONS --}}
    <link rel="icon" href="data:,">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-ink antialiased">

    {{-- 2. TOPBAR --}}
    <div class="bg-navy text-white py-2 hidden md:block">
        <div class="mx-auto max-w-7xl px-5 flex justify-between text-xs font-bold uppercase tracking-widest">
            <div class="flex gap-6">
                <a href="tel:0913595240" class="hover:text-orange transition-colors flex items-center">
                    <i class="fa-solid fa-phone text-orange mr-2 text-[13px]"></i> 0913.595.240
                </a>
                <a href="mailto:Cinfopcompany@gmail.com" class="hover:text-orange transition-colors flex items-center">
                    <i class="fa-solid fa-envelope text-orange mr-2 text-[13px]"></i> Cinfopcompany@gmail.com
                </a>
            </div>
            <div class="flex gap-4">
                <span class="flex items-center gap-2"><i class="fa-solid fa-certificate text-orange"></i> LAS-XD 759</span>
                <span>ISO 17025:2007</span>
            </div>
        </div>
    </div>

    {{-- 3. MAIN HEADER --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg border-b border-slate-100 antialiased">
        <div class="mx-auto max-w-7xl px-5 py-4 flex justify-between items-center">
            
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3 group">
                {{-- BIỂU TƯỢNG LOGO MỚI: NỀN TRẮNG, CHỮ K XANH ĐẬM (ĐẢM BẢO RÕ NÉT 100%) --}}
                <div class="flex items-center justify-center w-12 h-12 bg-white rounded-xl shadow-[0_2px_15px_rgba(0,0,0,0.08)] border border-slate-100 shrink-0 group-hover:-translate-y-1 transition-all duration-300">
                    <span class="font-black text-2xl tracking-tighter" style="font-family: 'Be Vietnam Pro', sans-serif;">
                        <span style="color: #0f172a;">K</span><span style="color: #ea580c;">S</span>
                    </span>
                </div>
                
                {{-- TÊN CÔNG TY --}}
                <div>
                    <h1 class="text-navy font-black text-xl md:text-2xl leading-none uppercase tracking-tighter">CTY KS & XỬ LÝ NỀN MÓNG</h1>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em] mt-1">Khảo sát & Địa kỹ thuật</p>
                </div>
            </a>

            {{-- Nav Menu --}}
            <nav class="hidden lg:flex items-center gap-7">
                <a href="/" class="text-[13px] font-bold uppercase tracking-wider text-navy/70 hover:text-orange transition-all">Trang chủ</a>

                {{-- DROPDOWN GIỚI THIỆU --}}
                <div class="relative group">
                    <a href="/gioi-thieu" class="flex items-center gap-1 text-[13px] font-bold uppercase tracking-wider text-navy hover:text-orange py-2 transition-all">
                        Giới thiệu <i class="fa-solid fa-chevron-down text-[10px] ml-1"></i>
                    </a>
                    
                    {{-- Menu cấp 1 --}}
                    <div class="absolute top-full left-0 w-64 bg-white shadow-[0_10px_40px_rgba(0,0,0,0.1)] rounded-lg border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 transform translate-y-2 group-hover:translate-y-0 py-2">
                        <a href="/gioi-thieu" class="block px-5 py-3 text-[13px] font-bold text-slate-600 hover:text-orange hover:bg-orange/5 border-b border-slate-50 transition-colors">Về chúng tôi</a>
                        
                        {{-- GỌI TỰ ĐỘNG FILE PDF CÔNG BỐ NĂNG LỰC --}}
                        @php
                            $congBoDoc = \App\Models\Document::where('category', 'cong-bo')->latest()->first();
                            $pdfLink = $congBoDoc ? asset('storage/' . $congBoDoc->file_path) : '#';
                        @endphp

                        <a href="{{ $pdfLink }}" target="_blank" class="block px-5 py-3 text-[13px] font-bold text-slate-600 hover:text-orange hover:bg-orange/5 border-b border-slate-50 transition-colors">Công bố năng lực</a>
                        
                        {{-- Menu cấp 2 (Flyout Mở sang phải) --}}
                        <div class="relative group/sub">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-5 py-3 text-[13px] font-bold text-slate-600 hover:text-orange hover:bg-orange/5 transition-colors">
                                Trạm thí nghiệm hiện trường <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                            <div class="absolute top-0 left-full w-60 bg-white shadow-[0_10px_40px_rgba(0,0,0,0.1)] rounded-lg border border-slate-100 opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-300 py-2 ml-1">
                                <a href="{{ route('client.station.show', 'vat-lieu') }}" class="block px-5 py-3 text-[13px] font-bold text-slate-600 hover:text-orange hover:bg-orange/5 border-b border-slate-50">Phòng thử nghiệm vật liệu</a>
                                <a href="{{ route('client.station.show', 've-tinh') }}" class="block px-5 py-3 text-[13px] font-bold text-slate-600 hover:text-orange hover:bg-orange/5 border-b border-slate-50">Phòng thử nghiệm vệ tinh</a>
                                <a href="{{ route('client.station.show', 'hien-truong') }}" class="block px-5 py-3 text-[13px] font-bold text-slate-600 hover:text-orange hover:bg-orange/5">Phòng thí nghiệm hiện trường</a>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="/du-an" class="text-[13px] font-bold uppercase tracking-wider text-navy/70 hover:text-orange transition-all">Dự án</a>
                <a href="/dich-vu" class="text-[13px] font-bold uppercase tracking-wider text-navy/70 hover:text-orange transition-all">Dịch vụ</a>
                <a href="/tin-tuc" class="text-[13px] font-bold uppercase tracking-wider text-navy/70 hover:text-orange transition-all">Tin tức</a>
                <a href="/lien-he" class="bg-orange text-white px-7 py-3 rounded-full text-[12px] font-black uppercase shadow-lg shadow-orange/30 hover:shadow-orange/50 hover:-translate-y-0.5 transition-all">
                    Liên hệ ngay
                </a>
            </nav>
        </div>
    </header>

    {{-- 4. MAIN CONTENT --}}
    <main id="main-content" class="min-h-screen">
        @yield('content')
    </main>

    {{-- 5. FOOTER --}}
    <footer class="bg-navy text-white relative mt-20 slant-top pt-32 pb-12 overflow-hidden antialiased">
        <div class="absolute top-0 right-0 w-64 h-64 bg-dot-grid opacity-10"></div>

        <div class="mx-auto max-w-7xl px-5">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <div class="space-y-6">
                    <div class="flex items-center gap-3">
                        {{-- BIỂU TƯỢNG LOGO FOOTER --}}
                        <div class="flex items-center justify-center w-12 h-12 bg-white rounded-xl shadow-lg border-b-2 border-orange shrink-0 antialiased">
                            <span class="font-black text-2xl tracking-tighter" style="font-family: 'Be Vietnam Pro', sans-serif;">
                                <span style="color: #0f172a;">K</span><span style="color: #ea580c;">S</span>
                            </span>
                        </div>
                        <span class="font-black text-xl uppercase tracking-tighter">CTY KS & XL NỀN MÓNG</span>
                    </div>
                    <p class="text-white/50 text-sm leading-relaxed">
                        Chất lượng khẳng định - Công trình bền vững. Đơn vị hàng đầu về tư vấn khảo sát và xử lý nền móng công trình tại Quảng Ninh.
                    </p>
                    <div class="flex gap-4 pt-2">
                        <a href="#" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center hover:bg-orange hover:border-orange transition-all"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center hover:bg-orange hover:border-orange transition-all"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <div class="space-y-6">
                    <h4 class="text-lg font-bold uppercase tracking-widest text-orange">Dịch vụ</h4>
                    <ul class="space-y-3.5 text-sm text-white/60">
                        <li><a href="/dich-vu#khao-sat" class="hover:text-white transition-colors">Khảo sát địa hình, địa chất</a></li>
                        <li><a href="/dich-vu#xu-ly-nen" class="hover:text-white transition-colors">Tư vấn thiết kế xử lý nền móng</a></li>
                        <li><a href="/dich-vu#thi-nghiem" class="hover:text-white transition-colors">Thí nghiệm địa kỹ thuật</a></li>
                        <li><a href="/dich-vu#nen-tinh" class="hover:text-white transition-colors">Thí nghiệm nén tải tĩnh cọc</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <h4 class="text-lg font-bold uppercase tracking-widest text-orange">Thông tin liên hệ</h4>
                    <div class="grid sm:grid-cols-2 gap-x-10 gap-y-6 text-sm text-white/60">
                        <div class="space-y-4">
                            <p class="flex items-start gap-3">
                                <i class="fa-solid fa-location-dot text-orange mt-1"></i>
                                <span>Số 16 phố Trần Thì Kiến, tổ 3, khu phố Hồng Hải 4C, phường Hạ Long, tỉnh Quảng Ninh</span>
                            </p>
                            <p class="flex items-center gap-3">
                                <i class="fa-solid fa-user-tie text-orange"></i>
                                <span>Ông Nguyễn Huy Tôn - Giám đốc</span>
                            </p>
                        </div>
                        <div class="space-y-4">
                            <p class="flex items-center gap-3">
                                <i class="fa-solid fa-phone text-orange"></i>
                                <span>0913.595.240</span>
                            </p>
                            <p class="flex items-center gap-3">
                                <i class="fa-solid fa-envelope text-orange"></i>
                                <span>Cinfopcompany@gmail.com</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/5 pt-8 flex flex-col md:row justify-between items-center gap-4 text-[11px] font-bold uppercase text-white/30 tracking-widest">
                <p>© {{ date('Y') }} CÔNG TY CỔ PHẦN TƯ VẤN KHẢO SÁT VÀ XỬ LÝ NỀN MÓNG CÔNG TRÌNH. ALL RIGHTS RESERVED.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-orange">Chính sách bảo mật</a>
                    <a href="#" class="hover:text-orange">Điều khoản dịch vụ</a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>