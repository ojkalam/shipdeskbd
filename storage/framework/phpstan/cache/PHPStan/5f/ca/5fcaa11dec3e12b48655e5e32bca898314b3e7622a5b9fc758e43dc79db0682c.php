<?php declare(strict_types = 1);

// odsl-/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Actions\Tenancy\SetupTenantRoles
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.5.8-d3ac69adcb6202af52db2b78c5cc0aa188c5ee9de21de0d7002df6d0065e3d31',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
        'filename' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php',
      ),
    ),
    'namespace' => 'App\\Actions\\Tenancy',
    'name' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
    'shortName' => 'SetupTenantRoles',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 12,
    'endLine' => 62,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'PERMISSIONS' => 
      array (
        'declaringClassName' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
        'implementingClassName' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
        'name' => 'PERMISSIONS',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\'members.manage\' => [\'owner\', \'admin\'], \'billing.manage\' => [\'owner\'], \'products.manage\' => [\'owner\', \'admin\'], \'inventory.manage\' => [\'owner\', \'admin\', \'staff\'], \'purchase_orders.manage\' => [\'owner\', \'admin\'], \'customers.manage\' => [\'owner\', \'admin\', \'staff\'], \'customers.merge\' => [\'owner\', \'admin\'], \'orders.manage\' => [\'owner\', \'admin\', \'staff\'], \'orders.approve\' => [\'owner\', \'admin\'], \'orders.assign\' => [\'owner\', \'admin\'], \'couriers.manage\' => [\'owner\', \'admin\'], \'shipments.manage\' => [\'owner\', \'admin\', \'staff\'], \'channels.manage\' => [\'owner\', \'admin\'], \'fraud.manage\' => [\'owner\', \'admin\'], \'accounting.manage\' => [\'owner\', \'admin\'], \'notifications.manage\' => [\'owner\', \'admin\'], \'api.manage\' => [\'owner\', \'admin\']]',
          'attributes' => 
          array (
            'startLine' => 19,
            'endLine' => 37,
            'startTokenPos' => 53,
            'startFilePos' => 449,
            'endTokenPos' => 268,
            'endFilePos' => 1317,
          ),
        ),
        'docComment' => '/**
 * Permission => roles that hold it. Extend as milestones add abilities.
 *
 * @var array<string, array<int, string>>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 19,
        'endLine' => 37,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
          'tenant' => 
          array (
            'name' => 'tenant',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\Tenant',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 42,
            'endLine' => 42,
            'startColumn' => 28,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Create (or sync) the standard roles and permissions for a tenant.
 */',
        'startLine' => 42,
        'endLine' => 61,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Actions\\Tenancy',
        'declaringClassName' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
        'implementingClassName' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
        'currentClassName' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));