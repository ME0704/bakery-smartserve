<?php

    namespace App\Services;

    use App\Libraries\AppLibrary;
    use App\Models\Menu;
    use Exception;
    use Illuminate\Support\Facades\Log;
    use Spatie\Permission\Models\Permission;
    use Spatie\Permission\Models\Role;

    class MenuService
    {
        /**
         * @throws Exception
         */
        public function menu(Role $role) : array
        {
            try {
                $menus           = Menu::where('active' , 1)->get()->toArray();
                $permissions     = Permission::get();
                $rolePermissions = Permission::join(
                    "role_has_permissions" ,
                    "role_has_permissions.permission_id" ,
                    "=" ,
                    "permissions.id"
                )->where("role_has_permissions.role_id" , $role->id)->get()->pluck('name' , 'id');
                $permissions_with_access     = AppLibrary::permissionWithAccess($permissions , $rolePermissions);
                $permissions_final     = AppLibrary::pluck($permissions_with_access , 'obj' , 'url');
                return AppLibrary::numericToAssociativeArrayBuilder(AppLibrary::menu($menus , $permissions_final , $role));
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }
    }
