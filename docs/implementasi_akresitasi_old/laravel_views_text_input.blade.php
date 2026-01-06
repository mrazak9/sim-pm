{{-- 
    Borang Form: TEXT BOX / TEXT AREA (TB)
    
    Display form for manual text input
    Used for criteria that require user to manually enter text
    
    Variables:
    - $mapping: BorangMapping object with configuration
    - $data: BorangData object with existing data (if any)
    - $periodebanpt: Accreditation period
    - $kodebanpt: Accreditation edition
    - $kodeunit: Work unit code
    - $nobutir: Criteria number
--}}

@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">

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

                        {{-- Form fields based on mapping labels --}}
                        @for ($i = 1; $i <= 20; $i++)
                            @php
                                $labelKey = "c{$i}_label";
                                $dataKey = "c{$i}";
                                $label = $mapping->$labelKey;
                                $value = $data->$dataKey ?? '';
                            @endphp

                            @if ($label)
                                <div class="form-group mb-3">
                                    <label for="c{{ $i }}" class="form-label">
                                        {{ $label }}
                                    </label>

                                    {{-- Determine field type based on label or content --}}
                                    @if (strlen($label) > 30 || strpos($label, 'Deskripsi') !== false || strpos($label, 'Keterangan') !== false)
                                        {{-- Text Area for longer content --}}
                                        <textarea id="c{{ $i }}" name="data[c{{ $i }}]" class="form-control" rows="4"
                                            placeholder="Masukkan {{ strtolower($label) }}">{{ $value }}</textarea>
                                    @else
                                        {{-- Text Input for shorter content --}}
                                        <input type="text" id="c{{ $i }}" name="data[c{{ $i }}]"
                                            class="form-control" value="{{ $value }}"
                                            placeholder="Masukkan {{ strtolower($label) }}">
                                    @endif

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
                        // Optionally reload or redirect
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
        .form-group label {
            font-weight: 500;
            color: #333;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .card-header {
            border-bottom: 2px solid #0d6efd;
        }

        .card-footer {
            border-top: 1px solid #dee2e6;
        }
    </style>
@endsection
