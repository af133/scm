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
        <table class="min-w-full divide-y divide-amber-200 dark:divide-amber-700">
            <thead class="bg-amber-100 dark:bg-amber-900/40">
                <tr>
                    @foreach ($headers as $header)
                        <th class="px-6 py-3 text-left text-xs font-semibold text-amber-800 uppercase tracking-wider dark:text-amber-300">
                            {{ $header }}
                        </th>
                    @endforeach
                        
                        <th class="px-6 py-3 text-center text-xs font-semibold text-amber-800 uppercase tracking-wider dark:text-amber-300 w-32">
                            Aksi
                        </th>
                </tr>
            </thead>

            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <template x-for="(row, index) in rows" :key="row[idField] || index">
                    <tr class="hover:bg-amber-50 dark:hover:bg-gray-700 transition duration-150">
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
                        <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                            {{-- Fitur Pemesanan --}}
                            <template x-if="fitur === 'pemesanan'">
                                <button
                                    @click="showModal = true; selectedRow = row; selectedStatus = row.status_pemesanan;"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-white bg-amber-600 hover:bg-amber-700">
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
                                   class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-white bg-amber-600 hover:bg-amber-700">
                                    Update
                                </a>
                            @endif
                        </td>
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

    {{-- Modal Pemesanan --}}
    @if ($fitur == "pemesanan")
        <div x-show="showModal" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div @click.away="showModal = false"
                class="bg-white dark:bg-gray-900 rounded-lg shadow-xl p-6 w-80 space-y-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white text-center">Ubah Status Pemesanan</h2>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Pemesanan</label>
                    <select x-model="selectedStatus"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white text-sm">
                        <template x-for="status in statuses" :key="status">
                            <option :value="status" x-text="status.charAt(0).toUpperCase() + status.slice(1)"></option>
                        </template>
                    </select>
                </div>

                <div class="flex justify-end space-x-2 pt-2">
                    <button @click="showModal = false"
                            class="px-3 py-1.5 text-sm rounded-md bg-gray-300 dark:bg-gray-700 dark:text-white hover:bg-gray-400">
                        Batal
                    </button>
                    <button @click="submitStatus()"
                            class="px-3 py-1.5 text-sm rounded-md  bg-amber-600 hover:bg-amber-700 text-white ">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
