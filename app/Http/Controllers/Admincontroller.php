<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ── MIDDLEWARE CHECK ──
    private function checkAdmin()
    {
        if (session('admin_logged_in') !== true) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    // ── LOGIN ──
    public function loginForm()
    {
        if (session('admin_logged_in')) return redirect()->route('admin.dashboard');
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $adminEmail    = env('ADMIN_EMAIL', 'asadrasheed8787@gmail.com');
        $adminPassword = env('ADMIN_PASSWORD', 'admin123');

        if ($request->email === $adminEmail && $request->password === $adminPassword) {
            session(['admin_logged_in' => true, 'admin_email' => $request->email]);
            return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
        }

        return back()->withErrors(['email' => 'Email ya password galat hai!']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_email']);
        return redirect()->route('admin.login')->with('success', 'Logout ho gaye!');
    }

    // ── DASHBOARD ──
    public function dashboard()
    {
        if ($r = $this->checkAdmin()) return $r;

        $totalOrders   = Order::count();
        $totalSales    = Order::where('status', '!=', 'cancelled')->sum('total');
        $todayOrders   = Order::whereDate('created_at', today())->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $lowStock      = Product::where('stock', '<', 10)->count();

        $recentOrders  = Order::latest()->take(8)->get();

        $salesByStatus = [
            'pending'    => Order::where('status', 'pending')->count(),
            'confirmed'  => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped'    => Order::where('status', 'shipped')->count(),
            'delivered'  => Order::where('status', 'delivered')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact(
            'totalOrders', 'totalSales', 'todayOrders', 'pendingOrders',
            'totalProducts', 'lowStock', 'recentOrders', 'salesByStatus'
        ));
    }

    // ── ORDERS ──
    public function orders(Request $request)
    {
        if ($r = $this->checkAdmin()) return $r;

        $query = Order::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
        }

        $orders = $query->paginate(15)->withQueryString();
        return view('admin.orders', compact('orders'));
    }

    public function orderShow(Order $order)
    {
        if ($r = $this->checkAdmin()) return $r;
        $order->load('items');
        return view('admin.order-show', compact('order'));
    }

    public function orderUpdate(Request $request, Order $order)
    {
        if ($r = $this->checkAdmin()) return $r;

        $request->validate(['status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled']);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order status update ho gaya!');
    }

    // ── PRODUCTS ──
    public function products(Request $request)
    {
        if ($r = $this->checkAdmin()) return $r;

        $query = Product::latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products   = $query->paginate(15)->withQueryString();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('admin.products', compact('products', 'categories'));
    }

    public function productCreate()
    {
        if ($r = $this->checkAdmin()) return $r;
        return view('admin.product-form', ['product' => null]);
    }

    public function productStore(Request $request)
    {
        if ($r = $this->checkAdmin()) return $r;

        $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
            'category' => 'required|string',
            'stock'    => 'required|integer|min:0',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imageName = 'product_default.jpg';
        if ($request->hasFile('image')) {
            $file      = $request->file('image');
            $imageName = 'product_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $imageName);
        }

        Product::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'sale_price'  => $request->sale_price ?: null,
            'category'    => $request->category,
            'image'       => $imageName,
            'stock'       => $request->stock,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
            'sizes'       => json_encode(['S', 'M', 'L', 'XL', 'XXL']),
            'colors'      => json_encode(['Black', 'White']),
        ]);

        return redirect()->route('admin.products')->with('success', 'Product add ho gaya!');
    }

    public function productEdit(Product $product)
    {
        if ($r = $this->checkAdmin()) return $r;
        return view('admin.product-form', compact('product'));
    }

    public function productUpdate(Request $request, Product $product)
    {
        if ($r = $this->checkAdmin()) return $r;

        $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
            'category' => 'required|string',
            'stock'    => 'required|integer|min:0',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imageName = $product->image;
        if ($request->hasFile('image')) {
            $file      = $request->file('image');
            $imageName = 'product_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $imageName);
        }

        $product->update([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'sale_price'  => $request->sale_price ?: null,
            'category'    => $request->category,
            'image'       => $imageName,
            'stock'       => $request->stock,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
        ]);

        return redirect()->route('admin.products')->with('success', 'Product update ho gaya!');
    }

    public function productDelete(Product $product)
    {
        if ($r = $this->checkAdmin()) return $r;
        $product->delete();
        return back()->with('success', 'Product delete ho gaya!');
    }
}