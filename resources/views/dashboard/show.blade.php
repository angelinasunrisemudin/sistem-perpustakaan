<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <div class="row">
            <div class="col-md-3">
                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('img/noprofil.png') }}"
                    alt="Avatar {{ $user->name }}" class="rounded w-100" />
            </div>
            <div class="col-md-9">
                <table class="table table-sm table-borderless mb-0 small">
                    <tbody>
                        <tr>
                            <th class="text-muted fw-medium" style="width: 150px;">Nama Lengkap</th>
                            <td style="width: 10px;">:</td>
                            <td class="fw-bold">{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Email</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Role</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $user->role }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Dibuat Pada</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $user->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Diperbarui Pada</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $user->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('modals')
    @endpush

    @push('scripts')
    @endpush
</x-app>
