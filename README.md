# NFC Business Card (Laravel)

A simple Laravel-based solution for **NFC-enabled business cards**.  
Instead of printing static info, this project lets you write a short **URL** to an NFC tag.  
When someone taps the tag with their phone, it opens a dynamic **profile page** where they can view your info and download a **vCard (.vcf)** to save your contact.

---

## ✨ Features
- User profile with name, email, phone, job title, and company.
- Public URL for each profile (`/u/{slug}`).
- Mobile-friendly profile page.
- One-click **Save Contact** (vCard download).
- Works with cheap **NTAG213/215/216** NFC tags.
- Profiles are dynamic — update info in Laravel without rewriting tags.
- Optional QR code backup.

---

## 🚀 Getting Started

### 1. Clone Repo
```bash
git clone https://github.com/your-username/nfc-business-card.git
cd nfc-business-card
```

### 2. Install Dependencies
```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Configure Database
Update `.env` with your database credentials, then run:
```bash
php artisan migrate
```

### 4. Install vCard Package
```bash
composer require jeroendesloovere/vcard
```

### 5. Serve Application
```bash
php artisan serve
```
Visit [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 📱 NFC Tag Setup

1. Deploy your Laravel app to a public domain or use [ngrok](https://ngrok.com/) for testing:
   ```bash
   ngrok http 8000
   ```
   Example public URL: `https://abcd-1234.ngrok.io/u/tarek`

2. Use **NFC Tools** (Android/iOS) to write the profile URL to a blank NFC tag:
   - Add record → URL/URI → enter your profile link.
   - Tap "Write" and hold tag near phone.

3. Test: tap the tag with any phone → profile page opens → save contact.

---

## 🧩 Example Profile

- URL: `https://yourdomain.com/u/tarek`  
- Profile shows contact info.  
- "Save Contact" button downloads `.vcf` file.  

---

## 📌 Future Enhancements
- User authentication & self-service profile editing.
- Admin dashboard for managing profiles.
- QR code generation for each profile.
- Custom NFC writer app (Android/iOS).

---

## 📄 License
This project is open-source under the [MIT License](LICENSE).
