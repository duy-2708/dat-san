@extends('layouts.app')
@section('content')
<div class="container py-3" style="max-width: 640px">
    <h1 class="h5 mb-2">Khiếu nại đơn {{ $don->ma_don }}</h1>
    <p class="small text-muted">Chỉ khiếu nại trong {{ \App\Services\DatSanService::NGAY_KHIEU_NAI }} ngày kể từ khi đơn bị huỷ. Gửi ảnh biên lai hoặc sao kê rõ ràng.</p>
    <form method="POST" action="{{ route('khach.dat-san.khieu-nai.store', $don) }}" enctype="multipart/form-data" class="card card-body">
        @csrf
        <label class="form-label small">Lý do</label>
        <textarea name="ly_do" class="form-control mb-3" rows="3" maxlength="500" required></textarea>
        <label class="form-label small">Ảnh biên lai / sao kê</label>
        <input type="file" name="bill" accept="image/*" class="form-control mb-3" required>
        <button class="btn btn-success">Gửi khiếu nại</button>
    </form>
</div>
@endsection
