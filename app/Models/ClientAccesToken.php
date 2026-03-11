<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ClientAccesToken extends Model
{
    protected $table      = 'client_acces_tokens';
    protected $primaryKey = 'id_token';
    public $timestamps    = false;

    protected $fillable = [
        'id_contact',
        'token',
        'is_active',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'date_creation' => 'datetime',
    ];

    // Relation : belongs to Contact
    public function contact()
    {
        return $this->belongsTo(Contact::class, 'id_contact', 'id_contact');
    }

    // Generate a new UUID token
    public static function generateToken(): string
    {
        return (string) Str::uuid();
    }

    // Get or create a token for a contact
    public static function getOrCreateForContact(int $idContact): self
    {
        $existing = self::where('id_contact', $idContact)
                        ->where('is_active', true)
                        ->first();

        if ($existing) {
            return $existing;
        }

        return self::create([
            'id_contact' => $idContact,
            'token'      => self::generateToken(),
            'is_active'  => true,
        ]);
    }

    // Revoke this token
    public function revoke(): void
    {
        $this->update(['is_active' => false]);
    }
}
