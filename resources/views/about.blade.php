@extends('layouts.app')

@section('content')
@php
$title = 'Về chúng tôi - CTY KS & XL Nền Móng LAS-XD 759';
@endphp

{{-- 1. HERO BANNER CHUẨN DOANH NGHIỆP --}}
<section class="relative h-[40vh] md:h-[50vh] bg-navy flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="/images/0111.png" alt="Trụ sở Công ty" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-t from-navy to-transparent"></div>
    </div>
    <div class="relative z-10 text-center px-5 w-full max-w-4xl mt-10">
        <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-wider mb-4 drop-shadow-lg">Giới thiệu công ty</h1>
        <div class="w-16 h-1 bg-orange mx-auto mb-6"></div>
        <div class="flex items-center justify-center gap-3 text-xs font-bold text-slate-300 uppercase tracking-widest">
            <a href="/" class="hover:text-orange transition-colors">Trang chủ</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-orange"></i>
            <span class="text-white">Về chúng tôi</span>
        </div>
    </div>
</section>

{{-- 2. LỊCH SỬ HÌNH THÀNH (Bố cục chia đôi, text trang trọng) --}}
<section class="py-20 md:py-24 bg-white">
    <div class="mx-auto max-w-7xl px-5">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            {{-- Cột Ảnh --}}
            <div class="relative group">
                <div class="absolute top-4 -left-4 w-full h-full border-2 border-orange/30 rounded-2xl z-0 transition-transform group-hover:translate-x-2 group-hover:-translate-y-2"></div>
                <img src="/images/01kysu.png" alt="Đội ngũ kỹ sư" class="relative z-10 w-full h-auto object-cover rounded-2xl shadow-xl" onerror="this.src='https://placehold.co/800x600/1e293b/f97316?text=Ky+Su+Hien+Truong'">
                
                {{-- Box thông tin đè lên ảnh --}}
                <div class="absolute -bottom-8 -right-8 bg-navy text-white p-8 rounded-2xl shadow-2xl z-20 hidden md:block max-w-xs border-b-4 border-orange">
                    <i class="fa-solid fa-quote-left text-3xl text-white/20 mb-3 block"></i>
                    <p class="text-sm italic leading-relaxed">"Chúng tôi cam kết cung cấp những số liệu thí nghiệm và khảo sát chính xác, trung thực, đảm bảo chất lượng cho mọi công trình."</p>
                </div>
            </div>

            {{-- Cột Text --}}
            <div class="space-y-6">
                <span class="text-orange font-bold uppercase tracking-widest text-xs flex items-center gap-2">
                    <i class="fa-solid fa-building"></i> Tổng quan doanh nghiệp
                </span>
                <h2 class="text-3xl md:text-4xl font-black text-navy uppercase leading-tight">
                    Công ty Cổ phần Tư vấn Khảo sát & Xử lý nền móng công trình
                </h2>
                
                <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-[15px] text-justify space-y-4">
                    <p>
                        Nguyên trước đây là một đơn vị thành viên của Liên hiệp khảo sát địa chất & xử lý nền móng công trình thuộc Hội địa chất Việt Nam với tên gọi “Xí nghiệp khảo sát địa hình, địa chất”. Nay được thành lập theo Giấy chứng nhận đăng ký doanh nghiệp số <strong>5700602591</strong>, cấp bởi Phòng QLDN Sở Tài chính tỉnh Quảng Ninh.
                    </p>
                    <p>
                        Từ khi là một xí nghiệp nhỏ hạch toán báo sổ, đến nay chúng tôi đã vươn lên thành một Công ty Cổ phần có đầy đủ năng lực và tư cách pháp nhân. Dù phải đối mặt với sự cạnh tranh khốc liệt của cơ chế thị trường, công ty vẫn vững vàng từng bước đi lên, tự hào là một trong những đơn vị uy tín hàng đầu tại tỉnh Quảng Ninh.
                    </p>
                    <p>
                        Đặc biệt, <strong>Phòng thí nghiệm địa kỹ thuật</strong> của công ty đã được Bộ Xây dựng cấp Giấy chứng nhận hoạt động mang mã số <strong>LAS-XD 759</strong> và vận hành theo hệ thống quản lý chất lượng <strong>ISO 17025:2007</strong> từ tháng 11/2018.
                    </p>
                </div>

                {{-- Key Highlights --}}
                <div class="grid grid-cols-2 gap-4 pt-6 border-t border-slate-100 mt-6">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-microscope text-orange text-xl mt-1"></i>
                        <div>
                            <h4 class="font-bold text-navy text-sm uppercase">LAS-XD 759</h4>
                            <p class="text-xs text-slate-500 mt-1">Đạt chuẩn Bộ Xây dựng</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-award text-orange text-xl mt-1"></i>
                        <div>
                            <h4 class="font-bold text-navy text-sm uppercase">ISO 17025:2007</h4>
                            <p class="text-xs text-slate-500 mt-1">Hệ thống QLCL quốc tế</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. TẦM NHÌN - SỨ MỆNH - GIÁ TRỊ CỐT LÕI (Dạng Card nổi bật) --}}
<section class="py-20 bg-slate-50 border-t border-slate-200/60">
    <div class="mx-auto max-w-7xl px-5">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-navy uppercase">Tầm nhìn & Sứ mệnh</h2>
            <div class="w-16 h-1 bg-orange mx-auto mt-6"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            {{-- Tầm nhìn --}}
            <div class="bg-white p-10 rounded-2xl shadow-sm border-t-4 border-navy hover:-translate-y-2 transition-transform duration-300">
                <div class="w-16 h-16 bg-navy/5 rounded-full flex items-center justify-center mb-6">
                    <i class="fa-solid fa-eye text-2xl text-navy"></i>
                </div>
                <h3 class="text-xl font-black text-navy uppercase mb-4">Tầm nhìn</h3>
                <p class="text-slate-600 text-sm leading-relaxed text-justify">
                    Trở thành đơn vị Tư vấn, Khảo sát và Thí nghiệm kiểm định xây dựng hàng đầu khu vực, là đối tác chiến lược đáng tin cậy của các tập đoàn, tổng công ty xây dựng trên toàn quốc.
                </p>
            </div>

            {{-- Sứ mệnh --}}
            <div class="bg-white p-10 rounded-2xl shadow-md border-t-4 border-orange hover:-translate-y-2 transition-transform duration-300 transform md:-translate-y-4">
                <div class="w-16 h-16 bg-orange/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fa-solid fa-rocket text-2xl text-orange"></i>
                </div>
                <h3 class="text-xl font-black text-navy uppercase mb-4">Sứ mệnh</h3>
                <p class="text-slate-600 text-sm leading-relaxed text-justify">
                    Mang đến những giải pháp kỹ thuật tối ưu, cung cấp số liệu chính xác tuyệt đối nhằm đảm bảo chất lượng, sự an toàn và tính bền vững cho mọi công trình hạ tầng.
                </p>
            </div>

            {{-- Giá trị cốt lõi --}}
            <div class="bg-white p-10 rounded-2xl shadow-sm border-t-4 border-navy hover:-translate-y-2 transition-transform duration-300">
                <div class="w-16 h-16 bg-navy/5 rounded-full flex items-center justify-center mb-6">
                    <i class="fa-solid fa-gem text-2xl text-navy"></i>
                </div>
                <h3 class="text-xl font-black text-navy uppercase mb-4">Giá trị cốt lõi</h3>
                <ul class="space-y-4 text-sm text-slate-600">
                    <li class="flex items-center gap-3 font-medium"><i class="fa-solid fa-check text-orange"></i> Chính xác & Khách quan</li>
                    <li class="flex items-center gap-3 font-medium"><i class="fa-solid fa-check text-orange"></i> Chuyên nghiệp & Tận tâm</li>
                    <li class="flex items-center gap-3 font-medium"><i class="fa-solid fa-check text-orange"></i> Cải tiến không ngừng</li>
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection