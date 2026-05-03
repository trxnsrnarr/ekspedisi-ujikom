@extends('admin.layouts.app')

@section('title', 'Pesan Kontak')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-envelope me-2 text-danger"></i>Pesan Kontak</h4>
            <p class="text-muted">Kelola pesan dari customer melalui form kontak</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-inbox me-2 text-danger"></i>Daftar Pesan Masuk</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Subjek</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $index => $message)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->phone ?? '-' }}</td>
                            <td><strong>{{ $message->subject }}</strong></td>
                            <td>{{ Str::limit($message->message, 50) }}</td>
                            <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-{{ $message->is_read ? 'success' : 'warning' }} rounded-pill">
                                    {{ $message->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                </span>
                             </td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="viewMessage({{ $message->id }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                             </td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada pesan masuk</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
                {{ $messages->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pesan -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-envelope me-2"></i>Detail Pesan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="fw-bold">Nama:</label>
                    <p id="msgName" class="mb-0"></p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Email:</label>
                    <p id="msgEmail" class="mb-0"></p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Telepon:</label>
                    <p id="msgPhone" class="mb-0"></p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Subjek:</label>
                    <p id="msgSubject" class="mb-0 fw-bold text-danger"></p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Pesan:</label>
                    <p id="msgMessage" class="mb-0 bg-light p-3 rounded"></p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Tanggal:</label>
                    <p id="msgDate" class="mb-0 text-muted small"></p>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" id="replyEmail" class="btn btn-danger rounded-pill">
                    <i class="fas fa-reply me-1"></i> Balas Email
                </a>
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewMessage(id) {
    $.ajax({
        url: '/admin/administrasi/message/' + id,
        method: 'GET',
        success: function(data) {
            $('#msgName').text(data.name);
            $('#msgEmail').text(data.email);
            $('#msgPhone').text(data.phone || '-');
            $('#msgSubject').text(data.subject);
            $('#msgMessage').text(data.message);
            $('#msgDate').text(data.created_at);
            $('#replyEmail').attr('href', 'mailto:' + data.email + '?subject=Re: ' + data.subject);
            $('#messageModal').modal('show');
            
            // Mark as read
            $.ajax({
                url: '/admin/administrasi/message/' + id + '/read',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}' }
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
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/administrasi/message/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function() {
                    Swal.fire('Terhapus!', 'Pesan berhasil dihapus', 'success').then(() => location.reload());
                }
            });
        }
    });
}

function viewMessage(id) {
    $.ajax({
        url: '/admin/administrasi/message/' + id,
        method: 'GET',
        success: function(data) {
            $('#msgName').text(data.name);
            $('#msgEmail').text(data.email);
            $('#msgPhone').text(data.phone || '-');
            $('#msgSubject').text(data.subject);
            $('#msgMessage').text(data.message);
            $('#msgDate').text(data.created_at);
            
            // Buat beberapa opsi balasan
            var gmailUrl = 'https://mail.google.com/mail/?view=cm&fs=1&to=' + encodeURIComponent(data.email) + '&su=' + encodeURIComponent('Re: ' + data.subject);
            var outlookUrl = 'https://outlook.live.com/mail/0/deeplink/compose?to=' + encodeURIComponent(data.email) + '&subject=' + encodeURIComponent('Re: ' + data.subject);
            var yahooUrl = 'https://compose.mail.yahoo.com/?to=' + encodeURIComponent(data.email) + '&subject=' + encodeURIComponent('Re: ' + data.subject);
            
            // Set link default ke Gmail
            $('#replyEmail').attr('href', gmailUrl);
            $('#replyEmail').attr('target', '_blank');
            
            // Tampilkan dropdown pilihan email client
            var emailOptions = `
                <div class="dropdown mt-2">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-envelope me-1"></i> Pilih Email Client
                    </button>
                    <ul class="dropdown-menu w-100">
                        <li><a class="dropdown-item" href="${gmailUrl}" target="_blank"><i class="fab fa-google text-danger"></i> Gmail</a></li>
                        <li><a class="dropdown-item" href="${outlookUrl}" target="_blank"><i class="fab fa-windows text-primary"></i> Outlook</a></li>
                        <li><a class="dropdown-item" href="${yahooUrl}" target="_blank"><i class="fab fa-yahoo text-purple"></i> Yahoo Mail</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="mailto:${data.email}?subject=Re: ${data.subject}"><i class="fas fa-envelope"></i> Email Default (Mailto)</a></li>
                    </ul>
                </div>
            `;
            
            // Ganti tombol balas dengan dropdown (opsional)
            // $('#replyEmail').parent().html(emailOptions);
            
            $('#messageModal').modal('show');
            
            // Mark as read
            $.ajax({
                url: '/admin/administrasi/message/' + id + '/read',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}' }
            });
        }
    });
}
</script>
@endsection