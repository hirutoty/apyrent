"""
Script untuk capture screenshot menu Laporan Kehilangan
"""
from playwright.sync_api import sync_playwright
import time

def capture_laporan_kehilangan():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=False)
        context = browser.new_context(viewport={'width': 1920, 'height': 1080})
        page = context.new_page()
        
        # Login
        print("Login...")
        page.goto('http://localhost:8000/login')
        page.wait_for_load_state('networkidle')
        time.sleep(2)
        
        # Isi form login
        page.fill('input[name="email"]', 'test@example.com')
        page.fill('input[name="password"]', 'admin123')
        
        # Submit form dan tunggu navigasi
        print("Submitting login form...")
        with page.expect_navigation(timeout=15000):
            page.click('button[type="submit"]')
        
        time.sleep(3)
        print(f"Login berhasil! URL sekarang: {page.url}")
        
        # Screenshot 1: Halaman utama Laporan Kehilangan
        print("Navigate to Laporan Kehilangan...")
        page.goto('http://localhost:8000/admin/laporan-kehilangan')
        page.wait_for_load_state('networkidle')
        time.sleep(2)
        screenshot_path_1 = 'C:/laragon/www/apyrent/docs/images/laporan-kehilangan-01-halaman.png'
        page.screenshot(path=screenshot_path_1, full_page=False)
        print(f"✅ Screenshot 1 saved: {screenshot_path_1}")
        
        # Screenshot 2: Form Tambah Laporan Kehilangan
        print("Open form tambah...")
        try:
            # Cari tombol tambah
            add_button = page.locator('button:has-text("Tambah"), a:has-text("Tambah")').first
            if add_button.is_visible():
                add_button.click()
                time.sleep(2)
                screenshot_path_2 = 'C:/laragon/www/apyrent/docs/images/laporan-kehilangan-02-form.png'
                page.screenshot(path=screenshot_path_2, full_page=False)
                print(f"✅ Screenshot 2 saved: {screenshot_path_2}")
            else:
                # Coba langsung ke /create
                page.goto('http://localhost:8000/admin/laporan-kehilangan/create')
                page.wait_for_load_state('networkidle')
                time.sleep(2)
                screenshot_path_2 = 'C:/laragon/www/apyrent/docs/images/laporan-kehilangan-02-form.png'
                page.screenshot(path=screenshot_path_2, full_page=False)
                print(f"✅ Screenshot 2 saved: {screenshot_path_2}")
        except Exception as e:
            print(f"⚠️ Screenshot 2 gagal: {e}")
        
        # Screenshot 3: Detail view (jika ada data)
        print("Try to capture detail view...")
        try:
            page.goto('http://localhost:8000/admin/laporan-kehilangan')
            page.wait_for_load_state('networkidle')
            time.sleep(2)
            
            # Cari tombol detail/view di row pertama
            detail_button = page.locator('a:has-text("Detail"), button:has-text("Detail"), .btn-info, .btn-primary').first
            if detail_button.is_visible():
                detail_button.click()
                time.sleep(2)
                screenshot_path_3 = 'C:/laragon/www/apyrent/docs/images/laporan-kehilangan-03-detail.png'
                page.screenshot(path=screenshot_path_3, full_page=False)
                print(f"✅ Screenshot 3 saved: {screenshot_path_3}")
            else:
                print("⚠️ Tidak ada data untuk screenshot detail")
        except Exception as e:
            print(f"⚠️ Screenshot 3 gagal: {e}")
        
        browser.close()
        print("\n✅ Selesai!")

if __name__ == "__main__":
    capture_laporan_kehilangan()
