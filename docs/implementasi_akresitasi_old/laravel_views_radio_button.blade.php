{{-- 
    Borang Form: RADIO BUTTON (RB)
    
    Display form with radio button options and pulled data
    Used for criteria with partial data pulling and user selection
    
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
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-10 offset-md-1">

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

                        {{-- Display pulled data with radio button options --}}
                        @if (!empty($pulledData))
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50">No</th>
                                            {{-- Display columns based on mapping labels --}}
                                            @for ($i = 1; $i <= 20; $i++)
                                                @php
                                                    $labelKey = "c{$i}_label";
                                                    $label = $mapping->$labelKey;
                                                @endphp
                                                @if ($label && $i <= 3)
                                                    <th>{{ $label }}</th>
                                                @endif
                                            @endfor
                                            {{-- Radio button options (usually c4, c5, etc) --}}
                                            <th width="200">Pilihan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pulledData as $index => $row)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                {{-- Display pulled data columns --}}
                                                @for ($i = 1; $i <= 3; $i++)
                                                    @php
                                                        $labelKey = "c{$i}_label";
                                                        $label = $mapping->$labelKey;
                                                        $value = $row->{strtolower($label)} ?? ($row->{"c{$i}"} ?? '');
                                                    @endphp
                                                    @if ($label)
                                                        <td>
                                                            <input type="text" class="form-control form-control-sm"
                                                                value="{{ $value }}" readonly>
                                                            <input type="hidden" name="data[c{{ $i }}]"
                                                                value="{{ $value }}">
                                                        </td>
                                                    @endif
                                                @endfor
                                                {{-- Radio button options --}}
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        @for ($i = 4; $i <= 20; $i++)
                                                            @php
                                                                $labelKey = "c{$i}_label";
                                                                $label = $mapping->$labelKey;
                                                            @endphp
                                                            @if ($label)
                                                                <input type="radio" class="btn-check"
                                                                    name="data[c{{ $i }}]"
                                                                    id="option_{{ $index }}_c{{ $i }}"
                                                                    value="{{ $label }}"
                                                                    @if ($data && $data->{"c{$i}"} === $label) checked @endif>
                                                                <label class="btn btn-outline-primary"
                                                                    for="option_{{ $index }}_c{{ $i }}">
                                                                    {{ $label }}
                                                                </label>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Tidak ada data yang dapat ditarik dari database
                            </div>
                        @endif

                        {{-- Additional text fields if needed --}}
                        @for ($i = 1; $i <= 20; $i++)
                            @php
                                $labelKey = "c{$i}_label";
                                $dataKey = "c{$i}";
                                $label = $mapping->$labelKey;
                                $value = $data->$dataKey ?? '';
                            @endphp

                            @if ($label && $i > 3)
                                <div class="form-group mb-3">
                                    <label for="c{{ $i }}" class="form-label">
                                        {{ $label }}
                                    </label>
                                    <input type="text" id="c{{ $i }}" name="data[c{{ $i }}]"
                                        class="form-control" value="{{ $value }}"
                                        placeholder="Masukkan {{ strtolower($label) }}">
                                    <small class="form-text text-muted d-block mt-1">
                                        Kolom: c{{ $i }}
                                    </small>
                                </div>
                            @endif
                        @endfor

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
        .table-hover tbody tr:hover {
            background-color: #f5f5f5;
        }

        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .form-control-sm {
            height: auto;
            padding: 0.25rem 0.5rem;
        }
    </style>
@endsection
