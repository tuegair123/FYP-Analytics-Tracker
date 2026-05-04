<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'instagram_posts';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'post_url', 'post_type', 'post_theme', 'upload_date', 'duration_seconds',
        'views_count', 'likes_count', 'comments_count', 'shares_count', 
        'reposts_count', 'saves_count', 'profile_visits', 'hook_type', 'audio_type' // Tambahkan profile_visits di sini
    ];
}