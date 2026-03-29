@extends('layouts.admin')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.documents.index') }}" style="text-decoration: none; color: #64748b; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
            <h3 style="margin-top: 0; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-upload" style="color: #4f46e5;"></i> Tải lên Hồ sơ năng lực (PDF)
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
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ví dụ: Bản công bố thông tin năng lực LAS-XD 980"
                    style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; outline: none; transition: border-color 0.2s;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #334155;">Phân loại phòng/Trạm <span style="color: #ef4444;">*</span></label>
                <select name="category" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; outline: none; background: #f8fafc;">
                    <option value="cong-bo">Bản công bố năng lực (Chung)</option>
                    <option value="vat-lieu">Phòng thử nghiệm vật liệu</option>
                    <option value="ve-tinh">Phòng thử nghiệm vệ tinh</option>
                    <option value="hien-truong">Phòng thí nghiệm hiện trường</option>
                </select>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #334155;">File đính kèm (Định dạng PDF) <span style="color: #ef4444;">*</span></label>
                <div style="border: 2px dashed #cbd5e1; border-radius: 8px; padding: 25px; text-align: center; background: #f8fafc;">
                    <i class="fa-regular fa-file-pdf" style="font-size: 30px; color: #94a3b8; margin-bottom: 10px;"></i><br>
                    <input type="file" name="file_path" accept=".pdf" required style="width: 100%; max-width: 300px; font-size: 14px; cursor: pointer;">
                    <p style="margin-top: 10px; margin-bottom: 0; font-size: 13px; color: #64748b;">Chỉ chấp nhận file định dạng .pdf (Tối đa 10MB)</p>
                </div>
            </div>

            <button type="submit"
                style="width: 100%; background: #4f46e5; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 15px; transition: background 0.2s;">
                TẢI LÊN HỒ SƠ
            </button>
        </div>
    </form>
</div>
@endsection