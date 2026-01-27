<?php

namespace App\Services;

use App\Repositories\AuPenugasanRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AuPenugasanService
{
    protected $repository;

    public function __construct(AuPenugasanRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllPenugasan($perPage, $search, $periodeaudit)
    {
        return $this->repository->getAllPaginated($perPage, $search, $periodeaudit);
    }

    public function getPenugasanById($id)
    {
        return $this->repository->findById($id);
    }

    public function createPenugasan(array $data)
    {
        try {
            DB::connection('simmutu')->beginTransaction();

            // Handle file upload if exists
            if (isset($data['filesk']) && $data['filesk'] instanceof \Illuminate\Http\UploadedFile) {
                $data['filesk'] = $this->handleFileUpload($data['filesk'], 'penugasan');
            }

            $penugasan = $this->repository->create($data);

            DB::connection('simmutu')->commit();
            return $penugasan;
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Error creating penugasan: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updatePenugasan($id, array $data)
    {
        try {
            DB::connection('simmutu')->beginTransaction();

            $penugasan = $this->repository->findById($id);
            if (!$penugasan) {
                throw new \Exception('Penugasan tidak ditemukan');
            }

            // Handle file upload if exists
            if (isset($data['filesk']) && $data['filesk'] instanceof \Illuminate\Http\UploadedFile) {
                // Delete old file if exists
                if ($penugasan->filesk) {
                    $this->deleteFile($penugasan->filesk);
                }
                $data['filesk'] = $this->handleFileUpload($data['filesk'], 'penugasan');
            }

            $updated = $this->repository->update($id, $data);

            DB::connection('simmutu')->commit();
            return $updated;
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Error updating penugasan: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deletePenugasan($id)
    {
        try {
            DB::connection('simmutu')->beginTransaction();

            $penugasan = $this->repository->findById($id);
            if (!$penugasan) {
                throw new \Exception('Penugasan tidak ditemukan');
            }

            // Delete file if exists
            if ($penugasan->filesk) {
                $this->deleteFile($penugasan->filesk);
            }

            $result = $this->repository->delete($id);

            DB::connection('simmutu')->commit();
            return $result;
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Error deleting penugasan: ' . $e->getMessage());
            throw $e;
        }
    }

    private function handleFileUpload($file, $folder)
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs("public/audit/{$folder}", $filename);
        return str_replace('public/', 'storage/', $path);
    }

    private function deleteFile($filePath)
    {
        $path = str_replace('storage/', 'public/', $filePath);
        if (Storage::exists($path)) {
            Storage::delete($path);
        }
    }
}

