import express, { Request, Response, NextFunction } from "express";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

// Get current filename and directory name for ES Modules
const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const PORT = 3000;

// Middleware
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Path to our persistent JSON database
const DB_PATH = path.join(__dirname, "local_db.json");

// Helper to load or initialize our database
function getDb() {
  if (!fs.existsSync(DB_PATH)) {
    const initialDb = {
      roles: [
        { id: 1, nama_role: "admin", deskripsi: "Administrator dengan akses penuh sistem" },
        { id: 2, nama_role: "kasir", deskripsi: "Kasir dengan akses mengelola pesanan offline/online" },
        { id: 3, nama_role: "customer", deskripsi: "Pelanggan dengan akses belanja online" }
      ],
      users: [
        { id: 1, username: "admin", email: "admin@sigmastore.com", password: "password", role_id: 1 },
        { id: 2, username: "kasir1", email: "kasir1@sigmastore.com", password: "password", role_id: 2 },
        { id: 3, username: "budi", email: "budi@gmail.com", password: "password", role_id: 3 }
      ],
      admins: [
        { id: 1, user_id: 1, nama_lengkap: "Super Admin Sigma", no_hp: "081234567890", foto: "default_avatar.png" }
      ],
      kasir: [
        { id: 1, user_id: 2, nama_lengkap: "Kasir Sigma Store", no_hp: "081234567891", foto: "default_avatar.png" }
      ],
      customers: [
        { id: 1, user_id: 3, nama_lengkap: "Budi Santoso", no_hp: "085712345678", foto: "default_avatar.png" }
      ],
      alamat: [
        { id: 1, customer_id: 1, label_alamat: "Rumah", penerima: "Budi Santoso", no_hp: "085712345678", provinsi: "DKI Jakarta", kota_kabupaten: "Jakarta Selatan", kecamatan: "Kebayoran Baru", kode_pos: "12110", detail_alamat: "Jl. Melati No. 45 RT 02 RW 05", status_utama: 1 }
      ],
      kategori: [
        { id: 1, nama_kategori: "Handphone & Gadget", slug: "handphone-gadget" },
        { id: 2, nama_kategori: "Komputer & Laptop", slug: "komputer-laptop" },
        { id: 3, nama_kategori: "Aksesoris Elektronik", slug: "aksesoris-elektronik" },
        { id: 4, nama_kategori: "Pakaian Pria", slug: "pakaian-pria" }
      ],
      brand: [
        { id: 1, nama_brand: "Apple", slug: "apple" },
        { id: 2, nama_brand: "Samsung", slug: "samsung" },
        { id: 3, nama_brand: "Asus", slug: "asus" },
        { id: 4, nama_brand: "Xiaomi", slug: "xiaomi" }
      ],
      produk: [
        { id: 1, kategori_id: 1, brand_id: 1, sku: "AP-IP15P", barcode: "195949023141", nama_produk: "iPhone 15 Pro 128GB", slug: "iphone-15-pro-128gb", deskripsi: "Apple iPhone 15 Pro, body titanium, chip A17 Pro super kencang, kamera 48MP.", harga: 20999000.00, diskon: 5.00, stok: 15, min_stok: 3, berat: 187, foto_utama: "iphone15pro.png", status: "aktif", unggulan: 1 },
        { id: 2, kategori_id: 1, brand_id: 2, sku: "SS-S24U", barcode: "880609530491", nama_produk: "Samsung Galaxy S24 Ultra 256GB", slug: "samsung-galaxy-s24-ultra-256gb", deskripsi: "Samsung Galaxy S24 Ultra, AI camera 200MP, layar cerah Dynamic AMOLED 2X, S-Pen included.", harga: 21999000.00, diskon: 10.00, stok: 8, min_stok: 2, berat: 232, foto_utama: "s24ultra.png", status: "aktif", unggulan: 1 },
        { id: 3, kategori_id: 2, brand_id: 3, sku: "AS-ROGG16", barcode: "471108190281", nama_produk: "ASUS ROG Zephyrus G16", slug: "asus-rog-zephyrus-g16", deskripsi: "Laptop gaming tipis premium Asus ROG Zephyrus G16, Intel Core i9, RTX 4070, RAM 32GB, SSD 1TB.", harga: 35999000.00, diskon: 0.00, stok: 5, min_stok: 2, berat: 1850, foto_utama: "rog_g16.png", status: "aktif", unggulan: 1 },
        { id: 4, kategori_id: 3, brand_id: 4, sku: "XM-PWB20", barcode: "693417772341", nama_produk: "Redmi Power Bank 20000mAh 18W", slug: "redmi-power-bank-20000mah-18w", deskripsi: "Power bank berkapasitas besar dari Xiaomi, fast charging 18W, dual port input/output.", harga: 249000.00, diskon: 15.00, stok: 50, min_stok: 10, berat: 420, foto_utama: "powerbank_redmi.png", status: "aktif", unggulan: 0 }
      ],
      produk_gambar: [],
      kurir: [
        { id: 1, nama_kurir: "JNE", layanan: "REG (Reguler)", tarif_per_kg: 10000 },
        { id: 2, nama_kurir: "JNE", layanan: "YES (Yakin Esok Sampai)", tarif_per_kg: 22000 },
        { id: 3, nama_kurir: "SiCepat", layanan: "REG (Reguler)", tarif_per_kg: 9000 },
        { id: 4, nama_kurir: "POS Indonesia", layanan: "Kilat Khusus", tarif_per_kg: 8000 }
      ],
      banner: [
        { id: 1, judul: "Mega Promo Gadget Impian", deskripsi: "Dapatkan diskon hingga 15% untuk iPhone dan Samsung Galaxy terbaru hanya di Sigma Store!", gambar: "https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=1200&q=80", link: "#" },
        { id: 2, judul: "Laptop Gaming Super Gahar", deskripsi: "ASUS ROG & TUF Gaming sikat habis! Free aksesoris gaming eksklusif.", gambar: "https://images.unsplash.com/photo-1607082349566-187342175e2f?auto=format&fit=crop&w=1200&q=80", link: "#" }
      ],
      voucher: [
        { id: 1, kode_voucher: "SIGMAGADGET", tipe: "nominal", nilai: 500000, min_belanja: 10000000, kuota: 50, tanggal_mulai: "2026-01-01", tanggal_berakhir: "2026-12-31", status: "aktif" },
        { id: 2, kode_voucher: "SIGMAMERDEKA", tipe: "persen", nilai: 10, min_belanja: 150000, kuota: 100, tanggal_mulai: "2026-08-01", tanggal_berakhir: "2026-08-31", status: "aktif" }
      ],
      cart_item: [],
      orders: [
        { id: 1, kode_order: "ORD-20260721-0001", customer_id: 1, tanggal_order: "2026-07-20 14:32:00", total_belanja: 20999000.00, potongan_voucher: 500000.00, ongkir: 10000.00, total_bayar: 20509000.00, status_order: "diproses", catatan: "Tolong bungkus bubble wrap tebal.", alamat_pengiriman: "Budi Santoso - 085712345678 - DKI Jakarta, Jakarta Selatan, Kebayoran Baru, 12110 (Jl. Melati No. 45 RT 02 RW 05)", kurir_info: "JNE - REG (Reguler)", resi: "JN0923847291" }
      ],
      order_detail: [
        { id: 1, order_id: 1, produk_id: 1, nama_produk: "iPhone 15 Pro 128GB", harga_beli: 20999000.00, diskon: 5.00, qty: 1, subtotal: 19949050.00 }
      ],
      payments: [
        { id: 1, order_id: 1, metode_pembayaran: "transfer", bukti_pembayaran: "bukti_dummy.png", status_pembayaran: "terverifikasi", tanggal_bayar: "2026-07-20 14:40:00", verifikator_user_id: 1 }
      ],
      review: [
        { id: 1, customer_id: 1, produk_id: 1, rating: 5, ulasan: "Iphone-nya ori 100%, pengiriman cepat banget dan dibungkus rapi. Terima kasih Sigma Store!", balasan_admin: "Terima kasih banyak Kak Budi atas ulasannya! Selamat menikmati device barunya.", created_at: "2026-07-20 18:00:00" }
      ],
      activity_log: [
        { id: 1, user_id: 1, aktivitas: "Login Admin", detail: "Admin login sukses", ip_address: "127.0.0.1", created_at: "2026-07-21 09:00:00" },
        { id: 2, user_id: 3, aktivitas: "Checkout", detail: "Checkout sukses ORD-20260721-0001", ip_address: "127.0.0.1", created_at: "2026-07-20 14:32:00" }
      ],
      settings: {
        nama_toko: "SIGMA STORE",
        alamat_toko: "Ruko Emerald Blok B No. 12, Sudirman, Jakarta Selatan",
        no_telp_toko: "021-99887766",
        email_toko: "support@sigmastore.com",
        instagram_toko: "@sigmastore_official",
        logo_toko: "logo.png"
      }
    };
    fs.writeFileSync(DB_PATH, JSON.stringify(initialDb, null, 2), "utf8");
  }
  return JSON.parse(fs.readFileSync(DB_PATH, "utf8"));
}

function saveDb(db: any) {
  fs.writeFileSync(DB_PATH, JSON.stringify(db, null, 2), "utf8");
}

// Current logged in session emulation (In-memory simple session for single-user preview)
let currentSession: any = {
  user: null
};

// Router Helper to Stitch PHP templates (Simple PHP includes parser)
function stitchTemplate(filePath: string): string {
  if (!fs.existsSync(filePath)) {
    return `<h3>File ${path.basename(filePath)} not found</h3>`;
  }
  let content = fs.readFileSync(filePath, "utf8");
  const fileDir = path.dirname(filePath);

  // Parse all <?php ... ?> blocks
  content = content.replace(/<\?php([\s\S]*?)\?>/g, (match, p1) => {
    // Check if there are any include/require statements in this block
    const phpIncludeRegex = /(?:include|require)(?:_once)?\s*[\s(]*['"]([^'"]+)['"][\s)]*;/g;
    let includeMatches;
    let stitchedParts: string[] = [];
    let hasIncludes = false;

    while ((includeMatches = phpIncludeRegex.exec(p1)) !== null) {
      hasIncludes = true;
      const includePathRaw = includeMatches[1];
      let targetPath = path.resolve(fileDir, includePathRaw);
      
      if (!fs.existsSync(targetPath)) {
        targetPath = path.resolve(__dirname, includePathRaw);
      }
      
      if (fs.existsSync(targetPath)) {
        stitchedParts.push(stitchTemplate(targetPath));
      } else {
        stitchedParts.push(`<!-- Included file not found: ${includePathRaw} -->`);
      }
    }

    if (hasIncludes) {
      return stitchedParts.join("\n");
    } else {
      return ""; // Strip non-include PHP block completely!
    }
  });

  // Also strip any other PHP start/end or echo tags just in case
  content = content.replace(/<\?php\s*/g, "");
  content = content.replace(/\s*\?>/g, "");
  content = content.replace(/<\?=([\s\S]*?)\?>/g, "");

  return content;
}

// Emulate PHP Include/Require for Pages
app.use((req: Request, res: Response, next: NextFunction) => {
  const urlPath = req.path;
  
  // If request is for a file or a page and not under /api/
  if ((urlPath === "/" || urlPath.endsWith(".php")) && !urlPath.startsWith("/api/")) {
    const publicPages = ["/login.php", "/register.php", "/forgot-password.php", "/reset-password.php"];
    
    // Redirect unauthorized users to login page
    if (!currentSession.user && !publicPages.includes(urlPath)) {
      return res.redirect("/login.php");
    }

    // Role-based Access Control (RBAC) security check
    if (currentSession.user) {
      const role = currentSession.user.role_name;
      if (urlPath.startsWith("/admin/") && role !== "admin") {
        return res.redirect(role === "kasir" ? "/kasir/index.php" : "/index.php");
      }
      if (urlPath.startsWith("/kasir/") && role !== "kasir" && role !== "admin") {
        return res.redirect(role === "admin" ? "/admin/index.php" : "/index.php");
      }
      if (urlPath.startsWith("/customer/") && role !== "customer") {
        return res.redirect(role === "admin" ? "/admin/index.php" : "/kasir/index.php");
      }
    }

    let resolvedPath = "";
    if (urlPath === "/" || urlPath === "/index.php") {
      resolvedPath = path.join(__dirname, "index.php");
    } else {
      resolvedPath = path.join(__dirname, urlPath);
    }

    if (fs.existsSync(resolvedPath)) {
      let html = stitchTemplate(resolvedPath);
      
      // Inject session variables directly into frontend so JS can access easily
      const sessionScript = `
        <script>
          window.PHP_SESSION = ${JSON.stringify(currentSession)};
        </script>
      `;
      
      if (html.includes("</head>")) {
        html = html.replace("</head>", `${sessionScript}</head>`);
      } else {
        html = sessionScript + html;
      }

      return res.send(html);
    }
  }
  next();
});

// Serve assets directory
app.use("/assets", express.static(path.join(__dirname, "assets")));
// Handle generic image placeholder request
app.get("/assets/images/:img", (req, res) => {
  // Return placeholder
  res.redirect(`https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?auto=format&fit=crop&w=400&q=80`);
});

// ==========================================
// API EMULATOR ENDPOINTS (MOCKS)
// ==========================================

// 1. Authentication
app.post("/api/login.php", (req: Request, res: Response) => {
  const { username, password } = req.body;
  const db = getDb();
  
  const user = db.users.find(
    (u: any) => u.username === username && u.password === password
  );

  if (!user) {
    return res.status(401).json({ status: "error", message: "Username atau password salah!" });
  }

  // Find Role
  const role = db.roles.find((r: any) => r.id === user.role_id);
  const roleName = role ? role.nama_role : "customer";

  // Find profile details
  let namaLengkap = user.username;
  let customerId = null;

  if (roleName === "admin") {
    const profile = db.admins.find((a: any) => a.user_id === user.id);
    if (profile) namaLengkap = profile.nama_lengkap;
  } else if (roleName === "kasir") {
    const profile = db.kasir.find((k: any) => k.user_id === user.id);
    if (profile) namaLengkap = profile.nama_lengkap;
  } else {
    const profile = db.customers.find((c: any) => c.user_id === user.id);
    if (profile) {
      namaLengkap = profile.nama_lengkap;
      customerId = profile.id;
    }
  }

  currentSession = {
    user: {
      id: user.id,
      username: user.username,
      email: user.email,
      role_id: user.role_id,
      role_name: roleName,
      nama_lengkap: namaLengkap,
      customer_id: customerId
    }
  };

  // Add Log
  db.activity_log.unshift({
    id: db.activity_log.length + 1,
    user_id: user.id,
    aktivitas: "Login",
    detail: `User ${user.username} login dengan role ${roleName}`,
    ip_address: "127.0.0.1",
    created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
  });
  saveDb(db);

  res.json({
    status: "success",
    message: `Selamat datang kembali, ${namaLengkap}!`,
    redirect: roleName === "admin" ? "/admin/index.php" : (roleName === "kasir" ? "/kasir/index.php" : "/index.php")
  });
});

app.post("/api/register.php", (req: Request, res: Response) => {
  const { username, email, password, nama_lengkap, no_hp } = req.body;
  const db = getDb();

  if (db.users.some((u: any) => u.username === username || u.email === email)) {
    return res.status(400).json({ status: "error", message: "Username atau Email sudah terdaftar!" });
  }

  const newUser = {
    id: db.users.length + 1,
    username,
    email,
    password, // Native plaintext for simpler mock/demo, but SQL uses standard bcrypt
    role_id: 3 // customer
  };
  db.users.push(newUser);

  const newCustomer = {
    id: db.customers.length + 1,
    user_id: newUser.id,
    nama_lengkap,
    no_hp,
    foto: "default_avatar.png"
  };
  db.customers.push(newCustomer);

  // Initialize cart
  const newCart = {
    id: db.cart_item.length + 1,
    customer_id: newCustomer.id
  };

  // Add default address
  db.alamat.push({
    id: db.alamat.length + 1,
    customer_id: newCustomer.id,
    label_alamat: "Rumah",
    penerima: nama_lengkap,
    no_hp: no_hp,
    provinsi: "DKI Jakarta",
    kota_kabupaten: "Jakarta",
    kecamatan: "Kebayoran",
    kode_pos: "12345",
    detail_alamat: "Alamat default baru",
    status_utama: 1
  });

  // Add log
  db.activity_log.unshift({
    id: db.activity_log.length + 1,
    user_id: newUser.id,
    aktivitas: "Register",
    detail: `Customer ${username} berhasil mendaftar`,
    ip_address: "127.0.0.1",
    created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
  });

  saveDb(db);

  res.json({ status: "success", message: "Registrasi berhasil! Silakan login." });
});

app.get("/api/logout.php", (req: Request, res: Response) => {
  const db = getDb();
  if (currentSession.user) {
    db.activity_log.unshift({
      id: db.activity_log.length + 1,
      user_id: currentSession.user.id,
      aktivitas: "Logout",
      detail: `User ${currentSession.user.username} logout`,
      ip_address: "127.0.0.1",
      created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
    });
    saveDb(db);
  }
  
  currentSession = { user: null };
  res.redirect("/login.php");
});

app.get("/api/session.php", (req: Request, res: Response) => {
  res.json(currentSession);
});

// 2. Products API
app.get("/api/products.php", (req: Request, res: Response) => {
  const db = getDb();
  let products = [...db.produk];

  // Filtering
  const categorySlug = req.query.category as string;
  const brandSlug = req.query.brand as string;
  const search = req.query.search as string;

  if (categorySlug) {
    const cat = db.kategori.find((c: any) => c.slug === categorySlug);
    if (cat) products = products.filter((p: any) => p.kategori_id === cat.id);
  }

  if (brandSlug) {
    const br = db.brand.find((b: any) => b.slug === brandSlug);
    if (br) products = products.filter((p: any) => p.brand_id === br.id);
  }

  if (search) {
    const s = search.toLowerCase();
    products = products.filter(
      (p: any) =>
        p.nama_produk.toLowerCase().includes(s) ||
        p.sku.toLowerCase().includes(s) ||
        p.deskripsi.toLowerCase().includes(s)
    );
  }

  res.json(products);
});

app.get("/api/categories.php", (req: Request, res: Response) => {
  const db = getDb();
  res.json(db.kategori);
});

app.get("/api/brands.php", (req: Request, res: Response) => {
  const db = getDb();
  res.json(db.brand);
});

// Admin Products CRUD
app.post("/api/admin/products.php", (req: Request, res: Response) => {
  const db = getDb();
  const { action, id, nama_produk, sku, barcode, kategori_id, brand_id, harga, diskon, stok, min_stok, berat, deskripsi, status, unggulan } = req.body;

  if (action === "create") {
    const newP = {
      id: db.produk.length > 0 ? Math.max(...db.produk.map((p: any) => p.id)) + 1 : 1,
      kategori_id: Number(kategori_id),
      brand_id: Number(brand_id),
      sku,
      barcode,
      nama_produk,
      slug: nama_produk.toLowerCase().replace(/[^a-z0-9]+/g, "-"),
      deskripsi,
      harga: Number(harga),
      diskon: Number(diskon || 0),
      stok: Number(stok),
      min_stok: Number(min_stok || 5),
      berat: Number(berat || 0),
      foto_utama: "iphone15pro.png", // default
      status: status || "aktif",
      unggulan: unggulan ? 1 : 0
    };
    db.produk.push(newP);
    saveDb(db);
    return res.json({ status: "success", message: "Produk berhasil ditambahkan!" });
  }

  if (action === "update") {
    const index = db.produk.findIndex((p: any) => p.id === Number(id));
    if (index !== -1) {
      db.produk[index] = {
        ...db.produk[index],
        nama_produk,
        sku,
        barcode,
        kategori_id: Number(kategori_id),
        brand_id: Number(brand_id),
        harga: Number(harga),
        diskon: Number(diskon || 0),
        stok: Number(stok),
        min_stok: Number(min_stok || 5),
        berat: Number(berat || 0),
        deskripsi,
        status: status || "aktif",
        unggulan: unggulan ? 1 : 0
      };
      saveDb(db);
      return res.json({ status: "success", message: "Produk berhasil diperbarui!" });
    }
  }

  if (action === "delete") {
    db.produk = db.produk.filter((p: any) => p.id !== Number(id));
    saveDb(db);
    return res.json({ status: "success", message: "Produk berhasil dihapus!" });
  }

  res.status(400).json({ status: "error", message: "Aksi tidak dikenal" });
});

// Admin Categories CRUD
app.post("/api/admin/categories.php", (req: Request, res: Response) => {
  const db = getDb();
  const { action, id, nama_kategori } = req.body;

  if (action === "create") {
    const newC = {
      id: db.kategori.length > 0 ? Math.max(...db.kategori.map((c: any) => c.id)) + 1 : 1,
      nama_kategori,
      slug: nama_kategori.toLowerCase().replace(/[^a-z0-9]+/g, "-")
    };
    db.kategori.push(newC);
    saveDb(db);
    return res.json({ status: "success", message: "Kategori berhasil ditambahkan!" });
  }

  if (action === "update") {
    const index = db.kategori.findIndex((c: any) => c.id === Number(id));
    if (index !== -1) {
      db.kategori[index].nama_kategori = nama_kategori;
      db.kategori[index].slug = nama_kategori.toLowerCase().replace(/[^a-z0-9]+/g, "-");
      saveDb(db);
      return res.json({ status: "success", message: "Kategori berhasil diperbarui!" });
    }
  }

  if (action === "delete") {
    db.kategori = db.kategori.filter((c: any) => c.id !== Number(id));
    saveDb(db);
    return res.json({ status: "success", message: "Kategori berhasil dihapus!" });
  }

  res.status(400).json({ status: "error", message: "Aksi tidak dikenal" });
});

// Admin Brands CRUD
app.post("/api/admin/brands.php", (req: Request, res: Response) => {
  const db = getDb();
  const { action, id, nama_brand } = req.body;

  if (action === "create") {
    const newB = {
      id: db.brand.length > 0 ? Math.max(...db.brand.map((b: any) => b.id)) + 1 : 1,
      nama_brand,
      slug: nama_brand.toLowerCase().replace(/[^a-z0-9]+/g, "-")
    };
    db.brand.push(newB);
    saveDb(db);
    return res.json({ status: "success", message: "Brand berhasil ditambahkan!" });
  }

  if (action === "update") {
    const index = db.brand.findIndex((b: any) => b.id === Number(id));
    if (index !== -1) {
      db.brand[index].nama_brand = nama_brand;
      db.brand[index].slug = nama_brand.toLowerCase().replace(/[^a-z0-9]+/g, "-");
      saveDb(db);
      return res.json({ status: "success", message: "Brand berhasil diperbarui!" });
    }
  }

  if (action === "delete") {
    db.brand = db.brand.filter((b: any) => b.id !== Number(id));
    saveDb(db);
    return res.json({ status: "success", message: "Brand berhasil dihapus!" });
  }

  res.status(400).json({ status: "error", message: "Aksi tidak dikenal" });
});

// Admin Users Management CRUD
app.get("/api/admin/users.php", (req: Request, res: Response) => {
  const db = getDb();
  const usersList = db.users.map((u: any) => {
    const role = db.roles.find((r: any) => r.id === u.role_id);
    let namaLengkap = u.username;
    let noHp = "-";
    let foto = "default_avatar.png";

    if (u.role_id === 1) {
      const p = db.admins.find((a: any) => a.user_id === u.id);
      if (p) { namaLengkap = p.nama_lengkap; noHp = p.no_hp || "-"; if (p.foto) foto = p.foto; }
    } else if (u.role_id === 2) {
      const p = db.kasir.find((k: any) => k.user_id === u.id);
      if (p) { namaLengkap = p.nama_lengkap; noHp = p.no_hp || "-"; if (p.foto) foto = p.foto; }
    } else {
      const p = db.customers.find((c: any) => c.user_id === u.id);
      if (p) { namaLengkap = p.nama_lengkap; noHp = p.no_hp || "-"; if (p.foto) foto = p.foto; }
    }

    return {
      id: u.id,
      username: u.username,
      email: u.email,
      role_id: u.role_id,
      role_name: role ? role.nama_role : "customer",
      nama_lengkap: namaLengkap,
      no_hp: noHp,
      foto: foto
    };
  });

  res.json({ status: "success", data: usersList, roles: db.roles });
});

app.post("/api/admin/users.php", (req: Request, res: Response) => {
  const db = getDb();
  const { action, id, username, email, password, role_id, nama_lengkap, no_hp } = req.body;

  if (action === "create") {
    if (db.users.some((u: any) => u.username === username || u.email === email)) {
      return res.status(400).json({ status: "error", message: "Username atau Email sudah terdaftar!" });
    }

    const newId = db.users.length > 0 ? Math.max(...db.users.map((u: any) => u.id)) + 1 : 1;
    const roleIdNum = Number(role_id) || 3;

    const newUser = {
      id: newId,
      username: username,
      email: email,
      password: password || "password",
      role_id: roleIdNum
    };
    db.users.push(newUser);

    if (roleIdNum === 1) {
      db.admins.push({
        id: db.admins.length + 1,
        user_id: newId,
        nama_lengkap: nama_lengkap || username,
        no_hp: no_hp || "-",
        foto: "default_avatar.png"
      });
    } else if (roleIdNum === 2) {
      db.kasir.push({
        id: db.kasir.length + 1,
        user_id: newId,
        nama_lengkap: nama_lengkap || username,
        no_hp: no_hp || "-",
        foto: "default_avatar.png"
      });
    } else {
      db.customers.push({
        id: db.customers.length + 1,
        user_id: newId,
        nama_lengkap: nama_lengkap || username,
        no_hp: no_hp || "-",
        foto: "default_avatar.png"
      });
    }

    saveDb(db);
    return res.json({ status: "success", message: "User baru berhasil ditambahkan!" });
  }

  if (action === "update") {
    const userIndex = db.users.findIndex((u: any) => u.id === Number(id));
    if (userIndex === -1) {
      return res.status(404).json({ status: "error", message: "User tidak ditemukan!" });
    }

    const duplicate = db.users.some((u: any) => u.id !== Number(id) && (u.username === username || u.email === email));
    if (duplicate) {
      return res.status(400).json({ status: "error", message: "Username atau Email sudah digunakan oleh user lain!" });
    }

    const roleIdNum = Number(role_id) || db.users[userIndex].role_id;
    db.users[userIndex].username = username;
    db.users[userIndex].email = email;
    db.users[userIndex].role_id = roleIdNum;
    if (password && password.trim() !== "") {
      db.users[userIndex].password = password;
    }

    let profAdmin = db.admins.find((a: any) => a.user_id === Number(id));
    let profKasir = db.kasir.find((k: any) => k.user_id === Number(id));
    let profCust = db.customers.find((c: any) => c.user_id === Number(id));

    if (roleIdNum === 1) {
      if (profAdmin) { profAdmin.nama_lengkap = nama_lengkap; profAdmin.no_hp = no_hp; }
      else { db.admins.push({ id: db.admins.length + 1, user_id: Number(id), nama_lengkap, no_hp, foto: "default_avatar.png" }); }
    } else if (roleIdNum === 2) {
      if (profKasir) { profKasir.nama_lengkap = nama_lengkap; profKasir.no_hp = no_hp; }
      else { db.kasir.push({ id: db.kasir.length + 1, user_id: Number(id), nama_lengkap, no_hp, foto: "default_avatar.png" }); }
    } else {
      if (profCust) { profCust.nama_lengkap = nama_lengkap; profCust.no_hp = no_hp; }
      else { db.customers.push({ id: db.customers.length + 1, user_id: Number(id), nama_lengkap, no_hp, foto: "default_avatar.png" }); }
    }

    saveDb(db);
    return res.json({ status: "success", message: "Data user berhasil diperbarui!" });
  }

  if (action === "delete") {
    const userIdNum = Number(id);
    if (userIdNum === 1) {
      return res.status(400).json({ status: "error", message: "User Super Admin Utama tidak dapat dihapus!" });
    }

    db.users = db.users.filter((u: any) => u.id !== userIdNum);
    db.admins = db.admins.filter((a: any) => a.user_id !== userIdNum);
    db.kasir = db.kasir.filter((k: any) => k.user_id !== userIdNum);
    db.customers = db.customers.filter((c: any) => c.user_id !== userIdNum);

    saveDb(db);
    return res.json({ status: "success", message: "User berhasil dihapus!" });
  }

  res.status(400).json({ status: "error", message: "Aksi tidak dikenal!" });
});

// Admin Customers Management API
app.get("/api/admin/customers.php", (req: Request, res: Response) => {
  const db = getDb();
  const customersList = db.customers.map((c: any) => {
    const user = db.users.find((u: any) => u.id === c.user_id);
    const mainAddress = db.alamat.find((a: any) => a.customer_id === c.id && a.status_utama === 1) 
      || db.alamat.find((a: any) => a.customer_id === c.id);
    
    let alamatStr = "Belum Mengisi Alamat";
    if (mainAddress) {
      alamatStr = `${mainAddress.detail_alamat || ""}, ${mainAddress.kecamatan || ""}, ${mainAddress.kota_kabupaten || ""}, ${mainAddress.provinsi || ""}`.replace(/^,\s*|,\s*$/g, "");
    }

    const customerOrders = db.orders.filter((o: any) => o.customer_id === c.id);
    const totalBelanja = customerOrders
      .filter((o: any) => o.status_order !== "dibatalkan")
      .reduce((sum: number, o: any) => sum + (o.total_bayar || 0), 0);

    return {
      id: c.id,
      user_id: c.user_id,
      nama_lengkap: c.nama_lengkap || user?.username || "Customer",
      username: user?.username || "-",
      email: user?.email || "-",
      no_hp: c.no_hp || "-",
      foto: c.foto && c.foto.startsWith("http") ? c.foto : "default_avatar.png",
      alamat_utama: alamatStr,
      total_belanja: totalBelanja,
      total_orders: customerOrders.length,
      orders: customerOrders.map((o: any) => ({
        kode_order: o.kode_order,
        tanggal_order: o.tanggal_order,
        total_bayar: o.total_bayar,
        status_order: o.status_order
      }))
    };
  });

  res.json({ status: "success", data: customersList });
});

app.post("/api/admin/customers.php", (req: Request, res: Response) => {
  const db = getDb();
  const { action, id, nama_lengkap, email, no_hp } = req.body;

  if (action === "update") {
    const cust = db.customers.find((c: any) => c.id === Number(id));
    if (!cust) {
      return res.status(404).json({ status: "error", message: "Customer tidak ditemukan!" });
    }

    cust.nama_lengkap = nama_lengkap;
    cust.no_hp = no_hp;

    const user = db.users.find((u: any) => u.id === cust.user_id);
    if (user && email) {
      user.email = email;
    }

    saveDb(db);
    return res.json({ status: "success", message: "Data customer berhasil diperbarui!" });
  }

  if (action === "delete") {
    const cust = db.customers.find((c: any) => c.id === Number(id));
    if (cust) {
      const userId = cust.user_id;
      db.customers = db.customers.filter((c: any) => c.id !== Number(id));
      db.users = db.users.filter((u: any) => u.id !== userId);
      db.alamat = db.alamat.filter((a: any) => a.customer_id !== Number(id));
      saveDb(db);
      return res.json({ status: "success", message: "Customer berhasil dihapus!" });
    }
    return res.status(404).json({ status: "error", message: "Customer tidak ditemukan!" });
  }

  res.status(400).json({ status: "error", message: "Aksi tidak valid" });
});

// 3. Cart API
app.get("/api/cart.php", (req: Request, res: Response) => {
  const db = getDb();
  const customerId = currentSession.user ? currentSession.user.customer_id : 1; // fallback to user budi
  
  const items = db.cart_item.filter((item: any) => item.customer_id === customerId);
  const cartWithProducts = items.map((item: any) => {
    const p = db.produk.find((prod: any) => prod.id === item.produk_id);
    return {
      id: item.id,
      produk_id: item.produk_id,
      qty: item.qty,
      nama_produk: p?.nama_produk || "Produk Hilang",
      harga: p?.harga || 0,
      diskon: p?.diskon || 0,
      foto_utama: p?.foto_utama || "default_product.png",
      subtotal: ((p?.harga || 0) * (1 - (p?.diskon || 0) / 100)) * item.qty
    };
  });

  res.json({
    status: "success",
    items: cartWithProducts,
    total: cartWithProducts.reduce((sum: number, item: any) => sum + item.subtotal, 0)
  });
});

app.post("/api/cart.php", (req: Request, res: Response) => {
  const db = getDb();
  const customerId = currentSession.user ? currentSession.user.customer_id : 1;
  const { action, produk_id, qty } = req.body;

  if (action === "add") {
    const prodId = Number(produk_id);
    const itemQty = Number(qty || 1);
    
    // Check if product exists and check stock
    const p = db.produk.find((prod: any) => prod.id === prodId);
    if (!p) {
      return res.status(404).json({ status: "error", message: "Produk tidak ditemukan!" });
    }
    
    const existing = db.cart_item.find(
      (item: any) => item.customer_id === customerId && item.produk_id === prodId
    );

    if (existing) {
      if (existing.qty + itemQty > p.stok) {
        return res.status(400).json({ status: "error", message: "Stok produk tidak mencukupi!" });
      }
      existing.qty += itemQty;
    } else {
      if (itemQty > p.stok) {
        return res.status(400).json({ status: "error", message: "Stok produk tidak mencukupi!" });
      }
      db.cart_item.push({
        id: db.cart_item.length > 0 ? Math.max(...db.cart_item.map((i: any) => i.id)) + 1 : 1,
        customer_id: customerId,
        produk_id: prodId,
        qty: itemQty
      });
    }

    saveDb(db);
    return res.json({ status: "success", message: "Produk berhasil ditambahkan ke keranjang!" });
  }

  if (action === "update") {
    const itemId = Number(req.body.id);
    const newQty = Number(qty);

    const item = db.cart_item.find((i: any) => i.id === itemId);
    if (item) {
      const p = db.produk.find((prod: any) => prod.id === item.produk_id);
      if (p && newQty > p.stok) {
        return res.status(400).json({ status: "error", message: "Stok produk tidak mencukupi!" });
      }
      item.qty = newQty;
      saveDb(db);
      return res.json({ status: "success", message: "Keranjang berhasil diperbarui!" });
    }
  }

  if (action === "delete") {
    const itemId = Number(req.body.id);
    db.cart_item = db.cart_item.filter((i: any) => i.id !== itemId);
    saveDb(db);
    return res.json({ status: "success", message: "Item berhasil dihapus dari keranjang!" });
  }

  res.status(400).json({ status: "error", message: "Aksi tidak dikenal" });
});

// Voucher Check API
app.post("/api/voucher.php", (req: Request, res: Response) => {
  const { kode_voucher, total_belanja } = req.body;
  const db = getDb();
  
  const v = db.voucher.find(
    (voucher: any) => voucher.kode_voucher === kode_voucher && voucher.status === "aktif"
  );

  if (!v) {
    return res.json({ status: "error", message: "Voucher tidak valid atau sudah kadaluwarsa!" });
  }

  if (total_belanja < v.min_belanja) {
    return res.json({
      status: "error",
      message: `Minimum belanja untuk voucher ini adalah Rp ${v.min_belanja.toLocaleString()}`
    });
  }

  let potongan = 0;
  if (v.tipe === "nominal") {
    potongan = Number(v.nilai);
  } else {
    potongan = (Number(v.nilai) / 100) * total_belanja;
  }

  res.json({
    status: "success",
    message: "Voucher berhasil digunakan!",
    voucher: v,
    potongan: potongan
  });
});

// 4. Checkout and Orders
app.post("/api/checkout.php", (req: Request, res: Response) => {
  const db = getDb();
  const customerId = currentSession.user ? currentSession.user.customer_id : 1;
  const { alamat_id, kurir_id, kode_voucher, catatan, metode_pembayaran } = req.body;

  // Get active cart items
  const items = db.cart_item.filter((item: any) => item.customer_id === customerId);
  if (items.length === 0) {
    return res.status(400).json({ status: "error", message: "Keranjang belanja kosong!" });
  }

  // Calculate shopping details
  let totalBelanja = 0;
  const orderDetails: any[] = [];

  for (const item of items) {
    const p = db.produk.find((prod: any) => prod.id === item.produk_id);
    if (!p || p.stok < item.qty) {
      return res.status(400).json({ status: "error", message: `Stok produk ${p?.nama_produk || ''} tidak mencukupi!` });
    }
    
    const discountedPrice = p.harga * (1 - p.diskon / 100);
    const subtotal = discountedPrice * item.qty;
    totalBelanja += subtotal;

    orderDetails.push({
      produk_id: p.id,
      nama_produk: p.nama_produk,
      harga_beli: p.harga,
      diskon: p.diskon,
      qty: item.qty,
      subtotal: subtotal
    });

    // Reduce product stock
    p.stok -= item.qty;
  }

  // Handle Voucher
  let potongan = 0;
  if (kode_voucher) {
    const v = db.voucher.find((voucher: any) => voucher.kode_voucher === kode_voucher && voucher.status === "aktif");
    if (v && totalBelanja >= v.min_belanja) {
      if (v.tipe === "nominal") {
        potongan = Number(v.nilai);
      } else {
        potongan = (Number(v.nilai) / 100) * totalBelanja;
      }
      v.kuota -= 1;
    }
  }

  // Get Shipping
  const kr = db.kurir.find((k: any) => k.id === Number(kurir_id)) || db.kurir[0];
  const ongkir = kr ? Number(kr.tarif_per_kg) : 10000;

  // Total Bayar
  const totalBayar = totalBelanja - potongan + ongkir;

  // Get Alamat
  const al = db.alamat.find((a: any) => a.id === Number(alamat_id)) || db.alamat[0];
  const alamatStr = `${al.penerima} - ${al.no_hp} - ${al.provinsi}, ${al.kota_kabupaten}, ${al.kecamatan}, ${al.kode_pos} (${al.detail_alamat})`;

  // Order Code generator
  const todayStr = new Date().toISOString().slice(0, 10).replace(/-/g, "");
  const orderCount = db.orders.length + 1;
  const kodeOrder = `ORD-${todayStr}-${String(orderCount).padStart(4, "0")}`;

  const newOrder = {
    id: db.orders.length > 0 ? Math.max(...db.orders.map((o: any) => o.id)) + 1 : 1,
    kode_order: kodeOrder,
    customer_id: customerId,
    kasir_id: null,
    tanggal_order: new Date().toISOString().replace("T", " ").substring(0, 19),
    total_belanja: totalBelanja,
    potongan_voucher: potongan,
    ongkir: ongkir,
    total_bayar: totalBayar,
    status_order: "pending",
    catatan: catatan || "",
    alamat_pengiriman: alamatStr,
    kurir_info: `${kr?.nama_kurir || 'Kurir'} - ${kr?.layanan || 'Regular'}`,
    resi: null
  };

  db.orders.push(newOrder);

  // Push order details
  orderDetails.forEach((detail, idx) => {
    db.order_detail.push({
      id: db.order_detail.length > 0 ? Math.max(...db.order_detail.map((od: any) => od.id)) + 1 : 1,
      order_id: newOrder.id,
      ...detail
    });
  });

  // Create empty payment record
  db.payments.push({
    id: db.payments.length > 0 ? Math.max(...db.payments.map((py: any) => py.id)) + 1 : 1,
    order_id: newOrder.id,
    metode_pembayaran: metode_pembayaran || "transfer",
    bukti_pembayaran: null,
    status_pembayaran: "pending",
    tanggal_bayar: null,
    verifikator_user_id: null
  });

  // Clear customer cart
  db.cart_item = db.cart_item.filter((item: any) => item.customer_id !== customerId);

  // Add Log
  db.activity_log.unshift({
    id: db.activity_log.length + 1,
    user_id: currentSession.user?.id || 3,
    aktivitas: "Checkout",
    detail: `Checkout berhasil untuk pesanan ${kodeOrder}`,
    ip_address: "127.0.0.1",
    created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
  });

  saveDb(db);

  res.json({
    status: "success",
    message: "Pesanan Anda berhasil dibuat!",
    kode_order: kodeOrder
  });
});

// Orders List for active user (admin or customer)
app.get("/api/orders.php", (req: Request, res: Response) => {
  const db = getDb();
  let ordersList = [...db.orders];

  if (currentSession.user?.role_name === "customer") {
    ordersList = ordersList.filter((o: any) => o.customer_id === currentSession.user.customer_id);
  }

  // Filter by date range if provided
  const { start_date, end_date } = req.query;
  if (start_date && end_date) {
    ordersList = ordersList.filter((o: any) => {
      const orderDate = o.tanggal_order.split(" ")[0]; // "YYYY-MM-DD"
      return orderDate >= (start_date as string) && orderDate <= (end_date as string);
    });
  }

  // Populate payments and details
  const result = ordersList.map((order: any) => {
    const pay = db.payments.find((py: any) => py.order_id === order.id);
    const details = db.order_detail.filter((od: any) => od.order_id === order.id);
    return {
      ...order,
      pembayaran: pay || null,
      details: details
    };
  });

  res.json(result);
});

// Update order status (Admin / Kasir)
app.post("/api/admin/orders.php", (req: Request, res: Response) => {
  const db = getDb();
  const { order_id, action, resi, status_order } = req.body;
  const orderId = Number(order_id);

  const order = db.orders.find((o: any) => o.id === orderId);
  if (!order) {
    return res.status(404).json({ status: "error", message: "Pesanan tidak ditemukan!" });
  }

  if (action === "update_status") {
    const oldStatus = order.status_order;
    order.status_order = status_order;
    if (resi) order.resi = resi;

    // Restock quantities if cancelled
    if (status_order === "dibatalkan" && oldStatus !== "dibatalkan") {
      const details = db.order_detail.filter((od: any) => od.order_id === order.id);
      for (const item of details) {
        const p = db.produk.find((prod: any) => prod.id === item.produk_id);
        if (p) {
          p.stok += item.qty;
        }
      }
    }

    // Auto verify payment if completed
    if (status_order === "selesai") {
      const pay = db.payments.find((py: any) => py.order_id === order.id);
      if (pay && pay.status_pembayaran !== "terverifikasi") {
        pay.status_pembayaran = "terverifikasi";
        pay.tanggal_bayar = new Date().toISOString().replace("T", " ").substring(0, 19);
        pay.verifikator_user_id = currentSession.user?.id || 1;
      }
    }

    // Log activity
    db.activity_log.unshift({
      id: db.activity_log.length + 1,
      user_id: currentSession.user?.id || 1,
      aktivitas: "Update Order",
      detail: `Memperbarui pesanan ${order.kode_order} menjadi status ${status_order}`,
      ip_address: "127.0.0.1",
      created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
    });

    saveDb(db);
    return res.json({ status: "success", message: `Status pesanan berhasil diperbarui menjadi ${status_order}!` });
  }

  if (action === "verifikasi_pembayaran") {
    const pay = db.payments.find((py: any) => py.order_id === orderId);
    if (pay) {
      pay.status_pembayaran = "terverifikasi";
      pay.verifikator_user_id = currentSession.user?.id || 1;
      pay.tanggal_bayar = new Date().toISOString().replace("T", " ").substring(0, 19);
      
      // Auto advance order status
      order.status_order = "diproses";

      db.activity_log.unshift({
        id: db.activity_log.length + 1,
        user_id: currentSession.user?.id || 1,
        aktivitas: "Verifikasi Pembayaran",
        detail: `Verifikasi pembayaran untuk pesanan ${order.kode_order} sukses`,
        ip_address: "127.0.0.1",
        created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
      });

      saveDb(db);
      return res.json({ status: "success", message: "Pembayaran berhasil diverifikasi!" });
    }
  }

  if (action === "tolak_pembayaran") {
    const pay = db.payments.find((py: any) => py.order_id === orderId);
    if (pay) {
      pay.status_pembayaran = "ditolak";
      pay.verifikator_user_id = currentSession.user?.id || 1;
      
      db.activity_log.unshift({
        id: db.activity_log.length + 1,
        user_id: currentSession.user?.id || 1,
        aktivitas: "Tolak Pembayaran",
        detail: `Pembayaran pesanan ${order.kode_order} ditolak`,
        ip_address: "127.0.0.1",
        created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
      });

      saveDb(db);
      return res.json({ status: "success", message: "Pembayaran berhasil ditolak!" });
    }
  }

  res.status(400).json({ status: "error", message: "Aksi tidak dikenal" });
});

// Create POS Offline cashier order
app.post("/api/kasir/order.php", (req: Request, res: Response) => {
  const db = getDb();
  const { items, discount_percent, cash_paid, subtotal, grand_total, kode_pos } = req.body;

  if (!items || items.length === 0) {
    return res.status(400).json({ status: "error", message: "Keranjang belanja kosong!" });
  }

  // Calculate shopping details securely on server
  let totalBelanja = 0;
  const orderDetails: any[] = [];

  for (const item of items) {
    const p = db.produk.find((prod: any) => prod.id === Number(item.id));
    if (!p) {
      return res.status(404).json({ status: "error", message: `Produk ID ${item.id} tidak ditemukan!` });
    }
    if (p.stok < Number(item.qty)) {
      return res.status(400).json({ status: "error", message: `Stok produk ${p.nama_produk} tidak mencukupi! Sisa stok: ${p.stok}` });
    }

    const discountedPrice = p.harga * (1 - p.diskon / 100);
    const sub = discountedPrice * Number(item.qty);
    totalBelanja += sub;

    orderDetails.push({
      produk_id: p.id,
      nama_produk: p.nama_produk,
      harga_beli: p.harga,
      diskon: p.diskon,
      qty: Number(item.qty),
      subtotal: sub
    });

    // Reduce product stock
    p.stok -= Number(item.qty);
  }

  // Calculate discount and grand total
  const discountAmount = (Number(discount_percent || 0) / 100) * totalBelanja;
  const totalBayar = totalBelanja - discountAmount;

  // Order Code generator
  const todayStr = new Date().toISOString().slice(0, 10).replace(/-/g, "");
  const orderCount = db.orders.length + 1;
  const generatedKode = kode_pos || `POS-${todayStr}-${String(orderCount).padStart(4, "0")}`;

  const newOrder = {
    id: db.orders.length > 0 ? Math.max(...db.orders.map((o: any) => o.id)) + 1 : 1,
    kode_order: generatedKode,
    customer_id: null,
    kasir_id: currentSession.user?.id || 1,
    tanggal_order: new Date().toISOString().replace("T", " ").substring(0, 19),
    total_belanja: totalBelanja,
    potongan_voucher: discountAmount,
    ongkir: 0,
    total_bayar: totalBayar,
    status_order: "selesai",
    catatan: "Transaksi Kasir (Offline / POS)",
    alamat_pengiriman: "Transaksi Kasir (Offline / POS)",
    kurir_info: "Ambil di Toko",
    resi: null
  };

  db.orders.push(newOrder);

  // Push order details
  orderDetails.forEach((detail) => {
    db.order_detail.push({
      id: db.order_detail.length > 0 ? Math.max(...db.order_detail.map((od: any) => od.id)) + 1 : 1,
      order_id: newOrder.id,
      ...detail
    });
  });

  // Create payment record
  db.payments.push({
    id: db.payments.length > 0 ? Math.max(...db.payments.map((py: any) => py.id)) + 1 : 1,
    order_id: newOrder.id,
    metode_pembayaran: "cash",
    bukti_pembayaran: null,
    status_pembayaran: "terverifikasi",
    tanggal_bayar: new Date().toISOString().replace("T", " ").substring(0, 19),
    verifikator_user_id: currentSession.user?.id || 1
  });

  // Add Log
  db.activity_log.unshift({
    id: db.activity_log.length + 1,
    user_id: currentSession.user?.id || 1,
    aktivitas: "POS Sale",
    detail: `Penjualan kasir offline berhasil: ${generatedKode}`,
    ip_address: "127.0.0.1",
    created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
  });

  saveDb(db);

  res.json({
    status: "success",
    message: "Transaksi POS berhasil disimpan ke database!",
    kode_order: generatedKode
  });
});

// Upload payment proof (customer)
app.post("/api/payment-upload.php", (req: Request, res: Response) => {
  const db = getDb();
  const { order_id, metode_pembayaran, bukti_pembayaran } = req.body;
  const orderId = Number(order_id);

  const pay = db.payments.find((py: any) => py.order_id === orderId);
  if (pay) {
    pay.metode_pembayaran = metode_pembayaran || "transfer";
    pay.bukti_pembayaran = bukti_pembayaran || "bukti_pembayaran_uploaded.png";
    pay.status_pembayaran = "pending";
    
    const o = db.orders.find((ord: any) => ord.id === orderId);
    if (o) {
      o.status_order = "pending"; // waiting verification
    }

    db.activity_log.unshift({
      id: db.activity_log.length + 1,
      user_id: currentSession.user?.id || 3,
      aktivitas: "Upload Bukti Bayar",
      detail: `Customer mengupload bukti transfer untuk order #${orderId}`,
      ip_address: "127.0.0.1",
      created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
    });

    saveDb(db);
    return res.json({ status: "success", message: "Bukti pembayaran berhasil diupload! Menunggu verifikasi admin." });
  }

  res.status(404).json({ status: "error", message: "Pembayaran tidak ditemukan." });
});

// 5. Reports API for Admin Dashboard
app.get("/api/reports.php", (req: Request, res: Response) => {
  const db = getDb();
  const { start_date, end_date } = req.query;
  
  // Base orders to report on (filtered if date range provided)
  let filteredOrders = db.orders;
  if (start_date && end_date) {
    filteredOrders = db.orders.filter((o: any) => {
      const orderDate = o.tanggal_order.split(" ")[0]; // "YYYY-MM-DD"
      return orderDate >= (start_date as string) && orderDate <= (end_date as string);
    });
  }

  const totalProduk = db.produk.length;
  const totalKategori = db.kategori.length;
  const totalCustomer = db.customers.length;
  const totalPesanan = filteredOrders.length;

  const totalPenjualan = filteredOrders
    .filter((o: any) => o.status_order !== "dibatalkan")
    .reduce((sum: number, o: any) => sum + o.total_bayar, 0);

  const pendingOrder = filteredOrders.filter((o: any) => o.status_order === "pending").length;
  const diprosesOrder = filteredOrders.filter((o: any) => o.status_order === "diproses").length;
  const dikirimOrder = filteredOrders.filter((o: any) => o.status_order === "dikirim").length;
  const selesaiOrder = filteredOrders.filter((o: any) => o.status_order === "selesai").length;

  // Calculate dynamic items sold (qty sum)
  const filteredOrderIds = filteredOrders.map((o: any) => o.id);
  const totalUnitsSold = db.order_detail
    .filter((od: any) => filteredOrderIds.includes(od.order_id))
    .reduce((sum: number, od: any) => sum + od.qty, 0);

  // Dynamic Current-Date-Based stats (always absolute)
  const now = new Date();
  const yearPrefix = now.getFullYear().toString();
  const monthPrefix = `${yearPrefix}-${String(now.getMonth() + 1).padStart(2, '0')}`;
  const todayPrefix = `${monthPrefix}-${String(now.getDate()).padStart(2, '0')}`;

  const activeOrdersAllTime = db.orders.filter((o: any) => o.status_order !== "dibatalkan");
  
  const pendapatanHariIni = activeOrdersAllTime
    .filter((o: any) => o.tanggal_order.startsWith(todayPrefix))
    .reduce((sum: number, o: any) => sum + o.total_bayar, 0);

  const pendapatanBulanIni = activeOrdersAllTime
    .filter((o: any) => o.tanggal_order.startsWith(monthPrefix))
    .reduce((sum: number, o: any) => sum + o.total_bayar, 0);

  const pendapatanTahunIni = activeOrdersAllTime
    .filter((o: any) => o.tanggal_order.startsWith(yearPrefix))
    .reduce((sum: number, o: any) => sum + o.total_bayar, 0);

  // Monthly Sales Chart Data for the current year
  const monthsNames = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
  const salesMonthly = monthsNames.map((bulan, idx) => {
    const monthNum = String(idx + 1).padStart(2, "0");
    const prefix = `${yearPrefix}-${monthNum}`;
    const total = db.orders
      .filter((o: any) => o.status_order !== "dibatalkan" && o.tanggal_order.startsWith(prefix))
      .reduce((sum: number, o: any) => sum + o.total_bayar, 0);
    return { bulan, total };
  });

  res.json({
    summary: {
      totalProduk,
      totalKategori,
      totalCustomer,
      totalPesanan,
      totalPenjualan,
      totalUnitsSold,
      pendapatanHariIni,
      pendapatanBulanIni,
      pendapatanTahunIni,
      pendingOrder,
      diprosesOrder,
      dikirimOrder,
      selesaiOrder
    },
    salesMonthly,
    recentLogs: db.activity_log.slice(0, 10),
    topProducts: db.produk.slice(0, 3).map((p: any) => {
      // Calculate actual total units sold for this product
      const totalSold = db.order_detail
        .filter((od: any) => od.produk_id === p.id && db.orders.find((o: any) => o.id === od.order_id)?.status_order !== "dibatalkan")
        .reduce((sum: number, od: any) => sum + od.qty, 0);
      return {
        id: p.id,
        nama_produk: p.nama_produk,
        harga: p.harga,
        terjual: totalSold || 0
      };
    })
  });
});

// 6. Reviews API
app.get("/api/reviews.php", (req: Request, res: Response) => {
  const db = getDb();
  const prodId = req.query.produk_id ? Number(req.query.produk_id) : null;
  let reviews = [...db.review];

  if (prodId) {
    reviews = reviews.filter((r: any) => r.produk_id === prodId);
  }

  const populated = reviews.map((r: any) => {
    const cust = db.customers.find((c: any) => c.id === r.customer_id);
    const prod = db.produk.find((p: any) => p.id === r.produk_id);
    return {
      ...r,
      customer_name: cust?.nama_lengkap || "Pelanggan Sigma",
      customer_foto: cust?.foto || "default_avatar.png",
      produk_name: prod?.nama_produk || "Produk Hilang"
    };
  });

  res.json(populated);
});

app.post("/api/reviews.php", (req: Request, res: Response) => {
  const db = getDb();
  const { produk_id, rating, ulasan } = req.body;
  const customerId = currentSession.user ? currentSession.user.customer_id : 1;

  const existingIdx = db.review.findIndex(
    (r: any) => r.customer_id === customerId && r.produk_id === Number(produk_id)
  );

  const newReview = {
    customer_id: customerId,
    produk_id: Number(produk_id),
    rating: Number(rating),
    ulasan,
    balasan_admin: null,
    created_at: new Date().toISOString().replace("T", " ").substring(0, 19)
  };

  if (existingIdx !== -1) {
    db.review[existingIdx] = newReview;
  } else {
    db.review.push(newReview);
  }

  saveDb(db);
  res.json({ status: "success", message: "Review berhasil disimpan! Terima kasih ulasannya." });
});

// Admin Review Reply
app.post("/api/admin/reviews.php", (req: Request, res: Response) => {
  const db = getDb();
  const { customer_id, produk_id, balasan_admin } = req.body;

  const r = db.review.find(
    (review: any) => review.customer_id === Number(customer_id) && review.produk_id === Number(produk_id)
  );

  if (r) {
    r.balasan_admin = balasan_admin;
    saveDb(db);
    return res.json({ status: "success", message: "Balasan berhasil dikirim!" });
  }

  res.status(404).json({ status: "error", message: "Review tidak ditemukan." });
});

// 7. Store / Profile settings & Address Management
app.post("/api/profile.php", (req: Request, res: Response) => {
  const db = getDb();
  const { nama_lengkap, no_hp, password } = req.body;

  if (currentSession.user) {
    const u = db.users.find((user: any) => user.id === currentSession.user.id);
    if (u) {
      if (password) {
        u.password = password;
      }
      
      if (currentSession.user.role_name === "admin") {
        const profile = db.admins.find((a: any) => a.user_id === u.id);
        if (profile) profile.nama_lengkap = nama_lengkap; profile.no_hp = no_hp;
      } else if (currentSession.user.role_name === "kasir") {
        const profile = db.kasir.find((k: any) => k.user_id === u.id);
        if (profile) profile.nama_lengkap = nama_lengkap; profile.no_hp = no_hp;
      } else {
        const profile = db.customers.find((c: any) => c.user_id === u.id);
        if (profile) profile.nama_lengkap = nama_lengkap; profile.no_hp = no_hp;
      }

      currentSession.user.nama_lengkap = nama_lengkap;
      saveDb(db);
      return res.json({ status: "success", message: "Profil Anda berhasil diperbarui!" });
    }
  }
  res.status(401).json({ status: "error", message: "Unauthorized" });
});

// GET customer addresses list
app.get("/api/alamat.php", (req: Request, res: Response) => {
  const db = getDb();
  const customerId = currentSession.user ? currentSession.user.customer_id : 1;
  
  let userAddresses = db.alamat.filter((a: any) => a.customer_id === customerId);
  if (userAddresses.length === 0) {
    // If none exist for this customer, generate default Rumah and Kantor
    const addr1 = {
      id: db.alamat.length + 1,
      customer_id: customerId,
      label_alamat: "Rumah",
      penerima: currentSession.user?.nama_lengkap || "Budi Santoso",
      no_hp: currentSession.user?.no_hp || "085712345678",
      provinsi: "DKI Jakarta",
      kota_kabupaten: "Jakarta Selatan",
      kecamatan: "Kebayoran Baru",
      kode_pos: "12110",
      detail_alamat: "Jl. Melati No. 45 RT 02 RW 05",
      status_utama: 1
    };
    db.alamat.push(addr1);
    
    const addr2 = {
      id: db.alamat.length + 2,
      customer_id: customerId,
      label_alamat: "Kantor",
      penerima: currentSession.user?.nama_lengkap || "Budi Santoso",
      no_hp: currentSession.user?.no_hp || "085712345678",
      provinsi: "DKI Jakarta",
      kota_kabupaten: "Jakarta Pusat",
      kecamatan: "Sudirman",
      kode_pos: "10220",
      detail_alamat: "Sudirman Central Business District (SCBD) Lot 10",
      status_utama: 0
    };
    db.alamat.push(addr2);
    saveDb(db);
    userAddresses = [addr1, addr2];
  }
  res.json(userAddresses);
});

// POST update or add customer address
app.post("/api/alamat-save.php", (req: Request, res: Response) => {
  const db = getDb();
  const customerId = currentSession.user ? currentSession.user.customer_id : 1;
  const { id, label_alamat, penerima, no_hp, provinsi, kota_kabupaten, kecamatan, kode_pos, detail_alamat, status_utama } = req.body;

  if (id) {
    // Edit existing address
    const addr = db.alamat.find((a: any) => a.id === Number(id) && a.customer_id === customerId);
    if (addr) {
      addr.label_alamat = label_alamat || addr.label_alamat;
      addr.penerima = penerima || addr.penerima;
      addr.no_hp = no_hp || addr.no_hp;
      addr.provinsi = provinsi || addr.provinsi;
      addr.kota_kabupaten = kota_kabupaten || addr.kota_kabupaten;
      addr.kecamatan = kecamatan || addr.kecamatan;
      addr.kode_pos = kode_pos || addr.kode_pos;
      addr.detail_alamat = detail_alamat || addr.detail_alamat;
      if (status_utama !== undefined) {
        addr.status_utama = Number(status_utama);
        if (Number(status_utama) === 1) {
          // Set others for this customer to status_utama = 0
          db.alamat.forEach((a: any) => {
            if (a.customer_id === customerId && a.id !== addr.id) {
              a.status_utama = 0;
            }
          });
        }
      }
      saveDb(db);
      return res.json({ status: "success", message: "Alamat pengiriman berhasil diperbarui!", address: addr });
    }
    return res.status(404).json({ status: "error", message: "Alamat tidak ditemukan." });
  } else {
    // Add new address
    const newId = db.alamat.length > 0 ? Math.max(...db.alamat.map((a: any) => a.id)) + 1 : 1;
    const isUtama = Number(status_utama) === 1 ? 1 : 0;
    
    if (isUtama === 1) {
      db.alamat.forEach((a: any) => {
        if (a.customer_id === customerId) {
          a.status_utama = 0;
        }
      });
    }

    const newAddr = {
      id: newId,
      customer_id: customerId,
      label_alamat: label_alamat || "Rumah",
      penerima: penerima || "Penerima",
      no_hp: no_hp || "081234567890",
      provinsi: provinsi || "",
      kota_kabupaten: kota_kabupaten || "",
      kecamatan: kecamatan || "",
      kode_pos: kode_pos || "",
      detail_alamat: detail_alamat || "",
      status_utama: isUtama
    };
    db.alamat.push(newAddr);
    saveDb(db);
    return res.json({ status: "success", message: "Alamat baru berhasil ditambahkan!", address: newAddr });
  }
});

// Backup & Restore Database simulation
app.post("/api/admin/database-backup.php", (req: Request, res: Response) => {
  res.json({
    status: "success",
    message: "Backup database berhasil dibuat! File: backup_sigma_store_" + Date.now() + ".sql",
    download_link: "/database.sql"
  });
});

app.post("/api/admin/database-restore.php", (req: Request, res: Response) => {
  res.json({
    status: "success",
    message: "Database berhasil di-restore dari file backup!"
  });
});

// Catch all static routing or fallback
app.use(express.static(__dirname));

// Start dev server
app.listen(PORT, "0.0.0.0", () => {
  console.log(`Server running on http://0.0.0.0:${PORT}`);
});
