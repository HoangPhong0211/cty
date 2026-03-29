@extends('layouts.admin')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.documents.index') }}" style="text-decoration: none; color: #64748b; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <form action="{{ route('admin.documents.update', $document->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
            <h3 style="margin-top: 0; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-pen-to-square" style="color: #4f46e5;"></i> Chỉnh sửa Hồ sơ năng lực
            </h3>

            {{-- Báo lỗi Validate --}}
            @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 25px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #334155;">Tên hồ sơ / Tài liệu <span style="color: #ef4444;">*</span></label>
                <input type="text" name="name" value="{{ $document->name }}" required
                    style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; outline: none;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #334155;">Phân loại phòng/Trạm <span style="color: #ef4444;">*</span></label>
                <select name="category" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; outline: none; background: #f8fafc;">
                    <option value="cong-bo" {{ $document->category == 'cong-bo' ? 'selected' : '' }}>Bản công bố năng lực (Chung)</option>
                    <option value="vat-lieu" {{ $document->category == 'vat-lieu' ? 'selected' : '' }}>Phòng thử nghiệm vật liệu</option>
                    <option value="ve-tinh" {{ $document->category == 've-tinh' ? 'selected' : '' }}>Phòng thử nghiệm vệ tinh</option>
                    <option value="hien-truong" {{ $document->category == 'hien-truong' ? 'selected' : '' }}>Phòng thí nghiệm hiện trường</option>
                </select>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #334155;">File PDF hiện tại</label>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <div style="display: flex; align-items: center; gap: 12px; font-size: 14px; color: #475569; font-weight: 500;">
                        <i class="fa-solid fa-file-pdf" style="font-size: 24px; color: #ef4444;"></i> File đã tải lên
                    </div>
                    <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" style="background: #3b82f6; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 600;">
                        Xem File
                    </a>
                </div>

                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #334155;">Tải lên file mới để thay thế (Bỏ trống nếu giữ nguyên)</label>
                <div style="border: 2px dashed #cbd5e1; border-radius: 8px; padding: 20px; text-align: center;">
                    <input type="file" name="file_path" accept=".pdf" style="width: 100%; max-width: 300px; font-size: 14px; cursor: pointer;">
                </div>
            </div>

            <button type="submit"
                style="width: 100%; background: #4f46e5; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 15px;">
                CẬP NHẬT HỒ SƠ
            </button>
        </div>
    </form>
</div>
@endsection