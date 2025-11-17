<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;

class SidebarController extends Controller
{
    public static function getMenu()
    {
        $roleId = Auth::guard('employee')->user()->role_id;

        // Fetch permissions where role_ids JSON contains this role
        $permissions = Permission::all()->filter(function($permission) use ($roleId) {
            $roleIds = json_decode($permission->role_ids, true) ?? [];
            return in_array((int)$roleId, $roleIds);
        })->sortBy('parent_id');

        // Build tree
        $tree = self::buildTree($permissions);

        // Filter out CRUD items (Add/Edit/Delete/List)
        $tree = self::filterSidebar($tree);

        return $tree;
    }

    private static function buildTree($permissions, $parentId = null)
    {
        $tree = [];
        foreach ($permissions as $perm) {
            if ($perm->parent_id == $parentId) {
                $children = self::buildTree($permissions, $perm->id);
                if ($children->isNotEmpty()) {
                    $perm->children = $children;
                }
                $tree[] = $perm;
            }
        }
        return collect($tree);
    }

    private static function filterSidebar($tree)
    {
        $filtered = [];

        foreach ($tree as $node) {
            // Exclude CRUD keywords
            $exclude = preg_match('/\b(add|edit|delete|list|profile|form|employee|invoice|store|approve|reject|update|fetch|filter|monthly)\b/i', $node->label);

            if (!$exclude) {
                if (!empty($node->children)) {
                    $node->children = self::filterSidebar($node->children);
                }
                $filtered[] = $node;
            }
        }

        return $filtered;
    }
}
