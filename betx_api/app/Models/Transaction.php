<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = []; // Pour autoriser l'assignation massive
    
    // Assurer que les champs ENUM sont bien gérés (si besoin)
    protected $casts = [
        // 'type' => \App\Enums\TransactionType::class, // Optionnel: Utilisation des Enums Laravel 
        // 'method' => \App\Enums\TransactionMethod::class, // Optionnel
        // 'status' => \App\Enums\TransactionStatus::class, // Optionnel
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}