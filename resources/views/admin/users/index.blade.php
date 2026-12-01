@extends('layouts.admin')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0" style="font-size: 1.75rem;">Data Users</h2>
        <button type="button" class="btn btn-primary fw-bold px-3" id="btnTambah">Tambah User</button>
    </div>

    <div class="table-responsive">
        <table id="tabelUsers" class="table table-bordered align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Role</th>
                    <th width="90">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah / Edit User --}}
<div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formUser" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="user_id">

                    <div class="mb-3">
                        <label for="f_name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="f_name">
                        <div class="invalid-feedback" id="e_name"></div>
                    </div>
                    <div class="mb-3">
                        <label for="f_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="f_email">
                        <div class="invalid-feedback" id="e_email"></div>
                    </div>
                    <div class="mb-3">
                        <label for="f_password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="f_password" autocomplete="new-password">
                        <div class="form-text" id="hintPassword" style="display:none;">Kosongkan jika password tidak diubah.</div>
                        <div class="invalid-feedback" id="e_password"></div>
                    </div>
                    <div class="mb-3">
                        <label for="f_phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="f_phone">
                        <div class="invalid-feedback" id="e_phone"></div>
                    </div>
                    <div class="mb-3">
                        <label for="f_address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="f_address">
                        <div class="invalid-feedback" id="e_address"></div>
                    </div>
                    <div class="mb-3">
                        <label for="f_role" class="form-label">Role</label>
                        <select class="form-select" id="f_role">
                            <option value="">- Pilih Role -</option>
                            <option value="user">user</option>
                            <option value="admin">admin</option>
                        </select>
                        <div class="invalid-feedback" id="e_role"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const API   = @json(url('/api/users'));
    const TOKEN = @json($token);
    const fields = ['name', 'email', 'password', 'phone', 'address', 'role'];

    const modal = new bootstrap.Modal(document.getElementById('modalUser'));
    let firstLoad = true;

    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 3000
    };

    // Matikan alert bawaan DataTables, error ditampilkan lewat toastr
    $.fn.dataTable.ext.errMode = 'none';

    // Semua request AJAX otomatis membawa Bearer Token (sama seperti di Postman)
    $.ajaxSetup({
        headers: {
            'Authorization': 'Bearer ' + TOKEN,
            'Accept': 'application/json'
        }
    });

    // Escape teks supaya aman dari XSS
    const esc = s => $('<div>').text(s ?? '-').html();

    // ---------- READ ----------
    const tabel = $('#tabelUsers').DataTable({
        ajax: {
            url: API,
            dataSrc: function (json) {
                if (firstLoad) {
                    toastr.success(json.message);
                    firstLoad = false;
                }
                return json.data;
            }
        },
        columns: [
            { data: null, render: (d, t, r, meta) => meta.row + 1 },
            { data: 'name',    render: v => esc(v) },
            { data: 'email',   render: v => esc(v) },
            { data: 'phone',   render: v => esc(v) },
            { data: 'address', render: v => esc(v) },
            { data: 'role',    render: v => esc(v) },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: () =>
                    '<div class="d-grid gap-1">' +
                    '<button type="button" class="btn btn-warning btn-sm btn-edit fw-semibold">Edit</button>' +
                    '<button type="button" class="btn btn-danger btn-sm btn-hapus fw-semibold">Delete</button>' +
                    '</div>'
            }
        ]
    });

    tabel.on('error.dt', function () {
        toastr.error('Gagal memuat data user. Coba refresh halaman.');
    });

    // ---------- Helper form ----------
    function clearErrors() {
        fields.forEach(f => {
            $('#f_' + f).removeClass('is-invalid');
            $('#e_' + f).text('');
        });
    }

    function resetForm() {
        $('#formUser')[0].reset();
        $('#user_id').val('');
        clearErrors();
    }

    // ---------- CREATE (buka modal) ----------
    $('#btnTambah').on('click', function () {
        resetForm();
        $('#modalTitle').text('Tambah User');
        $('#hintPassword').hide();
        modal.show();
    });

    // ---------- UPDATE (buka modal) ----------
    $('#tabelUsers tbody').on('click', '.btn-edit', function () {
        const d = tabel.row($(this).closest('tr')).data();

        resetForm();
        $('#modalTitle').text('Edit User');
        $('#hintPassword').show();

        $('#user_id').val(d.id);
        $('#f_name').val(d.name);
        $('#f_email').val(d.email);
        $('#f_phone').val(d.phone ?? '');
        $('#f_address').val(d.address ?? '');
        $('#f_role').val(d.role ?? '');
        modal.show();
    });

    // ---------- CREATE / UPDATE (simpan) ----------
    $('#formUser').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const id = $('#user_id').val();
        const payload = {};
        fields.forEach(f => payload[f] = $('#f_' + f).val());

        $('#btnSimpan').prop('disabled', true);

        $.ajax({
            url: id ? API + '/' + id : API,
            type: id ? 'PUT' : 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload)
        })
        .done(function (res) {
            modal.hide();
            toastr.success(res.message);
            tabel.ajax.reload(null, false);
        })
        .fail(function (xhr) {
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                $.each(xhr.responseJSON.errors, function (field, msgs) {
                    $('#f_' + field).addClass('is-invalid');
                    $('#e_' + field).text(msgs[0]);
                });
                toastr.error('Periksa kembali isian form.');
            } else {
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan.');
            }
        })
        .always(function () {
            $('#btnSimpan').prop('disabled', false);
        });
    });

    // ---------- DELETE ----------
    $('#tabelUsers tbody').on('click', '.btn-hapus', function () {
        const d = tabel.row($(this).closest('tr')).data();

        if (!confirm('Yakin ingin menghapus user "' + d.name + '"?')) {
            return;
        }

        $.ajax({ url: API + '/' + d.id, type: 'DELETE' })
            .done(function (res) {
                toastr.success(res.message);
                tabel.ajax.reload(null, false);
            })
            .fail(function (xhr) {
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghapus user.');
            });
    });
});
</script>
@endpush