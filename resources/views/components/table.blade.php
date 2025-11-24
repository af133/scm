@props(['headers' => [], 'rows' => [], 'userRole' => 'pegawai', 'konfirmasi' => '', 'fitur' => '', 'idField' => ''])

<div x-data="{
        rows: @js($rows),
        userRole: '{{ $userRole }}',
        idField: '{{ $idField }}',
        showModal: false,
        selectedRow: null,
        selectedStatus: '',
        fitur: '{{ $fitur }}',
        statuses: ['menunggu', 'diproses', 'dikirim', 'selesai'],
        submitStatus() {
            if (!this.selectedRow || !this.selectedStatus) {
                alert('Pilih status terlebih dahulu');
                return;
            }
            fetch(`${this.fitur}/ubah-status/${this.selectedRow[this.idField]}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status_pemesanan: this.selectedStatus })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.selectedRow.status_pemesanan = this.selectedStatus;
                    this.showModal = false;
                } else {
                    alert('Gagal mengubah status');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan');
            });
        }
    }"
    class="bg-white dark:bg-gray-800 shadow-xl rounded-xl overflow-hidden">

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-green-200 dark:divide-green-700">
            <thead class="bg-green-100 dark:bg-green-900/40">
                <tr>
                    @foreach ($headers as $header)
                        <th class="px-6 py-3 text-left text-xs font-semibold text-green-800 uppercase tracking-wider dark:text-green-300">
                            {{ $header }}
                        </th>
                    @endforeach
                        @if ($fitur !='pemesanan')
                            <th class="px-6 py-3 text-center text-xs font-semibold text-green-800 uppercase tracking-wider dark:text-green-300 w-32">
                                Aksi
                            </th>
                        @endif
                </tr>
            </thead>

            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <template x-for="(row, index) in rows" :key="row[idField] || index">
                    <tr class="hover:bg-green-50 dark:hover:bg-gray-700 transition duration-150">
                        {{-- Loop headers --}}
                        <template x-for="header in {{ Js::from($headers) }}" :key="header">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                <template x-if="header.toLowerCase().includes('gambar') || header.toLowerCase().includes('foto')">
                                    <img :src="row.gambar_url" alt="Gambar" class="h-10 w-10 object-cover rounded" />
                                </template>
                                <span x-text="!(header.toLowerCase().includes('gambar') || header.toLowerCase().includes('foto')) ? (row[header.toLowerCase().replace(/ /g,'_')] ?? '-') : ''"></span>
                            </td>
                        </template>

                        {{-- KOLOM AKSI --}}
                        @if ($fitur !='pemesanan')
                            <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                                {{-- Fitur Pemesanan --}}
                                <template x-if="fitur === 'pemesanan'">
                                    <button
                                        @click="showModal = true; selectedRow = row; selectedStatus = row.status_pemesanan;"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-white bg-green-600 hover:bg-green-700">
                                        Ubah Status
                                    </button>
                                </template>

                                {{-- Fitur Konfirmasi --}}
                                @if ($konfirmasi == 'konfirmasi')
                                    <template x-if="row.status_konfirmasi === 'pending'">
                                        <button
                                            @click="
                                                fetch(`{{ $fitur }}/konfirmasi/${row[idField]}`, {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/json',
                                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    },
                                                    body: JSON.stringify({ status_konfirmasi: 'disetujui' })
                                                })
                                                .then(res => res.json())
                                                .then(data => {
                                                    if (data.success) row.status_konfirmasi = data.status_konfirmasi;
                                                    else alert('Gagal update status');
                                                })
                                                .catch(err => { alert('Gagal update status'); console.error(err); });
                                            "
                                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-white bg-green-600 hover:bg-green-700"
                                        >
                                            Konfirmasi
                                        </button>
                                    </template>
                                    @if ($userRole !== 'admin' || $fitur!== 'pemesanan')
                                        
                                    <template x-if="row.status_konfirmasi !== 'pending'">
                                        <span class="text-gray-500 dark:text-gray-400 text-xs italic">Telah disetujui</span>
                                    </template>
                                    @endif
                                @elseif($konfirmasi == 'update')
                                    {{-- Hapus <template>, langsung <a> supaya muncul --}}
                                    <a :href="`{{ route($fitur.'.edit', ['id' => '__ID__']) }}`.replace('__ID__', row[idField])"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-white bg-green-600 hover:bg-green-700">
                                        Update
                                    </a>
                                @endif
                            </td>
                        @endif
                    </tr>
                </template>

                {{-- Empty state --}}
                <template x-if="rows.length === 0">
                    <tr>
                        <td colspan="{{ count($headers) + 1 }}" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                            Tidak ada data yang tersedia.
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</div>
