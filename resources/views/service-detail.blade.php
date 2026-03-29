@extends('layouts.app')

@section('content')
<section class="py-16 md:py-24 bg-white">
    <div class="mx-auto max-w-7xl px-5">
        <div class="grid lg:grid-cols-3 gap-12 items-start">
            
            {{-- ========================================== --}}
            {{-- CỘT TRÁI: NỘI DUNG CHÍNH (Chiếm 2/3 màn hình) --}}
            {{-- ========================================== --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- 1. Tiêu đề & Tags --}}
                <div>
                    <span class="text-[10px] font-black text-orange uppercase tracking-widest">Chi tiết năng lực thí nghiệm / khảo sát</span>
                    <h1 class="text-3xl md:text-5xl font-black text-navy uppercase mt-3 mb-6 leading-tight">
                        {{ $service->title ?? 'Đang cập nhật tiêu đề' }}
                    </h1>
                    <div class="flex flex-wrap gap-3">
                        <span class="px-4 py-2 bg-navy text-white text-[11px] font-bold uppercase rounded-md tracking-wider">Mã số: LAS-XD 759</span>
                        <span class="px-4 py-2 bg-slate-50 border border-slate-200 text-slate-500 text-[11px] font-bold uppercase rounded-md tracking-wider">Chuẩn ISO 17025:2007</span>
                    </div>
                </div>

                {{-- 2. Mô tả ngắn (Box xám in nghiêng) --}}
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                    <p class="text-slate-600 text-[15px] md:text-lg italic leading-relaxed">
                        {{ $service->summary ?? 'Đang cập nhật mô tả ngắn gọn cho dịch vụ này.' }}
                    </p>
                </div>

                {{-- 3. Ảnh đại diện to --}}
                @if(!empty($service->featured_image))
                <div class="rounded-3xl overflow-hidden shadow-lg border border-slate-100">
                    <img src="{{ str_starts_with($service->featured_image, '/') ? asset($service->featured_image) : asset('images/' . $service->featured_image) }}" 
                         alt="{{ $service->title }}" 
                         class="w-full h-auto object-cover max-h-[500px]">
                </div>
                @endif

                {{-- 4. Nội dung chi tiết bài viết (Lấy từ Text Editor trong Admin) --}}
                <div class="prose prose-slate prose-lg max-w-none prose-headings:text-navy prose-headings:font-black prose-headings:uppercase prose-a:text-orange mt-12">
                    @if(!empty($service->description))
                        {!! $service->description !!}
                    @else
                        {{-- Giao diện dự phòng nếu chưa nhập nội dung --}}
                        <h3 class="flex items-center gap-3 text-xl text-navy uppercase">
                            <i class="fa-solid fa-list-check text-orange"></i> Danh mục các phép thử được công nhận
                        </h3>
                        <p>Nội dung chi tiết đang được cập nhật...</p>

                        <div class="p-8 border-2 border-slate-100 rounded-3xl mt-8">
                            <h4 class="text-navy font-bold uppercase text-sm mb-4">Ghi chú kỹ thuật:</h4>
                            <p class="text-sm text-slate-500">Tất cả các phép thử trên đều được thực hiện bởi đội ngũ kỹ thuật viên giàu kinh nghiệm, sử dụng thiết bị đã được hiệu chuẩn định kỳ.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- CỘT PHẢI: SIDEBAR (Chiếm 1/3 màn hình) --}}
            {{-- ========================================== --}}
            <div class="lg:col-span-1 space-y-8 sticky top-32">
                
                {{-- Box 1: Tư vấn kỹ thuật (Nền Navy) --}}
                <div class="bg-navy p-8 md:p-10 rounded-[2rem] shadow-xl border border-white/10 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-orange/10 rounded-full blur-2xl group-hover:bg-orange/20 transition-all"></div>
                    
                    <h3 class="text-orange font-black text-sm uppercase tracking-widest mb-4 relative z-10">Tư vấn kỹ thuật</h3>
                    <p class="text-slate-300 text-sm mb-8 relative z-10 leading-relaxed">Bạn cần báo giá chi tiết cho các phép thử này hoặc cần tư vấn về tiêu chuẩn kỹ thuật?</p>
                    
                    <div class="space-y-4 relative z-10">
                        <a href="tel:0913595240" class="flex items-center justify-center gap-3 w-full py-4 bg-orange text-white rounded-xl font-black text-[11px] uppercase tracking-widest hover:bg-orange/90 transition-all shadow-lg shadow-orange/20">
                            <i class="fa-solid fa-phone"></i> 0913.595.240
                        </a>
                        <a href="/lien-he" class="flex items-center justify-center gap-3 w-full py-4 bg-white/5 border border-white/10 text-white rounded-xl font-black text-[11px] uppercase tracking-widest hover:bg-white/10 transition-all">
                            <i class="fa-solid fa-paper-plane"></i> Gửi yêu cầu báo giá
                        </a>
                    </div>
                </div>

                {{-- Box 2: Năng lực liên quan (Tự động lấy 3 dịch vụ khác) --}}
                @php
                    $relatedServices = \App\Models\Service::where('id', '!=', $service->id ?? 0)->where('status', 'published')->limit(3)->get();
                @endphp
                
                @if($relatedServices->count() > 0)
                <div class="bg-slate-50 p-8 rounded-[2rem] border border-slate-100 shadow-sm">
                    <h3 class="text-navy font-black text-sm uppercase tracking-widest mb-6">Năng lực liên quan</h3>
                    <ul class="space-y-5">
                        @foreach($relatedServices as $rs)
                        <li>
                            <a href="{{ route('client.services.show', $rs->slug) }}" class="flex items-start gap-4 group">
                                <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-navy group-hover:bg-orange group-hover:text-white transition-all shrink-0">
                                    <i class="fa-solid fa-microscope text-xs"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-600 group-hover:text-orange transition-colors leading-tight pt-1">
                                    {{ $rs->title }}
                                </span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

            </div>

        </div>
    </div>
</section>
@endsection