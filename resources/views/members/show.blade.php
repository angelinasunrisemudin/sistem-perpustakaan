<div class="row">
    <div class="col-md-3">
        <img src="{{ $member->user?->avatar ? asset('storage/' . $member->user->avatar) : asset('img/noprofil.png') }}"
            alt="Avatar {{ $member->user?->name }}" class="rounded w-100" />
    </div>
    <div class="col-md-9">
        <table class="table table-sm table-borderless mb-0 small">
            <tbody>
                <tr>
                    <th class="text-muted fw-medium" style="width: 160px;">Kode Anggota</th>
                    <td style="width: 10px;">:</td>
                    <td class="fw-bold">{{ $member->member_code }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Nama Lengkap</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->user?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Email</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->user?->email ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">No. Identitas</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->identity_number ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">No. Telepon</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Alamat</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->address ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Tanggal Bergabung</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->join_date?->translatedFormat('d F Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Berlaku Hingga</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->expired_date?->translatedFormat('d F Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Status</th>
                    <td>:</td>
                    <td class="fw-bold">
                        <span class="badge {{ $member->status_badge_class }}">
                            {{ $member->status_label }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Kuota Pinjam</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->max_borrow_quota }} buku</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Dibuat Pada</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Diperbarui Pada</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $member->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
