<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'menus';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'parent_id',
        'menu_name',
        'menu_slug',
        'menu_url',
        'menu_type',
        'menu_icon',
        'css_class',
        'menu_position',
        'open_in_new_tab',
        'menu_target',
        'is_visible',
        'status'
    ];

    public function getMainMenus()
    {
        return $this
            ->where('parent_id', 0)
            ->where('status', 'active')
            ->where('is_visible', 1)
            ->orderBy('menu_position', 'ASC')
            ->findAll();
    }

    public function getChildMenus($parentId)
    {
        return $this
            ->where('parent_id', $parentId)
            ->where('status', 'active')
            ->where('is_visible', 1)
            ->orderBy('menu_position', 'ASC')
            ->findAll();
    }
}
