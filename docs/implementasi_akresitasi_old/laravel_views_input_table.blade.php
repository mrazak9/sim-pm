{{-- 
    Borang Form: INPUT TABLE (IT)
    
    Display table with pulled data
    Used for criteria that require displaying multiple rows of data
    
    Variables:
    - $mapping: BorangMapping object with configuration
    - $data: BorangData object with existing data (if any)
    - $pulledData: Array of data pulled from external database
    - $periodebanpt: Accreditation period
    - $kodebanpt: Accreditation edition
    - $kodeunit: Work unit code
    - $nobutir: Criteria number
--}}

@extends('layouts.app')

@section('content')
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">

                {{-- Header --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            Pengisian Butir {{ $nobutir }}
                            <small class="d-block">{{ $mapping->c1_label ?? 'Kriteria Akreditasi' }}</small>
                        </h5>
                    </div>
                </div>

                {{-- Form --}}
                <form id="borangForm" class="card">
                    <div class="card-body">

                        {{-- Hidden fields --}}
                        <input type="hidden" name="periodebanpt" value="{{ $periodebanpt }}">
                        <input type="hidden" name="kodebanpt" value="{{ $kodebanpt }}">
                        <input type="hidden" name="kodeunit" value="{{ $kodeunit }}">
                        <input type="hidden" name="nobutir" value="{{ $nobutir }}">

                        {{-- Display pulled data in table format --}}
                        @if (!empty($pulledData))
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50">No</th>
                                            {{-- Display all columns based on mapping labels --}}
                                            @for ($i = 1; $i <= 20; $i++)
                                                @php
                                                    $labelKey = "c{$i}_label";
                                                    $label = $mapping->$labelKey;
                                                @endphp
                                                @if ($label)
                                                    <th>{{ $label }}</th>
                                                @endif
                                            @endfor
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pulledData as $index => $row)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                {{-- Display data columns --}}
                                                @for ($i = 1; $i <= 20; $i++)
                                                    @php
                                                        $labelKey = "c{$i}_label";
                                                        $label = $mapping->$labelKey;

                                                        // Try to get value from row object
                                                        $value = '';
                                                        if ($label) {
                                                            // Try different possible column names
                                                            $columnName = strtolower(str_replace(' ', '_', $label));
                                                            $value = $row->$columnName ?? ($row->{"c{$i}"} ?? '');
                                                        }
                                                    @endphp
                                                    @if ($label)
                                                        <td>
                                                            <input type="text" class="form-control form-control-sm"
                                                                value="{{ $value }}" readonly>
                                                        </td>
                                                    @endif
                                                @endfor
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Summary --}}
                            <div class="alert alert-info mt-3">
                                <strong>Total Data:</strong> {{ count($pulledData) }} baris
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Tidak ada data yang dapat ditarik dari database
                            </div>
                        @endif

                        {{-- Additional notes or comments field --}}
                        <div class="form-group mt-4">
                            <label for="notes" class="form-label">
                                Catatan / Keterangan Tambahan
                            </label>
                            <textarea id="notes" name="data[c20]" class="form-control" rows="3"
                                placeholder="Masukkan catatan atau keterangan tambahan jika diperlukan">{{ $data->c20 ?? '' }}</textarea>
                            <small class="form-text text-muted d-block mt-1">
                                Kolom: c20 (Opsional)
                            </small>
                        </div>

                    </div>

                    {{-- Form Actions --}}
                    <div class="card-footer bg-light">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                            <a href="javascript:history.back()" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        document.getElementById('borangForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {
                periodebanpt: formData.get('periodebanpt'),
                kodebanpt: formData.get('kodebanpt'),
                kodeunit: formData.get('kodeunit'),
                nobutir: formData.get('nobutir'),
                data: {}
            };

            // Collect all data columns
            for (let i = 1; i <= 20; i++) {
                const key = `c${i}`;
                const value = formData.get(`data[${key}]`);
                if (value) {
                    data.data[key] = value;
                }
            }

            // Send to server
            fetch('{{ route('api.borang.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert('Data berhasil disimpan');
                    } else {
                        alert('Error: ' + result.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menyimpan data');
                });
        });
    </script>

    <style>
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.075);
        }

        .form-control-sm {
            height: auto;
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }

        thead {
            position: sticky;
            top: 0;
            z-index: 10;
        }
    </style>
@endsection
