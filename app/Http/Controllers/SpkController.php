<?php

namespace App\Http\Controllers;

use App\Models\Spk;
use App\Services\ReferenceService;
use App\Services\SpkService;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    public function index(SpkService $spkService)
    {
        $dashboardSpk = $spkService->getDashboardSpk();
        $list = $spkService->getAllSpk();
        return view('spk.index', compact('list', 'dashboardSpk'));
    }

    public function create(SpkService $spkService, ReferenceService $referenceService)
    {
        $noSPK = $spkService->generateNoSPK();
        $status = $referenceService->getAllSpkStatus();
        $kain = $referenceService->getAllSpkNamaKain();
        return view('spk.create', compact('status', 'kain', 'noSPK'));
    }

    public function store(Request $request, SpkService $spkService)
    {
        $data = $request->all();
        $save = $spkService->saveSpk($data);
        if ($save) {
            session()->flash("status_success", "Berhasil menyimpan data");
        } else {
            session()->flash("status_error", "Gagal menyimpan data");
        }
        return redirect("/");
    }

    public function delete(Request $request, SpkService $spkService)
    {
        $id = $request->id;
        if (!$id) {
            session()->flash("status_error", "ID tidak boleh kosong");
            return redirect("/");
        }

        if ($spkService->deleteSpk($id)) {
            session()->flash("status_success", "Berhasil menghapus data");
        } else {
            session()->flash("status_error", "Gagal menghapus data");
        }
        return redirect("/");
    }

    public function ubahStatus(Request $request, SpkService $service)
    {
        try {
            $id = $request->id;
            if (!$id) {
                throw new \Exception("ID tidak boleh kosong");
            }
            $ubahStatus = $service->changeStatus($id);
            if ($ubahStatus) {
                session()->flash("status_success", "Berhasil mengubah status");
            } else {
                session()->flash("status_error", "Gagal mengubah status");
            }
            return redirect("/");
        } catch (\Exception $e) {
            session()->flash("status_error", $e->getMessage());
            return redirect("/");
        }

    }
}
