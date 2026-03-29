@extends('layouts.app')

@section('content')
{{-- Breadcrumb --}}
<section class="py-8 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-5">
        <div class="flex items-center gap-2 text-sm text-slate-500 font-medium uppercase tracking-wider text-[11px]">
            <a href="/" class="hover:text-orange">Trang chủ</a>
            <i class="fa-solid fa-chevron-right text-[9px] mx-1"></i>
            <span class="text-slate-400">Công bố trạm thí nghiệm hiện trường</span>
            <i class="fa-solid fa-chevron-right text-[9px] mx-1"></i>
            <span class="text-navy font-black">{{ $title }}</span>
        </div>
    </div>
</section>

{{-- Nội dung chính --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid lg:grid-cols-3 gap-12 items-start">
            
            {{-- ====================================== --}}
            {{-- CỘT TRÁI: HIỂN THỊ FILE PDF --}}
            {{-- ====================================== --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="space-y-4 border-b border-slate-100 pb-6">
                    <span class="text-[11px] font-black uppercase tracking-widest text-orange">CÔNG BỐ TRẠM THÍ NGHIỆM HIỆN TRƯỜNG</span>
                    <h1 class="text-3xl md:text-4xl font-black text-navy uppercase leading-tight">{{ $title }}</h1>

                    <div class="flex flex-wrap items-center gap-6 text-sm text-slate-500 mt-4">
                        <span class="flex items-center gap-2 font-medium"><i class="fa-solid fa-circle-user text-slate-400"></i> Ban Giám Đốc</span>
                        <span class="flex items-center gap-2 font-medium"><i class="fa-regular fa-calendar text-slate-400"></i> {{ now()->format('d/m/Y') }}</span>
                        <span class="flex items-center gap-2 font-medium"><i class="fa-solid fa-eye text-slate-400"></i> Hơn 100+ lượt xem</span>
                    </div>
                </div>

                {{-- TRÌNH ĐỌC PDF --}}
                <div class="w-full h-[850px] border border-slate-200 rounded-xl overflow-hidden shadow-sm bg-slate-100 relative">
                    @php
                        $doc = \App\Models\Document::where('category', $slug)->latest()->first();
                        $pdfUrl = $doc ? asset('storage/' . $doc->file_path) : null;
                    @endphp

                    @if($pdfUrl)
                        {{-- Thẻ iframe giúp hiển thị PDF trực tiếp trên web giống ảnh bạn gửi --}}
                        <iframe src="{{ $pdfUrl }}#toolbar=0&navpanes=0&scrollbar=0" width="100%" height="100%" style="border: none;"></iframe>
                    @else
                        {{-- Nếu Admin chưa up file --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 p-10 text-center">
                            <i class="fa-regular fa-file-pdf text-7xl mb-6 text-slate-300"></i>
                            <h3 class="text-xl font-bold text-slate-600 mb-2">Chưa cập nhật tài liệu</h3>
                            <p class="text-sm">Vui lòng vào trang Quản trị (Admin) -> mục <b>Hồ sơ năng lực</b>, tải lên một file PDF và đặt Tên hồ sơ có chứa từ khóa <b>"{{ str_replace('Phòng ', '', $title) }}"</b> để hệ thống tự động nhận diện và hiển thị tại đây.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ====================================== --}}
            {{-- CỘT PHẢI: SIDEBAR --}}
            {{-- ====================================== --}}
            <div class="lg:col-span-1 space-y-8 sticky top-32">
                
                {{-- Box Chuyên mục --}}
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-8 shadow-sm">
                    <h3 class="text-navy font-black uppercase text-[15px] tracking-wider mb-6 pb-4 border-b-2 border-orange inline-block">CHUYÊN MỤC</h3>
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('client.station.show', 'vat-lieu') }}" class="flex items-center justify-between {{ $slug == 'vat-lieu' ? 'text-orange font-bold' : 'text-slate-600 hover:text-orange' }} transition-colors text-[15px] pb-4 border-b border-slate-200 border-dashed">
                                <span>Phòng thử nghiệm vật liệu</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('client.station.show', 've-tinh') }}" class="flex items-center justify-between {{ $slug == 've-tinh' ? 'text-orange font-bold' : 'text-slate-600 hover:text-orange' }} transition-colors text-[15px] pb-4 border-b border-slate-200 border-dashed">
                                <span>Phòng thử nghiệm vệ tinh</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('client.station.show', 'hien-truong') }}" class="flex items-center justify-between {{ $slug == 'hien-truong' ? 'text-orange font-bold' : 'text-slate-600 hover:text-orange' }} transition-colors text-[15px]">
                                <span>Phòng thí nghiệm hiện trường</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Box Tin tức mới nhất --}}
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-8 shadow-sm">
                    <h3 class="text-navy font-black uppercase text-[15px] tracking-wider mb-6 pb-4 border-b-2 border-orange inline-block">BÀI VIẾT MỚI NHẤT</h3>
                    <div class="space-y-5">
                        @forelse($recentPosts ?? [] as $post)
                        <a href="{{ route('client.posts.show', $post->slug) }}" class="flex gap-4 group items-start">
                            <div class="w-20 h-20 rounded-xl overflow-hidden shrink-0 border border-slate-200 shadow-sm">
                                <img src="{{ asset('images/' . $post->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="pt-1">
                                <h4 class="text-[14px] font-bold text-navy group-hover:text-orange transition-colors line-clamp-2 leading-snug">{{ $post->title }}</h4>
                                <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400 mt-2"><i class="fa-regular fa-calendar mr-1"></i> {{ $post->created_at->format('d/m/Y') }}</p>
                            </div>
                        </a>
                        @empty
                        <p class="text-sm text-slate-500 italic">Đang cập nhật tin tức...</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection