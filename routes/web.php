<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProfitController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangmasukController;
use App\Http\Controllers\DatapegawaiController;
use App\Http\Controllers\StockbarangController;
use App\Http\Controllers\BarangkeluarController;
use App\Http\Controllers\DetailbarangmasukController;
use App\Http\Controllers\DetailbarangkeluarController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('/login/verify', [AuthController::class, 'authenticate'])->name('login.authenticate'); 
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    // customer tujuan
    Route::post('/customer', [CustomerController::class, 'tambah'])->name('customer.store');
    Route::delete('/customer/hapus/{id}', [CustomerController::class, 'hapus'])->name('customer.hapus');
    Route::post('/customer/edit/{id}', [CustomerController::class, 'edit'])->name('customer.edit');



    // Stockbarang
    Route::post('/stockbarang', [StockbarangController::class, 'tambah'])->name('stockbarang.store');
    Route::post('/stockbarang/edit/{id}', [StockbarangController::class, 'edit'])->name('stockbarang.edit');
    Route::delete('/stockbarang/hapus/{id}', [StockbarangController::class, 'hapus'])->name('stockbarang.hapus');
    Route::get('/stockbarang/keterangan/{id}', [StockbarangController::class, 'keterangan'])->name('stockbarang.keterangan');

    // Barangmasuk
    Route::post('/barangmasuk', [BarangmasukController::class, 'tambah'])->name('barangmasuk.store');
    Route::delete('/barangmasuk/hapus/{id_masuk}', [BarangmasukController::class, 'hapus'])->name('barangmasuk.hapus');
    Route::post('/barangmasuk/edit/{id}', [BarangmasukController::class, 'edit'])->name('barangmasuk.edit');

    Route::post('/barangmasuk/detail/tambah', [DetailbarangmasukController::class, 'tambahBarangMasuk'])->name('barangmasuk.detail.tambah');
    Route::put('/barangmasuk/detail/{id_detail}/edit', [DetailbarangmasukController::class, 'editBarangMasuk'])->name('barangmasuk.detail.edit');
    Route::delete('/barangmasuk/detail/{id_detail}/hapus', [DetailbarangmasukController::class, 'hapusBarangMasuk'])->name('barangmasuk.detail.hapus');

    // Barangkeluar
    Route::post('barangkeluar', [BarangkeluarController::class, 'tambah'])->name('barangkeluar.store');
    Route::put('/barangkeluar/{id_keluar}', [BarangKeluarController::class, 'edit'])->name('barangkeluar.update');
    Route::delete('barangkeluar/{id_keluar}', [BarangKeluarController::class, 'hapuskeluar'])->name('barangkeluar.menghapus');

    Route::post('/barangkeluar/detail/tambah', [DetailbarangkeluarController::class, 'tambahBarangKeluar'])->name('barangkeluar.detail.tambah');
    Route::delete('/barangkeluar/{id}/hapus', [DetailbarangkeluarController::class, 'hapus'])->name('barangkeluar.hapus');
    Route::put('barangkeluar{id}/edit', [DetailbarangkeluarController::class, 'edit'])->name('barangkeluar.edit');
});

Route::middleware(['auth', 'role:pimpinan'])->group(function () {

    Route::get('/export/barangmasuk/excel/{month}/{year}', [BarangmasukController::class, 'exportExcel'])->name('export.barangmasuk.excel');
    Route::get('/export/barangmasuk/pdf/{month}/{year}', [BarangmasukController::class, 'exportPDF'])->name('export.barangmasuk.pdf');

    Route::get('/export/barangkeluar/excel/{month}/{year}', [BarangkeluarController::class, 'exportExcel'])->name('export.barangkeluar.excel');
    Route::get('/export/barangkeluar/pdf/{month}/{year}', [BarangkeluarController::class, 'exportPDF'])->name('export.barangkeluar.pdf');

    Route::get('/profit/detail', [ProfitController::class, 'detail'])->name('profit.detail');

    Route::get('/laporan', [LaporanController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/harian', [LaporanController::class, 'filterHarian'])->name('laporan.harian');
    Route::get('/laporan/mingguan', [LaporanController::class, 'cetakMingguan'])->name('laporan.mingguan');
    Route::get('/laporan/bulanan', [LaporanController::class, 'cetakBulanan'])->name('laporan.bulanan');
    Route::get('/laporan/tahunan', [LaporanController::class, 'cetakTahunan'])->name('laporan.tahunan');

    Route::get('/laporan-masuk/harian', [LaporanController::class, 'filterHarianMasuk'])->name('laporanmasuk.harian');
    Route::get('/laporan-masuk/mingguan', [LaporanController::class, 'cetakMingguanMasuk'])->name('laporanmasuk.mingguan');
    Route::get('/laporan-masuk/bulanan', [LaporanController::class, 'cetakBulananMasuk'])->name('laporanmasuk.bulanan');
    Route::get('/laporan-masuk/tahunan', [LaporanController::class, 'cetakTahunanMasuk'])->name('laporanmasuk.tahunan');

    Route::get('/laporan/barang-keluar/harian', [LaporanController::class, 'filterHarianKeluar'])->name('laporankeluar.harian');
    Route::get('/laporan/barang-keluar/mingguan', [LaporanController::class, 'cetakMingguanKeluar'])->name('laporankeluar.mingguan');
    Route::get('/laporan/barang-keluar/bulanan', [LaporanController::class, 'cetakBulananKeluar'])->name('laporankeluar.bulanan');
    Route::get('/laporan/barang-keluar/tahunan', [LaporanController::class, 'cetakTahunanKeluar'])->name('laporankeluar.tahunan');

    Route::get('/laporan/stokgudang/harian', [LaporanController::class, 'cetakStokGudangHarian'])->name('stokgudang.harian');
    Route::get('/laporan/stokgudang/mingguan', [LaporanController::class, 'cetakStokGudangMingguan'])->name('stokgudang.mingguan');
    Route::get('/laporan/stokgudang/bulanan', [LaporanController::class, 'cetakStokGudangBulanan'])->name('stokgudang.bulanan');
    Route::get('/laporan/stokgudang/tahunan', [LaporanController::class, 'cetakStokGudangTahunan'])->name('stokgudang.tahunan');
});

Route::middleware(['auth', RoleMiddleware::class . ':pimpinan,admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

       // Profil
    Route::get('/profil', [ProfilController::class, 'profil'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/update', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/stockbarang/{code_barang}', [StockbarangController::class, 'show'])->name('stockbarang.detail');

    Route::get('/user', [UserController::class, 'user'])->name('user');
    Route::get('/datapegawai', [DatapegawaiController::class, 'datapegawai'])->name('datapegawai');
    Route::get('/stockbarang', [StockbarangController::class, 'stockbarang'])->name('stockbarang');
    Route::get('/barangmasuk', [BarangmasukController::class, 'barangmasuk'])->name('barangmasuk');
    Route::get('/barangmasuk/{id_masuk}/detail', [DetailbarangmasukController::class, 'detailBarangMasuk'])->name('barangmasuk.detail');
    Route::get('/detail-barang-masuk/{month}/{year}', [BarangMasukController::class, 'showMonthlyDetails'])->name('detail-barang-masuk');
    Route::get('/barangkeluar', [BarangkeluarController::class, 'barangkeluar'])->name('barangkeluar');
    Route::get('/barangkeluar/{id_keluar}/detail', [DetailbarangkeluarController::class, 'detailBarangKeluar'])->name('barangkeluar.detail');
    Route::get('/detail-barang-keluar/{month}/{year}', [BarangKeluarController::class, 'showMonthlyDetails'])->name('detail-barang-keluar');
    Route::get('/customer', [CustomerController::class, 'customer'])->name('customer');
    Route::get('/profit', [ProfitController::class, 'index'])->name('profit.profit');
    Route::get('/profit/{year}/{month}', [ProfitController::class, 'detail'])->name('profit.detail');
    Route::get('profit/{year}/{month}', [ProfitController::class, 'detail'])->name('profit.detail');

    // routes/web.php
    Route::get('/detail-masuk/{id}', [DetailBarangMasukController::class, 'show'])->name('detailmasuk.show');
    Route::get('/detail-keluar/{id}', [DetailBarangKeluarController::class, 'show'])->name('detailkeluar.show');
});

