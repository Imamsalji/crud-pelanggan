# ===== Data Kopi (List of Dictionary) =====
kopi_list = [
    {"kode": 1, "nama": "Espressoo", "harga": 15000},
    {"kode": 2, "nama": "FlatWhite", "harga": 30000},
    {"kode": 3, "nama": "Piccolooo", "harga": 35000},
    {"kode": 4, "nama": "Machiatoo", "harga": 45000},
    {"kode": 5, "nama": "Cold Brew", "harga": 50000},
]


# ===== Fungsi menampilkan menu kopi =====
def tampilkan_menu():
    print("\n=== MENU KOPI EL'S COFFEE ===")
    print("Kode | Nama Kopi     | Harga")
    for kopi in kopi_list:
        print(f"{kopi['kode']}    | {kopi['nama']:<12} | {kopi['harga']}")


# ===== Fungsi mencari kopi berdasarkan kode =====
def cari_kopi(kode):
    for kopi in kopi_list:
        if kopi["kode"] == kode:
            return kopi
    return None


# ===== Program Utama =====
print("===== PROGRAM KASIR EL'S COFFEE =====")

nama_kasir = input("Masukkan Nama Kasir   : ")
nama_pembeli = input("Masukkan Nama Pembeli : ")

jumlah_jenis = int(input("\nMasukkan jumlah jenis kopi yang dibeli: "))

total_bayar = 0

# ===== Perulangan sesuai jumlah jenis kopi =====
for i in range(jumlah_jenis):
    tampilkan_menu()

    print(f"\nPembelian ke-{i+1}")
    kode_kopi = int(input("Masukkan kode kopi    : "))
    jumlah_beli = int(input("Masukkan jumlah beli  : "))

    kopi = cari_kopi(kode_kopi)

    # ===== Percabangan =====
    if kopi is not None:
        total = jumlah_beli * kopi["harga"]
        total_bayar += total

        print(f"Nama Kopi   : {kopi['nama']}")
        print(f"Harga       : {kopi['harga']}")
        print(f"Subtotal    : {total}")
    else:
        print("Kode kopi tidak valid!")

# ===== Pembayaran =====
print("\n==============================")
print("Nama Kasir   :", nama_kasir)
print("Nama Pembeli :", nama_pembeli)
print("Total Bayar  :", total_bayar)

uang_bayar = int(input("Masukkan uang bayar: "))

if uang_bayar >= total_bayar:
    uang_kembali = uang_bayar - total_bayar
    print("Uang Kembali :", uang_kembali)
else:
    print("Uang tidak cukup!")
