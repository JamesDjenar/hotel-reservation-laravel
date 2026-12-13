# ERD — Hotel Reservation System

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    USERS ||--o{ PAYMENTS : memverifikasi
    ROOM_TYPES ||--o{ ROOMS : memiliki
    ROOMS ||--o{ BOOKINGS : dipesan
    BOOKINGS ||--o| PAYMENTS : memiliki
    ROOMS ||--o{ AMENITY_ROOM : memiliki
    AMENITIES ||--o{ AMENITY_ROOM : tersedia_di

    USERS {
        bigint id PK
        string name
        string email UK
        string role
        string phone
    }
    ROOM_TYPES {
        bigint id PK
        string name UK
        decimal base_price
        int capacity
    }
    ROOMS {
        bigint id PK
        bigint room_type_id FK
        string room_number UK
        decimal price_per_night
        string status
    }
    AMENITIES {
        bigint id PK
        string name UK
    }
    AMENITY_ROOM {
        bigint id PK
        bigint room_id FK
        bigint amenity_id FK
    }
    BOOKINGS {
        bigint id PK
        string booking_code UK
        bigint user_id FK
        bigint room_id FK
        date check_in
        date check_out
        decimal total_price
        string status
        datetime deleted_at
    }
    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        bigint verified_by FK
        string payment_reference UK
        decimal amount
        string status
        string proof_path
    }
```

## Relasi

- `users (1) — (N) bookings`: satu pembeli dapat memiliki banyak reservasi.
- `room_types (1) — (N) rooms`: satu tipe kamar memiliki banyak kamar fisik.
- `rooms (1) — (N) bookings`: satu kamar memiliki riwayat pemesanan pada waktu yang berbeda.
- `bookings (1) — (1) payments`: satu reservasi memiliki satu catatan pembayaran.
- `users (1) — (N) payments`: satu staff dapat memverifikasi banyak pembayaran.
- `rooms (N) — (N) amenities`: fasilitas kamar menggunakan pivot `amenity_room`.

Tabel inti: 7 tabel + 1 pivot Many-to-Many.
