<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteSettingModel extends Model
{
    protected $table = 'website_settings';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'school_name',
        'short_name',
        'tagline',
        'logo',
        'favicon',
        'email',
        'phone',
        'alternate_phone',
        'address',
        'facebook',
        'instagram',
        'youtube',
        'twitter',
        'linkedin',
        'footer_text',
        'copyright_text',
        'theme_color',
        'status'
    ];

    protected $useTimestamps = true;

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';
}
