<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // الصلاحيات المشتركة المتاحة للغاردين (admin و user)
        $sharedPermissions = [
            // بنك الكفاءات
            'talent.view',
            'talent.create',
            'talent.edit',
            'talent.status',

            // بنك المشاريع والبرامج
            'projects.view',
            'projects.create',
            'projects.edit',
            'projects.archive',
            'projects.delete',
            'programs.create',
            'programs.edit',
            'programs.delete',

            // تقارير العمل الشهرية
            'reports.view',
            'reports.create',
            'reports.edit',
            'reports.approve',
            'reports.delete',
            'reports.export',

            // الاستوديو الإعلامي والمرفقات
            'attachments.view',
            'attachments.create',
            'attachments.edit',
            'attachments.delete',

            // المهام (عرض وتحديث حالة المهمة الموكلة)
            'tasks.view',
            'tasks.status',
        ];

        // صلاحيات إضافية خاصة بغارد admin فقط (إدارة المستخدمين)
        $adminOnlyPermissions = [
            'users.view',
            'users.status',
            'users.block',
            'users.delete',
        ];

        // 1) إنشاء صلاحيات غارد admin
        $allAdminPermissions = array_merge($sharedPermissions, $adminOnlyPermissions);
        foreach ($allAdminPermissions as $perm) {
            Permission::firstOrCreate([
                'name'       => $perm,
                'guard_name' => 'admin',
            ]);
        }

        // 2) إنشاء صلاحيات غارد user
        foreach ($sharedPermissions as $perm) {
            Permission::firstOrCreate([
                'name'       => $perm,
                'guard_name' => 'user',
            ]);
        }

        // 3) أدوار افتراضية لغارد admin
        $generalAdmin = Role::firstOrCreate(['name' => 'مشرف عام', 'guard_name' => 'admin']);
        $generalAdmin->syncPermissions($allAdminPermissions);

        $contentAdmin = Role::firstOrCreate(['name' => 'مشرف محتوى وتقارير', 'guard_name' => 'admin']);
        $contentAdmin->syncPermissions([
            'talent.view',
            'talent.create',
            'talent.edit',
            'talent.status',
            'projects.view',
            'projects.create',
            'projects.edit',
            'projects.archive',
            'programs.create',
            'programs.edit',
            'reports.view',
            'reports.create',
            'reports.edit',
            'reports.approve',
            'reports.export',
            'attachments.view',
            'attachments.create',
            'attachments.edit',
            'tasks.view',
            'tasks.status',
        ]);

        // 4) أدوار افتراضية لغارد user
        $dataEntryUser = Role::firstOrCreate(['name' => 'مدخل بيانات', 'guard_name' => 'user']);
        $dataEntryUser->syncPermissions([
            'talent.view',
            'talent.create',
            'projects.view',
            'projects.create',
            'reports.view',
            'reports.create',
            'reports.edit',
            'reports.export',
            'attachments.view',
            'attachments.create',
            'tasks.view',
            'tasks.status',
        ]);

        $viewerUser = Role::firstOrCreate(['name' => 'مستخدم عرض فقط', 'guard_name' => 'user']);
        $viewerUser->syncPermissions([
            'talent.view',
            'projects.view',
            'reports.view',
            'attachments.view',
            'tasks.view',
            'tasks.status',
        ]);
    }
}
