@extends('layouts.app')

@section('title', 'Pendaftaran Pasien Online - RS Dr. M. Yasin Bone')

@push('styles')
<style>
    /* Registration Container */
    .registration-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 5%;
    }

    .page-title-center {
        text-align: center;
        margin-bottom: 50px;
    }

    .page-title-center .icon-box {
        width: 70px;
        height: 70px;
        background: rgba(81, 177, 52, 0.1);
        color: var(--primary-color);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 20px;
    }

    .page-title-center h1 {
        font-size: 2rem;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .page-title-center p {
        color: var(--text-light);
        font-size: 1.1rem;
    }

    /* Cards */
    .card-option {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 40px;
        box-shadow: var(--shadow-md);
        border: 1px solid #eee;
        text-align: center;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .card-option:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }

    .card-option .icon-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin: 0 auto 25px;
        color: var(--white);
        background: var(--primary-color);
        box-shadow: 0 10px 20px rgba(81, 177, 52, 0.3);
    }

    .card-option h2 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        color: var(--text-dark);
    }

    .card-option p.desc {
        color: var(--text-light);
        font-size: 1rem;
        margin-bottom: 30px;
        line-height: 1.6;
        flex-grow: 1;
    }

    .checklist {
        text-align: left;
        margin-bottom: 30px;
    }

    .checklist li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 15px;
        font-size: 0.95rem;
        color: var(--text-dark);
    }

    .checklist li i { 
        color: var(--primary-color); 
        margin-top: 3px;
    }

    .info-box {
        text-align: left;
        padding: 20px;
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        margin-bottom: 30px;
        background: rgba(81, 177, 52, 0.05);
        border: 1px solid rgba(81, 177, 52, 0.2);
    }

    .info-box strong {
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        font-size: 1rem;
    }

    .info-box ul {
        padding-left: 25px;
        color: var(--text-dark);
    }

    .info-box ul li {
        margin-bottom: 5px;
    }

    .alert-warning {
        background: #fffbeb;
        border: 1px solid #fde68a;
        padding: 25px;
        border-radius: var(--radius-md);
        display: flex;
        gap: 20px;
        margin-top: 40px;
    }

    .alert-warning .icon {
        width: 50px;
        height: 50px;
        background: #f59e0b;
        color: var(--white);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .alert-warning h4 {
        color: #b45309;
        margin-bottom: 10px;
        font-size: 1.2rem;
    }

    .alert-warning ul {
        padding-left: 20px;
        color: #92400e;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    /* Form UI Container */
    .form-container {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        margin-bottom: 40px;
        border: 1px solid #eee;
    }

    .form-header {
        background: var(--primary-color);
        color: var(--white);
        padding: 25px 40px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .form-header .icon {
        width: 50px;
        height: 50px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .form-header h2 { font-size: 1.4rem; margin: 0; text-transform: uppercase; letter-spacing: 1px;}
    .form-header p { font-size: 0.95rem; margin: 0; opacity: 0.9; margin-top: 5px;}

    .form-body {
        padding: 40px;
    }

    .section-divider {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 40px 0 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .section-divider:first-child {
        margin-top: 0;
    }

    .section-divider .icon {
        width: 45px;
        height: 45px;
        background: rgba(81, 177, 52, 0.1);
        color: var(--primary-color);
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .section-divider h3 {
        font-size: 1.2rem;
        color: var(--text-dark);
        margin: 0 0 5px;
    }

    .section-divider p {
        font-size: 0.9rem;
        color: var(--text-light);
        margin: 0;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 25px;
    }
    
    .form-row-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 25px;
        margin-bottom: 25px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .form-label span.req { color: #e74c3c; }

    .form-control {
        padding: 12px 18px;
        border: 2px solid #eee;
        border-radius: var(--radius-sm);
        font-size: 0.95rem;
        color: var(--text-dark);
        font-family: inherit;
        background: #fafafa;
        transition: var(--transition);
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(81, 177, 52, 0.1);
    }

    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #eee;
    }

    .d-none { display: none !important; }

    /* Doctor Card Radio */
    .doctor-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .doctor-card {
        border: 2px solid #eee;
        border-radius: var(--radius-md);
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 20px;
        cursor: pointer;
        transition: var(--transition);
        background: var(--white);
    }

    .doctor-card:hover {
        border-color: var(--primary-color);
        background: rgba(81, 177, 52, 0.02);
    }

    .doctor-card input[type="radio"] {
        margin-top: 5px;
        transform: scale(1.2);
        accent-color: var(--primary-color);
    }

    .doctor-info h4 { margin: 0 0 8px; font-size: 1.1rem; color: var(--text-dark); }
    .doctor-info p { margin: 0 0 5px; font-size: 0.95rem; color: var(--text-light); display: flex; align-items: center; gap: 10px;}
    .doctor-info p i { width: 20px; color: var(--primary-color); text-align: center; }

    /* Header Navigation for Form Steps */
    .step-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
        background: var(--white);
        padding: 20px;
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        border: 1px solid #eee;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--text-dark);
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        padding: 10px 20px;
        border-radius: 50px;
        background: #f8fafc;
        border: 1px solid #eee;
    }

    .back-btn:hover {
        background: #eee;
        color: var(--primary-color);
    }

    .step-title {
        text-align: right;
    }

    .step-title h3 {
        margin: 0 0 5px;
        font-size: 1.2rem;
        color: var(--primary-color);
    }

    .step-title p {
        margin: 0;
        font-size: 0.9rem;
        color: var(--text-light);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-grid-2, .form-row, .form-row-3 {
            grid-template-columns: 1fr;
        }
        .form-header {
            flex-direction: column;
            text-align: center;
            padding: 20px;
        }
        .form-body {
            padding: 20px;
        }
        .step-nav {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        .step-title {
            text-align: center;
        }
        .alert-warning {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

<div class="registration-container">

    <!-- Step Navigation (Shown inside form steps) -->
    <div id="step-nav" class="step-nav d-none">
        <a href="javascript:void(0)" class="back-btn" onclick="goToStep(1)">
            <i class="fas fa-arrow-left"></i> Kembali ke Pilihan
        </a>
        <div class="step-title">
            <h3 id="header-title">Pendaftaran Rawat Jalan</h3>
            <p id="header-subtitle">Lengkapi data pasien</p>
        </div>
    </div>

    <!-- STEP 1: Pilih Jenis Pendaftaran -->
    <div id="step-1">
        <div class="page-title-center">
            <div class="icon-box"><i class="fas fa-laptop-medical"></i></div>
            <h1>Pilih Jenis Pendaftaran</h1>
            <p>Silakan pilih jenis pendaftaran sesuai dengan status Anda sebagai pasien di RS Dr. M. Yasin Bone</p>
        </div>

        <div class="grid-2" style="margin-bottom: 40px;">
            <!-- Pasien Baru -->
            <div class="card-option">
                <div class="icon-circle"><i class="fas fa-user-plus"></i></div>
                <h2>Pasien Baru</h2>
                <p class="desc">Untuk pasien yang pertama kali berobat di rumah sakit ini dan belum terdaftar dalam sistem.</p>
                
                <ul class="checklist">
                    <li><i class="fas fa-check-circle"></i> Belum memiliki nomor rekam medis</li>
                    <li><i class="fas fa-check-circle"></i> Perlu mengisi data identitas lengkap</li>
                    <li><i class="fas fa-check-circle"></i> Waktu proses &plusmn;10 menit</li>
                </ul>

                <div class="info-box">
                    <strong><i class="fas fa-clipboard-list"></i> Dokumen yang disiapkan:</strong>
                    <ul>
                        <li>KTP / SIM / Paspor (Asli)</li>
                        <li>Kartu BPJS (Jika menggunakan BPJS)</li>
                        <li>Surat Rujukan (Jika rujukan dari faskes lain)</li>
                    </ul>
                </div>

                <button class="btn-primary" style="width: 100%; justify-content: center;" onclick="goToStep(2)">
                    Lanjutkan Pendaftaran <i class="fas fa-arrow-right"></i>
                </button>
            </div>

            <!-- Pasien Lama -->
            <div class="card-option">
                <div class="icon-circle" style="background: var(--text-dark);"><i class="fas fa-user-check"></i></div>
                <h2>Pasien Lama</h2>
                <p class="desc">Untuk pasien yang sudah pernah berobat di rumah sakit ini dan memiliki kartu rekam medis.</p>
                
                <ul class="checklist">
                    <li><i class="fas fa-check-circle"></i> Sudah memiliki nomor rekam medis</li>
                    <li><i class="fas fa-check-circle"></i> Data identitas sudah tersimpan di sistem</li>
                    <li><i class="fas fa-check-circle"></i> Proses lebih cepat &plusmn;5 menit</li>
                </ul>

                <div class="info-box">
                    <strong><i class="fas fa-id-card"></i> Yang perlu dibawa saat kunjungan:</strong>
                    <ul>
                        <li>Nomor Rekam Medis / Kartu Berobat</li>
                        <li>KTP / Identitas Diri Asli</li>
                        <li>Kartu BPJS (Khusus Pasien BPJS)</li>
                    </ul>
                </div>

                <button class="btn-primary" style="width: 100%; justify-content: center; background: var(--text-dark);" onclick="goToStep(4)">
                    Lanjutkan Pendaftaran <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <div class="alert-warning">
            <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <h4>Perhatian Penting!</h4>
                <ul>
                    <li>Pastikan Anda memilih jenis pendaftaran yang tepat sesuai status kepesertaan Anda.</li>
                    <li>Jika tidak yakin dengan nomor rekam medis, silakan hubungi Call Center My Jempol.</li>
                    <li>Pendaftaran online dapat dilakukan maksimal H-1 sebelum kunjungan.</li>
                    <li>Harap datang 30 menit sebelum jadwal praktik dokter untuk konfirmasi kehadiran.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- STEP 2: Input Data Pasien Baru -->
    <div id="step-2" class="d-none">
        <div class="form-container">
            <div class="form-header">
                <div class="icon"><i class="fas fa-user-edit"></i></div>
                <div>
                    <h2>Input Data Pasien Baru</h2>
                    <p>Isi formulir pendaftaran dengan data identitas diri yang valid</p>
                </div>
            </div>

            <div class="form-body">
                <!-- Identitas Dasar -->
                <div class="section-divider">
                    <div class="icon"><i class="fas fa-id-card"></i></div>
                    <div>
                        <h3>Identitas Dasar</h3>
                        <p>Informasi identitas utama pasien</p>
                    </div>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label class="form-label">No NIK <span class="req">*</span></label>
                        <input type="text" id="p_nik" class="form-control" placeholder="16 digit NIK">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" id="p_nama" class="form-control" placeholder="Nama Lengkap Sesuai KTP">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin <span class="req">*</span></label>
                        <select id="p_jk" class="form-control">
                            <option value="">Pilih Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- Data Kelahiran & Agama -->
                <div class="section-divider">
                    <div class="icon"><i class="far fa-calendar-alt"></i></div>
                    <div>
                        <h3>Data Kelahiran & Agama</h3>
                        <p>Informasi tempat, tanggal lahir dan keyakinan</p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tempat Lahir <span class="req">*</span></label>
                        <input type="text" id="p_tempat_lahir" class="form-control" placeholder="Kota/Kabupaten Lahir">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Lahir <span class="req">*</span></label>
                        <input type="date" id="p_tanggal_lahir" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Agama <span class="req">*</span></label>
                        <select id="p_agama" class="form-control">
                            <option value="">Pilih Agama</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No SIM (Opsional)</label>
                        <input type="text" id="p_sim" class="form-control" placeholder="Nomor SIM">
                    </div>
                </div>

                <!-- Data Keluarga -->
                <div class="section-divider">
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <div>
                        <h3>Data Keluarga</h3>
                        <p>Informasi orang tua dan kebangsaan</p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nama Ibu Kandung <span class="req">*</span></label>
                        <input type="text" id="p_ibu" class="form-control" placeholder="Nama Ibu Kandung">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Ayah <span class="req">*</span></label>
                        <input type="text" id="p_ayah" class="form-control" placeholder="Nama Ayah Kandung">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kebangsaan <span class="req">*</span></label>
                        <select id="p_kebangsaan" class="form-control">
                            <option value="">Pilih Kebangsaan</option>
                            <option value="WNI">WNI</option>
                            <option value="WNA">WNA</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Suku (Opsional)</label>
                        <input type="text" id="p_suku" class="form-control" placeholder="Masukkan nama suku">
                    </div>
                </div>

                <!-- Alamat & Kontak -->
                <div class="section-divider">
                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h3>Alamat & Kontak</h3>
                        <p>Informasi alamat dan nomor yang bisa dihubungi</p>
                    </div>
                </div>

                <div class="form-row" style="grid-template-columns: 1fr;">
                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap Sesuai KTP <span class="req">*</span></label>
                        <textarea id="p_alamat" class="form-control" rows="3" placeholder="Alamat lengkap, RT/RW, Kelurahan, Kecamatan..."></textarea>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">No. HP / WhatsApp Pasien <span class="req">*</span></label>
                        <input type="text" id="p_hp" class="form-control" placeholder="Contoh: 081234567890">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. HP Keluarga (Darurat) <span class="req">*</span></label>
                        <input type="text" id="p_hp_kel" class="form-control" placeholder="Nomor HP keluarga dekat">
                    </div>
                </div>

                <div class="form-footer">
                    <button class="btn-outline" onclick="goToStep(1)">Batal</button>
                    <button id="btn_save_patient_info" class="btn-primary" onclick="submitPatientInfo()"><i class="fas fa-save"></i> Simpan & Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- STEP 3: Tambah Nasabah -->
    <div id="step-3" class="d-none">
        <div class="form-container" style="max-width: 800px; margin: 0 auto;">
            <div class="form-header">
                <div class="icon"><i class="fas fa-credit-card"></i></div>
                <div>
                    <h2>Data Kepesertaan Nasabah</h2>
                    <p>Lengkapi informasi asuransi atau penjaminan pasien</p>
                </div>
            </div>

            <div class="form-body">
                <div class="section-divider" style="margin-top: 0;">
                    <div class="icon"><i class="fas fa-file-invoice"></i></div>
                    <div>
                        <h3>Informasi Pasien</h3>
                        <p style="color:var(--text-dark); margin-top:5px;">Nomor Rekam Medis Anda telah di-generate:</p>
                        <h4 id="display_rm" style="color:var(--primary-color); font-size:2.2rem; margin:10px 0; font-weight: 800;">-- GENERATING --</h4>
                        <p style="color:#e74c3c; font-size:0.9rem; font-weight:600;"><i class="fas fa-exclamation-circle"></i> Harap simpan atau screenshot nomor ini untuk pendaftaran berikutnya.</p>
                    </div>
                </div>

                <div class="section-divider">
                    <div class="icon"><i class="fas fa-id-badge"></i></div>
                    <div>
                        <h3>Informasi Kepesertaan</h3>
                        <p>Pilih metode pembayaran (Umum / BPJS)</p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Jenis Nasabah / Penjamin <span class="req">*</span></label>
                        <select id="p_nasabah" class="form-control">
                            <option value="">-- Pilih Penjamin --</option>
                            <option value="UMUM / PRIBADI">UMUM / PRIBADI</option>
                            <option value="BPJS KESEHATAN">BPJS KESEHATAN</option>
                            <option value="ASURANSI LAINNYA">ASURANSI LAINNYA</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Kartu Kepesertaan</label>
                        <input type="text" id="p_no_kartu" class="form-control" placeholder="13 Digit Kartu BPJS (Jika BPJS)">
                        <small style="color:var(--text-light); margin-top:5px;">Kosongkan jika pasien Umum</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Jatah Kelas <span class="req">*</span></label>
                        <select id="p_kelas" class="form-control">
                            <option value="">-- Pilih Jatah Kelas --</option>
                            <option value="Kelas 1">Kelas 1</option>
                            <option value="Kelas 2">Kelas 2</option>
                            <option value="Kelas 3">Kelas 3</option>
                            <option value="VIP / VVIP">VIP / VVIP</option>
                        </select>
                    </div>
                </div>

                <div class="info-box">
                    <strong><i class="fas fa-lightbulb"></i> Informasi Penting:</strong>
                    <ul>
                        <li>Pastikan data kepesertaan dimasukkan dengan benar untuk keperluan klaim.</li>
                        <li>Bagi pasien Umum, silakan pilih penjamin "UMUM" dan kosongkan isian Nomor Kartu.</li>
                        <li>Jatah kelas perawatan disesuaikan dengan jenis kepesertaan pasien di BPJS/Asuransi.</li>
                    </ul>
                </div>

                <div class="form-footer" style="justify-content: center;">
                    <button id="btn_save_insurance" class="btn-primary" style="padding: 15px 40px; font-size: 1.1rem;" onclick="submitInsuranceInfo()"><i class="fas fa-check-circle"></i> Simpan Kepesertaan & Lanjut Pilih Poli</button>
                </div>
            </div>
        </div>
    </div>

    <!-- STEP 4: Pendaftaran Poliklinik -->
    <div id="step-4" class="d-none">
        
        <!-- Cari Pasien Card (Untuk Step 4 - Pasien Lama) -->
        <div id="search_card" class="form-container">
            <div class="form-body">
                <div style="display:flex; gap:20px; align-items:center; margin-bottom: 30px;">
                    <div style="width:60px; height:60px; background:rgba(81, 177, 52, 0.1); border-radius:var(--radius-md); display:flex; align-items:center; justify-content:center; color:var(--primary-color); font-size:1.8rem;">
                        <i class="fas fa-search"></i>
                    </div>
                    <div>
                        <h3 style="margin:0 0 5px; font-size:1.4rem; color:var(--text-dark);">Cari Data Pasien</h3>
                        <p style="margin:0; color:var(--text-light); font-size:1rem;">Masukkan data NIK Anda untuk verifikasi identitas</p>
                    </div>
                </div>

                <div class="form-row-3" style="align-items:end;">
                    <div class="form-group">
                        <label class="form-label">Tanggal Lahir <span class="req">*</span></label>
                        <input type="date" id="search_dob" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIK (Nomor Induk Kependudukan) <span class="req">*</span></label>
                        <input type="text" id="search_nik" class="form-control" placeholder="16 Digit NIK Sesuai KTP">
                    </div>
                    <div class="form-group">
                        <button id="btn_search" class="btn-primary" style="height: 47px; width:100%; justify-content:center;" onclick="searchPatient()"><i class="fas fa-search"></i> Temukan Data</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Pasien Ditemukan -->
        <div id="data-pasien-result" class="d-none">
            <div class="form-container" style="border: 2px solid var(--primary-color);">
                <div class="form-header">
                    <div class="icon"><i class="fas fa-check-double"></i></div>
                    <div>
                        <h2>Data Pasien Terverifikasi</h2>
                        <p>Pastikan data di bawah ini adalah benar milik Anda</p>
                    </div>
                </div>
                
                <div class="form-body" style="background:#fafafa;">
                    <div class="form-row-3">
                        <div>
                            <p style="font-size:0.8rem; color:var(--text-light); margin:0 0 5px; font-weight:600;">NO. REKAM MEDIS</p>
                            <h4 id="res_rm" style="margin:0; font-size:1.2rem; color:var(--primary-color);">--</h4>
                        </div>
                        <div>
                            <p style="font-size:0.8rem; color:var(--text-light); margin:0 0 5px; font-weight:600;">NAMA LENGKAP</p>
                            <h4 id="res_nama" style="margin:0; font-size:1.1rem; color:var(--text-dark);">--</h4>
                        </div>
                        <div>
                            <p style="font-size:0.8rem; color:var(--text-light); margin:0 0 5px; font-weight:600;">NIK</p>
                            <h4 id="res_nik" style="margin:0; font-size:1.1rem; color:var(--text-dark);">--</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Pendaftaran Rawat Jalan -->
            <div class="form-container">
                <div class="form-header">
                    <div class="icon"><i class="fas fa-stethoscope"></i></div>
                    <div>
                        <h2>Pendaftaran Rawat Jalan</h2>
                        <p>Pilih klinik dan dokter tujuan Anda</p>
                    </div>
                </div>
                
                <div class="form-body">
                    <input type="hidden" id="final_patient_id">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Tanggal Rencana Berobat <span class="req">*</span></label>
                            <input type="date" id="reg_date" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Cara Bayar <span class="req">*</span></label>
                            <select id="reg_bayar" class="form-control">
                                <option value="UMUM">UMUM</option>
                                <option value="BPJS KESEHATAN">BPJS KESEHATAN</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Klinik Tujuan <span class="req">*</span></label>
                            <select id="reg_klinik" class="form-control">
                                <option value="">-- Pilih Klinik / Poli --</option>
                                <option value="KLINIK PENYAKIT DALAM (INTERNA)">KLINIK PENYAKIT DALAM (INTERNA)</option>
                                <option value="KLINIK ANAK">KLINIK ANAK</option>
                                <option value="KLINIK KANDUNGAN (OBGYN)">KLINIK KANDUNGAN (OBGYN)</option>
                                <option value="KLINIK BEDAH UMUM">KLINIK BEDAH UMUM</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Cara Datang <span class="req">*</span></label>
                            <select id="reg_datang" class="form-control">
                                <option value="Datang Sendiri">Datang Sendiri</option>
                                <option value="Rujukan Puskesmas/Klinik">Rujukan Puskesmas/Klinik</option>
                                <option value="Rujukan RS Lain">Rujukan RS Lain</option>
                            </select>
                        </div>
                    </div>

                    <div class="section-divider">
                        <div class="icon"><i class="fas fa-user-md"></i></div>
                        <div>
                            <h3>Pilih Dokter Spesialis</h3>
                            <p>Tersedia jadwal dokter berdasarkan tanggal yang Anda pilih</p>
                        </div>
                    </div>

                    <div class="doctor-list">
                        <!-- Doctor 1 -->
                        <label class="doctor-card">
                            <input type="radio" name="doctor" value="Mayor Ckm dr. Ade Toni Feri Heryanto, Sp.PD." checked>
                            <div class="doctor-info">
                                <h4>Mayor Ckm dr. Ade Toni Feri Heryanto, Sp.PD., MMRS., CHMP.</h4>
                                <p><i class="fas fa-clinic-medical"></i> KLINIK PENYAKIT DALAM</p>
                                <p><i class="far fa-calendar-alt"></i> Hari Senin - Rabu</p>
                                <p><i class="far fa-clock"></i> Jam Praktik: 08:00 - 14:00 WITA</p>
                                <p><i class="fas fa-users"></i> Sisa Kuota Antrean: <strong style="color: var(--primary-color);">45 Pasien</strong></p>
                            </div>
                        </label>

                        <!-- Doctor 2 -->
                        <label class="doctor-card">
                            <input type="radio" name="doctor" value="dr. Andi Oddang, Sp.PD">
                            <div class="doctor-info">
                                <h4>dr. Andi Oddang, Sp.PD</h4>
                                <p><i class="fas fa-clinic-medical"></i> KLINIK PENYAKIT DALAM</p>
                                <p><i class="far fa-calendar-alt"></i> Hari Senin - Kamis</p>
                                <p><i class="far fa-clock"></i> Jam Praktik: 08:00 - 15:00 WITA</p>
                                <p><i class="fas fa-users"></i> Sisa Kuota Antrean: <strong style="color: var(--primary-color);">100 Pasien</strong></p>
                            </div>
                        </label>
                    </div>

                    <div class="form-footer">
                        <button id="btn_submit_reg" class="btn-primary" style="padding:15px 40px; font-size: 1.1rem;" onclick="submitRegistration()"><i class="fas fa-check-double"></i> Selesaikan Pendaftaran</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STEP 5: Success Page -->
    <div id="step-5" class="d-none">
        <div class="page-title-center">
            <div class="icon-box" style="background:#51B134; color:white;"><i class="fas fa-check-circle"></i></div>
            <h1>Pendaftaran Berhasil!</h1>
            <p>Data pendaftaran Anda telah berhasil disimpan dalam sistem kami.</p>
        </div>

        <div class="form-container" style="max-width: 600px; margin: 0 auto; text-align: center; border: 2px dashed var(--primary-color);">
            <div class="form-body">
                <p style="font-weight: 600; color: var(--text-light); text-transform: uppercase; letter-spacing: 2px;">Nomor Antrean Anda</p>
                <h2 id="final_antrean" style="font-size: 4rem; color: var(--primary-color); margin: 10px 0;">A-000</h2>
                <div style="background:#f8fafc; padding:20px; border-radius:12px; margin-top:20px; text-align: left;">
                    <p style="margin-bottom:8px;"><strong>Pasien:</strong> <span id="final_nama">--</span></p>
                    <p style="margin-bottom:8px;"><strong>RM:</strong> <span id="final_rm">--</span></p>
                    <p style="margin-bottom:8px;"><strong>Klinik:</strong> <span id="final_klinik">--</span></p>
                    <p style="margin-bottom:8px;"><strong>Jadwal:</strong> <span id="final_jadwal">--</span></p>
                </div>
                <p style="color:#e74c3c; font-weight:600; margin-top:20px;"><i class="fas fa-clock"></i> Harap datang 30 menit sebelum pelayanan dimulai.</p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button class="btn-primary" onclick="downloadRegistrationPDF()"><i class="fas fa-file-pdf"></i> Download Bukti PDF</button>
            <a href="{{ route('home') }}" class="btn-outline" style="margin-left: 10px;">Kembali ke Beranda</a>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let currentRegId = null;
    let currentAntrean = '';

    function goToStep(step) {
        // Hide all steps
        document.getElementById('step-1').classList.add('d-none');
        document.getElementById('step-2').classList.add('d-none');
        document.getElementById('step-3').classList.add('d-none');
        document.getElementById('step-4').classList.add('d-none');
        document.getElementById('step-5').classList.add('d-none');

        // Show target step
        document.getElementById('step-' + step).classList.remove('d-none');

        // Manage Header Navigation
        const stepNav = document.getElementById('step-nav');
        if(step === 1 || step === 5) {
            stepNav.classList.add('d-none');
        } else {
            stepNav.classList.remove('d-none');
            
            let title = 'Pendaftaran Rawat Jalan';
            let subtitle = 'Lengkapi data pasien';

            if(step === 2) {
                title = 'Input Data Pasien Baru';
                subtitle = 'Lengkapi formulir dengan data identitas diri yang valid';
            } else if(step === 3) {
                title = 'Data Kepesertaan';
                subtitle = 'Lengkapi informasi penjaminan / asuransi pasien';
            } else if(step === 4) {
                title = 'Pendaftaran Poliklinik';
                subtitle = 'Verifikasi rekam medis and pilih poliklinik tujuan';
            }

            document.getElementById('header-title').innerText = title;
            document.getElementById('header-subtitle').innerText = subtitle;
        }
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // API: Search Patient
    async function searchPatient() {
        const dob = document.getElementById('search_dob').value;
        const nik = document.getElementById('search_nik').value;
        const btn = document.getElementById('btn_search');

        if(!dob || !nik) {
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap',
                text: 'Silakan isi tanggal lahir dan NIK Anda',
                confirmButtonColor: '#51B134'
            });
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari...';

        try {
            const response = await fetch('/api/patient/search', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ tanggal_lahir: dob, nik: nik })
            });

            const result = await response.json();

            if(result.status === 'success') {
                const data = result.data;
                
                Swal.fire({
                    icon: 'success',
                    title: 'Data Ditemukan',
                    text: 'Halo ' + data.nama_lengkap + ', silakan periksa data Anda.',
                    timer: 2000,
                    showConfirmButton: false
                });

                document.getElementById('res_rm').innerText = data.no_rekam_medis;
                document.getElementById('res_nama').innerText = data.nama_lengkap;
                document.getElementById('res_nik').innerText = data.nik;
                document.getElementById('final_patient_id').value = data.id;
                
                // Prefill some registration fields
                document.getElementById('final_nama').innerText = data.nama_lengkap;
                document.getElementById('final_rm').innerText = data.no_rekam_medis;

                document.getElementById('data-pasien-result').classList.remove('d-none');
                document.getElementById('search_card').classList.add('d-none');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Data Tidak Ditemukan',
                    text: 'Maaf, data pasien dengan NIK tersebut tidak terdaftar atau tanggal lahir salah.',
                    confirmButtonColor: '#51B134'
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan Sistem',
                text: 'Terjadi kesalahan saat mencari data, silakan coba lagi nanti.',
                confirmButtonColor: '#d33'
            });
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-search"></i> Temukan Data';
        }
    }

    // API: Step 2 - Submit Patient Info & Get RM
    async function submitPatientInfo() {
        const btn = document.getElementById('btn_save_patient_info');
        
        const data = {
            nik: document.getElementById('p_nik').value,
            nama_lengkap: document.getElementById('p_nama').value,
            jenis_kelamin: document.getElementById('p_jk').value,
            tempat_lahir: document.getElementById('p_tempat_lahir').value,
            tanggal_lahir: document.getElementById('p_tanggal_lahir').value,
            agama: document.getElementById('p_agama').value,
            no_sim: document.getElementById('p_sim').value,
            nama_ibu_kandung: document.getElementById('p_ibu').value,
            nama_ayah: document.getElementById('p_ayah').value,
            kebangsaan: document.getElementById('p_kebangsaan').value,
            suku: document.getElementById('p_suku').value,
            alamat_ktp: document.getElementById('p_alamat').value,
            hp_pasien: document.getElementById('p_hp').value,
            hp_keluarga: document.getElementById('p_hp_kel').value
        };

        if(!data.nik || !data.nama_lengkap || !data.tanggal_lahir) {
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap',
                text: 'Silakan lengkapi data wajib (bertanda bintang)',
                confirmButtonColor: '#51B134'
            });
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

        try {
            const response = await fetch('/api/patient/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if(result.status === 'success') {
                const patient = result.data;
                
                Swal.fire({
                    icon: 'success',
                    title: 'Profil Disimpan',
                    text: 'Data identitas Anda telah berhasil dicatat.',
                    timer: 2000,
                    showConfirmButton: false
                });

                // Update Step 3 Display
                document.getElementById('display_rm').innerText = patient.no_rekam_medis;
                document.getElementById('final_patient_id').value = patient.id;
                
                // Prefill result info
                document.getElementById('res_rm').innerText = patient.no_rekam_medis;
                document.getElementById('res_nama').innerText = patient.nama_lengkap;
                document.getElementById('res_nik').innerText = patient.nik;
                document.getElementById('final_nama').innerText = patient.nama_lengkap;
                document.getElementById('final_rm').innerText = patient.no_rekam_medis;

                goToStep(3);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menyimpan',
                    text: 'Terjadi kesalahan saat menyimpan data pasien.',
                    confirmButtonColor: '#51B134'
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan Koneksi',
                text: 'Terjadi kesalahan koneksi server, silakan cek jaringan Anda.',
                confirmButtonColor: '#d33'
            });
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> Simpan & Lanjutkan';
        }
    }

    // API: Step 3 - Submit Insurance Info
    async function submitInsuranceInfo() {
        const btn = document.getElementById('btn_save_insurance');
        const patient_id = document.getElementById('final_patient_id').value;
        
        const data = {
            patient_id: patient_id,
            jenis_nasabah: document.getElementById('p_nasabah').value,
            nomor_kartu: document.getElementById('p_no_kartu').value,
            jatah_kelas: document.getElementById('p_kelas').value
        };

        if(!data.jenis_nasabah || !data.jatah_kelas) {
            alert('Silakan pilih jenis nasabah dan jatah kelas');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

        try {
            const response = await fetch('/api/patient/insurance', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if(result.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Kepesertaan Tersimpan',
                    text: 'Data penjaminan berhasil diverifikasi.',
                    timer: 2000,
                    showConfirmButton: false
                });

                // Pre-open the found data in step 4
                document.getElementById('data-pasien-result').classList.remove('d-none');
                document.getElementById('search_card').classList.add('d-none');
                goToStep(4);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Gagal menyimpan data kepesertaan.',
                    confirmButtonColor: '#51B134'
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan Sistem',
                text: 'Terjadi kesalahan sistem saat memproses data.',
                confirmButtonColor: '#d33'
            });
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle"></i> Simpan Kepesertaan & Lanjut Pilih Poli';
        }
    }

    // API: Submit Registration
    async function submitRegistration() {
        const btn = document.getElementById('btn_submit_reg');
        const doctors = document.getElementsByName('doctor');
        let selectedDoctor = '';
        for (const dr of doctors) {
            if (dr.checked) selectedDoctor = dr.value;
        }

        const data = {
            patient_id: document.getElementById('final_patient_id').value,
            tanggal_rencana_berobat: document.getElementById('reg_date').value,
            cara_bayar: document.getElementById('reg_bayar').value,
            no_telepon: document.getElementById('p_hp') ? document.getElementById('p_hp').value : '',
            klinik: document.getElementById('reg_klinik').value,
            cara_datang: document.getElementById('reg_datang').value,
            dokter: selectedDoctor
        };

        if(!data.patient_id || !data.tanggal_rencana_berobat || !data.klinik) {
            alert('Silakan lengkapi data pendaftaran poliklinik');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        try {
            const response = await fetch('/api/registration/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if(result.status === 'success') {
                currentRegId = result.reg_id;
                currentAntrean = result.antrean;
                
                Swal.fire({
                    icon: 'success',
                    title: 'Pendaftaran Berhasil',
                    text: 'Nomor antrean Anda telah diterbitkan.',
                    timer: 2500,
                    showConfirmButton: false
                });

                document.getElementById('final_antrean').innerText = result.antrean;
                document.getElementById('final_klinik').innerText = data.klinik;
                document.getElementById('final_jadwal').innerText = data.tanggal_rencana_berobat;
                goToStep(5);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Pendaftaran Gagal',
                    text: 'Maaf, gagal memproses pendaftaran Anda.',
                    confirmButtonColor: '#51B134'
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan Fatal',
                text: 'Terjadi kesalahan sistem saat memproses pendaftaran.',
                confirmButtonColor: '#d33'
            });
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-double"></i> Selesaikan Pendaftaran';
        }
    }

    function downloadRegistrationPDF() {
        if(!currentRegId) {
            alert('ID Pendaftaran tidak ditemukan');
            return;
        }
        window.location.href = `/api/registration/pdf/${currentRegId}?antrean=${currentAntrean}`;
    }

    function showDataPasien() {
        // This is now handled by searchPatient()
    }
</script>
@endpush
