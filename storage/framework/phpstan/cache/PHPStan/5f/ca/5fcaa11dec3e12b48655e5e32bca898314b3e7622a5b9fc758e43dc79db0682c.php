<?php declare(strict_types = 1);

// odsl-/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Actions\Tenancy\SetupTenantRoles
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.5.8-5e804bc6f3cf6232fffda8bb8574c5f1610a594c9c08d80580b1ff1e6653d4f1',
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
    'endLine' => 50,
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
          'code' => '[\'members.manage\' => [\'owner\', \'admin\'], \'billing.manage\' => [\'owner\'], \'products.manage\' => [\'owner\', \'admin\'], \'inventory.manage\' => [\'owner\', \'admin\', \'staff\'], \'purchase_orders.manage\' => [\'owner\', \'admin\']]',
          'attributes' => 
          array (
            'startLine' => 19,
            'endLine' => 25,
            'startTokenPos' => 53,
            'startFilePos' => 449,
            'endTokenPos' => 115,
            'endFilePos' => 706,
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
        'endLine' => 25,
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
            'startLine' => 30,
            'endLine' => 30,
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
        'startLine' => 30,
        'endLine' => 49,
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