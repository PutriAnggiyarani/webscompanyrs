<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PatientInsurance;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function searchPatient(Request $request)
    {
        $patient = Patient::where('nik', $request->nik)
                          ->where('tanggal_lahir', $request->tanggal_lahir)
                          ->first();
                          
        if($patient) {
            return response()->json(['status' => 'success', 'data' => $patient]);
        }
        return response()->json(['status' => 'error', 'message' => 'Data pasien tidak ditemukan']);
    }

    public function storeNewPatient(Request $request)
    {
        $patient = new Patient();
        $patient->nik = $request->nik ?? '-';
        $patient->nama_lengkap = $request->nama_lengkap ?? '-';
        $patient->jenis_kelamin = $request->jenis_kelamin ?? 'Laki-laki';
        $patient->no_sim = $request->no_sim;
        $patient->tempat_lahir = $request->tempat_lahir ?? '-';
        $patient->tanggal_lahir = $request->tanggal_lahir ?? date('Y-m-d');
        $patient->agama = $request->agama ?? '-';
        $patient->no_paspor = $request->no_paspor;
        $patient->nama_ibu_kandung = $request->nama_ibu_kandung ?? '-';
        $patient->nama_ayah = $request->nama_ayah ?? '-';
        $patient->kebangsaan = $request->kebangsaan ?? '-';
        $patient->no_rfid = $request->no_rfid;
        $patient->suku = $request->suku ?? '-';
        $patient->golongan_darah = $request->golongan_darah ?? '-';
        $patient->pendidikan = $request->pendidikan ?? '-';
        $patient->pekerjaan = $request->pekerjaan ?? '-';
        $patient->alamat_ktp = $request->alamat_ktp ?? '-';
        $patient->hp_pasien = $request->hp_pasien ?? '-';
        $patient->hp_keluarga = $request->hp_keluarga ?? '-';
        $patient->kelurahan = $request->kelurahan ?? '-';
        $patient->kode_pos = $request->kode_pos ?? '-';
        $patient->email = $request->email;
        $patient->disabilitas = $request->disabilitas ?? '-';
        $patient->status_perkawinan = $request->status_perkawinan ?? '-';
        $patient->alamat_domisili = $request->alamat_domisili ?? '-';
        
        $rm = str_pad(rand(100000, 99999999), 8, '0', STR_PAD_LEFT);
        while(Patient::where('no_rekam_medis', $rm)->exists()) {
            $rm = str_pad(rand(100000, 99999999), 8, '0', STR_PAD_LEFT);
        }
        $patient->no_rekam_medis = $rm;
        $patient->save();

        return response()->json(['status' => 'success', 'data' => $patient]);
    }

    public function updateInsurance(Request $request)
    {
        $patient = Patient::find($request->patient_id);
        if(!$patient) return response()->json(['status' => 'error', 'message' => 'Pasien tidak ditemukan']);

        $insurance = new PatientInsurance();
        $insurance->patient_id = $patient->id;
        $insurance->jenis_nasabah = $request->jenis_nasabah;
        $insurance->nomor_kartu = $request->nomor_kartu;
        $insurance->jatah_kelas = $request->jatah_kelas;
        $insurance->save();

        return response()->json(['status' => 'success', 'data' => $insurance]);
    }

    public function storeRegistration(Request $request)
    {
        $antrean_no = 'A-'.str_pad(rand(1,999), 3, '0', STR_PAD_LEFT);
        
        $reg = new Registration();
        $reg->patient_id = $request->patient_id;
        $reg->tanggal_rencana_berobat = $request->tanggal_rencana_berobat ?? date('Y-m-d');
        $reg->cara_bayar = $request->cara_bayar ?? '-';
        $reg->no_telepon = $request->no_telepon ?? '-';
        $reg->klinik = $request->klinik ?? '-';
        $reg->cara_datang = $request->cara_datang ?? '-';
        $reg->dokter = $request->dokter ?? '-';
        // Add antrean logic if needed, for now just save to field if exists or return it
        $reg->save();

        return response()->json([
            'status' => 'success', 
            'data' => $reg, 
            'antrean' => $antrean_no,
            'reg_id' => $reg->id
        ]);
    }

    public function downloadPDF($id, Request $request)
    {
        $reg = Registration::with('patient')->find($id);
        if(!$reg) return "Pendaftaran tidak ditemukan";

        // Mapping to user template format
        $pendaftaran = (object) [
            'no_rm' => $reg->patient->no_rekam_medis,
            'nama_pasien' => $reg->patient->nama_lengkap,
            'no_antrian' => $request->antrean ?? 'A-000',
            'poli_tujuan' => $reg->klinik,
            'dokter' => $reg->dokter,
            'tanggal_berobat' => $reg->tanggal_rencana_berobat,
            'jam_periksa' => '08:00' // Placeholder
        ];

        $pdf = Pdf::loadView('pdf.registration', compact('pendaftaran'));
        return $pdf->download('Bukti_Registrasi_'.$pendaftaran->no_rm.'.pdf');
    }
}
