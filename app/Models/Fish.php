<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    class Fish extends Model
    {
        use HasFactory, SoftDeletes;

        protected $table = 'fishes';

        protected $fillable = [
            'name',
            'avatar',
            'is_active',
            'created_by',
            'updated_by',
        ];

        protected $casts = [
            'is_active' => 'boolean',
        ];
    }
