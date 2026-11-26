"""
Script untuk check halaman Serah Terima Kontrak
"""
from playwright.sync_api import sync_playwright
import time

def check_serahterima_kontrak():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=False)
        page = browser.new_page()
        
        # Login
        print("🔐 Login...")
        page.goto("http://localhost:8000/login")
        page.fill("input[name='email']", "superadmin@apyrent.com")
        page.fill("input[name='password']", "password")
        page.click("button[type='submit']")
        page.wait_for_url("**/admin/dashboard", timeout=10000)
        print("✅ Login berhasil!")
        
        # Ke halaman serah terima kontrak
        print("\n📋 Membuka halaman Serah Terima Kontrak...")
        page.goto("http://localhost:8000/admin/serahterima?tab=kontrak")
        time.sleep(2)
        
        # Klik tombol Tambah Serah Terima
        print("➕ Membuka form Tambah Serah Terima Kontrak...")
        try:
            # Cari button tambah serah terima
            page.click("button:has-text('Tambah Serah Terima Kontrak')")
            time.sleep(1)
        except:
            print("⚠️ Button 'Tambah Serah Terima Kontrak' tidak ditemukan, coba onclick...")
            page.evaluate("openModalTambahKontrak()")
            time.sleep(1)
        
        # Check dropdown kontrak
        print("\n🔍 Checking dropdown Kontrak...")
        
        # Ambil semua select/dropdown di modal
        selects = page.locator("select").all()
        print(f"Found {len(selects)} select elements")
        
        for i, select in enumerate(selects):
            label = select.evaluate("el => el.previousElementSibling?.textContent || el.closest('.form-group')?.querySelector('label')?.textContent || 'Unknown'")
            name = select.get_attribute("name") or "no-name"
            options_count = len(select.locator("option").all())
            options_text = [opt.text_content() for opt in select.locator("option").all()]
            
            print(f"\n  Select #{i+1}:")
            print(f"    Label: {label.strip()}")
            print(f"    Name: {name}")
            print(f"    Options count: {options_count}")
            print(f"    Options: {options_text[:5]}")  # First 5 options
        
        # Ambil HTML modal untuk analisis
        modal_html = page.locator("#modalTambahKontrak, .modal.show").first.inner_html()
        
        with open("C:/laragon/www/apyrent/docs/scripts/modal_kontrak_html.txt", "w", encoding="utf-8") as f:
            f.write(modal_html)
        
        print("\n💾 Modal HTML disimpan ke modal_kontrak_html.txt")
        
        input("\n⏸️ Press Enter to close browser...")
        browser.close()

if __name__ == "__main__":
    check_serahterima_kontrak()
