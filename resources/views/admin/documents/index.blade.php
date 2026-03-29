@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
    
    {{-- Tiêu đề và Nút thêm mới --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
        <h2 style="margin: 0; font-family: 'Segoe UI', sans-serif; color: #2d3748; display: flex; align-items: center;">
            <i class="fa-solid fa-folder-open" style="margin-right: 12px; color: #4f46e5;"></i> Quản lý Hồ sơ năng lực (PDF)
        </h2>
        <a href="{{ route('admin.documents.create') }}"
            style="background: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px;">
            <i class="fa-solid fa-plus"></i> Thêm hồ sơ mới
        </a>
    </div>

    {{-- Thông báo thành công --}}
    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Bảng dữ liệu --}}
    <table style="width: 100%; border-collapse: collapse; font-family: 'Segoe UI', sans-serif;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px; width: 50px;">STT</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">TÊN HỒ SƠ / TÀI LIỆU</th>
                <th style="padding: 15px; text-align: center; color: #64748b; font-size: 13px;">FILE PDF</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">NGÀY CẬP NHẬT</th>
                <th style="padding: 15px; text-align: center; color: #64748b; font-size: 13px; width: 120px;">THAO TÁC</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $doc)
            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                <td style="padding: 15px; font-weight: 600; color: #64748b;">
                    {{ $loop->iteration }}
                </td>
                <td style="padding: 15px;">
                    <div style="font-weight: 600; color: #1e293b; font-size: 15px;">{{ $doc->name }}</div>
                </td>
                <td style="padding: 15px; text-align: center;">
                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 5px; background: #fee2e2; color: #dc2626; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-decoration: none;">
                        <i class="fa-solid fa-file-pdf"></i> Xem File
                    </a>
                </td>
                <td style="padding: 15px; color: #64748b; font-size: 14px;">
                    {{ $doc->updated_at->format('d/m/Y H:i') }}
                </td>
                <td style="padding: 15px; text-align: center;">
                    <div style="display: flex; justify-content: center; gap: 12px;">
                        <a href="{{ route('admin.documents.edit', $doc->id) }}" style="color: #3b82f6; text-decoration: none;" title="Sửa">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('admin.documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa hồ sơ này không? Việc này không thể hoàn tác!')">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" style="background:none; border:none; color: #ef4444; cursor: pointer;" title="Xóa">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 50px 20px; text-align: center; color: #94a3b8;">
                    <i class="fa-regular fa-folder-open" style="font-size: 40px; margin-bottom: 15px; opacity: 0.5;"></i>
                    <p style="margin: 0;">Chưa có hồ sơ năng lực nào. Hãy bấm "Thêm hồ sơ mới" để tải lên.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection