<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUS = ['menunggu', 'diproses', 'dikirim', 'selesai', 'batal'];
public const ALUR = ['menunggu' => ['diproses', 'batal'], 'diproses' => ['dikirim', 'batal'], 'dikirim' => ['selesai'], 'selesai' => [], 'batal' => []];
    protected $fillable = ['user_id', 'alamat', 'telepon', 'total', 'status', 'bukti', 'resi'];
    public function items() { return $this->hasMany(OrderItem::class); }
    public function user() { return $this->belongsTo(User::class); }
}
