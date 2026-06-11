<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Order extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_zip',
        'payment_method',
        'subtotal',
        'shipping_fee',
        'total',
        'status',
        'notes',
    ];
 
    protected $casts = [
        'subtotal'     => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total'        => 'decimal:2',
    ];
 
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
 
    // Generate unique order number
    public static function generateOrderNumber()
    {
        return 'MS-' . strtoupper(uniqid());
    }
}
 
