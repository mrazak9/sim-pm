{{-- 
    Borang Form: NO ANSWER (NA)
    
    Display message for criteria that don't need to be filled
    Used for parent criteria or informational items
    
    Variables:
    - $mapping: BorangMapping object with configuration
    - $nobutir: Criteria number
--}}

@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">

                {{-- Header --}}
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            Butir {{ $nobutir }}
                            <small class="d-block">Informasi</small>
                        </h5>
                    </div>
                </div>

                {{-- Message --}}
                <div class="card">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-info-circle" style="font-size: 3rem; color: #17a2b8;"></i>
                        </div>

                        <h4 class="mb-3">Butir Ini Tidak Perlu Diisi</h4>

                        <p class="text-muted mb-4">
                            Butir <strong>{{ $nobutir }}</strong> adalah butir induk atau informasi yang tidak
                            memerlukan pengisian data.
                        </p>

                        @if ($mapping->c1_label)
                            <div class="alert alert-light border">
                                <strong>Deskripsi:</strong><br>
                                {{ $mapping->c1_label }}
                            </div>
                        @endif

                        <p class="text-muted small">
                            Silakan lanjutkan ke butir berikutnya yang memerlukan pengisian.
                        </p>
                    </div>

                    {{-- Actions --}}
                    <div class="card-footer bg-light">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="javascript:history.back()" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .card-header {
            border-bottom: 2px solid #17a2b8;
        }

        .alert-light {
            background-color: #f8f9fa;
        }
    </style>
@endsection
