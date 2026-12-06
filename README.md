# Hacksfy SQLi Lab

Elle kurulabilen, **SQL Injection** odaklı bir güvenlik eğitim laboratuvarı. HSD üniversite güvenlik
workshop'u için hazırlandı. Docker ile tek komutta ayağa kalkar; her şey tek bir makinede, izole ve
yeniden sıfırlanabilir çalışır.

İçinde birbirinden bağımsız **3 rehberli meydan okuma** ve sonunda bir **final CTF** var. Hepsi tarayıcı
üzerinden çözülür; hangi zafiyetin nerede olduğunu ve nasıl sömürüleceğini bulmak katılımcının işi — bu
README çözüm ya da ipucu içermez.

- **Stack:** PHP 8.2 + Apache, MySQL 8.0, Docker Compose
- **Erişim:** varsayılan olarak yalnız `http://127.0.0.1:8088` (yerel)
- **Durum:** kasıtlı olarak zafiyetli — sadece eğitim ve yetkili test ortamında çalıştırın

---

## ⚠️ Güvenlik notu

Bu uygulama **bilerek güvensiz** yazıldı. Yalnızca izole, yetkili bir ortamda çalıştırın.

- Varsayılan kurulum yalnızca `127.0.0.1` adresine bağlanır, dışarıya açık değildir.
- Gerçek veri, gerçek kimlik bilgileri veya üretim ağı ile aynı makinede çalıştırmayın.
- İnternete açık bir sunucuda yayımlamadan önce erişim denetimi (reverse proxy / kimlik kapısı),
  non-root konteyner ve yalnız gerekli portların açık olduğu bir yapı kurun.

---

## Gereksinimler

- **Docker Engine 20.10+** ve **Docker Compose v2** (`docker compose` komutu)
- Boş bir `8088` portu (başkası kullanıyorsa aşağıdaki nottan değiştirin)

> Eski `docker-compose` (v1, tireli) sürümünüz varsa komutlardaki `docker compose` yerine
> `docker-compose` yazmanız yeterli.

---

## Hızlı başlangıç

```bash
git clone https://github.com/<kullanıcı-adınız>/sqli-lab.git
cd sqli-lab
docker compose up -d --build
```

Ardından tarayıcıda açın:

```
http://127.0.0.1:8088
```

Komutlar:

```bash
docker compose up -d --build    # kur ve başlat
docker compose down             # durdur (veriyi korur)
docker compose down -v          # durdur + veritabanını tamamen sıfırla
docker compose logs -f web      # logları izle
```

Ana sayfadaki **Reset lab** düğmesi veritabanını ve ilerlemeyi başlangıç durumuna döndürür
(konteynerleri yeniden başlatmadan).

---

## Docker kurulumu (işletim sistemine göre)

Docker zaten kuruluysa bu bölümü atlayıp **Hızlı başlangıç**'a geçin.

### Windows

1. [Docker Desktop for Windows](https://www.docker.com/products/docker-desktop/) indirin ve kurun.
2. Kurulum **WSL2** arka ucunu ister — önerilen seçenektir; sorarsa etkinleştirin.
   (Gerekirse PowerShell'i yönetici olarak açıp `wsl --install` çalıştırın, ardından yeniden başlatın.)
3. Docker Desktop'ı başlatın, "Engine running" yazısını bekleyin.
4. PowerShell ya da WSL terminalinde projeyi klonlayıp **Hızlı başlangıç** komutlarını çalıştırın.

### macOS

1. [Docker Desktop for Mac](https://www.docker.com/products/docker-desktop/) indirin — Apple Silicon (M
   serisi) ve Intel için ayrı paketler var; doğru olanı seçin.
   Alternatif olarak Homebrew ile: `brew install --cask docker`
2. Docker Desktop'ı açın ve ilk çalıştırmada izinleri verin; menü çubuğundaki balina simgesi sabitlenene
   kadar bekleyin.
3. Terminalde projeyi klonlayıp **Hızlı başlangıç** komutlarını çalıştırın.

### Linux — Debian / Ubuntu (apt / .deb)

Resmî Docker deposundan (önerilen, güncel sürüm):

```bash
# Eski/çakışan paketleri temizle
sudo apt-get remove -y docker docker-engine docker.io containerd runc 2>/dev/null

# Depoyu ekle
sudo apt-get update
sudo apt-get install -y ca-certificates curl gnupg
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | \
  sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] \
  https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | \
  sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Kur
sudo apt-get update
sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
```

> Debian'da üstteki `ubuntu` yerine `debian` yazın.
> Hızlıca denemek için depo kurmadan `sudo apt install docker.io docker-compose-v2` de iş görür.

### Linux — Arch

```bash
sudo pacman -S --needed docker docker-compose docker-buildx
sudo systemctl enable --now docker.service
```

### Linux — Fedora

```bash
sudo dnf -y install dnf-plugins-core
sudo dnf config-manager --add-repo https://download.docker.com/linux/fedora/docker-ce.repo
sudo dnf -y install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo systemctl enable --now docker
```

> Depo kurmak istemezseniz Fedora'nın kendi paketleri de çalışır:
> `sudo dnf install moby-engine docker-compose` ardından `sudo systemctl enable --now docker`.

### Linux sonrası (sudo'suz kullanım)

Her komutta `sudo` yazmamak için kullanıcınızı `docker` grubuna ekleyin, sonra oturumu kapatıp açın:

```bash
sudo usermod -aG docker "$USER"
newgrp docker        # ya da oturumu kapatıp yeniden girin
```

---

## Yapılandırma

| Değişken | Yer | Varsayılan | Not |
|----------|-----|-----------|-----|
| Port | `docker-compose.yml` → `web.ports` | `127.0.0.1:8088:80` | Port çakışırsa `8088`'i değiştirin |
| DB kullanıcı/parola | `docker-compose.yml` → `environment` | `labuser` / `labpass` | Yalnız yerel; dışarı sızmaz |

> Lab'ı bir ağda (örn. workshop sunucusu) sunmak isterseniz `web.ports` satırındaki `127.0.0.1`
> bağlamasını kaldırmadan önce yukarıdaki **Güvenlik notu**'nu okuyun.

---

## Proje yapısı

```
sqli-lab/
├── docker-compose.yml      # db (MySQL 8) + web (PHP 8.2 / Apache) servisleri
├── web/
│   ├── Dockerfile
│   ├── inc/                # ortak yardımcılar (bağlantı, şablon, vb.)
│   └── html/               # her meydan okuma kendi klasöründe
└── db/                     # şema + başlangıç (seed) verisi; sıfırlama buradan okur
```

---

Yalnızca eğitim ve yetkili güvenlik testi içindir.
