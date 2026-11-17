# Dokumentasi UML - Class Diagram
## Kedai Kopi Senja (Sistem Informasi Kafe & POS)
**Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak 2026/2027**  
*SMKN 1 Katapang × PT Niaga Expert Teknologi*

---

```mermaid
classDiagram
    direction TB

    class User {
        +int id
        +string name
        +string username
        +string email
        +string phone
        +enum role "kasir | manajer | pelanggan"
        +string password
        +boolean must_change_password
        +string api_token
        +isKasir() bool
        +isManajer() bool
        +isPelanggan() bool
    }

    class Menu {
        +int id
        +string name
        +string category "Kopi | Non-Kopi | Makanan"
        +int price
        +boolean is_active
        +getHppAttribute() float
        +getMarginAttribute() float
        +isAvailable() bool
    }

    class Ingredient {
        +int id
        +string name
        +string name_key
        +enum unit "g | ml | pcs"
        +float stock
        +float min_stock
        +int price_per_unit
        +timestamp price_updated_at
        +isLowStock() bool
    }

    class RecipeItem {
        +int id
        +int menu_id
        +int ingredient_id
        +float quantity
    }

    class StockIn {
        +int id
        +date date
        +int ingredient_id
        +float quantity
        +int created_by
    }

    class Order {
        +int id
        +string code
        +int customer_id
        +int cashier_id
        +enum source "kasir | apk"
        +int table_number
        +enum payment_method "tunai | qris"
        +enum status "baru | diproses | selesai | batal"
        +int subtotal
        +int service
        +int tax
        +int total
    }

    class OrderItem {
        +int id
        +int order_id
        +int menu_id
        +string menu_name
        +int price
        +int quantity
    }

    class OrderService {
        +createOrder(array data, User actor) Order
        +updateOrderStatus(Order order, string newStatus, User actor) Order
        +cancelOrder(Order order, User actor) Order
    }

    class KasirController {
        -OrderService orderService
        +pos(Request request) View
        +storeOrder(Request request) RedirectResponse
        +orders(Request request) View
        +struk(int id) View
        +updateStatus(Request request, int id) RedirectResponse
        +cancelOrder(int id) RedirectResponse
        +customerService(Request request) View
        +resetCustomerPassword(Request request, int id) RedirectResponse
    }

    class ManajerController {
        +dashboard() View
        +ingredients() View
        +storeIngredient(Request request) RedirectResponse
        +updateMinStock(Request request, int id) RedirectResponse
        +stockIn() View
        +storeStockIn(Request request) RedirectResponse
        +syncSupplier() RedirectResponse
        +menus() View
        +storeMenu(Request request) RedirectResponse
        +toggleMenuStatus(int id) RedirectResponse
        +updateRecipe(Request request, int id) RedirectResponse
        +destroyRecipeItem(int menuId, int recipeId) RedirectResponse
        +reports(Request request) View
    }

    class CustomerAuthController {
        +register(Request request) JsonResponse
        +login(Request request) JsonResponse
        +changePassword(Request request) JsonResponse
        +me(Request request) JsonResponse
    }

    class CustomerOrderController {
        -OrderService orderService
        +menus() JsonResponse
        +storeOrder(Request request) JsonResponse
        +myOrders(Request request) JsonResponse
        +showOrder(Request request, int id) JsonResponse
    }

    %% Relationships
    User "1" --> "*" Order : creates as cashier / customer
    User "1" --> "*" StockIn : records
    Menu "1" --> "*" RecipeItem : has many
    Ingredient "1" --> "*" RecipeItem : used in
    Ingredient "1" --> "*" StockIn : replenished
    Order "1" --> "*" OrderItem : contains
    Menu "1" --> "*" OrderItem : snapshotted
    OrderService ..> Order : manages
    KasirController ..> OrderService : delegates
    CustomerOrderController ..> OrderService : delegates
```
