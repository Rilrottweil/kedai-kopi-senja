# Dokumentasi Database - Entity Relationship Diagram (ERD)
## Kedai Kopi Senja (Sistem Informasi Kafe & POS)
**Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak 2026/2027**  
*SMKN 1 Katapang × PT Niaga Expert Teknologi*

---

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "places (customer) / processes (cashier)"
    USERS ||--o{ STOCK_INS : "records"
    MENUS ||--|{ RECIPE_ITEMS : "composed of"
    INGREDIENTS ||--|{ RECIPE_ITEMS : "used in"
    INGREDIENTS ||--o{ STOCK_INS : "received via"
    ORDERS ||--|{ ORDER_ITEMS : "contains"
    MENUS ||--o{ ORDER_ITEMS : "referenced by"

    USERS {
        bigint id PK
        string name
        string username "unique, nullable"
        string email "unique"
        string phone "unique, nullable (>= 10 digits)"
        enum role "kasir, manajer, pelanggan"
        string password
        boolean must_change_password "default: false"
        string api_token "unique, nullable"
        timestamp email_verified_at "nullable"
        timestamps created_at_updated_at
    }

    MENUS {
        bigint id PK
        string name "unique"
        string category "Kopi, Non-Kopi, Makanan"
        unsigned_integer price "Harga Jual Satuan"
        boolean is_active "default: true"
        timestamps created_at_updated_at
    }

    INGREDIENTS {
        bigint id PK
        string name
        string name_key "unique"
        enum unit "g, ml, pcs"
        decimal stock "Stok Fisik Real-time"
        decimal min_stock "Ambang Batas Alarm"
        unsigned_integer price_per_unit "Harga Satuan Supplier"
        timestamp price_updated_at "nullable"
        timestamps created_at_updated_at
    }

    RECIPE_ITEMS {
        bigint id PK
        bigint menu_id FK
        bigint ingredient_id FK
        decimal quantity "Takaran per Porsi (3 desimal)"
        timestamps created_at_updated_at
    }

    STOCK_INS {
        bigint id PK
        date date "Tanggal Pembelian/Restock"
        bigint ingredient_id FK
        decimal quantity "Jumlah Masuk"
        bigint created_by FK "User Manajer"
        timestamps created_at_updated_at
    }

    ORDERS {
        bigint id PK
        string code "unique (#PS-XXXX)"
        bigint customer_id FK "nullable (Pelanggan APK)"
        bigint cashier_id FK "nullable (Kasir Web)"
        enum source "kasir, apk"
        unsigned_tiny_integer table_number "1-10"
        enum payment_method "tunai, qris"
        enum status "baru, diproses, selesai, batal"
        unsigned_integer subtotal "Total Harga Menu"
        unsigned_integer service "5% dari Subtotal"
        unsigned_integer tax "10% dari (Subtotal + Service)"
        unsigned_integer total "Subtotal + Service + Tax"
        timestamps created_at_updated_at
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint menu_id FK "nullable on delete set null"
        string menu_name "Snapshot Nama Menu"
        unsigned_integer price "Snapshot Harga Menu"
        unsigned_integer quantity "Jumlah Porsi"
        timestamps created_at_updated_at
    }
```
