<?php

namespace App\Providers\AppService;

use App\Models\Permission;

trait AclSystemTrait
{
	/**
	 * Setup ACL system
	 * Check & Migrate Old admin authentication to ACL system
	 */
	private function setupAclSystem(): void
	{
		if (isAdminPanel()) {
			/*
			 * Check Super Admin permissions
			 * Reset default permissions
			 * Define default super-admin user(s) (If it does not exist)
			 */
			Permission::defineDefaultSuperAdminIfItDoesNotExist();
		}
	}
}
