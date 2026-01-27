<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UsulanDokumen;
use App\Models\DokumenUsulan;
use App\Models\JenisDokumen;
use App\Models\UnitKerja;
use App\Models\ManajemenRepresentatif;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UsulanDokumenController extends Controller
{
    /**
     * Get all usulan dokumen with filters
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = UsulanDokumen::with(['jenisDokumen', 'unitKerja', 'unitTujuan'])
                ->notDeleted();

            // Filter by tipe (internal/eksternal)
            if ($request->has('tipe') && $request->tipe) {
                if ($request->tipe === 'I') {
                    $query->internal();
                } elseif ($request->tipe === 'E') {
                    $query->eksternal();
                }
            }

            // Filter by jenis dokumen
            if ($request->has('kodejnsdoc') && $request->kodejnsdoc) {
                $query->byJenisDokumen($request->kodejnsdoc);
            }

            // Filter by unit
            if ($request->has('kodeunit') && $request->kodeunit) {
                $query->byUnit($request->kodeunit);
            }

            // Filter by status
            if ($request->has('status') && $request->status) {
                match ($request->status) {
                    'pending' => $query->pending(),
                    'approved' => $query->approved(),
                    'rejected' => $query->rejected(),
                    default => null,
                };
            }

            // Filter by jenis perubahan
            if ($request->has('jnsperubahan') && $request->jnsperubahan) {
                $query->where('jnsperubahan', $request->jnsperubahan);
            }

            // Search
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nodoc', 'LIKE', "%{$search}%")
                        ->orWhere('namadoc', 'LIKE', "%{$search}%")
                        ->orWhere('namapemohon', 'LIKE', "%{$search}%");
                });
            }

            $usulan = $query->orderByDesc('tglusulan')
                ->orderByDesc('idusulan')
                ->paginate($request->get('per_page', 15));

            $formattedData = collect($usulan->items())->map(function ($item) {
                return $this->formatUsulanResponse($item);
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'meta' => [
                    'current_page' => $usulan->currentPage(),
                    'last_page' => $usulan->lastPage(),
                    'per_page' => $usulan->perPage(),
                    'total' => $usulan->total(),
                    'from' => $usulan->firstItem(),
                    'to' => $usulan->lastItem(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch usulan dokumen', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data usulan dokumen',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Store new usulan dokumen
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'kodeunit' => 'required|string|max:10',
                'kodeunittujuan' => 'required|string|max:10',
                'kodejnsdoc' => 'required|string|max:5',
                'nodoc' => 'required|string|max:50',
                'namadoc' => 'required|string|max:100',
                'namapemohon' => 'required|string|max:80',
                'tglusulan' => 'required|date',
                'jnsperubahan' => 'required|in:B,R,H',
                'norevisi' => 'nullable|integer|min:0',
                'uraian' => 'nullable|string|max:1000',
            ]);

            $usulan = new UsulanDokumen();
            $usulan->kodeunit = $request->kodeunit;
            $usulan->kodeunittujuan = $request->kodeunittujuan;
            $usulan->kodejnsdoc = $request->kodejnsdoc;
            $usulan->nodoc = $request->nodoc;
            $usulan->namadoc = $request->namadoc;
            $usulan->namapemohon = $request->namapemohon;
            $usulan->tglusulan = $request->tglusulan;
            $usulan->jnsperubahan = $request->jnsperubahan;
            $usulan->norevisi = $request->norevisi ?? 0;
            $usulan->uraian = $request->uraian;
            $usulan->ishapus = 0;
            $usulan->t_username = auth()->user()?->username ?? 'system';
            $usulan->t_ipaddress = $request->ip() ?? '127.0.0.1';
            $usulan->t_updatetime = now()->format('Y-m-d H:i:s');
            $usulan->save();

            // Handle file upload if present
            if ($request->hasFile('file_draft')) {
                $this->handleFileUpload($usulan, $request->file('file_draft'));
            }

            $usulan->load(['jenisDokumen', 'unitKerja', 'unitTujuan']);

            Log::info('Usulan dokumen created', ['idusulan' => $usulan->idusulan]);

            return response()->json([
                'success' => true,
                'message' => 'Usulan dokumen berhasil dibuat',
                'data' => $this->formatUsulanResponse($usulan),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to create usulan dokumen', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat usulan dokumen',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get single usulan dokumen
     */
    public function show(int $id): JsonResponse
    {
        try {
            $usulan = UsulanDokumen::with(['jenisDokumen', 'unitKerja', 'unitTujuan', 'dokumenUsulan'])
                ->where('idusulan', $id)
                ->notDeleted()
                ->first();

            if (!$usulan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usulan dokumen tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $this->formatUsulanResponse($usulan, true),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch usulan dokumen', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data usulan dokumen',
            ], 500);
        }
    }

    /**
     * Update usulan dokumen
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $usulan = UsulanDokumen::where('idusulan', $id)->notDeleted()->first();

            if (!$usulan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usulan dokumen tidak ditemukan',
                ], 404);
            }

            $request->validate([
                'kodeunit' => 'sometimes|string|max:10',
                'kodeunittujuan' => 'sometimes|string|max:10',
                'kodejnsdoc' => 'sometimes|string|max:5',
                'nodoc' => 'sometimes|string|max:50',
                'namadoc' => 'sometimes|string|max:100',
                'namapemohon' => 'sometimes|string|max:80',
                'tglusulan' => 'sometimes|date',
                'jnsperubahan' => 'sometimes|in:B,R,H',
                'norevisi' => 'nullable|integer|min:0',
                'uraian' => 'nullable|string|max:1000',
            ]);

            // Update fields
            $fillable = [
                'kodeunit',
                'kodeunittujuan',
                'kodejnsdoc',
                'nodoc',
                'namadoc',
                'namapemohon',
                'tglusulan',
                'jnsperubahan',
                'norevisi',
                'uraian'
            ];

            foreach ($fillable as $field) {
                if ($request->has($field)) {
                    $usulan->$field = $request->$field;
                }
            }

            // Handle approval status update (only MR/Admin can change)
            if ($request->has('isapprove') && $request->isapprove !== null) {
                $usulan->issetujumr = $request->isapprove ?: null;
                if ($request->isapprove) {
                    $usulan->tglsetujumr = now()->format('Y-m-d');
                    // Set MR info if provided
                    if ($request->has('idmr')) {
                        $usulan->idmr = $request->idmr;
                    }
                    if ($request->has('namamr')) {
                        $usulan->namamr = $request->namamr;
                    } else {
                        $usulan->namamr = auth()->user()?->name ?? auth()->user()?->userdesc;
                    }
                } else {
                    // Reset approval if set to empty (dalam proses)
                    $usulan->tglsetujumr = null;
                }
            }

            $usulan->t_username = auth()->user()?->username ?? 'system';
            $usulan->t_ipaddress = $request->ip() ?? '127.0.0.1';
            $usulan->t_updatetime = now()->format('Y-m-d H:i:s');
            $usulan->save();

            // Handle file upload if present
            if ($request->hasFile('file_draft')) {
                $this->handleFileUpload($usulan, $request->file('file_draft'));
            }

            $usulan->load(['jenisDokumen', 'unitKerja', 'unitTujuan']);

            Log::info('Usulan dokumen updated', ['idusulan' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Usulan dokumen berhasil diupdate',
                'data' => $this->formatUsulanResponse($usulan),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to update usulan dokumen', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate usulan dokumen',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete usulan dokumen (soft delete)
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $usulan = UsulanDokumen::where('idusulan', $id)->notDeleted()->first();

            if (!$usulan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usulan dokumen tidak ditemukan',
                ], 404);
            }

            // Soft delete
            $usulan->ishapus = 1;
            $usulan->t_username = auth()->user()?->username ?? 'system';
            $usulan->t_ipaddress = request()->ip() ?? '127.0.0.1';
            $usulan->t_updatetime = now()->format('Y-m-d H:i:s');
            $usulan->save();

            Log::info('Usulan dokumen deleted', ['idusulan' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Usulan dokumen berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete usulan dokumen', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus usulan dokumen',
            ], 500);
        }
    }

    /**
     * Get jenis dokumen for dropdown
     */
    public function jenisDokumen(Request $request): JsonResponse
    {
        try {
            $query = JenisDokumen::aktif()->orderBy('nourut');

            // Filter by tipe
            if ($request->has('tipe') && $request->tipe) {
                $query->where('tipedoc', $request->tipe);
            }

            $jenisDokumen = $query->get()->map(function ($item) {
                return [
                    'id' => $item->kodejnsdoc,
                    'kode' => $item->kodejnsdoc,
                    'nama' => $item->jnsdoc,
                    'tipe' => $item->tipedoc,
                    'tipe_label' => $item->tipe_label,
                    'format_nodoc' => $item->formatnodoc,
                    'label' => $item->jnsdoc,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $jenisDokumen,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch jenis dokumen', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data jenis dokumen',
            ], 500);
        }
    }

    /**
     * Get statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        try {
            $query = UsulanDokumen::notDeleted();

            // Filter by tipe if provided
            if ($request->has('tipe') && $request->tipe) {
                if ($request->tipe === 'I') {
                    $query->internal();
                } elseif ($request->tipe === 'E') {
                    $query->eksternal();
                }
            }

            $total = (clone $query)->count();
            $pending = (clone $query)->pending()->count();
            $approved = (clone $query)->approved()->count();
            $rejected = (clone $query)->rejected()->count();

            // Count by jenis perubahan
            $baru = (clone $query)->where('jnsperubahan', 'B')->count();
            $revisi = (clone $query)->where('jnsperubahan', 'R')->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'pending' => $pending,
                    'approved' => $approved,
                    'rejected' => $rejected,
                    'by_jenis' => [
                        'baru' => $baru,
                        'revisi' => $revisi,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch statistics', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik',
            ], 500);
        }
    }

    /**
     * Approve usulan dokumen (by MR)
     */
    public function approve(Request $request, int $id): JsonResponse
    {
        try {
            $usulan = UsulanDokumen::where('idusulan', $id)->notDeleted()->first();

            if (!$usulan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usulan dokumen tidak ditemukan',
                ], 404);
            }

            $usulan->issetujumr = '1';
            $usulan->tglsetujumr = now()->format('Y-m-d');
            $usulan->namamr = $request->namamr ?? auth()->user()?->name;
            $usulan->idmr = $request->idmr ?? auth()->user()?->id;
            $usulan->catatanmr = $request->catatan;
            $usulan->t_username = auth()->user()?->username ?? 'system';
            $usulan->t_ipaddress = $request->ip() ?? '127.0.0.1';
            $usulan->t_updatetime = now()->format('Y-m-d H:i:s');
            $usulan->save();

            Log::info('Usulan dokumen approved', ['idusulan' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Usulan dokumen berhasil disetujui',
                'data' => $this->formatUsulanResponse($usulan),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to approve usulan', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyetujui usulan dokumen',
            ], 500);
        }
    }

    /**
     * Reject usulan dokumen (by MR)
     */
    public function reject(Request $request, int $id): JsonResponse
    {
        try {
            $usulan = UsulanDokumen::where('idusulan', $id)->notDeleted()->first();

            if (!$usulan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usulan dokumen tidak ditemukan',
                ], 404);
            }

            $request->validate([
                'catatan' => 'required|string|max:1000',
            ]);

            $usulan->issetujumr = '2';
            $usulan->tglsetujumr = now()->format('Y-m-d');
            $usulan->namamr = $request->namamr ?? auth()->user()?->name;
            $usulan->idmr = $request->idmr ?? auth()->user()?->id;
            $usulan->catatanmr = $request->catatan;
            $usulan->t_username = auth()->user()?->username ?? 'system';
            $usulan->t_ipaddress = $request->ip() ?? '127.0.0.1';
            $usulan->t_updatetime = now()->format('Y-m-d H:i:s');
            $usulan->save();

            Log::info('Usulan dokumen rejected', ['idusulan' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Usulan dokumen berhasil ditolak',
                'data' => $this->formatUsulanResponse($usulan),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to reject usulan', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menolak usulan dokumen',
            ], 500);
        }
    }

    /**
     * Handle file upload
     */
    private function handleFileUpload(UsulanDokumen $usulan, $file): void
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('usulan-dokumen/' . $usulan->idusulan, $filename, 'public');

        // Get next nodokumen
        $maxNo = DokumenUsulan::where('idusulan', $usulan->idusulan)->max('nodokumen') ?? 0;

        $dokumen = new DokumenUsulan();
        $dokumen->nodokumen = $maxNo + 1;
        $dokumen->idusulan = $usulan->idusulan;
        $dokumen->filedokumenusul = $path;
        $dokumen->t_username = auth()->user()?->username ?? 'system';
        $dokumen->t_ipaddress = request()->ip() ?? '127.0.0.1';
        $dokumen->t_updatetime = now()->format('Y-m-d H:i:s');
        $dokumen->save();

        // Update usulan with file reference
        $usulan->fileusulandok = $path;
        $usulan->save();
    }

    /**
     * Format usulan response
     */
    private function formatUsulanResponse(UsulanDokumen $usulan, bool $includeFiles = false): array
    {
        $data = [
            'id' => $usulan->idusulan,
            'idusulan' => $usulan->idusulan,
            'nodoc' => $usulan->nodoc,
            'no_dokumen' => $usulan->nodoc,
            'namadoc' => $usulan->namadoc,
            'nama_dokumen' => $usulan->namadoc,
            'kodeunit' => $usulan->kodeunit,
            'unit_kerja' => $usulan->unitKerja ? [
                'kodeunit' => $usulan->unitKerja->kodeunit,
                'namaunit' => $usulan->unitKerja->namaunit,
            ] : null,
            'kodeunittujuan' => $usulan->kodeunittujuan,
            'unit_tujuan' => $usulan->unitTujuan ? [
                'kodeunit' => $usulan->unitTujuan->kodeunit,
                'namaunit' => $usulan->unitTujuan->namaunit,
            ] : null,
            'kodejnsdoc' => $usulan->kodejnsdoc,
            'jenis_dokumen' => $usulan->jenisDokumen ? [
                'kode' => $usulan->jenisDokumen->kodejnsdoc,
                'nama' => $usulan->jenisDokumen->jnsdoc,
                'tipe' => $usulan->jenisDokumen->tipedoc,
                'tipe_label' => $usulan->jenisDokumen->tipe_label,
            ] : null,
            'tglusulan' => $usulan->tglusulan?->format('Y-m-d'),
            'tanggal_usulan' => $usulan->tglusulan?->format('d/m/Y'),
            'namapemohon' => $usulan->namapemohon,
            'nama_pemohon' => $usulan->namapemohon,
            'jnsperubahan' => $usulan->jnsperubahan,
            'jenis_perubahan' => $usulan->jnsperubahan,
            'jenis_perubahan_label' => $usulan->jenis_perubahan_label,
            'norevisi' => $usulan->norevisi ?? 0,
            'no_revisi' => $usulan->norevisi ?? 0,
            'uraian' => $usulan->uraian,
            'status_approval' => $usulan->status_approval,
            'status_label' => $usulan->status_label,
            'issetujumr' => $usulan->issetujumr,
            'isapprove' => $usulan->issetujumr ?? '',
            'tglsetujumr' => $usulan->tglsetujumr?->format('Y-m-d'),
            'namamr' => $usulan->namamr,
            'catatanmr' => $usulan->catatanmr,
            'fileusulandok' => $usulan->fileusulandok,
            't_updatetime' => $usulan->t_updatetime,
        ];

        if ($includeFiles) {
            $data['dokumen_files'] = $usulan->dokumenUsulan->map(function ($doc) {
                return [
                    'nodokumen' => $doc->nodokumen,
                    'file_path' => $doc->filedokumenusul,
                    'file_name' => $doc->file_name,
                ];
            });
        }

        return $data;
    }

    /**
     * Get list of Manajemen Representatif for dropdown
     */
    public function manajemenRepresentatif(): JsonResponse
    {
        try {
            $mrList = ManajemenRepresentatif::aktif()
                ->orderBy('namalengkap')
                ->get()
                ->map(function ($mr) {
                    return [
                        'id' => $mr->idmr,
                        'idmr' => $mr->idmr,
                        'nama' => $mr->namalengkap,
                        'nip' => $mr->nip_from_nama,
                        'label' => $mr->namalengkap,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $mrList,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch MR list', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data Manajemen Representatif',
            ], 500);
        }
    }

    /**
     * Get unit kerja list for usulan dokumen (from mutu.ms_unit_esa)
     */
    public function unitKerja(): JsonResponse
    {
        try {
            $units = \Illuminate\Support\Facades\DB::connection('simmutu')
                ->table('mutu.ms_unit_esa')
                ->orderBy('namaunit')
                ->get(['kodeunit', 'namaunit']);

            $formattedUnits = $units->map(function ($unit) {
                return [
                    'kodeunit' => $unit->kodeunit,
                    'namaunit' => $unit->namaunit,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedUnits,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch unit kerja for usulan', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data unit kerja',
            ], 500);
        }
    }

    /**
     * Get current user info for form (pemohon & MR check)
     */
    public function currentUserInfo(): JsonResponse
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ], 401);
            }

            // Check if user is MR
            $userNip = $user->username ?? $user->nip ?? null;
            $isMR = false;
            $mrData = null;

            if ($userNip) {
                // Check in iso_mr table
                $mr = ManajemenRepresentatif::aktif()
                    ->where(function ($q) use ($userNip) {
                        $q->where('nip', $userNip)
                            ->orWhere('namalengkap', 'LIKE', $userNip . ' - %');
                    })
                    ->first();

                if ($mr) {
                    $isMR = true;
                    $mrData = [
                        'id' => $mr->idmr,
                        'idmr' => $mr->idmr,
                        'nama' => $mr->namalengkap,
                    ];
                }
            }

            // Check if user has admin role
            $isAdmin = false;
            if ($user instanceof \App\Models\LegacyUser && method_exists($user, 'getMappedRoles')) {
                $roles = $user->getMappedRoles();
                $isAdmin = in_array('admin', $roles) || in_array('A', $roles) || in_array('AUS', $roles);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->userid ?? $user->id,
                        'name' => $user->name ?? $user->userdesc,
                        'username' => $user->username,
                        'nip' => $userNip,
                        'display_name' => $userNip ? ($userNip . ' - ' . ($user->name ?? $user->userdesc)) : ($user->name ?? $user->userdesc),
                    ],
                    'is_mr' => $isMR,
                    'is_admin' => $isAdmin,
                    'mr_data' => $mrData,
                    'can_select_mr' => $isAdmin && !$isMR, // Admin can select MR, but if user is MR, auto-select
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get current user info', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil info user',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

