# Dokumentasi Pengujian (Regression dan Security Testing)

Direktori ini berisi skrip pengujian otomatis dan laporan hasil uji untuk modul *Air Permeability Test* (User Journey 1).

## Berkas
1. **`regression_test.py`** - Selenium E2E untuk 20 skenario regresi. Output terminal menampilkan ringkasan kelulusan terpisah (positif/negatif) dalam Bahasa Indonesia.
2. **`regression_test_report.txt`** - Laporan hasil uji regresi dalam format tabel.
3. **`security_test.py`** - Selenium untuk pengujian RBAC pada endpoint spesifikasi.
4. **`security_test_report.txt`** - Laporan hasil uji keamanan.

## Prasyarat
* Python 3.x, Chrome Browser, Laravel server di `http://127.0.0.1:8000`

## Cara Menjalankan

1. Jalankan server Laravel:
   ```bash
   cd air-permeability-test-system && php artisan serve --host=127.0.0.1 --port=8000
   ```

2. Siapkan environment (terminal baru):
   ```bash
   uv venv testing_trials/.venv
   uv pip install --python testing_trials/.venv selenium
   ```

3. Jalankan pengujian. Default headless; tambahkan `--no-headless` untuk melihat browser.
   ```bash
   # Windows
   testing_trials\.venv\Scripts\python.exe testing_trials\regression_test.py
   testing_trials\.venv\Scripts\python.exe testing_trials\security_test.py

   # macOS/Linux
   testing_trials/.venv/bin/python testing_trials/regression_test.py
   testing_trials/.venv/bin/python testing_trials/security_test.py
   ```

4. Cek `regression_test_report.txt` dan `security_test_report.txt` untuk hasil detail.
