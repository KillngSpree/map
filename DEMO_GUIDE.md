# 🚀 FleetTrack — Panelist Demo Guide

Gabay na ito ay para masiguro na magiging matagumpay at "wow" ang inyong demo sa mga panelists gamit ang cellphone at Laravel Herd.

---

## 🛠️ Step 1: Paghahanda (PC/Laptop)

Bago ang demo, siguraduhin na ang iyong **Laravel Herd** ay naka-setup nang tama:

1.  **I-enable ang HTTPS:**
    *   Buksan ang Laravel Herd Dashboard.
    *   Hanapin ang `map.test` sa listahan.
    *   I-click ang **Lock Icon** (Secure) para maging `https://map.test`.
    *   *Bakit?* Hindi gagana ang GPS sa cellphone kung hindi naka-HTTPS.

2.  **I-share ang System (Para sa Cellphone):**
    *   Buksan ang terminal sa iyong project folder.
    *   I-type: `herd share` (o `expose share map.test`).
    *   Kopyahin ang **Public HTTPS URL** na lalabas (halimbawa: `https://map-xyz.sharedwithexpose.com`).

---

## ⚙️ Step 2: Configuration (.env)

Kailangang i-update ang `.env` file para ang WebSockets (Reverb) ay kumonekta sa tamang link:

1.  Buksan ang `.env`.
2.  Palitan ang `APP_URL` gamit ang link mula sa `herd share`:
    ```env
    APP_URL=https://map-xyz.sharedwithexpose.com
    ```
3.  Siguraduhin na ang Reverb settings ay ganito:
    ```env
    REVERB_HOST=0.0.0.0
    VITE_REVERB_HOST="${REVERB_HOST}"
    VITE_REVERB_SCHEME=https
    ```

---

## ⚡ Step 3: Pagpapatakbo ng mga Serbisyo

Buksan ang **tatlong (3) terminal tabs** at patakbuhin ang mga sumusunod:

1.  **Terminal 1 (Vite):** `npm run dev`
2.  **Terminal 2 (Reverb):** `php artisan reverb:start --debug`
3.  **Terminal 3 (Queue):** `php artisan queue:work`

---

## 📱 Step 4: Demo Flow (Sa harap ng Panelists)

### 1. Ang Admin (Laptop)
*   Buksan ang dashboard: `https://map-xyz.sharedwithexpose.com/admin/map`
*   Mag-login gamit ang Admin account.
*   Makikita rito ang live map na walang markers sa simula.

### 2. Ang Driver (Cellphone)
*   Buksan ang parehong link sa cellphone ng Driver.
*   Mag-login gamit ang Driver account (hal: `juan@driver-tracking.test`).
*   Pindutin ang **"Go Online"**.
*   **GPS Permission:** Kapag nag-prompt ang phone ng *"Allow location access?"*, i-click ang **Allow**.

### 3. Ang Resulta
*   Sa Laptop (Admin), makikita agad ang pag-pop up ng marker ng Driver.
*   Kapag naglakad ang Driver, dapat gumalaw ang marker sa map ng Admin nang hindi kailangang i-refresh ang page!

---

## 🔐 Login Credentials

| Role   | Email                              | Password   |
|--------|------------------------------------|------------|
| Admin  | admin@driver-tracking.test         | admin123   |
| Driver | juan@driver-tracking.test          | driver123  |
| Driver | maria@driver-tracking.test         | driver123  |

---

## ⚠️ Troubleshooting

*   **Ayaw gumalaw ng marker?** Siguraduhin na naka-on ang GPS ng cellphone at binigyan ng permission ang browser.
*   **WebSocket Error?** I-check kung tumatakbo ang `php artisan reverb:start`.
*   **Page not found?** Siguraduhin na hindi namatay ang `herd share` sa terminal.

---

**Good luck sa inyong demo! Kayang-kaya niyo 'yan! 🚀**
