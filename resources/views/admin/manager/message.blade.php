@extends('admin.layouts.app')

@section('title', 'Pesan Kontak')

@section('content')
<style>
    .table-messages {
        font-size: 13px;
    }
    .table-messages thead th {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 8px;
        background: #f8fafc;
    }
    .table-messages tbody td {
        padding: 12px 8px;
        vertical-align: middle;
    }
    .message-preview {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .message-subject {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .user-avatar-small {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e60012;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }
    .badge-read {
        background: #d1fae5;
        color: #059669;
        padding: 4px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-unread {
        background: #fed7aa;
        color: #f59e0b;
        padding: 4px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }
    @media (max-width: 768px) {
        .table-messages {
            font-size: 11px;
        }
        .message-preview, .message-subject {
            max-width: 100px;
        }
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-envelope me-2 text-danger"></i>Pesan Kontak</h4>
            <p class="text-muted">Kelola pesan dari customer melalui form kontak</p>
        </div>
        <div class="text-muted">
            <i class="fas fa-inbox me-1"></i> Total: {{ $messages->total() }} pesan
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-danger"></i>Daftar Pesan Masuk</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 table-messages">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 15%">Nama</th>
                            <th style="width: 18%">Email</th>
                            <th style="width: 12%">Telepon</th>
                            <th style="width: 12%">Subjek</th>
                            <th style="width: 20%">Pesan</th>
                            <th style="width: 12%">Tanggal</th>
                            <th style="width: 8%">Status</th>
                            <th style="width: 8%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $index => $message)
                        <tr>
                            <td>{{ $messages->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-small">
                                        {{ strtoupper(substr($message->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold">{{ Str::limit($message->name, 20) }}</span>
                                </div>
                            </td>
                            <td>{{ Str::limit($message->email, 25) }}</td>
                            <td>{{ $message->phone ?? '-' }}</td>
                            <td>
                                <div class="message-subject" title="{{ $message->subject }}">
                                    <strong>{{ Str::limit($message->subject, 20) }}</strong>
                                </div>
                            </td>
                            <td>
                                <div class="message-preview" title="{{ $message->message }}">
                                    {{ Str::limit($message->message, 40) }}
                                </div>
                            </td>
                            <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($message->is_read)
                                    <span class="badge-read">
                                        <i class="fas fa-check-circle me-1"></i> Sudah Dibaca
                                    </span>
                                @else
                                    <span class="badge-unread">
                                        <i class="fas fa-clock me-1"></i> Belum Dibaca
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-danger rounded-circle" onclick="viewMessage({{ $message->id }})" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-circle" onclick="deleteMessage({{ $message->id }})" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                <p>Belum ada pesan masuk</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end p-3">
                {{ $messages->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pesan -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4 border-0">
                <h5 class="modal-title"><i class="fas fa-envelope me-2"></i>Detail Pesan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; font-size: 24px; font-weight: bold;">
                        <span id="msgAvatar">N</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="fw-bold text-danger small">NAMA LENGKAP</label>
                        <p id="msgName" class="mb-0 bg-light p-2 rounded"></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-danger small">EMAIL</label>
                        <p id="msgEmail" class="mb-0 bg-light p-2 rounded"></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-danger small">TELEPON</label>
                        <p id="msgPhone" class="mb-0 bg-light p-2 rounded"></p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="fw-bold text-danger small">SUBJEK</label>
                        <p id="msgSubject" class="mb-0 bg-light p-2 rounded text-danger fw-bold"></p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="fw-bold text-danger small">PESAN</label>
                        <p id="msgMessage" class="mb-0 bg-light p-3 rounded" style="white-space: pre-wrap; min-height: 100px;"></p>
                    </div>
                    <div class="col-12">
                        <label class="fw-bold text-danger small">TANGGAL</label>
                        <p id="msgDate" class="mb-0 text-muted small bg-light p-2 rounded"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pb-4">
                <a href="#" id="replyEmail" class="btn btn-danger rounded-pill px-4" target="_blank">
                    <i class="fas fa-reply me-2"></i> Balas Email
                </a>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function viewMessage(id) {
    Swal.fire({
        title: 'Memuat...',
        text: 'Mohon tunggu',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '/admin/manager/message/' + id,
        method: 'GET',
        success: function(data) {
            Swal.close();
            
            $('#msgName').text(data.name || '-');
            $('#msgEmail').text(data.email || '-');
            $('#msgPhone').text(data.phone || '-');
            $('#msgSubject').text(data.subject || '-');
            $('#msgMessage').text(data.message || '-');
            $('#msgDate').text(data.created_at || '-');
            $('#msgAvatar').text((data.name || 'U').charAt(0).toUpperCase());
            
            var gmailUrl = 'https://mail.google.com/mail/?view=cm&fs=1&to=' + encodeURIComponent(data.email) + '&su=' + encodeURIComponent('Re: ' + (data.subject || ''));
            $('#replyEmail').attr('href', gmailUrl);
            
            $('#messageModal').modal('show');
            
            // Mark as read
            $.ajax({
                url: '/admin/manager/message/' + id + '/read',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function() {
                    // Update badge status di tabel tanpa reload
                    $('button[onclick="viewMessage(' + id + ')"]').closest('tr').find('.badge-unread, .badge-read')
                        .removeClass('badge-unread')
                        .addClass('badge-read')
                        .html('<i class="fas fa-check-circle me-1"></i> Sudah Dibaca');
                }
            });
        },
        error: function() {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal memuat detail pesan',
                confirmButtonColor: '#e60012'
            });
        }
    });
}

function deleteMessage(id) {
    Swal.fire({
        title: 'Hapus Pesan?',
        text: 'Pesan akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/manager/message/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Pesan berhasil dihapus',
                            confirmButtonColor: '#e60012',
                            timer: 1500,
                            showConfirmButton: true
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message || 'Terjadi kesalahan',
                            confirmButtonColor: '#e60012'
                        });
                    }
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: msg,
                        confirmButtonColor: '#e60012'
                    });
                }
            });
        }
    });
}
</script>
@endsection