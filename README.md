# Cookie Roz - Management Consimțământ și Tracking E-commerce

`Cookie Roz` este un modul WordPress esențial pentru gestionarea consimțământului utilizatorilor (Cookie Consent) și implementarea avansată a tracking-ului e-commerce pentru Google Analytics 4, Google Tag Manager și Meta Pixel.

## 🚀 Funcționalități Principale

### 1. Gestionare Consimțământ (Cookie Consent)
- **Banner Personalizabil:** Mesaj de consimțământ, butoane de accept/refuz și link către politica de cookies.
- **Ajustare Vizuală:** Opțiuni pentru z-index și poziționarea verticală a pictogramei SVG (top position).
- **Google Consent Mode v2:** Implementare automată a cerințelor Google (martie 2024) pentru ad_storage, analytics_storage etc.
- **Persistent și Securizat:** Memorează alegerea utilizatorului folosind atribute moderne (`SameSite=Lax`, `Secure` pe HTTPS).

### 2. Tracking E-commerce (WooCommerce)
- **Integrare Nativă:** Monitorizează automat evenimentele critice din fluxul de cumpărare:
    - `view_item_list` (Vizualizare categorii)
    - `view_item` (Vizualizare produs)
    - `add_to_cart` / `remove_from_cart`
    - `begin_checkout`
    - `purchase` (Finalizare comandă)
- **Multi-platformă:** Trimite date simultan către GTM (dataLayer), GA4 (gtag) și Meta Pixel (fbq).

### 3. Analytics & Debugging
- **Mod Debug:** Log-uri în consola browserului pentru verificarea trimiterii evenimentelor.
- **Custom Code:** Posibilitatea de a insera scripturi adiționale în `<head>` sau înainte de `</body>`.

## 🛠️ Instalare și Configurare

1. **Upload:** Încarcă plugin-ul în directorul `/wp-content/plugins/`.
2. **Activare:** Activează-l din meniul 'Plugins'.
3. **Configurare Generale:**
    - Setează textele pentru banner în tab-ul "Setari Generale".
    - Configurează Measurement ID-ul pentru GA4 în tab-ul "Setari Tracking".
4. **Validare:** Folosește consola browserului pentru a vedea evenimentele trimise dacă Modul Debug este activat.

## 📂 Structura Proiectului
- `cookie-roz.php`: Fișierul principal care conține întreaga logică a plugin-ului (setări, randare banner, logică tracking).
- `CHANGELOG.md`: Istoricul versiunilor.
- `README.md`: Documentația curentă.

## 🔒 Securitate și Confidențialitate
Plugin-ul respectă standardele moderne de securitate prin sanitizarea tuturor intrărilor de utilizator și utilizarea nonce-urilor WordPress acolo unde este necesar. Nu colectează date personale pe serverele proprii; toate datele sunt trimise direct către platformele de analytics configurate de administrator.

---
*Dezvoltat de Astronautul Roz. Pentru suport vizitati [astronautulroz.ro](https://astronautulroz.ro/).*
