import time
import os
import sys
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.support.ui import Select

headless_mode = True
if "--no-headless" in sys.argv or "--headful" in sys.argv:
    headless_mode = False

chrome_options = Options()
if headless_mode:
    chrome_options.add_argument("--headless")
chrome_options.add_argument("--no-sandbox")
chrome_options.add_argument("--disable-dev-shm-usage")
chrome_options.add_argument("--window-size=1200,800")

driver = webdriver.Chrome(options=chrome_options)
base_url = "http://127.0.0.1:8000"

results = []
log_file_path = "testing_trials/security_test_report.txt"

def log_result(test_step, title, status, details=""):
    results.append(f"{test_step} | {title} | {status} | {details}")
    print(f"{test_step} | {title} | {status} | {details}")

def print_footer():
    total = len(results)
    passed = len([r for r in results if 'PASS' in r])
    pct = (passed / total * 100) if total else 0
    print("=" * 55)
    print(f"  SECURITY TEST: {passed}/{total} lulus ({pct:.0f}%)")
    print("=" * 55)
    print(f"  Pengujian keamanan selesai. Hasil disimpan ke {log_file_path}")
    print("=" * 55)

try:
    driver.get(base_url)
    time.sleep(1)
    user_select = Select(driver.find_element(By.NAME, "user_id"))
    qc_tech_uuid = None
    for option in user_select.options:
        if "qc_technician" in option.text: qc_tech_uuid = option.get_attribute("value"); break
    mgr_select = Select(driver.find_element(By.NAME, "set_by"))
    manager_uuid = None
    for option in mgr_select.options:
        if option.get_attribute("value"): manager_uuid = option.get_attribute("value"); break
    print(f"QC Tech UUID: {qc_tech_uuid}, Lab Manager UUID: {manager_uuid}")
    if not qc_tech_uuid or not manager_uuid:
        raise Exception("Gagal mencari pengguna")

    # SEC-01: Buat sesi untuk QC Technician
    user_select.select_by_value(qc_tech_uuid)
    driver.find_element(By.XPATH, "//button[text()='Create Session']").click()
    time.sleep(1)
    driver.find_element(By.NAME, "sample_name").clear(); driver.find_element(By.NAME, "sample_name").send_keys("Security-Test-Fabric")
    driver.find_element(By.NAME, "airflow_rate").clear(); driver.find_element(By.NAME, "airflow_rate").send_keys("15")
    driver.find_element(By.XPATH, "//button[text()='Save Parameters']").click()
    time.sleep(1)
    driver.find_element(By.XPATH, "//button[text()='Calculate AP']").click()
    time.sleep(1)
    driver.execute_script(f"""
        var s = document.getElementsByName('set_by')[0];
        var o = document.createElement('option'); o.value='{qc_tech_uuid}'; o.innerHTML='QC Tech Impostor';
        s.appendChild(o); s.value='{qc_tech_uuid}';
    """)
    driver.find_element(By.NAME, "spec_min").clear(); driver.find_element(By.NAME, "spec_min").send_keys("50")
    driver.find_element(By.NAME, "spec_max").clear(); driver.find_element(By.NAME, "spec_max").send_keys("100")
    driver.find_element(By.XPATH, "//button[text()='Evaluate Specification']").click()
    time.sleep(1)
    error_element = driver.find_elements(By.CLASS_NAME, "errors")
    if error_element and "selected set by is invalid" in error_element[0].text.lower():
        log_result("SEC-01", "Blokir QC Technician", "PASS", "Diblokir dengan error: " + error_element[0].text.replace('\n', ' '))
    else:
        log_result("SEC-01", "Blokir QC Technician", "FAIL", "Sistem menerima data ilegal dari QC Technician!")

    # SEC-02: Kirim sebagai Lab Manager yang sah
    mgr_select = Select(driver.find_element(By.NAME, "set_by")); mgr_select.select_by_value(manager_uuid)
    driver.find_element(By.NAME, "spec_min").clear(); driver.find_element(By.NAME, "spec_min").send_keys("50")
    driver.find_element(By.NAME, "spec_max").clear(); driver.find_element(By.NAME, "spec_max").send_keys("200")
    driver.find_element(By.XPATH, "//button[text()='Evaluate Specification']").click()
    time.sleep(1)
    badge_text = driver.find_element(By.CLASS_NAME, "badge").text.strip()
    if badge_text in ["PASS", "FAIL"]:
        log_result("SEC-02", "Akses Lab Manager", "PASS", f"Evaluasi disimpan dengan badge: {badge_text}")
    else:
        log_result("SEC-02", "Akses Lab Manager", "FAIL", f"Gagal mengevaluasi, badge: {badge_text}")

except Exception as e:
    log_result("EXCEPTION", "Eksekusi terganggu", "FAIL", str(e))

finally:
    driver.quit()
    with open(log_file_path, "w") as f:
        f.write("=== SECURITY/RBAC TESTING REPORT ===\n")
        f.write(f"Timestamp: {time.strftime('%Y-%m-%d %H:%M:%S')}\n")
        f.write("====================================\n\n")
        for res in results:
            f.write(res + "\n")
    print_footer()
