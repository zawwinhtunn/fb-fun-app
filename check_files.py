import os
import re

search_dir = r"F:\SystemMonitor\software"
output_file = r"F:\found_fb_app.txt"

if not os.path.exists(search_dir):
    print(f"❌ {search_dir} လမ်းကြောင်းကို ရှာမတွေ့ပါ။ Drive Letter (F:) မှန်/မမှန် ပြန်စစ်ပေးပါ။")
    exit()

# ရှာဖွေမည့် အဓိက စကားလုံးများ
keywords = re.compile(r'(phpfunapp|funapp|fbappid|fbappsecret|loggedInAdmin|manageAds|addAppSettings|get_smoothLink)', re.IGNORECASE)

matched_folders = set()
matched_files = []
archive_files = []

print("🔍 ဖိုင်များကို ရှာဖွေနေပါသည် ခဏစောင့်ပေးပါ...")

for root, dirs, files in os.walk(search_dir):
    for file in files:
        file_path = os.path.join(root, file)
        lower_name = file.lower()
        
        # ၁။ ဖိုင်နာမည် သို့မဟုတ် Folder နာမည်တွင် ပါဝင်မှု စစ်ဆေးခြင်း
        if keywords.search(file_path):
            matched_folders.add(root)
            matched_files.append((file_path, "ဖိုင်/Folder နာမည် တူညီသည်"))
            continue
            
        # ၂။ Zip / Rar ဖိုင်များကို သီးသန့် မှတ်သားခြင်း
        if lower_name.endswith(('.zip', '.rar', '.7z', '.tar.gz')):
            if re.search(r'(fb|fun|app|quiz|viral|php|script|web)', lower_name):
                archive_files.append(file_path)
                
        # ၃။ PHP, SQL, HTML ဖိုင်များ၏ အတွင်းပိုင်း ကုဒ်များကို ရှာဖွေခြင်း
        if lower_name.endswith(('.php', '.sql', '.html', '.txt', '.md')):
            try:
                # 5MB ထက်ကြီးသော ဖိုင်များကို ကျော်သွားမည် (မြန်ဆန်စေရန်)
                if os.path.getsize(file_path) < 5 * 1024 * 1024:
                    with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                        content = f.read()
                        match = keywords.search(content)
                        if match:
                            matched_folders.add(root)
                            matched_files.append((file_path, f"အတွင်းစာသား တွေ့ရှိသည် ({match.group(0)})"))
            except Exception:
                pass

with open(output_file, "w", encoding="utf-8") as out:
    out.write(f"=== {search_dir} အတွင်း ရှာဖွေတွေ့ရှိမှု ရလဒ် ===\n\n")
    
    out.write("📁 [1] သက်ဆိုင်နိုင်သည့် Folder များ:\n")
    if matched_folders:
        for folder in sorted(matched_folders):
            out.write(f"  - {folder}\n")
    else:
        out.write("  (မတွေ့ရှိပါ)\n")
        
    out.write("\n📦 [2] ဖြစ်နိုင်ခြေရှိသည့် Zip / Rar ဖိုင်များ:\n")
    if archive_files:
        for arc in sorted(archive_files):
            out.write(f"  - {arc}\n")
    else:
        out.write("  (မတွေ့ရှိပါ)\n")
        
    out.write(f"\n📄 [3] ကိုက်ညီသည့် ဖိုင်အသေးစိတ် (စုစုပေါင်း {len(matched_files)} ဖိုင်):\n")
    for f_path, reason in matched_files:
        out.write(f"  - {f_path}  --> [{reason}]\n")

print(f"✅ ရှာဖွေမှု ပြီးဆုံးပါပြီ။ ရလဒ်ကို {output_file} တွင် သိမ်းဆည်းထားပါသည်။")
